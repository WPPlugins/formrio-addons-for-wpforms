<?php

namespace FAWPF;

// Prevent direct access.
if (! defined('ABSPATH')) {
	exit;
}

/**
 * Phone number field class.
 */
class FAWPF_Field_Star_Rating extends \WPForms_Field
{
	/**
	 * @var null
	 */
	protected static $instance = null;

	/**
	 * Primary class constructor.
	 */
	public function init()
	{
		// Define field type information.
		$this->name  = esc_html__('Star Rating', 'formrio-addons-for-wpforms');
		$this->type  = 'fawpf_star_rating';
		$this->icon  = 'fa-star';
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

		// description
		$this->field_option('description', $field);

		// Scale
		$scales = array(
			'2' => esc_html__('2', 'formrio-addons-for-wpforms'),
			'3' => esc_html__('3', 'formrio-addons-for-wpforms'),
			'4' => esc_html__('4', 'formrio-addons-for-wpforms'),
			'5' => esc_html__('5', 'formrio-addons-for-wpforms'),
			'6' => esc_html__('6', 'formrio-addons-for-wpforms'),
			'7' => esc_html__('7', 'formrio-addons-for-wpforms'),
			'8' => esc_html__('8', 'formrio-addons-for-wpforms'),
			'9' => esc_html__('9', 'formrio-addons-for-wpforms'),
			'10' => esc_html__('10', 'formrio-addons-for-wpforms')
		);

		// Fomat label.
		$config_lavel = $this->field_element(
			'label',
			$field,
			[
				'slug'      => 'scale',
				'value'     => esc_html__('Scale', 'formrio-addons-for-wpforms'),
				'tooltip'   => esc_html__('Select scale for the star rating field', 'formrio-addons-for-wpforms')
			],
			false
		);

		// Fomat options.
		$config_option = $this->field_element(
			'select',
			$field,
			[
				'slug'      => 'scale',
				'value'     => !empty($field['scale']) ? esc_attr($field['scale']) : '5',
				'options'   => $scales
			],
			false
		);

		$args = [
			'slug'      => 'scale',
			'content'   => $config_lavel . $config_option,
		];

		$this->field_element('row', $field, $args);

		// required.
		$this->field_option('required', $field);

		$this->field_option('basic-options', $field, array('markup' => 'close'));

		// Advanced field options.
		$this->field_option('advanced-options', $field, array('markup' => 'open'));

		// Icon
		$icons = array(
			'star' => esc_html__('Star', 'formrio-addons-for-wpforms'),
			'heart' => esc_html__('Heart', 'formrio-addons-for-wpforms'),
			'thumbs-up' => esc_html__('Thumbs Up', 'formrio-addons-for-wpforms'),
			'Smiley' => esc_html__('Smiley', 'formrio-addons-for-wpforms'),
			'ok' => esc_html__('OK', 'formrio-addons-for-wpforms'),
		);

		// icon label.
		$config_lavel = $this->field_element(
			'label',
			$field,
			[
				'slug'      => 'icon',
				'value'     => esc_html__('Icon', 'formrio-addons-for-wpforms'),
				'tooltip'   => esc_html__('Select icon for the star rating field', 'formrio-addons-for-wpforms')
			],
			false
		);

		// icon options.
		$config_option = $this->field_element(
			'select',
			$field,
			[
				'slug'      => 'icon',
				'value'     => !empty($field['icon']) ? esc_attr($field['icon']) : 'star',
				'options'   => $icons
			],
			false
		);

		$args = [
			'slug'      => 'icon',
			'content'   => $config_lavel . $config_option,
		];

		$this->field_element('row', $field, $args);

		// Icon Style
		$styles = array(
			'0' => esc_html__('Default', 'formrio-addons-for-wpforms'),
			'1' => esc_html__('Style 1', 'formrio-addons-for-wpforms'),
			'2' => esc_html__('Style 2', 'formrio-addons-for-wpforms'),
		);

		// style label.
		$config_lavel = $this->field_element(
			'label',
			$field,
			[
				'slug'      => 'style',
				'value'     => esc_html__('Style', 'formrio-addons-for-wpforms'),
				'tooltip'   => esc_html__('Select style for the star rating field', 'formrio-addons-for-wpforms')
			],
			false
		);

		// style options.
		$config_option = $this->field_element(
			'select',
			$field,
			[
				'slug'      => 'style',
				'value'     => !empty($field['style']) ? esc_attr($field['style']) : '0',
				'options'   => $styles
			],
			false
		);

		$args = [
			'slug'      => 'style',
			'content'   => $config_lavel . $config_option,
		];

		$this->field_element('row', $field, $args);

		// Size
		$sizes = array(
			'small' => esc_html__('Small', 'formrio-addons-for-wpforms'),
			'medium' => esc_html__('Medium', 'formrio-addons-for-wpforms'),
			'large' => esc_html__('Large', 'formrio-addons-for-wpforms'),
		);

		// Fomat label.
		$config_lavel = $this->field_element(
			'label',
			$field,
			[
				'slug'      => 'icon_size',
				'value'     => esc_html__('Size', 'formrio-addons-for-wpforms'),
				'tooltip'   => esc_html__('Select icon size for the star rating field', 'formrio-addons-for-wpforms')
			],
			false
		);

		// Fomat options.
		$config_option = $this->field_element(
			'select',
			$field,
			[
				'slug'      => 'icon_size',
				'value'     => !empty($field['icon_size']) ? esc_attr($field['icon_size']) : 'medium',
				'options'   => $sizes
			],
			false
		);

		$args = [
			'slug'      => 'icon_size',
			'content'   => $config_lavel . $config_option,
		];

		$this->field_element('row', $field, $args);
		$this->field_option('color', $field);
		$this->field_option('css', $field);
		$this->field_option('label_hide', $field);
		$this->field_option('advanced-options', $field, array('markup' => 'close'));
	}

	/**
	 * Field preview inside the builder.
	 */
	public function field_preview($field)
	{
		// Label
		$this->field_preview_option('label', $field);

		// Size (fallback to medium)
		$size = ! empty($field['icon_size']) ? $field['icon_size'] : 'medium';

		// Style & icon (default to star)
		$style = ! empty($field['style']) ? $field['style'] : 0;
		$icon  = ! empty($field['icon']) ? esc_attr($field['icon']) : 'star';
		$scale = ! empty($field['scale']) ? absint($field['scale']) : 5;

		// Render a static preview of the icons
		echo '<div class="fawpf-star-rating-wrap fawpf-size-' . esc_attr($size) . ' style-' . absint($style) . '" data-field-id=" ' . esc_attr($field['id']) . '" data-style="' . esc_attr($style) . '" data-scale="' . esc_attr($scale) . '" data-icon="' . esc_attr($icon) . '">';
		for ($i = 1; $i <= $scale; $i++) {
			echo '<span class="fawpf-star-rating fawpf-preview" data-value="' . esc_attr($i) . '">';

			// Use same icons as frontend
			switch ($icon) {
				case 'heart':
					echo '❤️';
					break;
				case 'thumbs-up':
					echo '👍';
					break;
				case 'smile':
					echo '😊';
					break;
				case 'ok':
					echo '✔️';
					break;
				default:
					echo '★';
					break;
			}

			echo '</span>';
		}
		echo '</div>';

		// Description
		$this->field_preview_option('description', $field);
	}

	/**
	 * Field display on the form frontend.
	 */
	public function field_display($field, $deprecated, $form_data)
	{
		$primary = $field['properties']['inputs']['primary'];
		$scale   = ! empty($field['scale']) ? $field['scale'] : 5;
		$icon    = ! empty($field['icon']) ? $field['icon'] : 'star';
		$size    = ! empty($field['icon_size']) ? $field['icon_size'] : 'medium';
		$style 	 = ! empty($field['style']) ? $field['style'] : 0;

		// Render the clickable icons
		echo '<div class="fawpf-star-rating-wrap fawpf-size-' . esc_attr($size) . ' style-' . esc_attr($style) . '" data-style="' . esc_attr($style) . '" data-scale="' . esc_attr($scale) . '" data-icon="' . esc_attr($icon) . '" data-target="#' . esc_attr($primary['id']) . '">';
		for ($i = 1; $i <= $scale; $i++) {
			echo '<span class="fawpf-star-rating" data-value="' . esc_attr($i) . '">';
			switch ($icon) {
				case 'heart':
					echo '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><rect x="0" fill="none" width="20" height="20" /><g><path d="M10 17.12c3.33-1.4 5.74-3.79 7.04-6.21 1.28-2.41 1.46-4.81.32-6.25-1.03-1.29-2.37-1.78-3.73-1.74s-2.68.63-3.63 1.46c-.95-.83-2.27-1.42-3.63-1.46s-2.7.45-3.73 1.74c-1.14 1.44-.96 3.84.34 6.25 1.28 2.42 3.69 4.81 7.02 6.21z" /></g></svg>';
					break;

				case 'thumbs-up':
					echo '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><rect x="0" fill="none" width="20" height="20" /><g><path d="M12.72 2c.15-.02.26.02.41.07.56.19.83.79.66 1.35-.17.55-1 3.04-1 3.58 0 .53.75 1 1.35 1h3c.6 0 1 .4 1 1s-2 7-2 7c-.17.39-.55 1-1 1H6V8h2.14c.41-.41 3.3-4.71 3.58-5.27.21-.41.6-.68 1-.73zM2 8h2v9H2V8z" /></g></svg>';
					break;

				case 'smile':
					echo '<svg width="20px" height="20px" viewBox="0 0 1024 1024" fill="#000000" class="icon" version="1.1" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0" /><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round" /><g id="SVGRepo_iconCarrier"><path d="M324.8 440c34.4 0 62.4-28 62.4-62.4s-28-62.4-62.4-62.4-62.4 28-62.4 62.4 28 62.4 62.4 62.4z m374.4 0c34.4 0 62.4-28 62.4-62.4s-28-62.4-62.4-62.4-62.4 28-62.4 62.4 28 62.4 62.4 62.4zM340 709.6C384 744 440.8 764.8 512 764.8s128-20.8 172-55.2c26.4-21.6 42.4-42.4 50.4-58.4 6.4-12 0.8-27.2-11.2-33.6s-27.2-0.8-33.6 11.2c-0.8 1.6-3.2 6.4-8 12-7.2 10.4-17.6 20-28.8 29.6-34.4 28-80.8 44.8-140.8 44.8s-105.6-16.8-140.8-44.8c-12-9.6-21.6-20-28.8-29.6-4-5.6-7.2-9.6-8-12-6.4-12-20.8-17.6-33.6-11.2s-17.6 20.8-11.2 33.6c8 16 24 36.8 50.4 58.4z" fill="" /><path d="M512 1010.4c-276.8 0-502.4-225.6-502.4-502.4S235.2 5.6 512 5.6s502.4 225.6 502.4 502.4-225.6 502.4-502.4 502.4zM512 53.6C261.6 53.6 57.6 257.6 57.6 508s204 454.4 454.4 454.4 454.4-204 454.4-454.4S762.4 53.6 512 53.6z" fill="" /></g></svg>';
					break;

				case 'ok':
					echo '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><rect x="0" fill="none" width="20" height="20" /><g><path d="M10 2c-4.42 0-8 3.58-8 8s3.58 8 8 8 8-3.58 8-8-3.58-8-8-8zm-.615 12.66h-1.34l-3.24-4.54 1.34-1.25 2.57 2.4 5.14-5.93 1.34.94-5.81 8.38z" /></g></svg>';
					break;

				default:
					echo '<svg width="22" height="22" xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="0 0 53.867 53.867" style="enable-background:new 0 0 53.867 53.867;"><polygon points="26.934,1.318 35.256,18.182 53.867,20.887 40.4,34.013 43.579,52.549 26.934,43.798 10.288,52.549 13.467,34.013 0,20.887 18.611,18.182 "></polygon></svg>';
					break;
			}
			echo '</span>';
		}
		echo '</div>';

		// Hidden field to hold selected value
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
	public function frontend_css() {}

	/**
	 * Add frontend JS (optional).
	 */
	public function frontend_js()
	{
		wp_enqueue_script('fawpf-frontend');
	}

	/**
	 * @return Rating|null
	 */
	public static function instance()
	{
		if (is_null(self::$instance)) {
			self::$instance = new self();
		}

		return self::$instance;
	}
}

FAWPF_Field_Star_Rating::instance();
