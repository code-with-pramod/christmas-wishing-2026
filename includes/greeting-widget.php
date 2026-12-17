<?php
declare(strict_types=1);
$templates = db()->query('SELECT * FROM greeting_templates WHERE is_active = 1 ORDER BY id ASC')->fetchAll();
$relationships = ['Friend', 'Best Friend', 'Mother', 'Father', 'Brother', 'Sister', 'Husband', 'Wife', 'Boyfriend', 'Girlfriend', 'Colleague', 'Teacher', 'Family', 'Everyone'];
$refToken = isset($_GET['ref']) && validate_share_token((string)$_GET['ref']) ? (string)$_GET['ref'] : '';
?>
<div class="greeting-studio" id="greetingStudio" data-templates='<?= e(json_encode($templates, JSON_UNESCAPED_UNICODE)) ?>'>
  <form id="greetingForm" class="greeting-form" novalidate>
    <?= csrf_field() ?>
    <input type="hidden" name="referred_by_token" value="<?= e($refToken) ?>">
    <div class="form-row-2">
      <div class="form-group">
        <label for="senderName">Your Name (Sender) *</label>
        <input type="text" id="senderName" name="sender_name" maxlength="80" placeholder="e.g., Pankaj" value="Pankaj" required>
      </div>
      <div class="form-group">
        <label for="receiverName">Receiver's Name *</label>
        <input type="text" id="receiverName" name="receiver_name" maxlength="80" placeholder="e.g., Rahul" value="Rahul" required>
      </div>
    </div>

    <div class="form-row-2">
      <div class="form-group">
        <label for="relationship">Relationship</label>
        <select id="relationship" name="relationship">
          <?php foreach ($relationships as $rel): ?>
            <option value="<?= e($rel) ?>"><?= e($rel) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label for="themeSlug">Greeting Theme</label>
        <select id="themeSlug" name="theme_slug">
          <?php foreach ($templates as $tpl): ?>
            <option value="<?= e($tpl['slug']) ?>"><?= e($tpl['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="form-row-3">
      <div class="form-group">
        <label for="bgStyle">Background Style</label>
        <select id="bgStyle" name="background_style">
          <option value="gradient">Festive Gradient</option>
          <option value="starry">Starry Night</option>
          <option value="snowy">Snowy Glow</option>
          <option value="ornate">Golden Ornate Frame</option>
        </select>
      </div>
      <div class="form-group">
        <label for="textAnimation">Text Animation</label>
        <select id="textAnimation" name="text_animation">
          <option value="fadeIn">Gentle Fade In</option>
          <option value="bounceIn">Festive Bounce</option>
          <option value="slideUp">Smooth Slide Up</option>
          <option value="glowPulse">Golden Glow Pulse</option>
        </select>
      </div>
      <div class="form-group">
        <label for="stickerSelect">Christmas Sticker</label>
        <select id="stickerSelect" name="sticker">
          <option value="tree">🎄 Christmas Tree</option>
          <option value="santa">🎅 Santa Claus</option>
          <option value="snowflake">❄️ Snowflakes</option>
          <option value="star">⭐ Golden Star</option>
          <option value="gift">🎁 Gift Box</option>
          <option value="heart">❤️ Festive Heart</option>
          <option value="bell">🔔 Christmas Bells</option>
          <option value="holly">🌿 Holly Berry</option>
        </select>
      </div>
    </div>

    <div class="form-group">
      <label for="customMessage">Personal Christmas Message</label>
      <textarea id="customMessage" name="custom_message" rows="3" maxlength="500" placeholder="Write your personal message...">May your life be filled with happiness, love, peace and endless blessings this Christmas 2026!</textarea>
    </div>

    <div class="studio-actions">
      <button type="submit" class="btn btn-primary btn-lg" id="generateGreetingBtn">✨ Generate Shareable Greeting</button>
      <button type="button" class="btn btn-gold btn-lg" id="downloadPngBtn">⬇️ Download PNG</button>
    </div>
  </form>

  <div class="greeting-preview-col">
    <div class="canvas-stage">
      <canvas id="greetingCanvas" width="800" height="1000" aria-label="Live Christmas Greeting Preview"></canvas>
    </div>

    <div id="generatedShareBox" class="generated-share-box" hidden>
      <p class="share-ready-title">🎉 Your Personalized Christmas Greeting Is Ready!</p>
      <div class="share-url-row">
        <input type="text" id="generatedShareUrl" readonly aria-label="Shareable greeting link">
        <button type="button" class="btn btn-primary btn-sm" id="copyGreetingLinkBtn">Copy Link</button>
      </div>
      <div class="share-buttons-grid">
        <button type="button" class="btn btn-wa btn-sm" id="shareGreetingWa">WhatsApp</button>
        <button type="button" class="btn btn-fb btn-sm" id="shareGreetingFb">Facebook</button>
        <button type="button" class="btn btn-outline btn-sm" id="copyGreetingTextBtn">Copy Text</button>
        <button type="button" class="btn btn-gold btn-sm" id="nativeShareGreetingBtn">📲 Share</button>
      </div>
      <a id="openGreetingPageLink" href="#" class="view-greeting-link" target="_blank">Open Live Greeting Page &rarr;</a>
    </div>
  </div>
</div>
