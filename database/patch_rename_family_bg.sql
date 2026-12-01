-- =============================================================
-- GCSCAU — DB Patch: Rename family table & remove legacy table
-- Run ONCE against the live digital_guidance database
-- =============================================================

USE digital_guidance;

-- Step 1: Drop the legacy student_family_background table (if it exists)
DROP TABLE IF EXISTS student_family_background;

-- Step 2: Rename the current family_members table to student_family_bg
--         (skip if it was already created as student_family_bg)
RENAME TABLE family_members TO student_family_bg;
