import { mount, unmount } from "./render";

const { useEffect, useState } = React;

function ProModal({ text, isDismissable = true }) {
    const [isOpen, setIsOpen] = useState(true);

    useEffect(() => {
        if (!isOpen) {
            unmount(document.getElementById('fawpf-pro-modal'));
        }
    }, [isOpen]);

    useEffect(() => {
        const $ = jQuery;

        // On click outside modal close modal using jQuery
        if (isDismissable) {
            $(document).on('click', '.fawpf-pro-modal-wrap', function (e) {
                if ($(e.target).hasClass('fawpf-pro-modal-wrap')) {
                    setIsOpen(false);
                }
            });
        }

        // Timer
        function updateTimer() {
            const now = new Date().getTime();
            let distance = targetTime - now;

            // If the count down is over, reset it
            if (distance < 0) {
                setNewTargetTime();
                distance = targetTime - now;
            }

            // Time calculations for days, hours, minutes and seconds
            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            // Display the result in the respective elements
            $('.timer .days span:first').text(days);
            $('.timer .hours span:first').text(hours);
            $('.timer .minutes span:first').text(minutes);
            $('.timer .seconds span:first').text(seconds);
        }

        // Function to set a new target time
        function setNewTargetTime() {
            const newTargetTime = new Date().getTime() + 6.3 * 24 * 60 * 60 * 1000; // 6 days from now
            localStorage.setItem('igd_offer_time', newTargetTime);
            targetTime = newTargetTime;
        }

        // Get or set the target time
        let targetTime = localStorage.getItem('igd_offer_time');
        if (!targetTime || isNaN(targetTime)) {
            setNewTargetTime();
        } else {
            targetTime = parseInt(targetTime);
        }

        // Update the timer every second
        setInterval(updateTimer, 1000);

    }, []);

    return (
        isOpen ?
            <div className="fawpf-pro-modal-wrap">
                <div className="fawpf-pro-modal">
                    <span className="fawpf-pro-modal-close" onClick={() => setIsOpen(false)}>&times;</span>

                    <img src={`${fawpf.pluginUrl}/assets/images/offer.svg`} alt={wp.i18n.__('Upgrade to Pro', 'formrio-addons-for-wpforms')} />

                    <h3>{wp.i18n.__('Unlock PRO Features', 'formrio-addons-for-wpforms')}</h3>
                    <p>{text}</p>

                    <div className="discount">
                        <span className="discount-special">{wp.i18n.__('Special', 'formrio-addons-for-wpforms')}</span>
                        <span className="discount-text">{wp.i18n.__('30% OFF', 'formrio-addons-for-wpforms')}</span>
                    </div>

                    <div className="timer">
                        <div className="days">
                            <span>0</span>
                            <span>{wp.i18n.__('DAYS', 'formrio-addons-for-wpforms')}</span>
                        </div>
                        <div className="hours">
                            <span>0</span>
                            <span>{wp.i18n.__('HOURS', 'formrio-addons-for-wpforms')}</span>
                        </div>
                        <div className="minutes">
                            <span>0</span>
                            <span>{wp.i18n.__('MINUTES', 'formrio-addons-for-wpforms')}</span>
                        </div>
                        <div className="seconds">
                            <span>0</span>
                            <span>{wp.i18n.__('SECONDS', 'formrio-addons-for-wpforms')}</span>
                        </div>
                    </div>

                    <div className="fawpf-pro-modal-actions">
                        <a href={fawpf.upgradeUrl} className="fawpf-btn">
                            {wp.i18n.__('Claim Discount', 'formrio-addons-for-wpforms')}
                        </a>
                    </div>

                </div>
            </div>
            : null
    );
}

export default function ShowProModal(text = wp.i18n.__('Upgrade to PRO to use this feature.', 'formrio-addons-for-wpforms')) {
    let element = document.getElementById('fawpf-pro-modal');

    if (!element) {
        element = document.createElement('div');
        element.id = 'fawpf-pro-modal';
        document.body.appendChild(element);
    }

    mount(<ProModal text={text} />, element);
}