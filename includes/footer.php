<?php
declare(strict_types=1);
?>
  </main>

  <?= render_ad_slot('adsterra_social_bar', $currentPage ?? 'home') ?>
  <?= render_ad_slot('custom_html_ad', $currentPage ?? 'home') ?>

  <div id="toast" class="toast" role="status" aria-live="polite"></div>

  <script src="/assets/js/animations.js?v=2.0" defer></script>
  <script src="/assets/js/sharing.js?v=2.0" defer></script>
  <script src="/assets/js/main.js?v=2.0" defer></script>
  <?php if (!empty($extraScripts)): foreach ($extraScripts as $sc): ?>
  <script src="<?= e($sc) ?>?v=2.0" defer></script>
  <?php endforeach; endif; ?>
</body>
</html>
