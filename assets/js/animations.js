(function () {
  const cfg = window.XMAS_CONFIG || {};
  const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const isMobile = window.innerWidth < 768;

  // Flying Santa visibility
  const santa = document.getElementById('flyingSanta');
  if (santa) {
    const showSanta = cfg.santa && !prefersReduced && (isMobile ? cfg.santaMobile : cfg.santaDesktop);
    if (!showSanta) santa.style.display = 'none';
  }

  // Smooth Responsive Snowfall Canvas
  const snowCanvas = document.getElementById('snowfallCanvas');
  const allowSnow = cfg.snowfall && !prefersReduced && (isMobile ? cfg.snowfallMobile : cfg.snowfallDesktop);
  if (snowCanvas && allowSnow) {
    const ctx = snowCanvas.getContext('2d');
    let W = snowCanvas.width = window.innerWidth;
    let H = snowCanvas.height = window.innerHeight;
    window.addEventListener('resize', () => {
      W = snowCanvas.width = window.innerWidth;
      H = snowCanvas.height = window.innerHeight;
    });

    const countMap = { low: 26, medium: 46, high: 78 };
    const total = Math.round((countMap[cfg.snowfallIntensity] || 46) * (isMobile ? 0.65 : 1));
    const flakes = Array.from({ length: total }, () => ({
      x: Math.random() * W,
      y: Math.random() * H,
      r: Math.random() * 2.8 + 1.1,
      vy: Math.random() * 0.9 + 0.4,
      drift: Math.random() * Math.PI * 2,
      a: Math.random() * 0.6 + 0.25
    }));

    function drawSnow() {
      ctx.clearRect(0, 0, W, H);
      for (const f of flakes) {
        ctx.beginPath();
        ctx.arc(f.x, f.y, f.r, 0, Math.PI * 2);
        ctx.fillStyle = `rgba(255,255,255,${f.a})`;
        ctx.fill();
        f.y += f.vy;
        f.drift += 0.015;
        f.x += Math.sin(f.drift) * 0.45;
        if (f.y > H + 6) { f.y = -6; f.x = Math.random() * W; }
        if (f.x > W + 6) f.x = -6;
        if (f.x < -6) f.x = W + 6;
      }
      requestAnimationFrame(drawSnow);
    }
    requestAnimationFrame(drawSnow);
  }

  // Festive Confetti & Golden Sparkles Burst
  window.triggerFestiveConfetti = function () {
    if (!cfg.confetti || prefersReduced) return;
    const canvas = document.getElementById('confettiCanvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    const W = canvas.width = window.innerWidth;
    const H = canvas.height = window.innerHeight;
    const colors = ['#EF4444', '#F5C542', '#22C55E', '#FFFFFF', '#38BDF8', '#F472B6'];
    const pieces = Array.from({ length: 110 }, () => ({
      x: W * 0.5 + (Math.random() - 0.5) * 200,
      y: H * 0.35,
      vx: (Math.random() - 0.5) * 14,
      vy: Math.random() * -12 - 4,
      size: Math.random() * 8 + 4,
      color: colors[Math.floor(Math.random() * colors.length)],
      rot: Math.random() * 360,
      vr: (Math.random() - 0.5) * 12,
      life: 130
    }));
    function step() {
      ctx.clearRect(0, 0, W, H);
      let alive = false;
      for (const p of pieces) {
        if (p.life <= 0) continue;
        alive = true;
        p.x += p.vx;
        p.y += p.vy;
        p.vy += 0.25;
        p.rot += p.vr;
        p.life--;
        ctx.save();
        ctx.translate(p.x, p.y);
        ctx.rotate((p.rot * Math.PI) / 180);
        ctx.fillStyle = p.color;
        ctx.fillRect(-p.size / 2, -p.size / 2, p.size, p.size * 0.6);
        ctx.restore();
      }
      if (alive) requestAnimationFrame(step);
      else ctx.clearRect(0, 0, W, H);
    }
    requestAnimationFrame(step);
  };

  // Reliable Web Audio API Jingle Bells Christmas Music Engine (Works on Mobile & Desktop)
  const JINGLE_BELLS = [
    // [freqHz, durationBeats]
    [659.25, 1], [659.25, 1], [659.25, 2],
    [659.25, 1], [659.25, 1], [659.25, 2],
    [659.25, 1], [783.99, 1], [523.25, 1.5], [587.33, 0.5], [659.25, 4],
    [698.46, 1], [698.46, 1], [698.46, 1.5], [698.46, 0.5],
    [698.46, 1], [659.25, 1], [659.25, 1], [659.25, 0.5], [659.25, 0.5],
    [659.25, 1], [587.33, 1], [587.33, 1], [659.25, 1], [587.33, 2], [783.99, 2],
    [659.25, 1], [659.25, 1], [659.25, 2],
    [659.25, 1], [659.25, 1], [659.25, 2],
    [659.25, 1], [783.99, 1], [523.25, 1.5], [587.33, 0.5], [659.25, 4],
    [698.46, 1], [698.46, 1], [698.46, 1.5], [698.46, 0.5],
    [698.46, 1], [659.25, 1], [659.25, 1], [659.25, 0.5], [659.25, 0.5],
    [783.99, 1], [783.99, 1], [698.46, 1], [587.33, 1], [523.25, 4]
  ];

  let audioCtx = null;
  let musicPlaying = false;
  let noteTimer = null;
  let noteIndex = 0;

  function updateMusicBtn() {
    const btn = document.getElementById('musicToggleBtn');
    if (!btn) return;
    btn.setAttribute('aria-pressed', musicPlaying ? 'true' : 'false');
    btn.innerHTML = musicPlaying ? '🔊 <span>Music On</span>' : '🔇 <span>Sound</span>';
  }

  function playBellNote(freq, durSec) {
    if (!audioCtx || !musicPlaying) return;
    const now = audioCtx.currentTime;
    const osc1 = audioCtx.createOscillator();
    const osc2 = audioCtx.createOscillator();
    const gain = audioCtx.createGain();

    osc1.type = 'triangle';
    osc1.frequency.setValueAtTime(freq, now);
    osc2.type = 'sine';
    osc2.frequency.setValueAtTime(freq * 2, now);

    gain.gain.setValueAtTime(0.001, now);
    gain.gain.linearRampToValueAtTime(0.14, now + 0.02);
    gain.gain.exponentialRampToValueAtTime(0.001, now + Math.max(0.18, durSec * 0.95));

    osc1.connect(gain);
    osc2.connect(gain);
    gain.connect(audioCtx.destination);
    osc1.start(now);
    osc2.start(now);
    osc1.stop(now + durSec);
    osc2.stop(now + durSec);
  }

  function scheduleNextNote() {
    if (!musicPlaying) return;
    const [freq, beats] = JINGLE_BELLS[noteIndex % JINGLE_BELLS.length];
    const beatSec = 0.28;
    const dur = beats * beatSec;
    playBellNote(freq, dur);
    noteIndex = (noteIndex + 1) % JINGLE_BELLS.length;
    noteTimer = setTimeout(scheduleNextNote, dur * 1000);
  }

  window.startChristmasMusic = function () {
    if (cfg.musicEnabled === false) return;
    const AC = window.AudioContext || window.webkitAudioContext;
    if (!AC) return;
    if (!audioCtx) audioCtx = new AC();
    if (audioCtx.state === 'suspended') {
      audioCtx.resume().catch(() => {});
    }
    if (musicPlaying) return;
    musicPlaying = true;
    noteIndex = 0;
    updateMusicBtn();
    scheduleNextNote();
  };

  window.stopChristmasMusic = function () {
    musicPlaying = false;
    clearTimeout(noteTimer);
    updateMusicBtn();
  };

  document.addEventListener('DOMContentLoaded', () => {
    const btn = document.getElementById('musicToggleBtn');
    if (btn) {
      btn.addEventListener('click', () => {
        if (musicPlaying) window.stopChristmasMusic();
        else window.startChristmasMusic();
      });
    }
  });
})();
