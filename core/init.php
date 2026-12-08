<?php
/**
 * Core Initialization File
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/AdminAuth.php';
require_once __DIR__ . '/CSRF.php';
require_once __DIR__ . '/Validator.php';
require_once __DIR__ . '/FileUpload.php';
require_once __DIR__ . '/helpers.php';
