<?php
// =============================================================
//  public/serve_file.php
//  Serves uploaded files (receipts / certificates) securely.
//  Only logged-in users can access their own files.
// =============================================================
require_once dirname(__DIR__) . '/app/core/Bootstrap.php';
Auth::requireLogin();

$type     = $_GET['type'] ?? '';
$filename = basename($_GET['file'] ?? '');   // basename strips directory traversal

if (!$filename || !$type) {
    http_response_code(400); die('Bad request.');
}

// Map type to folder
$dir = match($type) {
    'receipt' => RECEIPT_UPLOAD_PATH,
    'cert'    => CERT_UPLOAD_PATH,
    default   => null,
};

if (!$dir) { http_response_code(400); die('Unknown type.'); }

$path = $dir . $filename;

if (!file_exists($path)) {
    http_response_code(404); die('File not found.');
}

// Students can only view files linked to their own records
// Admins can view all files
if (!Auth::isAdmin()) {
    $student = StudentModel::findByUserId(Auth::id());
    $sid     = $student['id'] ?? 0;
    // Filename always starts with receipt_{sid}_ or cert_{sid}_
    $prefix  = $type === 'receipt' ? "receipt_{$sid}_" : "cert_{$sid}_";
    if (!str_starts_with($filename, $prefix)) {
        http_response_code(403); die('Access denied.');
    }
}

// Detect MIME type
$ext  = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
$mime = match($ext) {
    'pdf'  => 'application/pdf',
    'jpg',
    'jpeg' => 'image/jpeg',
    'png'  => 'image/png',
    default => 'application/octet-stream',
};

header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($path));
header('Cache-Control: private, max-age=3600');
readfile($path);
exit;
