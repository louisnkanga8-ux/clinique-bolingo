<?php
declare(strict_types=1);

/*
 * Dossiers patients de la gestion. Le contrôleur public/gestion/index.php vérifie le profil
 * avant d’appeler ces fonctions. Les écrans correspondants se trouvent dans gestion/vues/.
 */

namespace Bolingo\Gestion;

use DomainException;
use InvalidArgumentException;
use PDO;
use Throwable;
use const Bolingo\PROVINCES;
use function Bolingo\{inscrirePatient, validerPatient};

require_once __DIR__ . '/inscription.php';
require_once __DIR__ . '/liste-rendez-vous.php';

/** Contrôle les paramètres de l’adresse avant de construire la recherche et la pagination. */
function filtresPatients(array $entree): array
{
    $filtres = [];
    foreach (['recherche', 'Sexe', 'Province'] as $nom) {
        $valeur = $entree[$nom] ?? '';
        if (!is_string($valeur) || !preg_match('/^[^\p{Cc}]{0,160}$/uD', $valeur)) {
            throw new InvalidArgumentException('Recherche invalide.');
        }
        $filtres[$nom] = trim($valeur);
    }
    if (!in_array($filtres['Sexe'], ['', 'F', 'M'], true)
        || ($filtres['Province'] !== '' && !in_array($filtres['Province'], PROVINCES, true))) {
        throw new InvalidArgumentException('Filtre inconnu.');
    }
    $filtres['numero'] = max(1, (int) filter_var($entree['numero'] ?? 1, FILTER_VALIDATE_INT));
    return $filtres;
}

/** Applique les mêmes filtres aux compteurs et à la liste affichée. */
function listePatients(PDO $pdo, array $filtres): array
{
    $conditions = $valeurs = [];
    // Chaque mot doit apparaître dans l’ID ou le nom complet, dans n’importe quel ordre.
    // Les caractères spéciaux de LIKE sont échappés pour rechercher le texte saisi littéralement.
    foreach (preg_split('/\s+/u', $filtres['recherche'], -1, PREG_SPLIT_NO_EMPTY) as $mot) {
        $conditions[] = "CONCAT_WS(' ', ID_Patient, Nom, Postnom, Prenom) COLLATE utf8mb4_general_ci LIKE ? ESCAPE '!'";
        $valeurs[] = '%' . strtr($mot, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
    }
    if ($filtres['Sexe'] !== '') {
        $conditions[] = 'Sexe = ?';
        $valeurs[] = $filtres['Sexe'];
    }
    // L'export d'origine emploie aussi la graphie sans trait d'union.
    $province = "NULLIF(REPLACE(Province, 'Kasaï Oriental', 'Kasaï-Oriental'), '')";
    if ($filtres['Province'] !== '') {
        $conditions[] = "$province = ?";
        $valeurs[] = $filtres['Province'];
    }
    // Les conditions SQL contiennent des ? que execute() associe aux valeurs dans le même ordre.
    $where = $conditions ? ' WHERE ' . implode(' AND ', $conditions) : '';
    $compter = $pdo->prepare("SELECT COUNT(*) AS total, SUM(Sexe = 'F') AS femmes,
        SUM(Sexe = 'M') AS hommes, COUNT(DISTINCT $province) AS provinces FROM patients $where");
    $compter->execute($valeurs);
    $stats = array_map('intval', $compter->fetch(PDO::FETCH_ASSOC));
    // Le décalage indique combien de dossiers ignorer. La deuxième page commence après dix dossiers.
    $pages = max(1, (int) ceil($stats['total'] / 10));
    $numero = min($pages, $filtres['numero']);
    $debut = ($numero - 1) * 10;
    $lecture = $pdo->prepare("SELECT ID_Patient, Nom, Prenom, Postnom, Sexe, Telephone, Ville, Commune
        FROM patients $where ORDER BY Nom, Postnom, Prenom, ID_Patient LIMIT 10 OFFSET $debut");
    $lecture->execute($valeurs);
    $lignes = $lecture->fetchAll(PDO::FETCH_ASSOC);
    return compact('stats', 'numero', 'pages', 'lignes');
}

/**
 * La consultation lit la fiche simplement. Lors d’une mise à jour, le verrou protège la ligne
 * jusqu’à la fin de la transaction.
 */
function lirePatient(PDO $pdo, string $id, bool $verrou = false): array
{
    $lecture = $pdo->prepare('SELECT ID_Patient, Nom, Prenom, Postnom, Sexe, Province, Ville, Commune, Telephone
        FROM patients WHERE ID_Patient = ?' . ($verrou ? ' FOR UPDATE' : ''));
    $lecture->execute([$id]);
    // FETCH_ASSOC permet de lire chaque colonne par son nom, par exemple $fiche['Province'].
    $fiche = $lecture->fetch(PDO::FETCH_ASSOC);
    if (!$fiche) throw new DomainException('Patient introuvable.');
    if ($fiche['Province'] === 'Kasaï Oriental') $fiche['Province'] = 'Kasaï-Oriental';
    return $fiche;
}

/** Nom affiché : prénom, nom puis postnom, sans les champs vides. */
function nomPatient(array $fiche): string
{
    return implode(' ', array_filter([$fiche['Prenom'], $fiche['Nom'], $fiche['Postnom']], static fn($v) => $v !== null && $v !== ''));
}

/** L’empreinte du dossier accompagne le formulaire pour détecter une modification entre deux lectures. */
function versionPatient(array $fiche): string
{
    return hash('sha256', json_encode($fiche, JSON_THROW_ON_ERROR));
}

/** Une fiche absente déclenche l’inscription. Une fiche existante autorise la correction des coordonnées. */
function enregistrerPatient(PDO $pdo, ?array $fiche, array $champs, string $csrf): string
{
    $version = $champs['version'] ?? null;
    if (!is_string($version) || !preg_match('/^[a-f0-9]{64}$/D', $version)) {
        throw new InvalidArgumentException('Rouvrez le formulaire pour réessayer.');
    }
    if ($fiche === null) {
        // Un double envoi conserve l’ID. Une autre identité saisie après Retour a sa propre clé.
        $saisie = validerPatient($champs);
        $cle = hash_hmac('sha256', 'accueil-' . $version . json_encode($saisie, JSON_THROW_ON_ERROR), $csrf);
        return inscrirePatient($pdo, $saisie, $cle);
    }

    $coordonnees = validerPatient($champs, true);
    $id = $fiche['ID_Patient'];
    $pdo->beginTransaction();
    try {
        // Comparer la fiche relue sous verrou avec celle que l’agent avait ouverte avant la saisie.
        $actuel = lirePatient($pdo, $id, true);
        if (!hash_equals(versionPatient($actuel), $version)) {
            throw new DomainException('Cette fiche a changé. Rouvrez-la avant de modifier les coordonnées.');
        }
        $pdo->prepare('UPDATE patients SET Province = :Province, Ville = :Ville,
            Commune = :Commune, Telephone = :Telephone WHERE ID_Patient = :id')
            ->execute($coordonnees + ['id' => $id]);
        $pdo->commit();
        return $id;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}
