<?php
declare(strict_types=1);
$adminTitle = 'Admin Account Settings';
require __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $name = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $newPass = (string)($_POST['new_password'] ?? '');
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        admin_flash('error', 'Valid name and email are required.');
        admin_redirect('/admin/users.php');
    }
    if ($newPass !== '') {
        if (strlen($newPass) < 8) {
            admin_flash('error', 'New password must be at least 8 characters.');
            admin_redirect('/admin/users.php');
        }
        $hash = password_hash($newPass, PASSWORD_DEFAULT);
        db()->prepare('UPDATE admin_users SET name=?, email=?, password_hash=? WHERE id=?')
            ->execute([$name, $email, $hash, $currentAdmin['id']]);
    } else {
        db()->prepare('UPDATE admin_users SET name=?, email=? WHERE id=?')
            ->execute([$name, $email, $currentAdmin['id']]);
    }
    $_SESSION['admin_name'] = $name;
    $_SESSION['admin_email'] = $email;
    log_activity((int)$currentAdmin['id'], 'update_profile', 'Updated admin account settings');
    admin_flash('success', 'Admin account updated.');
    admin_redirect('/admin/users.php');
}
?>
<div class="panel" style="max-width:620px;">
  <h2>Update Admin Profile &amp; Password</h2>
  <form method="post">
    <?= csrf_field() ?>
    <div class="fg"><label>Full Name</label><input name="name" required value="<?= e($currentAdmin['name']) ?>"></div>
    <div class="fg"><label>Email Address</label><input type="email" name="email" required value="<?= e($currentAdmin['email']) ?>"></div>
    <div class="fg"><label>New Password (leave blank to keep current; min 8 chars)</label><input type="password" name="new_password" minlength="8" autocomplete="new-password"></div>
    <button type="submit" class="btn btn-primary">Update Account</button>
  </form>
  <p style="margin-top:16px;font-size:13px;color:#64748B;">Last login: <?= e((string)$currentAdmin['last_login_at']) ?> &bull; Current IP: <?= e(get_client_ip()) ?></p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
