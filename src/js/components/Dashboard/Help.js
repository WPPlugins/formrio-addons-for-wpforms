import { Settings, Wand2, Users, FileText, Mail, Monitor, ChevronDown } from "lucide-react";

export default function Help() {

    const actionCards = [
        {
            key: 'get-started',
            icon: Settings,
            title: wp.i18n.__('Get Started Quickly', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('Enable the fields and features you need — no configuration required to begin.', 'formrio-addons-for-wpforms'),
            linkLabel: wp.i18n.__('Explore Addons', 'formrio-addons-for-wpforms'),
            link: 'admin.php?page=fawpf&tab=addons',
            internal: true,
        },
        {
            key: 'custom-solution',
            icon: Wand2,
            title: wp.i18n.__('Need a Custom Solution?', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('We offer tailored plugin solutions based on your specific needs.', 'formrio-addons-for-wpforms'),
            linkLabel: wp.i18n.__('Request Customization', 'formrio-addons-for-wpforms'),
            link: 'https://wpformrio.com/contact/',
        },
        {
            key: 'need-hand',
            icon: Users,
            title: wp.i18n.__('Need a Hand?', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('Our dedicated support team provides fast, friendly and top-notch help.', 'formrio-addons-for-wpforms'),
            linkLabel: wp.i18n.__('Get Support', 'formrio-addons-for-wpforms'),
            link: 'https://wpformrio.com/support',
        },
    ];

    const quickHelp = [
        {
            key: 'documentation',
            icon: FileText,
            badge: wp.i18n.__('Updated', 'formrio-addons-for-wpforms'),
            title: wp.i18n.__('Documentation', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('Step-by-step guides to help you use Formrio Addons for WPForms.', 'formrio-addons-for-wpforms'),
            linkLabel: wp.i18n.__('Read More', 'formrio-addons-for-wpforms'),
            link: 'https://wpformrio.com/docs-category/smart-addons-for-wpforms',
        },
        {
            key: 'email-support',
            icon: Mail,
            badge: wp.i18n.__('Active', 'formrio-addons-for-wpforms'),
            title: wp.i18n.__('Email Support', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('Have questions? Get expert help via email.', 'formrio-addons-for-wpforms'),
            linkLabel: wp.i18n.__('Contact Us', 'formrio-addons-for-wpforms'),
            link: 'https://wpformrio.com/contact/',
        },
        {
            key: 'live-demo',
            icon: Monitor,
            badge: wp.i18n.__('Free', 'formrio-addons-for-wpforms'),
            title: wp.i18n.__('Live Demo', 'formrio-addons-for-wpforms'),
            description: wp.i18n.__('Try all PRO features on a ready-made demo site.', 'formrio-addons-for-wpforms'),
            linkLabel: wp.i18n.__('Try Demo', 'formrio-addons-for-wpforms'),
            link: 'https://wpformrio.com/demo/',
        },
    ];

    const faqs = [
        {
            question: wp.i18n.__('I have a pre-sale question. How can I get support?', 'formrio-addons-for-wpforms'),
            answer: wp.i18n.sprintf(
                wp.i18n.__('For any pre-sale inquiries, please contact us directly by submitting a form here: %s', 'formrio-addons-for-wpforms'),
                '<a href="https://wpformrio.com/contact/" target="_blank" rel="noopener noreferrer">Contact Us</a>'
            )
        },
        {
            question: wp.i18n.__('I have purchased a plan, but it still shows the free plan. What should I do?', 'formrio-addons-for-wpforms'),
            answer: wp.i18n.__(
                'After purchasing the PRO plugin, download and install it on your website. Deactivate the Free plugin first (your data will remain intact). Once the PRO plugin is installed, activate your license key. For details on where to find the download link and license key, refer to the related FAQ.',
                'formrio-addons-for-wpforms'
            )
        },
        {
            question: wp.i18n.__('Where can I find the PRO download link and license key?', 'formrio-addons-for-wpforms'),
            answer: wp.i18n.sprintf(
                wp.i18n.__(
                    'After purchase, you should receive a confirmation email containing the PRO download link and license key. If you did not receive it due to email delivery issues, you can access your PRO download and license key from the %s.',
                    'formrio-addons-for-wpforms'
                ),
                '<a href="https://users.freemius.com/store/#/" target="_blank" rel="noopener noreferrer">Freemius Customer Portal</a>'
            )
        },
        {
            question: wp.i18n.__('Can I use the same license key on my production, staging, and development sites?', 'formrio-addons-for-wpforms'),
            answer: `
      <p>${wp.i18n.__("If you’re using a staging or localhost site alongside your live site, you may use the same license key for all, provided the domain clearly identifies as a dev or staging environment.", "formrio-addons-for-wpforms")}</p>
      <p>${wp.i18n.__("Whitelisted TLDs considered as dev or staging:", "formrio-addons-for-wpforms")}</p>
      <ul>
          <li><code>*.dev</code></li>
          <li><code>*.dev.cc</code> (DesktopServer)</li>
          <li><code>*.test</code></li>
          <li><code>*.local</code></li>
          <li><code>*.staging</code></li>
          <li><code>*.example</code></li>
          <li><code>*.invalid</code></li>
      </ul>
      <p>${wp.i18n.__("Whitelisted subdomains considered as dev or staging:", "formrio-addons-for-wpforms")}</p>
      <ul>
          <li><code>local.*</code></li>
          <li><code>dev.*</code></li>
          <li><code>test.*</code></li>
          <li><code>stage.*</code></li>
          <li><code>staging.*</code></li>
          <li><code>stagingN.*</code> (SiteGround; N is an unsigned int)</li>
          <li><code>*.myftpupload.com</code> (GoDaddy)</li>
          <li><code>*.cloudwaysapps.com</code> (Cloudways)</li>
          <li><code>*.wpsandbox.pro</code> (WPSandbox)</li>
          <li><code>*.ngrok.io</code> (tunneling)</li>
          <li><code>*.mystagingwebsite.com</code> (Pressable)</li>
          <li><code>*.tempurl.host</code> (WPMU DEV)</li>
          <li><code>*.wpmudev.host</code> (WPMU DEV)</li>
          <li><code>*.websitepro-staging.com</code> (Vendasta)</li>
          <li><code>*.websitepro.hosting</code> (Vendasta)</li>
          <li><code>*.instawp.xyz</code> (InstaWP)</li>
          <li><code>*.wpengine.com</code> (WP Engine)</li>
          <li><code>*.wpenginepowered.com</code> (WP Engine)</li>
          <li><code>dev-*.pantheonsite.io</code> (Pantheon)</li>
          <li><code>test-*.pantheonsite.io</code> (Pantheon)</li>
          <li><code>staging-*.kinsta.com</code> (Kinsta)</li>
          <li><code>staging-*.kinsta.cloud</code> (Kinsta)</li>
          <li><code>*-dev.10web.site</code> (10Web)</li>
          <li><code>*-dev.10web.cloud</code> (10Web)</li>
      </ul>
      <p>${wp.i18n.__("Domains using localhost (any port) are also treated as localhost domains.", "formrio-addons-for-wpforms")}</p>
      <p>${wp.i18n.__("If your dev site’s domain does not match these, you can deactivate the license from the Account page in your WP Admin dashboard, and then reuse it on your staging or dev site.", "formrio-addons-for-wpforms")}</p>
    `
        },
        {
            question: wp.i18n.__('Can I try a live demo version of the plugin?', 'formrio-addons-for-wpforms'),
            answer: wp.i18n.sprintf(
                wp.i18n.__('Yes! You can try the ready-made live demo of the PRO plugin to explore all features on both Front-End and Back-End. %s', 'formrio-addons-for-wpforms'),
                '<a href="https://wpformrio.com/demo/" target="_blank" rel="noopener noreferrer">Try Live Demo</a>'
            )
        },
        {
            question: wp.i18n.__('Is a trial version of the PRO plugin available?', 'formrio-addons-for-wpforms'),
            answer: wp.i18n.sprintf(
                wp.i18n.__('Yes, we offer a 3-day trial period for the PRO plugin, allowing you to test its full capabilities on your website before purchase. No payment method is required. Get your trial here: %s', 'formrio-addons-for-wpforms'),
                `<a href="${fawpf.upgradeUrl}&trial=true" target="_blank" rel="noopener noreferrer">Get Trial Version</a>`
            )
        },

        {
            question: wp.i18n.__('Why should I use the Formrio Addons for WPForms plugin?', 'formrio-addons-for-wpforms'),
            answer: wp.i18n.__('Formrio Addons for WPForms extends the standard plugin by adding advanced features like new field types, integrations, and conditional logic to enhance your form-building experience.', 'formrio-addons-for-wpforms')
        },
        {
            question: wp.i18n.__('Do I need coding skills to use Formrio Addons for WPForms?', 'formrio-addons-for-wpforms'),
            answer: wp.i18n.__('No coding knowledge is required. A basic understanding of WordPress and form creation is enough to use all the features effectively.', 'formrio-addons-for-wpforms'),
        },
        {
            question: wp.i18n.__('Will Formrio Addons for WPForms affect my website’s performance?', 'formrio-addons-for-wpforms'),
            answer: wp.i18n.__('No, the plugin is lightweight and optimized for performance, so it should not noticeably slow down your website when configured properly.', 'formrio-addons-for-wpforms'),
        },
        {
            question: wp.i18n.__('Can I add a Google Drive uploader to my forms?', 'formrio-addons-for-wpforms'),
            answer: wp.i18n.__('Yes, the plugin lets you integrate a drag-and-drop Google Drive uploader, enabling users to upload files directly to your connected Google Drive.', 'formrio-addons-for-wpforms'),
        },
        {
            question: wp.i18n.__('Is it possible to create multi-column forms?', 'formrio-addons-for-wpforms'),
            answer: wp.i18n.__('Yes, you can design multi-column forms to organize fields neatly and improve the visual layout.', 'formrio-addons-for-wpforms'),
        },
        {
            question: wp.i18n.__('Does the plugin support conditional logic?', 'formrio-addons-for-wpforms'),
            answer: wp.i18n.__('Yes, you can show or hide fields, sections, or entire forms based on user input, making your forms more interactive and dynamic.', 'formrio-addons-for-wpforms'),
        },
        {
            question: wp.i18n.__('Can form submissions be stored and viewed in the database?', 'formrio-addons-for-wpforms'),
            answer: wp.i18n.__('Yes, submission data is stored in your WordPress database and can be managed directly from the admin panel.', 'formrio-addons-for-wpforms'),
        },
        {
            question: wp.i18n.__('Can I redirect users after form submission?', 'formrio-addons-for-wpforms'),
            answer: wp.i18n.__('Yes, you can configure redirections to any page or URL after users submit a form.', 'formrio-addons-for-wpforms'),
        },
        {
            question: wp.i18n.__('Does it integrate with email marketing services?', 'formrio-addons-for-wpforms'),
            answer: wp.i18n.__('Yes, you can connect your forms with popular email marketing services like MailChimp to automatically add subscribers.', 'formrio-addons-for-wpforms'),
        },
        {
            question: wp.i18n.__('Can I customize the style of my forms?', 'formrio-addons-for-wpforms'),
            answer: wp.i18n.__('Yes, the “Form Styler” feature lets you easily customize the appearance of your forms.', 'formrio-addons-for-wpforms'),
        },
    ]

    return (
        <div className="fawpf-dashboard-content content-help">
            <div className="content-heading heading-help">
                <h2>{wp.i18n.__('Help & Support', 'formrio-addons-for-wpforms')}</h2>
                <p>{wp.i18n.__('Find answers to your questions or get in touch with our support team.', 'formrio-addons-for-wpforms')}</p>
            </div>

            {/* Action cards */}
            <div className="fawpf-help-actions">
                {actionCards.map(({ key, icon: Icon, title, description, linkLabel, link, internal }) => (
                    <div className="fawpf-help-action-card" key={key}>
                        <Icon className="card-icon" aria-hidden="true" />
                        <h3>{title}</h3>
                        <p>{description}</p>
                        <a
                            className="card-link"
                            href={link}
                            {...(internal ? {} : { target: '_blank', rel: 'noreferrer' })}
                        >
                            {linkLabel} <span aria-hidden="true">↗</span>
                        </a>
                    </div>
                ))}
            </div>

            {/* Quick Help */}
            <div className="content-heading heading-quick-help">
                <h2>{wp.i18n.__('Quick Help', 'formrio-addons-for-wpforms')}</h2>
            </div>

            <div className="fawpf-help-grid">
                {quickHelp.map(({ key, icon: Icon, badge, title, description, linkLabel, link }) => (
                    <div className="fawpf-help-card" key={key}>
                        <div className="card-head">
                            <Icon className="card-icon" aria-hidden="true" />
                            <h3>{title}</h3>
                            {!!badge && <span className="fawpf-badge badge-type">{badge}</span>}
                        </div>
                        <p>{description}</p>
                        <a className="card-link" href={link} target="_blank" rel="noreferrer">
                            {linkLabel} <span aria-hidden="true">↗</span>
                        </a>
                    </div>
                ))}
            </div>

            {/* FAQ */}
            <div className="content-heading heading-faq">
                <h2>{wp.i18n.__('FAQ', 'formrio-addons-for-wpforms')}</h2>
                <p>{wp.i18n.__('Find quick answers to common queries in our FAQ section', 'formrio-addons-for-wpforms')}</p>
            </div>

            <section className="faq-section">

                {
                    faqs.map(({ question, answer }, index) => {
                        return (
                            <div className="faq-item" key={index}>
                                <div className="faq-header">
                                    <h3>{question}</h3>
                                    <ChevronDown className="faq-icon" aria-hidden="true" />
                                </div>
                                <div className="faq-body">
                                    <p dangerouslySetInnerHTML={{ __html: answer }}></p>
                                </div>
                            </div>
                        )
                    })
                }

            </section>

            {/* Video Tutorials */}
            <div className="content-heading heading-tutorials">
                <h2>{wp.i18n.__('Video Tutorials', 'formrio-addons-for-wpforms')}</h2>
                <p>{wp.i18n.__('Watch our detailed video tutorials to easily master the plugin—from setup to advanced features.', 'formrio-addons-for-wpforms')}</p>
            </div>

            <section className="section-video-tutorials section-half">
                <div className="col-image">
                    <iframe
                        src="https://www.youtube.com/embed/videoseries?list=#&rel=0"
                        frameBorder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowFullScreen>
                    </iframe>
                </div>
            </section>

        </div>
    )
}
