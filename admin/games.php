<?php
declare(strict_types=1);
$adminTitle = 'Games & Quiz Management';
require __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $act = $_POST['action'] ?? '';
    if ($act === 'toggle_games') {
        $activeIds = array_map('intval', $_POST['game_active'] ?? []);
        foreach (db()->query('SELECT id FROM games')->fetchAll(PDO::FETCH_COLUMN) as $gid) {
            db()->prepare('UPDATE games SET is_active = ? WHERE id = ?')->execute([in_array((int)$gid, $activeIds, true) ? 1 : 0, (int)$gid]);
        }
        admin_flash('success', 'Game visibility updated.');
    } elseif ($act === 'add_quiz') {
        db()->prepare('INSERT INTO quiz_questions (question, option_a, option_b, option_c, option_d, correct_option, is_active) VALUES (?,?,?,?,?,?,1)')
            ->execute([trim((string)$_POST['question']), trim((string)$_POST['option_a']), trim((string)$_POST['option_b']), trim((string)$_POST['option_c']), trim((string)$_POST['option_d']), in_array($_POST['correct_option'], ['A','B','C','D'], true) ? $_POST['correct_option'] : 'A']);
        admin_flash('success', 'Quiz question added.');
    } elseif ($act === 'del_quiz' && !empty($_POST['id'])) {
        db()->prepare('DELETE FROM quiz_questions WHERE id = ?')->execute([(int)$_POST['id']]);
        admin_flash('success', 'Quiz question deleted.');
    }
    admin_redirect('/admin/games.php');
}

$games = db()->query('SELECT * FROM games ORDER BY id ASC')->fetchAll();
$questions = db()->query('SELECT * FROM quiz_questions ORDER BY id DESC')->fetchAll();
?>
<div class="panel">
  <h2>Enable / Disable Christmas Games</h2>
  <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="toggle_games">
    <?php foreach ($games as $g): ?>
      <div style="margin-bottom:10px;"><label><input type="checkbox" name="game_active[]" value="<?= (int)$g['id'] ?>" <?= $g['is_active'] ? 'checked' : '' ?>> <strong><?= e($g['title']) ?></strong> – <?= e($g['description']) ?></label></div>
    <?php endforeach; ?>
    <button type="submit" class="btn btn-primary">Save Game Settings</button>
  </form>
</div>

<div class="panel">
  <h2>Add Christmas Quiz Question</h2>
  <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="add_quiz">
    <div class="fg"><label>Question *</label><input name="question" required></div>
    <div class="form-grid">
      <div class="fg"><label>Option A *</label><input name="option_a" required></div>
      <div class="fg"><label>Option B *</label><input name="option_b" required></div>
      <div class="fg"><label>Option C *</label><input name="option_c" required></div>
      <div class="fg"><label>Option D *</label><input name="option_d" required></div>
      <div class="fg"><label>Correct Option</label><select name="correct_option"><option>A</option><option>B</option><option>C</option><option>D</option></select></div>
    </div>
    <button type="submit" class="btn btn-green">Add Question</button>
  </form>
</div>

<div class="panel">
  <h3>Quiz Questions (<?= count($questions) ?>)</h3>
  <table><thead><tr><th>Question</th><th>Correct</th><th>Action</th></tr></thead><tbody>
    <?php foreach ($questions as $q): ?>
    <tr><td><?= e($q['question']) ?></td><td><strong><?= e($q['correct_option']) ?></strong></td>
      <td><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="del_quiz"><input type="hidden" name="id" value="<?= (int)$q['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form></td>
    </tr>
    <?php endforeach; ?>
  </tbody></table>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
