<?php
declare(strict_types=1);
$primaryColor = get_setting('theme_primary', '#C62828');
$secondaryColor = get_setting('theme_secondary', '#14532D');
$accentColor = get_setting('theme_accent', '#F5C542');
$darkColor = get_setting('theme_dark', '#071B33');
$favicon = get_setting('site_favicon', 'assets/images/favicon.svg');
$lang = current_lang();
$animConfig = [
    'snowfall'          => get_setting('anim_snowfall', '1') === '1',
    'snowfallIntensity' => get_setting('anim_snowfall_intensity', 'medium'),
    'snowfallDesktop'   => get_setting('anim_snowfall_desktop', '1') === '1',
    'snowfallMobile'    => get_setting('anim_snowfall_mobile', '1') === '1',
    'santa'             => get_setting('anim_santa', '1') === '1',
    'santaDesktop'      => get_setting('anim_santa_desktop', '1') === '1',
    'santaMobile'       => get_setting('anim_santa_mobile', '1') === '1',
    'confetti'          => get_setting('anim_confetti', '1') === '1',
    'musicEnabled'      => get_setting('music_enabled', '1') === '1',
    'countdownEnabled'  => get_setting('countdown_enabled', '1') === '1',
    'eventDate'         => get_setting('event_date', '2026-12-25T00:00:00'),
    'pwaPrompt'         => get_setting('pwa_install_prompt', '1') === '1',
];
?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <meta name="theme-color" content="<?= e($primaryColor) ?>">
  <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
  <?= render_seo_head($seoMeta ?? []) ?>
  <link rel="icon" href="/<?= e(ltrim($favicon, '/')) ?>">
  <link rel="manifest" href="/manifest.json">
  <link rel="apple-touch-icon" href="/assets/images/icon-192.png">
  <link rel="stylesheet" href="/assets/css/style.css?v=2.0">
  <link rel="stylesheet" href="/assets/css/responsive.css?v=2.0">
  <style>
    :root {
      --xmas-red: <?= e($primaryColor) ?>;
      --xmas-green: <?= e($secondaryColor) ?>;
      --xmas-gold: <?= e($accentColor) ?>;
      --xmas-dark: <?= e($darkColor) ?>;
    }
  </style>
  <?= render_ad_head_scripts() ?>
  <script>window.XMAS_CONFIG = <?= json_encode($animConfig, JSON_UNESCAPED_SLASHES) ?>;</script>
</head>
<body class="viral-body page-<?= e($currentPage ?? 'home') ?>">
  <canvas id="snowfallCanvas" class="snowfall-canvas" aria-hidden="true"></canvas>
  <canvas id="confettiCanvas" class="confetti-canvas" aria-hidden="true"></canvas>

  <?php if (get_setting('anim_lights', '1') === '1'): ?>
  <div class="christmas-lights" aria-hidden="true">
    <?php for ($i = 0; $i < 20; $i++): ?>
      <span class="bulb bulb-<?= $i % 4 ?>"></span>
    <?php endfor; ?>
  </div>
  <?php endif; ?>

  <?php if (get_setting('anim_santa', '1') === '1'): ?>
  <div id="flyingSanta" class="flying-santa" aria-hidden="true">🛷🦌🦌🎅✨</div>
  <?php endif; ?>

  <!-- Floating Sound & Language Controls (No Navbar / No Menu Buttons) -->
  <div class="floating-controls" role="region" aria-label="Audio and Language Controls">
    <button type="button" id="musicToggleBtn" class="float-pill" aria-pressed="false" title="Play / Mute Jingle Bells Music">
      🔇 <span>Sound</span>
    </button>
    <div class="float-lang">
      <a href="?lang=en<?= !empty($_GET['n']) ? '&n=' . urlencode((string)$_GET['n']) : '' ?>" class="<?= $lang === 'en' ? 'active' : '' ?>">EN</a>
      <a href="?lang=hi<?= !empty($_GET['n']) ? '&n=' . urlencode((string)$_GET['n']) : '' ?>" class="<?= $lang === 'hi' ? 'active' : '' ?>">हिंदी</a>
    </div>
  </div>

  <main id="mainContent">
