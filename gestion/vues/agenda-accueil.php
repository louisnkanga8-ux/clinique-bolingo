<?php
/*
 * Bas du tableau de bord : les consultations groupées par jour, chacune dépliable avec details/summary.
 */
use const Bolingo\Gestion\STATUTS;
use function Bolingo\Gestion\dateFrancaise;

// Le fil reprend l’ordre du planning. L’historique garde la date sur chaque ligne.
$groupes = [];
foreach ($liste['lignes'] as $rdv) {
    $groupes[$rdv['prochain'] ? $rdv['Date'] : 'passes'][] = $rdv;
}
?>
<section class="panel rdv-panel agenda" id="liste-rendez-vous" aria-labelledby="titre-liste">
  <div class="panel-heading">
    <h2 id="titre-liste">Agenda des consultations</h2>
    <a href="?page=rendez-vous">Voir tous les rendez-vous</a>
  </div>
  <?php if (!$groupes): ?>
    <p class="rdv-vide">Aucun rendez-vous enregistré pour le moment.</p>
  <?php endif; ?>
  <?php foreach ($groupes as $date => $rendezVous): ?>
    <div class="agenda-jour">
      <div class="agenda-entete">
        <h3><?= $date === 'passes' ? 'Historique' : echapper($nomJour($date) . ' · ' . dateFrancaise($date)) ?></h3>
        <span><?= count($rendezVous) ?> rendez-vous</span>
      </div>
      <ul class="agenda-fil">
        <?php foreach ($rendezVous as $rdv): ?>
          <li>
            <details data-agenda-rdv="<?= echapper($rdv['ID_RDV']) ?>">
              <summary>
                <span class="agenda-heure"><strong><?= echapper($rdv['debut'] ?? 'À préciser') ?></strong>
                  <?php if ($rdv['fin']): ?><small><?= echapper($rdv['fin']) ?></small><?php endif; ?>
                  <?php if ($date === 'passes'): ?><small><?= echapper(dateFrancaise($rdv['Date'])) ?></small><?php endif; ?>
                </span>
                <span class="agenda-patient"><strong><?= echapper($rdv['patient_nom']) ?></strong>
                  <small>Dr <?= echapper($rdv['medecin_nom']) ?> · <?= echapper($rdv['Specialite'] ?: 'Spécialité à préciser') ?> · <?= echapper($rdv['salle_nom']) ?></small>
                </span>
                <span class="badge badge-<?= STATUTS[$rdv['Statut']] ?? 'purple' ?>"><?= echapper($rdv['Statut']) ?></span>
                <span class="agenda-chevron" aria-hidden="true"></span>
              </summary>
              <div class="agenda-detail">
                <span>Réf. <?= echapper($rdv['ID_RDV']) ?> · ID patient <?= echapper($rdv['Patient']) ?></span>
                <a href="#rdv-<?= rawurlencode($rdv['ID_RDV']) ?>" aria-label="Ouvrir la fiche du rendez-vous <?= echapper($rdv['ID_RDV']) ?>">Ouvrir la fiche</a>
              </div>
            </details>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endforeach; ?>
</section>
