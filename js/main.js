/* ==========================================================
   HASHTAG SOLUTIONS — Main JavaScript
   ========================================================== */

document.addEventListener('DOMContentLoaded', () => {
  initHeader();
  initMobileMenu();
  initScrollAnimations();
  initStatCounters();
});

/* ── Sticky Header ── */
function initHeader() {
  const header = document.getElementById('header');
  if (!header) return;

  const onScroll = () => {
    header.classList.toggle('header--scrolled', window.scrollY > 50);
  };

  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
}

/* ── Mobile Menu ── */
function initMobileMenu() {
  const toggle = document.getElementById('menuToggle');
  const nav = document.getElementById('mainNav');
  const overlay = document.getElementById('mobileOverlay');
  if (!toggle || !nav) return;

  const open = () => {
    nav.classList.add('header__nav--open');
    overlay?.classList.add('mobile-overlay--active');
    document.body.style.overflow = 'hidden';
  };

  const close = () => {
    nav.classList.remove('header__nav--open');
    overlay?.classList.remove('mobile-overlay--active');
    document.body.style.overflow = '';
  };

  toggle.addEventListener('click', () => {
    nav.classList.contains('header__nav--open') ? close() : open();
  });

  overlay?.addEventListener('click', close);

  // Mobile dropdown toggles
  const dropdowns = nav.querySelectorAll('.header__dropdown');
  dropdowns.forEach(dropdown => {
    const trigger = dropdown.querySelector('.header__dropdown-trigger');
    trigger?.addEventListener('click', (e) => {
      if (window.innerWidth <= 768) {
        e.preventDefault();
        dropdown.classList.toggle('header__dropdown--open');
      }
    });
  });
}

/* ── Scroll Animations (Intersection Observer) ── */
function initScrollAnimations() {
  const elements = document.querySelectorAll('[data-animate]');
  if (!elements.length) return;

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('animate--visible');
        observer.unobserve(entry.target);
      }
    });
  }, {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
  });

  elements.forEach(el => {
    el.classList.add('animate--hidden');
    observer.observe(el);
  });
}

/* ── Stat Counter Animation ── */
function initStatCounters() {
  const counters = document.querySelectorAll('[data-count]');
  if (!counters.length) return;

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        animateCounter(entry.target);
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.5 });

  counters.forEach(counter => observer.observe(counter));
}

function animateCounter(el) {
  const target = parseInt(el.dataset.count, 10);
  const suffix = el.dataset.suffix || '';
  const duration = 2000;
  const start = performance.now();

  function update(now) {
    const elapsed = now - start;
    const progress = Math.min(elapsed / duration, 1);
    // Ease out cubic
    const eased = 1 - Math.pow(1 - progress, 3);
    const current = Math.floor(eased * target);
    el.textContent = current.toLocaleString() + suffix;

    if (progress < 1) {
      requestAnimationFrame(update);
    }
  }

  requestAnimationFrame(update);
}

/* ── Animate CSS ── */
const style = document.createElement('style');
style.textContent = `
  .animate--hidden {
    opacity: 0;
    transform: translateY(30px);
    transition: opacity 0.6s ease, transform 0.6s ease;
  }
  .animate--visible {
    opacity: 1;
    transform: translateY(0);
  }
  [data-animate="fade-left"].animate--hidden {
    transform: translateX(-30px);
  }
  [data-animate="fade-left"].animate--visible {
    transform: translateX(0);
  }
  [data-animate="fade-right"].animate--hidden {
    transform: translateX(30px);
  }
  [data-animate="fade-right"].animate--visible {
    transform: translateX(0);
  }
  [data-animate="scale"].animate--hidden {
    transform: scale(0.95);
  }
  [data-animate="scale"].animate--visible {
    transform: scale(1);
  }
`;
document.head.appendChild(style);

/* ── Smooth Scroll for Anchor Links ── */
document.addEventListener('click', (e) => {
  const link = e.target.closest('a[href^="#"]');
  if (!link) return;
  const target = document.querySelector(link.getAttribute('href'));
  if (target) {
    e.preventDefault();
    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }
});
