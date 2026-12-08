<?php
/**
 * Application Bootstrap
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$config = require_once __DIR__ . '/../config/app.php';

if ($config['app_debug'] ?? false) {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}

require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/AdminAuth.php';
require_once __DIR__ . '/CSRF.php';
require_once __DIR__ . '/Validator.php';
require_once __DIR__ . '/FileUpload.php';
require_once __DIR__ . '/Storage.php';
require_once __DIR__ . '/Response.php';
require_once __DIR__ . '/Logger.php';
require_once __DIR__ . '/helpers.php';
