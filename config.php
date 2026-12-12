<?php
/**
 * IntuiFy Configuration
 * All secrets are loaded from environment variables.
 * Set them in Dokploy → Environment → Service Environment Variables.
 */

return [
    // =========================================================================
    // SMTP Configuration (Hostinger)
    // =========================================================================
    'smtp_host' => 'smtp.hostinger.com',
    'smtp_port' => 465,
    'smtp_encryption' => 'ssl',
    'smtp_username' => 'info@intuify.net',
    'smtp_password' => getenv('SMTP_PASSWORD') ?: '',

    'mail_from' => 'info@intuify.net',
    'mail_from_name' => 'IntuiFy',
    'mail_to' => 'info@intuify.net',

    // =========================================================================
    // Google reCAPTCHA v3
    // =========================================================================
    'recaptcha_site_key' => getenv('RECAPTCHA_SITE_KEY') ?: '',
    'recaptcha_secret_key' => getenv('RECAPTCHA_SECRET_KEY') ?: '',
    'recaptcha_min_score' => 0.5,

    // =========================================================================
    // Supabase Self-Hosted
    // =========================================================================
    'supabase_url' => getenv('SUPABASE_URL') ?: 'https://supabase.intuify.net',
    'supabase_anon_key' => getenv('SUPABASE_ANON_KEY') ?: '',
    'supabase_service_key' => getenv('SUPABASE_SERVICE_KEY') ?: '',

    // =========================================================================
    // Admin Panel Authentication
    // =========================================================================
    'admin_username' => 'alessio',
    // Prefer ADMIN_PASSWORD_HASH (php -r "echo password_hash('…', PASSWORD_DEFAULT);").
    // With neither variable set, admin login is disabled (no default password).
    'admin_password_hash' => getenv('ADMIN_PASSWORD_HASH') ?: '',
    'admin_password' => getenv('ADMIN_PASSWORD') ?: '',

    // =========================================================================
    // Company Details (for invoices & contracts)
    // =========================================================================
    'company_name' => 'IntuiFy',
    'company_legal_name' => 'Intuify Ventures SL',
    'company_vat' => 'B88769526',
    'company_address' => 'Calle Mussol 5 2Pta. B',
    'company_email' => 'info@intuify.net',
    'company_iban' => getenv('COMPANY_IBAN') ?: '',

    // Invoice/Contract numbering
    'invoice_prefix' => 'INV',
    'contract_prefix' => 'CTR',

    // =========================================================================
    // OpenAI API Configuration (for AI Assistants)
    // =========================================================================
    'openai_api_key' => getenv('OPENAI_API_KEY') ?: '',
    'openai_model' => 'gpt-4o',
    'openai_vision_model' => 'gpt-4o',

    // =========================================================================
    // Public website (landing)
    // =========================================================================
    // WhatsApp Business number, digits only with country code (e.g. 34600000000).
    // Empty = the WhatsApp button is not shown.
    'whatsapp_number' => preg_replace('/\D+/', '', (string) (getenv('WHATSAPP_NUMBER') ?: '')),
    // SITE_PREVIEW=1 shows content still pending confirmation (projects, founder bio…).
    // Never set it in production.
    'site_preview' => getenv('SITE_PREVIEW') === '1',
    // Google Tag Manager container, loaded only after cookie consent (includes/consent-head.php).
    // GTM_ID overrides it; any value that is not a container id (e.g. "off") disables GTM and the banner.
    'gtm_id' => strtoupper(trim((string) (getenv('GTM_ID') ?: 'GTM-N643ZR83'))),

    // =========================================================================
    // Server Control Center (monitoring) — internal URLs only, never sent to the browser
    // =========================================================================
    'prometheus_url' => getenv('PROMETHEUS_URL') ?: '',
    'prometheus_timeout' => (int) (getenv('PROMETHEUS_TIMEOUT') ?: 5),
    'alertmanager_url' => getenv('ALERTMANAGER_URL') ?: '',
    'monitoring_server_name' => getenv('MONITORING_SERVER_NAME') ?: 'INTUIFY SERVER',
    'monitoring_server_env' => getenv('MONITORING_SERVER_ENV') ?: 'Production',
    // Regex of containers/services whose absence is critical
    'monitoring_critical_containers' => getenv('MONITORING_CRITICAL_CONTAINERS') ?: 'dokploy|traefik',
];
