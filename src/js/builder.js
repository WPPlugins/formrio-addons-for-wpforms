import ShowProModal from "./includes/ProModal";
import initWebhooksPanel from "./includes/webhooksPanel";
import initTelegramPanel from "./includes/telegramPanel";

const { isPro, settings } = fawpf;

const $ = jQuery;

// Yes/No field — the builder preview is rendered once from PHP and is never
// re-fetched when options change, so mirror the addon-specific settings
// (button text, layout, style, default choice) onto the preview here.
// WPForms already keeps the shared label/description in sync itself.
const YesNoPreview = {
    init: function () {
        const selector = [
            '.wpforms-field-option-row-label_yes input',
            '.wpforms-field-option-row-label_no input',
            '.wpforms-field-option-row-layout select',
            '.wpforms-field-option-row-button_style select',
            '.wpforms-field-option-row-default_selection select',
        ].join(', ');

        $(document).on('input change', selector, YesNoPreview.render);
    },

    render: function () {
        const fieldId = $(this).closest('.wpforms-field-option-row').data('field-id');
        const $group = $('#wpforms-field-' + fieldId).find('.fawpf-yesno');

        if (!$group.length) {
            return;
        }

        const $options = $('#wpforms-field-option-' + fieldId);
        const yes = $options.find('.wpforms-field-option-row-label_yes input').val() || $group.attr('data-default-yes');
        const no = $options.find('.wpforms-field-option-row-label_no input').val() || $group.attr('data-default-no');
        const layout = $options.find('.wpforms-field-option-row-layout select').val();
        const style = $options.find('.wpforms-field-option-row-button_style select').val();
        const selected = $options.find('.wpforms-field-option-row-default_selection select').val();

        $group.find('.fawpf-yesno__option[data-value="yes"] .fawpf-yesno__label').text(yes);
        $group.find('.fawpf-yesno__option[data-value="no"] .fawpf-yesno__label').text(no);

        $group
            .removeClass('fawpf-yesno--horizontal fawpf-yesno--vertical')
            .addClass('fawpf-yesno--' + layout);

        $group
            .removeClass('fawpf-yesno--solid fawpf-yesno--outline')
            .addClass('fawpf-yesno--' + style);

        $group.find('.fawpf-yesno__option').removeClass('fawpf-yesno__option--selected');
        $group.find('.fawpf-yesno__option[data-value="' + selected + '"]').addClass('fawpf-yesno__option--selected');
    },
};

const Builder = {

    init: () => {

    },

    ready: () => {
        Builder.initDateInputs();
        YesNoPreview.init();

        $(document).on('change', '.wpforms-field-option-row-min_date select', Builder.handleRestrictDate);
        $(document).on('change', '.wpforms-field-option-row-max_date select', Builder.handleRestrictDate);

        Builder.initRestrictDate();

        // A newly added field's options are injected via AJAX after page
        // load, so initialize the multi-select when WPForms adds the field.
        $(document).on('wpformsFieldAdd', (event, fieldId, type) => {
            if (type !== 'fawpf_restrict_date') {
                return;
            }

            const $options = $(`#wpforms-field-option-${fieldId}`);

            if ($options.length) {
                Builder.initRestrictDate($options[0]);
            }
        });
        initWebhooksPanel();
        initTelegramPanel();
    },

    initDateInputs: function (e) {
        $(".wpforms-field-option-row-pick_min_date input, .wpforms-field-option-row-pick_max_date input").attr('type', 'date');
    },

    initRestrictDate: function (scope) {
        const container = scope || document;

        container.querySelectorAll(".wpforms-field-option-row-unavailable_week_days select").forEach(function (el) {
            if (el.dataset.choicesInit) {
                return;
            }

            el.dataset.choicesInit = '1';

            const row = el.closest('.wpforms-field-option-row-unavailable_week_days');
            const hiddenInput = row.querySelector('input[type="hidden"]');

            const choices = new Choices(el, {
                removeItemButton: true,
                shouldSort: false,
                searchEnabled: true,
                placeholder: true,
                placeholderValue: 'Select weekdays',
            });

            // Restore saved values
            if (hiddenInput && hiddenInput.value) {
                let savedValues;

                try {
                    savedValues = JSON.parse(hiddenInput.value);
                } catch (e) {
                    savedValues = hiddenInput.value.split(',');
                }

                choices.removeActiveItems();
                choices.setChoiceByValue(savedValues);
            }

            // Keep saving on change
            el.addEventListener('change', function () {
                const values = choices.getValue(true);
                hiddenInput.value = values.join(',');
            });
        });

    },

    handleRestrictDate: function (e) {
        const value = $(this).val();
        const field = $(this).closest('.wpforms-field-option-group-inner');

        // Hide all groups first
        const groups = [
            '.wpforms-field-option-row-min_current_date',
            '.wpforms-field-option-row-pick_min_date',
            '.wpforms-field-option-row-max_current_date',
            '.wpforms-field-option-row-pick_max_date'
        ];
        $(groups.join(','), field).addClass('hidden');

        // Show the right group(s) based on value
        switch (value) {
            case 'current_min_date':
                $('.wpforms-field-option-row-min_current_date', field).removeClass('hidden');
                break;

            case 'pick_min_date':
                $('.wpforms-field-option-row-pick_min_date', field).removeClass('hidden');
                break;

            case 'current_max_date':
                $('.wpforms-field-option-row-max_current_date', field).removeClass('hidden');
                break;

            case 'pick_max_date':
                $('.wpforms-field-option-row-pick_max_date', field).removeClass('hidden');
                break;
        }
    },

    // show prodal
    handleShowProModal: function (e) {
        if (!isPro) {
            e.preventDefault();
            ShowProModal(wp.i18n.__('Upgrade to pro use this feature.', 'formrio-addons-for-wpforms'));
            return;
        }
    },
}

Builder.init();

$(document).ready(Builder.ready);

