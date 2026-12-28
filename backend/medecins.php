<?php
declare(strict_types=1);

/*
 * Annuaire et fiche des médecins dans la gestion.
 * Les horaires et les absences viennent de periodes.php. Les écritures sont dans gestion-planning.php.
 */

namespace Bolingo\Gestion;

use PDO;
use DomainException;
use InvalidArgumentException;

require_once __DIR__ . '/periodes.php';

/** L'annuaire et les compteurs utilisent la même recherche, sans charger tous les rendez-vous. */
function annuaireMedecins(PDO $pdo, array $entree): array
{
    $filtres = $conditions = $params = [];
    foreach (['recherche', 'specialite'] as $champ) {
        $valeur = $entree[$champ] ?? '';
        if (!is_string($valeur) || !preg_match('/^[^\p{Cc}]{0,160}$/uD', $valeur)) {
            throw new InvalidArgumentException('Recherche invalide.');
        }
        $filtres[$champ] = trim($valeur);
    }
    // Chaque mot saisi doit se retrouver dans l’ID, le nom ou la spécialité du médecin.
    foreach (preg_split('/\s+/u', $filtres['recherche'], -1, PREG_SPLIT_NO_EMPTY) as $mot) {
        $conditions[] = "CONCAT_WS(' ', ID_Medecin, Nom, Postnom, Prenom, Specialite)
            COLLATE utf8mb4_general_ci LIKE ? ESCAPE '!'";
        $params[] = '%' . strtr($mot, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
    }
    if ($filtres['specialite'] !== '') {
        $conditions[] = 'TRIM(Specialite) = ?';
        $params[] = $filtres['specialite'];
    }
    $where = $conditions ? ' WHERE ' . implode(' AND ', $conditions) : '';
    $compte = $pdo->prepare("SELECT COUNT(*), COUNT(DISTINCT NULLIF(Specialite,'')) FROM medecins $where");
    $compte->execute($params);
    [$total, $nombreSpecialites] = $compte->fetch(PDO::FETCH_NUM);
    // Dix fiches par page. Un numéro trop grand ramène à la dernière page.
    $pages = max(1, (int) ceil($total / 10));
    $numero = min($pages, max(1, (int) filter_var($entree['numero'] ?? 1, FILTER_VALIDATE_INT)));
    $decalage = 10 * ($numero - 1);
    $liste = $pdo->prepare("SELECT ID_Medecin, Nom, Postnom, Prenom, Specialite FROM medecins
        $where ORDER BY Nom, Postnom, Prenom, ID_Medecin LIMIT 10 OFFSET $decalage");
    $liste->execute($params);
    $lignes = $liste->fetchAll(PDO::FETCH_ASSOC);
    return compact('total', 'nombreSpecialites', 'pages', 'numero', 'lignes', 'filtres');
}

/** Nom affiché, précédé de « Dr » et sans les champs vides. */
function nomMedecin(array $fiche): string
{
    return 'Dr ' . implode(' ', array_filter([$fiche['Prenom'], $fiche['Nom'], $fiche['Postnom']]));
}

/** Les périodes désactivées restent en base. Le planning et la fiche lisent les mêmes statuts actifs. */
function dossierMedecin(PDO $pdo, string $id, bool $admin, bool $verrou = false): array
{
    $lire = $pdo->prepare('SELECT ID_Medecin, Nom, Postnom, Prenom, Specialite FROM medecins
        WHERE ID_Medecin = ?' . ($verrou ? ' FOR UPDATE' : ''));
    $lire->execute([$id]);
    $fiche = $lire->fetch(PDO::FETCH_ASSOC);
    if (!$fiche) throw new DomainException('Médecin introuvable.');
    return chargerPeriodes($pdo, $fiche, $admin);
}
