/*
 * COORDONNÉES DE LA CLINIQUE. Remplacer l'adresse, le téléphone, l'e-mail et les horaires écrits dans le
 * HTML par ceux que l'administration a enregistrés dans Paramètres. Chargé par l'accueil, À propos, Services, Médecins et Contact.
 */
// Les pages statiques gardent leurs coordonnées de démonstration en l’absence de PHP.
(async () => {
  const find = selector => document.querySelector(selector);
  let fiche;
  try {
    const response = await fetch('../api/clinique.php', {cache: 'no-store'});
    if (!response.ok) return;
    fiche = await response.json();
  } catch { return; }

  const adresse = fiche.Adresse.replace(/\n+/g, ', ');
  // Pied de page : téléphone, e-mail et adresse, dans cet ordre.
  const contact = document.querySelectorAll('.footer-contact span');
  for (const [i, valeur] of [fiche.Telephone, fiche.Email, adresse].entries()) {
    const ligne = contact[i];
    if (ligne) ligne.replaceChildren(ligne.querySelector('img'), valeur);
  }
  const copyright = find('.footer-bottom span');
  if (copyright) copyright.textContent = '© ' + new Date().getFullYear() + ' ' + fiche.Nom;
  // La suite concerne uniquement la page Contact. Les autres pages s'arrêtent ici.
  const telephone = find('.contact-card-value[href^="tel:"]');
  if (!telephone) return;
  telephone.textContent = fiche.Telephone;
  telephone.href = 'tel:' + fiche.Telephone.replace(/[^\d+]/g, '');
  const email = find('.contact-card-value[href^="mailto:"]');
  email.textContent = fiche.Email;
  email.href = 'mailto:' + encodeURIComponent(fiche.Email).replace('%40', '@');
  const formulaire = find('.contact-form');
  if (formulaire) formulaire.action = email.href + '?subject=' + encodeURIComponent('Contact - ' + fiche.Nom);
  const lieu = find('address.contact-card-value');
  lieu.replaceChildren();
  fiche.Adresse.split('\n').forEach((ligne, index) => {
    if (index) lieu.append(document.createElement('br'));
    lieu.append(ligne);
  });
  const carte = find('.contact-map');
  if (carte) {
    carte.setAttribute('aria-label', 'Localisation de ' + fiche.Nom);
    const intro = carte.parentElement.querySelector('.panel-intro');
    if (intro) intro.textContent = adresse;
    // Le plan illustré correspond uniquement à l’adresse de démonstration.
    if (adresse !== '123 Avenue de la Santé, Kinshasa, RDC') {
      carte.remove();
      lieu.parentElement.querySelector('p')?.remove();
    }
  }
  const lien = find('.map-link');
  if (lien) lien.href = 'https://www.openstreetmap.org/search?query=' + encodeURIComponent(adresse);
  const horaires = fiche.Ouverture.replace(':', ' h ') + ' – ' + fiche.Fermeture.replace(':', ' h ');
  const semaine = find('[data-horaire-semaine]');
  if (semaine) semaine.textContent = horaires;
  const rappel = telephone.parentElement.querySelector('p');
  if (rappel) rappel.textContent = 'Lun. – ven., ' + horaires;
})();
