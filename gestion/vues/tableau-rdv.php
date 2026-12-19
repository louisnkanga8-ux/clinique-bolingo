<?php
use const Bolingo\Gestion\STATUTS;
use function Bolingo\Gestion\dateFrancaise;

$estAccueil = $page === 'accueil';
$texteTitre = match ($page) {
    'accueil' => 'Aperçu des rendez-vous',
    'planning' => 'Mes rendez-vous',
    default => 'Liste des rendez-vous',
};
$parametres = array_filter(['page' => $page] + $liste['filtre'], static fn($v) => $v !== '');
$adressePage = static fn(int $n): string => '?' . http_build_query($parametres + ['numero' => $n]) . '#liste-rendez-vous';
?>
<section class="panel rdv-panel" id="liste-rendez-vous" aria-labelledby="titre-liste">
  <div class="panel-heading">
    <h2 id="titre-liste"><?= $texteTitre ?></h2>
    <?php if ($estAccueil): ?>
      <a href="?page=rendez-vous">Voir tous les rendez-vous →</a>
    <?php else: ?>
      <span class="rdv-total"><?= $liste['total'] ?> résultat<?= $liste['total'] > 1 ? 's' : '' ?></span>
    <?php endif; ?>
  </div>
  <?php if (!$liste['lignes']): ?>
    <p class="rdv-vide"><?= array_filter($liste['filtre'])
        ? 'Aucun rendez-vous ne correspond à ces critères.'
        : 'Aucun rendez-vous enregistré pour le moment.' ?></p>
  <?php else: ?>
    <div class="table-wrap" tabindex="0" role="region" aria-label="<?= $texteTitre ?>">
      <table class="data-table rdv-table">
        <caption class="sr-only">Rendez-vous, heure de Kinshasa</caption>
        <thead><tr>
          <th scope="col">Date et horaire</th><th scope="col">Patient</th>
          <th scope="col">Spécialité</th><th scope="col">Médecin</th>
          <th scope="col">Salle</th><th scope="col">Statut</th><th scope="col">Détails</th>
        </tr></thead>
        <tbody>
          <?php foreach ($liste['lignes'] as $rdv): ?>
            <tr>
              <td data-label="Date et horaire">
                <strong><?= echapper(dateFrancaise($rdv['Date'])) ?></strong><br>
                <?= echapper($rdv['debut'] ?? 'Heure à préciser') ?><?= $rdv['fin'] ? ' – ' . echapper($rdv['fin']) : '' ?>
                <small class="cell-note"><?= echapper($rdv['ID_RDV']) ?></small>
              </td>
              <td data-label="Patient"><strong><?= echapper($rdv['patient_nom']) ?></strong>
                <small class="cell-note"><?= echapper($rdv['Patient']) ?></small>
              </td>
              <td data-label="Spécialité"><?= echapper($rdv['Specialite'] ?: '—') ?></td>
              <td data-label="Médecin">Dr <?= echapper($rdv['medecin_nom']) ?></td>
              <td data-label="Salle"><?= echapper($rdv['salle_nom']) ?></td>
              <td data-label="Statut">
                <span class="badge badge-<?= STATUTS[$rdv['Statut']] ?? 'purple' ?>"><?= echapper($rdv['Statut']) ?></span>
              </td>
              <td data-label="Détails">
                <a href="#rdv-<?= rawurlencode($rdv['ID_RDV']) ?>" aria-label="Consulter <?= echapper($rdv['ID_RDV']) ?>">Fiche</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php if (!$estAccueil && $liste['pages'] > 1): ?>
      <nav class="table-footer" aria-label="Pages de rendez-vous">
        <?php if ($liste['numero'] > 1): ?>
          <a href="<?= echapper($adressePage($liste['numero'] - 1)) ?>">← Précédente</a>
        <?php endif; ?>
        <span>Page <?= $liste['numero'] ?> sur <?= $liste['pages'] ?></span>
        <?php if ($liste['numero'] < $liste['pages']): ?>
          <a href="<?= echapper($adressePage($liste['numero'] + 1)) ?>">Suivante →</a>
        <?php endif; ?>
      </nav>
    <?php endif; ?>
  <?php endif; ?>
</section>

<div class="record-details rdv-fiches">
  <?php foreach ($liste['lignes'] as $rdv): ?>
    <section class="panel record-detail" id="rdv-<?= echapper($rdv['ID_RDV']) ?>" tabindex="-1">
      <div class="panel-heading">
        <h2>Rendez-vous <?= echapper($rdv['ID_RDV']) ?></h2>
        <a href="#liste-rendez-vous">Retour à la liste</a>
      </div>
      <dl class="detail-list">
        <div><dt>Patient</dt><dd>
          <?php if (in_array('patients', $autorisees, true)): ?>
            <a href="?page=patients&amp;patient=<?= rawurlencode($rdv['Patient']) ?>"><?= echapper($rdv['patient_nom'] . ' · ' . $rdv['Patient']) ?></a>
          <?php else: ?>
            <?= echapper($rdv['patient_nom'] . ' · ' . $rdv['Patient']) ?>
          <?php endif; ?>
        </dd></div>
        <div><dt>Médecin</dt><dd>
          <?php if (in_array('medecins', $autorisees, true)): ?>
            <a href="?page=medecins&amp;medecin=<?= rawurlencode($rdv['Medecin']) ?>">Dr <?= echapper($rdv['medecin_nom'] . ' · ' . $rdv['Medecin']) ?></a>
          <?php else: ?>
            Dr <?= echapper($rdv['medecin_nom'] . ' · ' . $rdv['Medecin']) ?>
          <?php endif; ?>
        </dd></div>
        <div><dt>Spécialité</dt><dd><?= echapper($rdv['Specialite'] ?: '—') ?></dd></div>
        <div><dt>Salle</dt><dd>
          <?php if (in_array('salles', $autorisees, true)): ?>
            <a href="?page=salles&amp;salle=<?= rawurlencode($rdv['Salle']) ?>"><?= echapper($rdv['salle_nom'] . ' · ' . $rdv['Salle']) ?></a>
          <?php else: ?>
            <?= echapper($rdv['salle_nom'] . ' · ' . $rdv['Salle']) ?>
          <?php endif; ?>
        </dd></div>
        <div><dt>Date</dt><dd><?= echapper(dateFrancaise($rdv['Date'])) ?></dd></div>
        <div><dt>Horaire à Kinshasa</dt><dd><?= echapper(($rdv['debut'] ?? '—') . ' – ' . ($rdv['fin'] ?? '—')) ?></dd></div>
        <div><dt>Durée</dt><dd><?= $rdv['Duree_Minutes'] ? (int) $rdv['Duree_Minutes'] . ' min' : echapper($rdv['Tranche_Horaire'] ?: '—') ?></dd></div>
        <div><dt>Statut</dt><dd><?= echapper($rdv['Statut']) ?></dd></div>
      </dl>
      <?php require $vues . 'actions-rdv.php'; ?>
    </section>
  <?php endforeach; ?>
</div>
