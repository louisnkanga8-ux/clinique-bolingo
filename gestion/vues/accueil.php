<?php
use function Bolingo\Gestion\dateFrancaise;

// Libellés partagés par la synthèse et l’agenda. Les données viennent toutes de $liste.
$lendemain = (new DateTimeImmutable($liste['jour']))->modify('+1 day')->format('Y-m-d');
$nomJour = static function (string $date) use ($liste, $lendemain): string {
    $jours = ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
    return match ($date) {
        $liste['jour'] => 'Aujourd’hui',
        $lendemain => 'Demain',
        default => $jours[(int) (new DateTimeImmutable($date))->format('w')],
    };
};
?>
<main id="contenu" class="tableau-bord" tabindex="-1">
  <div class="management-heading">
    <div>
      <p class="section-label"><?= echapper(dateFrancaise($liste['jour'])) ?></p>
      <h1>Tableau de bord de la clinique</h1>
      <p class="heading-description">Les prochaines consultations et l’état des rendez-vous. Horaires de Kinshasa.</p>
    </div>
    <?php if (in_array('patients', $autorisees, true)): ?>
      <a class="btn btn-primary" href="?page=patients&amp;mode=ajouter">Inscrire un patient</a>
    <?php endif; ?>
  </div>
  <div id="page-content">
    <div data-rdv-zone="synthese"><?php require $vues . 'synthese-accueil.php'; ?></div>
    <div data-rdv-zone="liste">
      <?php require $vues . 'agenda-accueil.php'; ?>
      <?php require $vues . 'fiches-rdv.php'; ?>
    </div>
  </div>
</main>
