<?php
// =============================================================
//  app/models/StudentModel.php
//  CRUD for the `students` table
// =============================================================

class StudentModel
{
    // ── Read ──────────────────────────────────────────────────
    public static function all(): array
    {
        return db()->query(
            'SELECT s.*,
                    (SELECT COUNT(*) FROM medical_records m
                      WHERE m.student_id = s.id AND m.result = "Passed") AS passed_count
               FROM students s
              ORDER BY s.last_name, s.first_name'
        )->fetchAll();
    }

    public static function findById(int $id): array|false
    {
        $s = db()->prepare('SELECT * FROM students WHERE id = ? LIMIT 1');
        $s->execute([$id]);
        return $s->fetch();
    }

    public static function findByUserId(int $userId): array|false
    {
        $s = db()->prepare('SELECT * FROM students WHERE user_id = ? LIMIT 1');
        $s->execute([$userId]);
        return $s->fetch();
    }

    public static function dropdownList(): array
    {
        return db()->query(
            'SELECT id, student_code, CONCAT(last_name,", ",first_name) AS full_name
               FROM students ORDER BY last_name ASC, first_name ASC'
        )->fetchAll();
    }

    public static function totalCount(): int
    {
        return (int) db()->query('SELECT COUNT(*) FROM students')->fetchColumn();
    }

    // ── Create ────────────────────────────────────────────────
    public static function create(array $d, int $userId): int
    {
        db()->prepare(
            'INSERT INTO students
               (student_code, user_id, last_name, first_name, middle_name,
                gender, birthdate, course, year_level, section, contact_no, address, email)
             VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)'
        )->execute([
            $d['student_code'], $userId,
            $d['last_name'],    $d['first_name'],  $d['middle_name'] ?: null,
            $d['gender'],       $d['birthdate'],
            $d['course'],       $d['year_level'],
            $d['section'] ?: null, $d['contact_no'] ?: null,
            $d['address']  ?: null, $d['email'],
        ]);
        return (int) db()->lastInsertId();
    }

    // ── Update ────────────────────────────────────────────────
    public static function update(int $id, array $d): void
    {
        db()->prepare(
            'UPDATE students
                SET student_code=?, last_name=?, first_name=?, middle_name=?,
                    gender=?, birthdate=?, course=?, year_level=?,
                    section=?, contact_no=?, address=?, email=?
              WHERE id = ?'
        )->execute([
            $d['student_code'], $d['last_name'],  $d['first_name'],
            $d['middle_name'] ?: null, $d['gender'], $d['birthdate'],
            $d['course'],       $d['year_level'],
            $d['section'] ?: null, $d['contact_no'] ?: null,
            $d['address']  ?: null, $d['email'],  $id,
        ]);
    }

    // ── Delete ────────────────────────────────────────────────
    public static function delete(int $id): void
    {
        db()->prepare('DELETE FROM students WHERE id = ?')->execute([$id]);
    }

    // ── Eligibility ───────────────────────────────────────────
    public static function isEligible(int $studentId): bool
    {
        $s = db()->prepare(
            'SELECT test_type FROM medical_records
              WHERE student_id = ? AND result = "Passed"
              GROUP BY test_type'
        );
        $s->execute([$studentId]);
        $passed = $s->fetchAll(PDO::FETCH_COLUMN);
        return count(array_intersect(REQUIRED_TESTS, $passed)) === count(REQUIRED_TESTS);
    }

    // ── Count eligible / incomplete ───────────────────────────
    public static function eligibilityCounts(): array
    {
        $all = self::all();
        $eligible = $incomplete = 0;
        foreach ($all as $st) {
            self::isEligible($st['id']) ? $eligible++ : $incomplete++;
        }
        return compact('eligible', 'incomplete');
    }
}
