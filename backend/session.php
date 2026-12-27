<?php
declare(strict_types=1);

/*
 * Session du site public. Ce fichier s’exécute dès son inclusion par les API patient.
 * La session du personnel est définie séparément dans backend/personnel.php.
 */

require_once __DIR__ . '/duree-session.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
ini_set('display_errors', '0');

/** Envoie le code HTTP et les données JSON, puis termine la requête avec exit. */
function repondre(int $statut, array $donnees): void
{
    http_response_code($statut);
    echo json_encode($donnees, JSON_UNESCAPED_UNICODE);
    exit;
}

// $methode est ensuite disponible dans le fichier qui a inclus session.php.
$methode = $_SERVER['REQUEST_METHOD'];
if (!in_array($methode, ['GET', 'POST'], true)) {
    header('Allow: GET, POST');
    repondre(405, ['erreur' => 'Méthode indisponible.']);
}

// Le nom du cookie inclut le port pour séparer les serveurs locaux ouverts dans le même navigateur.
session_name('Bolingo' . (int) $_SERVER['SERVER_PORT']);
if (!session_start([
    'gc_maxlifetime' => Bolingo\INACTIVITE_MAX,
    'use_strict_mode' => true,
    'use_only_cookies' => true,
    'cookie_httponly' => true,
    'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'cookie_samesite' => 'Lax',
])) {
    repondre(503, ['erreur' => 'Session indisponible. Réessayez dans quelques instants.']);
}

// Les vérifications automatiques au retour sur un onglet ne prolongent pas la connexion.
$maintenant = time();
$contexte = Bolingo\contexteSession();
if (Bolingo\sessionExpiree($_SESSION, $contexte, $maintenant)) {
    $_SESSION = [];
    if (!session_regenerate_id(true)) {
        repondre(503, ['erreur' => 'Session indisponible. Réessayez dans quelques instants.']);
    }
}
$_SESSION['contexte'] = $contexte;
if (!isset($_SESSION['activite']) || ($_SERVER['HTTP_X_BOLINGO_REFRESH'] ?? '') !== '1') {
    $_SESSION['activite'] = $maintenant;
}

/**
 * Changer l’identifiant de session après l’inscription ou la connexion et mémoriser l’ID du patient.
 * Le jeton CSRF protège les actions suivantes contre les requêtes forgées depuis un autre site.
 */
function ouvrirSessionPatient(string $id): void
{
    if (!session_regenerate_id(true)) {
        throw new RuntimeException('Session indisponible.');
    }
    // Ne jamais réafficher le reçu d’un autre compte après un changement de patient.
    foreach ($_SESSION['inscriptions'] ?? [] as $cle => $parcours) {
        if (isset($parcours['id']) && $parcours['id'] !== $id) {
            unset($_SESSION['inscriptions'][$cle]);
        }
    }
    $_SESSION['connexion'] = $_SESSION['activite'] = time();
    $_SESSION['patient'] = $id;
    $_SESSION['csrf_patient'] = bin2hex(random_bytes(32));
}
