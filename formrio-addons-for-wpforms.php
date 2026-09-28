<?php

/**
 * Plugin Name: Formrio Addons for WPForms
 * Plugin URI: https://wordpress.org/plugins/formrio-addons-for-wpforms/
 * Description: All-in-one enhancement suite to supercharge WPForms.
 * Version:     1.0.0
 * Author:      Ataur Rahman
 * Author URI:  https://profiles.wordpress.org/ataurwp/
 * License: GPLv2
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: formrio-addons-for-wpforms
 * Domain Path: /languages/
 *
 */

// don't call the file directly
if (! defined('ABSPATH')) {
	exit();
}

/** define constants */
define( 'FAWPF_VERSION', '1.0.0' );
define('FAWPF_DB_VERSION', '1.0.0');
define('FAWPF_FILE', __FILE__);
define('FAWPF_PATH', dirname(FAWPF_FILE));
define('FAWPF_INCLUDES', FAWPF_PATH . '/includes');
define('FAWPF_VENDOR', FAWPF_PATH . '/vendor');
define('FAWPF_URL', plugins_url('', FAWPF_FILE));
define('FAWPF_ASSETS', FAWPF_URL . '/assets');

/*
* The code that runs during plugin activation
*
* @since 1.0.0
*/
register_activation_hook(FAWPF_FILE, function () {

	if (! class_exists('FAWPF\Install')) {
		require_once FAWPF_INCLUDES . '/Install.php';
	}

	FAWPF\Install::activate();
});


/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 *
 * @since 1.0.0
 */
add_action('plugins_loaded', function () {
	include_once FAWPF_INCLUDES . '/Main.php';
});
