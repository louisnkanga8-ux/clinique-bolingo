<?php
/*
 * Formulaires d'un médecin ou d'une salle. $modeFiche choisit les champs : ajouter ou modifier la fiche,
 * horaire de la semaine, absence du médecin ou fermeture de la salle.
 */
use function Bolingo\Gestion\versionFiche;
use const Bolingo\JOURS;

$initial = $periode ?? ($fiche ?? []);
$valeur = static function (string $cle, string $defaut = '') use ($initial): string {
    $val = $_POST[$cle] ?? $initial[$cle] ?? $defaut;
    return is_string($val) ? echapper($val) : '';
};
$version = $fiche ? versionFiche($fiche) : bin2hex(random_bytes(32));
$hebdo = $modeFiche === 'horaire';
$aujourdhui = new DateTimeImmutable('today', new DateTimeZone('Africa/Kinshasa'));
?>
<?php if ($message): ?><p class="retour-rdv retour-erreur" role="alert"><?= echapper($message) ?></p><?php endif; ?>
<?php if (http_response_code() === 409): ?>
  <a class="btn btn-outline" href="<?= $lienFiche($refFiche) ?>"><?= $fiche ? 'Revenir à la fiche' : 'Revenir à la liste' ?></a>
<?php else: ?>
  <form class="panel med-form" method="post" autocomplete="off">
    <input type="hidden" name="csrf" value="<?= echapper($csrf) ?>">
    <input type="hidden" name="version" value="<?= $valeur('version', $version) ?>">
    <input type="hidden" name="<?= $paramId ?>" value="<?= echapper($idFiche) ?>">
    <input type="hidden" name="mode" value="<?= $modeFiche ?>">
    <input type="hidden" name="periode" value="<?= echapper($idPeriode) ?>">
    <?php if (in_array($modeFiche, ['ajouter','modifier'], true)): ?>
      <?php if ($estSalle): ?>
        <h2>Nom et équipement</h2>
        <p class="rdv-indication">Seules les salles avec un horaire d’ouverture peuvent accueillir des rendez-vous. L’équipement est indiqué à titre informatif.</p>
        <div class="form-grid">
          <label class="field">Nom de la salle
            <input name="Salle" required maxlength="100" value="<?= $valeur('Salle') ?>" placeholder="Ex. Consultation C">
          </label>
          <label class="field">Équipement (facultatif)
            <input name="Equipement" maxlength="100" value="<?= $valeur('Equipement') ?>" placeholder="Ex. Échographe">
          </label>
        </div>
      <?php else: ?>
      <h2>Identité et spécialité</h2>
      <p class="rdv-indication">La fiche alimente l’annuaire public et les rendez-vous. Le compte de connexion du personnel est géré séparément.</p>
      <div class="form-grid">
        <?php foreach (['Nom'=>'Nom','Postnom'=>'Postnom (facultatif)','Prenom'=>'Prénom (facultatif)'] as $cle=>$label): ?>
          <label class="field"><?= $label ?><input name="<?= $cle ?>" maxlength="50" value="<?= $valeur($cle) ?>" <?= $cle === 'Nom' ? 'required' : '' ?>></label>
        <?php endforeach; ?>
        <label class="field">Spécialité
          <select name="Specialite" required>
            <option value="">Choisir une spécialité</option>
            <?php foreach ($specialites as $s): ?>
              <option<?= $valeur('Specialite') === echapper($s) ? ' selected' : '' ?>><?= echapper($s) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
      </div>
      <p class="rdv-indication">Spécialité manquante ? <a class="text-link" href="?page=specialites&amp;mode=ajouter">Ajouter une spécialité</a></p>
      <?php endif; ?>
    <?php else: ?>
      <h2><?= $hebdo ? 'Disponibilité hebdomadaire' : ($estSalle ? 'Période de fermeture' : 'Période d’absence') ?></h2>
      <p class="rdv-indication"><?= $hebdo ? 'Cet horaire se répète le jour choisi entre les deux dates incluses. La réservation exige un médecin et une salle disponibles.' : ($estSalle ? 'La fermeture' : 'L’absence') . ' bloque tous les créneaux entre le début et la fin, y compris les jours intermédiaires.' ?> Les heures sont celles de Kinshasa.</p>
      <div class="form-grid">
        <?php if ($hebdo): ?>
          <label class="field full-width">Jour de la semaine
            <select name="jour" required>
              <option value="">Choisir un jour</option>
              <?php foreach (JOURS as $j): ?><option<?= $valeur('jour') === $j ? ' selected' : '' ?>><?= $j ?></option><?php endforeach; ?>
            </select>
          </label>
        <?php endif; ?>
        <label class="field">Date de début<input type="date" name="debut" value="<?= $valeur('debut', $aujourdhui->format('Y-m-d')) ?>" required></label>
        <label class="field">Date de fin<input type="date" name="fin" value="<?= $valeur('fin', ($hebdo ? $aujourdhui->modify('+1 year') : $aujourdhui)->format('Y-m-d')) ?>" required></label>
        <?php foreach (['h1'=>'Heure de début','h2'=>'Heure de fin'] as $champ=>$label): ?>
          <label class="field"><?= $label ?><input type="time" name="<?= $champ ?>" value="<?= substr($valeur($champ),0,5) ?>" required></label>
        <?php endforeach; ?>
        <?php if (!$hebdo): ?>
          <label class="field full-width">Motif interne (facultatif)<input name="motif" maxlength="150" value="<?= $valeur('motif') ?>"></label>
        <?php endif; ?>
      </div>
    <?php endif; ?>
    <div class="rdv-decision">
      <a href="<?= $lienFiche($refFiche) ?>" class="btn btn-outline">Retour</a>
      <button class="btn btn-primary" type="submit"><?= $modeFiche === 'ajouter' ? ($estSalle ? 'Ajouter la salle' : 'Ajouter le médecin') : 'Enregistrer' ?></button>
    </div>
    <?php if ($periode): ?>
      <details class="native-disclosure med-retrait">
        <summary><?= $hebdo ? 'Désactiver cet horaire' : ($estSalle ? 'Annuler cette fermeture' : 'Annuler cette absence') ?></summary>
        <p class="rdv-indication"><?= $hebdo ? 'Les créneaux de cette plage seront retirés du planning.' : 'Les créneaux compatibles pourront de nouveau être réservés.' ?></p>
        <button class="btn btn-danger" type="submit" name="retirer" value="1" formnovalidate>Confirmer le retrait</button>
      </details>
    <?php endif; ?>
  </form>
<?php endif; ?>
