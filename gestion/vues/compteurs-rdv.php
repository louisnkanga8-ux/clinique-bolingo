<?php
/*
 * Les quatre cartes de chiffres en haut de la page Rendez-vous.
 */
$chiffres = [
    ['calendar', 'blue', array_sum($liste['comptes']), 'Rendez-vous au total'],
    ['clock', 'orange', $liste['comptes']['En attente'] ?? 0, 'En attente de confirmation'],
    ['calendar', 'blue', ($liste['comptes']['Confirmé'] ?? 0) + ($liste['comptes']['Reporté'] ?? 0), 'Confirmés ou reportés'],
    ['check', 'green', $liste['comptes']['Terminé'] ?? 0, 'Terminés'],
];
?>
<div class="stats-grid">
  <?php foreach ($chiffres as [$icone, $couleur, $nombre, $libelle]): ?>
    <article class="stat-card">
      <span class="stat-icon tone-<?= $couleur ?>">
        <img class="ui-icon" src="../assets/icons/<?= $icone ?>.svg" width="24" height="24" alt="">
      </span>
      <div><strong><?= number_format((int) $nombre, 0, ',', ' ') ?></strong><p><?= $libelle ?></p></div>
    </article>
  <?php endforeach; ?>
</div>
