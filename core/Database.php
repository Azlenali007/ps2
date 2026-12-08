<?php
/**
 * Database Singleton Class using PDO
 */
class Database {
    private static ?Database $instance = null;
    private ?PDO $connection = null;

    private function __construct() {
        $configPath = __DIR__ . '/../config/database.php';
        if (!file_exists($configPath)) {
            return;
        }
        $config = require $configPath;
        try {
            $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}";
            $this->connection = new PDO($dsn, $config['username'], $config['password'], $config['options']);
        } catch (PDOException $e) {
            // Log or handle connection error
        }
    }

    public static function getInstance(): Database {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection(): ?PDO {
        return $this->connection;
    }

    private function __clone() {}
    public function __wakeup() {}
}
