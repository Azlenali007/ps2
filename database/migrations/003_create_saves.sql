-- Migration 003: Save Slots and Memory Cards
CREATE TABLE IF NOT EXISTS save_slots (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    game_id INT NOT NULL,
    slot_number TINYINT NOT NULL CHECK (slot_number BETWEEN 1 AND 3),
    save_data LONGTEXT NOT NULL,
    file_size INT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (game_id) REFERENCES games(id) ON DELETE CASCADE,
    UNIQUE KEY unique_slot (user_id, game_id, slot_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
