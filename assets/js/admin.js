(() => {
  'use strict';
  const passwordToggle = document.querySelector('.password-toggle');
  passwordToggle?.addEventListener('click', () => {
    const input = document.querySelector('#login-password');
    const visible = input.type === 'password';
    input.type = visible ? 'text' : 'password';
    passwordToggle.textContent = visible ? 'Hide' : 'Show';
    passwordToggle.setAttribute('aria-pressed', String(visible));
  });

  const rowsContainer = document.querySelector('#product-rows');
  if (rowsContainer) {
    const rows = [...rowsContainer.querySelectorAll('[data-product-row]')];
    const search = document.querySelector('#product-search');
    const category = document.querySelector('#category-filter');
    const sort = document.querySelector('#sort-products');
    const previous = document.querySelector('#previous-page');
    const next = document.querySelector('#next-page');
    const pageSize = 8;
    let page = 1;
    function render(reset = false) {
      if (reset) page = 1;
      const query = search.value.toLocaleLowerCase().trim();
      const filtered = rows.filter(row => (!query || row.dataset.search.includes(query)) && (!category.value || row.dataset.category === category.value));
      if (sort.value !== 'default') filtered.sort((a, b) => a.dataset.name.localeCompare(b.dataset.name) * (sort.value === 'za' ? -1 : 1));
      const pages = Math.max(1, Math.ceil(filtered.length / pageSize));
      page = Math.min(page, pages);
      rows.forEach(row => { row.hidden = true; });
      const start = (page - 1) * pageSize;
      filtered.slice(start, start + pageSize).forEach(row => { row.hidden = false; rowsContainer.append(row); });
      document.querySelector('#results-count').textContent = filtered.length ? `Showing ${start + 1}–${Math.min(start + pageSize, filtered.length)} of ${filtered.length} products` : 'No matching products';
      document.querySelector('#page-number').textContent = `Page ${page} of ${pages}`;
      document.querySelector('#no-results').hidden = filtered.length > 0;
      document.querySelector('.table-scroll').hidden = !filtered.length;
      previous.disabled = page <= 1;
      next.disabled = page >= pages;
    }
    search.addEventListener('input', () => render(true));
    category.addEventListener('change', () => render(true));
    sort.addEventListener('change', () => render(true));
    previous.addEventListener('click', () => { page--; render(); });
    next.addEventListener('click', () => { page++; render(); });
    document.querySelector('#clear-filters')?.addEventListener('click', () => { search.value = ''; category.value = ''; sort.value = 'default'; render(true); search.focus(); });
    render();
  }

  const dialog = document.querySelector('#delete-dialog');
  document.querySelectorAll('.delete-product').forEach(button => button.addEventListener('click', () => {
    document.querySelector('#delete-index').value = button.dataset.index;
    document.querySelector('#delete-name').textContent = button.dataset.name;
    dialog.showModal();
    document.querySelector('#cancel-delete').focus();
  }));
  document.querySelector('#cancel-delete')?.addEventListener('click', () => dialog.close());
  dialog?.addEventListener('click', event => { if (event.target === dialog) dialog.close(); });

  document.querySelectorAll('[data-list-actions]').forEach(actions => {
    actions.addEventListener('submit', event => {
      const name = event.submitter?.dataset.deleteName;
      if (name && !window.confirm(`Delete “${name}” from the website?`)) event.preventDefault();
    });
  });

  const form = document.querySelector('#product-form, #service-form');
  if (!form) return;
  let dirty = false;
  let coverUrl;
  let galleryUrls = [];
  form.addEventListener('input', () => { dirty = true; });
  form.addEventListener('change', () => { dirty = true; });
  window.addEventListener('beforeunload', event => { if (dirty) { event.preventDefault(); event.returnValue = ''; } });
  form.addEventListener('submit', () => { dirty = false; const button = form.querySelector('[type="submit"]'); button.disabled = true; button.textContent = 'Saving…'; });
  const cover = document.querySelector('#cover-input');
  const zone = document.querySelector('#cover-zone');
  cover.addEventListener('change', () => {
    const file = cover.files[0];
    if (!file) return;
    if (coverUrl) URL.revokeObjectURL(coverUrl);
    coverUrl = URL.createObjectURL(file);
    const preview = document.querySelector('#cover-preview');
    preview.src = coverUrl;
    preview.hidden = false;
    zone.querySelector('.upload-prompt').hidden = true;
    document.querySelector('#cover-filename').textContent = file.name;
  });
  ['dragenter', 'dragover'].forEach(name => zone.addEventListener(name, () => zone.classList.add('dragover')));
  ['dragleave', 'drop'].forEach(name => zone.addEventListener(name, () => zone.classList.remove('dragover')));
  document.querySelector('#gallery-input')?.addEventListener('change', event => {
    galleryUrls.forEach(url => URL.revokeObjectURL(url));
    galleryUrls = [];
    const previews = document.querySelector('#gallery-previews');
    previews.replaceChildren();
    for (const file of event.target.files) {
      const image = document.createElement('img');
      const url = URL.createObjectURL(file);
      galleryUrls.push(url);
      image.src = url;
      image.alt = file.name;
      previews.append(image);
    }
  });
})();
