(() => {
  const serviceCards = [...document.querySelectorAll('.services-section .service-card')];
  if (serviceCards.length && !window.matchMedia('(prefers-reduced-motion: reduce)').matches && window.gsap && window.ScrollTrigger) {
    gsap.registerPlugin(ScrollTrigger);
    gsap.set(serviceCards, { autoAlpha: 0, y: 30 });
    serviceCards.forEach((card, index) => gsap.to(card, {
      autoAlpha: 1, y: 0, duration: 2, ease: 'power2.out',
      scrollTrigger: { trigger: card, start: 'top 88%', once: true },
      delay: (index % 3) * 0.12
    }));
  } else {
    serviceCards.forEach(card => { card.style.opacity = '1'; card.style.visibility = 'visible'; card.style.transform = 'none'; });
  }

  const brandSection = document.querySelector('.brand-feature-section');
  if (brandSection && window.gsap && window.ScrollTrigger && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    gsap.registerPlugin(ScrollTrigger);
    const brandHeading = brandSection.querySelector('.brand-feature-heading');
    const brandItems = brandSection.querySelectorAll('.brand-feature-card, .brand-feature-more > div > span, .brand-service-card');
    if (brandHeading) gsap.from(brandHeading, { y: 28, autoAlpha: 0, duration: .8, ease: 'power2.out', scrollTrigger: { trigger: brandHeading, start: 'top 88%', once: true } });
    if (brandItems.length) gsap.from(brandItems, { y: 30, autoAlpha: 0, duration: .8, stagger: .12, ease: 'power2.out', scrollTrigger: { trigger: brandSection.querySelector('.brand-feature-grid'), start: 'top 88%', once: true } });
  }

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
    if (event.key === 'Escape' && mobileNav && !mobileNav.hidden) setMenuOpen(false);
  });

  const slides = [...document.querySelectorAll('.hero-slide')];
  const indicators = [...document.querySelectorAll('.hero-indicators span')];
  let activeSlide = Math.max(0, slides.findIndex(slide => slide.classList.contains('is-active')));
  const showSlide = index => {
    activeSlide = index;
    slides.forEach((slide, i) => slide.classList.toggle('is-active', i === index));
    indicators.forEach((dot, i) => dot.classList.toggle('active', i === index));
  };
  if (slides.length > 1 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    window.setInterval(() => {
      showSlide((activeSlide + 1) % slides.length);
    }, 3500);
  }
  indicators.forEach((indicator, index) => indicator.addEventListener('click', () => showSlide(index)));

  document.querySelectorAll('.faq-item button').forEach(button => button.addEventListener('click', () => {
    const item = button.closest('.faq-item'); const wasOpen = button.getAttribute('aria-expanded') === 'true';
    document.querySelectorAll('.faq-item').forEach(row => {
      row.classList.remove('faq-open'); row.querySelector('button').setAttribute('aria-expanded', 'false');
      row.querySelector('p').hidden = true;
    });
    if (!wasOpen) { item.classList.add('faq-open'); button.setAttribute('aria-expanded', 'true'); item.querySelector('p').hidden = false; }
  }));

  let filter = 'all'; const search = document.querySelector('#catalog-search');
  const matchesFilter = (card, activeFilter) => {
    if (activeFilter === 'all') return true;
    const type = (card.dataset.type || '').toLowerCase();
    const capacity = (card.dataset.capacity || '').toLowerCase();
    const tag = (card.dataset.tag || '').toLowerCase();
    if (activeFilter === 'ro') return type.includes('ro + uv');
    if (activeFilter === '8l') return /\b(8|10|12)\s*l\b/i.test(capacity);
    if (activeFilter === 'commercial') return type.includes('commercial') || capacity.includes('commercial') || capacity.includes('lph') || tag.includes('commercial');
    if (activeFilter === 'spares') return type.includes('softener') || type.includes('membrane') || tag.includes('spare') || tag.includes('water solution');
    return type.includes(activeFilter);
  };
  const updateProducts = () => {
    let count = 0; const query = (search?.value || '').trim().toLowerCase();
    document.querySelectorAll('.product-card').forEach(card => {
      const visible = (card.dataset.name || '').includes(query) && matchesFilter(card, filter);
      card.hidden = !visible; if (visible) count++;
    });
    const empty = document.querySelector('.catalog-empty'); if (empty) empty.hidden = count > 0;
  };
  document.querySelectorAll('[data-filter]').forEach(button => button.addEventListener('click', () => {
    filter = button.dataset.filter;
    document.querySelectorAll('[data-filter]').forEach(item => item.classList.toggle('active', item === button)); updateProducts();
  }));
  search?.addEventListener('input', updateProducts);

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

  document.querySelector('#booking-form')?.addEventListener('submit', event => {
    event.preventDefault(); const data = new FormData(event.currentTarget);
    const msg = `Hello, I would like to book ${data.get('service')}.\nName: ${data.get('name')}\nPhone: ${data.get('phone')}\nDetails: ${data.get('message') || 'Please contact me to confirm a convenient time.'}`;
    const target = (document.body.dataset.whatsapp || '').replace(/\D/g, '');
    const url = target ? `https://wa.me/${target}?text=${encodeURIComponent(msg)}` : document.querySelector('a[href^="tel:"]')?.href;
    if (!url) return;
    const popup = window.open(url, '_blank', 'noopener,noreferrer');
    if (!popup) window.location.href = url;
  });
})();
