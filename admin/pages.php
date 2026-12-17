<?php
declare(strict_types=1);
$adminTitle = 'Static Pages Management';
require __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $id = (int)($_POST['id'] ?? 0);
    $title = trim((string)($_POST['title'] ?? ''));
    $slug = sanitize_slug((string)($_POST['slug'] ?? $title));
    $content = (string)($_POST['content'] ?? '');
    $seoT = trim((string)($_POST['seo_title'] ?? ''));
    $seoD = trim((string)($_POST['seo_description'] ?? ''));
    $status = ($_POST['status'] ?? 'published') === 'draft' ? 'draft' : 'published';
    if ($id > 0) {
        db()->prepare('UPDATE pages SET title=?, slug=?, content=?, seo_title=?, seo_description=?, status=? WHERE id=?')
            ->execute([$title, $slug, $content, $seoT, $seoD, $status, $id]);
        admin_flash('success', 'Page updated.');
    } else {
        db()->prepare('INSERT INTO pages (title, slug, content, seo_title, seo_description, status) VALUES (?,?,?,?,?,?)')
            ->execute([$title, $slug, $content, $seoT, $seoD, $status]);
        admin_flash('success', 'Page created.');
    }
    admin_redirect('/admin/pages.php');
}

$edit = null;
if (!empty($_GET['edit'])) {
    $st = db()->prepare('SELECT * FROM pages WHERE id = ?');
    $st->execute([(int)$_GET['edit']]);
    $edit = $st->fetch() ?: null;
}
$pages = db()->query('SELECT * FROM pages ORDER BY id ASC')->fetchAll();
?>
<div class="panel">
  <h2><?= $edit ? 'Edit Page: ' . e($edit['title']) : 'Add Static Page' ?></h2>
  <form method="post">
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
    <div class="form-grid">
      <div class="fg"><label>Title</label><input name="title" required value="<?= e($edit['title'] ?? '') ?>"></div>
      <div class="fg"><label>Slug</label><input name="slug" required value="<?= e($edit['slug'] ?? '') ?>"></div>
      <div class="fg"><label>SEO Title</label><input name="seo_title" value="<?= e($edit['seo_title'] ?? '') ?>"></div>
      <div class="fg"><label>SEO Description</label><input name="seo_description" value="<?= e($edit['seo_description'] ?? '') ?>"></div>
    </div>
    <div class="fg"><label>HTML Content</label><textarea name="content" rows="7" required><?= e($edit['content'] ?? '') ?></textarea></div>
    <button type="submit" class="btn btn-primary">Save Page</button>
    <?php if ($edit): ?><a href="/admin/pages.php" class="btn btn-outline">Cancel</a><?php endif; ?>
  </form>
</div>

<div class="panel">
  <h3>Managed Pages</h3>
  <table><thead><tr><th>Title</th><th>URL</th><th>Status</th><th>Action</th></tr></thead><tbody>
    <?php foreach ($pages as $p): ?>
    <tr><td><strong><?= e($p['title']) ?></strong></td><td><a href="/<?= e($p['slug']) ?>" target="_blank">/<?= e($p['slug']) ?></a></td><td><span class="badge badge-green"><?= e($p['status']) ?></span></td><td><a href="?edit=<?= (int)$p['id'] ?>" class="btn btn-outline btn-sm">Edit</a></td></tr>
    <?php endforeach; ?>
  </tbody></table>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
