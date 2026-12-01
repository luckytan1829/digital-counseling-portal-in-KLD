-- Migration: Add session_notes_history table for append-only confidential session notes
CREATE TABLE IF NOT EXISTS session_notes_history (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    session_id       INT UNSIGNED NOT NULL,
    counselor_id     INT UNSIGNED NOT NULL,
    note_type        ENUM('Session Note', 'Counselor\'s Remark') NOT NULL DEFAULT 'Session Note',
    note_content     TEXT NOT NULL,
    created_at       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_snh_session   FOREIGN KEY (session_id)   REFERENCES sessions(id)   ON DELETE CASCADE,
    CONSTRAINT fk_snh_counselor FOREIGN KEY (counselor_id) REFERENCES counselors(id) ON DELETE CASCADE,
    INDEX idx_snh_session   (session_id),
    INDEX idx_snh_counselor (counselor_id),
    INDEX idx_snh_created   (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
