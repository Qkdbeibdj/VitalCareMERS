<?php
// =============================================================
//  public/upload_receipt_ajax.php
//  Receives camera capture (base64) or file upload via AJAX.
//  Returns JSON: { success: true, filename: "..." }
//           or  { success: false, error: "..." }
// =============================================================
require_once dirname(__DIR__) . '/app/core/Bootstrap.php';
Auth::requireStudent();

header('Content-Type: application/json');

$student = StudentModel::findByUserId(Auth::id());
$sid     = $student['id'];

// Ensure folder exists
if (!is_dir(RECEIPT_UPLOAD_PATH)) {
    mkdir(RECEIPT_UPLOAD_PATH, 0775, true);
}

$filename = null;

// ── Option A: camera base64 (sent as JSON body) ───────────────
$raw = file_get_contents('php://input');
if ($raw) {
    $json = json_decode($raw, true);
    $dataUrl = $json['camera_data'] ?? '';
    if ($dataUrl && strpos($dataUrl, 'base64,') !== false) {
        $base64Part = substr($dataUrl, strpos($dataUrl, 'base64,') + 7);
        $imgData    = base64_decode($base64Part);
        if ($imgData && strlen($imgData) > 500) {
            $filename = 'receipt_' . $sid . '_' . time() . '_cam.jpg';
            $dest     = RECEIPT_UPLOAD_PATH . $filename;
            if (file_put_contents($dest, $imgData) !== false) {
                echo json_encode(['success' => true, 'filename' => $filename]);
                exit;
            }
        }
        echo json_encode(['success' => false, 'error' => 'Failed to save camera image.']);
        exit;
    }
}

// ── Option B: regular file upload ────────────────────────────
$file = $_FILES['receipt'] ?? null;
if ($file && isset($file['error']) && $file['error'] === UPLOAD_ERR_OK) {
    $filename = saveReceiptUpload($file, $sid);
    if ($filename) {
        echo json_encode(['success' => true, 'filename' => $filename]);
        exit;
    }
    echo json_encode(['success' => false,
        'error' => 'Upload failed. Check file type (JPG/PNG/PDF) and size (max 5MB).']);
    exit;
}

// ── Upload error codes ────────────────────────────────────────
$errMsg = match($file['error'] ?? -1) {
    UPLOAD_ERR_INI_SIZE,
    UPLOAD_ERR_FORM_SIZE => 'File too large. Max allowed is 5 MB.',
    UPLOAD_ERR_NO_FILE   => 'No file received.',
    default              => 'Upload error code: ' . ($file['error'] ?? 'none'),
};
echo json_encode(['success' => false, 'error' => $errMsg]);
