<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
if (!Database::isInstalled()) {
    header('Location: /install/');
    exit;
}
init_secure_session();
if (is_admin_logged_in()) {
    header('Location: /admin/dashboard.php');
    exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Invalid security token. Please try again.';
    } else {
        $id = trim((string)($_POST['identifier'] ?? ''));
        $pw = (string)($_POST['password'] ?? '');
        $res = attempt_admin_login($id, $pw);
        if ($res['ok']) {
            header('Location: /admin/dashboard.php');
            exit;
        }
        $error = $res['error'] ?? 'Login failed.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title>Admin Login – Christmas 2026 CMS</title>
  <link rel="stylesheet" href="/assets/css/admin.css">
</head>
<body>
<div class="login-wrap">
  <div class="login-card">
    <h1 style="margin:0 0 6px;font-size:24px;color:#071B33;">🎄 Admin Sign In</h1>
    <p style="margin:0 0 20px;color:#64748B;font-size:14px;">Christmas 2026 Viral Wishing CMS</p>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
      <?= csrf_field() ?>
      <div class="fg">
        <label for="identifier">Username or Email</label>
        <input type="text" id="identifier" name="identifier" required autocomplete="username">
      </div>
      <div class="fg">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required autocomplete="current-password">
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:11px;">Sign In</button>
    </form>
    <p style="margin:16px 0 0;font-size:13px;text-align:center;"><a href="/">&larr; Back to Website</a></p>
  </div>
</div>
</body>
</html>
