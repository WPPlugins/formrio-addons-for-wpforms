<?php

namespace FAWPF;

// Prevent direct access.
if (! defined('ABSPATH')) {
    exit;
}

/**
 * Phone number field class.
 */
class FAWPF_Field_Simple_Captcha extends \WPForms_Field
{

    /**
     * Primary class constructor.
     */
    public function init()
    {
        // Define field type information.
        $this->name  = esc_html__('Simple Captcha', 'formrio-addons-for-wpforms');
        $this->type  = 'fawpf_simple_captcha';
        $this->icon  = 'fa-lock';
        $this->order = 200;
        $this->group = 'fawpf_addons';
    }

    /**
     * Field options inside the builder.
     */
    public function field_options($field)
    {

        // Basic field options.
        $this->field_option('basic-options', $field, array('markup' => 'open'));

        // Label
        $this->field_option('label', $field, array(
            'tooltip' => esc_html__('Enter your question here.', 'formrio-addons-for-wpforms'),
        ));

        // description
        $this->field_option('description', $field);

        // required
        $this->field_option('required', $field);

        // Answers
        $config_lavel = $this->field_element(
            'label',
            $field,
            [
                'slug'          => 'answers',
                'value'         => esc_html__('Answers', 'formrio-addons-for-wpforms'),
                'tooltip'       => esc_html__('Enter one or multiple valid answers. Each in a new line.', 'formrio-addons-for-wpforms'),
            ],
            false
        );

        $config_option = $this->field_element(
            'textarea',
            $field,
            [
                'slug'  => 'answers',
                'value' => ! empty($field['answers']) ? esc_attr($field['answers']) : '',
            ],
            false
        );

        $args = [
            'slug'      => 'answers',
            'content'   => $config_lavel . $config_option,
        ];

        $this->field_element('row', $field, $args);

        // Custom error message
        $config_lavel = $this->field_element(
            'label',
            $field,
            [
                'slug'          => 'error_message',
                'value'         => esc_html__('Custom error message', 'formrio-addons-for-wpforms'),
                'tooltip'       => esc_html__('Enter the message you want to show when the user has not entered a correct answer. Leave empty for the default message.', 'formrio-addons-for-wpforms'),
            ],
            false
        );
        $config_option = $this->field_element(
            'text',
            $field,
            [
                'slug'  => 'error_message',
                'value' => ! empty($field['error_message']) ? esc_attr($field['error_message']) : '',
            ],
            false
        );

        $args = [
            'slug'      => 'error_message',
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
        parent::validate($field_id, $field_submit, $form_data);

        $field = $form_data['fields'][$field_id];
        $value = sanitize_text_field($field_submit);

        $valid_passwords = explode(PHP_EOL, $field['answers']);

        $is_valid = false;

        foreach ($valid_passwords as $validPw) {
            if (trim($value) != '' &&  trim($value) == trim($validPw)) {
                $is_valid = true;
                continue;
            }
        }

        if (!$is_valid) {
            $message = !empty($field['error_message'])
                ? esc_html($field['error_message'])
                : __('Please answer the question correctly.', 'formrio-addons-for-wpforms');

            wpforms()->process->errors[$form_data['id']][$field_id]
                = $message;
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
}

new FAWPF_Field_Simple_Captcha();
