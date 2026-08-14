-- BDI-13 Doctor Dashboard — MySQL schema
CREATE DATABASE IF NOT EXISTS bdi13 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bdi13;

CREATE TABLE IF NOT EXISTS users (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(60)  NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name     VARCHAR(120) NOT NULL,
    email         VARCHAR(160) NOT NULL UNIQUE,
    role          ENUM('doctor', 'admin') NOT NULL DEFAULT 'doctor',
    reset_token   VARCHAR(64)  NULL,
    reset_expires DATETIME     NULL,
    created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS patients (
    id                    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    medical_record_number VARCHAR(20)  NOT NULL UNIQUE,
    first_name            VARCHAR(80)  NOT NULL,
    last_name             VARCHAR(80)  NOT NULL,
    date_of_birth         DATE         NOT NULL,
    gender                ENUM('male', 'female', 'other') NOT NULL,
    phone                 VARCHAR(30)  NULL,
    email                 VARCHAR(160) NULL,
    created_at            DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS assessments (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    patient_id  INT UNSIGNED NOT NULL,
    total_score TINYINT UNSIGNED NOT NULL DEFAULT 0,
    status      ENUM('in_progress', 'completed') NOT NULL DEFAULT 'completed',
    taken_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_assessments_patient FOREIGN KEY (patient_id) REFERENCES patients (id) ON DELETE CASCADE,
    INDEX idx_assessments_taken_at (taken_at),
    INDEX idx_assessments_score (total_score)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS answers (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    assessment_id   INT UNSIGNED NOT NULL,
    question_letter CHAR(1)      NOT NULL,
    question_text   VARCHAR(255) NOT NULL,
    answer_text     VARCHAR(255) NOT NULL,
    answer_score    TINYINT UNSIGNED NOT NULL,
    CONSTRAINT fk_answers_assessment FOREIGN KEY (assessment_id) REFERENCES assessments (id) ON DELETE CASCADE,
    UNIQUE KEY uq_answers_assessment_question (assessment_id, question_letter)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS doctor_notes (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    patient_id      INT UNSIGNED NOT NULL,
    doctor_id       INT UNSIGNED NOT NULL,
    clinical_notes  TEXT NULL,
    diagnosis       TEXT NULL,
    treatment_plan  TEXT NULL,
    medication      TEXT NULL,
    recommendations TEXT NULL,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_notes_patient FOREIGN KEY (patient_id) REFERENCES patients (id) ON DELETE CASCADE,
    CONSTRAINT fk_notes_doctor FOREIGN KEY (doctor_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS appointments (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    patient_id     INT UNSIGNED NOT NULL,
    doctor_id      INT UNSIGNED NOT NULL,
    scheduled_at   DATETIME NOT NULL,
    reason         VARCHAR(255) NULL,
    status         ENUM('scheduled', 'completed', 'cancelled') NOT NULL DEFAULT 'scheduled',
    created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_appointments_patient FOREIGN KEY (patient_id) REFERENCES patients (id) ON DELETE CASCADE,
    CONSTRAINT fk_appointments_doctor FOREIGN KEY (doctor_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB;
