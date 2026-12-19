<?php use function Bolingo\Gestion\nomMedecin; ?>
      <section class="stats-grid med-stats" aria-label="Résultats de la recherche">
        <?php foreach ([['total','Médecins','users'], ['nombreSpecialites','Spécialités distinctes','user']] as [$cle,$libelle,$icone]): ?>
          <article class="stat-card">
            <span class="stat-icon tone-blue"><img class="ui-icon" src="../assets/icons/<?= $icone ?>.svg" width="24" height="24" alt=""></span>
            <div><strong><?= (int) $annuaire[$cle] ?></strong><p><?= $libelle ?></p></div>
          </article>
        <?php endforeach; ?>
      </section>
      <form method="get" class="panel filters rdv-filtres" aria-label="Filtres des médecins">
        <input type="hidden" name="page" value="medecins">
        <label class="field">Rechercher un médecin
          <input type="search" name="recherche" maxlength="160" value="<?= echapper($annuaire['filtres']['recherche']) ?>" placeholder="Nom, spécialité ou ID">
        </label>
        <label class="field">Spécialité
          <select name="specialite">
            <option value="">Toutes</option>
            <?php foreach ($specialites as $specialite): ?>
              <option<?= $annuaire['filtres']['specialite'] === $specialite ? ' selected' : '' ?>><?= echapper($specialite) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <button class="btn btn-primary">Rechercher</button>
        <a class="btn btn-outline" href="?page=medecins">Réinitialiser</a>
      </form>
      <section class="panel rdv-panel" id="liste-medecins">
        <div class="panel-heading"><h2>Liste des médecins</h2></div>
        <?php if (!$annuaire['lignes']): ?>
          <p class="rdv-vide">Aucun médecin trouvé.</p>
        <?php else: ?>
          <div class="table-wrap" tabindex="0" role="region" aria-label="Médecins">
            <table class="data-table rdv-table">
              <thead><tr><th>Médecin</th><th>Identifiant</th><th>Spécialité</th><th>Détails</th></tr></thead>
              <tbody>
                <?php foreach ($annuaire['lignes'] as $ligne):
                    $url = $lienFiche(['medecin'=>$ligne['ID_Medecin']]); ?>
                  <tr>
                    <td data-label="Médecin"><a href="<?= $url ?>"><strong><?= echapper(nomMedecin($ligne)) ?></strong></a></td>
                    <td data-label="Identifiant"><?= echapper($ligne['ID_Medecin']) ?></td>
                    <td data-label="Spécialité"><?= echapper($ligne['Specialite'] ?: '—') ?></td>
                    <td data-label="Détails"><a href="<?= $url ?>" aria-label="Fiche de <?= echapper(nomMedecin($ligne)) ?>">Fiche</a></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <?php if ($annuaire['pages'] > 1): ?>
            <nav class="table-footer" aria-label="Pages des médecins">
              <?php if ($annuaire['numero'] > 1): ?><a href="<?= $lienFiche(['numero'=>$annuaire['numero']-1]) ?>#liste-medecins">← Précédente</a><?php endif; ?>
              <span>Page <?= $annuaire['numero'] ?> sur <?= $annuaire['pages'] ?></span>
              <?php if ($annuaire['numero'] < $annuaire['pages']): ?><a href="<?= $lienFiche(['numero'=>$annuaire['numero']+1]) ?>#liste-medecins">Suivante →</a><?php endif; ?>
            </nav>
          <?php endif; ?>
        <?php endif; ?>
      </section>
