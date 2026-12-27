<?php

return [
    'email' => env('ADMIN_EMAIL', ''),
    'password' => env('ADMIN_PASSWORD', ''),
    'password_hash' => env('ADMIN_PASSWORD_HASH', ''),
    'session_timeout_minutes' => (int) env('ADMIN_SESSION_TIMEOUT', 30),
];
