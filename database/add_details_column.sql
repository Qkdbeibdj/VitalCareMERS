-- =============================================================
--  MIGRATION: Add `details` JSON column to medical_records
--  Run in phpMyAdmin → maritime_mers → SQL tab → Go
-- =============================================================
USE `maritime_mers`;

ALTER TABLE `medical_records`
  ADD COLUMN IF NOT EXISTS `details` JSON NULL DEFAULT NULL
    COMMENT 'Structured test-specific fields (vitals, findings, etc.)'
  AFTER `remarks`;

SELECT 'details column added successfully.' AS message;
