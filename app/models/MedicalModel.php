<?php
// =============================================================
//  app/models/MedicalModel.php
//  CRUD for the `medical_records` table
// =============================================================

class MedicalModel
{
    // ── Check if `details` column exists (cached per request) ─
    private static ?bool $hasDetails = null;

    private static function detailsExists(): bool
    {
        if (self::$hasDetails !== null) return self::$hasDetails;
        try {
            db()->query('SELECT details FROM medical_records LIMIT 1');
            self::$hasDetails = true;
        } catch (Throwable) {
            self::$hasDetails = false;
        }
        return self::$hasDetails;
    }

    // ── All records, ordered alphabetically by student ────────
    public static function allWithStudent(int $studentId = 0, string $course = ''): array
    {
        $detCol = self::detailsExists() ? ', mr.details' : '';
        $where  = [];
        $params = [];

        if ($studentId) {
            $where[]  = 'mr.student_id = ?';
            $params[] = $studentId;
        }
        if ($course) {
            $where[]  = 'st.course LIKE ?';
            $params[] = "%$course%";
        }

        $sql = "SELECT mr.id, mr.student_id, mr.test_type, mr.result,
                       mr.test_date, mr.remarks, mr.encoded_by,
                       mr.created_at, mr.updated_at
                       {$detCol},
                       CONCAT(st.last_name, ', ', st.first_name) AS student_name,
                       st.student_code, st.course
                  FROM medical_records mr
                  JOIN students st ON st.id = mr.student_id"
             . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
             . ' ORDER BY st.last_name ASC, st.first_name ASC, mr.test_date DESC
                 LIMIT 500';

        $s = db()->prepare($sql);
        $s->execute($params);
        return $s->fetchAll();
    }

    // ── Latest result per test-type for one student ───────────
    public static function latestStatusByStudent(int $studentId): array
    {
        $detCol = self::detailsExists() ? ', details' : '';
        $s = db()->prepare(
            "SELECT test_type, result, test_date, remarks {$detCol}
               FROM medical_records
              WHERE student_id = ?
              ORDER BY test_date DESC"
        );
        $s->execute([$studentId]);

        $map = array_fill_keys(REQUIRED_TESTS, null);
        foreach ($s->fetchAll() as $row) {
            if (array_key_exists($row['test_type'], $map) && $map[$row['test_type']] === null) {
                $map[$row['test_type']] = $row;
            }
        }
        return $map;
    }

    // ── Full history for one student ──────────────────────────
    public static function historyByStudent(int $studentId): array
    {
        $detCol = self::detailsExists() ? ', details' : '';
        $s = db()->prepare(
            "SELECT id, test_type, result, test_date, remarks {$detCol}
               FROM medical_records
              WHERE student_id = ?
              ORDER BY test_date DESC"
        );
        $s->execute([$studentId]);
        return $s->fetchAll();
    }

    // ── Find single record ────────────────────────────────────
    public static function findById(int $id): array|false
    {
        $detCol = self::detailsExists() ? ', details' : '';
        $s = db()->prepare(
            "SELECT id, student_id, test_type, result, test_date,
                    remarks, encoded_by, created_at {$detCol}
               FROM medical_records
              WHERE id = ? LIMIT 1"
        );
        $s->execute([$id]);
        return $s->fetch();
    }

    // ── Create ────────────────────────────────────────────────
    public static function create(array $d, int $encodedBy): int
    {
        if (self::detailsExists()) {
            db()->prepare(
                'INSERT INTO medical_records
                   (student_id, test_type, result, test_date, remarks, details, encoded_by)
                 VALUES (?,?,?,?,?,?,?)'
            )->execute([
                $d['student_id'], $d['test_type'],
                $d['result'],     $d['test_date'],
                $d['remarks']  ?: null,
                !empty($d['details']) ? json_encode($d['details']) : null,
                $encodedBy,
            ]);
        } else {
            // Fallback — no details column yet
            db()->prepare(
                'INSERT INTO medical_records
                   (student_id, test_type, result, test_date, remarks, encoded_by)
                 VALUES (?,?,?,?,?,?)'
            )->execute([
                $d['student_id'], $d['test_type'],
                $d['result'],     $d['test_date'],
                $d['remarks']  ?: null,
                $encodedBy,
            ]);
        }
        return (int) db()->lastInsertId();
    }

    // ── Update ────────────────────────────────────────────────
    public static function update(int $id, array $d, int $encodedBy): void
    {
        if (self::detailsExists()) {
            db()->prepare(
                'UPDATE medical_records
                    SET test_type=?, result=?, test_date=?, remarks=?,
                        details=?, encoded_by=?
                  WHERE id = ?'
            )->execute([
                $d['test_type'], $d['result'],
                $d['test_date'], $d['remarks'] ?: null,
                !empty($d['details']) ? json_encode($d['details']) : null,
                $encodedBy, $id,
            ]);
        } else {
            db()->prepare(
                'UPDATE medical_records
                    SET test_type=?, result=?, test_date=?, remarks=?,
                        encoded_by=?
                  WHERE id = ?'
            )->execute([
                $d['test_type'], $d['result'],
                $d['test_date'], $d['remarks'] ?: null,
                $encodedBy, $id,
            ]);
        }
    }

    // ── Delete ────────────────────────────────────────────────
    public static function delete(int $id): void
    {
        db()->prepare('DELETE FROM medical_records WHERE id = ?')->execute([$id]);
    }

    // ── Per-test pass/fail stats ──────────────────────────────
    public static function testStats(): array
    {
        return db()->query(
            'SELECT test_type,
                    SUM(result = "Passed") AS passed,
                    SUM(result = "Failed") AS failed,
                    COUNT(*)               AS total
               FROM medical_records
              GROUP BY test_type'
        )->fetchAll();
    }

    // ── Course list for filter dropdown ──────────────────────
    public static function courseList(): array
    {
        return db()->query(
            'SELECT DISTINCT course FROM students ORDER BY course ASC'
        )->fetchAll(PDO::FETCH_COLUMN);
    }
}
