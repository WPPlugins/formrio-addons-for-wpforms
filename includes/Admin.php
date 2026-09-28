<?php

namespace FAWPF;

if (! defined('ABSPATH')) {
	exit;
}


class Admin
{

	private static $instance = null;

	/**
	 * Constructor.
	 *
	 * Adds actions to hooks to register the submenu and update the plugin.
	 *
	 * @since 1.0.0
	 */
	public function __construct()
	{
		// Add Formrio Addons submenu to WPForms main menu.
		add_action('admin_menu', array($this, 'add_submenu_page'), 10);
	}

	/**
	 * Adds submenus to the WPForms menu.
	 *
	 * Uses add_submenu_page()'s native $position argument to insert the page
	 * right before WPForms' "Form Templates" submenu, instead of re-ordering
	 * the global $submenu afterwards.
	 *
	 * @return void
	 */
	public function add_submenu_page()
	{
		global $submenu;

		// WPForms registers its menus at priority 9, so by the time this runs
		// (priority 10) "wpforms-templates" is already in the submenu list.
		// Native $position inserts the page right before it.
		$position = null;

		if (! empty($submenu['wpforms-overview'])) {
			foreach ($submenu['wpforms-overview'] as $index => $item) {
				if (isset($item[2]) && $item[2] === 'wpforms-templates') {
					$position = $index;
					break;
				}
			}
		}

		add_submenu_page(
			'wpforms-overview',
			__('Formrio Addons for WPForms', 'formrio-addons-for-wpforms'),
			sprintf(
				'%1$s <span class="wpforms-menu-new">&nbsp;%2$s</span>',
				__('Formrio Addons', 'formrio-addons-for-wpforms'),
				esc_html__('FAWPF!', 'formrio-addons-for-wpforms')
			),
			'manage_options',
			'fawpf',
			array($this, 'render_admin_page'),
			$position
		);


		do_action('fawpf_sub_menu');
	}

	/**
	 * Renders the Formrio Addons for WPForms admin page.
	 *
	 * @since 1.0.0
	 */
	public function render_admin_page()
	{
		do_action('fawpf_before_render_dashboard');

		echo '<div id="fawpf-dashboard" class="fawpf-dashboard"></div>';

		do_action('fawpf_after_render_dashboard');
	}

	/**
	 * Gets the instance of the class.
	 *
	 * This method is part of the Singleton pattern and ensures that only one instance
	 * of the class is ever created. If the instance does not exist, it creates the
	 * instance. If the instance does exist, it returns the existing instance.
	 *
	 * @since 1.0.0
	 *
	 * @return Admin The instance of the class.
	 */
	public static function instance()
	{
		if (null === self::$instance) {
			self::$instance = new self();
		}

		return self::$instance;
	}
}

Admin::instance();
