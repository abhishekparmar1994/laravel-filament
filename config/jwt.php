<?php

return [

    /*
    |--------------------------------------------------------------------------
    | JWT Signing Secret & Claims
    |--------------------------------------------------------------------------
    */
    'secret' => env('JWT_SECRET', env('APP_KEY')),

    'issuer' => env('JWT_ISSUER', env('APP_URL', 'http://localhost')),

    'access_ttl_seconds' => (int) env('JWT_ACCESS_TTL', 900),

    'refresh_ttl_days' => (int) env('JWT_REFRESH_TTL_DAYS', 30),

    'leeway_seconds' => (int) env('JWT_LEEWAY', 5),

    /*
    |--------------------------------------------------------------------------
    | HttpOnly Cookie Configuration (Zero localStorage)
    |--------------------------------------------------------------------------
    */
    'cookie_secure' => env('JWT_COOKIE_SECURE'),

    'cookie_path' => env('JWT_COOKIE_PATH', '/'),

    'cookie_domain' => env('JWT_COOKIE_DOMAIN', env('SESSION_DOMAIN')),

    'cookies' => [
        'admin' => [
            'access' => 'admin_jwt',
            'refresh' => 'admin_refresh',
            'same_site' => 'lax',
        ],
        'driver' => [
            'access' => 'driver_access_token',
            'refresh' => 'driver_refresh_token',
            'same_site' => 'strict',
        ],
        'customer' => [
            'access' => 'customer_access_token',
            'refresh' => 'customer_refresh_token',
            'same_site' => 'strict',
        ],
    ],

];
