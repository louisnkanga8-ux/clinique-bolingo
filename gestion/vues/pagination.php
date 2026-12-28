<?php
/*
 * Flèches « page précédente / page suivante », communes à toutes les listes de la gestion.
 * La vue qui l'appelle fournit $pagination, $libellePagination et $lienPageHtml.
 */
?>
<?php // Chaque vue fournit ses résultats et un lien déjà échappé qui conserve ses filtres. ?>
<nav class="table-footer rdv-pagination" aria-label="<?= echapper($libellePagination) ?>">
  <span class="rdv-pagination-compteur">Page <?= $pagination['numero'] ?> sur <?= $pagination['pages'] ?></span>
  <div class="rdv-pagination-actions">
    <?php foreach ([-1 => 'Page précédente', 1 => 'Page suivante'] as $sens => $libelle):
        $cible = $pagination['numero'] + $sens;
        $disponible = $cible >= 1 && $cible <= $pagination['pages']; ?>
      <a class="rdv-pagination-bouton" aria-label="<?= $libelle ?>" title="<?= $libelle ?>"
        <?php if ($disponible): ?>href="<?= $lienPageHtml($cible) ?>" rel="<?= $sens < 0 ? 'prev' : 'next' ?>"
        <?php else: ?>role="link" aria-disabled="true"<?php endif; ?>>
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
          stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
          <path d="<?= $sens < 0 ? 'M15 5l-7 7 7 7' : 'M9 5l7 7-7 7' ?>"/>
        </svg>
      </a>
    <?php endforeach; ?>
  </div>
</nav>
