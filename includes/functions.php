<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/security.php';

function site_url(string $path = ''): string
{
    $configured = rtrim((string)get_setting('site_url', ''), '/');
    if ($configured === '') {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $configured = $scheme . '://' . $host;
    }
    $path = ltrim($path, '/');
    return $path === '' ? $configured : $configured . '/' . $path;
}

function load_all_settings(bool $forceRefresh = false): array
{
    static $settings = null;
    if ($settings !== null && !$forceRefresh) {
        return $settings;
    }
    $cacheFile = CACHE_PATH . '/settings.json';
    if (!$forceRefresh && is_file($cacheFile) && (time() - filemtime($cacheFile)) < 300) {
        $decoded = json_decode((string)file_get_contents($cacheFile), true);
        if (is_array($decoded)) {
            $settings = $decoded;
            return $settings;
        }
    }
    $settings = [];
    try {
        $stmt = db()->query('SELECT setting_key, setting_value FROM settings');
        foreach ($stmt->fetchAll() as $row) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        if (is_dir(CACHE_PATH)) {
            @file_put_contents($cacheFile, json_encode($settings), LOCK_EX);
        }
    } catch (Throwable $e) {
        Database::logError('Settings load failed: ' . $e->getMessage());
    }
    return $settings;
}

function clear_settings_cache(): void
{
    $cacheFile = CACHE_PATH . '/settings.json';
    if (is_file($cacheFile)) {
        @unlink($cacheFile);
    }
}

function get_setting(string $key, string $default = ''): string
{
    $all = load_all_settings();
    return isset($all[$key]) && $all[$key] !== '' ? (string)$all[$key] : $default;
}

function save_setting(string $key, string $value, string $group = 'general'): void
{
    $stmt = db()->prepare(
        'INSERT INTO settings (setting_key, setting_value, setting_group) VALUES (?, ?, ?)
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), setting_group = VALUES(setting_group)'
    );
    $stmt->execute([$key, $value, $group]);
    clear_settings_cache();
}

function current_lang(): string
{
    init_secure_session();
    if (!empty($_GET['lang']) && in_array($_GET['lang'], ['en', 'hi'], true)) {
        $_SESSION['site_lang'] = $_GET['lang'];
    }
    return $_SESSION['site_lang'] ?? get_setting('default_language', 'en');
}

function t(string $en, string $hi): string
{
    return current_lang() === 'hi' ? $hi : $en;
}

function get_daily_wish(): ?array
{
    $today = date('Y-m-d');
    $stmt = db()->prepare("SELECT w.*, c.name AS category_name, c.slug AS category_slug
        FROM wishes w JOIN wish_categories c ON c.id = w.category_id
        WHERE w.status = 'published' AND (w.daily_date = ? OR w.is_daily_featured = 1)
        ORDER BY (w.daily_date = ?) DESC, w.id ASC LIMIT 1");
    $stmt->execute([$today, $today]);
    $row = $stmt->fetch();
    if ($row) {
        return $row;
    }
    // Deterministic daily rotation fallback
    $count = (int)db()->query("SELECT COUNT(*) FROM wishes WHERE status='published' AND content_type='wish'")->fetchColumn();
    if ($count === 0) {
        return null;
    }
    $offset = ((int)date('z') + (int)date('Y')) % $count;
    $stmt = db()->prepare("SELECT w.*, c.name AS category_name, c.slug AS category_slug
        FROM wishes w JOIN wish_categories c ON c.id = w.category_id
        WHERE w.status='published' AND w.content_type='wish' LIMIT 1 OFFSET ?");
    $stmt->bindValue(1, $offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch() ?: null;
}

function detect_device_type(): string
{
    $ua = strtolower($_SERVER['HTTP_USER_AGENT'] ?? '');
    if (preg_match('/ipad|tablet|playbook|silk/', $ua)) {
        return 'tablet';
    }
    if (preg_match('/mobile|android|iphone|ipod|blackberry|opera mini|iemobile/', $ua)) {
        return 'mobile';
    }
    return 'desktop';
}

function detect_country_code(): string
{
    foreach (['HTTP_CF_IPCOUNTRY', 'GEOIP_COUNTRY_CODE', 'HTTP_X_COUNTRY_CODE'] as $hdr) {
        if (!empty($_SERVER[$hdr]) && preg_match('/^[A-Z]{2}$/', strtoupper($_SERVER[$hdr]))) {
            return strtoupper($_SERVER[$hdr]);
        }
    }
    $acceptLang = $_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '';
    if (preg_match('/-[A-Z]{2}/i', $acceptLang, $m)) {
        return strtoupper(ltrim($m[0], '-'));
    }
    return 'US';
}

function has_consent_for(string $category): bool
{
    if (get_setting('privacy_consent_enabled', '1') !== '1') {
        return true;
    }
    if (empty($_COOKIE['xmas_consent'])) {
        return false;
    }
    $data = json_decode((string)$_COOKIE['xmas_consent'], true);
    return is_array($data) && !empty($data[$category]);
}

function record_page_view(string $path, string $title = ''): void
{
    try {
        $cfg = Database::getConfig();
        $secret = $cfg['app_secret'] ?: 'xmas2026';
        $today = date('Y-m-d');
        $visitorHash = hash('sha256', get_client_ip() . '|' . ($_SERVER['HTTP_USER_AGENT'] ?? '') . '|' . $today . '|' . $secret);
        $country = detect_country_code();
        $device = detect_device_type();
        $ref = parse_url($_SERVER['HTTP_REFERER'] ?? '', PHP_URL_HOST) ?: 'direct';

        $check = db()->prepare('SELECT id FROM page_views WHERE visitor_hash = ? AND viewed_date = ? LIMIT 1');
        $check->execute([$visitorHash, $today]);
        $isNewVisitor = !$check->fetchColumn();

        $ins = db()->prepare('INSERT INTO page_views (page_path, page_title, visitor_hash, country_code, device_type, referrer_host, viewed_date) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $ins->execute([substr($path, 0, 255), substr($title, 0, 200), $visitorHash, $country, $device, substr($ref, 0, 180), $today]);

        $upsert = db()->prepare('INSERT INTO analytics (stat_date, unique_visitors, page_views) VALUES (?, ?, 1)
            ON DUPLICATE KEY UPDATE unique_visitors = unique_visitors + VALUES(unique_visitors), page_views = page_views + 1');
        $upsert->execute([$today, $isNewVisitor ? 1 : 0]);
    } catch (Throwable $e) {
        Database::logError('Analytics record error: ' . $e->getMessage());
    }
}

function log_activity(?int $adminId, string $action, string $details = ''): void
{
    try {
        $stmt = db()->prepare('INSERT INTO activity_logs (admin_id, action, details, ip_address) VALUES (?, ?, ?, ?)');
        $stmt->execute([$adminId, substr($action, 0, 100), $details, get_client_ip()]);
    } catch (Throwable $e) {
        Database::logError('Activity log error: ' . $e->getMessage());
    }
}

function check_and_apply_redirects(string $currentPath): void
{
    $norm = '/' . trim($currentPath, '/');
    try {
        $stmt = db()->prepare('SELECT id, new_path, status_code FROM redirect_logs WHERE old_path = ? AND is_active = 1 LIMIT 1');
        $stmt->execute([$norm]);
        $row = $stmt->fetch();
        if ($row) {
            db()->prepare('UPDATE redirect_logs SET hits_count = hits_count + 1 WHERE id = ?')->execute([$row['id']]);
            $code = ((int)$row['status_code'] === 302) ? 302 : 301;
            header('Location: ' . site_url($row['new_path']), true, $code);
            exit;
        }
    } catch (Throwable $e) {
        // Ignore if table not ready
    }
}

function register_slug_redirect(string $oldPath, string $newPath): void
{
    $oldPath = '/' . trim($oldPath, '/');
    $newPath = '/' . trim($newPath, '/');
    if ($oldPath === $newPath || $oldPath === '/') {
        return;
    }
    $stmt = db()->prepare('INSERT INTO redirect_logs (old_path, new_path, status_code, is_active) VALUES (?, ?, 301, 1)
        ON DUPLICATE KEY UPDATE new_path = VALUES(new_path), is_active = 1');
    $stmt->execute([$oldPath, $newPath]);
}

function render_pagination(int $page, int $totalPages, string $baseUrl): string
{
    if ($totalPages <= 1) {
        return '';
    }
    $sep = str_contains($baseUrl, '?') ? '&' : '?';
    $html = '<nav class="pagination" aria-label="Pagination">';
    if ($page > 1) {
        $html .= '<a class="page-btn" href="' . e($baseUrl . $sep . 'page=' . ($page - 1)) . '" rel="prev">&laquo; Prev</a>';
    }
    $start = max(1, $page - 2);
    $end = min($totalPages, $page + 2);
    for ($i = $start; $i <= $end; $i++) {
        $active = $i === $page ? ' active' : '';
        $html .= '<a class="page-btn' . $active . '" href="' . e($baseUrl . $sep . 'page=' . $i) . '">' . $i . '</a>';
    }
    if ($page < $totalPages) {
        $html .= '<a class="page-btn" href="' . e($baseUrl . $sep . 'page=' . ($page + 1)) . '" rel="next">Next &raquo;</a>';
    }
    $html .= '</nav>';
    return $html;
}

function render_breadcrumbs(array $items): string
{
    $html = '<nav class="breadcrumbs" aria-label="Breadcrumb"><ol>';
    $last = count($items) - 1;
    foreach ($items as $idx => $item) {
        if ($idx < $last && !empty($item['url'])) {
            $html .= '<li><a href="' . e($item['url']) . '">' . e($item['label']) . '</a></li>';
        } else {
            $html .= '<li aria-current="page">' . e($item['label']) . '</li>';
        }
    }
    $html .= '</ol></nav>';
    return $html;
}
