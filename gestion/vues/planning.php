<main id="contenu" tabindex="-1">
  <div class="management-heading">
    <div>
      <p class="section-label">ESPACE MÉDECIN</p>
      <h1>Mon planning</h1>
      <p class="heading-description">Vos rendez-vous et, plus bas, vos créneaux libres sur 28 jours. Horaires de Kinshasa.</p>
    </div>
  </div>
  <div id="page-content">
    <div data-rdv-zone="liste"><?php require $vues . 'tableau-rdv.php'; ?></div>
    <section class="panel horaires-personnel" data-rdv-zone="creneaux">
      <h2>Mes créneaux libres</h2>
      <?php if (!$disponibilites): ?>
        <p>Aucun créneau libre pour cette période.</p>
      <?php else: ?>
        <ul>
          <?php foreach ($disponibilites as $date => $heures): ?>
            <li><time datetime="<?= echapper($date) ?>"><?= (new DateTimeImmutable($date))->format('d/m/Y') ?></time>
              <?= echapper(implode(' · ', $heures)) ?>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </section>
  </div>
</main>
