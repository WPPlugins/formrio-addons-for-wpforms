<?php

namespace FAWPF;

// Prevent direct access.
if (! defined('ABSPATH')) {
	exit;
}

/**
 * Section Divider field class.
 */
class FAWPF_Field_Section_Divider extends \WPForms_Field
{

	/**
	 * Primary class constructor.
	 */
	public function init()
	{
		// Define field type information.
		$this->name  = esc_html__('Section Divider', 'formrio-addons-for-wpforms');
		$this->type  = 'fawpf_section_divider';
		$this->icon  = 'fa-arrows-h';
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

		// label.
		$this->field_option('label', $field);

		// if no description set yet. give it a default.
		if (empty($field['description'])) {
			$field['description'] = esc_html__('lorem ipsum dolor sit amet.', 'formrio-addons-for-wpforms');
		}

		// description.
		$this->field_option('description', $field);

		$this->field_option('basic-options', $field, array('markup' => 'close'));

		// Advanced field options.
		$this->field_option('advanced-options', $field, array('markup' => 'open'));

		// CSS.
		$this->field_option('css', $field);

		$this->field_option('advanced-options', $field, array('markup' => 'close'));
	}

	/**
	 * Field preview inside the builder.
	 */
	public function field_preview($field)
	{

		// Label.
		$this->field_preview_option('label', $field);

		// if no description set yet. give it a default.
		if (empty($field['description'])) {
			$field['description'] = esc_html__('lorem ipsum dolor sit amet.', 'formrio-addons-for-wpforms');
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

new FAWPF_Field_Section_Divider();
