<?php

namespace FAWPF;

// Prevent direct access.
if (! defined('ABSPATH')) {
    exit;
}

/**
 * IBAN field class.
 */
class FAWPF_Field_IBAN extends \WPForms_Field
{

    /**
     * Primary class constructor.
     */
    public function init()
    {
        // Define field type information.
        $this->name  = esc_html__('IBAN', 'formrio-addons-for-wpforms');
        $this->type  = 'fawpf_iban';
        $this->icon  = 'fa-text-width';
        $this->order = 200;
        $this->group = 'fawpf_addons';

        // Add field properties.
        add_filter('wpforms_field_properties_fawpf_iban', [$this, 'field_properties'], 5, 3);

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

        // description.
        $this->field_option('description', $field);

        // required.
        $this->field_option('required', $field);

        // Allowed IBAN Countries
        $config_lavel = $this->field_element(
            'label',
            $field,
            [
                'slug'      => 'allow-country',
                'value'     => esc_html__('Allowed IBAN Country', 'formrio-addons-for-wpforms'),
                'tooltip'   => esc_html__('Select allowed IBAN country', 'formrio-addons-for-wpforms'),
                'desc'      => esc_html__('Restrict IBAN to a specific country. Leave blank to allow all countries.', 'formrio-addons-for-wpforms')
            ],
            false
        );

        $config_option = $this->field_element(
            'select',
            $field,
            [
                'slug'      => 'allow-country',
                'value'     => !empty($field['allow-country']) ? esc_attr($field['allow-country']) : '',
                'options'   => ['' => esc_js('All', 'formrio-addons-for-wpforms')] + wpforms_countries()
            ],
            false
        );

        $args = [
            'slug'      => 'allow-country',
            'content'   => $config_lavel . $config_option,
        ];

        // $this->field_element('row', $field, $args);

        $this->field_option('basic-options', $field, array('markup' => 'close'));

        // Advanced field options.
        $this->field_option('advanced-options', $field, array('markup' => 'open'));

        // Size.
        $this->field_option('size', $field);

        // Placeholder.
        $this->field_option('placeholder', $field);

        // Default value.
        $this->field_option('default_value', $field);

        // Input Mask.
        $config_lavel = $this->field_element(
            'label',
            $field,
            array(
                'slug'          => 'input_mask',
                'value'         => esc_html__('Input Mask', 'formrio-addons-for-wpforms'),
                'tooltip'       => esc_html__('Enter your custom input mask.', 'formrio-addons-for-wpforms'),
                'after_tooltip' => '<a href="' . esc_url('https://wpforms.com/docs/how-to-use-custom-input-masks/') . '" class="after-label-description" target="_blank" rel="noopener noreferrer">' . esc_html__('See Examples & Docs', 'formrio-addons-for-wpforms') . '</a>',
            ),
            false
        );


        $config_option = $this->field_element(
            'text',
            $field,
            array(
                'slug'  => 'input_mask',
                'value' => ! empty($field['input_mask']) ? esc_attr($field['input_mask']) : '',
            ),
            false
        );

        $args = [
            'slug'      => 'input_mask',
            'content'   => $config_lavel . $config_option,
        ];

        $this->field_element('row', $field, $args);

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
            ! empty($field['placeholder']) ? esc_attr($field['placeholder']) : '',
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
            '<input type="text" %s %s>',
            wpforms_html_attributes($primary['id'], $primary['class'], $primary['data'], $primary['attr']), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
            esc_attr($primary['required'])
        );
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

        // Sanitize.
        $value = sanitize_text_field($field_submit);

        wpforms()->process->fields[$field_id] = array(
            'name'  => $name,
            'value' => $value,
            'id'    => absint($field_id),
            'type'  => $this->type,
        );
    }

    /**
     * Validate field on form submit.
     */
    public function validate($field_id, $field_submit, $form_data)
    {
        // Run parent validation first.
        parent::validate($field_id, $field_submit, $form_data);

        if (empty($form_data['fields'][$field_id])) {
            return;
        }

        $field   = $form_data['fields'][$field_id];
        $value   = sanitize_text_field($field_submit);

        if (empty($value)) {
            return;
        }

        // Validate IBAN format and checksum.
        $validator = new Iban_Validator();

        if (!$validator->validate($value)) {
            $violations = $validator->get_violations();
            $error_message = !empty($violations) ? implode(', ', $violations) : __('Invalid IBAN', 'formrio-addons-for-wpforms');
            wpforms()->obj('process')->errors[$form_data['id']][$field_id] = $error_message;
            return; // stop further checks if IBAN is invalid
        }
    }

    protected function convert_mask_to_amp_inputmask($mask)
    {
        $placeholder = '';

        // Convert jquery.inputmask format into amp-inputmask format.
        $amp_mask            = '';
        $req_mask_mapping    = array(
            '9' => '0', // Numeric.
            'a' => 'L', // Alphabetical (a-z or A-Z).
            'A' => 'L', // Upper-alphabetical (A-Z). Note: AMP does not have an uppercase-alphabetical mask type, so same as previous.
            '*' => 'A', // Alphanumeric (0-9, a-z, A-Z).
            '&' => 'A', // Upper-alphanumeric (A-Z, 0-9). Note: AMP does not have an uppercase-alphanumeric mask type, so same as previous.
            ' ' => '_', // Automatically insert spaces.
        );
        $opt_mask_mapping    = array(
            '9' => '9', // The user may optionally add a numeric character.
            'a' => 'l', // The user may optionally add an alphabetical character.
            'A' => 'l', // The user may optionally add an alphabetical character.
            '*' => 'a', // The user may optionally add an alphanumeric character.
            '&' => 'a', // The user may optionally add an alphanumeric character.
        );
        $placeholder_mapping = array(
            '9' => '0',
            'a' => 'a',
            'A' => 'a',
            '*' => '_',
            '&' => '_',
        );
        $is_inside_optional  = false;
        $last_mask_token     = null;
        for ($i = 0, $len = strlen($mask); $i < $len; $i++) {
            if ('[' === $mask[$i]) {
                $is_inside_optional = true;
                $placeholder       .= $mask[$i];
                continue;
            } elseif (']' === $mask[$i]) {
                $is_inside_optional = false;
                $placeholder       .= $mask[$i];
                continue;
            } elseif (isset($last_mask_token) && preg_match('/^\{(?P<n>\d+)(?:,(?P<m>\d+))?\}/', substr($mask, $i), $matches)) {
                $amp_mask    .= str_repeat($req_mask_mapping[$last_mask_token], $matches['n']);
                $placeholder .= str_repeat($placeholder_mapping[$last_mask_token], $matches['n']);
                if (isset($matches['m'])) {
                    $amp_mask    .= str_repeat($opt_mask_mapping[$last_mask_token], $matches['m']);
                    $placeholder .= str_repeat($placeholder_mapping[$last_mask_token], $matches['m']);
                }
                $i += strlen($matches[0]) - 1;

                $last_mask_token = null; // Reset.
                continue;
            }

            if ('\\' === $mask[$i]) {
                $amp_mask .= '\\';
                ++$i;
                if (! isset($mask[$i])) {
                    continue;
                }
                $amp_mask .= $mask[$i];
            } else {
                // Remember this token in case it is a mask.
                if (isset($opt_mask_mapping[$mask[$i]])) {
                    $last_mask_token = $mask[$i];
                }

                if ($is_inside_optional && isset($opt_mask_mapping[$mask[$i]])) {
                    $amp_mask .= $opt_mask_mapping[$mask[$i]];
                } elseif (isset($req_mask_mapping[$mask[$i]])) {
                    $amp_mask .= $req_mask_mapping[$mask[$i]];
                } else {
                    $amp_mask .= '\\' . $mask[$i];
                }
            }

            if (isset($placeholder_mapping[$mask[$i]])) {
                $placeholder .= $placeholder_mapping[$mask[$i]];
            } else {
                $placeholder .= $mask[$i];
            }
        }

        return array($amp_mask, $placeholder);
    }

    public function field_properties($properties, $field, $form_data)
    {
        // Input primary: Detect custom input mask.
        if (empty($field['input_mask'])) {
            return $properties;
        }

        // Add class that will trigger custom mask.
        $properties['inputs']['primary']['class'][] = 'wpforms-masked-input';

        if (wpforms_is_amp()) {
            return $this->get_amp_input_mask_properties($properties, $field);
        }

        $properties['inputs']['primary']['data']['rule-inputmask-incomplete'] = true;

        if (strpos($field['input_mask'], 'alias:') !== false) {
            $mask = str_replace('alias:', '', $field['input_mask']);
            $properties['inputs']['primary']['data']['inputmask-alias'] = $mask;

            return $properties;
        }

        if (strpos($field['input_mask'], 'regex:') !== false) {
            $mask = str_replace('regex:', '', $field['input_mask']);
            $properties['inputs']['primary']['data']['inputmask-regex'] = $mask;

            return $properties;
        }

        if (strpos($field['input_mask'], 'date:') !== false) {
            $mask = str_replace('date:', '', $field['input_mask']);
            $properties['inputs']['primary']['data']['inputmask-alias']       = 'datetime';
            $properties['inputs']['primary']['data']['inputmask-inputformat'] = $mask;

            /**
             * Some datetime formats include letters, so we need to switch inputmode to text.
             * For instance:
             * – tt is am/pm
             * – TT is AM/PM
             */
            $properties['inputs']['primary']['data']['inputmask-inputmode'] = preg_match('/[tT]/', $mask) ? 'text' : 'numeric';

            return $properties;
        }

        $properties['inputs']['primary']['data']['inputmask-mask'] = $field['input_mask'];

        return $properties;
        return $properties;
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

new FAWPF_Field_IBAN();
