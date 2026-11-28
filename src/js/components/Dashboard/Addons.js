import { Search, BookOpen, Video, Lock } from "lucide-react";

import getAddons from "../../data/addons";
import { getAddonIcon } from "../../data/addonIcons";
import ShowProModal from "../../includes/ProModal";

const { useState, useMemo } = React;

const { FormToggle, Button } = wp.components;

export default function Addons({ data, setData, initialCategory = 'all' }) {

    const { isPro } = fawpf;

    const {
        addons = [
            'address',
            'country-list',
            'honeypot',
            'phone',
            'star-rating',
            'section-divider',
            'date-time',
            'website-url',
            'hidden-field',
            'file-upload',
            'entries',
        ],
    } = data;

    const items = useMemo(getAddons, []);

    const [search, setSearch] = useState('');
    const [plan, setPlan] = useState('all');         // all | free | pro
    const [category, setCategory] = useState(initialCategory); // all | field | feature | integration
    const [status, setStatus] = useState('all');     // all | active | inactive

    const isItemActive = item => addons.includes(item.key) && (isPro || !item.isPro);
    const isItemLocked = item => !isPro && item.isPro;

    const counts = useMemo(() => ({
        all: items.length,
        free: items.filter(item => !item.isPro).length,
        pro: items.filter(item => item.isPro).length,
    }), [items]);

    const activeCount = items.filter(isItemActive).length;

    const visibleItems = items.filter(item =>
        ('' === search || item.title.toLowerCase().includes(search.toLowerCase()))
        && ('all' === plan || ('pro' === plan ? !!item.isPro : !item.isPro))
        && ('all' === category || item.type === category)
        && ('all' === status || ('active' === status) === isItemActive(item))
    );

    const toggleItem = item => {

        if (item.isComing) {
            return;
        }

        if (isItemLocked(item)) {
            ShowProModal(wp.i18n.sprintf(
                wp.i18n.__('%s is available only in the PRO version', 'formrio-addons-for-wpforms'),
                item.title
            ));
            return;
        }

        const nextAddons = isItemActive(item)
            ? addons.filter(key => key !== item.key)
            : [...addons, item.key];

        setData(prevData => ({ ...prevData, addons: nextAddons }));
    };

    // Enable/Disable All is scoped to the current category filter — items
    // outside that scope keep whatever active state they already had.
    const setAll = enable => {

        const inScope = item => 'all' === category || item.type === category;
        const scopedKeys = items.filter(inScope).map(item => item.key);
        const eligibleScopedKeys = items
            .filter(item => inScope(item) && (isPro || !item.isPro) && !item.isComing)
            .map(item => item.key);

        setData(prevData => {
            const currentAddons = prevData.addons || [];
            const kept = currentAddons.filter(key => !scopedKeys.includes(key));

            return { ...prevData, addons: enable ? [...kept, ...eligibleScopedKeys] : kept };
        });
    };

    const planPills = [
        { value: 'all', label: wp.i18n.__('All', 'formrio-addons-for-wpforms'), count: counts.all },
        { value: 'free', label: wp.i18n.__('Free', 'formrio-addons-for-wpforms'), count: counts.free },
        { value: 'pro', label: wp.i18n.__('Pro', 'formrio-addons-for-wpforms'), count: counts.pro },
    ];

    const categoryPills = [
        { value: 'all', label: wp.i18n.__('All Types', 'formrio-addons-for-wpforms') },
        { value: 'field', label: wp.i18n.__('Fields', 'formrio-addons-for-wpforms') },
        { value: 'feature', label: wp.i18n.__('Features', 'formrio-addons-for-wpforms') },
        { value: 'integration', label: wp.i18n.__('Integrations', 'formrio-addons-for-wpforms') },
    ];

    const typeLabels = {
        field: wp.i18n.__('Field', 'formrio-addons-for-wpforms'),
        feature: wp.i18n.__('Feature', 'formrio-addons-for-wpforms'),
        integration: wp.i18n.__('Integration', 'formrio-addons-for-wpforms'),
    };

    const statusPills = [
        { value: 'all', label: wp.i18n.__('All', 'formrio-addons-for-wpforms') },
        { value: 'active', label: wp.i18n.__('Active', 'formrio-addons-for-wpforms'), count: activeCount },
        { value: 'inactive', label: wp.i18n.__('Inactive', 'formrio-addons-for-wpforms'), count: items.length - activeCount },
    ];

    return (
        <div className="fawpf-dashboard-content content-addons">

            <div className="content-heading">
                <h2>{wp.i18n.__('All Addons', 'formrio-addons-for-wpforms')}</h2>
                <p>{wp.i18n.__('Enable the fields, features and integrations you would like to use', 'formrio-addons-for-wpforms')}</p>
            </div>

            <div className="fawpf-addons-toolbar">

                <div className="fawpf-search">
                    <Search className="search-icon" aria-hidden="true" />

                    <input
                        type="text"
                        className="search-box"
                        placeholder={wp.i18n.__('Search addons', 'formrio-addons-for-wpforms')}
                        value={search}
                        onChange={e => setSearch(e.target.value)}
                    />

                    {'' !== search &&
                        <i className="dashicons dashicons-no-alt" onClick={() => setSearch('')}></i>
                    }
                </div>

                <div className="fawpf-pills plan-pills">
                    {planPills.map(({ value, label, count }) => (
                        <button
                            key={value}
                            type="button"
                            className={`fawpf-pill ${plan === value ? 'is-active' : ''}`}
                            onClick={() => setPlan(value)}
                        >
                            {label} <span className="pill-count">({count})</span>
                        </button>
                    ))}
                </div>

                <div className="fawpf-pills category-pills">
                    {categoryPills.map(({ value, label }) => (
                        <button
                            key={value}
                            type="button"
                            className={`fawpf-pill ${category === value ? 'is-active' : ''}`}
                            onClick={() => setCategory(value)}
                        >
                            {label}
                        </button>
                    ))}
                </div>

                <div className="fawpf-pills status-pills">
                    {statusPills.map(({ value, label, count }) => (
                        <button
                            key={value}
                            type="button"
                            className={`fawpf-pill ${status === value ? 'is-active' : ''}`}
                            onClick={() => setStatus(value)}
                        >
                            {label}{undefined !== count && <span className="pill-count"> ({count})</span>}
                        </button>
                    ))}
                </div>

                <div className="fawpf-bulk-actions">
                    <Button variant="secondary" onClick={() => setAll(true)}>
                        {wp.i18n.__('Enable All', 'formrio-addons-for-wpforms')}
                    </Button>

                    <Button variant="secondary" onClick={() => setAll(false)}>
                        {wp.i18n.__('Disable All', 'formrio-addons-for-wpforms')}
                    </Button>
                </div>

            </div>

            {visibleItems.length ?
                <div className="fawpf-addons-grid">
                    {visibleItems.map(item => {

                        const { key, type, title, description, doc, video, isComing } = item;

                        const isActive = isItemActive(item);
                        const isLocked = isItemLocked(item);

                        const hasDoc = !!doc && '#' !== doc;
                        const hasVideo = !!video && '#' !== video;
                        const upgradeUrl = fawpf.upgradeUrl || 'https://wpformrio.com/pricing/';
                        const Icon = getAddonIcon(key);

                        return (
                            <div
                                className={`fawpf-addon-card ${isActive ? 'is-active' : ''} ${isLocked ? 'is-locked' : ''}`}
                                key={key}
                            >
                                <div className="card-head">

                                    <Icon className="card-icon" aria-hidden="true" />

                                    <div className="card-title">
                                        <h3>{title}</h3>

                                        <div className="card-badges">
                                            {!!item.isPro &&
                                                <span className="fawpf-badge badge-pro">{wp.i18n.__('Pro', 'formrio-addons-for-wpforms')}</span>
                                            }
                                            {!!isComing &&
                                                <span className="fawpf-badge badge-soon">{wp.i18n.__('Coming Soon', 'formrio-addons-for-wpforms')}</span>
                                            }
                                            <span className={`fawpf-badge badge-type badge-${type}`}>
                                                {typeLabels[type] || type}
                                            </span>
                                        </div>
                                    </div>

                                    <div className="card-toggle">
                                        <FormToggle
                                            checked={isActive}
                                            className={(isLocked || isComing) ? 'is-disabled' : ''}
                                            onChange={() => toggleItem(item)}
                                        />

                                        {!!isLocked &&
                                            <Lock className="card-lock" aria-hidden="true" />
                                        }
                                    </div>

                                </div>

                                <p className="card-desc">{description}</p>

                                {(hasDoc || hasVideo || isLocked) &&
                                    <div className="card-foot">
                                        {hasDoc &&
                                            <a className="card-doc" href={doc} target="_blank" rel="noreferrer">
                                                <BookOpen aria-hidden="true" />
                                                {wp.i18n.__('Doc', 'formrio-addons-for-wpforms')}
                                            </a>
                                        }

                                        {hasVideo &&
                                            <a className="card-video" href={video} target="_blank" rel="noreferrer">
                                                <Video aria-hidden="true" />
                                                {wp.i18n.__('Video', 'formrio-addons-for-wpforms')}
                                            </a>
                                        }

                                        {isLocked &&
                                            <a className="card-upgrade" href={upgradeUrl} target="_blank" rel="noreferrer">
                                                {wp.i18n.__('Upgrade to Pro', 'formrio-addons-for-wpforms')} ↗
                                            </a>
                                        }
                                    </div>
                                }

                            </div>
                        );
                    })}
                </div>
                :
                <div className="fawpf-empty-state">
                    <p>{wp.i18n.__('No addons found. Try adjusting your search or filters.', 'formrio-addons-for-wpforms')}</p>
                </div>
            }

        </div>
    );
}
