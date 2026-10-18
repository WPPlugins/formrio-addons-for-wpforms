<?php

namespace FAWPF;

// Prevent direct access.
if (! defined('ABSPATH')) {
	exit;
}

/**
 * Yes/No field class.
 *
 * Renders a single-choice field as two selectable buttons backed by native
 * radio inputs, so the value always comes from a real form control.
 */
class FAWPF_Field_Yes_No extends \WPForms_Field
{

	/**
	 * Primary class constructor.
	 */
	public function init()
	{
		// Define field type information.
		$this->name     = esc_html__('Yes/No Field', 'formrio-addons-for-wpforms');
		$this->type     = 'fawpf_yes_no';
		$this->icon     = 'fa-toggle-on';
		$this->order    = 200;
		$this->group    = 'fawpf_addons';
		$this->keywords = 'yes no radio toggle boolean agree';

		// Default settings for new fields (also fills any missing keys on load).
		$this->default_settings = [
			'label'             => esc_html__('Do you agree?', 'formrio-addons-for-wpforms'),
			'label_yes'         => esc_html__('Yes', 'formrio-addons-for-wpforms'),
			'label_no'          => esc_html__('No', 'formrio-addons-for-wpforms'),
			'default_selection' => 'none',
			'layout'            => 'horizontal',
			'button_style'      => 'solid',
		];

		// Field properties (the label should not point at a single radio).
		add_filter('wpforms_field_properties_fawpf_yes_no', [$this, 'field_properties'], 5, 3);

		// Conditional logic (WPForms Pro) — expose the field and treat it as text based.
		add_filter('wpforms_get_conditional_logic_form_fields_supported', [$this, 'cl_supported_fields']);
		add_filter('wpforms_conditional_logic_core_get_text_based_fields', [$this, 'cl_text_based_fields']);

		// Semantic fieldset + legend on the modern frontend.
		add_filter('wpforms_frontend_modern_is_field_requires_fieldset_' . $this->type, '__return_true', PHP_INT_MAX);

		// Map the stored machine value to the configured label for display only.
		add_filter('wpforms_html_field_value', [$this, 'field_html_value'], 10, 4);

		// Frontend CSS.
		add_action('wpforms_frontend_css', [$this, 'frontend_css']);
		// Frontend JS.
		add_action('wpforms_frontend_js', [$this, 'frontend_js']);
	}

	/**
	 * Whether the field should appear in Smart Logic.
	 *
	 * @param array $fields Supported field types.
	 * @return array
	 */
	public function cl_supported_fields($fields)
	{
		$fields   = (array) $fields;
		$fields[] = $this->type;

		return $fields;
	}

	/**
	 * Treat the field as text based during server-side conditional logic.
	 *
	 * @param array $fields Text based field types.
	 * @return array
	 */
	public function cl_text_based_fields($fields)
	{
		$fields   = (array) $fields;
		$fields[] = $this->type;

		return $fields;
	}

	/**
	 * Configured option labels.
	 *
	 * @param array $field Field settings.
	 * @return array
	 */
	private function choice_labels($field)
	{
		return [
			'yes' => ! empty($field['label_yes']) ? $field['label_yes'] : esc_html__('Yes', 'formrio-addons-for-wpforms'),
			'no'  => ! empty($field['label_no']) ? $field['label_no'] : esc_html__('No', 'formrio-addons-for-wpforms'),
		];
	}

	/**
	 * Whitelisted layout value.
	 *
	 * @param array $field Field settings.
	 * @return string
	 */
	private function get_layout($field)
	{
		$layout = ! empty($field['layout']) ? $field['layout'] : 'horizontal';

		return in_array($layout, ['horizontal', 'vertical'], true) ? $layout : 'horizontal';
	}

	/**
	 * Whitelisted button style value.
	 *
	 * @param array $field Field settings.
	 * @return string
	 */
	private function get_style($field)
	{
		$style = ! empty($field['button_style']) ? $field['button_style'] : 'solid';

		return in_array($style, ['solid', 'outline'], true) ? $style : 'solid';
	}

	/**
	 * Whitelisted default selection value.
	 *
	 * @param array $field Field settings.
	 * @return string
	 */
	private function get_default_selection($field)
	{
		$default = ! empty($field['default_selection']) ? $field['default_selection'] : 'none';

		return in_array($default, ['none', 'yes', 'no'], true) ? $default : 'none';
	}

	/**
	 * Field options inside the builder.
	 */
	public function field_options($field)
	{

		// Basic field options.
		$this->field_option('basic-options', $field, array('markup' => 'open'));

		// Label.
		$this->field_option('label', $field);

		// Description.
		$this->field_option('description', $field);

		// Yes Button Text.
		$this->text_row(
			$field,
			'label_yes',
			esc_html__('Yes Button Text', 'formrio-addons-for-wpforms'),
			esc_html__('Yes', 'formrio-addons-for-wpforms'),
			esc_html__('Text shown on the "Yes" button.', 'formrio-addons-for-wpforms')
		);

		// No Button Text.
		$this->text_row(
			$field,
			'label_no',
			esc_html__('No Button Text', 'formrio-addons-for-wpforms'),
			esc_html__('No', 'formrio-addons-for-wpforms'),
			esc_html__('Text shown on the "No" button.', 'formrio-addons-for-wpforms')
		);

		// Default Selection.
		$this->select_row(
			$field,
			'default_selection',
			esc_html__('Default Selection', 'formrio-addons-for-wpforms'),
			[
				'none' => esc_html__('None', 'formrio-addons-for-wpforms'),
				'yes'  => esc_html__('Yes', 'formrio-addons-for-wpforms'),
				'no'   => esc_html__('No', 'formrio-addons-for-wpforms'),
			],
			$this->get_default_selection($field)
		);

		// Layout.
		$this->select_row(
			$field,
			'layout',
			esc_html__('Layout', 'formrio-addons-for-wpforms'),
			[
				'horizontal' => esc_html__('Horizontal', 'formrio-addons-for-wpforms'),
				'vertical'   => esc_html__('Vertical', 'formrio-addons-for-wpforms'),
			],
			$this->get_layout($field)
		);

		// Button Style.
		$this->select_row(
			$field,
			'button_style',
			esc_html__('Button Style', 'formrio-addons-for-wpforms'),
			[
				'solid'   => esc_html__('Solid', 'formrio-addons-for-wpforms'),
				'outline' => esc_html__('Outline', 'formrio-addons-for-wpforms'),
			],
			$this->get_style($field)
		);

		// Required.
		$this->field_option('required', $field);

		$this->field_option('basic-options', $field, array('markup' => 'close'));

		// Advanced field options.
		$this->field_option('advanced-options', $field, array('markup' => 'open'));

		$this->field_option('css', $field);
		$this->field_option('label_hide', $field);

		$this->field_option('advanced-options', $field, array('markup' => 'close'));
	}

	/**
	 * Render a text setting row in the builder.
	 *
	 * @param array  $field   Field settings.
	 * @param string $slug    Setting slug.
	 * @param string $label   Setting label.
	 * @param string $default Default value.
	 * @param string $tooltip Tooltip text.
	 * @return void
	 */
	private function text_row($field, $slug, $label, $default, $tooltip = '')
	{
		$config_label = $this->field_element(
			'label',
			$field,
			[
				'slug'    => $slug,
				'value'   => $label,
				'tooltip' => $tooltip,
			],
			false
		);

		$config_option = $this->field_element(
			'text',
			$field,
			[
				'slug'  => $slug,
				'value' => ! empty($field[$slug]) ? $field[$slug] : $default,
			],
			false
		);

		$this->field_element('row', $field, [
			'slug'    => $slug,
			'content' => $config_label . $config_option,
		]);
	}

	/**
	 * Render a select setting row in the builder.
	 *
	 * @param array  $field   Field settings.
	 * @param string $slug    Setting slug.
	 * @param string $label   Setting label.
	 * @param array  $options Option value => label map.
	 * @param string $value   Selected value.
	 * @return void
	 */
	private function select_row($field, $slug, $label, $options, $value)
	{
		$config_label = $this->field_element(
			'label',
			$field,
			[
				'slug'  => $slug,
				'value' => $label,
			],
			false
		);

		$config_option = $this->field_element(
			'select',
			$field,
			[
				'slug'    => $slug,
				'value'   => $value,
				'options' => $options,
			],
			false
		);

		$this->field_element('row', $field, [
			'slug'    => $slug,
			'content' => $config_label . $config_option,
		]);
	}

	/**
	 * Field preview inside the builder.
	 */
	public function field_preview($field)
	{
		// Label.
		$this->field_preview_option('label', $field);

		$labels  = $this->choice_labels($field);
		$layout  = $this->get_layout($field);
		$style   = $this->get_style($field);
		$default = $this->get_default_selection($field);

		$wrapper_classes = [
			'fawpf-yesno',
			'fawpf-yesno--' . $layout,
			'fawpf-yesno--' . $style,
		];

		// Kept on the wrapper so the builder script can mirror the
		// server-side fallback when a button text is cleared.
		$fallbacks = [
			'yes' => esc_html__('Yes', 'formrio-addons-for-wpforms'),
			'no'  => esc_html__('No', 'formrio-addons-for-wpforms'),
		];

		printf(
			'<div class="%1$s" data-default-yes="%2$s" data-default-no="%3$s">',
			esc_attr(implode(' ', $wrapper_classes)),
			esc_attr($fallbacks['yes']),
			esc_attr($fallbacks['no'])
		);
		echo '<div class="fawpf-yesno__options">';

		foreach ($labels as $value => $label) {
			$selected = $default === $value ? ' fawpf-yesno__option--selected' : '';

			printf(
				'<span class="fawpf-yesno__option%1$s" data-value="%2$s">',
				esc_attr($selected),
				esc_attr($value)
			);
			echo '<span class="fawpf-yesno__label">' . esc_html($label) . '</span>';
			echo '</span>';
		}

		echo '</div>';
		echo '</div>';

		// Description.
		$this->field_preview_option('description', $field);
	}

	/**
	 * Field display on the form frontend.
	 */
	public function field_display($field, $deprecated, $form_data)
	{
		$form_id   = absint($form_data['id']);
		$field_id  = absint($field['id']);
		$labels    = $this->choice_labels($field);
		$layout    = $this->get_layout($field);
		$style     = $this->get_style($field);
		$default   = $this->get_default_selection($field);
		$required  = ! empty($field['required']);
		$input_name = 'wpforms[fields][' . $field_id . ']';
		$base_id   = 'wpforms-' . $form_id . '-field_' . $field_id;

		$wrapper_classes = [
			'fawpf-yesno',
			'fawpf-yesno--' . $layout,
			'fawpf-yesno--' . $style,
		];

		$options_classes = [ 'fawpf-yesno__options' ];

		if ($required) {
			$options_classes[] = 'wpforms-field-required';
		}

		printf(
			'<div class="%s" data-field-id="%s">',
			esc_attr(implode(' ', $wrapper_classes)),
			esc_attr($field_id)
		);

		printf(
			'<div class="%s" role="radiogroup">',
			esc_attr(implode(' ', $options_classes))
		);

		foreach ($labels as $value => $label) {
			$is_checked = $default === $value;
			$input_id   = $base_id . '-' . $value;

			echo '<label class="fawpf-yesno__option">';

			printf(
				'<input type="radio" class="fawpf-yesno__input" id="%1$s" name="%2$s" value="%3$s"%4$s%5$s>',
				esc_attr($input_id),
				esc_attr($input_name),
				esc_attr($value),
				$is_checked ? ' checked' : '',
				$required ? ' required' : ''
			);

			echo '<span class="fawpf-yesno__label">' . esc_html($label) . '</span>';
			echo '</label>';
		}

		echo '</div>';

		// Hidden mirror so WPForms' conditional logic can read the value.
		// It deliberately has no "name" attribute, so it is never submitted —
		// the radios above remain the source of truth.
		printf(
			'<input type="hidden" class="fawpf-yesno__value" id="%1$s" value="%2$s">',
			esc_attr($base_id),
			esc_attr($default === 'none' ? '' : $default)
		);

		echo '</div>';
	}

	/**
	 * Define additional field properties.
	 *
	 * @param array $properties Field properties.
	 * @param array $field      Field settings.
	 * @param array $form_data  Form data and settings.
	 * @return array
	 */
	public function field_properties($properties, $field, $form_data)
	{
		// The group is labelled by a fieldset/legend (modern) or a standalone
		// label (classic) — never by a single radio input.
		unset($properties['label']['attr']['for']);

		return $properties;
	}

	/**
	 * Validate field on form submit.
	 */
	public function validate($field_id, $field_submit, $form_data)
	{
		$form_id = $form_data['id'];
		$field   = $form_data['fields'][$field_id];
		$value   = is_string($field_submit) ? strtolower(trim($field_submit)) : '';

		// Required validation.
		if (! empty($field['required']) && $value === '') {
			wpforms()->process->errors[$form_id][$field_id] = wpforms_get_required_label();
			return;
		}

		// Reject any value that is not one of the machine values.
		if ($value !== '' && ! in_array($value, ['yes', 'no'], true)) {
			wpforms()->process->errors[$form_id][$field_id] = esc_html__('Please select a valid option.', 'formrio-addons-for-wpforms');
		}
	}

	/**
	 * Format field before saving.
	 */
	public function format($field_id, $field_submit, $form_data)
	{
		$field = $form_data['fields'][$field_id];
		$value = is_string($field_submit) ? strtolower(trim($field_submit)) : '';

		if (! in_array($value, ['yes', 'no'], true)) {
			$value = '';
		}

		$name = ! empty($field['label']) ? $field['label'] : '';

		wpforms()->process->fields[$field_id] = array(
			'name'      => $name,
			'value'     => $value,
			'value_raw' => $value,
			'id'        => absint($field_id),
			'type'      => $this->type,
		);
	}

	/**
	 * Display the configured label in entries, emails, CSV and smart tags.
	 *
	 * The stored value stays the machine value ("yes"/"no"); only the rendered
	 * output is swapped for the administrator's label.
	 *
	 * @param mixed  $value     Field value.
	 * @param array  $field     Field settings.
	 * @param array  $form_data Form data and settings.
	 * @param string $context   Display context.
	 * @return mixed
	 */
	public function field_html_value($value, $field, $form_data = [], $context = '')
	{
		if (empty($field['type']) || $field['type'] !== $this->type) {
			return $value;
		}

		$field_id = ! empty($field['id']) ? $field['id'] : 0;
		$settings = ! empty($form_data['fields'][$field_id]) ? $form_data['fields'][$field_id] : [];
		$raw      = is_string($value) ? strtolower(trim($value)) : '';

		$labels = [
			'yes' => ! empty($settings['label_yes']) ? $settings['label_yes'] : esc_html__('Yes', 'formrio-addons-for-wpforms'),
			'no'  => ! empty($settings['label_no']) ? $settings['label_no'] : esc_html__('No', 'formrio-addons-for-wpforms'),
		];

		return isset($labels[$raw]) ? $labels[$raw] : $value;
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
}

new FAWPF_Field_Yes_No();
