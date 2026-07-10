<?php

return [
    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    // ដាក់ URL ទាំងពីរចូលទៅក្នុង allowed_origins ត្រង់នេះវិញ
    // 'allowed_origins' => [
    //     'http://localhost:5173', 
    //     'http://localhost:5174'
    // ],
    
    'allowed_origins' => explode(',', env('ALLOWED_ORIGINS', 'http://localhost:5173')),

    // ទុកវាឱ្យនៅទទេដដែល
    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => true, 

];