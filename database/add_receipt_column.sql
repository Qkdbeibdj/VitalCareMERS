-- =============================================================
--  MIGRATION: Add receipt_path column to certificates table
--  Run this in phpMyAdmin if you already imported the schema.
--
--  HOW TO RUN:
--  1. Open phpMyAdmin
--  2. Click on "maritime_mers" database
--  3. Click the "SQL" tab
--  4. Paste this entire script and click "Go"
-- =============================================================

USE `maritime_mers`;

-- Add receipt_path column (safe - won't fail if already exists)
ALTER TABLE `certificates`
  ADD COLUMN IF NOT EXISTS `receipt_path` VARCHAR(255) NULL DEFAULT NULL
    COMMENT 'Filename of student payment receipt in storage/uploads/receipts/'
  AFTER `file_path`;

-- Create receipts storage folder path record (informational only)
SELECT 'receipt_path column added successfully. 
Also create this folder on your server: mers/storage/uploads/receipts/' AS message;

-- =============================================================
--  MIGRATION: Add details column to medical_records table
--  Stores JSON-encoded test-specific fields
--  (vitals, findings, blood type, etc.)
-- =============================================================
ALTER TABLE `medical_records`
  ADD COLUMN IF NOT EXISTS `details` JSON NULL DEFAULT NULL
    COMMENT 'Test-specific fields stored as JSON (vitals, findings, etc.)'
  AFTER `remarks`;

-- =============================================================
--  MIGRATION: Add details column to medical_records table
--  (stores per-test structured data as JSON)
-- =============================================================
ALTER TABLE `medical_records`
  ADD COLUMN IF NOT EXISTS `details` JSON NULL DEFAULT NULL
    COMMENT 'Structured test-specific fields stored as JSON'
  AFTER `remarks`;
