// ===================== COUNTDOWN (target: 8 Jan 2027) =====================
const targetDate = new Date('2027-01-08T00:00:00').getTime();
const cd = {
  days: document.getElementById('cdDays'),
  hours: document.getElementById('cdHours'),
  mins: document.getElementById('cdMins'),
  secs: document.getElementById('cdSecs')
};

const pad = n => String(n).padStart(2, '0');

function updateCountdown() {
  let diff = targetDate - Date.now();
  if (diff <= 0) {
    cd.days.textContent = cd.hours.textContent = cd.mins.textContent = cd.secs.textContent = '00';
    return;
  }
  const d = Math.floor(diff / 86400000); diff -= d * 86400000;
  const h = Math.floor(diff / 3600000);  diff -= h * 3600000;
  const m = Math.floor(diff / 60000);    diff -= m * 60000;
  const s = Math.floor(diff / 1000);
  cd.days.textContent = pad(d);
  cd.hours.textContent = pad(h);
  cd.mins.textContent = pad(m);
  cd.secs.textContent = pad(s);
}

// Inner pages have no countdown — skip instead of throwing (which would
// stop the rest of this file: nav, sticky header, go-to-top, etc.).
if (cd.days && cd.hours && cd.mins && cd.secs) {
  updateCountdown();
  setInterval(updateCountdown, 1000);
}

// ===================== SCHEDULE DAY TABS =====================
const dayTabs = document.querySelectorAll('.day-tab');
const panels = document.querySelectorAll('.sch-panel');

dayTabs.forEach(tab => {
  tab.addEventListener('click', () => {
    dayTabs.forEach(t => t.classList.remove('active'));
    panels.forEach(p => p.classList.remove('active'));
    tab.classList.add('active');
    const panel = document.getElementById(tab.dataset.day);
    panel.classList.add('active');

    // subtle stagger for the newly shown rows (skipped if GSAP missing / reduced motion)
    if (window.gsap && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      gsap.fromTo(panel.querySelectorAll('.sch-row'),
        { y: 18, opacity: 0 },
        { y: 0, opacity: 1, duration: 0.5, ease: 'power2.out', stagger: 0.06, overwrite: true });
    }
  });
});

// ===================== MOBILE NAV =====================
const navToggle = document.getElementById('navToggle');
const mainNav = document.getElementById('mainNav');

navToggle.addEventListener('click', () => mainNav.classList.toggle('open'));
mainNav.querySelectorAll('a').forEach(a =>
  a.addEventListener('click', () => mainNav.classList.remove('open'))
);

// ===================== ACTIVE NAV ON SCROLL =====================
// Matched by data-nav (not href) so the Speakers link can point at its own
// route while still highlighting correctly on both the home and inner pages.
const navLinks = document.querySelectorAll('.nav-link');
const sectionMap = [
  { id: 'home', nav: 'home' },
  { id: 'overview', nav: 'overview' },
  { id: 'schedules', nav: 'schedules' },
  { id: 'speakers', nav: 'speakers' }
];

function setActiveNav() {
  let current = null;
  const offset = 140;
  sectionMap.forEach(s => {
    const el = document.getElementById(s.id);
    if (el && window.scrollY >= el.offsetTop - offset) current = s.nav;
  });
  navLinks.forEach(l => l.classList.toggle('active', l.dataset.nav === current));
}
window.addEventListener('scroll', setActiveNav);
setActiveNav();

// ===================== SMART STICKY HEADER (reveal on scroll up) =====================
const siteHeader = document.querySelector('.site-header');
const goTop = document.getElementById('goTop');
const regFloat = document.getElementById('regFloat');
let lastScrollY = window.scrollY;
let scrollTicking = false;

// header hides/reveals on scroll; the bottom Register bar stays persistent
function setStickyHidden(hidden) {
  siteHeader.classList.toggle('header-hidden', hidden);
}

function handleScroll() {
  const y = window.scrollY;

  if (y <= 100) {
    // near the top of the page: header always visible
    setStickyHidden(false);
  } else if (y > lastScrollY + 4) {
    // scrolling down: slide the header out of view
    setStickyHidden(true);
    mainNav.classList.remove('open'); // also close the mobile menu
  } else if (y < lastScrollY - 4) {
    // scrolling up: slide the header back in
    setStickyHidden(false);
  }

  // subtle shadow while the header floats over the content
  siteHeader.classList.toggle('header-scrolled', y > 10);

  // go-to-top button appears after 400px of scrolling
  goTop.classList.toggle('show', y > 400);

  lastScrollY = y;
  scrollTicking = false;
}

window.addEventListener('scroll', () => {
  if (!scrollTicking) {
    window.requestAnimationFrame(handleScroll);
    scrollTicking = true;
  }
});

goTop.addEventListener('click', () => {
  window.scrollTo({ top: 0, behavior: 'smooth' });
});

// A deep link from an inner page (/#overview) applies its fragment AFTER the
// script above has run, so re-sync once everything settles: highlight the
// right nav item, and keep the header visible — landing on an anchor isn't
// the same as scrolling down, so it shouldn't slide the header away.
window.addEventListener('load', () => {
  lastScrollY = window.scrollY;
  setStickyHidden(false);
  setActiveNav();
});

// ===================== REGISTER NOW DROPDOWN =====================
// Desktop: opens on hover (pure CSS :hover). Mobile: opens on click.
document.querySelectorAll('.nav-dd').forEach(dd => {
  const trigger = dd.querySelector('.btn-register');
  if (!trigger) return;

  trigger.addEventListener('click', e => {
    e.preventDefault(); // don't jump to the top of the page
    const open = dd.classList.toggle('open');
    trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
  });
});

// close any open dropdown when clicking outside it
document.addEventListener('click', e => {
  document.querySelectorAll('.nav-dd.open').forEach(dd => {
    if (!dd.contains(e.target)) {
      dd.classList.remove('open');
      const t = dd.querySelector('.btn-register');
      if (t) t.setAttribute('aria-expanded', 'false');
    }
  });
});

// ===================== SCROLL ANIMATIONS (GSAP + ScrollTrigger) =====================
// Deliberately subtle: short durations, small offsets, fire once per section.
// Everything degrades gracefully — if GSAP fails to load or the user prefers
// reduced motion, the page simply stays in its normal (fully visible) state.
(function () {
  if (!window.gsap || !window.ScrollTrigger) return;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  gsap.registerPlugin(ScrollTrigger);

  const ease = 'power2.out';

  // true if any selector in the list resolves to a real element on this page
  function exists(t) {
    if (typeof t === 'string') return !!document.querySelector(t);
    if (Array.isArray(t)) return t.some(x => typeof x === 'string' && document.querySelector(x));
    return !!t;
  }

  // subtle fade-up reveal for text/element groups
  function reveal(targets, opts) {
    opts = opts || {};
    // skip blocks that aren't on this page (home-only sections, etc.)
    if (!exists(targets)) return;
    if (!exists(opts.trigger || targets)) return;
    gsap.from(targets, {
      y: opts.y != null ? opts.y : 28,
      opacity: 0,
      duration: opts.duration || 0.8,
      ease: ease,
      stagger: opts.stagger != null ? opts.stagger : 0.12,
      scrollTrigger: {
        trigger: opts.trigger || targets,
        start: opts.start || 'top 80%',
        once: true          // play once — no re-triggering on every scroll
      }
    });
  }

  // image wipe: reveals LEFT → RIGHT (the requested effect)
  function wipe(targets, opts) {
    opts = opts || {};
    if (!exists(targets)) return;
    if (!exists(opts.trigger || targets)) return;
    gsap.fromTo(targets,
      { clipPath: 'inset(0% 100% 0% 0%)' },
      {
        clipPath: 'inset(0% 0% 0% 0%)',
        duration: opts.duration || 1,
        ease: 'power3.inOut',
        stagger: opts.stagger != null ? opts.stagger : 0.18,
        scrollTrigger: {
          trigger: opts.trigger || targets,
          start: opts.start || 'top 80%',
          once: true
        }
      });
  }

  // Per-ELEMENT variants: every target gets its own ScrollTrigger, so each
  // card animates when IT scrolls into view instead of the whole group
  // firing at once off a shared container.
  function revealEach(targets, opts) {
    opts = opts || {};
    if (!exists(targets)) return;
    gsap.utils.toArray(targets).forEach(el => {
      gsap.from(el, {
        y: opts.y != null ? opts.y : 32,
        opacity: 0,
        duration: opts.duration || 0.75,
        ease: ease,
        scrollTrigger: {
          trigger: el,
          start: opts.start || 'top 85%',
          once: true
        }
      });
    });
  }

  // Wipes a portrait AND the red block behind it as a single gesture. Both
  // read --wipe-r off the same box, so one tween on the box drives them
  // together — a pseudo-element can't be given its own GSAP tween.
  function wipeEach(targets, opts) {
    opts = opts || {};
    if (!exists(targets)) return;
    gsap.utils.toArray(targets).forEach(el => {
      gsap.fromTo(el,
        { '--wipe-r': '100%' },
        {
          '--wipe-r': '0%',
          duration: opts.duration || 0.9,
          ease: 'power3.inOut',
          scrollTrigger: {
            trigger: el,
            start: opts.start || 'top 85%',
            once: true
          }
        });
    });
  }

  // Grouped cascade: animates one container's children together, staggered,
  // off the CONTAINER's own trigger. Used so a card's text column plays in
  // sync with that same card's portrait wipe instead of sitting still.
  function cascadeEach(container, children, opts) {
    opts = opts || {};
    if (!exists(container)) return;
    gsap.utils.toArray(container).forEach(box => {
      const bits = box.querySelectorAll(children);
      if (!bits.length) return;
      gsap.from(bits, {
        y: opts.y != null ? opts.y : 16,
        opacity: 0,
        duration: opts.duration || 0.6,
        ease: ease,
        stagger: opts.stagger != null ? opts.stagger : 0.08,
        scrollTrigger: {
          trigger: box,
          start: opts.start || 'top 85%',
          once: true
        }
      });
    });
  }

  // ---- On load: hero banner + countdown ----
  // gsap.from('.banner img', { opacity: 0, scale: 1.03, duration: 1.1, ease: ease });
  if (document.querySelector('.cd-box')) {
    gsap.from('.cd-box', { y: 24, opacity: 0, duration: 0.7, ease: ease, stagger: 0.1, delay: 0.3 });
  }

  // ---- Inner page hero (no-op on the home page) ----
  if (document.querySelector('.page-hero')) {
    gsap.from('.ph-crumb', { y: 16, opacity: 0, duration: 0.6, ease: ease, delay: 0.1 });
    gsap.from('.ph-title', { y: 26, opacity: 0, duration: 0.7, ease: ease, delay: 0.2 });
    gsap.from('.ph-desc', { y: 22, opacity: 0, duration: 0.7, ease: ease, delay: 0.32 });
    gsap.from('.ph-meta li', { y: 18, opacity: 0, duration: 0.6, ease: ease, stagger: 0.09, delay: 0.44 });
    gsap.from('.ph-icon', { opacity: 0, scale: 0.85, duration: 1.1, ease: ease, delay: 0.35 });
  }

  // ---- Overview: text rises, images wipe left → right ----
  reveal(['.about-label', '.about-title', '.about-desc', '.btn-red'],
    { trigger: '.about-inner', stagger: 0.12 });
  wipe('.about-images .ai', { trigger: '.about-images', start: 'top 82%' });

  // ---- Schedule: heading, tabs, agenda rows ----
  reveal(['.sch-label', '.sch-title'], { trigger: '.schedule', stagger: 0.1 });
  reveal('.day-tab', { trigger: '.day-tabs', y: 20, stagger: 0.1 });
  reveal('.sch-panel.active .sch-row',
    { trigger: '.sch-panel.active', y: 30, stagger: 0.08, duration: 0.7 });

  // ---- Speakers: heading, image wipes, then names rise (home page) ----
  reveal(['.sp-label', '.sp-title'], { trigger: '.speakers', stagger: 0.1 });
  wipe('.sp-card img', { trigger: '.sp-grid', start: 'top 82%', stagger: 0.1, duration: 0.9 });
  reveal('.sp-card h3, .sp-card p',
    { trigger: '.sp-grid', y: 18, stagger: 0.06, duration: 0.6, start: 'top 82%' });

  // ---- Inner page: designed speaker listing cards ----
  // per-card triggers — each card animates as IT scrolls into view
  revealEach('.inner_speaker_listing', { y: 36, duration: 0.8, start: 'top 85%' });
  wipeEach('.inner_speaker_imgbox', { duration: 0.9, start: 'top 85%' });
  // right-hand column gets a light staggered rise, timed off the same card
  cascadeEach('.inner_speaker_listing', '.inner_speaker_contentbox > *',
    { y: 16, duration: 0.6, stagger: 0.08, start: 'top 85%' });

  // ---- Footer columns ----
  reveal('.fcol', { trigger: '.footer-cols', y: 30, stagger: 0.12, start: 'top 88%' });

  // re-measure triggers once web fonts and images have finished loading
  window.addEventListener('load', () => ScrollTrigger.refresh());
})();

// ===================== SPEAKER BIO "READ MORE" =====================
// Long bios are clamped to a few lines; the toggle is revealed only on the
// cards whose text actually overflows that clamp. Deliberately independent
// of GSAP so it also works with reduced motion or if the CDN fails.
(function () {
  const bios = Array.prototype.slice.call(document.querySelectorAll('.inner_speaker_bio'));
  if (!bios.length) return;

  function toggle(btn, bio) {
    const label = btn.querySelector('.ism-label');
    const isOpen = btn.getAttribute('aria-expanded') === 'true';

    if (isOpen) {
      // pin the current full height first so it can animate back down
      bio.style.maxHeight = bio.scrollHeight + 'px';
      void bio.offsetHeight; // force a reflow before changing the target
      bio.classList.remove('is-open');
      bio.style.maxHeight = ''; // hand control back to the CSS clamp
      btn.setAttribute('aria-expanded', 'false');
      if (label) label.textContent = 'Read more';
    } else {
      bio.classList.add('is-open');
      bio.style.maxHeight = bio.scrollHeight + 'px';
      btn.setAttribute('aria-expanded', 'true');
      if (label) label.textContent = 'Read less';
    }
  }

  // once opened, release the inline height so a later resize can't re-clip
  bios.forEach(bio => {
    bio.addEventListener('transitionend', e => {
      if (e.target !== bio || e.propertyName !== 'max-height') return;
      if (bio.classList.contains('is-open')) bio.style.maxHeight = 'none';
    });
  });

  function measure() {
    bios.forEach(bio => {
      const btn = bio.parentElement.querySelector('.inner_speaker_more');
      if (!btn || bio.classList.contains('is-open')) return;

      const clamp = parseFloat(getComputedStyle(bio).getPropertyValue('--bio-clamp')) || 168;
      const overflows = bio.scrollHeight > clamp + 2;

      btn.hidden = !overflows;

      if (!overflows) {
        // fits (or no longer overflows): show all of it, drop the toggle
        bio.classList.remove('is-clamped', 'is-open');
        bio.style.maxHeight = '';
        btn.setAttribute('aria-expanded', 'false');
        const label = btn.querySelector('.ism-label');
        if (label) label.textContent = 'Read more';
        return;
      }

      bio.classList.add('is-clamped');
      if (btn.dataset.bound === '1') return;
      btn.dataset.bound = '1';
      btn.addEventListener('click', () => toggle(btn, bio));
    });
  }

  measure();

  // web fonts and images can reflow the text after first paint
  window.addEventListener('load', measure);

  let resizeTimer;
  window.addEventListener('resize', () => {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(measure, 150);
  });
})();
