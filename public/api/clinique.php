<?php
declare(strict_types=1);

// Réponse publique explicitement limitée aux coordonnées et aux horaires de l’accueil.
require_once dirname(__DIR__, 2) . '/backend/connexion.php';
require_once dirname(__DIR__, 2) . '/backend/clinique.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    http_response_code(405);
    echo '{"erreur":"Méthode non autorisée."}';
    exit;
}
try {
    $fiche = Bolingo\Personnel\lireClinique(Bolingo\connexion());
    $public = array_intersect_key($fiche, array_flip(['Nom','Email','Telephone','Adresse','Ouverture','Fermeture']));
    echo json_encode($public, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(503);
    echo '{"erreur":"Coordonnées indisponibles."}';
}
