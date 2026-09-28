const $ = jQuery;

const app = {
    init: () => {

    },

    ready: () => {
        // Handle classic editor inserter
        $(document).on('click', '#fawpf-contact-form', app.handleCF7Inserter);
    },

    handleCF7Inserter: function (e) {
        e.preventDefault();

        // remove
        $('#fawpf-form-dropdown').remove();

        const {forms} = fawpf;

        // Create a dropdown menu
        let dropdown = $('<div id="fawpf-form-dropdown"></div>');

        if (forms.length === 0) {
            return;
        }

        Object.entries(forms).forEach(function ([ID, post_title]) {
            const item = $(`<div class="fawpf-form-item">${post_title}</div>`);
            item.on('click', function () {
                wp.media.editor.insert(`[contact-form-7 id=${ID} title="${post_title}"]`);
                dropdown.hide();
            });
            dropdown.append(item);
        });

        $('body').append(dropdown);

        const offset = $(this).offset();

        dropdown.css({
            top: offset.top + $(this).outerHeight(),
            left: offset.left
        }).toggle();

        // hide dropdown
        $(document).on('click', function (e) {
            if (!$(e.target).closest('#fawpf-form-dropdown').length) {
                dropdown.hide();
            }
        });
    },

}


app.init();
$(document).ready(app.ready);

