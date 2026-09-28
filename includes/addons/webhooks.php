<?php

namespace FAWPF;

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Per-form Webhooks: a "Webhooks" section inside WPForms' built-in
 * Settings panel in the form builder (same placement WPForms' own
 * official Webhooks Pro addon uses) — multiple named connections per
 * form — and delivers submitted data to each enabled connection's URL.
 *
 * @since 1.0.0
 */
class Webhooks
{

	private static $instance = null;

	/**
	 * Hook used to process one queued delivery on WPForms' background task
	 * queue (Action Scheduler) — see queue_delivery() / process_delivery().
	 */
	const DELIVER_ACTION = 'fawpf_webhooks_process_delivery';

	public function __construct()
	{

		// Add "Webhooks" as a section inside the builder's Settings panel —
		// the same placement WPForms' own official Webhooks Pro addon uses
		// (wpforms_builder_settings_sections adds the sidebar entry,
		// wpforms_form_settings_panel_content renders its content area).
		add_filter('wpforms_builder_settings_sections', array($this, 'panel_sidebar_sections'), 40, 2);
		add_action('wpforms_form_settings_panel_content', array($this, 'render_content'), 40);

		// Strings core's own settings-panel.js needs for our blocks'
		// clone/delete/rename behavior (data-block-type="webhook") — the
		// same generic engine WPForms' Notifications/Confirmations use.
		add_filter('wpforms_builder_strings', array($this, 'builder_strings'), 40, 2);

		// Deliver submissions to enabled connections, on the front-end.
		add_action('wpforms_process_entry_save', array($this, 'send_webhooks'), 10, 3);

		// Process one queued delivery on WPForms' background task queue
		// (Action Scheduler) — see queue_delivery() / process_delivery().
		add_action(self::DELIVER_ACTION, array($this, 'process_delivery'));

		if (is_admin()) {
			add_action('wp_ajax_fawpf_webhooks_test', array($this, 'ajax_test'));
		}
	}

	/**
	 * Whether the "Webhooks" addon is enabled from the Addons tab.
	 */
	public function is_enabled()
	{
		return Addons::instance()->is_active('webhooks');
	}

	/* ---------------------------------------------------------------------
	 * Settings panel integration
	 * ------------------------------------------------------------------ */

	/**
	 * Add a "Webhooks" entry to the Settings panel's sidebar sections.
	 *
	 * @param array $sections  Registered sections, slug => label.
	 * @param array $form_data Current form data.
	 *
	 * @return array
	 */
	public function panel_sidebar_sections($sections, $form_data)
	{
		if (! $this->is_enabled()) {
			return $sections;
		}

		$sections[self::SETTINGS_KEY] = esc_html__('Webhooks', 'formrio-addons-for-wpforms');

		return $sections;
	}

	/**
	 * Render the "Webhooks" connections UI inside the Settings panel's content area.
	 *
	 * @param \WPForms_Builder_Panel_Settings $panel Settings panel instance.
	 */
	public function render_content($panel)
	{
		if (! $this->is_enabled() || empty($panel->form_data)) {
			return;
		}

		require_once FAWPF_INCLUDES . '/panels/class-webhooks-panel.php';

		(new \FAWPF_Webhooks_Renderer())->content($panel->form_data);
	}

	/**
	 * Add the localized strings core's settings-panel.js needs for our
	 * "webhook" block type (clone / delete confirm / empty-name fallback).
	 *
	 * @param array   $strings Localized strings.
	 * @param \WP_Post $form   Current form.
	 *
	 * @return array
	 */
	public function builder_strings($strings, $form)
	{
		if (! $this->is_enabled()) {
			return $strings;
		}

		$strings['webhook_clone']    = ' ' . __('(copy)', 'formrio-addons-for-wpforms');
		$strings['webhook_def_name'] = __('Unnamed Webhook', 'formrio-addons-for-wpforms');
		$strings['webhook_delete']   = __('Are you sure you want to delete this webhook?', 'formrio-addons-for-wpforms');

		return $strings;
	}

	/* ---------------------------------------------------------------------
	 * Delivery
	 * ------------------------------------------------------------------ */

	/**
	 * Send the submitted entry to every enabled webhook connection for this form.
	 *
	 * @param array $fields  Processed fields, keyed by field ID — each has
	 *                       id/name/type/value (same shape Entries.php uses).
	 * @param array $entry   Raw entry data.
	 * @param int   $form_id Form ID.
	 */
	public function send_webhooks($fields, $entry, $form_id)
	{
		if (! $this->is_enabled() || empty($fields)) {
			return;
		}

		$connections = $this->get_connections($form_id);

		if (empty($connections)) {
			return;
		}

		$payload = $this->build_payload($fields, $form_id, ! empty($entry['id']) ? $entry['id'] : 0);

		foreach ($connections as $connection) {
			if (empty($connection['enabled']) || empty($connection['url'])) {
				continue;
			}

			$this->queue_delivery($connection, $payload);
		}
	}

	/**
	 * Queue one webhook delivery on WPForms' own background task queue
	 * (Action Scheduler, via wpforms()->obj('tasks')) — the same reliable,
	 * cron-driven mechanism core uses for its own async email sending, so
	 * delivery never depends on a fire-and-forget socket that some hosts
	 * kill outright, and never delays the visitor's submit response.
	 *
	 * Falls back to an inline, non-blocking request if the task queue isn't
	 * available (e.g. Action Scheduler tables not migrated yet) so delivery
	 * never silently goes missing.
	 *
	 * @param array $connection {name, url, method, format, enabled}.
	 * @param array $payload    The data to send.
	 */
	private function queue_delivery($connection, $payload)
	{
		$action_id = null;

		if (function_exists('wpforms') && wpforms()->obj('tasks')) {
			$action_id = wpforms()->obj('tasks')
				->create(self::DELIVER_ACTION)
				->async()
				->params($connection, $payload)
				->register();
		}

		if (empty($action_id)) {
			// Task queue unavailable — send inline without blocking the visitor.
			$this->dispatch($connection, $payload, false);
		}
	}

	/**
	 * Process one queued webhook delivery. Runs on WPForms' background task
	 * queue (outside the visitor's request), so it's safe to block here for
	 * a real response.
	 *
	 * @param int $meta_id Task meta ID.
	 */
	public function process_delivery($meta_id)
	{
		$task_meta = new \WPForms\Tasks\Meta();
		$meta      = $task_meta->get((int) $meta_id);

		if (empty($meta) || ! is_array($meta->data) || count($meta->data) !== 2) {
			return;
		}

		list($connection, $payload) = $meta->data;

		$this->dispatch($connection, $payload, true);
	}

	/**
	 * The form-settings key connections are stored under.
	 *
	 * Deliberately namespaced: a plain "webhooks" key collides with the slug of
	 * WPForms' own official Webhooks addon, and core's
	 * Addons::preserve_addon_settings() restores *any* settings key beginning
	 * with "webhooks" from the previous DB copy on every save — which silently
	 * reverted everything saved here.
	 */
	const SETTINGS_KEY = 'fawpf_webhooks';

	/**
	 * Pull the webhook connections out of decoded form data.
	 */
	public static function get_connections_from_form_data($form_data)
	{
		$connections = $form_data['settings'][self::SETTINGS_KEY] ?? array();

		return is_array($connections) ? $connections : array();
	}

	/**
	 * Fetch the saved webhook connections for a form.
	 */
	private function get_connections($form_id)
	{
		if (! function_exists('wpforms') || ! wpforms()->obj('form')) {
			return array();
		}

		$form = wpforms()->obj('form')->get($form_id);

		if (! $form || empty($form->post_content)) {
			return array();
		}

		return self::get_connections_from_form_data(wpforms_decode($form->post_content));
	}

	/**
	 * Build the payload sent to a webhook — form/entry meta plus every
	 * submitted field, keyed by its label (arrays, e.g. checkbox answers,
	 * are preserved rather than flattened to a string).
	 */
	private function build_payload($fields, $form_id, $entry_id)
	{
		$field_values = array();

		foreach ($fields as $field) {
			$label = ! empty($field['name']) ? $field['name'] : sprintf(
				/* translators: %s: field ID. */
				__('Field #%s', 'formrio-addons-for-wpforms'),
				isset($field['id']) ? $field['id'] : ''
			);

			$field_values[$label] = isset($field['value']) ? $this->sanitize_value($field['value']) : '';
		}

		return array(
			'form_id'    => absint($form_id),
			'form_title' => get_the_title($form_id),
			'entry_id'   => absint($entry_id),
			'date'       => current_time('mysql'),
			'fields'     => $field_values,
		);
	}

	/**
	 * Recursively sanitize a value while preserving array structure.
	 */
	private function sanitize_value($value)
	{
		if (is_array($value)) {
			return array_map(array($this, 'sanitize_value'), $value);
		}

		return sanitize_textarea_field((string) $value);
	}

	/**
	 * Send one webhook request.
	 *
	 * @param array $connection {name, url, method, format, enabled}.
	 * @param array $payload    The data to send.
	 * @param bool  $blocking   Whether to wait for a response (true for the
	 *                          "Send Test Request" button, false for live
	 *                          submissions so a slow/dead endpoint never
	 *                          delays the visitor's submit response).
	 *
	 * @return array|\WP_Error The wp_remote_request() result when $blocking is true.
	 */
	private function dispatch($connection, $payload, $blocking = false)
	{
		$url    = esc_url_raw($connection['url']);
		$method = ! empty($connection['method']) && in_array($connection['method'], array('POST', 'GET', 'PUT'), true)
			? $connection['method']
			: 'POST';
		$format = ! empty($connection['format']) && 'form-encoded' === $connection['format'] ? 'form-encoded' : 'json';

		if (empty($url) || ! preg_match('#^https?://#i', $url)) {
			return new \WP_Error('fawpf_webhook_invalid_url', __('Invalid webhook URL.', 'formrio-addons-for-wpforms'));
		}

		$args = array(
			'method'  => $method,
			'timeout' => $blocking ? 15 : 0.01,
			'blocking' => $blocking,
		);

		if ('GET' === $method) {
			$url = add_query_arg($this->flatten_for_query($payload), $url);
		} elseif ('json' === $format) {
			$args['headers'] = array('Content-Type' => 'application/json');
			$args['body']    = wp_json_encode($payload);
		} else {
			$args['body'] = $this->flatten_for_query($payload);
		}

		return wp_remote_request($url, $args);
	}

	/**
	 * Flatten the payload into a simple string-keyed array suitable for a
	 * query string / form-encoded body (nested arrays become comma-joined).
	 */
	private function flatten_for_query($payload)
	{
		$flat = array(
			'form_id'    => $payload['form_id'],
			'form_title' => $payload['form_title'],
			'entry_id'   => $payload['entry_id'],
			'date'       => $payload['date'],
		);

		foreach ($payload['fields'] as $label => $value) {
			$flat[$label] = is_array($value) ? implode(', ', $value) : $value;
		}

		return $flat;
	}

	/* ---------------------------------------------------------------------
	 * AJAX: Send Test Request
	 * ------------------------------------------------------------------ */

	public function ajax_test()
	{
		if (! check_ajax_referer('fawpf', 'nonce', false)) {
			wp_send_json_error(array('message' => __('Invalid nonce.', 'formrio-addons-for-wpforms')));
		}

		if (! current_user_can('manage_options')) {
			wp_send_json_error(array('message' => __('You do not have permission to do this.', 'formrio-addons-for-wpforms')));
		}

		$form_id = ! empty($_POST['form_id']) ? absint(wp_unslash($_POST['form_id'])) : 0;

		$connection = array(
			'url'    => ! empty($_POST['url']) ? sanitize_text_field(wp_unslash($_POST['url'])) : '',
			'method' => ! empty($_POST['method']) ? sanitize_text_field(wp_unslash($_POST['method'])) : 'POST',
			'format' => ! empty($_POST['format']) ? sanitize_text_field(wp_unslash($_POST['format'])) : 'json',
		);

		if (empty($connection['url'])) {
			wp_send_json_error(array('message' => __('Please enter a URL first.', 'formrio-addons-for-wpforms')));
		}

		$payload = array(
			'form_id'    => $form_id,
			'form_title' => $form_id ? get_the_title($form_id) : __('Test Form', 'formrio-addons-for-wpforms'),
			'entry_id'   => 0,
			'date'       => current_time('mysql'),
			'fields'     => array(
				__('Name', 'formrio-addons-for-wpforms')  => __('Jane Doe', 'formrio-addons-for-wpforms'),
				__('Email', 'formrio-addons-for-wpforms') => 'jane@example.com',
			),
		);

		$connection['enabled'] = true;

		$response = $this->dispatch($connection, $payload, true);

		if (is_wp_error($response)) {
			wp_send_json_error(array('message' => $response->get_error_message()));
		}

		$code = wp_remote_retrieve_response_code($response);
		$body = wp_remote_retrieve_body($response);

		wp_send_json_success(array(
			'code'    => $code,
			'message' => sprintf(
				/* translators: %d: HTTP status code. */
				__('Request sent — received HTTP %d.', 'formrio-addons-for-wpforms'),
				$code
			),
			'body' => mb_substr($body, 0, 500),
		));
	}

	public static function instance()
	{
		if (null === self::$instance) {
			self::$instance = new self();
		}

		return self::$instance;
	}
}

Webhooks::instance();
