<?php
declare(strict_types=1);
$q = trim((string)($_GET['q'] ?? ''));
$wishes = [];
$images = [];

if ($q !== '') {
    $like = '%' . $q . '%';
    $wStmt = db()->prepare("SELECT w.*, c.name AS category_name, c.slug AS category_slug
        FROM wishes w JOIN wish_categories c ON c.id = w.category_id
        WHERE w.status='published' AND (w.title LIKE ? OR w.body LIKE ?) LIMIT 24");
    $wStmt->execute([$like, $like]);
    $wishes = $wStmt->fetchAll();

    $iStmt = db()->prepare("SELECT i.*, c.name AS category_name
        FROM images i JOIN image_categories c ON c.id = i.category_id
        WHERE i.status='published' AND (i.title LIKE ? OR i.description LIKE ? OR i.tags LIKE ?) LIMIT 12");
    $iStmt->execute([$like, $like, $like]);
    $images = $iStmt->fetchAll();
}

$seoMeta = [
    'title'       => ($q !== '' ? "Search: {$q} – " : 'Search – ') . get_setting('site_name'),
    'description' => 'Search Christmas 2026 wishes, quotes, Hindi shayari, and HD holiday images.',
    'robots'      => 'noindex, follow',
];
require INCLUDES_PATH . '/header.php';
?>
<section class="page-banner">
  <div class="container">
    <h1>Search Christmas Wishes, Quotes &amp; Images</h1>
    <form action="/search" method="get" class="search-large-form">
      <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search e.g. friends, funny, Hindi, Santa..." required>
      <button type="submit" class="btn btn-gold">Search</button>
    </form>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php if ($q === ''): ?>
      <p class="empty-state">Enter a keyword above to search across wishes, quotes, shayari, and images.</p>
    <?php elseif (empty($wishes) && empty($images)): ?>
      <p class="empty-state">No results found for "<strong><?= e($q) ?></strong>". Try another keyword or browse our <a href="/christmas-wishes/">Christmas Wishes</a>.</p>
    <?php else: ?>
      <?php if (!empty($wishes)): ?>
        <h2>Matching Wishes &amp; Quotes (<?= count($wishes) ?>)</h2>
        <div class="wishes-grid">
          <?php foreach ($wishes as $wish): ?>
            <?php require INCLUDES_PATH . '/wish-card.php'; ?>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($images)): ?>
        <h2 style="margin-top:40px;">Matching Christmas Images (<?= count($images) ?>)</h2>
        <div class="gallery-grid">
          <?php foreach ($images as $img): ?>
          <article class="gallery-card">
            <a href="/image/<?= e($img['slug']) ?>" class="gallery-thumb">
              <img src="/<?= e(ltrim($img['file_path'], '/')) ?>" alt="<?= e($img['alt_text']) ?>" loading="lazy">
            </a>
            <div class="gallery-meta"><h3><a href="/image/<?= e($img['slug']) ?>"><?= e($img['title']) ?></a></h3></div>
          </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</section>
<?php require INCLUDES_PATH . '/footer.php'; ?>
