<?php
declare(strict_types=1);
$adminTitle = 'Adsterra & Google AdSense Management';
require __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $act = $_POST['action'] ?? 'save_slot';

    if ($act === 'save_global_ads') {
        save_setting('adsense_enabled', !empty($_POST['adsense_enabled']) ? '1' : '0', 'ads');
        save_setting('adsense_client_id', trim((string)($_POST['adsense_client_id'] ?? '')), 'ads');
        save_setting('adsense_head_code', trim((string)($_POST['adsense_head_code'] ?? '')), 'ads');
        save_setting('adsterra_head_code', trim((string)($_POST['adsterra_head_code'] ?? '')), 'ads');
        log_activity((int)$currentAdmin['id'], 'update_global_ads', 'Updated global AdSense / Adsterra head settings');
        admin_flash('success', 'Global AdSense & Adsterra head settings saved.');
        admin_redirect('/admin/advertisements.php');
    }

    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        $network = in_array($_POST['ad_network'] ?? 'adsterra', ['adsterra', 'adsense', 'custom'], true) ? $_POST['ad_network'] : 'adsterra';
        $stmt = db()->prepare('UPDATE ad_slots SET ad_network=?, ad_code=?, ad_label=?, page_visibility=?, show_desktop=?, show_mobile=?, is_active=? WHERE id=?');
        $stmt->execute([
            $network,
            (string)($_POST['ad_code'] ?? ''),
            trim((string)($_POST['ad_label'] ?? '')),
            trim((string)($_POST['page_visibility'] ?? 'all')),
            !empty($_POST['show_desktop']) ? 1 : 0,
            !empty($_POST['show_mobile']) ? 1 : 0,
            !empty($_POST['is_active']) ? 1 : 0,
            $id,
        ]);
        log_activity((int)$currentAdmin['id'], 'update_ad_slot', "Updated {$network} ad slot #{$id}");
        admin_flash('success', 'Ad placement slot updated.');
    }
    admin_redirect('/admin/advertisements.php');
}

$slots = db()->query('SELECT * FROM ad_slots ORDER BY id ASC')->fetchAll();
?>
<div class="panel">
  <h2>🌐 Global Google AdSense &amp; Adsterra Head Scripts</h2>
  <p style="color:#475569;font-size:14px;margin-top:0;">Configure your Google AdSense Publisher ID (for Auto Ads &amp; display units) and optional Adsterra global head script in one place.</p>
  <form method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="save_global_ads">
    <div class="form-grid">
      <div class="fg">
        <label>Google AdSense Publisher ID (e.g. ca-pub-1234567890123456)</label>
        <input name="adsense_client_id" value="<?= e(get_setting('adsense_client_id')) ?>" placeholder="ca-pub-XXXXXXXXXXXXXXXX">
      </div>
      <div class="fg" style="display:flex;align-items:flex-end;padding-bottom:8px;">
        <label><input type="checkbox" name="adsense_enabled" value="1" <?= get_setting('adsense_enabled') === '1' ? 'checked' : '' ?>> Enable Google AdSense Head Script</label>
      </div>
    </div>
    <div class="form-grid">
      <div class="fg">
        <label>Additional Google AdSense &lt;head&gt; Code (Optional)</label>
        <textarea name="adsense_head_code" rows="3" placeholder="<!-- Optional AdSense verification / meta tag -->"><?= e(get_setting('adsense_head_code')) ?></textarea>
      </div>
      <div class="fg">
        <label>Global Adsterra &lt;head&gt; Script (Optional)</label>
        <textarea name="adsterra_head_code" rows="3" placeholder="<!-- Optional Adsterra head script -->"><?= e(get_setting('adsterra_head_code')) ?></textarea>
      </div>
    </div>
    <button type="submit" class="btn btn-primary">Save Global Ad Settings</button>
  </form>
</div>

<h2 style="margin:24px 0 12px;">📍 Ad Placement Slots (Adsterra &amp; Google AdSense)</h2>
<?php foreach ($slots as $s): ?>
<div class="panel">
  <form method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="save_slot">
    <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;margin-bottom:12px;">
      <h3 style="margin:0;"><?= e($s['slot_name']) ?> <code>(<?= e($s['slot_key']) ?>)</code></h3>
      <span class="badge <?= $s['is_active'] ? 'badge-green' : 'badge-amber' ?>">
        <?= strtoupper(e($s['ad_network'] ?? 'adsterra')) ?> &bull; <?= $s['is_active'] ? 'Active' : 'Inactive' ?> &bull; <?= number_format((int)$s['impressions_count']) ?> renders
      </span>
    </div>
    <div class="form-grid">
      <div class="fg">
        <label>Ad Network</label>
        <select name="ad_network">
          <option value="adsterra" <?= ($s['ad_network'] ?? 'adsterra') === 'adsterra' ? 'selected' : '' ?>>Adsterra</option>
          <option value="adsense" <?= ($s['ad_network'] ?? '') === 'adsense' ? 'selected' : '' ?>>Google AdSense</option>
          <option value="custom" <?= ($s['ad_network'] ?? '') === 'custom' ? 'selected' : '' ?>>Custom HTML</option>
        </select>
      </div>
      <div class="fg"><label>Advertisement Label (optional)</label><input name="ad_label" value="<?= e((string)$s['ad_label']) ?>"></div>
    </div>
    <div class="fg">
      <label>Adsterra or Google AdSense Ad Unit Code</label>
      <textarea name="ad_code" rows="3" placeholder="<!-- Paste Adsterra Banner/Native/Social Bar OR Google AdSense <ins class='adsbygoogle'> unit code -->"><?= e((string)$s['ad_code']) ?></textarea>
    </div>
    <div class="fg"><label>Page Visibility (all, home, greeting-view)</label><input name="page_visibility" value="<?= e($s['page_visibility']) ?>"></div>
    <label><input type="checkbox" name="is_active" value="1" <?= $s['is_active'] ? 'checked' : '' ?>> Enable Slot</label> &nbsp;
    <label><input type="checkbox" name="show_desktop" value="1" <?= $s['show_desktop'] ? 'checked' : '' ?>> Desktop</label> &nbsp;
    <label><input type="checkbox" name="show_mobile" value="1" <?= $s['show_mobile'] ? 'checked' : '' ?>> Mobile</label> &nbsp;
    <button type="submit" class="btn btn-primary btn-sm" style="margin-left:10px;">Save Slot</button>
  </form>
</div>
<?php endforeach; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
