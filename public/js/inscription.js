/*
 * INSCRIPTION en trois étapes (inscription.html) : identité, coordonnées, vérification.
 * Les étapes sont dans la même page. showStep() affiche l'une d'elles, validate() contrôle ses champs,
 * puis l'envoi final transmet les huit champs à public/api/inscription.php.
 */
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
  const descriptions = ['Ces informations permettront à la clinique de préparer votre dossier patient.', 'Indiquez votre téléphone et votre lieu de résidence pour faciliter le suivi.', 'Relisez vos informations avant de terminer votre inscription.', 'Votre dossier patient a bien été enregistré.'];
  let current = 0;

  // Afficher une étape et désactiver les autres. La quatrième vue (index 3) est la confirmation.
  function showStep(index, focus = true) {
    current = index;
    steps.forEach((step, i) => { step.hidden = i !== index; step.disabled = i !== index; });
    form.hidden = index === 3;
    success.hidden = index !== 3;
    title.textContent = titles[index];
    description.textContent = descriptions[index];
    document.getElementById('registration-step-label').textContent = index === 3 ? 'Inscription confirmée' : `Étape ${index + 1} sur 3`;
    progress.forEach((item, i) => {
      item.classList.toggle('is-complete', i < index);
      if (i === index) item.setAttribute('aria-current', 'step'); else item.removeAttribute('aria-current');
      item.querySelector('.registration-number').textContent = i < index ? '✓' : String(i + 1);
    });
    back.hidden = index === 0;
    next.textContent = index === 2 ? 'Confirmer l’inscription' : 'Continuer →';
    error.hidden = true;
    // À la vérification, recopier les réponses. Pour une liste, montrer son libellé et non sa valeur.
    if (index === 2) form.querySelectorAll('[data-review]').forEach(output => {
      const input = form.elements.namedItem(output.dataset.review);
      output.textContent = input.tagName === 'SELECT' ? input.selectedOptions[0].textContent : input.value.trim();
    });
    if (focus) title.focus({preventScroll: false});
  }

  // Contrôler une étape dans le navigateur pour aider le patient. Le serveur refait tous les contrôles.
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

  let busy = false;
  // attempt contient le numéro de parcours et le jeton de sécurité donnés par le serveur.
  let attempt;

  // Appeler l'API avec une limite de vingt secondes et transformer un refus en message lisible.
  async function request(options) {
    const response = await fetch(form.action, {cache: 'no-store', signal: AbortSignal.timeout(20000), ...options});
    if (!response.headers.get('Content-Type')?.includes('application/json')) {
      throw new Error('Ouvrez le site avec le serveur PHP de la clinique pour enregistrer le dossier.');
    }
    const result = await response.json();
    if (!response.ok) {
      if (response.status === 403) {
        history.replaceState(null, '');
        attempt = null;
      }
      throw new Error(result.erreur || 'Enregistrement indisponible. Réessayez.');
    }
    return result;
  }

  // Afficher l'ID patient reçu, puis vider le formulaire.
  function displayReceipt(id) {
    if (!/^PAT[0-9]{7}$/.test(id)) throw new Error('Confirmation indisponible. Réessayez.');
    success.querySelector('.registration-id strong').textContent = id;
    form.reset();
    form.querySelectorAll('[data-review]').forEach(output => { output.textContent = ''; });
    showStep(3);
    window.BolingoNotifications.refresh().catch(() => {
      success.querySelector('.registration-advice').textContent = 'Notez votre ID patient pour vos échanges avec la clinique.';
    });
  }

  // Bloquer le formulaire pendant l'envoi pour empêcher un double clic.
  function setBusy(value) {
    busy = value;
    form.inert = value;
    form.setAttribute('aria-busy', String(value));
    next.disabled = value;
    if (current === 2) next.textContent = value ? 'Enregistrement…' : 'Confirmer l’inscription';
  }

  function showError(failure) {
    error.textContent = failure instanceof TypeError || failure.name === 'TimeoutError'
      ? 'Le serveur est inaccessible. Vérifiez la connexion et réessayez sur cette page.'
      : failure.message;
    error.hidden = false;
  }

  // Demander un parcours au serveur. Gardé dans l'historique, il permet de retrouver l'ID après une actualisation.
  async function prepare() {
    const headers = {};
    if (history.state?.parcours) headers['X-Parcours'] = history.state.parcours;
    attempt = await request({headers});
    history.replaceState({parcours: attempt.parcours}, '');
    if (attempt.id) displayReceipt(attempt.id);
  }

  // Le même bouton fait avancer aux étapes 1 et 2, puis enregistre le dossier à l'étape 3.
  form.addEventListener('submit', async event => {
    event.preventDefault();
    if (busy) return;
    if (current < 2) {
      if (validate(current)) showStep(current + 1);
      return;
    }
    if (current !== 2 || !validate(0) || !validate(1)) return;

    // FormData(form) omettrait les champs des deux étapes désactivées.
    const body = new URLSearchParams();
    for (const field of form.querySelectorAll('input[name], select[name]')) {
      body.set(field.name, field.value.trim());
    }
    error.hidden = true;
    setBusy(true);
    try {
      if (!attempt) await prepare();
      if (current === 3) return;
      const result = await request({
        method: 'POST',
        headers: {'X-Parcours': attempt.parcours, 'X-CSRF-Token': attempt.csrf},
        body
      });
      window.BolingoNotifications.registered();
      displayReceipt(result.id);
    } catch (failure) {
      showError(failure);
    } finally {
      setBusy(false);
    }
  });
  back.addEventListener('click', () => showStep(Math.max(0, current - 1)));
  form.querySelectorAll('[data-edit-step]').forEach(button => button.addEventListener('click', () => showStep(Number(button.dataset.editStep))));
  form.addEventListener('input', event => {
    if (typeof event.target.setCustomValidity === 'function') { event.target.setCustomValidity(''); event.target.removeAttribute('aria-invalid'); }
  });
  document.getElementById('registration-cancel').addEventListener('click', () => form.reset());
  showStep(0, false);
  // Page actualisée après un envoi : demander au serveur si le dossier existe déjà.
  if (history.state?.parcours) {
    setBusy(true);
    prepare().catch(showError).finally(() => setBusy(false));
  } else {
    next.disabled = false;
  }
})();
