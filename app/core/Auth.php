<?php
// =============================================================
//  app/core/Auth.php
//  Login · Logout · Session guards · CSRF · Password hashing
// =============================================================

class Auth
{
    // ── Start secure session ──────────────────────────────────
    public static function startSession(): void
    {
        if (session_status() !== PHP_SESSION_NONE) return;

        session_set_cookie_params([
            'lifetime' => SESSION_LIFETIME,
            'path'     => '/',
            'secure'   => false,    // flip to true on HTTPS
            'httponly' => true,
            'samesite' => 'Strict',
        ]);
        session_start();
    }

    // ── Attempt login ─────────────────────────────────────────
    public static function attempt(string $email, string $password): array|false
    {
        $stmt = db()->prepare('SELECT * FROM users WHERE email = ? AND is_active = 1 LIMIT 1');
        $stmt->execute([trim($email)]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['uid']        = $user['id'];
            $_SESSION['uname']      = $user['name'];
            $_SESSION['urole']      = $user['role'];
            $_SESSION['uemail']     = $user['email'];
            $_SESSION['login_at']   = time();

            if ($user['role'] === 'student') {
                $s = db()->prepare('SELECT id FROM students WHERE user_id = ? LIMIT 1');
                $s->execute([$user['id']]);
                $_SESSION['student_id'] = (int) $s->fetchColumn();
            }

            AuditLog::write($user['id'], 'LOGIN');
            return $user;
        }
        return false;
    }

    // ── Logout ────────────────────────────────────────────────
    public static function logout(): void
    {
        if (!empty($_SESSION['uid'])) {
            AuditLog::write($_SESSION['uid'], 'LOGOUT');
        }
        session_unset();
        session_destroy();
        header('Location: ' . APP_URL . '/index.php');
        exit;
    }

    // ── Route guards ──────────────────────────────────────────
    public static function requireLogin(): void
    {
        if (empty($_SESSION['uid'])) {
            header('Location: ' . APP_URL . '/index.php?msg=login_required');
            exit;
        }
        if ((time() - ($_SESSION['login_at'] ?? 0)) > SESSION_LIFETIME) {
            self::logout();
        }
    }

    public static function requireAdmin(): void
    {
        self::requireLogin();
        if ($_SESSION['urole'] !== 'admin') {
            header('Location: ' . APP_URL . '/student/dashboard.php');
            exit;
        }
    }

    public static function requireStudent(): void
    {
        self::requireLogin();
        if ($_SESSION['urole'] !== 'student') {
            header('Location: ' . APP_URL . '/admin/dashboard.php');
            exit;
        }
    }

    // ── Helpers ───────────────────────────────────────────────
    public static function isAdmin(): bool   { return ($_SESSION['urole'] ?? '') === 'admin'; }
    public static function isStudent(): bool { return ($_SESSION['urole'] ?? '') === 'student'; }
    public static function id(): int         { return (int) ($_SESSION['uid'] ?? 0); }
    public static function studentDbId(): int{ return (int) ($_SESSION['student_id'] ?? 0); }

    // ── CSRF ──────────────────────────────────────────────────
    public static function token(): string
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    public static function verifyToken(): void
    {
        $posted = $_POST['_token'] ?? '';
        if (!hash_equals($_SESSION['csrf'] ?? '', $posted)) {
            http_response_code(403);
            die('Invalid security token. Please go back and try again.');
        }
    }

    // ── Password ──────────────────────────────────────────────
    public static function hashPassword(string $plain): string
    {
        return password_hash($plain, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    public static function checkPasswordRules(string $plain): string|true
    {
        if (strlen($plain) < 8)            return 'Password must be at least 8 characters.';
        if (!preg_match('/[A-Z]/', $plain)) return 'Must contain at least one uppercase letter.';
        if (!preg_match('/[0-9]/', $plain)) return 'Must contain at least one number.';
        return true;
    }
}
