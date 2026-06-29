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
];
