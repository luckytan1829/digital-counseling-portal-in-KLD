-- =============================================================
-- Archive System Migration
-- Adds archive support to counseling_requests and sessions
-- Auto-archives items with 'Done' status after 7 days
-- =============================================================

USE digital_guidance;

-- Add archive columns to counseling_requests
ALTER TABLE counseling_requests
    ADD COLUMN is_archived   TINYINT(1) NOT NULL DEFAULT 0,
    ADD COLUMN archived_at   TIMESTAMP NULL DEFAULT NULL,
    ADD COLUMN done_at       TIMESTAMP NULL DEFAULT NULL;

-- Add archive columns to sessions
ALTER TABLE sessions
    ADD COLUMN is_archived   TINYINT(1) NOT NULL DEFAULT 0,
    ADD COLUMN archived_at   TIMESTAMP NULL DEFAULT NULL;

-- Set done_at for existing Done requests (use updated_at as proxy)
UPDATE counseling_requests
SET done_at = updated_at
WHERE status = 'Done' AND done_at IS NULL;

-- Add indexes for efficient archive queries
ALTER TABLE counseling_requests
    ADD INDEX idx_cr_archived (is_archived),
    ADD INDEX idx_cr_done_at  (done_at);

ALTER TABLE sessions
    ADD INDEX idx_sess_archived (is_archived);

-- =============================================================
-- MySQL EVENT: Auto-archive Done requests after 7 days
-- =============================================================

DROP EVENT IF EXISTS auto_archive_done_requests;

DELIMITER $$
CREATE EVENT auto_archive_done_requests
ON SCHEDULE EVERY 1 HOUR
STARTS CURRENT_TIMESTAMP
DO
BEGIN
    -- Auto-archive counseling requests that have been Done for >= 7 days
    UPDATE counseling_requests
    SET is_archived = 1,
        archived_at = NOW()
    WHERE status = 'Done'
      AND is_archived = 0
      AND done_at IS NOT NULL
      AND done_at <= DATE_SUB(NOW(), INTERVAL 7 DAY);

    -- Also catch old Done records without done_at set (use updated_at)
    UPDATE counseling_requests
    SET is_archived = 1,
        archived_at = NOW(),
        done_at     = updated_at
    WHERE status = 'Done'
      AND is_archived = 0
      AND done_at IS NULL
      AND updated_at <= DATE_SUB(NOW(), INTERVAL 7 DAY);

    -- Auto-archive sessions linked to archived requests
    UPDATE sessions s
    INNER JOIN counseling_requests r ON r.id = s.request_id
    SET s.is_archived = 1,
        s.archived_at = NOW()
    WHERE r.is_archived = 1
      AND s.is_archived = 0;
END$$
DELIMITER ;

-- Enable the MySQL event scheduler (run if not already enabled)
SET GLOBAL event_scheduler = ON;
