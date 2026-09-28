import { Home as HomeIcon, Puzzle, History, HelpCircle } from "lucide-react";

import Addons from "./Dashboard/Addons";
import Home from "./Dashboard/Home";
import Help from "./Dashboard/Help";

import { showNotification, useMounted } from "../includes/functions";
import Changelog from "./Dashboard/Changelog";

const { useState, useEffect, useRef } = React;

const menus = [
    {
        key: 'home',
        title: wp.i18n.__('Home', 'formrio-addons-for-wpforms'),
        icon: HomeIcon,
    },
    {
        key: 'addons',
        title: wp.i18n.__('Addons', 'formrio-addons-for-wpforms'),
        icon: Puzzle,
    },
    {
        key: 'changelog',
        title: wp.i18n.__('Changelog', 'formrio-addons-for-wpforms'),
        icon: History,
    },
    {
        key: 'help',
        title: wp.i18n.__('Help', 'formrio-addons-for-wpforms'),
        icon: HelpCircle,
    },
];

export default function Dashboard() {

    const { settings, isPro } = fawpf;

    // Get URL tab parameter
    const urlParams = new URLSearchParams(window.location.search);
    const urlTab = urlParams.get('tab');

    // Normalize legacy tab values (old bookmarks / stale localStorage)
    const LEGACY_TABS = { fields: 'addons', features: 'addons' };
    const VALID_TABS = menus.map(menu => menu.key);

    const rawTab = urlTab || localStorage.getItem('fawpf_settings_tab') || 'home';
    const normalizedTab = LEGACY_TABS[rawTab] || rawTab;
    const initialTab = VALID_TABS.includes(normalizedTab) ? normalizedTab : 'home';

    // Legacy fields/features links land on Addons pre-filtered to that category
    const initialCategory = 'fields' === rawTab ? 'field' : 'features' === rawTab ? 'feature' : 'all';

    const [tab, setTab] = useState(initialTab);
    const [data, setData] = useState(settings);

    const isMounted = useMounted();
    useEffect(() => {
        if (!isMounted) return;

        localStorage.setItem('fawpf_settings_tab', tab);

    }, [tab]);

    const [updating, setUpdating] = useState(false);

    const saveSettings = (settingsData) => {
        setUpdating(true);

        wp.ajax.post('fawpf_save_settings', {
            settings: JSON.stringify(settingsData),
            nonce: fawpf.nonce,
        }).done(() => {
            showNotification(wp.i18n.__('Settings saved successfully.', 'formrio-addons-for-wpforms'));
        }).fail((error) => {
            console.log(error);

            showNotification(wp.i18n.__('An error occurred while saving the settings.', 'formrio-addons-for-wpforms'));
        }).always(() => {
            setUpdating(false);
        });
    }

    // Automatically save the settings when the data is updated
    const prevDataRef = useRef(data);

    useEffect(() => {
        if (!isMounted) return;

        let delay = 100;

        // Get the previous data state from the ref
        const prevData = prevDataRef.current;

        // Check which data key has been changed
        for (const key in data) {
            if (data[key] !== prevData[key]) {

                if (['exportData',].includes(key)) {
                    return;
                }

                if ([
                    'customSyncInterval',
                ].includes(key)) {
                    delay = 2000;
                }

                break;
            }
        }

        // Update the ref with the current data state
        prevDataRef.current = data;

        const handler = setTimeout(() => {
            saveSettings(data);
        }, delay);

        return () => clearTimeout(handler);

    }, [data]);

    return (
        <div className="fawpf-dashboard-wrap">

            <div className="fawpf-dashboard-header">
                <div className="header-logo">
                    <img src={`${fawpf.pluginUrl}/assets/images/fawpf.svg`} alt="Formrio Addons for WPForms" />
                    <span>{wp.i18n.__('Formrio Addons for WPForms', 'formrio-addons-for-wpforms')}</span>
                </div>

                <div className="fawpf-dashboard-menu">
                    {
                        menus.map(({ key, icon: Icon, title }) => (
                            <div
                                key={key}
                                className={`menu-item ${tab === key ? 'active' : ''}`}
                                onClick={() => setTab(key)}
                            >
                                <Icon className="menu-icon" aria-hidden="true" />
                                <span>{title}</span>
                            </div>
                        ))
                    }
                </div>
            </div>

            <main className="fawpf-dashboard-main">

                {'home' === tab && <Home data={data} setTab={setTab} />}
                {'addons' === tab && <Addons data={data} setData={setData} initialCategory={initialCategory} />}
                {'changelog' === tab && <Changelog />}
                {'help' === tab && <Help />}
            </main>

        </div>
    )

}