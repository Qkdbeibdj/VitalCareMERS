<?php
// =============================================================
//  app/models/CertificateModel.php
//  CRUD for the `certificates` table
// =============================================================

class CertificateModel
{
    // ── All requests with student info ────────────────────────
    public static function allWithStudent(): array
    {
        return db()->query(
            'SELECT c.*,
                    CONCAT(s.last_name,", ",s.first_name) AS student_name,
                    s.student_code, s.course, s.year_level,
                    s.email AS student_email
               FROM certificates c
               JOIN students s ON s.id = c.student_id
              ORDER BY c.request_date DESC'
        )->fetchAll();
    }

    // ── All requests for one student ──────────────────────────
    public static function byStudent(int $studentId): array
    {
        $s = db()->prepare(
            'SELECT c.*, u.name AS processed_by_name
               FROM certificates c
               LEFT JOIN users u ON u.id = c.approved_by
              WHERE c.student_id = ?
              ORDER BY c.request_date DESC'
        );
        $s->execute([$studentId]);
        return $s->fetchAll();
    }

    // ── Latest request for one student ────────────────────────
    public static function latestByStudent(int $studentId): array|false
    {
        $s = db()->prepare(
            'SELECT * FROM certificates
              WHERE student_id = ?
              ORDER BY request_date DESC LIMIT 1'
        );
        $s->execute([$studentId]);
        return $s->fetch();
    }

    // ── Single record ─────────────────────────────────────────
    public static function findById(int $id): array|false
    {
        $s = db()->prepare(
            'SELECT c.*,
                    CONCAT(s.last_name,", ",s.first_name) AS student_name,
                    s.student_code, s.course, s.year_level,
                    s.contact_no, s.email AS student_email
               FROM certificates c
               JOIN students s ON s.id = c.student_id
              WHERE c.id = ? LIMIT 1'
        );
        $s->execute([$id]);
        return $s->fetch();
    }

    // ── Student submits request with receipt ──────────────────
    public static function createRequest(int $studentId, string $receiptFilename): int
    {
        db()->prepare(
            'INSERT INTO certificates (student_id, status, receipt_path, request_date)
             VALUES (?, "Pending", ?, NOW())'
        )->execute([$studentId, $receiptFilename]);
        return (int) db()->lastInsertId();
    }

    // ── Student re-uploads receipt on existing request ────────
    public static function updateReceipt(int $id, string $receiptFilename): void
    {
        db()->prepare(
            'UPDATE certificates SET receipt_path = ? WHERE id = ?'
        )->execute([$receiptFilename, $id]);
    }

    // ── Admin updates status ──────────────────────────────────
    public static function updateStatus(int $id, string $status, string $remarks, int $adminId): void
    {
        $approvalDate = in_array($status, ['Approved', 'Released']) ? date('Y-m-d H:i:s') : null;
        db()->prepare(
            'UPDATE certificates
                SET status=?, remarks=?, approved_by=?, approval_date=?
              WHERE id = ?'
        )->execute([$status, $remarks, $adminId, $approvalDate, $id]);
    }

    // ── Admin attaches released certificate file ──────────────
    public static function attachFile(int $id, string $filePath): void
    {
        db()->prepare(
            'UPDATE certificates SET file_path = ?, status = "Released" WHERE id = ?'
        )->execute([$filePath, $id]);
    }

    // ── Count by status ───────────────────────────────────────
    public static function countsByStatus(): array
    {
        $rows = db()->query(
            'SELECT status, COUNT(*) AS n FROM certificates GROUP BY status'
        )->fetchAll();
        $out = ['Pending' => 0, 'Approved' => 0, 'Released' => 0, 'Rejected' => 0];
        foreach ($rows as $r) {
            if (isset($out[$r['status']])) $out[$r['status']] = (int) $r['n'];
        }
        return $out;
    }

    // ── Check for active (non-rejected) request ───────────────
    public static function hasActiveRequest(int $studentId): bool
    {
        $s = db()->prepare(
            'SELECT id FROM certificates
              WHERE student_id = ? AND status IN ("Pending","Approved") LIMIT 1'
        );
        $s->execute([$studentId]);
        return (bool) $s->fetch();
    }
}
