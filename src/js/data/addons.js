/**
 * Single source of truth for all addons (fields + features + integrations)
 * shown on the Addons dashboard tab. Each item carries
 * `type: 'field' | 'feature' | 'integration'` — purely a display/filter
 * category. Toggle state for every item, regardless of type, persists into
 * one flat `data.addons` array on the `fawpf_settings` option.
 *
 * Items flagged `isPro: true` are upsell entries: they render with a "Pro"
 * badge and stay locked until the Premium companion plugin is active and
 * licensed (it flips `fawpf.isPro` to true). This baseline catalog is what
 * free users see; the Premium plugin can inject/override entries at runtime
 * via `fawpf.premiumAddons` (see the merge in getAddons()).
 *
 * Exported as a function so wp.i18n.__() runs at call time.
 */
export default function getAddons() {
    const addons = [

        // Fields
        {
            key: 'address',
            type: 'field',
            title: wp.i18n.__('Address', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('Adds a text field for entering addresses while submitting the form.', 'formrio-addons-for-wpforms'),
            doc: '#',
            video: '#',
        },
        {
            key: 'simple-captcha',
            type: 'field',
            title: wp.i18n.__('Simple Captcha', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('Integrates a simple captcha field to prevent spam during form submission.', 'formrio-addons-for-wpforms'),
            doc: '#',
            video: '#',
        },
        {
            key: 'dynamic-text',
            type: 'field',
            title: wp.i18n.__('Dynamic Text', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('Retrieves and displays dynamic data from the website in forms (useful for hidden fields)', 'formrio-addons-for-wpforms'),
            doc: '#',
            video: '#',
        },
        {
            key: 'country-list',
            type: 'field',
            title: wp.i18n.__('Country List', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('Provides a dropdown field listing countries for easy selection.', 'formrio-addons-for-wpforms'),
            doc: '#',
            video: '#',
        },
        {
            key: 'phone',
            type: 'field',
            title: wp.i18n.__('Phone', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('Creates a field specifically for phone number entries.', 'formrio-addons-for-wpforms'),
            doc: '#',
            video: '#',
        },
        {
            key: 'restrict-date',
            type: 'field',
            title: wp.i18n.__('Restrict Date', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('Prevents users from entering dates in the future.', 'formrio-addons-for-wpforms'),
            doc: '#',
            video: '#',
        },
        {
            key: 'date-time',
            type: 'field',
            title: wp.i18n.__('Date Time', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('Allows users to input both date and time in a single field.', 'formrio-addons-for-wpforms'),
            doc: '#',
            video: '#',
        },
        {
            key: 'star-rating',
            type: 'field',
            title: wp.i18n.__('Star Rating', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('Incorporates a field for users to leave a star rating.', 'formrio-addons-for-wpforms'),
            doc: '#',
            video: '#',
        },
        {
            key: 'yes-no',
            type: 'field',
            title: wp.i18n.__('Yes/No Field', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('Adds an accessible yes/no choice rendered as selectable buttons.', 'formrio-addons-for-wpforms'),
            doc: '#',
            video: '#',
        },
        {
            key: 'iban',
            type: 'field',
            title: wp.i18n.__('IBAN', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('Creates a field for users to input International Bank Account Numbers.', 'formrio-addons-for-wpforms'),
            doc: '',
            video: '#',
        },
        {
            key: 'website-url',
            type: 'field',
            title: wp.i18n.__('Website URL', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('Adds a field for collecting a validated website or URL address.', 'formrio-addons-for-wpforms'),
            doc: '#',
            video: '#',
        },
        {
            key: 'honeypot',
            type: 'field',
            title: wp.i18n.__('Honeypot', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('Implements a hidden field to help detect and block spam bots.', 'formrio-addons-for-wpforms'),
            isAdvanced: true,
            doc: '#',
            video: '#',
        },
        {
            key: 'hidden-field',
            type: 'field',
            title: wp.i18n.__('Hidden Field', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('Adds an invisible field to carry a static or dynamic value along with the form submission.', 'formrio-addons-for-wpforms'),
            isAdvanced: true,
            doc: '#',
            video: '#',
        },
        {
            key: 'section-divider',
            type: 'field',
            title: wp.i18n.__('Section Divider', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('Inserts a visual divider in the form to separate sections.', 'formrio-addons-for-wpforms'),
            isAdvanced: true,
            doc: '#',
            video: '#',
        },
        // Features
        {
            key: 'entries',
            type: 'feature',
            title: wp.i18n.__('Database Entries', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('Captures and stores form submissions, with easy data access in the WordPress admin area.', 'formrio-addons-for-wpforms'),
            doc: '#',
            video: '#',
        },
        // Integrations
        {
            key: 'webhooks',
            type: 'integration',
            title: wp.i18n.__('Webhooks', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('Send form submissions to any third-party URL — configure one or more connections per form in the form builder.', 'formrio-addons-for-wpforms'),
            doc: '#',
            video: '#',
        },
        {
            key: 'telegram',
            type: 'integration',
            title: wp.i18n.__('Telegram', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('Send form submissions as a message to a Telegram chat or channel via a bot — configure per form in the form builder.', 'formrio-addons-for-wpforms'),
            doc: '#',
            video: '#',
        },

        // -----------------------------------------------------------------
        // Premium addons (upsell entries — locked until Premium is active + licensed)
        // -----------------------------------------------------------------
        {
            key: 'password',
            type: 'field',
            title: wp.i18n.__('Password', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('Adds a masked password input with a show/hide toggle and an optional minimum length.', 'formrio-addons-for-wpforms'),
            isPro: true,
            doc: '#',
            video: '#',
        },
        {
            key: 'color-picker',
            type: 'field',
            title: wp.i18n.__('Color Picker', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('Lets visitors pick a color from a full color picker.', 'formrio-addons-for-wpforms'),
            isPro: true,
            doc: '#',
            video: '#',
        },
        {
            key: 'range-slider',
            type: 'field',
            title: wp.i18n.__('Range Slider', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('Lets visitors choose a numeric value with a draggable slider.', 'formrio-addons-for-wpforms'),
            isPro: true,
            doc: '#',
            video: '#',
        },
        {
            key: 'file-upload',
            type: 'field',
            title: wp.i18n.__('File Upload', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('A drag-and-drop file upload field with progress and file-type controls.', 'formrio-addons-for-wpforms'),
            isPro: true,
            doc: '#',
            video: '#',
        },
        {
            key: 'image-upload',
            type: 'field',
            title: wp.i18n.__('Image Upload', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('A drag-and-drop image upload field with live thumbnails.', 'formrio-addons-for-wpforms'),
            isPro: true,
            doc: '#',
            video: '#',
        },
        {
            key: 'signature',
            type: 'field',
            title: wp.i18n.__('Signature', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('Lets visitors sign the form with a mouse, finger or stylus.', 'formrio-addons-for-wpforms'),
            isPro: true,
            doc: '#',
            video: '#',
        },
        {
            key: 'user-registration',
            type: 'feature',
            title: wp.i18n.__('User Registration', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('Create WordPress user accounts from form submissions, with field mapping and roles.', 'formrio-addons-for-wpforms'),
            isPro: true,
            doc: '#',
            video: '#',
        },
        {
            key: 'pre-populate',
            type: 'feature',
            title: wp.i18n.__('Prepopulate Fields', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('Prefill form fields from the logged-in user, URL parameters, post meta and more.', 'formrio-addons-for-wpforms'),
            isPro: true,
            doc: '#',
            video: '#',
        },
        {
            key: 'redirection',
            type: 'feature',
            title: wp.i18n.__('Redirection', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('Redirect visitors to a custom URL after a successful submission.', 'formrio-addons-for-wpforms'),
            isPro: true,
            doc: '#',
            video: '#',
        },
        {
            key: 'zapier',
            type: 'integration',
            title: wp.i18n.__('Zapier', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('Send submissions to a Zapier Catch Hook — and on to 6,000+ apps — configured per form in the builder.', 'formrio-addons-for-wpforms'),
            isPro: true,
            doc: '#',
            video: '#',
        },
        {
            key: 'mailchimp',
            type: 'integration',
            title: wp.i18n.__('Mailchimp', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('Subscribe form submitters to a Mailchimp audience, with field mapping per form.', 'formrio-addons-for-wpforms'),
            isPro: true,
            doc: '#',
            video: '#',
        },
        {
            key: 'captcha',
            type: 'integration',
            title: wp.i18n.__('Captcha', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('Protect forms with Google reCAPTCHA, hCaptcha or Cloudflare Turnstile.', 'formrio-addons-for-wpforms'),
            isPro: true,
            doc: '#',
            video: '#',
        },
    ];

    // The Premium companion plugin can inject additional entries (or override
    // the baseline above) at runtime through `fawpf.premiumAddons`, so new
    // Premium addons ship without needing a free-plugin release.
    const extra = (window.fawpf && window.fawpf.premiumAddons) || [];

    if (!extra.length) {
        return addons;
    }

    const merged = addons.slice();

    extra.forEach(item => {
        const index = merged.findIndex(addon => addon.key === item.key);

        if (index > -1) {
            merged[index] = { ...merged[index], ...item };
        } else {
            merged.push(item);
        }
    });

    return merged;
}
