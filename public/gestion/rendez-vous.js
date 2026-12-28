/*
 * RENDEZ-VOUS de la gestion. Première partie : actualiser les listes toutes les 15 secondes.
 * Deuxième partie : charger les créneaux du report et gérer les volets d'action.
 */
// Les filtres, la position de lecture et les fiches ouvertes restent en place.
(() => {
  const zones = [...document.querySelectorAll('[data-rdv-zone]')];
  const versions = new Map(zones.map(zone => [zone, zone.textContent]));
  let enCours = false;
  /*
   * Recharger la page en arrière-plan et remplacer uniquement les zones dont le texte a changé.
   * Une zone en cours d'utilisation (champ actif ou fiche ouverte) attend le passage suivant.
   */
  async function actualiser() {
    if (enCours || document.hidden) return;
    enCours = true;
    try {
      const reponse = await fetch(location.href, {
        headers: {'X-Bolingo-Refresh': '1'},
        cache: 'no-store',
        signal: AbortSignal.timeout(12000)
      });
      // Session expirée ou droit retiré : revenir à l'entrée de la gestion.
      if ([401, 403].includes(reponse.status) || reponse.redirected) {
        location.replace('/gestion/');
        return;
      }
      if (!reponse.ok) return;
      const contenu = new DOMParser().parseFromString(await reponse.text(), 'text/html');
      const indicateur = document.querySelector('.notification-dot');
      if (indicateur) indicateur.hidden = !contenu.querySelector('.notification-dot:not([hidden])');
      for (const zone of zones) {
        const source = contenu.querySelector('[data-rdv-zone="' + zone.dataset.rdvZone + '"]');
        if (!source || versions.get(zone) === source.textContent) continue;
        if (zone.matches(':focus-within') || zone.querySelector('.record-detail:target')) continue;
        const position = zone.querySelector('.table-wrap')?.scrollLeft;
        versions.set(zone, source.textContent);
        // Rouvrir les consultations dépliées qui figurent encore dans le fil après actualisation.
        const ouverts = new Set([...zone.querySelectorAll('[data-agenda-rdv][open]')].map(volet => volet.dataset.agendaRdv));
        if (ouverts.size) {
          source.querySelectorAll('[data-agenda-rdv]').forEach(volet => { volet.open = ouverts.has(volet.dataset.agendaRdv); });
        }
        zone.replaceChildren(...source.childNodes);
        const table = zone.querySelector('.table-wrap');
        if (table && position) table.scrollLeft = position;
      }
    } catch {
      // Une panne temporaire conserve le dernier tableau chargé.
    } finally {
      enCours = false;
    }
  }
  setInterval(actualiser, 15000);
  document.addEventListener('visibilitychange', actualiser);
  window.addEventListener('pageshow', event => { if (event.persisted) location.reload(); });
})();

// Les formulaires peuvent avoir été remplacés par l'actualisation de la liste.
(() => {
  const dates = new Intl.DateTimeFormat('fr-FR', {
    weekday: 'long', day: 'numeric', month: 'long', year: 'numeric', timeZone: 'UTC'
  });
  // Ouvrir « Reporter » demande au serveur les créneaux encore libres pour ce rendez-vous.
  document.addEventListener('toggle', async event => {
    const panel = event.target;
    if (!panel.matches('.rdv-actions [data-action="reporter"]') || !panel.open) return;
    const form = panel.querySelector('form');
    const {jour, heure, reference, version} = form.elements;
    const valider = form.querySelector('[type="submit"]');
    const note = form.querySelector('[role="status"]');
    const params = new URLSearchParams({page: 'rendez-vous', creneaux: reference.value, version: version.value});
    jour.replaceChildren(new Option('Choisir une date', ''));
    heure.replaceChildren(new Option('Choisir une heure', ''));
    jour.disabled = heure.disabled = valider.disabled = true;
    note.textContent = 'Chargement des disponibilités…';
    try {
      const response = await fetch('?' + params, {cache: 'no-store', signal: AbortSignal.timeout(12000)});
      if (response.redirected) { location.replace('/gestion/'); return; }
      if (!response.headers.get('content-type')?.includes('application/json')) throw new Error();
      const data = await response.json();
      if (!response.ok) {
        note.textContent = data.erreur || 'Actualisez la fiche et réessayez.';
        return;
      }
      for (const date of Object.keys(data.jours)) {
        jour.add(new Option(dates.format(new Date(date + 'T00:00:00Z')), date));
      }
      jour.disabled = jour.options.length === 1;
      note.textContent = jour.disabled ? 'Aucun autre créneau disponible dans les 28 prochains jours.'
        : 'Choisissez un créneau disponible dans les 28 prochains jours.';
      jour.onchange = () => {
        heure.replaceChildren(new Option('Choisir une heure', ''));
        for (const h of data.jours[jour.value] || []) heure.add(new Option(h, h));
        heure.disabled = !jour.value;
        valider.disabled = true;
      };
      heure.onchange = () => { valider.disabled = !jour.value || !heure.value; };
    } catch {
      note.textContent = 'Chargement impossible. Fermez ce volet et rouvrez-le pour réessayer.';
    }
  }, true);
  // Le bouton « Retour » referme le volet et rend le focus au bouton qui l'a ouvert.
  document.addEventListener('click', event => {
    const retour = event.target.closest('.rdv-actions [data-fermer]');
    if (!retour) return;
    const volet = retour.closest('details');
    volet.open = false;
    volet.querySelector('summary').focus();
  });
  // Un seul envoi par formulaire, même en cas de double clic.
  document.addEventListener('submit', event => {
    if (event.target.matches('.rdv-actions form')) event.target.querySelector('[type="submit"]').disabled = true;
  });
})();
