<?php
// =============================================================
//  app/core/Flash.php
//  One-time session messages (success / error / warning / info)
// =============================================================

class Flash
{
    public static function set(string $type, string $message): void
    {
        $_SESSION['_flash'] = compact('type', 'message');
    }

    public static function has(): bool
    {
        return !empty($_SESSION['_flash']);
    }

    public static function render(): void
    {
        if (!self::has()) return;
        ['type' => $type, 'message' => $msg] = $_SESSION['_flash'];
        unset($_SESSION['_flash']);

        $cls = match ($type) {
            'success' => 'alert-success',
            'error'   => 'alert-danger',
            'warning' => 'alert-warning',
            default   => 'alert-info',
        };
        echo '<div class="alert ' . $cls . ' alert-dismissible fade show" role="alert">'
            . htmlspecialchars($msg, ENT_QUOTES, 'UTF-8')
            . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
}
