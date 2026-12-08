<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'razorpay' => [
        'key_id' => env('RAZORPAY_KEY_ID', ''),
        'key_secret' => env('RAZORPAY_KEY_SECRET', ''),
        'webhook_secret' => env('RAZORPAY_WEBHOOK_SECRET', ''),
    ],

    'shiprocket' => [
        'base_url' => env('SHIPROCKET_BASE_URL', 'https://apiv2.shiprocket.in/v1/external'),
        'email' => env('SHIPROCKET_EMAIL', ''),
        'password' => env('SHIPROCKET_PASSWORD', ''),
        'pickup_location' => env('SHIPROCKET_PICKUP_LOCATION', 'Primary'),
        'webhook_token' => env('SHIPROCKET_WEBHOOK_TOKEN', ''),
    ],

    'sms' => [
        'driver' => env('SMS_DRIVER', 'log'),
        'custom_url' => env('SMS_CUSTOM_URL', ''),
        'custom_method' => env('SMS_CUSTOM_METHOD', 'GET'),
        'sender_id' => env('SMS_SENDER_ID', 'TSBIND'),
        'twilio_sid' => env('TWILIO_ACCOUNT_SID', ''),
        'twilio_token' => env('TWILIO_AUTH_TOKEN', ''),
        'twilio_from' => env('TWILIO_FROM', ''),
    ],

    'gokwik' => [
        'enabled' => env('GOKWIK_ENABLED', false),
        'environment' => env('GOKWIK_ENVIRONMENT', 'sandbox'),
        'merchant_id' => env('GOKWIK_MERCHANT_ID', ''),
        'app_id' => env('GOKWIK_APP_ID', ''),
        'app_secret' => env('GOKWIK_APP_SECRET', ''),
        'webhook_secret' => env('GOKWIK_WEBHOOK_SECRET', ''),
        'sandbox' => env('GOKWIK_SANDBOX', true),
        'api_url' => env('GOKWIK_API_URL', ''),
        'checkout_js_url' => env('GOKWIK_CHECKOUT_JS_URL', ''),
        'kwikpass_enabled' => env('KWIKPASS_ENABLED', false),
        'kwikpass_pdp_base_url' => env('KWIKPASS_PDP_BASE_URL', ''),
        'kwikpass_jwt_secret' => env('KWIKPASS_JWT_SECRET', ''),
        'kwikpass_jwe_secret' => env('KWIKPASS_JWE_SECRET', ''),
    ],

];
