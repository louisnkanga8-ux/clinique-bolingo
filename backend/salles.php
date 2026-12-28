<?php
declare(strict_types=1);

/*
 * Annuaire, fiche et enregistrement des salles.
 * Les ouvertures et les fermetures passent par periodes.php et gestion-planning.php.
 */

namespace Bolingo\Gestion;

use PDO;
use DomainException;
use InvalidArgumentException;

require_once __DIR__ . '/periodes.php';

/** Le compteur d'horaires décrit les ouvertures configurées, sans promettre de créneau libre. */
function annuaireSalles(PDO $pdo, array $entree): array
{
    $recherche = champFiche($entree, 'recherche', 160, false);
    $filtre = $entree['horaires'] ?? '';
    if (!in_array($filtre, ['', 'avec', 'sans'], true)) {
        throw new InvalidArgumentException('Filtre invalide.');
    }
    $conditions = $params = [];
    foreach (preg_split('/\s+/u', $recherche, -1, PREG_SPLIT_NO_EMPTY) as $mot) {
        $conditions[] = "LOCATE(?, CONCAT_WS(' ', s.ID_Salle, s.Salle, s.Equipement)) > 0";
        $params[] = $mot;
    }
    // Inclure les salles sans créneaux afin que l'administration puisse les configurer.
    $source = " FROM salles s LEFT JOIN (
        SELECT ID_Salle, COUNT(*) AS nombre FROM disponibilites_salles
        WHERE Statut IN ('Actif','Ouverte') AND Valide_Au >= ?
        GROUP BY ID_Salle
    ) h ON h.ID_Salle = s.ID_Salle";
    $jour = new \DateTimeImmutable('today', new \DateTimeZone('Africa/Kinshasa'));
    array_unshift($params, $jour->format('Y-m-d'));
    if ($filtre !== '') $conditions[] = $filtre === 'avec' ? 'h.nombre IS NOT NULL' : 'h.nombre IS NULL';
    if ($conditions) $source .= ' WHERE ' . implode(' AND ', $conditions);
    $compte = $pdo->prepare("SELECT COUNT(*), COUNT(*) - COUNT(h.nombre) $source");
    $compte->execute($params);
    [$total, $sansHoraire] = $compte->fetch(PDO::FETCH_NUM);
    $pages = max(1, (int) ceil($total / 10));
    $numero = min($pages, max(1, (int) filter_var($entree['numero'] ?? 1, FILTER_VALIDATE_INT)));
    $decalage = 10 * ($numero - 1);
    $liste = $pdo->prepare("SELECT s.ID_Salle, s.Salle, s.Equipement, COALESCE(h.nombre, 0) AS horaires
        $source ORDER BY s.Salle, s.ID_Salle LIMIT 10 OFFSET $decalage");
    $liste->execute($params);
    $lignes = $liste->fetchAll(PDO::FETCH_ASSOC);
    return compact('total', 'sansHoraire', 'pages', 'numero', 'lignes', 'recherche', 'filtre');
}

/** Fiche d’une salle avec ses ouvertures et ses fermetures. $verrou protège la ligne avant une modification. */
function dossierSalle(PDO $pdo, string $id, bool $admin, bool $verrou = false): array
{
    $lire = $pdo->prepare('SELECT ID_Salle, Salle, Equipement FROM salles WHERE ID_Salle = ?'
        . ($verrou ? ' FOR UPDATE' : ''));
    $lire->execute([$id]);
    $fiche = $lire->fetch(PDO::FETCH_ASSOC);
    if (!$fiche) throw new DomainException('Salle introuvable.');
    return chargerPeriodes($pdo, $fiche, $admin);
}

// Appelée dans la transaction d'enregistrerFiche après vérification du profil et de la version.
function ecrireSalle(PDO $pdo, string $id, array $saisie, string $version, string $csrf): string
{
    $nom = champFiche($saisie, 'Salle', 100);
    $equipement = champFiche($saisie, 'Equipement', 100, false);
    $doublon = $pdo->prepare('SELECT ID_Salle FROM salles WHERE Salle = ? AND ID_Salle <> ? FOR UPDATE');
    $doublon->execute([$nom, $id]);
    if ($doublon->fetchColumn() !== false) {
        throw new InvalidArgumentException('Une salle porte déjà ce nom. Choisissez un nom distinct.');
    }
    // L’ID d’une nouvelle salle est calculé à partir du formulaire. Un double envoi ne crée pas deux salles.
    if ($id === '') {
        $id = 'S' . strtoupper(substr(hash_hmac('sha256', $version, $csrf), 0, 9));
        $sql = 'INSERT INTO salles (Salle, Equipement, ID_Salle) VALUES (?, ?, ?)';
    } else {
        $sql = 'UPDATE salles SET Salle = ?, Equipement = ? WHERE ID_Salle = ?';
    }
    $pdo->prepare($sql)->execute([$nom, $equipement === '' ? null : $equipement, $id]);
    return $id;
}
