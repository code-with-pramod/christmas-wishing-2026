<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/auth.php';
if (!Database::isInstalled()) {
    header('Location: /install/');
    exit;
}
$currentAdmin = require_admin();
send_security_headers();
$admPage = basename($_SERVER['PHP_SELF']);
$flashSuccess = $_SESSION['flash_success'] ?? '';
$flashError = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

function admin_flash(string $type, string $msg): void {
    $_SESSION['flash_' . $type] = $msg;
}
function admin_redirect(string $to): void {
    header('Location: ' . $to);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title><?= e($adminTitle ?? 'Admin Panel') ?> – Christmas 2026 CMS</title>
  <link rel="stylesheet" href="/assets/css/admin.css?v=<?= e(APP_VERSION) ?>">
</head>
<body>
<div class="admin-shell">
  <aside class="admin-sidebar">
    <div class="admin-brand">🎄 Christmas 2026 CMS</div>
    <ul class="admin-nav">
      <li><a href="/admin/dashboard.php" class="<?= $admPage === 'dashboard.php' ? 'active' : '' ?>">📊 Dashboard</a></li>
      <li><a href="/admin/wishes.php" class="<?= $admPage === 'wishes.php' ? 'active' : '' ?>">✨ Wishes &amp; Quotes</a></li>
      <li><a href="/admin/categories.php" class="<?= $admPage === 'categories.php' ? 'active' : '' ?>">🗂️ Categories</a></li>
      <li><a href="/admin/images.php" class="<?= $admPage === 'images.php' ? 'active' : '' ?>">🖼️ Image Gallery</a></li>
      <li><a href="/admin/templates.php" class="<?= $admPage === 'templates.php' ? 'active' : '' ?>">🎨 Greeting Templates</a></li>
      <li><a href="/admin/greetings.php" class="<?= $admPage === 'greetings.php' ? 'active' : '' ?>">💌 User Greetings</a></li>
      <li><a href="/admin/advertisements.php" class="<?= $admPage === 'advertisements.php' ? 'active' : '' ?>">💰 Adsterra Ads</a></li>
      <li><a href="/admin/seo.php" class="<?= $admPage === 'seo.php' ? 'active' : '' ?>">🔍 SEO &amp; Redirects</a></li>
      <li><a href="/admin/analytics.php" class="<?= $admPage === 'analytics.php' ? 'active' : '' ?>">📈 Analytics</a></li>
      <li><a href="/admin/pages.php" class="<?= $admPage === 'pages.php' ? 'active' : '' ?>">📄 Static Pages</a></li>
      <li><a href="/admin/games.php" class="<?= $admPage === 'games.php' ? 'active' : '' ?>">🎮 Games &amp; Quiz</a></li>
      <li><a href="/admin/messages.php" class="<?= $admPage === 'messages.php' ? 'active' : '' ?>">✉️ Messages &amp; Privacy</a></li>
      <li><a href="/admin/settings.php" class="<?= $admPage === 'settings.php' ? 'active' : '' ?>">⚙️ Site &amp; Animations</a></li>
      <li><a href="/admin/users.php" class="<?= $admPage === 'users.php' ? 'active' : '' ?>">👤 Admin Account</a></li>
    </ul>
  </aside>
  <div class="admin-main">
    <header class="admin-topbar">
      <div><strong><?= e($adminTitle ?? 'Admin Panel') ?></strong></div>
      <div style="display:flex;gap:10px;align-items:center;">
        <a href="/" target="_blank" class="btn btn-outline btn-sm">View Site &nearr;</a>
        <span style="font-size:13px;color:#475569;">Signed in as <strong><?= e($currentAdmin['name']) ?></strong></span>
        <a href="/admin/logout.php" class="btn btn-danger btn-sm">Logout</a>
      </div>
    </header>
    <main class="admin-content">
      <?php if ($flashSuccess): ?><div class="alert alert-success"><?= e($flashSuccess) ?></div><?php endif; ?>
      <?php if ($flashError): ?><div class="alert alert-error"><?= e($flashError) ?></div><?php endif; ?>
