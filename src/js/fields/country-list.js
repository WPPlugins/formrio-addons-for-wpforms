$ = jQuery;

const CountryList = {
    init: function () {
        // Smart/international style: text inputs enhanced with a flag + search.
        $('.wpforms-field-fawpf_country_list input.fawpf_country_field').each(function () {
            const element = $(this);

            if (element.data('countrySelectInit')) {
                return;
            }

            element.data('countrySelectInit', true);
            CountryList.initCountryList(element);
        });
    },

    initCountryList: function (countryListElement) {
        const defaultCountry = (countryListElement.data('default-country') || 'us').toLowerCase();

        // The input may already hold a country name (e.g. failed validation
        // re-render); keep the selected flag in sync with it.
        $(countryListElement).countrySelect({
            defaultCountry: defaultCountry,
            responsiveDropdown: true,
        });

        const currentValue = countryListElement.val();

        if (currentValue && !countryListElement.data('countrySelectName')) {
            countryListElement.data('countrySelectName', currentValue);
            countryListElement.countrySelect('setCountry', currentValue);
        }
    },
}

export default CountryList;
