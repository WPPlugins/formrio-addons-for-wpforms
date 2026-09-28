$ = jQuery;

const Captcha = {
    widgets: [],

    init: function () {
        window.recaptchaCallback = function () {

            const elements = document.querySelectorAll('.fawpf-recaptcha');

            for (let i = 0; i < elements.length; i++) {
                const element = elements[i];

                const params = {
                    'sitekey': element?.getAttribute('data-sitekey'),
                    'size': element?.getAttribute('data-size'),
                    'theme': element?.getAttribute('data-theme'),
                };

                const widgetId = grecaptcha.render(element, params);

                Captcha.widgets.push(widgetId);
            }

        }
    },

    ready: function () {
        $(document).on('wpcf7submit', Captcha.resetCaptcha);
    },


    resetCaptcha: function () {
        for (let i = 0; i < Captcha.widgets.length; i++) {
            grecaptcha.reset(Captcha.widgets[i]);
        }
    }

}

export default Captcha;