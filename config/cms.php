<?php

return [
    'admin' => [
        'name' => env('ADMIN_NAME', 'Administrator'),
        'email' => env('ADMIN_EMAIL', 'admin@example.com'),
        'username' => env('ADMIN_USERNAME', 'admin'),
        'password' => env('ADMIN_PASSWORD'),
    ],
    'upload' => [
        'image_max_kb' => 5120,
        'video_max_kb' => 102400,
        'document_max_kb' => 20480,
        'image_max_width' => 1920,
    ],
];
