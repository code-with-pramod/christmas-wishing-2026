<?php
declare(strict_types=1);
$incomingName = trim(strip_tags((string)($_GET['n'] ?? '')));
$incomingName = mb_substr($incomingName, 0, 50);
$lang = current_lang();

$seoMeta = [
    'title'       => ($incomingName !== '' ? "{$incomingName} Sent You a Special Christmas 2026 Surprise! 🎁" : get_setting('seo_default_title', 'Merry Christmas 2026 – Special Animated Surprise Wishing Script')),
    'description' => ($incomingName !== '' ? "Tap the Christmas Gift Box to open your special Merry Christmas 2026 wish from {$incomingName}!" : get_setting('seo_default_description')),
    'canonical'   => site_url('/'),
];
$extraScripts = ['/assets/js/games.js'];

$wishesEn = db()->query("SELECT id, title, body FROM wishes WHERE status='published' AND language='en' ORDER BY RAND() LIMIT 15")->fetchAll();
$wishesHi = db()->query("SELECT id, title, body FROM wishes WHERE status='published' AND language='hi' ORDER BY RAND() LIMIT 10")->fetchAll();
$templates = db()->query('SELECT * FROM greeting_templates WHERE is_active = 1 ORDER BY id ASC')->fetchAll();
$miniGallery = db()->query("SELECT id, title, slug, file_path, alt_text FROM images WHERE status='published' ORDER BY is_featured DESC, sort_order ASC LIMIT 4")->fetchAll();

$gamesRows = db()->query('SELECT * FROM games ORDER BY id ASC')->fetchAll();
$gamesMap = [];
foreach ($gamesRows as $g) {
    $gamesMap[$g['game_key']] = $g;
}
$hasAnyActiveGame = false;
foreach (['catch-gifts', 'spin-wheel', 'tap-santa', 'memory-match', 'christmas-quiz'] as $gk) {
    if (!empty($gamesMap[$gk]['is_active'])) {
        $hasAnyActiveGame = true;
        break;
    }
}

$showGames       = get_setting('widget_games', '1') === '1' && $hasAnyActiveGame;
$showScratch     = get_setting('widget_scratch_card', '1') === '1';
$showNiceNaughty = get_setting('widget_nice_naughty', '1') === '1';
$showLoveMeter   = get_setting('widget_love_meter', '1') === '1';
$showFortune     = get_setting('widget_fortune_2027', '1') === '1';
$showMiniGallery = get_setting('widget_mini_gallery', '1') === '1' && !empty($miniGallery);

require INCLUDES_PATH . '/header.php';
?>

<!-- STAGE 1: FULL-SCREEN OPENING SURPRISE GIFT BOX + NAME ENTRY -->
<section id="surpriseOverlay" class="surprise-overlay" aria-label="Christmas Surprise Box">
  <div class="surprise-card">
    <?= render_ad_slot('above_surprise_ad', 'home') ?>

    <div class="surprise-stars" aria-hidden="true">✨ ⭐ 🎄 ⭐ ✨</div>

    <?php if ($incomingName !== ''): ?>
      <p class="surprise-from-tag"><?= e(t('Special Christmas Gift For You!', 'आपके लिए एक खास क्रिसमस सरप्राइज़!')) ?></p>
      <h1 class="surprise-heading">
        <span class="glow-name"><?= e($incomingName) ?></span><br>
        <?= e(t('Has Sent You a Secret Christmas 2026 Surprise!', 'ने आपके लिए एक प्यारा क्रिसमस 2026 सरप्राइज़ भेजा है!')) ?>
      </h1>
    <?php else: ?>
      <p class="surprise-from-tag">🎄 Merry Christmas 2026 🎄</p>
      <h1 class="surprise-heading">
        <?= e(t('Enter Your Name to Open Your Christmas Surprise!', 'अपना नाम लिखें और क्रिसमस सरप्राइज़ खोलें!')) ?>
      </h1>
      <div class="opening-name-box">
        <input type="text" id="openingNameInput" maxlength="50"
               placeholder="<?= e(t('👉 Enter Your Name Here...', '👉 यहाँ अपना नाम लिखें...')) ?>"
               aria-label="Enter your name" autocomplete="off">
      </div>
    <?php endif; ?>

    <div class="gift-box-stage">
      <div class="gift-pulse-ring" aria-hidden="true"></div>
      <button type="button" id="openSurpriseBtn" class="mega-gift-btn" data-incoming-name="<?= e($incomingName) ?>" aria-label="Touch Gift Box to Open Christmas Surprise">
        <span class="gift-ribbon-top">🎀</span>
        <span class="gift-emoji">🎁</span>
        <span class="gift-tap-label"><?= e(t('👇 Touch to Open 👇', '👇 खोलने के लिए टच करें 👇')) ?></span>
      </button>
    </div>

    <p class="surprise-sound-hint">🔊 <?= e(t('Tap the gift box for Jingle Bells music & animation!', 'जिंगल बेल्स म्यूजिक और एनीमेशन के लिए गिफ्ट बॉक्स पर टच करें!')) ?></p>
  </div>
</section>

<!-- STAGE 2: ANIMATED CHRISTMAS 2026 CELEBRATION + GAMES + ENGAGEMENT WIDGETS -->
<div id="wishRevealStage" class="wish-reveal-stage" hidden>
  <div class="viral-container">

    <!-- Top Adsterra / AdSense Banner -->
    <?= render_ad_slot('top_banner_ad', 'home') ?>
    <?= render_ad_slot('header_ad', 'home') ?>

    <!-- Animated Personalized Wishing Card -->
    <section class="viral-hero-card">
      <div class="festive-garland" aria-hidden="true">🔔 🎄 ⭐ 🎅 ⭐ 🎄 🔔</div>

      <h1 class="viral-sender-banner">
        <span id="displaySenderName" class="rainbow-name"><?= e($incomingName !== '' ? $incomingName : 'Your Friend') ?></span>
      </h1>
      <p class="wishing-subline"><?= e(t('is wishing you in advance', 'की तरफ से आपको और आपके परिवार को')) ?></p>

      <div class="merry-title-animated">
        <span class="m-word">Merry</span>
        <span class="m-word gold">Christmas</span>
        <span class="m-year">2026</span>
      </div>

      <?php if (get_setting('countdown_enabled', '1') === '1'): ?>
      <div class="countdown-box" id="christmasCountdown" aria-label="Countdown to Christmas 2026">
        <div class="cd-item"><span id="cdDays">00</span><small><?= e(t('Days', 'दिन')) ?></small></div>
        <div class="cd-item"><span id="cdHours">00</span><small><?= e(t('Hours', 'घंटे')) ?></small></div>
        <div class="cd-item"><span id="cdMins">00</span><small><?= e(t('Min', 'मिनट')) ?></small></div>
        <div class="cd-item"><span id="cdSecs">00</span><small><?= e(t('Sec', 'सेकंड')) ?></small></div>
      </div>
      <?php endif; ?>

      <div class="viral-tree-wrap">
        <svg viewBox="0 0 280 310" class="viral-tree-svg" aria-hidden="true">
          <polygon class="tree-star" points="140,12 147,34 170,34 152,48 159,70 140,56 121,70 128,48 110,34 133,34" fill="#F5C542"/>
          <polygon points="140,48 82,130 198,130" fill="#14532D"/>
          <polygon points="140,100 62,196 218,196" fill="#166534"/>
          <polygon points="140,152 40,262 240,262" fill="#14532D"/>
          <rect x="124" y="262" width="32" height="36" rx="4" fill="#78350F"/>
          <circle class="ornament o1" cx="122" cy="112" r="7" fill="#F5C542"/>
          <circle class="ornament o2" cx="162" cy="118" r="7" fill="#EF4444"/>
          <circle class="ornament o3" cx="102" cy="174" r="8" fill="#FFFFFF"/>
          <circle class="ornament o4" cx="144" cy="166" r="8" fill="#F5C542"/>
          <circle class="ornament o5" cx="184" cy="180" r="8" fill="#EF4444"/>
          <circle class="ornament o6" cx="84" cy="238" r="9" fill="#F5C542"/>
          <circle class="ornament o7" cx="140" cy="232" r="9" fill="#EF4444"/>
          <circle class="ornament o8" cx="196" cy="240" r="9" fill="#FFFFFF"/>
          <rect x="58" y="268" width="44" height="32" rx="5" fill="#C62828"/>
          <rect x="76" y="268" width="8" height="32" fill="#F5C542"/>
          <rect x="178" y="272" width="42" height="28" rx="5" fill="#2563EB"/>
          <rect x="195" y="272" width="8" height="28" fill="#F5C542"/>
        </svg>
        <div class="santa-cheer-pill">🎅 Ho Ho Ho! Merry Christmas! 🎄</div>
      </div>

      <!-- Animated Wish / Shayari Card -->
      <div class="viral-wish-box"
           id="viralWishBox"
           data-wishes-en='<?= e(json_encode($wishesEn, JSON_UNESCAPED_UNICODE)) ?>'
           data-wishes-hi='<?= e(json_encode($wishesHi, JSON_UNESCAPED_UNICODE)) ?>'
           data-lang="<?= e($lang) ?>">
        <p id="viralWishText" class="viral-wish-text">
          <?= e($lang === 'hi' && !empty($wishesHi) ? $wishesHi[0]['body'] : (!empty($wishesEn) ? $wishesEn[0]['body'] : 'May your Christmas 2026 be filled with love, joy, peace, and endless blessings!')) ?>
        </p>
        <div class="wish-box-btns">
          <button type="button" class="btn btn-gold btn-sm" id="nextWishBtn">✨ <?= e(t('Next Wish', 'अगली विश')) ?></button>
          <button type="button" class="btn btn-outline-light btn-sm" id="copyActiveWishBtn">📋 <?= e(t('Copy', 'कॉपी')) ?></button>
          <button type="button" class="btn btn-outline-light btn-sm" id="burstConfettiBtn">🎉 <?= e(t('Celebrate', 'जश्न')) ?></button>
        </div>
      </div>

      <!-- Prominent Always-Visible Inline Share Buttons (100% visible on Mobile & Desktop) -->
      <div class="inline-share-cta">
        <button type="button" class="btn-wa-hero js-wa-share">
          📲 <?= e(t('Share on WhatsApp', 'व्हाट्सएप पर शेयर करें')) ?>
        </button>
        <div class="inline-share-sub">
          <button type="button" class="btn-sub-share js-fb-share">Facebook</button>
          <button type="button" class="btn-sub-share js-copy-link">🔗 <?= e(t('Copy Link', 'लिंक कॉपी')) ?></button>
          <button type="button" class="btn-sub-share js-native-share">📤 <?= e(t('More', 'अन्य')) ?></button>
        </div>
      </div>
    </section>

    <!-- Adsterra / AdSense Slot After Wish -->
    <?= render_ad_slot('after_wish_ad', 'home') ?>
    <?= render_ad_slot('adsense_in_article_ad', 'home') ?>

    <!-- ENGAGEMENT WIDGET 1: SCRATCH & WIN CHRISTMAS BLESSING CARD -->
    <?php if ($showScratch): ?>
    <section class="viral-module-card" id="scratchCardSection">
      <h2>🪙 <?= e(t('Scratch & Reveal Your Christmas 2026 Gift!', 'स्क्रैच करें और अपना क्रिसमस 2026 गिफ्ट देखें!')) ?></h2>
      <p class="mod-sub"><?= e(t('Rub your finger or mouse across the golden foil below:', 'नीचे दिए गए गोल्डन कार्ड को उंगली से स्क्रैच करें:')) ?></p>
      <div class="scratch-wrap">
        <div class="scratch-under" id="scratchPrizeText">🎁 You unlocked Endless Joy, Good Health &amp; Big Success in 2027! ✨</div>
        <canvas id="scratchCanvas" width="320" height="150" aria-label="Scratch off Christmas card"></canvas>
      </div>
      <button type="button" class="btn btn-outline-light btn-sm" id="resetScratchBtn" style="margin-top:10px;">🔄 <?= e(t('New Scratch Card', 'नया कार्ड')) ?></button>
    </section>
    <?php endif; ?>

    <!-- Adsterra / AdSense Slot Above Games -->
    <?= render_ad_slot('above_games_ad', 'home') ?>

    <!-- EMBEDDED POPULAR CHRISTMAS GAMES ARCADE (5 Games, Tabbed, Mobile-First) -->
    <?php if ($showGames): ?>
    <section class="viral-module-card games-arcade" id="christmasGamesArcade">
      <h2>🎮 <?= e(t('Play Popular Christmas Games', 'लोकप्रिय क्रिसमस गेम्स खेलें')) ?></h2>
      <p class="mod-sub"><?= e(t('Pick a festive game below and challenge your friends!', 'नीचे कोई भी गेम चुनें और अपने दोस्तों को चैलेंज करें!')) ?></p>

      <div class="game-tabs" role="tablist">
        <?php if (!empty($gamesMap['catch-gifts']['is_active'])): ?>
          <button type="button" class="game-tab active" data-target="tabCatchGifts">🎁 Catch Gifts</button>
        <?php endif; ?>
        <?php if (!empty($gamesMap['spin-wheel']['is_active'])): ?>
          <button type="button" class="game-tab" data-target="tabSpinWheel">🎡 Lucky Spin</button>
        <?php endif; ?>
        <?php if (!empty($gamesMap['tap-santa']['is_active'])): ?>
          <button type="button" class="game-tab" data-target="tabTapSanta">🎅 Tap Santa</button>
        <?php endif; ?>
        <?php if (!empty($gamesMap['memory-match']['is_active'])): ?>
          <button type="button" class="game-tab" data-target="tabMemory">🃏 Memory</button>
        <?php endif; ?>
        <?php if (!empty($gamesMap['christmas-quiz']['is_active'])): ?>
          <button type="button" class="game-tab" data-target="tabQuiz">❓ Trivia Quiz</button>
        <?php endif; ?>
      </div>

      <!-- Game 1: Catch the Falling Gifts -->
      <?php if (!empty($gamesMap['catch-gifts']['is_active'])): ?>
      <div class="game-pane active" id="tabCatchGifts">
        <div class="arcade-hud">
          <span>Score: <strong id="cgScore">0</strong></span>
          <span>Time: <strong id="cgTimer">45</strong>s</span>
          <span>Best: <strong id="cgBest">0</strong></span>
        </div>
        <div class="cg-stage">
          <canvas id="catchGiftsCanvas" width="480" height="320"></canvas>
        </div>
        <div class="arcade-actions">
          <button type="button" class="btn btn-gold btn-sm" id="cgStartBtn">▶️ Start / Restart</button>
          <small class="hud-hint">Slide finger or mouse left/right to catch 🎁 🎄 ⭐</small>
        </div>
      </div>
      <?php endif; ?>

      <!-- Game 2: Santa's Lucky Spin Wheel -->
      <?php if (!empty($gamesMap['spin-wheel']['is_active'])): ?>
      <div class="game-pane" id="tabSpinWheel">
        <div class="wheel-wrap">
          <div class="wheel-pointer" aria-hidden="true">▼</div>
          <canvas id="spinWheelCanvas" width="300" height="300"></canvas>
        </div>
        <div class="arcade-actions">
          <button type="button" class="btn btn-gold" id="spinWheelBtn">🎡 Spin Santa's Wheel!</button>
        </div>
        <div id="spinWheelResult" class="fun-result-box" hidden></div>
      </div>
      <?php endif; ?>

      <!-- Game 3: Tap Santa 30-Second Reflex Challenge -->
      <?php if (!empty($gamesMap['tap-santa']['is_active'])): ?>
      <div class="game-pane" id="tabTapSanta">
        <div class="arcade-hud">
          <span>Score: <strong id="tsScore">0</strong></span>
          <span>Time: <strong id="tsTimer">30</strong>s</span>
          <span>Best: <strong id="tsBest">0</strong></span>
        </div>
        <div id="tapSantaGrid" class="tap-santa-grid">
          <?php for ($i = 0; $i < 9; $i++): ?>
            <button type="button" class="tap-hole" data-idx="<?= $i ?>" aria-label="Snow hole"></button>
          <?php endfor; ?>
        </div>
        <div class="arcade-actions">
          <button type="button" class="btn btn-gold btn-sm" id="tsStartBtn">▶️ Start Tap Challenge</button>
          <small class="hud-hint">Tap 🎅 (+10) &amp; 🎁 (+15) fast! Avoid 🪨 (-10)</small>
        </div>
      </div>
      <?php endif; ?>

      <!-- Game 4: Christmas Memory Card Match -->
      <?php if (!empty($gamesMap['memory-match']['is_active'])): ?>
      <div class="game-pane" id="tabMemory">
        <div class="arcade-hud">
          <span>Moves: <strong id="memMoves">0</strong></span>
          <span>Matches: <strong id="memMatches">0</strong>/8</span>
        </div>
        <div id="memoryBoard" class="memory-grid"></div>
        <div class="arcade-actions">
          <button type="button" class="btn btn-gold btn-sm" id="restartMemoryBtn">🔄 Restart Memory</button>
        </div>
      </div>
      <?php endif; ?>

      <!-- Game 5: Christmas Trivia Quiz -->
      <?php if (!empty($gamesMap['christmas-quiz']['is_active'])): ?>
      <div class="game-pane" id="tabQuiz">
        <div id="quizContainer">
          <p class="mod-sub">Answer 10 festive Christmas trivia questions and share your score on WhatsApp!</p>
          <button type="button" class="btn btn-gold" id="startQuizBtn">❓ Start Christmas Quiz</button>
        </div>
      </div>
      <?php endif; ?>
    </section>
    <?php endif; ?>

    <!-- Adsterra / AdSense Slot Below Games -->
    <?= render_ad_slot('below_games_ad', 'home') ?>

    <!-- ENGAGEMENT WIDGET 2: SANTA'S NICE OR NAUGHTY LIST CHECKER -->
    <?php if ($showNiceNaughty): ?>
    <section class="viral-module-card" id="niceNaughtySection">
      <h2>🎅 <?= e(t("Santa's Nice or Naughty List Checker", 'सांता की नाइस या नॉटी लिस्ट चेक करें')) ?></h2>
      <p class="mod-sub"><?= e(t('Enter any name to check Santa Claus’s official 2026 verdict!', 'किसी का भी नाम डालकर सांता की 2026 रिपोर्ट देखें!')) ?></p>
      <div class="mini-input-row">
        <input type="text" id="nnNameInput" maxlength="40" placeholder="<?= e(t('Enter a name...', 'नाम लिखें...')) ?>">
        <button type="button" class="btn btn-gold btn-sm" id="nnCheckBtn">🔍 Check</button>
      </div>
      <div id="nnResultBox" class="fun-result-box" hidden></div>
    </section>
    <?php endif; ?>

    <!-- ENGAGEMENT WIDGET 3: CHRISTMAS LOVE & FRIENDSHIP METER -->
    <?php if ($showLoveMeter): ?>
    <section class="viral-module-card" id="loveMeterSection">
      <h2>❤️ <?= e(t('Christmas Love & Friendship Meter', 'क्रिसमस लव और दोस्ती मीटर')) ?></h2>
      <p class="mod-sub"><?= e(t('Check your festive bond percentage with your partner or best friend!', 'अपने पार्टनर या बेस्ट फ्रेंड के साथ अपना बॉन्ड स्कोर देखें!')) ?></p>
      <div class="mini-input-row two-col">
        <input type="text" id="lmName1" maxlength="35" placeholder="<?= e(t('First Name', 'पहला नाम')) ?>">
        <input type="text" id="lmName2" maxlength="35" placeholder="<?= e(t('Second Name', 'दूसरा नाम')) ?>">
      </div>
      <button type="button" class="btn btn-gold btn-sm" id="lmCalcBtn" style="margin-top:10px;">💖 <?= e(t('Calculate Bond %', 'स्कोर देखें')) ?></button>
      <div id="lmResultBox" class="fun-result-box" hidden></div>
    </section>
    <?php endif; ?>

    <!-- ENGAGEMENT WIDGET 4: 2027 CHRISTMAS LUCKY FORTUNE -->
    <?php if ($showFortune): ?>
    <section class="viral-module-card" id="fortuneSection">
      <h2>🔮 <?= e(t('Your 2027 Christmas Lucky Prediction', 'आपकी 2027 क्रिसमस लकी भविष्यवाणी')) ?></h2>
      <p class="mod-sub"><?= e(t('Discover your lucky color, lucky number & Santa’s gift for 2027!', 'अपना लकी कलर, लकी नंबर और 2027 का सरप्राइज़ जानें!')) ?></p>
      <button type="button" class="btn btn-gold" id="fortuneRevealBtn">✨ <?= e(t('Reveal My 2027 Prediction', 'मेरी 2027 भविष्यवाणी देखें')) ?></button>
      <div id="fortuneResultBox" class="fun-result-box" hidden></div>
    </section>
    <?php endif; ?>

    <!-- PERSONALIZED GREETING CARD PNG MAKER -->
    <section class="viral-card-maker">
      <h2>🎨 <?= e(t('Download Your Christmas 2026 Greeting Card', 'अपना क्रिसमस 2026 ग्रीटिंग कार्ड डाउनलोड करें')) ?></h2>
      <div class="theme-pills" id="quickThemePills" data-templates='<?= e(json_encode($templates, JSON_UNESCAPED_UNICODE)) ?>'>
        <?php foreach ($templates as $idx => $tpl): ?>
          <button type="button" class="theme-pill <?= $idx === 0 ? 'active' : '' ?>" data-slug="<?= e($tpl['slug']) ?>"><?= e($tpl['name']) ?></button>
        <?php endforeach; ?>
      </div>
      <div class="viral-canvas-wrap">
        <canvas id="viralCardCanvas" width="800" height="1000" aria-label="Personalized Christmas 2026 Greeting Card"></canvas>
      </div>
      <div class="viral-download-row">
        <button type="button" class="btn btn-gold btn-lg" id="viralDownloadPngBtn">⬇️ <?= e(t('Download HD Card (PNG)', 'HD कार्ड डाउनलोड करें')) ?></button>
      </div>
    </section>

    <!-- MINI HD CHRISTMAS WALLPAPER GALLERY -->
    <?php if ($showMiniGallery): ?>
    <section class="viral-module-card">
      <h2>🖼️ <?= e(t('Free HD Christmas 2026 Cards', 'फ्री HD क्रिसमस 2026 कार्ड्स')) ?></h2>
      <div class="mini-gallery-grid">
        <?php foreach ($miniGallery as $mg): ?>
        <div class="mini-gal-item">
          <img src="/<?= e(ltrim($mg['file_path'], '/')) ?>" alt="<?= e($mg['alt_text']) ?>" loading="lazy">
          <a href="/<?= e(ltrim($mg['file_path'], '/')) ?>" download class="btn btn-gold btn-sm" style="width:100%;margin-top:6px;">⬇️ Save</a>
        </div>
        <?php endforeach; ?>
      </div>
    </section>
    <?php endif; ?>

    <!-- Bottom Adsterra / AdSense Slot -->
    <?= render_ad_slot('bottom_sticky_ad', 'home') ?>
    <?= render_ad_slot('before_footer_ad', 'home') ?>
  </div>

  <!-- 100% MOBILE-PROOF 2-ROW STICKY BOTTOM NAME + WHATSAPP BAR -->
  <div class="sticky-viral-bar" role="region" aria-label="Create and Share With Your Name">
    <form id="viralShareForm" class="sticky-viral-stack" autocomplete="off">
      <?= csrf_field() ?>
      <div class="sticky-row-1">
        <input type="text" id="stickyNameInput" name="sender_name" maxlength="50"
               placeholder="<?= e(t('👉 Enter Your Name...', '👉 यहाँ अपना नाम लिखें...')) ?>"
               value="<?= e($incomingName) ?>" required>
        <button type="submit" class="btn-viral-go" id="viralGoBtn">👉 <?= e(t('Go', 'बनाएं')) ?></button>
      </div>
      <div class="sticky-row-2">
        <button type="button" class="btn-viral-wa js-wa-share" id="viralWhatsappBtn">
          📲 <?= e(t('Share on WhatsApp', 'WhatsApp पर शेयर करें')) ?>
        </button>
        <button type="button" class="btn-viral-copy js-copy-link" aria-label="Copy greeting link">🔗</button>
      </div>
    </form>
  </div>
</div>

<?php require INCLUDES_PATH . '/footer.php'; ?>
