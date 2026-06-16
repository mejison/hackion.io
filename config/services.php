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
        'token' => env('POSTMARK_TOKEN'),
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

    'laboratory' => [
        'base_url' => env('LABORATORY_SERVICE_BASE_URL',
            'https://3tvywqn7gyyf3kdijuqko4ftve0iigqm.lambda-url.eu-north-1.on.aws/api/v1'),
        'region' => env('LABORATORY_SERVICE_REGION', 'eu-north-1'),
        'api_key' => env('LABORATORY_SERVICE_API_KEY'),
    ],

    'stripe' => [
        'publishable_key' => env('STRIPE_PUBLISHABLE_KEY'),
        'secret_key' => env('STRIPE_SECRET_KEY'),
        'annually_price' => env('STRIPE_ANNUALLY_PRICE', 25),
        'monthly_price' => env('STRIPE_MONTHLY_PRICE', 5),
        'annually_price_id' => env('STRIPE_ANNUALLY_PRICE_ID'),
        'monthly_price_id' => env('STRIPE_MONTHLY_PRICE_ID'),
        'currency' => env('STRIPE_CURRENCY', 'eur'),
        'plan_name' => env('STRIPE_PLAN_NAME', 'Suscripción'),
    ],

    'judge' => [
        'host' => env('JUDGE_HOST', 'judge0-ce.p.rapidapi.com'),
        'api_key' => env('JUDGE_API_KEY', 'e7247d7847mshe1ba53f2015f259p181244jsnec1a2dad18ee'),
        'language_id' => env('JUDGE_LANGUAGE_ID', 71), //Python 3.8.1
    ],

    'mailjet' => [
        'key' => env('MAILJET_APIKEY'),
        'secret' => env('MAILJET_APISECRET'),
    ],
];
