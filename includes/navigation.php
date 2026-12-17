<?php
declare(strict_types=1);
$siteName = get_setting('site_name', 'Merry Christmas 2026 Wishes');
$siteLogo = get_setting('site_logo', 'assets/images/logo.svg');
$lang = current_lang();
$activeRoute = $currentPage ?? 'home';
?>
<header class="site-header">
  <?php if (get_setting('anim_lights', '1') === '1'): ?>
  <div class="christmas-lights" aria-hidden="true">
    <?php for ($i = 0; $i < 24; $i++): ?>
      <span class="bulb bulb-<?= $i % 4 ?>"></span>
    <?php endfor; ?>
  </div>
  <?php endif; ?>

  <div class="container nav-wrapper">
    <a href="/" class="brand-logo" aria-label="<?= e($siteName) ?>">
      <img src="/<?= e(ltrim($siteLogo, '/')) ?>" alt="<?= e($siteName) ?>" width="220" height="48">
    </a>

    <button class="nav-toggle" id="navToggle" aria-label="Toggle menu" aria-expanded="false" aria-controls="mainNav">
      <span></span><span></span><span></span>
    </button>

    <nav class="main-nav" id="mainNav" aria-label="Main Navigation">
      <ul class="nav-list">
        <li><a href="/" class="<?= $activeRoute === 'home' ? 'active' : '' ?>"><?= e(t('Home', 'होम')) ?></a></li>
        <li><a href="/christmas-wishes/" class="<?= in_array($activeRoute, ['wishes', 'wish-category'], true) ? 'active' : '' ?>"><?= e(t('Christmas Wishes', 'क्रिसमस विशेज़')) ?></a></li>
        <li><a href="/christmas-images/" class="<?= in_array($activeRoute, ['images', 'image-detail'], true) ? 'active' : '' ?>"><?= e(t('Christmas Images', 'क्रिसमस इमेज')) ?></a></li>
        <li><a href="/christmas-quotes/" class="<?= $activeRoute === 'quotes' ? 'active' : '' ?>"><?= e(t('Christmas Quotes', 'कोट्स & शायरी')) ?></a></li>
        <li><a href="/create-greeting/" class="nav-cta <?= $activeRoute === 'greeting-generator' ? 'active' : '' ?>"><?= e(t('Create Your Greeting', 'ग्रीटिंग बनाएं')) ?></a></li>
        <li><a href="/christmas-games/" class="<?= $activeRoute === 'games' ? 'active' : '' ?>"><?= e(t('Games', 'गेम्स')) ?></a></li>
        <li><a href="/about-us" class="<?= $activeRoute === 'about-us' ? 'active' : '' ?>"><?= e(t('About Us', 'हमारे बारे में')) ?></a></li>
        <li><a href="/contact-us" class="<?= $activeRoute === 'contact-us' ? 'active' : '' ?>"><?= e(t('Contact Us', 'संपर्क करें')) ?></a></li>
      </ul>
      <div class="nav-utilities">
        <form action="/search" method="get" class="nav-search" role="search">
          <input type="search" name="q" placeholder="<?= e(t('Search wishes...', 'खोजें...')) ?>" aria-label="Search">
          <button type="submit" aria-label="Submit search">🔍</button>
        </form>
        <div class="lang-switch" aria-label="Language Switcher">
          <a href="?lang=en" class="<?= $lang === 'en' ? 'active' : '' ?>">EN</a>
          <a href="?lang=hi" class="<?= $lang === 'hi' ? 'active' : '' ?>">हिंदी</a>
        </div>
      </div>
    </nav>
  </div>
</header>
