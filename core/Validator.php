<?php
/**
 * Input Validator Class
 */
class Validator {
    public static function sanitize(string $data): string {
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }

    public static function email(string $email): bool {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function minLength(string $val, int $min): bool {
        return mb_strlen($val) >= $min;
    }
}
