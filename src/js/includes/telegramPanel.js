/**
 * "Telegram" builder panel behavior.
 *
 * Unlike Webhooks, there's no repeater here — just one enable toggle that
 * shows/hides the rest of the section's fields, and a "Send Test Message"
 * button.
 */
export default function initTelegramPanel() {

    const $ = jQuery;

    const $section = $('.wpforms-panel-content-section-fawpf_telegram');

    if (!$section.length) {
        return;
    }

    /* ---------------------------------------------------------------------
     * Enable toggle — shows/hides the rest of the section's fields
     * ------------------------------------------------------------------ */

    $(document).on('change', '.fawpf-telegram-enabled-toggle', function () {
        $section.find('.fawpf-telegram-fields').toggle(this.checked);
    });

    /* ---------------------------------------------------------------------
     * Send Test Message
     * ------------------------------------------------------------------ */

    $(document).on('click', '.fawpf-telegram-test-btn', function (e) {
        e.preventDefault();

        const $btn = $(this);
        const $result = $section.find('.fawpf-telegram-test-result');

        const botToken = $section.find('.fawpf-telegram-bot-token-input').val();
        const channelId = $section.find('.fawpf-telegram-channel-id-input').val();
        const customMessage = $section.find('.fawpf-telegram-message-input').val();

        if (!botToken || !channelId) {
            $result.removeClass('is-success').addClass('is-error').text(wp.i18n.__('Please enter both a Bot Token and a Channel ID first.', 'formrio-addons-for-wpforms'));
            return;
        }

        $btn.prop('disabled', true);
        $result.removeClass('is-success is-error').text(wp.i18n.__('Sending…', 'formrio-addons-for-wpforms'));

        $.post(fawpf.ajaxUrl, {
            action: 'fawpf_telegram_test',
            nonce: fawpf.nonce,
            bot_token: botToken,
            channel_id: channelId,
            custom_message: customMessage,
        })
            .done(response => {
                if (response.success) {
                    $result.removeClass('is-error').addClass('is-success').text(response.data.message);
                } else {
                    $result.removeClass('is-success').addClass('is-error').text(response.data.message || wp.i18n.__('Request failed.', 'formrio-addons-for-wpforms'));
                }
            })
            .fail(() => {
                $result.removeClass('is-success').addClass('is-error').text(wp.i18n.__('Request failed.', 'formrio-addons-for-wpforms'));
            })
            .always(() => {
                $btn.prop('disabled', false);
            });
    });
}
