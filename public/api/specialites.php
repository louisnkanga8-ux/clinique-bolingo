<?php
declare(strict_types=1);

// Version légère du catalogue pour l’accueil et les services, sans calculer les horaires.
require_once dirname(__DIR__, 2) . '/backend/connexion.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    http_response_code(405);
    echo '{"erreur":"Méthode non autorisée."}';
    exit;
}

try {
    $pdo = Bolingo\connexion();
    // La jointure ne publie que les spécialités ayant au moins un praticien.
    $services = $pdo->query("SELECT s.Nom AS nom, COUNT(*) AS nombre
        FROM specialites s JOIN medecins m ON TRIM(m.Specialite) = s.Nom
        GROUP BY s.ID_Specialite, s.Nom ORDER BY s.Nom")->fetchAll(PDO::FETCH_ASSOC);
    // Ces quatre identifiants correspondent aux portraits de démonstration sur l'accueil.
    $portraits = $pdo->query("SELECT m.ID_Medecin, s.Nom FROM medecins m
        JOIN specialites s ON TRIM(m.Specialite) = s.Nom
        WHERE m.ID_Medecin IN ('DEMO01','DEMO02','DEMO03','DEMO04')")->fetchAll(PDO::FETCH_KEY_PAIR);
    echo json_encode(compact('services','portraits'), JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(503);
    error_log('Catalogue indisponible ' . $e->getCode());
    echo '{"erreur":"Catalogue temporairement indisponible."}';
}
