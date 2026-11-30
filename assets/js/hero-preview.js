(() => {
  'use strict';
  const root = document.querySelector('#home.hero-custom');
  if (!root || parent === window) return;
  const node = (tag, text) => { const result = document.createElement(tag); if (text !== undefined) result.textContent = text; return result; };
  const list = value => Array.isArray(value) ? value : [];
  const choice = (value, allowed, fallback) => allowed.includes(value) ? value : fallback;
  const safeLink = value => typeof value === 'string' && /^(https?:\/\/|tel:|mailto:|\/(?!\/)|#)/i.test(value) ? value : '#';
  function update(hero) {
    root.querySelectorAll('[data-hero-text]').forEach(item => { item.textContent = String(hero[item.dataset.heroText] ?? ''); });
    for (const key of ['kicker', 'description']) root.querySelector(`[data-hero-text="${key}"]`).hidden = !hero[key];
    root.querySelector('.hero-title-second').hidden = !hero.accent;
    root.querySelector('.hero-ctas').hidden = !hero.show_primary && !hero.show_secondary;
    root.querySelectorAll('[data-hero-show]').forEach(item => { item.hidden = !hero[item.dataset.heroShow]; });
    root.querySelectorAll('[data-hero-button]').forEach(item => { const key = item.dataset.heroButton; item.hidden = !hero[`show_${key}`]; item.href = safeLink(hero[`${key}_url`]); });
    const trust = root.querySelector('.hero-trust'); trust.replaceChildren(...list(hero.trust).slice(0, 10).map(text => node('span', `✓ ${text}`)));
    trust.hidden = !trust.childElementCount;
    const avatars = root.querySelector('.avatar-stack'); avatars.replaceChildren(...list(hero.avatars).slice(0, 5).map(text => node('span', text)));
    if (avatars.childElementCount) avatars.append(node('b', '+'));
    root.querySelector('.hero-stars').textContent = '★'.repeat(Math.max(0, Math.min(5, Number(hero.stars) || 0)));
    const slides = root.querySelector('.hero-slides'), indicators = root.querySelector('.hero-indicators'); slides.replaceChildren(); indicators.replaceChildren();
    list(hero.images).slice(0, 12).forEach((url, index) => {
      const slide = node('div'); slide.className = `hero-slide ${index === 0 ? 'is-active' : ''}`;
      slide.style.backgroundImage = `url(${JSON.stringify(String(url))})`; slides.append(slide);
      const button = node('button'); button.type = 'button'; button.className = index === 0 ? 'active' : ''; button.setAttribute('aria-label', `Background ${index + 1}`); indicators.append(button);
    });
    indicators.hidden = !hero.show_indicators || slides.children.length < 2;
    const stats = root.querySelector('.hero-metrics'); stats.replaceChildren();
    list(hero.stats).slice(0, 8).forEach(stat => {
      const row = node('div');
      const icon = choice(stat.icon, ['award', 'users', 'layers', 'service', 'drop', 'check'], 'award');
      row.append(root.querySelector(`[data-hero-icon="${icon}"]`).content.cloneNode(true), node('b', stat.value), node('small', stat.label));
      stats.append(row);
    });
    stats.hidden = !hero.show_stats || !stats.children.length;
    for (const key of ['background_color', 'overlay_color', 'text_color', 'accent_color', 'button_color', 'button_text', 'secondary_color']) if (/^#[a-f\d]{6}$/i.test(hero[key])) root.style.setProperty(`--hero-${key.replaceAll('_', '-')}`, hero[key]);
    for (const key of ['title_size', 'mobile_title_size', 'height', 'mobile_height', 'copy_width']) if (Number.isFinite(Number(hero[key]))) root.style.setProperty(`--hero-${key.replaceAll('_', '-')}`, `${Number(hero[key])}px`);
    root.style.setProperty('--hero-overlay-opacity', Math.max(0, Math.min(95, hero.overlay_opacity)) / 100);
    const alignments = {left: 'flex-start', center: 'center', right: 'flex-end'};
    for (const prefix of ['', 'mobile_']) {
      const alignment = choice(hero[`${prefix}alignment`], Object.keys(alignments), 'center');
      root.style.setProperty(`--hero-${prefix.replace('_', '-')}align`, alignment);
      root.style.setProperty(`--hero-${prefix.replace('_', '-')}justify`, alignments[alignment]);
    }
    const positions = ['center center', 'center top', 'center bottom', 'left center', 'right center'];
    root.style.setProperty('--hero-position', choice(hero.position, positions, 'center center'));
    root.style.setProperty('--hero-mobile-position', choice(hero.mobile_position, positions, 'center center'));
    root.style.setProperty('--hero-font', choice(hero.font, ['Cinzel', 'Inter', 'Georgia', 'Arial'], 'Cinzel'));
    root.style.setProperty('--hero-case', hero.text_case === 'none' ? 'none' : 'uppercase');
    root.style.setProperty('--hero-stat-columns', Math.max(1, Math.min(4, stats.children.length)));
    root.dataset.autoplay = hero.autoplay ? '1' : '0';
    root.dataset.interval = Math.max(2000, Math.min(30000, Number(hero.interval) * 1000 || 4000));
    document.dispatchEvent(new Event('hero:updated'));
  }
  document.addEventListener('click', event => { if (event.target.closest('a')) event.preventDefault(); });
  window.addEventListener('message', event => {
    if (event.origin !== location.origin || event.source !== parent || event.data?.type !== 'hero-preview-update' || !event.data.hero) return;
    update(event.data.hero);
  });
  new ResizeObserver(() => parent.postMessage({type: 'hero-preview-size', height: Math.ceil(root.getBoundingClientRect().height)}, location.origin)).observe(root);
  parent.postMessage({type: 'hero-preview-ready'}, location.origin);
})();
