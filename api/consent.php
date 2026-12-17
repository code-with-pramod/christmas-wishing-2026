<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json; charset=UTF-8');

$raw = json_decode((string)file_get_contents('php://input'), true);
$analytics = !empty($raw['analytics']) ? 1 : 0;
$advertising = !empty($raw['advertising']) ? 1 : 0;
$consentId = bin2hex(random_bytes(16));

try {
    $stmt = db()->prepare('INSERT INTO cookie_consent_logs (consent_id, essential, analytics, advertising, region, user_agent_hash) VALUES (?, 1, ?, ?, ?, ?)');
    $stmt->execute([$consentId, $analytics, $advertising, detect_country_code(), hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '')]);
} catch (Throwable $e) {
    Database::logError('Consent log error: ' . $e->getMessage());
}

$cookieVal = json_encode(['id' => $consentId, 'essential' => true, 'analytics' => (bool)$analytics, 'advertising' => (bool)$advertising]);
setcookie('xmas_consent', $cookieVal, [
    'expires'  => time() + 180 * 86400,
    'path'     => '/',
    'samesite' => 'Lax',
    'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
]);
echo json_encode(['ok' => true, 'consent_id' => $consentId]);
