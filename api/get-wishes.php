<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json; charset=UTF-8');

$mode = $_GET['mode'] ?? 'list';

if ($mode === 'random') {
    $stmt = db()->query("SELECT w.id, w.title, w.body, c.name AS category_name, c.slug AS category_slug
        FROM wishes w JOIN wish_categories c ON c.id = w.category_id
        WHERE w.status = 'published' AND w.content_type = 'wish'
        ORDER BY RAND() LIMIT 1");
    $wish = $stmt->fetch();
    echo json_encode(['ok' => (bool)$wish, 'wish' => $wish ?: null]);
    exit;
}

$catSlug = sanitize_slug((string)($_GET['category'] ?? ''));
$type = in_array($_GET['type'] ?? 'wish', ['wish', 'quote', 'shayari', 'caption', 'all'], true) ? ($_GET['type'] ?? 'wish') : 'wish';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = min(30, max(6, (int)($_GET['limit'] ?? ITEMS_PER_PAGE)));
$offset = ($page - 1) * $perPage;

$where = ["w.status = 'published'"];
$params = [];
if ($type !== 'all') {
    $where[] = 'w.content_type = ?';
    $params[] = $type;
}
if ($catSlug !== '') {
    $where[] = 'c.slug = ?';
    $params[] = $catSlug;
}
$whereSql = implode(' AND ', $where);

$countStmt = db()->prepare("SELECT COUNT(*) FROM wishes w JOIN wish_categories c ON c.id = w.category_id WHERE {$whereSql}");
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();

$sql = "SELECT w.id, w.title, w.slug, w.body, w.language, w.content_type, c.name AS category_name, c.slug AS category_slug
        FROM wishes w JOIN wish_categories c ON c.id = w.category_id
        WHERE {$whereSql} ORDER BY w.id DESC LIMIT {$perPage} OFFSET {$offset}";
$stmt = db()->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

echo json_encode([
    'ok'       => true,
    'items'    => $rows,
    'page'     => $page,
    'has_more' => ($offset + count($rows)) < $total,
    'total'    => $total,
]);
