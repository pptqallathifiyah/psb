-- Pengaturan runtime chatbot yang dapat dikelola administrator.
-- API key tetap berada di application/config/gemini.php dan tidak disimpan di tabel.
CREATE TABLE IF NOT EXISTS ai_chat_settings (
    id TINYINT UNSIGNED NOT NULL,
    is_enabled TINYINT(1) NOT NULL DEFAULT 1,
    system_instruction MEDIUMTEXT DEFAULT NULL,
    updated_by INT UNSIGNED DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO ai_chat_settings (id, is_enabled, system_instruction)
VALUES (1, 1, NULL);
