<?php
/**
 * Admin Authentication Class
 */
class AdminAuth {
    public static function check(): bool {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['admin_id']);
    }

    public static function admin(): ?array {
        if (!self::check()) {
            return null;
        }
        $db = Database::getInstance()->getConnection();
        if (!$db) return null;
        $stmt = $db->prepare("SELECT id, username, email, role, created_at FROM admins WHERE id = ?");
        $stmt->execute([$_SESSION['admin_id']]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function login(string $username, string $password): bool {
        $db = Database::getInstance()->getConnection();
        if (!$db) return false;
        $stmt = $db->prepare("SELECT * FROM admins WHERE username = ? OR email = ? LIMIT 1");
        $stmt->execute([$username, $username]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($password, $admin['password'])) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_role'] = $admin['role'];
            return true;
        }
        return false;
    }

    public static function logout(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        unset($_SESSION['admin_id'], $_SESSION['admin_username'], $_SESSION['admin_role']);
    }
}
