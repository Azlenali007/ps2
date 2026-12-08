<?php
/**
 * Logout script
 */
require_once __DIR__ . '/../core/init.php';
Auth::logout();
redirect(SITE_URL . '/auth/login.php');
