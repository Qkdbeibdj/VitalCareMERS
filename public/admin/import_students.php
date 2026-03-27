<?php
// =============================================================
//  public/admin/import_students.php  —  Bulk Import (CSV / Excel)
//  Excel is converted to CSV in the browser via SheetJS before
//  uploading — no PHP library required.
// =============================================================
require_once dirname(__DIR__, 2) . '/app/core/Bootstrap.php';
Auth::requireAdmin();

$pageTitle    = 'Import Students';
$importResult = null;

// ── Normalise student code to 8-digit zero-padded format ─────
function normaliseStudentCode(string $raw): string|false
{
    $digits = preg_replace('/\D/', '', $raw);
    $num    = (int) $digits;
    if ($num <= 0 || $num > 99999999) return false;
    return str_pad($num, 8, '0', STR_PAD_LEFT);
}

// ── Handle POST — receives plain CSV regardless of source ─────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::verifyToken();

    $csvData = $_POST['csv_data'] ?? '';

    if ($csvData !== '') {
        $lines   = array_filter(explode("\n", trim($csvData)));
        $success = 0;
        $errors  = [];
        $first   = true;

        foreach ($lines as $line) {
            // Skip header row
            if ($first) { $first = false; continue; }

            $row = array_map('trim', str_getcsv($line));

            // Skip template notes row (row 2 in Excel template)
            if (!empty($row[0]) && stripos($row[0], 'digit') !== false) continue;

            if (count($row) < 7) { $errors[] = 'Row skipped — not enough columns.'; continue; }

            [$rawCode, $lname, $fname, $mname, $gender, $bdate, $email,
             $course, $year, $section, $contact]
                = array_pad($row, 11, '');

            $code = normaliseStudentCode($rawCode);
            if ($code === false) {
                $errors[] = "Skipped \"{$rawCode}\" — invalid student code. Must be a number (1–99999999).";
                continue;
            }

            if (!$email) { $errors[] = "Skipped {$code} — missing email."; continue; }

            $check = db()->prepare('SELECT id FROM students WHERE student_code = ? OR email = ?');
            $check->execute([$code, $email]);
            if ($check->fetch()) { $errors[] = "Skipped {$code} — duplicate ID or email."; continue; }

            try {
                $uid = UserModel::create($code, "$fname $lname", $email);
                StudentModel::create([
                    'student_code' => $code,
                    'last_name'    => $lname,
                    'first_name'   => $fname,
                    'middle_name'  => $mname,
                    'gender'       => $gender,
                    'birthdate'    => $bdate,
                    'course'       => $course ?: 'BS Marine Transportation',
                    'year_level'   => (int) ($year ?: 1),
                    'section'      => $section,
                    'contact_no'   => $contact,
                    'address'      => '',
                    'email'        => $email,
                ], $uid);
                $success++;
            } catch (Exception $e) {
                $errors[] = "Error on {$code}: " . $e->getMessage();
            }
        }

        AuditLog::write(Auth::id(), "IMPORT_STUDENTS count=$success", 'students');
        $importResult = compact('success', 'errors');
    }
}

require_once dirname(__DIR__, 2) . '/app/views/layouts/admin_header.php';
?>

<div class="row g-4">

  <!-- ── Upload form ── -->
  <div class="col-lg-6">
    <div class="mers-card">
      <div class="mers-card-head">
        <span><i class="bi bi-upload me-2 text-primary"></i>Upload File</span>
      </div>
      <div class="mers-card-body">

        <!-- Preview panel — shown after file is picked -->
        <div id="previewPanel" style="display:none" class="mb-4">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="fw-semibold" style="font-size:.88rem">
              <i class="bi bi-table me-1 text-primary"></i>
              Preview — <span id="previewCount">0</span> row(s) detected
            </span>
            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="clearFile()">
              <i class="bi bi-x me-1"></i>Clear
            </button>
          </div>
          <div style="max-height:220px;overflow:auto;border:1px solid #e2e8f0;border-radius:8px">
            <table class="table table-sm table-bordered mb-0" style="font-size:.78rem;white-space:nowrap">
              <thead id="previewHead" class="table-dark"></thead>
              <tbody id="previewBody"></tbody>
            </table>
          </div>
        </div>

        <form method="POST" id="importForm">
          <?= csrfInput() ?>
          <input type="hidden" name="csv_data" id="csvData">

          <div class="mb-3" id="fileInputWrap">
            <label class="form-label fw-semibold">Select CSV or Excel File</label>
            <input type="file" id="fileInput" class="form-control" accept=".csv,.xlsx,.xls">
            <div class="form-text">
              Accepts <strong>.xlsx</strong>, <strong>.xls</strong>, or <strong>.csv</strong>.
              Converted to CSV in your browser — no server library needed.
            </div>
          </div>

          <button type="submit" id="importBtn" class="btn btn-primary w-100" disabled>
            <i class="bi bi-cloud-upload-fill me-2"></i>Import Students
          </button>
        </form>

        <?php if ($importResult !== null): ?>
        <div class="mt-4">
          <div class="alert alert-success">
            <i class="bi bi-check-circle-fill me-2"></i>
            <strong><?= $importResult['success'] ?></strong> student(s) imported successfully.
          </div>
          <?php foreach ($importResult['errors'] as $err): ?>
          <div class="alert alert-warning py-2 mb-1" style="font-size:.84rem">
            <i class="bi bi-exclamation-triangle-fill me-1"></i><?= e($err) ?>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>

      </div>
    </div>
  </div>

  <!-- ── Format guide ── -->
  <div class="col-lg-6">
    <div class="mers-card">
      <div class="mers-card-head">
        <span><i class="bi bi-file-earmark-excel me-2 text-success"></i>Format Guide</span>
      </div>
      <div class="mers-card-body">
        <p class="text-muted mb-3" style="font-size:.87rem">
          Row 1 must be the header (it is skipped on import). Columns must be in this exact order:
        </p>
        <table class="table table-sm table-bordered" style="font-size:.82rem">
          <thead class="table-light">
            <tr><th>#</th><th>Column</th><th>Example</th><th>Required</th></tr>
          </thead>
          <tbody>
            <?php
            $cols = [
              ['student_code', '00000001',               '8-digit, zero-padded'],
              ['last_name',    'Santos',                  'Yes'],
              ['first_name',   'Maria',                   'Yes'],
              ['middle_name',  'Cruz',                    'No'],
              ['gender',       'Female',                  'Yes'],
              ['birthdate',    '2003-08-20',              'Yes (YYYY-MM-DD)'],
              ['email',        'maria@maritime.edu',      'Yes'],
              ['course',       'BS Marine Transportation','Yes'],
              ['year_level',   '1',                       'No (default 1)'],
              ['section',      'B',                       'No'],
              ['contact_no',   '09187654321',             'No'],
            ];
            foreach ($cols as $i => $c): ?>
            <tr>
              <td class="text-muted"><?= $i + 1 ?></td>
              <td><code><?= $c[0] ?></code></td>
              <td><?= e($c[1]) ?></td>
              <td><?= $c[2] ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <div class="alert alert-info mb-0" style="font-size:.83rem">
          <i class="bi bi-key-fill me-1"></i>
          Imported students get default password <strong>Student@2024</strong>.
        </div>
      </div>
    </div>
  </div>

</div>

<!-- SheetJS CDN — reads .xlsx/.xls in the browser, converts to CSV -->
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
<script>
let parsedCsv = '';

document.getElementById('fileInput').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;

    const ext = file.name.split('.').pop().toLowerCase();

    if (ext === 'csv') {
        // Plain CSV — read as text directly
        const reader = new FileReader();
        reader.onload = e => { parsedCsv = e.target.result; showPreview(parsedCsv); };
        reader.readAsText(file);
    } else if (ext === 'xlsx' || ext === 'xls') {
        // Excel — use SheetJS to convert to CSV in the browser
        const reader = new FileReader();
        reader.onload = e => {
            const data     = new Uint8Array(e.target.result);
            const workbook = XLSX.read(data, { type: 'array', cellDates: true });
            const sheet    = workbook.Sheets[workbook.SheetNames[0]];
            // Use CSV output so PHP receives the same format regardless of file type
            parsedCsv = XLSX.utils.sheet_to_csv(sheet, { dateNF: 'yyyy-mm-dd' });
            showPreview(parsedCsv);
        };
        reader.readAsArrayBuffer(file);
    } else {
        alert('Unsupported file type. Please select a .csv, .xlsx, or .xls file.');
        clearFile();
    }
});

function showPreview(csv) {
    const lines = csv.trim().split('\n').filter(l => l.trim());
    if (lines.length < 2) { alert('File appears to be empty or has only a header row.'); return; }

    // Populate hidden field
    document.getElementById('csvData').value = csv;
    document.getElementById('importBtn').disabled = false;

    // Build preview table (first 6 rows including header)
    const headers = parseCSVLine(lines[0]);
    const thead   = document.getElementById('previewHead');
    const tbody   = document.getElementById('previewBody');

    thead.innerHTML = '<tr>' + headers.map(h => `<th>${escHtml(h)}</th>`).join('') + '</tr>';

    const dataLines = lines.slice(1, 7); // up to 5 data rows
    tbody.innerHTML = dataLines.map(line => {
        const cells = parseCSVLine(line);
        return '<tr>' + cells.map(c => `<td>${escHtml(c)}</td>`).join('') + '</tr>';
    }).join('');

    const dataCount = lines.length - 1;
    document.getElementById('previewCount').textContent = dataCount;
    document.getElementById('previewPanel').style.display = 'block';
    document.getElementById('fileInputWrap').style.display = 'none';
}

function clearFile() {
    parsedCsv = '';
    document.getElementById('csvData').value = '';
    document.getElementById('importBtn').disabled = true;
    document.getElementById('previewPanel').style.display = 'none';
    document.getElementById('fileInputWrap').style.display = 'block';
    document.getElementById('fileInput').value = '';
}

function parseCSVLine(line) {
    // Simple RFC 4180 CSV parser
    const result = [];
    let cur = '', inQ = false;
    for (let i = 0; i < line.length; i++) {
        const ch = line[i];
        if (ch === '"') {
            if (inQ && line[i+1] === '"') { cur += '"'; i++; }
            else inQ = !inQ;
        } else if (ch === ',' && !inQ) {
            result.push(cur); cur = '';
        } else {
            cur += ch;
        }
    }
    result.push(cur);
    return result;
}

function escHtml(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
}
</script>

<?php require_once dirname(__DIR__, 2) . '/app/views/layouts/admin_footer.php'; ?>