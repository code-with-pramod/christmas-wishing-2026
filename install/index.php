<?php
declare(strict_types=1);

session_start();
require_once dirname(__DIR__) . '/config/constants.php';
require_once __DIR__ . '/requirements.php';

// Lock installer once installation is complete
if (is_file(INSTALL_LOCK_FILE) && (int)($_GET['step'] ?? 1) !== 7) {
    http_response_code(403);
    exit('<h1>Installation Locked</h1><p>Christmas 2026 CMS is already installed. For security, the installer is disabled. Go to <a href="/admin/login.php">Admin Login</a>.</p>');
}

function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

$step = max(1, min(7, (int)($_GET['step'] ?? 1)));
$error = '';

// Step 3 POST: Test & store DB config in session
if ($step === 3 && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $host = trim((string)($_POST['db_host'] ?? 'localhost'));
    $name = trim((string)($_POST['db_name'] ?? ''));
    $user = trim((string)($_POST['db_user'] ?? ''));
    $pass = (string)($_POST['db_pass'] ?? '');
    try {
        $pdo = new PDO("mysql:host={$host};dbname={$name};charset=utf8mb4", $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
        $_SESSION['inst_db'] = ['host' => $host, 'name' => $name, 'user' => $user, 'pass' => $pass];
        header('Location: ?step=4');
        exit;
    } catch (PDOException $e) {
        $error = 'Database connection failed: ' . $e->getMessage();
    }
}

// Step 4 POST: Store site & admin config
if ($step === 4 && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $siteName = trim((string)($_POST['site_name'] ?? 'Merry Christmas 2026 Wishes'));
    $siteUrl = rtrim(trim((string)($_POST['site_url'] ?? '')), '/');
    $admName = trim((string)($_POST['admin_name'] ?? 'Administrator'));
    $admUser = preg_replace('/[^a-zA-Z0-9_\-]/', '', trim((string)($_POST['admin_username'] ?? 'admin'))) ?: 'admin';
    $admEmail = trim((string)($_POST['admin_email'] ?? ''));
    $admPass = (string)($_POST['admin_password'] ?? '');

    if ($siteName === '' || !filter_var($admEmail, FILTER_VALIDATE_EMAIL) || strlen($admPass) < 8) {
        $error = 'Please enter a valid website name, admin email, and password (minimum 8 characters).';
    } else {
        $_SESSION['inst_site'] = [
            'site_name' => $siteName,
            'site_url'  => $siteUrl,
            'adm_name'  => $admName,
            'adm_user'  => $admUser,
            'adm_email' => $admEmail,
            'adm_pass'  => $admPass,
        ];
        header('Location: ?step=5');
        exit;
    }
}

// Step 5 POST: Import database/install.sql
if ($step === 5 && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $dbCfg = $_SESSION['inst_db'] ?? null;
    if (!$dbCfg) {
        header('Location: ?step=3');
        exit;
    }
    try {
        $pdo = new PDO("mysql:host={$dbCfg['host']};dbname={$dbCfg['name']};charset=utf8mb4", $dbCfg['user'], $dbCfg['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
        $sqlFile = ROOT_PATH . '/database/install.sql';
        if (!is_file($sqlFile)) {
            throw new RuntimeException('database/install.sql not found.');
        }
        $sql = (string)file_get_contents($sqlFile);
        // Strip SQL comments and execute statements
        $sql = preg_replace('/^--.*$/m', '', $sql) ?? $sql;
        $statements = preg_split('/;\s*(?
|$)/', $sql) ?: [];
        foreach ($statements as $stmt) {
            $stmt = trim($stmt);
            if ($stmt !== '') {
                $pdo->exec($stmt);
            }
        }
        $_SESSION['inst_db_imported'] = true;
        header('Location: ?step=6');
        exit;
    } catch (Throwable $e) {
        $error = 'Database import error: ' . $e->getMessage() . ' — Verify database privileges or import database/install.sql via phpMyAdmin, then continue.';
    }
}

// Step 6 POST: Create Admin, write config.php and installed.lock
if ($step === 6 && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $dbCfg = $_SESSION['inst_db'] ?? null;
    $siteCfg = $_SESSION['inst_site'] ?? null;
    if (!$dbCfg || !$siteCfg) {
        header('Location: ?step=3');
        exit;
    }
    try {
        $pdo = new PDO("mysql:host={$dbCfg['host']};dbname={$dbCfg['name']};charset=utf8mb4", $dbCfg['user'], $dbCfg['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);

        // Save core site settings
        $upd = $pdo->prepare('INSERT INTO settings (setting_key, setting_value, setting_group) VALUES (?,?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
        $upd->execute(['site_name', $siteCfg['site_name'], 'general']);
        $upd->execute(['site_url', $siteCfg['site_url'], 'general']);
        $upd->execute(['contact_email', $siteCfg['adm_email'], 'general']);

        // Create administrator account
        $hash = password_hash($siteCfg['adm_pass'], PASSWORD_DEFAULT);
        $ins = $pdo->prepare('INSERT INTO admin_users (name, username, email, password_hash, role, is_active) VALUES (?,?,?,?,?,1)
            ON DUPLICATE KEY UPDATE name=VALUES(name), password_hash=VALUES(password_hash), is_active=1');
        $ins->execute([$siteCfg['adm_name'], $siteCfg['adm_user'], $siteCfg['adm_email'], $hash, 'superadmin']);

        // Write config/config.php
        $secret = bin2hex(random_bytes(32));
        $cfgExport = "<?php
declare(strict_types=1);

return " . var_export([
            'db_host'    => $dbCfg['host'],
            'db_name'    => $dbCfg['name'],
            'db_user'    => $dbCfg['user'],
            'db_pass'    => $dbCfg['pass'],
            'db_charset' => 'utf8mb4',
            'site_url'   => $siteCfg['site_url'],
            'app_env'    => 'production',
            'app_secret' => $secret,
        ], true) . ";
";
        if (file_put_contents(CONFIG_PATH . '/config.php', $cfgExport, LOCK_EX) === false) {
            throw new RuntimeException('Unable to write config/config.php. Check folder permissions (0755).');
        }

        // Write installation lock
        file_put_contents(INSTALL_LOCK_FILE, 'Installed on ' . date('c') . PHP_EOL, LOCK_EX);
        unset($_SESSION['inst_db'], $_SESSION['inst_site'], $_SESSION['inst_db_imported']);
        header('Location: ?step=7');
        exit;
    } catch (Throwable $e) {
        $error = 'Finalization error: ' . $e->getMessage();
    }
}

$reqs = check_server_requirements();
$defaultUrl = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://') . ($_SERVER['HTTP_HOST'] ?? 'localhost');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title>Installation Wizard – Christmas 2026 CMS</title>
  <style>
    body{margin:0;min-height:100vh;background:linear-gradient(135deg,#071B33,#991B1B);font-family:system-ui,-apple-system,sans-serif;display:flex;align-items:center;justify-content:center;padding:24px;color:#0F172A;}
    .wiz{background:#fff;border-radius:18px;max-width:640px;width:100%;padding:32px;box-shadow:0 24px 60px rgba(0,0,0,.4);}
    .steps{display:flex;gap:6px;margin-bottom:22px;flex-wrap:wrap;}
    .st{font-size:12px;font-weight:700;padding:4px 10px;border-radius:999px;background:#E2E8F0;color:#475569;}
    .st.active{background:#C62828;color:#fff;}
    .st.done{background:#14532D;color:#fff;}
    h1{margin:0 0 8px;font-family:Georgia,serif;color:#071B33;font-size:26px;}
    p{color:#475569;line-height:1.6;}
    .fg{margin-bottom:14px;}
    .fg label{display:block;font-weight:700;font-size:13px;margin-bottom:5px;}
    .fg input{width:100%;padding:10px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;box-sizing:border-box;}
    .btn{display:inline-block;background:#C62828;color:#fff;border:none;padding:11px 22px;border-radius:10px;font-weight:700;font-size:14.5px;cursor:pointer;text-decoration:none;}
    .btn-green{background:#14532D;}
    .err{background:#FEE2E2;color:#991B1B;border:1px solid #FCA5A5;padding:12px;border-radius:8px;margin-bottom:16px;font-size:14px;}
    .req-row{display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #E2E8F0;font-size:14px;}
    .ok{color:#14532D;font-weight:700;} .fail{color:#C62828;font-weight:700;}
  </style>
</head>
<body>
<div class="wiz">
  <div class="steps">
    <?php for ($i = 1; $i <= 7; $i++): ?>
      <span class="st <?= $i < $step ? 'done' : ($i === $step ? 'active' : '') ?>">Step <?= $i ?></span>
    <?php endfor; ?>
  </div>

  <?php if ($error): ?><div class="err"><?= h($error) ?></div><?php endif; ?>

  <?php if ($step === 1): ?>
    <h1>🎄 Welcome to Christmas 2026 CMS</h1>
    <p>This browser-based wizard will configure your MySQL database, import 130+ original Christmas wishes &amp; templates, create your secure Admin account, and lock the installer for Hostinger Shared Hosting.</p>
    <a href="?step=2" class="btn">Start Installation &rarr;</a>

  <?php elseif ($step === 2): ?>
    <h1>Step 2: Server Requirements</h1>
    <?php foreach ($reqs['checks'] as $c): ?>
      <div class="req-row">
        <span><?= h($c['label']) ?></span>
        <span class="<?= $c['passed'] ? 'ok' : 'fail' ?>"><?= $c['passed'] ? '✔ Pass' : ($c['required'] ? '✘ Required' : '⚠ Optional') ?></span>
      </div>
    <?php endforeach; ?>
    <br>
    <?php if ($reqs['ok']): ?>
      <a href="?step=3" class="btn">Continue to Database Setup &rarr;</a>
    <?php else: ?>
      <div class="err">Please fix the required items above in Hostinger hPanel (PHP Selector / File Manager permissions) and refresh this page.</div>
    <?php endif; ?>

  <?php elseif ($step === 3): ?>
    <h1>Step 3: Database Configuration</h1>
    <p>Enter your Hostinger MySQL database details (usually Host = <code>localhost</code>).</p>
    <form method="post">
      <div class="fg"><label>Database Host</label><input name="db_host" value="localhost" required></div>
      <div class="fg"><label>Database Name</label><input name="db_name" required placeholder="u123456789_christmas"></div>
      <div class="fg"><label>Database Username</label><input name="db_user" required placeholder="u123456789_admin"></div>
      <div class="fg"><label>Database Password</label><input type="password" name="db_pass"></div>
      <button type="submit" class="btn">Test Connection &amp; Continue &rarr;</button>
    </form>

  <?php elseif ($step === 4): ?>
    <h1>Step 4: Website &amp; Admin Account</h1>
    <form method="post">
      <div class="fg"><label>Website Name</label><input name="site_name" value="Merry Christmas 2026 Wishes" required></div>
      <div class="fg"><label>Website URL</label><input name="site_url" value="<?= h($defaultUrl) ?>" required></div>
      <div class="fg"><label>Admin Full Name</label><input name="admin_name" value="Site Administrator" required></div>
      <div class="fg"><label>Admin Username</label><input name="admin_username" value="admin" required></div>
      <div class="fg"><label>Admin Email</label><input type="email" name="admin_email" required placeholder="you@yourdomain.com"></div>
      <div class="fg"><label>Admin Password (min 8 characters)</label><input type="password" name="admin_password" minlength="8" required></div>
      <button type="submit" class="btn">Save &amp; Proceed to DB Install &rarr;</button>
    </form>

  <?php elseif ($step === 5): ?>
    <h1>Step 5: Install Database Schema &amp; Sample Content</h1>
    <p>Click below to automatically create all 20 MySQL tables and seed default Christmas 2026 wishes, Hindi wishes, quotes, quiz questions, greeting templates, Adsterra slots, and legal pages.</p>
    <form method="post">
      <button type="submit" class="btn btn-green">Install Database Now &rarr;</button>
    </form>

  <?php elseif ($step === 6): ?>
    <h1>Step 6: Create Administrator &amp; Lock Installer</h1>
    <p>Database tables are ready! Click below to create your hashed admin account, generate <code>config/config.php</code>, and permanently lock the installer.</p>
    <form method="post">
      <button type="submit" class="btn btn-green">Finish Setup &amp; Lock Installer &rarr;</button>
    </form>

  <?php elseif ($step === 7): ?>
    <h1>🎉 Installation Complete!</h1>
    <p>Your <strong>Christmas 2026 Viral Wishing Website</strong> is now live and the installer is locked via <code>config/installed.lock</code>. For extra security, you may also delete the <code>/install/</code> folder in Hostinger File Manager.</p>
    <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:18px;">
      <a href="/admin/login.php" class="btn">Go to Admin Login &rarr;</a>
      <a href="/" class="btn btn-green">View Live Website</a>
    </div>
  <?php endif; ?>
</div>
</body>
</html>
