<?php
declare(strict_types=1);

namespace Bolingo;

use PDO;
use RuntimeException;

function connexion(): PDO
{
    $user = getenv('BOLINGO_DB_USER');
    $password = getenv('BOLINGO_DB_PASSWORD');
    if ($user === false || $user === '' || $password === false) {
        throw new RuntimeException('Configurez les accès MariaDB de Bolingo sur le serveur.');
    }

    $host = getenv('BOLINGO_DB_HOST') ?: '127.0.0.1';
    $port = getenv('BOLINGO_DB_PORT') ?: '3306';
    $database = getenv('BOLINGO_DB_NAME') ?: 'gestion_de_rendezvous_medicaux';
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4", $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $pdo->exec("SET time_zone = '+00:00'");
    return $pdo;
}
