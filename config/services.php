<?php

return [
    'wompi' => [
    'public_key' => env('APP_ENV') === 'production' ? env('WOMPI_PUBLIC_KEY_PROD') : env('WOMPI_PUBLIC_KEY'),
        'private_key' => env('WOMPI_PRIVATE_KEY'),
        'integrity_secret' => env('WOMPI_INTEGRITY_SECRET'),
        'events_secret' => env('WOMPI_EVENTS_SECRET'),
        'endpoint' => env('WOMPI_ENDPOINT', 'https://production.wompi.co/v1'),
    ],
];
