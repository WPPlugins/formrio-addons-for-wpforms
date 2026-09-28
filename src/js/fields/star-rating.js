$ = jQuery;

const StarRating = {
    init: function () {
        $(document).on('mouseover', '.fawpf-star-rating', StarRating.handleStarHover);
        $(document).on('click', '.fawpf-star-rating', StarRating.handleStarClick);
        $(document).on('mouseout', '.fawpf-star-rating', StarRating.handleStarMouseOut);
        $('.fawpf-star-rating').each((index, element) => {
            StarRating.initDefaultStarClick(element);
        });
    },

    handleStarHover: function () {
        const rating = $(this).data('value');
        const parent = $(this).closest('.fawpf-star-rating-wrap');
        const stars = parent.find('.fawpf-star-rating');

        stars.removeClass('active');

        for (let i = 0; i < rating; i++) {
            stars.eq(i).addClass('active');
        }
    },

    handleStarClick: function () {
        const style = $(this).closest('.fawpf-star-rating-wrap').data('style');
        const rating = $(this).data('value');
        const parent = $(this).closest('.wpforms-field-fawpf_star_rating');
        const stars = parent.find('.fawpf-star-rating');
        const input = parent.find('input');
        input.val(rating);

        parent.find('em.wpforms-error').remove();

        stars.removeClass('active');

        for (let i = 0; i < rating; i++) {
            stars.eq(i).addClass('active');
        }

        if (parseFloat(style) === 3) {
            let messageElement = parent.next('.rating-message');

            if (messageElement.length === 0) {
                messageElement = $('<div class="rating-message"></div>');
                parent.after(messageElement);
            }

            let message;
            switch (rating) {
                case 1:
                    message = wp.i18n.__('Very Bad! 😞', 'formrio-addons-for-wpforms');
                    break;
                case 2:
                    message = wp.i18n.__('Bad! 😟', 'formrio-addons-for-wpforms');
                    break;
                case 3:
                    message = wp.i18n.__('Okay 😐', 'formrio-addons-for-wpforms');
                    break;
                case 4:
                    message = wp.i18n.__('Good! 🙂', 'formrio-addons-for-wpforms');
                    break;
                case 5:
                    message = wp.i18n.__('Excellent! 😁', 'formrio-addons-for-wpforms');
                    break;
                default:
                    message = wp.i18n.__('Please provide a rating.', 'formrio-addons-for-wpforms');
                    break;
            }

            messageElement.text(message);
        }
    },

    initDefaultStarClick: function (element) {
        const wrapper = element.closest('.fawpf-star-rating-wrap');
        const style = wrapper.getAttribute('data-style');
        const rating = parseInt(element.getAttribute('data-default'), 10);

        const stars = wrapper.querySelectorAll('.fawpf-star-rating');
        const input = wrapper.parentElement.querySelector('input');

        input.value = rating;

        stars.forEach(star => star.classList.remove('active'));
        for (let i = 0; i < rating; i++) {
            stars[i].classList.add('active');
        }

        if (parseInt(style, 10) === 3) {
            let messageElement = wrapper.parentElement.querySelector('.rating-message');

            if (!messageElement) {
                messageElement = document.createElement('div');
                messageElement.classList.add('rating-message');
                wrapper.parentElement.appendChild(messageElement);
            }

            let message;
            switch (rating) {
                case 1: message = wp.i18n.__('Very Bad! 😞', 'formrio-addons-for-wpforms'); break;
                case 2: message = wp.i18n.__('Bad! 😟', 'formrio-addons-for-wpforms'); break;
                case 3: message = wp.i18n.__('Okay 😐', 'formrio-addons-for-wpforms'); break;
                case 4: message = wp.i18n.__('Good! 🙂', 'formrio-addons-for-wpforms'); break;
                case 5: message = wp.i18n.__('Excellent! 😁', 'formrio-addons-for-wpforms'); break;
                default: message = wp.i18n.__('Please provide a rating.', 'formrio-addons-for-wpforms'); break;
            }

            messageElement.textContent = message;
        }
    },

    handleStarMouseOut: function () {
        const parent = $(this).closest('.fawpf-star-rating-wrap');
        const stars = parent.find('.fawpf-star-rating');
        const input = parent.siblings('input');

        stars.removeClass('active');

        const selected = parseInt(input.val() || 0, 10);

        for (let i = 0; i < selected; i++) {
            stars.eq(i).addClass('active');
        }
    }
}

export default StarRating;

