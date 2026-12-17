(function () {
  const cfg = window.XMAS_CONFIG || {};

  window.showToast = function (msg) {
    const el = document.getElementById('toast');
    if (!el) return;
    el.textContent = msg;
    el.classList.add('show');
    clearTimeout(window._toastTimer);
    window._toastTimer = setTimeout(() => el.classList.remove('show'), 2600);
  };

  // STAGE 1 -> STAGE 2: SURPRISE GIFT BOX OPENING FLOW
  const overlay = document.getElementById('surpriseOverlay');
  const stage = document.getElementById('wishRevealStage');
  const openBtn = document.getElementById('openSurpriseBtn');
  const openingInput = document.getElementById('openingNameInput');
  const displaySender = document.getElementById('displaySenderName');
  const stickyInput = document.getElementById('stickyNameInput');

  let activeName = openBtn?.dataset.incomingName || 'Your Friend';
  let activeWishText = document.getElementById('viralWishText')?.textContent.trim() || 'Merry Christmas 2026!';
  let activeThemeSlug = 'classic-christmas';

  function updateAllNameDisplays(name) {
    activeName = (name || '').trim() || 'Your Friend';
    if (displaySender) displaySender.textContent = activeName;
    if (stickyInput && !stickyInput.value.trim()) stickyInput.value = activeName === 'Your Friend' ? '' : activeName;
    renderViralCard();
  }

  if (openBtn && overlay && stage) {
    function openSurprise() {
      if (openingInput) {
        const typed = openingInput.value.trim();
        if (typed === '') {
          openingInput.focus();
          window.showToast('Please enter your name first! 🎄');
          return;
        }
        updateAllNameDisplays(typed);
        if (stickyInput) stickyInput.value = typed;
      } else {
        updateAllNameDisplays(activeName);
      }

      // Start Jingle Bells Christmas Music immediately on user tap!
      if (window.startChristmasMusic) window.startChristmasMusic();

      overlay.classList.add('opening');
      setTimeout(() => {
        overlay.style.display = 'none';
        stage.hidden = false;
        window.scrollTo({ top: 0, behavior: 'smooth' });
        if (window.triggerFestiveConfetti) window.triggerFestiveConfetti();
        renderViralCard();
      }, 420);
    }

    openBtn.addEventListener('click', openSurprise);
    openingInput?.addEventListener('keydown', (e) => {
      if (e.key === 'Enter') { e.preventDefault(); openSurprise(); }
    });
  }

  // Live Countdown Timer
  const cdBox = document.getElementById('christmasCountdown');
  if (cdBox && cfg.countdownEnabled) {
    const targetMs = new Date(cfg.eventDate || '2026-12-25T00:00:00').getTime();
    function tickCd() {
      const diff = targetMs - Date.now();
      if (diff <= 0) {
        cdBox.innerHTML = '<div class="cd-item" style="grid-column:1/-1;"><span>🎄 Merry Christmas 2026!</span><small>Happy Holidays!</small></div>';
        return;
      }
      document.getElementById('cdDays').textContent = String(Math.floor(diff / 86400000)).padStart(2, '0');
      document.getElementById('cdHours').textContent = String(Math.floor((diff % 86400000) / 3600000)).padStart(2, '0');
      document.getElementById('cdMins').textContent = String(Math.floor((diff % 3600000) / 60000)).padStart(2, '0');
      document.getElementById('cdSecs').textContent = String(Math.floor((diff % 60000) / 1000)).padStart(2, '0');
      setTimeout(tickCd, 1000);
    }
    tickCd();
  }

  // Wish Rotator (EN / HI)
  const wishBox = document.getElementById('viralWishBox');
  const wishTextEl = document.getElementById('viralWishText');
  let wishIdx = 0;
  if (wishBox && wishTextEl) {
    const lang = wishBox.dataset.lang || 'en';
    const list = JSON.parse(lang === 'hi' ? (wishBox.dataset.wishesHi || '[]') : (wishBox.dataset.wishesEn || '[]'));
    document.getElementById('nextWishBtn')?.addEventListener('click', () => {
      if (!list.length) return;
      wishIdx = (wishIdx + 1) % list.length;
      activeWishText = list[wishIdx].body;
      wishTextEl.textContent = activeWishText;
      renderViralCard();
      if (window.triggerFestiveConfetti) window.triggerFestiveConfetti();
    });
    document.getElementById('copyActiveWishBtn')?.addEventListener('click', () => {
      navigator.clipboard?.writeText(`${activeName} wishes you Merry Christmas 2026! 🎄
${activeWishText}`).then(() => window.showToast('Wish copied! 📋'));
    });
    document.getElementById('burstConfettiBtn')?.addEventListener('click', () => {
      if (window.triggerFestiveConfetti) window.triggerFestiveConfetti();
    });
  }

  // Live HTML5 Canvas Viral Greeting Card Renderer
  const cardCanvas = document.getElementById('viralCardCanvas');
  const themePillsWrap = document.getElementById('quickThemePills');
  const templates = themePillsWrap ? JSON.parse(themePillsWrap.dataset.templates || '[]') : [];
  const tplMap = {};
  templates.forEach(t => { tplMap[t.slug] = t; });

  function wrapLines(ctx, text, maxW) {
    const words = String(text || '').split(/\s+/);
    const lines = [];
    let cur = '';
    for (const w of words) {
      const test = cur ? cur + ' ' + w : w;
      if (ctx.measureText(test).width > maxW && cur) { lines.push(cur); cur = w; }
      else cur = test;
    }
    if (cur) lines.push(cur);
    return lines.slice(0, 6);
  }

  function renderViralCard() {
    if (!cardCanvas) return;
    const ctx = cardCanvas.getContext('2d');
    const W = cardCanvas.width = 800;
    const H = cardCanvas.height = 1000;
    const tpl = tplMap[activeThemeSlug] || { bg_primary: '#C62828', bg_secondary: '#071B33', accent_color: '#F5C542', text_color: '#FFFFFF', font_family: 'Georgia, serif' };

    const g = ctx.createLinearGradient(0, 0, W, H);
    g.addColorStop(0, tpl.bg_primary || '#C62828');
    g.addColorStop(1, tpl.bg_secondary || '#071B33');
    ctx.fillStyle = g;
    ctx.fillRect(0, 0, W, H);

    ctx.strokeStyle = tpl.accent_color || '#F5C542';
    ctx.lineWidth = 6;
    ctx.strokeRect(36, 36, W - 72, H - 72);
    ctx.strokeStyle = 'rgba(255,255,255,0.35)';
    ctx.lineWidth = 1.5;
    ctx.strokeRect(52, 52, W - 104, H - 104);

    ctx.textAlign = 'center';
    ctx.font = '90px serif';
    ctx.fillText('🎄', W / 2, 185);

    ctx.fillStyle = tpl.accent_color || '#F5C542';
    ctx.font = `700 44px ${tpl.font_family || 'Georgia, serif'}`;
    ctx.fillText(activeName, W / 2, 285);

    ctx.fillStyle = tpl.text_color || '#FFFFFF';
    ctx.font = '600 26px system-ui, sans-serif';
    ctx.fillText('Wishing You a Very', W / 2, 338);

    ctx.font = `700 54px ${tpl.font_family || 'Georgia, serif'}`;
    ctx.fillText('Merry Christmas 2026!', W / 2, 412);

    ctx.fillStyle = tpl.accent_color || '#F5C542';
    ctx.fillRect(W / 2 - 90, 442, 180, 4);

    ctx.fillStyle = tpl.text_color || '#FFFFFF';
    ctx.font = `400 30px ${tpl.font_family || 'Georgia, serif'}`;
    const lines = wrapLines(ctx, activeWishText, W - 160);
    let y = 520;
    for (const ln of lines) { ctx.fillText(ln, W / 2, y); y += 46; }

    ctx.fillStyle = tpl.accent_color || '#F5C542';
    ctx.font = '700 24px system-ui, sans-serif';
    ctx.fillText('✨ Spread Love, Peace & Happiness ✨', W / 2, 905);
  }

  themePillsWrap?.addEventListener('click', (e) => {
    const pill = e.target.closest('.theme-pill');
    if (!pill) return;
    themePillsWrap.querySelectorAll('.theme-pill').forEach(p => p.classList.remove('active'));
    pill.classList.add('active');
    activeThemeSlug = pill.dataset.slug;
    renderViralCard();
  });

  document.getElementById('viralDownloadPngBtn')?.addEventListener('click', () => {
    renderViralCard();
    const a = document.createElement('a');
    a.download = `merry-christmas-2026-${activeName.toLowerCase().replace(/[^a-z0-9]+/g, '-')}.png`;
    a.href = cardCanvas.toDataURL('image/png');
    a.click();
    window.showToast('Christmas 2026 Card Downloaded! 🎉');
  });

  // Sticky Bottom Viral Form (Updates Name + Generates Share Link + WhatsApp Share)
  const viralForm = document.getElementById('viralShareForm');
  function buildShareUrl(name) {
    const u = new URL(window.location.origin + '/');
    u.searchParams.set('n', name);
    return u.toString();
  }

  viralForm?.addEventListener('submit', (e) => {
    e.preventDefault();
    const nm = stickyInput?.value.trim();
    if (!nm) { window.showToast('Enter your name first! 🎄'); return; }
    updateAllNameDisplays(nm);
    const shareUrl = buildShareUrl(nm);
    window.history.replaceState({}, '', shareUrl);
    if (window.triggerFestiveConfetti) window.triggerFestiveConfetti();
    window.showToast(`Greeting ready for ${nm}! Tap WhatsApp to share 🎁`);
  });

  document.getElementById('viralWhatsappBtn')?.addEventListener('click', () => {
    const nm = (stickyInput?.value.trim()) || activeName;
    if (!nm || nm === 'Your Friend') {
      stickyInput?.focus();
      window.showToast('Enter your name before sharing on WhatsApp! 🎄');
      return;
    }
    updateAllNameDisplays(nm);
    const shareUrl = buildShareUrl(nm);
    const msg = `🎄 *${nm}* has sent you a special *Merry Christmas 2026* surprise! 🎁
👇 Touch the blue link to open your gift:
${shareUrl}`;
    window.shareContent({ platform: 'whatsapp', text: msg, url: '', entityType: 'greeting', entityId: nm });
  });

  if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('/sw.js').catch(() => {});
  }
})();


(function () {
  // Unified Share Helpers for all .js-wa-share, .js-fb-share, .js-copy-link, .js-native-share buttons
  function getActiveNameAndUrl() {
    const sticky = document.getElementById('stickyNameInput');
    const disp = document.getElementById('displaySenderName');
    const nm = (sticky && sticky.value.trim()) || (disp && disp.textContent.trim()) || 'Your Friend';
    const u = new URL(window.location.origin + '/');
    if (nm && nm !== 'Your Friend') u.searchParams.set('n', nm);
    return { name: nm, url: u.toString() };
  }

  document.addEventListener('click', (e) => {
    if (e.target.closest('.js-wa-share')) {
      const { name, url } = getActiveNameAndUrl();
      const msg = `🎄 *${name}* has sent you a special *Merry Christmas 2026* surprise! 🎁\n👇 Touch the blue link to open your gift:\n${url}`;
      if (window.shareContent) window.shareContent({ platform: 'whatsapp', text: msg, url: '', entityType: 'greeting', entityId: name });
    } else if (e.target.closest('.js-fb-share')) {
      const { name, url } = getActiveNameAndUrl();
      if (window.shareContent) window.shareContent({ platform: 'facebook', text: `${name} sent you a Merry Christmas 2026 Surprise! 🎄`, url, entityType: 'greeting', entityId: name });
    } else if (e.target.closest('.js-copy-link')) {
      const { url } = getActiveNameAndUrl();
      navigator.clipboard?.writeText(url).then(() => window.showToast && window.showToast('Shareable link copied! 🔗'));
    } else if (e.target.closest('.js-native-share')) {
      const { name, url } = getActiveNameAndUrl();
      if (window.shareContent) window.shareContent({ platform: 'native', text: `${name} sent you a Merry Christmas 2026 Surprise! 🎁`, url, entityType: 'greeting', entityId: name });
    }
  });

  // ENGAGEMENT 1: SCRATCH & WIN CARD
  const sc = document.getElementById('scratchCanvas');
  const scPrize = document.getElementById('scratchPrizeText');
  if (sc && scPrize) {
    const ctx = sc.getContext('2d');
    const prizes = [
      '🎁 Endless Joy, Good Health & Big Success in 2027! ✨',
      '🌟 A Surprise Travel Adventure & Happiness Awaits You! 🎄',
      '💰 Prosperity, Peace & Warm Family Moments All Year! 🎅',
      '❤️ Unconditional Love & New Beautiful Memories in 2027! ❄️',
      '🏆 Your Hardest Dream Comes True This Coming Year! 🎉'
    ];
    let drawing = false, scratched = 0;

    function initScratch() {
      scratched = 0;
      scPrize.textContent = prizes[Math.floor(Math.random() * prizes.length)];
      ctx.globalCompositeOperation = 'source-over';
      const g = ctx.createLinearGradient(0, 0, sc.width, sc.height);
      g.addColorStop(0, '#F5C542'); g.addColorStop(0.5, '#FEF08A'); g.addColorStop(1, '#D97706');
      ctx.fillStyle = g;
      ctx.fillRect(0, 0, sc.width, sc.height);
      ctx.fillStyle = '#071B33';
      ctx.font = 'bold 20px system-ui, sans-serif';
      ctx.textAlign = 'center';
      ctx.fillText('🪙 SCRATCH HERE 🎁', sc.width / 2, sc.height / 2 + 7);
    }

    function scratchAt(clientX, clientY) {
      const r = sc.getBoundingClientRect();
      const x = ((clientX - r.left) / r.width) * sc.width;
      const y = ((clientY - r.top) / r.height) * sc.height;
      ctx.globalCompositeOperation = 'destination-out';
      ctx.beginPath();
      ctx.arc(x, y, 22, 0, Math.PI * 2);
      ctx.fill();
      scratched++;
      if (scratched === 22 && window.triggerFestiveConfetti) window.triggerFestiveConfetti();
    }

    sc.addEventListener('pointerdown', (e) => { drawing = true; scratchAt(e.clientX, e.clientY); });
    window.addEventListener('pointerup', () => { drawing = false; });
    sc.addEventListener('pointermove', (e) => { if (drawing) scratchAt(e.clientX, e.clientY); });
    document.getElementById('resetScratchBtn')?.addEventListener('click', initScratch);
    initScratch();
  }

  // Deterministic hash helper for fun consistent results per name
  function nameHash(str) {
    let h = 0;
    for (let i = 0; i < str.length; i++) h = ((h << 5) - h) + str.charCodeAt(i);
    return Math.abs(h);
  }

  // ENGAGEMENT 2: SANTA'S NICE OR NAUGHTY LIST CHECKER
  document.getElementById('nnCheckBtn')?.addEventListener('click', () => {
    const inp = document.getElementById('nnNameInput');
    const box = document.getElementById('nnResultBox');
    const nm = (inp?.value.trim()) || getActiveNameAndUrl().name;
    const score = (nameHash(nm.toLowerCase()) % 41) + 60; // 60%–100%
    const isNice = score >= 72;
    const verdict = isNice
      ? `😇 <strong>${nm}</strong> is <strong>${score}% NICE!</strong> Santa approved extra gifts &amp; blessings for Christmas 2026! 🎁`
      : `😈 <strong>${nm}</strong> is <strong>${100 - score}% NAUGHTY &amp; ${score}% CUTE!</strong> Santa is still bringing chocolate cookies! 🍪`;
    box.hidden = false;
    box.innerHTML = `${verdict}<div style="margin-top:10px;"><button type="button" class="btn btn-gold btn-sm" id="shareNnBtn">📲 Share Result on WhatsApp</button></div>`;
    if (window.triggerFestiveConfetti) window.triggerFestiveConfetti();
    document.getElementById('shareNnBtn').onclick = () => {
      const txt = `🎅 Santa's 2026 Verdict for *${nm}*: ${isNice ? score + '% NICE 😇' : 'Playfully Naughty 😈'}! Check yours here: ${window.location.origin}/`;
      window.shareContent({ platform: 'whatsapp', text: txt, url: '', entityType: 'page', entityId: 'nice-naughty' });
    };
  });

  // ENGAGEMENT 3: CHRISTMAS LOVE & FRIENDSHIP METER
  document.getElementById('lmCalcBtn')?.addEventListener('click', () => {
    const n1 = document.getElementById('lmName1')?.value.trim();
    const n2 = document.getElementById('lmName2')?.value.trim();
    const box = document.getElementById('lmResultBox');
    if (!n1 || !n2) { window.showToast && window.showToast('Enter both names! ❤️'); return; }
    const pct = (nameHash((n1 + n2).toLowerCase()) % 26) + 75; // 75–100%
    box.hidden = false;
    box.innerHTML = `<div style="font-size:28px;font-weight:800;color:#F5C542;">❤️ ${pct}% Match!</div>
      <p style="margin:6px 0 10px;"><strong>${n1}</strong> &amp; <strong>${n2}</strong> share a magical Christmas bond full of warmth and laughter! 🎄</p>
      <button type="button" class="btn btn-gold btn-sm" id="shareLmBtn">📲 Share Score on WhatsApp</button>`;
    if (window.triggerFestiveConfetti) window.triggerFestiveConfetti();
    document.getElementById('shareLmBtn').onclick = () => {
      window.shareContent({ platform: 'whatsapp', text: `❤️ Christmas Bond Meter: *${n1}* + *${n2}* = *${pct}%*! 🎄 Test yours: ${window.location.origin}/`, url: '', entityType: 'page', entityId: 'love-meter' });
    };
  });

  // ENGAGEMENT 4: 2027 CHRISTMAS LUCKY PREDICTION
  document.getElementById('fortuneRevealBtn')?.addEventListener('click', () => {
    const { name } = getActiveNameAndUrl();
    const h = nameHash(name.toLowerCase() + '2027');
    const colors = ['Festive Gold ✨', 'Royal Red ❤️', 'Evergreen 🎄', 'Snow White ❄️', 'Midnight Blue 🌌'];
    const gifts = ['Unexpected Financial Growth 💰', 'Memorable Family Trip ✈️', 'Dream Achievement 🏆', 'New Joyful Friendship 🤝', 'Peace & Good Health 🌟'];
    const luckyNum = (h % 9) + 1;
    const box = document.getElementById('fortuneResultBox');
    box.hidden = false;
    box.innerHTML = `<strong>🔮 2027 Prediction for ${name}:</strong><br>
      🎨 Lucky Color: <strong>${colors[h % colors.length]}</strong><br>
      🔢 Lucky Number: <strong>${luckyNum}</strong><br>
      🎁 Santa's 2027 Gift: <strong>${gifts[(h >> 2) % gifts.length]}</strong>`;
    if (window.triggerFestiveConfetti) window.triggerFestiveConfetti();
  });
})();
