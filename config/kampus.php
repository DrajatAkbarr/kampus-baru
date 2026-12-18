<?php

return [
    'brand' => [
        'name' => env('KAMPUS_NAME', 'Institut Nusantara'),
        'tagline' => env('KAMPUS_TAGLINE', 'Kampus Teknologi dan Bisnis'),
    ],
    'public_port' => (int) env('KAMPUS_PUBLIC_PORT', 8000),
    'admin_port' => (int) env('KAMPUS_ADMIN_PORT', 8001),
    'public_host' => env('KAMPUS_PUBLIC_HOST', 'localhost'),
    'admin_host' => env('KAMPUS_ADMIN_HOST', 'admin.localhost'),
    'data_key' => env('KAMPUS_DATA_KEY'),
    'throttle' => [
        'login' => (int) env('KAMPUS_THROTTLE_LOGIN', 10),
        'checkout' => (int) env('KAMPUS_THROTTLE_CHECKOUT', 20),
    ],
];
