SET GLOBAL event_scheduler = ON;

DROP EVENT IF EXISTS auto_archive_done_requests;

CREATE EVENT auto_archive_done_requests
ON SCHEDULE EVERY 1 HOUR
STARTS CURRENT_TIMESTAMP
DO
  UPDATE counseling_requests
  SET is_archived = 1,
      archived_at = NOW(),
      done_at = COALESCE(done_at, updated_at)
  WHERE status = 'Done'
    AND is_archived = 0
    AND COALESCE(done_at, updated_at) <= DATE_SUB(NOW(), INTERVAL 7 DAY);
