<?php
// =============================================================
//  public/admin/dashboard.php
// =============================================================
require_once dirname(__DIR__, 2) . '/app/core/Bootstrap.php';
Auth::requireAdmin();

$pageTitle = 'Dashboard';

$totalStudents = StudentModel::totalCount();
$eligCounts    = StudentModel::eligibilityCounts();
$certCounts    = CertificateModel::countsByStatus();
$testStats     = MedicalModel::testStats();

$testStatsMap = [];
foreach ($testStats as $t) $testStatsMap[$t['test_type']] = $t;

$recentCerts = array_slice(CertificateModel::allWithStudent(), 0, 8);

require_once dirname(__DIR__, 2) . '/app/views/layouts/admin_header.php';
?>

<!-- ── Stat cards ── -->
<div class="row g-3 mb-4">
  <?php
  $cards = [
    ['bi-people-fill',        '#e8f4ff','#1b6ca8', $totalStudents,            'Total Students'],
    ['bi-patch-check-fill',   '#e6faf0','#198754', $eligCounts['eligible'],   'Eligible for Certificate'],
    ['bi-hourglass-split',    '#fff8e6','#fd7e14', $eligCounts['incomplete'], 'Incomplete Tests'],
    ['bi-file-earmark-check', '#f0ebff','#7c3aed', $certCounts['Pending'],    'Pending Requests'],
  ];
  foreach ($cards as [$icon,$bg,$color,$num,$label]): ?>
  <div class="col-6 col-xl-3">
    <div class="stat-card">
      <div class="stat-icon mb-2" style="background:<?= $bg ?>;color:<?= $color ?>">
        <i class="bi <?= $icon ?>"></i>
      </div>
      <div class="stat-num" style="color:<?= $color ?>"><?= $num ?></div>
      <div class="stat-label"><?= $label ?></div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<div class="row g-4">

  <!-- ── Test completion progress ── -->
  <div class="col-lg-5">
    <div class="mers-card h-100">
      <div class="mers-card-head">
        <span><i class="bi bi-clipboard2-pulse-fill me-2 text-primary"></i>
          Test Completion Progress
        </span>
      </div>
      <div class="mers-card-body">
        <?php foreach (REQUIRED_TESTS as $test):
          $passed = $testStatsMap[$test]['passed'] ?? 0;
          $pct    = $totalStudents > 0 ? round($passed / $totalStudents * 100) : 0;
        ?>
        <div class="mb-3">
          <div class="d-flex justify-content-between mb-1">
            <span style="font-size:.87rem;font-weight:500"><?= e($test) ?></span>
            <span style="font-size:.8rem;color:var(--muted)">
              <?= $passed ?>/<?= $totalStudents ?>
            </span>
          </div>
          <div class="progress" style="height:7px;border-radius:4px">
            <div class="progress-bar bg-success" style="width:<?= $pct ?>%"></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- ── Recent certificate requests ── -->
  <div class="col-lg-7">
    <div class="mers-card">
      <div class="mers-card-head">
        <span><i class="bi bi-patch-check me-2 text-warning"></i>
          Recent Certificate Requests
        </span>
        <a href="<?= APP_URL ?>/admin/certificates.php"
           class="btn btn-sm btn-outline-primary">View All</a>
      </div>
      <div style="overflow-x:auto">
        <table class="table table-hover mb-0">
          <thead>
            <tr>
              <th class="ps-3" style="font-size:.72rem;color:var(--muted);text-transform:uppercase">Student</th>
              <th style="font-size:.72rem;color:var(--muted);text-transform:uppercase">ID</th>
              <th style="font-size:.72rem;color:var(--muted);text-transform:uppercase">Date</th>
              <th style="font-size:.72rem;color:var(--muted);text-transform:uppercase">Status</th>
              <th style="font-size:.72rem;color:var(--muted);text-transform:uppercase">Receipt</th>
            </tr>
          </thead>
          <tbody>
          <?php if ($recentCerts): ?>
            <?php foreach ($recentCerts as $c):
              // Safe access — receipt_path may not exist if DB migration not run yet
              $receiptPath = $c['receipt_path'] ?? null;
            ?>
            <tr>
              <td class="ps-3">
                <div style="font-size:.88rem;font-weight:500"><?= e($c['student_name']) ?></div>
              </td>
              <td><code style="font-size:.8rem"><?= e($c['student_code']) ?></code></td>
              <td style="font-size:.84rem"><?= fmtDate($c['request_date']) ?></td>
              <td><?= certBadge($c['status']) ?></td>
              <td>
                <?php if ($receiptPath): ?>
                  <button class="btn btn-sm btn-warning py-0 px-2"
                          title="View Payment Receipt"
                          onclick='openReceiptModal(<?= htmlspecialchars(json_encode([
                            "id"           => $c["id"],
                            "student_name" => $c["student_name"],
                            "student_code" => $c["student_code"],
                            "receipt_path" => $receiptPath,
                            "status"       => $c["status"],
                            "request_date" => $c["request_date"],
                            "remarks"      => $c["remarks"] ?? "",
                          ]), ENT_QUOTES) ?>)'>
                    <i class="bi bi-eye-fill me-1"></i>Receipt
                  </button>
                <?php else: ?>
                  <span class="text-muted" style="font-size:.8rem">—</span>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="5" class="text-center text-muted py-4">No requests yet.</td>
            </tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div><!-- /.row -->

<!-- ════════════════════════════════════════════════════════════
     RECEIPT VIEWER MODAL
     ════════════════════════════════════════════════════════════ -->
<div class="modal fade" id="receiptModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="border-radius:14px;overflow:hidden">

      <div class="modal-header"
           style="background:linear-gradient(135deg,#0a1628,#112240);color:#fff;border:none">
        <div>
          <h5 class="modal-title mb-0">
            <i class="bi bi-receipt me-2" style="color:#c9a84c"></i>
            Payment Receipt Verification
          </h5>
          <small id="rModalSub" style="color:rgba(255,255,255,.5)"></small>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body p-0">
        <div class="row g-0">

          <!-- Left: student info + quick actions -->
          <div class="col-md-4 p-4"
               style="background:#f8fafc;border-right:1px solid #e2e8f0">

            <div style="font-size:.75rem;font-weight:700;color:var(--muted);
                        text-transform:uppercase;letter-spacing:.7px;margin-bottom:12px">
              Request Details
            </div>

            <div style="font-size:.87rem;line-height:2.1">
              <div>
                <span class="text-muted">Student</span><br>
                <strong id="rName" style="color:#1b6ca8"></strong>
              </div>
              <div>
                <span class="text-muted">Student ID</span><br>
                <code id="rCode"></code>
              </div>
              <div>
                <span class="text-muted">Date Filed</span><br>
                <span id="rDate"></span>
              </div>
              <div>
                <span class="text-muted">Status</span><br>
                <span id="rStatus"></span>
              </div>
            </div>

            <hr>

            <div style="font-size:.75rem;font-weight:700;color:var(--muted);
                        text-transform:uppercase;letter-spacing:.7px;margin-bottom:10px">
              Decision
            </div>

            <form method="POST"
                  action="<?= APP_URL ?>/admin/certificates.php">
              <input type="hidden" name="_token"  value="<?= Auth::token() ?>">
              <input type="hidden" name="_action" value="update_status">
              <input type="hidden" name="cert_id" id="rCertId">

              <div class="mb-3">
                <label class="form-label fw-semibold" style="font-size:.82rem">
                  Remarks <small class="text-muted fw-normal">(optional)</small>
                </label>
                <textarea name="remarks" id="rRemarks" class="form-control form-control-sm"
                          rows="2"
                          placeholder="e.g. Receipt verified, amount correct."></textarea>
              </div>

              <button type="submit" name="status" value="Approved"
                      class="btn btn-success w-100 mb-2 fw-bold"
                      onclick="return confirm('Approve this certificate request?')">
                <i class="bi bi-check-circle-fill me-1"></i>Approve Request
              </button>

              <button type="submit" name="status" value="Rejected"
                      class="btn btn-danger w-100 fw-bold"
                      onclick="return confirm('Reject this request?')">
                <i class="bi bi-x-circle-fill me-1"></i>Reject Request
              </button>
            </form>
          </div>

          <!-- Right: receipt viewer -->
          <div class="col-md-8 p-4">
            <div style="font-size:.75rem;font-weight:700;color:var(--muted);
                        text-transform:uppercase;letter-spacing:.7px;margin-bottom:12px">
              Submitted Receipt
            </div>

            <!-- Image -->
            <div id="rImageWrap" style="display:none;text-align:center">
              <img id="rImage" src="" alt="Receipt"
                   style="max-width:100%;max-height:440px;object-fit:contain;
                          border-radius:10px;border:1px solid #e2e8f0;cursor:zoom-in"
                   onclick="window.open(this.src,'_blank')">
              <p style="font-size:.74rem;color:var(--muted);margin-top:8px">
                <i class="bi bi-zoom-in me-1"></i>Click image to open full size
              </p>
            </div>

            <!-- PDF -->
            <div id="rPdfWrap" style="display:none">
              <div class="text-center p-5 rounded-3"
                   style="background:#f8fafc;border:1px solid #e2e8f0">
                <i class="bi bi-file-earmark-pdf-fill text-danger"
                   style="font-size:5rem;display:block;margin-bottom:12px"></i>
                <p class="text-muted mb-4">PDF receipt submitted by student</p>
                <a id="rPdfLink" href="#" target="_blank"
                   class="btn btn-lg btn-danger">
                  <i class="bi bi-eye me-2"></i>Open PDF Receipt
                </a>
              </div>
            </div>

            <!-- No receipt -->
            <div id="rNoneWrap" style="display:none">
              <div class="text-center p-5 rounded-3"
                   style="background:#f8fafc;border:1px solid #e2e8f0">
                <i class="bi bi-image text-secondary"
                   style="font-size:3.5rem;display:block;margin-bottom:12px;opacity:.25"></i>
                <p class="text-muted">No receipt was uploaded for this request.</p>
              </div>
            </div>

          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<script>
function openReceiptModal(cert) {
  // Populate info panel
  document.getElementById('rModalSub').textContent =
    cert.student_code + '  ·  Requested ' +
    new Date(cert.request_date).toLocaleDateString('en-PH',
      {year:'numeric', month:'short', day:'numeric'});

  document.getElementById('rName').textContent  = cert.student_name;
  document.getElementById('rCode').textContent  = cert.student_code;
  document.getElementById('rDate').textContent  =
    new Date(cert.request_date).toLocaleDateString('en-PH',
      {year:'numeric', month:'long', day:'numeric'});
  document.getElementById('rCertId').value      = cert.id;
  document.getElementById('rRemarks').value     = cert.remarks || '';

  const colors = {
    Pending:'warning', Approved:'success',
    Released:'primary', Rejected:'danger'
  };
  document.getElementById('rStatus').innerHTML =
    `<span class="badge bg-${colors[cert.status] || 'secondary'}">${cert.status}</span>`;

  // Hide all receipt panels first
  ['rImageWrap','rPdfWrap','rNoneWrap'].forEach(id =>
    document.getElementById(id).style.display = 'none');

  // Show correct panel based on file type
  if (cert.receipt_path) {
    const url = '<?= RECEIPT_WEB_PATH ?>' + cert.receipt_path;
    const ext = cert.receipt_path.split('.').pop().toLowerCase();

    if (['jpg','jpeg','png'].includes(ext)) {
      document.getElementById('rImage').src            = url;
      document.getElementById('rImageWrap').style.display = 'block';
    } else {
      document.getElementById('rPdfLink').href         = url;
      document.getElementById('rPdfWrap').style.display  = 'block';
    }
  } else {
    document.getElementById('rNoneWrap').style.display = 'block';
  }

  new bootstrap.Modal(document.getElementById('receiptModal')).show();
}
</script>

<?php require_once dirname(__DIR__, 2) . '/app/views/layouts/admin_footer.php'; ?>
