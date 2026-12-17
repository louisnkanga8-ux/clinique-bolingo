<?php
// Outil CLI réservé aux bases locales fictives. Ne pas exposer via le serveur web.
declare(strict_types=1);

/*
 * Création des comptes de démonstration depuis le terminal. Ce script se lance séparément du site.
 */

if (PHP_SAPI !== 'cli' || !in_array(getenv('BOLINGO_DB_NAME'), ['bolingo_local','bolingo_validation'], true)
    || getenv('BOLINGO_DB_HOST') !== '127.0.0.1') {
    exit(1);
}
require_once dirname(__DIR__) . '/backend/connexion.php';
// Chaque ligne indique le code du compte, le nom affiché, le rôle et l’éventuel médecin associé.
$comptes = [
    ['admin', 'Administration', 'administrateur', null],
    ['accueil', 'Accueil Bolingo', 'receptionniste', null],
    ['medecin', 'Dr Jean Mputu', 'medecin', 'DEMO01'],
];
$pdo = Bolingo\connexion();
// Une erreur sur un compte annule les ajouts de cette exécution.
$pdo->beginTransaction();
try {
    $lire = $pdo->prepare('SELECT Mot_De_Passe, Profil FROM personnel WHERE Email = ?');
    $ajouter = $pdo->prepare('INSERT INTO personnel (Nom, Email, Profil, ID_Medecin, Mot_De_Passe)
        VALUES (?, ?, ?, ?, ?)');
    foreach ($comptes as [$code, $nom, $profil, $medecin]) {
        $email = "$code@bolingo.test";
        $mot = getenv('BOLINGO_TEST_' . strtoupper($code));
        if (!$mot || strlen($mot) < 16 || strlen($mot) > 72) {
            throw new RuntimeException("Mot de passe local manquant pour $email.");
        }
        $lire->execute([$email]);
        $existant = $lire->fetch(PDO::FETCH_ASSOC);
        // Un compte déjà configuré avec le même profil et le même mot de passe est conservé.
        if ($existant) {
            if ($existant['Profil'] !== $profil || !password_verify($mot, $existant['Mot_De_Passe'])) {
                throw new RuntimeException("Compte déjà configuré différemment pour $email.");
            }
            continue;
        }
        // Seul le hachage du mot de passe est enregistré en base.
        $ajouter->execute([$nom, $email, $profil, $medecin, password_hash($mot, PASSWORD_DEFAULT)]);
    }
    $pdo->commit();
    echo "Comptes fictifs disponibles.\n";
} catch (Throwable $e) {
    $pdo->rollBack();
    throw $e;
}
