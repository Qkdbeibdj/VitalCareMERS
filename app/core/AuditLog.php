<?php
// =============================================================
//  app/core/AuditLog.php
//  Writes every admin/student action to the audit_logs table
// =============================================================

class AuditLog
{
    public static function write(
        int     $userId,
        string  $action,
        string  $table    = null,
        int     $recordId = null,
        array   $before   = null,
        array   $after    = null
    ): void {
        try {
            db()->prepare(
                'INSERT INTO audit_logs
                    (user_id, action, table_name, record_id, old_value, new_value, ip_address)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            )->execute([
                $userId, $action, $table, $recordId,
                $before ? json_encode($before) : null,
                $after  ? json_encode($after)  : null,
                $_SERVER['REMOTE_ADDR'] ?? null,
            ]);
        } catch (Throwable) {
            // Never let logging crash the app
        }
    }
}
