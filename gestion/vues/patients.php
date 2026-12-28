<?php
/*
 * PATIENTS. La même page montre l'annuaire, une fiche ou un formulaire selon $mode et $patient.
 */
use const Bolingo\PROVINCES;
use function Bolingo\Gestion\nomPatient;

// Construire un lien qui garde la recherche en cours.
$lienPatients = static fn(array $params = []): string => '?' . echapper(http_build_query(
    array_filter(['page' => 'patients'] + $params + $filtres, static fn($v) => $v !== '')
));
$titre = match ($mode) {
    'ajouter' => 'Ajouter un patient',
    'modifier' => 'Modifier les coordonnées',
    default => $patient ? 'Fiche patient' : 'Registre des patients',
};
?>
<main id="contenu" tabindex="-1" class="gestion-patients">
  <div class="management-heading">
    <div>
      <p class="section-label">Patients</p>
      <h1><?= $titre ?></h1>
      <p class="heading-description"><?= $patient
          ? ($mode ? echapper(nomPatient($patient) . ' · ' . $patient['ID_Patient']) : 'Coordonnées et rendez-vous · Horaires de Kinshasa')
          : ($mode ? 'Un ID patient sera attribué à la confirmation.' : 'Ouvrez un dossier pour consulter les coordonnées et les rendez-vous du patient.') ?></p>
    </div>
    <?php if ($mode || $patient): ?>
      <a class="btn btn-outline" href="<?= $lienPatients() ?>">← Liste des patients</a>
    <?php else: ?>
      <a class="btn btn-primary" href="<?= $lienPatients(['mode' => 'ajouter']) ?>">Ajouter un patient</a>
    <?php endif; ?>
  </div>
  <div id="page-content">
    <?php if ($mode): ?>
      <?php require $vues . 'formulaire-patient.php'; ?>
    <?php elseif ($patient): ?>
      <?php require $vues . 'fiche-patient.php'; ?>
    <?php else: ?>
      <div class="stats-grid">
        <?php foreach ([
            ['total', 'Patients', 'users', 'blue'], ['femmes', 'Femmes', 'user', 'pink'],
            ['hommes', 'Hommes', 'user', 'blue'], ['provinces', 'Provinces', 'pin', 'purple'],
        ] as [$cle, $libelle, $icone, $ton]): ?>
          <article class="stat-card">
            <span class="stat-icon tone-<?= $ton ?>"><img class="ui-icon" src="../assets/icons/<?= $icone ?>.svg" width="24" height="24" alt=""></span>
            <div><strong><?= number_format((int) $patients['stats'][$cle], 0, ',', ' ') ?></strong><p><?= $libelle ?></p></div>
          </article>
        <?php endforeach; ?>
      </div>
      <form method="get" class="panel filters rdv-filtres" aria-label="Filtres des patients">
        <input type="hidden" name="page" value="patients">
        <label class="field">Rechercher un patient
          <input type="search" name="recherche" maxlength="160" value="<?= echapper($filtres['recherche']) ?>" placeholder="Nom, postnom, prénom ou ID">
        </label>
        <label class="field">Sexe
          <select name="Sexe">
            <option value="">Tous</option>
            <option value="M"<?= $filtres['Sexe'] === 'M' ? ' selected' : '' ?>>Masculin</option>
            <option value="F"<?= $filtres['Sexe'] === 'F' ? ' selected' : '' ?>>Féminin</option>
          </select>
        </label>
        <label class="field">Province
          <select name="Province">
            <option value="">Toutes</option>
            <?php foreach (PROVINCES as $province): ?>
              <option<?= $filtres['Province'] === $province ? ' selected' : '' ?>><?= echapper($province) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <button type="submit" class="btn btn-primary">Rechercher</button>
        <a class="btn btn-outline" href="?page=patients">Réinitialiser</a>
      </form>
      <section class="panel rdv-panel" id="liste-patients" aria-labelledby="titre-liste">
        <div class="panel-heading"><h2 id="titre-liste">Liste des patients</h2>
          <span class="rdv-total"><?= number_format((int) $patients['stats']['total'], 0, ',', ' ') ?> résultat<?= $patients['stats']['total'] > 1 ? 's' : '' ?></span>
        </div>
        <?php if (!$patients['lignes']): ?>
          <p class="rdv-vide">Aucun patient trouvé.</p>
        <?php else: ?>
          <div class="table-wrap" tabindex="0" role="region" aria-label="Patients">
            <table class="data-table rdv-table">
              <thead><tr><th>Patient</th><th>Téléphone</th><th>Sexe</th><th>Lieu de résidence</th></tr></thead>
              <tbody>
                <?php foreach ($patients['lignes'] as $ligne):
                    $lien = $lienPatients(['patient' => $ligne['ID_Patient']]); ?>
                  <tr>
                    <td data-label="Patient"><a href="<?= $lien ?>"><strong><?= echapper(nomPatient($ligne)) ?></strong></a>
                      <small class="cell-note">ID patient · <?= echapper($ligne['ID_Patient']) ?></small></td>
                    <?php foreach (['Telephone' => 'Téléphone', 'Sexe' => 'Sexe'] as $champ => $libelle): ?>
                      <td data-label="<?= $libelle ?>"><?= echapper($ligne[$champ] ?: '—') ?></td>
                    <?php endforeach; ?>
                    <td data-label="Lieu de résidence">
                      <?= echapper($ligne['Ville'] ?: 'Ville à préciser') ?>
                      <?php if ($ligne['Commune']): ?><small class="cell-note">Commune · <?= echapper($ligne['Commune']) ?></small><?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <?php if ($patients['pages'] > 1): ?>
            <?php
                $pagination = $patients;
                $libellePagination = 'Pages des patients';
                $lienPageHtml = static fn(int $n): string => $lienPatients(['numero' => $n]) . '#liste-patients';
                require $vues . 'pagination.php';
            ?>
          <?php endif; ?>
        <?php endif; ?>
      </section>
    <?php endif; ?>
  </div>
</main>
