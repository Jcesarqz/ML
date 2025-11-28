<?php

return [
    'api_url' => env('RISK_API_URL', 'http://localhost:8000'),
    'predict_endpoint' => env('RISK_PREDICT_ENDPOINT', '/predict'),
    'explain_endpoint' => env('RISK_EXPLAIN_ENDPOINT', '/explain'),
    'timeout' => env('RISK_API_TIMEOUT', 5), // segundos
];

