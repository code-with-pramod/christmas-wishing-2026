<?php
declare(strict_types=1);
/** @var array $wish */
$wishUrl = site_url(($wish['category_slug'] ?? 'christmas-wishes') . '/#wish-' . (int)$wish['id']);
$shareText = $wish['body'] . "

🎄 More Christmas 2026 Wishes: " . $wishUrl;
?>
<article class="wish-card" id="wish-<?= (int)$wish['id'] ?>" data-wish-id="<?= (int)$wish['id'] ?>">
  <div class="wish-card-top">
    <span class="wish-badge"><?= e($wish['category_name'] ?? 'Christmas 2026') ?></span>
    <button type="button" class="fav-btn" data-fav-id="<?= (int)$wish['id'] ?>" data-fav-title="<?= e($wish['title']) ?>" data-fav-body="<?= e($wish['body']) ?>" aria-label="Save to favorites" title="Save to favorites">🤍</button>
  </div>
  <h3 class="wish-title"><?= e($wish['title']) ?></h3>
  <p class="wish-body"><?= nl2br(e($wish['body'])) ?></p>
  <div class="wish-actions">
    <button type="button" class="btn-chip copy-wish-btn" data-copy="<?= e($wish['body']) ?>" data-wish-id="<?= (int)$wish['id'] ?>">📋 Copy</button>
    <button type="button" class="btn-chip share-wa" data-platform="whatsapp" data-entity-type="wish" data-entity-id="<?= (int)$wish['id'] ?>" data-text="<?= e($shareText) ?>" data-url="<?= e($wishUrl) ?>">WhatsApp</button>
    <button type="button" class="btn-chip share-fb" data-platform="facebook" data-entity-type="wish" data-entity-id="<?= (int)$wish['id'] ?>" data-text="<?= e($wish['body']) ?>" data-url="<?= e($wishUrl) ?>">Facebook</button>
    <button type="button" class="btn-chip share-pin" data-platform="pinterest" data-entity-type="wish" data-entity-id="<?= (int)$wish['id'] ?>" data-text="<?= e($wish['title'] . ' - ' . $wish['body']) ?>" data-url="<?= e($wishUrl) ?>">Pinterest</button>
    <button type="button" class="btn-chip copy-link-btn" data-copy="<?= e($wishUrl) ?>">🔗 Link</button>
  </div>
</article>
