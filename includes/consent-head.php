<?php
/**
 * IntuiFy — Google Tag Manager behind cookie consent (Google Consent Mode v2).
 * Include as high as possible in <head>. Expects $config.
 *
 * Everything starts "denied" and GTM is not loaded at all until the visitor accepts
 * analytics or marketing cookies in the banner (includes/cookie-banner.php).
 * The choice is kept in the first-party cookie "intuify_consent" (e.g. v1.a1.m0):
 * change CONSENT_VERSION below to ask everyone again (e.g. new cookie categories).
 * Withdrawing consent deletes Google cookies and reloads the page without GTM.
 */

$gtmId = (string) ($config['gtm_id'] ?? '');
if (!preg_match('/^GTM-[A-Z0-9]{4,12}$/', $gtmId)) {
    return; // no valid container: no GTM, no banner
}
?>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('consent', 'default', {
            ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied',
            analytics_storage: 'denied', functionality_storage: 'granted', security_storage: 'granted'
        });
        gtag('set', 'ads_data_redaction', true);
        (function () {
            var GTM_ID = <?= json_encode($gtmId) ?>, CONSENT_VERSION = 'v1', loaded = false;
            var pattern = new RegExp('(?:^|;\\s*)intuify_consent=' + CONSENT_VERSION + '\\.a([01])\\.m([01])(?:;|$)');
            function read() {
                var m = document.cookie.match(pattern);
                return m ? { analytics: m[1] === '1', marketing: m[2] === '1' } : null;
            }
            function loadGtm() {
                if (loaded) return;
                loaded = true;
                dataLayer.push({ 'gtm.start': new Date().getTime(), event: 'gtm.js' });
                var s = document.createElement('script');
                s.async = true;
                s.src = 'https://www.googletagmanager.com/gtm.js?id=' + encodeURIComponent(GTM_ID);
                document.head.appendChild(s);
            }
            function apply(c) {
                gtag('consent', 'update', {
                    analytics_storage: c.analytics ? 'granted' : 'denied',
                    ad_storage: c.marketing ? 'granted' : 'denied',
                    ad_user_data: c.marketing ? 'granted' : 'denied',
                    ad_personalization: c.marketing ? 'granted' : 'denied'
                });
                if (c.analytics || c.marketing) loadGtm();
            }
            function clearGoogleCookies() {
                var parts = location.hostname.split('.'), domains = [''];
                for (var i = 0; i < parts.length - 1; i++) domains.push('; domain=.' + parts.slice(i).join('.'));
                document.cookie.split(';').forEach(function (c) {
                    var name = c.split('=')[0].trim();
                    if (!/^(_ga|_gid|_gat|_gcl_)/.test(name)) return;
                    domains.forEach(function (d) { document.cookie = name + '=; Max-Age=0; Path=/' + d; });
                });
            }
            function save(c) {
                var prev = read();
                document.cookie = 'intuify_consent=' + CONSENT_VERSION + '.a' + (c.analytics ? 1 : 0) + '.m' + (c.marketing ? 1 : 0)
                    + '; Max-Age=31536000; Path=/; SameSite=Lax' + (location.protocol === 'https:' ? '; Secure' : '');
                var withdrawn = prev && ((prev.analytics && !c.analytics) || (prev.marketing && !c.marketing));
                apply(c);
                if (withdrawn && loaded) {
                    // GTM cannot be unloaded: drop its cookies and start again without it
                    clearGoogleCookies();
                    location.reload();
                }
            }
            window.IntuifyConsent = { get: read, save: save };
            var stored = read();
            if (stored) apply(stored);
        })();
    </script>
