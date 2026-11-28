/* Démonstration uniquement : pas de compte, pas de requête réseau, pas de stockage des saisies. */
(() => {
  const form = document.getElementById('registration-form');
  if (!form) return;
  const steps = [...form.querySelectorAll('.registration-step')];
  const title = document.getElementById('registration-title');
  const description = document.getElementById('registration-description');
  const progress = [...document.querySelectorAll('.registration-progress li')];
  const next = document.getElementById('registration-next');
  const back = document.getElementById('registration-back');
  const error = document.getElementById('registration-error');
  const success = document.getElementById('registration-success');
  const titles = ['Faisons connaissance', 'Comment vous joindre ?', 'Tout est correct ?', 'Bienvenue chez Bolingo !'];
  const descriptions = ['Ces informations permettront à la clinique de préparer votre dossier patient.', 'Indiquez votre téléphone et votre lieu de résidence pour faciliter le suivi.', 'Relisez vos informations avant de terminer votre inscription.', 'Vous avez terminé le parcours de démonstration. Aucun compte réel n’a été créé.'];
  let current = 0;

  function showStep(index, focus = true) {
    current = index;
    steps.forEach((step, i) => { step.hidden = i !== index; step.disabled = i !== index; });
    form.hidden = index === 3;
    success.hidden = index !== 3;
    title.textContent = titles[index];
    description.textContent = descriptions[index];
    document.getElementById('registration-step-label').textContent = index === 3 ? 'Démonstration terminée' : `Étape ${index + 1} sur 3`;
    progress.forEach((item, i) => {
      item.classList.toggle('is-complete', i < index);
      if (i === index) item.setAttribute('aria-current', 'step'); else item.removeAttribute('aria-current');
      item.querySelector('.registration-number').textContent = i < index ? '✓' : String(i + 1);
    });
    back.hidden = index === 0;
    next.textContent = index === 2 ? 'Confirmer l’inscription' : 'Continuer →';
    error.hidden = true;
    if (index === 2) form.querySelectorAll('[data-review]').forEach(output => {
      const input = form.elements.namedItem(output.dataset.review);
      output.textContent = input.tagName === 'SELECT' ? input.selectedOptions[0].textContent : input.value.trim();
    });
    if (focus) title.focus({preventScroll: false});
  }

  function validate(index) {
    const fields = [...steps[index].querySelectorAll('input, select')];
    // Les fieldsets masqués sont désactivés ; réactiver seulement pendant cette validation.
    steps[index].disabled = false;
    let invalid;
    fields.forEach(input => {
      input.setCustomValidity('');
      input.value = input.value.trim();
      if (!input.value) input.setCustomValidity('Veuillez renseigner ce champ.');
      if (input.name === 'Telephone' && input.value) {
        const digits = input.value.replace(/\D/g, '');
        if (!/^\+?[0-9 ().-]+$/.test(input.value) || digits.length < 8 || digits.length > 15) input.setCustomValidity('Saisissez un numéro de téléphone de 8 à 15 chiffres.');
      }
      const valid = input.checkValidity();
      input.toggleAttribute('aria-invalid', !valid);
      if (!valid) { input.setAttribute('aria-invalid', 'true'); invalid ||= input; }
    });
    if (invalid) {
      showStep(index, false);
      error.textContent = 'Vérifiez les champs indiqués avant de continuer.';
      error.hidden = false;
      invalid.focus();
      invalid.reportValidity();
      return false;
    }
    steps[index].disabled = current !== index;
    return true;
  }

  form.addEventListener('submit', event => {
    event.preventDefault();
    if (current < 2) { if (validate(current)) showStep(current + 1); return; }
    if (!validate(0) || !validate(1)) return;
    const persisted = window.BolingoDemo?.complete() || false;
    document.getElementById('registration-storage-status').textContent = persisted
      ? 'La notification fictive reste disponible dans cet onglet. Vos coordonnées ne sont pas sauvegardées.'
      : 'La notification est disponible sur cette page. Le navigateur ne permet pas de la conserver pendant la navigation.';
    showStep(3);
  });
  back.addEventListener('click', () => showStep(Math.max(0, current - 1)));
  form.querySelectorAll('[data-edit-step]').forEach(button => button.addEventListener('click', () => showStep(Number(button.dataset.editStep))));
  form.addEventListener('input', event => {
    if (typeof event.target.setCustomValidity === 'function') { event.target.setCustomValidity(''); event.target.removeAttribute('aria-invalid'); }
  });
  document.getElementById('registration-cancel').addEventListener('click', () => form.reset());
  document.getElementById('registration-restart').addEventListener('click', () => {
    form.reset();
    form.querySelectorAll('input, select').forEach(input => { input.setCustomValidity(''); input.removeAttribute('aria-invalid'); });
    showStep(0);
  });

  next.disabled = false;
  showStep(0, false);
})();
