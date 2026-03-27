<?php
// =============================================================
//  public/install.php  —  One-click Database Installer
//
//  Usage:
//    1. Open http://localhost/mers/public/install.php
//    2. Fill in your DB credentials and click Install
//    3. DELETE this file after successful installation!
// =============================================================

$step    = 0;
$errors  = [];
$success = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $host    = trim($_POST['db_host']    ?? 'localhost');
    $user    = trim($_POST['db_user']    ?? 'root');
    $pass    = trim($_POST['db_pass']    ?? '');
    $dbname  = trim($_POST['db_name']    ?? 'maritime_mers');
    $appUrl  = rtrim(trim($_POST['app_url'] ?? ''), '/');

    // ── 1. Test connection ────────────────────────────────────
    try {
        $pdo = new PDO(
            "mysql:host=$host;charset=utf8mb4",
            $user, $pass,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        $success[] = "✔ Connected to MySQL on <code>$host</code>";
    } catch (PDOException $e) {
        $errors[] = "✘ Cannot connect to MySQL: " . $e->getMessage();
        goto done;
    }

    // ── 2. Create database ────────────────────────────────────
    try {
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo->exec("USE `$dbname`");
        $success[] = "✔ Database <code>$dbname</code> created (or already exists)";
    } catch (PDOException $e) {
        $errors[] = "✘ Could not create database: " . $e->getMessage();
        goto done;
    }

    // ── 3. Run schema SQL ─────────────────────────────────────
    $sqlFile = dirname(__DIR__) . '/database/maritime_mers.sql';
    if (!file_exists($sqlFile)) {
        $errors[] = "✘ SQL file not found at database/maritime_mers.sql";
        goto done;
    }

    $sql = file_get_contents($sqlFile);
    // Strip USE statement (we already selected the DB)
    $sql = preg_replace('/^USE\s+\S+;\s*/im', '', $sql);
    $sql = preg_replace('/^CREATE DATABASE[^;]+;\s*/im', '', $sql);

    try {
        // Split on semicolons, run each statement
        $statements = array_filter(array_map('trim', explode(';', $sql)));
        foreach ($statements as $stmt) {
            if ($stmt) $pdo->exec($stmt);
        }
        $success[] = "✔ Tables created and seed data inserted";
    } catch (PDOException $e) {
        $errors[] = "✘ Schema import error: " . $e->getMessage();
        goto done;
    }

    // ── 4. Update config.php ──────────────────────────────────
    $configPath = dirname(__DIR__) . '/app/config/config.php';
    $config     = file_get_contents($configPath);

    $config = preg_replace("/define\('DB_HOST',\s*'[^']*'\)/", "define('DB_HOST',    '$host')", $config);
    $config = preg_replace("/define\('DB_USER',\s*'[^']*'\)/", "define('DB_USER',    '$user')", $config);
    $config = preg_replace("/define\('DB_PASS',\s*'[^']*'\)/", "define('DB_PASS',    '$pass')", $config);
    $config = preg_replace("/define\('DB_NAME',\s*'[^']*'\)/", "define('DB_NAME',    '$dbname')", $config);
    $config = preg_replace("/define\('APP_URL',\s*'[^']*'\)/", "define('APP_URL', '$appUrl/public')", $config);

    if (file_put_contents($configPath, $config)) {
        $success[] = "✔ <code>app/config/config.php</code> updated automatically";
    } else {
        $errors[] = "⚠ Could not write config.php — update it manually (DB_HOST, DB_USER, DB_PASS, DB_NAME, APP_URL)";
    }

    // ── 5. Check storage folders are writable ─────────────────
    $storageDirs = [
        dirname(__DIR__) . '/storage/uploads/certificates',
        dirname(__DIR__) . '/storage/uploads/attachments',
        dirname(__DIR__) . '/storage/exports',
        dirname(__DIR__) . '/storage/logs',
    ];
    foreach ($storageDirs as $dir) {
        if (!is_writable($dir)) {
            @chmod($dir, 0775);
        }
        $success[] = is_writable($dir)
            ? "✔ <code>" . basename(dirname($dir)) . "/" . basename($dir) . "/</code> is writable"
            : "⚠ <code>" . basename($dir) . "/</code> not writable — run: <code>chmod 775 $dir</code>";
    }

    $step = 1;
    done:
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Maritime MERS — Installer</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
  <style>
    :root { --navy:#0a1628; --gold:#c9a84c; --sea:#1b6ca8; }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'DM Sans', sans-serif;
      background: #f0f4f8; color: #1a2332;
      min-height: 100vh; display: flex; align-items: center; justify-content: center;
      padding: 24px;
    }
    .card {
      background: #fff; border-radius: 16px; padding: 44px 48px;
      box-shadow: 0 16px 48px rgba(0,0,0,.1); width: min(580px, 100%);
    }
    .brand {
      display: flex; align-items: center; gap: 12px; margin-bottom: 28px;
    }
    .brand-icon {
      width: 46px; height: 46px; border-radius: 11px;
      background: linear-gradient(135deg,var(--gold),#f0c96b);
      display: flex; align-items: center; justify-content: center;
      font-size: 1.3rem; color: var(--navy);
    }
    h1 { font-family: 'Playfair Display', serif; font-size: 1.5rem; color: var(--navy); margin-bottom: 4px; }
    .sub { color: #6b7a90; font-size: .87rem; margin-bottom: 32px; }
    label { display: block; font-size: .83rem; font-weight: 600; color: #4a5568; margin-bottom: 5px; }
    input {
      width: 100%; border: 1.5px solid #e2e8f0; border-radius: 8px;
      padding: 10px 14px; font-size: .92rem; font-family: 'DM Sans', sans-serif;
      transition: border-color .2s; outline: none; margin-bottom: 18px;
    }
    input:focus { border-color: var(--gold); box-shadow: 0 0 0 3px rgba(201,168,76,.14); }
    .btn {
      width: 100%; padding: 13px; border: none; border-radius: 9px; cursor: pointer;
      background: linear-gradient(135deg,var(--gold),#f0c96b);
      color: var(--navy); font-weight: 700; font-size: 1rem;
      font-family: 'DM Sans', sans-serif; transition: all .22s;
    }
    .btn:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(201,168,76,.3); }
    .result { border-radius: 10px; padding: 18px 20px; margin-bottom: 20px; font-size: .88rem; line-height: 1.8; }
    .result.ok  { background: #e6faf0; border: 1px solid #86efac; color: #14532d; }
    .result.err { background: #fef2f2; border: 1px solid #fca5a5; color: #7f1d1d; }
    .warning { background: #fff8e6; border: 1px solid #fcd34d; border-radius: 10px; padding: 14px 18px; font-size: .85rem; color: #78350f; margin-bottom: 24px; }
    .go-btn {
      display: block; text-align: center; padding: 13px;
      background: var(--sea); color: #fff; border-radius: 9px;
      font-weight: 700; font-size: 1rem; text-decoration: none;
      transition: all .2s; margin-top: 20px;
    }
    .go-btn:hover { background: #1e8bc3; }
    code { background: rgba(0,0,0,.07); padding: 1px 5px; border-radius: 4px; font-size: .85em; }
    hr { border: none; border-top: 1px solid #e2e8f0; margin: 24px 0; }
  </style>
</head>
<body>
<div class="card">
  <div class="brand">
    <div class="brand-icon">⚓</div>
    <div>
      <h1>Maritime MERS</h1>
      <div style="font-size:.75rem;color:#6b7a90">Database Installer v1.0</div>
    </div>
  </div>

  <?php if ($step === 0): ?>

  <p class="sub">Fill in your database details and click <strong>Install</strong> to set up the system automatically.</p>

  <?php if ($errors): ?>
  <div class="result err"><?= implode('<br>', $errors) ?></div>
  <?php endif; ?>

  <form method="POST">
    <label>MySQL Host</label>
    <input type="text" name="db_host" value="<?= htmlspecialchars($_POST['db_host'] ?? 'localhost') ?>" placeholder="localhost">

    <label>MySQL Username</label>
    <input type="text" name="db_user" value="<?= htmlspecialchars($_POST['db_user'] ?? 'root') ?>" placeholder="root">

    <label>MySQL Password <span style="font-weight:400;color:#999">(leave blank if none)</span></label>
    <input type="password" name="db_pass" value="" placeholder="(blank for XAMPP default)">

    <label>Database Name</label>
    <input type="text" name="db_name" value="<?= htmlspecialchars($_POST['db_name'] ?? 'maritime_mers') ?>" placeholder="maritime_mers">

    <label>Application Base URL <span style="font-weight:400;color:#999">(no trailing slash)</span></label>
    <input type="text" name="app_url" value="<?= htmlspecialchars($_POST['app_url'] ?? 'http://localhost/mers') ?>" placeholder="http://localhost/mers">

    <button type="submit" class="btn">⚡ Install Maritime MERS</button>
  </form>

  <?php else: ?>

  <?php if ($errors): ?>
  <div class="result err"><?= implode('<br>', $errors) ?></div>
  <?php endif; ?>

  <?php if ($success): ?>
  <div class="result ok"><?= implode('<br>', $success) ?></div>
  <?php endif; ?>

  <hr>

  <div class="warning">
    ⚠️ <strong>Important:</strong> Delete or rename <code>public/install.php</code>
    after setup is complete to prevent unauthorized re-installation.
  </div>

  <p style="font-size:.88rem;color:#6b7a90;margin-bottom:8px"><strong>Default Login Credentials:</strong></p>
  <p style="font-size:.86rem;margin-bottom:4px">Admin: <code>admin@maritime.edu</code> / <code>Admin@2024</code></p>
  <p style="font-size:.86rem;margin-bottom:20px">Student: <code>juan@maritime.edu</code> / <code>Student@2024</code></p>

  <a href="index.php" class="go-btn">🚀 Go to Maritime MERS Login</a>

  <?php endif; ?>
</div>
</body>
</html>
