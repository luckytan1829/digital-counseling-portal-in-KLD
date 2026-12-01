-- =============================================================
-- Patch: Add is_profile_submitted column to students table
-- This column tracks whether a student has submitted their
-- profile for counselor review (0 = not submitted, 1 = submitted).
-- =============================================================

ALTER TABLE students
  ADD COLUMN is_profile_submitted TINYINT(1) NOT NULL DEFAULT 0
  AFTER is_profile_verified;

-- Students who are already verified should be marked as submitted
UPDATE students SET is_profile_submitted = 1 WHERE is_profile_verified = 1;
-- Students who were rejected also had submitted
UPDATE students SET is_profile_submitted = 1 WHERE is_profile_verified = -1;
