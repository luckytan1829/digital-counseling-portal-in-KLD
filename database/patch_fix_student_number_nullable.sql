-- =============================================================
-- Patch: Allow NULL student_number on student registration
-- Fixes duplicate key violation on empty string during OTP verification
-- =============================================================

USE digital_guidance;

UPDATE students SET student_number = NULL WHERE student_number = '';
ALTER TABLE students MODIFY student_number VARCHAR(30) NULL DEFAULT NULL;
