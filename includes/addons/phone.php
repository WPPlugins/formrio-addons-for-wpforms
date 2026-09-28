<?php

namespace FAWPF;

// Prevent direct access.
if (! defined('ABSPATH')) {
	exit;
}

/**
 * Phone number field class.
 */
class FAWPF_Field_Phone extends \WPForms_Field
{

	/**
	 * Primary class constructor.
	 */
	public function init()
	{
		// Define field type information.
		$this->name  = esc_html__('Phone Number', 'formrio-addons-for-wpforms');
		$this->type  = 'fawpf_phone_number';
		$this->icon  = 'fa-phone';
		$this->order = 200;
		$this->group = 'fawpf_addons';

		// Add field properties.
		add_filter('wpforms_field_properties_fawpf_phone_number', [$this, 'field_properties'], 5, 3);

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
			'smart'       	=> esc_html__('Smart', 'formrio-addons-for-wpforms'),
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
				'value'     => !empty($field['format']) ? esc_attr($field['format']) : 'smart',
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

		//GeoIP 
		$geoip = $this->field_element(
			'toggle',
			$field,
			[
				'slug'      => 'geoip',
				'value'     => ! empty($field['geoip']) ? '1' : '0',
				'desc'      => esc_html__('Determine by visitor location (GeoIP)', 'formrio-addons-for-wpforms'),
				'tooltip'   =>    esc_html__('Click here to enable frontend validation.', 'formrio-addons-for-wpforms')
			],
			false
		);

		$args = [
			'slug'    => 'geoip',
			'content' => $geoip,
		];

		$this->field_element('row', $field, $args);

		// Default country
		$dc_lavel = $this->field_element(
			'label',
			$field,
			[
				'slug'      => 'default_country',
				'value'     => esc_html__('Default Country', 'formrio-addons-for-wpforms'),
				'tooltip'   => esc_html__('Choose default country', 'formrio-addons-for-wpforms')
			],
			false
		);

		$dc_option = $this->field_element(
			'select',
			$field,
			[
				'slug'      => 'default_country',
				'value'     => !empty($field['default_country']) ? esc_attr($field['default_country']) : 'US',
				'options'   => wpforms_countries()
			],
			false
		);

		$args = [
			'slug'      => 'default_country',
			'content'   => $dc_lavel . $dc_option,
		];

		$this->field_element('row', $field, $args);

		//Frontend Validation
		$validation = $this->field_element(
			'toggle',
			$field,
			[
				'slug'      => 'validation',
				'value'     => ! empty($field['validation']) ? '1' : '0',
				'desc'      => esc_html__('Enable frontend validation', 'formrio-addons-for-wpforms'),
				'tooltip'   => esc_html__('Click here to enable frontend validation.', 'formrio-addons-for-wpforms')
			],
			false
		);

		$args = [
			'slug'    => 'validation',
			'content' => $validation,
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

		// intl-tel-input wraps the <input> in its own `.iti` box (display:
		// inline-block, shrink-to-fit), which breaks WPForms' percentage-based
		// `wpforms-field-{size}` sizing on the input itself (its containing
		// block has no real width to resolve the percentage against). Repeat
		// the same size class on our wrapper so it constrains the widget from
		// the outside instead; see frontend.scss for the matching `.iti` fix.
		$size_class = ! empty($field['size']) ? ' wpforms-field-' . sanitize_html_class($field['size']) : '';

		echo '<div class="fawpf-phone-field-wrapper' . esc_attr($size_class) . '">';

		// Primary field.
		printf(
			'<input type="tel" %s %s>',
			wpforms_html_attributes($primary['id'], $primary['class'], $primary['data'], $primary['attr']), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			esc_attr($primary['required'])
		);

		echo '</div>';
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

		// Validate phone number (basic check: digits, spaces, +, -, parentheses).
		if (! empty($field_submit) && ! preg_match('/^[0-9\-\+\(\)\s]+$/', $field_submit)) {
			wpforms()->process->errors[$form_id][$field_id] = esc_html__('Please enter a valid phone number.', 'formrio-addons-for-wpforms');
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

		$properties['inputs']['primary']['class'][]     = 'fawpf_phone_field';
		$properties['inputs']['primary']['data']['default-country']  = ! empty($field['default_country']) ? $field['default_country'] : 'us';

		$format = ! empty($field['format']) ? $field['format'] : 'smart';

		// Normalize legacy/copy-paste default values.
		if (! in_array($format, ['international', 'smart', 'us'], true)) {
			$format = 'smart';
		}

		$properties['inputs']['primary']['data']['format']  = $format;

		if (!empty($field['validation'])) {
			$properties['inputs']['primary']['data']['validation']  = $field['validation'];

			// Hook the field into WPForms' jQuery Validate so an invalid
			// number blocks submission (same pattern as WPForms Pro phone).
			$properties['inputs']['primary']['data']['rule-fawpf-phone']  = 'true';
		}

		if (!empty($field['geoip'])) {
			$properties['inputs']['primary']['data']['geoip']  = $field['geoip'];
		}
		return $properties;
	}

	/**
	 * Add frontend CSS (optional).
	 */
	public function frontend_css()
	{
		wp_enqueue_style('fawpf-int-tel-input', FAWPF_ASSETS . '/vendor/int-tel-input/css/intlTelInput.css', array(), '29.2.3', 'all');
	}

	/**
	 * Add frontend JS (optional).
	 */
	public function frontend_js()
	{
		wp_enqueue_script('fawpf-int-tel-input', FAWPF_ASSETS . '/vendor/int-tel-input/js/intlTelInputWithUtils.min.js', array('jquery'), '29.2.3', true);

		wp_enqueue_script('fawpf_mask', FAWPF_ASSETS . '/vendor/mask/jquery.mask.min.js', array('jquery'), '1.14.16', true);

		wp_enqueue_script('fawpf-frontend');
	}
}

new FAWPF_Field_Phone();
