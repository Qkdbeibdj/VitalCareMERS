<?php
// =============================================================
//  public/student/my_account.php  —  Change Password
// =============================================================
require_once dirname(__DIR__, 2) . '/app/core/Bootstrap.php';
Auth::requireStudent();

$pageTitle = 'My Account';
$student   = StudentModel::findByUserId(Auth::id());

// ── Handle POST ───────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::verifyToken();

    $current = $_POST['current_password'] ?? '';
    $new     = $_POST['new_password']     ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    $user = UserModel::findById(Auth::id());

    if (!password_verify($current, $user['password'])) {
        Flash::set('error', 'Current password is incorrect.');
    } elseif ($new !== $confirm) {
        Flash::set('error', 'New passwords do not match.');
    } else {
        $check = Auth::checkPasswordRules($new);
        if ($check !== true) {
            Flash::set('error', $check);
        } else {
            UserModel::changePassword(Auth::id(), $new);
            AuditLog::write(Auth::id(), 'CHANGE_PASSWORD', 'users', Auth::id());
            Flash::set('success', 'Password changed successfully. Please log in again.');
            Auth::logout();
        }
    }
    header('Location: ' . APP_URL . '/student/my_account.php'); exit;
}

require_once dirname(__DIR__, 2) . '/app/views/layouts/student_header.php';
?>

<div class="row g-4">

  <!-- Profile info card -->
  <div class="col-lg-5">
    <div class="mers-card">
      <div class="mers-card-body text-center py-5">
        <div style="width:80px;height:80px;border-radius:50%;margin:0 auto 16px;
             background:linear-gradient(135deg,#1b6ca8,#1e8bc3);
             display:flex;align-items:center;justify-content:center;font-size:2rem;color:#fff">
          <i class="bi bi-person-fill"></i>
        </div>
        <h5 style="font-family:'Playfair Display',serif;margin-bottom:4px">
          <?= e($student['first_name'] . ' ' . $student['last_name']) ?>
        </h5>
        <div class="text-muted" style="font-size:.85rem"><?= e($student['email']) ?></div>
        <div class="mt-2">
          <span class="badge bg-primary"><?= e($student['student_code']) ?></span>
        </div>
        <hr>
        <div class="text-start" style="font-size:.87rem">
          <?php
          $fields = [
            'Course'     => $student['course'],
            'Year Level' => 'Year ' . $student['year_level'],
            'Section'    => $student['section'] ?: '—',
            'Gender'     => $student['gender'],
            'Birthdate'  => fmtDate($student['birthdate']),
            'Contact'    => $student['contact_no'] ?: '—',
          ];
          foreach ($fields as $lbl => $val): ?>
          <div class="d-flex justify-content-between py-1 border-bottom">
            <span class="text-muted"><?= $lbl ?></span>
            <span style="font-weight:500;max-width:180px;text-align:right"><?= e($val) ?></span>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- Change password card -->
  <div class="col-lg-7">
    <div class="mers-card">
      <div class="mers-card-head">
        <span><i class="bi bi-shield-lock-fill me-2 text-warning"></i>Change Password</span>
      </div>
      <div class="mers-card-body">
        <form method="POST" novalidate>
          <?= csrfInput() ?>

          <div class="mb-3">
            <label class="form-label fw-semibold">Current Password</label>
            <input type="password" name="current_password" class="form-control"
                   placeholder="Enter current password" required autocomplete="current-password">
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">New Password</label>
            <input type="password" name="new_password" id="newPw" class="form-control"
                   placeholder="Enter new password" required autocomplete="new-password">
          </div>

          <div class="mb-4">
            <label class="form-label fw-semibold">Confirm New Password</label>
            <input type="password" name="confirm_password" id="confirmPw" class="form-control"
                   placeholder="Re-enter new password" required autocomplete="new-password">
            <div id="matchMsg" class="form-text"></div>
          </div>

          <!-- Password rules checker -->
          <div class="p-3 rounded-3 mb-4"
               style="background:#f8fafc;border:1px solid #e2e8f0;font-size:.82rem">
            <div style="font-weight:600;margin-bottom:6px">Password Requirements</div>
            <div id="r_len"   class="text-muted"><i class="bi bi-circle me-1"></i>At least 8 characters</div>
            <div id="r_upper" class="text-muted"><i class="bi bi-circle me-1"></i>At least one uppercase letter</div>
            <div id="r_num"   class="text-muted"><i class="bi bi-circle me-1"></i>At least one number</div>
          </div>

          <button type="submit" class="btn btn-warning w-100" style="font-weight:600;padding:12px">
            <i class="bi bi-shield-check me-2"></i>Update Password
          </button>
        </form>
      </div>
    </div>

    <div class="alert alert-info mt-3 d-flex gap-2" style="font-size:.84rem;border-radius:10px">
      <i class="bi bi-info-circle-fill flex-shrink-0 mt-1"></i>
      You will be logged out automatically after changing your password. Keep your credentials private.
    </div>
  </div>

</div>

<script>
const newPw     = document.getElementById('newPw');
const confirmPw = document.getElementById('confirmPw');
const matchMsg  = document.getElementById('matchMsg');

function checkRules() {
  const v = newPw.value;
  setRule('r_len',   v.length >= 8,            'At least 8 characters');
  setRule('r_upper', /[A-Z]/.test(v),           'At least one uppercase letter');
  setRule('r_num',   /[0-9]/.test(v),           'At least one number');
}
function setRule(id, ok, text) {
  const el = document.getElementById(id);
  el.className   = ok ? 'text-success' : 'text-muted';
  el.innerHTML   = (ok ? '<i class="bi bi-check-circle-fill me-1"></i>' : '<i class="bi bi-circle me-1"></i>') + text;
}
newPw.addEventListener('input', checkRules);
confirmPw.addEventListener('input', () => {
  if (!confirmPw.value) { matchMsg.textContent = ''; return; }
  const ok = newPw.value === confirmPw.value;
  matchMsg.className   = 'form-text ' + (ok ? 'text-success' : 'text-danger');
  matchMsg.textContent = ok ? '✔ Passwords match' : '✘ Passwords do not match';
});
</script>

<?php require_once dirname(__DIR__, 2) . '/app/views/layouts/student_footer.php'; ?>
