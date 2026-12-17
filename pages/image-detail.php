<?php
declare(strict_types=1);
/** @var string $imageSlug */
$stmt = db()->prepare("SELECT i.*, c.name AS category_name, c.slug AS category_slug
    FROM images i JOIN image_categories c ON c.id = i.category_id
    WHERE i.slug = ? AND i.status = 'published' LIMIT 1");
$stmt->execute([$imageSlug]);
$image = $stmt->fetch();

if (!$image) {
    http_response_code(404);
    require PAGES_PATH . '/404.php';
    exit;
}

db()->prepare('UPDATE images SET views_count = views_count + 1 WHERE id = ?')->execute([$image['id']]);

$imgPageUrl = site_url('image/' . $image['slug']);
$imgFullUrl = site_url($image['file_path']);
$breadcrumbs = [
    ['label' => 'Home', 'url' => site_url('/')],
    ['label' => 'Christmas Images', 'url' => site_url('christmas-images/')],
    ['label' => $image['title'], 'url' => $imgPageUrl],
];
$seoMeta = [
    'title'        => $image['title'] . ' – Free Download HD Christmas 2026 Image',
    'description'  => $image['description'] ?: $image['alt_text'],
    'canonical'    => $imgPageUrl,
    'image'        => $imgFullUrl,
    'breadcrumbs'  => $breadcrumbs,
    'schema_extra' => [
        '@type'      => 'ImageObject',
        'name'       => $image['title'],
        'description'=> $image['description'] ?: $image['alt_text'],
        'contentUrl' => $imgFullUrl,
        'width'      => (int)$image['width'],
        'height'     => (int)$image['height'],
    ],
];

require INCLUDES_PATH . '/header.php';
?>
<section class="section">
  <div class="container">
    <?= render_breadcrumbs($breadcrumbs) ?>
    <div class="image-detail-grid">
      <div class="image-detail-stage">
        <img src="/<?= e(ltrim($image['file_path'], '/')) ?>" alt="<?= e($image['alt_text']) ?>" width="<?= (int)$image['width'] ?>" height="<?= (int)$image['height'] ?>">
      </div>
      <div class="image-detail-info">
        <span class="wish-badge"><?= e($image['category_name']) ?></span>
        <h1><?= e($image['title']) ?></h1>
        <p><?= e($image['description']) ?></p>
        <p class="img-dims">Dimensions: <?= (int)$image['width'] ?> &times; <?= (int)$image['height'] ?> px &bull; Downloads: <?= (int)$image['downloads_count'] ?></p>

        <div class="detail-cta-stack">
          <a href="/<?= e(ltrim($image['file_path'], '/')) ?>" download class="btn btn-primary btn-lg download-track" data-image-id="<?= (int)$image['id'] ?>">⬇️ Download Full Resolution</a>
          <div class="share-buttons-grid">
            <button type="button" class="btn btn-wa btn-sm share-wa" data-platform="whatsapp" data-entity-type="image" data-entity-id="<?= (int)$image['id'] ?>" data-text="<?= e($image['title']) ?>" data-url="<?= e($imgPageUrl) ?>">WhatsApp</button>
            <button type="button" class="btn btn-fb btn-sm share-fb" data-platform="facebook" data-entity-type="image" data-entity-id="<?= (int)$image['id'] ?>" data-text="<?= e($image['title']) ?>" data-url="<?= e($imgPageUrl) ?>">Facebook</button>
            <button type="button" class="btn btn-pin btn-sm share-pin" data-platform="pinterest" data-entity-type="image" data-entity-id="<?= (int)$image['id'] ?>" data-text="<?= e($image['title'] . ' - ' . $image['description']) ?>" data-url="<?= e($imgPageUrl) ?>" data-media="<?= e($imgFullUrl) ?>">📌 Pin on Pinterest</button>
            <button type="button" class="btn btn-outline btn-sm copy-link-btn" data-copy="<?= e($imgPageUrl) ?>">🔗 Copy URL</button>
          </div>
        </div>
        <?= render_ad_slot('sidebar_ad', 'image-detail') ?>
      </div>
    </div>
  </div>
</section>
<?php require INCLUDES_PATH . '/footer.php'; ?>
