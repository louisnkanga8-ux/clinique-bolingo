<?php
declare(strict_types=1);

/*
 * API de l’espace patient. Le navigateur consulte la session et les notifications par GET.
 * Les actions de connexion, de déconnexion et de lecture passent par POST.
 */

require_once dirname(__DIR__, 2) . '/backend/connexion.php';
require_once dirname(__DIR__, 2) . '/backend/connexion-patient.php';
require_once dirname(__DIR__, 2) . '/backend/session.php';

/** Charge le profil associé à une inscription web et les messages de sa cloche. */
function etatPatient(PDO $pdo, string $id): array
{
    $lecture = $pdo->prepare("SELECT p.ID_Patient, p.Prenom, p.Nom, p.Postnom
        FROM inscriptions_web w JOIN patients p ON p.ID_Patient = w.ID_Patient
        WHERE w.ID_Patient = ?");
    $lecture->execute([$id]);
    $patient = $lecture->fetch(PDO::FETCH_ASSOC);
    if (!$patient) {
        repondre(401, ['erreur' => 'ID patient non reconnu. Vérifiez votre identifiant.']);
    }

    // LEFT JOIN conserve aussi les notifications sans changement d’horaire, notamment celle de l’inscription.
    // Le navigateur reçoit la date de création en millisecondes pour l’affichage en JavaScript.
    $messages = $pdo->prepare("SELECT n.ID_Notification AS numero, Type_Message AS type, ID_RDV AS reference,
        UNIX_TIMESTAMP(Cree_Le) * 1000 AS instant, Lu_Le IS NOT NULL AS lu,
        DATE_FORMAT(s.Ancien_Debut, '%d/%m/%Y à %H:%i') AS avant,
        DATE_FORMAT(s.Nouveau_Debut, '%d/%m/%Y à %H:%i') AS apres
        FROM notifications_patient n LEFT JOIN suivi_rendezvous s ON s.ID_Notification = n.ID_Notification
        WHERE n.ID_Patient = ? AND Type_Message IN ('inscription_confirmee', 'rdv_attente', 'rdv_confirme', 'rdv_annule', 'rdv_reporte', 'rdv_termine')
        ORDER BY Cree_Le DESC, n.ID_Notification DESC");
    $messages->execute([$id]);
    return [
        'id' => $patient['ID_Patient'],
        'nom' => trim(implode(' ', [$patient['Prenom'], $patient['Nom'], $patient['Postnom']])),
        'notifications' => $messages->fetchAll(PDO::FETCH_ASSOC),
    ];
}

// Comparer le jeton des actions POST à celui de la session ouverte par backend/session.php.
$_SESSION['csrf_patient'] ??= bin2hex(random_bytes(32));
$action = $methode === 'GET' ? 'session' : ($_POST['action'] ?? '');
if ($methode === 'POST' && !hash_equals($_SESSION['csrf_patient'], $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '')) {
    repondre(403, ['erreur' => 'La session a changé. Actualisez cette page.']);
}

try {
    // La fiche détaillée est chargée uniquement à l’ouverture de « Mon profil ».
    if ($methode === 'GET' && ($_GET['vue'] ?? '') === 'mon-profil') {
        $id = $_SESSION['patient'] ?? null;
        if (!$id) {
            repondre(401, ['erreur' => 'Reconnectez-vous pour consulter votre profil.']);
        }
        session_write_close();
        require_once dirname(__DIR__, 2) . '/backend/patients.php';
        $fiche = Bolingo\Gestion\lirePatient(Bolingo\connexion(), $id);
        // Exposer uniquement les rubriques de l’inscription, même si la fiche de gestion évolue.
        $champs = ['ID_Patient', 'Nom', 'Postnom', 'Prenom', 'Sexe', 'Telephone', 'Province', 'Ville', 'Commune'];
        repondre(200, ['profil' => array_intersect_key($fiche, array_flip($champs))]);
    }
    // Vider la session, la détruire, puis supprimer le cookie du navigateur.
    if ($action === 'deconnexion') {
        $_SESSION = [];
        session_destroy();
        setcookie(session_name(), '', ['expires' => 1, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
        repondre(200, ['patient' => null]);
    }

    $patient = null;
    // Connexion avec l’ID seul, acceptée uniquement en local. Voir backend/connexion-patient.php.
    if ($action === 'connexion') {
        if (!Bolingo\connexionLocaleAutorisee()) {
            repondre(403, ['erreur' => 'La connexion par ID seul est réservée à la version locale de test.']);
        }
        $id = $_POST['ID_Patient'] ?? '';
        $id = is_string($id) ? strtoupper(trim($id)) : '';
        if (!preg_match('/^PAT[0-9]{7}$/D', $id)) {
            repondre(422, ['erreur' => 'Saisissez PAT suivi des sept chiffres de votre ID patient.']);
        }
        $pdo = Bolingo\connexion();
        $resultat = Bolingo\verifierIdLocal($pdo, $id);
        if ($resultat['attente'] > 0) {
            header('Retry-After: ' . $resultat['attente']);
            repondre(429, ['erreur' => 'Trop de tentatives sur ce poste. Réessayez dans quelques minutes.']);
        }
        if (!$resultat['id']) {
            repondre(401, ['erreur' => 'Connexion impossible. Vérifiez votre ID patient.']);
        }
        $patient = etatPatient($pdo, $resultat['id']);
        ouvrirSessionPatient($patient['id']);
    } elseif ($action === 'lecture') {
        $numero = filter_var($_POST['numero'] ?? null, FILTER_VALIDATE_INT);
        if (!isset($_SESSION['patient']) || !$numero) {
            repondre(403, ['erreur' => 'Veuillez vous reconnecter.']);
        }
        // Limiter la mise à jour au patient connecté. COALESCE conserve la date de première lecture.
        $lu = Bolingo\connexion()->prepare("UPDATE notifications_patient SET Lu_Le = COALESCE(Lu_Le, UTC_TIMESTAMP())
            WHERE ID_Notification = ? AND ID_Patient = ? AND Type_Message IN ('inscription_confirmee', 'rdv_attente', 'rdv_confirme', 'rdv_annule', 'rdv_reporte', 'rdv_termine')");
        $lu->execute([$numero, $_SESSION['patient']]);
        repondre(200, ['ok' => true]);
    } elseif ($action === 'session') {
        if (isset($_SESSION['patient'])) {
            $patient = etatPatient(Bolingo\connexion(), $_SESSION['patient']);
        }
    } else {
        repondre(400, ['erreur' => 'Action inconnue.']);
    }
    // Le navigateur récupère le jeton courant, y compris après son renouvellement à la connexion.
    repondre(200, ['csrf' => $_SESSION['csrf_patient'], 'patient' => $patient]);
} catch (Throwable $e) {
    error_log('Bolingo session : ' . get_class($e) . ' (' . $e->getCode() . ')');
    repondre(503, ['erreur' => 'Le serveur est indisponible. Réessayez dans quelques instants.']);
}
