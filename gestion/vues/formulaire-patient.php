<?php
/*
 * Formulaire d'ajout ou de modification d'un patient. Après une erreur, les réponses saisies sont conservées.
 * À la modification, seules les coordonnées changent : l'identité reste celle de l'inscription.
 */
use const Bolingo\PROVINCES;
use function Bolingo\Gestion\versionPatient;

$retour = $lienPatients($patient ? ['patient' => $patient['ID_Patient']] : []);
$donnees = $methode === 'POST' ? $_POST : ($patient ?? []);
$valeur = static fn(string $nom): string => is_string($donnees[$nom] ?? null) ? $donnees[$nom] : '';
$version = $valeur('version') ?: ($patient ? versionPatient($patient) : bin2hex(random_bytes(32)));
?>
<?php if ($message): ?>
  <p class="retour-rdv retour-erreur" role="alert"><?= echapper($message) ?></p>
<?php endif; ?>
<?php if (http_response_code() === 409): ?>
  <a class="btn btn-outline" href="<?= $retour ?>">Revoir la fiche</a>
<?php else: ?>
  <form class="panel saisie-patient" method="post" autocomplete="off">
    <input type="hidden" name="csrf" value="<?= echapper($csrf) ?>">
    <input type="hidden" name="version" value="<?= echapper($version) ?>">
    <input type="hidden" name="patient" value="<?= echapper($patient['ID_Patient'] ?? '') ?>">
    <?php if (!$patient): ?>
      <h2>Identité</h2>
      <div class="form-grid">
        <?php foreach (['Nom' => 'Nom', 'Postnom' => 'Postnom', 'Prenom' => 'Prénom'] as $champ => $libelle): ?>
          <label class="field"><?= $libelle ?><input name="<?= $champ ?>" value="<?= echapper($valeur($champ)) ?>" maxlength="50" required></label>
        <?php endforeach; ?>
        <label class="field">Sexe
          <select name="Sexe" required>
            <option value="">Sélectionner</option>
            <option value="F"<?= $valeur('Sexe') === 'F' ? ' selected' : '' ?>>Féminin</option>
            <option value="M"<?= $valeur('Sexe') === 'M' ? ' selected' : '' ?>>Masculin</option>
          </select>
        </label>
      </div>
    <?php endif; ?>
    <h2>Coordonnées</h2>
    <div class="form-grid">
      <label class="field">Téléphone
        <input type="tel" name="Telephone" required maxlength="20" value="<?= echapper($valeur('Telephone')) ?>" placeholder="+243 000 000 000" aria-describedby="format-tel">
        <span id="format-tel" class="form-help">Entre 8 et 15 chiffres, indicatif compris.</span>
      </label>
      <label class="field">Province
        <select name="Province" required>
          <option value="">Sélectionner</option>
          <?php foreach (PROVINCES as $province): ?>
            <option<?= $valeur('Province') === $province ? ' selected' : '' ?>><?= echapper($province) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <?php foreach (['Ville', 'Commune'] as $champ): ?>
        <label class="field"><?= $champ ?><input name="<?= $champ ?>" value="<?= echapper($valeur($champ)) ?>" maxlength="50" required></label>
      <?php endforeach; ?>
    </div>
    <div class="rdv-decision">
      <a class="btn btn-outline" href="<?= $retour ?>">Annuler</a>
      <button type="submit" class="btn btn-primary"><?= $patient ? 'Enregistrer les modifications' : 'Inscrire le patient' ?></button>
    </div>
  </form>
<?php endif; ?>
