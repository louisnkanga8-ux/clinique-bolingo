<?php
declare(strict_types=1);

/*
 * Accès à l’espace de gestion. public/gestion/index.php utilise ces fonctions à chaque requête.
 */

namespace Bolingo\Personnel;

use PDO;

// PROFILS fournit les libellés affichés. PAGES indique les rubriques accessibles à chaque rôle.
const PROFILS = [
    'administrateur' => 'Administrateur',
    'receptionniste' => 'Réceptionniste',
    'medecin' => 'Médecin',
];

// Le menu et le contrôleur vérifient les mêmes autorisations.
const PAGES = [
    'administrateur' => ['accueil', 'rendez-vous', 'patients', 'medecins', 'specialites', 'salles', 'rapports', 'parametres'],
    'receptionniste' => ['accueil', 'rendez-vous', 'patients', 'medecins', 'specialites', 'salles'],
    'medecin' => ['planning'],
];

/** Ouvre la session du personnel. Le cookie reste limité au chemin /gestion/. */
function sessionPersonnel(bool $activite = true): void
{
    session_name('BolingoEquipe' . (int) $_SERVER['SERVER_PORT']);
    if (!session_start([
        'use_strict_mode' => true,
        'use_only_cookies' => true,
        'cookie_path' => '/gestion/',
        'cookie_httponly' => true,
        'cookie_secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'cookie_samesite' => 'Strict',
    ])) {
        throw new \RuntimeException('Session indisponible.');
    }
    // Après 30 minutes d’inactivité, renouveler la session. Un rafraîchissement automatique
    // passe false dans $activite pour ne pas repousser l’expiration.
    if (isset($_SESSION['activite']) && time() - $_SESSION['activite'] >= 1800) {
        renouveler();
    }
    if ($activite) {
        $_SESSION['activite'] = time();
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
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
    $_SESSION['activite'] = time();
}

/** Vérifie les identifiants et ouvre la session uniquement si le compte est actif et accessible. */
function authentifier(PDO $pdo, string $email, string $mot): bool
{
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254
        || strlen($mot) < 8 || strlen($mot) > 72 || str_contains($mot, "\0")) {
        return false;
    }
    $pdo->beginTransaction();
    try {
        // FOR UPDATE empêche deux connexions simultanées d’écraser le compteur des tentatives.
        $lire = $pdo->prepare('SELECT ID_Personnel, Mot_De_Passe, Actif, Echecs,
            Bloque_Jusqua > UTC_TIMESTAMP() AS bloque
            FROM personnel WHERE Email = ? FOR UPDATE');
        $lire->execute([$email]);
        $compte = $lire->fetch(PDO::FETCH_ASSOC);
        // Vérifier également un hachage factice si l’adresse est inconnue.
        $valide = password_verify($mot, $compte['Mot_De_Passe'] ??
            '$2y$12$bdT36yPuk38kn8eW4WPeC.TVoKEKzl8NayJXiuQCWWoA.8v/UEhLm');
        if (!$compte || !$compte['Actif'] || $compte['bloque']) {
            $pdo->rollBack();
            return false;
        }
        $id = $compte['ID_Personnel'];
        // Au cinquième échec, bloquer les essais pendant cinq minutes et remettre le compteur à zéro.
        $echecs = $valide ? 0 : (int) $compte['Echecs'] + 1;
        $maj = $pdo->prepare('UPDATE personnel SET Echecs = ?,
            Bloque_Jusqua = IF(? >= 5, UTC_TIMESTAMP() + INTERVAL 5 MINUTE, NULL)
            WHERE ID_Personnel = ?');
        $maj->execute([$echecs % 5, $echecs, $id]);
        $pdo->commit();
        if (!$valide) {
            return false;
        }
        renouveler();
        $_SESSION['agent'] = $id;
        // agentConnecte() comparera cette empreinte à chaque requête pour détecter un changement de mot de passe.
        $_SESSION['empreinte'] = hash('sha256', $compte['Mot_De_Passe']);
        return true;
    } catch (\Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}

function agentConnecte(PDO $pdo): ?array
{
    // Relire le profil à chaque requête pour appliquer toute désactivation immédiatement.
    $lire = $pdo->prepare('SELECT ID_Personnel, Nom, Profil, ID_Medecin, Mot_De_Passe
        FROM personnel WHERE ID_Personnel = ? AND Actif = 1');
    $lire->execute([$_SESSION['agent']]);
    $agent = $lire->fetch(PDO::FETCH_ASSOC);
    if (!$agent || !isset(PAGES[$agent['Profil']])
        || !hash_equals(hash('sha256', $agent['Mot_De_Passe']), $_SESSION['empreinte'] ?? '')) {
        renouveler();
        return null;
    }
    unset($agent['Mot_De_Passe']);
    return $agent;
}
