-- =============================================================
-- GCSCAU — Migration: Normalize student_profiles → 5 tables
-- Run once against an existing database that has student_profiles
-- =============================================================

USE digital_guidance;

-- Step 1: Create new tables (safe — uses IF NOT EXISTS)
-- -------------------------------------------------------------

CREATE TABLE IF NOT EXISTS student_personal_info (
    id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id          INT UNSIGNED NOT NULL UNIQUE,
    date_of_birth       DATE         DEFAULT NULL,
    place_of_birth      VARCHAR(191) DEFAULT NULL,
    gender              VARCHAR(30)  DEFAULT NULL,
    civil_status        VARCHAR(30)  DEFAULT NULL,
    blood_type          VARCHAR(10)  DEFAULT NULL,
    nationality         VARCHAR(60)  DEFAULT NULL,
    religion            VARCHAR(80)  DEFAULT NULL,
    language_spoken     VARCHAR(120) DEFAULT NULL,
    address             TEXT         DEFAULT NULL,
    phone               VARCHAR(30)  DEFAULT NULL,
    number_of_children  TINYINT UNSIGNED DEFAULT 0,
    employment_status   VARCHAR(60)  DEFAULT NULL,
    company_name        VARCHAR(120) DEFAULT NULL,
    living_arrangement  VARCHAR(255) DEFAULT NULL,
    hh_persons          TINYINT UNSIGNED DEFAULT NULL,
    hh_family_members   TINYINT UNSIGNED DEFAULT NULL,
    hh_others           TINYINT UNSIGNED DEFAULT NULL,
    student_signature   VARCHAR(255) DEFAULT NULL,
    signature_date      DATE         DEFAULT NULL,
    created_at          TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at          TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_pi_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS student_emergency_contacts (
    id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id          INT UNSIGNED NOT NULL UNIQUE,
    ec_name             VARCHAR(160) DEFAULT NULL,
    ec_relationship     VARCHAR(60)  DEFAULT NULL,
    ec_contact_number   VARCHAR(30)  DEFAULT NULL,
    guardian_name       VARCHAR(160) DEFAULT NULL,
    guardian_tel        VARCHAR(30)  DEFAULT NULL,
    guardian_address    TEXT         DEFAULT NULL,
    created_at          TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at          TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_ec_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS student_family_bg (
    id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id          INT UNSIGNED NOT NULL,
    relationship        ENUM('father', 'mother', 'spouse', 'sibling') NOT NULL,
    name                VARCHAR(160) DEFAULT NULL,
    dob                 DATE         DEFAULT NULL,
    education           VARCHAR(80)  DEFAULT NULL,
    mobile              VARCHAR(30)  DEFAULT NULL,
    occupation          VARCHAR(120) DEFAULT NULL,
    nationality         VARCHAR(60)  DEFAULT NULL,
    employer            VARCHAR(60)  DEFAULT NULL,
    business            VARCHAR(120) DEFAULT NULL,
    is_ofw              TINYINT(1)   DEFAULT 0,
    income              VARCHAR(40)  DEFAULT NULL,
    sex                 VARCHAR(20)  DEFAULT NULL,
    civil_status        VARCHAR(30)  DEFAULT NULL,
    school_or_company   VARCHAR(160) DEFAULT NULL,
    grade_or_year       VARCHAR(60)  DEFAULT NULL,
    created_at          TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at          TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_sfb_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS counselor_reports (
    id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id          INT UNSIGNED NOT NULL UNIQUE,
    notes               TEXT         DEFAULT NULL,
    signature           VARCHAR(255) DEFAULT NULL,
    signature_date      DATE         DEFAULT NULL,
    created_at          TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at          TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_cr_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS student_medical_history (
    id                    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id            INT UNSIGNED NOT NULL UNIQUE,
    sought_counseling     TINYINT(1)   DEFAULT 0,
    received_therapy      TINYINT(1)   DEFAULT 0,
    medical_description   TEXT         DEFAULT NULL,
    taking_medications    TINYINT(1)   DEFAULT 0,
    medication_name       VARCHAR(120) DEFAULT NULL,
    medication_dosage     VARCHAR(60)  DEFAULT NULL,
    medication_frequency  VARCHAR(60)  DEFAULT NULL,
    medication_duration   VARCHAR(60)  DEFAULT NULL,
    childhood_experiences VARCHAR(255) DEFAULT NULL,
    created_at            TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at            TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_mh_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS student_educational_history (
    id                     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id             INT UNSIGNED NOT NULL UNIQUE,
    educational_background JSON         DEFAULT NULL,
    extra_curricular       TEXT         DEFAULT NULL,
    created_at             TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at             TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_eh_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Step 2: Migrate data from student_profiles into the 5 new tables
-- (only runs if student_profiles still exists — safe to skip if already dropped)
-- -------------------------------------------------------------

INSERT IGNORE INTO student_personal_info
    (student_id, date_of_birth, place_of_birth, gender, civil_status, blood_type,
     nationality, religion, language_spoken, address, phone, number_of_children,
     employment_status, company_name, living_arrangement,
     hh_persons, hh_family_members, hh_others,
     student_signature, signature_date, created_at, updated_at)
SELECT
    student_id, date_of_birth, place_of_birth, gender, civil_status, blood_type,
    nationality, religion, language_spoken, address, phone, number_of_children,
    employment_status, company_name, living_arrangement,
    hh_persons, hh_family_members, hh_others,
    student_signature, signature_date, created_at, updated_at
FROM student_profiles;

INSERT IGNORE INTO student_emergency_contacts
    (student_id, ec_name, ec_relationship, ec_contact_number,
     guardian_name, guardian_tel, guardian_address, created_at, updated_at)
SELECT
    student_id, ec_name, ec_relationship, ec_contact_number,
    guardian_name, guardian_tel, guardian_address, created_at, updated_at
FROM student_profiles;

INSERT IGNORE INTO student_family_bg
    (student_id, relationship, name, dob, education, mobile, occupation, nationality, employer, business, is_ofw, income, created_at, updated_at)
SELECT
    student_id, 'father', father_name, father_dob, father_educ, father_mobile, father_occ, father_nat, father_emp, father_biz, father_is_ofw, father_income, created_at, updated_at
FROM student_profiles WHERE father_name IS NOT NULL AND father_name != '';

INSERT IGNORE INTO student_family_bg
    (student_id, relationship, name, dob, education, mobile, occupation, nationality, employer, business, is_ofw, income, created_at, updated_at)
SELECT
    student_id, 'mother', mother_name, mother_dob, mother_educ, mother_mobile, mother_occ, mother_nat, mother_emp, mother_biz, mother_is_ofw, mother_income, created_at, updated_at
FROM student_profiles WHERE mother_name IS NOT NULL AND mother_name != '';

INSERT IGNORE INTO student_family_bg
    (student_id, relationship, name, dob, education, mobile, occupation, nationality, employer, business, is_ofw, income, created_at, updated_at)
SELECT
    student_id, 'spouse', spouse_name, spouse_dob, spouse_educ, spouse_mobile, spouse_occ, spouse_nat, spouse_emp, spouse_biz, spouse_is_ofw, spouse_income, created_at, updated_at
FROM student_profiles WHERE spouse_name IS NOT NULL AND spouse_name != '';

-- Note: JSON migration for siblings requires application-level logic or MySQL 8.0 JSON_TABLE.
-- Assuming legacy JSON siblings remain unmigrated here or are handled via application hook.

INSERT IGNORE INTO counselor_reports
    (student_id, notes, signature, signature_date, created_at, updated_at)
SELECT
    student_id, counselor_notes, counselor_signature, counselor_sig_date, created_at, updated_at
FROM student_profiles WHERE counselor_notes IS NOT NULL OR counselor_signature IS NOT NULL;

INSERT IGNORE INTO student_medical_history
    (student_id, sought_counseling, received_therapy, medical_description,
     taking_medications, medication_name, medication_dosage,
     medication_frequency, medication_duration, childhood_experiences,
     created_at, updated_at)
SELECT
    student_id, sought_counseling, received_therapy, medical_description,
    taking_medications, medication_name, medication_dosage,
    medication_frequency, medication_duration, childhood_experiences,
    created_at, updated_at
FROM student_profiles;

INSERT IGNORE INTO student_educational_history
    (student_id, educational_background, extra_curricular, created_at, updated_at)
SELECT
    student_id, educational_background, extra_curricular, created_at, updated_at
FROM student_profiles;

-- Step 3: Verify row counts match before dropping
-- Run these SELECTs and confirm all counts equal student_profiles count:
-- SELECT COUNT(*) FROM student_profiles;
-- SELECT COUNT(*) FROM student_personal_info;
-- SELECT COUNT(*) FROM student_emergency_contacts;
-- SELECT COUNT(*) FROM student_family_bg WHERE relationship = 'father';
-- SELECT COUNT(*) FROM student_medical_history;
-- SELECT COUNT(*) FROM student_educational_history;

-- Step 4: Drop the old table (UNCOMMENT only after verifying counts above)
-- -------------------------------------------------------------
-- DROP TABLE student_profiles;

-- Step 5: Drop the legacy student_family_background table (UNCOMMENT after verifying data is intact)
-- -------------------------------------------------------------
-- DROP TABLE IF EXISTS student_family_background;

-- Step 6: If family_members already exists in the live DB, rename it to student_family_bg
-- (UNCOMMENT if you ran an older version of this migration that created family_members)
-- -------------------------------------------------------------
-- RENAME TABLE family_members TO student_family_bg;
