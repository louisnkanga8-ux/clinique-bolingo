<?php
/*
 * FICHES des rendez-vous. Elles sont déjà dans la page, mais masquées. Le lien #rdv-RÉFÉRENCE affiche la
 * fiche correspondante grâce à :target dans gestion.css, sans recharger la page.
 */
use const Bolingo\Gestion\STATUTS;
use function Bolingo\Gestion\dateFrancaise;

// Fiches ouvertes depuis la liste ou le tableau de bord grâce à l’ancre #rdv-….
$jours = ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
// Le nom devient un lien quand le profil a accès à la rubrique.
$nomFiche = static fn(string $rubrique, string $cle, string $id, string $nom): string =>
    in_array($rubrique, $autorisees, true)
        ? '<a href="?page=' . $rubrique . '&amp;' . $cle . '=' . rawurlencode($id) . '">' . echapper($nom) . '</a>'
        : echapper($nom);
?>
<div class="record-details rdv-fiches">
  <?php foreach ($liste['lignes'] as $rdv):
      $reference = echapper($rdv['ID_RDV']);
      $heures = $rdv['debut'] ? $rdv['debut'] . ($rdv['fin'] ? ' – ' . $rdv['fin'] : '') : 'Heure à préciser';
      $duree = $rdv['Duree_Minutes'] ? (int) $rdv['Duree_Minutes'] . ' min' : (string) $rdv['Tranche_Horaire'];
      $jour = $jours[(int) (new DateTimeImmutable($rdv['Date']))->format('w')]; ?>
    <section class="panel record-detail fiche-carte" id="rdv-<?= $reference ?>" tabindex="-1" aria-labelledby="titre-rdv-<?= $reference ?>">
      <header class="fiche-tete">
        <div class="fiche-reference">
          <p>Rendez-vous · <?= $reference ?></p>
          <span class="badge badge-<?= STATUTS[$rdv['Statut']] ?? 'purple' ?>"><?= echapper($rdv['Statut']) ?></span>
        </div>
        <p>Patient</p>
        <h2 id="titre-rdv-<?= $reference ?>"><?= $nomFiche('patients', 'patient', $rdv['Patient'], $rdv['patient_nom']) ?></h2>
        <p>ID patient · <?= echapper($rdv['Patient']) ?></p>
      </header>
      <div class="fiche-corps">
        <div class="fiche-bloc">
          <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M21 8V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2h4M8 2v4m8-4v4M3 10h5"/>
            <circle cx="16" cy="16" r="6"/><path d="M16 13.5V16l1.8 1.2"/>
          </svg>
          <p><strong><?= $jour ?> <?= echapper(dateFrancaise($rdv['Date'])) ?></strong>
            <small><?= echapper(implode(' · ', array_filter([$heures, $duree, 'Kinshasa']))) ?></small>
          </p>
        </div>
        <dl class="fiche-details">
          <div><dt>Médecin</dt><dd>
            <strong><?= $nomFiche('medecins', 'medecin', $rdv['Medecin'], 'Dr ' . $rdv['medecin_nom']) ?></strong>
            <small>ID médecin · <?= echapper($rdv['Medecin']) ?></small>
          </dd></div>
          <div><dt>Salle</dt><dd>
            <strong><?= $nomFiche('salles', 'salle', $rdv['Salle'], $rdv['salle_nom']) ?></strong>
            <small>ID salle · <?= echapper($rdv['Salle']) ?></small>
          </dd></div>
          <div><dt>Spécialité</dt><dd><strong><?= echapper($rdv['Specialite'] ?: 'Non renseignée') ?></strong></dd></div>
        </dl>
      </div>
      <footer class="fiche-pied">
        <?php require $vues . 'actions-rdv.php'; ?>
        <a class="fiche-retour" href="#liste-rendez-vous">Retour à la liste</a>
      </footer>
    </section>
  <?php endforeach; ?>
</div>
