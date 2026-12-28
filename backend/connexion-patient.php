<?php
declare(strict_types=1);

/*
 * Connexion du patient avec son ID seul, réservée aux tests en local.
 * Appelée par public/api/patient.php. Cinq échecs en cinq minutes mettent le poste en pause.
 */

namespace Bolingo;

use PDO;

/** La démonstration accepte l’ID seul uniquement sur le serveur PHP local et les bases fictives. */
function connexionLocaleAutorisee(): bool
{
    return PHP_SAPI === 'cli-server' && ($_SERVER['REMOTE_ADDR'] ?? '') === '127.0.0.1'
        && in_array(getenv('BOLINGO_DB_HOST') ?: '127.0.0.1', ['127.0.0.1', 'localhost'], true)
        && in_array(getenv('BOLINGO_DB_NAME'), ['bolingo_local', 'bolingo_validation'], true);
}

/**
 * Compter les ID au bon format mais inconnus. Ne conserver ni l’ID saisi ni l’adresse du visiteur.
 * Echeance indique la fin de la période de comptage puis, au cinquième échec, la fin de la pause.
 * Le résultat contient le délai en secondes pour le navigateur et l’ID reconnu, le cas échéant.
 */
function verifierIdLocal(PDO $pdo, string $id): array
{
    $pdo->beginTransaction();
    try {
        // Les onglets et les navigateurs du poste partagent cette ligne, même après déconnexion.
        $limite = $pdo->query('SELECT Echecs,
            COALESCE(TIMESTAMPDIFF(SECOND, UTC_TIMESTAMP(), Echeance), 0) AS reste
            FROM limite_connexion_patient WHERE Poste = 1 FOR UPDATE')->fetch(PDO::FETCH_ASSOC);
        if (!$limite) throw new \RuntimeException('Compteur de connexion absent.');
        $reste = (int) $limite['reste'];
        $echecs = $reste > 0 ? (int) $limite['Echecs'] : 0;
        if ($echecs >= 5) {
            $pdo->commit();
            return ['id' => null, 'attente' => $reste];
        }

        $lire = $pdo->prepare('SELECT ID_Patient FROM inscriptions_web WHERE ID_Patient = ?');
        $lire->execute([$id]);
        $patient = $lire->fetchColumn();
        if ($patient !== false) {
            $pdo->exec('UPDATE limite_connexion_patient SET Echecs = 0, Echeance = NULL WHERE Poste = 1');
            $pdo->commit();
            return ['id' => $patient, 'attente' => 0];
        }

        // ID inconnu. Le premier échec ouvre la période de cinq minutes, le cinquième lance la pause.
        $echecs++;
        $maj = $pdo->prepare('UPDATE limite_connexion_patient SET Echecs = ?,
            Echeance = IF(? IN (1, 5), UTC_TIMESTAMP() + INTERVAL 5 MINUTE, Echeance)
            WHERE Poste = 1');
        $maj->execute([$echecs, $echecs]);
        $pdo->commit();
        return ['id' => null, 'attente' => $echecs === 5 ? 300 : 0];
    } catch (\Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $e;
    }
}
