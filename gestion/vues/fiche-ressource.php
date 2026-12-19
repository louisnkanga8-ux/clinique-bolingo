<?php
use const Bolingo\Gestion\STATUTS;
use function Bolingo\Gestion\dateFrancaise;
if ($infoFiche && $infoFiche[0] === $fiche[$cleId]): ?>
  <p class="retour-rdv retour-succes" role="status"><?= echapper($infoFiche[1]) ?></p>
<?php endif; ?>
<div class="med-sections">
  <section class="panel">
    <div class="panel-heading">
      <h2><?= $estSalle ? 'Fiche de la salle' : 'Fiche du médecin' ?></h2>
      <?php if ($adminFiche): ?><a href="<?= $lienFiche($refFiche + ['mode'=>'modifier']) ?>">Modifier la fiche</a><?php endif; ?>
    </div>
    <dl class="detail-list med-identite">
      <?php foreach (($estSalle ? ['Salle'=>'Nom','Equipement'=>'Équipement'] : ['Nom'=>'Nom','Postnom'=>'Postnom','Prenom'=>'Prénom','Specialite'=>'Spécialité']) as $cle=>$label): ?>
        <div><dt><?= $label ?></dt><dd><?= echapper($fiche[$cle] ?: '—') ?></dd></div>
      <?php endforeach; ?>
    </dl>
  </section>
  <?php foreach (['horaire'=>'Horaires hebdomadaires','absence'=>($estSalle ? 'Fermetures' : 'Absences')] as $type=>$label):
      $hebdo = $type === 'horaire'; ?>
    <section class="panel rdv-panel" id="<?= $type ?>">
      <div class="panel-heading">
        <h2><?= $label ?></h2>
        <?php if ($adminFiche): ?>
          <a href="<?= $lienFiche($refFiche + ['mode'=>$type]) ?>"><?= $hebdo ? 'Ajouter un horaire' : ($estSalle ? 'Planifier une fermeture' : 'Déclarer une absence') ?></a>
        <?php endif; ?>
      </div>
      <?php if (!$fiche[$type]): ?>
        <p class="rdv-vide"><?= $hebdo ? 'Aucun horaire enregistré.' : ($estSalle ? 'Aucune fermeture enregistrée.' : 'Aucune absence enregistrée.') ?></p>
      <?php else: ?>
        <div class="table-wrap" role="region" tabindex="0" aria-label="<?= $label ?>">
          <table class="data-table rdv-table">
            <thead><tr>
              <?php if ($hebdo): ?><th>Jour</th><?php endif; ?>
              <th><?= $hebdo ? 'Validité' : 'Période' ?></th><th>Heure de Kinshasa</th>
              <?php if (!$hebdo && $adminFiche): ?><th>Motif</th><?php endif; ?>
              <?php if ($adminFiche): ?><th>Action</th><?php endif; ?>
            </tr></thead>
            <tbody>
              <?php foreach ($fiche[$type] as $ligne): ?>
                <tr>
                  <?php if ($hebdo): ?><td data-label="Jour"><strong><?= echapper($ligne['jour']) ?></strong></td><?php endif; ?>
                  <td data-label="Période"><?= echapper(dateFrancaise($ligne['debut'])) ?>
                    <?php if ($ligne['fin'] !== $ligne['debut']): ?> au <?= echapper(dateFrancaise($ligne['fin'])) ?><?php endif; ?>
                  </td>
                  <td data-label="Heures"><?= echapper(substr($ligne['h1'],0,5) . ' – ' . substr($ligne['h2'],0,5)) ?></td>
                  <?php if (!$hebdo && $adminFiche): ?><td data-label="Motif"><?= echapper($ligne['motif'] ?: '—') ?></td><?php endif; ?>
                  <?php if ($adminFiche): ?><td data-label="Action"><a href="<?= $lienFiche($refFiche + ['mode'=>$type,'periode'=>$ligne['id']]) ?>">Modifier</a></td><?php endif; ?>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>
  <?php endforeach; ?>
  <section class="panel rdv-panel" id="consultations">
    <div class="panel-heading"><h2>Rendez-vous <?= $estSalle ? 'de la salle' : 'du médecin' ?></h2><span class="rdv-total"><?= $consultations['total'] ?> au total</span></div>
    <?php if (!$consultations['lignes']): ?>
      <p class="rdv-vide">Aucun rendez-vous enregistré.</p>
    <?php else: ?>
      <div class="table-wrap" role="region" aria-label="Consultations" tabindex="0">
        <table class="data-table rdv-table">
          <thead><tr><th>Date et horaire</th><th>Patient</th><th><?= $estSalle ? 'Médecin' : 'Salle' ?></th><th>Statut</th><th>Référence</th></tr></thead>
          <tbody>
            <?php foreach ($consultations['lignes'] as $rdv): ?>
              <tr>
                <td data-label="Date et heure"><?= echapper(dateFrancaise($rdv['Date'])) ?><br><?= echapper(($rdv['debut'] ?? '—').' – '.($rdv['fin'] ?? '—')) ?></td>
                <td data-label="Patient"><a href="?page=patients&amp;patient=<?= rawurlencode($rdv['Patient']) ?>"><?= echapper($rdv['patient_nom']) ?></a></td>
                <?php if ($estSalle): ?>
                  <td data-label="Médecin"><a href="?page=medecins&amp;medecin=<?= rawurlencode($rdv['Medecin']) ?>">Dr <?= echapper($rdv['medecin_nom']) ?></a></td>
                <?php else: ?>
                  <td data-label="Salle"><a href="?page=salles&amp;salle=<?= rawurlencode($rdv['Salle']) ?>"><?= echapper($rdv['salle_nom']) ?></a></td>
                <?php endif; ?>
                <td data-label="Statut"><span class="badge badge-<?= STATUTS[$rdv['Statut']] ?? 'purple' ?>"><?= echapper($rdv['Statut']) ?></span></td>
                <td data-label="Référence"><a href="?page=rendez-vous&amp;recherche=<?= rawurlencode($rdv['ID_RDV']) ?>#rdv-<?= rawurlencode($rdv['ID_RDV']) ?>"><?= echapper($rdv['ID_RDV']) ?></a></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php if ($consultations['pages'] > 1): ?>
        <nav class="table-footer" aria-label="Pages des consultations">
          <?php if ($consultations['numero'] > 1): ?><a href="<?= $lienFiche($refFiche + ['historique'=>$consultations['numero']-1]) ?>#consultations">← Précédente</a><?php endif; ?>
          <span>Page <?= $consultations['numero'] ?> sur <?= $consultations['pages'] ?></span>
          <?php if ($consultations['numero'] < $consultations['pages']): ?><a href="<?= $lienFiche($refFiche + ['historique'=>$consultations['numero']+1]) ?>#consultations">Suivante →</a><?php endif; ?>
        </nav>
      <?php endif; ?>
    <?php endif; ?>
  </section>
</div>
