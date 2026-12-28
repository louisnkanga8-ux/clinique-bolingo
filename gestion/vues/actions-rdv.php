<?php
/*
 * Actions d'une fiche : reporter, annuler, terminer. actionsRdv() renvoie celles que le profil peut faire.
 * Champs cachés : csrf prouve que le formulaire vient de la gestion, version détecte une fiche modifiée
 * entre-temps par un collègue. Les créneaux de report sont chargés par public/gestion/rendez-vous.js.
 */
$actions = Bolingo\Gestion\actionsRdv($agent, $rdv);
$version = Bolingo\Gestion\versionRdv($rdv);
$libelles = [
    'reporter' => ['Reporter le rendez-vous', 'Confirmer le report', 'primary'],
    'annuler' => ['Annuler le rendez-vous', 'Confirmer l’annulation', 'danger'],
    'terminer' => ['Marquer comme terminé', 'Terminer la consultation', 'success'],
];
?>
<?php if ($actions): ?>
  <div class="rdv-actions">
    <?php foreach ($actions as $action): ?>
      <?php [$titre, $bouton, $style] = $libelles[$action]; ?>
      <details class="native-disclosure" name="action-<?= echapper($rdv['ID_RDV']) ?>" data-action="<?= $action ?>">
        <summary><?= $titre ?></summary>
        <form method="post">
          <input type="hidden" name="csrf" value="<?= echapper($csrf) ?>">
          <input type="hidden" name="reference" value="<?= echapper($rdv['ID_RDV']) ?>">
          <input type="hidden" name="version" value="<?= $version ?>">
          <input type="hidden" name="action" value="<?= $action ?>">
          <?php if ($action === 'reporter'): ?>
            <p>Le médecin et la durée restent les mêmes. L’ancien créneau sera libéré après validation du nouveau.</p>
            <div class="choix-report">
              <label class="field">Nouvelle date
                <select name="jour" required disabled><option value="">Choisir une date</option></select>
              </label>
              <label class="field">Heure de Kinshasa
                <select name="heure" required disabled><option value="">Choisir une heure</option></select>
              </label>
            </div>
            <p role="status">Chargement des disponibilités…</p>
            <noscript>Activez JavaScript pour charger les créneaux.</noscript>
          <?php elseif ($action === 'annuler'): ?>
            <p>Le créneau sera libéré. Le patient sera prévenu et le rendez-vous restera dans l’historique.</p>
          <?php else: ?>
            <p>Confirmez que la consultation a eu lieu. Le patient recevra une notification de fin de consultation.</p>
          <?php endif; ?>
          <div class="rdv-decision">
            <button type="button" class="btn btn-outline" data-fermer>Retour</button>
            <button type="submit" class="btn btn-<?= $style ?>"<?= $action === 'reporter' ? ' disabled' : '' ?>><?= $bouton ?></button>
          </div>
        </form>
      </details>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
<?php if (in_array($rdv['Statut'], ['Confirmé', 'Reporté'], true) && !in_array('terminer', $actions, true)): ?>
  <p class="rdv-indication">Vous pourrez clôturer la consultation à partir de son heure de début.</p>
<?php endif; ?>
