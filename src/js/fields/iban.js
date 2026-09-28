$ = jQuery;

const Iban = {
    init: function () {
        $('.wpforms-field-fawpf_iban').each(function () {
            const element = $(this).find('input');

            element.on('input', function () {
                let value = $(this).val().replace(/\s/g, "").toUpperCase();
                $(this).val(value.replace(/(.{4})/g, "$1 ").trim());
            });
        });

    },
}

export default Iban;