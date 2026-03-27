<?php
// =============================================================
//  public/student/dashboard.php
// =============================================================
require_once dirname(__DIR__, 2) . '/app/core/Bootstrap.php';
Auth::requireStudent();

$pageTitle = 'My Dashboard';
$student   = StudentModel::findByUserId(Auth::id());
$sid       = $student['id'];

$testStatus  = MedicalModel::latestStatusByStudent($sid);
$passedCount = count(array_filter($testStatus, fn($v) => $v && $v['result'] === 'Passed'));
$isEligible  = StudentModel::isEligible($sid);
$latestCert  = CertificateModel::latestByStudent($sid);

require_once dirname(__DIR__, 2) . '/app/views/layouts/student_header.php';
?>

<!-- Welcome banner -->
<div class="mb-4 p-4 rounded-3 position-relative overflow-hidden"
     style="background:linear-gradient(135deg,#0a1628,#1b6ca8);color:#fff">
  <div style="position:relative;z-index:1">
    <div style="font-size:.82rem;color:rgba(255,255,255,.55)">Welcome back,</div>
    <h3 style="font-family:'Playfair Display',serif;margin-bottom:4px">
      <?= e($student['first_name'] . ' ' . $student['last_name']) ?>
    </h3>
    <small style="color:rgba(255,255,255,.5)">
      <?= e($student['course']) ?> &bull; Year <?= $student['year_level'] ?>
      &bull; <code style="color:#f0c96b"><?= e($student['student_code']) ?></code>
    </small>
  </div>
  <i class="bi bi-compass-fill position-absolute"
     style="font-size:9rem;right:-20px;bottom:-25px;opacity:.05"></i>
</div>

<!-- Stat row -->
<div class="row g-3 mb-4">
  <!-- Tests passed -->
  <div class="col-6 col-md-3">
    <div class="stat-card text-center">
      <div class="stat-icon mx-auto mb-2" style="background:#e8f4ff;color:#1b6ca8">
        <i class="bi bi-clipboard2-pulse-fill"></i>
      </div>
      <div class="stat-num" style="color:#1b6ca8"><?= $passedCount ?>/5</div>
      <div class="stat-label">Tests Passed</div>
    </div>
  </div>
  <!-- Eligibility -->
  <div class="col-6 col-md-3">
    <div class="stat-card text-center">
      <div class="stat-icon mx-auto mb-2"
           style="background:<?= $isEligible ? '#e6faf0' : '#fff8e6' ?>;
                  color:<?= $isEligible ? '#198754' : '#fd7e14' ?>">
        <i class="bi <?= $isEligible ? 'bi-patch-check-fill' : 'bi-hourglass-split' ?>"></i>
      </div>
      <div class="stat-num" style="font-size:1.1rem;color:<?= $isEligible ? '#198754' : '#fd7e14' ?>">
        <?= $isEligible ? 'Eligible' : 'Pending' ?>
      </div>
      <div class="stat-label">Certificate</div>
    </div>
  </div>
  <!-- Certificate status -->
  <?php
  $cs    = $latestCert['status'] ?? 'No Request';
  $csClr = ['Pending'=>'#fd7e14','Approved'=>'#198754','Released'=>'#1b6ca8','Rejected'=>'#dc3545'][$cs] ?? '#6b7a90';
  ?>
  <div class="col-6 col-md-3">
    <div class="stat-card text-center">
      <div class="stat-icon mx-auto mb-2" style="background:#f8fafc;color:<?= $csClr ?>">
        <i class="bi bi-file-earmark-medical-fill"></i>
      </div>
      <div class="stat-num" style="font-size:1.05rem;color:<?= $csClr ?>"><?= e($cs) ?></div>
      <div class="stat-label">Request Status</div>
    </div>
  </div>
  <!-- Academic year -->
  <div class="col-6 col-md-3">
    <div class="stat-card text-center">
      <div class="stat-icon mx-auto mb-2" style="background:#f0ebff;color:#7c3aed">
        <i class="bi bi-calendar3-fill"></i>
      </div>
      <div class="stat-num" style="font-size:1.1rem;color:#7c3aed"><?= date('Y') ?></div>
      <div class="stat-label">Academic Year</div>
    </div>
  </div>
</div>

<!-- Test checklist -->
<div class="mers-card mb-4">
  <div class="mers-card-head">
    <span><i class="bi bi-list-check me-2 text-primary"></i>Required Medical Tests</span>
    <a href="<?= APP_URL ?>/student/my_records.php" class="btn btn-sm btn-outline-primary">
      View Full History
    </a>
  </div>
  <div class="mers-card-body">
    <div class="row g-3">
      <?php foreach (REQUIRED_TESTS as $t):
        $ts  = $testStatus[$t];
        $res = $ts['result'] ?? null;
        $bg  = match($res) { 'Passed'=>'#e6faf0','Failed'=>'#fef2f2','Pending'=>'#fff8e6',default=>'#f8fafc' };
        $bdr = match($res) { 'Passed'=>'#86efac','Failed'=>'#fca5a5','Pending'=>'#fcd34d', default=>'#e2e8f0' };
        $ic  = match($res) { 'Passed'=>'bi-check-circle-fill text-success','Failed'=>'bi-x-circle-fill text-danger','Pending'=>'bi-clock-fill text-warning',default=>'bi-circle text-secondary' };
      ?>
      <div class="col-12 col-md-6">
        <div class="d-flex align-items-center gap-3 p-3 rounded-3"
             style="background:<?= $bg ?>;border:1.5px solid <?= $bdr ?>">
          <i class="bi <?= $ic ?> fs-4 flex-shrink-0"></i>
          <div class="flex-grow-1">
            <div style="font-weight:600;font-size:.9rem"><?= e($t) ?></div>
            <div style="font-size:.78rem;color:var(--muted)">
              <?php if ($ts): ?>
                <?= e($res) ?> — <?= fmtDate($ts['test_date']) ?>
                <?php if ($ts['remarks']): ?> · <?= e($ts['remarks']) ?><?php endif; ?>
              <?php else: ?>
                Not yet taken
              <?php endif; ?>
            </div>
          </div>
          <?= resultBadge($res) ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Progress bar -->
    <div class="mt-4">
      <div class="d-flex justify-content-between mb-1">
        <span style="font-size:.85rem;font-weight:500">Overall Progress</span>
        <span style="font-size:.82rem;color:var(--muted)"><?= $passedCount ?> of 5 completed</span>
      </div>
      <div class="progress" style="height:10px;border-radius:6px">
        <div class="progress-bar bg-success"
             style="width:<?= ($passedCount / 5) * 100 ?>%;border-radius:6px;transition:width 1.2s">
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Certificate CTA -->
<div class="mers-card">
  <div class="mers-card-body">
    <?php if ($isEligible && !$latestCert): ?>
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
          <h5 class="text-success mb-1"><i class="bi bi-patch-check-fill me-2"></i>You are eligible!</h5>
          <p class="text-muted mb-0" style="font-size:.88rem">
            All tests passed. You can now request your official medical certificate.
          </p>
        </div>
        <a href="<?= APP_URL ?>/student/certificate_request.php" class="btn btn-success">
          <i class="bi bi-file-earmark-plus me-1"></i>Request Certificate
        </a>
      </div>
    <?php elseif ($latestCert): ?>
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
          <h5 class="mb-1">Certificate Request</h5>
          <p class="mb-0" style="font-size:.87rem;color:var(--muted)">
            Submitted <?= fmtDate($latestCert['request_date']) ?>
            &nbsp;·&nbsp; <?= certBadge($latestCert['status']) ?>
          </p>
          <?php if ($latestCert['remarks']): ?>
          <small class="text-muted">Remarks: <?= e($latestCert['remarks']) ?></small>
          <?php endif; ?>
        </div>
        <?php if ($latestCert['file_path'] && $latestCert['status'] === 'Released'): ?>
        <a href="<?= CERT_WEB_PATH . e($latestCert['file_path']) ?>" target="_blank"
           class="btn btn-primary">
          <i class="bi bi-download me-1"></i>Download Certificate
        </a>
        <?php endif; ?>
      </div>
    <?php else: ?>
      <div class="text-center py-3 text-muted">
        <i class="bi bi-hourglass-split fs-2 d-block mb-2 opacity-25"></i>
        <p class="mb-0" style="font-size:.9rem">Complete all required tests to become eligible.</p>
        <small><?= 5 - $passedCount ?> test(s) remaining</small>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php require_once dirname(__DIR__, 2) . '/app/views/layouts/student_footer.php'; ?>
