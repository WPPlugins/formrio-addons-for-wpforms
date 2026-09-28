import ShowProModal from "./includes/ProModal";
import initWebhooksPanel from "./includes/webhooksPanel";
import initTelegramPanel from "./includes/telegramPanel";

const { isPro, settings } = fawpf;

const $ = jQuery;

const Builder = {

    init: () => {

    },

    ready: () => {
        Builder.initDateInputs();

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

