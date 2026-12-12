<?php
/**
 * IntuiFy — cookie consent banner (first layer + per-category settings).
 * Include once before </body>. Expects $t, $config and $currentLang.
 * Shown by assets/js/consent.js only when no choice is stored; footer "Cookie settings"
 * reopens it. Accept and reject have the same weight (AEPD cookie guide).
 */

if (!preg_match('/^GTM-[A-Z0-9]{4,12}$/', (string) ($config['gtm_id'] ?? ''))) {
    return;
}
$cc = $t['cookies'];
$ccPolicy = '<a href="/privacy.php?lang=' . htmlspecialchars($currentLang) . '#cookies">' . htmlspecialchars($cc['policy']) . '</a>';
$ccScript = dirname(__DIR__) . '/assets/js/consent.js';
?>
<div id="cookie-banner" class="cookie-banner" role="dialog" aria-modal="false" aria-labelledby="cc-title" aria-describedby="cc-text" hidden>
    <h2 id="cc-title"><?= htmlspecialchars($cc['title']) ?></h2>
    <p id="cc-text"><?= str_replace('{policy}', $ccPolicy, htmlspecialchars($cc['text'])) ?></p>

    <div class="cc-actions" data-cc-main>
        <button type="button" class="cc-btn" data-cc="reject"><?= htmlspecialchars($cc['reject']) ?></button>
        <button type="button" class="cc-btn cc-btn-ghost" data-cc="settings"><?= htmlspecialchars($cc['settings']) ?></button>
        <button type="button" class="cc-btn" data-cc="accept"><?= htmlspecialchars($cc['accept']) ?></button>
    </div>

    <div class="cc-panel" data-cc-panel hidden>
        <div class="cc-option">
            <input type="checkbox" id="cc-necessary" checked disabled>
            <label for="cc-necessary"><strong><?= htmlspecialchars($cc['necessary']['title']) ?> <span class="cc-always"><?= htmlspecialchars($cc['necessary']['always']) ?></span></strong> <?= htmlspecialchars($cc['necessary']['desc']) ?></label>
        </div>
        <div class="cc-option">
            <input type="checkbox" id="cc-analytics">
            <label for="cc-analytics"><strong><?= htmlspecialchars($cc['analytics']['title']) ?></strong> <?= htmlspecialchars($cc['analytics']['desc']) ?></label>
        </div>
        <div class="cc-option">
            <input type="checkbox" id="cc-marketing">
            <label for="cc-marketing"><strong><?= htmlspecialchars($cc['marketing']['title']) ?></strong> <?= htmlspecialchars($cc['marketing']['desc']) ?></label>
        </div>
        <div class="cc-actions">
            <button type="button" class="cc-btn" data-cc="reject"><?= htmlspecialchars($cc['reject_all']) ?></button>
            <button type="button" class="cc-btn cc-btn-ghost" data-cc="save"><?= htmlspecialchars($cc['save']) ?></button>
            <button type="button" class="cc-btn" data-cc="accept"><?= htmlspecialchars($cc['accept_all']) ?></button>
        </div>
    </div>
</div>
<script src="/assets/js/consent.js?v=<?= is_file($ccScript) ? filemtime($ccScript) : time() ?>" defer></script>
