import getAddons from "../../data/addons";
import { getAddonIcon } from "../../data/addonIcons";
import getChangelog from "../../data/changelog";

const { useMemo } = React;

export default function Home({ setTab }) {

    const { isPro } = fawpf;

    const addons = useMemo(getAddons, []);

    const quickActions = [
        {
            key: 'addons',
            tab: 'addons',
            icon: 'dashicons-screenoptions',
            title: wp.i18n.__('Manage Addons', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('Manage useful fields, features, and integrations from one place.', 'formrio-addons-for-wpforms'),
            linkLabel: wp.i18n.__('Open Addons', 'formrio-addons-for-wpforms'),
        },
        {
            key: 'help',
            tab: 'help',
            icon: 'dashicons-sos',
            title: wp.i18n.__('Get Help', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('Need a hand? Get dedicated support from our team whenever you need it.', 'formrio-addons-for-wpforms'),
            linkLabel: wp.i18n.__('Open Help', 'formrio-addons-for-wpforms'),
        },
    ];

    const latestRelease = getChangelog()[0];

    const releaseItems = latestRelease ? [
        ...latestRelease.new.map(text => ({ text, type: 'new', icon: 'dashicons-plus-alt2' })),
        ...latestRelease.fix.map(text => ({ text, type: 'fix', icon: 'dashicons-saved' })),
        ...latestRelease.enhancement.map(text => ({ text, type: 'enhancement', icon: 'dashicons-star-filled' })),
    ].slice(0, 4) : [];

    // Only keys that exist in data/addons.js render here — most of the old
    // list (multistep, booking, conditional, ...) was Pro/legacy and got
    // filtered out, leaving a single card. Show real popular free addons.
    const highlightKeys = ['entries', 'phone', 'date-time', 'star-rating', 'country-list', 'dynamic-text', 'honeypot', 'webhooks'];
    const highlights = highlightKeys
        .map(key => addons.find(item => item.key === key))
        .filter(Boolean);

    return (
        <div className="fawpf-dashboard-content content-home">

            {/* Hero */}
            <div className="fawpf-home-hero">

                <div className="hero-content">
                    <h1>{wp.i18n.__('Formrio Addons for WPForms', 'formrio-addons-for-wpforms')}</h1>

                    <p>{wp.i18n.__('Supercharge WPForms with 16+ smart fields, features, and powerful integrations. Designed to help you build better forms, collect more useful data, and automate what happens after every submission.', 'formrio-addons-for-wpforms')}</p>

                    <div className="hero-actions">
                        <button type="button" className="fawpf-btn-primary" onClick={() => setTab('addons')}>
                            {wp.i18n.__('Explore Addons', 'formrio-addons-for-wpforms')}
                        </button>

                        <button type="button" className="fawpf-btn-ghost" onClick={() => setTab('help')}>
                            {wp.i18n.__('Get Help', 'formrio-addons-for-wpforms')}
                        </button>
                    </div>
                </div>

                <div className="hero-video">
                    <iframe src="https://www.youtube.com/embed/Y0JppbubNNM?rel=0"
                        title={wp.i18n.__('Formrio Addons for WPForms - Video Overview', 'formrio-addons-for-wpforms')}
                        frameBorder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowFullScreen></iframe>
                </div>

            </div>

            {/* Quick actions */}
            <div className="content-heading heading-quick-actions">
                <h2>{wp.i18n.__('Quick Actions', 'formrio-addons-for-wpforms')}</h2>
            </div>

            <div className="fawpf-home-actions">
                {quickActions.map(({ key, tab, icon, title, description, linkLabel }) => (
                    <div className="fawpf-home-action-card" key={key} onClick={() => setTab(tab)}>
                        <span className={`card-icon dashicons ${icon}`}></span>
                        <h3>{title}</h3>
                        <p>{description}</p>
                        <span className="card-link">
                            {linkLabel} <span aria-hidden="true">→</span>
                        </span>
                    </div>
                ))}
            </div>

            {/* What's New */}
            {!!latestRelease &&
                <div className="fawpf-home-whatsnew">
                    <div className="whatsnew-head">
                        <h2>{wp.i18n.__('What’s New', 'formrio-addons-for-wpforms')}</h2>
                        <span className="fawpf-badge badge-type">{latestRelease.version}</span>
                        <span className="whatsnew-date">{latestRelease.date}</span>

                        <a
                            className="card-link"
                            href="#"
                            onClick={e => { e.preventDefault(); setTab('changelog'); }}
                        >
                            {wp.i18n.__('See full changelog', 'formrio-addons-for-wpforms')} <span aria-hidden="true">→</span>
                        </a>
                    </div>

                    <ul className="whatsnew-items">
                        {releaseItems.map(({ text, type, icon }, index) => (
                            <li className={`item-${type}`} key={index}>
                                <i className={`dashicons ${icon}`}></i>
                                <span>{text}</span>
                            </li>
                        ))}
                    </ul>
                </div>
            }

            {/* Highlights */}
            <div className="content-heading heading-highlights">
                <h2>{wp.i18n.__('Popular Addons', 'formrio-addons-for-wpforms')}</h2>
                <p>{wp.i18n.__('A few highlights from the toolkit — explore the full catalog on the Addons tab.', 'formrio-addons-for-wpforms')}</p>
            </div>

            <div className="fawpf-home-highlights">
                {highlights.map(({ key, title, description, isPro: itemIsPro }) => {

                    const Icon = getAddonIcon(key);

                    return (
                        <div className="fawpf-home-highlight-card" key={key}>
                            <div className="card-head">
                                <Icon className="card-icon" aria-hidden="true" />
                                <h3>{title}</h3>
                                {!!itemIsPro && !isPro &&
                                    <span className="fawpf-badge badge-pro">{wp.i18n.__('Pro', 'formrio-addons-for-wpforms')}</span>
                                }
                            </div>
                            <p>{description}</p>
                        </div>
                    );
                })}
            </div>

            <div className="fawpf-home-view-all">
                <button type="button" className="fawpf-btn-primary" onClick={() => setTab('addons')}>
                    {wp.i18n.sprintf(wp.i18n.__('View all %d addons', 'formrio-addons-for-wpforms'), addons.length)} <span aria-hidden="true">→</span>
                </button>
            </div>

        </div>
    )
}
