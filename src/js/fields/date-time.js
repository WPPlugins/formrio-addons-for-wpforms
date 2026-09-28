$ = jQuery;

const DateTime = {
    init: function () {
        $('.wpforms-field-fawpf_date_time input').each(function () {
            DateTime.initDateTimePicker($(this));
        });
    },

    initDateTimePicker: function (element) {
        if (typeof $.datetimepicker === 'undefined') {
            return;
        }

        let data = {
            step: 30,
            format: 'Y-m-d h:i A',
            formatDate: 'Y-m-d',
            formatTime: 'h:i A',
            todayButton: false,
            scrollInput: false,
            scrollMonth: false,
            scrollTime: false,
            timepickerScrollbar: false,
            closeOnTimeSelect: true,
            closeOnWithoutClick: true,
            closeOnInputClick: true,
            allowBlank: true,
            validateOnBlur: false,
            mask: true,
        };

        // check is premium
        if (fawpf.isPro) {
            const extractDateFormat = (dateTimeFormat) => {
                const dateFormatMap = {
                    'm/d/Y h:i A': 'm/d/Y',
                    'm/d/Y H:i': 'm/d/Y',
                    'd/m/Y h:i A': 'd/m/Y',
                    'd/m/Y H:i': 'd/m/Y',
                    'd.m.Y h:i A': 'd.m.Y',
                    'd.m.Y H:i': 'd.m.Y',
                    'm/d/Y': 'm/d/Y',
                    'd/m/Y': 'd/m/Y',
                    'd.m.Y': 'd.m.Y',
                    'n/j/y': 'n/j/y',
                    'm/d/y': 'm/d/y',
                    'M/d/Y': 'M/d/Y',
                    'y/m/d': 'y/m/d',
                    'Y-m-d': 'Y-m-d',
                    'd-M-y': 'd-M-y',
                    'h:i A': null,
                    'H:i': null
                };

                return dateFormatMap[dateTimeFormat] || null;
            };

            const extractTimeFormat = (dateTimeFormat) => {
                const timeFormatMap = {
                    'm/d/Y h:i A': 'h:i A',
                    'm/d/Y H:i': 'H:i',
                    'd/m/Y h:i A': 'h:i A',
                    'd/m/Y H:i': 'H:i',
                    'd.m.Y h:i A': 'h:i A',
                    'd.m.Y H:i': 'H:i',
                    'h:i A': 'h:i A',
                    'H:i': 'H:i'
                };

                return timeFormatMap[dateTimeFormat] || null;
            };

            const format = element.data('format');
            const dateFormat = extractDateFormat(format);
            const timeFormat = extractTimeFormat(format);

            // check time format and off time picker
            if (timeFormat === null) {
                data = { ...data, timepicker: false };
            } else {
                data = { ...data, format: format, formatTime: timeFormat };

                if (timeFormat.includes('A')) {
                    data = { ...data, ampm: true };
                }
            }

            // check time format and off date picker
            if (dateFormat === null) {
                data = { ...data, datepicker: false };
            } else {
                data = { ...data, format: format, formatDate: dateFormat };
            }
        }

        $(`[name="${element.attr('name')}"]`).datetimepicker(data);
    },

}

export default DateTime;

