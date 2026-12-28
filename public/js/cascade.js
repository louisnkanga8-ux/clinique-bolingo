/* Cascade douce : animation temporelle fluide, rejouée à chaque nouveau passage. */
(() => {
  const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
  if (!('IntersectionObserver' in window) || !Element.prototype.animate ||
      !CSS.supports('translate', '0 1px')) return;

  // Les textes et les grandes images sont animés séparément. Cartes, tableaux et
  // formulaires restent des unités lisibles. Aucun ajout de conteneur dans le HTML.
  const selector = [
    'main h1', 'main h2', 'main h3', 'main p', 'main figure',
    'main img:not([alt=""])', 'main .button', '.hero-actions', '.hero-benefit',
    '.home-doctor', '.compact-service', '.home-about-photo', '.about-building',
    '.clinic-interior', '.contact-hero-photo', '.commitment', '.statistics-list > *',
    '.value', '.catalogue-tools', '.doctor-card', '.service-card', '.contact-card',
    '.contact-form', '.location-panel', '.booking-guide', '.booking-panel',
    '.doctor-unavailable', '.auth-greetings', '.auth-return', '.auth-forms',
    '.registration-guide-copy', '.registration-panel', '.stat-card', 'main .panel', '.login-brand-panel > *', '.login-card > *',
    '.footer-grid > *', '.footer-bottom', '.management-footer'
  ].join(',');
  // Écarter les menus, fenêtres et éléments décoratifs, puis ne garder que le bloc le plus haut de chaque groupe.
  const candidates = [...document.querySelectorAll(selector)].filter(element =>
    !element.closest('dialog, [role="dialog"], .sr-only, details, nav, .hero-video') &&
    !element.matches('img[aria-hidden="true"]'));
  const selected = new Set(candidates);
  const elements = candidates.filter(element => {
    for (let parent = element.parentElement; parent; parent = parent.parentElement) {
      if (selected.has(parent)) return false;
    }
    return true;
  });
  if (!elements.length) return;

  const animations = new Map();
  let entryObserver;
  let exitObserver;
  let introObserver;
  let introTimer;
  let started = false;
  let failed = false;

  function cancel(element) {
    const animation = animations.get(element);
    animations.delete(element);
    animation?.cancel();
  }

  function show(element) {
    element.dataset.cascade = 'visible';
    cancel(element);
  }

  function prepare(element) {
    // Cet état n'est rétabli qu'une fois le bloc entièrement hors de l'écran.
    cancel(element);
    element.dataset.cascade = element.matches(':focus-within') ? 'visible' : 'pending';
  }

  // Secours : tout afficher sans animation. Un contenu ne doit jamais rester invisible.
  function showAll() {
    entryObserver?.disconnect();
    exitObserver?.disconnect();
    elements.forEach(show);
  }

  function milliseconds(value, fallback) {
    const number = Number.parseFloat(value);
    if (!Number.isFinite(number)) return fallback;
    return Math.max(0, number * (value.trim().endsWith('ms') ? 1 : 1000));
  }

  // Jouer le fondu avec une légère remontée. Les réglages viennent des variables de cascade.css.
  function reveal(element, index) {
    if (element.dataset.cascade !== 'pending') return;
    if (element.matches(':focus-within') || motion.matches) { show(element); return; }
    const style = getComputedStyle(element);
    // Un formulaire masqué par sa propre logique ne doit pas apparaître prématurément.
    if (style.visibility !== 'visible' || style.display === 'none') return;
    const duration = milliseconds(style.getPropertyValue('--cascade-duration'), 900);
    const stagger = milliseconds(style.getPropertyValue('--cascade-stagger'), 120);
    const distance = style.getPropertyValue('--cascade-distance').trim() || '12px';
    const easing = style.getPropertyValue('--cascade-easing').trim() || 'cubic-bezier(.22, 1, .36, 1)';
    element.dataset.cascade = 'running';
    const animation = element.animate([
      {opacity: 0, translate: `0 ${distance}`},
      {opacity: 1, translate: '0 0'}
    ], {duration, delay: Math.min(index, 3) * stagger, easing, fill: 'both'});
    animations.set(element, animation);
    animation.finished.then(() => {
      if (animations.get(element) === animation) show(element);
    }, () => {});
  }

  function observe() {
    if (!started || failed) return;
    showAll();
    if (motion.matches) return;
    elements.forEach(prepare);
    // Garde de 64 px contre les petits allers-retours au bord de l'écran.
    // L'observateur d'entrée reste calé sur l'écran réel, celui de sortie réarme l'effet.
    elements.forEach(element => {
      exitObserver.observe(element);
      entryObserver.observe(element);
    });
    revealHash();
  }

  // Un lien vers une ancre montre tout de suite sa cible.
  function revealHash() {
    let target;
    try { target = document.getElementById(decodeURIComponent(location.hash.slice(1))); }
    catch { return; }
    if (target) elements.filter(element => element === target || element.contains(target)).forEach(show);
  }

  // Deux observateurs : l'un lance l'effet à l'entrée dans l'écran, l'autre le réarme à la sortie.
  function start() {
    if (started || failed) return;
    started = true;
    introObserver?.disconnect();
    clearTimeout(introTimer);
    try {
      entryObserver = new IntersectionObserver(entries => {
        try {
          const groups = new Map();
          entries.filter(entry => entry.isIntersecting)
            .sort((a, b) => elements.indexOf(a.target) - elements.indexOf(b.target))
            .forEach(entry => {
              const parent = entry.target.parentElement;
              const index = groups.get(parent) || 0;
              groups.set(parent, index + 1);
              reveal(entry.target, index);
            });
        } catch { failed = true; showAll(); }
      }, {threshold: 0});
      exitObserver = new IntersectionObserver(entries => {
        entries.forEach(entry => { if (!entry.isIntersecting) prepare(entry.target); });
      }, {rootMargin: '64px', threshold: 0});
      observe();
    } catch { failed = true; showAll(); }
  }

  try {
    if (!motion.matches) elements.forEach(prepare);
    document.addEventListener('focusin', event => {
      elements.filter(element => element.contains(event.target)).forEach(show);
    });
    window.addEventListener('hashchange', revealHash);
    document.addEventListener('bolingo:intro-start', showAll);
    document.addEventListener('bolingo:intro-end', observe);
    window.addEventListener('pageshow', event => { if (event.persisted) observe(); });
    motion.addEventListener('change', observe);
    const intro = document.querySelector('.home-intro');
    if (intro && !motion.matches && getComputedStyle(intro).display !== 'none' &&
        getComputedStyle(intro).visibility !== 'hidden') {
      introObserver = new MutationObserver(() => { if (!intro.isConnected) start(); });
      introObserver.observe(intro.parentElement, {childList: true});
      intro.addEventListener('animationend', event => {
        if (event.target === intro && ['home-intro-hide', 'home-intro-exit'].includes(event.animationName)) start();
      });
      const duration = milliseconds(getComputedStyle(intro).getPropertyValue('--intro-duration'), 10000);
      introTimer = setTimeout(start, duration + 250);
    } else start();
  } catch { failed = true; showAll(); }
})();
