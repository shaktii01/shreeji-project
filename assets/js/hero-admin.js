(() => {
  'use strict';
  const form = document.querySelector('#hero-form');
  if (!form) return;
  const initial = JSON.parse(document.querySelector('#hero-editor-state').textContent);
  const frame = document.querySelector('#hero-preview');
  const stage = document.querySelector('#hero-preview-stage');
  const stats = document.querySelector('#hero-stats-list');
  let dirty = false, timer, width = 1440, newImages = [], measuredHeight = 0;
  const booleans = ['enabled', 'show_badge', 'show_primary', 'show_secondary', 'show_proof', 'show_stats', 'show_indicators', 'autoplay'];
  const numbers = ['stars', 'interval', 'overlay_opacity', 'title_size', 'mobile_title_size', 'height', 'mobile_height', 'copy_width'];
  const renumber = () => stats.querySelectorAll('.hero-stat-row').forEach((row, i) => row.querySelectorAll('[data-stat-field]').forEach(input => { input.name = `stats[${i}][${input.dataset.statField}]`; }));
  function value() {
    renumber();
    const result = {...initial};
    for (const [key, item] of new FormData(form)) if (typeof item === 'string' && !key.includes('[') && !['csrf', 'action', 'hero_version'].includes(key)) result[key] = item;
    booleans.forEach(key => { result[key] = form.elements.namedItem(key).checked; });
    numbers.forEach(key => { result[key] = Number(form.elements.namedItem(key).value); });
    ['trust', 'avatars'].forEach(key => { result[key] = form.elements.namedItem(key).value.split(/\r?\n/).map(text => text.trim()).filter(Boolean); });
    result.stats = [...stats.querySelectorAll('.hero-stat-row')].map(row => Object.fromEntries([...row.querySelectorAll('[data-stat-field]')].map(input => [input.dataset.statField, input.value]))).filter(row => row.value || row.label);
    result.images = [...form.querySelectorAll('[name="keep_hero_images[]"]:checked')].map(input => input.dataset.url).concat(newImages);
    return result;
  }
  function resize(state = value()) {
    const scale = stage.clientWidth / width;
    const height = Math.max(measuredHeight, width === 390 ? state.mobile_height : state.height);
    frame.style.width = `${width}px`;
    frame.style.height = `${Math.max(height, 400)}px`;
    frame.style.transform = `scale(${scale})`;
    stage.style.height = `${Math.max(height, 400) * scale}px`;
  }
  function preview() {
    const state = value();
    document.querySelector('#overlay-output').value = `${state.overlay_opacity}%`;
    frame.contentWindow?.postMessage({type: 'hero-preview-update', hero: state}, location.origin);
    resize(state);
  }
  function changed() {
    dirty = true;
    document.querySelector('#hero-preview-status').textContent = 'Preview · Unsaved changes';
    document.querySelector('#hero-save-status').textContent = 'You have unpublished changes.';
    clearTimeout(timer); timer = setTimeout(preview, 90);
  }
  form.addEventListener('input', changed);
  form.addEventListener('change', changed);
  form.addEventListener('click', event => {
    const up = event.target.closest('.hero-up'), down = event.target.closest('.hero-down'), remove = event.target.closest('.hero-remove');
    const button = up || down || remove;
    if (!button) return;
    const row = button.closest('.hero-stat-row,.hero-image-row');
    if (up && row.previousElementSibling) row.previousElementSibling.before(row);
    if (down && row.nextElementSibling) row.nextElementSibling.after(row);
    if (remove) row.remove();
    renumber(); changed();
  });
  document.querySelector('#add-hero-stat').addEventListener('click', () => {
    if (stats.children.length >= 8) return;
    stats.append(document.querySelector('#hero-stat-template').content.cloneNode(true));
    renumber(); changed();
  });
  document.querySelector('#hero-images-input').addEventListener('change', event => {
    newImages.forEach(url => URL.revokeObjectURL(url));
    newImages = [...event.target.files].map(file => URL.createObjectURL(file));
    const previews = document.querySelector('#hero-new-images'); previews.replaceChildren();
    newImages.forEach((url, i) => { const image = document.createElement('img'); image.src = url; image.alt = `New background ${i + 1}`; previews.append(image); });
    changed();
  });
  document.querySelectorAll('[data-preview-width]').forEach(button => button.addEventListener('click', () => {
    width = Number(button.dataset.previewWidth);
    measuredHeight = 0;
    document.querySelectorAll('[data-preview-width]').forEach(item => { item.classList.toggle('active', item === button); item.setAttribute('aria-pressed', String(item === button)); });
    resize();
  }));
  window.addEventListener('message', event => {
    if (event.origin !== location.origin || event.source !== frame.contentWindow) return;
    if (event.data?.type === 'hero-preview-ready') preview();
    if (event.data?.type === 'hero-preview-size' && Number.isFinite(event.data.height)) { measuredHeight = Math.max(0, Math.min(3000, event.data.height)); resize(); }
  });
  frame.addEventListener('load', preview);
  new ResizeObserver(() => resize()).observe(stage);
  form.addEventListener('submit', () => { renumber(); dirty = false; const button = form.querySelector('[type="submit"]'); button.disabled = true; button.textContent = 'Saving hero…'; });
  window.addEventListener('beforeunload', event => { if (dirty) { event.preventDefault(); event.returnValue = ''; } });
  preview();
})();
