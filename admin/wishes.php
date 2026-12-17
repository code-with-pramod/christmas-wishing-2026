<?php
declare(strict_types=1);
$adminTitle = 'Wishes & Quotes Management';
require __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        admin_flash('error', 'Invalid CSRF token.');
        admin_redirect('/admin/wishes.php');
    }
    $action = $_POST['action'] ?? '';
    if ($action === 'delete' && !empty($_POST['id'])) {
        db()->prepare('DELETE FROM wishes WHERE id = ?')->execute([(int)$_POST['id']]);
        log_activity((int)$currentAdmin['id'], 'delete_wish', 'Deleted wish #' . (int)$_POST['id']);
        admin_flash('success', 'Wish deleted.');
        admin_redirect('/admin/wishes.php');
    }
    if ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $catId = (int)($_POST['category_id'] ?? 1);
        $type = in_array($_POST['content_type'] ?? 'wish', ['wish', 'quote', 'shayari', 'caption'], true) ? $_POST['content_type'] : 'wish';
        $lang = in_array($_POST['language'] ?? 'en', ['en', 'hi'], true) ? $_POST['language'] : 'en';
        $title = trim((string)($_POST['title'] ?? ''));
        $slug = sanitize_slug((string)($_POST['slug'] ?? $title)) ?: ('wish-' . time());
        $body = trim((string)($_POST['body'] ?? ''));
        $seoTitle = trim((string)($_POST['seo_title'] ?? ''));
        $seoDesc = trim((string)($_POST['seo_description'] ?? ''));
        $status = in_array($_POST['status'] ?? 'published', ['published', 'draft', 'scheduled'], true) ? $_POST['status'] : 'published';
        $schedAt = !empty($_POST['scheduled_at']) ? str_replace('T', ' ', (string)$_POST['scheduled_at']) . ':00' : null;
        $isDaily = !empty($_POST['is_daily_featured']) ? 1 : 0;
        $dailyDate = !empty($_POST['daily_date']) ? (string)$_POST['daily_date'] : null;

        if ($title === '' || $body === '') {
            admin_flash('error', 'Title and wish body are required.');
            admin_redirect('/admin/wishes.php');
        }
        if ($id > 0) {
            $stmt = db()->prepare('UPDATE wishes SET category_id=?, content_type=?, language=?, title=?, slug=?, body=?, seo_title=?, seo_description=?, status=?, scheduled_at=?, is_daily_featured=?, daily_date=? WHERE id=?');
            $stmt->execute([$catId, $type, $lang, $title, $slug, $body, $seoTitle, $seoDesc, $status, $schedAt, $isDaily, $dailyDate, $id]);
            log_activity((int)$currentAdmin['id'], 'update_wish', "Updated wish #{$id}: {$title}");
            admin_flash('success', 'Wish updated.');
        } else {
            $stmt = db()->prepare('INSERT INTO wishes (category_id, content_type, language, title, slug, body, seo_title, seo_description, status, scheduled_at, is_daily_featured, daily_date) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)');
            $stmt->execute([$catId, $type, $lang, $title, $slug, $body, $seoTitle, $seoDesc, $status, $schedAt, $isDaily, $dailyDate]);
            $id = (int)db()->lastInsertId();
            log_activity((int)$currentAdmin['id'], 'create_wish', "Created wish #{$id}: {$title}");
            admin_flash('success', 'Wish created.');
        }
        // Save tags
        if (isset($_POST['tags'])) {
            db()->prepare('DELETE FROM wish_tags WHERE wish_id = ?')->execute([$id]);
            foreach (array_filter(array_map('trim', explode(',', (string)$_POST['tags']))) as $tg) {
                db()->prepare('INSERT INTO wish_tags (wish_id, tag_name, tag_slug) VALUES (?, ?, ?)')->execute([$id, mb_substr($tg, 0, 80), sanitize_slug($tg) ?: 'tag']);
            }
        }
        admin_redirect('/admin/wishes.php');
    }
}

$editWish = null;
$editTags = '';
if (!empty($_GET['edit'])) {
    $st = db()->prepare('SELECT * FROM wishes WHERE id = ?');
    $st->execute([(int)$_GET['edit']]);
    $editWish = $st->fetch() ?: null;
    if ($editWish) {
        $tgSt = db()->prepare('SELECT tag_name FROM wish_tags WHERE wish_id = ?');
        $tgSt->execute([$editWish['id']]);
        $editTags = implode(', ', $tgSt->fetchAll(PDO::FETCH_COLUMN));
    }
}

$cats = db()->query('SELECT * FROM wish_categories ORDER BY sort_order ASC')->fetchAll();
$wishes = db()->query('SELECT w.*, c.name AS category_name FROM wishes w JOIN wish_categories c ON c.id = w.category_id ORDER BY w.id DESC LIMIT 100')->fetchAll();
?>
<div class="panel">
  <h2><?= $editWish ? 'Edit Wish / Quote #' . (int)$editWish['id'] : 'Add New Wish / Quote / Hindi Shayari' ?></h2>
  <form method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= (int)($editWish['id'] ?? 0) ?>">
    <div class="form-grid">
      <div class="fg"><label>Title *</label><input name="title" required value="<?= e($editWish['title'] ?? '') ?>"></div>
      <div class="fg"><label>URL Slug (auto if blank)</label><input name="slug" value="<?= e($editWish['slug'] ?? '') ?>"></div>
      <div class="fg"><label>Category</label>
        <select name="category_id">
          <?php foreach ($cats as $c): ?>
            <option value="<?= (int)$c['id'] ?>" <?= ((int)($editWish['category_id'] ?? 0) === (int)$c['id']) ? 'selected' : '' ?>><?= e($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="fg"><label>Content Type</label>
        <select name="content_type">
          <?php foreach (['wish', 'quote', 'shayari', 'caption'] as $ct): ?>
            <option value="<?= $ct ?>" <?= ($editWish['content_type'] ?? 'wish') === $ct ? 'selected' : '' ?>><?= ucfirst($ct) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="fg"><label>Language</label>
        <select name="language">
          <option value="en" <?= ($editWish['language'] ?? 'en') === 'en' ? 'selected' : '' ?>>English</option>
          <option value="hi" <?= ($editWish['language'] ?? 'en') === 'hi' ? 'selected' : '' ?>>Hindi</option>
        </select>
      </div>
      <div class="fg"><label>Status</label>
        <select name="status">
          <?php foreach (['published', 'draft', 'scheduled'] as $st): ?>
            <option value="<?= $st ?>" <?= ($editWish['status'] ?? 'published') === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="fg"><label>Schedule Publish At (optional)</label><input type="datetime-local" name="scheduled_at" value="<?= !empty($editWish['scheduled_at']) ? e(substr(str_replace(' ', 'T', $editWish['scheduled_at']), 0, 16)) : '' ?>"></div>
      <div class="fg"><label>Tags (comma separated)</label><input name="tags" value="<?= e($editTags) ?>"></div>
      <div class="fg"><label>SEO Title</label><input name="seo_title" value="<?= e($editWish['seo_title'] ?? '') ?>"></div>
      <div class="fg"><label>SEO Description</label><input name="seo_description" value="<?= e($editWish['seo_description'] ?? '') ?>"></div>
    </div>
    <div class="fg"><label>Wish / Quote Body *</label><textarea name="body" rows="3" required><?= e($editWish['body'] ?? '') ?></textarea></div>
    <div class="form-grid">
      <div class="fg"><label><input type="checkbox" name="is_daily_featured" value="1" <?= !empty($editWish['is_daily_featured']) ? 'checked' : '' ?>> Feature as Greeting of the Day</label></div>
      <div class="fg"><label>Daily Feature Date (optional)</label><input type="date" name="daily_date" value="<?= e($editWish['daily_date'] ?? '') ?>"></div>
    </div>
    <button type="submit" class="btn btn-primary"><?= $editWish ? 'Update Wish' : 'Publish Wish' ?></button>
    <?php if ($editWish): ?><a href="/admin/wishes.php" class="btn btn-outline">Cancel</a><?php endif; ?>
  </form>
</div>

<div class="panel">
  <h3>Recent Wishes &amp; Quotes (<?= count($wishes) ?> shown)</h3>
  <table>
    <thead><tr><th>ID</th><th>Title &amp; Body</th><th>Category</th><th>Type</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($wishes as $w): ?>
      <tr>
        <td>#<?= (int)$w['id'] ?></td>
        <td><strong><?= e($w['title']) ?></strong><br><small><?= e(mb_substr($w['body'], 0, 100)) ?>...</small></td>
        <td><?= e($w['category_name']) ?></td>
        <td><span class="badge"><?= e($w['content_type']) ?></span></td>
        <td><span class="badge <?= $w['status'] === 'published' ? 'badge-green' : 'badge-amber' ?>"><?= e($w['status']) ?></span></td>
        <td style="white-space:nowrap;">
          <a href="?edit=<?= (int)$w['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
          <form method="post" style="display:inline;" onsubmit="return confirm('Delete this wish?');">
            <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$w['id'] ?>">
            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
