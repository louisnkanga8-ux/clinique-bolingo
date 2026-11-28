/* Une notification de démonstration par onglet. Ne stocker ici aucune donnée patient. */
(() => {
  const key = 'bolingo:registration-demo:v1';
  let completed = false;
  try { completed = sessionStorage.getItem(key) === 'complete'; } catch { /* Stockage indisponible : mémoire seule. */ }
  function render() {
    const header = document.querySelector('.public-header');
    if (completed && header && !header.querySelector('.header-notifications')) {
      const slot = document.createElement('div');
      slot.className = 'demo-notification-slot';
      slot.innerHTML = '<details class="header-notifications" name="patient-header-menu"><summary aria-label="Notifications de la clinique"><img src="../assets/icons/bell.svg" width="26" height="26" alt=""></summary><section class="header-notifications-menu" aria-labelledby="demo-notifications-title"><h2 id="demo-notifications-title">Notifications</h2><p class="notifications-empty"></p><p class="notifications-help"></p></section></details>';
      header.querySelector('.header-inner').insertBefore(slot, header.querySelector('.menu-toggle'));
      header.classList.add('has-demo-notification');
    }
    if (!completed) return;
    document.querySelectorAll('.header-notifications').forEach(bell => {
      const summary = bell.querySelector('summary');
      if (!summary.querySelector('.demo-notification-dot')) {
        const dot = document.createElement('span');
        dot.className = 'demo-notification-dot'; dot.setAttribute('aria-hidden', 'true'); summary.append(dot);
      }
      summary.setAttribute('aria-label', 'Notifications de la clinique : une confirmation de démonstration');
      const message = bell.querySelector('.notifications-empty');
      const help = bell.querySelector('.notifications-help');
      if (message) {
        const title = document.createElement('strong');
        title.className = 'demo-notification-title'; title.textContent = 'Votre numéro patient : DEMO-001';
        message.replaceChildren(title, document.createTextNode('Conservez votre numéro patient pour vos échanges avec la clinique. Cet identifiant est fictif.'));
      }
      if (help) help.textContent = 'Démonstration uniquement : aucun compte créé. Notification conservée dans cet onglet, sans vos coordonnées.';
    });
  }
  window.BolingoDemo = Object.freeze({complete() {
    completed = true;
    let persisted = false;
    try { sessionStorage.setItem(key, 'complete'); persisted = true; } catch { /* L’interface fonctionne aussi sans stockage. */ }
    render();
    return persisted;
  }});
  render();
  window.addEventListener('pageshow', render);
  document.addEventListener('keydown', event => {
    if (event.key !== 'Escape') return;
    const opened = [...document.querySelectorAll('.header-notifications[open], .header-account[open]')];
    opened.forEach(details => { details.open = false; details.querySelector('summary').focus(); });
  });
})();
