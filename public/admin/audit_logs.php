<?php
// =============================================================
//  public/admin/audit_logs.php  —  System Audit Trail
// =============================================================
require_once dirname(__DIR__, 2) . '/app/core/Bootstrap.php';
Auth::requireAdmin();

$pageTitle = 'Audit Logs';

$logs = db()->query(
    'SELECT l.*, u.name AS actor_name, u.role AS actor_role
       FROM audit_logs l
       LEFT JOIN users u ON u.id = l.user_id
      ORDER BY l.created_at DESC
      LIMIT 600'
)->fetchAll();

require_once dirname(__DIR__, 2) . '/app/views/layouts/admin_header.php';
?>

<div class="mers-card">
  <div class="mers-card-head">
    <span><i class="bi bi-journal-text me-2 text-warning"></i>Audit Trail — Last 600 Events</span>
    <span class="badge bg-secondary"><?= count($logs) ?> entries</span>
  </div>
  <div style="overflow-x:auto">
    <table class="table table-hover mers-datatable mers-table mb-0">
      <thead>
        <tr>
          <th class="ps-3">Timestamp</th>
          <th>Actor</th>
          <th>Role</th>
          <th>Action</th>
          <th>Table</th>
          <th>Record ID</th>
          <th>IP Address</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($logs as $l): ?>
        <tr>
          <td class="ps-3" style="font-size:.83rem;white-space:nowrap">
            <?= fmtDateTime($l['created_at']) ?>
          </td>
          <td style="font-size:.87rem;font-weight:500"><?= e($l['actor_name'] ?? 'Unknown') ?></td>
          <td>
            <span class="badge bg-<?= $l['actor_role'] === 'admin' ? 'danger' : 'info' ?>">
              <?= e($l['actor_role'] ?? '?') ?>
            </span>
          </td>
          <td><code style="font-size:.78rem"><?= e($l['action']) ?></code></td>
          <td style="font-size:.83rem"><?= e($l['table_name'] ?? '—') ?></td>
          <td style="font-size:.83rem"><?= $l['record_id'] ?: '—' ?></td>
          <td style="font-size:.82rem;color:var(--muted)"><?= e($l['ip_address'] ?? '—') ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once dirname(__DIR__, 2) . '/app/views/layouts/admin_footer.php'; ?>
