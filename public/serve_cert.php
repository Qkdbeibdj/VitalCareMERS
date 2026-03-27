<?php
// =============================================================
//  public/serve_cert.php
//  Serves uploaded certificate files securely.
//  Storage is outside public/ so files can't be accessed
//  directly — this script acts as a controlled proxy.
// =============================================================
require_once dirname(__DIR__) . '/app/core/Bootstrap.php';
Auth::requireLogin();   // must be logged in to download

$filename = basename($_GET['file'] ?? '');

if (!$filename) {
    http_response_code(400); die('No file specified.');
}

$path = CERT_UPLOAD_PATH . $filename;

if (!file_exists($path)) {
    http_response_code(404); die('File not found.');
}

// Only allow safe extensions
$ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
if (!in_array($ext, ['pdf','jpg','jpeg','png'], true)) {
    http_response_code(403); die('File type not allowed.');
}

$mimeTypes = [
    'pdf'  => 'application/pdf',
    'jpg'  => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png'  => 'image/png',
];

header('Content-Type: ' . $mimeTypes[$ext]);
header('Content-Disposition: inline; filename="' . $filename . '"');
header('Content-Length: ' . filesize($path));
header('Cache-Control: private, max-age=3600');
readfile($path);
exit;
