import CountryList from "./fields/country-list";
import Phone from "./fields/phone";
import DateTime from "./fields/date-time";
import StarRating from "./fields/star-rating";
import YesNo from "./fields/yes-no";
import Captcha from "./fields/captcha";
import Iban from "./fields/iban";
import RestrictDate from "./fields/restrict-date";
import FileUpload from "./fields/file-upload";


; (function ($) {

    const { isPro } = fawpf;

    const app = {
        init: () => {
            Captcha.init();
        },

        ready: () => {
            CountryList.init();
            Phone.init();
            DateTime.init();
            Iban.init();
            StarRating.init();
            YesNo.init();
            RestrictDate.init();
            FileUpload.init();
        }
    }

    app.init();
    $(document).ready(app.ready);

})(jQuery);
