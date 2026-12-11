<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'typhoon' => [
        'api_key' => env('TYPHOON_API_KEY'),
        'base_url' => env('TYPHOON_BASE_URL', 'https://api.opentyphoon.ai/v1'),
        'model' => env('TYPHOON_MODEL', 'typhoon-v2.5-30b-a3b-instruct'),
        'timeout' => (int) env('TYPHOON_TIMEOUT', 30),
        'ca_bundle' => env('TYPHOON_CA_BUNDLE'),
    ],

    'tracking' => [
        'gtm_id' => env('GTM_ID', 'GTM-MDSN65DN'),
        'ga4_id' => env('GA4_MEASUREMENT_ID', 'G-B00WB3P0W5'),
        'google_ads_id' => env('GOOGLE_ADS_ID'),
        'google_ads_conversion_label' => env('GOOGLE_ADS_CONVERSION_LABEL'),
        'meta_pixel_id' => env('META_PIXEL_ID'),
        'debug' => (bool) env('TRACKING_DEBUG', false),
    ],

    'turnstile' => [
        'site_key' => env('TURNSTILE_SITE_KEY'),
        'secret_key' => env('TURNSTILE_SECRET_KEY'),
    ],

];
