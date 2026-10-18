$ = jQuery;

const YesNo = {
    init: function () {
        $(document).on('change', '.fawpf-yesno__input', YesNo.handleChange);

        $('.fawpf-yesno').each(function () {
            YesNo.sync($(this));
        });
    },

    handleChange: function () {
        YesNo.sync($(this).closest('.fawpf-yesno'));
    },

    // Keep the hidden mirror (read by WPForms' conditional logic) in step with
    // the native radios. The radios themselves are the submitted source of truth.
    sync: function ($group) {
        const $checked = $group.find('.fawpf-yesno__input:checked');

        $group.find('.fawpf-yesno__value').val($checked.length ? $checked.val() : '');
    }
}

export default YesNo;
