<?php
/**
 * API JSON Response Helper Class
 */
class Response {
    public static function json(array $data, int $statusCode = 200): void {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }

    public static function error(string $message, int $statusCode = 400): void {
        self::json(['status' => 'error', 'message' => $message], $statusCode);
    }

    public static function success(array $data = [], string $message = 'Success', int $statusCode = 200): void {
        self::json(array_merge(['status' => 'success', 'message' => $message], $data), $statusCode);
    }
}
