(() => {
  'use strict';
  const navToggle = document.querySelector('.admin-nav-toggle');
  if (navToggle) {
    const sidebar = navToggle.closest('.sidebar');
<<<<<<< HEAD
    const nav = sidebar.querySelector('#admin-navigation');
=======
>>>>>>> 9861323a9f524b1dc3f4d0dfb48e77c468f340aa
    sidebar.setAttribute('data-nav-ready', '');
    const setMenu = open => {
      sidebar.toggleAttribute('data-nav-open', open);
      navToggle.setAttribute('aria-expanded', String(open));
    };
    navToggle.addEventListener('click', () => setMenu(!sidebar.hasAttribute('data-nav-open')));
<<<<<<< HEAD
    nav.addEventListener('click', event => {
      if (event.target.closest('a')) setMenu(false);
    });
    document.addEventListener('click', event => {
      if (!sidebar.contains(event.target)) setMenu(false);
    });
    document.addEventListener('keydown', event => {
=======
    sidebar.addEventListener('keydown', event => {
>>>>>>> 9861323a9f524b1dc3f4d0dfb48e77c468f340aa
      if (event.key === 'Escape' && sidebar.hasAttribute('data-nav-open')) {
        setMenu(false);
        navToggle.focus();
      }
    });
<<<<<<< HEAD
    window.matchMedia('(max-width: 850px)').addEventListener('change', () => setMenu(false));
=======
>>>>>>> 9861323a9f524b1dc3f4d0dfb48e77c468f340aa
  }
  const passwordToggle = document.querySelector('.password-toggle');
  passwordToggle?.addEventListener('click', () => {
    const input = document.querySelector('#login-password');
    const visible = input.type === 'password';
    input.type = visible ? 'text' : 'password';
    passwordToggle.textContent = visible ? 'Hide' : 'Show';
    passwordToggle.setAttribute('aria-pressed', String(visible));
  });
  document.addEventListener('invalid', event => {
    const panel = event.target.closest('details:not([open])');
    if (panel) panel.open = true;
  }, true);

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
      const filtered = rows.filter(row => (!query || row.dataset.search.toLocaleLowerCase().includes(query)) && (!category.value || row.dataset.category === category.value));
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
  const coverPreview = document.querySelector('#cover-preview');
  const originalCover = coverPreview.getAttribute('src');
  const coverHint = document.querySelector('#cover-filename');
  const originalHint = coverHint.textContent;
  cover.addEventListener('change', () => {
    const file = cover.files[0];
    if (coverUrl) URL.revokeObjectURL(coverUrl);
    coverUrl = file ? URL.createObjectURL(file) : undefined;
    const source = coverUrl || originalCover;
    if (source) coverPreview.src = source;
    else coverPreview.removeAttribute('src');
    coverPreview.hidden = !source;
    zone.querySelector('.upload-prompt').hidden = Boolean(source);
    coverHint.textContent = file ? file.name : originalHint;
  });
  ['dragenter', 'dragover'].forEach(name => zone.addEventListener(name, () => zone.classList.add('dragover')));
  ['dragleave', 'drop'].forEach(name => zone.addEventListener(name, () => zone.classList.remove('dragover')));
  const gallery = document.querySelector('#gallery-input');
  if (!gallery) return;
  const galleryLimit = Number(form.dataset.galleryLimit);
  const galleryCount = document.querySelector('#gallery-count');
  function updateGallery() {
    const kept = form.querySelectorAll('[name="keep_images[]"]:checked').length;
    const selected = gallery.files.length;
    const available = galleryLimit - kept;
    const invalid = selected > available;
    const message = invalid
      ? 'Keep or select up to ' + galleryLimit + ' gallery photos in total.'
      : (kept + selected) + ' of ' + galleryLimit + ' gallery photo slots in use.';
    galleryCount.textContent = message;
    galleryCount.classList.toggle('is-invalid', invalid);
    gallery.setCustomValidity(invalid ? message : '');
    galleryUrls.forEach(url => URL.revokeObjectURL(url));
    galleryUrls = [];
    const previews = document.querySelector('#gallery-previews');
    previews.replaceChildren();
    for (const file of [...gallery.files].slice(0, Math.max(available, 0))) {
      const image = document.createElement('img');
      const url = URL.createObjectURL(file);
      galleryUrls.push(url);
      image.src = url;
      image.alt = file.name;
      previews.append(image);
    }
  }
  gallery.addEventListener('change', updateGallery);
  form.querySelectorAll('[name="keep_images[]"]').forEach(box => box.addEventListener('change', updateGallery));
  updateGallery();
})();
