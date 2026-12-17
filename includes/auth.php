<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/functions.php';

function is_admin_logged_in(): bool
{
    init_secure_session();
    return !empty($_SESSION['admin_id']) && !empty($_SESSION['admin_email']);
}

function require_admin(): array
{
    init_secure_session();
    if (!is_admin_logged_in()) {
        header('Location: /admin/login.php');
        exit;
    }
    $stmt = db()->prepare('SELECT id, name, username, email, role, last_login_at FROM admin_users WHERE id = ? AND is_active = 1 LIMIT 1');
    $stmt->execute([$_SESSION['admin_id']]);
    $admin = $stmt->fetch();
    if (!$admin) {
        admin_logout();
        header('Location: /admin/login.php');
        exit;
    }
    return $admin;
}

function attempt_admin_login(string $identifier, string $password): array
{
    $stmt = db()->prepare('SELECT * FROM admin_users WHERE (email = ? OR username = ?) AND is_active = 1 LIMIT 1');
    $stmt->execute([$identifier, $identifier]);
    $user = $stmt->fetch();

    if (!$user) {
        return ['ok' => false, 'error' => 'Invalid username/email or password.'];
    }

    if (!empty($user['locked_until']) && strtotime($user['locked_until']) > time()) {
        $mins = (int)ceil((strtotime($user['locked_until']) - time()) / 60);
        return ['ok' => false, 'error' => "Too many failed login attempts. Try again in {$mins} minute(s)."];
    }

    if (!password_verify($password, $user['password_hash'])) {
        $attempts = (int)$user['login_attempts'] + 1;
        $lockedUntil = $attempts >= LOGIN_MAX_ATTEMPTS
            ? date('Y-m-d H:i:s', time() + LOGIN_LOCKOUT_MINUTES * 60)
            : null;
        db()->prepare('UPDATE admin_users SET login_attempts = ?, locked_until = ? WHERE id = ?')
            ->execute([$attempts, $lockedUntil, $user['id']]);
        return ['ok' => false, 'error' => 'Invalid username/email or password.'];
    }

    init_secure_session();
    session_regenerate_id(true);
    $_SESSION['admin_id'] = (int)$user['id'];
    $_SESSION['admin_name'] = $user['name'];
    $_SESSION['admin_email'] = $user['email'];
    $_SESSION['admin_role'] = $user['role'];
    $_SESSION['admin_login_time'] = time();

    db()->prepare('UPDATE admin_users SET login_attempts = 0, locked_until = NULL, last_login_at = NOW(), last_login_ip = ? WHERE id = ?')
        ->execute([get_client_ip(), $user['id']]);

    log_activity((int)$user['id'], 'admin_login', 'Signed in to admin panel');
    return ['ok' => true];
}

function admin_logout(): void
{
    init_secure_session();
    if (!empty($_SESSION['admin_id'])) {
        log_activity((int)$_SESSION['admin_id'], 'admin_logout', 'Signed out of admin panel');
    }
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}
