<?php
// =============================================================
//  public/student/certificate_request.php
// =============================================================
require_once dirname(__DIR__, 2) . '/app/core/Bootstrap.php';
Auth::requireStudent();

$pageTitle  = 'Certificate Request';
$student    = StudentModel::findByUserId(Auth::id());
$sid        = $student['id'];
$isEligible = StudentModel::isEligible($sid);

// ── Handle POST ───────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::verifyToken();
    $action = $_POST['_action'] ?? 'submit';

    if ($action === 'submit') {

        if (!$isEligible) {
            Flash::set('error', 'You are not eligible yet. Complete all 5 required tests first.');
            header('Location: ' . APP_URL . '/student/certificate_request.php'); exit;
        }
        if (CertificateModel::hasActiveRequest($sid)) {
            Flash::set('warning', 'You already have an active certificate request.');
            header('Location: ' . APP_URL . '/student/certificate_request.php'); exit;
        }

        // Ensure folder exists and is writable
        if (!is_dir(RECEIPT_UPLOAD_PATH)) {
            mkdir(RECEIPT_UPLOAD_PATH, 0775, true);
        }

        $receiptFilename = null;

        // ── Option A: Camera capture (base64) ─────────────────
        $cameraData = $_POST['camera_data'] ?? '';
        if (!empty($cameraData) && strpos($cameraData, 'base64,') !== false) {
            $b64  = substr($cameraData, strpos($cameraData, 'base64,') + 7);
            $b64  = preg_replace('/\s+/', '', $b64); // strip any whitespace
            $data = base64_decode($b64, true);
            if ($data !== false && strlen($data) > 500) {
                $fname = 'receipt_' . $sid . '_' . time() . '_cam.jpg';
                $dest  = RECEIPT_UPLOAD_PATH . $fname;
                if (file_put_contents($dest, $data) !== false) {
                    $receiptFilename = $fname;
                }
            }
        }

        // ── Option B: File upload ──────────────────────────────
        if (!$receiptFilename) {
            $file = $_FILES['receipt'] ?? null;
            if ($file && isset($file['error'])) {
                if ($file['error'] === UPLOAD_ERR_OK) {
                    $receiptFilename = saveReceiptUpload($file, $sid);
                } elseif ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
                    Flash::set('error', 'File is too large. Maximum allowed size is 5 MB.');
                    header('Location: ' . APP_URL . '/student/certificate_request.php'); exit;
                }
            }
        }

        if (!$receiptFilename) {
            Flash::set('error', 'Receipt not saved. Please use "Upload File" and select a JPG, PNG, or PDF under 5 MB.');
            header('Location: ' . APP_URL . '/student/certificate_request.php'); exit;
        }

        $newId = CertificateModel::createRequest($sid, $receiptFilename);
        AuditLog::write(Auth::id(), 'REQUEST_CERTIFICATE', 'certificates', $newId);
        Flash::set('success', 'Certificate request submitted successfully! The admin will review your receipt.');
        header('Location: ' . APP_URL . '/student/certificate_request.php'); exit;
    }

    // ── Re-upload receipt ──────────────────────────────────────
    if ($action === 'reupload') {
        $certId = (int) $_POST['cert_id'];
        if (!is_dir(RECEIPT_UPLOAD_PATH)) mkdir(RECEIPT_UPLOAD_PATH, 0775, true);

        $receiptFilename = null;
        $cameraData = $_POST['camera_data_re'] ?? '';
        if (!empty($cameraData) && strpos($cameraData, 'base64,') !== false) {
            $b64  = substr($cameraData, strpos($cameraData, 'base64,') + 7);
            $b64  = preg_replace('/\s+/', '', $b64);
            $data = base64_decode($b64, true);
            if ($data !== false && strlen($data) > 500) {
                $fname = 'receipt_' . $sid . '_' . time() . '_cam.jpg';
                if (file_put_contents(RECEIPT_UPLOAD_PATH . $fname, $data) !== false) {
                    $receiptFilename = $fname;
                }
            }
        }
        if (!$receiptFilename) {
            $file = $_FILES['receipt_re'] ?? null;
            if ($file && isset($file['error']) && $file['error'] === UPLOAD_ERR_OK) {
                $receiptFilename = saveReceiptUpload($file, $sid);
            }
        }
        if ($receiptFilename) {
            CertificateModel::updateReceipt($certId, $receiptFilename);
            AuditLog::write(Auth::id(), 'REUPLOAD_RECEIPT', 'certificates', $certId);
            Flash::set('success', 'Receipt updated successfully.');
        } else {
            Flash::set('error', 'Upload failed. Use JPG, PNG, or PDF — max 5 MB.');
        }
        header('Location: ' . APP_URL . '/student/certificate_request.php'); exit;
    }
}

// ── Page data ─────────────────────────────────────────────────
$testStatus  = MedicalModel::latestStatusByStudent($sid);
$passedCount = count(array_filter($testStatus, fn($v) => $v && $v['result'] === 'Passed'));
$allRequests = CertificateModel::byStudent($sid);
$latestCert  = $allRequests[0] ?? null;
$canRequest  = $isEligible && (!$latestCert || $latestCert['status'] === 'Rejected');

require_once dirname(__DIR__, 2) . '/app/views/layouts/student_header.php';
?>

<!-- Eligibility banner -->
<div class="mb-4 p-4 rounded-3"
     style="background:<?= $isEligible
       ? 'linear-gradient(135deg,#1a7a4a,#198754)'
       : 'linear-gradient(135deg,#7c4200,#fd7e14)' ?>;color:#fff">
  <div class="d-flex align-items-center gap-3">
    <i class="bi <?= $isEligible ? 'bi-patch-check-fill' : 'bi-exclamation-triangle-fill' ?> fs-2"></i>
    <div>
      <h5 class="mb-1">
        <?= $isEligible ? 'You are eligible for a medical certificate!' : 'Not yet eligible' ?>
      </h5>
      <p class="mb-0" style="font-size:.88rem;opacity:.85">
        <?php if ($canRequest && $latestCert && $latestCert['status'] === 'Rejected'): ?>
          Your previous request was rejected. Upload a correct receipt and re-submit below.
        <?php elseif ($isEligible): ?>
          All 5 tests passed. Attach your payment receipt and submit your request.
        <?php else: ?>
          <?= 5 - $passedCount ?> more test(s) needed before you can apply.
        <?php endif; ?>
      </p>
    </div>
  </div>
</div>

<div class="row g-4">

  <!-- ── Left: Form or status ── -->
  <div class="col-lg-7">
    <div class="mers-card">
      <div class="mers-card-head">
        <span>
          <i class="bi bi-file-earmark-plus me-2 text-primary"></i>
          <?= $canRequest ? 'Submit Certificate Request' : 'Request Status' ?>
        </span>
      </div>
      <div class="mers-card-body">

        <?php if ($canRequest): ?>

        <!-- Show rejection notice if this is a re-submission after Rejection -->
        <?php if ($latestCert && $latestCert['status'] === 'Rejected'): ?>
        <div class="alert alert-danger d-flex gap-3 align-items-start mb-3"
             style="border-radius:10px;font-size:.87rem">
          <i class="bi bi-x-circle-fill fs-4 flex-shrink-0 mt-1"></i>
          <div>
            <strong>Your previous request was rejected.</strong><br>
            <?php if ($latestCert['remarks']): ?>
              <span class="text-muted">Reason: <em><?= e($latestCert['remarks']) ?></em></span><br>
            <?php endif; ?>
            Please upload a valid payment receipt and submit a new request below.
          </div>
        </div>
        <?php endif; ?>

        <!-- Requirements -->
        <div class="p-3 rounded-3 mb-3"
             style="background:#fffbeb;border:1.5px solid #fcd34d;font-size:.83rem">
          <div style="font-weight:700;color:#92400e;margin-bottom:4px">
            <i class="bi bi-receipt me-1"></i>Receipt must show:
          </div>
          <div class="row" style="color:#78350f;line-height:2">
            <div class="col-6">
              <i class="bi bi-check2 text-warning me-1"></i>Your full name<br>
              <i class="bi bi-check2 text-warning me-1"></i>Amount paid
            </div>
            <div class="col-6">
              <i class="bi bi-check2 text-warning me-1"></i>Clinic name<br>
              <i class="bi bi-check2 text-warning me-1"></i>Date of payment
            </div>
          </div>
        </div>

        <!-- ════════════════════════════════════
             THE FORM — enctype multipart required
             ════════════════════════════════════ -->
        <form method="POST" enctype="multipart/form-data"
              id="requestForm" novalidate>
          <?= csrfInput() ?>
          <input type="hidden" name="_action"     value="submit">
          <!-- Camera data stored here as base64 -->
          <input type="hidden" name="camera_data" id="cameraDataInput" value="">

          <!-- ── Method chooser ── -->
          <div class="mb-3">
            <label class="form-label fw-semibold mb-2">
              Attach Receipt <span class="text-danger">*</span>
            </label>

            <div class="d-flex gap-2 mb-3">
              <button type="button" id="btnCamMode"
                      class="method-btn method-active"
                      onclick="setMode('camera')">
                <i class="bi bi-camera-fill"
                   style="font-size:1.6rem;display:block;margin-bottom:4px"></i>
                <strong>Take Photo</strong><br>
                <small style="opacity:.65;font-size:.76rem">Use camera</small>
              </button>
              <button type="button" id="btnFileMode"
                      class="method-btn"
                      onclick="setMode('file')">
                <i class="bi bi-cloud-upload-fill"
                   style="font-size:1.6rem;display:block;margin-bottom:4px"></i>
                <strong>Upload File</strong><br>
                <small style="opacity:.65;font-size:.76rem">JPG, PNG, PDF</small>
              </button>
            </div>

            <!-- ═════════════ CAMERA PANEL ═════════════ -->
            <div id="camPanel">

              <!-- Viewfinder box -->
              <div id="camBox"
                   class="rounded-3 overflow-hidden mb-2"
                   style="background:#111827;min-height:200px;
                          display:flex;align-items:center;
                          justify-content:center;position:relative">

                <!-- Idle -->
                <div id="camIdle" class="text-center p-4 text-white">
                  <i class="bi bi-camera-fill"
                     style="font-size:2.5rem;opacity:.35;display:block;margin-bottom:10px"></i>
                  <p style="opacity:.55;font-size:.88rem;margin-bottom:12px">
                    Camera is off
                  </p>
                  <button type="button" class="btn btn-light btn-sm px-4"
                          onclick="startCam()">
                    <i class="bi bi-camera-fill me-1"></i>Start Camera
                  </button>
                </div>

                <!-- Live video -->
                <video id="camVideo" autoplay playsinline muted
                       style="display:none;width:100%;
                              max-height:280px;object-fit:cover"></video>

                <!-- Captured still -->
                <img id="camStill" src="" alt="Captured"
                     style="display:none;width:100%;
                            max-height:280px;object-fit:contain;background:#000">
              </div>

              <!-- Buttons (hidden until camera starts) -->
              <div id="camBtns" style="display:none" class="d-flex gap-2 mb-1">
                <button type="button" id="btnCapture"
                        class="btn btn-primary flex-fill"
                        onclick="doCapture()">
                  <i class="bi bi-camera-fill me-1"></i>Capture Photo
                </button>
                <button type="button" id="btnRetake"
                        class="btn btn-outline-secondary"
                        style="display:none"
                        onclick="doRetake()">
                  <i class="bi bi-arrow-counterclockwise me-1"></i>Retake
                </button>
                <button type="button"
                        class="btn btn-outline-danger"
                        onclick="stopCam()">
                  <i class="bi bi-x-lg"></i>
                </button>
              </div>

              <!-- Capture confirmation -->
              <div id="camOk"
                   class="alert alert-success py-2 mb-0"
                   style="display:none;font-size:.85rem">
                <i class="bi bi-check-circle-fill me-1"></i>
                Photo captured and ready.
                Click <strong>Retake</strong> if the image is unclear.
              </div>

              <!-- Camera not available notice -->
              <div id="camErr"
                   class="alert alert-warning py-2 mb-0"
                   style="display:none;font-size:.84rem">
                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                Camera not available on this device.
                <a href="#" onclick="setMode('file');return false"
                   class="alert-link">Use Upload File instead.</a>
              </div>
            </div>

            <!-- ═════════════ FILE PANEL ═════════════ -->
            <div id="filePanel" style="display:none">
              <div id="dropArea" class="drop-area"
                   onclick="document.getElementById('receiptFile').click()"
                   ondragover="event.preventDefault();this.classList.add('drag-on')"
                   ondragleave="this.classList.remove('drag-on')"
                   ondrop="handleDrop(event)">
                <i class="bi bi-cloud-upload-fill"
                   style="font-size:2rem;opacity:.5;color:#1b6ca8;
                          display:block;margin-bottom:8px"></i>
                <strong style="font-size:.9rem">Click to browse</strong>
                <span style="font-size:.82rem;color:#6b7a90"> or drag & drop</span><br>
                <small style="color:#9ca3af">JPG · PNG · PDF — max 5 MB</small>
              </div>

              <!-- Hidden actual file input -->
              <input type="file" name="receipt" id="receiptFile"
                     accept=".jpg,.jpeg,.png,.pdf"
                     style="display:none"
                     onchange="handleFileChosen(this)">

              <!-- File preview -->
              <div id="filePreview" style="display:none;margin-top:10px">
                <img id="imgPreview" src="" alt=""
                     class="rounded-3 w-100"
                     style="max-height:220px;object-fit:contain;
                            border:1.5px solid #e2e8f0;display:none">
                <div id="pdfPreview"
                     class="text-center py-4 rounded-3"
                     style="background:#f8fafc;
                            border:1.5px solid #e2e8f0;display:none">
                  <i class="bi bi-file-earmark-pdf-fill text-danger"
                     style="font-size:2.8rem;display:block;margin-bottom:6px"></i>
                  <span id="pdfNameTxt"
                        style="font-size:.84rem;color:#6b7a90"></span>
                </div>
                <div class="alert alert-success d-flex align-items-center
                            gap-2 mt-2 mb-0 py-2"
                     style="font-size:.85rem">
                  <i class="bi bi-check-circle-fill"></i>
                  <span id="fileOkTxt">File ready to submit.</span>
                </div>
              </div>
            </div>

          </div><!-- /attach section -->

          <!-- Student summary -->
          <div class="p-3 rounded-3 mb-3"
               style="background:#f8fafc;border:1px solid #e2e8f0;
                      font-size:.86rem;line-height:2.1">
            <div><strong>Student:</strong>
              <?= e($student['first_name'].' '.$student['last_name']) ?>
            </div>
            <div><strong>ID:</strong> <?= e($student['student_code']) ?></div>
            <div><strong>Course:</strong> <?= e($student['course']) ?></div>
            <div><strong>Date:</strong> <?= date('F d, Y') ?></div>
          </div>

          <button type="submit" id="submitBtn"
                  class="btn btn-success w-100 fw-bold" disabled
                  style="padding:14px;font-size:.97rem">
            <i class="bi bi-send-check-fill me-2"></i>Submit Certificate Request
          </button>
          <p id="submitHint" class="text-center text-muted mt-2 mb-0"
             style="font-size:.78rem">
            Attach your receipt above to enable this button
          </p>
        </form>

        <?php elseif ($latestCert && !$canRequest): ?>
        <!-- ══════════════════════════════════════
             CURRENT REQUEST STATUS
             ══════════════════════════════════════ -->
        <?php
        $scfg = [
          'Pending'  => ['bi-hourglass-split',   '#fd7e14','#fff8e6',
                         'Your request and receipt are under review.'],
          'Approved' => ['bi-check-circle-fill', '#198754','#e6faf0',
                         'Receipt verified! Certificate is being prepared.'],
          'Released' => ['bi-patch-check-fill',  '#1b6ca8','#e8f4ff',
                         'Your certificate is ready. Download below.'],
          'Rejected' => ['bi-x-circle-fill',     '#dc3545','#fef2f2',
                         'Request not approved. See remarks and resubmit.'],
        ];
        [$si,$sc,$sbg,$smsg] = $scfg[$latestCert['status']] ?? $scfg['Pending'];
        ?>
        <div class="text-center p-4 rounded-3 mb-3"
             style="background:<?= $sbg ?>;border:1px solid #e2e8f0">
          <i class="bi <?= $si ?> d-block mb-2"
             style="font-size:3rem;color:<?= $sc ?>"></i>
          <h5 class="mb-1" style="color:<?= $sc ?>">
            <?= e($latestCert['status']) ?>
          </h5>
          <p class="text-muted mb-2" style="font-size:.86rem"><?= $smsg ?></p>
          <small class="text-muted d-block">
            Submitted: <?= fmtDateTime($latestCert['request_date']) ?>
          </small>
          <?php if ($latestCert['approval_date']): ?>
          <small class="text-muted d-block">
            Processed: <?= fmtDate($latestCert['approval_date']) ?>
          </small>
          <?php endif; ?>
          <?php if ($latestCert['remarks']): ?>
          <div class="mt-3 p-2 rounded-2 text-start"
               style="background:rgba(0,0,0,.05);font-size:.83rem">
            <strong>Admin Remarks:</strong><br>
            <?= e($latestCert['remarks']) ?>
          </div>
          <?php endif; ?>
        </div>

        <!-- Submitted receipt preview -->
        <?php $rp = $latestCert['receipt_path'] ?? null; ?>
        <?php if ($rp): ?>
        <div class="p-3 rounded-3 mb-3"
             style="background:#f8fafc;border:1px solid #e2e8f0">
          <div class="fw-semibold mb-2"
               style="font-size:.83rem;color:#6b7a90">
            <i class="bi bi-receipt me-1"></i>Your Submitted Receipt:
          </div>
          <?php
          $rExt = strtolower(pathinfo($rp, PATHINFO_EXTENSION));
          $rUrl = RECEIPT_WEB_PATH . rawurlencode($rp);
          ?>
          <?php if (in_array($rExt, ['jpg','jpeg','png'])): ?>
            <img src="<?= $rUrl ?>" alt="Receipt"
                 class="rounded-3 w-100"
                 style="max-height:200px;object-fit:contain;
                        border:1px solid #e2e8f0">
          <?php else: ?>
            <a href="<?= $rUrl ?>" target="_blank"
               class="btn btn-sm btn-outline-secondary">
              <i class="bi bi-file-earmark-pdf me-1"></i>View PDF Receipt
            </a>
          <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- Download (Released) -->
        <?php if (($latestCert['file_path']??null) && $latestCert['status']==='Released'): ?>
        <a href="<?= CERT_WEB_PATH.rawurlencode($latestCert['file_path']) ?>"
           target="_blank" class="btn btn-primary w-100 fw-bold mb-3">
          <i class="bi bi-download me-2"></i>Download My Certificate
        </a>
        <?php endif; ?>

        <!-- Re-upload (Pending / Rejected) -->
        <?php if (in_array($latestCert['status'], ['Pending','Rejected'])): ?>
        <div style="border:2px dashed #e2e8f0;border-radius:12px;padding:16px">
          <div class="fw-semibold mb-2"
               style="font-size:.84rem;color:#6b7a90">
            <i class="bi bi-arrow-repeat text-warning me-1"></i>
            Replace Receipt
          </div>
          <div class="d-flex gap-2 mb-2">
            <button type="button" id="reBtnCam"
                    class="method-btn method-sm method-active"
                    onclick="setReMode('camera')">
              <i class="bi bi-camera-fill me-1"></i>Camera
            </button>
            <button type="button" id="reBtnFile"
                    class="method-btn method-sm"
                    onclick="setReMode('file')">
              <i class="bi bi-upload me-1"></i>Upload File
            </button>
          </div>

          <form method="POST" enctype="multipart/form-data"
                id="reForm" novalidate>
            <?= csrfInput() ?>
            <input type="hidden" name="_action"        value="reupload">
            <input type="hidden" name="cert_id"        value="<?= $latestCert['id'] ?>">
            <input type="hidden" name="camera_data_re" id="reCamInput" value="">

            <!-- Re-upload camera -->
            <div id="reCamPanel">
              <div id="reCamBox"
                   class="rounded-3 overflow-hidden mb-2"
                   style="background:#111827;min-height:140px;
                          display:flex;align-items:center;
                          justify-content:center">
                <div id="reCamIdle" class="text-center p-3 text-white">
                  <i class="bi bi-camera"
                     style="font-size:2rem;opacity:.35;display:block;margin-bottom:8px"></i>
                  <button type="button" class="btn btn-light btn-sm"
                          onclick="startReCam()">
                    <i class="bi bi-camera-fill me-1"></i>Start Camera
                  </button>
                </div>
                <video id="reCamVideo" autoplay playsinline muted
                       style="display:none;width:100%;
                              max-height:160px;object-fit:cover"></video>
                <img id="reCamStill" src="" alt=""
                     style="display:none;width:100%;
                            max-height:160px;object-fit:contain;background:#000">
              </div>
              <div id="reCamBtns" style="display:none" class="d-flex gap-2 mb-1">
                <button type="button" id="reBtnCapture"
                        class="btn btn-primary btn-sm flex-fill"
                        onclick="doReCapture()">
                  <i class="bi bi-camera-fill me-1"></i>Capture
                </button>
                <button type="button" id="reBtnRetake"
                        class="btn btn-outline-secondary btn-sm"
                        style="display:none"
                        onclick="doReRetake()">
                  <i class="bi bi-arrow-counterclockwise me-1"></i>Retake
                </button>
                <button type="button"
                        class="btn btn-outline-danger btn-sm"
                        onclick="stopReCam()">
                  <i class="bi bi-x-lg"></i>
                </button>
              </div>
              <div id="reCamOk"
                   class="alert alert-success py-1 mb-0"
                   style="display:none;font-size:.82rem">
                <i class="bi bi-check-circle-fill me-1"></i>Photo captured.
              </div>
            </div>

            <!-- Re-upload file -->
            <div id="reFilePanel" style="display:none">
              <input type="file" name="receipt_re" id="reFileInput"
                     accept=".jpg,.jpeg,.png,.pdf"
                     style="display:none"
                     onchange="handleReFile(this)">
              <div class="drop-area" style="padding:12px;font-size:.84rem"
                   onclick="document.getElementById('reFileInput').click()">
                <i class="bi bi-upload me-1"></i>Click to choose file
              </div>
              <div id="reFileOk" style="display:none;margin-top:6px"
                   class="alert alert-success py-1 mb-0"
                   style="font-size:.82rem">
                <i class="bi bi-check-circle-fill me-1"></i>
                <span id="reFileNameTxt"></span>
              </div>
            </div>

            <button type="submit" id="reSubmitBtn"
                    class="btn btn-warning w-100 fw-bold mt-2" disabled
                    style="font-size:.9rem">
              <i class="bi bi-upload me-1"></i>Replace My Receipt
            </button>
          </form>
        </div>
        <?php endif; ?>

        <?php else: ?>
        <div class="text-center py-5 text-muted">
          <i class="bi bi-lock-fill fs-2 d-block mb-2 opacity-25"></i>
          <p class="mb-1">Complete all 5 required tests to unlock this.</p>
          <small><?= 5-$passedCount ?> test(s) remaining</small>
        </div>
        <?php endif; ?>

      </div>
    </div>
  </div>

  <!-- ── Right: Test checklist ── -->
  <div class="col-lg-5">
    <div class="mers-card">
      <div class="mers-card-head">
        <span><i class="bi bi-list-check me-2 text-success"></i>
          Test Requirements
        </span>
      </div>
      <div class="mers-card-body">
        <?php foreach (REQUIRED_TESTS as $t):
          $ts     = $testStatus[$t];
          $passed = ($ts['result']??null)==='Passed';
        ?>
        <div class="d-flex align-items-center gap-3 py-2 border-bottom">
          <div style="width:28px;height:28px;border-radius:50%;flex-shrink:0;
               background:<?= $passed?'#e6faf0':'#f8fafc' ?>;
               border:2px solid <?= $passed?'#86efac':'#e2e8f0' ?>;
               display:flex;align-items:center;justify-content:center">
            <i class="bi <?= $passed?'bi-check text-success':'bi-dash text-secondary' ?>"></i>
          </div>
          <div class="flex-grow-1">
            <div style="font-size:.88rem;font-weight:<?= $passed?'600':'400' ?>">
              <?= e($t) ?>
            </div>
            <?php if ($ts): ?>
            <div style="font-size:.74rem;color:var(--muted)">
              <?= fmtDate($ts['test_date']) ?>
            </div>
            <?php endif; ?>
          </div>
          <?= resultBadge($ts['result']??null) ?>
        </div>
        <?php endforeach; ?>
        <div class="mt-4">
          <div class="d-flex justify-content-between mb-1">
            <small class="text-muted">Progress</small>
            <small class="text-muted"><?= $passedCount ?>/5 passed</small>
          </div>
          <div class="progress" style="height:8px;border-radius:4px">
            <div class="progress-bar bg-success"
                 style="width:<?= ($passedCount/5)*100 ?>%"></div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>

<!-- History table -->
<?php if (count($allRequests)>1): ?>
<div class="mers-card mt-4">
  <div class="mers-card-head">
    <span><i class="bi bi-clock-history me-2 text-muted"></i>Request History</span>
  </div>
  <table class="table table-hover mers-table mb-0">
    <thead><tr>
      <th class="ps-3">Submitted</th><th>Status</th>
      <th>Processed</th><th>Receipt</th><th>Remarks</th>
    </tr></thead>
    <tbody>
    <?php foreach ($allRequests as $hr): ?>
    <tr>
      <td class="ps-3" style="font-size:.86rem">
        <?= fmtDateTime($hr['request_date']) ?>
      </td>
      <td><?= certBadge($hr['status']) ?></td>
      <td style="font-size:.85rem">
        <?= $hr['approval_date'] ? fmtDate($hr['approval_date']) : '—' ?>
      </td>
      <td>
        <?php $hrp = $hr['receipt_path']??null; ?>
        <?php if ($hrp): ?>
          <a href="<?= RECEIPT_WEB_PATH.rawurlencode($hrp) ?>"
             target="_blank"
             class="btn btn-xs btn-sm btn-outline-secondary py-0 px-2">
            <i class="bi bi-eye me-1"></i>View
          </a>
        <?php else: ?>
          <span class="text-muted" style="font-size:.8rem">—</span>
        <?php endif; ?>
      </td>
      <td style="font-size:.84rem;color:var(--muted)">
        <?= e($hr['remarks']??'—') ?>
      </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>

<style>
.method-btn {
  flex:1; padding:14px 10px; cursor:pointer;
  border:2px solid #e2e8f0; border-radius:12px;
  background:#f8fafc; text-align:center;
  color:#6b7a90; transition:all .18s; line-height:1.5;
}
.method-btn:hover   { border-color:#1b6ca8; color:#1b6ca8; background:#e8f4ff; }
.method-active      { border-color:#1b6ca8; color:#1b6ca8; background:#e8f4ff !important; }
.method-sm          { flex:none; padding:8px 16px; font-size:.84rem; }
.drop-area {
  border:2px dashed #c9a84c; border-radius:10px;
  background:rgba(201,168,76,.04); padding:28px;
  text-align:center; cursor:pointer; transition:all .18s;
}
.drop-area:hover, .drop-area.drag-on {
  border-color:#1b6ca8; background:#e8f4ff;
}
</style>

<script>
// ═══════════════════════════════════════════════════════════
//  HELPERS
// ═══════════════════════════════════════════════════════════
function $$(id)  { return document.getElementById(id); }
function show(id){ const e=$$( id); if(e) e.style.display=''; }
function hide(id){ const e=$$(id); if(e) e.style.display='none'; }
function stopStream(s){ if(s) s.getTracks().forEach(t=>t.stop()); }

// Enable/disable the submit button
function setReady(ready) {
  const btn  = $$('submitBtn');
  const hint = $$('submitHint');
  if (btn)  btn.disabled       = !ready;
  if (hint) hint.style.display = ready ? 'none' : 'block';
}

// ═══════════════════════════════════════════════════════════
//  MAIN FORM — mode switcher
// ═══════════════════════════════════════════════════════════
let mainStream = null;

function setMode(mode) {
  $$('btnCamMode').classList.toggle('method-active', mode==='camera');
  $$('btnFileMode').classList.toggle('method-active', mode==='file');
  $$('camPanel').style.display  = mode==='camera' ? 'block':'none';
  $$('filePanel').style.display = mode==='file'   ? 'block':'none';
  // Clear any previous data when switching
  $$('cameraDataInput').value = '';
  const fi = $$('receiptFile');
  if (fi) fi.value = '';
  hide('filePreview');
  setReady(false);
}

// ── Camera ──────────────────────────────────────────────────
async function startCam() {
  hide('camErr');
  try {
    mainStream = await navigator.mediaDevices.getUserMedia({
      video: { facingMode:{ideal:'environment'}, width:{ideal:1280} },
      audio: false
    });
    $$('camVideo').srcObject = mainStream;
    show('camVideo');
    hide('camIdle');
    hide('camStill');
    hide('camOk');
    show('camBtns');
    show('btnCapture');
    hide('btnRetake');
    $$('cameraDataInput').value = '';
    setReady(false);
  } catch(e) {
    show('camErr');
  }
}

function doCapture() {
  const v = $$('camVideo');
  const c = document.createElement('canvas');
  // *** KEY FIX: resize to max 800px wide to keep payload small ***
  const MAX = 800;
  const ratio = Math.min(1, MAX / (v.videoWidth || 640));
  c.width  = Math.round((v.videoWidth  || 640) * ratio);
  c.height = Math.round((v.videoHeight || 480) * ratio);
  c.getContext('2d').drawImage(v, 0, 0, c.width, c.height);
  // Quality 0.75 gives ~50-150 KB for a typical receipt photo
  const dataUrl = c.toDataURL('image/jpeg', 0.75);

  $$('cameraDataInput').value = dataUrl;
  $$('camStill').src          = dataUrl;
  show('camStill');
  hide('camVideo');
  hide('btnCapture');
  show('btnRetake');
  show('camOk');
  stopStream(mainStream);
  setReady(true);
}

function doRetake() {
  $$('cameraDataInput').value = '';
  hide('camStill');
  hide('camOk');
  hide('btnRetake');
  setReady(false);
  startCam();
}

function stopCam() {
  stopStream(mainStream);
  hide('camVideo');
  hide('camBtns');
  // Only show idle if we don't already have a captured photo
  if (!$$('cameraDataInput').value) {
    hide('camStill');
    hide('camOk');
    show('camIdle');
    setReady(false);
  }
}

// ── File upload ─────────────────────────────────────────────
function handleFileChosen(input) {
  const file = input.files[0];
  if (!file) return;
  show('filePreview');
  const ext = file.name.split('.').pop().toLowerCase();
  hide('imgPreview');
  hide('pdfPreview');
  if (['jpg','jpeg','png'].includes(ext)) {
    const r = new FileReader();
    r.onload = e => {
      $$('imgPreview').src = e.target.result;
      show('imgPreview');
    };
    r.readAsDataURL(file);
  } else {
    $$('pdfNameTxt').textContent = file.name;
    show('pdfPreview');
  }
  $$('fileOkTxt').textContent =
    '"' + file.name + '"  —  ' + (file.size/1024).toFixed(0) + ' KB';
  setReady(true);
}

function handleDrop(e) {
  e.preventDefault();
  $$('dropArea').classList.remove('drag-on');
  if (e.dataTransfer.files.length) {
    const dt = new DataTransfer();
    dt.items.add(e.dataTransfer.files[0]);
    $$('receiptFile').files = dt.files;
    handleFileChosen($$('receiptFile'));
  }
}

// ═══════════════════════════════════════════════════════════
//  RE-UPLOAD FORM
// ═══════════════════════════════════════════════════════════
let reStream = null;

function setReMode(mode) {
  $$('reBtnCam').classList.toggle('method-active',  mode==='camera');
  $$('reBtnFile').classList.toggle('method-active', mode==='file');
  $$('reCamPanel').style.display  = mode==='camera' ? 'block':'none';
  $$('reFilePanel').style.display = mode==='file'   ? 'block':'none';
  $$('reCamInput').value = '';
  $$('reSubmitBtn').disabled = true;
}

async function startReCam() {
  try {
    reStream = await navigator.mediaDevices.getUserMedia({
      video:{facingMode:{ideal:'environment'}}, audio:false
    });
    $$('reCamVideo').srcObject = reStream;
    show('reCamVideo');
    hide('reCamIdle');
    hide('reCamStill');
    hide('reCamOk');
    show('reCamBtns');
    show('reBtnCapture');
    hide('reBtnRetake');
    $$('reCamInput').value = '';
    $$('reSubmitBtn').disabled = true;
  } catch {
    alert('Camera unavailable. Switching to file upload.');
    setReMode('file');
  }
}

function doReCapture() {
  const v = $$('reCamVideo');
  const c = document.createElement('canvas');
  const MAX = 800;
  const ratio = Math.min(1, MAX/(v.videoWidth||640));
  c.width  = Math.round((v.videoWidth ||640)*ratio);
  c.height = Math.round((v.videoHeight||480)*ratio);
  c.getContext('2d').drawImage(v,0,0,c.width,c.height);
  const dataUrl = c.toDataURL('image/jpeg', 0.75);
  $$('reCamInput').value  = dataUrl;
  $$('reCamStill').src    = dataUrl;
  show('reCamStill');
  hide('reCamVideo');
  hide('reBtnCapture');
  show('reBtnRetake');
  show('reCamOk');
  stopStream(reStream);
  $$('reSubmitBtn').disabled = false;
}

function doReRetake() {
  $$('reCamInput').value = '';
  hide('reCamStill');
  hide('reCamOk');
  hide('reBtnRetake');
  $$('reSubmitBtn').disabled = true;
  startReCam();
}

function stopReCam() {
  stopStream(reStream);
  hide('reCamVideo');
  hide('reCamBtns');
  if (!$$('reCamInput').value) {
    show('reCamIdle');
    $$('reSubmitBtn').disabled = true;
  }
}

function handleReFile(input) {
  const file = input.files[0];
  if (!file) return;
  $$('reFileNameTxt').textContent =
    '"' + file.name + '" — ' + (file.size/1024).toFixed(0) + ' KB — ready';
  show('reFileOk');
  $$('reSubmitBtn').disabled = false;
}

// ═══════════════════════════════════════════════════════════
//  INIT
// ═══════════════════════════════════════════════════════════
document.addEventListener('DOMContentLoaded', function() {
  if ($$('btnCamMode')) setMode('camera');
  if ($$('reBtnCam'))   setReMode('camera');
});
</script>

<?php require_once dirname(__DIR__, 2) . '/app/views/layouts/student_footer.php'; ?>
