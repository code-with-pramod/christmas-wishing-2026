<?php
declare(strict_types=1);
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = ITEMS_PER_PAGE;
$offset = ($page - 1) * $perPage;

$total = (int)db()->query("SELECT COUNT(*) FROM wishes WHERE status='published' AND content_type='wish'")->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));

$stmt = db()->prepare("SELECT w.*, c.name AS category_name, c.slug AS category_slug
    FROM wishes w JOIN wish_categories c ON c.id = w.category_id
    WHERE w.status='published' AND w.content_type='wish'
    ORDER BY w.id ASC LIMIT :lim OFFSET :off");
$stmt->bindValue(':lim', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':off', $offset, PDO::PARAM_INT);
$stmt->execute();
$wishes = $stmt->fetchAll();

$categories = db()->query("SELECT * FROM wish_categories WHERE status='published' ORDER BY sort_order ASC")->fetchAll();
$breadcrumbs = [
    ['label' => 'Home', 'url' => site_url('/')],
    ['label' => 'Christmas Wishes 2026', 'url' => site_url('christmas-wishes/')],
];
$seoMeta = [
    'title'       => 'Merry Christmas Wishes 2026 – Best Greetings, Messages & Hindi Wishes',
    'description' => 'Explore 100+ original Merry Christmas 2026 wishes for friends, family, couples, colleagues, and Hindi wishes. Copy and share instantly.',
    'canonical'   => site_url('christmas-wishes/' . ($page > 1 ? '?page=' . $page : '')),
    'breadcrumbs' => $breadcrumbs,
];

require INCLUDES_PATH . '/header.php';
?>
<section class="page-banner">
  <div class="container">
    <?= render_breadcrumbs($breadcrumbs) ?>
    <h1>Merry Christmas Wishes 2026</h1>
    <p>Choose a category or copy your favorite festive message to share with loved ones worldwide.</p>
    <div class="toolbar-actions">
      <button type="button" class="btn btn-gold btn-sm" id="copyAllWishesBtn">📋 Copy All Wishes on Page</button>
      <button type="button" class="btn btn-outline-light btn-sm" id="showFavoritesBtn">❤️ My Saved Favorites (<span id="favCount">0</span>)</button>
      <button type="button" class="btn btn-outline-light btn-sm" id="randomWishBtn">🎲 Random Wish</button>
    </div>
    <div id="randomWishResult" class="random-wish-box" hidden></div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="category-pills">
      <?php foreach ($categories as $cat): ?>
        <a href="/<?= e($cat['slug']) ?>/" class="cat-pill"><?= e($cat['name']) ?></a>
      <?php endforeach; ?>
    </div>

    <div id="favoritesPanel" class="favorites-panel" hidden>
      <h2>❤️ Your Saved Favorite Wishes</h2>
      <div id="favoritesList" class="wishes-grid"></div>
    </div>

    <div class="wishes-grid" id="wishesGrid">
      <?php foreach ($wishes as $idx => $wish): ?>
        <?php require INCLUDES_PATH . '/wish-card.php'; ?>
        <?php if ($idx === 5): ?>
          </div><?= render_ad_slot('between_wishes_ad', 'wishes') ?><div class="wishes-grid">
        <?php endif; ?>
      <?php endforeach; ?>
    </div>

    <?php if ($page < $totalPages): ?>
    <div class="center-cta">
      <button type="button" class="btn btn-primary" id="loadMoreWishesBtn" data-page="<?= $page + 1 ?>" data-type="wish">Load More Wishes</button>
    </div>
    <?php endif; ?>
    <?= render_pagination($page, $totalPages, '/christmas-wishes/') ?>
  </div>
</section>
<?php require INCLUDES_PATH . '/footer.php'; ?>
