$ = jQuery;

const RestrictDate = {
    init: function () {
        $('.wpforms-field-fawpf_restrict_date').each(function () {
            const element = $(this).find('input.fawpf_restrict_date_field');
            RestrictDate.initRestrictDate(element);
        })
    },

    // init restrict date
    initRestrictDate: function (element) {
        const format = element.data('format');
        const minDate = element.data('min_date');
        const maxDate = element.data('max_date');
        let pickMinDate;
        let pickMaxDate;

        if (minDate == 'current_min_date') {
            const dateAdjustment = element.data('min_current_date_adjustment'); // +, -
            const currentDate = element.data('min_current_date'); // numeric number ex: 10
            const currentDateType = element.data('min_current_date_type'); // days, months, year

            // calculate min date
            pickMinDate = RestrictDate.calculateDate(dateAdjustment, currentDate, currentDateType);

        } else {
            pickMinDate = element.data('pick_min_date');
        }

        if (maxDate == 'current_max_date') {
            const maxDateAdjustment = element.data('max_current_date_adjustment');
            const maxCurrentDate = element.data('max_current_date');
            const maxCurrentDateType = element.data('max_current_date_type');

            // calculate max date
            pickMaxDate = RestrictDate.calculateDate(maxDateAdjustment, maxCurrentDate, maxCurrentDateType);
        } else {
            pickMaxDate = element.data('pick_max_date');
        }

        const unavailableWeekDays = (element.data('unavailable_week_days') || '')
            .toString()
            .split(',')
            .map((day) => parseInt(day, 10))
            .filter((day) => !isNaN(day));

        const excludeDays = (element.data('exclude_days') || '').toString().split('\n').filter(Boolean);

        const config = {
            dateFormat: format,
            showWeek: false,
            beforeShowDay: function (date) {
                const day = date.getDay();
                if (unavailableWeekDays.includes(day)) {
                    return [false, '', 'Unavailable'];
                }

                const dateStr = $.datepicker.formatDate('yy-mm-dd', date);
                if (excludeDays.includes(dateStr)) {
                    return [false, '', 'Unavailable date'];
                }

                return [true, '', ''];
            }
        };

        // init datepicker
        element
            .datepicker(config)
            .datepicker("option", "minDate", pickMinDate)
            .datepicker("option", "maxDate", pickMaxDate)
    },

    calculateDate: function (adjust, days, type) {
        const dateAdjustment = adjust;
        const currentDate = parseInt(days, 10);
        const adjustmentValue = isNaN(currentDate) ? 0 : currentDate;
        const currentDateType = (type || 'days').toString().toLowerCase();

        let culculatedcurrentDate = new Date();

        const adjustment = dateAdjustment === '-' ? -adjustmentValue : adjustmentValue;

        switch (currentDateType) {
            case 'days':
                culculatedcurrentDate.setDate(culculatedcurrentDate.getDate() + adjustment);
                break;
            case 'months':
                culculatedcurrentDate.setMonth(culculatedcurrentDate.getMonth() + adjustment);
                break;
            case 'years':
                culculatedcurrentDate.setFullYear(culculatedcurrentDate.getFullYear() + adjustment);
                break;
            default:
                console.warn("Unknown date type:", currentDateType);
        }

        return culculatedcurrentDate.toISOString().split('T')[0];
    }

}

export default RestrictDate;