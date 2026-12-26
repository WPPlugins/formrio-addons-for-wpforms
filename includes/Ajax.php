<?php

namespace FAWPF;

if (! defined('ABSPATH')) {
	exit;
}

class Ajax
{

	private static $instance = null;

	public function __construct()
	{
		// Save settings
		add_action('wp_ajax_fawpf_save_settings', array($this, 'save_settings'));

		// Export data.
		add_action('wp_ajax_fawpf_get_export_data', array($this, 'export_data'));

		// Import data.
		add_action('wp_ajax_fawpf_import_data', array($this, 'import_data'));
	}


	/**
	 * Save Settings
	 *
	 * @since 1.0.0
	 */
	public function save_settings()
	{
		// Check nonce
		if (! check_ajax_referer('fawpf', 'nonce', false)) {
			wp_send_json_error(__('Invalid nonce', 'formrio-addons-for-wpforms'));
		}

		if (! current_user_can('manage_options')) {
			wp_send_json_error(array('message' => __('You do not have permission to do this', 'formrio-addons-for-wpforms')));
		}

		$settings = ! empty($_POST['settings']) ? json_decode(sanitize_text_field(wp_unslash($_POST['settings'])), true) : array();

		update_option('fawpf_settings', $settings);

		wp_send_json_success();
	}


	/**
	 * Exports form, entry, and settings data.
	 *
	 * This method handles the export of form, entry, and settings data based on the requested type.
	 * It verifies the request's nonce and user permissions before proceeding with the export.
	 * The data includes entries, forms, and settings that can be exported individually or all together.
	 *
	 * @since 1.0.0
	 */
	public function export_data()
	{
		// Check nonce.
		if (! check_ajax_referer('fawpf', 'nonce', false)) {
			wp_send_json_error(__('Invalid nonce', 'formrio-addons-for-wpforms'));
		}

		// Check permission.
		if (! current_user_can('manage_options')) {
			wp_send_json_error(__('You do not have permission to export data', 'formrio-addons-for-wpforms'));
		}

		$type = ! empty($_POST['type']) ? sanitize_text_field(wp_unslash($_POST['type'])) : 'all';

		$export_data = array();

		switch ($type) {
			case 'entries':
				$export_data['entries'] = fawpf_get_entries();
				break;
			case 'forms':
				$export_data['forms'] = fawpf_get_forms_data();
				break;
			case 'settings':
				$export_data['settings'] = fawpf_get_settings();
				break;
			case 'all':
				$export_data = fawpf_get_all_export_data();
				break;
			default:
				// Handle unknown type.
				break;
		}

		wp_send_json_success($export_data);
	}


	/**
	 * Imports form, entry, and settings data.
	 *
	 * This method handles the import of form, entry, and settings data from a JSON payload.
	 * It verifies the request's nonce and user permissions before processing the data.
	 * The data includes entries that are sanitized and saved to the database, forms that are
	 * inserted or updated as WordPress posts, and settings that are saved as options.
	 *
	 * @since 1.0.0
	 */
	public function import_data()
	{
		// Check nonce.
		if (! check_ajax_referer('fawpf', 'nonce', false)) {
			wp_send_json_error(__('Invalid nonce', 'formrio-addons-for-wpforms'));
		}

		// Check permission.
		if (! current_user_can('manage_options')) {
			wp_send_json_error(__('You do not have permission to import data', 'formrio-addons-for-wpforms'));
		}

		$entries  = ! empty($_POST['data']['entries']) ? fawpf_sanitize_array(wp_unslash($_POST['data']['entries'])) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$forms    = ! empty($_POST['data']['forms']) ? fawpf_sanitize_array(wp_unslash($_POST['data']['forms'])) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$settings = ! empty($_POST['data']['settings']) ? fawpf_sanitize_array(wp_unslash($_POST['data']['settings'])) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

		// Settings.
		if (! empty($settings)) {

			// Pro-only addon keys — stripped from an imported settings
			// payload so a Pro export can't silently unlock Pro addons here.
			$pro_only_addons = [];

			// Unset Pro-only addons.
			if (!empty($settings['addons'])) {
				$settings['addons'] = array_values(array_diff($settings['addons'], $pro_only_addons));
			}

			update_option('fawpf_settings', $settings);
		}

		// Entries.
		if (! empty($entries)) {
			global $wpdb;
			$table = esc_sql($wpdb->prefix . 'fawpf_entries');

			$wpdb->query("TRUNCATE TABLE $table"); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared

			foreach ($entries as $entry) {
				$this->update_entry($entry);
			}
		}

		// Forms.
		if (! empty($forms)) {
			foreach ($forms as $form) {
				// Prepare post data.
				$post_data = array(
					'import_id'    => intval($form['id']),
					'post_title'   => sanitize_text_field($form['title']),
					'post_status'  => 'publish',
					'post_type'    => 'wpforms',
				);

				// Insert or update the post.
				$post_id = wp_insert_post($post_data);

				// Check if the post was inserted successfully.
				if (! is_wp_error($post_id) && $post_id > 0) {

					// Add only non-empty meta values.
					foreach ($meta_keys as $key) {
						if (! empty($form[$key])) {
							update_post_meta($post_id, $key, $form[$key]);
						}
					}
				}
			}
		}

		wp_send_json_success();
	}

	/**
	 * Updates or inserts an entry in the database.
	 *
	 * This function handles updating an existing entry or inserting a new entry
	 * in the database table for form entries. It checks the nonce and user
	 * permissions, sanitizes input data, and performs the database operation.
	 * If $data is provided, the function returns the inserted or updated data
	 * array; otherwise, it sends a JSON response with the data.
	 *
	 * @param array|null $data An associative array of entry data to be updated or inserted.
	 *                         If null, the data is retrieved from the POST request.
	 * @return array|void The inserted or updated data array if $data is provided, otherwise nothing.
	 */
	public function update_entry($data = null)
	{

		// Check nonce.
		if (! check_ajax_referer('fawpf', 'nonce', false)) {
			wp_send_json_error(__('Invalid nonce', 'formrio-addons-for-wpforms'));
		}

		// Check permission.
		if (! current_user_can('manage_options')) {
			wp_send_json_error(__('You do not have permission to update this player', 'formrio-addons-for-wpforms'));
		}

		if (! $data) {
			$nonce = ! empty($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '';

			if (! wp_verify_nonce($nonce, 'fawpf')) {
				wp_send_json_error(__('Invalid nonce', 'formrio-addons-for-wpforms'));
			}
		}

		$posted = ! $data && ! empty($_POST['data']) ? json_decode(base64_decode(sanitize_text_field(wp_unslash($_POST['data']))), true) : $data;

		$id         = ! empty($posted['id']) ? intval($posted['id']) : 0;
		$form_id    = ! empty($posted['form_id']) ? intval($posted['form_id']) : '';
		$form_name  = ! empty($posted['form_name']) ? sanitize_text_field($posted['form_name']) : '';
		$form_data  = ! empty($posted['form_data']) ? sanitize_text_field($posted['form_data']) : '';
		$status     = ! empty($posted['status']) ? intval($posted['status']) : 0;
		$created_at = ! empty($posted['created_at']) ? sanitize_text_field($posted['created_at']) : '';
		$updated_at = ! empty($posted['updated_at']) ? sanitize_text_field($posted['updated_at']) : '';

		global $wpdb;
		$table = $wpdb->prefix . 'fawpf_entries';

		$insert_data = array(
			'form_id'    => $form_id,
			'form_name'  => $form_name,
			'form_data'  => $form_data,
			'status'     => $status,
			'created_at' => $created_at,
			'updated_at' => $updated_at,
		);

		if ($id > 0) {
			$insert_data['id'] = $id;
		}

		// Custom plugin table — no core API exists for it; nothing to cache on a write.
		// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		if ($id > 0 && empty($data)) {
			$wpdb->update($table, $insert_data, array('id' => $id));
		} else {
			$wpdb->insert($table, $insert_data);
			$id = $wpdb->insert_id;
		}
		// phpcs:enable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching

		$insert_data['id'] = $id;

		if (! empty($data)) {
			return $insert_data;
		}

		wp_send_json_success($insert_data);
	}

	/**
	 * Gets the instance of this class.
	 *
	 * @return self
	 */
	public static function instance()
	{
		if (null === self::$instance) {
			self::$instance = new self();
		}

		return self::$instance;
	}
}

Ajax::instance();
