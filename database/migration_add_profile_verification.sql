-- =============================================================
-- Migration: Add profile verification status to students table
-- =============================================================

USE digital_guidance;

ALTER TABLE students
ADD COLUMN IF NOT EXISTS is_profile_verified TINYINT(1) NOT NULL DEFAULT 0;
