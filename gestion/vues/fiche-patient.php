<?php
use const Bolingo\Gestion\STATUTS;
use function Bolingo\Gestion\dateFrancaise;
$ref = ['patient' => $patient['ID_Patient']];
?>
<?php if ($alertePatient && $alertePatient[0] === $patient['ID_Patient']): ?>
  <p class="retour-rdv retour-succes" role="status"><?= echapper($alertePatient[1]) ?></p>
<?php endif; ?>
<div class="split-layout dossier-patient">
  <section class="panel detail-panel">
    <div class="panel-heading"><h2>Informations du patient</h2></div>
    <dl class="detail-list">
      <?php foreach (['ID_Patient' => 'ID patient', 'Nom' => 'Nom', 'Postnom' => 'Postnom', 'Prenom' => 'Prénom',
          'Sexe' => 'Sexe', 'Telephone' => 'Téléphone', 'Province' => 'Province', 'Ville' => 'Ville', 'Commune' => 'Commune'] as $champ => $libelle): ?>
        <div><dt><?= $libelle ?></dt><dd><?= echapper($patient[$champ] ?: '—') ?></dd></div>
      <?php endforeach; ?>
    </dl>
    <a class="btn btn-outline" href="<?= $lienPatients($ref + ['mode' => 'modifier']) ?>">Modifier les coordonnées</a>
  </section>
  <section class="panel rdv-panel" id="historique">
    <div class="panel-heading"><h2>Historique des rendez-vous</h2><span class="rdv-total"><?= $historique['total'] ?> au total</span></div>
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
                  <small class="cell-note"><?= echapper($rdv['ID_RDV']) ?></small></td>
                <td data-label="Médecin">Dr <?= echapper($rdv['medecin_nom']) ?><small class="cell-note"><?= echapper($rdv['Specialite'] ?? '') ?></small></td>
                <td data-label="Salle"><?= echapper($rdv['salle_nom']) ?></td>
                <td data-label="Statut"><span class="badge badge-<?= STATUTS[$rdv['Statut']] ?? 'purple' ?>"><?= echapper($rdv['Statut']) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php if ($historique['pages'] > 1): ?>
        <nav class="table-footer" aria-label="Pages de l’historique">
          <?php if ($historique['numero'] > 1): ?><a href="<?= $lienPatients($ref + ['historique' => $historique['numero'] - 1]) ?>#historique">← Précédente</a><?php endif; ?>
          <span>Page <?= $historique['numero'] ?> sur <?= $historique['pages'] ?></span>
          <?php if ($historique['numero'] < $historique['pages']): ?><a href="<?= $lienPatients($ref + ['historique' => $historique['numero'] + 1]) ?>#historique">Suivante →</a><?php endif; ?>
        </nav>
      <?php endif; ?>
    <?php endif; ?>
  </section>
</div>
