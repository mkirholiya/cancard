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

    'recaptcha' => [
        'site_key' => env('RECAPTCHA_SITE_KEY'),
        'secret_key' => env('RECAPTCHA_SECRET_KEY'),
    ],

    'stripe' => [
        'secret'         => env('STRIPE_SECRET'),
        'key'            => env('STRIPE_KEY'),
        'publishable'    => env('STRIPE_KEY'),
        'webhook_secret' => env('STRIPE_WEBHOOK_SECRET'),
    ],

    'openai' => [
        'api_key' => env('OPENAI_API_KEY'),
    ],

    'taxjar' => [
        'api_key' => env('TAXJAR_API_KEY'),
        'api_url' => env('TAXJAR_API_URL', 'https://api.taxjar.com'),
        // bearer (default) or token — TaxJar accepts both: Bearer <token> and Token token="<token>"
        'auth_style' => env('TAXJAR_AUTH_STYLE', 'bearer'),
        // Windows/XAMPP: cURL error 6 "Could not resolve host" — try TAXJAR_FORCE_IPV4=true (broken IPv6 DNS)
        'force_ipv4' => env('TAXJAR_FORCE_IPV4', false),
    ],

    'shipengine' => [
        'api_url' => env('SHIPENGINE_API_URL', 'https://api.shipengine.com'),
        'api_key' => env('SHIPENGINE_API_KEY'),
        'carrier_ids' => env('SHIPENGINE_CARRIER_IDS')
            ? array_values(array_filter(array_map('trim', explode(',', env('SHIPENGINE_CARRIER_IDS')))))
            : [],
    ],

    'google' => [
        'geocode_api_key' => env('GOOGLE_GEOCODE_API_KEY'),
    ],

    'spire' => [
        'base_url'   => env('SPIRE_BASE_URL', 'http://cloud.cancard.com:8443/api/v2'),
        'company'    => env('SPIRE_COMPANY', 'testcancard'),
        // Base64 "username:password" token, as used in the "Authorization: Basic ..." header
        'auth_token' => env('SPIRE_AUTH_TOKEN'),
        'timeout'    => (int) env('SPIRE_TIMEOUT', 30),
        'page_limit' => (int) env('SPIRE_PAGE_LIMIT', 100),
        // When true, customers are read from the local JSON file instead of the live Spire API
        'use_mock'   => env('SPIRE_USE_MOCK', true),
        'mock_customers_file' => resource_path('mock/spire/customers.json'),
        'mock_communications_file' => resource_path('mock/spire/communications.json'),
    ],

];
