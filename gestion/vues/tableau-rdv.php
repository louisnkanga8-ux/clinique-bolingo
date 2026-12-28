<?php
/*
 * Liste des rendez-vous, commune à la rubrique Rendez-vous et au planning du médecin.
 * data-label répète le nom de la colonne : sur mobile, gestion.css transforme chaque ligne en carte.
 */
use const Bolingo\Gestion\STATUTS;
use function Bolingo\Gestion\dateFrancaise;

$texteTitre = $page === 'planning' ? 'Mes rendez-vous' : 'Liste des rendez-vous';
// Les liens de pagination gardent les filtres déjà appliqués.
$parametres = array_filter(['page' => $page] + $liste['filtre'], static fn($v) => $v !== '');
$adressePage = static fn(int $n): string => '?' . http_build_query($parametres + ['numero' => $n]) . '#liste-rendez-vous';
?>
<section class="panel rdv-panel" id="liste-rendez-vous" aria-labelledby="titre-liste">
  <div class="panel-heading">
    <h2 id="titre-liste"><?= $texteTitre ?></h2>
    <span class="rdv-total"><?= number_format((int) $liste['total'], 0, ',', ' ') ?> résultat<?= $liste['total'] > 1 ? 's' : '' ?></span>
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
          <th scope="col">Médecin et spécialité</th>
          <th scope="col">Salle</th><th scope="col">Statut</th><th scope="col">Détails</th>
        </tr></thead>
        <tbody>
          <?php foreach ($liste['lignes'] as $rdv): ?>
            <tr>
              <td data-label="Date et horaire">
                <strong><?= echapper(dateFrancaise($rdv['Date'])) ?></strong><br>
                <?= echapper($rdv['debut'] ?? 'Heure à préciser') ?><?= $rdv['fin'] ? ' – ' . echapper($rdv['fin']) : '' ?>
                <small class="cell-note">Réf. <?= echapper($rdv['ID_RDV']) ?></small>
              </td>
              <td data-label="Patient"><strong><?= echapper($rdv['patient_nom']) ?></strong>
                <small class="cell-note">ID patient · <?= echapper($rdv['Patient']) ?></small>
              </td>
              <td data-label="Médecin et spécialité">Dr <?= echapper($rdv['medecin_nom']) ?>
                <small class="cell-note"><?= echapper($rdv['Specialite'] ?: 'Spécialité à préciser') ?></small>
              </td>
              <td data-label="Salle"><?= echapper($rdv['salle_nom']) ?></td>
              <td data-label="Statut">
                <span class="badge badge-<?= STATUTS[$rdv['Statut']] ?? 'purple' ?>"><?= echapper($rdv['Statut']) ?></span>
              </td>
              <td data-label="Détails">
                <a href="#rdv-<?= rawurlencode($rdv['ID_RDV']) ?>" aria-label="Ouvrir la fiche du rendez-vous <?= echapper($rdv['ID_RDV']) ?>">Ouvrir la fiche</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php if ($liste['pages'] > 1): ?>
      <?php
          $pagination = $liste;
          $libellePagination = 'Pages de rendez-vous';
          $lienPageHtml = static fn(int $n): string => echapper($adressePage($n));
          require $vues . 'pagination.php';
      ?>
    <?php endif; ?>
  <?php endif; ?>
</section>

<?php require $vues . 'fiches-rdv.php'; ?>
