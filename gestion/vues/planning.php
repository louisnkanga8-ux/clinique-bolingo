<?php
/*
 * MON PLANNING, réservé au médecin connecté : ses rendez-vous, puis ses créneaux libres sur 28 jours.
 */
?>
<main id="contenu" tabindex="-1">
  <div class="management-heading">
    <div>
      <p class="section-label">Espace médecin</p>
      <h1>Mon planning</h1>
      <p class="heading-description">Horaires de Kinshasa</p>
    </div>
  </div>
  <div id="page-content">
    <div data-rdv-zone="liste"><?php require $vues . 'tableau-rdv.php'; ?></div>
    <section class="panel horaires-personnel" data-rdv-zone="creneaux">
      <h2>Créneaux libres sur 28 jours</h2>
      <?php if (!$disponibilites): ?>
        <p>Aucun créneau libre pour cette période.</p>
      <?php else: ?>
        <ul>
          <?php foreach ($disponibilites as $date => $heures): ?>
            <li><time datetime="<?= echapper($date) ?>"><?= echapper(Bolingo\Gestion\dateFrancaise($date)) ?></time>
              <?= echapper(implode(' · ', $heures)) ?>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </section>
  </div>
</main>
