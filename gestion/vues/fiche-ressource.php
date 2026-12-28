<?php
/*
 * Fiche d'un médecin ou d'une salle : information principale, horaires, absences ou fermetures, rendez-vous.
 */
use const Bolingo\Gestion\STATUTS;
use function Bolingo\Gestion\{dateFrancaise, nomMedecin};
if ($infoFiche && $infoFiche[0] === $fiche[$cleId]): ?>
  <p class="retour-rdv retour-succes" role="status"><?= echapper($infoFiche[1]) ?></p>
<?php endif; ?>
<div class="med-sections">
  <section class="panel fiche-carte" aria-labelledby="titre-fiche">
    <header class="fiche-tete">
      <p class="fiche-reference"><?= $estSalle ? 'Salle' : 'Médecin' ?></p>
      <h2 id="titre-fiche"><?= echapper($estSalle ? $fiche['Salle'] : nomMedecin($fiche)) ?></h2>
      <p>ID <?= $estSalle ? 'salle' : 'médecin' ?> · <?= echapper($fiche[$cleId]) ?></p>
    </header>
    <div class="fiche-corps">
      <div class="fiche-bloc">
        <?php if ($estSalle): ?>
          <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3 8 4.5v9L12 21l-8-4.5v-9ZM4 7.5l8 4.5 8-4.5M12 12v9"/></svg>
          <p><strong><?= echapper($fiche['Equipement'] ?: 'Non renseigné') ?></strong><small>Équipement</small></p>
        <?php else: ?>
          <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v5a5 5 0 0 0 10 0V3M3 3h2m6 0h2M8 13v3a5 5 0 0 0 10 0v-3"/><circle cx="18" cy="11" r="2"/></svg>
          <p><strong><?= echapper($fiche['Specialite'] ?: 'Non renseignée') ?></strong><small>Spécialité</small></p>
        <?php endif; ?>
      </div>
      <?php if (!$estSalle): ?>
        <dl class="fiche-details fiche-details-large">
          <?php foreach (['Nom'=>'Nom','Postnom'=>'Postnom','Prenom'=>'Prénom'] as $cle=>$label): ?>
            <div><dt><?= $label ?></dt><dd><strong><?= echapper($fiche[$cle] ?: '—') ?></strong></dd></div>
          <?php endforeach; ?>
        </dl>
      <?php endif; ?>
    </div>
    <?php if ($adminFiche): ?>
      <footer class="fiche-pied">
        <a class="fiche-action" href="<?= $lienFiche($refFiche + ['mode'=>'modifier']) ?>">Modifier la fiche</a>
      </footer>
    <?php endif; ?>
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
              <th><?= $hebdo ? 'Validité' : 'Période' ?></th><th>Horaires de Kinshasa</th>
              <?php if (!$hebdo && $adminFiche): ?><th>Motif</th><?php endif; ?>
              <?php if ($adminFiche): ?><th>Action</th><?php endif; ?>
            </tr></thead>
            <tbody>
              <?php foreach ($fiche[$type] as $ligne): ?>
                <tr>
                  <?php if ($hebdo): ?><td data-label="Jour"><strong><?= echapper($ligne['jour']) ?></strong></td><?php endif; ?>
                  <td data-label="<?= $hebdo ? 'Validité' : 'Période' ?>"><?= echapper(dateFrancaise($ligne['debut'])) ?>
                    <?php if ($ligne['fin'] !== $ligne['debut']): ?> au <?= echapper(dateFrancaise($ligne['fin'])) ?><?php endif; ?>
                  </td>
                  <td data-label="Horaires"><?= echapper(substr($ligne['h1'],0,5) . ' – ' . substr($ligne['h2'],0,5)) ?></td>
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
                <td data-label="Date et horaire"><strong><?= echapper(dateFrancaise($rdv['Date'])) ?></strong><br><?= echapper(($rdv['debut'] ?? '—').' – '.($rdv['fin'] ?? '—')) ?></td>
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
        <?php
            $pagination = $consultations;
            $libellePagination = 'Pages des consultations';
            $lienPageHtml = static fn(int $n): string => $lienFiche($refFiche + ['historique' => $n]) . '#consultations';
            require $vues . 'pagination.php';
        ?>
      <?php endif; ?>
    <?php endif; ?>
  </section>
</div>
