<?php
// =============================================================
//  app/config/config.php  —  All application settings
// =============================================================

// ── Database ──────────────────────────────────────────────────
define('DB_HOST',    'localhost');
define('DB_USER',    'root');       // ← your MySQL username
define('DB_PASS',    '');           // ← your MySQL password (blank for XAMPP default)
define('DB_NAME',    'maritime_mers');
define('DB_CHARSET', 'utf8mb4');

// ── Application ───────────────────────────────────────────────
define('APP_NAME',    'Maritime MERS');
define('APP_VERSION', '1.0.0');

// ⚠️  SET THIS to match your project location in htdocs.
// If your folder is: C:/xampp/htdocs/mers
// Set APP_URL to:    http://localhost/mers/public
define('APP_URL', 'http://localhost/mers/public');

// ── Base URL (one level above /public) ───────────────────────
define('BASE_URL', rtrim(str_replace('/public', '', rtrim(APP_URL, '/')), '/'));

// ── Absolute server paths ─────────────────────────────────────
define('ROOT',         dirname(__DIR__, 2));   // e.g. C:/xampp/htdocs/mers
define('STORAGE_PATH', ROOT . '/storage');

define('CERT_UPLOAD_PATH',    STORAGE_PATH . '/uploads/certificates/');
define('RECEIPT_UPLOAD_PATH', STORAGE_PATH . '/uploads/receipts/');
define('ATT_UPLOAD_PATH',     STORAGE_PATH . '/uploads/attachments/');
define('EXPORT_PATH',         STORAGE_PATH . '/exports/');

// ── Web-accessible URLs ───────────────────────────────────────
// Files inside storage/ are served through a secure PHP proxy
// so unauthenticated users cannot guess and download files.
define('CERT_WEB_PATH',    APP_URL . '/serve_file.php?type=cert&file=');
define('RECEIPT_WEB_PATH', APP_URL . '/serve_file.php?type=receipt&file=');

// ── Session ───────────────────────────────────────────────────
define('SESSION_LIFETIME', 3600);   // 1 hour

// ── File uploads ─────────────────────────────────────────────
define('ALLOWED_CERT_EXTS',    ['pdf', 'jpg', 'jpeg', 'png']);
define('ALLOWED_RECEIPT_EXTS', ['pdf', 'jpg', 'jpeg', 'png']);
define('MAX_UPLOAD_BYTES',     5 * 1024 * 1024);   // 5 MB

// ── Business rules ────────────────────────────────────────────
define('REQUIRED_TESTS', [
    'General Check-up',
    'Blood Test',
    'Drug Test',
    'Hearing Test',
    'Chest X-ray',
]);

define('MARITIME_COURSES', [
    'BS Marine Transportation',
    'BS Marine Engineering',
    'BS Naval Architecture and Marine Engineering',
    'BS Maritime Administration',
]);
