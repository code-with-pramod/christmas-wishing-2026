<?php
declare(strict_types=1);
/** @var array $wishCategory */
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = ITEMS_PER_PAGE;
$offset = ($page - 1) * $perPage;

$countStmt = db()->prepare("SELECT COUNT(*) FROM wishes WHERE category_id = ? AND status='published' AND content_type='wish'");
$countStmt->execute([$wishCategory['id']]);
$total = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));

$stmt = db()->prepare("SELECT w.*, c.name AS category_name, c.slug AS category_slug
    FROM wishes w JOIN wish_categories c ON c.id = w.category_id
    WHERE w.category_id = :cid AND w.status='published' AND w.content_type='wish'
    ORDER BY w.id ASC LIMIT :lim OFFSET :off");
$stmt->bindValue(':cid', (int)$wishCategory['id'], PDO::PARAM_INT);
$stmt->bindValue(':lim', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':off', $offset, PDO::PARAM_INT);
$stmt->execute();
$wishes = $stmt->fetchAll();

$related = db()->prepare("SELECT w.*, c.name AS category_name, c.slug AS category_slug
    FROM wishes w JOIN wish_categories c ON c.id = w.category_id
    WHERE w.category_id != ? AND w.status='published' AND w.content_type='wish'
    ORDER BY RAND() LIMIT 3");
$related->execute([$wishCategory['id']]);
$relatedWishes = $related->fetchAll();

$breadcrumbs = [
    ['label' => 'Home', 'url' => site_url('/')],
    ['label' => 'Christmas Wishes', 'url' => site_url('christmas-wishes/')],
    ['label' => $wishCategory['name'], 'url' => site_url($wishCategory['slug'] . '/')],
];

$seoMeta = [
    'title'       => $wishCategory['seo_title'] ?: ($wishCategory['name'] . ' – Merry Christmas 2026'),
    'description' => $wishCategory['seo_description'] ?: $wishCategory['description'],
    'canonical'   => site_url($wishCategory['slug'] . '/'),
    'breadcrumbs' => $breadcrumbs,
    'type'        => 'article',
    'schema_extra'=> [
        '@type'    => 'Article',
        'headline' => $wishCategory['name'],
        'description' => $wishCategory['description'],
    ],
];

require INCLUDES_PATH . '/header.php';
?>
<section class="page-banner">
  <div class="container">
    <?= render_breadcrumbs($breadcrumbs) ?>
    <h1><?= e($wishCategory['name']) ?></h1>
    <p><?= e($wishCategory['description']) ?></p>
    <div class="toolbar-actions">
      <button type="button" class="btn btn-gold btn-sm" id="copyAllWishesBtn">📋 Copy All Wishes</button>
      <a href="/create-greeting/" class="btn btn-outline-light btn-sm">🎁 Make Personalized Card</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <?= render_ad_slot('between_wishes_ad', 'wish-category') ?>

    <?php if (empty($wishes)): ?>
      <p class="empty-state">No wishes published in this category yet. Check back soon!</p>
    <?php else: ?>
      <div class="wishes-grid">
        <?php foreach ($wishes as $wish): ?>
          <?php require INCLUDES_PATH . '/wish-card.php'; ?>
        <?php endforeach; ?>
      </div>
      <?= render_pagination($page, $totalPages, '/' . $wishCategory['slug'] . '/') ?>
    <?php endif; ?>

    <?php if (!empty($relatedWishes)): ?>
    <div class="related-block">
      <h2>Related Christmas Wishes You May Like</h2>
      <div class="wishes-grid">
        <?php foreach ($relatedWishes as $wish): ?>
          <?php require INCLUDES_PATH . '/wish-card.php'; ?>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php require INCLUDES_PATH . '/footer.php'; ?>
