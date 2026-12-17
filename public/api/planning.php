<?php
declare(strict_types=1);

/*
 * API du catalogue public. Elle présente les heures libres sans ouvrir de session patient.
 * Le calendrier personnalisé passe par public/api/rendez-vous.php.
 */

require_once dirname(__DIR__, 2) . '/backend/connexion.php';
require_once dirname(__DIR__, 2) . '/backend/planning.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    http_response_code(405);
    echo '{"erreur":"Méthode non autorisée."}';
    exit;
}

try {
    // backend/planning.php calcule les disponibilités et retire les identifiants des salles avant l’envoi.
    echo json_encode(Bolingo\planning(Bolingo\connexion()), JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(503);
    error_log('Planning indisponible : ' . $e->getCode());
    echo '{"erreur":"Planning temporairement indisponible."}';
}
