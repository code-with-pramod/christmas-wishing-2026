<?php
declare(strict_types=1);

function init_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? '') == 443)
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    if ($isHttps) {
        ini_set('session.cookie_secure', '1');
    }
    session_name('XMAS2026_SESS');
    session_start();
}

function send_security_headers(): void
{
    if (headers_sent()) {
        return;
    }
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

function e(?string $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string
{
    init_secure_session();
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(?string $token = null): bool
{
    init_secure_session();
    $submitted = $token ?? ($_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    if (empty($_SESSION['csrf_token']) || !is_string($submitted)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $submitted);
}

function sanitize_slug(string $value): string
{
    $value = strtolower(trim($value));
    $value = preg_replace('/[^a-z0-9\-]+/', '-', $value) ?? '';
    return trim(preg_replace('/-+/', '-', $value) ?? '', '-');
}

function validate_share_token(string $token): bool
{
    return (bool)preg_match('/^[A-Za-z0-9]{6,24}$/', $token);
}

function generate_share_token(int $length = 10): string
{
    $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789';
    $out = '';
    $max = strlen($chars) - 1;
    for ($i = 0; $i < $length; $i++) {
        $out .= $chars[random_int(0, $max)];
    }
    return $out;
}

function get_client_ip(): string
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
}

function validate_and_upload_image(array $file, string $subdir = 'gallery'): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'Upload failed or no file selected.'];
    }
    if (($file['size'] ?? 0) <= 0 || ($file['size'] ?? 0) > MAX_UPLOAD_BYTES) {
        return ['ok' => false, 'error' => 'Image size must be under 5 MB.'];
    }
    $origName = (string)($file['name'] ?? '');
    $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
    if (!in_array($ext, ALLOWED_IMAGE_EXTS, true)) {
        return ['ok' => false, 'error' => 'Invalid file extension. Allowed: JPG, PNG, WebP, GIF.'];
    }
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = $finfo ? (string)finfo_file($finfo, $file['tmp_name']) : '';
    if ($finfo) {
        finfo_close($finfo);
    }
    if (!in_array($mime, ALLOWED_IMAGE_MIMES, true)) {
        return ['ok' => false, 'error' => 'Invalid image MIME type detected.'];
    }
    $imgInfo = @getimagesize($file['tmp_name']);
    if ($imgInfo === false) {
        return ['ok' => false, 'error' => 'Uploaded file is not a valid image.'];
    }

    $destDir = UPLOADS_PATH . '/' . trim($subdir, '/');
    if (!is_dir($destDir)) {
        mkdir($destDir, 0755, true);
    }
    $safeName = date('Ymd_His') . '_' . bin2hex(random_bytes(5)) . '.' . $ext;
    $destPath = $destDir . '/' . $safeName;
    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        return ['ok' => false, 'error' => 'Could not save uploaded file.'];
    }

    $webpRel = null;
    if (function_exists('imagewebp') && in_array($mime, ['image/jpeg', 'image/png'], true)) {
        $src = ($mime === 'image/jpeg') ? @imagecreatefromjpeg($destPath) : @imagecreatefrompng($destPath);
        if ($src) {
            if ($mime === 'image/png') {
                imagepalettetotruecolor($src);
                imagealphablending($src, true);
                imagesavealpha($src, true);
            }
            $webpName = pathinfo($safeName, PATHINFO_FILENAME) . '.webp';
            $webpFull = $destDir . '/' . $webpName;
            if (@imagewebp($src, $webpFull, 82)) {
                $webpRel = 'uploads/' . trim($subdir, '/') . '/' . $webpName;
            }
            imagedestroy($src);
        }
    }

    return [
        'ok'        => true,
        'file_path' => 'uploads/' . trim($subdir, '/') . '/' . $safeName,
        'webp_path' => $webpRel,
        'width'     => (int)$imgInfo[0],
        'height'    => (int)$imgInfo[1],
    ];
}
