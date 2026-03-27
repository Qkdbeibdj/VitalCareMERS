<?php
// =============================================================
//  public/admin/medical_records.php  —  Encode & Manage Test Results
// =============================================================
require_once dirname(__DIR__, 2) . '/app/core/Bootstrap.php';
Auth::requireAdmin();

$pageTitle       = 'Test Results';
$filterStudentId = (int)   ($_GET['student_id'] ?? 0);
$filterCourse    = trim(    $_GET['course']      ?? '');
$searchQuery     = trim(    $_GET['search']      ?? '');

// ── Handle POST ───────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::verifyToken();
    $action = $_POST['_action'] ?? '';

    if ($action === 'save') {
        $testType = $_POST['test_type'] ?? '';

        $details = [];
        switch ($testType) {
            case 'General Check-up':
                $details = [
                    'bp'                    => trim($_POST['bp']                    ?? ''),
                    'hr'                    => trim($_POST['hr']                    ?? ''),
                    'rr'                    => trim($_POST['rr']                    ?? ''),
                    'o2_sat'                => trim($_POST['o2_sat']                ?? ''),
                    'temperature'           => trim($_POST['temperature']           ?? ''),
                    'weight'                => trim($_POST['weight']                ?? ''),
                    'height'                => trim($_POST['height']                ?? ''),
                    'bmi'                   => trim($_POST['bmi']                   ?? ''),
                    'visual_acuity_od'      => trim($_POST['visual_acuity_od']      ?? ''),
                    'visual_acuity_os'      => trim($_POST['visual_acuity_os']      ?? ''),
                    'color_vision'          => $_POST['color_vision']               ?? '',
                    'subjective'            => trim($_POST['subjective']            ?? ''),
                    'past_history'          => $_POST['past_history']               ?? [],
                    'past_history_others'   => trim($_POST['past_history_others']   ?? ''),
                    'family_history'        => $_POST['family_history']             ?? [],
                    'family_history_others' => trim($_POST['family_history_others'] ?? ''),
                    'physical_exam'         => $_POST['physical_exam']              ?? [],
                    'physical_exam_others'  => trim($_POST['physical_exam_others']  ?? ''),
                ];
                break;

            case 'Blood Test':
                $details = [
                    'blood_type'  => $_POST['blood_type']  ?? '',
                    'hemoglobin'  => trim($_POST['hemoglobin']  ?? ''),
                    'hematocrit'  => trim($_POST['hematocrit']  ?? ''),
                    'wbc'         => trim($_POST['wbc']         ?? ''),
                    'platelet'    => trim($_POST['platelet']    ?? ''),
                    'rbc'         => trim($_POST['rbc']         ?? ''),
                    'fbs'         => trim($_POST['fbs']         ?? ''),
                    'creatinine'  => trim($_POST['creatinine']  ?? ''),
                    'uric_acid'   => trim($_POST['uric_acid']   ?? ''),
                    'cholesterol' => trim($_POST['cholesterol'] ?? ''),
                    'sgpt'        => trim($_POST['sgpt']        ?? ''),
                    'sgot'        => trim($_POST['sgot']        ?? ''),
                    'hbsag'       => $_POST['hbsag']            ?? '',
                ];
                break;

            case 'Chest X-ray':
                $details = [
                    'lungs_findings' => $_POST['lungs_findings'] ?? '',
                    'heart_findings' => $_POST['heart_findings'] ?? '',
                    'bones_findings' => $_POST['bones_findings'] ?? '',
                    'impression'     => trim($_POST['impression'] ?? ''),
                ];
                break;

            case 'Hearing Test':
                $details = [
                    'right_ear'      => $_POST['right_ear']      ?? '',
                    'left_ear'       => $_POST['left_ear']        ?? '',
                    'hearing_result' => $_POST['hearing_result']  ?? '',
                ];
                break;

            case 'Drug Test':
                $details = [
                    'thc_result'  => $_POST['thc_result']  ?? '',
                    'meth_result' => $_POST['meth_result']  ?? '',
                    'amp_result'  => $_POST['amp_result']   ?? '',
                    'coc_result'  => $_POST['coc_result']   ?? '',
                ];
                break;
        }

        $assessmentMap = ['passed'=>'Passed','failed'=>'Failed','conditional'=>'Pending'];
        $assessment    = $_POST['assessment'] ?? '';
        $result        = $assessmentMap[$assessment] ?? ($_POST['result'] ?? 'Pending');

        $data = [
            'student_id' => (int) $_POST['student_id'],
            'test_type'  => $testType,
            'result'     => $result,
            'test_date'  => $_POST['test_date'],
            'remarks'    => trim($_POST['remarks'] ?? ''),
            'details'    => $details,
        ];

        $recId = (int) ($_POST['record_id'] ?? 0);
        if ($recId) {
            $old = MedicalModel::findById($recId);
            MedicalModel::update($recId, $data, Auth::id());
            AuditLog::write(Auth::id(),'EDIT_MEDICAL_RECORD','medical_records',$recId,$old?:[],$data);
            Flash::set('success','Test result updated successfully.');
        } else {
            $existing = db()->prepare(
                'SELECT id FROM medical_records
                  WHERE student_id = ? AND test_type = ?
                  ORDER BY test_date DESC LIMIT 1'
            );
            $existing->execute([$data['student_id'], $data['test_type']]);
            $existingRow = $existing->fetch();

            if ($existingRow && !isset($_POST['force_new'])) {
                $existingId = $existingRow['id'];
                $old        = MedicalModel::findById($existingId);
                MedicalModel::update($existingId, $data, Auth::id());
                AuditLog::write(Auth::id(),'UPDATE_EXISTING_MEDICAL_RECORD','medical_records',
                                $existingId, $old ?: [], $data);
                Flash::set('success',
                    e($data['test_type']) . ' result updated for this student. ' .
                    '(Existing record was overwritten.)');
            } else {
                $newId = MedicalModel::create($data, Auth::id());
                AuditLog::write(Auth::id(),'ADD_MEDICAL_RECORD','medical_records',$newId,null,$data);
                Flash::set('success','Test result saved successfully.');
            }
        }
    }

    if ($action === 'delete') {
        $recId = (int) $_POST['record_id'];
        MedicalModel::delete($recId);
        AuditLog::write(Auth::id(),'DELETE_MEDICAL_RECORD','medical_records',$recId);
        Flash::set('warning','Record deleted.');
    }

    $qs = http_build_query(array_filter([
        'student_id' => $filterStudentId ?: null,
        'course'     => $filterCourse    ?: null,
        'search'     => $searchQuery     ?: null,
    ]));
    header('Location: '.APP_URL.'/admin/medical_records.php'.($qs ? "?$qs" : ''));
    exit;
}

// ── Fetch students (sorted A→Z) ───────────────────────────────
$allStudents = db()->query(
    'SELECT id, student_code, last_name, first_name, course
       FROM students
      ORDER BY last_name ASC, first_name ASC'
)->fetchAll();

// Course shortcuts map
$courseShortcodes = [
    'BSMT' => 'BS Marine Transportation',
    'BSME' => 'BS Marine Engineering',
];

// ── Build records query with all filters applied in SQL ───────
$where  = ['1=1'];
$params = [];

if ($filterStudentId) {
    $where[]  = 'mr.student_id = ?';
    $params[] = $filterStudentId;
}

if ($filterCourse) {
    $fullName = $courseShortcodes[$filterCourse] ?? '';
    if ($fullName) {
        $where[]  = 's.course LIKE ?';
        $params[] = '%' . str_replace('BS ', '', $fullName) . '%';
    } else {
        $where[]  = 's.course LIKE ?';
        $params[] = '%' . $filterCourse . '%';
    }
}

if ($searchQuery && !$filterStudentId) {
    $where[]  = '(s.last_name LIKE ? OR s.first_name LIKE ? OR s.student_code LIKE ?)';
    $like     = '%' . $searchQuery . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

$sql = '
    SELECT
        mr.id,
        mr.student_id,
        mr.test_type,
        mr.result,
        mr.test_date,
        mr.remarks,
        mr.details,
        CONCAT(s.last_name, \', \', s.first_name) AS student_name,
        s.student_code,
        s.course
    FROM medical_records mr
    JOIN students s ON s.id = mr.student_id
    WHERE ' . implode(' AND ', $where) . '
    ORDER BY s.last_name ASC, s.first_name ASC, mr.test_type ASC
';

$stmt = db()->prepare($sql);
$stmt->execute($params);
$records = $stmt->fetchAll();

$filterInfo = $filterStudentId ? StudentModel::findById($filterStudentId) : null;
$testStatus = $filterStudentId ? MedicalModel::latestStatusByStudent($filterStudentId) : [];
$isEligible = $filterStudentId ? StudentModel::isEligible($filterStudentId) : false;

require_once dirname(__DIR__, 2) . '/app/views/layouts/admin_header.php';
?>

<!-- ══════════════════════════════════════════════════
     FILTER BAR
     ══════════════════════════════════════════════════ -->
<div class="mers-card mb-4">
  <div class="mers-card-body py-3">
    <form method="GET" id="filterForm">
      <div class="row g-2 align-items-end">

        <div class="col-12 col-md-4" style="position:relative">
          <label class="form-label mb-1 fw-semibold" style="font-size:.8rem">
            <i class="bi bi-search me-1"></i>Search by Name or Student No.
          </label>
          <div class="input-group input-group-sm">
            <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
            <input type="text" name="search" id="searchInput" class="form-control"
                   placeholder="e.g. dela Cruz or 2024-00001"
                   value="<?= e($searchQuery) ?>" autocomplete="off">
            <?php if ($searchQuery): ?>
            <button type="button" class="btn btn-outline-secondary"
                    onclick="document.getElementById('searchInput').value='';filterForm.submit()">
              <i class="bi bi-x"></i>
            </button>
            <?php endif; ?>
          </div>
          <div id="searchSuggestions"
               style="position:absolute;z-index:999;background:#fff;
                      border:1px solid #e2e8f0;border-radius:8px;
                      box-shadow:0 4px 16px rgba(0,0,0,.1);
                      max-height:220px;overflow-y:auto;display:none;min-width:300px"></div>
        </div>

        <div class="col-6 col-md-4">
          <label class="form-label mb-1 fw-semibold" style="font-size:.8rem">
            <i class="bi bi-mortarboard me-1"></i>Filter by Course
          </label>
          <select name="course" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">— All Courses —</option>
            <?php foreach ($courseShortcodes as $code => $fullName): ?>
            <option value="<?= $code ?>" <?= $filterCourse === $code ? 'selected' : '' ?>>
              <?= $code ?> — <?= e(str_replace('BS ', '', $fullName)) ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-6 col-md-4 d-flex gap-2 justify-content-end">
          <?php if ($filterStudentId || $filterCourse || $searchQuery): ?>
          <a href="<?= APP_URL ?>/admin/medical_records.php" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-x-circle me-1"></i>Clear Filters
          </a>
          <?php endif; ?>
          <button type="button" class="btn btn-primary btn-sm" onclick="openTestModal()">
            <i class="bi bi-plus-circle-fill me-1"></i>Encode Result
          </button>
        </div>

      </div>

      <?php if ($filterCourse || $filterStudentId): ?>
      <div class="mt-2 d-flex gap-2 flex-wrap">
        <?php if ($filterCourse): ?>
        <span class="badge bg-primary">
          Course: <?= e($filterCourse) ?>
          <a href="?<?= http_build_query(['search'=>$searchQuery,'student_id'=>$filterStudentId]) ?>" class="text-white ms-1">×</a>
        </span>
        <?php endif; ?>
        <?php if ($filterStudentId && $filterInfo): ?>
        <span class="badge bg-info text-dark">
          Student: <?= e($filterInfo['last_name'].', '.$filterInfo['first_name']) ?>
          <a href="?<?= http_build_query(['search'=>$searchQuery,'course'=>$filterCourse]) ?>" class="text-dark ms-1">×</a>
        </span>
        <?php endif; ?>
      </div>
      <?php endif; ?>

    </form>
  </div>
</div>

<!-- ══════════════════════════════════════════════════
     PER-STUDENT TEST STATUS CARDS
     ══════════════════════════════════════════════════ -->
<?php
$testIcons = [
    'General Check-up' => 'bi-heart-pulse-fill',
    'Blood Test'       => 'bi-droplet-fill',
    'Drug Test'        => 'bi-capsule-pill',
    'Hearing Test'     => 'bi-ear-fill',
    'Chest X-ray'      => 'bi-lungs-fill',
];
?>
<?php if ($filterInfo): ?>
<div class="mers-card mb-4">
  <div class="mers-card-head">
    <span>
      <i class="bi bi-person-badge me-2 text-primary"></i>
      <strong><?= e($filterInfo['last_name'].', '.$filterInfo['first_name']) ?></strong>
      <code class="ms-2"><?= e($filterInfo['student_code']) ?></code>
      <small class="text-muted ms-2"><?= e($filterInfo['course']) ?></small>
    </span>
    <?= $isEligible
      ? '<span class="badge bg-success"><i class="bi bi-patch-check me-1"></i>Eligible</span>'
      : '<span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split me-1"></i>Incomplete</span>' ?>
  </div>
  <div class="mers-card-body">
    <div class="row g-2 flex-nowrap overflow-auto">
      <?php foreach (REQUIRED_TESTS as $test):
        $ts  = $testStatus[$test] ?? null;
        $res = $ts['result'] ?? null;
        $bg  = match($res) { 'Passed'=>'#e6faf0','Failed'=>'#fef2f2','Pending'=>'#fff8e6',default=>'#f8fafc' };
      ?>
      <div class="col" style="min-width:140px">
        <div class="text-center p-2 rounded-3"
             style="background:<?= $bg ?>;border:1px solid #e2e8f0;cursor:pointer;height:100%"
             onclick="openTestModal('<?= e($test) ?>')" title="Click to encode <?= e($test) ?>">
          <i class="bi <?= $testIcons[$test] ?? 'bi-clipboard2-pulse' ?> fs-4 d-block mb-1
             <?= match($res){'Passed'=>'text-success','Failed'=>'text-danger','Pending'=>'text-warning',default=>'text-secondary'} ?>"></i>
          <div style="font-size:.73rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= e($test) ?></div>
          <div style="font-size:.68rem;color:var(--muted)"><?= $ts ? fmtDate($ts['test_date']) : 'Not taken' ?></div>
          <?php if ($res): ?><div class="mt-1"><?= resultBadge($res) ?></div><?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- ══════════════════════════════════════════════════
     RECORDS TABLE — DataTables, no mers-datatable class
     ══════════════════════════════════════════════════ -->
<div class="mers-card">
  <div class="mers-card-body p-0">
    <table class="table table-hover mers-table mb-0" id="recordsTable">
      <thead>
        <tr>
          <?php if (!$filterStudentId): ?>
          <th class="ps-3">Student</th>
          <th>Course</th>
          <?php endif; ?>
          <th <?= $filterStudentId ? 'class="ps-3"' : '' ?>>Test Type</th>
          <th>Result</th>
          <th>Date</th>
          <th>Details</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php if (empty($records)): ?>
        <tr><td colspan="7" class="text-center text-muted py-4">No records found. Try a different filter.</td></tr>
      <?php else: ?>
        <?php foreach ($records as $r):
          $det = !empty($r['details']) ? json_decode($r['details'], true) : [];
        ?>
        <tr>
          <?php if (!$filterStudentId): ?>
          <td class="ps-3">
            <div style="font-weight:500;font-size:.88rem"><?= e($r['student_name']) ?></div>
            <small class="text-muted"><code><?= e($r['student_code']) ?></code></small>
          </td>
          <td style="font-size:.79rem;max-width:100px">
            <?php
            $sc = '';
            foreach ($courseShortcodes as $k => $v) {
                if (stripos($r['course'] ?? '', str_replace('BS ', '', $v)) !== false ||
                    stripos($r['course'] ?? '', $k) !== false) { $sc = $k; break; }
            }
            echo $sc ? "<span class='badge bg-secondary'>{$sc}</span>" : e($r['course'] ?? '');
            ?>
          </td>
          <?php endif; ?>
          <td <?= $filterStudentId ? 'class="ps-3"' : '' ?> style="font-weight:500;font-size:.88rem">
            <i class="bi <?= $testIcons[$r['test_type']] ?? 'bi-clipboard2-pulse' ?> me-1 text-primary"></i>
            <?= e($r['test_type']) ?>
          </td>
          <td><?= resultBadge($r['result']) ?></td>
          <td style="font-size:.85rem"><?= fmtDate($r['test_date']) ?></td>
          <td style="font-size:.82rem;max-width:200px;color:var(--muted)">
            <?= $det ? renderDetailsSummary($r['test_type'], $det)
                     : '<span class="text-muted">'.e($r['remarks'] ?: '—').'</span>' ?>
          </td>
          <td>
            <div class="d-flex gap-1">
              <button class="btn btn-sm btn-outline-info py-0 px-2"
                      onclick='openViewModal(<?= htmlspecialchars(json_encode($r), ENT_QUOTES) ?>)'
                      title="View details"><i class="bi bi-eye-fill"></i></button>
              <button class="btn btn-sm btn-outline-secondary py-0 px-2"
                      onclick='openEditModal(<?= htmlspecialchars(json_encode($r), ENT_QUOTES) ?>)'
                      title="Edit"><i class="bi bi-pencil-fill"></i></button>
              <form method="POST" class="d-inline" onsubmit="return confirmDelete('Delete this record?')">
                <?= csrfInput() ?>
                <input type="hidden" name="_action"   value="delete">
                <input type="hidden" name="record_id" value="<?= $r['id'] ?>">
                <button class="btn btn-sm btn-outline-danger py-0 px-2" type="submit">
                  <i class="bi bi-trash-fill"></i>
                </button>
              </form>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php
function renderDetailsSummary(string $type, array $d): string {
    $out = [];
    switch ($type) {
        case 'General Check-up':
            if (!empty($d['bp']))          $out[] = 'BP: '.$d['bp'];
            if (!empty($d['hr']))          $out[] = 'HR: '.$d['hr'];
            if (!empty($d['temperature'])) $out[] = 'Temp: '.$d['temperature'].'°C';
            if (!empty($d['weight']))      $out[] = $d['weight'].'kg';
            break;
        case 'Blood Test':
            if (!empty($d['blood_type']))  $out[] = 'Type: '.$d['blood_type'];
            if (!empty($d['hemoglobin']))  $out[] = 'Hgb: '.$d['hemoglobin'];
            if (!empty($d['hbsag']))       $out[] = 'HBsAg: '.$d['hbsag'];
            break;
        case 'Chest X-ray':
            if (!empty($d['lungs_findings'])) $out[] = 'Lungs: '.$d['lungs_findings'];
            if (!empty($d['heart_findings'])) $out[] = 'Heart: '.$d['heart_findings'];
            break;
        case 'Hearing Test':
            if (!empty($d['right_ear']))   $out[] = 'R: '.$d['right_ear'];
            if (!empty($d['left_ear']))    $out[] = 'L: '.$d['left_ear'];
            break;
        case 'Drug Test':
            if (!empty($d['thc_result']))  $out[] = 'THC: '.$d['thc_result'];
            if (!empty($d['meth_result'])) $out[] = 'Meth: '.$d['meth_result'];
            if (!empty($d['amp_result']))  $out[] = 'Amp: '.$d['amp_result'];
            if (!empty($d['coc_result']))  $out[] = 'Coc: '.$d['coc_result'];
            break;
    }
    return $out ? '<small>'.implode(' · ', array_map('htmlspecialchars', $out)).'</small>' : '—';
}
?>

<!-- ══════════════════════════════════════════════════════════
     ENCODE / EDIT MODAL
     ══════════════════════════════════════════════════════════ -->
<div class="modal fade" id="testModal" tabindex="-1">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <form method="POST" class="modal-content" id="testForm" novalidate>
      <?= csrfInput() ?>
      <input type="hidden" name="_action"      value="save">
      <input type="hidden" name="record_id"   id="rec_id"            value="">
      <!-- FIX: single authoritative assessment value copied from the
           active panel's select just before submit. Having multiple
           <select name="assessment"> in one form means PHP always reads
           the first one in the DOM (General Check-up's), ignoring the
           rest. This hidden field is the only one PHP will receive. -->
      <input type="hidden" name="assessment"  id="final_assessment"  value="">

      <div class="modal-header"
           style="background:linear-gradient(135deg,#0a1628,#112240);color:#fff;border:none">
        <h5 class="modal-title" id="testModalTitle">
          <i class="bi bi-clipboard2-pulse me-2" style="color:#c9a84c"></i>Encode Test Result
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <div class="row g-3 mb-4">
          <div class="col-md-7">
            <label class="form-label fw-semibold">Student <span class="text-danger">*</span></label>
            <select name="student_id" id="med_student" class="form-select select2-student" required>
              <option value="">— Type name or ID to search —</option>
              <?php foreach ($allStudents as $st): ?>
              <option value="<?= $st['id'] ?>"
                      data-code="<?= e($st['student_code']) ?>"
                      data-course="<?= e($st['course']) ?>"
                      <?= $filterStudentId === $st['id'] ? 'selected' : '' ?>>
                <?= e($st['last_name'].', '.$st['first_name']) ?> — <?= e($st['student_code']) ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-5">
            <label class="form-label fw-semibold">Test Date <span class="text-danger">*</span></label>
            <input type="date" name="test_date" id="med_date" class="form-control"
                   value="<?= date('Y-m-d') ?>" required>
          </div>
        </div>

        <div class="mb-4">
          <label class="form-label fw-semibold">
            Test Type <span class="text-danger">*</span>
            <small class="text-muted fw-normal ms-1" style="font-size:.76rem">— select a student above first</small>
          </label>
          <div id="testTabsContainer">
            <div class="d-flex flex-wrap gap-2">
              <?php
              $testIconsPhp = [
                'General Check-up' => ['bi-heart-pulse-fill','#dc3545'],
                'Blood Test'       => ['bi-droplet-fill',    '#1b6ca8'],
                'Drug Test'        => ['bi-capsule-pill',    '#7c3aed'],
                'Hearing Test'     => ['bi-ear-fill',        '#fd7e14'],
                'Chest X-ray'      => ['bi-lungs-fill',      '#0891b2'],
              ];
              foreach (REQUIRED_TESTS as $t):
                [$icon, $color] = $testIconsPhp[$t];
              ?>
              <button type="button" class="btn test-tab-btn" data-test="<?= e($t) ?>"
                      onclick="switchTestPanel('<?= e($t) ?>')" style="min-width:140px">
                <i class="bi <?= $icon ?> me-1" style="color:<?= $color ?>"></i>
                <strong style="font-size:.84rem"><?= e($t) ?></strong>
              </button>
              <?php endforeach; ?>
            </div>
          </div>
          <input type="hidden" name="test_type" id="med_type">
        </div>

        <!-- PANEL: General Check-up -->
        <div class="test-panel" id="panel_General_Check-up" style="display:none">
          <div class="section-card mb-3">
            <div class="section-title"><i class="bi bi-heart-pulse-fill text-danger me-2"></i>Vital Signs</div>
            <div class="row g-3">
              <div class="col-6 col-md-3"><label class="field-lbl">Blood Pressure <small>(mmHg)</small></label><input type="text" name="bp" class="form-control form-control-sm" placeholder="120/80"></div>
              <div class="col-6 col-md-3"><label class="field-lbl">Heart Rate <small>(bpm)</small></label><input type="text" name="hr" class="form-control form-control-sm" placeholder="75"></div>
              <div class="col-6 col-md-3"><label class="field-lbl">Resp. Rate <small>(cpm)</small></label><input type="text" name="rr" class="form-control form-control-sm" placeholder="18"></div>
              <div class="col-6 col-md-3"><label class="field-lbl">O2 Sat <small>(%)</small></label><input type="text" name="o2_sat" class="form-control form-control-sm" placeholder="98"></div>
              <div class="col-6 col-md-3"><label class="field-lbl">Temperature <small>(°C)</small></label><input type="text" name="temperature" class="form-control form-control-sm" placeholder="36.5"></div>
              <div class="col-6 col-md-3"><label class="field-lbl">Weight <small>(kg)</small></label><input type="text" name="weight" class="form-control form-control-sm" placeholder="65" oninput="calcBmi()"></div>
              <div class="col-6 col-md-3"><label class="field-lbl">Height <small>(cm)</small></label><input type="text" name="height" class="form-control form-control-sm" placeholder="170" oninput="calcBmi()"></div>
              <div class="col-6 col-md-3"><label class="field-lbl">BMI</label><input type="text" name="bmi" id="bmi_field" class="form-control form-control-sm" readonly placeholder="Auto-calculated" style="background:#f8fafc"></div>
            </div>
          </div>
          <div class="section-card mb-3">
            <div class="section-title"><i class="bi bi-eye-fill text-primary me-2"></i>Vision</div>
            <div class="row g-3">
              <div class="col-6 col-md-4">
                <label class="field-lbl">Visual Acuity OD (Right)</label>
                <select name="visual_acuity_od" class="form-select form-select-sm">
                  <option value="">— Select —</option>
                  <?php foreach (['20/20','20/25','20/30','20/40','20/50','20/70','20/100','20/200','CF','HM','LP','NLP'] as $v): ?><option><?= $v ?></option><?php endforeach; ?>
                </select>
              </div>
              <div class="col-6 col-md-4">
                <label class="field-lbl">Visual Acuity OS (Left)</label>
                <select name="visual_acuity_os" class="form-select form-select-sm">
                  <option value="">— Select —</option>
                  <?php foreach (['20/20','20/25','20/30','20/40','20/50','20/70','20/100','20/200','CF','HM','LP','NLP'] as $v): ?><option><?= $v ?></option><?php endforeach; ?>
                </select>
              </div>
              <div class="col-6 col-md-4">
                <label class="field-lbl">Color Vision</label>
                <select name="color_vision" class="form-select form-select-sm">
                  <option value="">— Select —</option>
                  <option>Normal</option><option>Color Blind — Red/Green</option>
                  <option>Color Blind — Blue/Yellow</option><option>Total Color Blind</option><option>For Referral</option>
                </select>
              </div>
            </div>
          </div>
          <div class="section-card mb-3">
            <div class="section-title"><i class="bi bi-clock-history text-warning me-2"></i>Medical History</div>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="field-lbl">Past Medical History</label>
                <?php foreach (['Hypertension','Diabetes Mellitus','Asthma','Heart Disease','Tuberculosis','Thyroid Disorder','Kidney Disease','Epilepsy / Seizure','Mental Health Disorder','Cancer','Surgical History'] as $item): ?>
                <div class="form-check"><input class="form-check-input" type="checkbox" name="past_history[]" value="<?= e($item) ?>" id="ph_<?= md5($item) ?>"><label class="form-check-label" for="ph_<?= md5($item) ?>" style="font-size:.84rem"><?= e($item) ?></label></div>
                <?php endforeach; ?>
                <input type="text" name="past_history_others" class="form-control form-control-sm mt-2" placeholder="Others (specify)…">
              </div>
              <div class="col-md-6">
                <label class="field-lbl">Family Medical History</label>
                <?php foreach (['Hypertension','Diabetes Mellitus','Heart Disease','Stroke','Cancer','Asthma','Kidney Disease','Tuberculosis','Mental Health Disorder','Thyroid Disorder'] as $item): ?>
                <div class="form-check"><input class="form-check-input" type="checkbox" name="family_history[]" value="<?= e($item) ?>" id="fh_<?= md5($item) ?>"><label class="form-check-label" for="fh_<?= md5($item) ?>" style="font-size:.84rem"><?= e($item) ?></label></div>
                <?php endforeach; ?>
                <input type="text" name="family_history_others" class="form-control form-control-sm mt-2" placeholder="Others (specify)…">
              </div>
            </div>
          </div>
          <div class="section-card mb-3">
            <div class="section-title"><i class="bi bi-stethoscope text-info me-2"></i>Physical Examination <small class="text-muted fw-normal">(check if remarkable/abnormal)</small></div>
            <div class="row">
              <?php foreach (['HEENT','Neck / Lymph Nodes','Chest / Lungs','Heart','Abdomen','Extremities','Skin','Neurological','Musculoskeletal','Genitourinary'] as $item): ?>
              <div class="col-6 col-md-4 col-lg-3"><div class="form-check"><input class="form-check-input" type="checkbox" name="physical_exam[]" value="<?= e($item) ?>" id="pe_<?= md5($item) ?>"><label class="form-check-label" for="pe_<?= md5($item) ?>" style="font-size:.84rem"><?= e($item) ?></label></div></div>
              <?php endforeach; ?>
            </div>
            <input type="text" name="physical_exam_others" class="form-control form-control-sm mt-2" placeholder="Other findings (specify)…">
          </div>
          <div class="row g-3">
            <div class="col-md-6"><label class="field-lbl">Subjective / Chief Complaint</label><textarea name="subjective" class="form-control form-control-sm" rows="2" placeholder="Patient's complaint or 'No complaint'…"></textarea></div>
            <div class="col-md-6"><label class="field-lbl">Remarks</label><textarea name="remarks" class="form-control form-control-sm" rows="2"></textarea></div>
          </div>
          <div class="mt-3">
            <label class="field-lbl fw-bold">Assessment / Final Result <span class="text-danger">*</span></label>
            <select name="_assessment_panel" class="form-select assessment-select">
              <option value="">— Select assessment —</option>
              <option value="passed">Fit for Sea Duty (Passed)</option>
              <option value="failed">Unfit for Sea Duty (Failed)</option>
              <option value="conditional">Conditional / For Referral (Pending)</option>
            </select>
          </div>
        </div>

        <!-- PANEL: Blood Test -->
        <div class="test-panel" id="panel_Blood_Test" style="display:none">
          <div class="section-card mb-3">
            <div class="section-title"><i class="bi bi-droplet-fill me-2" style="color:#e35d6a"></i>Blood Chemistry &amp; CBC</div>
            <div class="row g-3">
              <div class="col-6 col-md-3"><label class="field-lbl">Blood Type</label><select name="blood_type" class="form-select form-select-sm"><option value="">— Select —</option><?php foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bt): ?><option><?= $bt ?></option><?php endforeach; ?></select></div>
              <?php foreach (['hemoglobin'=>'Hemoglobin (g/dL)','hematocrit'=>'Hematocrit (%)','wbc'=>'WBC (×10³/µL)','rbc'=>'RBC (×10⁶/µL)','platelet'=>'Platelet (×10³/µL)','fbs'=>'FBS (mg/dL)','creatinine'=>'Creatinine (mg/dL)','uric_acid'=>'Uric Acid (mg/dL)','cholesterol'=>'Cholesterol (mg/dL)','sgpt'=>'SGPT/ALT (U/L)','sgot'=>'SGOT/AST (U/L)'] as $field => $label): ?>
              <div class="col-6 col-md-3"><label class="field-lbl"><?= $label ?></label><input type="text" name="<?= $field ?>" class="form-control form-control-sm"></div>
              <?php endforeach; ?>
              <div class="col-6 col-md-3"><label class="field-lbl">HBsAg</label><select name="hbsag" class="form-select form-select-sm"><option value="">— Select —</option><option>Non-Reactive</option><option>Reactive</option><option>For Repeat</option></select></div>
            </div>
          </div>
          <div class="row g-3">
            <div class="col-md-8"><label class="field-lbl">Remarks</label><textarea name="remarks" class="form-control form-control-sm" rows="2"></textarea></div>
            <div class="col-md-4"><label class="field-lbl fw-bold">Assessment <span class="text-danger">*</span></label>
              <select name="_assessment_panel" class="form-select assessment-select">
                <option value="">— Select —</option><option value="passed">Normal (Passed)</option><option value="failed">Abnormal (Failed)</option><option value="conditional">For Referral (Pending)</option>
              </select>
            </div>
          </div>
        </div>

        <!-- PANEL: Drug Test -->
        <div class="test-panel" id="panel_Drug_Test" style="display:none">
          <div class="section-card mb-3">
            <div class="section-title"><i class="bi bi-capsule-pill me-2" style="color:#7c3aed"></i>Drug Screen Results</div>
            <div class="alert alert-info mb-3" style="font-size:.84rem"><i class="bi bi-info-circle me-1"></i>Select <strong>Negative</strong> if not detected. Select <strong>Positive</strong> if detected.</div>
            <div class="row g-3">
              <?php foreach (['thc_result'=>'THC (Cannabis)','meth_result'=>'Methamphetamine (Shabu)','amp_result'=>'Amphetamine','coc_result'=>'Cocaine'] as $field => $label): ?>
              <div class="col-6 col-md-3">
                <label class="field-lbl fw-bold"><?= $label ?></label>
                <select name="<?= $field ?>" class="form-select form-select-sm drug-select" onchange="checkDrugResults()">
                  <option value="">— Select —</option><option value="Negative">Negative</option><option value="Positive">Positive ⚠</option><option value="Inconclusive">Inconclusive</option>
                  <?php if (in_array($field, ['amp_result','coc_result'])): ?><option value="Not Tested">Not Tested</option><?php endif; ?>
                </select>
              </div>
              <?php endforeach; ?>
            </div>
            <div id="drugPositiveWarning" class="alert alert-danger mt-3 mb-0" style="display:none;font-size:.85rem">
              <i class="bi bi-exclamation-triangle-fill me-2"></i><strong>Positive result detected.</strong> Assessment will be automatically set to Failed.
            </div>
          </div>
          <div class="row g-3">
            <div class="col-md-8"><label class="field-lbl">Remarks</label><textarea name="remarks" class="form-control form-control-sm" rows="2"></textarea></div>
            <div class="col-md-4"><label class="field-lbl fw-bold">Assessment <span class="text-danger">*</span></label>
              <select name="_assessment_panel" id="drug_assessment" class="form-select assessment-select">
                <option value="">— Select —</option><option value="passed">Negative — Passed</option><option value="failed">Positive — Failed</option><option value="conditional">For Confirmatory Test (Pending)</option>
              </select>
            </div>
          </div>
        </div>

        <!-- PANEL: Hearing Test -->
        <div class="test-panel" id="panel_Hearing_Test" style="display:none">
          <div class="section-card mb-3">
            <div class="section-title"><i class="bi bi-ear-fill text-warning me-2"></i>Audiometry Results</div>
            <div class="row g-3">
              <?php foreach (['right_ear'=>'Right Ear','left_ear'=>'Left Ear'] as $field => $label): ?>
              <div class="col-md-4">
                <label class="field-lbl fw-bold"><?= $label ?></label>
                <select name="<?= $field ?>" class="form-select form-select-sm" onchange="evalHearing()">
                  <option value="">— Select —</option>
                  <option value="Normal">Normal (≤25 dB)</option><option value="Mild Loss">Mild Hearing Loss (26–40 dB)</option>
                  <option value="Moderate Loss">Moderate Hearing Loss (41–55 dB)</option><option value="Moderately Severe">Moderately Severe Loss (56–70 dB)</option>
                  <option value="Severe Loss">Severe Hearing Loss (71–90 dB)</option><option value="Profound Loss">Profound Loss (&gt;90 dB)</option>
                  <option value="For Referral — ENT">For Referral — ENT</option>
                </select>
              </div>
              <?php endforeach; ?>
              <div class="col-md-4">
                <label class="field-lbl fw-bold">Overall Hearing Result</label>
                <select name="hearing_result" class="form-select form-select-sm">
                  <option value="">— Select —</option><option>Normal Hearing Bilaterally</option><option>Normal — Right Ear Only</option>
                  <option>Normal — Left Ear Only</option><option>Bilateral Hearing Loss</option><option>Unilateral Hearing Loss</option><option>For Referral — ENT</option>
                </select>
              </div>
            </div>
            <div id="hearingReferralNote" class="alert alert-warning mt-3 mb-0" style="display:none;font-size:.84rem">
              <i class="bi bi-ear me-1"></i> Patient referred to ENT specialist. Assessment set to Pending.
            </div>
          </div>
          <div class="row g-3">
            <div class="col-md-8"><label class="field-lbl">Remarks</label><textarea name="remarks" class="form-control form-control-sm" rows="2"></textarea></div>
            <div class="col-md-4"><label class="field-lbl fw-bold">Assessment <span class="text-danger">*</span></label>
              <select name="_assessment_panel" id="hearing_assessment" class="form-select assessment-select">
                <option value="">— Select —</option><option value="passed">Within Normal Limits (Passed)</option><option value="failed">Below Standard (Failed)</option><option value="conditional">For ENT Referral (Pending)</option>
              </select>
            </div>
          </div>
        </div>

        <!-- PANEL: Chest X-ray -->
        <div class="test-panel" id="panel_Chest_X-ray" style="display:none">
          <div class="section-card mb-3">
            <div class="section-title"><i class="bi bi-lungs-fill text-primary me-2"></i>Radiological Findings</div>
            <div class="row g-3">
              <div class="col-md-4">
                <label class="field-lbl fw-bold">Lungs / Pleural Cavity</label>
                <select name="lungs_findings" class="form-select form-select-sm" onchange="showReferralNote(this)">
                  <option value="">— Select —</option><option>Clear</option><option>With minimal infiltrates</option><option>Fibrotic changes</option>
                  <option>Pleural effusion</option><option>Pneumonia</option><option>PTB — Minimal</option><option>PTB — Moderately Advanced</option><option>PTB — Far Advanced</option>
                  <option value="Nodule/Mass">Nodule / Mass — For Referral</option><option value="For Referral">For Referral</option>
                </select>
                <div id="note_lungs_findings" class="alert alert-warning mt-1 py-1 px-2 mb-0" style="display:none;font-size:.78rem"><i class="bi bi-exclamation-triangle me-1"></i>Refer to pulmonologist.</div>
              </div>
              <div class="col-md-4">
                <label class="field-lbl fw-bold">Heart / Mediastinum</label>
                <select name="heart_findings" class="form-select form-select-sm" onchange="showReferralNote(this)">
                  <option value="">— Select —</option><option value="Normal">Normal size and contour</option><option>Cardiomegaly</option><option>Widened mediastinum</option><option>Aortic calcification</option><option value="For Referral">For Referral</option>
                </select>
                <div id="note_heart_findings" class="alert alert-warning mt-1 py-1 px-2 mb-0" style="display:none;font-size:.78rem"><i class="bi bi-exclamation-triangle me-1"></i>Refer to cardiologist.</div>
              </div>
              <div class="col-md-4">
                <label class="field-lbl fw-bold">Bones / Thoracic Cage</label>
                <select name="bones_findings" class="form-select form-select-sm" onchange="showReferralNote(this)">
                  <option value="">— Select —</option><option>Intact</option><option>Old healed fracture</option><option>Scoliosis</option><option>Osteoporosis</option><option>Lytic lesion</option><option value="For Referral">For Referral</option>
                </select>
                <div id="note_bones_findings" class="alert alert-warning mt-1 py-1 px-2 mb-0" style="display:none;font-size:.78rem"><i class="bi bi-exclamation-triangle me-1"></i>Refer to orthopedic.</div>
              </div>
            </div>
            <div class="mt-3"><label class="field-lbl fw-bold">Radiologist Impression</label><textarea name="impression" class="form-control form-control-sm" rows="2" placeholder="e.g. No active cardiopulmonary disease."></textarea></div>
          </div>
          <div class="row g-3">
            <div class="col-md-8"><label class="field-lbl">Additional Remarks</label><textarea name="remarks" class="form-control form-control-sm" rows="2"></textarea></div>
            <div class="col-md-4"><label class="field-lbl fw-bold">Assessment <span class="text-danger">*</span></label>
              <select name="_assessment_panel" class="form-select assessment-select">
                <option value="">— Select assessment —</option><option value="passed">Normal / No Findings (Passed)</option><option value="failed">With Significant Findings (Failed)</option><option value="conditional">For Referral (Pending)</option>
              </select>
            </div>
          </div>
        </div>

      </div><!-- /.modal-body -->

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" id="saveBtn" class="btn btn-primary fw-bold" disabled>
          <i class="bi bi-floppy-fill me-1"></i>Save Test Result
        </button>
      </div>
    </form>
  </div>
</div>

<!-- VIEW DETAILS MODAL -->
<div class="modal fade" id="viewModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header" style="background:linear-gradient(135deg,#0a1628,#1b6ca8);color:#fff;border:none">
        <h5 class="modal-title"><i class="bi bi-eye-fill me-2" style="color:#f0c96b"></i>Test Result Details</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="viewModalBody"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<style>
.section-card  { background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:16px 18px; }
.section-title { font-weight:700;font-size:.88rem;margin-bottom:12px;text-transform:uppercase;letter-spacing:.4px;color:#4a5568; }
.field-lbl     { display:block;font-size:.8rem;color:#6b7a90;font-weight:500;margin-bottom:4px; }
.test-tab-btn  { position:relative;border:2px solid #e2e8f0;background:#f8fafc;font-size:.84rem;padding:8px 14px;border-radius:10px;transition:all .2s;text-align:left; }
.test-tab-btn.active-tab { border-color:#1b6ca8;background:#e8f4ff;color:#1b6ca8; }
.test-tab-btn.status-Passed  { border-color:#86efac;background:#f0fdf4;opacity:.8; }
.test-tab-btn.status-Failed  { border-color:#fca5a5;background:#fef2f2; }
.test-tab-btn.status-Pending { border-color:#fcd34d;background:#fffbeb; }
.test-tab-btn.status-none    { border-color:#1b6ca8;background:#fff;color:#1a2332;font-weight:600; }
.test-tab-btn.status-none::after { content:"NEW";position:absolute;top:-6px;right:-6px;background:#1b6ca8;color:#fff;font-size:.58rem;font-weight:700;padding:1px 5px;border-radius:4px;letter-spacing:.5px; }
.test-status-badge { display:block;font-size:.67rem;font-weight:600;margin-top:3px;padding:1px 7px;border-radius:8px; }
.test-tabs-group-label { font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:#6b7a90;margin-bottom:6px;margin-top:10px; }
</style>

<script>
// ── Students data for live search suggestions ──────────────────
const allStudentsData = <?= json_encode(array_map(fn($s) => [
    'id'     => $s['id'],
    'name'   => $s['last_name'].', '.$s['first_name'],
    'code'   => $s['student_code'],
    'course' => $s['course'],
], $allStudents)) ?>;

const searchInput    = document.getElementById('searchInput');
const suggestionsBox = document.getElementById('searchSuggestions');

searchInput?.addEventListener('input', function () {
    const q = this.value.trim().toLowerCase();
    suggestionsBox.innerHTML = '';
    if (!q || q.length < 2) { suggestionsBox.style.display = 'none'; return; }
    const matches = allStudentsData.filter(s =>
        s.name.toLowerCase().includes(q) || s.code.toLowerCase().includes(q)
    ).slice(0, 8);
    if (!matches.length) { suggestionsBox.style.display = 'none'; return; }
    matches.forEach(s => {
        const d = document.createElement('div');
        d.style.cssText = 'padding:9px 14px;cursor:pointer;font-size:.86rem;border-bottom:1px solid #f0f4f8';
        d.innerHTML = `<strong>${s.name}</strong><code class="ms-2" style="font-size:.78rem">${s.code}</code><small class="text-muted ms-1 d-block">${s.course}</small>`;
        d.onmousedown = () => { window.location.href = '?student_id=' + s.id; };
        d.onmouseover = () => d.style.background = '#f0f4f8';
        d.onmouseout  = () => d.style.background = '';
        suggestionsBox.appendChild(d);
    });
    suggestionsBox.style.display = 'block';
});
document.addEventListener('click', e => {
    if (!suggestionsBox?.contains(e.target) && e.target !== searchInput)
        suggestionsBox.style.display = 'none';
});
searchInput?.addEventListener('keydown', e => {
    if (e.key === 'Enter') { suggestionsBox.style.display = 'none'; document.getElementById('filterForm').submit(); }
});

// ── DataTables ────────────────────────────────────────────────
var recordsDt;
document.addEventListener('DOMContentLoaded', function () {
    recordsDt = $('#recordsTable').DataTable({
        responsive: true,
        pageLength: 25,
        lengthMenu: [10, 25, 50, 100],
        order: [],
        columnDefs: [{ orderable: false, targets: -1 }],
        language: {
            search:            'Search records:',
            searchPlaceholder: 'Name, test type, result…',
            lengthMenu:        'Show _MENU_ records',
            info:              'Showing _START_–_END_ of _TOTAL_ records',
            emptyTable:        'No test records found.'
        }
    });
});

// ══════════════════════════════════════════════════════════════
//  SAVE BUTTON — disabled until something actually changes
//
//  How it works:
//  - When the edit modal opens, we snapshot every field value
//    inside the active panel into `_originalSnapshot`.
//  - Every input/select/textarea inside the modal fires the
//    `input` / `change` event, which re-reads all fields and
//    compares against the snapshot.
//  - If anything differs → enable Save. If all match → disable.
//  - For the encode (add) modal, Save starts disabled and is
//    enabled only after a test panel is selected AND at least
//    one field has been filled.
// ══════════════════════════════════════════════════════════════
var _originalSnapshot = null; // null = new record (no snapshot needed)
var _isEditMode       = false;

function snapshotPanel(panel) {
    if (!panel) return {};
    const snap = {};
    panel.querySelectorAll('input, select, textarea').forEach(el => {
        if (el.type === 'checkbox' || el.type === 'radio') {
            snap[el.name + '||' + el.value] = el.checked;
        } else {
            snap[el.name] = el.value;
        }
    });
    return snap;
}

function currentPanelSnapshot() {
    const panelId = 'panel_' + (document.getElementById('med_type').value || '').replace(/ /g, '_');
    return snapshotPanel(document.getElementById(panelId));
}

function snapshotsMatch(a, b) {
    if (!a || !b) return false;
    const keysA = Object.keys(a);
    const keysB = Object.keys(b);
    if (keysA.length !== keysB.length) return false;
    return keysA.every(k => a[k] === b[k]);
}

function recheckSaveBtn() {
    const saveBtn = document.getElementById('saveBtn');
    if (!saveBtn) return;
    if (!_isEditMode) {
        // Encode mode: enable once a panel is active and the assessment is filled
        const testType = document.getElementById('med_type').value;
        if (!testType) { saveBtn.disabled = true; return; }
        const panel = document.getElementById('panel_' + testType.replace(/ /g, '_'));
        const assess = panel?.querySelector('select[name="_assessment_panel"]')?.value || '';
        saveBtn.disabled = !assess;
    } else {
        // Edit mode: enable only if something changed vs the original snapshot
        saveBtn.disabled = snapshotsMatch(_originalSnapshot, currentPanelSnapshot());
    }
}

// Attach change/input listeners to everything inside the modal body
document.getElementById('testModal').addEventListener('input',  recheckSaveBtn);
document.getElementById('testModal').addEventListener('change', recheckSaveBtn);

// ── Test panel switcher ────────────────────────────────────────
function switchTestPanel(testType) {
    document.querySelectorAll('.test-panel').forEach(p => p.style.display = 'none');
    document.querySelectorAll('.test-tab-btn').forEach(b => b.classList.remove('active-tab'));

    const panel = document.getElementById('panel_' + testType.replace(/ /g, '_'));
    if (panel) panel.style.display = 'block';

    document.querySelectorAll('.test-tab-btn').forEach(b => {
        if (b.dataset.test === testType) b.classList.add('active-tab');
    });
    document.getElementById('med_type').value = testType;

    // Re-evaluate save button state after panel switch
    recheckSaveBtn();
}

let currentStudentStatusMap = {};
let _skipDuplicateCheck     = false;

document.getElementById('testForm').addEventListener('submit', function (e) {
    const testType  = document.getElementById('med_type').value;
    const studentId = document.getElementById('med_student').value;
    const testDate  = document.getElementById('med_date').value;
    const recId     = document.getElementById('rec_id').value;

    // FIX: Copy the active panel's assessment into the single hidden field
    // that PHP reads. Without this, PHP always reads the first
    // <select name="assessment"> in the DOM (General Check-up's),
    // which is empty when editing any other test type.
    const activePanel = document.getElementById('panel_' + (testType || '').replace(/ /g, '_'));
    const activePanelAssessment = activePanel?.querySelector('select[name="_assessment_panel"]')?.value || '';
    document.getElementById('final_assessment').value = activePanelAssessment;

    if (!studentId) { e.preventDefault(); alert('Please select a student.'); return; }
    if (!testType)  { e.preventDefault(); alert('Please select a test type.'); return; }
    if (!testDate)  { e.preventDefault(); alert('Please enter the test date.'); return; }

    const panel = document.getElementById('panel_' + testType.replace(/ /g, '_'));
    if (panel) {
        const assessSel = panel.querySelector('select[name="_assessment_panel"]');
        if (assessSel && !assessSel.value) {
            e.preventDefault();
            alert('Please select an Assessment for ' + testType + '.');
            assessSel.focus();
            return;
        }
    }

    if (!recId && !_skipDuplicateCheck) {
        const existing = currentStudentStatusMap[testType];
        if (existing && existing.result) {
            const labels  = { Passed:'✔ PASSED', Failed:'✘ FAILED', Pending:'⏳ PENDING', Incomplete:'— INCOMPLETE' };
            const dateStr = existing.test_date
                ? new Date(existing.test_date).toLocaleDateString('en-PH', { year:'numeric', month:'long', day:'numeric' })
                : 'unknown date';
            e.preventDefault();
            if (confirm('⚠️  TEST ALREADY EXISTS\n\nTest: ' + testType + '\nResult: ' + (labels[existing.result] || existing.result) + '\nDate: ' + dateStr + '\n\nSaving will OVERWRITE the existing result.\n\nOK to overwrite, Cancel to keep existing.')) {
                _skipDuplicateCheck = true;
                document.getElementById('testForm').submit();
            }
        }
    }
    _skipDuplicateCheck = false;
});

function calcBmi() {
    const w = parseFloat(document.querySelector('input[name="weight"]')?.value);
    const h = parseFloat(document.querySelector('input[name="height"]')?.value);
    const f = document.getElementById('bmi_field');
    if (f && w > 0 && h > 0) f.value = (w / ((h / 100) ** 2)).toFixed(1);
}

function checkDrugResults() {
    const positive = Array.from(document.querySelectorAll('.drug-select')).some(s => s.value === 'Positive');
    const warning  = document.getElementById('drugPositiveWarning');
    const asel     = document.getElementById('drug_assessment');
    if (warning) warning.style.display = positive ? 'block' : 'none';
    if (asel && positive) asel.value = 'failed';
}

function evalHearing() {
    const re    = document.querySelector('select[name="right_ear"]')?.value || '';
    const le    = document.querySelector('select[name="left_ear"]')?.value  || '';
    const note  = document.getElementById('hearingReferralNote');
    const asel  = document.getElementById('hearing_assessment');
    const isRef = re.includes('Referral') || le.includes('Referral');
    if (note) note.style.display = isRef ? 'block' : 'none';
    if (asel && isRef) asel.value = 'conditional';
}

function showReferralNote(sel) {
    const note = document.getElementById('note_' + sel.name);
    if (note) note.style.display = sel.value === 'For Referral' ? 'block' : 'none';
}

let _pendingPresetTest = '';

function openTestModal(presetTest) {
    presetTest    = presetTest || '';
    _isEditMode   = false;
    _originalSnapshot = null;

    document.getElementById('testForm').reset();
    document.getElementById('rec_id').value = '';
    document.getElementById('testModalTitle').textContent = 'Encode Test Result';
    document.getElementById('med_date').value = new Date().toISOString().split('T')[0];

    const sid = <?= $filterStudentId ?: 'null' ?>;
    if (sid) document.getElementById('med_student').value = sid;

    _pendingPresetTest = presetTest;
    document.querySelectorAll('.test-panel').forEach(p => p.style.display = 'none');
    document.getElementById('med_type').value = '';
    document.getElementById('saveBtn').disabled = true;

    new bootstrap.Modal(document.getElementById('testModal')).show();
}

function openEditModal(r) {
    _isEditMode = true;

    document.getElementById('testForm').reset();
    document.getElementById('rec_id').value = r.id;
    document.getElementById('testModalTitle').textContent = 'Edit Test Result';

    if (window.setSelect2Student) { window.setSelect2Student(r.student_id); }
    else { document.getElementById('med_student').value = r.student_id; }

    document.getElementById('med_date').value = r.test_date;

    // Show the correct panel FIRST
    switchTestPanel(r.test_type);

    // Now target ONLY the active panel for filling values
    // FIX: previously used querySelectorAll('.assessment-select') across ALL panels
    // which was unreliable when multiple panels share the same field names.
    // Now we get the single active panel and work exclusively within it.
    const panelId = 'panel_' + r.test_type.replace(/ /g, '_');
    const panel   = document.getElementById(panelId);
    if (!panel) return;

    const det = r.details
        ? (typeof r.details === 'string' ? JSON.parse(r.details) : r.details)
        : {};

    // Map stored result → assessment select value
    const resultMap = { Passed:'passed', Failed:'failed', Pending:'conditional', Incomplete:'conditional' };
    const assessVal = resultMap[r.result] || '';

    // Helper: set value on a named element within the panel only
    function sv(name, val, tag) {
        const el = panel.querySelector((tag || 'input') + '[name="' + name + '"]');
        if (el) el.value = val || '';
    }
    function scb(name, vals) {
        panel.querySelectorAll('input[name="' + name + '[]"]').forEach(cb => {
            cb.checked = (vals || []).includes(cb.value);
        });
    }

    // Set assessment and remarks within this panel only
    sv('_assessment_panel', assessVal, 'select');
    sv('remarks',    r.remarks || '', 'textarea');

    // Fill test-specific fields
    switch (r.test_type) {
        case 'General Check-up':
            ['bp','hr','rr','o2_sat','temperature','weight','height','bmi'].forEach(f => sv(f, det[f]));
            sv('visual_acuity_od',    det.visual_acuity_od,    'select');
            sv('visual_acuity_os',    det.visual_acuity_os,    'select');
            sv('color_vision',        det.color_vision,        'select');
            sv('subjective',          det.subjective,          'textarea');
            scb('past_history',       det.past_history);
            sv('past_history_others', det.past_history_others);
            scb('family_history',     det.family_history);
            sv('family_history_others', det.family_history_others);
            scb('physical_exam',      det.physical_exam);
            sv('physical_exam_others', det.physical_exam_others);
            calcBmi();
            break;
        case 'Blood Test':
            sv('blood_type', det.blood_type, 'select');
            ['hemoglobin','hematocrit','wbc','rbc','platelet','fbs',
             'creatinine','uric_acid','cholesterol','sgpt','sgot'].forEach(f => sv(f, det[f]));
            sv('hbsag', det.hbsag, 'select');
            break;
        case 'Drug Test':
            ['thc_result','meth_result','amp_result','coc_result'].forEach(f => sv(f, det[f], 'select'));
            checkDrugResults();
            break;
        case 'Hearing Test':
            sv('right_ear',      det.right_ear,      'select');
            sv('left_ear',       det.left_ear,        'select');
            sv('hearing_result', det.hearing_result,  'select');
            evalHearing();
            break;
        case 'Chest X-ray':
            sv('lungs_findings', det.lungs_findings, 'select');
            sv('heart_findings', det.heart_findings, 'select');
            sv('bones_findings', det.bones_findings, 'select');
            sv('impression',     det.impression,     'textarea');
            ['lungs_findings','heart_findings','bones_findings'].forEach(n =>
                showReferralNote({ name: n, value: det[n] || '' })
            );
            break;
    }

    // Snapshot AFTER all values are populated — this is the baseline.
    // Save button stays disabled until the admin changes something.
    _originalSnapshot = snapshotPanel(panel);
    document.getElementById('saveBtn').disabled = true;

    new bootstrap.Modal(document.getElementById('testModal')).show();
}

function openViewModal(r) {
    const det = r.details ? (typeof r.details === 'string' ? JSON.parse(r.details) : r.details) : {};
    const col = { Passed:'success', Failed:'danger', Pending:'warning', Incomplete:'secondary' }[r.result] || 'secondary';
    const row = (l, v) => `<div class="row mb-2"><div class="col-4"><small class="text-muted fw-semibold">${l}</small></div><div class="col-8" style="font-size:.88rem">${v||'—'}</div></div>`;
    let html = `
      <div class="row g-2 p-3 border-bottom">
        <div class="col-md-5"><small class="text-muted d-block">Student</small><strong>${r.student_name||'—'}</strong> <code class="ms-1">${r.student_code||''}</code></div>
        <div class="col-md-4"><small class="text-muted d-block">Test Type</small><strong>${r.test_type}</strong></div>
        <div class="col-md-3"><small class="text-muted d-block">Date</small>${r.test_date}</div>
      </div>
      <div class="p-3 border-bottom">
        <small class="text-muted d-block mb-1">Result</small>
        <span class="badge bg-${col} fs-6">${r.result}</span>
        ${r.remarks ? `<span class="ms-3 text-muted" style="font-size:.88rem">${r.remarks}</span>` : ''}
      </div>
      <div class="p-3">`;
    switch (r.test_type) {
        case 'General Check-up':
            html += row('Vitals', `BP: ${det.bp||'—'} | HR: ${det.hr||'—'} bpm | RR: ${det.rr||'—'} | O₂: ${det.o2_sat||'—'}% | Temp: ${det.temperature||'—'}°C`);
            if (det.weight)              html += row('Wt / Ht / BMI', `${det.weight}kg / ${det.height}cm / BMI ${det.bmi||'—'}`);
            if (det.visual_acuity_od)    html += row('Visual Acuity',  `OD: ${det.visual_acuity_od} / OS: ${det.visual_acuity_os||'—'}`);
            if (det.color_vision)        html += row('Color Vision',   det.color_vision);
            if (det.past_history?.length)   html += row('Past History',   det.past_history.join(', '));
            if (det.family_history?.length) html += row('Family History', det.family_history.join(', '));
            if (det.physical_exam?.length)  html += row('Remarkable PE',  det.physical_exam.join(', '));
            if (det.subjective)          html += row('Subjective', det.subjective);
            break;
        case 'Blood Test':
            ['blood_type','hemoglobin','hematocrit','wbc','rbc','platelet','fbs',
             'creatinine','uric_acid','cholesterol','sgpt','sgot','hbsag'].forEach(f => {
                if (det[f]) html += row(f.replace(/_/g,' ').replace(/\b\w/g, c => c.toUpperCase()), det[f]);
            });
            break;
        case 'Drug Test':
            if (det.thc_result)  html += row('THC (Cannabis)',  det.thc_result);
            if (det.meth_result) html += row('Methamphetamine', det.meth_result);
            if (det.amp_result)  html += row('Amphetamine',     det.amp_result);
            if (det.coc_result)  html += row('Cocaine',         det.coc_result);
            break;
        case 'Hearing Test':
            if (det.right_ear)      html += row('Right Ear', det.right_ear);
            if (det.left_ear)       html += row('Left Ear',  det.left_ear);
            if (det.hearing_result) html += row('Overall',   det.hearing_result);
            break;
        case 'Chest X-ray':
            if (det.lungs_findings) html += row('Lungs / Pleural',     det.lungs_findings);
            if (det.heart_findings) html += row('Heart / Mediastinum', det.heart_findings);
            if (det.bones_findings) html += row('Bones / Cage',        det.bones_findings);
            if (det.impression)     html += row('Impression',          det.impression);
            break;
    }
    html += '</div>';
    document.getElementById('viewModalBody').innerHTML = html;
    new bootstrap.Modal(document.getElementById('viewModal')).show();
}
</script>

<!-- Select2 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css">
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<style>
.select2-container--bootstrap-5 .select2-selection { border:1px solid #ced4da;border-radius:6px;min-height:38px;font-size:.93rem;font-family:'DM Sans',sans-serif; }
.select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered { padding:4px 8px;color:#1a2332;line-height:1.8; }
.select2-container--bootstrap-5 .select2-dropdown { border:1px solid #ced4da;border-radius:8px;box-shadow:0 6px 20px rgba(0,0,0,.12);font-family:'DM Sans',sans-serif;font-size:.9rem; }
.select2-container--bootstrap-5 .select2-results__option--highlighted { background:#e8f4ff;color:#1b6ca8; }
.select2-container--bootstrap-5 .select2-search__field { border-radius:6px !important; }
.select2-student + .select2-container { width:100% !important; }
</style>

<script>
$(document).ready(function () {
    const REQUIRED_TESTS = <?= json_encode(REQUIRED_TESTS) ?>;
    const AJAX_URL       = '<?= APP_URL ?>/admin/ajax_student_tests.php';
    const TEST_ICONS     = { 'General Check-up':'bi-heart-pulse-fill','Blood Test':'bi-droplet-fill','Drug Test':'bi-capsule-pill','Hearing Test':'bi-ear-fill','Chest X-ray':'bi-lungs-fill' };
    const TEST_COLORS    = { 'General Check-up':'#dc3545','Blood Test':'#1b6ca8','Drug Test':'#7c3aed','Hearing Test':'#fd7e14','Chest X-ray':'#0891b2' };

    function initSelect2() {
        $('#med_student').select2({
            theme: 'bootstrap-5', dropdownParent: $('#testModal'),
            placeholder: 'Type name or student number to search…',
            allowClear: true, width: '100%',
            matcher: function (params, data) {
                if (!params.term || !params.term.trim()) return data;
                const term = params.term.trim().toLowerCase();
                return ((data.text||'').toLowerCase().includes(term) ||
                        ($(data.element).data('code')||'').toLowerCase().includes(term))
                    ? data : null;
            }
        });
        $('#med_student').on('select2:select', function () {
            const sid = $(this).val();
            if (sid) fetchAndApplyTests(sid, '');
        });
        $('#med_student').on('select2:clear', resetTestTabs);
    }

    function fetchAndApplyTests(studentId, presetTest) {
        const c = document.getElementById('testTabsContainer');
        if (c) c.innerHTML = `<div style="padding:14px;text-align:center;color:#6b7a90;font-size:.85rem"><div class="spinner-border spinner-border-sm me-2"></div>Loading…</div>`;
        $.getJSON(AJAX_URL, { student_id: studentId })
            .done(data => renderSmartTabs(data, presetTest || ''))
            .fail(resetTestTabs);
    }

    function renderSmartTabs(statusMap, presetTest) {
        const container = document.getElementById('testTabsContainer');
        if (!container) return;
        currentStudentStatusMap = statusMap || {};
        const notTaken = REQUIRED_TESTS.filter(t => !statusMap[t]);
        const taken    = REQUIRED_TESTS.filter(t =>  statusMap[t]).map(t => ({ test:t, info:statusMap[t] }));
        let html = '';
        if (notTaken.length) {
            html += `<div class="test-tabs-group-label"><i class="bi bi-plus-circle me-1 text-primary"></i>Pending — No Result Yet (${notTaken.length})</div><div class="d-flex flex-wrap gap-2 mb-3">`;
            notTaken.forEach(t => { html += buildTabBtn(t, null); });
            html += '</div>';
        } else {
            html += `<div class="alert alert-success py-2 mb-3" style="font-size:.83rem"><i class="bi bi-patch-check-fill me-1"></i>All 5 tests encoded. Click any to update.</div>`;
        }
        if (taken.length) {
            html += `<div class="test-tabs-group-label"><i class="bi bi-pencil-square me-1"></i>Already Has Result (${taken.length})</div><div class="d-flex flex-wrap gap-2">`;
            taken.forEach(({ test, info }) => { html += buildTabBtn(test, info); });
            html += '</div>';
        }
        container.innerHTML = html;
        container.querySelectorAll('.test-tab-btn').forEach(btn => {
            btn.addEventListener('click', function () { switchTestPanel(this.dataset.test); });
        });
        const autoSelect = presetTest || (notTaken.length ? notTaken[0] : '');
        if (autoSelect) setTimeout(() => switchTestPanel(autoSelect), 80);
        else {
            document.querySelectorAll('.test-panel').forEach(p => p.style.display = 'none');
            document.getElementById('med_type').value = '';
            document.getElementById('saveBtn').disabled = true;
        }
    }

    function buildTabBtn(testName, info) {
        const icon = TEST_ICONS[testName] || 'bi-clipboard2';
        const col  = TEST_COLORS[testName] || '#6b7a90';
        const cls  = info ? 'status-' + info.result : 'status-none';
        let badge  = '';
        if (info) {
            const bc = { Passed:{bg:'#e6faf0',c:'#198754',t:'✔ Passed'}, Failed:{bg:'#fef2f2',c:'#dc3545',t:'✘ Failed'}, Pending:{bg:'#fff8e6',c:'#fd7e14',t:'⏳ Pending'} }[info.result] || {bg:'#f8fafc',c:'#6b7a90',t:info.result};
            const ds = info.test_date ? new Date(info.test_date).toLocaleDateString('en-PH',{month:'short',day:'numeric',year:'numeric'}) : '';
            badge = `<span class="test-status-badge" style="background:${bc.bg};color:${bc.c}">${bc.t}</span><span style="font-size:.65rem;color:#9ca3af;display:block;margin-top:2px">${ds}</span>`;
        }
        const esc = s => String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
        const ea  = s => String(s).replace(/'/g,"\\'");
        return `<button type="button" class="btn test-tab-btn ${cls}" data-test="${ea(testName)}" style="min-width:140px"><i class="bi ${icon} me-1" style="color:${col}"></i><strong style="font-size:.84rem">${esc(testName)}</strong>${badge}</button>`;
    }

    function resetTestTabs() {
        const container = document.getElementById('testTabsContainer');
        if (!container) return;
        const esc = s => String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;');
        const ea  = s => String(s).replace(/'/g,"\\'");
        let html = '<div class="d-flex flex-wrap gap-2">';
        REQUIRED_TESTS.forEach(t => {
            html += `<button type="button" class="btn test-tab-btn" data-test="${ea(t)}"><i class="bi ${TEST_ICONS[t]||'bi-clipboard2'} me-1" style="color:${TEST_COLORS[t]||'#6b7a90'}"></i>${esc(t)}</button>`;
        });
        html += '</div>';
        container.innerHTML = html;
        container.querySelectorAll('.test-tab-btn').forEach(btn => {
            btn.addEventListener('click', function () { switchTestPanel(this.dataset.test); });
        });
        document.querySelectorAll('.test-panel').forEach(p => p.style.display = 'none');
        document.getElementById('med_type').value = '';
        document.getElementById('saveBtn').disabled = true;
    }

    document.getElementById('testModal').addEventListener('shown.bs.modal', function () {
        if (!$('#med_student').data('select2')) initSelect2();
        const currentVal = document.getElementById('med_student').value;
        if (currentVal && !_isEditMode) {
            fetchAndApplyTests(currentVal, _pendingPresetTest);
            _pendingPresetTest = '';
        } else if (!currentVal) {
            resetTestTabs();
        }
    });

    document.getElementById('testModal').addEventListener('hidden.bs.modal', function () {
        resetTestTabs();
        currentStudentStatusMap = {};
        _originalSnapshot = null;
        _isEditMode = false;
    });

    window.setSelect2Student = function (studentId) {
        document.getElementById('med_student').value = studentId;
        if ($('#med_student').data('select2')) $('#med_student').trigger('change.select2');
    };
    window.fetchAndApplyTests = fetchAndApplyTests;
    window.resetTestTabs      = resetTestTabs;
});
</script>

<?php require_once dirname(__DIR__, 2) . '/app/views/layouts/admin_footer.php'; ?>