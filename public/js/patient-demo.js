/* Notifications de démonstration par onglet. Les coordonnées saisies ne sont jamais conservées. */
(() => {
  const key = 'bolingo:registration-demo:v1';
  const bellSelector = '.header-notifications';
  const openPatientMenus = '.header-account[open], .header-notifications[open]';
  const timeFormat = new Intl.DateTimeFormat('fr-FR', {hour: '2-digit', minute: '2-digit'});
  const dateFormat = new Intl.DateTimeFormat('fr-FR', {day: 'numeric', month: 'short'});
  let messages = [];
  let memoryOnly = false;

  function restore() {
    if (memoryOnly) return;
    try {
      const saved = sessionStorage.getItem(key);
      // Les anciennes confirmations ne contenaient ni date ni état de lecture.
      if (saved === 'complete') messages = [{time: null, read: false}];
      else messages = (JSON.parse(saved) || []).filter(item =>
        item && (item.time === null || Number.isFinite(new Date(item.time).getTime())) && typeof item.read === 'boolean');
    } catch { /* Le parcours fonctionne aussi en mémoire. */ }
  }

  function save() {
    try {
      sessionStorage.setItem(key, JSON.stringify(messages));
      return true;
    } catch { memoryOnly = true; return false; }
  }

  function updateBadge(bell) {
    const summary = bell.querySelector('summary');
    const count = messages.filter(message => !message.read).length;
    let dot = summary.querySelector('.demo-notification-dot');
    if (count && !dot) {
      dot = document.createElement('span');
      dot.className = 'demo-notification-dot';
      dot.setAttribute('aria-hidden', 'true');
      summary.append(dot);
    } else if (!count) dot?.remove();
    summary.setAttribute('aria-label', count
      ? `Notifications de la clinique (${count} non lue${count > 1 ? 's' : ''})`
      : 'Notifications de la clinique');
  }

  function stamp(message, full = false) {
    if (message.time === null) return '';
    const date = new Date(message.time);
    const hour = timeFormat.format(date);
    return full || date.toDateString() !== new Date().toDateString() ? dateFormat.format(date) + ' · ' + hour : hour;
  }

  function showDetail(bell, message, index) {
    message.read = true;
    save();
    updateBadge(bell);
    const panel = bell.querySelector('.header-notifications-menu');
    panel.innerHTML = `<button type="button" class="notification-back">← Retour aux notifications</button>
      <article class="notification-detail">
        <h3>Inscription confirmée</h3><p class="notification-from">Clinique Bolingo</p>
        <p>Votre ID patient de démonstration est <strong>DEMO-001</strong>.</p>
        <p>Conservez cet identifiant pour vos échanges avec la clinique. Dans cette démonstration, aucun dossier patient réel n’est créé.</p>
      </article>`;
    if (message.time !== null) panel.querySelector('.notification-from').append(' · ' + stamp(message, true));
    const back = panel.querySelector('.notification-back');
    back.addEventListener('click', () => {
      showList(bell);
      const row = panel.querySelectorAll('.notification-row')[index];
      row.focus({preventScroll: true});
      panel.scrollTop += Math.max(0, row.getBoundingClientRect().bottom - panel.getBoundingClientRect().bottom);
    });
    panel.scrollTop = 0;
    back.focus({preventScroll: true});
  }

  function showList(bell) {
    const panel = bell.querySelector('.header-notifications-menu');
    panel.setAttribute('aria-label', 'Notifications');
    panel.removeAttribute('aria-labelledby');
    panel.innerHTML = '<h2>Notifications</h2>';
    panel.scrollTop = 0;
    updateBadge(bell);
    if (!messages.length) {
      panel.insertAdjacentHTML('beforeend', '<p class="notification-empty">Aucune notification pour le moment.</p>');
      return;
    }
    const list = document.createElement('ul');
    list.className = 'notification-list';
    messages.forEach((message, index) => {
      const item = document.createElement('li');
      item.innerHTML = `<button type="button" class="notification-row">
        <span class="notification-avatar"><img src="../assets/icons/logo.svg" width="25" height="25" alt=""></span>
        <span class="notification-copy"><span class="notification-subject">Inscription confirmée</span>
        <span class="notification-preview">Votre ID patient est disponible.</span></span>
        <span class="notification-meta"><span class="notification-time"></span></span></button>`;
      const row = item.querySelector('button');
      row.querySelector('.notification-time').textContent = stamp(message);
      if (!message.read) {
        row.querySelector('.notification-meta').insertAdjacentHTML('beforeend', '<span class="notification-unread"><span class="sr-only">Non lue</span></span>');
      }
      row.addEventListener('click', () => showDetail(bell, message, index));
      list.append(item);
    });
    panel.append(list);
  }

  function render() {
    const header = document.querySelector('.public-header');
    if (messages.length && header && !header.querySelector(bellSelector)) {
      const slot = document.createElement('div');
      slot.className = 'demo-notification-slot';
      slot.innerHTML = `<details class="header-notifications" name="patient-header-menu">
        <summary aria-label="Notifications de la clinique"><img src="../assets/icons/bell.svg" width="26" height="26" alt=""></summary>
        <section class="header-notifications-menu"></section></details>`;
      header.querySelector('.header-inner').insertBefore(slot, header.querySelector('.menu-toggle'));
      header.classList.add('has-demo-notification');
    }
    document.querySelectorAll(bellSelector).forEach(showList);
  }

  function dismissOutside(event) {
    document.querySelectorAll(openPatientMenus).forEach(menu => {
      if (!event.composedPath().includes(menu)) menu.open = false;
    });
  }

  document.addEventListener('click', dismissOutside, true);
  document.addEventListener('focusin', dismissOutside);
  document.addEventListener('scroll', dismissOutside, {capture: true, passive: true});
  window.addEventListener('blur', () => {
    document.querySelectorAll(openPatientMenus).forEach(menu => { menu.open = false; });
  });
  document.addEventListener('toggle', event => {
    if (event.target.matches(bellSelector) && !event.target.open) showList(event.target);
  }, true);
  document.addEventListener('keydown', event => {
    if (event.key !== 'Escape') return;
    document.querySelectorAll(openPatientMenus).forEach(details => {
      details.open = false;
      details.querySelector('summary').focus({preventScroll: true});
    });
  });
  window.BolingoDemo = Object.freeze({complete() {
    messages.unshift({time: Date.now(), read: false});
    const persisted = save();
    render();
    return persisted;
  }});
  function refresh() { restore(); render(); }
  refresh();
  window.addEventListener('pageshow', refresh);
})();
