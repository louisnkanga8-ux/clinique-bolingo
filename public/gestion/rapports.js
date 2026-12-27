// L’impression reprend les dates appliquées et toutes les lignes, même hors de la zone de défilement.
const imprimer = document.getElementById('imprimer-rapport');
if (imprimer) {
  imprimer.hidden = false;
  imprimer.addEventListener('click', () => window.print());
}

// Le papier montre toutes les salles et tous les médecins, puis l’écran retrouve son état.
let ouvertsPourImpression = [];
window.addEventListener('beforeprint', () => {
  ouvertsPourImpression = [...document.querySelectorAll('.anneaux-suite:not([open])')];
  ouvertsPourImpression.forEach(volet => { volet.open = true; });
});
window.addEventListener('afterprint', () => {
  ouvertsPourImpression.forEach(volet => { volet.open = false; });
  ouvertsPourImpression = [];
});
