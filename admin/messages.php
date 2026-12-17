<?php
declare(strict_types=1);
$adminTitle = 'Contact Messages & Privacy Requests';
require __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf() && !empty($_POST['id'])) {
    if (($_POST['action'] ?? '') === 'resolve') {
        db()->prepare("UPDATE contact_messages SET status='resolved' WHERE id=?")->execute([(int)$_POST['id']]);
        admin_flash('success', 'Message marked as resolved.');
    } elseif (($_POST['action'] ?? '') === 'delete') {
        db()->prepare('DELETE FROM contact_messages WHERE id=?')->execute([(int)$_POST['id']]);
        admin_flash('success', 'Message deleted.');
    }
    admin_redirect('/admin/messages.php');
}
$msgs = db()->query('SELECT * FROM contact_messages ORDER BY id DESC LIMIT 100')->fetchAll();
?>
<div class="panel">
  <h2>Inbox &amp; Data Deletion Requests</h2>
  <table><thead><tr><th>Date</th><th>From</th><th>Type</th><th>Subject &amp; Message</th><th>Status</th><th>Action</th></tr></thead><tbody>
    <?php foreach ($msgs as $m): ?>
    <tr>
      <td><small><?= e($m['created_at']) ?></small></td>
      <td><?= e($m['name']) ?><br><small><?= e($m['email']) ?></small></td>
      <td><span class="badge <?= $m['request_type'] === 'data_deletion' ? 'badge-red' : 'badge-amber' ?>"><?= e($m['request_type']) ?></span></td>
      <td><strong><?= e($m['subject']) ?></strong><br><?= nl2br(e($m['message'])) ?></td>
      <td><?= e($m['status']) ?></td>
      <td style="white-space:nowrap;">
        <form method="post" style="display:inline;"><?= csrf_field() ?><input type="hidden" name="action" value="resolve"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>"><button class="btn btn-green btn-sm">Resolve</button></form>
        <form method="post" style="display:inline;"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form>
      </td>
    </tr>
    <?php endforeach; if (!$msgs): ?><tr><td colspan="6">No messages received yet.</td></tr><?php endif; ?>
  </tbody></table>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
