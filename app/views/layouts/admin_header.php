<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= e($pageTitle ?? 'Admin') ?> — <?= APP_NAME ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
  <style>
    :root {
      --navy:#0a1628; --navy2:#112240; --gold:#c9a84c; --gold2:#f0c96b;
      --sea:#1b6ca8;  --sea2:#1e8bc3;
      --bg:#f0f4f8;   --surface:#ffffff; --border:#e2e8f0;
      --text:#1a2332; --muted:#6b7a90;
      --sidebar-w:264px; --topbar-h:58px; --r:12px;
    }
    *, *::before, *::after { box-sizing:border-box; margin:0; padding:0; }
    body { font-family:'DM Sans',sans-serif; background:var(--bg); color:var(--text); }
    a { text-decoration:none; }

    /* ── Sidebar ── */
    .sidebar {
      position:fixed; inset:0 auto 0 0; width:var(--sidebar-w);
      background:linear-gradient(180deg,var(--navy) 0%,var(--navy2) 100%);
      display:flex; flex-direction:column; z-index:300; overflow-y:auto;
      transition:transform .28s ease;
    }
    .sidebar-brand {
      display:flex; align-items:center; gap:11px;
      padding:20px 18px; border-bottom:1px solid rgba(255,255,255,.08);
      flex-shrink:0;
    }
    .brand-icon {
      width:42px; height:42px; border-radius:10px; flex-shrink:0;
      background:linear-gradient(135deg,var(--gold),var(--gold2));
      display:flex; align-items:center; justify-content:center;
      font-size:1.2rem; color:var(--navy);
    }
    .brand-name { display:block; font-size:.92rem; font-weight:700; color:#fff; }
    .brand-sub  { display:block; font-size:.68rem; color:rgba(255,255,255,.38); margin-top:1px; }
    .sidebar-nav { flex:1; padding:12px 0 8px; display:flex; flex-direction:column; }
    .nav-label {
      padding:10px 18px 3px;
      font-size:.67rem; font-weight:600;
      text-transform:uppercase; letter-spacing:1.1px;
      color:rgba(255,255,255,.26);
    }
    .nav-link {
      display:flex; align-items:center; gap:11px;
      padding:9px 18px; color:rgba(255,255,255,.6);
      font-size:.87rem; font-weight:500;
      border-left:3px solid transparent; transition:all .18s;
    }
    .nav-link i { width:18px; text-align:center; font-size:.98rem; }
    .nav-link:hover { color:#fff; background:rgba(255,255,255,.06); }
    .nav-link.active { color:#fff; background:rgba(201,168,76,.13); border-left-color:var(--gold); }
    .sidebar-footer {
      display:flex; align-items:center; gap:9px;
      padding:13px 16px; border-top:1px solid rgba(255,255,255,.08); flex-shrink:0;
    }
    .sf-avatar {
      width:34px; height:34px; border-radius:50%; flex-shrink:0;
      background:linear-gradient(135deg,var(--sea),var(--sea2));
      display:flex; align-items:center; justify-content:center; color:#fff; font-size:.9rem;
    }
    .sf-info { flex:1; min-width:0; }
    .sf-name { display:block; font-size:.8rem; font-weight:600; color:#fff; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    .sf-role { display:block; font-size:.68rem; color:rgba(255,255,255,.38); }
    .sf-logout { color:rgba(255,255,255,.38); font-size:1.05rem; transition:color .18s; }
    .sf-logout:hover { color:#f87171; }

    /* ── Page shell ── */
    .page-shell { margin-left:var(--sidebar-w); min-height:100vh; display:flex; flex-direction:column; }
    .topbar {
      height:var(--topbar-h); background:var(--surface); border-bottom:1px solid var(--border);
      display:flex; align-items:center; justify-content:space-between;
      padding:0 26px; position:sticky; top:0; z-index:200; flex-shrink:0;
    }
    .topbar-title { font-family:'Playfair Display',serif; font-size:1.28rem; color:var(--navy); margin:0; }
    .topbar-date  { font-size:.82rem; color:var(--muted); }
    .topbar-toggle {
      background:none; border:1px solid var(--border); border-radius:8px;
      padding:4px 10px; font-size:1.15rem; cursor:pointer; margin-right:12px;
    }
    .flash-region { padding:14px 26px 0; }
    .flash-region .alert { border-radius:var(--r); font-size:.9rem; }
    .main-content { padding:22px 26px; flex:1; }

    /* ── Cards ── */
    .mers-card { background:var(--surface); border:1px solid var(--border); border-radius:var(--r); overflow:hidden; }
    .mers-card-head {
      padding:13px 20px; border-bottom:1px solid var(--border);
      display:flex; align-items:center; justify-content:space-between;
      font-weight:600; font-size:.91rem;
    }
    .mers-card-body { padding:20px; }
    .stat-card {
      background:var(--surface); border:1px solid var(--border);
      border-radius:var(--r); padding:18px 20px;
      transition:transform .2s, box-shadow .2s;
    }
    .stat-card:hover { transform:translateY(-2px); box-shadow:0 8px 22px rgba(0,0,0,.07); }
    .stat-icon { width:44px; height:44px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:1.2rem; }
    .stat-num   { font-size:1.9rem; font-weight:700; line-height:1.1; }
    .stat-label { color:var(--muted); font-size:.82rem; margin-top:3px; }

    /* ── Table ── */
    .mers-table th { font-size:.74rem; text-transform:uppercase; letter-spacing:.5px; color:var(--muted); font-weight:600; background:#fafbfd; }
    .mers-table td { font-size:.87rem; vertical-align:middle; }

    /* ── Mobile ── */
    .sidebar-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,.45); z-index:290; }
    @media (max-width:992px) {
      .sidebar         { transform:translateX(-100%); }
      .page-shell      { margin-left:0; }
      .sidebar.open    { transform:translateX(0); }
      .sidebar-overlay.open { display:block; }
    }
  </style>
</head>
<body>
<?php $activePage = basename($_SERVER['PHP_SELF']); ?>

<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <div class="brand-icon"><i class="bi bi-compass-fill"></i></div>
    <div>
      <strong class="brand-name">Maritime MERS</strong>
      <span class="brand-sub">Admin Panel</span>
    </div>
  </div>

  <nav class="sidebar-nav">
    <span class="nav-label">Overview</span>
    <a href="<?= APP_URL ?>/admin/dashboard.php"
       class="nav-link <?= $activePage==='dashboard.php'?'active':''?>">
      <i class="bi bi-speedometer2"></i>Dashboard
    </a>

    <span class="nav-label">Students</span>
    <a href="<?= APP_URL ?>/admin/students.php"
       class="nav-link <?= $activePage==='students.php'?'active':''?>">
      <i class="bi bi-people-fill"></i>Manage Students
    </a>
    <a href="<?= APP_URL ?>/admin/import_students.php"
       class="nav-link <?= $activePage==='import_students.php'?'active':''?>">
      <i class="bi bi-upload"></i>Import CSV / Excel
    </a>

    <span class="nav-label">Medical</span>
    <a href="<?= APP_URL ?>/admin/medical_records.php"
       class="nav-link <?= $activePage==='medical_records.php'?'active':''?>">
      <i class="bi bi-clipboard2-pulse-fill"></i>Test Results
    </a>

    <span class="nav-label">Certificates</span>
    <a href="<?= APP_URL ?>/admin/certificates.php"
       class="nav-link <?= $activePage==='certificates.php'?'active':''?>">
      <i class="bi bi-patch-check-fill"></i>Certificates
    </a>

    <span class="nav-label">Reports &amp; Logs</span>
    <a href="<?= APP_URL ?>/admin/reports.php"
       class="nav-link <?= $activePage==='reports.php'?'active':''?>">
      <i class="bi bi-bar-chart-fill"></i>Reports
    </a>
    <a href="<?= APP_URL ?>/admin/audit_logs.php"
       class="nav-link <?= $activePage==='audit_logs.php'?'active':''?>">
      <i class="bi bi-journal-text"></i>Audit Logs
    </a>
  </nav>

  <div class="sidebar-footer">
    <div class="sf-avatar"><i class="bi bi-person-fill"></i></div>
    <div class="sf-info">
      <span class="sf-name"><?= e($_SESSION['uname'] ?? '') ?></span>
      <span class="sf-role">Administrator</span>
    </div>
    <a href="<?= APP_URL ?>/logout.php" class="sf-logout" title="Logout">
      <i class="bi bi-box-arrow-right"></i>
    </a>
  </div>
</aside>

<div class="page-shell">
  <header class="topbar">
    <div class="d-flex align-items-center">
      <button class="topbar-toggle d-lg-none" onclick="sidebarOpen()">
        <i class="bi bi-list"></i>
      </button>
      <h1 class="topbar-title"><?= e($pageTitle ?? '') ?></h1>
    </div>
    <span class="topbar-date">
      <i class="bi bi-calendar3 me-1"></i><?= date('F d, Y') ?>
    </span>
  </header>

  <div class="flash-region">
    <?php Flash::render(); ?>
  </div>

  <main class="main-content">
