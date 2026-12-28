<?php
declare(strict_types=1);

/*
 * API de réservation. Les calculs se trouvent dans backend/planning.php et les écritures
 * dans backend/reservation.php. backend/session.php fournit $methode et repondre().
 */

require_once dirname(__DIR__, 2) . '/backend/connexion.php';
require_once dirname(__DIR__, 2) . '/backend/session.php';
require_once dirname(__DIR__, 2) . '/backend/reservation.php';

// L’identité utilisée pour toutes les opérations provient de la session ouverte sur le serveur.
$patient = $_SESSION['patient'] ?? null;
if (!$patient) {
    repondre(401, ['erreur' => 'Votre session a expiré. Reconnectez-vous.']);
}
if ($methode === 'POST' && (!isset($_SESSION['csrf_patient'])
    || !hash_equals($_SESSION['csrf_patient'], $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''))) {
    repondre(403, ['erreur' => 'La session a changé. Actualisez cette page.']);
}
// Libérer le verrou de session avant les requêtes SQL pour laisser les autres onglets accéder à la session.
session_write_close();

try {
    $pdo = Bolingo\connexion();
    // GET sans référence fournit le calendrier du patient. Avec une référence, il renvoie le reçu correspondant.
    if ($methode === 'GET') {
        if (($_GET['vue'] ?? '') === 'mes-rendez-vous') {
            repondre(200, Bolingo\rendezVousPatient($pdo, $patient));
        }
        if (!isset($_GET['reference'])) {
            repondre(200, Bolingo\planning($pdo, null, $patient));
        }
        $ref = $_GET['reference'];
        $rdv = is_string($ref) ? Bolingo\recu($pdo, $patient, $ref) : null;
        if (!$rdv) {
            repondre(404, ['erreur' => 'Ce rendez-vous est introuvable.']);
        }
    } elseif (isset($_POST['verifier']) && is_string($_POST['verifier'])) {
        // Reprendre le contrôle d’une demande déjà enregistrée, par exemple après une interruption.
        $rdv = Bolingo\verifierDemande($pdo, $patient, $_POST['verifier']);
    } else {
        foreach (['medecin', 'jour', 'heure', 'envoi'] as $champ) {
            if (!is_string($_POST[$champ] ?? null)) {
                repondre(422, ['erreur' => 'Votre sélection est incomplète.']);
            }
        }
        // Pour une nouvelle demande, enregistrer d’abord la réservation puis vérifier son statut.
        ignore_user_abort(true);
        $rdv = Bolingo\reserver($pdo, $patient, $_POST['medecin'], $_POST['jour'], $_POST['heure'], $_POST['envoi'],
            isset($_POST['minutes']) ? (int) filter_var($_POST['minutes'], FILTER_VALIDATE_INT) : null);
        // Le serveur poursuit le contrôle même si le navigateur se ferme après l'envoi.
        if ($rdv['statut'] === 'En attente') {
            try {
                $rdv = Bolingo\verifierDemande($pdo, $patient, $rdv['reference']);
            } catch (Throwable $e) {
                error_log('Bolingo contrôle différé : ' . $e->getCode());
                // Le code HTTP 202 indique que la demande existe et que le contrôle pourra être relancé.
                repondre(202, ['rdv' => $rdv]);
            }
        }
    }
    repondre(200, ['rdv' => $rdv]);
} catch (InvalidArgumentException $e) {
    // 422 : saisie à corriger. Plus bas, 409 : créneau indisponible, et 503 : panne du serveur.
    repondre(422, ['erreur' => $e->getMessage()]);
} catch (DomainException $e) {
    repondre(409, ['erreur' => $e->getMessage()]);
} catch (Throwable $e) {
    error_log('Bolingo réservation : ' . get_class($e) . ' (' . $e->getCode() . ')');
    repondre(503, ['erreur' => 'Impossible de vérifier la réservation. Veuillez réessayer.']);
}
