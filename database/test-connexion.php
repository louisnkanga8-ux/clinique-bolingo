<?php
declare(strict_types=1);

// Essais locaux. Les deux tables temporaires disparaissent à la fermeture de cette connexion PDO.
if (PHP_SAPI !== 'cli' || getenv('BOLINGO_DB_NAME') !== 'bolingo_validation'
    || !in_array(getenv('BOLINGO_DB_HOST') ?: '127.0.0.1', ['127.0.0.1', 'localhost'], true)) {
    exit(1);
}

require_once __DIR__ . '/../backend/connexion.php';
require_once __DIR__ . '/../backend/connexion-patient.php';
require_once __DIR__ . '/../backend/duree-session.php';

function verifier(bool $condition, string $etape): void
{
    if (!$condition) throw new RuntimeException('Échec du test ' . $etape);
    echo $etape . " OK\n";
}

// Simuler le temps sans attendre huit heures ni modifier l’horloge du poste.
$maintenant = time();
foreach (['agent', 'patient'] as $role) {
    $session = [
        $role => 'exemple', 'contexte' => 'test',
        'activite' => $maintenant - 1799, 'connexion' => $maintenant - 28799,
    ];
    verifier(!Bolingo\sessionExpiree($session, 'test', $maintenant), "$role avant expiration");
    verifier(Bolingo\sessionExpiree($session, 'autre', $maintenant), "$role changement de base");
    $session['connexion'] = $maintenant;
    verifier(Bolingo\sessionExpiree($session, 'test', $maintenant + 1), "$role inactivité");
    $session['activite'] = $maintenant;
    $session['connexion'] = $maintenant - 28800;
    verifier(Bolingo\sessionExpiree($session, 'test', $maintenant), "$role durée maximale");
}

$pdo = Bolingo\connexion();
if ($pdo->query('SELECT DATABASE()')->fetchColumn() !== 'bolingo_validation') exit(1);
$schema = $pdo->query('SHOW CREATE TABLE limite_connexion_patient')->fetch()[1];
$pdo->exec(str_replace('CREATE TABLE ', 'CREATE TEMPORARY TABLE ', $schema));
$pdo->exec('CREATE TEMPORARY TABLE inscriptions_web (ID_Patient CHAR(10) PRIMARY KEY)');
foreach (['limite_connexion_patient', 'inscriptions_web'] as $table) {
    if (!str_contains($pdo->query("SHOW CREATE TABLE $table")->fetch()[1], 'TEMPORARY TABLE')) {
        throw new RuntimeException('Table temporaire absente.');
    }
}
$pdo->exec('INSERT INTO limite_connexion_patient (Poste) VALUES (1)');
$pdo->exec("INSERT INTO inscriptions_web VALUES ('TEST')");

// SET timestamp affecte uniquement la connexion de test. Les requêtes utilisent UTC_TIMESTAMP().
$pdo->exec('SET timestamp = 1900000000');
for ($i = 1; $i <= 4; $i++) {
    verifier(Bolingo\verifierIdLocal($pdo, 'INCONNU') === ['id' => null, 'attente' => 0], "Échec fictif $i");
}
$pdo->exec('SET timestamp = 1900000090');
verifier(Bolingo\verifierIdLocal($pdo, 'INCONNU')['attente'] === 300, 'Début de la pause');
$pdo->exec('SET timestamp = 1900000389');
verifier(Bolingo\verifierIdLocal($pdo, 'TEST') === ['id' => null, 'attente' => 1], 'Dernière seconde');
$pdo->exec('SET timestamp = 1900000390');
verifier(Bolingo\verifierIdLocal($pdo, 'TEST') === ['id' => 'TEST', 'attente' => 0], 'Fin de la pause');
Bolingo\verifierIdLocal($pdo, 'INCONNU');
$pdo->exec('SET timestamp = 1900000692');
Bolingo\verifierIdLocal($pdo, 'INCONNU');
verifier((int) $pdo->query('SELECT Echecs FROM limite_connexion_patient')->fetchColumn() === 1, 'Nouvelle période');
