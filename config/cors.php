<?php

return [
    'paths' => ['api/*'],

    // Methods allowed
    'allowed_methods' => ['*'],

    // Frontend origin
    'supports_credentials' => true,
       'allowed_origins' => ['http://localhost:8080', 'http://localhost:5173'],

    // Patterns (optional)
    'allowed_origins_patterns' => [],

    // Headers frontend can send
    'allowed_headers' => ['Content-Type', 'X-Requested-With', 'Authorization', 'Accept'],

    // Headers exposed to frontend
    'exposed_headers' => ['Authorization'],

    // CORS caching
    'max_age' => 0,
];
