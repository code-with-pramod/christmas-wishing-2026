<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json; charset=UTF-8');

$raw = json_decode((string)file_get_contents('php://input'), true);
$entityType = in_array($raw['entity_type'] ?? '', ['greeting', 'wish', 'image', 'quote', 'quiz', 'page'], true) ? $raw['entity_type'] : 'page';
$entityId = substr(trim((string)($raw['entity_id'] ?? '0')), 0, 64);
$platform = substr(preg_replace('/[^a-z0-9_\-]/i', '', (string)($raw['platform'] ?? 'other')), 0, 40) ?: 'other';
$refToken = trim((string)($raw['ref_token'] ?? ''));
if ($refToken !== '' && !validate_share_token($refToken)) {
    $refToken = '';
}

try {
    $stmt = db()->prepare('INSERT INTO share_events (entity_type, entity_id, platform, ref_token, country_code) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$entityType, $entityId, $platform, $refToken ?: null, detect_country_code()]);

    if ($entityType === 'greeting' && validate_share_token($entityId)) {
        db()->prepare('UPDATE greetings SET shares_count = shares_count + 1 WHERE share_token = ?')->execute([$entityId]);
    } elseif ($entityType === 'wish' && ctype_digit($entityId)) {
        db()->prepare('UPDATE wishes SET shares_count = shares_count + 1 WHERE id = ?')->execute([(int)$entityId]);
    }

    db()->prepare('INSERT INTO analytics (stat_date, shares_total) VALUES (?, 1) ON DUPLICATE KEY UPDATE shares_total = shares_total + 1')
        ->execute([date('Y-m-d')]);
} catch (Throwable $e) {
    Database::logError('Track share error: ' . $e->getMessage());
}
echo json_encode(['ok' => true]);
