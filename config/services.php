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

    // Virtual try-on: Laravel -> OpenAI Images API (POST /v1/images/edits) langsung.
    // API key, model, dan kualitas juga dapat diatur lewat ATUR_API_AI.bat;
    // nilai yang disimpan di sana mengalahkan nilai .env.
    'openai' => [
        'api_key'       => env('OPENAI_API_KEY'),
        'endpoint'      => env('OPENAI_IMAGE_ENDPOINT', 'https://api.openai.com/v1/images/edits'),
        'model'         => env('OPENAI_IMAGE_MODEL', 'gpt-image-2.6-flare'),
        'quality'       => env('OPENAI_IMAGE_QUALITY', 'medium'),
        // Pengecekan "apakah ini wajah manusia" sebelum proses edit (jauh lebih murah).
        'vision_endpoint' => env('OPENAI_VISION_ENDPOINT', 'https://api.openai.com/v1/chat/completions'),
        'vision_model'    => env('OPENAI_VISION_MODEL', 'gpt-4o-mini'),
        'timeout'       => (int) env('TRYON_TIMEOUT', 240),
        'session_limit' => (int) env('TRYON_SESSION_LIMIT', 5),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
