<?php
/*
 * Liste des salles : compteurs, recherche, filtre sur les horaires et accès aux fiches.
 */
?>
      <section class="stats-grid med-stats" aria-label="Résultats de la recherche">
        <?php foreach ([['total','Salles','building'], ['sansHoraire','Sans horaire en cours ou à venir','calendar']] as [$cle,$libelle,$icone]): ?>
          <article class="stat-card">
            <span class="stat-icon tone-blue"><img class="ui-icon" src="../assets/icons/<?= $icone ?>.svg" width="24" height="24" alt=""></span>
            <div><strong><?= number_format((int) $annuaire[$cle], 0, ',', ' ') ?></strong><p><?= $libelle ?></p></div>
          </article>
        <?php endforeach; ?>
      </section>
      <form method="get" class="panel filters rdv-filtres" aria-label="Filtres des salles">
        <input type="hidden" name="page" value="salles">
        <label class="field">Rechercher une salle
          <input type="search" name="recherche" maxlength="160" value="<?= echapper($annuaire['recherche']) ?>" placeholder="Nom, équipement ou ID">
        </label>
        <label class="field">Horaires en cours ou à venir
          <select name="horaires">
            <option value="">Toutes les salles</option>
            <option value="avec"<?= $annuaire['filtre'] === 'avec' ? ' selected' : '' ?>>Avec horaire</option>
            <option value="sans"<?= $annuaire['filtre'] === 'sans' ? ' selected' : '' ?>>Sans horaire</option>
          </select>
        </label>
        <button class="btn btn-primary">Rechercher</button>
        <a class="btn btn-outline" href="?page=salles">Réinitialiser</a>
      </form>
      <section class="panel rdv-panel" id="liste-salles">
        <div class="panel-heading"><h2>Liste des salles</h2></div>
        <?php if (!$annuaire['lignes']): ?>
          <p class="rdv-vide">Aucune salle trouvée.</p>
        <?php else: ?>
          <div class="table-wrap" tabindex="0" role="region" aria-label="Salles">
            <table class="data-table rdv-table">
              <thead><tr><th>Salle</th><th>Équipement</th><th>Horaires</th></tr></thead>
              <tbody>
                <?php foreach ($annuaire['lignes'] as $ligne):
                    $url = $lienFiche(['salle'=>$ligne['ID_Salle']]); ?>
                  <tr>
                    <td data-label="Salle"><a href="<?= $url ?>"><strong><?= echapper($ligne['Salle']) ?></strong></a>
                      <small class="cell-note">ID salle · <?= echapper($ligne['ID_Salle']) ?></small>
                    </td>
                    <td data-label="Équipement"><?= echapper($ligne['Equipement'] ?: '—') ?></td>
                    <td data-label="Horaires"><?= match ((int) $ligne['horaires']) {
                        0 => 'Aucun horaire', 1 => '1 horaire', default => (int) $ligne['horaires'] . ' horaires'
                    } ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <?php if ($annuaire['pages'] > 1): ?>
            <?php
                $pagination = $annuaire;
                $libellePagination = 'Pages des salles';
                $lienPageHtml = static fn(int $n): string => $lienFiche(['numero' => $n]) . '#liste-salles';
                require $vues . 'pagination.php';
            ?>
          <?php endif; ?>
        <?php endif; ?>
      </section>
