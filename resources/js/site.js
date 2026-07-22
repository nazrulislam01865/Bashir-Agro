(() => {
  const slides = [...document.querySelectorAll('.hero-slide')];
  let slideIndex = 0;
  let sliderTimer = null;

  const showSlide = (index) => {
    if (!slides.length) return;
    slideIndex = (index + slides.length) % slides.length;
    slides.forEach((slide, i) => slide.classList.toggle('active', i === slideIndex));
  };

  const resetSliderTimer = () => {
    if (sliderTimer) window.clearInterval(sliderTimer);
    if (slides.length > 1) {
      sliderTimer = window.setInterval(() => showSlide(slideIndex + 1), 5200);
    }
  };

  document.querySelector('.slider-prev')?.addEventListener('click', () => {
    showSlide(slideIndex - 1);
    resetSliderTimer();
  });
  document.querySelector('.slider-next')?.addEventListener('click', () => {
    showSlide(slideIndex + 1);
    resetSliderTimer();
  });
  showSlide(0);
  resetSliderTimer();

  document.addEventListener('visibilitychange', () => {
    if (document.hidden && sliderTimer) {
      window.clearInterval(sliderTimer);
      sliderTimer = null;
    } else if (!document.hidden) {
      resetSliderTimer();
    }
  });

  const header = document.getElementById('header');
  const menuBtn = document.getElementById('menuBtn');
  const navLinks = document.getElementById('navLinks');

  const updateHeader = () => header?.classList.toggle('scrolled', window.scrollY > 40);
  window.addEventListener('scroll', updateHeader, { passive: true });
  updateHeader();

  menuBtn?.addEventListener('click', () => navLinks?.classList.toggle('open'));
  document.querySelectorAll('.nav-links a').forEach((link) => {
    link.addEventListener('click', () => navLinks?.classList.remove('open'));
  });

  const revealElements = [...document.querySelectorAll('.reveal')];
  const revealEverything = () => {
    revealElements.forEach((element) => {
      element.classList.remove('reveal-pending');
      element.classList.add('visible');
    });
  };

  const reducedMotion = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
  if ('IntersectionObserver' in window && !reducedMotion) {
    const revealObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.remove('reveal-pending');
        entry.target.classList.add('visible');
        revealObserver.unobserve(entry.target);
      });
    }, { threshold: 0.12 });

    revealElements.forEach((element) => {
      if (element.classList.contains('visible') || element.closest('.hero')) {
        element.classList.add('visible');
        return;
      }
      element.classList.add('reveal-pending');
      revealObserver.observe(element);
    });

    // Safety fallback for embedded PDF browsers, in-app browsers, and delayed observers.
    window.setTimeout(revealEverything, 1800);
  } else {
    revealEverything();
  }

  let counted = false;
  const stats = document.querySelector('.stats');
  const runCounters = () => {
    if (counted) return;
    counted = true;
    document.querySelectorAll('[data-count]').forEach((element) => {
      const target = Number(element.dataset.count);
      if (!Number.isFinite(target)) return;
      let value = 0;
      const step = Math.max(1, Math.ceil(target / 45));
      const timer = window.setInterval(() => {
        value += step;
        if (value >= target) {
          value = target;
          window.clearInterval(timer);
        }
        element.textContent = value + (element.dataset.suffix || '');
      }, 28);
    });
  };

  if (stats && 'IntersectionObserver' in window) {
    const countObserver = new IntersectionObserver((entries) => {
      if (entries[0]?.isIntersecting) {
        runCounters();
        countObserver.disconnect();
      }
    }, { threshold: 0.35 });
    countObserver.observe(stats);
  } else if (stats) {
    runCounters();
  }

  const lightbox = document.getElementById('lightbox');
  if (lightbox) {
    const lightboxImage = lightbox.querySelector('img');
    document.querySelectorAll('.gitem img').forEach((image) => {
      image.addEventListener('click', () => {
        if (lightboxImage) lightboxImage.src = image.src;
        lightbox.classList.add('open');
      });
    });
    lightbox.addEventListener('click', (event) => {
      if (event.target === lightbox || event.target.tagName === 'BUTTON') {
        lightbox.classList.remove('open');
      }
    });
  }

  const yearElement = document.getElementById('year');
  if (yearElement) yearElement.textContent = new Date().getFullYear();

  const backToTop = document.getElementById('backToTop');
  if (backToTop) {
    const updateBackToTop = () => backToTop.classList.toggle('is-visible', window.scrollY > 500);
    window.addEventListener('scroll', updateBackToTop, { passive: true });
    updateBackToTop();
    backToTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  }

  // Browsers opened from PDF viewers may restore a page from cache before observers run.
  window.addEventListener('pageshow', () => {
    document.querySelector('.hero-content')?.classList.add('visible');
    window.setTimeout(() => {
      document.querySelectorAll('.reveal-pending').forEach((element) => {
        element.classList.remove('reveal-pending');
        element.classList.add('visible');
      });
    }, 1800);
  });
})();
