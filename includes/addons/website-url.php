<?php

namespace FAWPF;

// Prevent direct access.
if (! defined('ABSPATH')) {
    exit;
}

/**
 * Website / URL field class.
 */
class FAWPF_Field_Website_URL extends \WPForms_Field
{

    /**
     * Primary class constructor.
     */
    public function init()
    {
        // Define field type information.
        $this->name  = esc_html__('Website / URL', 'formrio-addons-for-wpforms');
        $this->type  = 'fawpf_website_url';
        $this->icon  = 'fa-link';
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

        // Label.
        $this->field_option('label', $field);

        // Description.
        $this->field_option('description', $field);

        // Required.
        $this->field_option('required', $field);

        $this->field_option('basic-options', $field, array('markup' => 'close'));

        // Advanced field options.
        $this->field_option('advanced-options', $field, array('markup' => 'open'));

        // Size.
        $this->field_option('size', $field);

        // Placeholder.
        $this->field_option('placeholder', $field);

        // Default value.
        $this->field_option('default_value', $field);

        // CSS.
        $this->field_option('css', $field);

        // Label hide.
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

        // Default value.
        $field['default_value'] = ! empty($field['default_value']) ? $field['default_value'] : '';

        printf(
            '<input type="text" class="primary-input" readonly placeholder="%s" data-field="placeholder" data-size="%s" value="%s">',
            ! empty($field['placeholder']) ? esc_attr($field['placeholder']) : esc_attr__('https://example.com', 'formrio-addons-for-wpforms'),
            esc_attr($field['size']),
            esc_attr($field['default_value'])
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

        // Primary field.
        printf(
            '<input type="url" %s %s>',
            wpforms_html_attributes($primary['id'], $primary['class'], $primary['data'], $primary['attr']), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
            esc_attr($primary['required'])
        );
    }

    /**
     * Validate field on form submit.
     */
    public function validate($field_id, $field_submit, $form_data)
    {
        // Run parent validation first (handles required).
        parent::validate($field_id, $field_submit, $form_data);

        if (empty($field_submit)) {
            return;
        }

        $value = sanitize_text_field($field_submit);

        if (! filter_var($value, FILTER_VALIDATE_URL)) {
            wpforms()->obj('process')->errors[$form_data['id']][$field_id] = esc_html__('Please enter a valid website URL.', 'formrio-addons-for-wpforms');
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
        $value = esc_url_raw(trim($field_submit));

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

new FAWPF_Field_Website_URL();
