<?php
/**
 * LoteIron Configuration File (Sample)
 * This file will be created during installation
 */

return [
    'app' => [
        'name' => 'LoteIron',
        'url' => 'http://localhost',
        'env' => 'production', // development, production
        'debug' => false,
        'timezone' => 'Europe/Istanbul',
        'locale' => 'tr',
        'fallback_locale' => 'en',
    ],

    'database' => [
        'host' => 'localhost',
        'port' => 3306,
        'database' => 'loteiron',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
    ],

    'mail' => [
        'host' => 'smtp.example.com',
        'port' => 587,
        'username' => '',
        'password' => '',
        'encryption' => 'tls', // tls, ssl, or empty
        'from' => 'noreply@loteiron.com.tr',
        'from_name' => 'LoteIron',
    ],

    'cache' => [
        'enabled' => true,
        'driver' => 'file', // file
        'ttl' => 3600, // seconds
    ],

    'session' => [
        'lifetime' => 120, // minutes
        'secure' => false,
        'http_only' => true,
    ],

    'upload' => [
        'max_size' => 10485760, // 10MB in bytes
        'allowed_types' => ['image/jpeg', 'image/png', 'image/webp'],
        'path' => __DIR__ . '/public/assets/uploads/',
    ],

    'pagination' => [
        'per_page' => 20,
    ],

    'map' => [
        'default_lat' => 41.0082,
        'default_lng' => 28.9784,
        'default_zoom' => 12,
    ],

    'geocoding' => [
        'provider' => 'nominatim',
        'user_agent' => 'LoteIron/1.0',
        'throttle' => 1, // seconds between requests
    ],

    'watermark' => [
        'enabled' => false,
        'text' => 'LoteIron',
        'font_size' => 20,
        'opacity' => 50,
    ],

    'seo' => [
        'site_name' => 'LoteIron',
        'site_description' => 'Türkiye\'nin Emlak Platformu',
        'site_keywords' => 'emlak, gayrimenkul, satılık, kiralık',
        'og_image' => '/assets/img/og-image.jpg',
    ],

    'social' => [
        'facebook' => '',
        'twitter' => '',
        'instagram' => '',
        'linkedin' => '',
    ],

    'payment' => [
        'manual_enabled' => true,
        'bank_accounts' => [
            [
                'bank' => 'Örnek Banka',
                'account_name' => 'LoteIron Ltd.',
                'iban' => 'TR00 0000 0000 0000 0000 0000 00',
            ],
        ],
    ],

    'security' => [
        'rate_limit_enabled' => true,
        'max_login_attempts' => 5,
        'lockout_duration' => 15, // minutes
    ],
];
