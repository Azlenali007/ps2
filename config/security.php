<?php
/**
 * Security Configuration
 */
return [
    'csrf_token_name' => 'csrf_token',
    'password_min_length' => 8,
    'max_login_attempts' => 5,
    'lockout_time' => 900, // 15 minutes
    'session_secure' => true,
    'session_httponly' => true,
    'session_samesite' => 'Lax'
];
