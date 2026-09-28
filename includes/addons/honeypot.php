<?php

namespace FAWPF;

// Prevent direct access.
if (! defined('ABSPATH')) {
	exit;
}

/**
 * Honeypot field class.
 */
class FAWPF_Field_Honeypot extends \WPForms_Field
{

	/**
	 * Primary class constructor.
	 */
	public function init()
	{
		// Define field type information.
		$this->name  = esc_html__('Honeypot', 'formrio-addons-for-wpforms');
		$this->type  = 'fawpf_honeypot';
		$this->icon  = 'fa-eye-slash';
		$this->order = 200;
		$this->group = 'fawpf_addons';

		// Validation.
		// add_action('wpforms_process_validate_' . $this->type, [$this, 'validate'], 10, 3);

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
		$this->field_option('basic-options', $field, array('markup' => 'close'));

		// Advanced field options.
		$this->field_option('advanced-options', $field, array('markup' => 'open'));
		$this->field_option('placeholder', $field);
		$this->field_option('css', $field);
		$this->field_option('advanced-options', $field, array('markup' => 'close'));
	}

	/**
	 * Field preview inside the builder.
	 */
	public function field_preview($field)
	{
		echo '<em>' . esc_html__('Honeypot field (hidden)', 'formrio-addons-for-wpforms') . '</em>';
	}

	/**
	 * Field display on the form frontend.
	 */
	public function field_display($field, $deprecated, $form_data)
	{

		// Define data.
		$primary = $field['properties']['inputs']['primary'];

		// Primary field.
		printf(
			'<input type="hidden" %s>',
			wpforms_html_attributes($primary['id'], $primary['class'], $primary['data'], $primary['attr']) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		);
	}

	/**
	 * Validate field on form submit.
	 */
	public function validate($field_id, $field_submit, $form_data)
	{
		// Spam validation.
		if (! empty($field_submit)) {
			wpforms()->process->errors[$form_data['id']][$field_id] = esc_html__('Spam detected.', 'formrio-addons-for-wpforms');
		}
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

new FAWPF_Field_Honeypot();
