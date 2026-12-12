/**
 * IntuiFy — cookie banner UI. Consent logic and GTM loading live in includes/consent-head.php
 * (window.IntuifyConsent); this file only shows the banner and records the choice.
 */
(() => {
    const banner = document.getElementById('cookie-banner');
    const consent = window.IntuifyConsent;
    if (!banner || !consent) return;

    const main = banner.querySelector('[data-cc-main]');
    const panel = banner.querySelector('[data-cc-panel]');
    const analytics = banner.querySelector('#cc-analytics');
    const marketing = banner.querySelector('#cc-marketing');

    const showPanel = (open) => {
        panel.hidden = !open;
        main.hidden = open;
    };

    const open = (withSettings) => {
        const current = consent.get() || { analytics: false, marketing: false };
        analytics.checked = current.analytics;
        marketing.checked = current.marketing;
        showPanel(withSettings);
        banner.hidden = false;
        (withSettings ? analytics : main.querySelector('button')).focus({ preventScroll: true });
    };

    const choose = (choice) => {
        banner.hidden = true;
        consent.save(choice);
    };

    banner.addEventListener('click', (event) => {
        const action = event.target.closest('[data-cc]')?.dataset.cc;
        if (action === 'accept') choose({ analytics: true, marketing: true });
        else if (action === 'reject') choose({ analytics: false, marketing: false });
        else if (action === 'save') choose({ analytics: analytics.checked, marketing: marketing.checked });
        else if (action === 'settings') {
            showPanel(true);
            analytics.focus();
        }
    });

    document.querySelectorAll('[data-cookie-settings]').forEach((button) => {
        button.hidden = false;
        button.addEventListener('click', () => open(true));
    });

    if (!consent.get()) open(false);
})();
