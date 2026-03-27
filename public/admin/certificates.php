<?php
// =============================================================
//  public/admin/certificates.php  —  Certificate Management
//  Admin views receipt → then approves / rejects / uploads cert
// =============================================================
require_once dirname(__DIR__, 2) . '/app/core/Bootstrap.php';
Auth::requireAdmin();

$pageTitle = 'Certificates';

// Auto-open review panel if ?review=ID is in URL
$reviewId = (int)($_GET['review'] ?? 0);

// ── Handle POST ───────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::verifyToken();
    $action = $_POST['_action'] ?? '';

    if ($action === 'update_status') {
        $id      = (int)  $_POST['cert_id'];
        $status  = $_POST['status'];
        $remarks = trim($_POST['remarks'] ?? '');
        $old     = CertificateModel::findById($id);
        CertificateModel::updateStatus($id, $status, $remarks, Auth::id());
        AuditLog::write(Auth::id(), 'UPDATE_CERT_STATUS', 'certificates', $id,
                        $old, compact('status','remarks'));
        Flash::set('success', "Certificate status updated to \"{$status}\".");
    }

    if ($action === 'upload_cert') {
        $id        = (int) $_POST['cert_id'];
        $studentId = (int) $_POST['student_id'];
        if (!empty($_FILES['cert_file']['name'])) {
            $filename = saveCertificateUpload($_FILES['cert_file'], $studentId);
            if ($filename) {
                CertificateModel::attachFile($id, $filename);
                AuditLog::write(Auth::id(), 'UPLOAD_CERTIFICATE', 'certificates', $id,
                                null, ['file' => $filename]);
                Flash::set('success', 'Certificate uploaded and status set to Released.');
            } else {
                Flash::set('error', 'Upload failed. Allowed: PDF, JPG, PNG — max 5 MB.');
            }
        }
    }

    header('Location: ' . APP_URL . '/admin/certificates.php'); exit;
}

$certs  = CertificateModel::allWithStudent();
$counts = CertificateModel::countsByStatus();

// Pre-fetch the review record if coming from dashboard eye icon
$reviewCert = $reviewId ? CertificateModel::findById($reviewId) : null;

require_once dirname(__DIR__, 2) . '/app/views/layouts/admin_header.php';
?>

<!-- Stat cards -->
<div class="row g-3 mb-4">
  <?php foreach ([
    ['Pending',  '#fff8e6','#fd7e14','bi-hourglass-split'],
    ['Approved', '#e6faf0','#198754','bi-check-circle-fill'],
    ['Released', '#e8f4ff','#1b6ca8','bi-patch-check-fill'],
    ['Rejected', '#fef2f2','#dc3545','bi-x-circle-fill'],
  ] as [$label,$bg,$color,$icon]): ?>
  <div class="col-6 col-xl-3">
    <div class="stat-card">
      <div class="stat-icon mb-2" style="background:<?= $bg ?>;color:<?= $color ?>">
        <i class="bi <?= $icon ?>"></i>
      </div>
      <div class="stat-num" style="color:<?= $color ?>"><?= $counts[$label] ?></div>
      <div class="stat-label"><?= $label ?></div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Main table -->
<div class="mers-card">
  <div class="mers-card-head">
    <span><i class="bi bi-patch-check me-2 text-warning"></i>All Certificate Requests</span>
  </div>
  <div style="overflow-x:auto">
    <table class="table table-hover mers-datatable mers-table mb-0">
      <thead><tr>
        <th class="ps-3">Student</th>
        <th>Course</th>
        <th>Submitted</th>
        <th>Status</th>
        <th>Receipt</th>
        <th>Certificate</th>
        <th>Actions</th>
      </tr></thead>
      <tbody>
      <?php foreach ($certs as $c): ?>
      <tr>
        <td class="ps-3">
          <div style="font-weight:500;font-size:.88rem"><?= e($c['student_name']) ?></div>
          <small class="text-muted"><code><?= e($c['student_code']) ?></code></small>
        </td>
        <td style="font-size:.82rem"><?= e($c['course']) ?><br>
          <small class="text-muted">Year <?= $c['year_level'] ?></small>
        </td>
        <td style="font-size:.84rem"><?= fmtDateTime($c['request_date']) ?></td>
        <td><?= certBadge($c['status']) ?></td>
        <td>
          <?php if (!empty($c['receipt_path'] ?? null)): ?>
            <button class="btn btn-sm btn-outline-info py-0 px-2"
                    onclick="viewReceipt(<?= htmlspecialchars(json_encode($c), ENT_QUOTES) ?>)"
                    title="View Payment Receipt">
              <i class="bi bi-eye-fill me-1"></i>View
            </button>
          <?php else: ?>
            <span class="badge bg-secondary">None</span>
          <?php endif; ?>
        </td>
        <td>
          <?php if ($c['file_path']): ?>
            <a href="<?= APP_URL ?>/serve_file.php?type=cert&file=<?= urlencode($c['file_path']) ?>"
               target="_blank" class="btn btn-sm btn-outline-primary py-0 px-2">
              <i class="bi bi-download me-1"></i>Download
            </a>
          <?php else: ?>
            <span class="text-muted" style="font-size:.81rem">Not uploaded</span>
          <?php endif; ?>
        </td>
        <td>
          <div class="d-flex gap-1">
            <!-- Review & decide button -->
            <button class="btn btn-sm btn-primary py-0 px-2"
                    onclick="openReview(<?= htmlspecialchars(json_encode($c), ENT_QUOTES) ?>)"
                    title="Review & Decide">
              <i class="bi bi-clipboard2-check me-1"></i>Review
            </button>
            <!-- Upload certificate file -->
            <button class="btn btn-sm btn-outline-success py-0 px-2"
                    onclick="openUpload(<?= htmlspecialchars(json_encode($c), ENT_QUOTES) ?>)"
                    title="Upload Released Certificate">
              <i class="bi bi-cloud-upload-fill"></i>
            </button>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (!$certs): ?>
      <tr><td colspan="7" class="text-center text-muted py-4">No requests yet.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- ══════════════════════════════════════════════════════════
     FULL REVIEW MODAL
     Shows: student info + receipt preview + approve/reject form
     ══════════════════════════════════════════════════════════ -->
<div class="modal fade" id="reviewModal" tabindex="-1">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content" style="border-radius:16px;overflow:hidden">

      <!-- Header -->
      <div class="modal-header"
           style="background:linear-gradient(135deg,#0a1628,#112240);color:#fff;border:none">
        <div>
          <h5 class="modal-title mb-0">
            <i class="bi bi-clipboard2-check me-2"></i>Certificate Review
          </h5>
          <small id="rv_subtitle" style="color:rgba(255,255,255,.5)"></small>
        </div>
        <button type="button" class="btn-close btn-close-white"
                data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body p-0">
        <div class="row g-0" style="min-height:480px">

          <!-- LEFT: Receipt viewer -->
          <div class="col-lg-6 p-4 border-end"
               style="background:#f8fafc;display:flex;flex-direction:column">

            <h6 class="fw-bold mb-3"
                style="color:#0a1628;font-size:.9rem;text-transform:uppercase;
                       letter-spacing:.5px">
              <i class="bi bi-receipt me-2 text-warning"></i>Payment Receipt
            </h6>

            <!-- Receipt image/PDF display -->
            <div id="rv_receipt_wrap"
                 class="flex-grow-1 rounded-3 d-flex align-items-center
                         justify-content-center"
                 style="background:#fff;border:1.5px solid #e2e8f0;
                        min-height:300px;overflow:hidden">

              <div id="rv_loading">
                <div class="spinner-border text-primary mb-2" role="status"></div>
                <div class="text-muted" style="font-size:.84rem">Loading receipt…</div>
              </div>

              <img id="rv_img" src="" alt="Payment Receipt"
                   style="max-width:100%;max-height:400px;display:none;
                          border-radius:8px">

              <div id="rv_pdf" style="display:none;text-align:center;padding:20px">
                <i class="bi bi-file-earmark-pdf-fill text-danger"
                   style="font-size:4rem;display:block;margin-bottom:12px"></i>
                <p class="text-muted" style="font-size:.87rem;margin-bottom:12px">
                  PDF receipt uploaded
                </p>
                <a id="rv_pdf_link" href="#" target="_blank"
                   class="btn btn-outline-danger">
                  <i class="bi bi-box-arrow-up-right me-1"></i>Open PDF
                </a>
              </div>

              <div id="rv_noreceipt" style="display:none;text-align:center;padding:20px">
                <i class="bi bi-file-earmark-x text-muted"
                   style="font-size:3.5rem;display:block;margin-bottom:10px"></i>
                <p class="text-muted" style="font-size:.87rem">
                  No receipt uploaded by student.
                </p>
              </div>
            </div>

            <!-- Receipt verdict hint -->
            <div class="mt-3 p-3 rounded-3"
                 style="background:#fff;border:1.5px solid #e2e8f0;font-size:.82rem">
              <div style="font-weight:600;margin-bottom:6px;color:#374151">
                <i class="bi bi-check2-square me-1 text-success"></i>
                What to verify:
              </div>
              <ul class="mb-0 ps-3" style="color:#6b7a90;line-height:2">
                <li>Student's full name matches the system records</li>
                <li>Clinic/hospital name is a recognized facility</li>
                <li>Date is recent (within 30 days)</li>
                <li>Amount paid is correct for the medical exam</li>
                <li>Receipt has an official stamp or signature</li>
              </ul>
            </div>

          </div>

          <!-- RIGHT: Student info + decision form -->
          <div class="col-lg-6 p-4 d-flex flex-column">

            <!-- Student info -->
            <div class="mb-4 p-3 rounded-3"
                 style="background:#f8fafc;border:1px solid #e2e8f0">
              <h6 class="fw-bold mb-3" style="font-size:.88rem;text-transform:uppercase;
                  letter-spacing:.5px;color:#0a1628">
                <i class="bi bi-person-badge me-2 text-primary"></i>Student Information
              </h6>
              <div style="font-size:.87rem" class="row g-2">
                <div class="col-5 text-muted">Full Name</div>
                <div class="col-7 fw-semibold" id="rv_name"></div>
                <div class="col-5 text-muted">Student ID</div>
                <div class="col-7"><code id="rv_code"></code></div>
                <div class="col-5 text-muted">Course</div>
                <div class="col-7" id="rv_course"></div>
                <div class="col-5 text-muted">Year Level</div>
                <div class="col-7" id="rv_year"></div>
                <div class="col-5 text-muted">Email</div>
                <div class="col-7" id="rv_email" style="word-break:break-all"></div>
                <div class="col-5 text-muted">Submitted</div>
                <div class="col-7" id="rv_submitted"></div>
                <div class="col-5 text-muted">Current Status</div>
                <div class="col-7" id="rv_status_badge"></div>
              </div>
            </div>

            <!-- Decision form -->
            <form method="POST" class="flex-grow-1 d-flex flex-column">
              <?= csrfInput() ?>
              <input type="hidden" name="_action" value="update_status">
              <input type="hidden" name="cert_id" id="rv_cert_id">

              <h6 class="fw-bold mb-3" style="font-size:.88rem;text-transform:uppercase;
                  letter-spacing:.5px;color:#0a1628">
                <i class="bi bi-gavel me-2 text-warning"></i>Admin Decision
              </h6>

              <!-- Quick decision buttons -->
              <div class="mb-3">
                <label class="form-label fw-semibold" style="font-size:.85rem">
                  Set Status <span class="text-danger">*</span>
                </label>
                <div class="d-flex gap-2 flex-wrap mb-2">
                  <button type="button"
                          class="btn btn-success btn-sm decision-btn"
                          onclick="setDecision('Approved', this)">
                    <i class="bi bi-check-circle-fill me-1"></i>Approve
                  </button>
                  <button type="button"
                          class="btn btn-danger btn-sm decision-btn"
                          onclick="setDecision('Rejected', this)">
                    <i class="bi bi-x-circle-fill me-1"></i>Reject
                  </button>
                  <button type="button"
                          class="btn btn-outline-secondary btn-sm decision-btn"
                          onclick="setDecision('Pending', this)">
                    <i class="bi bi-hourglass-split me-1"></i>Keep Pending
                  </button>
                </div>
                <select name="status" id="rv_status_select" class="form-select form-select-sm">
                  <option value="Pending">Pending</option>
                  <option value="Approved">Approved</option>
                  <option value="Released">Released</option>
                  <option value="Rejected">Rejected</option>
                </select>
              </div>

              <div class="mb-3 flex-grow-1">
                <label class="form-label fw-semibold" style="font-size:.85rem">
                  Remarks / Notes
                  <span class="text-muted fw-normal">(visible to student)</span>
                </label>
                <textarea name="remarks" id="rv_remarks" class="form-control"
                          rows="4"
                          placeholder="e.g. Receipt verified. Certificate being prepared…
or: Receipt is unclear/invalid. Please re-submit with a clearer photo."></textarea>
              </div>

              <div class="d-flex gap-2">
                <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary flex-grow-1">
                  <i class="bi bi-floppy-fill me-1"></i>Save Decision
                </button>
              </div>
            </form>

          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- Upload certificate file modal (separate, after approval) -->
<div class="modal fade" id="uploadModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" enctype="multipart/form-data" class="modal-content">
      <?= csrfInput() ?>
      <input type="hidden" name="_action"    value="upload_cert">
      <input type="hidden" name="cert_id"    id="uc_cert_id">
      <input type="hidden" name="student_id" id="uc_student_id">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="bi bi-cloud-upload-fill me-2 text-success"></i>Upload Certificate File
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="alert alert-info" style="font-size:.86rem">
          <i class="bi bi-info-circle-fill me-1"></i>
          Uploading a file will automatically set the status to
          <strong>Released</strong> and notify the student.
        </div>
        <label class="form-label fw-semibold">
          Student: <span id="uc_student_name" class="text-primary"></span>
        </label>
        <input type="file" name="cert_file" class="form-control mt-1"
               accept=".pdf,.jpg,.jpeg,.png" required>
        <div class="form-text">Allowed: PDF, JPG, PNG — max 5 MB</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary"
                data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-success">
          <i class="bi bi-cloud-upload-fill me-1"></i>Upload & Release
        </button>
      </div>
    </form>
  </div>
</div>

<script>
const SERVE_URL = '<?= APP_URL ?>/serve_file.php?type=receipt&file=';

// ── Receipt-only quick view (from dashboard / table eye icon) ──
function viewReceipt(c) {
  // Reuse the review modal but skip straight to receipt view
  openReview(c);
}

// ── Full review modal ──────────────────────────────────────────
function openReview(c) {
  // Header
  document.getElementById('rv_subtitle').textContent =
    'Submitted ' + c.request_date;

  // Student details
  document.getElementById('rv_name').textContent      = c.student_name;
  document.getElementById('rv_code').textContent      = c.student_code;
  document.getElementById('rv_course').textContent    = c.course       || '—';
  document.getElementById('rv_year').textContent      = c.year_level ? 'Year ' + c.year_level : '—';
  document.getElementById('rv_email').textContent     = c.student_email || c.email || '—';
  document.getElementById('rv_submitted').textContent = c.request_date;
  document.getElementById('rv_cert_id').value         = c.id;
  document.getElementById('rv_remarks').value         = c.remarks || '';

  // Status badge
  const badgeColor = {
    Pending:'warning', Approved:'success', Released:'primary', Rejected:'danger'
  };
  document.getElementById('rv_status_badge').innerHTML =
    '<span class="badge bg-' + (badgeColor[c.status] || 'secondary') + '">'
    + c.status + '</span>';

  // Pre-select status dropdown
  document.getElementById('rv_status_select').value = c.status;

  // Load receipt
  const loading  = document.getElementById('rv_loading');
  const img      = document.getElementById('rv_img');
  const pdf      = document.getElementById('rv_pdf');
  const noreceipt= document.getElementById('rv_noreceipt');

  loading.style.display = 'block';
  img.style.display = pdf.style.display = noreceipt.style.display = 'none';

  const filename = c.receipt_path;
  if (!filename) {
    loading.style.display = 'none';
    noreceipt.style.display = 'block';
  } else {
    const ext = filename.split('.').pop().toLowerCase();
    if (['jpg','jpeg','png'].includes(ext)) {
      img.src = SERVE_URL + encodeURIComponent(filename);
      img.onload  = () => { loading.style.display='none'; img.style.display='block'; };
      img.onerror = () => { loading.style.display='none'; noreceipt.style.display='block'; };
    } else {
      loading.style.display = 'none';
      pdf.style.display = 'block';
      document.getElementById('rv_pdf_link').href =
        SERVE_URL + encodeURIComponent(filename);
    }
  }

  new bootstrap.Modal(document.getElementById('reviewModal')).show();
}

// ── Quick decision button handler ─────────────────────────────
function setDecision(status, btn) {
  document.getElementById('rv_status_select').value = status;
  // Visual feedback
  document.querySelectorAll('.decision-btn').forEach(b => {
    b.classList.remove('active');
  });
  btn.classList.add('active');

  // Pre-fill a suggested remark
  const suggest = {
    'Approved': 'Receipt verified. Certificate is being prepared by the clinic.',
    'Rejected': 'Receipt could not be verified. Please re-submit a clearer copy.',
    'Pending' : '',
  };
  const remarks = document.getElementById('rv_remarks');
  if (!remarks.value || Object.values(suggest).includes(remarks.value)) {
    remarks.value = suggest[status] || '';
  }
}

// ── Upload modal ─────────────────────────────────────────────
function openUpload(c) {
  document.getElementById('uc_cert_id').value         = c.id;
  document.getElementById('uc_student_id').value      = c.student_id;
  document.getElementById('uc_student_name').textContent = c.student_name;
  new bootstrap.Modal(document.getElementById('uploadModal')).show();
}

// ── Auto-open review panel if coming from dashboard ───────────
<?php if ($reviewCert): ?>
window.addEventListener('DOMContentLoaded', () => {
  openReview(<?= json_encode($reviewCert) ?>);
});
<?php endif; ?>
</script>

<?php require_once dirname(__DIR__, 2) . '/app/views/layouts/admin_footer.php'; ?>
