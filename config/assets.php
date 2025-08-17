<?php

return [
    /*
    |--------------------------------------------------------------------------
    | CDN Assets Configuration
    |--------------------------------------------------------------------------
    |
    | Configuración centralizada para los CDN de los assets externos
    |
    */

    'fontawesome' => [
        'version' => '6.5.1',
        'css_url' => 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
        'integrity' => 'sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==',
        'crossorigin' => 'anonymous',
        'referrerpolicy' => 'no-referrer',
    ],

    'bootstrap' => [
        'version' => '4.6.2',
        'css_url' => 'https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css',
        'js_url' => 'https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js',
    ],

    'jquery' => [
        'version' => '3.7.1',
        'js_url' => 'https://code.jquery.com/jquery-3.7.1.min.js',
    ],
];
