<?php
/**
 * Admin Logout
 */
require_once __DIR__ . '/../core/init.php';
AdminAuth::logout();
redirect(SITE_URL . '/admin/login.php');
