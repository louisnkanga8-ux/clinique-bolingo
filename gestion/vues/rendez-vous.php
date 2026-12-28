<?php
/*
 * RENDEZ-VOUS : compteurs, filtres (date, statut, recherche) et liste.
 * Les filtres passent par l'adresse (method="get") : la page filtrée peut être rechargée ou gardée en favori.
 */
?>
<main id="contenu" tabindex="-1">
  <div class="management-heading">
    <div>
      <h1>Rendez-vous de la clinique</h1>
      <p class="heading-description">Prochaines consultations en premier · Horaires de Kinshasa</p>
    </div>
    <p class="breadcrumb"><a href="?page=accueil">Accueil</a><span aria-hidden="true">›</span>Rendez-vous</p>
  </div>
  <div id="page-content">
    <div data-rdv-zone="compteurs"><?php require $vues . 'compteurs-rdv.php'; ?></div>
    <form class="panel filters rdv-filtres" method="get" aria-label="Filtres des rendez-vous">
      <input type="hidden" name="page" value="rendez-vous">
      <label class="field" for="filtre-rdv-Date">Date
        <input id="filtre-rdv-Date" name="date" type="date" value="<?= echapper($liste['filtre']['date']) ?>">
      </label>
      <label class="field" for="filtre-rdv-Statut">Statut
        <select id="filtre-rdv-Statut" name="statut">
          <option value="">Tous les statuts</option>
          <?php foreach (Bolingo\Gestion\STATUTS as $statut => $couleur): ?>
            <option value="<?= echapper($statut) ?>"<?= $statut === $liste['filtre']['statut'] ? ' selected' : '' ?>><?= echapper($statut) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label class="field" for="filtre-rdv-Patient">Rechercher un rendez-vous
        <input id="filtre-rdv-Patient" name="recherche" type="search" maxlength="80" autocomplete="off"
          placeholder="Référence, patient, médecin…" value="<?= echapper($liste['filtre']['recherche']) ?>">
      </label>
      <button type="submit" class="btn btn-primary">Filtrer</button>
      <a href="?page=rendez-vous" class="btn btn-outline">Réinitialiser</a>
    </form>
    <div data-rdv-zone="liste"><?php require $vues . 'tableau-rdv.php'; ?></div>
  </div>
</main>
