<?php

namespace FAWPF;

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Class Install
 */
class Install
{

	/**
	 * Plugin activation stuffs
	 *
	 * @since 1.0.0
	 */
	public static function activate()
	{
		self::create_tables();
		self::create_default_data();
	}

	private static function create_tables()
	{
		global $wpdb;

		$wpdb->hide_errors();

		require_once(ABSPATH . 'wp-admin/includes/upgrade.php');

		$charset_collate = $wpdb->get_charset_collate();

		$tables = [
			"CREATE TABLE IF NOT EXISTS {$wpdb->prefix}fawpf_entries (
				id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
				form_id bigint(20) unsigned NOT NULL,
				form_name text(20) NOT NULL,
				form_data longtext NOT NULL,
				status int(10) NOT NULL DEFAULT 0,
				created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
				updated_at datetime NOT NULL,
				PRIMARY KEY (id),
				KEY form_id (form_id)
			) $charset_collate;"
		];

		foreach ($tables as $table) {
			dbDelta($table);
		}
	}

	/**
	 * Create plugin settings default data
	 *
	 * @since 1.0.0
	 */
	private static function create_default_data()
	{
		if (! get_option('fawpf_version')) {
			update_option('fawpf_version', FAWPF_VERSION);
		}

		if (! get_option('fawpf_db_version')) {
			update_option('fawpf_db_version', FAWPF_DB_VERSION);
		}

		if (! get_option('fawpf_install_time')) {
			update_option('fawpf_install_time', current_time('mysql'));
		}
	}
}
