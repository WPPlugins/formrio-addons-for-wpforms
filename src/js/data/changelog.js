/**
 * Release history — shared by the Changelog tab (full list) and the
 * Home tab "What's New" teaser (latest entry only).
 * Newest release first.
 */
export default function getChangelog() {
    return [
        {
            version: 'v1.0.3',
            date: '26-12-26',
            new: [],
            fix: [
                wp.i18n.__('File Upload: uploaded file data is now sanitized and verified before processing', 'formrio-addons-for-wpforms'),
                wp.i18n.__('Database Entries: database queries updated to meet WordPress coding standards', 'formrio-addons-for-wpforms'),
            ],
            enhancement: [
                wp.i18n.__('Admin screens now use createRoot(), ready for React 19 in upcoming WordPress versions', 'formrio-addons-for-wpforms'),
            ]
        },
        {
            version: 'v1.0.2',
            date: '20-11-26',
            new: [
                wp.i18n.__('File Upload Field has been added', 'formrio-addons-for-wpforms'),
            ],
            fix: [],
            enhancement: []
        },
        {
            version: 'v1.0.1',
            date: '09-10-26',
            new: [
                wp.i18n.__('Yes/No Field has been added', 'formrio-addons-for-wpforms'),
            ],
            fix: [],
            enhancement: []
        },
        {
            version: 'v1.0.0',
            date: '27-09-26',
            new: [
                wp.i18n.__('Initial Release', 'formrio-addons-for-wpforms'),
            ],
            fix: [],
            enhancement: []
        },
    ];
}
