(function () {
  window.trackShareEvent = function (entityType, entityId, platform, refToken) {
    fetch('/api/track-share.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ entity_type: entityType, entity_id: String(entityId || '0'), platform, ref_token: refToken || '' })
    }).catch(() => {});
  };

  window.shareContent = function ({ platform, text, url, media, entityType, entityId, refToken }) {
    const encText = encodeURIComponent(text || 'Merry Christmas 2026!');
    const encUrl = encodeURIComponent(url || window.location.href);
    const encMedia = encodeURIComponent(media || '');

    window.trackShareEvent(entityType || 'page', entityId || '0', platform, refToken || '');

    if (platform === 'native' && navigator.share) {
      navigator.share({ title: 'Merry Christmas 2026!', text, url }).catch(() => {});
      return;
    }
    let target = '';
    if (platform === 'whatsapp') target = `https://api.whatsapp.com/send?text=${encodeURIComponent((text || '') + ' ' + (url || ''))}`;
    else if (platform === 'facebook') target = `https://www.facebook.com/sharer/sharer.php?u=${encUrl}&quote=${encText}`;
    else if (platform === 'telegram') target = `https://t.me/share/url?url=${encUrl}&text=${encText}`;
    else if (platform === 'x') target = `https://twitter.com/intent/tweet?text=${encText}&url=${encUrl}`;
    else if (platform === 'pinterest') target = `https://pinterest.com/pin/create/button/?url=${encUrl}&media=${encMedia}&description=${encText}`;
    else {
      if (navigator.clipboard) navigator.clipboard.writeText((text || '') + ' ' + (url || ''));
      if (window.showToast) window.showToast('Link copied for sharing!');
      return;
    }
    window.open(target, '_blank', 'noopener,noreferrer,width=640,height=540');
  };

  document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-platform]');
    if (!btn) return;
    window.shareContent({
      platform: btn.dataset.platform,
      text: btn.dataset.text || '',
      url: btn.dataset.url || window.location.href,
      media: btn.dataset.media || '',
      entityType: btn.dataset.entityType || 'page',
      entityId: btn.dataset.entityId || '0',
      refToken: btn.dataset.ref || ''
    });
  });
})();
