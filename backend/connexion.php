<?php
declare(strict_types=1);

/*
 * Connexion à MariaDB. Les API et l’espace de gestion utilisent tous connexion().
 */

namespace Bolingo;

use PDO;
use RuntimeException;

/** Ouvre la connexion PDO que les autres fonctions reçoivent dans le paramètre $pdo. */
function connexion(): PDO
{
    // getenv() lit la configuration du serveur. Les identifiants restent hors du fichier PHP.
    $user = getenv('BOLINGO_DB_USER');
    $password = getenv('BOLINGO_DB_PASSWORD');
    if ($user === false || $user === '' || $password === false) {
        throw new RuntimeException('Configurez les accès MariaDB de Bolingo sur le serveur.');
    }

    // Pour savoir quelle base est utilisée, vérifier BOLINGO_DB_NAME au lancement du serveur.
    // La valeur après ?: sert de valeur par défaut.
    $host = getenv('BOLINGO_DB_HOST') ?: '127.0.0.1';
    $port = getenv('BOLINGO_DB_PORT') ?: '3306';
    $database = getenv('BOLINGO_DB_NAME') ?: 'gestion_de_rendezvous_medicaux';
    // PDO signale les erreurs SQL par des exceptions et confie les requêtes préparées à MariaDB.
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4", $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    // La session SQL utilise le temps universel. Le planning applique l’heure de Kinshasa.
    $pdo->exec("SET time_zone = '+00:00'");
    return $pdo;
}