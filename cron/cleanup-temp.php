<?php
/**
 * Cron Job: Cleanup Temporary Files
 */
require_once __DIR__ . '/../core/bootstrap.php';

$tempDir = STORAGE_PATH . '/temp';
if (file_exists($tempDir)) {
    $files = glob($tempDir . '/*');
    $now = time();
    foreach ($files as $file) {
        if (is_file($file) && ($now - filemtime($file) > 86400)) {
            unlink($file);
        }
    }
}
Logger::log("Temporary files cleaned successfully.");
echo "Cleanup completed.\n";
