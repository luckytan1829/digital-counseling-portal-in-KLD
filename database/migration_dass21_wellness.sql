-- =============================================================
-- GCSCAU Digital Guidance Counseling Management System
-- Migration: DASS-21 Student Wellness Assessment
-- Created: 2026-10-20
-- =============================================================
-- Run this file once against the digital_guidance database.
-- It is idempotent (IF NOT EXISTS / IF NOT EXIST guards).
-- =============================================================

USE digital_guidance;

-- -------------------------------------------------------------
-- 1. WELLNESS_ASSESSMENTS
--    One row per counseling-request assessment attempt.
--    Students may optionally complete this when submitting a request.
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS wellness_assessments (
    id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    request_id          INT UNSIGNED NOT NULL,      -- FK → counseling_requests.id
    student_id          INT UNSIGNED NOT NULL,      -- FK → students.id (denormalised for quick access)

    -- DASS-21 subscale raw scores (sum of selected items × 2)
    depression_score    TINYINT UNSIGNED DEFAULT NULL,
    anxiety_score       TINYINT UNSIGNED DEFAULT NULL,
    stress_score        TINYINT UNSIGNED DEFAULT NULL,

    -- Screening status (counselor-facing)
    -- Not Taken      → student skipped the assessment
    -- Completed      → submitted, scores are below configurable threshold
    -- Review Required→ at least one subscale meets the threshold
    -- Under Review   → a counselor has opened the assessment for review
    -- Reviewed       → counselor has marked the assessment as reviewed
    assessment_status   ENUM(
                            'Not Taken',
                            'Completed',
                            'Review Required',
                            'Under Review',
                            'Reviewed'
                        ) NOT NULL DEFAULT 'Not Taken',

    -- Informed consent flag (student must acknowledge before answering)
    consent_given       TINYINT(1) NOT NULL DEFAULT 0,

    submitted_at        TIMESTAMP NULL DEFAULT NULL,
    created_at          TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at          TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_wa_request  FOREIGN KEY (request_id) REFERENCES counseling_requests(id) ON DELETE CASCADE,
    CONSTRAINT fk_wa_student  FOREIGN KEY (student_id) REFERENCES students(id)            ON DELETE CASCADE,
    UNIQUE KEY uq_wa_request (request_id),   -- one assessment per request
    INDEX idx_wa_student  (student_id),
    INDEX idx_wa_status   (assessment_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 2. WELLNESS_ASSESSMENT_ANSWERS
--    Stores the 21 individual question responses (0-3).
--    Never exposed in general reports; access-controlled.
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS wellness_assessment_answers (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    assessment_id   INT UNSIGNED NOT NULL,     -- FK → wellness_assessments.id
    question_no     TINYINT UNSIGNED NOT NULL, -- 1-21
    response_value  TINYINT UNSIGNED NOT NULL, -- 0=Never, 1=Sometimes, 2=Often, 3=Almost Always
    subscale        ENUM('depression','anxiety','stress') NOT NULL,

    CONSTRAINT fk_waa_assessment FOREIGN KEY (assessment_id) REFERENCES wellness_assessments(id) ON DELETE CASCADE,
    UNIQUE KEY uq_waa_question (assessment_id, question_no),
    INDEX idx_waa_assessment (assessment_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 3. WELLNESS_ASSESSMENT_REVIEWS
--    Counselor review records — confidential; never shown to students.
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS wellness_assessment_reviews (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    assessment_id    INT UNSIGNED NOT NULL,    -- FK → wellness_assessments.id
    counselor_id     INT UNSIGNED NOT NULL,    -- FK → counselors.id
    concern_level    ENUM(
                         'No Concern',
                         'Mild',
                         'Moderate',
                         'Severe',
                         'Extremely Severe',
                         'Requires Immediate Attention'
                     ) DEFAULT NULL,
    counselor_action ENUM(
                         'Mark as Reviewed',
                         'Schedule Counseling',
                         'Follow-up',
                         'Refer'
                     ) DEFAULT NULL,
    confidential_notes TEXT DEFAULT NULL,      -- never exposed outside counselor portal
    reviewed_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_war_assessment FOREIGN KEY (assessment_id) REFERENCES wellness_assessments(id) ON DELETE CASCADE,
    CONSTRAINT fk_war_counselor  FOREIGN KEY (counselor_id)  REFERENCES counselors(id)           ON DELETE CASCADE,
    INDEX idx_war_assessment (assessment_id),
    INDEX idx_war_counselor  (counselor_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 4. WELLNESS_SCREENING_CONFIG
--    Configurable thresholds for "Review Required" flagging.
--    Defaults follow the DASS-21 mild cutoffs (×2 raw).
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS wellness_screening_config (
    id                      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    subscale                ENUM('depression','anxiety','stress') NOT NULL UNIQUE,
    review_threshold        TINYINT UNSIGNED NOT NULL, -- score >= this → "Review Required"
    updated_at              TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default thresholds (DASS-21 Mild severity boundaries × 2 because DASS-21 doubles raw scores)
-- Depression: raw ≥ 5 → score ≥ 10
-- Anxiety:    raw ≥ 4 → score ≥ 8
-- Stress:     raw ≥ 8 → score ≥ 16
INSERT IGNORE INTO wellness_screening_config (subscale, review_threshold) VALUES
    ('depression', 10),
    ('anxiety',    8),
    ('stress',     16);

-- =============================================================
-- End of migration
-- =============================================================
