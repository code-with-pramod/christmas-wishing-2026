<?php
declare(strict_types=1);
$adminTitle = 'User-Generated Greetings';
require __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $act = $_POST['action'] ?? '';
    if ($act === 'delete' && !empty($_POST['id'])) {
        db()->prepare('DELETE FROM greetings WHERE id = ?')->execute([(int)$_POST['id']]);
        admin_flash('success', 'Greeting deleted.');
    } elseif ($act === 'purge_expired') {
        $n = db()->exec('DELETE FROM greetings WHERE expires_at IS NOT NULL AND expires_at < NOW()');
        admin_flash('success', "Removed {$n} expired greeting(s).");
    }
    admin_redirect('/admin/greetings.php');
}
$rows = db()->query('SELECT * FROM greetings ORDER BY id DESC LIMIT 100')->fetchAll();
?>
<div class="panel">
  <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:14px;">
    <h2 style="margin:0;">Generated Greetings (<?= count($rows) ?> recent)</h2>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="purge_expired"><button class="btn btn-outline btn-sm">🧹 Purge Expired Greetings</button></form>
  </div>
  <table><thead><tr><th>Token</th><th>From &rarr; To</th><th>Message</th><th>Views / Shares</th><th>Created / Expires</th><th>Action</th></tr></thead><tbody>
    <?php foreach ($rows as $g): ?>
    <tr>
      <td><a href="/greeting/<?= e($g['share_token']) ?>" target="_blank"><code><?= e($g['share_token']) ?></code></a></td>
      <td><?= e($g['sender_name']) ?> &rarr; <strong><?= e($g['receiver_name']) ?></strong><br><small><?= e($g['relationship']) ?></small></td>
      <td><?= e(mb_substr($g['custom_message'], 0, 90)) ?></td>
      <td><?= (int)$g['views_count'] ?> / <?= (int)$g['shares_count'] ?></td>
      <td><small><?= e($g['created_at']) ?><br>Exp: <?= e((string)$g['expires_at']) ?></small></td>
      <td><form method="post" onsubmit="return confirm('Delete this greeting?');"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$g['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form></td>
    </tr>
    <?php endforeach; if (!$rows): ?><tr><td colspan="6">No user greetings created yet.</td></tr><?php endif; ?>
  </tbody></table>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
