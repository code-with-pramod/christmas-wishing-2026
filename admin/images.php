<?php
declare(strict_types=1);
$adminTitle = 'Image Gallery Management';
require __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $action = $_POST['action'] ?? '';
    if ($action === 'delete' && !empty($_POST['id'])) {
        db()->prepare('DELETE FROM images WHERE id = ?')->execute([(int)$_POST['id']]);
        admin_flash('success', 'Image deleted.');
        admin_redirect('/admin/images.php');
    }
    if ($action === 'upload') {
        $up = validate_and_upload_image($_FILES['image_file'] ?? [], 'gallery');
        if (!$up['ok']) {
            admin_flash('error', $up['error']);
            admin_redirect('/admin/images.php');
        }
        $title = trim((string)($_POST['title'] ?? 'Christmas 2026 Image'));
        $slug = sanitize_slug($title) . '-' . random_int(100, 999);
        $stmt = db()->prepare('INSERT INTO images (category_id, title, slug, description, alt_text, file_path, webp_path, width, height, tags, is_featured, sort_order) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)');
        $stmt->execute([
            (int)($_POST['category_id'] ?? 1),
            $title,
            $slug,
            trim((string)($_POST['description'] ?? '')),
            trim((string)($_POST['alt_text'] ?? $title)),
            $up['file_path'],
            $up['webp_path'],
            $up['width'],
            $up['height'],
            trim((string)($_POST['tags'] ?? '')),
            !empty($_POST['is_featured']) ? 1 : 0,
            (int)($_POST['sort_order'] ?? 0),
        ]);
        log_activity((int)$currentAdmin['id'], 'upload_image', "Uploaded image: {$title}");
        admin_flash('success', 'Image uploaded and optimized.');
        admin_redirect('/admin/images.php');
    }
}

$imgCats = db()->query('SELECT * FROM image_categories ORDER BY sort_order ASC')->fetchAll();
$images = db()->query('SELECT i.*, c.name AS cat_name FROM images i JOIN image_categories c ON c.id = i.category_id ORDER BY i.sort_order ASC, i.id DESC')->fetchAll();
?>
<div class="panel">
  <h2>Upload Christmas Image (Max 5MB, JPG/PNG/WebP/GIF)</h2>
  <form method="post" enctype="multipart/form-data">
    <?= csrf_field() ?><input type="hidden" name="action" value="upload">
    <div class="form-grid">
      <div class="fg"><label>Image File *</label><input type="file" name="image_file" accept="image/*" required></div>
      <div class="fg"><label>Category</label>
        <select name="category_id">
          <?php foreach ($imgCats as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e($c['name']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="fg"><label>Title *</label><input name="title" required></div>
      <div class="fg"><label>Alt Text (SEO) *</label><input name="alt_text" required></div>
      <div class="fg"><label>Tags</label><input name="tags" placeholder="christmas 2026, santa, hd"></div>
      <div class="fg"><label>Sort Order</label><input type="number" name="sort_order" value="0"></div>
    </div>
    <div class="fg"><label>Description</label><textarea name="description" rows="2"></textarea></div>
    <label><input type="checkbox" name="is_featured" value="1"> Mark as Featured Image</label><br><br>
    <button type="submit" class="btn btn-primary">Upload Image</button>
  </form>
</div>

<div class="panel">
  <h3>Gallery Images (<?= count($images) ?>)</h3>
  <table><thead><tr><th>Preview</th><th>Title &amp; Alt</th><th>Category</th><th>Stats</th><th>Action</th></tr></thead><tbody>
    <?php foreach ($images as $im): ?>
    <tr>
      <td><img src="/<?= e(ltrim($im['file_path'], '/')) ?>" width="64" style="border-radius:6px;"></td>
      <td><strong><?= e($im['title']) ?></strong><br><small>Alt: <?= e($im['alt_text']) ?></small></td>
      <td><?= e($im['cat_name']) ?></td>
      <td><?= (int)$im['views_count'] ?> views / <?= (int)$im['downloads_count'] ?> DLs</td>
      <td><form method="post" onsubmit="return confirm('Delete this image?');"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$im['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form></td>
    </tr>
    <?php endforeach; ?>
  </tbody></table>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
