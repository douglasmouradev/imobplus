<?php

return [
    'name' => env('IMOBPLUS_NAME', 'Imob+'),
    'domain' => env('IMOBPLUS_DOMAIN', 'localhost'),
    'platform_url' => env('IMOBPLUS_PLATFORM_URL', 'http://localhost:8000'),
    'trial_days' => (int) env('IMOBPLUS_TRIAL_DAYS', 14),
    'enforce_subscription' => env('IMOBPLUS_ENFORCE_SUBSCRIPTION', true),

    'privacy_email' => env('IMOBPLUS_PRIVACY_EMAIL', 'privacidade@imobplus.local'),
    'dpo_name' => env('IMOBPLUS_DPO_NAME', 'Encarregado de Dados'),
    'legal_version' => env('IMOBPLUS_LEGAL_VERSION', '2026-06'),

    'turnstile' => [
        'site_key' => env('TURNSTILE_SITE_KEY'),
        'secret_key' => env('TURNSTILE_SECRET_KEY'),
        'enabled' => filled(env('TURNSTILE_SECRET_KEY')) && env('APP_ENV') !== 'testing',
    ],

    'media_disk' => env('IMOBPLUS_MEDIA_DISK', 'local'),
    'process_media_sync' => env('IMOBPLUS_PROCESS_MEDIA_SYNC', false),
    'tenant_cache_ttl' => (int) env('IMOBPLUS_TENANT_CACHE_TTL', 300),
    'dashboard_cache_ttl' => (int) env('IMOBPLUS_DASHBOARD_CACHE_TTL', 60),
    'cdn_url' => env('IMOBPLUS_CDN_URL'),
    'horizon_mail' => env('HORIZON_MAIL'),

    'stripe_prices' => [
        'starter' => env('STRIPE_PRICE_STARTER'),
        'profissional' => env('STRIPE_PRICE_PROFISSIONAL'),
        'enterprise' => env('STRIPE_PRICE_ENTERPRISE'),
    ],

    'analytics_id' => env('IMOBPLUS_ANALYTICS_ID'),
    'api_token_ttl_days' => (int) env('IMOBPLUS_API_TOKEN_TTL_DAYS', 365),
    'require_domain_verification' => env('IMOBPLUS_REQUIRE_DOMAIN_VERIFICATION', true),
    'lead_sla_hours' => (int) env('IMOBPLUS_LEAD_SLA_HOURS', 24),

    'mysqldump_path' => env('IMOBPLUS_MYSQLDUMP_PATH'),
    'backup_docker' => env('IMOBPLUS_BACKUP_DOCKER', true),
    'backup_docker_service' => env('IMOBPLUS_BACKUP_DOCKER_SERVICE', 'mysql'),
    'backup_disk' => env('IMOBPLUS_BACKUP_DISK'),
    'backup_keep_days' => (int) env('IMOBPLUS_BACKUP_KEEP_DAYS', 7),
    'backup_alert_email' => env('IMOBPLUS_BACKUP_ALERT_EMAIL'),

    'pdf_views' => [
        'proposta' => env('IMOBPLUS_PDF_VIEW_PROPOSTA', 'pdf.proposta'),
        'contrato' => env('IMOBPLUS_PDF_VIEW_CONTRATO', 'pdf.contrato'),
    ],

    'ai' => [
        'enabled' => env('IMOBPLUS_AI_ENABLED', true),
        'openai_api_key' => env('IMOBPLUS_OPENAI_API_KEY'),
        'model' => env('IMOBPLUS_AI_MODEL', 'gpt-4o-mini'),
        'timeout' => (int) env('IMOBPLUS_AI_TIMEOUT', 60),
        'daily_limit_per_tenant' => (int) env('IMOBPLUS_AI_DAILY_LIMIT', 100),
        'mock_in_local' => env('IMOBPLUS_AI_MOCK_IN_LOCAL', true),
        'retention_days' => (int) env('IMOBPLUS_AI_RETENTION_DAYS', 90),
    ],

    'geocoding' => [
        'enabled' => env('IMOBPLUS_GEOCODING_ENABLED', true),
        'provider' => env('IMOBPLUS_GEOCODING_PROVIDER', 'nominatim'),
        'user_agent' => env('IMOBPLUS_GEOCODING_USER_AGENT', 'ImobPlus/1.0'),
    ],

    'whatsapp' => [
        'driver' => env('IMOBPLUS_WHATSAPP_DRIVER', 'link'),
        'evolution_url' => env('IMOBPLUS_WHATSAPP_EVOLUTION_URL'),
        'evolution_api_key' => env('IMOBPLUS_WHATSAPP_EVOLUTION_API_KEY'),
        'evolution_instance' => env('IMOBPLUS_WHATSAPP_EVOLUTION_INSTANCE'),
        'webhook_secret' => env('IMOBPLUS_WHATSAPP_WEBHOOK_SECRET'),
    ],

    'push' => [
        'vapid_public' => env('VAPID_PUBLIC_KEY'),
        'vapid_private' => env('VAPID_PRIVATE_KEY'),
        'vapid_subject' => env('VAPID_SUBJECT', 'mailto:admin@imobplus.local'),
    ],

    'portals' => [
        'sync_enabled' => env('IMOBPLUS_PORTAL_SYNC_ENABLED', true),
        'drivers' => array_filter(explode(',', env('IMOBPLUS_PORTAL_DRIVERS', 'zap,vivareal,olx'))),
        'zap_api_url' => env('IMOBPLUS_ZAP_API_URL'),
    ],
];
