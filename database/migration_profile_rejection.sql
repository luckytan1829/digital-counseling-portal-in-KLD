-- Migration: Add profile rejection reason and remarks to students table
USE digital_guidance;

ALTER TABLE students
  ADD COLUMN IF NOT EXISTS profile_rejection_reason VARCHAR(255) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS profile_rejection_remarks TEXT DEFAULT NULL;
