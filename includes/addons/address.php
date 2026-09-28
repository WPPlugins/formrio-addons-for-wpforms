<?php

namespace FAWPF;

// Prevent direct access.
if (! defined('ABSPATH')) {
	exit;
}

/**
 * Address field class.
 */
class FAWPF_Field_Address extends \WPForms_Field
{

	/**
	 * Primary class constructor.
	 */
	public function init()
	{
		// Define field type information.
		$this->name  = esc_html__('Address', 'formrio-addons-for-wpforms');
		$this->type  = 'fawpf_address';
		$this->icon  = 'fa-address-book';
		$this->order = 200;
		$this->group = 'fawpf_addons';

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

		// format
		$formats = array(
			'international' => esc_html__('International', 'formrio-addons-for-wpforms'),
			'us'       		=> esc_html__('US', 'formrio-addons-for-wpforms'),
		);

		// Fomat label.
		$config_lavel = $this->field_element(
			'label',
			$field,
			[
				'slug'      => 'format',
				'value'     => esc_html__('Format', 'formrio-addons-for-wpforms'),
				'tooltip'   => esc_html__('Select format for the phone field', 'formrio-addons-for-wpforms')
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

		// description
		$this->field_option('description', $field);
		$this->field_option('required', $field);

		$this->field_option('basic-options', $field, array('markup' => 'close'));

		// Advanced field options.
		$this->field_option('advanced-options', $field, array('markup' => 'open'));
		$this->field_option('css', $field);
		$this->field_option('label_hide', $field);
		$this->field_option('advanced-options', $field, array('markup' => 'close'));
	}

	/**
	 * Field preview inside the builder.
	 *
	 * @param array $field Field settings.
	 */
	public function field_preview($field)
	{

		// Label.
		$this->field_preview_option('label', $field);

		// Format.
		$format = ! empty($field['format']) ? $field['format'] : 'international';
		$field_id = absint($field['id']);

		echo '<div class="fawpf-address-field-wrapper">';

		// Address Line 1.
		echo '<div class="wpforms-field-row">';
		printf(
			'<div class="wpforms-field-row-block wpforms-full"><input type="text" readonly placeholder="%s" class="widefat"><label class="wpforms-field-sublabel after">%s</label></div>',
			esc_attr__('Address Line 1', 'formrio-addons-for-wpforms'),
			esc_html__('Address Line 1', 'formrio-addons-for-wpforms')
		);
		echo '</div>';

		// Address Line 2.
		echo '<div class="wpforms-field-row">';
		printf(
			'<div><input type="text" readonly placeholder="%s" class="widefat"><label class="wpforms-field-sublabel after">%s</label></div>',
			esc_attr__('Address Line 2', 'formrio-addons-for-wpforms'),
			esc_html__('Address Line 2', 'formrio-addons-for-wpforms')
		);
		echo '</div>';

		// City + State (for US only).
		echo '<div class="wpforms-field-row">';
		printf(
			'<div class="wpforms-field-row-block wpforms-one-half"><input type="text" readonly placeholder="%s" class="widefat"><label class="wpforms-field-sublabel after">%s</label></div>',
			esc_attr__('City', 'formrio-addons-for-wpforms'),
			esc_html__('City', 'formrio-addons-for-wpforms')
		);

		if ('us' === $format) {
			printf(
				'<div class="wpforms-field-row-block wpforms-one-half"><input type="text" readonly placeholder="%s" class="widefat"><label class="wpforms-field-sublabel after">%s</label></div>',
				esc_attr__('State', 'formrio-addons-for-wpforms'),
				esc_html__('State', 'formrio-addons-for-wpforms')
			);
		} else {
			// Keep empty column for alignment.
			echo '<div class="wpforms-field-row-block wpforms-one-half"></div>';
		}
		echo '</div>';

		// ZIP + Country.
		echo '<div class="wpforms-field-row">';
		printf(
			'<div class="wpforms-field-row-block wpforms-one-half"><input type="text" readonly placeholder="%s" class="widefat"><label class="wpforms-field-sublabel after">%s</label></div>',
			esc_attr__('ZIP', 'formrio-addons-for-wpforms'),
			esc_html__('ZIP', 'formrio-addons-for-wpforms')
		);
		printf(
			'<div class="wpforms-field-row-block wpforms-one-half"><input type="text" readonly placeholder="%s" class="widefat"><label class="wpforms-field-sublabel after">%s</label></div>',
			esc_attr__('Country', 'formrio-addons-for-wpforms'),
			esc_html__('Country', 'formrio-addons-for-wpforms')
		);
		echo '</div>';

		echo '</div>';

		// Description.
		$this->field_preview_option('description', $field);
	}

	/**
	 * Field display on the form frontend.
	 *
	 * @param array $field      Field settings.
	 * @param mixed $deprecated Deprecated param.
	 * @param array $form_data  Form data.
	 */
	public function field_display($field, $deprecated, $form_data)
	{

		$format   = ! empty($field['format']) ? $field['format'] : 'international';
		$field_id = absint($field['id']);
		$required = ! empty($field['required']) ? 'required' : '';

		echo '<div class="fawpf-address-field-wrapper">';

		// Address Line 1.
		echo '<div class="wpforms-field-row">';
		printf(
			'<div><input type="text" name="wpforms[fields][%1$d][line1]" id="wpforms-field-%1$d-line1" placeholder="%2$s" %3$s><label for="wpforms-field-%1$d-line1" class="wpforms-field-sublabel after">%4$s</label></div>',
			esc_attr($field_id),
			esc_attr__('Address Line 1', 'formrio-addons-for-wpforms'),
			esc_attr($required),
			esc_html__('Address Line 1', 'formrio-addons-for-wpforms')
		);
		echo '</div>';

		// Address Line 2.
		echo '<div class="wpforms-field-row">';
		printf(
			'<div><input type="text" name="wpforms[fields][%1$d][line2]" id="wpforms-field-%1$d-line2" placeholder="%2$s"><label for="wpforms-field-%1$d-line2" class="wpforms-field-sublabel after">%3$s</label></div>',
			esc_attr($field_id),
			esc_attr__('Address Line 2', 'formrio-addons-for-wpforms'),
			esc_html__('Address Line 2', 'formrio-addons-for-wpforms')
		);
		echo '</div>';

		// City + State.
		echo '<div class="wpforms-field-row">';
		printf(
			'<div class="wpforms-field-row-block wpforms-one-half"><input type="text" name="wpforms[fields][%1$d][city]" id="wpforms-field-%1$d-city" placeholder="%2$s" %3$s><label for="wpforms-field-%1$d-city" class="wpforms-field-sublabel after">%4$s</label></div>',
			esc_attr($field_id),
			esc_attr__('City', 'formrio-addons-for-wpforms'),
			esc_attr($required),
			esc_html__('City', 'formrio-addons-for-wpforms')
		);

		if ('us' === $format) {
			$states = wpforms_us_states();
			echo '<div class="wpforms-field-row-block wpforms-one-half">';
			printf(
				'<select name="wpforms[fields][%1$d][state]" id="wpforms-field-%1$d-state" %2$s>',
				esc_attr($field_id),
				esc_attr($required)
			);
			printf('<option value="">%s</option>', esc_html__('Select State', 'formrio-addons-for-wpforms'));
			foreach ($states as $abbr => $label) {
				printf('<option value="%s">%s</option>', esc_attr($abbr), esc_html($label));
			}
			echo '</select>';
			printf(
				'<label for="wpforms-field-%1$d-state" class="wpforms-field-sublabel after">%2$s</label>',
				esc_attr($field_id),
				esc_html__('State', 'formrio-addons-for-wpforms')
			);
			echo '</div>';
		} else {
			printf(
				'<div class="wpforms-field-row-block wpforms-one-half"><input type="text" name="wpforms[fields][%1$d][zip]" id="wpforms-field-%1$d-zip" placeholder="%2$s" %3$s><label for="wpforms-field-%1$d-zip" class="wpforms-field-sublabel after">%4$s</label></div>',
				esc_attr($field_id),
				esc_attr__('ZIP', 'formrio-addons-for-wpforms'),
				esc_attr($required),
				esc_html__('ZIP', 'formrio-addons-for-wpforms')
			);
		}
		echo '</div>';

		// ZIP + Country.
		echo '<div class="wpforms-field-row">';
		if ('us' === $format) {
			printf(
				'<div class="wpforms-field-row-block wpforms-one-half"><input type="text" name="wpforms[fields][%1$d][zip]" id="wpforms-field-%1$d-zip" placeholder="%2$s" %3$s><label for="wpforms-field-%1$d-zip" class="wpforms-field-sublabel after">%4$s</label></div>',
				esc_attr($field_id),
				esc_attr__('ZIP', 'formrio-addons-for-wpforms'),
				esc_attr($required),
				esc_html__('ZIP', 'formrio-addons-for-wpforms')
			);
		}

		$countries = wpforms_countries();
		printf('<div class="wpforms-field-row-block %s">', 'us' === $format ? 'wpforms-one-half' : 'wpforms-full');
		printf(
			'<select name="wpforms[fields][%1$d][country]" id="wpforms-field-%1$d-country" %2$s>',
			esc_attr($field_id),
			esc_attr($required)
		);
		printf('<option value="">%s</option>', esc_html__('Select Country', 'formrio-addons-for-wpforms'));
		foreach ($countries as $code => $label) {
			printf('<option value="%s">%s</option>', esc_attr($code), esc_html($label));
		}
		echo '</select>';
		printf(
			'<label for="wpforms-field-%1$d-country" class="wpforms-field-sublabel after">%2$s</label>',
			esc_attr($field_id),
			esc_html__('Country', 'formrio-addons-for-wpforms')
		);
		echo '</div>';
		echo '</div>';

		echo '</div>';
	}

	/**
	 * Validate field on form submit.
	 *
	 * @param int   $field_id     Field ID.
	 * @param array $field_submit Submitted field values.
	 * @param array $form_data    Form data.
	 */
	public function validate($field_id, $field_submit, $form_data)
	{

		$form_id = absint($form_data['id']);
		$field   = isset($form_data['fields'][$field_id]) ? $form_data['fields'][$field_id] : [];

		// Required field validation.
		if (! empty($field['required'])) {
			if (empty($field_submit['line1']) || empty($field_submit['city']) || empty($field_submit['zip']) || empty($field_submit['country'])) {
				wpforms()->process->errors[$form_id][$field_id] = esc_html__(
					'Please complete the required address fields.',
					'formrio-addons-for-wpforms'
				);
				return;
			}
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

		// Combine address parts
		$parts = array_filter([
			sanitize_text_field($field_submit['line1'] ?? ''),
			sanitize_text_field($field_submit['line2'] ?? ''),
			sanitize_text_field($field_submit['city'] ?? ''),
			sanitize_text_field($field_submit['state'] ?? ''), // only for US
			sanitize_text_field($field_submit['zip'] ?? ''),
			sanitize_text_field($field_submit['country'] ?? ''),
		]);

		$value = implode(', ', $parts);

		wpforms()->process->fields[$field_id] = [
			'name'  => $name,
			'value' => $value,
			'id'    => absint($field_id),
			'type'  => $this->type,
		];
	}

	/**
	 * Add frontend CSS (optional).
	 */
	public function frontend_css() {}

	/**
	 * Add frontend JS (optional).
	 */
	public function frontend_js()
	{
		wp_enqueue_script('fawpf-frontend');
	}
}

new FAWPF_Field_Address();
