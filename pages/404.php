<?php
declare(strict_types=1);
$seoMeta = [
    'title'       => 'Page Not Found (404) – ' . get_setting('site_name'),
    'description' => 'The Christmas page you are looking for could not be found.',
    'robots'      => 'noindex, follow',
];
require INCLUDES_PATH . '/header.php';
?>
<section class="section">
  <div class="container center-box">
    <div style="font-size:64px;">🎄❄️</div>
    <h1>404 – Page Not Found</h1>
    <p>Looks like Santa's sleigh took a detour! The page you requested doesn't exist or may have expired.</p>
    <div class="cta-row">
      <a href="/" class="btn btn-primary">Return Home</a>
      <a href="/create-greeting/" class="btn btn-gold">Create a Greeting Card</a>
    </div>
  </div>
</section>
<?php require INCLUDES_PATH . '/footer.php'; ?>
