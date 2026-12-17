<?php
declare(strict_types=1);
$adminTitle = 'Website & Animation Settings';
require __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        admin_flash('error', 'Invalid CSRF token.');
        admin_redirect('/admin/settings.php');
    }
    $textFields = [
        'site_name' => 'general', 'site_tagline' => 'general', 'site_url' => 'general',
        'site_description' => 'general', 'default_language' => 'general', 'timezone' => 'general',
        'contact_email' => 'general', 'announcement_text' => 'general', 'event_date' => 'general',
        'footer_copyright' => 'general', 'social_facebook' => 'social', 'social_pinterest' => 'social',
        'social_instagram' => 'social', 'social_twitter' => 'social', 'theme_primary' => 'theme',
        'theme_secondary' => 'theme', 'theme_accent' => 'theme', 'theme_dark' => 'theme',
        'anim_snowfall_intensity' => 'animations', 'retention_greetings_days' => 'privacy',
        'retention_analytics_days' => 'privacy',
    ];
    foreach ($textFields as $k => $grp) {
        if (isset($_POST[$k])) {
            save_setting($k, trim((string)$_POST[$k]), $grp);
        }
    }
    $boolFields = [
        'announcement_enabled' => 'general', 'countdown_enabled' => 'general',
        'anim_snowfall' => 'animations', 'anim_snowfall_desktop' => 'animations', 'anim_snowfall_mobile' => 'animations',
        'anim_santa' => 'animations', 'anim_santa_desktop' => 'animations', 'anim_santa_mobile' => 'animations',
        'anim_lights' => 'animations', 'anim_gift_box' => 'animations', 'anim_confetti' => 'animations',
        'anim_bell_sound' => 'animations', 'privacy_consent_enabled' => 'privacy',
        'privacy_require_consent_for_ads' => 'privacy', 'pwa_install_prompt' => 'pwa',
        'music_enabled' => 'animations',
        'widget_games' => 'engagement',
        'widget_scratch_card' => 'engagement',
        'widget_nice_naughty' => 'engagement',
        'widget_love_meter' => 'engagement',
        'widget_fortune_2027' => 'engagement',
        'widget_mini_gallery' => 'engagement',
    ];
    foreach ($boolFields as $k => $grp) {
        save_setting($k, !empty($_POST[$k]) ? '1' : '0', $grp);
    }

    foreach (['site_logo_file' => 'site_logo', 'site_favicon_file' => 'site_favicon'] as $input => $settingKey) {
        if (!empty($_FILES[$input]['name'])) {
            $up = validate_and_upload_image($_FILES[$input], 'templates');
            if ($up['ok']) {
                save_setting($settingKey, $up['file_path'], 'general');
            } else {
                admin_flash('error', $up['error']);
            }
        }
    }
    log_activity((int)$currentAdmin['id'], 'update_settings', 'Updated site & animation settings');
    admin_flash('success', 'Settings saved successfully.');
    admin_redirect('/admin/settings.php');
}
?>
<form method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <div class="panel">
    <h2>General &amp; Branding Settings</h2>
    <div class="form-grid">
      <div class="fg"><label>Website Name</label><input name="site_name" value="<?= e(get_setting('site_name')) ?>"></div>
      <div class="fg"><label>Website URL (e.g. https://yourdomain.com)</label><input name="site_url" value="<?= e(get_setting('site_url')) ?>"></div>
      <div class="fg"><label>Announcement Bar Text</label><input name="announcement_text" value="<?= e(get_setting('announcement_text')) ?>"></div>
      <div class="fg"><label>Contact Email</label><input type="email" name="contact_email" value="<?= e(get_setting('contact_email')) ?>"></div>
      <div class="fg"><label>Default Language</label>
        <select name="default_language">
          <option value="en" <?= get_setting('default_language') === 'en' ? 'selected' : '' ?>>English</option>
          <option value="hi" <?= get_setting('default_language') === 'hi' ? 'selected' : '' ?>>Hindi (हिंदी)</option>
        </select>
      </div>
      <div class="fg"><label>Timezone</label><input name="timezone" value="<?= e(get_setting('timezone', 'UTC')) ?>"></div>
      <div class="fg"><label>Upload Website Logo (PNG/JPG/WebP)</label><input type="file" name="site_logo_file" accept="image/*"></div>
      <div class="fg"><label>Upload Favicon</label><input type="file" name="site_favicon_file" accept="image/*"></div>
    </div>
    <div class="fg"><label>Website Description</label><textarea name="site_description" rows="2"><?= e(get_setting('site_description')) ?></textarea></div>
    <div class="form-grid">
      <div class="fg"><label>Footer Copyright Text</label><input name="footer_copyright" value="<?= e(get_setting('footer_copyright')) ?>"></div>
      <div class="fg"><label>Countdown Target Date (ISO)</label><input name="event_date" value="<?= e(get_setting('event_date', '2026-12-25T00:00:00')) ?>"></div>
    </div>
    <label><input type="checkbox" name="announcement_enabled" value="1" <?= get_setting('announcement_enabled') === '1' ? 'checked' : '' ?>> Show Announcement Bar</label> &nbsp;
    <label><input type="checkbox" name="countdown_enabled" value="1" <?= get_setting('countdown_enabled') === '1' ? 'checked' : '' ?>> Show Christmas Countdown</label> &nbsp;
    <label><input type="checkbox" name="pwa_install_prompt" value="1" <?= get_setting('pwa_install_prompt') === '1' ? 'checked' : '' ?>> Enable PWA Install Prompt</label>
  </div>

  <div class="panel">
    <h2>Theme Colors &amp; Social Links</h2>
    <div class="form-grid">
      <div class="fg"><label>Primary Color</label><input type="color" name="theme_primary" value="<?= e(get_setting('theme_primary', '#C62828')) ?>"></div>
      <div class="fg"><label>Secondary Color</label><input type="color" name="theme_secondary" value="<?= e(get_setting('theme_secondary', '#14532D')) ?>"></div>
      <div class="fg"><label>Accent Gold</label><input type="color" name="theme_accent" value="<?= e(get_setting('theme_accent', '#F5C542')) ?>"></div>
      <div class="fg"><label>Dark Midnight Blue</label><input type="color" name="theme_dark" value="<?= e(get_setting('theme_dark', '#071B33')) ?>"></div>
      <div class="fg"><label>Facebook URL</label><input name="social_facebook" value="<?= e(get_setting('social_facebook')) ?>"></div>
      <div class="fg"><label>Pinterest URL</label><input name="social_pinterest" value="<?= e(get_setting('social_pinterest')) ?>"></div>
      <div class="fg"><label>Instagram URL</label><input name="social_instagram" value="<?= e(get_setting('social_instagram')) ?>"></div>
      <div class="fg"><label>X (Twitter) URL</label><input name="social_twitter" value="<?= e(get_setting('social_twitter')) ?>"></div>
    </div>
  </div>

  <div class="panel">
    <h2>Christmas Animation Controls</h2>
    <div class="form-grid">
      <div class="fg">
        <label><input type="checkbox" name="anim_snowfall" value="1" <?= get_setting('anim_snowfall') === '1' ? 'checked' : '' ?>> Enable Snowfall</label>
        <label><input type="checkbox" name="anim_snowfall_desktop" value="1" <?= get_setting('anim_snowfall_desktop') === '1' ? 'checked' : '' ?>> Snowfall Desktop</label>
        <label><input type="checkbox" name="anim_snowfall_mobile" value="1" <?= get_setting('anim_snowfall_mobile') === '1' ? 'checked' : '' ?>> Snowfall Mobile</label>
      </div>
      <div class="fg">
        <label>Snowfall Intensity</label>
        <select name="anim_snowfall_intensity">
          <?php foreach (['low', 'medium', 'high'] as $lv): ?>
            <option value="<?= $lv ?>" <?= get_setting('anim_snowfall_intensity') === $lv ? 'selected' : '' ?>><?= ucfirst($lv) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="fg">
        <label><input type="checkbox" name="anim_santa" value="1" <?= get_setting('anim_santa') === '1' ? 'checked' : '' ?>> Enable Flying Santa</label>
        <label><input type="checkbox" name="anim_santa_desktop" value="1" <?= get_setting('anim_santa_desktop') === '1' ? 'checked' : '' ?>> Santa Desktop</label>
        <label><input type="checkbox" name="anim_santa_mobile" value="1" <?= get_setting('anim_santa_mobile') === '1' ? 'checked' : '' ?>> Santa Mobile</label>
      </div>
      <div class="fg">
        <label><input type="checkbox" name="anim_lights" value="1" <?= get_setting('anim_lights') === '1' ? 'checked' : '' ?>> Header Christmas Lights</label>
        <label><input type="checkbox" name="anim_gift_box" value="1" <?= get_setting('anim_gift_box') === '1' ? 'checked' : '' ?>> Interactive Gift Box Surprise</label>
        <label><input type="checkbox" name="anim_confetti" value="1" <?= get_setting('anim_confetti') === '1' ? 'checked' : '' ?>> Greeting Generation Confetti</label>
        <label><input type="checkbox" name="anim_bell_sound" value="1" <?= get_setting('anim_bell_sound') === '1' ? 'checked' : '' ?>> Optional Bell Sound Toggle (Off by default)</label>
      </div>
    </div>
  </div>

  <div class="panel">
    <h2>Privacy, Consent &amp; Data Retention</h2>
    <div class="form-grid">
      <div class="fg"><label>Greeting Auto-Expiry (Days)</label><input type="number" min="7" max="365" name="retention_greetings_days" value="<?= e(get_setting('retention_greetings_days', '90')) ?>"></div>
      <div class="fg"><label>Analytics Retention (Days)</label><input type="number" min="30" max="730" name="retention_analytics_days" value="<?= e(get_setting('retention_analytics_days', '180')) ?>"></div>
    </div>
    <label><input type="checkbox" name="privacy_consent_enabled" value="1" <?= get_setting('privacy_consent_enabled') === '1' ? 'checked' : '' ?>> Enable Cookie Consent Banner</label> &nbsp;
    <label><input type="checkbox" name="privacy_require_consent_for_ads" value="1" <?= get_setting('privacy_require_consent_for_ads') === '1' ? 'checked' : '' ?>> Require Advertising Consent Before Loading Adsterra Scripts</label>
  </div>

  
  <div class="panel">
    <h2>🎮 Engagement Widgets &amp; Retention Features</h2>
    <p style="font-size:13.5px;color:#475569;margin-top:0;">Enable or disable interactive widgets that keep visitors engaged longer on the wishing page.</p>
    <div class="form-grid">
      <label><input type="checkbox" name="music_enabled" value="1" <?= get_setting('music_enabled', '1') === '1' ? 'checked' : '' ?>> Jingle Bells Background Music (plays on gift tap)</label>
      <label><input type="checkbox" name="widget_games" value="1" <?= get_setting('widget_games', '1') === '1' ? 'checked' : '' ?>> Embedded Christmas Games Arcade (configure individual games in Games menu)</label>
      <label><input type="checkbox" name="widget_scratch_card" value="1" <?= get_setting('widget_scratch_card', '1') === '1' ? 'checked' : '' ?>> Scratch &amp; Win Christmas Blessing Card</label>
      <label><input type="checkbox" name="widget_nice_naughty" value="1" <?= get_setting('widget_nice_naughty', '1') === '1' ? 'checked' : '' ?>> Santa's Nice or Naughty List Checker</label>
      <label><input type="checkbox" name="widget_love_meter" value="1" <?= get_setting('widget_love_meter', '1') === '1' ? 'checked' : '' ?>> Christmas Love &amp; Friendship Meter</label>
      <label><input type="checkbox" name="widget_fortune_2027" value="1" <?= get_setting('widget_fortune_2027', '1') === '1' ? 'checked' : '' ?>> 2027 Christmas Lucky Prediction</label>
      <label><input type="checkbox" name="widget_mini_gallery" value="1" <?= get_setting('widget_mini_gallery', '1') === '1' ? 'checked' : '' ?>> Mini HD Christmas Cards Gallery</label>
    </div>
  </div>

  <button type="submit" class="btn btn-primary">Save All Settings</button>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
