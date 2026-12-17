<?php
declare(strict_types=1);
$catSlug = sanitize_slug((string)($_GET['category'] ?? ''));
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = ITEMS_PER_PAGE;
$offset = ($page - 1) * $perPage;

$imgCats = db()->query("SELECT * FROM image_categories WHERE status='published' ORDER BY sort_order ASC")->fetchAll();
$where = "i.status='published'";
$params = [];
if ($catSlug !== '') {
    $where .= " AND c.slug = ?";
    $params[] = $catSlug;
}

$cStmt = db()->prepare("SELECT COUNT(*) FROM images i JOIN image_categories c ON c.id = i.category_id WHERE {$where}");
$cStmt->execute($params);
$total = (int)$cStmt->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));

$sql = "SELECT i.*, c.name AS category_name, c.slug AS category_slug
        FROM images i JOIN image_categories c ON c.id = i.category_id
        WHERE {$where} ORDER BY i.is_featured DESC, i.sort_order ASC, i.id DESC LIMIT {$perPage} OFFSET {$offset}";
$stmt = db()->prepare($sql);
$stmt->execute($params);
$images = $stmt->fetchAll();

$breadcrumbs = [
    ['label' => 'Home', 'url' => site_url('/')],
    ['label' => 'Christmas Images 2026', 'url' => site_url('christmas-images/')],
];
$seoMeta = [
    'title'       => 'Merry Christmas Images 2026 HD – Greeting Cards, Wallpapers & Santa Pictures',
    'description' => 'Download free HD Merry Christmas 2026 images, Santa Claus pictures, Christmas trees, wallpapers, and romantic holiday cards.',
    'canonical'   => site_url('christmas-images/'),
    'breadcrumbs' => $breadcrumbs,
];

require INCLUDES_PATH . '/header.php';
?>
<section class="page-banner">
  <div class="container">
    <?= render_breadcrumbs($breadcrumbs) ?>
    <h1>Merry Christmas 2026 Image Gallery</h1>
    <p>Preview, download, and share high-resolution Christmas greeting cards and wallpapers for WhatsApp, Facebook, Instagram, and Pinterest.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="category-pills">
      <a href="/christmas-images/" class="cat-pill <?= $catSlug === '' ? 'active' : '' ?>">All Images</a>
      <?php foreach ($imgCats as $ic): ?>
        <a href="/christmas-images/?category=<?= e($ic['slug']) ?>" class="cat-pill <?= $catSlug === $ic['slug'] ? 'active' : '' ?>"><?= e($ic['name']) ?></a>
      <?php endforeach; ?>
    </div>

    <div class="gallery-grid">
      <?php foreach ($images as $idx => $img):
        $imgPageUrl = site_url('image/' . $img['slug']);
        $imgFullUrl = site_url($img['file_path']);
      ?>
      <article class="gallery-card">
        <a href="/image/<?= e($img['slug']) ?>" class="gallery-thumb">
          <picture>
            <?php if (!empty($img['webp_path'])): ?>
              <source srcset="/<?= e(ltrim($img['webp_path'], '/')) ?>" type="image/webp">
            <?php endif; ?>
            <img src="/<?= e(ltrim($img['file_path'], '/')) ?>" alt="<?= e($img['alt_text']) ?>" width="<?= (int)$img['width'] ?>" height="<?= (int)$img['height'] ?>" loading="lazy">
          </picture>
        </a>
        <div class="gallery-meta">
          <span class="wish-badge"><?= e($img['category_name']) ?></span>
          <h3><a href="/image/<?= e($img['slug']) ?>"><?= e($img['title']) ?></a></h3>
          <div class="gallery-actions">
            <button type="button" class="btn-chip preview-img-btn" data-src="/<?= e(ltrim($img['file_path'], '/')) ?>" data-title="<?= e($img['title']) ?>">👁️ Preview</button>
            <a href="/<?= e(ltrim($img['file_path'], '/')) ?>" download class="btn-chip download-track" data-image-id="<?= (int)$img['id'] ?>">⬇️ Download</a>
            <button type="button" class="btn-chip share-wa" data-platform="whatsapp" data-entity-type="image" data-entity-id="<?= (int)$img['id'] ?>" data-text="<?= e($img['title']) ?>" data-url="<?= e($imgPageUrl) ?>">WA</button>
            <button type="button" class="btn-chip share-pin" data-platform="pinterest" data-entity-type="image" data-entity-id="<?= (int)$img['id'] ?>" data-text="<?= e($img['title']) ?>" data-url="<?= e($imgPageUrl) ?>" data-media="<?= e($imgFullUrl) ?>">Pin</button>
            <button type="button" class="btn-chip copy-link-btn" data-copy="<?= e($imgPageUrl) ?>">🔗</button>
          </div>
        </div>
      </article>
      <?php if ($idx === 3): ?>
        </div><?= render_ad_slot('between_gallery_ad', 'images') ?><div class="gallery-grid">
      <?php endif; ?>
      <?php endforeach; ?>
    </div>

    <?= render_pagination($page, $totalPages, '/christmas-images/' . ($catSlug ? '?category=' . urlencode($catSlug) : '')) ?>
  </div>
</section>

<div id="lightboxModal" class="modal" hidden role="dialog" aria-modal="true" aria-label="Image Preview">
  <div class="modal-card lightbox-card">
    <button type="button" class="modal-close" id="closeLightbox" aria-label="Close preview">&times;</button>
    <img id="lightboxImg" src="" alt="">
    <p id="lightboxCaption"></p>
  </div>
</div>
<?php require INCLUDES_PATH . '/footer.php'; ?>
