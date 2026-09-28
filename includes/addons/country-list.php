<?php

namespace FAWPF;

// Prevent direct access.
if (! defined('ABSPATH')) {
	exit;
}

/**
 * Phone number field class.
 */
class FAWPF_Field_Country_List extends \WPForms_Field
{

	/**
	 * Primary class constructor.
	 */
	public function init()
	{
		// Define field type information.
		$this->name  = esc_html__('Country List', 'formrio-addons-for-wpforms');
		$this->type  = 'fawpf_country_list';
		$this->icon  = 'fa-globe';
		$this->order = 200;
		$this->group = 'fawpf_addons';

		// Add field properties.
		add_filter('wpforms_field_properties_fawpf_country_list', [$this, 'field_properties'], 5, 3);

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
			'list'       	=> esc_html__('List', 'formrio-addons-for-wpforms'),
			'smart'       	=> esc_html__('Smart', 'formrio-addons-for-wpforms'),
		);

		// Fomat label.
		$config_lavel = $this->field_element(
			'label',
			$field,
			[
				'slug'      => 'format',
				'value'     => esc_html__('Format', 'formrio-addons-for-wpforms'),
				'tooltip'   => esc_html__('Select field for the country field.', 'formrio-addons-for-wpforms')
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

		// Default country
		$config_lavel = $this->field_element(
			'label',
			$field,
			[
				'slug'      => 'default_country',
				'value'     => esc_html__('Default Country (Pro)', 'formrio-addons-for-wpforms'),
				'tooltip'   => esc_html__('Choose default country', 'formrio-addons-for-wpforms')
			],
			false
		);

		$config_option = $this->field_element(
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

		// Size (fallback to medium).
		$field['size'] = ! empty($field['size']) ? $field['size'] : 'medium';
		$format        = ! empty($field['format']) ? $field['format'] : 'smart';

		if ($format === 'list') {
			// List preview: native select.
			printf(
				'<select disabled class="primary-input" data-size="%s"><option>%s</option></select>',
				esc_attr($field['size']),
				esc_html__('Select Country', 'formrio-addons-for-wpforms')
			);
		} else {
			// Smart input preview.
			printf(
				'<input type="text" class="primary-input" readonly placeholder="%s" data-field="placeholder" data-size="%s">',
				! empty($field['placeholder']) ? esc_attr($field['placeholder']) : '',
				esc_attr($field['size'])
			);
		}

		// Description.
		$this->field_preview_option('description', $field);
	}

	/**
	 * Field display on the form frontend.
	 */
	public function field_display($field, $deprecated, $form_data)
	{

		$primary = $field['properties']['inputs']['primary'];
		$format  = ! empty($field['format']) ? $field['format'] : 'smart';
		$default = ! empty($field['default_country']) ? strtolower($field['default_country']) : 'us';

		if ($format === 'list') {
			// Native country dropdown.
			printf(
				'<select %s %s>',
				wpforms_html_attributes($primary['id'], $primary['class'], $primary['data'], $primary['attr']), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				esc_attr($primary['required'])
			);

			foreach (wpforms_countries() as $code => $label) {
				printf(
					'<option value="%s" %s>%s</option>',
					esc_attr($code),
					selected($default, strtolower($code), false),
					esc_html($label)
				);
			}

			echo '</select>';
		} else {
			// Flag + searchable country input (countrySelect turns this text input
			// into an international-style flag dropdown with typeahead search).
			printf(
				'<input type="text" autocomplete="off" %s %s>',
				wpforms_html_attributes($primary['id'], $primary['class'], $primary['data'], $primary['attr']), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				esc_attr($primary['required'])
			);
		}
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

		// class.
		$properties['inputs']['primary']['class'][]     = 'fawpf_country_field';

		// default country (lowercase ISO code as countrySelect expects).
		$properties['inputs']['primary']['data']['default-country']  = ! empty($field['default_country']) ? strtolower($field['default_country']) : '';

		return $properties;
	}

	/**
	 * Add frontend CSS (optional).
	 */
	public function frontend_css()
	{
		wp_enqueue_style('fawpf-country-select', FAWPF_ASSETS . '/vendor/country-select/css/countrySelect.min.css', array(), '2.1.1');

		// The vendored CSS points at a build path that doesn't exist in this
		// plugin, so re-point the flag sprite at the actual file location.
		$flag_css = sprintf(
			'.country-select .flag{background-image:url("%1$s")}.country-select .flag{background-size:5630px 15px}@media only screen and (-webkit-min-device-pixel-ratio:2),only screen and (min-resolution:2dppx){.country-select .flag{background-image:url("%2$s")}}',
			esc_url(FAWPF_ASSETS . '/vendor/country-select/img/flags.png'),
			esc_url(FAWPF_ASSETS . '/vendor/country-select/img/flags@2x.png')
		);

		wp_add_inline_style('fawpf-country-select', $flag_css);
	}

	/**
	 * Add frontend JS (optional).
	 */
	public function frontend_js()
	{
		wp_enqueue_script('fawpf-country-select', FAWPF_ASSETS . '/vendor/country-select/js/countrySelect.min.js', array('jquery'), '2.1.1', true);

		wp_enqueue_script('fawpf-frontend');
	}
}

new FAWPF_Field_Country_List();
