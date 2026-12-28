<?php
/*
 * Formulaires des paramètres : compte, rôle, mot de passe, état du compte et coordonnées de la clinique.
 */
use const Bolingo\Personnel\PROFILS;

$initial = $clinique ?? $ficheCompte ?? [];
$valeur = static function (string $champ, string $colonne) use ($initial): string {
    $v = $_POST[$champ] ?? $initial[$colonne] ?? '';
    return is_string($v) || is_int($v) ? echapper((string) $v) : '';
};
$identite = in_array($modeCompte, ['ajouter','modifier'], true);
$profilChoisi = $valeur('profil','Profil');
$retour = $personnel ? '?page=' . $accueil : ($modeCompte === 'clinique' ? '?page=parametres&mode=clinique'
    : ($avecId && $modeCompte !== 'modifier' ? '?page=parametres&mode=modifier&id=' . $idCompte : '?page=parametres'));
?>
<?php if ($modeCompte === 'modifier'): ?>
  <nav class="actions-compte" aria-label="Sécurité du compte">
    <?php if ($moi): ?>
      <a href="?page=compte">Changer mon mot de passe</a>
    <?php else: ?>
      <a href="<?= $lien('reinitialiser', $idCompte) ?>">Réinitialiser le mot de passe</a>
      <?php if ($ficheCompte['Actif']): ?>
        <a class="desactiver" href="<?= $lien('desactiver', $idCompte) ?>">Désactiver le compte</a>
      <?php else: ?>
        <a href="<?= $lien('activer', $idCompte) ?>">Réactiver le compte</a>
      <?php endif; ?>
    <?php endif; ?>
  </nav>
<?php endif; ?>
<form method="post" autocomplete="off" class="panel settings-panel med-form">
  <input type="hidden" name="csrf" value="<?= echapper($csrf) ?>">
  <input type="hidden" name="mode" value="<?= $modeCompte ?>">
  <input type="hidden" name="id" value="<?= $idCompte ?>">
  <?php if ($initial): ?><input type="hidden" name="revision" value="<?= $valeur('revision','Revision') ?>"><?php endif; ?>
  <?php if ($identite || $modeCompte === 'clinique'): ?>
    <h2><?= $identite ? 'Identité et accès' : 'Coordonnées publiques' ?></h2>
    <div class="form-grid">
      <label class="field"><?= $identite ? 'Nom affiché' : 'Nom de la clinique' ?>
        <input name="nom" required maxlength="<?= $identite ? 100 : 120 ?>" value="<?= $valeur('nom','Nom') ?>">
      </label>
      <label class="field">Adresse e-mail<input type="email" name="email" required maxlength="254" value="<?= $valeur('email','Email') ?>"></label>
      <?php if ($identite): ?>
        <label class="field">Rôle
          <select name="profil" id="role-compte" required>
            <option value="">Choisir un rôle</option>
            <?php foreach (PROFILS as $cle=>$libelle):
                if ($moi && $cle !== 'administrateur') continue; ?>
              <option value="<?= $cle ?>"<?= $profilChoisi === $cle ? ' selected' : '' ?>><?= $libelle ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label class="field">Fiche médecin associée
          <select name="medecin" id="medecin-compte">
            <option value="">Choisir un médecin</option>
            <?php foreach ($praticiens as $m): ?>
              <option value="<?= echapper($m['ID_Medecin']) ?>"<?= $valeur('medecin','ID_Medecin') === echapper($m['ID_Medecin']) ? ' selected' : '' ?>>
                <?= echapper('Dr ' . $m['nom'] . ' · ' . $m['ID_Medecin']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <small>Uniquement les fiches sans autre compte associé.</small>
        </label>
      <?php else: ?>
        <label class="field">Téléphone<input name="telephone" type="tel" maxlength="30" required value="<?= $valeur('telephone','Telephone') ?>"></label>
        <label class="field full-width">Adresse<textarea name="adresse" required maxlength="300" rows="2"><?= $valeur('adresse','Adresse') ?></textarea></label>
      <?php endif; ?>
    </div>
    <?php if ($identite): ?>
      <details class="droits-profils">
        <summary>Consulter les permissions par rôle</summary>
        <p><strong>Administrateur</strong> — Accès à toutes les rubriques, aux rapports et aux comptes.</p>
        <p><strong>Réceptionniste</strong> — Gestion des patients et rendez-vous, consultation des médecins, spécialités et salles.</p>
        <p><strong>Médecin</strong> — Accès à son planning et clôture de ses consultations.</p>
      </details>
    <?php else: ?>
      <h2>Accueil et rendez-vous</h2>
      <p class="rdv-indication">Les heures d’accueil du lundi au vendredi sont publiées sur la page Contact. Les créneaux dépendent des plannings des médecins et des salles.</p>
      <div class="form-grid">
        <label class="field">Ouverture<input type="time" required name="ouverture" value="<?= $valeur('ouverture','Ouverture') ?>"></label>
        <label class="field">Fermeture<input type="time" required name="fermeture" value="<?= $valeur('fermeture','Fermeture') ?>"></label>
        <label class="field">Durée des nouvelles consultations
          <select name="duree" required>
            <?php foreach ($durees as $minutes): ?>
              <option value="<?= $minutes ?>"<?= $valeur('duree','Duree') === (string) $minutes ? ' selected' : '' ?>><?= $minutes ?> minutes</option>
            <?php endforeach; ?>
          </select>
        </label>
        <label class="checkbox-label"><input name="alerte" type="checkbox" value="1"<?= ($methode === 'POST' ? isset($_POST['alerte']) : $clinique['Alerte_Attente']) ? ' checked' : '' ?>>Signaler les demandes en attente sur la cloche du personnel</label>
      </div>
    <?php endif; ?>
  <?php elseif ($modeCompte === 'desactiver'): ?>
    <p>La personne perdra l’accès à son espace. Son compte, ses actions et ses rendez-vous seront conservés. La désactivation ne retire pas les disponibilités du médecin.</p>
  <?php elseif ($modeCompte === 'activer'): ?>
    <p>La personne pourra se reconnecter avec son rôle actuel et son dernier mot de passe.</p>
  <?php endif; ?>
  <?php if (in_array($modeCompte, ['mot','ajouter','reinitialiser'], true)): ?>
    <h2><?= $personnel ? 'Changer mon mot de passe' : 'Mot de passe temporaire' ?></h2>
    <?php if (!$personnel): ?>
      <p class="rdv-indication">Transmettez ce mot de passe en privé. Le titulaire devra le remplacer à la prochaine connexion.</p>
    <?php elseif ($agent['Doit_Changer']): ?>
      <p class="rdv-indication">Remplacez votre mot de passe temporaire avant d’accéder à votre espace.</p>
    <?php endif; ?>
    <div class="form-grid">
      <label class="field"><?= $personnel ? 'Nouveau mot de passe' : 'Mot de passe temporaire' ?>
        <input type="password" name="nouveau" autocomplete="new-password" required minlength="15" maxlength="72">
        <small>15 caractères minimum, 72 octets maximum.</small>
      </label>
      <label class="field">Confirmer le mot de passe
        <input type="password" name="confirmation" autocomplete="new-password" required minlength="15" maxlength="72">
      </label>
    </div>
  <?php endif; ?>
  <div class="confirmation-compte">
    <label class="field">Votre mot de passe actuel
      <input type="password" name="actuel" required autocomplete="current-password" maxlength="72">
      <?php if (!$personnel): ?><small>Confirmez cette opération avec votre mot de passe administrateur.</small><?php endif; ?>
    </label>
  </div>
  <div class="form-actions">
    <?php if (!$agent['Doit_Changer']): ?><a class="btn btn-outline" href="<?= echapper($retour) ?>"><?= $modeCompte === 'clinique' ? 'Rétablir les valeurs' : 'Retour' ?></a><?php endif; ?>
    <button class="btn <?= $modeCompte === 'desactiver' ? 'btn-danger' : 'btn-primary' ?>" type="submit"><?= match ($modeCompte) {
        'ajouter'=>'Créer le compte', 'desactiver'=>'Confirmer la désactivation', 'activer'=>'Réactiver le compte',
        'reinitialiser'=>'Réinitialiser le mot de passe', 'mot'=>'Changer mon mot de passe', default=>'Enregistrer les modifications',
    } ?></button>
  </div>
</form>
