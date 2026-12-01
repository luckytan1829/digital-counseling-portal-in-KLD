-- Migration: Additional Confidential Notes for Wellness Assessment Reviews
CREATE TABLE IF NOT EXISTS wellness_assessment_review_notes (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    review_id     INT UNSIGNED NOT NULL,
    assessment_id INT UNSIGNED NOT NULL,
    counselor_id  INT UNSIGNED NOT NULL,
    note_content  TEXT NOT NULL,
    created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_warn_review     FOREIGN KEY (review_id)     REFERENCES wellness_assessment_reviews(id) ON DELETE CASCADE,
    CONSTRAINT fk_warn_assessment FOREIGN KEY (assessment_id) REFERENCES wellness_assessments(id)        ON DELETE CASCADE,
    CONSTRAINT fk_warn_counselor  FOREIGN KEY (counselor_id)  REFERENCES counselors(id)                  ON DELETE CASCADE,
    INDEX idx_warn_review     (review_id),
    INDEX idx_warn_assessment (assessment_id),
    INDEX idx_warn_counselor  (counselor_id),
    INDEX idx_warn_created    (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
