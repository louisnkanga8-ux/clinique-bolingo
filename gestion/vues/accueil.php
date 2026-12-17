<main id="contenu" tabindex="-1">
        <div class="management-heading">
          <div>
            <p class="section-label">TABLEAU DE BORD</p>
            <h1>Tableau de bord de la clinique</h1>
            <p class="heading-description">
              Toutes les dates · Horaires de Kinshasa
            </p>
          </div>
          <p class="today-label">
            <svg
              class="ui-icon"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="1.8"
              stroke-linecap="round"
              stroke-linejoin="round"
              aria-hidden="true"
            >
              <rect x="3" y="5" width="18" height="16" rx="2" />
              <path d="M7 3v4m10-4v4M3 10h18m-14 4h3m4 0h3m-10 4h3" /></svg
            ><?= echapper(Bolingo\Gestion\dateFrancaise($liste['jour'])) ?>
          </p>
        </div>
        <div id="page-content">
          <div data-rdv-zone="compteurs"><?php require $vues . 'compteurs-rdv.php'; ?></div>
          <div data-rdv-zone="liste"><?php require $vues . 'tableau-rdv.php'; ?></div>
        </div>
</main>
