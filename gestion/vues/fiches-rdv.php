<?php
use function Bolingo\Gestion\dateFrancaise;

// Fiches ouvertes depuis la liste ou le tableau de bord grâce à l’ancre #rdv-….
?>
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
