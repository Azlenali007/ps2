<?php
/**
 * Save Manager Class for Server-side Save States
 */
class SaveManager {
    public static function getSlots(int $userId, int $gameId): array {
        $db = Database::getInstance()->getConnection();
        if (!$db) return [];
        $stmt = $db->prepare("SELECT slot_number, updated_at FROM save_slots WHERE user_id = ? AND game_id = ? ORDER BY slot_number ASC");
        $stmt->execute([$userId, $gameId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function saveState(int $userId, int $gameId, int $slotNumber, string $saveData): bool {
        $db = Database::getInstance()->getConnection();
        if (!$db) return false;
        
        $stmt = $db->prepare("INSERT INTO save_slots (user_id, game_id, slot_number, save_data, file_size) VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE save_data = VALUES(save_data), file_size = VALUES(file_size), updated_at = CURRENT_TIMESTAMP");
        return $stmt->execute([$userId, $gameId, $slotNumber, $saveData, strlen($saveData)]);
    }

    public static function loadState(int $userId, int $gameId, int $slotNumber): ?string {
        $db = Database::getInstance()->getConnection();
        if (!$db) return null;
        $stmt = $db->prepare("SELECT save_data FROM save_slots WHERE user_id = ? AND game_id = ? AND slot_number = ? LIMIT 1");
        $stmt->execute([$userId, $gameId, $slotNumber]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['save_data'] : null;
    }
}
