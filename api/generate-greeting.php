<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
init_secure_session();
header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

$raw = json_decode((string)file_get_contents('php://input'), true);
$data = is_array($raw) ? $raw : $_POST;

if (!verify_csrf($data['csrf_token'] ?? null)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Invalid security token. Please refresh the page.']);
    exit;
}

$sender = trim(strip_tags((string)($data['sender_name'] ?? '')));
$receiver = trim(strip_tags((string)($data['receiver_name'] ?? '')));
$relationship = trim(strip_tags((string)($data['relationship'] ?? 'Friend')));
$theme = sanitize_slug((string)($data['theme_slug'] ?? 'classic-christmas')) ?: 'classic-christmas';
$bgStyle = trim(strip_tags((string)($data['background_style'] ?? 'gradient')));
$textAnim = trim(strip_tags((string)($data['text_animation'] ?? 'fadeIn')));
$sticker = trim(strip_tags((string)($data['sticker'] ?? 'tree')));
$message = trim(strip_tags((string)($data['custom_message'] ?? '')));
$refBy = trim((string)($data['referred_by_token'] ?? ''));

if ($sender === '' || $receiver === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Please enter both sender and receiver names.']);
    exit;
}

if (mb_strlen($sender) > 80 || mb_strlen($receiver) > 80) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Names must be 80 characters or fewer.']);
    exit;
}

if ($message === '') {
    $message = "May your Christmas 2026 be filled with happiness, love, peace, and endless blessings!";
}
$message = mb_substr($message, 0, 500);
if ($refBy !== '' && !validate_share_token($refBy)) {
    $refBy = '';
}

$token = generate_share_token(10);
$retentionDays = max(7, (int)get_setting('retention_greetings_days', '90'));
$expiresAt = date('Y-m-d H:i:s', time() + $retentionDays * 86400);

try {
    $stmt = db()->prepare(
        'INSERT INTO greetings (share_token, sender_name, receiver_name, relationship, theme_slug, background_style, text_animation, sticker, custom_message, referred_by_token, expires_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([$token, $sender, $receiver, $relationship, $theme, $bgStyle, $textAnim, $sticker, $message, $refBy ?: null, $expiresAt]);

    db()->prepare('INSERT INTO analytics (stat_date, greetings_created) VALUES (?, 1) ON DUPLICATE KEY UPDATE greetings_created = greetings_created + 1')
        ->execute([date('Y-m-d')]);

    echo json_encode([
        'ok'        => true,
        'token'     => $token,
        'share_url' => site_url('greeting/' . $token),
    ]);
} catch (Throwable $e) {
    Database::logError('Generate greeting failed: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Could not save greeting. Please try again.']);
}
