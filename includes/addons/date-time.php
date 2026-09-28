<?php

namespace FAWPF;

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Date_Time field class.
 */
class FAWPF_Field_Date_Time extends \WPForms_Field
{

	/**
	 * Primary class constructor.
	 */
	public function init()
	{
		// Define field type information.
		$this->name  = esc_html__('Date Time', 'formrio-addons-for-wpforms');
		$this->type  = 'fawpf_date_time';
		$this->icon  = 'fa-calendar';
		$this->order = 200;
		$this->group = 'fawpf_addons';

		add_action('wpforms_frontend_css', [$this, 'frontend_css']);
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
		$this->field_option('description', $field);
		$this->field_option('required', $field);

		$formats = apply_filters('fawpf_date_time_formats', array(
			'Y-m-d H:i A' => esc_html__('Y-m-d H:i A - (Ex: 2026-09-28 20:55 PM)', 'formrio-addons-for-wpforms'),
		));

		// Fomat label.
		$config_lavel = $this->field_element(
			'label',
			$field,
			[
				'slug'      => 'format',
				'value'     => esc_html__('Format', 'formrio-addons-for-wpforms'),
				'tooltip'   => esc_html__('Choose date time format for this field', 'formrio-addons-for-wpforms')
			],
			false
		);

		// Fomat options.
		$config_option = $this->field_element(
			'select',
			$field,
			[
				'slug'      => 'format',
				'value'     => !empty($field['format']) ? esc_attr($field['format']) : 'm/d/Y',
				'options'   => $formats
			],
			false
		);

		$args = [
			'slug'      => 'format',
			'content'   => $config_lavel . $config_option,
		];

		$this->field_element('row', $field, $args);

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

		// Format
		$field['format'] = ! empty($field['format']) ? $field['format'] : 'm/d/Y';

		// Size (fallback to medium).
		$field['size'] = ! empty($field['size']) ? $field['size'] : 'medium';

		printf(
			'<input type="text" class="primary-input" readonly placeholder="%s" data-field="placeholder" data-size="%s" data-format="%s">',
			! empty($field['placeholder']) ? esc_attr($field['placeholder']) : '',
			esc_attr($field['size']),
			esc_attr($field['format'])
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

		// Format.
		if (! empty($field['format'])) {
			$primary['attr']['data-format'] = esc_attr($field['format']);
		}

		// Primary field.
		printf(
			'<input type="text" %s %s>',
			wpforms_html_attributes($primary['id'], $primary['class'], $primary['data'], $primary['attr']), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			esc_attr($primary['required'])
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

		// Skip if empty (already handled above for required).
		if (empty($field_submit)) {
			return;
		}

		// Date/Time validation patterns.
		$patterns = [
			'/^\d{4}-\d{1,2}-\d{1,2} \d{1,2}:\d{2} [AP]M$/', // Y-m-d h:i A
			'/^\d{1,2}\/\d{1,2}\/\d{4}$/',                   // m/d/Y or d/m/Y
			'/^\d{1,2}\.\d{1,2}\.\d{4}$/',                   // d.m.Y
			'/^\d{1,2}\/\d{1,2}\/\d{2}$/',                   // n/j/y or m/d/y
			'/^[A-Za-z]{3}\/\d{1,2}\/\d{4}$/',               // M/d/Y
			'/^\d{2}\/\d{1,2}\/\d{1,2}$/',                   // y/m/d
			'/^\d{4}-\d{1,2}-\d{1,2}$/',                     // Y-m-d
			'/^\d{1,2}-[A-Za-z]{3}-\d{2}$/',                 // d-M-y
			'/^\d{1,2}\/\d{1,2}\/\d{4} \d{1,2}:\d{2} [AP]M$/', // m/d/Y h:i A
			'/^\d{1,2}\/\d{1,2}\/\d{4} \d{1,2}:\d{2}$/',     // m/d/Y H:i
			'/^\d{1,2}\/\d{1,2}\/\d{4} [AP]M$/',             // (probably invalid, but kept for compatibility)
			'/^\d{1,2}:\d{2} [AP]M$/',                       // h:i A
			'/^\d{1,2}:\d{2}$/',                             // H:i
		];

		$valid = false;

		foreach ($patterns as $pattern) {
			if (preg_match($pattern, $field_submit)) {
				$valid = true;
				break;
			}
		}

		if (! $valid) {
			wpforms()->process->errors[$form_id][$field_id] = esc_html__('Please enter a valid date/time format.', 'formrio-addons-for-wpforms');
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

	/**
	 * Add frontend CSS (optional).
	 */
	public function frontend_css()
	{
		wp_enqueue_style('fawpf-datetimepicker', FAWPF_ASSETS . '/vendor/datetimepicker/jquery.datetimepicker.min.css', array(), '1.3.6', 'all');
	}

	/**
	 * Add frontend JS (optional).
	 */
	public function frontend_js()
	{
		wp_enqueue_script('fawpf-datetimepicker', FAWPF_ASSETS . '/vendor/datetimepicker/jquery.datetimepicker.full.js', array('jquery'), '1.3.6', true);

		wp_enqueue_script('fawpf-frontend');
	}
}

new FAWPF_Field_Date_Time();
