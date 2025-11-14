<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Supported Locales
    |--------------------------------------------------------------------------
    |
    | This array contains all the locales that your application supports.
    | The key is the locale code (e.g., 'en', 'ar') and the value is an
    | array with the locale's display name and other properties.
    |
    */

    'supported_locales' => [
        'en' => [
            'name' => 'English',
            'native' => 'English',
            'flag' => '🇬🇧',
            'rtl' => false,
        ],
        'ar' => [
            'name' => 'Arabic',
            'native' => 'العربية',
            'flag' => '🇸🇦',
            'rtl' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Locale
    |--------------------------------------------------------------------------
    |
    | This is the default locale that will be used if no other locale is
    | specified or detected. This should match one of the keys in the
    | 'supported_locales' array above.
    |
    */

    'default_locale' => env('APP_LOCALE', 'en'),

    /*
    |--------------------------------------------------------------------------
    | Fallback Locale
    |--------------------------------------------------------------------------
    |
    | This locale will be used when the current locale is not available.
    | Make sure this matches one of the keys in 'supported_locales'.
    |
    */

    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),

    /*
    |--------------------------------------------------------------------------
    | Auto-detect Locale
    |--------------------------------------------------------------------------
    |
    | When enabled, the application will try to detect the user's preferred
    | locale from their browser's Accept-Language header.
    |
    */

    'auto_detect' => env('LOCALE_AUTO_DETECT', true),

    /*
    |--------------------------------------------------------------------------
    | Session Key
    |--------------------------------------------------------------------------
    |
    | The session key used to store the user's selected locale.
    |
    */

    'session_key' => 'locale',
];
