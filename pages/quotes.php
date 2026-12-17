<?php
declare(strict_types=1);
$filter = in_array($_GET['type'] ?? 'all', ['all', 'quote', 'shayari', 'caption'], true) ? ($_GET['type'] ?? 'all') : 'all';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = ITEMS_PER_PAGE;
$offset = ($page - 1) * $perPage;

$where = "w.status='published' AND w.content_type IN ('quote','shayari','caption')";
$params = [];
if ($filter !== 'all') {
    $where = "w.status='published' AND w.content_type = ?";
    $params[] = $filter;
}

$cStmt = db()->prepare("SELECT COUNT(*) FROM wishes w WHERE {$where}");
$cStmt->execute($params);
$total = (int)$cStmt->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));

$sql = "SELECT w.*, c.name AS category_name, c.slug AS category_slug
        FROM wishes w JOIN wish_categories c ON c.id = w.category_id
        WHERE {$where} ORDER BY w.id DESC LIMIT {$perPage} OFFSET {$offset}";
$stmt = db()->prepare($sql);
$stmt->execute($params);
$quotes = $stmt->fetchAll();

$breadcrumbs = [
    ['label' => 'Home', 'url' => site_url('/')],
    ['label' => 'Christmas Quotes & Shayari', 'url' => site_url('christmas-quotes/')],
];
$seoMeta = [
    'title'       => 'Christmas Quotes 2026, Captions & Hindi Shayari',
    'description' => 'Discover inspiring Christmas quotes, love quotes, religious quotes, Hindi Christmas Shayari, and short Instagram captions for 2026.',
    'canonical'   => site_url('christmas-quotes/'),
    'breadcrumbs' => $breadcrumbs,
];

require INCLUDES_PATH . '/header.php';
?>
<section class="page-banner">
  <div class="container">
    <?= render_breadcrumbs($breadcrumbs) ?>
    <h1>Christmas Quotes, Captions &amp; Hindi Shayari</h1>
    <p>Meaningful Christmas quotes, festive Instagram captions, and heartfelt Hindi Shayari ready to copy and share.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="category-pills">
      <a href="/christmas-quotes/" class="cat-pill <?= $filter === 'all' ? 'active' : '' ?>">All Quotes &amp; Shayari</a>
      <a href="/christmas-quotes/?type=quote" class="cat-pill <?= $filter === 'quote' ? 'active' : '' ?>">Christmas Quotes</a>
      <a href="/christmas-quotes/?type=shayari" class="cat-pill <?= $filter === 'shayari' ? 'active' : '' ?>">Hindi Shayari</a>
      <a href="/christmas-quotes/?type=caption" class="cat-pill <?= $filter === 'caption' ? 'active' : '' ?>">Short &amp; Funny Captions</a>
    </div>

    <div class="wishes-grid">
      <?php foreach ($quotes as $wish): ?>
        <?php require INCLUDES_PATH . '/wish-card.php'; ?>
      <?php endforeach; ?>
    </div>
    <?= render_ad_slot('between_wishes_ad', 'quotes') ?>
    <?= render_pagination($page, $totalPages, '/christmas-quotes/' . ($filter !== 'all' ? '?type=' . $filter : '')) ?>
  </div>
</section>
<?php require INCLUDES_PATH . '/footer.php'; ?>
