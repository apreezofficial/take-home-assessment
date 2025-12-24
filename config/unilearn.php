<?php

return [
    'app_name' => env('APP_NAME', 'UniLearn'),
    'app_version' => '1.0',
    'aws' => [
        's3' => [
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
        ],
    ],
    'cache' => [
        'enabled' => true,
        'default_ttl' => 60, // in minutes
    ],
    'security' => [
        'enable_2fa' => true,
    ],
    'bulk_operations' => [
        'max_batch_size' => 100,
    ],
];