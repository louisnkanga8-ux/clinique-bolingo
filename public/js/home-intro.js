/* Introduction commune : accueil, connexion et inscription. */
(() => {
  const initial = document.querySelector('.home-intro');
  if (!initial) return;
  const auth = document.querySelector('.auth-main');
  const template = initial.cloneNode(true);
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const messages = {
    connexion: {
      title: ['Heureux', 'de', 'vous', 'revoir !'],
      text: 'Vous avez déjà un compte ? Connectez-vous pour poursuivre votre prise de rendez-vous.'
    },
    inscription: {
      title: ['Bienvenue', 'chez', 'Bolingo'],
      text: 'Votre santé, notre priorité. Créez votre compte pour accéder à votre espace patient.'
    }
  };
  let activeFinish;
  let currentMode;

  // Choisir le message d'accueil : celui de la connexion ou celui de l'inscription.
  function mode() {
    const hash = location.hash.slice(1);
    return Object.hasOwn(messages, hash) ? hash : auth?.dataset.authDefault;
  }

  // Préparer l'introduction, la lancer, puis la retirer de la page.
  function play(intro) {
    if (auth) {
      currentMode = mode();
      const copy = messages[currentMode];
      const title = intro.querySelector('.home-intro-name');
      title.replaceChildren(...copy.title.flatMap((word, index) => {
        const span = document.createElement('span');
        span.textContent = word;
        span.style.setProperty('--letter-index', index);
        return index ? [document.createTextNode(' '), span] : [span];
      }));
      intro.querySelector('.home-intro-tagline').textContent = copy.text;
      intro.dataset.authIntro = currentMode;
      window.scrollTo({top: 0, left: 0, behavior: 'instant'});
    }
    const target = document.querySelector(intro.dataset.introTarget || '.site-header .brand > img');
    const logo = intro.querySelector('.home-intro-logo');
    const content = intro.querySelector('.home-intro-content');
    let finished = false;
    let timer;

    // Retirer l'introduction une seule fois et prévenir cascade.js que la page peut s'animer.
    function finish() {
      if (finished) return;
      finished = true;
      clearTimeout(timer);
      window.removeEventListener('resize', updateGeometry);
      document.removeEventListener('focusin', handleFocus);
      reducedMotion.removeEventListener('change', handleMotionPreference);
      intro.remove();
      if (activeFinish === finish) activeFinish = null;
      document.dispatchEvent(new Event('bolingo:intro-end'));
    }

    // Mesurer la position réelle du logo pour que le cercle se referme exactement dessus.
    function updateGeometry() {
      if (finished || !target || !logo || !content) return;
      const bounds = intro.getBoundingClientRect();
      const targetBounds = target.getBoundingClientRect();
      const contentBounds = content.getBoundingClientRect();
      const targetX = targetBounds.left + targetBounds.width / 2 - bounds.left;
      const targetY = targetBounds.top + targetBounds.height / 2 - bounds.top;
      const originX = contentBounds.left + logo.offsetLeft + logo.offsetWidth / 2 - bounds.left;
      const originY = contentBounds.top + logo.offsetTop + logo.offsetHeight / 2 - bounds.top;
      const radius = Math.hypot(Math.max(targetX, bounds.width - targetX), Math.max(targetY, bounds.height - targetY));
      intro.style.setProperty('--intro-target-x', `${targetX}px`);
      intro.style.setProperty('--intro-target-y', `${targetY}px`);
      intro.style.setProperty('--intro-cover-radius', `${radius + 1}px`);
      intro.style.setProperty('--intro-target-radius', `${targetBounds.width / 2}px`);
      intro.style.setProperty('--intro-travel-x', `${targetX - originX}px`);
      intro.style.setProperty('--intro-travel-y', `${targetY - originY}px`);
      intro.style.setProperty('--intro-target-scale', targetBounds.width / logo.offsetWidth);
    }

    function handleFocus(event) {
      if (event.target.matches(':focus-visible')) finish();
    }
    function handleMotionPreference() {
      if (reducedMotion.matches) finish();
    }

    activeFinish = finish;
    document.dispatchEvent(new Event('bolingo:intro-start'));
    if (reducedMotion.matches || document.querySelector(':focus-visible')) { finish(); return; }
    updateGeometry();
    if (target && logo && content) intro.classList.add('home-intro-ready');
    window.addEventListener('resize', updateGeometry);
    document.addEventListener('focusin', handleFocus);
    reducedMotion.addEventListener('change', handleMotionPreference);
    document.fonts.ready.then(updateGeometry);
    intro.addEventListener('animationend', event => {
      if (event.target === intro && ['home-intro-hide', 'home-intro-exit'].includes(event.animationName)) finish();
    });
    const duration = getComputedStyle(intro).getPropertyValue('--intro-duration').trim();
    timer = setTimeout(finish, (Number.parseFloat(duration) || 10) * (duration.endsWith('ms') ? 1 : 1000) + 300);
  }

  // Une restauration depuis le cache de navigation constitue aussi une entrée.
  function enterPage() {
    const intro = template.cloneNode(true);
    document.body.prepend(intro);
    play(intro);
  }

  const navigation = performance.getEntriesByType('navigation')[0];
  if (navigation?.type === 'reload') initial.remove();
  else play(initial);

  window.addEventListener('pagehide', () => {
    activeFinish?.();
  });
  window.addEventListener('pageshow', event => {
    if (event.persisted) enterPage();
  });
})();