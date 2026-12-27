// Sur écran tactile, une carte informative peut ne jamais recevoir l’état CSS :active.
// Marquer le point de contact laisse le défilement, les liens et les boutons agir normalement.
(() => {
  const contenu = document.querySelector('main');
  if (!contenu) return;

  let contact = null;
  function relacher() {
    if (contact) contact.removeAttribute('data-appui');
    contact = null;
  }

  contenu.addEventListener('pointerdown', event => {
    if (event.pointerType !== 'touch' || !event.isPrimary) return;
    relacher();
    contact = event.target;
    contact.setAttribute('data-appui', '');
  }, {passive: true});

  for (const type of ['pointerup', 'pointercancel']) {
    document.addEventListener(type, event => {
      if (event.pointerType === 'touch' && event.isPrimary) relacher();
    }, {capture: true, passive: true});
  }
  window.addEventListener('blur', relacher);
  window.addEventListener('pagehide', relacher);
})();
