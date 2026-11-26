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
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'newsletter' => [
        // emails sent per request (keeps each request well inside Vercel's time limit)
        'batch' => (int) env('NEWSLETTER_BATCH', 5),
    ],

    'unsplash' => [
        'key' => env('UNSPLASH_ACCESS_KEY'),
    ],

    'cloudinary' => [
        // Cloud name is public (it appears in every image URL). Derived from CLOUDINARY_URL unless set explicitly.
        'cloud' => env('CLOUDINARY_CLOUD_NAME') ?: parse_url((string) env('CLOUDINARY_URL'), PHP_URL_HOST),
        'key' => parse_url((string) env('CLOUDINARY_URL'), PHP_URL_USER),
        'secret' => parse_url((string) env('CLOUDINARY_URL'), PHP_URL_PASS),
    ],

    // Backups go to Google Drive when these are set (see BACKUP_SETUP.md), otherwise to Cloudinary.
    'google_drive' => [
        'client_id' => env('GOOGLE_DRIVE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_DRIVE_CLIENT_SECRET'),
        'refresh_token' => env('GOOGLE_DRIVE_REFRESH_TOKEN'),
    ],

    // Secret that Vercel Cron sends as "Authorization: Bearer ..." to the scheduled endpoints.
    'cron' => [
        'secret' => env('CRON_SECRET'),
    ],

];
