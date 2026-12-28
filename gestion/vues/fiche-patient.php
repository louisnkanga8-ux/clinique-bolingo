<?php
/*
 * Fiche d'un patient : identité, coordonnées et historique de ses rendez-vous.
 */
use const Bolingo\Gestion\STATUTS;
use function Bolingo\Gestion\{dateFrancaise, nomPatient};
$ref = ['patient' => $patient['ID_Patient']];
?>
<?php if ($alertePatient && $alertePatient[0] === $patient['ID_Patient']): ?>
  <p class="retour-rdv retour-succes" role="status"><?= echapper($alertePatient[1]) ?></p>
<?php endif; ?>
<div class="med-sections">
  <section class="panel fiche-carte" aria-labelledby="titre-fiche">
    <header class="fiche-tete">
      <p class="fiche-reference">Patient</p>
      <h2 id="titre-fiche"><?= echapper(nomPatient($patient)) ?></h2>
      <p>ID patient · <?= echapper($patient['ID_Patient']) ?></p>
    </header>
    <div class="fiche-corps">
      <div class="fiche-bloc">
        <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 3h3l2 5-2.5 1.5a11 11 0 0 0 5 5L14 12l5 2v3a2 2 0 0 1-2 2A14 14 0 0 1 3 5a2 2 0 0 1 2-2Z"/></svg>
        <p><strong><?= echapper($patient['Telephone'] ?: 'Non renseigné') ?></strong><small>Téléphone</small></p>
      </div>
      <dl class="fiche-details fiche-details-large">
        <?php foreach (['Nom' => 'Nom', 'Postnom' => 'Postnom', 'Prenom' => 'Prénom', 'Sexe' => 'Sexe',
            'Province' => 'Province', 'Ville' => 'Ville', 'Commune' => 'Commune'] as $champ => $libelle): ?>
          <div><dt><?= $libelle ?></dt><dd><strong><?= echapper($patient[$champ] ?: '—') ?></strong></dd></div>
        <?php endforeach; ?>
      </dl>
    </div>
    <footer class="fiche-pied">
      <a class="fiche-action" href="<?= $lienPatients($ref + ['mode' => 'modifier']) ?>">Modifier les coordonnées</a>
    </footer>
  </section>
  <section class="panel rdv-panel" id="historique">
    <div class="panel-heading"><h2>Rendez-vous du patient</h2><span class="rdv-total"><?= $historique['total'] ?> au total</span></div>
    <?php if (!$historique['lignes']): ?>
      <p class="rdv-vide">Ce patient n’a encore aucun rendez-vous.</p>
    <?php else: ?>
      <p class="form-help">Les consultations en cours et à venir apparaissent en premier. Horaires de Kinshasa.</p>
      <div class="table-wrap" tabindex="0" role="region" aria-label="Rendez-vous du patient">
        <table class="data-table rdv-table">
          <thead><tr><th>Date et horaire</th><th>Médecin</th><th>Salle</th><th>Statut</th></tr></thead>
          <tbody>
            <?php foreach ($historique['lignes'] as $rdv): ?>
              <tr>
                <td data-label="Date et horaire"><strong><?= echapper(dateFrancaise($rdv['Date'])) ?></strong><br>
                  <?= echapper($rdv['debut'] ?? 'Heure à préciser') ?><?= $rdv['fin'] ? ' – ' . echapper($rdv['fin']) : '' ?>
                  <small class="cell-note">Réf. <?= echapper($rdv['ID_RDV']) ?></small></td>
                <td data-label="Médecin">Dr <?= echapper($rdv['medecin_nom']) ?><small class="cell-note"><?= echapper($rdv['Specialite'] ?? '') ?></small></td>
                <td data-label="Salle"><?= echapper($rdv['salle_nom']) ?></td>
                <td data-label="Statut"><span class="badge badge-<?= STATUTS[$rdv['Statut']] ?? 'purple' ?>"><?= echapper($rdv['Statut']) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php if ($historique['pages'] > 1): ?>
        <?php
            $pagination = $historique;
            $libellePagination = 'Pages de l’historique';
            $lienPageHtml = static fn(int $n): string => $lienPatients($ref + ['historique' => $n]) . '#historique';
            require $vues . 'pagination.php';
        ?>
      <?php endif; ?>
    <?php endif; ?>
  </section>
</div>
