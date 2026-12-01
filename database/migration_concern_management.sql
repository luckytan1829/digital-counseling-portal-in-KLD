-- Migration: Dynamic Concern Categories & Subcategories Management
-- Author: Head Guidance Counselor Master Management

CREATE TABLE IF NOT EXISTS concern_categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL UNIQUE,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_by INT UNSIGNED NULL,
    updated_by INT UNSIGNED NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_is_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS concern_subcategories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_by INT UNSIGNED NULL,
    updated_by INT UNSIGNED NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_cat_name (category_id, name),
    INDEX idx_is_active (is_active),
    CONSTRAINT fk_concern_subcat_category FOREIGN KEY (category_id) REFERENCES concern_categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Safely add category_id and subcategory_id to counseling_requests if not existing
SET @col_exists = 0;
SELECT COUNT(*) INTO @col_exists FROM information_schema.columns 
WHERE table_schema = DATABASE() AND table_name = 'counseling_requests' AND column_name = 'category_id';

SET @stmt = IF(@col_exists = 0, 'ALTER TABLE counseling_requests ADD COLUMN category_id INT UNSIGNED NULL AFTER concern_category, ADD COLUMN subcategory_id INT UNSIGNED NULL AFTER category_id;', 'SELECT 1;');
PREPARE add_cols FROM @stmt;
EXECUTE add_cols;
DEALLOCATE PREPARE add_cols;
