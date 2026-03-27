<?php
// =============================================================
//  app/models/UserModel.php
//  CRUD for the `users` table
// =============================================================

class UserModel
{
    public static function findById(int $id): array|false
    {
        $s = db()->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
        $s->execute([$id]);
        return $s->fetch();
    }

    public static function findByEmail(string $email): array|false
    {
        $s = db()->prepare('SELECT * FROM users WHERE email = ? AND is_active = 1 LIMIT 1');
        $s->execute([$email]);
        return $s->fetch();
    }

    public static function create(string $studentCode, string $name, string $email, string $role = 'student'): int
    {
        db()->prepare(
            'INSERT INTO users (student_id, name, email, password, role)
             VALUES (?, ?, ?, ?, ?)'
        )->execute([
            $studentCode ?: null,
            $name,
            $email,
            Auth::hashPassword('Student@123'),   // default password
            $role,
        ]);
        return (int) db()->lastInsertId();
    }

    public static function changePassword(int $userId, string $newPlain): void
    {
        db()->prepare('UPDATE users SET password = ? WHERE id = ?')
            ->execute([Auth::hashPassword($newPlain), $userId]);
    }

    public static function deactivate(int $userId): void
    {
        db()->prepare('UPDATE users SET is_active = 0 WHERE id = ?')->execute([$userId]);
    }
}
