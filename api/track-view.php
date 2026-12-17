<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json; charset=UTF-8');

$raw = json_decode((string)file_get_contents('php://input'), true);
$type = $raw['type'] ?? '';
$id = (int)($raw['id'] ?? 0);

if ($type === 'image_download' && $id > 0) {
    db()->prepare('UPDATE images SET downloads_count = downloads_count + 1 WHERE id = ?')->execute([$id]);
} elseif ($type === 'wish_copy' && $id > 0) {
    db()->prepare('UPDATE wishes SET copies_count = copies_count + 1 WHERE id = ?')->execute([$id]);
}
echo json_encode(['ok' => true]);
