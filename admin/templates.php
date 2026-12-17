<?php
declare(strict_types=1);
$adminTitle = 'Greeting Templates';
require __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $act = $_POST['action'] ?? '';
    if ($act === 'delete' && !empty($_POST['id'])) {
        db()->prepare('DELETE FROM greeting_templates WHERE id = ?')->execute([(int)$_POST['id']]);
        admin_flash('success', 'Template deleted.');
    } elseif ($act === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim((string)($_POST['name'] ?? ''));
        $slug = sanitize_slug((string)($_POST['slug'] ?? $name));
        $vals = [
            $name, $slug,
            (string)($_POST['bg_primary'] ?? '#C62828'),
            (string)($_POST['bg_secondary'] ?? '#071B33'),
            (string)($_POST['accent_color'] ?? '#F5C542'),
            (string)($_POST['text_color'] ?? '#FFFFFF'),
            (string)($_POST['font_family'] ?? 'Georgia, serif'),
            (string)($_POST['text_position'] ?? 'center'),
            (string)($_POST['default_sticker'] ?? 'tree'),
            (string)($_POST['default_animation'] ?? 'fadeIn'),
            !empty($_POST['is_active']) ? 1 : 0,
        ];
        if ($id > 0) {
            $vals[] = $id;
            db()->prepare('UPDATE greeting_templates SET name=?, slug=?, bg_primary=?, bg_secondary=?, accent_color=?, text_color=?, font_family=?, text_position=?, default_sticker=?, default_animation=?, is_active=? WHERE id=?')->execute($vals);
            admin_flash('success', 'Template updated.');
        } else {
            db()->prepare('INSERT INTO greeting_templates (name, slug, bg_primary, bg_secondary, accent_color, text_color, font_family, text_position, default_sticker, default_animation, is_active) VALUES (?,?,?,?,?,?,?,?,?,?,?)')->execute($vals);
            admin_flash('success', 'Template added.');
        }
    }
    admin_redirect('/admin/templates.php');
}

$templates = db()->query('SELECT * FROM greeting_templates ORDER BY id ASC')->fetchAll();
?>
<div class="panel">
  <h2>Add Greeting Template</h2>
  <form method="post">
    <?= csrf_field() ?><input type="hidden" name="action" value="save">
    <div class="form-grid">
      <div class="fg"><label>Template Name *</label><input name="name" required></div>
      <div class="fg"><label>Slug</label><input name="slug" placeholder="auto-from-name"></div>
      <div class="fg"><label>Primary Bg Color</label><input type="color" name="bg_primary" value="#C62828"></div>
      <div class="fg"><label>Secondary Bg Color</label><input type="color" name="bg_secondary" value="#071B33"></div>
      <div class="fg"><label>Accent Color</label><input type="color" name="accent_color" value="#F5C542"></div>
      <div class="fg"><label>Text Color</label><input type="color" name="text_color" value="#FFFFFF"></div>
      <div class="fg"><label>Font Family</label><input name="font_family" value="Georgia, serif"></div>
      <div class="fg"><label>Default Sticker</label><input name="default_sticker" value="tree"></div>
    </div>
    <label><input type="checkbox" name="is_active" value="1" checked> Active</label><br><br>
    <button class="btn btn-primary" type="submit">Save Template</button>
  </form>
</div>

<div class="panel">
  <h3>Existing Templates (<?= count($templates) ?>)</h3>
  <table><thead><tr><th>Name</th><th>Colors</th><th>Font</th><th>Status</th><th>Action</th></tr></thead><tbody>
    <?php foreach ($templates as $t): ?>
    <tr>
      <td><strong><?= e($t['name']) ?></strong><br><small><?= e($t['slug']) ?></small></td>
      <td><span style="display:inline-block;width:24px;height:24px;border-radius:6px;background:linear-gradient(135deg,<?= e($t['bg_primary']) ?>,<?= e($t['bg_secondary']) ?>);"></span></td>
      <td><?= e($t['font_family']) ?></td>
      <td><span class="badge <?= $t['is_active'] ? 'badge-green' : 'badge-red' ?>"><?= $t['is_active'] ? 'Active' : 'Disabled' ?></span></td>
      <td><form method="post" onsubmit="return confirm('Delete template?');"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$t['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form></td>
    </tr>
    <?php endforeach; ?>
  </tbody></table>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
