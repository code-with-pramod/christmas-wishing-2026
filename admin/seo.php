<?php
declare(strict_types=1);
$adminTitle = 'SEO & 301 Redirects';
require __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $act = $_POST['action'] ?? 'save_seo';
    if ($act === 'save_seo') {
        foreach (['seo_default_title', 'seo_default_description', 'seo_gsc_verification', 'seo_robots_default', 'seo_og_image'] as $k) {
            save_setting($k, trim((string)($_POST[$k] ?? '')), 'seo');
        }
        save_setting('seo_schema_enabled', !empty($_POST['seo_schema_enabled']) ? '1' : '0', 'seo');
        save_setting('seo_index_greetings', !empty($_POST['seo_index_greetings']) ? '1' : '0', 'seo');
        if (isset($_POST['robots_txt'])) {
            @file_put_contents(ROOT_PATH . '/robots.txt', trim((string)$_POST['robots_txt']) . "
");
        }
        admin_flash('success', 'SEO settings and robots.txt saved.');
    } elseif ($act === 'add_redirect') {
        register_slug_redirect((string)($_POST['old_path'] ?? ''), (string)($_POST['new_path'] ?? ''));
        admin_flash('success', '301 redirect added.');
    } elseif ($act === 'del_redirect' && !empty($_POST['id'])) {
        db()->prepare('DELETE FROM redirect_logs WHERE id = ?')->execute([(int)$_POST['id']]);
        admin_flash('success', 'Redirect deleted.');
    }
    admin_redirect('/admin/seo.php');
}

$robotsContent = is_file(ROOT_PATH . '/robots.txt') ? (string)file_get_contents(ROOT_PATH . '/robots.txt') : '';
$redirects = db()->query('SELECT * FROM redirect_logs ORDER BY id DESC')->fetchAll();
?>
<div class="panel">
  <h2>Global SEO, Schema &amp; Search Console</h2>
  <form method="post">
    <?= csrf_field() ?><input type="hidden" name="action" value="save_seo">
    <div class="fg"><label>Default Meta Title</label><input name="seo_default_title" value="<?= e(get_setting('seo_default_title')) ?>"></div>
    <div class="fg"><label>Default Meta Description</label><textarea name="seo_default_description" rows="2"><?= e(get_setting('seo_default_description')) ?></textarea></div>
    <div class="form-grid">
      <div class="fg"><label>Google Search Console Verification Meta Content</label><input name="seo_gsc_verification" value="<?= e(get_setting('seo_gsc_verification')) ?>" placeholder="e.g. abc123xyz..."></div>
      <div class="fg"><label>Default Robots Directive</label><input name="seo_robots_default" value="<?= e(get_setting('seo_robots_default', 'index, follow')) ?>"></div>
    </div>
    <div class="fg"><label>Default Open Graph Image Path</label><input name="seo_og_image" value="<?= e(get_setting('seo_og_image')) ?>"></div>
    <label><input type="checkbox" name="seo_schema_enabled" value="1" <?= get_setting('seo_schema_enabled', '1') === '1' ? 'checked' : '' ?>> Enable Schema.org JSON-LD (Organization, WebSite, WebPage, BreadcrumbList, Article, ImageObject)</label><br>
    <label><input type="checkbox" name="seo_index_greetings" value="1" <?= get_setting('seo_index_greetings', '0') === '1' ? 'checked' : '' ?>> Allow Search Engines to Index User Greeting URLs (Recommended: Off)</label>
    <div class="fg" style="margin-top:14px;"><label>robots.txt Editor</label><textarea name="robots_txt" rows="6"><?= e($robotsContent) ?></textarea></div>
    <p>Dynamic XML Sitemap: <a href="/sitemap.xml" target="_blank"><code><?= e(site_url('sitemap.xml')) ?></code></a></p>
    <button type="submit" class="btn btn-primary">Save SEO Settings</button>
  </form>
</div>

<div class="panel">
  <h3>301 Redirect Manager</h3>
  <form method="post" class="form-grid" style="margin-bottom:16px;">
    <?= csrf_field() ?><input type="hidden" name="action" value="add_redirect">
    <div class="fg"><label>Old Path (e.g. /old-slug)</label><input name="old_path" required></div>
    <div class="fg"><label>New Path (e.g. /new-slug/)</label><input name="new_path" required></div>
    <div><button type="submit" class="btn btn-green">Add 301 Redirect</button></div>
  </form>
  <table><thead><tr><th>Old Path</th><th>New Path</th><th>Hits</th><th>Action</th></tr></thead><tbody>
    <?php foreach ($redirects as $r): ?>
    <tr><td><?= e($r['old_path']) ?></td><td><?= e($r['new_path']) ?></td><td><?= (int)$r['hits_count'] ?></td>
      <td><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="del_redirect"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form></td>
    </tr>
    <?php endforeach; if (!$redirects): ?><tr><td colspan="4">No 301 redirects recorded yet.</td></tr><?php endif; ?>
  </tbody></table>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
