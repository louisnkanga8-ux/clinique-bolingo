<?php
declare(strict_types=1);

/*
 * Point d’entrée de l’espace du personnel. La valeur de ?page= choisit la rubrique.
 * Les fonctions de backend/ appliquent les règles. Les fichiers de gestion/vues/ construisent le HTML.
 */

use function Bolingo\connexion;
use function Bolingo\Personnel\{sessionPersonnel, authentifier, agentConnecte};
use const Bolingo\Personnel\{PAGES, PROFILS};

// Remonter de public/gestion/ à la racine du projet. require_once charge chaque fichier une seule fois.
$racine = dirname(__DIR__, 2);
require_once $racine . '/backend/connexion.php';
require_once $racine . '/backend/personnel.php';
require_once $racine . '/backend/suivi-rendez-vous.php';

ini_set('display_errors', '0');
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store');
header('Referrer-Policy: no-referrer');
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'self'; object-src 'none'; base-uri 'none'; frame-ancestors 'none'; form-action 'self'");

/** Les vues utilisent echapper() pour afficher une valeur comme du texte dans le HTML. */
function echapper(string $texte): string
{
    return htmlspecialchars($texte, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** La redirection 303 demande au navigateur de charger la page de destination avec GET. */
function rediriger(string $page): never
{
    header('Location: /gestion/?page=' . rawurlencode($page), true, 303);
    exit;
}

/** Affiche une page d’erreur simple et arrête la requête. */
function erreur(int $code, string $texte): never
{
    http_response_code($code);
    echo '<!doctype html><html lang="fr"><meta charset="utf-8"><title>Bolingo</title><h1>'
        . echapper($texte) . '</h1><a href="/gestion/">Retour à mon espace</a></html>';
    exit;
}

// 1. Ouvrir la session du personnel et identifier la page demandée.
try {
    // Un rafraîchissement automatique ne prolonge pas une session inactive.
    $actualisation = ($_SERVER['HTTP_X_BOLINGO_REFRESH'] ?? '') === '1';
    sessionPersonnel(!$actualisation);
    $methode = $_SERVER['REQUEST_METHOD'];
    $page = $_GET['page'] ?? '';
    $message = '';
    $email = '';
    if (!is_string($page)) erreur(404, 'Page introuvable.');
    $alertePatient = $_SESSION['alerte_patient'] ?? null;
    if ($page === 'patients') unset($_SESSION['alerte_patient']);
    // 2. Traiter les formulaires POST. Chaque envoi doit présenter le jeton CSRF de la session.
    if ($methode === 'POST') {
        $jeton = $_POST['csrf'] ?? null;
        if (!is_string($jeton) || !hash_equals($_SESSION['csrf'], $jeton)) {
            erreur(403, 'Session expirée. Rouvrez votre espace.');
        }
        if ($page === 'deconnexion') {
            $_SESSION = [];
            session_destroy();
            setcookie(session_name(), '', ['expires' => 1, 'path' => '/gestion/', 'httponly' => true, 'samesite' => 'Strict']);
            rediriger('connexion');
        }
        // Vérifier les droits côté serveur avant de modifier une fiche, même si le menu masque la rubrique.
        if (in_array($page, ['parametres', 'compte', 'patients', 'medecins', 'salles', 'specialites', 'accueil', 'rendez-vous', 'planning'], true)) {
            $pdo = connexion();
            $agent = isset($_SESSION['agent']) ? agentConnecte($pdo) : null;
            if (!$agent) rediriger('connexion');
            if ($agent['Doit_Changer'] && $page !== 'compte') rediriger('compte');
            if (!in_array($page, PAGES[$agent['Profil']], true)) erreur(403, 'Accès refusé.');
        }
        if ($page === 'parametres' || $page === 'compte') {
            require $racine . '/gestion/controleur-parametres.php';
        } elseif ($page === 'specialites') {
            require $racine . '/gestion/controleur-specialites.php';
        } elseif (in_array($page, ['medecins', 'salles'], true)) {
            require $racine . '/gestion/controleur-ressources.php';
        } elseif ($page === 'patients') {
            // Vérifier que le formulaire correspond au dossier et à l’action indiqués dans l’adresse.
            require_once $racine . '/backend/patients.php';
            try {
                $id = $_POST['patient'] ?? null;
                if (!is_string($id) || $id !== ($_GET['patient'] ?? '')
                    || ($id === '' ? 'ajouter' : 'modifier') !== ($_GET['mode'] ?? null)) {
                    erreur(400, 'Formulaire patient invalide.');
                }
                $patient = $id === '' ? null : Bolingo\Gestion\lirePatient($pdo, $id);
                $filtres = Bolingo\Gestion\filtresPatients($_GET);
                $id = Bolingo\Gestion\enregistrerPatient($pdo, $patient, $_POST, $_SESSION['csrf']);
                $_SESSION['alerte_patient'] = [$id, $patient ? 'Coordonnées mises à jour.' : 'Inscription enregistrée. Remettez au patient son ID ' . $id];
                header('Location: /gestion/?' . http_build_query(['page' => 'patients', 'patient' => $id] + $filtres), true, 303);
                exit;
            } catch (InvalidArgumentException | DomainException $e) {
                // Poursuivre jusqu’à la vue pour afficher l’erreur et, si la saisie est invalide, conserver les champs.
                $message = $e->getMessage();
                http_response_code($e instanceof DomainException ? 409 : 422);
            }
        } elseif (in_array($page, ['accueil', 'rendez-vous', 'planning'], true)) {
            // Rendez-vous. Conserver le résultat en session pour l’afficher après la redirection.
            try {
                $info = Bolingo\Gestion\modifierRdv($pdo, $agent, $_POST);
                $_SESSION['retour_rdv'] = ['succes', $info];
            } catch (InvalidArgumentException | DomainException $e) {
                $_SESSION['retour_rdv'] = ['erreur', $e->getMessage()];
            }
            // La redirection évite de rejouer la modification lors d'un rafraîchissement.
            $params = array_intersect_key($_GET, array_flip(['page', 'date', 'statut', 'recherche', 'numero']));
            header('Location: /gestion/?' . http_build_query($params) . '#retour-rdv', true, 303);
            exit;
        } elseif ($page === 'connexion') {
            // Connexion. authentifier() vérifie le compte et initialise la session dans backend/personnel.php.
            $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
            $mot = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
            if (authentifier(connexion(), $email, $mot)) rediriger('');
            http_response_code(401);
            $message = 'Connexion impossible. Vérifiez vos identifiants ou réessayez dans quelques minutes.';
        } else {
            erreur(405, 'Action indisponible.');
        }
    } elseif ($methode !== 'GET') {
        header('Allow: GET, POST');
        erreur(405, 'Méthode indisponible.');
    }

    // 3. Préparer la réponse. Relire le profil actif et récupérer les messages de la requête précédente.
    $pdo = isset($_SESSION['agent']) ? connexion() : null;
    $agent = $pdo ? agentConnecte($pdo) : null;
    $csrf = $_SESSION['csrf'];
    $infoReglages = $_SESSION['info_reglages'] ?? null;
    if ($page === 'parametres' || $page === 'compte') unset($_SESSION['info_reglages']);
    $infoFiche = $_SESSION['info_fiche'][$page] ?? null;
    if (in_array($page, ['medecins', 'salles', 'specialites'], true)) unset($_SESSION['info_fiche'][$page]);
    $retourRdv = $_SESSION['retour_rdv'] ?? null;
    if (!$actualisation) unset($_SESSION['retour_rdv']);
    // Libérer la session avant le chargement des données. Les vues utilisent les variables déjà préparées.
    session_write_close();
    $vues = $racine . '/gestion/vues/';
    if (!$agent) {
        if ($actualisation) erreur(401, 'Session expirée.');
        if ($page !== 'connexion') rediriger('connexion');
        require $vues . 'connexion.php';
        exit;
    }

    // La première page autorisée devient l’accueil du profil. Un accès direct à une autre rubrique reste contrôlé.
    $profil = PROFILS[$agent['Profil']];
    // Un mot de passe temporaire ne donne accès à aucune donnée de la clinique.
    if ($agent['Doit_Changer'] && $page !== 'compte') rediriger('compte');
    $autorisees = $agent['Doit_Changer'] ? ['compte'] : PAGES[$agent['Profil']];
    $accueil = $autorisees[0];
    if ($page === '' || $page === 'connexion') rediriger($accueil);
    if (!in_array($page, $autorisees, true)) erreur(403, 'Votre profil ne permet pas d’ouvrir cette rubrique.');
    // 4. Le formulaire de report demande les créneaux en JSON et quitte ici le parcours HTML.
    if ($page === 'rendez-vous' && isset($_GET['creneaux'])) {
        header('Content-Type: application/json; charset=utf-8');
        $reference = $_GET['creneaux'];
        $version = $_GET['version'] ?? '';
        if (!is_string($reference) || !is_string($version)) {
            http_response_code(400);
            exit;
        }
        try {
            $jours = Bolingo\Gestion\choixReport($pdo, $agent, $reference, $version);
            echo json_encode(['jours' => $jours], JSON_THROW_ON_ERROR);
        } catch (DomainException $e) {
            http_response_code(409);
            echo json_encode(['erreur' => $e->getMessage()]);
        }
        exit;
    }
    // 5. Charger les données nécessaires à la vue choisie.
    $liste = null;
    if (($page === 'parametres' || $page === 'compte') && $methode === 'GET') {
        require $racine . '/gestion/controleur-parametres.php';
    }
    if ($page === 'rapports') {
        // PAGES réserve ce rapport en lecture seule à l’administration.
        require_once $racine . '/backend/rapports.php';
        try {
            $rapport = Bolingo\Gestion\rapportActivite($pdo, $_GET);
        } catch (InvalidArgumentException $e) {
            http_response_code(400);
            $message = $e->getMessage();
            $rapport = null;
        }
    }
    if ($page === 'specialites' && $methode === 'GET') {
        require $racine . '/gestion/controleur-specialites.php';
    }
    if (in_array($page, ['medecins', 'salles'], true) && $methode === 'GET') {
        require $racine . '/gestion/controleur-ressources.php';
    }
    if ($page === 'patients') {
        require_once $racine . '/backend/patients.php';
        $mode = $_GET['mode'] ?? '';
        $id = $_GET['patient'] ?? '';
        if (!is_string($id) || strlen($id) > 40 || !in_array($mode, ['', 'ajouter', 'modifier'], true)
            || ($mode === 'ajouter' && $id !== '') || ($mode === 'modifier' && $id === '')) {
            erreur(400, 'Adresse de fiche invalide.');
        }
        try {
            $filtres = Bolingo\Gestion\filtresPatients($_GET);
            $patient = $id === '' ? null : Bolingo\Gestion\lirePatient($pdo, $id);
            // Avec un ID, charger l’historique de la fiche. Sans ID, la branche suivante prépare l’annuaire.
            if ($mode === '' && $patient) {
                $historique = Bolingo\Gestion\listeRdv($pdo, $agent, 'patients',
                    ['numero' => $_GET['historique'] ?? 1], $patient['ID_Patient']);
            } elseif ($mode === '') {
                $patients = Bolingo\Gestion\listePatients($pdo, $filtres);
            }
        } catch (InvalidArgumentException $e) {
            erreur(400, $e->getMessage());
        } catch (DomainException $e) {
            erreur(404, $e->getMessage());
        }
    }
    if (in_array($page, ['accueil', 'rendez-vous', 'planning'], true)) {
        require_once $racine . '/backend/liste-rendez-vous.php';
        try {
            // La fonction listeRdv() adapte les compteurs et la pagination à la page et au profil.
            $liste = Bolingo\Gestion\listeRdv($pdo, $agent, $page, $_GET);
        } catch (InvalidArgumentException $e) {
            erreur(400, $e->getMessage());
        }
    }
    // La cloche de gestion signale la présence de demandes encore en attente.
    $attente = in_array('rendez-vous', $autorisees, true) && (bool) $pdo->query(
        "SELECT Alerte_Attente AND EXISTS(SELECT 1 FROM rendezvous WHERE Statut = 'En attente')
         FROM parametres_clinique WHERE Id=1"
    )->fetchColumn();
    if ($page === 'planning') {
        require_once $racine . '/backend/planning.php';
        // Le planning du médecin affiche uniquement ses propres disponibilités.
        $disponibilites = [];
        foreach (Bolingo\planning($pdo)['medecins'] as $fiche) {
            if ($fiche['id'] === $agent['ID_Medecin']) {
                $disponibilites = $fiche['jours'];
                break;
            }
        }
    }
    // 6. Afficher la structure commune. espace.php inclut ensuite la vue correspondant à $page.
    require $vues . 'espace.php';
} catch (Throwable $e) {
    error_log('Bolingo personnel ' . get_class($e) . ' (' . $e->getCode() . ')');
    erreur(503, 'Espace du personnel temporairement indisponible.');
}
