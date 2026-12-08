<?php
/**
 * Storage Management Class
 */
class Storage {
    public static function ensureDirectories(): void {
        $dirs = [
            STORAGE_PATH,
            ISO_STORAGE_PATH,
            COVERS_PATH,
            SCREENSHOTS_PATH,
            SAVES_PATH,
            STORAGE_PATH . '/backups',
            STORAGE_PATH . '/temp',
            STORAGE_PATH . '/logs'
        ];
        foreach ($dirs as $dir) {
            if (!file_exists($dir)) {
                mkdir($dir, 0755, true);
            }
        }
    }
}
