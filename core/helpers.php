<?php
/**
 * Global Helper Functions
 */

if (!function_exists('redirect')) {
    function redirect(string $url): void {
        header("Location: " . $url);
        exit;
    }
}

if (!function_exists('is_installed')) {
    function is_installed(): bool {
        return file_exists(__DIR__ . '/../config/database.php') && filesize(__DIR__ . '/../config/database.php') > 100;
    }
}
