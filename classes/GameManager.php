<?php
/**
 * Game Manager Class
 */
class GameManager {
    public static function getAllPublished(): array {
        $db = Database::getInstance()->getConnection();
        if (!$db) return [];
        $stmt = $db->query("SELECT g.*, c.name as category_name FROM games g LEFT JOIN categories c ON g.category_id = c.id WHERE g.status = 'published' ORDER BY g.id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getBySlug(string $slug): ?array {
        $db = Database::getInstance()->getConnection();
        if (!$db) return null;
        $stmt = $db->prepare("SELECT g.*, c.name as category_name FROM games g LEFT JOIN categories c ON g.category_id = c.id WHERE g.slug = ? LIMIT 1");
        $stmt->execute([$slug]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function incrementPlayCount(int $gameId): void {
        $db = Database::getInstance()->getConnection();
        if (!$db) return;
        $stmt = $db->prepare("UPDATE games SET play_count = play_count + 1 WHERE id = ?");
        $stmt->execute([$gameId]);
    }
}
