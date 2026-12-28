<?php
/*
 * CADRE COMMUN de la gestion : menu à gauche, barre du haut, puis la vue de la rubrique ouverte.
 * public/gestion/index.php prépare les variables ($page, $agent, $liste…) et appelle ce fichier en dernier.
 * echapper() protège chaque valeur affichée : un nom saisi par un patient reste du texte.
 */
$titres = [
    'compte' => 'Mon mot de passe',
    'accueil' => 'Tableau de bord de la clinique',
    'medecins' => 'Médecins',
    'parametres' => 'Paramètres',
    'patients' => 'Patients',
    'rapports' => 'Rapports',
    'rendez-vous' => 'Rendez-vous',
    'salles' => 'Salles',
    'specialites' => 'Spécialités',
    'planning' => 'Mon planning',
];
?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="robots" content="noindex,nofollow" />
    <title><?= echapper($titres[$page]) ?> | BOLINGO</title>
    <link
      rel="icon"
      href="../assets/icons/logo.svg"
      type="image/svg+xml"
    />
    <link rel="stylesheet" href="gestion.css" />
    <link rel="stylesheet" href="../css/cascade.css">
    <script src="../js/cascade.js" defer></script>
    <script src="appui.js" defer></script>
    <?php // Charger seulement les scripts utiles à la rubrique ouverte. ?>
    <?php if ($page === 'parametres'): ?>
    <script src="parametres.js" defer></script>
    <?php endif; ?>
    <?php if ($page === 'rapports'): ?>
    <script src="rapports.js" defer></script>
    <?php endif; ?>
    <?php if ($liste !== null): ?>
    <script src="rendez-vous.js" defer></script>
    <?php endif; ?>
  </head>
  <body class="management">
    <a class="skip-link" href="#contenu">Aller au contenu</a>
    
    <?php // Menu fixe des grands écrans. Le même menu.php sert dans la version mobile plus bas. ?>
    <aside class="sidebar" aria-label="Navigation de gestion">
      <a class="management-brand" href="?page=<?= echapper($accueil) ?>"
        ><img
          src="../assets/icons/logo-white.svg"
          width="56"
          height="56"
          alt=""
        /><span
          ><strong>BOLINGO</strong><small>Clinique Médicale</small></span
        ></a
      >
      <nav aria-label="Rubriques">
          <?php require $vues . 'menu.php'; ?>
        </nav>
      <div class="sidebar-help">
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
          <path d="M8 8a4 4 0 0 1 8 0c0 3-4 3-4 6m0 3h.01" />
          <circle cx="12" cy="12" r="10" />
        </svg>
        <div>
          <strong>Besoin d’aide ?</strong>
          <p>Retrouvez les coordonnées de la clinique.</p>
        </div>
        <a href="../html/contact.html">Contactez-nous</a>
      </div>
    </aside>
    <div class="workspace">
      <header class="topbar">
        <!-- Menu natif : summary s’ouvre et se ferme au clic ou au clavier. -->
        <details class="mobile-menu">
          <summary aria-label="Menu de navigation">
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
              <path d="M3 5h18M3 12h18M3 19h18" /></svg
            ><span class="sr-only">Menu de navigation</span>
          </summary>
          <nav aria-label="Rubriques sur mobile">
          <?php require $vues . 'menu.php'; ?>
        </nav>
        </details>
        <?php // La recherche interroge la rubrique ouverte, ou les patients par défaut. ?>
        <?php if (in_array('rendez-vous', $autorisees, true)): ?>
        <form method="get" class="global-search" role="search">
          <input type="hidden" name="page" value="<?= in_array($page, ['medecins', 'salles', 'specialites', 'rendez-vous', 'parametres'], true) ? $page : 'patients' ?>">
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
            <circle cx="10.5" cy="10.5" r="7" />
            <path d="m16 16 5 5" /></svg
          ><label class="sr-only" for="recherche-globale"
            >Rechercher dans la gestion</label
          ><input
            type="search"
            id="recherche-globale"
            name="recherche"
            placeholder="<?= match ($page) {
              'rendez-vous' => 'Rechercher un patient, un rendez-vous…',
              'medecins' => 'Rechercher un médecin ou une spécialité…',
              'salles' => 'Rechercher une salle ou un équipement…',
              'parametres' => 'Rechercher un membre du personnel…',
              'specialites' => 'Rechercher une spécialité…',
              default => 'Rechercher un patient par nom ou ID…',
            } ?>"
            maxlength="<?= $page === 'rendez-vous' ? 80 : ($page === 'specialites' ? 100 : 160) ?>"
          />
        </form>
        <?php endif; ?>
        <div class="topbar-end">
          <?php if (in_array('rendez-vous', $autorisees, true)): ?>
          <a
            class="icon-btn notification-btn"
            href="?page=rendez-vous&amp;statut=En%20attente"
            aria-label="Consulter les rendez-vous en attente"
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
                d="M18 8a6 6 0 0 0-12 0c0 8-3 8-3 10h18c0-2-3-2-3-10M10 21h4"
              /></svg
            ><span class="notification-dot"<?= $attente ? '' : ' hidden' ?>></span
          ></a>
          <?php endif; ?>
          <details class="profile-menu">
            <summary aria-label="Compte du personnel">
              <span class="avatar"><?= echapper(strtoupper(substr($agent['Nom'], 0, 1))) ?></span
              ><span class="profile-copy"
                ><strong><?= echapper($agent['Nom']) ?></strong
                ><small><?= echapper($profil) ?></small></span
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
                <path d="m6 9 6 6 6-6" />
              </svg>
            </summary>
            <div class="profile-popover">
              <a href="?page=compte">Mon mot de passe</a>
              <form action="?page=deconnexion" method="post">
                <input type="hidden" name="csrf" value="<?= echapper($csrf) ?>">
                <button type="submit">Se déconnecter</button>
              </form>
              <a href="../html/index.html">Ouvrir le site public</a>
            </div>
          </details>
        </div>
      </header>

      <?php // Résultat de la dernière action (report, annulation…), affiché une seule fois. ?>
      <?php if ($retourRdv): ?>
        <div id="retour-rdv" class="retour-rdv retour-<?= echapper($retourRdv[0]) ?>" role="status" tabindex="-1">
          <?= echapper($retourRdv[1]) ?>
        </div>
      <?php endif; ?>
      <?php // Insérer la vue. Salles et médecins partagent ressources.php, « Mon mot de passe » utilise parametres.php. ?>
      <?php require $vues . (match ($page) {
          'salles', 'medecins' => 'ressources',
          'compte' => 'parametres',
          default => $page,
      }) . '.php'; ?>
      <footer class="management-footer">
        <span>BOLINGO · Espace de gestion</span><span>Kinshasa, RDC</span>
      </footer>
    </div>
  </body>
</html>
