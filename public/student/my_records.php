<?php
// =============================================================
//  public/student/my_records.php  —  My Test Results
// =============================================================
require_once dirname(__DIR__, 2) . '/app/core/Bootstrap.php';
Auth::requireStudent();

$pageTitle  = 'My Test Results';
$student    = StudentModel::findByUserId(Auth::id());
$sid        = $student['id'];

$testStatus = MedicalModel::latestStatusByStudent($sid);
$history    = MedicalModel::historyByStudent($sid);
$isEligible = StudentModel::isEligible($sid);
$passedCount = count(array_filter($testStatus, fn($v) => $v && $v['result'] === 'Passed'));

// Icons and colors per test type
$testConfig = [
    'General Check-up' => ['bi-heart-pulse-fill',  '#dc3545', '#fef2f2', '#fca5a5'],
    'Blood Test'       => ['bi-droplet-fill',       '#1b6ca8', '#e8f4ff', '#93c5fd'],
    'Drug Test'        => ['bi-capsule-pill',        '#7c3aed', '#f5f3ff', '#c4b5fd'],
    'Hearing Test'     => ['bi-ear-fill',            '#d97706', '#fff7ed', '#fcd34d'],
    'Chest X-ray'      => ['bi-lungs-fill',          '#0891b2', '#ecfeff', '#a5f3fc'],
];

require_once dirname(__DIR__, 2) . '/app/views/layouts/student_header.php';
?>

<!-- ── Page header ── -->
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
  <div>
    <h4 class="mb-0" style="font-family:'Playfair Display',serif">
      My Medical Test Results
    </h4>
    <small class="text-muted">
      <?= e($student['first_name'] . ' ' . $student['last_name']) ?>
      &bull; <code><?= e($student['student_code']) ?></code>
      &bull; <?= e($student['course']) ?>
    </small>
  </div>
  <!-- Overall status pill -->
  <?php if ($isEligible): ?>
  <span class="badge bg-success p-2 fs-6">
    <i class="bi bi-patch-check-fill me-1"></i>All Tests Cleared — Eligible
  </span>
  <?php else: ?>
  <span class="badge bg-warning text-dark p-2 fs-6">
    <i class="bi bi-hourglass-split me-1"></i>
    <?= $passedCount ?>/5 Tests Passed
  </span>
  <?php endif; ?>
</div>

<!-- ══════════════════════════════════════════════════════════
     5 TEST CARDS  — click any card to view full details
     ══════════════════════════════════════════════════════════ -->
<div class="row g-3 mb-4">
  <?php foreach (REQUIRED_TESTS as $t):
    $ts   = $testStatus[$t];
    $res  = $ts['result'] ?? null;
    $det  = (!empty($ts['details'] ?? null))
              ? json_decode($ts['details'], true) : [];
    [$tIcon, $tColor, $tBg, $tBorder] = $testConfig[$t];

    $cardBg  = match($res) {
      'Passed'  => '#e6faf0', 'Failed'  => '#fef2f2',
      'Pending' => '#fff8e6', default   => '#f8fafc'
    };
    $cardBdr = match($res) {
      'Passed'  => '#86efac', 'Failed'  => '#fca5a5',
      'Pending' => '#fcd34d', default   => '#e2e8f0'
    };
    $statusIcon = match($res) {
      'Passed'  => 'bi-check-circle-fill text-success',
      'Failed'  => 'bi-x-circle-fill text-danger',
      'Pending' => 'bi-clock-fill text-warning',
      default   => 'bi-dash-circle text-secondary'
    };

    // Build mini summary line for the card
    $summary = '';
    if ($det) {
      $summary = match($t) {
        'General Check-up' => !empty($det['bp'])
          ? 'BP: '.$det['bp']
            .(!empty($det['hr']) ? ' · HR: '.$det['hr'] : '')
            .(!empty($det['temperature']) ? ' · Temp: '.$det['temperature'].'°C' : '')
          : '',
        'Blood Test'  => !empty($det['blood_type']) ? 'Blood Type: '.$det['blood_type'] : '',
        'Chest X-ray' => !empty($det['lungs_findings'])
          ? 'Lungs: '.$det['lungs_findings']
            .(!empty($det['heart_findings']) ? ' · Heart: '.$det['heart_findings'] : '')
          : '',
        'Hearing Test' => !empty($det['hearing_result']) ? $det['hearing_result'] : '',
        'Drug Test'    => !empty($det['thc_result'])
          ? 'THC: '.$det['thc_result']
            .(!empty($det['meth_result']) ? ' · Meth: '.$det['meth_result'] : '')
          : '',
        default => '',
      };
    }
  ?>
  <div class="col-12 col-md-6 col-xl-4">
    <div class="test-card <?= $ts ? 'clickable' : '' ?>"
         style="background:<?= $cardBg ?>;border:2px solid <?= $cardBdr ?>"
         <?= $ts ? "onclick='openTestDetail(".json_encode([
           'test'    => $t,
           'result'  => $res,
           'date'    => $ts['test_date'],
           'remarks' => $ts['remarks'] ?? '',
           'details' => $det,
           'icon'    => $tIcon,
           'color'   => $tColor,
         ]).")'" : '' ?>>

      <!-- Card header row -->
      <div class="d-flex align-items-center gap-3 mb-2">
        <div class="test-icon-circle"
             style="background:<?= $tBg ?>;border:1.5px solid <?= $tBorder ?>;color:<?= $tColor ?>">
          <i class="bi <?= $tIcon ?>"></i>
        </div>
        <div class="flex-grow-1">
          <div style="font-weight:700;font-size:.92rem"><?= e($t) ?></div>
          <?php if ($ts): ?>
          <div style="font-size:.75rem;color:var(--muted)">
            <?= fmtDate($ts['test_date']) ?>
          </div>
          <?php else: ?>
          <div style="font-size:.75rem;color:var(--muted)">Not yet taken</div>
          <?php endif; ?>
        </div>
        <i class="bi <?= $statusIcon ?> fs-4"></i>
      </div>

      <!-- Result badge -->
      <div class="d-flex align-items-center justify-content-between">
        <?= resultBadge($res) ?>
        <?php if ($summary): ?>
        <small style="font-size:.74rem;color:var(--muted);text-align:right;max-width:55%">
          <?= e($summary) ?>
        </small>
        <?php endif; ?>
      </div>

      <!-- Click to view hint -->
      <?php if ($ts): ?>
      <div class="mt-2" style="font-size:.73rem;color:var(--muted);text-align:right">
        <i class="bi bi-eye me-1"></i>Click to view details
      </div>
      <?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Progress bar -->
<div class="mers-card mb-4">
  <div class="mers-card-body py-3">
    <div class="d-flex justify-content-between mb-2">
      <span style="font-size:.88rem;font-weight:600">Overall Completion</span>
      <span style="font-size:.88rem;color:var(--muted)"><?= $passedCount ?> of 5 tests passed</span>
    </div>
    <div class="progress" style="height:12px;border-radius:6px">
      <div class="progress-bar bg-success"
           style="width:<?= ($passedCount/5)*100 ?>%;border-radius:6px;
                  transition:width 1s ease">
      </div>
    </div>
    <div class="d-flex justify-content-between mt-2">
      <?php foreach (REQUIRED_TESTS as $t):
        $res = $testStatus[$t]['result'] ?? null;
        $clr = match($res) {
          'Passed'=>'#198754','Failed'=>'#dc3545',
          'Pending'=>'#fd7e14',default=>'#ccc'
        };
        $sym = match($res) {
          'Passed'=>'✔','Failed'=>'✘','Pending'=>'⏳',default=>'–'
        };
      ?>
      <div style="font-size:.7rem;text-align:center;color:<?= $clr ?>;flex:1">
        <?= $sym ?><br>
        <span style="color:var(--muted)"><?= e(explode(' ', $t)[0]) ?></span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- ══════════════════════════════════════════════════════════
     FULL HISTORY TABLE
     ══════════════════════════════════════════════════════════ -->
<div class="mers-card">
  <div class="mers-card-head">
    <span>
      <i class="bi bi-clock-history me-2 text-primary"></i>
      Complete Test History
    </span>
    <span class="badge bg-secondary"><?= count($history) ?> record(s)</span>
  </div>
  <?php if ($history): ?>
  <div style="overflow-x:auto">
    <table class="table table-hover mers-table mb-0">
      <thead>
        <tr>
          <th class="ps-3">#</th>
          <th>Test Type</th>
          <th>Result</th>
          <th>Date</th>
          <th>Remarks</th>
          <th>Details</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($history as $i => $r):
        $det = !empty($r['details'] ?? null)
          ? json_decode($r['details'], true) : [];
        [$tIcon, $tColor] = $testConfig[$r['test_type']] ?? ['bi-clipboard2', '#6b7a90', '', ''];
      ?>
        <tr style="cursor:pointer"
            onclick='openTestDetail(<?= htmlspecialchars(json_encode([
              "test"    => $r["test_type"],
              "result"  => $r["result"],
              "date"    => $r["test_date"],
              "remarks" => $r["remarks"] ?? "",
              "details" => $det,
              "icon"    => $tIcon,
              "color"   => $tColor,
            ]), ENT_QUOTES) ?>)'
            title="Click to view details">
          <td class="ps-3 text-muted" style="font-size:.83rem"><?= $i + 1 ?></td>
          <td>
            <div class="d-flex align-items-center gap-2">
              <i class="bi <?= $tIcon ?>" style="color:<?= $tColor ?>;font-size:1rem"></i>
              <span style="font-weight:500;font-size:.88rem"><?= e($r['test_type']) ?></span>
            </div>
          </td>
          <td><?= resultBadge($r['result']) ?></td>
          <td style="font-size:.86rem"><?= fmtDate($r['test_date']) ?></td>
          <td style="font-size:.84rem;color:var(--muted)">
            <?= e($r['remarks'] ?: '—') ?>
          </td>
          <td>
            <?php if ($det): ?>
            <span class="badge bg-light text-dark border" style="font-size:.74rem">
              <i class="bi bi-eye me-1"></i>View
            </span>
            <?php else: ?>
            <span class="text-muted" style="font-size:.78rem">—</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php else: ?>
  <div class="mers-card-body text-center py-5 text-muted">
    <i class="bi bi-clipboard2-x fs-1 d-block mb-3 opacity-25"></i>
    <p class="mb-1">No test records found yet.</p>
    <small>Results will appear here once encoded by the clinic administrator.</small>
  </div>
  <?php endif; ?>
</div>

<!-- Info note -->
<div class="alert alert-info mt-3 d-flex align-items-center gap-2"
     style="font-size:.85rem;border-radius:10px">
  <i class="bi bi-info-circle-fill flex-shrink-0"></i>
  Test results are encoded by the school clinic. If you see an error in your records,
  please contact the clinic administrator.
</div>

<!-- ══════════════════════════════════════════════════════════
     TEST DETAIL MODAL
     Shows all structured fields for the selected test
     ══════════════════════════════════════════════════════════ -->
<div class="modal fade" id="testDetailModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content" style="border-radius:16px;overflow:hidden">

      <!-- Modal header (color changes per test) -->
      <div class="modal-header" id="detailHeader"
           style="border:none;padding:20px 24px">
        <div class="d-flex align-items-center gap-3">
          <div id="detailIconCircle"
               style="width:48px;height:48px;border-radius:12px;
                      display:flex;align-items:center;justify-content:center;
                      font-size:1.4rem;flex-shrink:0">
            <i id="detailIcon" class="bi"></i>
          </div>
          <div>
            <h5 class="modal-title mb-0" id="detailTestName"></h5>
            <small id="detailMeta" style="opacity:.7"></small>
          </div>
        </div>
        <button type="button" class="btn-close btn-close-white"
                data-bs-dismiss="modal"></button>
      </div>

      <!-- Result banner -->
      <div id="detailResultBanner"
           class="px-4 py-2 d-flex align-items-center gap-2"
           style="font-size:.9rem;font-weight:600">
        <i id="detailResultIcon" class="bi fs-5"></i>
        <span id="detailResultText"></span>
      </div>

      <!-- Modal body — structured fields -->
      <div class="modal-body px-4 pb-4 pt-3" id="detailBody">
        <!-- Populated by JS -->
      </div>

    </div>
  </div>
</div>

<!-- ══════════════════════════════════════════════════════════
     STYLES
     ══════════════════════════════════════════════════════════ -->
<style>
.test-card {
  border-radius: 14px;
  padding: 16px 18px;
  height: 100%;
  transition: transform .18s, box-shadow .18s;
}
.test-card.clickable {
  cursor: pointer;
}
.test-card.clickable:hover {
  transform: translateY(-3px);
  box-shadow: 0 10px 28px rgba(0,0,0,.1);
}
.test-icon-circle {
  width: 44px; height: 44px; border-radius: 11px; flex-shrink: 0;
  display: flex; align-items: center; justify-content: center;
  font-size: 1.2rem;
}

/* Detail rows inside modal */
.detail-section {
  margin-bottom: 20px;
}
.detail-section-title {
  font-size: .72rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .8px;
  color: #6b7a90;
  margin-bottom: 10px;
  padding-bottom: 4px;
  border-bottom: 1px solid #e2e8f0;
}
.detail-row {
  display: flex;
  align-items: flex-start;
  gap: 12px;
  padding: 8px 0;
  border-bottom: 1px solid #f3f4f6;
  font-size: .88rem;
}
.detail-row:last-child { border-bottom: none; }
.detail-label {
  min-width: 140px; max-width: 140px;
  color: #6b7a90; font-weight: 500; font-size: .83rem;
}
.detail-value { color: #1a2332; flex: 1; }
.detail-value.highlight { font-weight: 700; font-size: .95rem; }
.checked-list {
  display: flex; flex-wrap: wrap; gap: 6px; margin-top: 2px;
}
.checked-item {
  background: #f0f4f8; border: 1px solid #e2e8f0;
  border-radius: 6px; padding: 2px 10px;
  font-size: .8rem; color: #374151;
}
.not-taken-msg {
  text-align: center; padding: 40px 20px; color: #9ca3af;
}
</style>

<!-- ══════════════════════════════════════════════════════════
     JAVASCRIPT
     ══════════════════════════════════════════════════════════ -->
<script>
const testColors = {
  'General Check-up': { bg: '#dc3545', light: '#fef2f2' },
  'Blood Test':       { bg: '#1b6ca8', light: '#e8f4ff' },
  'Drug Test':        { bg: '#7c3aed', light: '#f5f3ff' },
  'Hearing Test':     { bg: '#d97706', light: '#fff7ed' },
  'Chest X-ray':      { bg: '#0891b2', light: '#ecfeff' },
};

const resultConfig = {
  Passed:     { bg: '#e6faf0', color: '#198754', icon: 'bi-check-circle-fill', text: 'PASSED' },
  Failed:     { bg: '#fef2f2', color: '#dc3545', icon: 'bi-x-circle-fill',     text: 'FAILED' },
  Pending:    { bg: '#fff8e6', color: '#fd7e14', icon: 'bi-clock-fill',         text: 'PENDING' },
  Incomplete: { bg: '#f8fafc', color: '#6b7a90', icon: 'bi-dash-circle-fill',   text: 'INCOMPLETE' },
};

function openTestDetail(data) {
  const tc  = testColors[data.test]   || { bg: '#0a1628', light: '#f8fafc' };
  const rc  = resultConfig[data.result] || resultConfig['Pending'];
  const det = data.details || {};

  // Header
  const header = document.getElementById('detailHeader');
  header.style.background = tc.bg;
  header.style.color      = '#fff';

  const circle = document.getElementById('detailIconCircle');
  circle.style.background = 'rgba(255,255,255,.18)';
  circle.style.color      = '#fff';

  document.getElementById('detailIcon').className     = 'bi ' + data.icon;
  document.getElementById('detailTestName').textContent = data.test;
  document.getElementById('detailMeta').textContent =
    (data.date ? 'Date taken: ' + formatDate(data.date) : 'No date recorded')
    + (data.remarks ? '  ·  ' + data.remarks : '');

  // Result banner
  const banner = document.getElementById('detailResultBanner');
  banner.style.background = rc.bg;
  banner.style.color      = rc.color;
  document.getElementById('detailResultIcon').className = 'bi ' + rc.icon + ' fs-5';
  document.getElementById('detailResultText').textContent = 'Result: ' + rc.text;

  // Body
  document.getElementById('detailBody').innerHTML = buildDetailBody(data.test, det, data.result, data.remarks);

  new bootstrap.Modal(document.getElementById('testDetailModal')).show();
}

function buildDetailBody(testType, det, result, remarks) {
  let html = '';

  // ── If no details stored yet ──
  if (!det || Object.keys(det).length === 0) {
    return `<div class="not-taken-msg">
      <i class="bi bi-clipboard2-x" style="font-size:2.5rem;display:block;margin-bottom:10px;opacity:.25"></i>
      <p>No detailed records available for this test.</p>
      <small>The clinic may not have encoded full details yet.</small>
    </div>`;
  }

  switch (testType) {

    // ─── GENERAL CHECK-UP ─────────────────────────────────────
    case 'General Check-up':
      html += section('Vital Signs', [
        ['Blood Pressure',     det.bp          || '—'],
        ['Heart Rate',         det.hr          ? det.hr + ' bpm' : '—'],
        ['Respiratory Rate',   det.rr          ? det.rr + ' breaths/min' : '—'],
        ['O₂ Saturation',      det.o2_sat      ? det.o2_sat + '%' : '—'],
        ['Temperature',        det.temperature ? det.temperature + ' °C' : '—'],
      ]);

      if (det.subjective) {
        html += section('Subjective Complaints', [
          ['Complaints', det.subjective],
        ]);
      }

      if (det.past_history?.length || det.past_history_others) {
        html += section('Past Medical History', [
          ['Conditions', det.past_history?.length
            ? checkedList(det.past_history) : '—'],
          ...(det.past_history_others
            ? [['Others / Notes', det.past_history_others]] : []),
        ], true);
      }

      if (det.family_history?.length || det.family_history_others) {
        html += section('Family History', [
          ['Conditions', det.family_history?.length
            ? checkedList(det.family_history) : '—'],
          ...(det.family_history_others
            ? [['Others', det.family_history_others]] : []),
        ], true);
      }

      if (det.physical_exam?.length || det.physical_exam_others) {
        html += section('Physical Examination', [
          ['Remarkable Findings', det.physical_exam?.length
            ? checkedList(det.physical_exam) : 'None'],
          ...(det.physical_exam_others
            ? [['Other Findings', det.physical_exam_others]] : []),
        ], true);
      }
      break;

    // ─── BLOOD TEST ───────────────────────────────────────────
    case 'Blood Test':
      html += section('Blood Typing Result', [
        ['Blood Type', det.blood_type || '—'],
      ]);
      break;

    // ─── CHEST X-RAY ──────────────────────────────────────────
    case 'Chest X-ray':
      const findingBadge = (val) => {
        if (!val) return '—';
        const isRef = val === 'For Referral';
        return `<span style="background:${isRef ? '#fef2f2' : '#e6faf0'};
                color:${isRef ? '#dc3545' : '#198754'};
                border:1px solid ${isRef ? '#fca5a5' : '#86efac'};
                border-radius:6px;padding:2px 10px;font-size:.83rem;font-weight:600">
                ${isRef ? '⚠ ' : '✔ '}${val}</span>`;
      };
      html += section('Radiological Findings', [
        ['Lungs / Pleural Cavity', findingBadge(det.lungs_findings)],
        ['Heart / Mediastinum',    findingBadge(det.heart_findings)],
        ['Bones',                  findingBadge(det.bones_findings)],
      ], true);
      if (det.impression) {
        html += section('Radiologist Impression', [
          ['Impression', det.impression],
        ]);
      }
      break;

    // ─── HEARING TEST ─────────────────────────────────────────
    case 'Hearing Test':
      const isRef = det.hearing_result && det.hearing_result.includes('Referral');
      html += section('Hearing Screening Result', [
        ['Hearing Status',
          `<span style="background:${isRef ? '#fef2f2' : '#e6faf0'};
            color:${isRef ? '#dc3545' : '#198754'};
            border:1px solid ${isRef ? '#fca5a5' : '#86efac'};
            border-radius:6px;padding:3px 12px;font-size:.86rem;font-weight:600">
            ${isRef ? '⚠ ' : '✔ '}${det.hearing_result || '—'}</span>`
        ],
      ], true);
      break;

    // ─── DRUG TEST ────────────────────────────────────────────
    case 'Drug Test':
      const drugBadge = (val) => {
        if (!val) return '—';
        const isPos = val === 'Positive';
        return `<span style="background:${isPos ? '#fef2f2' : '#e6faf0'};
                color:${isPos ? '#dc3545' : '#198754'};
                border:1px solid ${isPos ? '#fca5a5' : '#86efac'};
                border-radius:6px;padding:3px 12px;font-size:.86rem;font-weight:700">
                ${isPos ? '⚠ POSITIVE' : '✔ NEGATIVE'}</span>`;
      };
      html += section('Drug Test Results', [
        ['THC (Cannabis)',       drugBadge(det.thc_result)],
        ['Methamphetamine',      drugBadge(det.meth_result)],
        ['Amphetamine',          drugBadge(det.amp_result)],
        ['Cocaine',              drugBadge(det.coc_result)],
      ], true);
      break;

    default:
      html += `<p class="text-muted">No detail fields available for this test type.</p>`;
  }

  // Remarks always shown at bottom if present
  if (remarks) {
    html += section('Doctor\'s Remarks', [
      ['Notes', remarks],
    ]);
  }

  return html;
}

// ── HTML builders ────────────────────────────────────────────
function section(title, rows, rawHtml = false) {
  let html = `<div class="detail-section">
    <div class="detail-section-title">${title}</div>`;
  for (const [label, value] of rows) {
    html += `<div class="detail-row">
      <div class="detail-label">${label}</div>
      <div class="detail-value ${rawHtml ? '' : ''}">${rawHtml ? value : escHtml(String(value))}</div>
    </div>`;
  }
  html += '</div>';
  return html;
}

function checkedList(items) {
  if (!items || !items.length) return '—';
  return '<div class="checked-list">'
    + items.map(i => `<span class="checked-item"><i class="bi bi-check2 text-success me-1"></i>${escHtml(i)}</span>`).join('')
    + '</div>';
}

function escHtml(str) {
  return String(str)
    .replace(/&/g,'&amp;').replace(/</g,'&lt;')
    .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

function formatDate(d) {
  if (!d) return '—';
  return new Date(d).toLocaleDateString('en-PH',
    { year:'numeric', month:'long', day:'numeric' });
}
</script>

<?php require_once dirname(__DIR__, 2) . '/app/views/layouts/student_footer.php'; ?>
