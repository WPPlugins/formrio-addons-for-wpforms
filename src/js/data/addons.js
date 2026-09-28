/**
 * Single source of truth for all addons (fields + features + integrations)
 * shown on the Addons dashboard tab. Each item carries
 * `type: 'field' | 'feature' | 'integration'` — purely a display/filter
 * category. Toggle state for every item, regardless of type, persists into
 * one flat `data.addons` array on the `fawpf_settings` option.
 *
 * Exported as a function so wp.i18n.__() runs at call time.
 */
export default function getAddons() {
    return [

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
    ];
}
