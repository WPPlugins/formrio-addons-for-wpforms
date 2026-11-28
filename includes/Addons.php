<?php

namespace FAWPF;

if (! defined('ABSPATH')) {
	exit;
}

class Addons
{

	private static $instance = null;

	private $active_addons;

	public function __construct()
	{
		// Single flat list — the real defaults live in fawpf_get_settings()
		$this->active_addons = fawpf_get_settings('addons', []);

		// Load addon field classes AFTER the `init` action. WPForms fires its
		// own `wpforms_loaded` on `plugins_loaded`, which is before `init`; our
		// addon constructors call `esc_html__()` for their field labels, and
		// translations requested before `init` trigger the
		// `_load_textdomain_just_in_time` notice added in WP 6.7.
		add_action('init', [$this, 'include_fields']);
	}

	public function include_fields()
	{
		$fields = $this->get_fields_map();

		foreach ($fields as $item) {

			if (! empty($item['isPro'])) {
				continue;
			}

			if ($this->is_active($item['key'])) {
				$file = FAWPF_INCLUDES . '/addons/' . $item['key'] . '.php';

				if (file_exists($file)) {
					include_once $file;
				}
			}
		}
	}

	public function is_active($field)
	{
		return in_array($field, $this->active_addons);
	}

	public function get_fields_map()
	{
		$fields = [
			[
				'key'   => 'address',
				'title' => 'Address',
			],
			[
				'key'   => 'simple-captcha',
				'title' => 'Simple Captcha',
			],
			[
				'key'   => 'dynamic-text',
				'title' => 'Dynamic Text',
			],
			[
				'key'   => 'country-list',
				'title' => 'Country List',
			],
			[
				'key'   => 'phone',
				'title' => 'Phone',
			],
			[
				'key'   => 'restrict-date',
				'title' => 'Restrict Date',
			],
			[
				'key'   => 'date-time',
				'title' => 'Date Time',
			],
			[
				'key'   => 'star-rating',
				'title' => 'Star Rating',
			],
			[
				'key'   => 'yes-no',
				'title' => 'Yes/No',
			],
			[
				'key'   => 'honeypot',
				'title' => 'Honeypot',
			],
			[
				'key'   => 'hidden-field',
				'title' => 'Hidden Field',
			],
			[
				'key'   => 'section-divider',
				'title' => 'Section Divider',
			],
			[
				'key'   => 'iban',
				'title' => 'IBAN',
			],
			[
				'key'   => 'website-url',
				'title' => 'Website URL',
			],
			[
				'key'   => 'file-upload',
				'title' => 'File Upload',
			],
			[
				'key'   => 'webhooks',
				'title' => 'Webhooks',
			],
			[
				'key'   => 'telegram',
				'title' => 'Telegram',
			],
		];

		return apply_filters('fawpf_fields_map', $fields);
	}

	public static function instance()
	{
		if (null === self::$instance) {
			self::$instance = new self;
		}

		return self::$instance;
	}
}

Addons::instance();
