/*
 * PLANNING : annuaire des médecins, prise de rendez-vous, reçu et espace patient.
 * Chargé par medecins.html et rendez-vous.html.
 *
 * Pour lire ce fichier, commencer par start(), tout en bas. Elle choisit la vue selon l'adresse :
 *   directory()               medecins.html : cartes, recherche et filtres
 *   booking()                 rendez-vous.html : service, médecin, date, heure, confirmation
 *   showReceipt()             rendez-vous.html?rdv=RÉFÉRENCE : reçu du rendez-vous
 *   afficherMonProfil()       rendez-vous.html?vue=mon-profil
 *   afficherMesRendezVous()   rendez-vous.html?vue=mes-rendez-vous
 *
 * Forme des données reçues (data) :
 *   du, au      premier et dernier jour affichés, au format AAAA-MM-JJ
 *   minutes     durée d'une consultation
 *   medecins    liste de {id, nom, specialite, jours}, où jours associe une date à ses heures libres,
 *               par exemple {"2027-01-04": ["09:00", "09:30"]}
 */
// Les dates de l'API sont déjà celles de Kinshasa. Les manipuler en UTC
// évite que le navigateur ne décale le jour selon le pays du visiteur.
(() => {
  // Raccourcis : $ renvoie le premier élément trouvé, all renvoie tous les éléments dans un tableau.
  const $ = selector => document.querySelector(selector);
  const all = selector => [...document.querySelectorAll(selector)];
  const day = iso => new Date(iso + 'T00:00:00Z');
  const format = (iso, options = {day: 'numeric', month: 'long', year: 'numeric'}) =>
    day(iso).toLocaleDateString('fr-FR', {...options, timeZone: 'UTC'});
  // Créer un élément avec textContent : une valeur venue de la base reste du texte, jamais du HTML.
  const text = (tag, value, className = '') => {
    const node = document.createElement(tag);
    node.className = className;
    node.textContent = value;
    return node;
  };
  // Comparer sans accents ni majuscules : « Pédiatrie » et « pediatrie » deviennent identiques.
  const normalize = s => s.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
  const specialties = data => [...new Set(data.medecins.map(m => m.specialite))];
  const firstDay = m => Object.keys(m.jours)[0];
  const next = (date, time) => 'Prochain créneau le ' +
    format(date, {day: 'numeric', month: 'short'}) + ' à ' + time.replace(':', ' h ');

  /*
   * ANNUAIRE (medecins.html). Remplir la liste des spécialités, distribuer les cartes dans les deux
   * groupes, puis recalculer l'affichage à chaque changement de filtre.
   */
  function directory(data) {
    const search = $('#recherche-medecin');
    const select = $('#specialite');
    const filters = all('.catalogue-filter');
    const note = $('#filtres-note');
    select.replaceChildren(new Option('Toutes les spécialités', ''));
    for (const s of specialties(data)) select.add(new Option(s, s));
    // Un lien de la page Services peut arriver avec une spécialité déjà choisie (?specialite=…).
    const requested = new URLSearchParams(location.search).get('specialite');
    if (requested && specialties(data).includes(requested)) select.value = requested;
    [search, select, ...filters].forEach(control => { control.disabled = false; });

    const featured = $('#meilleurs-medecins .doctors-grid');
    const other = $('#autres-medecins .doctors-grid');
    const profiles = all('.doctor-card');
    // Associer chaque médecin à sa carte et à la ligne qui affiche son prochain créneau.
    const cards = new Map();
    const seen = new Set();
    featured.replaceChildren();
    other.replaceChildren();
    for (const m of data.medecins) {
      // Les portraits, avis et biographies de démonstration restent liés à leurs profils.
      let card = profiles.find(c => c.querySelector('h3').textContent === 'Dr ' + m.nom
        && !c.isConnected && /^DEMO0[1-8]$/.test(m.id));
      if (card && card.querySelector('.doctor-specialty').textContent.trim() !== m.specialite) {
        card.querySelector('.doctor-specialty').textContent = m.specialite;
        // La biographie de démonstration décrivait la spécialité précédente.
        card.querySelector('details')?.remove();
      }
      if (!card) {
        card = text('article', '', 'doctor-card');
        const body = text('div', '', 'doctor-card-body');
        body.append(text('h3', 'Dr ' + m.nom), text('p', m.specialite, 'doctor-specialty'));
        card.append(body);
      }
      const slot = text('a', '', 'planning-link');
      card.querySelector('.doctor-card-body').append(slot);
      cards.set(m, {card, slot});
      // Le premier médecin de chaque spécialité va dans « Nos meilleurs médecins », les suivants dans « Nos autres médecins ».
      (seen.has(m.specialite) ? other : featured).append(card);
      seen.add(m.specialite);
    }
    if (!other.children.length) other.append(text('p', 'Aucun autre médecin à afficher pour le moment.', 'doctors-empty'));

    // « Cette semaine » se termine le dimanche qui suit le premier jour du planning.
    const sunday = day(data.du);
    sunday.setUTCDate(sunday.getUTCDate() + (7 - sunday.getUTCDay()) % 7);
    const end = sunday.toISOString().slice(0, 10);
    // Masquer toutes les cartes, puis réafficher celles qui passent les quatre critères : spécialité, texte, jour, horaire.
    function filter() {
      const period = $('[name="disponibilite"][aria-pressed="true"]').value;
      const time = $('[name="horaire"][aria-pressed="true"]').value;
      const term = normalize(search.value);
      let count = 0;
      for (const [m, {card, slot}] of cards) {
        card.hidden = true;
        if (select.value && select.value !== m.specialite) continue;
        if (!normalize('Dr ' + m.nom + ' ' + m.specialite).includes(term)) continue;
        let match;
        for (const [date, hours] of Object.entries(m.jours)) {
          if (period === 'aujourdhui' && date !== data.du) continue;
          if (period === 'cette-semaine' && date > end) continue;
          const hour = hours.find(h => time === 'tous' || (time === 'matin' ? h < '12:00' : h >= '12:00'));
          if (hour) { match = next(date, hour); break; }
        }
        if (!match && (period !== 'toutes' || time !== 'tous')) continue;
        card.hidden = false;
        count++;
        slot.textContent = match || 'Aucun créneau sur les 28 prochains jours';
        if (match) slot.href = 'rendez-vous.html?medecin=' + encodeURIComponent(m.id);
        else slot.removeAttribute('href');
      }
      $('#meilleurs-medecins').hidden = !count;
      $('#autres-medecins').hidden = !other.querySelector('.doctor-card:not([hidden])') &&
        (count !== data.medecins.length || !count || !!other.querySelector('.doctor-card'));
      note.textContent = count ? count + (count > 1 ? ' médecins' : ' médecin') +
        ' · Disponibilités sur 28 jours, heure de Kinshasa.' : 'Aucun médecin ne correspond à ces critères.';
    }
    search.addEventListener('input', filter);
    select.addEventListener('change', filter);
    // Dans un groupe de boutons, un seul reste enfoncé (aria-pressed), pour l'œil comme pour le lecteur d'écran.
    for (const button of filters) button.onclick = () => {
      for (const b of filters) if (b.name === button.name) b.setAttribute('aria-pressed', String(b === button));
      filter();
    };
    filter();
  }

  /*
   * PRISE DE RENDEZ-VOUS (rendez-vous.html). Les choix s'enchaînent et chaque fonction prépare la suivante :
   * service, doctors(), choose(), calendar(), times(), puis review() pour le récapitulatif.
   * L'état tient dans quatre variables : doctor, date, hour et month.
   */
  function booking(data) {
    const requested = new URLSearchParams(location.search).get('medecin');
    // Seuls les médecins qui ont au moins un jour libre peuvent être réservés.
    const available = data.medecins.filter(firstDay);
    let doctor = available.find(m => m.id === requested) || available[0];
    let date, hour, month;
    const services = $('.service-choices');
    const choices = $('#planning-medecins');
    const hours = $('.time-choices');
    const help = $('#service-help');
    const [previous, following] = all('.calendar-head button');
    const radio = (name, value, checked) => {
      const input = document.createElement('input');
      Object.assign(input, {type: 'radio', name, value, checked});
      return input;
    };

    const confirm = $('#rdv-confirmer');
    const message = $('#confirm-help');
    const instruction = message.textContent;
    // envoi identifie la demande : si le réseau coupe, un nouvel essai retrouve la même demande au lieu d'en créer une deuxième.
    let envoi;
    let sending = false;
    // Envoyer la demande. Le serveur vérifie à nouveau le créneau, car un autre patient a pu le prendre entre-temps.
    confirm.onclick = async () => {
      if (!doctor || !hour || sending) return;
      sending = true;
      confirm.disabled = true;
      const actions = $('.booking-review-actions');
      actions.inert = true;
      confirm.textContent = 'Vérification…';
      message.textContent = 'Demande en attente. Vérification du médecin, de la salle et de vos horaires…';
      try {
        envoi ??= crypto.randomUUID().replaceAll('-', '');
        const rdv = await window.BolingoReservation.demander({medecin: doctor.id, jour: date, heure: hour, minutes: data.minutes, envoi});
        location.replace('rendez-vous.html?rdv=' + encodeURIComponent(rdv.reference) + '#confirmation');
      } catch (error) {
        sending = false;
        actions.inert = false;
        confirm.textContent = 'Confirmer le rendez-vous';
        // 409 : créneau déjà pris. 401 ou 403 : session expirée. 422 : choix refusé. Chaque cas a son message.
        const conflict = error.status === 409;
        const expired = [401, 403].includes(error.status);
        if (conflict || expired) {
          const link = text('a', expired ? 'Se reconnecter' : 'Actualiser les horaires');
          link.href = (expired ? 'connexion.html' : 'rendez-vous.html') + '?medecin=' + encodeURIComponent(doctor.id);
          message.replaceChildren(error.message + ' ', link);
        } else {
          message.textContent = error.status === 422 ? error.message :
            'Réponse indisponible. Vérifiez la cloche ou réessayez pour retrouver votre demande.';
          confirm.disabled = false;
        }
      }
    };

    // Mettre à jour le récapitulatif et bloquer les liens « Continuer » tant que le choix de l'étape manque.
    function review() {
      confirm.disabled = sending || !hour;
      if (!sending) message.textContent = instruction;
      const values = {
        service: doctor?.specialite, medecin: doctor && 'Dr ' + doctor.nom,
        date: date && format(date), heure: hour && hour.replace(':', ' h ') + ' · heure de Kinshasa',
        duree: data.minutes + ' minutes'
      };
      all('[data-recap]').forEach(dd => { dd.textContent = values[dd.dataset.recap] || '—'; });
      for (const link of all('[data-suite]')) {
        const enabled = doctor && (['#medecin', '#date-heure'].includes(link.dataset.suite) || hour);
        if (enabled) {
          link.href = link.dataset.suite;
          link.removeAttribute('aria-disabled');
        } else {
          link.removeAttribute('href');
          link.setAttribute('aria-disabled', 'true');
        }
      }
    }

    // Afficher les heures libres du jour choisi. Changer de jour efface l'heure précédente.
    function times() {
      hour = null;
      envoi = null;
      hours.replaceChildren();
      for (const h of doctor.jours[date] || []) {
        const label = text('label', '', 'time-choice');
        label.append(radio('heure', h, false), text('span', h.replace(':', ' h ')));
        hours.append(label);
      }
      if (!hours.children.length) hours.append(text('p', 'Aucun créneau ce mois-ci.', 'booking-helper'));
      $('.duration-note').textContent = data.minutes + ' minutes · heure de Kinshasa';
      review();
    }

    // Dessiner le mois : les jours libres deviennent des boutons radio, les autres restent en gris.
    function calendar() {
      const body = $('.booking-calendar tbody');
      body.replaceChildren();
      const cursor = day(month + '-01');
      const title = format(month + '-01', {month: 'long', year: 'numeric'});
      $('.calendar-head strong').textContent = title[0].toUpperCase() + title.slice(1);
      previous.disabled = month <= data.du.slice(0, 7);
      following.disabled = month >= data.au.slice(0, 7);
      let row = body.insertRow();
      // getUTCDay() commence au dimanche. Le décalage aligne la grille sur le lundi.
      for (let i = 0; i < (cursor.getUTCDay() + 6) % 7; i++) row.insertCell();
      while (cursor.toISOString().startsWith(month)) {
        const iso = cursor.toISOString().slice(0, 10);
        if (row.cells.length === 7) row = body.insertRow();
        const enabled = !!doctor.jours[iso];
        const label = text(enabled ? 'label' : 'span', cursor.getUTCDate(),
          enabled ? 'calendar-day' : 'calendar-day is-muted');
        if (enabled) {
          const input = radio('jour', iso, iso === date);
          input.setAttribute('aria-label', format(iso));
          label.prepend(input);
        }
        row.insertCell().append(label);
        cursor.setUTCDate(cursor.getUTCDate() + 1);
      }
      times();
    }

    function changeMonth(delta) {
      const cursor = day(month + '-01');
      cursor.setUTCMonth(cursor.getUTCMonth() + delta);
      month = cursor.toISOString().slice(0, 7);
      date = Object.keys(doctor.jours).find(d => d.startsWith(month));
      calendar();
    }
    previous.onclick = () => changeMonth(-1);
    following.onclick = () => changeMonth(1);
    $('.booking-calendar').onchange = event => { date = event.target.value; times(); };
    hours.onchange = event => { hour = event.target.value; review(); };


    // Choisir un médecin ouvre directement son premier jour disponible.
    function choose(m) {
      doctor = m;
      date = firstDay(m);
      month = date.slice(0, 7);
      $('#date-heure .booking-heading p:last-child').textContent = 'Dr ' + m.nom + ' · ' + m.specialite;
      calendar();
    }
    // Lister les médecins de la spécialité choisie.
    function doctors(selected) {
      $('#service-selection').textContent = selected.specialite;
      choices.replaceChildren();
      for (const m of available.filter(d => d.specialite === selected.specialite)) {
        const panel = text('section', '', 'booking-panel');
        const info = text('div', '', 'recommended-doctor');
        if (/^DEMO0[1-8]$/.test(m.id)) {
          const img = new Image();
          img.src = '../assets/images/medecins/portrait-' + m.id.slice(-2) + '-bolingo-400.webp';
          img.alt = '';
          img.className = 'portrait';
          info.append(img);
        }
        const details = text('div', '');
        const d = firstDay(m);
        details.append(text('h2', 'Dr ' + m.nom), text('p', m.specialite, 'doctor-specialty'),
          text('p', next(d, m.jours[d][0]), 'doctor-detail'));
        info.append(details);
        const label = text('label', '', 'doctor-select');
        label.append(radio('medecin', m.id, m === selected), text('span', 'Choisir le Dr ' + m.nom));
        panel.append(info, label);
        choices.append(panel);
      }
      choose(selected);
    }
    choices.onchange = event => choose(available.find(m => m.id === event.target.value));
    const templates = all('.service-choice');
    services.replaceChildren();
    for (const specialty of specialties(data)) {
      let label = templates.find(el => el.querySelector('strong').textContent === specialty);
      if (!label) {
        label = templates[0].cloneNode(true);
        label.querySelector('strong').textContent = specialty;
        label.querySelector('small').textContent = 'Consultation spécialisée.';
      }
      const input = label.querySelector('input');
      input.value = specialty;
      input.disabled = !available.some(m => m.specialite === specialty);
      input.checked = doctor?.specialite === specialty;
      if (input.disabled) label.querySelector('small').textContent = 'Aucun créneau disponible.';
      services.append(label);
    }
    services.onchange = event => doctors(available.find(m => m.specialite === event.target.value));
    help.textContent = doctor ? 'Disponibilités sur 28 jours · heure de Kinshasa.' : 'Aucun créneau disponible sur les 28 prochains jours.';
    if (doctor) doctors(doctor);
    // Empêcher d'ouvrir une étape par son adresse si les choix précédents manquent.
    function guard() {
      if (location.hash === '#confirmation') {
        location.replace(hour ? '#verification' : '#service');
        return;
      }
      if (!doctor && location.hash !== '#service') location.replace('#service');
      else if (doctor && !hour && ['#informations', '#verification'].includes(location.hash)) {
        location.replace('#date-heure');
      }
    }
    if (requested && doctor?.id === requested && !location.hash) location.replace('#date-heure');
    window.addEventListener('hashchange', guard);
    guard();
  }

  /*
   * REÇU (rendez-vous.html?rdv=RÉFÉRENCE#confirmation). Le titre, le message et le bouton
   * « réessayer » dépendent du statut renvoyé par le serveur.
   */
  function showReceipt(rdv) {
    const pending = rdv.statut === 'En attente';
    const confirmed = ['Confirmé', 'Reporté', 'Terminé'].includes(rdv.statut);
    $('#rdv-statut').textContent = rdv.statut === 'Terminé'
      ? 'Consultation terminée' : 'Rendez-vous ' + rdv.statut.toLowerCase();
    $('.confirmation-icon').hidden = !confirmed;
    $('#rdv-message').textContent = pending
      ? 'Votre demande est enregistrée. La vérification reste à terminer.'
      : rdv.statut === 'Reporté' ? 'Votre nouveau créneau est réservé. Retrouvez les horaires mis à jour ci-dessous.'
      : rdv.statut === 'Terminé' ? 'Votre consultation est terminée. Merci pour votre confiance.'
      : confirmed ? 'Votre consultation est confirmée. Retrouvez ce récapitulatif dans vos notifications.'
      : 'Le créneau n’est plus réservé. Vous pouvez choisir un nouveau rendez-vous.';
    $('#rdv-reference').textContent = 'Référence ' + rdv.reference;
    const values = {
      service: rdv.service, medecin: 'Dr ' + rdv.medecin,
      date: format(rdv.jour), heure: [rdv.heure, rdv.fin].filter(Boolean).join(' – ') || 'Heure à préciser',
      salle: confirmed ? rdv.salle : '—'
    };
    all('[data-recu]').forEach(dd => { dd.textContent = values[dd.dataset.recu] || '—'; });
    $('#rdv-recu').hidden = false;
    const retry = $('#rdv-reessayer');
    retry.hidden = !pending;
    retry.onclick = async () => {
      retry.disabled = true;
      try {
        showReceipt(await window.BolingoReservation.demander({verifier: rdv.reference}));
        await window.BolingoNotifications.refresh();
      } catch {
        $('#rdv-message').textContent = 'Vérification indisponible. Actualisez la page pour consulter le statut.';
      } finally {
        retry.disabled = false;
      }
    };
  }

  // Les vues du compte partagent le document de réservation et son lien d’évitement.
  function ouvrirVuePatient(id, titre) {
    const zone = document.getElementById(id);
    all('.booking-step, .booking-skip:not([href="#service"])').forEach(element => element.remove());
    const saut = $('.booking-skip');
    saut.href = '#' + id;
    saut.classList.remove('booking-skip');
    zone.hidden = false;
    document.title = titre + ' · Bolingo';
    document.querySelector('.header-account-menu a[href$="?vue=' + id + '"]')?.setAttribute('aria-current', 'page');
  }

  // MON PROFIL : chaque champ data-profil de la page reçoit la valeur du même nom.
  function afficherMonProfil() {
    ouvrirVuePatient('mon-profil', 'Mon profil');
    const message = $('#profil-message');
    const reessayer = $('#profil-reessayer');
    async function charger() {
      reessayer.hidden = true;
      message.textContent = 'Chargement de votre profil…';
      try {
        const reponse = await fetch('../api/patient.php?vue=mon-profil', {
          cache: 'no-store', signal: AbortSignal.timeout(15000)
        });
        if (reponse.status === 401) {
          location.replace('connexion.html?vue=mon-profil');
          return;
        }
        if (!reponse.ok) throw new Error();
        const {profil} = await reponse.json();
        const sexes = {M: 'Masculin', F: 'Féminin'};
        for (const champ of all('#profil-fiche [data-profil]')) {
          const valeur = profil[champ.dataset.profil];
          champ.textContent = (champ.dataset.profil === 'Sexe' ? sexes[valeur] : valeur) || 'Non renseigné';
        }
        $('#profil-fiche').hidden = false;
        message.textContent = '';
      } catch {
        message.textContent = 'Impossible de charger votre profil pour le moment.';
        reessayer.hidden = false;
      }
    }
    reessayer.onclick = charger;
    charger();
  }

  // MES RENDEZ-VOUS : deux rubriques, « À venir » et « Historique », rechargées quand une notification arrive.
  function afficherMesRendezVous() {
    ouvrirVuePatient('mes-rendez-vous', 'Mes rendez-vous');
    const groupes = $('#mes-rdv-groupes');
    const message = $('#mes-rdv-message');
    const reessayer = $('#mes-rdv-reessayer');

    function rubrique(titre, rendezVous, vide) {
      const section = document.createElement('section');
      section.append(text('h2', titre));
      if (!rendezVous.length) {
        section.append(text('p', vide));
        return section;
      }
      const liste = document.createElement('ul');
      for (const rdv of rendezVous) {
        const ligne = document.createElement('li');
        const description = document.createElement('div');
        const horaire = rdv.heure || 'Heure à préciser';
        description.append(text('strong', format(rdv.jour) + ' · ' + horaire),
          text('p', ['Dr ' + rdv.medecin, rdv.service].filter(Boolean).join(' · ')),
          text('small', 'Réf. ' + rdv.reference));
        const lien = text('a', 'Voir le détail', 'planning-link');
        lien.href = 'rendez-vous.html?rdv=' + encodeURIComponent(rdv.reference) + '#confirmation';
        lien.setAttribute('aria-label', 'Voir le détail du rendez-vous ' + rdv.reference);
        ligne.append(description, text('span', rdv.statut, 'patient-rdv-status'), lien);
        liste.append(ligne);
      }
      section.append(liste);
      return section;
    }

    let enCours;
    async function actualiser() {
      // Abandonner la lecture précédente si une nouvelle démarre, pour garder la réponse la plus récente.
      enCours?.abort();
      const requete = new AbortController();
      enCours = requete;
      reessayer.hidden = true;
      try {
        const reponse = await fetch('../api/rendez-vous.php?vue=mes-rendez-vous', {
          cache: 'no-store', signal: AbortSignal.any([requete.signal, AbortSignal.timeout(15000)])
        });
        if (reponse.status === 401) {
          location.replace('connexion.html?vue=mes-rendez-vous');
          return;
        }
        if (!reponse.ok) throw new Error();
        const donnees = await reponse.json();
        groupes.replaceChildren(
          rubrique('À venir', donnees.aVenir, 'Aucun rendez-vous à venir.'),
          rubrique('Historique', donnees.historique, 'Aucun rendez-vous dans votre historique.')
        );
        message.textContent = '';
      } catch {
        if (requete.signal.aborted) return;
        groupes.replaceChildren();
        message.textContent = 'Impossible de charger vos rendez-vous pour le moment.';
        reessayer.hidden = false;
      }
    }
    reessayer.onclick = actualiser;
    window.addEventListener('bolingo-rdv', actualiser);
    actualiser();
  }

  /*
   * POINT DE DÉPART. Reconnaître la page grâce à ses éléments et à son adresse, vérifier la session du
   * patient (sauf pour l'annuaire, qui est public), charger les données puis lancer la vue.
   */
  async function start() {
    const directoryPage = !!$('#recherche-medecin');
    const ref = new URLSearchParams(location.search).get('rdv');
    if (!directoryPage && !(await window.BolingoReservation.ready)) return;
    if (!directoryPage && !ref) {
      const vue = new URLSearchParams(location.search).get('vue');
      if (vue === 'mon-profil') return afficherMonProfil();
      if (vue === 'mes-rendez-vous') return afficherMesRendezVous();
    }
    if (!directoryPage && ref) {
      if (location.hash !== '#confirmation') location.replace('#confirmation');
      window.addEventListener('hashchange', () => {
        if (location.hash !== '#confirmation') location.replace('rendez-vous.html');
      });
      async function lireRecu() {
        const response = await fetch('../api/rendez-vous.php?reference=' + encodeURIComponent(ref), {cache: 'no-store'});
        if (!response.ok) throw new Error('Reçu indisponible');
        showReceipt((await response.json()).rdv);
      }
      window.addEventListener('bolingo-rdv', () => lireRecu().catch(() => {
        $('#rdv-message').textContent = 'Actualisez la page pour vérifier le dernier horaire.';
      }));
      await lireRecu();
      return;
    }
    const response = await fetch(directoryPage ? '../api/planning.php' : '../api/rendez-vous.php', {cache: 'no-store'});
    if (!response.ok) throw new Error('Planning indisponible');
    const data = await response.json();
    if (directoryPage) directory(data);
    else booking(data);
  }

  // Si le serveur ne répond pas, la page garde sa structure et affiche un message.
  start().catch(() => {
    if ($('#rdv-statut') && new URLSearchParams(location.search).get('rdv')) {
      $('#rdv-statut').textContent = 'Rendez-vous indisponible';
      $('#rdv-message').textContent = 'Vérifiez votre compte ou réessayez dans quelques instants.';
      return;
    }
    const help = $('#service-help') || $('#filtres-note');
    help.textContent = 'Planning indisponible. Actualisez la page pour réessayer.';
    if ($('#service-help') && location.hash) location.replace('#service');
  });
})();
