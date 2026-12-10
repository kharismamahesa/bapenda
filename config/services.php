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

    'bapenda' => [
        'info_pajak_url' => env('BAPENDA_INFO_PAJAK_URL', 'https://apps1.bapenda.riau.go.id/apiv2/infopajak'),
        'info_pajak_key' => env('BAPENDA_INFO_PAJAK_KEY'),
        'info_pajak_key_khusus' => env('BAPENDA_INFO_PAJAK_KEY_KHUSUS'),
        'mata_pajak_url' => env('BAPENDA_MATA_PAJAK_URL', 'https://apps1.bapenda.riau.go.id/apiv2/matapajak'),
        'mata_pajak_key' => env('BAPENDA_MATA_PAJAK_KEY'),
    ],

    'samsat' => [
        'api_key' => env('SAMSAT_API_KEY'),
        'website_offices' => array_values(array_filter(
            array_map(
                static fn (string $id): int => (int) trim($id),
                explode(',', (string) env('SAMSAT_WEBSITE', ''))
            ),
            static fn (int $id): bool => $id > 0
        )),
    ],

];
