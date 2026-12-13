<?php

return [
    /*
     | Separate CPD registration / certificate system.
     | Seminar listings on this site link out to it rather than duplicating it.
     */
    'cpd_url' => env('CGA_CPD_URL', 'https://cpd.cgamyanmar.org'),

    /* The older distribution host, still referenced by the annual report. */
    'cpd_legacy_url' => env('CGA_CPD_LEGACY_URL', 'https://cpd.meet4u.online'),

    /* Single admin login, kept in .env in production. */
    'admin' => [
        'email'    => env('CGA_ADMIN_EMAIL', 'admin@cgamyanmar.org'),
        'password' => env('CGA_ADMIN_PASSWORD', 'password'),
    ],

    /* Supported public locales, in switcher order. */
    'locales' => [
        'my' => ['label' => 'မြန်မာ', 'short' => 'MY', 'html' => 'my'],
        'en' => ['label' => 'English', 'short' => 'EN', 'html' => 'en'],
    ],

    'default_locale' => 'my',
];
