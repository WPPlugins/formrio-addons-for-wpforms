const $ = jQuery;

// Hook the phone field into WPForms' jQuery Validate (the input carries
// data-rule-fawpf-phone="true" when frontend validation is enabled), so an
// invalid number blocks form submission.
if (typeof $.validator !== 'undefined') {
    $.validator.addMethod('fawpf-phone', function (value, element) {
        if (this.optional(element)) {
            return true;
        }

        const $el = $(element);
        const format = $el.data('format') || 'smart';

        // US: exactly 10 digits.
        if (format === 'us') {
            return /^[0-9\-+()\s]+$/.test(value) && value.replace(/\D/g, '').length === 10;
        }

        // Smart/International: ask intl-tel-input for a real validity check.
        const iti = $el.data('itiInstance') || (window.intlTelInput && window.intlTelInput.getInstance ? window.intlTelInput.getInstance(element) : null);

        if (iti) {
            return iti.isValidNumberPrecise();
        }

        // Fallback (library missing): at least one digit.
        return /^[0-9\-+()\s]+$/.test(value) && value.replace(/\D/g, '').length > 0;
    }, 'Please enter a valid phone number.');
}

const Phone = {
    init() {
        $('.fawpf_phone_field').each((index, element) => {
            const format = $(element).data('format') || 'smart';

            if (format === 'us') {
                Phone.initUsMask(element);
                return;
            }

            if (format !== 'smart' && format !== 'international') {
                return;
            }

            if (typeof window.intlTelInput === 'undefined') {
                console.warn('intlTelInput not loaded');
                return;
            }

            // Initialize phone field
            this.initPhone(element, format);

            // Bind validation per element if needed
            if ($(element).data('validation')) {
                $(element).on('blur', () => {
                    this.validatePhone(element);
                });
            }
        });
    },

    initUsMask: function (element) {
        let placeholderText = $(element).attr('placeholder') || '(000) 000-0000';
        $(element).mask('(000) 000-0000', { placeholder: placeholderText });
    },

    initPhone(element, format) {
        const geoIp = $(element).data('geoip') || false;

        // International keeps the full dial code visible with a dropdown;
        // smart formats the local national number as the user types.
        const isInternational = format === 'international';

        const options = {
            separateDialCode: isInternational,
            strictMode: true,
            // Replaces the removed `nationalMode` option (intl-tel-input v25+).
            numberDisplayFormat: isInternational ? 'INTERNATIONAL' : 'NATIONAL',
        };

        if (geoIp) {
            // Replaces the removed `geoIpLookup` option: v25+ expects an async
            // lookup that returns a Promise resolving to an iso2 code.
            options.initialCountryLookup = function () {
                return new Promise(function (resolve) {
                    $.get('https://ipinfo.io', function (resp) {
                        resolve(resp && resp.country ? resp.country : '');
                    }, 'jsonp');
                });
            };
        } else {
            options.initialCountry = $(element).data('default-country') || 'us';
        }

        const iti = window.intlTelInput(element, options);

        // Attach iti instance for later use
        $(element).data('itiInstance', iti);
    },

    validatePhone(element) {
        const $el = $(element);
        const iti = $el.data('itiInstance');

        if (!element.value || !iti) {
            return;
        }

        const valid = iti.isValidNumberPrecise();

        if (!valid) {
            $el.addClass('wpforms-error').removeClass('wpforms-valid');

            const $field = $el.closest('.wpforms-field');
            let $error = $field.find('.wpforms-error.fawpf-phone-error');

            if (!$error.length) {
                $error = $('<label class="wpforms-error fawpf-phone-error" for="' + element.id + '">Invalid phone number. Please fill correct phone number.</label>');
                $field.append($error);
            }

            $field.addClass('wpforms-has-error');
        } else {
            $el.removeClass('wpforms-error').addClass('wpforms-valid');
            $el.closest('.wpforms-field')
                .removeClass('wpforms-has-error')
                .find('.wpforms-error.fawpf-phone-error')
                .remove();
        }
    },
};

export default Phone;
