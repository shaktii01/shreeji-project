(() => {
  const homeHero = document.querySelector('.hero-carousel');
  if (homeHero && 'IntersectionObserver' in window) {
    const heroObserver = new IntersectionObserver(([entry]) => {
      document.body.classList.toggle('home-hero-visible', entry.isIntersecting);
    }, { threshold: 0.12 });
    heroObserver.observe(homeHero);
  }

  const menuButton = document.querySelector('.menu-toggle');
  const mobileNav = document.querySelector('.mobile-nav');
  const setMenuOpen = open => {
    if (!menuButton || !mobileNav) return;
    menuButton.setAttribute('aria-expanded', String(open));
    menuButton.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    menuButton.textContent = open ? '✕' : '☰';
    mobileNav.hidden = !open;
  };
  menuButton?.addEventListener('click', () => {
    setMenuOpen(menuButton.getAttribute('aria-expanded') !== 'true');
  });
  mobileNav?.querySelectorAll('a').forEach(link => link.addEventListener('click', () => setMenuOpen(false)));
  document.addEventListener('click', event => {
    if (mobileNav && !mobileNav.hidden && !event.target.closest('.site-header')) setMenuOpen(false);
  });
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && mobileNav && !mobileNav.hidden) {
      setMenuOpen(false);
      menuButton.focus();
    }
  });
  window.matchMedia('(max-width: 1060px)').addEventListener('change', () => setMenuOpen(false));

  let slides = [...document.querySelectorAll('.hero-slide')];
  let indicators = [...document.querySelectorAll('.hero-indicators button')];
  let heroTimer;
  let activeSlide = Math.max(0, slides.findIndex(slide => slide.classList.contains('is-active')));
  const showSlide = index => {
    activeSlide = index;
    slides.forEach((slide, i) => slide.classList.toggle('is-active', i === index));
    indicators.forEach((dot, i) => dot.classList.toggle('active', i === index));
    indicators.forEach((dot, i) => dot.setAttribute('aria-pressed', String(i === index)));
  };
  const configureHero = () => {
    clearInterval(heroTimer);
    slides = [...document.querySelectorAll('.hero-slide')];
    indicators = [...document.querySelectorAll('.hero-indicators button')];
    showSlide(0);
    if (slides.length > 1 && homeHero?.dataset.autoplay !== '0' && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      const interval = Math.max(2000, Math.min(30000, Number(homeHero?.dataset.interval) || 4000));
      heroTimer = window.setInterval(() => showSlide((activeSlide + 1) % slides.length), interval);
    }
    indicators.forEach((indicator, index) => { indicator.onclick = () => showSlide(index); });
  };
  configureHero();
  document.addEventListener('hero:updated', configureHero);

  document.querySelectorAll('.faq-item button').forEach(button => button.addEventListener('click', () => {
    const item = button.closest('.faq-item'); const wasOpen = button.getAttribute('aria-expanded') === 'true';
    document.querySelectorAll('.faq-item').forEach(row => {
      row.classList.remove('faq-open'); row.querySelector('button').setAttribute('aria-expanded', 'false');
      row.querySelector('p').hidden = true;
    });
    if (!wasOpen) { item.classList.add('faq-open'); button.setAttribute('aria-expanded', 'true'); item.querySelector('p').hidden = false; }
  }));

  const search = document.querySelector('#catalog-search');
  if (search) {
    const catalog = search.closest('.catalog-section');
    const cards = [...catalog.querySelectorAll('.product-card')];
    const filters = [...catalog.querySelectorAll('[data-filter]')];
    const results = catalog.querySelector('.catalog-result-count');
    const empty = catalog.querySelector('.catalog-empty');
    const normalize = value => value.normalize('NFKC').toLocaleLowerCase().replace(/\s+/g, ' ').trim();
    let filter = 'all';
    let activeCategory = '';

    const matchesFilter = card => {
      const type = normalize(card.dataset.type);
      const capacity = normalize(card.dataset.capacity);
      const tag = normalize(card.dataset.tag);
      if (filter === 'category') return type === normalize(activeCategory);
      if (filter === 'ro') return /\bro\b/.test(type) && /\buv\b/.test(type);
      if (filter === '8l') {
        const litres = capacity.matchAll(/\b(\d+(?:[.,]\d+)?)\s*(?:l|ltr|lit(?:er|re))s?\b(?!\s*(?:\/|per\b))/g);
        return [...litres].some(match => Number(match[1].replace(',', '.')) >= 8);
      }
      if (filter === 'commercial') return /commercial|(?:^|[^a-z])lph\b/.test(`${type} ${capacity} ${tag}`);
      if (filter === 'spares') return /softener|membrane|\b(?:spares?|cartridges?|replacement filters?)\b|water solution/.test(`${type} ${tag}`);
      return true;
    };

    const updateProducts = () => {
      const query = normalize(search.value);
      let count = 0;
      cards.forEach(card => {
        card.hidden = !normalize(card.dataset.name).includes(query) || !matchesFilter(card);
        if (!card.hidden) count++;
      });
      results.textContent = `${count} ${count === 1 ? 'product' : 'products'}`;
      empty.hidden = count > 0;
    };

    const setFilter = button => {
      filter = button.dataset.filter;
      activeCategory = button.dataset.category || '';
      filters.forEach(item => {
        item.classList.toggle('active', item === button);
        item.setAttribute('aria-pressed', String(item === button));
      });
      updateProducts();
    };

    filters.forEach(button => button.addEventListener('click', () => setFilter(button)));
    search.addEventListener('input', updateProducts);
    catalog.querySelector('#catalog-clear').addEventListener('click', () => {
      search.value = '';
      setFilter(filters[0]);
      search.focus();
    });
    window.addEventListener('pageshow', updateProducts);
  }

  document.querySelectorAll('[data-gallery]').forEach(gallery => {
    const mainImg = gallery.querySelector('#product-main-image');
    const counter = gallery.querySelector('#gallery-counter');
    const thumbs = [...gallery.querySelectorAll('.product-thumb')];
    if (!mainImg || !thumbs.length) return;
    let current = 0;
    const selectPhoto = index => {
      current = (index + thumbs.length) % thumbs.length;
      const thumb = thumbs[current];
      mainImg.src = thumb.dataset.src || mainImg.src;
      mainImg.alt = thumb.dataset.alt || mainImg.alt;
      thumbs.forEach((btn, i) => {
        const active = i === current;
        btn.classList.toggle('is-active', active);
        btn.setAttribute('aria-selected', String(active));
      });
      if (counter) counter.textContent = `${current + 1} / ${thumbs.length}`;
    };
    thumbs.forEach((thumb, i) => thumb.addEventListener('click', () => selectPhoto(i)));
    gallery.querySelector('.gallery-prev')?.addEventListener('click', () => selectPhoto(current - 1));
    gallery.querySelector('.gallery-next')?.addEventListener('click', () => selectPhoto(current + 1));
  });

  const areasSection = document.querySelector('[data-areas-section]');
  if (areasSection) {
    const chips = [...areasSection.querySelectorAll('.area-chip')];
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    chips.forEach(chip => {
      chip.addEventListener('mousemove', event => {
        const rect = chip.getBoundingClientRect();
        chip.style.setProperty('--mx', `${event.clientX - rect.left}px`);
        chip.style.setProperty('--my', `${event.clientY - rect.top}px`);
      });
    });
    if (!reducedMotion && window.gsap && window.ScrollTrigger && chips.length) {
      gsap.registerPlugin(ScrollTrigger);
      gsap.from(areasSection.querySelector('.areas-heading'), {
        y: 22, autoAlpha: 0, duration: 0.75, ease: 'power2.out',
        scrollTrigger: { trigger: areasSection, start: 'top 84%', once: true }
      });
      gsap.from(chips, {
        y: 18, autoAlpha: 0, duration: 0.55, stagger: 0.04, ease: 'power2.out',
        scrollTrigger: { trigger: areasSection.querySelector('.area-chips'), start: 'top 88%', once: true }
      });
    }
  }

  const reviewsCarousel = document.querySelector('[data-reviews-carousel]');
  if (reviewsCarousel) {
    const track = reviewsCarousel.querySelector('#review-track');
    const cards = [...reviewsCarousel.querySelectorAll('.review-card')];
    const dots = [...reviewsCarousel.querySelectorAll('.reviews-dot')];
    const prevBtn = reviewsCarousel.querySelector('.reviews-prev');
    const nextBtn = reviewsCarousel.querySelector('.reviews-next');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (track && cards.length) {
      let activeIndex = cards.length > 2 ? 1 : 0;
      let paused = false;

      const visibleCount = () => (window.innerWidth <= 640 ? 1 : window.innerWidth <= 960 ? 2 : 3);

      const renderReviews = index => {
        activeIndex = (index + cards.length) % cards.length;
        const cols = Math.min(visibleCount(), cards.length);
        const start = Math.max(0, Math.min(cards.length - cols, activeIndex - Math.floor(cols / 2)));
        const cardWidth = cards[0].getBoundingClientRect().width;
        const gap = parseFloat(window.getComputedStyle(track).columnGap || window.getComputedStyle(track).gap || '20') || 20;
        track.style.transform = `translate3d(${-start * (cardWidth + gap)}px, 0, 0)`;

        cards.forEach((card, i) => card.classList.toggle('is-active', i === activeIndex));
        dots.forEach((dot, i) => {
          const active = i === activeIndex;
          dot.classList.toggle('is-active', active);
          dot.setAttribute('aria-selected', String(active));
        });
      };

      prevBtn?.addEventListener('click', () => renderReviews(activeIndex - 1));
      nextBtn?.addEventListener('click', () => renderReviews(activeIndex + 1));
      dots.forEach(dot => dot.addEventListener('click', () => renderReviews(Number(dot.dataset.slideTo || 0))));
      cards.forEach((card, i) => card.addEventListener('click', () => renderReviews(i)));
      reviewsCarousel.addEventListener('mouseenter', () => { paused = true; });
      reviewsCarousel.addEventListener('mouseleave', () => { paused = false; });
      window.addEventListener('resize', () => renderReviews(activeIndex));
      renderReviews(activeIndex);

      if (!reducedMotion && cards.length > 1) {
        window.setInterval(() => {
          if (!paused) renderReviews(activeIndex + 1);
        }, 4500);
      }
    }
  }

})();
