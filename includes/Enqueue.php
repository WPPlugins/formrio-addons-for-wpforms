<?php

namespace FAWPF;

if (! defined('ABSPATH')) {
	exit;
}

class Enqueue
{

	private static $instance = null;

	public function __construct()
	{
		// Frontend assets
		add_action('wp_enqueue_scripts', array($this, 'frontend_assets'));

		// Keep the main frontend script at the end of the print queue.
		add_action('wp_footer', array($this, 'frontend_script_last'), 19);

		// Admin assets
		add_action('admin_enqueue_scripts', array($this, 'admin_assets'));

		// Builder assets
		add_action('wpforms_builder_enqueues', array($this, 'builder_assets'));
	}

	/**
	 * Enqueue frontend assets.
	 *
	 * @since 1.0.0
	 */
	public function frontend_assets()
	{

		// Styles
		wp_register_style('fawpf-select2', FAWPF_ASSETS . '/vendor/select2/select2.min.css', array(), '4.1.0');
		wp_register_style('fawpf-frontend', FAWPF_ASSETS . '/css/frontend.css', array(), FAWPF_VERSION);
		wp_register_style('fawpf-swal', FAWPF_URL . '/assets/vendor/sweetalert2/sweetalert2.min.css', array('fawpf-frontend'), '11.26.25');

		// Scripts
		wp_register_script('fawpf-select2', FAWPF_ASSETS . '/vendor/select2/select2.min.js', array('jquery'), '4.1.0', true);
		wp_register_script('fawpf-swal', FAWPF_URL . '/assets/vendor/sweetalert2/sweetalert2.min.js', array('jquery'), '11.26.25', true);

		wp_register_script(
			'fawpf-frontend',
			FAWPF_ASSETS . '/js/frontend.js',
			array(
				'jquery',
				'wp-util',
			),
			FAWPF_VERSION,
			true
		);

		// wp_enqueue_script('fawpf-frontend');

		wp_localize_script('fawpf-frontend', 'fawpf', $this->get_localize_data());

		do_action('fawpf_frontend_script_registered');
	}

	/**
	 * Enqueue admin assets.
	 *
	 * @since 1.0.0
	 */
	public function admin_assets($hook)
	{

		// Styles
		$style_deps = array('wp-components');

		// Styles
		wp_enqueue_style('fawpf-swal', FAWPF_URL . '/assets/vendor/sweetalert2/sweetalert2.min.css', array(), '11.26.25');
		wp_enqueue_style('fawpf-admin', FAWPF_URL . '/assets/css/admin.css', $style_deps, FAWPF_VERSION);

		// Scripts
		wp_enqueue_script('fawpf-swal', FAWPF_URL . '/assets/vendor/sweetalert2/sweetalert2.min.js', array('jquery'), '11.26.25', true);

		// Default dependencies
		$deps = array(
			'wp-element',
			'wp-components',
			'jquery',
			'wp-util',
			'wp-i18n',
		);

		wp_enqueue_script('fawpf-admin', FAWPF_URL . '/assets/js/admin.js', $deps, FAWPF_VERSION, true);

		wp_localize_script('fawpf-admin', 'fawpf', $this->get_localize_data($hook));

		// Entries page dependencies
		if ('contact_page_fawpf-entries' == $hook || false !== strpos($hook, '_page_fawpf-entries')) {
			wp_enqueue_script('fawpf-entries', FAWPF_URL . '/assets/js/entries.js', array('fawpf-admin'), FAWPF_VERSION, true);
		}

		// Dashboard page dependencies
		if ('wpforms_page_fawpf' == $hook || false !== strpos($hook, '_page_fawpf')) {
			wp_enqueue_script('fawpf-dashboard', FAWPF_URL . '/assets/js/dashboard.js', array('fawpf-admin'), FAWPF_VERSION, true);
		}


		do_action('fawpf_admin_assets_registered');
	}

	/**
	 * Enqueue builder assets.
	 *
	 * @since 1.0.0
	 */
	public function builder_assets($hook)
	{
		wp_enqueue_style('fawpf-builder', FAWPF_URL . '/assets/css/builder.css', array(), time());

		wp_enqueue_script('fawpf-builder', FAWPF_URL . '/assets/js/builder.js', array('jquery', 'wp-element', 'wp-i18n'), time(), true);
	}

	/**
	 * Re-queue the main frontend script so it prints after all of its
	 * runtime dependencies (intlTelInput, mask, countrySelect, datetimepicker,
	 * etc.). Those vendor handles are enqueued per-addon on `wpforms_frontend_js`,
	 * which runs before this hook (wp_footer priority 15 vs 19), and WordPress
	 * prints footer scripts at wp_footer priority 20.
	 *
	 * @since 1.0.0
	 */
	public function frontend_script_last()
	{
		if (is_admin()) {
			return;
		}

		$wp_scripts = wp_scripts();

		// Not enqueued? Nothing to reorder.
		if (! in_array('fawpf-frontend', $wp_scripts->queue, true)) {
			return;
		}

		$wp_scripts->dequeue('fawpf-frontend');
		$wp_scripts->enqueue('fawpf-frontend');
	}

	public function get_localize_data($hook = null)
	{

		$data = array(
			'homeUrl'    => home_url(),
			'ajaxUrl'    => admin_url('admin-ajax.php'),
			'pluginUrl'  => FAWPF_URL,
			'nonce'      => wp_create_nonce('fawpf'),
			'isPro'      => '',
			'upgradeUrl' => '',
		);

		if (is_admin()) {
			$data['adminUrl'] = admin_url();

			// Settings data
			$data['settings'] = fawpf_get_settings();

			// Entries page data
			$data['forms'] = fawpf_get_forms();
		}

		return apply_filters('fawpf_localize_data', $data, $hook);
	}

	public static function instance()
	{
		if (null === self::$instance) {
			self::$instance = new self();
		}

		return self::$instance;
	}
}

Enqueue::instance();
