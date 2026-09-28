import getChangelog from "../../data/changelog";

export default function Changelog() {

    const logs = getChangelog();

    return (
        <div className="fawpf-dashboard-content content-changelog">

            <div className="content-heading heading-changelog">
                <h2>{wp.i18n.__('What’s New in the Latest Updates', 'formrio-addons-for-wpforms')}</h2>
                <p>{wp.i18n.__('Explore the Latest Change Logs for Fresh Insights.', 'formrio-addons-for-wpforms')}</p>
            </div>

            {/* faq section start here */}
            <section className="changelog-section">

                {
                    logs.map((log, index) => {
                        return (
                            < div className={`changelog-item ${index == 0 ? 'active' : ''}`} key={index}>
                                <div className="header">
                                    <div>
                                        <span className="version">{log.version}</span>
                                        <span className="date">({log.date})</span>
                                    </div>
                                    <i className="dashicons dashicons-arrow-down-alt2"></i>
                                </div>
                                <div className="body">
                                    {
                                        !!log.new && !!log.new.length > 0 &&
                                        <>
                                            <div className="log-item-wrap">
                                                <h3>{wp.i18n.__('New Features', 'formrio-addons-for-wpforms')}</h3>
                                                {
                                                    log?.new.map((item, index) => {
                                                        return (
                                                            <div className="log-item log-item-new" key={index}>
                                                                <i className="dashicons dashicons-plus-alt2"></i>
                                                                <span>{item}</span>
                                                            </div>
                                                        );
                                                    })
                                                }
                                            </div>
                                        </>
                                    }

                                    {
                                        !!log.fix && !!log.fix.length > 0 &&
                                        <>
                                            <div className="log-item-wrap">
                                                <h3>{wp.i18n.__('Fixes', 'formrio-addons-for-wpforms')}</h3>
                                                {
                                                    log?.fix.map((item, index) => {
                                                        return (
                                                            <div className="log-item log-item-fix" key={index}>
                                                                <i className="dashicons dashicons-saved"></i>
                                                                <span>{item}</span>
                                                            </div>
                                                        );
                                                    })
                                                }
                                            </div>
                                        </>
                                    }

                                    {
                                        !!log.enhancement && !!log.enhancement.length > 0 &&
                                        <>
                                            <div className="log-item-wrap">
                                                <h3>{wp.i18n.__('Enhancements', 'formrio-addons-for-wpforms')}</h3>
                                                {
                                                    log?.enhancement.map((item, index) => {
                                                        return (
                                                            <div className="log-item log-item-enhancement" key={index}>
                                                                <i className="dashicons dashicons-star-filled"></i>
                                                                <span>{item}</span>
                                                            </div>
                                                        );
                                                    })
                                                }
                                            </div>
                                        </>
                                    }
                                </div>
                            </div>
                        )
                    })
                }

            </section>
            {/* faq section stop here */}

        </div>
    )
}
