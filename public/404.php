<?php
http_response_code(404);
require_once dirname(__DIR__) . '/app/config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Page Not Found — <?= APP_NAME ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
  <style>
    body{font-family:'DM Sans',sans-serif;background:#f0f4f8;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;}
    .box{text-align:center;padding:60px 40px;}
    h1{font-family:'Playfair Display',serif;font-size:6rem;color:#0a1628;line-height:1;margin-bottom:8px;}
    h2{font-size:1.4rem;color:#1a2332;margin-bottom:12px;}
    p{color:#6b7a90;margin-bottom:28px;}
    a{display:inline-block;padding:12px 28px;background:#c9a84c;color:#0a1628;border-radius:9px;font-weight:700;text-decoration:none;}
  </style>
</head>
<body>
  <div class="box">
    <h1>404</h1>
    <h2>Page Not Found</h2>
    <p>The page you're looking for doesn't exist or has been moved.</p>
    <a href="<?= APP_URL ?>/index.php">← Back to Login</a>
  </div>
</body>
</html>
