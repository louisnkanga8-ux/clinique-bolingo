/*
 * SESSION PATIENT : connexion, menu du compte, cloche de notifications et déconnexion.
 * Chargé par toutes les pages publiques. Il met deux objets à disposition des autres scripts :
 *   window.BolingoNotifications   recharger la cloche après une inscription ou une réservation
 *   window.BolingoReservation     envoyer une demande de rendez-vous avec le jeton de sécurité
 * L'identité du patient vient toujours du serveur (public/api/patient.php), jamais du navigateur.
 */
(() => {
  const bellSelector = '.header-notifications';
  const openPatientMenus = '.header-account[open], .header-notifications[open]';
  const timeFormat = new Intl.DateTimeFormat('fr-FR', {hour: '2-digit', minute: '2-digit'});
  const dateFormat = new Intl.DateTimeFormat('fr-FR', {day: 'numeric', month: 'short'});
  const endpoint = '../api/patient.php';
  const login = document.getElementById('patient-login');
  const booking = document.querySelector('.booking-header');
  // Conserver le médecin choisi dans l’annuaire lors du passage par la connexion.
  const doctor = new URLSearchParams(location.search).get('medecin');
  const reference = new URLSearchParams(location.search).get('rdv');
  const vue = new URLSearchParams(location.search).get('vue');
  const selection = reference ? '?rdv=' + encodeURIComponent(reference)
    : doctor ? '?medecin=' + encodeURIComponent(doctor)
    : ['mes-rendez-vous', 'mon-profil'].includes(vue) ? '?vue=' + vue : '';
  const header = document.querySelector('.public-header');
  // Prévenir les autres onglets d'une connexion ou d'une déconnexion pour qu'ils se mettent à jour.
  const tabs = typeof BroadcastChannel === 'function' ? new BroadcastChannel('bolingo-session') : null;
  tabs?.addEventListener('message', () => {
    // Conserver le brouillon des visiteurs qui remplissent encore le formulaire.
    const receipt = document.getElementById('registration-success');
    if (!receipt || !receipt.hidden) location.reload();
  });
  // csrf : jeton donné par le serveur, à renvoyer avec chaque action. Il bloque les envois faits depuis un autre site.
  let csrf;
  let patient;
  let messages = [];
  // Correspondance entre le type enregistré en base et le titre montré au patient.
  const sujets = {
    rdv_attente: 'Demande de rendez-vous reçue',
    rdv_confirme: 'Rendez-vous confirmé',
    rdv_annule: 'Rendez-vous annulé',
    rdv_reporte: 'Rendez-vous reporté',
    rdv_termine: 'Consultation terminée'
  };

  // Passage unique vers le serveur : GET pour lire le compte, POST avec le jeton pour agir.
  async function api(fields, automatique = false) {
    const options = {cache: 'no-store', signal: AbortSignal.timeout(15000)};
    if (automatique) options.headers = {'X-Bolingo-Refresh': '1'};
    if (fields) {
      options.method = 'POST';
      options.headers = {'X-CSRF-Token': csrf};
      options.body = new URLSearchParams(fields);
    }
    const response = await fetch(endpoint, options);
    if (!response.headers.get('content-type')?.includes('application/json')) {
      throw new Error('Ouvrez le site avec le serveur PHP de la clinique.');
    }
    const result = await response.json();
    if (!response.ok) throw new Error(result.erreur);
    return result;
  }

  function errorText(error) {
    return error instanceof TypeError || error.name === 'TimeoutError'
      ? 'Serveur inaccessible. Vérifiez votre connexion et réessayez.'
      : error.message;
  }

  async function logout(event) {
    const button = event.currentTarget;
    button.disabled = true;
    try {
      await api({action: 'deconnexion'});
      tabs?.postMessage('session');
      location.replace('connexion.html');
    } catch (error) {
      button.disabled = false;
      alert(errorText(error));
    }
  }

  // Page de connexion : envoyer l'ID patient, puis ouvrir la réservation avec le médecin déjà choisi.
  if (login) {
    const submit = login.querySelector('button');
    const note = document.getElementById('connexion-auth-note');
    login.addEventListener('submit', async event => {
      event.preventDefault();
      if (submit.disabled) return;
      submit.disabled = true;
      submit.textContent = 'Connexion…';
      note.textContent = '';
      try {
        if (!csrf) csrf = (await api()).csrf;
        await api({action: 'connexion', ID_Patient: login.elements.ID_Patient.value});
        tabs?.postMessage('session');
        location.replace('rendez-vous.html' + selection);
      } catch (error) {
        csrf = null;
        note.textContent = errorText(error);
        submit.textContent = 'Se connecter';
        submit.disabled = false;
        login.elements.ID_Patient.focus();
      }
    });
  }

  // Remplacer « Connexion / Inscription » par la cloche et le menu du compte.
  function showAccount() {
    if (booking) {
      booking.querySelector('.patient-profile-copy strong').textContent = patient.nom;
      booking.querySelector('.patient-profile-copy small').textContent = patient.id;
      booking.querySelector('#compte-note').textContent = patient.nom + ' · ' + patient.id;
      booking.querySelector('[data-logout]').onclick = logout;
      document.querySelectorAll('[data-patient-id]').forEach(el => { el.textContent = patient.id; });
      document.querySelectorAll('[data-patient-name]').forEach(el => { el.textContent = patient.nom; });
      document.body.classList.remove('session-pending');
    }
    if (header) {
      // Une fois connecté, les pages publiques partagent le menu du compte et la cloche.
      const guest = header.querySelector('.header-auth-actions');
      if (guest) {
        const actions = document.createElement('div');
        actions.className = 'patient-header-actions';
        actions.innerHTML = `
          <details class="header-notifications" name="patient-header-menu">
            <summary aria-label="Notifications de la clinique">
              <img src="../assets/icons/bell.svg" width="26" height="26" alt="">
            </summary>
            <section class="header-notifications-menu"></section>
          </details>
          <details class="header-account" name="patient-header-menu">
            <summary aria-label="Menu du compte patient" title="Mon espace patient">
              <span class="patient-avatar"><img src="../assets/icons/user.svg" width="26" height="26" alt=""></span>
            </summary>
            <div class="header-account-menu">
              <p class="header-account-note" id="compte-note"></p>
              <a href="rendez-vous.html">Mon espace patient</a>
              <a href="rendez-vous.html?vue=mon-profil">Mon profil</a>
              <a href="rendez-vous.html?vue=mes-rendez-vous">Mes rendez-vous</a>
              <button type="button" data-logout>Se déconnecter</button>
            </div>
          </details>`;
        const navigation = header.querySelector('.menu-toggle');
        actions.querySelector('[data-logout]').onclick = logout;
        actions.addEventListener('click', () => { navigation.checked = false; });
        guest.remove();
        navigation.before(actions);
      }
      header.querySelector('#compte-note').textContent = patient.nom + ' · ' + patient.id;
      document.querySelectorAll('main a[href="connexion.html"]').forEach(el => { el.href = 'rendez-vous.html'; });
    }
  }

  /*
   * Lire la session et orienter le visiteur : un patient déjà connecté quitte la page de connexion,
   * un visiteur sans session quitte la réservation.
   */
  async function refresh() {
    const result = await api();
    csrf = result.csrf;
    patient = result.patient;
    if (patient && login) {
      location.replace('rendez-vous.html' + selection);
      return;
    }
    if (!patient && booking) {
      location.replace('connexion.html' + selection);
      return;
    }
    if (patient) showAccount();
    lireMessages(patient);
    render();
    return !!patient;
  }

  // Traduire les notifications de la base dans la forme utilisée par la cloche.
  function lireMessages(compte) {
    messages = (compte?.notifications || []).map(item => ({
      avant: item.avant, apres: item.apres,
      id: patient.id, numero: item.numero, reference: item.reference, sujet: sujets[item.type], time: Number(item.instant), read: Boolean(Number(item.lu))
    }));
  }

  // Chercher les nouveautés au retour sur l'onglet et à l'ouverture de la cloche. Sans nouveauté, rien n'est redessiné.
  async function actualiserMessages(automatique = false) {
    if (!patient || document.hidden) return;
    const compte = (await api(null, automatique)).patient;
    if (compte?.id !== patient.id) { location.reload(); return; }
    const dernier = compte.notifications[0];
    if (dernier?.numero === messages[0]?.numero) return;
    lireMessages(compte);
    document.querySelectorAll(bellSelector).forEach(bell => {
      updateBadge(bell);
      if (!bell.querySelector('.notification-detail')) showList(bell);
    });
    if (!reference || messages.some(m => m.reference === reference)) {
      window.dispatchEvent(new Event('bolingo-rdv'));
    }
  }

  // Point rouge et texte pour lecteur d'écran selon le nombre de messages non lus.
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

  // Ouvrir un message et l'enregistrer comme lu. En cas d'échec, il redevient non lu.
  function showDetail(bell, message, index) {
    if (!message.read) {
      message.read = true;
      updateBadge(bell);
      api({action: 'lecture', numero: message.numero}).catch(() => {
        message.read = false;
        updateBadge(bell);
      });
    }
    const panel = bell.querySelector('.header-notifications-menu');
    panel.innerHTML = `<button type="button" class="notification-back">← Retour aux notifications</button>
      <article class="notification-detail">
        <h3>Inscription confirmée</h3><p class="notification-from">Clinique Bolingo</p>
        <p>Votre ID patient est <strong></strong>.</p>
        <p>Conservez cet identifiant pour vos échanges avec la clinique.</p>
      </article>`;
    if (message.sujet && message.reference) {
      panel.querySelector('h3').textContent = message.sujet;
      panel.querySelector('strong').parentElement.textContent = 'Référence ' + message.reference;
      const link = document.createElement('a');
      link.href = 'rendez-vous.html?rdv=' + encodeURIComponent(message.reference) + '#confirmation';
      link.textContent = 'Consulter le rendez-vous';
      const suite = panel.querySelector('article p:last-child');
      if (message.avant) {
        const detail = document.createElement('p');
        detail.textContent = message.apres
          ? 'Le rendez-vous du ' + message.avant + ' est déplacé au ' + message.apres + ' (heure de Kinshasa).'
          : 'Consultation du ' + message.avant + ' (heure de Kinshasa).';
        suite.before(detail);
      }
      suite.replaceChildren(link);
    } else {
      panel.querySelector('strong').textContent = message.id;
    }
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

  // Dessiner la liste des notifications dans le panneau de la cloche.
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
      if (message.sujet && message.reference) {
        row.querySelector('.notification-subject').textContent = message.sujet;
        row.querySelector('.notification-preview').textContent = message.apres
          ? 'Nouvel horaire le ' + message.apres : 'Référence ' + message.reference;
      }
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
    document.querySelectorAll(bellSelector).forEach(showList);
  }

  // Fermer les menus ouverts quand le visiteur clique, défile ou se déplace ailleurs.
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
    if (!event.target.matches(bellSelector)) return;
    if (event.target.open) actualiserMessages().catch(() => {});
    else showList(event.target);
  }, true);
  document.addEventListener('visibilitychange', () => actualiserMessages(true).catch(() => {}));
  document.addEventListener('keydown', event => {
    if (event.key !== 'Escape') return;
    document.querySelectorAll(openPatientMenus).forEach(details => {
      details.open = false;
      details.querySelector('summary').focus({preventScroll: true});
    });
  });
  // Fonctions offertes à inscription.js et planning.js.
  window.BolingoNotifications = {refresh, registered() {
    tabs?.postMessage('session');
  }};
  if (!document.querySelector('.registration-page')) {
    const ready = refresh();
    if (booking) {
      window.BolingoReservation = {
        ready,
        async demander(fields) {
          const response = await fetch('../api/rendez-vous.php', {
            method: 'POST',
            headers: {'X-CSRF-Token': csrf},
            body: new URLSearchParams(fields),
            signal: AbortSignal.timeout(15000)
          });
          const data = await response.json();
          if (!response.ok) throw Object.assign(new Error(data.erreur), {status: response.status});
          return data.rdv;
        }
      };
    }
    ready.catch(error => {
      if (booking) document.getElementById('patient-session-status').textContent = errorText(error);
      if (login) document.getElementById('connexion-auth-note').textContent = errorText(error);
    }).finally(() => {
      if (login) login.querySelector('button').disabled = false;
    });
  }
  window.addEventListener('pageshow', event => {
    if (event.persisted) location.reload();
  });
})();
