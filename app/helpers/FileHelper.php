<?php
// =============================================================
//  app/helpers/FileHelper.php
//  File upload helpers for certificates and receipts
// =============================================================

/**
 * Save an uploaded payment receipt to storage/uploads/receipts/
 * Returns the filename (not full path), or false on failure.
 */
function saveReceiptUpload(array $file, int $studentId): string|false
{
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ALLOWED_CERT_EXTS, true)) return false;
    if ($file['size'] > MAX_UPLOAD_BYTES)          return false;
    if ($file['error'] !== UPLOAD_ERR_OK)          return false;

    $filename = 'receipt_' . $studentId . '_' . time() . '.' . $ext;
    $dest     = STORAGE_PATH . '/uploads/receipts/' . $filename;

    if (move_uploaded_file($file['tmp_name'], $dest)) {
        return $filename;
    }
    return false;
}

/**
 * Save an uploaded released certificate to storage/uploads/certificates/
 * Returns the filename, or false on failure.
 */
function saveCertificateUpload(array $file, int $studentId): string|false
{
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ALLOWED_CERT_EXTS, true)) return false;
    if ($file['size'] > MAX_UPLOAD_BYTES)          return false;
    if ($file['error'] !== UPLOAD_ERR_OK)          return false;

    $filename = 'cert_' . $studentId . '_' . time() . '.' . $ext;
    $dest     = CERT_UPLOAD_PATH . $filename;

    if (move_uploaded_file($file['tmp_name'], $dest)) {
        return $filename;
    }
    return false;
}

/**
 * Build the full web URL for a receipt file.
 */
function receiptUrl(string $filename): string
{
    return BASE_URL . '/storage/uploads/receipts/' . rawurlencode($filename);
}

/**
 * Build the full web URL for a certificate file.
 */
function certUrl(string $filename): string
{
    return CERT_WEB_PATH . rawurlencode($filename);
}

/**
 * Check if a file is an image (for inline preview vs download link).
 */
function isImageFile(string $filename): bool
{
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    return in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
}
