(function () {
  // Game Arcade Tabs
  document.querySelectorAll('.game-tab').forEach(tab => {
    tab.addEventListener('click', () => {
      document.querySelectorAll('.game-tab').forEach(t => t.classList.remove('active'));
      document.querySelectorAll('.game-pane').forEach(p => p.classList.remove('active'));
      tab.classList.add('active');
      document.getElementById(tab.dataset.target)?.classList.add('active');
    });
  });

  // GAME 1: CATCH THE FALLING GIFTS
  const cgCanvas = document.getElementById('catchGiftsCanvas');
  if (cgCanvas) {
    const ctx = cgCanvas.getContext('2d');
    const scoreEl = document.getElementById('cgScore');
    const timerEl = document.getElementById('cgTimer');
    const bestEl = document.getElementById('cgBest');
    let best = Number(localStorage.getItem('xmas_cg_best') || 0);
    bestEl.textContent = String(best);

    let running = false, score = 0, timeLeft = 45, basketX = 240, gifts = [], timerId = null, spawnId = null;

    function moveBasket(clientX) {
      const rect = cgCanvas.getBoundingClientRect();
      const relX = ((clientX - rect.left) / rect.width) * cgCanvas.width;
      basketX = Math.max(40, Math.min(cgCanvas.width - 40, relX));
    }
    cgCanvas.addEventListener('mousemove', e => moveBasket(e.clientX));
    cgCanvas.addEventListener('touchmove', e => { if (e.touches[0]) moveBasket(e.touches[0].clientX); }, { passive: true });
    cgCanvas.addEventListener('touchstart', e => { if (e.touches[0]) moveBasket(e.touches[0].clientX); }, { passive: true });

    function drawIdle() {
      ctx.fillStyle = '#071B33';
      ctx.fillRect(0, 0, cgCanvas.width, cgCanvas.height);
      ctx.fillStyle = '#F5C542';
      ctx.font = 'bold 20px system-ui, sans-serif';
      ctx.textAlign = 'center';
      ctx.fillText('Tap "Start / Restart" to Catch Gifts! 🎁', cgCanvas.width / 2, cgCanvas.height / 2);
    }
    drawIdle();

    function loop() {
      if (!running) return;
      ctx.fillStyle = '#071B33';
      ctx.fillRect(0, 0, cgCanvas.width, cgCanvas.height);
      ctx.fillStyle = '#C62828';
      ctx.fillRect(basketX - 40, cgCanvas.height - 34, 80, 22);
      ctx.fillStyle = '#F5C542';
      ctx.fillRect(basketX - 40, cgCanvas.height - 34, 80, 5);

      ctx.font = '26px serif';
      ctx.textAlign = 'center';
      gifts = gifts.filter(g => {
        g.y += g.vy;
        ctx.fillText(g.icon, g.x, g.y);
        if (g.y >= cgCanvas.height - 38 && Math.abs(g.x - basketX) < 46) {
          score += g.pts;
          scoreEl.textContent = String(score);
          if (score > best) {
            best = score; bestEl.textContent = String(best);
            localStorage.setItem('xmas_cg_best', String(best));
          }
          return false;
        }
        return g.y < cgCanvas.height + 20;
      });
      requestAnimationFrame(loop);
    }

    document.getElementById('cgStartBtn')?.addEventListener('click', () => {
      clearInterval(timerId); clearInterval(spawnId);
      score = 0; timeLeft = 45; gifts = []; running = true;
      scoreEl.textContent = '0'; timerEl.textContent = '45';
      spawnId = setInterval(() => {
        const icons = [{ icon: '🎁', pts: 10 }, { icon: '🎄', pts: 15 }, { icon: '⭐', pts: 20 }];
        const pick = icons[Math.floor(Math.random() * icons.length)];
        gifts.push({ x: Math.random() * (cgCanvas.width - 60) + 30, y: -10, vy: 2.5 + Math.random() * 2.1, ...pick });
      }, 700);
      timerId = setInterval(() => {
        timeLeft--;
        timerEl.textContent = String(timeLeft);
        if (timeLeft <= 0) {
          running = false; clearInterval(timerId); clearInterval(spawnId);
          if (window.triggerFestiveConfetti) window.triggerFestiveConfetti();
          if (window.showToast) window.showToast(`Time's up! Score: ${score} 🎁`);
        }
      }, 1000);
      requestAnimationFrame(loop);
    });
  }

  // GAME 2: SANTA'S LUCKY SPIN WHEEL
  const wheelCanvas = document.getElementById('spinWheelCanvas');
  if (wheelCanvas) {
    const ctx = wheelCanvas.getContext('2d');
    const slices = [
      { label: 'Big Success 🏆', color: '#C62828' },
      { label: 'True Love ❤️', color: '#14532D' },
      { label: 'Dream Trip ✈️', color: '#1D4ED8' },
      { label: 'Gold Luck 💰', color: '#B45309' },
      { label: 'Pure Peace ✨', color: '#7E22CE' },
      { label: 'Santa Gift 🎁', color: '#0F766E' }
    ];
    let angle = 0, spinning = false;

    function drawWheel() {
      const cx = wheelCanvas.width / 2, cy = wheelCanvas.height / 2, r = cx - 4;
      const arc = (Math.PI * 2) / slices.length;
      ctx.clearRect(0, 0, wheelCanvas.width, wheelCanvas.height);
      slices.forEach((s, i) => {
        const start = angle + i * arc;
        ctx.beginPath();
        ctx.moveTo(cx, cy);
        ctx.arc(cx, cy, r, start, start + arc);
        ctx.fillStyle = s.color;
        ctx.fill();
        ctx.save();
        ctx.translate(cx, cy);
        ctx.rotate(start + arc / 2);
        ctx.fillStyle = '#FFFFFF';
        ctx.font = 'bold 13px system-ui, sans-serif';
        ctx.textAlign = 'right';
        ctx.fillText(s.label, r - 12, 5);
        ctx.restore();
      });
      ctx.beginPath(); ctx.arc(cx, cy, 20, 0, Math.PI * 2); ctx.fillStyle = '#F5C542'; ctx.fill();
    }
    drawWheel();

    document.getElementById('spinWheelBtn')?.addEventListener('click', () => {
      if (spinning) return;
      spinning = true;
      let vel = 0.35 + Math.random() * 0.2;
      const resBox = document.getElementById('spinWheelResult');
      function spinFrame() {
        angle += vel;
        vel *= 0.985;
        drawWheel();
        if (vel > 0.004) {
          requestAnimationFrame(spinFrame);
        } else {
          spinning = false;
          const norm = ((Math.PI * 1.5 - angle) % (Math.PI * 2) + Math.PI * 2) % (Math.PI * 2);
          const idx = Math.floor(norm / ((Math.PI * 2) / slices.length)) % slices.length;
          const win = slices[idx].label;
          if (resBox) {
            resBox.hidden = false;
            resBox.innerHTML = `🎉 Santa's Wheel Landed On: <strong>${win}</strong>!<br><button type="button" class="btn btn-gold btn-sm" id="shareSpinBtn" style="margin-top:8px;">📲 Share on WhatsApp</button>`;
            document.getElementById('shareSpinBtn').onclick = () => {
              window.shareContent({ platform: 'whatsapp', text: `🎡 I spun Santa's Christmas 2026 Wheel and won: *${win}*! Spin yours: ${window.location.origin}/`, url: '', entityType: 'quiz', entityId: 'spin-wheel' });
            };
          }
          if (window.triggerFestiveConfetti) window.triggerFestiveConfetti();
        }
      }
      requestAnimationFrame(spinFrame);
    });
  }

  // GAME 3: TAP SANTA 30-SECOND REFLEX CHALLENGE
  const tapGrid = document.getElementById('tapSantaGrid');
  if (tapGrid) {
    const holes = Array.from(tapGrid.querySelectorAll('.tap-hole'));
    const scoreEl = document.getElementById('tsScore');
    const timerEl = document.getElementById('tsTimer');
    const bestEl = document.getElementById('tsBest');
    let best = Number(localStorage.getItem('xmas_ts_best') || 0);
    bestEl.textContent = String(best);
    let active = false, score = 0, timeLeft = 30, popTimer = null, cdTimer = null;

    holes.forEach(h => {
      h.addEventListener('click', () => {
        if (!active || !h.dataset.pts) return;
        score = Math.max(0, score + Number(h.dataset.pts));
        scoreEl.textContent = String(score);
        if (score > best) { best = score; bestEl.textContent = String(best); localStorage.setItem('xmas_ts_best', String(best)); }
        h.textContent = ''; h.dataset.pts = ''; h.classList.remove('active-pop');
      });
    });

    document.getElementById('tsStartBtn')?.addEventListener('click', () => {
      clearInterval(popTimer); clearInterval(cdTimer);
      score = 0; timeLeft = 30; active = true;
      scoreEl.textContent = '0'; timerEl.textContent = '30';
      popTimer = setInterval(() => {
        holes.forEach(h => { h.textContent = ''; h.dataset.pts = ''; h.classList.remove('active-pop'); });
        const pickHole = holes[Math.floor(Math.random() * holes.length)];
        const items = [{ e: '🎅', p: 10 }, { e: '🎁', p: 15 }, { e: '🎄', p: 10 }, { e: '🪨', p: -10 }];
        const it = items[Math.floor(Math.random() * items.length)];
        pickHole.textContent = it.e;
        pickHole.dataset.pts = String(it.p);
        pickHole.classList.add('active-pop');
      }, 650);
      cdTimer = setInterval(() => {
        timeLeft--;
        timerEl.textContent = String(timeLeft);
        if (timeLeft <= 0) {
          active = false; clearInterval(popTimer); clearInterval(cdTimer);
          holes.forEach(h => { h.textContent = ''; h.dataset.pts = ''; h.classList.remove('active-pop'); });
          if (window.triggerFestiveConfetti) window.triggerFestiveConfetti();
          if (window.showToast) window.showToast(`Challenge Over! Score: ${score} 🎅`);
        }
      }, 1000);
    });
  }

  // GAME 4: CHRISTMAS MEMORY MATCH
  const memBoard = document.getElementById('memoryBoard');
  if (memBoard) {
    const symbols = ['🎄', '🎅', '🎁', '❄️', '⭐', '🔔', '🦌', '🍪'];
    let flipped = [], moves = 0, matches = 0, lock = false;

    function initMemory() {
      const deck = [...symbols, ...symbols].sort(() => Math.random() - 0.5);
      moves = 0; matches = 0; flipped = []; lock = false;
      document.getElementById('memMoves').textContent = '0';
      document.getElementById('memMatches').textContent = '0';
      memBoard.innerHTML = '';
      deck.forEach((sym) => {
        const card = document.createElement('button');
        card.type = 'button'; card.className = 'mem-card'; card.dataset.sym = sym; card.textContent = '?';
        card.addEventListener('click', () => {
          if (lock || card.classList.contains('flipped') || card.classList.contains('matched')) return;
          card.classList.add('flipped'); card.textContent = sym; flipped.push(card);
          if (flipped.length === 2) {
            moves++; document.getElementById('memMoves').textContent = String(moves); lock = true;
            const [a, b] = flipped;
            if (a.dataset.sym === b.dataset.sym) {
              a.classList.add('matched'); b.classList.add('matched');
              matches++; document.getElementById('memMatches').textContent = String(matches);
              flipped = []; lock = false;
              if (matches === symbols.length && window.triggerFestiveConfetti) {
                window.triggerFestiveConfetti();
                if (window.showToast) window.showToast(`You won in ${moves} moves! 🎄`);
              }
            } else {
              setTimeout(() => { a.classList.remove('flipped'); b.classList.remove('flipped'); a.textContent = '?'; b.textContent = '?'; flipped = []; lock = false; }, 650);
            }
          }
        });
        memBoard.appendChild(card);
      });
    }
    initMemory();
    document.getElementById('restartMemoryBtn')?.addEventListener('click', initMemory);
  }

  // GAME 5: CHRISTMAS TRIVIA QUIZ
  const startQuizBtn = document.getElementById('startQuizBtn');
  const quizContainer = document.getElementById('quizContainer');
  if (startQuizBtn && quizContainer) {
    startQuizBtn.addEventListener('click', async () => {
      const res = await fetch('/api/get-quiz.php');
      const data = await res.json();
      if (!data.ok || !data.questions.length) return;
      const qs = data.questions;
      let idx = 0, score = 0;

      function renderQ() {
        if (idx >= qs.length) {
          const shareText = `❓ I scored ${score}/${qs.length} on the Christmas 2026 Trivia Quiz! 🎄 Beat my score: ${window.location.origin}/`;
          quizContainer.innerHTML = `<h3 style="color:#F5C542;">🎉 Score: ${score} / ${qs.length}</h3>
            <div style="display:flex;gap:8px;justify-content:center;flex-wrap:wrap;margin-top:10px;">
              <button type="button" class="btn btn-gold btn-sm" id="shareQuizScore">📲 Share on WhatsApp</button>
              <button type="button" class="btn btn-outline-light btn-sm" id="replayQuizBtn">Play Again</button>
            </div>`;
          document.getElementById('shareQuizScore').onclick = () => window.shareContent({ platform: 'whatsapp', text: shareText, url: '', entityType: 'quiz', entityId: 'trivia' });
          document.getElementById('replayQuizBtn').onclick = () => { idx = 0; score = 0; renderQ(); };
          if (window.triggerFestiveConfetti) window.triggerFestiveConfetti();
          return;
        }
        const q = qs[idx];
        quizContainer.innerHTML = `<p style="font-weight:700;margin-bottom:10px;">Q${idx + 1}/${qs.length}: ${q.question}</p>
          <div class="quiz-options">
            ${['A', 'B', 'C', 'D'].map(opt => `<button type="button" class="quiz-opt-btn" data-opt="${opt}">${opt}. ${q['option_' + opt.toLowerCase()]}</button>`).join('')}
          </div>`;
        quizContainer.querySelectorAll('.quiz-opt-btn').forEach(btn => {
          btn.addEventListener('click', () => {
            if (btn.dataset.opt === q.correct_option) { score++; btn.classList.add('correct'); }
            else btn.classList.add('wrong');
            quizContainer.querySelectorAll('.quiz-opt-btn').forEach(b => b.disabled = true);
            setTimeout(() => { idx++; renderQ(); }, 700);
          });
        });
      }
      renderQ();
    });
  }
})();
