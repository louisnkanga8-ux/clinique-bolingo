<?php
declare(strict_types=1);

/*
 * Accès à l’espace de gestion. public/gestion/index.php utilise ces fonctions à chaque requête.
 */

namespace Bolingo\Personnel;

use PDO;
use function Bolingo\{contexteSession, sessionExpiree};

require_once __DIR__ . '/duree-session.php';

// PROFILS fournit les libellés affichés. PAGES indique les rubriques accessibles à chaque rôle.
const PROFILS = [
    'administrateur' => 'Administrateur',
    'receptionniste' => 'Réceptionniste',
    'medecin' => 'Médecin',
];

// Le menu et le contrôleur vérifient les mêmes autorisations.
const PAGES = [
    'administrateur' => ['accueil', 'rendez-vous', 'patients', 'medecins', 'specialites', 'salles', 'rapports', 'parametres', 'compte'],
    'receptionniste' => ['accueil', 'rendez-vous', 'patients', 'medecins', 'specialites', 'salles', 'compte'],
    'medecin' => ['planning', 'compte'],
];

/** Ouvre la session du personnel. Le cookie reste limité au chemin /gestion/. */
function sessionPersonnel(bool $activite = true): void
{
    session_name('BolingoEquipe' . (int) $_SERVER['SERVER_PORT']);
    if (!session_start([
        'gc_maxlifetime' => \Bolingo\INACTIVITE_MAX,
        'use_strict_mode' => true,
        'use_only_cookies' => true,
        'cookie_path' => '/gestion/',
        'cookie_httponly' => true,
        'cookie_secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'cookie_samesite' => 'Strict',
    ])) {
        throw new \RuntimeException('Session indisponible.');
    }
    // Les actualisations automatiques vérifient la session sans prolonger sa durée.
    $maintenant = time();
    $contexte = contexteSession();
    if (sessionExpiree($_SESSION, $contexte, $maintenant)) {
        renouveler();
    }
    $_SESSION['contexte'] = $contexte;
    if ($activite || !isset($_SESSION['activite'])) {
        $_SESSION['activite'] = $maintenant;
    }
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

/** Efface les informations de la session précédente et génère un nouveau jeton de formulaire. */
function renouveler(): void
{
    $_SESSION = [];
    if (!session_regenerate_id(true)) {
        throw new \RuntimeException('Session indisponible.');
    }
    $_SESSION['contexte'] = contexteSession();
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
    $_SESSION['activite'] = time();
}

// Connexion et confirmation d'une opération sensible partagent la même limite de tentatives.
function verifierIdentifiants(PDO $pdo, string $email, string $mot): ?array
{
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254
        || strlen($mot) < 8 || strlen($mot) > 72 || str_contains($mot, "\0")) {
        return null;
    }
    $pdo->beginTransaction();
    try {
        // FOR UPDATE empêche deux connexions simultanées d’écraser le compteur des tentatives.
        $lire = $pdo->prepare('SELECT ID_Personnel, Mot_De_Passe, Actif, Echecs, Revision,
            Bloque_Jusqua > UTC_TIMESTAMP() AS bloque
            FROM personnel WHERE Email = ? FOR UPDATE');
        $lire->execute([$email]);
        $compte = $lire->fetch(PDO::FETCH_ASSOC);
        // Vérifier également un hachage factice si l’adresse est inconnue.
        $valide = password_verify($mot, $compte['Mot_De_Passe'] ??
            '$2y$12$bdT36yPuk38kn8eW4WPeC.TVoKEKzl8NayJXiuQCWWoA.8v/UEhLm');
        if (!$compte || !$compte['Actif'] || $compte['bloque']) {
            $pdo->rollBack();
            return null;
        }
        $id = $compte['ID_Personnel'];
        // Au cinquième échec, bloquer les essais pendant cinq minutes et remettre le compteur à zéro.
        $echecs = $valide ? 0 : (int) $compte['Echecs'] + 1;
        $maj = $pdo->prepare('UPDATE personnel SET Echecs = ?,
            Bloque_Jusqua = IF(? >= 5, UTC_TIMESTAMP() + INTERVAL 5 MINUTE, NULL)
            WHERE ID_Personnel = ?');
        $maj->execute([$echecs % 5, $echecs, $id]);
        $pdo->commit();
        return $valide ? $compte : null;
    } catch (\Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}

/** Vérifie les identifiants et ouvre la session. Un échec renvoie false sans en préciser la raison. */
function authentifier(PDO $pdo, string $email, string $mot): bool
{
    $compte = verifierIdentifiants($pdo, $email, $mot);
    if (!$compte) return false;
    ouvrirSessionAgent($compte);
    return true;
}

// Une modification de compte invalide les autres sessions, même après réactivation.
function ouvrirSessionAgent(array $compte): void
{
    renouveler();
    $_SESSION['connexion'] = time();
    $_SESSION['agent'] = $compte['ID_Personnel'];
    $_SESSION['revision'] = (int) $compte['Revision'];
    $_SESSION['empreinte'] = hash('sha256', $compte['Mot_De_Passe']);
}

/** Renvoie l’agent de la session, ou null si son compte a été désactivé ou modifié depuis. */
function agentConnecte(PDO $pdo): ?array
{
    // Relire le profil à chaque requête pour appliquer toute désactivation immédiatement.
    $lire = $pdo->prepare('SELECT ID_Personnel, Nom, Email, Profil, ID_Medecin, Revision, Doit_Changer, Mot_De_Passe
        FROM personnel WHERE ID_Personnel = ? AND Actif = 1');
    $lire->execute([$_SESSION['agent']]);
    $agent = $lire->fetch(PDO::FETCH_ASSOC);
    // Le compte doit être actif, avec un profil connu, la même révision et le même mot de passe
    // qu’à l’ouverture de la session.
    if (!$agent || !isset(PAGES[$agent['Profil']])
        || (int) $agent['Revision'] !== ($_SESSION['revision'] ?? null)
        || !hash_equals(hash('sha256', $agent['Mot_De_Passe']), $_SESSION['empreinte'] ?? '')) {
        renouveler();
        return null;
    }
    // Le mot de passe haché n’est pas transmis au reste de la page.
    unset($agent['Mot_De_Passe']);
    return $agent;
}
