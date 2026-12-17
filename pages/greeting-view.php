<?php
declare(strict_types=1);
/** @var string $shareToken */
$stmt = db()->prepare("SELECT * FROM greetings WHERE share_token = ? AND status = 'active' AND (expires_at IS NULL OR expires_at > NOW()) LIMIT 1");
$stmt->execute([$shareToken]);
$greeting = $stmt->fetch();

if (!$greeting) {
    header('Location: /');
    exit;
}

db()->prepare('UPDATE greetings SET views_count = views_count + 1 WHERE id = ?')->execute([$greeting['id']]);
$tplStmt = db()->prepare('SELECT * FROM greeting_templates WHERE slug = ? LIMIT 1');
$tplStmt->execute([$greeting['theme_slug']]);
$tpl = $tplStmt->fetch() ?: [
    'bg_primary' => '#C62828', 'bg_secondary' => '#071B33', 'accent_color' => '#F5C542',
    'text_color' => '#FFFFFF', 'font_family' => 'Georgia, serif',
];

$shareUrl = site_url('greeting/' . $greeting['share_token']);
$seoMeta = [
    'title'       => "{$greeting['sender_name']} Sent You a Christmas 2026 Surprise! 🎁",
    'description' => "Touch the gift box to open your personalized Merry Christmas 2026 wish from {$greeting['sender_name']}.",
    'canonical'   => $shareUrl,
    'robots'      => get_setting('seo_index_greetings', '0') === '1' ? 'index, follow' : 'noindex, follow',
];
$extraScripts = ['/assets/js/greeting.js'];
require INCLUDES_PATH . '/header.php';
?>

<section id="surpriseOverlay" class="surprise-overlay">
  <div class="surprise-card">
    <?= render_ad_slot('above_surprise_ad', 'greeting-view') ?>
    <div class="surprise-stars" aria-hidden="true">✨ ⭐ 🎄 ⭐ ✨</div>
    <p class="surprise-from-tag">Special Christmas 2026 Surprise!</p>
    <h1 class="surprise-heading">
      <span class="glow-name"><?= e($greeting['sender_name']) ?></span><br>
      Sent a Secret Christmas Gift for <span class="glow-name"><?= e($greeting['receiver_name']) ?></span>!
    </h1>
    <div class="gift-box-stage">
      <div class="gift-pulse-ring" aria-hidden="true"></div>
      <button type="button" id="openSurpriseBtn" class="mega-gift-btn" data-incoming-name="<?= e($greeting['sender_name']) ?>">
        <span class="gift-ribbon-top">🎀</span>
        <span class="gift-emoji">🎁</span>
        <span class="gift-tap-label">👇 Touch to Open 👇</span>
      </button>
    </div>
    <p class="surprise-sound-hint">🔊 Tap the gift box to play Jingle Bells &amp; open your card!</p>
  </div>
</section>

<div id="wishRevealStage" class="wish-reveal-stage" hidden>
  <div class="viral-container">
    <?= render_ad_slot('top_banner_ad', 'greeting-view') ?>

    <section class="viral-hero-card">
      <div class="festive-garland" aria-hidden="true">🔔 🎄 ⭐ 🎅 ⭐ 🎄 🔔</div>
      <p class="wishing-subline">Dear <strong><?= e($greeting['receiver_name']) ?></strong>,</p>
      <div class="merry-title-animated">
        <span class="m-word">Merry</span>
        <span class="m-word gold">Christmas</span>
        <span class="m-year">2026</span>
      </div>
      <div class="viral-wish-box">
        <p class="viral-wish-text"><?= nl2br(e($greeting['custom_message'])) ?></p>
        <p style="color:#F5C542;font-size:1.3rem;font-weight:800;margin:14px 0 0;">With Love, <?= e($greeting['sender_name']) ?> ❤️</p>
      </div>
      <div class="viral-download-row" style="margin-top:20px;">
        <button type="button" class="btn btn-gold btn-lg" id="downloadReceivedPng"
          data-greeting='<?= e(json_encode(['greeting' => $greeting, 'template' => $tpl], JSON_UNESCAPED_UNICODE)) ?>'>
          ⬇️ Download Card (PNG)
        </button>
      </div>
    </section>

    <?= render_ad_slot('after_wish_ad', 'greeting-view') ?>
    <?= render_ad_slot('adsense_in_article_ad', 'greeting-view') ?>
  </div>

  <div class="sticky-viral-bar">
    <form id="viralShareForm" class="sticky-viral-inner" autocomplete="off">
      <?= csrf_field() ?>
      <input type="text" id="stickyNameInput" name="sender_name" maxlength="50" placeholder="👉 Enter Your Name..." required>
      <button type="submit" class="btn-viral-go" id="viralGoBtn">👉 Go</button>
      <button type="button" class="btn-viral-wa" id="viralWhatsappBtn">📲 WhatsApp</button>
    </form>
  </div>
</div>

<?php require INCLUDES_PATH . '/footer.php'; ?>
