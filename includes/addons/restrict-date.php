<?php

namespace FAWPF;

// Prevent direct access.
if (! defined('ABSPATH')) {
    exit;
}

/**
 * Restrict Date field class.
 */
class FAWPF_Field_Restrict_Date extends \WPForms_Field
{

    /**
     * Primary class constructor.
     */
    public function init()
    {
        // Define field type information.
        $this->name  = esc_html__('Restrict Date', 'formrio-addons-for-wpforms');

        // Define field type information.
        $this->type  = 'fawpf_restrict_date';

        // Define field icon.
        $this->icon  = 'fa-calendar-o';

        // Define field order.
        $this->order = 200;

        // Define field defaults.
        $this->defaults = [
            'date_limit_days_sun'         => '1',
            'date_limit_days_mon'         => '1',
            'date_limit_days_tue'         => '1',
            'date_limit_days_wed'         => '1',
            'date_limit_days_thu'         => '1',
            'date_limit_days_fri'         => '1',
            'date_limit_days_sat'         => '1',
        ];

        // Define field group.
        $this->group = 'fawpf_addons';

        // Add field properties.
        add_filter('wpforms_field_properties_fawpf_restrict_date', [$this, 'field_properties'], 5, 3);

        // Frontend CSS.
        add_action('wpforms_frontend_css', [$this, 'frontend_css']);

        // Frontend JS.
        add_action('wpforms_frontend_js', [$this, 'frontend_js']);

        // Builder Assets
        add_action('wpforms_builder_enqueues', [$this, 'builder_assets']);
    }

    /**
     * Field options inside the builder.
     */
    public function field_options($field)
    {

        // Basic field options.
        $this->field_option('basic-options', $field, array('markup' => 'open'));

        // label
        $this->field_option('label', $field);

        // description
        $this->field_option('description', $field);

        // format
        $options = array(
            'yy-mm-dd' => esc_html__('yy-mm-dd (2025-09-22)', 'formrio-addons-for-wpforms'),
            'dd/mm/yy' => esc_html__('dd/mm/yy (22/09/2025)', 'formrio-addons-for-wpforms'),
            'mm/dd/yy' => esc_html__('mm/dd/yy (09/22/2025)', 'formrio-addons-for-wpforms'),
            'dd-M-yy' => esc_html__('dd-M-yy (22-Sep-2025)', 'formrio-addons-for-wpforms'),
            'D, d M, yy' => esc_html__('D, d M, yy (Mon, 22 Sep, 2025)', 'formrio-addons-for-wpforms'),
            'd MM, yy' => esc_html__('d MM, yy (22 September, 2025)', 'formrio-addons-for-wpforms'),
            'DD, d MM yy' => esc_html__('DD, d MM yy (Monday, 22 September 2025)', 'formrio-addons-for-wpforms'),
            'o' => esc_html__('o (Day of year: 265)', 'formrio-addons-for-wpforms'),
            '@' => esc_html__('@ (Unix timestamp ms)', 'formrio-addons-for-wpforms'),
            'yy' => esc_html__('yy (2025)', 'formrio-addons-for-wpforms')
        );

        // Fomat label.
        $config_lavel = $this->field_element(
            'label',
            $field,
            [
                'slug'      => 'format',
                'value'     => esc_html__('Format', 'formrio-addons-for-wpforms'),
                'tooltip'   => esc_html__('Select format for the restrict date field', 'formrio-addons-for-wpforms')
            ],
            false
        );

        // Fomat options.
        $config_option = $this->field_element(
            'select',
            $field,
            [
                'slug'      => 'format',
                'value'     => !empty($field['format']) ? esc_attr($field['format']) : 'yy-mm-dd',
                'options'   => $options
            ],
            false
        );

        $args = [
            'slug'      => 'format',
            'content'   => $config_lavel . $config_option,
        ];

        $this->field_element('row', $field, $args);

        // Min Date
        $min_date = !empty($field['min_date']) ? esc_attr($field['min_date']) : '';

        // Min label.
        $config_lavel = $this->field_element(
            'label',
            $field,
            [
                'slug'      => 'min_date',
                'value'     => esc_html__('Min Date', 'formrio-addons-for-wpforms'),
                'tooltip'   => esc_html__('Select min date for the restrict date field', 'formrio-addons-for-wpforms')
            ],
            false
        );

        // Min options.
        $config_option = $this->field_element(
            'select',
            $field,
            [
                'slug'      => 'min_date',
                'value'     => $min_date,
                'options'   => array(
                    ''                  => esc_html__('None', 'formrio-addons-for-wpforms'),
                    'current_min_date'  => esc_html__('Current Date', 'formrio-addons-for-wpforms'),
                    'pick_min_date'     => esc_html__('Pick Min Date', 'formrio-addons-for-wpforms'),
                )
            ],
            false
        );

        $args = [
            'slug'      => 'min_date',
            'content'   => $config_lavel . $config_option,
        ];

        $this->field_element('row', $field, $args);

        // Current Date
        $config_lavel = $this->field_element(
            'label',
            $field,
            [
                'slug'      => 'min_current_date',
                'value'     => esc_html__('Min Current Date', 'formrio-addons-for-wpforms'),
                'tooltip'   => esc_html__('Select current date for the restrict date field', 'formrio-addons-for-wpforms')
            ],
            false
        );

        // min current date adjustment
        $config_option = $this->field_element(
            'select',
            $field,
            [
                'slug'      => 'min_current_date_adjustment',
                'value'     => !empty($field['min_current_date_adjustment']) ? esc_attr($field['min_current_date_adjustment']) : '+',
                'tooltip'   => esc_html__('Select current date adjust type for the restrict date field', 'formrio-addons-for-wpforms'),
                'options'   => array(
                    '+'  => esc_html__('Plus (+)', 'formrio-addons-for-wpforms'),
                    '-'  => esc_html__('Minus (-)', 'formrio-addons-for-wpforms'),
                )
            ],
            false
        );

        $config_option .= $this->field_element(
            'text',
            $field,
            [
                'slug'      => 'min_current_date',
                'value'     => !empty($field['min_current_date']) ? esc_attr($field['min_current_date']) : 0,
                'tooltip'   => esc_html__('Select current date for the restrict date field', 'formrio-addons-for-wpforms'),
            ],
            false
        );

        $config_option .= $this->field_element(
            'select',
            $field,
            [
                'slug'      => 'min_current_date_type',
                'value'     => !empty($field['min_current_date_type']) ? esc_attr($field['min_current_date_type']) : 'days',
                'tooltip'   => esc_html__('Select current date for the restrict date field', 'formrio-addons-for-wpforms'),
                'options'   => array(
                    'days'  => esc_html__('Days', 'formrio-addons-for-wpforms'),
                    'months'  => esc_html__('Months', 'formrio-addons-for-wpforms'),
                    'years'  => esc_html__('Years', 'formrio-addons-for-wpforms'),
                )
            ],
            false
        );

        $args = [
            'slug'      => 'min_current_date',
            'content'   => $config_lavel . '<div class="wpforms-field-options-columns gap-10">' . $config_option . '</div>',
            'class'     => $min_date === 'current_min_date' ? '' : 'hidden',
        ];

        $this->field_element('row', $field, $args);

        // Pick Date
        $config_lavel = $this->field_element(
            'label',
            $field,
            [
                'slug'      => 'pick_min_date',
                'value'     => esc_html__('Pick Min Date', 'formrio-addons-for-wpforms'),
                'tooltip'   => esc_html__('Select Minimum Date for the restrict date field', 'formrio-addons-for-wpforms')
            ],
            false
        );

        $config_option = $this->field_element(
            'text',
            $field,
            [
                'slug'      => 'pick_min_date',
                'value'     => !empty($field['pick_min_date']) ? esc_attr($field['pick_min_date']) : '',
                'tooltip'   => esc_html__('Select Minimum Date for the restrict date field', 'formrio-addons-for-wpforms'),
                'attrs'     => array('type' => 'date')
            ],
            false
        );

        $args = [
            'slug'      => 'pick_min_date',
            'content'   => $config_lavel . $config_option,
            'class'     => $min_date === 'pick_min_date' ? '' : 'hidden',
        ];

        $this->field_element('row', $field, $args);

        // Max Date
        $max_date = !empty($field['max_date']) ? esc_attr($field['max_date']) : '';

        // Max label.
        $config_lavel = $this->field_element(
            'label',
            $field,
            [
                'slug'      => 'max_date',
                'value'     => esc_html__('Max Date', 'formrio-addons-for-wpforms'),
                'tooltip'   => esc_html__('Select max date for the restrict date field', 'formrio-addons-for-wpforms')
            ],
            false
        );

        // Max options.
        $config_option = $this->field_element(
            'select',
            $field,
            [
                'slug'      => 'max_date',
                'value'     => $max_date,
                'options'   => array(
                    ''                  => esc_html__('None', 'formrio-addons-for-wpforms'),
                    'current_max_date'  => esc_html__('Current Date', 'formrio-addons-for-wpforms'),
                    'pick_max_date'     => esc_html__('Pick Max Date', 'formrio-addons-for-wpforms'),
                )
            ],
            false
        );

        $args = [
            'slug'      => 'max_date',
            'content'   => $config_lavel . $config_option,
        ];

        $this->field_element('row', $field, $args);

        // Current Date
        $config_lavel = $this->field_element(
            'label',
            $field,
            [
                'slug'      => 'max_current_date',
                'value'     => esc_html__('Max Current Date', 'formrio-addons-for-wpforms'),
                'tooltip'   => esc_html__('Select current date for the restrict date field', 'formrio-addons-for-wpforms')
            ],
            false
        );

        // min current date adjustment
        $config_option = $this->field_element(
            'select',
            $field,
            [
                'slug'      => 'max_current_date_adjustment',
                'value'     => !empty($field['max_current_date_adjustment']) ? esc_attr($field['max_current_date_adjustment']) : '+',
                'tooltip'   => esc_html__('Select current date adjust type for the restrict date field', 'formrio-addons-for-wpforms'),
                'options'   => array(
                    '+'  => esc_html__('Plus (+)', 'formrio-addons-for-wpforms'),
                    '-'  => esc_html__('Minus (-)', 'formrio-addons-for-wpforms'),
                )
            ],
            false
        );

        $config_option .= $this->field_element(
            'text',
            $field,
            [
                'slug'      => 'max_current_date',
                'value'     => !empty($field['max_current_date']) ? esc_attr($field['max_current_date']) : 0,
                'tooltip'   => esc_html__('Select current date for the restrict date field', 'formrio-addons-for-wpforms'),
            ],
            false
        );

        $config_option .= $this->field_element(
            'select',
            $field,
            [
                'slug'      => 'max_current_date_type',
                'value'     => !empty($field['max_current_date_type']) ? esc_attr($field['max_current_date_type']) : 'days',
                'tooltip'   => esc_html__('Select current date for the restrict date field', 'formrio-addons-for-wpforms'),
                'options'   => array(
                    'days'      => esc_html__('Days', 'formrio-addons-for-wpforms'),
                    'months'    => esc_html__('Months', 'formrio-addons-for-wpforms'),
                    'years'     => esc_html__('Years', 'formrio-addons-for-wpforms'),
                )
            ],
            false
        );

        $args = [
            'slug'      => 'max_current_date',
            'content'   => $config_lavel . '<div class="wpforms-field-options-columns gap-10">' . $config_option . '</div>',
            'class'     => $max_date === 'current_max_date' ? '' : 'hidden',
        ];

        $this->field_element('row', $field, $args);

        // Pick Max Date
        $config_lavel = $this->field_element(
            'label',
            $field,
            [
                'slug'      => 'pick_max_date',
                'value'     => esc_html__('Pick Max Date', 'formrio-addons-for-wpforms'),
                'tooltip'   => esc_html__('Select Maximum Date for the restrict date field', 'formrio-addons-for-wpforms')
            ],
            false
        );

        $config_option = $this->field_element(
            'text',
            $field,
            [
                'slug'      => 'pick_max_date',
                'value'     => !empty($field['pick_max_date']) ? esc_attr($field['pick_max_date']) : '',
                'tooltip'   => esc_html__('Select Maximum Date for the restrict date field', 'formrio-addons-for-wpforms'),
            ],
            false
        );

        $args = [
            'slug'      => 'pick_max_date',
            'content'   => $config_lavel . $config_option,
            'class'     => $max_date === 'pick_max_date' ? '' : 'hidden',
        ];

        $this->field_element('row', $field, $args);

        // Weeks Multiple Select
        $config_lavel = $this->field_element(
            'label',
            $field,
            [
                'slug'      => 'unavailable_week_days',
                'value'     => esc_html__('Unavailable Week Days', 'formrio-addons-for-wpforms'),
                'tooltip'   => esc_html__('Select week days for the restrict date field', 'formrio-addons-for-wpforms')
            ],
            false
        );

        $config_option = $this->field_element(
            'select-multiple',
            $field,
            [
                'slug'      => 'unavailable_week_days',
                'value'     => !empty($field['unavailable_week_days'])
                    ? explode(',', $field['unavailable_week_days'])
                    : [],
                'tooltip'   => esc_html__('Select week days for the restrict date field', 'formrio-addons-for-wpforms'),
                'options'   => [
                    '0' => esc_html__('Sunday', 'formrio-addons-for-wpforms'),
                    '1' => esc_html__('Monday', 'formrio-addons-for-wpforms'),
                    '2' => esc_html__('Tuesday', 'formrio-addons-for-wpforms'),
                    '3' => esc_html__('Wednesday', 'formrio-addons-for-wpforms'),
                    '4' => esc_html__('Thursday', 'formrio-addons-for-wpforms'),
                    '5' => esc_html__('Friday', 'formrio-addons-for-wpforms'),
                    '6' => esc_html__('Saturday', 'formrio-addons-for-wpforms'),
                ],
                'choicesjs'     => false,
            ],
            false
        );

        $args = [
            'slug'      => 'unavailable_week_days',
            'content'   => $config_lavel . $config_option,
        ];

        $this->field_element('row', $field, $args);

        // Exclude Days
        $config_lavel = $this->field_element(
            'label',
            $field,
            [
                'slug'      => 'exclude_days',
                'value'     => esc_html__('Exclude Days', 'formrio-addons-for-wpforms'),
                'tooltip'   => esc_html__('Enter each option in a separate line (format : yyyy-mm-dd). For example 2025-09-27', 'formrio-addons-for-wpforms')
            ],
            false
        );

        $config_option = $this->field_element(
            'textarea',
            $field,
            [
                'slug'      => 'exclude_days',
                'value'     => !empty($field['exclude_days']) ? esc_attr($field['exclude_days']) : '',
                'tooltip'   => esc_html__('Select days for the restrict date field', 'formrio-addons-for-wpforms'),
            ],
            false
        );

        $args = [
            'slug'      => 'exclude_days',
            'content'   => $config_lavel . $config_option,
        ];

        $this->field_element('row', $field, $args);

        // required
        $this->field_option('required', $field);

        // Basic field options close markup.
        $this->field_option('basic-options', $field, array('markup' => 'close'));

        // Advanced field options.
        $this->field_option('advanced-options', $field, array('markup' => 'open'));

        // Size.
        $this->field_option('size', $field);

        // Placeholder.
        $this->field_option('placeholder', $field);

        // CSS.
        $this->field_option('css', $field);

        // Label hide.
        $this->field_option('label_hide', $field);

        // Advanced field options close markup.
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

        $properties['inputs']['primary']['class'][]     = 'fawpf_restrict_date_field';

        if (!empty($field['format'])) {
            $properties['inputs']['primary']['data']['format']  = $field['format'];
        }

        // Min date

        if (!empty($field['min_date'])) {
            $properties['inputs']['primary']['data']['min_date']  = $field['min_date'];
        }

        if (!empty($field['pick_min_date'])) {
            $properties['inputs']['primary']['data']['pick_min_date']  = $field['pick_min_date'];
        }

        if (!empty($field['min_current_date_adjustment'])) {
            $properties['inputs']['primary']['data']['min_current_date_adjustment']  = $field['min_current_date_adjustment'] ?? '+';
        }

        if (isset($field['min_current_date']) && $field['min_current_date'] !== '') {
            $properties['inputs']['primary']['data']['min_current_date']  = $field['min_current_date'];
        }

        if (!empty($field['min_current_date_type'])) {
            $properties['inputs']['primary']['data']['min_current_date_type']  = $field['min_current_date_type'] ?? 'days';
        }

        // max_date

        if (!empty($field['max_date'])) {
            $properties['inputs']['primary']['data']['max_date']  = $field['max_date'];
        }

        if (!empty($field['pick_max_date'])) {
            $properties['inputs']['primary']['data']['pick_max_date']  = $field['pick_max_date'];
        }

        if (!empty($field['max_current_date_adjustment'])) {
            $properties['inputs']['primary']['data']['max_current_date_adjustment']  = $field['max_current_date_adjustment'] ?? '+';
        }

        if (isset($field['max_current_date']) && $field['max_current_date'] !== '') {
            $properties['inputs']['primary']['data']['max_current_date']  = $field['max_current_date'];
        }

        if (!empty($field['max_current_date_type'])) {
            $properties['inputs']['primary']['data']['max_current_date_type']  = $field['max_current_date_type'] ?? 'days';
        }

        // unavailable weeks
        if (!empty($field['unavailable_week_days'])) {
            $properties['inputs']['primary']['data']['unavailable_week_days']  = $field['unavailable_week_days'];
        }

        // exclude days
        if (!empty($field['exclude_days'])) {
            $properties['inputs']['primary']['data']['exclude_days']  = $field['exclude_days'];
        }

        return $properties;
    }

    /**
     * Add frontend CSS (optional).
     */
    public function frontend_css()
    {
        wp_enqueue_style('fawpf-jquery-ui', FAWPF_ASSETS . '/vendor/jquery-ui/jquery-ui.css', array(), '1.13.2');
    }

    /**
     * Add frontend JS (optional).
     */
    public function frontend_js()
    {
		wp_enqueue_script('jquery-ui-datepicker');

        wp_enqueue_script('fawpf-frontend');
    }

    public function builder_assets() {}

    /**
     * @return Restrict_Date|null
     */
    public static function instance()
    {
        if (is_null(self::$instance)) {
            self::$instance = new self();
        }

        return self::$instance;
    }
}

new FAWPF_Field_Restrict_Date();
