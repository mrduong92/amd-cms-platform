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

    'zalo_oa' => ['token' => env('ZALO_OA_TOKEN')],

    // Zalo Bot Platform (https://bot.zaloplatforms.com/docs)
    'zalo_bot' => [
        'token' => env('ZALO_BOT_TOKEN'),
        'secret' => env('ZALO_BOT_WEBHOOK_SECRET'),   // 8-256 ký tự, Zalo gửi kèm header X-Bot-Api-Secret-Token
        'base' => 'https://bot-api.zaloplatforms.com',
        'dry_run' => env('ZALO_DRY_RUN', true),       // true: chỉ ghi nhật ký, không gửi
    ],

    // Facebook Graph API: nhập nội dung fanpage (php artisan fb:import). Token LẤY TỪ QUẢN TRỊ FANPAGE, chỉ để trong .env.
    'facebook' => [
        'page_id' => env('FB_PAGE_ID', '61584317206396'),
        'token' => env('FB_PAGE_TOKEN'),
        'version' => env('FB_GRAPH_VERSION', 'v23.0'),
    ],

    'google_translate' => ['key' => env('GOOGLE_TRANSLATE_KEY')],


    'tinymce' => [
        'key' => env('TINYMCE_KEY'),
    ],

];
