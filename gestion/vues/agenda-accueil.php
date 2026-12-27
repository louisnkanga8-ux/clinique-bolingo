<?php
use const Bolingo\Gestion\STATUTS;
use function Bolingo\Gestion\dateFrancaise;

// Regrouper l’aperçu par jour. Les rendez-vous clos ou passés forment un dernier groupe.
$groupes = [];
foreach ($liste['lignes'] as $rdv) {
    $groupes[$rdv['prochain'] ? $rdv['Date'] : 'passes'][] = $rdv;
}
$moisCourts = ['janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.'];
?>
<section class="panel rdv-panel agenda" id="liste-rendez-vous" aria-labelledby="titre-liste">
  <div class="panel-heading">
    <h2 id="titre-liste">Aperçu des rendez-vous</h2>
    <a href="?page=rendez-vous">Voir tous les rendez-vous</a>
  </div>
  <?php if (!$groupes): ?>
    <p class="rdv-vide">Aucun rendez-vous enregistré pour le moment.</p>
  <?php endif; ?>
  <?php foreach ($groupes as $date => $rendezVous): ?>
    <div class="agenda-jour">
      <h3 class="agenda-date<?= $date === 'passes' ? ' agenda-passes' : '' ?>">
        <?php if ($date === 'passes'): ?>
          Passés ou clos
        <?php else: [$annee, $mois, $numero] = explode('-', $date); ?>
          <strong><?= (int) $numero ?></strong>
          <span><?= $moisCourts[(int) $mois - 1] ?><?= $annee !== substr($liste['jour'], 0, 4) ? ' ' . echapper($annee) : '' ?></span>
          <small><?= echapper($nomJour($date)) ?></small>
        <?php endif; ?>
      </h3>
      <ul>
        <?php foreach ($rendezVous as $rdv): ?>
          <li>
            <p class="agenda-heure">
              <strong><?= echapper($rdv['debut'] ?? 'À préciser') ?></strong>
              <small><?= $date === 'passes' ? echapper(dateFrancaise($rdv['Date'])) : ($rdv['fin'] ? 'jusqu’à ' . echapper($rdv['fin']) : '') ?></small>
            </p>
            <p class="agenda-patient"><strong><?= echapper($rdv['patient_nom']) ?></strong><small><?= echapper($rdv['ID_RDV']) ?></small></p>
            <p class="agenda-medecin">Dr <?= echapper($rdv['medecin_nom']) ?><small><?= echapper($rdv['Specialite'] ?: 'Spécialité non renseignée') ?></small></p>
            <p class="agenda-salle"><?= echapper($rdv['salle_nom']) ?></p>
            <span class="badge badge-<?= STATUTS[$rdv['Statut']] ?? 'purple' ?>"><?= echapper($rdv['Statut']) ?></span>
            <a href="#rdv-<?= rawurlencode($rdv['ID_RDV']) ?>" aria-label="Fiche du rendez-vous <?= echapper($rdv['ID_RDV']) ?>">Fiche</a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endforeach; ?>
</section>
