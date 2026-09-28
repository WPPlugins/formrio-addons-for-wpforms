/**
 * "Webhooks" builder panel behavior.
 *
 * Blocks use WPForms core's own `wpforms-builder-settings-block-*` markup
 * convention (the same one Notifications/Confirmations use), so clone,
 * delete, collapse/expand and rename are handled for free by core's own
 * settings-panel.js (always loaded in Lite, not Pro-gated). Only "Add New
 * Webhook" needs custom JS here, since core's built-in Add flow IS Pro-gated
 * (`wpforms_builder.pro`).
 *
 * The remaining behavior here is ours alone: adding a block from the
 * server-rendered template, and showing/hiding a block's fields based on
 * its own "Enable this webhook" toggle, plus the "Send Test Request" button.
 */
export default function initWebhooksPanel() {

    const $ = jQuery;

    const $list = $('#fawpf-webhooks-list');

    if (!$list.length) {
        return;
    }

    const removeEmptyState = () => {
        $list.find('.fawpf-webhooks-empty').remove();
    };

    /* ---------------------------------------------------------------------
     * Add
     * ------------------------------------------------------------------ */

    $(document).on('click', '.fawpf-webhook-add', function (e) {
        e.preventDefault();

        const $btn = $(this);
        const nextId = parseInt($btn.attr('data-next-id'), 10) || 1;

        const template = $('#fawpf-webhook-template-block').html();

        if (!template) {
            return;
        }

        const html = template.split('%id%').join(nextId);

        removeEmptyState();

        const $block = $(html).appendTo($list);

        $btn.attr('data-next-id', nextId + 1);

        // New blocks start with the name ready to edit.
        $block.find('.wpforms-builder-settings-block-edit').trigger('click');

        $('#wpforms-builder').trigger('wpformsSettingsBlockAdded', [$block]);
    });

    /* ---------------------------------------------------------------------
     * Enable toggle — shows/hides the rest of the block's fields
     * ------------------------------------------------------------------ */

    $(document).on('change', '.fawpf-webhook-enabled-toggle', function () {
        const $block = $(this).closest('.fawpf-webhook');

        $block.find('.fawpf-webhook-fields').toggle(this.checked);
    });

    /* ---------------------------------------------------------------------
     * Send Test Request
     * ------------------------------------------------------------------ */

    $(document).on('click', '.fawpf-webhook-test-btn', function (e) {
        e.preventDefault();

        const $btn = $(this);
        const $block = $btn.closest('.fawpf-webhook');
        const $result = $block.find('.fawpf-webhook-test-result');

        const url = $block.find('.fawpf-webhook-url-input').val();
        const method = $block.find('select[name*="[method]"]').val();
        const format = $block.find('input[name*="[format]"]:checked').val();

        if (!url) {
            $result.removeClass('is-success').addClass('is-error').text(wp.i18n.__('Please enter a URL first.', 'formrio-addons-for-wpforms'));
            return;
        }

        $btn.prop('disabled', true);
        $result.removeClass('is-success is-error').text(wp.i18n.__('Sending…', 'formrio-addons-for-wpforms'));

        const urlParams = new URLSearchParams(window.location.search);

        $.post(fawpf.ajaxUrl, {
            action: 'fawpf_webhooks_test',
            nonce: fawpf.nonce,
            form_id: urlParams.get('form_id') || 0,
            url,
            method,
            format,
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

    /* ---------------------------------------------------------------------
     * Keep the empty state in sync with core's own delete/clone events.
     * ------------------------------------------------------------------ */

    $('#wpforms-builder').on('wpformsSettingsBlockDeleted wpformsSettingsBlockCloned', () => {
        if ($list.find('.fawpf-webhook').length) {
            removeEmptyState();
            return;
        }

        if (!$list.find('.fawpf-webhooks-empty').length) {
            $list.html(
                '<div class="fawpf-webhooks-empty"><p>' +
                wp.i18n.__('You haven\'t added any webhooks yet.', 'formrio-addons-for-wpforms') +
                '</p></div>'
            );
        }
    });
}
