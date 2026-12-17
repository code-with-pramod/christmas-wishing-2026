<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
if (!Database::isInstalled()) {
    header('Location: /install/');
    exit;
}
header('Location: ' . (is_admin_logged_in() ? '/admin/dashboard.php' : '/admin/login.php'));
exit;
