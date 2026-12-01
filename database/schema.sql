-- =============================================================
-- GCSCAU Digital Guidance Counseling Management System
-- Database Schema
-- Created: 2026-03-20
-- =============================================================

CREATE DATABASE IF NOT EXISTS digital_guidance
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE digital_guidance;

-- -------------------------------------------------------------
-- 1. USERS  (authentication for both roles)
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email         VARCHAR(191)  NOT NULL UNIQUE,
    password_hash VARCHAR(255)  NOT NULL,          -- bcrypt via password_hash()
    role          ENUM('student','counselor') NOT NULL DEFAULT 'student',
    is_verified   TINYINT(1)   NOT NULL DEFAULT 0,  -- email-OTP verified
    is_active     TINYINT(1)   NOT NULL DEFAULT 1,
    created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role  (role)
) ENGINE=InnoDB;

-- -------------------------------------------------------------
-- 2. COUNSELORS
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS counselors (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED NOT NULL UNIQUE,
    first_name      VARCHAR(80)  NOT NULL,
    last_name       VARCHAR(80)  NOT NULL,
    middle_name     VARCHAR(80)  DEFAULT NULL,
    suffix          VARCHAR(20)  DEFAULT NULL,
    designation     VARCHAR(120) DEFAULT NULL,   -- e.g. "Senior Guidance Counselor"
    specialization  VARCHAR(120) DEFAULT NULL,   -- e.g. "Mental Health"
    license_number  VARCHAR(60)  DEFAULT NULL,
    availability    VARCHAR(120) DEFAULT NULL,   -- e.g. "Mon–Fri"
    profile_photo   VARCHAR(255) DEFAULT NULL,
    created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_counselor_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- -------------------------------------------------------------
-- 3. STUDENTS  (basic info)
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS students (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id          INT UNSIGNED NOT NULL UNIQUE,
    student_number   VARCHAR(30)  NOT NULL UNIQUE,
    first_name       VARCHAR(80)  NOT NULL,
    last_name        VARCHAR(80)  NOT NULL,
    middle_name      VARCHAR(80)  DEFAULT NULL,
    suffix           VARCHAR(20)  DEFAULT NULL,
    course           VARCHAR(120) DEFAULT NULL,
    year_level       VARCHAR(20)  DEFAULT NULL,  -- "1st Year", "2nd Year", etc.
    profile_photo    VARCHAR(255) DEFAULT NULL,
    created_at       TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at       TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_student_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_student_number (student_number)
) ENGINE=InnoDB;

-- -------------------------------------------------------------
-- 4. STUDENT PERSONAL INFORMATION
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

-- -------------------------------------------------------------
-- 5. STUDENT EMERGENCY CONTACTS
-- -------------------------------------------------------------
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

-- -------------------------------------------------------------
-- 6. STUDENT FAMILY BACKGROUND (Father, Mother, Spouse, Siblings)
-- -------------------------------------------------------------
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

-- -------------------------------------------------------------
-- 6b. COUNSELOR REPORTS (Notes on Family Background/Intake)
-- -------------------------------------------------------------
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

-- -------------------------------------------------------------
-- 7. STUDENT MEDICAL HISTORY
-- -------------------------------------------------------------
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

-- -------------------------------------------------------------
-- 8. STUDENT EDUCATIONAL HISTORY
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS student_educational_history (
    id                     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id             INT UNSIGNED NOT NULL UNIQUE,

    educational_background JSON         DEFAULT NULL,
    extra_curricular       TEXT         DEFAULT NULL,

    created_at             TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at             TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_eh_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
) ENGINE=InnoDB;



-- -------------------------------------------------------------
-- 7. COUNSELING REQUESTS
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS counseling_requests (
    id                 INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id         INT UNSIGNED NOT NULL,
    counselor_id       INT UNSIGNED DEFAULT NULL,  -- assigned after approval
    concern_category   ENUM(
        'Academic Difficulty',
        'Personal/Family',
        'Mental Health',
        'Career Guidance',
        'Financial Concern',
        'Other'
    ) NOT NULL,
    concern_detail     TEXT         DEFAULT NULL,
    preferred_date     DATE         DEFAULT NULL,
    preferred_time     VARCHAR(20)  DEFAULT NULL,
    mode_of_session    ENUM('Face-to-Face','Online') NOT NULL DEFAULT 'Face-to-Face',
    urgency            ENUM('Normal','Urgent') NOT NULL DEFAULT 'Normal',
    status             ENUM('Pending','Approved','Rejected','Done','Cancelled') NOT NULL DEFAULT 'Pending',
    counselor_remarks  TEXT         DEFAULT NULL,
    submitted_at       TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at         TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_req_student   FOREIGN KEY (student_id)   REFERENCES students(id)   ON DELETE CASCADE,
    CONSTRAINT fk_req_counselor FOREIGN KEY (counselor_id) REFERENCES counselors(id) ON DELETE SET NULL,
    INDEX idx_req_student  (student_id),
    INDEX idx_req_status   (status)
) ENGINE=InnoDB;

-- -------------------------------------------------------------
-- 8. SESSION RECORDS  (logged by counselors)
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS sessions (
    id                 INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    request_id         INT UNSIGNED DEFAULT NULL,  -- linked to the original request
    student_id         INT UNSIGNED NOT NULL,
    counselor_id       INT UNSIGNED NOT NULL,
    session_date       DATE         NOT NULL,
    duration_minutes   SMALLINT UNSIGNED DEFAULT 60,
    concern_category   VARCHAR(80)  DEFAULT NULL,
    session_notes      TEXT         DEFAULT NULL,
    status             ENUM('Ongoing','Completed','For Follow-up','Referred') NOT NULL DEFAULT 'Ongoing',
    counselor_remarks  TEXT         DEFAULT NULL,
    created_at         TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at         TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_sess_request   FOREIGN KEY (request_id)  REFERENCES counseling_requests(id) ON DELETE SET NULL,
    CONSTRAINT fk_sess_student   FOREIGN KEY (student_id)  REFERENCES students(id)   ON DELETE CASCADE,
    CONSTRAINT fk_sess_counselor FOREIGN KEY (counselor_id) REFERENCES counselors(id) ON DELETE CASCADE,
    INDEX idx_sess_student  (student_id),
    INDEX idx_sess_counselor(counselor_id),
    INDEX idx_sess_date     (session_date)
) ENGINE=InnoDB;

-- -------------------------------------------------------------
-- 9. MESSAGES  (chat between student and counselor)
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS messages (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sender_id    INT UNSIGNED NOT NULL,  -- references users.id
    receiver_id  INT UNSIGNED NOT NULL,  -- references users.id
    body         TEXT         NOT NULL,
    is_read      TINYINT(1)   NOT NULL DEFAULT 0,
    sent_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_msg_sender   FOREIGN KEY (sender_id)   REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_msg_receiver FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_msg_sender   (sender_id),
    INDEX idx_msg_receiver (receiver_id),
    INDEX idx_msg_sent     (sent_at)
) ENGINE=InnoDB;

-- -------------------------------------------------------------
-- 10. OTP CODES  (registration & password reset)
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS otp_codes (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email      VARCHAR(191) NOT NULL,
    code       CHAR(6)      NOT NULL,
    type       ENUM('register','reset') NOT NULL,
    expires_at TIMESTAMP    NOT NULL,
    used       TINYINT(1)   NOT NULL DEFAULT 0,
    created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_otp_email (email),
    INDEX idx_otp_expires (expires_at)
) ENGINE=InnoDB;

-- =============================================================
-- SEED DATA  (demo accounts — passwords are bcrypt of "Password@123")
-- =============================================================

-- Demo counselor user
INSERT INTO users (email, password_hash, role, is_verified) VALUES
('reyes@kld.edu.ph',
 '$2y$12$9QBIBrGMDxHBIl3f/mrgA.UE5eGKxFxXLWIJCWW3jkMv7QoMB8mTm',
 'counselor', 1),
('cruz@kld.edu.ph',
 '$2y$12$9QBIBrGMDxHBIl3f/mrgA.UE5eGKxFxXLWIJCWW3jkMv7QoMB8mTm',
 'counselor', 1);

INSERT INTO counselors (user_id, first_name, last_name, designation, specialization, availability) VALUES
(1, 'Maria', 'Reyes', 'Senior Guidance Counselor', 'Personal/Family', 'Mon–Fri'),
(2, 'Juan',  'Cruz',  'Career Guidance Specialist', 'Career Guidance', 'Mon–Wed');

-- Demo student user
INSERT INTO users (email, password_hash, role, is_verified) VALUES
('delacruz@kld.edu.ph',
 '$2y$12$9QBIBrGMDxHBIl3f/mrgA.UE5eGKxFxXLWIJCWW3jkMv7QoMB8mTm',
 'student', 1);

INSERT INTO students (user_id, student_number, first_name, last_name, course, year_level) VALUES
(3, '2022-1234', 'Juan', 'Dela Cruz', 'BS Information System', '3rd Year');
