import Dashboard from "./components/Dashboard";
import { mount } from "./includes/render";

const $ = jQuery;

const app = {

    init: () => {
        const element = document.getElementById('fawpf-dashboard');

        if (element) {
            mount(<Dashboard />, element);
        }
    },

    ready: () => {
        // Handle Google Drive Authentication
        $(document).on('click', '.fawpf-auth-btn', app.handleAuth);


        // toggle faq
        $(document).on('click', '.faq-header', app.handleFaqItem);

        // toggle changelog
        $(document).on('click', '.changelog-item .header', app.handleChangelogItem);

    },

    handleAuth: function (e) {
        e.preventDefault();

        const url = $(this).data('url');
        const width = 600;
        const height = 600;
        const left = (screen.width / 2) - (width / 2);
        const top = (screen.height / 2) - (height / 2);

        const authWindow = window.open(url, 'fawpf-auth', 'width=' + width + ',height=' + height + ',left=' + left + ',top=' + top);
    },


    handleFaqItem: function (e) {
        $(this).parent().toggleClass('active');
    },

    handleChangelogItem: function (e) {
        $(this).parent().toggleClass('active');
    },

}

app.init();

$(document).ready(app.ready);

