<?php
/*
 * CADRE COMMUN des rubriques Médecins et Salles. Les deux ont le même fonctionnement : liste, fiche,
 * horaires et absences. $estSalle indique laquelle est ouverte et adapte les textes.
 */
use function Bolingo\Gestion\nomMedecin;

// Les liens conservent la recherche et la page de départ quand on revient à l'annuaire.
$contexte = array_filter(array_intersect_key($_GET, array_flip($clesRecherche)), 'is_string');
$lienFiche = static fn(array $options = []): string => '?' . echapper(http_build_query(['page'=>$page] + $options + $contexte));
$refFiche = $fiche ? [$paramId=>$fiche[$cleId]] : [];
$titreFiche = $estSalle ? match ($modeFiche) {
    'ajouter' => 'Ajouter une salle',
    'modifier' => 'Modifier la salle',
    'horaire' => $idPeriode ? 'Modifier un horaire' : 'Ajouter un horaire',
    'absence' => $idPeriode ? 'Modifier une fermeture' : 'Planifier une fermeture',
    default => $fiche ? 'Fiche de la salle' : 'Répertoire des salles',
} : match ($modeFiche) {
    'ajouter' => 'Ajouter un médecin',
    'modifier' => 'Modifier la fiche',
    'horaire' => $idPeriode ? 'Modifier un horaire' : 'Ajouter un horaire',
    'absence' => $idPeriode ? 'Modifier une absence' : 'Déclarer une absence',
    default => $fiche ? 'Fiche du médecin' : 'Annuaire des médecins',
};
?>
<main id="contenu" class="med-gestion" tabindex="-1">
  <div class="management-heading">
    <div>
      <p class="section-label"><?= $estSalle ? 'Salles' : 'Médecins' ?></p>
      <h1><?= echapper($titreFiche) ?></h1>
      <p class="heading-description"><?php if ($estSalle): ?>
        <?= $fiche ? ($modeFiche ? echapper($fiche['Salle'] . ' · ' . $fiche['ID_Salle'] . ' · Heure de Kinshasa') : 'Horaires, fermetures et rendez-vous · Heure de Kinshasa')
            : ($modeFiche ? 'Indiquez le nom de la salle et son équipement.' : 'Sélectionnez une salle pour consulter ses horaires et ses fermetures.') ?>
      <?php else: ?>
        <?= $fiche
          ? ($modeFiche ? echapper(nomMedecin($fiche) . ' · ' . $fiche['ID_Medecin']) : 'Horaires, absences et rendez-vous · Heure de Kinshasa')
          : ($modeFiche ? 'La fiche sera visible dans l’annuaire public.' : 'Sélectionnez un médecin pour consulter son planning et ses absences.') ?>
      <?php endif; ?></p>
    </div>
    <?php if ($modeFiche || $fiche): ?>
      <a class="btn btn-outline" href="<?= $lienFiche() ?>">← Liste des <?= $estSalle ? 'salles' : 'médecins' ?></a>
    <?php elseif ($adminFiche): ?>
      <a class="btn btn-primary" href="<?= $lienFiche(['mode'=>'ajouter']) ?>"><?= $estSalle ? 'Ajouter une salle' : 'Ajouter un médecin' ?></a>
    <?php endif; ?>
  </div>
  <div id="page-content">
    <?php if ($modeFiche): ?>
      <?php require $vues . 'formulaire-ressource.php'; ?>
    <?php elseif ($fiche): ?>
      <?php require $vues . 'fiche-ressource.php'; ?>
    <?php else: ?>
      <?php require $vues . ($estSalle ? 'salles.php' : 'medecins.php'); ?>
    <?php endif; ?>
  </div>
</main>
