<?php

namespace FAWPF;

// Prevent direct access.
if (! defined('ABSPATH')) {
    exit;
}

/**
 * Hidden field class.
 */
class FAWPF_Field_Hidden_Field extends \WPForms_Field
{

    /**
     * Primary class constructor.
     */
    public function init()
    {
        // Define field type information.
        $this->name  = esc_html__('Hidden Field', 'formrio-addons-for-wpforms');
        $this->type  = 'fawpf_hidden_field';
        $this->icon  = 'fa-eye-slash';
        $this->order = 200;
        $this->group = 'fawpf_addons';
    }

    /**
     * Field options inside the builder.
     */
    public function field_options($field)
    {
        // Basic field options. The label is never shown on the front-end,
        // but it IS what identifies this field in entries and notification
        // emails — without it the field falls back to a generic "Field ID"
        // name, so admins should give it a meaningful internal label.
        $this->field_option('basic-options', $field, array('markup' => 'open'));

        $this->field_option('label', $field, array(
            'tooltip' => esc_html__('Enter text for the internal field label. This is never displayed on the front-end, but it is used to identify the field in entries and notification emails.', 'formrio-addons-for-wpforms'),
        ));

        $this->field_option('basic-options', $field, array('markup' => 'close'));

        // Advanced field options.
        $this->field_option('advanced-options', $field, array('markup' => 'open'));

        // Default value — the only thing a hidden field needs. Supports
        // WPForms Smart Tags (e.g. {url_param}, {author_email}).
        $this->field_option('default_value', $field);

        // CSS.
        $this->field_option('css', $field);

        $this->field_option('advanced-options', $field, array('markup' => 'close'));
    }

    /**
     * Field preview inside the builder.
     */
    public function field_preview($field)
    {

        $default_value = ! empty($field['default_value']) ? $field['default_value'] : '';

        // Label (builder-only — never rendered on the front-end).
        $this->field_preview_option('label', $field);

        printf(
            '<em>%s</em>',
            esc_html__('Hidden field (not visible to users)', 'formrio-addons-for-wpforms')
        );

        printf(
            '<input type="text" class="primary-input" value="%s" readonly>',
            esc_attr($default_value)
        );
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
     * Format field before saving.
     */
    public function format($field_id, $field_submit, $form_data)
    {

        $name  = ! empty($form_data['fields'][$field_id]['label']) ? $form_data['fields'][$field_id]['label'] : '';
        $value = sanitize_text_field($field_submit);

        wpforms()->process->fields[$field_id] = array(
            'name'  => $name,
            'value' => $value,
            'id'    => absint($field_id),
            'type'  => $this->type,
        );
    }
}

new FAWPF_Field_Hidden_Field();
