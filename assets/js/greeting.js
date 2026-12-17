(function () {
  const STICKERS = {
    tree: '🎄', santa: '🎅', snowflake: '❄️', star: '⭐',
    gift: '🎁', heart: '❤️', bell: '🔔', holly: '🌿'
  };

  function wrapLines(ctx, text, maxWidth) {
    const words = String(text || '').split(/\s+/);
    const lines = [];
    let cur = '';
    for (const w of words) {
      const test = cur ? cur + ' ' + w : w;
      if (ctx.measureText(test).width > maxWidth && cur) {
        lines.push(cur);
        cur = w;
      } else {
        cur = test;
      }
    }
    if (cur) lines.push(cur);
    return lines.slice(0, 7);
  }

  function renderGreetingCanvas(canvas, opts) {
    const ctx = canvas.getContext('2d');
    const W = canvas.width = 800;
    const H = canvas.height = 1000;

    // Background Gradient
    const grad = ctx.createLinearGradient(0, 0, W, H);
    grad.addColorStop(0, opts.bg_primary || '#C62828');
    grad.addColorStop(1, opts.bg_secondary || '#071B33');
    ctx.fillStyle = grad;
    ctx.fillRect(0, 0, W, H);

    // Background style accents
    if (opts.background_style === 'starry' || opts.background_style === 'snowy') {
      ctx.fillStyle = opts.background_style === 'starry' ? 'rgba(245,197,66,0.65)' : 'rgba(255,255,255,0.6)';
      for (let i = 0; i < 48; i++) {
        const x = ((i * 97) % (W - 80)) + 40;
        const y = ((i * 173) % (H - 80)) + 40;
        const r = (i % 4) + 2;
        ctx.beginPath();
        ctx.arc(x, y, r, 0, Math.PI * 2);
        ctx.fill();
      }
    }

    // Golden Border Frame
    ctx.strokeStyle = opts.accent_color || '#F5C542';
    ctx.lineWidth = opts.background_style === 'ornate' ? 8 : 4;
    ctx.strokeRect(36, 36, W - 72, H - 72);
    ctx.strokeStyle = 'rgba(255,255,255,0.35)';
    ctx.lineWidth = 1.5;
    ctx.strokeRect(52, 52, W - 104, H - 104);

    // Top Sticker
    const emoji = STICKERS[opts.sticker] || '🎄';
    ctx.textAlign = 'center';
    ctx.font = '86px serif';
    ctx.fillText(emoji, W / 2, 185);

    // Receiver Salutation
    ctx.fillStyle = opts.accent_color || '#F5C542';
    ctx.font = `700 38px ${opts.font_family || 'Georgia, serif'}`;
    ctx.fillText(`Dear ${opts.receiver_name || 'Friend'},`, W / 2, 285);

    // Main Headline
    ctx.fillStyle = opts.text_color || '#FFFFFF';
    ctx.font = `700 54px ${opts.font_family || 'Georgia, serif'}`;
    ctx.fillText('Merry Christmas 2026!', W / 2, 365);

    // Divider
    ctx.fillStyle = opts.accent_color || '#F5C542';
    ctx.fillRect(W / 2 - 90, 395, 180, 4);

    // Personal Message
    ctx.fillStyle = opts.text_color || '#FFFFFF';
    ctx.font = `400 30px ${opts.font_family || 'Georgia, serif'}`;
    const lines = wrapLines(ctx, opts.custom_message || 'Wishing you love, peace, and endless joy!', W - 170);
    let y = 475;
    for (const line of lines) {
      ctx.fillText(line, W / 2, y);
      y += 46;
    }

    // Sender Signature
    ctx.fillStyle = opts.accent_color || '#F5C542';
    ctx.font = `italic 30px ${opts.font_family || 'Georgia, serif'}`;
    ctx.fillText('With Love,', W / 2, 790);
    ctx.font = `700 42px ${opts.font_family || 'Georgia, serif'}`;
    ctx.fillText(`${opts.sender_name || 'Your Friend'} ❤️`, W / 2, 845);

    // Footer Badge
    ctx.fillStyle = 'rgba(255,255,255,0.75)';
    ctx.font = '600 20px system-ui, sans-serif';
    ctx.fillText(`For My Wonderful ${opts.relationship || 'Friend'} • Christmas 2026`, W / 2, 925);
  }

  // Generator Studio Page
  const studio = document.getElementById('greetingStudio');
  const canvas = document.getElementById('greetingCanvas');
  if (studio && canvas) {
    const templates = JSON.parse(studio.dataset.templates || '[]');
    const tplMap = {};
    templates.forEach(t => { tplMap[t.slug] = t; });

    function currentOpts() {
      const slug = document.getElementById('themeSlug')?.value || 'classic-christmas';
      const tpl = tplMap[slug] || {};
      return {
        sender_name: document.getElementById('senderName')?.value.trim() || 'Pankaj',
        receiver_name: document.getElementById('receiverName')?.value.trim() || 'Rahul',
        relationship: document.getElementById('relationship')?.value || 'Friend',
        theme_slug: slug,
        background_style: document.getElementById('bgStyle')?.value || 'gradient',
        text_animation: document.getElementById('textAnimation')?.value || 'fadeIn',
        sticker: document.getElementById('stickerSelect')?.value || 'tree',
        custom_message: document.getElementById('customMessage')?.value.trim() || '',
        bg_primary: tpl.bg_primary || '#C62828',
        bg_secondary: tpl.bg_secondary || '#071B33',
        accent_color: tpl.accent_color || '#F5C542',
        text_color: tpl.text_color || '#FFFFFF',
        font_family: tpl.font_family || 'Georgia, serif'
      };
    }

    function updatePreview() {
      renderGreetingCanvas(canvas, currentOpts());
    }

    studio.querySelectorAll('input, select, textarea').forEach(el => {
      el.addEventListener('input', updatePreview);
      el.addEventListener('change', updatePreview);
    });
    updatePreview();

    // PNG Download
    document.getElementById('downloadPngBtn')?.addEventListener('click', () => {
      updatePreview();
      const link = document.createElement('a');
      const opts = currentOpts();
      link.download = `christmas-2026-${opts.receiver_name.toLowerCase().replace(/[^a-z0-9]+/g, '-')}.png`;
      link.href = canvas.toDataURL('image/png');
      link.click();
      if (window.showToast) window.showToast('Christmas greeting PNG downloaded!');
    });

    // Save & Generate Shareable URL
    const form = document.getElementById('greetingForm');
    form?.addEventListener('submit', async (e) => {
      e.preventDefault();
      const btn = document.getElementById('generateGreetingBtn');
      btn.disabled = true;
      btn.textContent = 'Creating Greeting...';
      try {
        const res = await fetch('/api/generate-greeting.php', { method: 'POST', body: new FormData(form) });
        const data = await res.json();
        if (!data.ok) {
          if (window.showToast) window.showToast(data.error || 'Could not generate greeting.');
        } else {
          const shareBox = document.getElementById('generatedShareBox');
          const urlInput = document.getElementById('generatedShareUrl');
          const openLink = document.getElementById('openGreetingPageLink');
          urlInput.value = data.share_url;
          openLink.href = data.share_url;
          shareBox.hidden = false;

          const opts = currentOpts();
          const msgText = `Dear ${opts.receiver_name},
Merry Christmas 2026! 🎄
${opts.custom_message}
With Love, ${opts.sender_name} ❤️
Open your special card:`;

          document.getElementById('copyGreetingLinkBtn').onclick = () => {
            navigator.clipboard.writeText(data.share_url).then(() => window.showToast('Greeting link copied!'));
          };
          document.getElementById('copyGreetingTextBtn').onclick = () => {
            navigator.clipboard.writeText(`${msgText} ${data.share_url}`).then(() => window.showToast('Greeting text copied!'));
          };
          document.getElementById('shareGreetingWa').onclick = () => window.shareContent({ platform: 'whatsapp', text: msgText, url: data.share_url, entityType: 'greeting', entityId: data.token, refToken: data.token });
          document.getElementById('shareGreetingFb').onclick = () => window.shareContent({ platform: 'facebook', text: msgText, url: data.share_url, entityType: 'greeting', entityId: data.token, refToken: data.token });
          document.getElementById('nativeShareGreetingBtn').onclick = () => window.shareContent({ platform: 'native', text: msgText, url: data.share_url, entityType: 'greeting', entityId: data.token, refToken: data.token });

          if (window.triggerFestiveConfetti) window.triggerFestiveConfetti();
          if (window.playChristmasBell) window.playChristmasBell();
          if (window.showToast) window.showToast('Shareable greeting link created!');
        }
      } catch (err) {
        if (window.showToast) window.showToast('Network error while creating greeting.');
      } finally {
        btn.disabled = false;
        btn.textContent = '✨ Generate Shareable Greeting';
      }
    });
  }

  // Received Greeting Page PNG Download
  const dlReceived = document.getElementById('downloadReceivedPng');
  if (dlReceived) {
    dlReceived.addEventListener('click', () => {
      const payload = JSON.parse(dlReceived.dataset.greeting || '{}');
      const g = payload.greeting || {};
      const t = payload.template || {};
      const off = document.createElement('canvas');
      renderGreetingCanvas(off, {
        sender_name: g.sender_name,
        receiver_name: g.receiver_name,
        relationship: g.relationship,
        background_style: g.background_style,
        sticker: g.sticker,
        custom_message: g.custom_message,
        bg_primary: t.bg_primary,
        bg_secondary: t.bg_secondary,
        accent_color: t.accent_color,
        text_color: t.text_color,
        font_family: t.font_family
      });
      const a = document.createElement('a');
      a.download = `christmas-2026-for-${(g.receiver_name || 'you').toLowerCase().replace(/[^a-z0-9]+/g, '-')}.png`;
      a.href = off.toDataURL('image/png');
      a.click();
    });
  }
})();
