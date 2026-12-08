<?php
/**
 * File Upload Handler Class
 */
class FileUpload {
    public static function uploadISO(array $file, string $destinationDir): ?string {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        $allowedExtensions = ['iso', 'bin', 'img', 'zso'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExtensions)) {
            return null;
        }
        $filename = uniqid('ps2_', true) . '.' . $ext;
        $destination = rtrim($destinationDir, '/') . '/' . $filename;
        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return $filename;
        }
        return null;
    }
}
