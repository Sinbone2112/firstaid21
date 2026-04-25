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

    'gemini' => [
        'api_key' => env('GEMINI_API_KEY'),
        'model' => env('GEMINI_MODEL', 'gemini-3-flash-preview'),
        'api_version' => env('GEMINI_API_VERSION', 'v1beta'),
        'api_base_url' => env('GEMINI_API_BASE_URL', 'https://generativelanguage.googleapis.com'),
    ],
    'ai' => [
        'model_provider' => env('MODEL_PROVIDER', 'gemini'), // gemini | external
        'external_base_url' => env('EXTERNAL_AI_BASE_URL'),
        'external_generate_endpoint' => env('EXTERNAL_AI_GENERATE_ENDPOINT', '/api/generate'),
        'external_model' => env('EXTERNAL_AI_MODEL'),
        'external_api_key' => env('EXTERNAL_AI_API_KEY'),
    ],
    'google' => [
        'maps_api_key' => env('GOOGLE_MAPS_API_KEY'),
    ],
    'mapbox' => [
        'token' => env('MAPBOX_TOKEN'),
    ],

    'prolog' => [
        'executable_path' => env('SWIPL_PATH', null),
    ],

];
