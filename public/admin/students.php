<?php
// =============================================================
//  public/admin/students.php  —  Manage Students
// =============================================================
require_once dirname(__DIR__, 2) . '/app/core/Bootstrap.php';
Auth::requireAdmin();

$pageTitle = 'Manage Students';

// ── Handle POST actions ──────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::verifyToken();
    $action = $_POST['_action'] ?? '';

    // ── Add student ──────────────────────────────────────────
    if ($action === 'add') {
        $rawCode = trim($_POST['student_code']);
        $digits  = preg_replace('/\D/', '', $rawCode);
        $num     = (int) $digits;
        $code    = ($num > 0 && $num <= 99999999)
                 ? str_pad($num, 8, '0', STR_PAD_LEFT)
                 : $rawCode; // fallback: keep as-is if format is unexpected
        $data = [
            'student_code' => $code,
            'last_name'    => trim($_POST['last_name']),
            'first_name'   => trim($_POST['first_name']),
            'middle_name'  => trim($_POST['middle_name']),
            'gender'       => $_POST['gender'],
            'birthdate'    => $_POST['birthdate'],
            'course'       => $_POST['course'],
            'year_level'   => (int) $_POST['year_level'],
            'section'      => trim($_POST['section']),
            'contact_no'   => trim($_POST['contact_no']),
            'address'      => trim($_POST['address']),
            'email'        => trim($_POST['email']),
        ];

        $userId    = UserModel::create($data['student_code'], $data['first_name'] . ' ' . $data['last_name'], $data['email']);
        $studentId = StudentModel::create($data, $userId);
        AuditLog::write(Auth::id(), 'ADD_STUDENT', 'students', $studentId, null, $data);
        Flash::set('success', 'Student added. Default password: Student@2024');
    }

    // ── Edit student ─────────────────────────────────────────
    if ($action === 'edit') {
        $id      = (int) $_POST['student_db_id'];
        $old     = StudentModel::findById($id);
        $rawCode = trim($_POST['student_code']);
        $digits  = preg_replace('/\D/', '', $rawCode);
        $num     = (int) $digits;
        $code    = ($num > 0 && $num <= 99999999)
                 ? str_pad($num, 8, '0', STR_PAD_LEFT)
                 : $rawCode;
        $data = [
            'student_code' => $code,
            'last_name'    => trim($_POST['last_name']),
            'first_name'   => trim($_POST['first_name']),
            'middle_name'  => trim($_POST['middle_name']),
            'gender'       => $_POST['gender'],
            'birthdate'    => $_POST['birthdate'],
            'course'       => $_POST['course'],
            'year_level'   => (int) $_POST['year_level'],
            'section'      => trim($_POST['section']),
            'contact_no'   => trim($_POST['contact_no']),
            'address'      => trim($_POST['address']),
            'email'        => trim($_POST['email']),
        ];
        StudentModel::update($id, $data);
        AuditLog::write(Auth::id(), 'EDIT_STUDENT', 'students', $id, $old, $data);
        Flash::set('success', 'Student record updated.');
    }

    // ── Delete student ───────────────────────────────────────
    if ($action === 'delete') {
        $id = (int) $_POST['student_db_id'];
        StudentModel::delete($id);
        AuditLog::write(Auth::id(), 'DELETE_STUDENT', 'students', $id);
        Flash::set('warning', 'Student deleted.');
    }

    header('Location: ' . APP_URL . '/admin/students.php'); exit;
}

// ── Fetch all students (one row per student, aggregated pass count) ──
// StudentModel::all() MUST use GROUP BY s.id:
//
//   SELECT s.*, u.email,
//          COUNT(CASE WHEN mr.status = 'passed' THEN 1 END) AS passed_count
//   FROM   students s
//   LEFT JOIN users           u  ON u.id         = s.user_id
//   LEFT JOIN medical_records mr ON mr.student_id = s.id
//   GROUP BY s.id
//   ORDER BY s.last_name, s.first_name
//
$students = StudentModel::all();

require_once dirname(__DIR__, 2) . '/app/views/layouts/admin_header.php';
?>

<!-- ── Toolbar ─────────────────────────────────────────────── -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">

  <!-- Course filter (left) -->
  <div class="d-flex align-items-center gap-2">
    <label class="fw-semibold text-muted small mb-0">Filter by Course:</label>
    <select id="courseFilter" class="form-select form-select-sm" style="min-width:220px">
      <option value="">All Courses</option>
      <option value="BS Marine Transportation">BSMT — BS Marine Transportation</option>
      <option value="BS Marine Engineering">BSME — BS Marine Engineering</option>
    </select>
  </div>

  <!-- Action buttons (right) -->
  <div class="d-flex gap-2">
    <a href="<?= APP_URL ?>/admin/import_students.php" class="btn btn-outline-secondary">
      <i class="bi bi-upload me-1"></i>Import CSV
    </a>
    <button class="btn btn-primary" onclick="openAddModal()">
      <i class="bi bi-person-plus-fill me-1"></i>Add Student
    </button>
  </div>
</div>

<!-- ── Students table ──────────────────────────────────────── -->
<!-- NOTE: NO 'mers-datatable' class here. app.js auto-inits every
     .mers-datatable element on DOMContentLoaded, which would create
     a duplicate instance and make our dt variable useless.
     This table is initialised manually below instead. -->
<div class="mers-card">
  <div class="mers-card-body p-0">
    <table class="table table-hover mers-table mb-0" id="studentsTable">
      <thead>
        <tr>
          <th class="ps-3">Student ID</th>
          <th>Full Name</th>
          <th>Course</th>
          <th>Year</th>
          <th>Tests Passed</th>
          <th>Eligible</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($students as $s):
        $eligible = StudentModel::isEligible($s['id']);
        $passed   = (int) ($s['passed_count'] ?? 0);
      ?>
        <tr>
          <td class="ps-3"><code><?= e($s['student_code']) ?></code></td>
          <td>
            <div style="font-weight:500"><?= e($s['last_name'] . ', ' . $s['first_name']) ?></div>
            <small class="text-muted"><?= e($s['email']) ?></small>
          </td>
          <!--
            data-search="plain course text" so DataTables searches this
            value instead of the raw "<small>BSME</small>" HTML.
          -->
          <td data-search="<?= e($s['course']) ?>" style="max-width:170px">
            <small><?= e($s['course']) ?></small>
          </td>
          <td>Year <?= (int) $s['year_level'] ?></td>
          <td>
            <div class="d-flex align-items-center gap-2">
              <div class="progress flex-grow-1" style="height:6px;max-width:70px">
                <div class="progress-bar bg-success"
                     style="width:<?= min(100, ($passed / 5) * 100) ?>%"></div>
              </div>
              <small><?= $passed ?>/5</small>
            </div>
          </td>
          <td>
            <?= $eligible
              ? '<span class="badge bg-success">Yes</span>'
              : '<span class="badge bg-warning text-dark">No</span>' ?>
          </td>
          <td>
            <div class="d-flex gap-1">
              <a href="<?= APP_URL ?>/admin/medical_records.php?student_id=<?= $s['id'] ?>"
                 class="btn btn-sm btn-outline-primary py-0 px-2" title="Test Results">
                <i class="bi bi-clipboard2-pulse"></i>
              </a>
              <button class="btn btn-sm btn-outline-secondary py-0 px-2" title="Edit"
                      onclick='openEditModal(<?= json_encode($s) ?>)'>
                <i class="bi bi-pencil-fill"></i>
              </button>
              <form method="POST" class="d-inline"
                    onsubmit="return confirmDelete('Delete <?= e($s['first_name']) ?>?')">
                <?= csrfInput() ?>
                <input type="hidden" name="_action"       value="delete">
                <input type="hidden" name="student_db_id" value="<?= $s['id'] ?>">
                <button class="btn btn-sm btn-outline-danger py-0 px-2" type="submit">
                  <i class="bi bi-trash-fill"></i>
                </button>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- ── Add / Edit Modal ────────────────────────────────────── -->
<div class="modal fade" id="studentModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form method="POST" class="modal-content">
      <?= csrfInput() ?>
      <input type="hidden" name="_action"       id="modalAction" value="add">
      <input type="hidden" name="student_db_id" id="modalDbId"   value="">

      <div class="modal-header">
        <h5 class="modal-title" id="modalTitle">Add Student</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label fw-semibold">Student ID <span class="text-danger">*</span></label>
            <input type="text" name="student_code" id="f_code" class="form-control"
                   placeholder="00000001" pattern="\d{8}"
                   title="8-digit zero-padded number, e.g. 00000001"
                   required>
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">Last Name <span class="text-danger">*</span></label>
            <input type="text" name="last_name" id="f_lname" class="form-control" required>
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">First Name <span class="text-danger">*</span></label>
            <input type="text" name="first_name" id="f_fname" class="form-control" required>
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">Middle Name</label>
            <input type="text" name="middle_name" id="f_mname" class="form-control">
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">Gender <span class="text-danger">*</span></label>
            <select name="gender" id="f_gender" class="form-select" required>
              <option value="">— Select —</option>
              <option>Male</option>
              <option>Female</option>
              <option>Other</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">Birthdate <span class="text-danger">*</span></label>
            <input type="date" name="birthdate" id="f_bdate" class="form-control" required>
          </div>
          <div class="col-md-8">
            <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
            <input type="email" name="email" id="f_email" class="form-control" required>
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">Contact No.</label>
            <input type="text" name="contact_no" id="f_contact" class="form-control">
          </div>
          <div class="col-md-7">
            <label class="form-label fw-semibold">Course <span class="text-danger">*</span></label>
            <select name="course" id="f_course" class="form-select" required>
              <option value="">— Select Course —</option>
              <?php foreach (MARITIME_COURSES as $c): ?>
                <option><?= e($c) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label fw-semibold">Year Level <span class="text-danger">*</span></label>
            <select name="year_level" id="f_year" class="form-select">
              <?php for ($y = 1; $y <= 5; $y++): ?>
                <option value="<?= $y ?>">Year <?= $y ?></option>
              <?php endfor; ?>
            </select>
          </div>
          <div class="col-md-2">
            <label class="form-label fw-semibold">Section</label>
            <input type="text" name="section" id="f_section" class="form-control">
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold">Address</label>
            <textarea name="address" id="f_address" class="form-control" rows="2"></textarea>
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-floppy-fill me-1"></i>Save Student
        </button>
      </div>
    </form>
  </div>
</div>

<script>
// ── DataTable init ───────────────────────────────────────────
// The table has NO 'mers-datatable' class so app.js leaves it alone.
// We init it ourselves here inside DOMContentLoaded — same event
// app.js uses — so jQuery and DataTables are guaranteed loaded.
// `dt` is var (not const/let) so it is accessible in the filter handler.
var dt;

document.addEventListener('DOMContentLoaded', function () {

    dt = $('#studentsTable').DataTable({
        responsive: true,
        pageLength: 25,
        order: [[1, 'asc']],   // sort by Full Name (col 1) A→Z by default
        columnDefs: [
            { orderable: false, targets: [4, 6] }
        ],
        language: {
            search:            'Search students:',
            searchPlaceholder: 'Name, ID, email…',
            lengthMenu:        'Show _MENU_ students',
            info:              'Showing _START_–_END_ of _TOTAL_ students',
            emptyTable:        'No students found.'
        }
    });

    // ── Course filter ────────────────────────────────────────
    // Each Course <td> carries data-search="BSME" (plain text).
    // DataTables uses that value for searching instead of the
    // raw cell HTML which contains <small>…</small> tags.
    // Exact-match regex prevents "BSM" matching "BSMT", etc.
    document.getElementById('courseFilter').addEventListener('change', function () {
        var val = this.value.trim();
        if (val === '') {
            dt.column(2).search('', false, false).draw();
        } else {
            var escaped = val.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            dt.column(2).search('^' + escaped + '$', true, false).draw();
        }
    });

});

// ── Modal helpers (global scope — called from inline onclick) ─
function openAddModal() {
    document.getElementById('modalAction').value      = 'add';
    document.getElementById('modalTitle').textContent = 'Add New Student';
    document.getElementById('modalDbId').value        = '';
    ['f_code','f_lname','f_fname','f_mname','f_email','f_contact','f_section','f_address']
        .forEach(function (id) { document.getElementById(id).value = ''; });
    document.getElementById('f_gender').value = '';
    document.getElementById('f_course').value = '';
    document.getElementById('f_year').value   = '1';
    document.getElementById('f_bdate').value  = '';
    new bootstrap.Modal(document.getElementById('studentModal')).show();
}

function openEditModal(s) {
    document.getElementById('modalAction').value      = 'edit';
    document.getElementById('modalTitle').textContent = 'Edit Student';
    document.getElementById('modalDbId').value        = s.id;
    document.getElementById('f_code').value           = s.student_code;
    document.getElementById('f_lname').value          = s.last_name;
    document.getElementById('f_fname').value          = s.first_name;
    document.getElementById('f_mname').value          = s.middle_name  || '';
    document.getElementById('f_gender').value         = s.gender;
    document.getElementById('f_bdate').value          = s.birthdate;
    document.getElementById('f_email').value          = s.email;
    document.getElementById('f_contact').value        = s.contact_no   || '';
    document.getElementById('f_course').value         = s.course;
    document.getElementById('f_year').value           = s.year_level;
    document.getElementById('f_section').value        = s.section      || '';
    document.getElementById('f_address').value        = s.address      || '';
    new bootstrap.Modal(document.getElementById('studentModal')).show();
}
</script>

<?php require_once dirname(__DIR__, 2) . '/app/views/layouts/admin_footer.php'; ?>