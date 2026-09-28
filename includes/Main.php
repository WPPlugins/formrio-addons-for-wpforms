<?php

namespace FAWPF;

if (! defined('ABSPATH')) {
    exit;
}

final class Main
{

    /**
     * The single instance of the class.
     *
     * @var   Main
     * @since 1.0.0
     */
    protected static $instance = null;

    /**
     * Main constructor.
     */
    public function __construct()
    {

        if (! $this->check_environment()) {
            return;
        }

        $this->includes();
        $this->init_hooks();

        do_action('fawpf_loaded');
    }

    private function check_environment()
    {
        $environment = true;

        if (! class_exists('WPForms')) {
            $environment = false;

            if (is_admin()) {
                add_action('admin_notices', [$this, 'missing_plugin_notice']);
            }
        }

        return $environment;
    }

    public function is_wpforms_installed($basename)
    {
        if (! function_exists('get_plugins')) {
            include_once ABSPATH . '/wp-admin/includes/plugin.php';
        }

        $installed_plugins = get_plugins();

        return isset($installed_plugins[$basename]);
    }

    /**
     * Include required core files used in admin and on the frontend.
     *
     * @return void
     * @since  1.0.0
     */
    public function includes()
    {
        include_once FAWPF_INCLUDES . '/functions.php';

        if (is_admin()) {
            include_once FAWPF_INCLUDES . '/Admin.php';
        }

        include_once FAWPF_INCLUDES . '/Enqueue.php';
        include_once FAWPF_INCLUDES . '/Ajax.php';
        include_once FAWPF_INCLUDES . '/Entries.php';
        include_once FAWPF_INCLUDES . '/Iban.php';

        // Addon registry
        include_once FAWPF_INCLUDES . '/Addons.php';
    }

    /**
     * Hook into actions and filters.
     *
     * @since 1.0.0
     */
    private function init_hooks()
    {
        add_action('admin_notices', [$this, 'print_notices'], 15);

        // Plugin action links
        add_filter('plugin_action_links_' . plugin_basename(FAWPF_FILE), [$this, 'plugin_action_links']);
        
        // Add a custom group before Fancy Fields.
        add_filter('wpforms_builder_fields_buttons', [$this, 'register_group'], 99);
    }

    public function plugin_action_links($actions)
    {
        $actions['fawpf_settings'] = sprintf('<a target="_blank" href="%s" style="color:#1E62B9; font-weight: 600;">%s</a>', admin_url('admin.php?page=fawpf'), esc_html__('Settings', 'formrio-addons-for-wpforms'));
        // $actions['fawpf_docs']     = sprintf('<a target="_blank" href="#" style="color:#1E62B9; font-weight: 600;">%s</a>', esc_html__('Docs', 'formrio-addons-for-wpforms'));
        $actions['fawpf_support']  = sprintf('<a target="_blank" href="https://wordpress.org/support/plugin/formrio-addons-for-wpforms" style="color:#1E62B9; font-weight: 600;">%s</a>', esc_html__('Support', 'formrio-addons-for-wpforms'));

        return $actions;
    }

    
    public function register_group($groups)
    {

        // Preserve any fields WPForms may have already put into this group.
        $existing_fields = $groups['fawpf_addons']['fields'] ?? [];

        $fawpf_group = [
            'group_name' => esc_html__('Formrio Addons for WPForms', 'formrio-addons-for-wpforms'),
            'fields'     => $existing_fields,
            'icon'       => 'fa-plug',
            'order'      => 15,
        ];

        unset($groups['fawpf_addons']);

        $reordered = [];

        foreach ($groups as $key => $group) {
            $reordered[$key] = $group;

            if ($key === 'standard') {
                $reordered['fawpf_addons'] = $fawpf_group;
            }
        }

        // No "standard" group present? Just append at the end.
        if (! isset($reordered['fawpf_addons'])) {
            $reordered['fawpf_addons'] = $fawpf_group;
        }

        return $reordered;
    }

    public function add_notice($class, $message)
    {

        $notices = get_option(sanitize_key('fawpf_addons_notices'), []);
        if (is_string($message) && is_string($class) && ! wp_list_filter($notices, array('message' => $message))) {

            $notices[] = array(
            'message' => $message,
            'class'   => $class,
            );

            update_option(sanitize_key('fawpf_addons_notices'), $notices);
        }
    }

    /**
     * Prince admin notice
     *
     * @return void
     * @since  1.0.0
     */
    public function print_notices()
    {
        $notices = get_option(sanitize_key('fawpf_addons_notices'), []);

        foreach ($notices as $notice) { ?>
            <div class="notice notice-large is-dismissible fawpf-admin-notice notice-<?php echo esc_attr($notice['class']); ?>">
            <?php echo esc_html($notice['message']); ?>
            </div>
            <?php
        }

        // Clear the queue only after all notices have been printed.
        if ($notices) {
            update_option(sanitize_key('fawpf_addons_notices'), []);
        }
    }

    public function missing_plugin_notice()
    {

        if (! current_user_can('activate_plugins')) {
            return;
        }

        $wpforms = 'wpforms-lite/wpforms.php';

        if ($this->is_wpforms_installed($wpforms)) {
            $activation_url = wp_nonce_url('plugins.php?action=activate&amp;plugin=' . $wpforms . '&amp;plugin_status=all&amp;paged=1&amp;s', 'activate-plugin_' . $wpforms);

            $message = '<strong>Formrio Addons for WPForms </strong> requires <strong>WPForms</strong> plugin to be active. Please activate WPForms to continue.';

            $button_text = 'Activate WPForms';
        } else {

            $activation_url = wp_nonce_url(self_admin_url('update.php?action=install-plugin&plugin=wpforms-lite'), 'install-plugin_wpforms-lite');

            $message     = '<strong>Formrio Addons for WPForms</strong> requires <strong>WPForms</strong> plugin to be installed and activated. Please install WPForms to continue.';
            $button_text = 'Install WPForms';
        }

        $button = '<p><a href="' . esc_url($activation_url) . '" class="button-primary">' . esc_html($button_text) . '</a></p>';

        printf(
            '<div class="error"><p>%1$s</p>%2$s</div>',
            wp_kses_post($message),
            wp_kses_post($button)
        );
    }

    /**
     * Main Instance.
     *
     * Ensures only one instance of Main is loaded or can be loaded.
     *
     * @return Main - Main instance.
     * @since  1.0.0
     * @static
     */
    public static function instance()
    {

        if (is_null(self::$instance)) {
            self::$instance = new self();
        }

        return self::$instance;
    }
}

//kickoff fawpf
if (! function_exists('fawpf')) {
    function fawpf()
    {
        return Main::instance();
    }
}

fawpf();
