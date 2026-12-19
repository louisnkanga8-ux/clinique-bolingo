<?php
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
    default => $fiche ? $fiche['Salle'] : 'Gestion des salles',
} : match ($modeFiche) {
    'ajouter' => 'Ajouter un médecin',
    'modifier' => 'Modifier la fiche',
    'horaire' => $idPeriode ? 'Modifier un horaire' : 'Ajouter un horaire',
    'absence' => $idPeriode ? 'Modifier une absence' : 'Déclarer une absence',
    default => $fiche ? nomMedecin($fiche) : 'Gestion des médecins',
};
?>
<main id="contenu" class="med-gestion" tabindex="-1">
  <div class="management-heading">
    <div>
      <p class="section-label"><?= $estSalle ? 'Salles' : 'Médecins' ?></p>
      <h1><?= echapper($titreFiche) ?></h1>
      <p class="heading-description"><?php if ($estSalle): ?>
        <?= $fiche ? echapper(($modeFiche ? $fiche['Salle'] . ' · ' : '') . $fiche['ID_Salle'] . ' · Heure de Kinshasa')
            : ($modeFiche ? 'Indiquez le nom de la salle et son équipement.' : 'Consultez les équipements, les horaires et les fermetures.') ?>
      <?php else: ?>
        <?= $fiche
          ? echapper(($modeFiche ? nomMedecin($fiche) : ($fiche['Specialite'] ?: 'Spécialité à préciser')) . ' · ' . $fiche['ID_Medecin'])
          : ($modeFiche ? 'La fiche sera visible dans l’annuaire public.' : 'Consultez les médecins, leurs horaires et leurs absences.') ?>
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
