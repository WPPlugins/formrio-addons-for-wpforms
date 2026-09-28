<?php

namespace FAWPF;

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Per-form Telegram notifications: send submitted entries as a message to a
 * Telegram bot chat/channel — a "Telegram" section inside WPForms' built-in
 * Settings panel in the form builder, the same placement Webhooks uses.
 *
 * Unlike Webhooks, this isn't a repeater — one bot + channel per form.
 *
 * @since 1.0.0
 */
class Telegram
{

	private static $instance = null;

	/**
	 * Hook used to process one queued delivery on WPForms' background task
	 * queue (Action Scheduler) — see queue_delivery() / process_delivery().
	 */
	const DELIVER_ACTION = 'fawpf_telegram_process_delivery';

	/**
	 * The form-settings key this addon's config is stored under.
	 *
	 * Deliberately namespaced — see the same note on Webhooks::SETTINGS_KEY
	 * for why a plain, unprefixed guess is unsafe here.
	 */
	const SETTINGS_KEY = 'fawpf_telegram';

	const API_BASE_URL = 'https://api.telegram.org/bot';

	public function __construct()
	{
		// Add "Telegram" as a section inside the builder's Settings panel.
		add_filter('wpforms_builder_settings_sections', array($this, 'panel_sidebar_sections'), 41, 2);
		add_action('wpforms_form_settings_panel_content', array($this, 'render_content'), 41);

		// Sanitize on save.
		add_filter('wpforms_save_form_args', array($this, 'sanitize_settings'), 10, 3);

		// Deliver submissions to Telegram, on the front-end.
		add_action('wpforms_process_entry_save', array($this, 'send_telegram'), 10, 3);

		// Process one queued delivery on WPForms' background task queue.
		add_action(self::DELIVER_ACTION, array($this, 'process_delivery'));

		if (is_admin()) {
			add_action('wp_ajax_fawpf_telegram_test', array($this, 'ajax_test'));
		}
	}

	/**
	 * Whether the "Telegram" addon is enabled from the Addons tab.
	 */
	public function is_enabled()
	{
		return Addons::instance()->is_active('telegram');
	}

	/* ---------------------------------------------------------------------
	 * Settings panel integration
	 * ------------------------------------------------------------------ */

	/**
	 * Add a "Telegram" entry to the Settings panel's sidebar sections.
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

		$sections[self::SETTINGS_KEY] = esc_html__('Telegram', 'formrio-addons-for-wpforms');

		return $sections;
	}

	/**
	 * Render the "Telegram" settings UI inside the Settings panel's content area.
	 *
	 * @param \WPForms_Builder_Panel_Settings $panel Settings panel instance.
	 */
	public function render_content($panel)
	{
		if (! $this->is_enabled() || empty($panel->form_data)) {
			return;
		}

		require_once FAWPF_INCLUDES . '/panels/class-telegram-panel.php';

		(new \FAWPF_Telegram_Renderer())->content($panel->form_data);
	}

	/**
	 * Sanitize the Telegram settings on save.
	 *
	 * @param array $form Form array, usable with wp_update_post.
	 * @param array $data Data retrieved from $_POST and processed.
	 * @param array $args Extra args passed to the save.
	 *
	 * @return array
	 */
	public function sanitize_settings($form, $data, $args)
	{
		if (! isset($data['settings'][self::SETTINGS_KEY])) {
			return $form;
		}

		$input = $data['settings'][self::SETTINGS_KEY];

		$form['settings'][self::SETTINGS_KEY] = array(
			'enabled'        => ! empty($input['enabled']) ? 1 : 0,
			'bot_token'      => isset($input['bot_token']) ? sanitize_text_field($input['bot_token']) : '',
			'channel_id'     => isset($input['channel_id']) ? sanitize_text_field($input['channel_id']) : '',
			'custom_message' => isset($input['custom_message']) ? sanitize_textarea_field($input['custom_message']) : '',
		);

		return $form;
	}

	/* ---------------------------------------------------------------------
	 * Settings accessors
	 * ------------------------------------------------------------------ */

	/**
	 * Pull the Telegram settings out of decoded form data, with defaults.
	 */
	public static function get_settings_from_form_data($form_data)
	{
		$settings = $form_data['settings'][self::SETTINGS_KEY] ?? array();
		$settings = is_array($settings) ? $settings : array();

		return wp_parse_args($settings, array(
			'enabled'        => 0,
			'bot_token'      => '',
			'channel_id'     => '',
			'custom_message' => '',
		));
	}

	/**
	 * Fetch the saved Telegram settings for a form.
	 */
	private function get_settings($form_id)
	{
		if (! function_exists('wpforms') || ! wpforms()->obj('form')) {
			return self::get_settings_from_form_data(array());
		}

		$form = wpforms()->obj('form')->get($form_id);

		if (! $form || empty($form->post_content)) {
			return self::get_settings_from_form_data(array());
		}

		return self::get_settings_from_form_data(wpforms_decode($form->post_content));
	}

	/* ---------------------------------------------------------------------
	 * Delivery
	 * ------------------------------------------------------------------ */

	/**
	 * Send the submitted entry to Telegram, if enabled and configured.
	 *
	 * @param array $fields  Processed fields, keyed by field ID.
	 * @param array $entry   Raw entry data.
	 * @param int   $form_id Form ID.
	 */
	public function send_telegram($fields, $entry, $form_id)
	{
		if (! $this->is_enabled() || empty($fields)) {
			return;
		}

		$settings = $this->get_settings($form_id);

		if (empty($settings['enabled']) || empty($settings['bot_token']) || empty($settings['channel_id'])) {
			return;
		}

		$message = $this->format_message($fields, $settings['custom_message'], ! empty($entry['id']) ? $entry['id'] : 0);

		$this->queue_delivery($settings['bot_token'], $settings['channel_id'], $message);
	}

	/**
	 * Queue one Telegram delivery on WPForms' own background task queue —
	 * see the same note on Webhooks::queue_delivery() for why.
	 *
	 * @param string $bot_token  Telegram bot token.
	 * @param string $channel_id Telegram chat/channel ID.
	 * @param string $message    Formatted message text.
	 */
	private function queue_delivery($bot_token, $channel_id, $message)
	{
		$action_id = null;

		if (function_exists('wpforms') && wpforms()->obj('tasks')) {
			$action_id = wpforms()->obj('tasks')
				->create(self::DELIVER_ACTION)
				->async()
				->params($bot_token, $channel_id, $message)
				->register();
		}

		if (empty($action_id)) {
			// Task queue unavailable — send inline.
			$this->dispatch($bot_token, $channel_id, $message);
		}
	}

	/**
	 * Process one queued Telegram delivery.
	 *
	 * @param int $meta_id Task meta ID.
	 */
	public function process_delivery($meta_id)
	{
		$task_meta = new \WPForms\Tasks\Meta();
		$meta      = $task_meta->get((int) $meta_id);

		if (empty($meta) || ! is_array($meta->data) || count($meta->data) !== 3) {
			return;
		}

		list($bot_token, $channel_id, $message) = $meta->data;

		$this->dispatch($bot_token, $channel_id, $message);
	}

	/**
	 * Build the HTML-formatted Telegram message for a submission — form
	 * fields keyed by their label, plus a custom message and entry meta.
	 */
	private function format_message($fields, $custom_message, $entry_id)
	{
		$message = '';

		if (! empty($custom_message)) {
			$message .= '<b>' . esc_html($custom_message) . '</b>' . "\n\n";
		}

		foreach ($fields as $field) {
			$label = ! empty($field['name']) ? $field['name'] : sprintf(
				/* translators: %s: field ID. */
				__('Field #%s', 'formrio-addons-for-wpforms'),
				isset($field['id']) ? $field['id'] : ''
			);

			$value = isset($field['value']) ? $field['value'] : '';
			$value = is_array($value) ? implode(', ', $value) : (string) $value;

			$message .= '<b>' . esc_html($label) . ':</b> ' . esc_html($value) . "\n";
		}

		$message .= "\n<i>";
		$message .= '📝 ' . __('Entry ID', 'formrio-addons-for-wpforms') . ': ' . absint($entry_id) . "\n";
		$message .= '⏰ ' . __('Submitted', 'formrio-addons-for-wpforms') . ': ' . current_time('F j, Y @ g:i a') . "\n";
		$message .= '</i>';

		return $message;
	}

	/**
	 * Send one message via the Telegram Bot API.
	 *
	 * @param string $bot_token  Telegram bot token.
	 * @param string $channel_id Telegram chat/channel ID.
	 * @param string $message    HTML-formatted message text.
	 *
	 * @return array|\WP_Error The wp_remote_post() result, or a WP_Error for missing params.
	 */
	private function dispatch($bot_token, $channel_id, $message)
	{
		if (empty($bot_token) || empty($channel_id) || empty($message)) {
			return new \WP_Error('fawpf_telegram_missing_params', __('Missing bot token, channel ID, or message.', 'formrio-addons-for-wpforms'));
		}

		return wp_remote_post(
			self::API_BASE_URL . $bot_token . '/sendMessage',
			array(
				'timeout'   => 15,
				'sslverify' => true,
				'body'      => array(
					'chat_id'                  => $channel_id,
					'text'                     => $message,
					'parse_mode'               => 'HTML',
					'disable_web_page_preview' => true,
				),
			)
		);
	}

	/* ---------------------------------------------------------------------
	 * AJAX: Send Test Message
	 * ------------------------------------------------------------------ */

	public function ajax_test()
	{
		if (! check_ajax_referer('fawpf', 'nonce', false)) {
			wp_send_json_error(array('message' => __('Invalid nonce.', 'formrio-addons-for-wpforms')));
		}

		if (! current_user_can('manage_options')) {
			wp_send_json_error(array('message' => __('You do not have permission to do this.', 'formrio-addons-for-wpforms')));
		}

		$bot_token      = ! empty($_POST['bot_token']) ? sanitize_text_field(wp_unslash($_POST['bot_token'])) : '';
		$channel_id     = ! empty($_POST['channel_id']) ? sanitize_text_field(wp_unslash($_POST['channel_id'])) : '';
		$custom_message = ! empty($_POST['custom_message']) ? sanitize_textarea_field(wp_unslash($_POST['custom_message'])) : '';

		if (empty($bot_token) || empty($channel_id)) {
			wp_send_json_error(array('message' => __('Please enter both a Bot Token and a Channel ID first.', 'formrio-addons-for-wpforms')));
		}

		$test_fields = array(
			array(
				'name'  => __('Name', 'formrio-addons-for-wpforms'),
				'value' => __('Jane Doe', 'formrio-addons-for-wpforms'),
			),
			array(
				'name'  => __('Email', 'formrio-addons-for-wpforms'),
				'value' => 'jane@example.com',
			),
		);

		$message  = $this->format_message($test_fields, $custom_message, 0);
		$response = $this->dispatch($bot_token, $channel_id, $message);

		if (is_wp_error($response)) {
			wp_send_json_error(array('message' => $response->get_error_message()));
		}

		$body = json_decode(wp_remote_retrieve_body($response), true);

		if (empty($body['ok'])) {
			wp_send_json_error(array(
				'message' => ! empty($body['description']) ? $body['description'] : __('Telegram rejected the request.', 'formrio-addons-for-wpforms'),
			));
		}

		wp_send_json_success(array(
			'message' => __('Test message sent — check your Telegram chat.', 'formrio-addons-for-wpforms'),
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

Telegram::instance();
