// Seul un compte médecin peut être rattaché à un dossier de praticien.
const profil = document.querySelector('#role-compte');
const praticien = document.querySelector('#medecin-compte');
if (profil && praticien) {
  function afficherMedecin() {
    const requis = profil.value === 'medecin';
    praticien.disabled = !requis;
    praticien.required = requis;
    praticien.closest('label').hidden = !requis;
  }
  profil.addEventListener('change', afficherMedecin);
  afficherMedecin();
}
