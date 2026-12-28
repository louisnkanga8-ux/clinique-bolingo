<?php
/*
 * Haut du tableau de bord : la carte du prochain rendez-vous et les compteurs par statut.
 * Les barres sont des SVG, car la politique de sécurité du site interdit les styles écrits dans le HTML.
 */
use const Bolingo\Gestion\STATUTS;
use function Bolingo\Gestion\dateFrancaise;

// La liste est déjà triée : la première ligne qui possède une valeur « prochain » est la plus proche.
$suivant = null;
foreach ($liste['lignes'] as $rdv) {
    if ($rdv['prochain']) {
        $suivant = $rdv;
        break;
    }
}
$maintenant = (new DateTimeImmutable('now', new DateTimeZone('Africa/Kinshasa')))->format('Y-m-d H:i:s');
$enCours = $suivant && $suivant['debut'] && $suivant['Statut'] !== 'En attente' && $suivant['prochain'] <= $maintenant;

// Aujourd’hui et demain se lisent par rapport à la date affichée dans l’en-tête.
$dateCourte = $suivant && in_array($suivant['Date'], [$liste['jour'], $lendemain], true)
    ? $nomJour($suivant['Date'])
    : ($suivant ? dateFrancaise($suivant['Date']) : '');

// Mêmes couleurs que la page Rapports. L’ordre garde les teintes voisines faciles à distinguer.
$couleurs = ['En attente' => '#f58c12', 'Confirmé' => '#0864ff', 'Terminé' => '#009977',
    'Reporté' => '#8459cd', 'Annulé' => '#e93657'];
$libellesPluriels = ['En attente' => 'En attente', 'Confirmé' => 'Confirmés', 'Terminé' => 'Terminés',
    'Reporté' => 'Reportés', 'Annulé' => 'Annulés'];
$total = array_sum($liste['comptes']);
$nombreFr = static fn(int $n): string => number_format($n, 0, ',', "\u{00A0}");
?>
<div class="synthese">
  <section class="panel prochain-rdv" aria-labelledby="titre-prochain">
    <?php if ($suivant): ?>
      <div class="prochain-entete">
        <h2 id="titre-prochain"><?= $enCours ? 'Créneau en cours' : 'Prochain rendez-vous' ?></h2>
        <span class="badge badge-<?= STATUTS[$suivant['Statut']] ?? 'purple' ?>"><?= echapper($suivant['Statut']) ?></span>
      </div>
      <p class="prochain-heure">
        <strong><?= echapper($suivant['debut'] ?? 'Heure à préciser') ?></strong>
        <span><?php if ($suivant['debut'] && $suivant['fin']): ?>à <?= echapper($suivant['fin']) ?> · <?php endif; ?><?= echapper($dateCourte) ?></span>
      </p>
      <dl class="prochain-details">
        <div><dt>Patient</dt><dd><?= echapper($suivant['patient_nom']) ?></dd></div>
        <div><dt>Médecin</dt><dd>Dr <?= echapper($suivant['medecin_nom']) ?></dd></div>
        <div><dt>Spécialité</dt><dd><?= echapper($suivant['Specialite'] ?: 'Non renseignée') ?></dd></div>
        <div><dt>Salle</dt><dd><?= echapper($suivant['salle_nom']) ?></dd></div>
        <?php if (!$suivant['debut'] && $suivant['fin']): ?><div><dt>Fin prévue</dt><dd><?= echapper($suivant['fin']) ?></dd></div><?php endif; ?>
      </dl>
      <a class="btn" href="#rdv-<?= rawurlencode($suivant['ID_RDV']) ?>">Ouvrir la fiche</a>
    <?php else: ?>
      <div class="prochain-entete"><h2 id="titre-prochain">Prochain rendez-vous</h2></div>
      <p class="prochain-vide">Aucune consultation à venir pour le moment.</p>
      <a class="btn" href="?page=rendez-vous">Voir les rendez-vous</a>
    <?php endif; ?>
  </section>

  <section class="panel etat-rdv" aria-labelledby="titre-etat">
    <div class="panel-heading">
      <h2 id="titre-etat">Répartition par statut</h2>
      <span>Toutes les dates</span>
    </div>
    <p class="etat-total"><strong><?= $nombreFr($total) ?></strong> rendez-vous</p>
    <ul class="etat-statuts">
      <?php foreach ($couleurs as $statut => $couleur):
          $nombre = (int) ($liste['comptes'][$statut] ?? 0);
          $part = $total ? round(100 * $nombre / $total, 1) : 0; ?>
        <li><a class="statut-<?= STATUTS[$statut] ?? 'purple' ?>" href="?page=rendez-vous&amp;statut=<?= rawurlencode($statut) ?>">
          <svg width="10" height="10" aria-hidden="true"><circle cx="5" cy="5" r="5" fill="<?= $couleur ?>"/></svg>
          <span><?= echapper($nombre === 1 ? $statut : $libellesPluriels[$statut]) ?></span><strong><?= $nombreFr($nombre) ?></strong>
          <svg class="etat-jauge" width="100%" height="6" aria-hidden="true">
            <rect width="100%" height="6" rx="3" fill="<?= $couleur ?>" fill-opacity=".2"/>
            <?php if ($nombre): ?><rect width="<?= $part ?>%" height="6" rx="3" fill="<?= $couleur ?>"/><?php endif; ?>
          </svg>
          <small><?= number_format($part, 1, ',') ?>&nbsp;%</small>
        </a></li>
      <?php endforeach; ?>
    </ul>
  </section>
</div>
