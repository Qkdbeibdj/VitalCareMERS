-- =============================================================
--  Maritime Medical Electronic Record System (MERS)
--  Database: maritime_mers
-- =============================================================
--
--  HOW TO IMPORT (phpMyAdmin):
--  1. Go to http://localhost/phpmyadmin
--  2. Click the "maritime_mers" database on the left sidebar
--     (Create it first if it doesn't exist:
--      Left sidebar → New → Name: maritime_mers → Create)
--  3. Click the "Import" tab
--  4. Click "Choose File" → select this file
--  5. Click "Go"
--
--  ⚠️  IF YOU GET "Duplicate entry" ERROR:
--  This means the database already has old data.
--  This file already handles that automatically by
--  dropping and recreating all tables cleanly.
--
--  LOGIN CREDENTIALS AFTER IMPORT:
--  ─────────────────────────────────
--  Admin   : admin@maritime.edu  /  Admin@2024
--  Student : juan@maritime.edu   /  Student@2024
--  (All demo students use the same password: Student@2024)
-- =============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;   -- allow dropping tables with FK references

-- =============================================================
--  DROP ALL TABLES  (fixes "Duplicate entry" on re-import)
-- =============================================================
DROP TABLE IF EXISTS `audit_logs`;
DROP TABLE IF EXISTS `certificates`;
DROP TABLE IF EXISTS `medical_records`;
DROP TABLE IF EXISTS `students`;
DROP TABLE IF EXISTS `users`;

-- =============================================================
--  TABLE 1 OF 5: users
-- =============================================================
CREATE TABLE `users` (
  `id`         INT UNSIGNED            NOT NULL AUTO_INCREMENT,
  `student_id` VARCHAR(30)             NULL DEFAULT NULL
               COMMENT 'Mirrors students.student_code. NULL for admin.',
  `name`       VARCHAR(120)            NOT NULL,
  `email`      VARCHAR(150)            NOT NULL,
  `password`   VARCHAR(255)            NOT NULL
               COMMENT 'bcrypt hash — PHP PASSWORD_BCRYPT cost=12',
  `role`       ENUM('admin','student') NOT NULL DEFAULT 'student',
  `is_active`  TINYINT(1)              NOT NULL DEFAULT 1
               COMMENT '1 = active, 0 = deactivated',
  `created_at` DATETIME                NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME                NOT NULL DEFAULT CURRENT_TIMESTAMP
               ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email`      (`email`),
  KEY        `idx_users_role`      (`role`),
  KEY        `idx_users_studentid` (`student_id`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Login accounts for Admin and Student users';

-- =============================================================
--  TABLE 2 OF 5: students
-- =============================================================
CREATE TABLE `students` (
  `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `student_code` VARCHAR(30)  NOT NULL COMMENT 'e.g. 2024-00001',
  `user_id`      INT UNSIGNED NULL DEFAULT NULL
                 COMMENT 'FK → users.id (login account)',
  `last_name`    VARCHAR(80)  NOT NULL,
  `first_name`   VARCHAR(80)  NOT NULL,
  `middle_name`  VARCHAR(80)  NULL DEFAULT NULL,
  `gender`       ENUM('Male','Female','Other') NOT NULL,
  `birthdate`    DATE         NOT NULL,
  `address`      TEXT         NULL DEFAULT NULL,
  `contact_no`   VARCHAR(25)  NULL DEFAULT NULL,
  `course`       VARCHAR(120) NOT NULL,
  `year_level`   TINYINT      NOT NULL DEFAULT 1,
  `section`      VARCHAR(20)  NULL DEFAULT NULL,
  `email`        VARCHAR(150) NOT NULL,
  `photo`        VARCHAR(255) NULL DEFAULT NULL,
  `created_at`   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
                 ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_students_code`    (`student_code`),
  KEY        `idx_students_userid` (`user_id`),
  CONSTRAINT `fk_students_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Student personal and academic records';

-- =============================================================
--  TABLE 3 OF 5: medical_records
-- =============================================================
CREATE TABLE `medical_records` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `student_id` INT UNSIGNED NOT NULL COMMENT 'FK → students.id',
  `test_type`  ENUM(
                 'General Check-up',
                 'Blood Test',
                 'Drug Test',
                 'Hearing Test',
                 'Chest X-ray'
               ) NOT NULL,
  `result`     ENUM('Passed','Failed','Pending','Incomplete')
               NOT NULL DEFAULT 'Pending',
  `test_date`  DATE         NOT NULL,
  `remarks`    TEXT         NULL DEFAULT NULL,
  `details`    JSON         NULL DEFAULT NULL
                COMMENT 'Structured test-specific fields stored as JSON',
  `encoded_by` INT UNSIGNED NOT NULL COMMENT 'FK → users.id (admin)',
  `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
               ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_mr_student`  (`student_id`),
  KEY `idx_mr_testtype` (`test_type`),
  KEY `idx_mr_result`   (`result`),
  KEY `idx_mr_date`     (`test_date`),
  CONSTRAINT `fk_mr_student`
    FOREIGN KEY (`student_id`) REFERENCES `students` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_mr_encoder`
    FOREIGN KEY (`encoded_by`) REFERENCES `users` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Medical test results per student';

-- =============================================================
--  TABLE 4 OF 5: certificates
-- =============================================================
CREATE TABLE `certificates` (
  `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `student_id`    INT UNSIGNED NOT NULL COMMENT 'FK → students.id',
  `status`        ENUM('Pending','Approved','Released','Rejected')
                  NOT NULL DEFAULT 'Pending',
  `file_path`     VARCHAR(255) NULL DEFAULT NULL
                  COMMENT 'Filename of released certificate in storage/uploads/certificates/',
  `receipt_path`  VARCHAR(255) NULL DEFAULT NULL
                  COMMENT 'Filename of student payment receipt in storage/uploads/receipts/',
  `request_date`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `approval_date` DATETIME     NULL DEFAULT NULL,
  `approved_by`   INT UNSIGNED NULL DEFAULT NULL
                  COMMENT 'FK → users.id (admin who processed)',
  `remarks`       TEXT         NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_certs_student` (`student_id`),
  KEY `idx_certs_status`  (`status`),
  CONSTRAINT `fk_certs_student`
    FOREIGN KEY (`student_id`) REFERENCES `students` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_certs_approver`
    FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Certificate request and approval workflow';

-- =============================================================
--  TABLE 5 OF 5: audit_logs
-- =============================================================
CREATE TABLE `audit_logs` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`    INT UNSIGNED NOT NULL COMMENT 'FK → users.id',
  `action`     VARCHAR(255) NOT NULL,
  `table_name` VARCHAR(60)  NULL DEFAULT NULL,
  `record_id`  INT UNSIGNED NULL DEFAULT NULL,
  `old_value`  JSON         NULL DEFAULT NULL,
  `new_value`  JSON         NULL DEFAULT NULL,
  `ip_address` VARCHAR(45)  NULL DEFAULT NULL,
  `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_log_user`    (`user_id`),
  KEY `idx_log_action`  (`action`),
  KEY `idx_log_created` (`created_at`),
  CONSTRAINT `fk_log_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='System audit trail';

SET FOREIGN_KEY_CHECKS = 1;   -- re-enable FK checks

-- =============================================================
--  SEED DATA — USERS
--
--  Passwords (bcrypt, PHP $2y$12$, cost=12):
--    Admin@2024   → see hash below
--    Student@2024 → see hash below (same for all students)
-- =============================================================
INSERT INTO `users`
  (`id`, `student_id`, `name`, `email`, `password`, `role`, `is_active`)
VALUES

-- Admin account  (password: Admin@2024)
(1, NULL, 'System Administrator', 'admin@maritime.edu',
 '$2y$12$3M1kBakni36z.un345Tkyu0oRsRnjaT78dESeG4XZtEuPVZ4lIyOG',
 'admin', 1),

-- Student accounts  (password: Student@2024)
(2,  '2024-00001', 'Juan dela Cruz',   'juan@maritime.edu',
 '$2y$12$7mdDFjIl4jOOtsn7uACAC.3/3BVO6lLnL3S3NoFVdKFvFNqf5ULkS', 'student', 1),

(3,  '2024-00002', 'Maria Santos',     'maria@maritime.edu',
 '$2y$12$7mdDFjIl4jOOtsn7uACAC.3/3BVO6lLnL3S3NoFVdKFvFNqf5ULkS', 'student', 1),

(4,  '2024-00003', 'Pedro Reyes',      'pedro@maritime.edu',
 '$2y$12$7mdDFjIl4jOOtsn7uACAC.3/3BVO6lLnL3S3NoFVdKFvFNqf5ULkS', 'student', 1),

(5,  '2024-00004', 'Ana Lim',          'ana@maritime.edu',
 '$2y$12$7mdDFjIl4jOOtsn7uACAC.3/3BVO6lLnL3S3NoFVdKFvFNqf5ULkS', 'student', 1),

(6,  '2024-00005', 'Carlos Mendoza',   'carlos@maritime.edu',
 '$2y$12$7mdDFjIl4jOOtsn7uACAC.3/3BVO6lLnL3S3NoFVdKFvFNqf5ULkS', 'student', 1),

(7,  '2023-00001', 'Rose Villanueva',  'rose@maritime.edu',
 '$2y$12$7mdDFjIl4jOOtsn7uACAC.3/3BVO6lLnL3S3NoFVdKFvFNqf5ULkS', 'student', 1),

(8,  '2023-00002', 'Miguel Torres',    'miguel@maritime.edu',
 '$2y$12$7mdDFjIl4jOOtsn7uACAC.3/3BVO6lLnL3S3NoFVdKFvFNqf5ULkS', 'student', 1),

(9,  '2023-00003', 'Lea Garcia',       'lea@maritime.edu',
 '$2y$12$7mdDFjIl4jOOtsn7uACAC.3/3BVO6lLnL3S3NoFVdKFvFNqf5ULkS', 'student', 1),

(10, '2022-00001', 'Ramon Aquino',     'ramon@maritime.edu',
 '$2y$12$7mdDFjIl4jOOtsn7uACAC.3/3BVO6lLnL3S3NoFVdKFvFNqf5ULkS', 'student', 1),

(11, '2022-00002', 'Sofia Cruz',       'sofia@maritime.edu',
 '$2y$12$7mdDFjIl4jOOtsn7uACAC.3/3BVO6lLnL3S3NoFVdKFvFNqf5ULkS', 'student', 1);

-- =============================================================
--  SEED DATA — STUDENTS
-- =============================================================
INSERT INTO `students`
  (`id`, `student_code`, `user_id`,
   `last_name`, `first_name`, `middle_name`,
   `gender`, `birthdate`, `contact_no`,
   `course`, `year_level`, `section`,
   `email`, `address`)
VALUES

-- Year 1 students
(1,  '2024-00001', 2,
 'dela Cruz', 'Juan',   'Reyes',
 'Male',   '2002-05-14', '09171234561',
 'BS Marine Transportation', 1, 'A',
 'juan@maritime.edu',   '123 Rizal St., Manila'),

(2,  '2024-00002', 3,
 'Santos',   'Maria',  'Luna',
 'Female', '2003-08-20', '09171234562',
 'BS Marine Engineering', 1, 'B',
 'maria@maritime.edu',  '456 Mabini Ave., Quezon City'),

(3,  '2024-00003', 4,
 'Reyes',    'Pedro',  'Gomez',
 'Male',   '2002-11-03', '09171234563',
 'BS Marine Transportation', 1, 'A',
 'pedro@maritime.edu',  '789 Bonifacio Blvd., Cavite'),

(4,  '2024-00004', 5,
 'Lim',      'Ana',    'Tan',
 'Female', '2003-03-17', '09171234564',
 'BS Naval Architecture and Marine Engineering', 1, 'C',
 'ana@maritime.edu',    '321 Aguinaldo Rd., Batangas'),

(5,  '2024-00005', 6,
 'Mendoza',  'Carlos', 'Bautista',
 'Male',   '2002-07-22', '09171234565',
 'BS Maritime Administration', 1, 'B',
 'carlos@maritime.edu', '654 Del Pilar St., Laguna'),

-- Year 2 students
(6,  '2023-00001', 7,
 'Villanueva','Rose',  'Flores',
 'Female', '2001-04-10', '09171234566',
 'BS Marine Transportation', 2, 'A',
 'rose@maritime.edu',   '11 Katipunan Ave., Makati'),

(7,  '2023-00002', 8,
 'Torres',   'Miguel', 'Herrera',
 'Male',   '2001-09-25', '09171234567',
 'BS Marine Engineering', 2, 'A',
 'miguel@maritime.edu', '22 Shaw Blvd., Mandaluyong'),

(8,  '2023-00003', 9,
 'Garcia',   'Lea',    'Navarro',
 'Female', '2002-01-08', '09171234568',
 'BS Marine Transportation', 2, 'B',
 'lea@maritime.edu',    '33 EDSA, Pasay'),

-- Year 3 students
(9,  '2022-00001', 10,
 'Aquino',   'Ramon',  'Cruz',
 'Male',   '2000-06-30', '09171234569',
 'BS Marine Engineering', 3, 'A',
 'ramon@maritime.edu',  '44 Ortigas Ave., Pasig'),

(10, '2022-00002', 11,
 'Cruz',     'Sofia',  'dela Rosa',
 'Female', '2000-12-15', '09171234570',
 'BS Marine Transportation', 3, 'A',
 'sofia@maritime.edu',  '55 Commonwealth Ave., Quezon City');

-- =============================================================
--  SEED DATA — MEDICAL RECORDS
--
--  Test result summary per student:
--  ─────────────────────────────────────────────────────────────
--  ID  Name              GC      BT      DT      HT      XR
--  ─────────────────────────────────────────────────────────────
--   1  Juan dela Cruz    PASS    PASS    PASS    PASS    PASS  ← ELIGIBLE
--   2  Maria Santos      PASS    PASS    PASS    PEND    PEND
--   3  Pedro Reyes       PASS    PASS    FAIL    PASS    PASS
--   4  Ana Lim           PASS    INCOMP  PASS    —       —
--   5  Carlos Mendoza    PASS    PEND    PEND    PEND    PEND
--   6  Rose Villanueva   PASS    PASS    PASS    PASS    PASS  ← ELIGIBLE
--   7  Miguel Torres     PASS    PEND    PASS    PASS    PEND
--   8  Lea Garcia        FAIL→PASS PASS  PASS    PEND    PEND  ← re-test done
--   9  Ramon Aquino      PASS    PASS    PASS    PASS    PASS  ← ELIGIBLE
--  10  Sofia Cruz        PASS    PASS    PEND    PEND    PEND
-- =============================================================
INSERT INTO `medical_records`
  (`student_id`, `test_type`, `result`, `test_date`, `remarks`, `encoded_by`)
VALUES

-- ── Student 1: Juan dela Cruz — ALL 5 PASSED ──────────────────────────────
(1, 'General Check-up', 'Passed',  '2024-09-02', 'No abnormalities. BP: 120/80. Fit for sea duty.',        1),
(1, 'Blood Test',       'Passed',  '2024-09-03', 'All CBC values within normal range. Hgb: 15.2 g/dL.',   1),
(1, 'Drug Test',        'Passed',  '2024-09-04', 'Negative for all regulated substances.',                  1),
(1, 'Hearing Test',     'Passed',  '2024-09-05', 'Bilateral hearing within acceptable maritime standard.',  1),
(1, 'Chest X-ray',      'Passed',  '2024-09-06', 'No pulmonary findings. Heart size normal.',               1),

-- ── Student 2: Maria Santos — 3 Passed, 2 Pending ────────────────────────
(2, 'General Check-up', 'Passed',  '2024-09-02', 'Normal. Height: 160cm, Weight: 55kg.',                   1),
(2, 'Blood Test',       'Passed',  '2024-09-03', 'Normal. Hemoglobin: 13.5 g/dL.',                         1),
(2, 'Drug Test',        'Passed',  '2024-09-04', 'Negative.',                                               1),
(2, 'Hearing Test',     'Pending', '2024-09-05', 'Awaiting ENT specialist review.',                         1),
(2, 'Chest X-ray',      'Pending', '2024-09-06', 'Scheduled for re-reading by radiologist.',               1),

-- ── Student 3: Pedro Reyes — 4 Passed, 1 Failed ──────────────────────────
(3, 'General Check-up', 'Passed',  '2024-09-09', 'Good overall health.',                                   1),
(3, 'Blood Test',       'Passed',  '2024-09-10', 'Within normal range.',                                   1),
(3, 'Drug Test',        'Failed',  '2024-09-11', 'Positive for metabolites. Re-test required in 30 days.', 1),
(3, 'Hearing Test',     'Passed',  '2024-09-12', 'Hearing acuity: excellent.',                             1),
(3, 'Chest X-ray',      'Passed',  '2024-09-13', 'Clear. No opacity observed.',                            1),

-- ── Student 4: Ana Lim — 2 Passed, 1 Incomplete, 2 not taken ─────────────
(4, 'General Check-up', 'Passed',     '2024-09-16', 'Normal findings.',                                    1),
(4, 'Blood Test',       'Incomplete', '2024-09-17', 'Sample inadequate — needs re-collection.',            1),
(4, 'Drug Test',        'Passed',     '2024-09-16', 'Negative for all substances.',                        1),

-- ── Student 5: Carlos Mendoza — 1 Passed, 4 Pending ─────────────────────
(5, 'General Check-up', 'Passed',  '2024-09-23', 'Fit for maritime training.',                             1),
(5, 'Blood Test',       'Pending', '2024-09-23', 'Sample sent to accredited laboratory.',                  1),
(5, 'Drug Test',        'Pending', '2024-09-23', 'Awaiting result.',                                       1),
(5, 'Hearing Test',     'Pending', '2024-09-23', 'Appointment set next week.',                             1),
(5, 'Chest X-ray',      'Pending', '2024-09-23', 'Appointment set next week.',                             1),

-- ── Student 6: Rose Villanueva — ALL 5 PASSED ────────────────────────────
(6, 'General Check-up', 'Passed',  '2024-08-05', 'No findings. Vital signs stable.',                      1),
(6, 'Blood Test',       'Passed',  '2024-08-06', 'All blood values normal.',                               1),
(6, 'Drug Test',        'Passed',  '2024-08-07', 'Negative.',                                              1),
(6, 'Hearing Test',     'Passed',  '2024-08-08', 'Bilateral hearing intact.',                              1),
(6, 'Chest X-ray',      'Passed',  '2024-08-09', 'Lungs clear. Heart size normal.',                        1),

-- ── Student 7: Miguel Torres — 3 Passed, 2 Pending ───────────────────────
(7, 'General Check-up', 'Passed',  '2024-08-12', 'Normal findings.',                                      1),
(7, 'Blood Test',       'Pending', '2024-08-12', 'Sample processing at lab.',                              1),
(7, 'Drug Test',        'Passed',  '2024-08-13', 'Negative.',                                              1),
(7, 'Hearing Test',     'Passed',  '2024-08-13', 'Normal hearing bilaterally.',                            1),
(7, 'Chest X-ray',      'Pending', '2024-08-14', 'Appointment rescheduled by student.',                   1),

-- ── Student 8: Lea Garcia — Failed then re-tested to Passed ──────────────
(8, 'General Check-up', 'Failed',  '2024-08-19', 'Elevated BP: 145/95. Referred for treatment.',          1),
(8, 'Blood Test',       'Passed',  '2024-08-19', 'Normal CBC.',                                            1),
(8, 'Drug Test',        'Passed',  '2024-08-20', 'Negative.',                                              1),
(8, 'Hearing Test',     'Pending', '2024-08-20', 'ENT referral issued.',                                   1),
(8, 'Chest X-ray',      'Pending', '2024-08-21', 'Scheduled next week.',                                   1),
(8, 'General Check-up', 'Passed',  '2024-08-28', 'Re-check: BP now 122/82. Cleared for duty.',            1),

-- ── Student 9: Ramon Aquino — ALL 5 PASSED ───────────────────────────────
(9, 'General Check-up', 'Passed',  '2024-07-01', 'Excellent health status. Fit for sea.',                 1),
(9, 'Blood Test',       'Passed',  '2024-07-02', 'All indices within normal limits.',                     1),
(9, 'Drug Test',        'Passed',  '2024-07-03', 'Negative.',                                             1),
(9, 'Hearing Test',     'Passed',  '2024-07-04', 'No hearing deficit detected.',                          1),
(9, 'Chest X-ray',      'Passed',  '2024-07-05', 'Clear bilateral lung fields. No lesions.',              1),

-- ── Student 10: Sofia Cruz — 2 Passed, 3 Pending ─────────────────────────
(10,'General Check-up', 'Passed',  '2024-07-08', 'Normal. Fit for maritime training.',                    1),
(10,'Blood Test',       'Passed',  '2024-07-08', 'CBC within normal limits.',                             1),
(10,'Drug Test',        'Pending', '2024-07-09', 'Awaiting result from accredited laboratory.',           1),
(10,'Hearing Test',     'Pending', '2024-07-09', 'Scheduled for next available slot.',                    1),
(10,'Chest X-ray',      'Pending', '2024-07-10', 'Appointment set.',                                      1);

-- =============================================================
--  SEED DATA — CERTIFICATES
--
--  Only eligible students (1, 6, 9) have requests.
--  Demonstrates all 3 active statuses.
-- =============================================================
INSERT INTO `certificates`
  (`id`, `student_id`, `status`, `file_path`,
   `request_date`, `approval_date`, `approved_by`, `remarks`)
VALUES

-- Juan dela Cruz → Approved (file not yet uploaded)
(1, 1, 'Approved', NULL,
 '2024-09-10 09:00:00', '2024-09-11 14:30:00', 1,
 'Certificate approved. Being prepared by the clinic office.'),

-- Rose Villanueva → Released (file uploaded)
(2, 6, 'Released', 'cert_6_sample.pdf',
 '2024-08-15 10:00:00', '2024-08-16 11:00:00', 1,
 'Certificate released. Valid for 1 year from date of issue.'),

-- Ramon Aquino → Pending (just submitted)
(3, 9, 'Pending', NULL,
 '2024-07-10 08:45:00', NULL, NULL, NULL);

-- =============================================================
--  SEED DATA — AUDIT LOGS
-- =============================================================
INSERT INTO `audit_logs`
  (`user_id`, `action`, `table_name`, `record_id`, `ip_address`, `created_at`)
VALUES
(1, 'LOGIN',               'users',           1,  '127.0.0.1', '2024-09-01 08:00:00'),
(1, 'ADD_STUDENT',         'students',        1,  '127.0.0.1', '2024-09-01 08:05:00'),
(1, 'ADD_STUDENT',         'students',        2,  '127.0.0.1', '2024-09-01 08:10:00'),
(1, 'ADD_STUDENT',         'students',        3,  '127.0.0.1', '2024-09-01 08:15:00'),
(1, 'ADD_STUDENT',         'students',        4,  '127.0.0.1', '2024-09-01 08:20:00'),
(1, 'ADD_STUDENT',         'students',        5,  '127.0.0.1', '2024-09-01 08:25:00'),
(1, 'ADD_MEDICAL_RECORD',  'medical_records', 1,  '127.0.0.1', '2024-09-02 09:00:00'),
(1, 'ADD_MEDICAL_RECORD',  'medical_records', 2,  '127.0.0.1', '2024-09-02 09:05:00'),
(1, 'ADD_MEDICAL_RECORD',  'medical_records', 3,  '127.0.0.1', '2024-09-02 09:10:00'),
(1, 'ADD_MEDICAL_RECORD',  'medical_records', 4,  '127.0.0.1', '2024-09-03 09:00:00'),
(1, 'ADD_MEDICAL_RECORD',  'medical_records', 5,  '127.0.0.1', '2024-09-04 09:00:00'),
(1, 'EDIT_MEDICAL_RECORD', 'medical_records', 36, '127.0.0.1', '2024-08-28 10:00:00'),
(2, 'LOGIN',               'users',           2,  '127.0.0.1', '2024-09-10 09:00:00'),
(2, 'REQUEST_CERTIFICATE', 'certificates',    1,  '127.0.0.1', '2024-09-10 09:01:00'),
(1, 'UPDATE_CERT_STATUS',  'certificates',    1,  '127.0.0.1', '2024-09-11 14:30:00'),
(7, 'LOGIN',               'users',           7,  '127.0.0.1', '2024-08-15 10:00:00'),
(7, 'REQUEST_CERTIFICATE', 'certificates',    2,  '127.0.0.1', '2024-08-15 10:01:00'),
(1, 'UPDATE_CERT_STATUS',  'certificates',    2,  '127.0.0.1', '2024-08-16 11:00:00'),
(1, 'UPLOAD_CERTIFICATE',  'certificates',    2,  '127.0.0.1', '2024-08-16 11:05:00'),
(10,'LOGIN',               'users',           10, '127.0.0.1', '2024-07-10 08:44:00'),
(10,'REQUEST_CERTIFICATE', 'certificates',    3,  '127.0.0.1', '2024-07-10 08:45:00'),
(1, 'LOGOUT',              'users',           1,  '127.0.0.1', '2024-09-11 17:00:00');

-- =============================================================
--  DONE!
--
--  Tables created  : 5
--  Users inserted  : 11 (1 admin + 10 students)
--  Students        : 10 (Year 1: 5, Year 2: 3, Year 3: 2)
--  Medical records : 46
--  Certificates    :  3 (Approved / Released / Pending)
--  Audit logs      : 22
--
--  Eligible students (all 5 tests = Passed):
--    Juan dela Cruz   (2024-00001) → Certificate: Approved
--    Rose Villanueva  (2023-00001) → Certificate: Released
--    Ramon Aquino     (2022-00001) → Certificate: Pending
-- =============================================================

-- =============================================================
