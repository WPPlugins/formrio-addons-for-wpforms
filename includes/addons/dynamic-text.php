<?php

namespace FAWPF;

// Prevent direct access.
if (! defined('ABSPATH')) {
	exit;
}

/**
 * Dynamic Text field class.
 */
class FAWPF_Field_Dynamic_Text extends \WPForms_Field
{
	/* @var string */
	protected static $instance;

	/**
	 * Primary class constructor.
	 */
	public function init()
	{
		// Define field type information.
		$this->name  = esc_html__('Dynamic Text', 'formrio-addons-for-wpforms');
		$this->type  = 'fawpf_dynamic_text';
		$this->icon  = 'fa-text-width';
		$this->order = 200;
		$this->group = 'fawpf_addons';

		// Add field properties.
		add_filter('wpforms_field_properties_fawpf_dynamic_text', [$this, 'field_properties'], 5, 3);

		// Frontend CSS.
		add_action('wpforms_frontend_css', [$this, 'frontend_css']);
		// Frontend JS.
		add_action('wpforms_frontend_js', [$this, 'frontend_js']);
	}

	/**
	 * Field options inside the builder.
	 */
	public function field_options($field)
	{

		// Basic field options.
		$this->field_option('basic-options', $field, array('markup' => 'open'));
		$this->field_option('label', $field);

		// description
		$this->field_option('description', $field);

		// Visibility
		$formats = array(
			'show' 		=> esc_html__('Show', 'formrio-addons-for-wpforms'),
			'hidden'    => esc_html__('Hidden', 'formrio-addons-for-wpforms'),
			'disable'   => esc_html__('Disable', 'formrio-addons-for-wpforms'),
		);

		// Fomat label.
		$config_lavel = $this->field_element(
			'label',
			$field,
			[
				'slug'      => 'visibility',
				'value'     => esc_html__('Visibility', 'formrio-addons-for-wpforms'),
				'tooltip'   => esc_html__('Select the field visibilty.', 'formrio-addons-for-wpforms')
			],
			false
		);

		// Fomat options.
		$config_option = $this->field_element(
			'select',
			$field,
			[
				'slug'      => 'visibility',
				'value'     => !empty($field['visibility']) ? esc_attr($field['visibility']) : 'show',
				'options'   => $formats
			],
			false
		);

		$args = [
			'slug'      => 'visibility',
			'content'   => $config_lavel . $config_option,
		];

		$this->field_element('row', $field, $args);

		$options = [
			''                  => esc_html__('Select', 'formrio-addons-for-wpforms'),
			'url_param'         => esc_html__('URL GET Parameter', 'formrio-addons-for-wpforms'),
			'admin_email'       => esc_html__('Admin Email', 'formrio-addons-for-wpforms'),
			'site_url'          => esc_html__('Site URL', 'formrio-addons-for-wpforms'),
			'ip_address'        => esc_html__('IP Address', 'formrio-addons-for-wpforms'),
			'date'              => esc_html__('Date', 'formrio-addons-for-wpforms'),
			'post_id'           => esc_html__('Embedded Post/Page ID', 'formrio-addons-for-wpforms'),
			'post_title'        => esc_html__('Embedded Post/Page Title', 'formrio-addons-for-wpforms'),
			'post_url'          => esc_html__('Embedded URL', 'formrio-addons-for-wpforms'),
			'post_meta'         => esc_html__('Post Meta', 'formrio-addons-for-wpforms'),
			'referrer_url'      => esc_html__('HTTP Referrer URL', 'formrio-addons-for-wpforms'),
			'user_id'           => esc_html__('User ID', 'formrio-addons-for-wpforms'),
			'user_email'        => esc_html__('User Email', 'formrio-addons-for-wpforms'),
			'user_display_name' => esc_html__('User Display Name', 'formrio-addons-for-wpforms'),
			'user_first_name'   => esc_html__('User First Name', 'formrio-addons-for-wpforms'),
			'user_last_name'    => esc_html__('User Last Name', 'formrio-addons-for-wpforms'),
			'user_login'        => esc_html__('User Login', 'formrio-addons-for-wpforms'),
			'user_meta'         => esc_html__('User Meta', 'formrio-addons-for-wpforms'),

			'current_time'      => esc_html__('Current Time', 'formrio-addons-for-wpforms'),
			'current_timestamp' => esc_html__('Current Timestamp', 'formrio-addons-for-wpforms'),
			'current_date'      => esc_html__('Current Date', 'formrio-addons-for-wpforms'),
			'user_agent'        => esc_html__('User Agent', 'formrio-addons-for-wpforms'),
			'user_role'        	=> esc_html__('User Role', 'formrio-addons-for-wpforms'),
			'user_registered'   => esc_html__('User Registration Date', 'formrio-addons-for-wpforms'),
			'order_id'          => esc_html__('Order ID', 'formrio-addons-for-wpforms'),
			'order_total'       => esc_html__('Order Total', 'formrio-addons-for-wpforms'),
			'order_date'        => esc_html__('Order Date', 'formrio-addons-for-wpforms'),
			'order_status'      => esc_html__('Order Status', 'formrio-addons-for-wpforms'),
			'random_number'     => esc_html__('Random Number', 'formrio-addons-for-wpforms'),
			'random_string'     => esc_html__('Random String', 'formrio-addons-for-wpforms'),
			'server_host'       => esc_html__('Server Hostname', 'formrio-addons-for-wpforms'),
			'is_logged_in'      => esc_html__('Is Logged In', 'formrio-addons-for-wpforms'),
			'query_var'         => esc_html__('Query Variable', 'formrio-addons-for-wpforms'),
			'cookie'			=> esc_html__('Cookie', 'formrio-addons-for-wpforms'),
			'session'			=> esc_html__('Session', 'formrio-addons-for-wpforms'),
		];

		// Dynamic value
		$config_lavel = $this->field_element(
			'label',
			$field,
			[
				'slug'      => 'dynamic_value',
				'value'     => esc_html__('Dynamic Value', 'formrio-addons-for-wpforms'),
				'tooltip'   => esc_html__('Choose the dynamic value', 'formrio-addons-for-wpforms')
			],
			false
		);

		$config_option = $this->field_element(
			'select',
			$field,
			[
				'slug'      => 'dynamic_value',
				'value'     => !empty($field['dynamic_value']) ? esc_attr($field['dynamic_value']) : '',
				'options'   => $options,
			],
			false
		);

		$args = [
			'slug'      => 'dynamic_value',
			'content'   => $config_lavel . $config_option,
		];

		$this->field_element('row', $field, $args);

		// Dynamic key
		$config_lavel = $this->field_element(
			'label',
			$field,
			[
				'slug'      => 'dynamic_key',
				'value'     => esc_html__('Dynamic Key', 'formrio-addons-for-wpforms'),
				'tooltip'   => esc_html__('Choose the dynamic key', 'formrio-addons-for-wpforms')
			],
			false
		);

		$config_option = $this->field_element(
			'text',
			$field,
			[
				'slug'      => 'dynamic_key',
				'value'     => !empty($field['dynamic_key']) ? esc_attr($field['dynamic_key']) : '',
				'placeholder' => esc_html__('Dynamic Key', 'formrio-addons-for-wpforms'),
			],
			false
		);

		$args = [
			'slug'      => 'dynamic_key',
			'content'   => $config_lavel . $config_option,
		];

		$this->field_element('row', $field, $args);

		$this->field_option('required', $field);

		$this->field_option('basic-options', $field, array('markup' => 'close'));

		// Advanced field options.
		$this->field_option('advanced-options', $field, array('markup' => 'open'));
		$this->field_option('size', $field);
		$this->field_option('placeholder', $field);
		$this->field_option('css', $field);
		$this->field_option('label_hide', $field);
		$this->field_option('advanced-options', $field, array('markup' => 'close'));
	}

	/**
	 * Field preview inside the builder.
	 */
	public function field_preview($field)
	{

		// Label.
		$this->field_preview_option('label', $field);

		// Size (fallback to medium).
		$field['size'] = ! empty($field['size']) ? $field['size'] : 'medium';

		printf(
			'<input type="text" class="primary-input" readonly placeholder="%s" data-field="placeholder" data-size="%s">',
			! empty($field['placeholder']) ? esc_attr($field['placeholder']) : '',
			esc_attr($field['size'])
		);

		// Description.
		$this->field_preview_option('description', $field);
	}

	/**
	 * Field display on the form frontend.
	 */
	public function field_display($field, $deprecated, $form_data)
	{

		// Define data.
		$primary = $field['properties']['inputs']['primary'];

		// visibility
		$visibility = isset($field['visibility']) ? sanitize_text_field($field['visibility']) : '';

		if ($visibility === 'hidden') {
			$primary['class'][] = 'wpforms-hidden';
		}

		if ($visibility === 'disable') {
			$primary['attr']['disabled'] = 'disabled';
		}

		// dynamic value
		$dynamic_value = isset($field['dynamic_value']) ? sanitize_text_field(wp_unslash($field['dynamic_value'])) : '';
		$dynamic_value = $this->get_dynamic_value($dynamic_value);

		// Primary field.
		printf(
			'<input type="text" %s %s value="%s">',
			wpforms_html_attributes($primary['id'], $primary['class'], $primary['data'], $primary['attr']), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			esc_attr($primary['required']),
			esc_attr($dynamic_value)
		);
	}

	/**
	 * Validate field on form submit.
	 */
	public function validate($field_id, $field_submit, $form_data)
	{

		$form_id = $form_data['id'];
		$field   = $form_data['fields'][$field_id];

		// Required validation.
		if (! empty($field['required']) && empty($field_submit)) {
			wpforms()->process->errors[$form_id][$field_id] = wpforms_get_required_label();
			return;
		}
	}

	/**
	 * Format field before saving.
	 */
	public function format($field_id, $field_submit, $form_data)
	{

		if (empty($field_submit)) {
			return;
		}

		$name  = ! empty($form_data['fields'][$field_id]['label']) ? $form_data['fields'][$field_id]['label'] : '';
		$value = sanitize_text_field($field_submit);

		wpforms()->process->fields[$field_id] = array(
			'name'  => $name,
			'value' => $value,
			'id'    => absint($field_id),
			'type'  => $this->type,
		);
	}

	public function field_properties($properties, $field, $form_data)
	{

		$properties['inputs']['primary']['class'][]     = 'fawpf_dynamic_text_field';
		$properties['inputs']['primary']['data']['default-country']  = $field['dynamic_value'];

		if (!empty($field['format'])) {
			$properties['inputs']['primary']['data']['format']  = $field['format'];
		}

		if (!empty($field['validation'])) {
			$properties['inputs']['primary']['data']['validation']  = $field['validation'];
		}

		if (!empty($field['geoip'])) {
			$properties['inputs']['primary']['data']['geoip']  = $field['geoip'];
		}
		return $properties;
	}

	public function get_dynamic_value($value, $key = false)
	{
		$dynamic_value = '';

		switch ($value) {
			case 'url_param':
				$dynamic_value = isset($_GET[$key]) ? sanitize_text_field(wp_unslash($_GET[$key])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				break;
			case 'admin_email':
				$dynamic_value = get_option('admin_email');
				break;
			case 'site_url':
				$dynamic_value = site_url();
				break;
			case 'ip_address':
				$dynamic_value = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : 'IP Address Not Found';
				break;
			case 'date':
				$dynamic_value = gmdate('Y-m-d');
				break;
			case 'post_id':
				$dynamic_value = get_the_ID();
				break;
			case 'post_title':
				$dynamic_value = get_the_title();
				break;
			case 'post_url':
				$dynamic_value = get_permalink();
				break;
			case 'post_meta':
				$dynamic_value = get_post_meta(get_the_ID(), $key, true);
				break;
			case 'referrer_url':
				$dynamic_value = isset($_SERVER['HTTP_REFERER']) ? sanitize_text_field(wp_unslash($_SERVER['HTTP_REFERER'])) : 'Not Found Referrer';
				break;
			case 'user_id':
				$dynamic_value = get_current_user_id();
				break;
			case 'user_email':
				$dynamic_value = get_the_author_meta('user_email');
				break;
			case 'user_display_name':
				$dynamic_value = get_the_author_meta('display_name');
				break;
			case 'user_first_name':
				$dynamic_value = get_the_author_meta('first_name');
				break;
			case 'user_last_name':
				$dynamic_value = get_the_author_meta('last_name');
				break;
			case 'user_login':
				$dynamic_value = get_the_author_meta('user_login');
				break;
			case 'user_meta':
				$dynamic_value = get_the_author_meta($key);
				break;
			case 'current_time':
				$dynamic_value = current_time('timestamp');
				break;
			case 'current_date':
				$dynamic_value = current_time('Y-m-d');
				break;
			case 'current_timestamp':
				$dynamic_value = current_time('timestamp');
				break;
			case 'user_agent':
				$dynamic_value = isset($_SERVER['HTTP_USER_AGENT']) ? sanitize_text_field(wp_unslash($_SERVER['HTTP_USER_AGENT'])) : 'User Agent Not Found';
				break;
			case 'user_role':
				$dynamic_value = get_the_author_meta('roles');
				break;
			case 'user_registered':
				$dynamic_value = get_the_author_meta('user_registered');
				break;
			case 'order_id':
				$dynamic_value = '';
				break;
		}

		return $dynamic_value;
	}

	/**
	 * Add frontend CSS (optional).
	 */
	public function frontend_css()
	{
		wp_enqueue_style('fawpf-frontend');
	}

	/**
	 * Add frontend JS (optional).
	 */
	public function frontend_js()
	{
		wp_enqueue_script('fawpf-frontend');
	}

	/**
	 * @return Restrict_Date|null
	 */
	public static function instance()
	{
		if (is_null(self::$instance)) {
			self::$instance = new self();
		}

		return self::$instance;
	}
}

FAWPF_Field_Dynamic_Text::instance();
