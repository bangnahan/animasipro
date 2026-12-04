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

    'tripay' => [
        'mode' => env('TRIPAY_MODE', 'sandbox'), // sandbox | production
        'merchant_code' => env('TRIPAY_MERCHANT_CODE'),
        'api_key' => env('TRIPAY_API_KEY'),
        'private_key' => env('TRIPAY_PRIVATE_KEY'),
        'channel_path' => env('TRIPAY_CHANNEL_PATH', '/merchant/payment-channel'),
        'expiry_hours' => (int) env('TRIPAY_EXPIRY_HOURS', 24),
        'base_urls' => [
            'sandbox' => 'https://tripay.co.id/api-sandbox',
            'production' => 'https://tripay.co.id/api',
        ],
    ],

    'meta' => [
        'pixel_id' => env('META_PIXEL_ID'),
        'capi_token' => env('META_CAPI_TOKEN'),
        'test_event_code' => env('META_TEST_EVENT_CODE'),
        'graph_version' => env('META_GRAPH_VERSION', 'v21.0'),
    ],

    'mailketing' => [
        'api_token' => env('MAILKETING_API_TOKEN'),
        'from_email' => env('MAILKETING_FROM_EMAIL'),
        'from_name' => env('MAILKETING_FROM_NAME', 'Animasipro'),
        'endpoint' => env('MAILKETING_ENDPOINT', 'https://api.mailketing.co.id/api/v2/send'),
    ],

    'member_webhook' => [
        'url' => env('MEMBER_WEBHOOK_URL'),
        'secret' => env('MEMBER_WEBHOOK_SECRET'),
        'product_name' => env('MEMBER_PRODUCT_NAME', 'Animasipro'),
    ],

    'animasipro' => [
        'member_url' => env('MEMBER_AREA_URL', 'https://member.animasipro.com'),
        'member_activation_url' => env('MEMBER_ACTIVATION_URL', 'https://member.animasipro.com/aktivasi'),
        'wa_group_url' => env('WA_GROUP_URL'),
        'contact_label' => env('CONTACT_LABEL', 'WhatsApp admin'),
        'contact_url' => env('CONTACT_URL', '#'),
        'contact_email' => env('CONTACT_EMAIL', 'hi@animasipro.com'),
    ],

];
