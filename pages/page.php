<?php
declare(strict_types=1);
/** @var array $staticPage */
$breadcrumbs = [
    ['label' => 'Home', 'url' => site_url('/')],
    ['label' => $staticPage['title'], 'url' => site_url($staticPage['slug'])],
];
$seoMeta = [
    'title'       => $staticPage['seo_title'] ?: $staticPage['title'],
    'description' => $staticPage['seo_description'] ?: get_setting('seo_default_description'),
    'canonical'   => site_url($staticPage['slug']),
    'breadcrumbs' => $breadcrumbs,
];
require INCLUDES_PATH . '/header.php';
?>
<section class="page-banner">
  <div class="container">
    <?= render_breadcrumbs($breadcrumbs) ?>
    <h1><?= e($staticPage['title']) ?></h1>
  </div>
</section>
<section class="section">
  <div class="container prose-container">
    <?= $staticPage['content'] ?>
  </div>
</section>
<?php require INCLUDES_PATH . '/footer.php'; ?>
