<?php
declare(strict_types=1);
$adminTitle = 'Categories Management';
require __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $table = ($_POST['cat_type'] ?? 'wish') === 'image' ? 'image_categories' : 'wish_categories';
    $action = $_POST['action'] ?? '';
    if ($action === 'delete' && !empty($_POST['id'])) {
        db()->prepare("DELETE FROM {$table} WHERE id = ?")->execute([(int)$_POST['id']]);
        admin_flash('success', 'Category deleted.');
    } elseif ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim((string)($_POST['name'] ?? ''));
        $slug = sanitize_slug((string)($_POST['slug'] ?? $name));
        $desc = trim((string)($_POST['description'] ?? ''));
        $sort = (int)($_POST['sort_order'] ?? 0);
        $status = ($_POST['status'] ?? 'published') === 'draft' ? 'draft' : 'published';
        if ($id > 0) {
            $oldSlug = (string)db()->query("SELECT slug FROM {$table} WHERE id = {$id}")->fetchColumn();
            db()->prepare("UPDATE {$table} SET name=?, slug=?, description=?, sort_order=?, status=? WHERE id=?")
                ->execute([$name, $slug, $desc, $sort, $status, $id]);
            if ($table === 'wish_categories' && $oldSlug && $oldSlug !== $slug) {
                register_slug_redirect($oldSlug, $slug);
            }
            admin_flash('success', 'Category updated (301 redirect registered if slug changed).');
        } else {
            db()->prepare("INSERT INTO {$table} (name, slug, description, sort_order, status) VALUES (?,?,?,?,?)")
                ->execute([$name, $slug, $desc, $sort, $status]);
            admin_flash('success', 'Category created.');
        }
    }
    admin_redirect('/admin/categories.php');
}

$wishCats = db()->query('SELECT * FROM wish_categories ORDER BY sort_order ASC, id ASC')->fetchAll();
$imgCats = db()->query('SELECT * FROM image_categories ORDER BY sort_order ASC, id ASC')->fetchAll();
?>
<div class="grid-2">
  <div class="panel">
    <h2>Add Wish Category</h2>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="cat_type" value="wish">
      <div class="fg"><label>Name</label><input name="name" required></div>
      <div class="fg"><label>SEO Slug</label><input name="slug" placeholder="auto-from-name"></div>
      <div class="fg"><label>Description</label><textarea name="description" rows="2"></textarea></div>
      <div class="fg"><label>Sort Order</label><input type="number" name="sort_order" value="0"></div>
      <button class="btn btn-primary" type="submit">Add Wish Category</button>
    </form>
  </div>
  <div class="panel">
    <h2>Add Image Category</h2>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="cat_type" value="image">
      <div class="fg"><label>Name</label><input name="name" required></div>
      <div class="fg"><label>Slug</label><input name="slug" placeholder="auto-from-name"></div>
      <div class="fg"><label>Description</label><textarea name="description" rows="2"></textarea></div>
      <div class="fg"><label>Sort Order</label><input type="number" name="sort_order" value="0"></div>
      <button class="btn btn-green" type="submit">Add Image Category</button>
    </form>
  </div>
</div>

<div class="grid-2">
  <div class="panel">
    <h3>Wish Categories (<?= count($wishCats) ?>)</h3>
    <table><thead><tr><th>Name</th><th>Slug</th><th>Action</th></tr></thead><tbody>
      <?php foreach ($wishCats as $c): ?>
      <tr>
        <td><?= e($c['name']) ?></td><td><code>/<?= e($c['slug']) ?>/</code></td>
        <td><form method="post" onsubmit="return confirm('Delete category and its wishes?');"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="cat_type" value="wish"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form></td>
      </tr>
      <?php endforeach; ?>
    </tbody></table>
  </div>
  <div class="panel">
    <h3>Image Categories (<?= count($imgCats) ?>)</h3>
    <table><thead><tr><th>Name</th><th>Slug</th><th>Action</th></tr></thead><tbody>
      <?php foreach ($imgCats as $c): ?>
      <tr>
        <td><?= e($c['name']) ?></td><td><code><?= e($c['slug']) ?></code></td>
        <td><form method="post" onsubmit="return confirm('Delete image category?');"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="cat_type" value="image"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form></td>
      </tr>
      <?php endforeach; ?>
    </tbody></table>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
