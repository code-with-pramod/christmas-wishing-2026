<?php
declare(strict_types=1);
$gamesRows = db()->query('SELECT * FROM games ORDER BY id ASC')->fetchAll();
$gamesMap = [];
foreach ($gamesRows as $g) {
    $gamesMap[$g['game_key']] = $g;
}
$breadcrumbs = [
    ['label' => 'Home', 'url' => site_url('/')],
    ['label' => 'Christmas Games', 'url' => site_url('christmas-games/')],
];
$seoMeta = [
    'title'       => 'Free Christmas Games 2026 – Catch Gifts, Quiz, Memory & Gift Surprise',
    'description' => 'Play lightweight, mobile-friendly Christmas 2026 games: Catch the Christmas Gifts, Open Your Gift, Christmas Trivia Quiz, and Memory Match.',
    'canonical'   => site_url('christmas-games/'),
    'breadcrumbs' => $breadcrumbs,
];
$extraScripts = ['/assets/js/games.js'];

require INCLUDES_PATH . '/header.php';
?>
<section class="page-banner">
  <div class="container">
    <?= render_breadcrumbs($breadcrumbs) ?>
    <h1>Christmas 2026 Interactive Games 🎮</h1>
    <p>Optional festive mini-games designed to run smoothly on every mobile phone and desktop browser.</p>
  </div>
</section>

<section class="section">
  <div class="container games-stack">
    <?php if (!empty($gamesMap['catch-gifts']['is_active'])): ?>
    <div class="game-panel" id="catch-gifts">
      <div class="game-header">
        <h2>🎁 Game 1: Catch the Christmas Gifts</h2>
        <div class="game-stats">
          <span>Score: <strong id="cgScore">0</strong></span>
          <span>Time: <strong id="cgTimer">45</strong>s</span>
          <span>Best: <strong id="cgBest">0</strong></span>
        </div>
      </div>
      <div class="cg-stage">
        <canvas id="catchGiftsCanvas" width="600" height="360"></canvas>
      </div>
      <div class="game-controls">
        <button type="button" class="btn btn-primary" id="cgStartBtn">Start / Restart Game</button>
        <span class="hint-text">Move mouse or drag finger left &amp; right to catch falling gifts!</span>
      </div>
    </div>
    <?php endif; ?>

    <?php if (!empty($gamesMap['open-gift']['is_active'])): ?>
    <div class="game-panel" id="open-gift">
      <h2>🎀 Game 2: Open Your Christmas Gift</h2>
      <p>Click or tap the festive gift box to reveal a random published Christmas 2026 wish!</p>
      <div class="open-gift-center">
        <button type="button" class="gift-box-btn" id="gameGiftBox" aria-label="Open gift box">
          <span class="gift-lid">🎀</span><span class="gift-body">🎁</span>
        </button>
        <div id="gameGiftOutput" class="gift-reveal-msg" hidden></div>
      </div>
    </div>
    <?php endif; ?>

    <?php if (!empty($gamesMap['christmas-quiz']['is_active'])): ?>
    <div class="game-panel" id="christmas-quiz">
      <h2>❓ Game 3: Christmas Trivia Quiz</h2>
      <div id="quizContainer">
        <p>Test your Christmas knowledge across festive multiple-choice questions and share your score!</p>
        <button type="button" class="btn btn-gold" id="startQuizBtn">Start Christmas Quiz</button>
      </div>
    </div>
    <?php endif; ?>

    <?php if (!empty($gamesMap['memory-match']['is_active'])): ?>
    <div class="game-panel" id="memory-match">
      <div class="game-header">
        <h2>🃏 Game 4: Christmas Memory Game</h2>
        <div class="game-stats">
          <span>Moves: <strong id="memMoves">0</strong></span>
          <span>Matches: <strong id="memMatches">0</strong>/8</span>
        </div>
      </div>
      <div id="memoryBoard" class="memory-grid"></div>
      <div class="game-controls">
        <button type="button" class="btn btn-primary" id="restartMemoryBtn">Restart Memory Game</button>
      </div>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php require INCLUDES_PATH . '/footer.php'; ?>
