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

    'ski_bot' => [
        'api_token' => env('TELEGRAM_BOT_KEY'),
        'channel_id' => env('TELEGRAM_CHANNEL_ID'),
    ]
];
