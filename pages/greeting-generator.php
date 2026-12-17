<?php
declare(strict_types=1);
$breadcrumbs = [
    ['label' => 'Home', 'url' => site_url('/')],
    ['label' => 'Create Your Christmas Greeting', 'url' => site_url('create-greeting/')],
];
$seoMeta = [
    'title'       => 'Create Personalized Merry Christmas 2026 Greeting Card – Free Online Maker',
    'description' => 'Design a custom Christmas 2026 greeting card with sender and receiver names, festive themes, stickers, PNG download, and instant shareable link.',
    'canonical'   => site_url('create-greeting/'),
    'breadcrumbs' => $breadcrumbs,
];
$extraScripts = ['/assets/js/greeting.js'];

require INCLUDES_PATH . '/header.php';
?>
<section class="page-banner">
  <div class="container">
    <?= render_breadcrumbs($breadcrumbs) ?>
    <h1>Create a Special Christmas Wish for Someone You Love ❤️</h1>
    <p>Personalize your card with live preview, download an HD PNG, or generate a unique link to surprise friends and family.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php require INCLUDES_PATH . '/greeting-widget.php'; ?>
  </div>
</section>
<?php require INCLUDES_PATH . '/footer.php'; ?>
