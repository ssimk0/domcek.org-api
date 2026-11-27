<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Stripe, Mailgun, SparkPost and others. This file provides a sane
    | default location for this type of information, allowing packages
    | to have a conventional place to find your various credentials.
    |
    */
    'recaptcha' => [
        // Older deployments configure the secret under INVISIBLE_RECAPTCHA_SECRETKEY.
        'secret' => env('RECAPTCHA_SECRET_KEY', env('INVISIBLE_RECAPTCHA_SECRETKEY')),
        // Kill switch: set RECAPTCHA_ENABLED=false to skip captcha verification.
        'enabled' => env('RECAPTCHA_ENABLED', true),
    ],

    'ses' => [
        //'key'    => env('SES_KEY'),
        'key'    => env('SES_KEY'),
        'secret' => env('SES_SECRET'),
        'region' => env('SES_REGION', 'eu-west-1'),
    ],
];
