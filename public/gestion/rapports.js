// L’impression reprend les dates appliquées et toutes les lignes, même hors de la zone de défilement.
const imprimer = document.getElementById('imprimer-rapport');
if (imprimer) {
  imprimer.hidden = false;
  imprimer.addEventListener('click', () => window.print());
}
