<?php

return [
    'default' => env('REVERB_SERVER', 'reverb'),
    'servers' => [
        'reverb' => [
            'host' => env('REVERB_SERVER_HOST', '0.0.0.0'),
            'port' => env('REVERB_SERVER_PORT', 8080),
            'hostname' => env('REVERB_HOST', 'localhost'),
            'options' => [],
            'max_request_size' => env('REVERB_MAX_REQUEST_SIZE', 10000),
            'scaling' => ['enabled' => false],
        ],
    ],
    'apps' => [
        'provider' => 'config',
        'apps' => [[
            'key' => env('REVERB_APP_KEY', 'inventory-key'),
            'secret' => env('REVERB_APP_SECRET', 'inventory-secret'),
            'app_id' => env('REVERB_APP_ID', 'inventory'),
            'options' => ['host' => env('REVERB_HOST', 'localhost'), 'port' => env('REVERB_PORT', 443), 'scheme' => env('REVERB_SCHEME', 'https')],
            'allowed_origins' => ['*'],
        ]],
    ],
];
