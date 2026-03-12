<?php

return [
    'instructor_commission_rate' => env('LMS_INSTRUCTOR_COMMISSION', 80), // Percentage for instructor
    'default_currency' => env('LMS_CURRENCY', 'BDT'),
    'currency_symbol' => env('LMS_CURRENCY_SYMBOL', '৳'),
    
    'storage' => [
        'certificates' => 'certificates',
        'videos' => 'courses/videos',
        'thumbnails' => 'courses/thumbnails',
        'avatars' => 'profiles/avatars',
    ],
    
    'limits' => [
        'video_size' => env('LMS_MAX_VIDEO_SIZE', 512000), // KB (500MB)
        'image_size' => env('LMS_MAX_IMAGE_SIZE', 2048), // KB (2MB)
        'resource_size' => env('LMS_MAX_RESOURCE_SIZE', 10240), // KB (10MB)
    ],
    
    'gateways' => [
        'bkash' => [
            'app_key' => env('BKASH_APP_KEY'),
            'app_secret' => env('BKASH_APP_SECRET'),
            'username' => env('BKASH_USERNAME'),
            'password' => env('BKASH_PASSWORD'),
            'sandbox' => env('BKASH_SANDBOX', true),
        ],
        'sslcommerz' => [
            'store_id' => env('SSLC_STORE_ID'),
            'store_password' => env('SSLC_STORE_PASSWORD'),
            'sandbox' => env('SSLC_SANDBOX', true),
        ],
        'stripe' => [
            'key' => env('STRIPE_KEY'),
            'secret' => env('STRIPE_SECRET'),
        ],
    ],
];
