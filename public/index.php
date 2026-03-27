<?php
// =============================================================
//  public/index.php  —  Login Page
// =============================================================
require_once dirname(__DIR__) . '/app/core/Bootstrap.php';

if (!empty($_SESSION['uid'])) {
    header('Location: ' . (Auth::isAdmin()
        ? APP_URL . '/admin/dashboard.php'
        : APP_URL . '/student/dashboard.php'));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');
    if (!$email || !$password) {
        $error = 'Please enter your email and password.';
    } else {
        $user = Auth::attempt($email, $password);
        if ($user) {
            header('Location: ' . ($user['role'] === 'admin'
                ? APP_URL . '/admin/dashboard.php'
                : APP_URL . '/student/dashboard.php'));
            exit;
        }
        $error = 'Invalid email or password.';
    }
}
$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login — <?= APP_NAME ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <style>
    :root {
      --navy:#0a1628; --navy2:#112240; --navy3:#0e3460;
      --gold:#c9a84c; --gold2:#f0c96b;
      --sea:#1b6ca8;  --sea2:#1e8bc3;
      --muted:#8892a4; --white:#f8fafc;
    }
    *, *::before, *::after { box-sizing:border-box; margin:0; padding:0; }
    body {
      font-family:'DM Sans',sans-serif;
      min-height:100vh; background:var(--navy);
      display:flex; align-items:center; justify-content:center;
      overflow:hidden; position:relative;
    }
    body::before {
      content:''; position:fixed; inset:0;
      background:linear-gradient(160deg,#0a1628 0%,#0d2244 40%,#0e3460 70%,#0a1628 100%);
      z-index:0;
    }

    /* Animated waves */
    .wave, .wave2 { position:fixed; bottom:0; left:0; width:200%; z-index:0; }
    .wave {
      height:180px;
      background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 120'%3E%3Cpath fill='%230e3460' fill-opacity='0.4' d='M0,64L48,69.3C96,75,192,85,288,80C384,75,480,53,576,48C672,43,768,53,864,58.7C960,64,1056,64,1152,58.7C1248,53,1344,43,1392,37.3L1440,32L1440,120L0,120Z'/%3E%3C/svg%3E") repeat-x bottom;
      animation:wave 9s linear infinite; opacity:.6;
    }
    .wave2 {
      height:140px;
      background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 100'%3E%3Cpath fill='%231b6ca8' fill-opacity='0.2' d='M0,32L60,42.7C120,53,240,75,360,74.7C480,75,600,53,720,48C840,43,960,53,1080,58.7C1200,64,1320,64,1380,64L1440,64L1440,100L0,100Z'/%3E%3C/svg%3E") repeat-x bottom;
      animation:wave 14s linear infinite reverse; opacity:.5;
    }
    @keyframes wave { from{transform:translateX(0)} to{transform:translateX(-50%)} }

    /* Login card */
    .login-card {
      position:relative; z-index:10;
      display:flex; width:min(860px,95vw);
      border-radius:20px; overflow:hidden;
      box-shadow:0 32px 80px rgba(0,0,0,.55);
    }

    /* Left branding panel */
    .login-brand {
      flex:1; padding:52px 42px;
      background:linear-gradient(150deg,#112240,#0e3460);
      display:flex; flex-direction:column;
      align-items:center; justify-content:center; text-align:center;
      border-right:1px solid rgba(201,168,76,.16);
    }
    .brand-compass {
      width:86px; height:86px; border-radius:50%;
      background:linear-gradient(135deg,var(--gold),var(--gold2));
      display:flex; align-items:center; justify-content:center;
      font-size:2.4rem; color:var(--navy);
      box-shadow:0 0 36px rgba(201,168,76,.38);
      margin-bottom:20px;
    }
    .brand-title {
      font-family:'Playfair Display',serif;
      font-size:1.8rem; color:var(--white); line-height:1.25; margin-bottom:8px;
    }
    .brand-line { width:46px; height:3px; background:var(--gold); border-radius:2px; margin:14px auto; }
    .brand-desc { color:var(--muted); font-size:.88rem; line-height:1.65; }
    .brand-pills { display:flex; gap:7px; justify-content:center; flex-wrap:wrap; margin-top:18px; }
    .brand-pill {
      background:rgba(201,168,76,.1); border:1px solid rgba(201,168,76,.26);
      color:var(--gold2); font-size:.72rem; padding:3px 10px; border-radius:20px;
    }

    /* Right form panel */
    .login-form { flex:1; padding:52px 46px; background:#0a1628; }
    .form-title  { font-family:'Playfair Display',serif; font-size:1.5rem; color:var(--white); margin-bottom:5px; }
    .form-sub    { color:var(--muted); font-size:.87rem; margin-bottom:30px; }

    .field-lbl { display:block; color:#a8b4c8; font-size:.82rem; font-weight:500; margin-bottom:5px; }
    .field-grp { display:flex; }
    .field-icon {
      background:rgba(255,255,255,.05); border:1px solid rgba(255,255,255,.1);
      border-right:none; border-radius:10px 0 0 10px;
      padding:11px 13px; color:var(--muted);
      display:flex; align-items:center;
    }
    .field-input {
      flex:1; background:rgba(255,255,255,.05); border:1px solid rgba(255,255,255,.1);
      color:var(--white); padding:11px 14px;
      font-size:.93rem; font-family:'DM Sans',sans-serif;
      outline:none; transition:all .2s;
      border-radius:0 10px 10px 0;
    }
    .field-input.no-right-radius { border-radius:0; }
    .field-input:focus {
      background:rgba(255,255,255,.08); border-color:var(--gold);
      box-shadow:0 0 0 3px rgba(201,168,76,.14);
    }
    .field-input::placeholder { color:var(--muted); }
    .field-eye {
      background:rgba(255,255,255,.05); border:1px solid rgba(255,255,255,.1);
      border-left:none; border-radius:0 10px 10px 0;
      padding:0 13px; color:var(--muted); cursor:pointer;
      display:flex; align-items:center; transition:color .2s;
    }
    .field-eye:hover { color:var(--white); }

    .btn-signin {
      width:100%; padding:12px; border:none; border-radius:10px; cursor:pointer;
      background:linear-gradient(135deg,var(--gold),var(--gold2));
      color:var(--navy); font-weight:700; font-size:.98rem;
      font-family:'DM Sans',sans-serif; letter-spacing:.4px;
      transition:all .22s; margin-top:6px;
    }
    .btn-signin:hover { transform:translateY(-2px); box-shadow:0 8px 24px rgba(201,168,76,.3); }

    .err-alert {
      background:rgba(220,53,69,.1); border:1px solid rgba(220,53,69,.3);
      color:#f87171; border-radius:9px; padding:11px 14px;
      font-size:.85rem; display:flex; align-items:center; gap:8px; margin-bottom:18px;
    }
    .demo-box {
      background:rgba(27,108,168,.1); border:1px solid rgba(27,108,168,.22);
      border-radius:9px; padding:13px 15px; margin-top:20px;
      font-size:.79rem; color:var(--muted);
    }
    .demo-box strong { color:var(--sea2); }

    @media (max-width:580px) {
      .login-brand { display:none; }
      .login-form  { padding:38px 26px; }
    }
  </style>
</head>
<body>
<div class="wave"></div>
<div class="wave2"></div>

<div class="login-card">

  <!-- Left branding panel -->
  <div class="login-brand">
    <div class="brand-compass"><i class="bi bi-compass-fill"></i></div>
    <h1 class="brand-title">Maritime<br>Medical Record<br>System</h1>
    <div class="brand-line"></div>
    <p class="brand-desc">Manage medical certifications for maritime students with ease, security, and compliance.</p>
    <div class="brand-pills">
      <span class="brand-pill"><i class="bi bi-shield-check"></i> Secure</span>
      <span class="brand-pill"><i class="bi bi-patch-check"></i> Certified</span>
      <span class="brand-pill"><i class="bi bi-people"></i> Multi-role</span>
    </div>
  </div>

  <!-- Right form panel -->
  <div class="login-form">
    <h2 class="form-title">Welcome back</h2>
    <p class="form-sub">Sign in to access your account</p>

    <?php if ($error): ?>
    <div class="err-alert">
      <i class="bi bi-exclamation-circle-fill"></i> <?= e($error) ?>
    </div>
    <?php endif; ?>

    <?php if ($msg === 'login_required'): ?>
    <div class="err-alert">
      <i class="bi bi-lock-fill"></i> Your session expired. Please sign in again.
    </div>
    <?php endif; ?>

    <form method="POST" novalidate>
      <?= csrfInput() ?>

      <div style="margin-bottom:18px">
        <label class="field-lbl">Email Address</label>
        <div class="field-grp">
          <div class="field-icon"><i class="bi bi-envelope-fill"></i></div>
          <input type="email" name="email" class="field-input"
                 placeholder="your@email.com"
                 value="<?= e($_POST['email'] ?? '') ?>"
                 autocomplete="username" required>
        </div>
      </div>

      <div style="margin-bottom:22px">
        <label class="field-lbl">Password</label>
        <div class="field-grp">
          <div class="field-icon"><i class="bi bi-lock-fill"></i></div>
          <input type="password" name="password" id="pwInput"
                 class="field-input no-right-radius"
                 placeholder="••••••••"
                 autocomplete="current-password" required>
          <button type="button" class="field-eye" onclick="togglePw()">
            <i class="bi bi-eye" id="eyeIcon"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="btn-signin">
        <i class="bi bi-box-arrow-in-right" style="margin-right:8px"></i>Sign In
      </button>
    </form>

    <div class="demo-box">
      <strong>Demo Credentials</strong><br>
      Admin &nbsp;: <strong>admin@maritime.edu</strong> / <strong>Admin@2024</strong><br>
      Student: <strong>juan@maritime.edu</strong> / <strong>Student@2024</strong>
    </div>
  </div>

</div><!-- /.login-card -->

<script>
function togglePw() {
  var f = document.getElementById('pwInput');
  var i = document.getElementById('eyeIcon');
  f.type = f.type === 'password' ? 'text' : 'password';
  i.className = f.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
}
</script>
</body>
</html>
