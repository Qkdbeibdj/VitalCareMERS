<?php
// =============================================================
//  public/admin/reports.php  —  Medical Status Reports
// =============================================================
require_once dirname(__DIR__, 2) . '/app/core/Bootstrap.php';
Auth::requireAdmin();

$pageTitle = 'Reports';

$students = StudentModel::all();

require_once dirname(__DIR__, 2) . '/app/views/layouts/admin_header.php';
?>

<div class="d-flex gap-2 mb-4 flex-wrap">
  <a href="<?= APP_URL ?>/admin/export_report.php" class="btn btn-outline-success">
    <i class="bi bi-file-earmark-excel-fill me-1"></i>Export to CSV
  </a>
  <button onclick="window.print()" class="btn btn-outline-secondary">
    <i class="bi bi-printer-fill me-1"></i>Print Report
  </button>
</div>

<!-- Summary stat row -->
<?php
$eligible   = count(array_filter($students, fn($s) => $s['passed_count'] >= 5));
$incomplete = count($students) - $eligible;
?>
<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="stat-card text-center">
      <div class="stat-num text-primary"><?= count($students) ?></div>
      <div class="stat-label">Total Students</div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="stat-card text-center">
      <div class="stat-num text-success"><?= $eligible ?></div>
      <div class="stat-label">Eligible for Certificate</div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="stat-card text-center">
      <div class="stat-num text-warning"><?= $incomplete ?></div>
      <div class="stat-label">With Incomplete Tests</div>
    </div>
  </div>
</div>

<!-- Full report matrix -->
<div class="mers-card">
  <div class="mers-card-head">
    <span><i class="bi bi-table me-2 text-primary"></i>Student Medical Status Matrix</span>
  </div>
  <div style="overflow-x:auto">
    <table class="table table-hover mers-datatable mers-table mb-0">
      <thead>
        <tr>
          <th class="ps-3">Student ID</th>
          <th>Name</th>
          <th>Course</th>
          <th>Yr</th>
          <?php foreach (REQUIRED_TESTS as $t): ?>
          <th style="max-width:80px;font-size:.7rem"><?= e($t) ?></th>
          <?php endforeach; ?>
          <th>Eligible</th>
          <th>Cert Status</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($students as $s):
        $ts  = MedicalModel::latestStatusByStudent($s['id']);
        $eli = $s['passed_count'] >= 5;
        $cert = CertificateModel::latestByStudent($s['id']);
      ?>
        <tr>
          <td class="ps-3"><code style="font-size:.8rem"><?= e($s['student_code']) ?></code></td>
          <td style="font-weight:500;font-size:.87rem"><?= e($s['last_name'] . ', ' . $s['first_name']) ?></td>
          <td style="max-width:140px;font-size:.82rem"><?= e($s['course']) ?></td>
          <td><?= $s['year_level'] ?></td>
          <?php foreach (REQUIRED_TESTS as $t):
            $res = $ts[$t]['result'] ?? null;
            $sym = match($res) { 'Passed'=>'✔','Failed'=>'✘','Pending'=>'⏳',default=>'–' };
            $cls = match($res) { 'Passed'=>'text-success','Failed'=>'text-danger','Pending'=>'text-warning',default=>'text-secondary' };
          ?>
          <td class="text-center <?= $cls ?>" style="font-size:1rem"><?= $sym ?></td>
          <?php endforeach; ?>
          <td>
            <?= $eli
              ? '<span class="badge bg-success">Yes</span>'
              : '<span class="badge bg-warning text-dark">No</span>' ?>
          </td>
          <td><?= certBadge($cert['status'] ?? null) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once dirname(__DIR__, 2) . '/app/views/layouts/admin_footer.php'; ?>
