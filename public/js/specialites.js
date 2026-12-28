/*
 * SPÉCIALITÉS de l'accueil et de la page Services. Comparer les cartes écrites dans le HTML avec les
 * spécialités de la base : garder les cartes connues, retirer les absentes, ajouter les nouvelles.
 */
// Conserver les illustrations des services connus. Les autres spécialités
// renvoient vers leurs médecins sans réutiliser la description d’un autre service.
(async () => {
  const home = document.querySelector('.home-services-grid');
  const grid = home || document.querySelector('.services-grid');
  if (!grid) return;
  const directory = name => 'medecins.html?specialite=' + encodeURIComponent(name);
  const normalize = s => s.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
  let data;
  try {
    const response = await fetch('../api/specialites.php', {cache: 'no-store'});
    if (!response.ok) return;
    data = await response.json();
  } catch {
    // Garder la présentation HTML si le site est ouvert sans serveur PHP.
    return;
  }

  if (home) {
    for (const card of document.querySelectorAll('.home-doctor[data-medecin]')) {
      const name = data.portraits[card.dataset.medecin];
      if (name) card.querySelector('p').textContent = name;
      else card.remove();
    }
    if (!document.querySelector('.home-doctor')) document.querySelector('[aria-labelledby="equipe-titre"]').hidden = true;
  }
  // remaining contient les spécialités de la base qui n'ont pas encore trouvé leur carte.
  const remaining = new Map(data.services.map(s => [normalize(s.nom), s]));
  const existing = [...grid.querySelectorAll(home ? '.compact-service' : '.service-card')];
  const limit = home ? existing.length : Infinity;
  let count = 0;
  for (const card of existing) {
    const title = card.querySelector(home ? 'h3' : 'h2');
    const key = normalize(title.textContent);
    const item = remaining.get(key);
    if (!item) {
      card.remove();
      continue;
    }
    title.textContent = item.nom;
    if (!home) {
      const link = document.createElement('a');
      link.className = 'text-link service-directory';
      link.href = directory(item.nom);
      link.textContent = item.nombre === 1 ? 'Voir le médecin →' : 'Voir les ' + item.nombre + ' médecins →';
      card.querySelector('.service-card-body').append(link);
    }
    count++;
    remaining.delete(key);
  }
  // Sur l’accueil, limiter les raccourcis au nombre de cartes prévu dans la mise en page.
  const extra = home || document.createElement('div');
  for (const item of remaining.values()) {
    if (count >= limit) break;
    const card = document.createElement('a');
    card.className = 'compact-service';
    card.href = directory(item.nom);
    const icon = document.createElement('span');
    icon.className = 'icon-bubble';
    const image = document.createElement('img');
    image.src = '../assets/icons/stethoscope.svg';
    image.width = image.height = 30;
    image.alt = '';
    icon.append(image);
    const body = document.createElement('div');
    const title = document.createElement(home ? 'h3' : 'h2');
    title.textContent = item.nom;
    const label = document.createElement('p');
    label.textContent = item.nombre === 1 ? 'Voir le médecin →' : 'Voir les ' + item.nombre + ' médecins →';
    body.append(title, label);
    card.append(icon, body);
    extra.append(card);
    count++;
  }
  if (!home && extra.childElementCount) {
    extra.className = 'home-services-grid service-additions';
    grid.after(extra);
  }
  if (!count) {
    const empty = document.createElement('p');
    empty.textContent = 'Aucune spécialité disponible pour le moment.';
    grid.append(empty);
  }
})();
