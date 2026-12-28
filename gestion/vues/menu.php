<?php
/*
 * MENU de la gestion. $autorisees contient les rubriques permises au profil connecté.
 * Masquer un lien ne suffit pas à protéger une page : index.php vérifie aussi le droit à chaque ouverture.
 * aria-current="page" signale la rubrique ouverte et lui donne sa couleur dans gestion.css.
 */
?>
<?php if (in_array('accueil', $autorisees, true)): ?>
<a href="?page=accueil"<?= $page === 'accueil' ? ' aria-current="page"' : '' ?>
          ><svg
            class="ui-icon"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
          >
            <path d="m3 10 9-7 9 7v11h-6v-7H9v7H3Z" /></svg
          ><span>Tableau de bord</span></a
        >
<?php endif; ?>
<?php if (in_array('rendez-vous', $autorisees, true)): ?>
<a href="?page=rendez-vous"<?= $page === 'rendez-vous' ? ' aria-current="page"' : '' ?>
          ><svg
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
          ><span>Rendez-vous</span></a
        >
<?php endif; ?>
<?php if (in_array('patients', $autorisees, true)): ?>
<a href="?page=patients"<?= $page === 'patients' ? ' aria-current="page"' : '' ?>
          ><svg
            class="ui-icon"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
          >
            <path
              d="M3 21v-3a5 5 0 0 1 5-5h3a5 5 0 0 1 5 5v3M17 4a4 4 0 0 1 0 8m2 3a4 4 0 0 1 2 4v2"
            />
            <circle cx="9" cy="6" r="4" /></svg
          ><span>Patients</span></a
        >
<?php endif; ?>
<?php if (in_array('medecins', $autorisees, true)): ?>
<a href="?page=medecins"<?= $page === 'medecins' ? ' aria-current="page"' : '' ?>
          ><svg
            class="ui-icon"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
          >
            <circle cx="12" cy="6" r="4" />
            <path
              d="m9 14 3 4 3-4M5 14a5 5 0 0 0-2 4v3h18v-3a5 5 0 0 0-2-4m-2 2v3"
            /></svg
          ><span>Médecins</span></a
        >
<?php endif; ?>
<?php if (in_array('specialites', $autorisees, true)): ?>
<a href="?page=specialites"<?= $page === 'specialites' ? ' aria-current="page"' : '' ?>
          ><svg
            class="ui-icon"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
          >
            <path
              d="M3 3v5a5 5 0 0 0 10 0V3M3 3h2m6 0h2M8 13v3a5 5 0 0 0 10 0v-3"
            />
            <circle cx="18" cy="10" r="3" /></svg
          ><span>Spécialités</span></a
        >
<?php endif; ?>
<?php if (in_array('salles', $autorisees, true)): ?>
<a href="?page=salles"<?= $page === 'salles' ? ' aria-current="page"' : '' ?>
          ><svg
            class="ui-icon"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
          >
            <path d="M4 21V3h14v18M4 21h17M8 21V6h7v15m-3-8v2" /></svg
          ><span>Salles</span></a
        >
<?php endif; ?>
<?php if (in_array('rapports', $autorisees, true)): ?>
<a href="?page=rapports"<?= $page === 'rapports' ? ' aria-current="page"' : '' ?>
          ><svg
            class="ui-icon"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
          >
            <path d="M3 3v18h18M7 17v-4m5 4V8m5 9V5" /></svg
          ><span>Rapports</span></a
        >
<?php endif; ?>
<?php if (in_array('parametres', $autorisees, true)): ?>
<a href="?page=parametres"<?= $page === 'parametres' ? ' aria-current="page"' : '' ?>
          ><svg
            class="ui-icon"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
          >
            <path
              d="m9 3-1 3-3 1 1 3-2 2 2 2-1 3 3 1 1 3h6l1-3 3-1-1-3 2-2-2-2 1-3-3-1-1-3Z"
            />
            <circle cx="12" cy="12" r="3" /></svg
          ><span>Paramètres</span></a
        >
<?php endif; ?>
<?php if (in_array('planning', $autorisees, true)): ?>
<a href="?page=planning" aria-current="page"><span>Mon planning</span></a>
<?php endif; ?>
