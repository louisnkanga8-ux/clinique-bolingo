<?php
declare(strict_types=1);

/*
 * API d’inscription. Le formulaire utilise GET pour préparer ou retrouver un parcours,
 * puis POST pour créer le dossier avec backend/inscription.php.
 */

require_once dirname(__DIR__, 2) . '/backend/connexion.php';
require_once dirname(__DIR__, 2) . '/backend/inscription.php';

require_once dirname(__DIR__, 2) . '/backend/session.php';

// Chaque onglet peut avoir son propre parcours. Seuls les jetons et le reçu sont gardés.
$parcours = $_SERVER['HTTP_X_PARCOURS'] ?? '';
if ($methode === 'GET' && $parcours === '') {
    $parcours = bin2hex(random_bytes(16));
    // Le jeton CSRF protège la confirmation. La clé d’envoi permet de retrouver la même inscription en base.
    $_SESSION['inscriptions'][$parcours] = [
        'csrf' => bin2hex(random_bytes(32)),
        'cle' => bin2hex(random_bytes(32)),
    ];
    if (count($_SESSION['inscriptions']) > 12) {
        array_shift($_SESSION['inscriptions']);
    }
}

if (!isset($_SESSION['inscriptions'][$parcours])) {
    repondre(403, ['erreur' => 'Session expirée. Rechargez la page pour reprendre l’inscription.']);
}
// Le signe & relie $tentative à la session. Modifier $tentative met aussi à jour le parcours enregistré.
$tentative = &$_SESSION['inscriptions'][$parcours];
if ($methode === 'GET') {
    repondre(200, ['parcours' => $parcours, 'csrf' => $tentative['csrf'], 'id' => $tentative['id'] ?? null]);
}
// Une requête GET se termine dans repondre(). À partir d’ici, on traite uniquement la confirmation par POST.
if (!hash_equals($tentative['csrf'], $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '')) {
    repondre(403, ['erreur' => 'Confirmation expirée. Rechargez la page.']);
}

try {
    // Une réponse interrompue peut être redemandée avec le même parcours.
    if (isset($tentative['id']) && !hash_equals($tentative['empreinte'], hash('sha256', serialize($_POST)))) {
        repondre(409, ['erreur' => 'Cette inscription a déjà été enregistrée. Rechargez la page pour retrouver votre ID.']);
    }
    // L’opérateur ??= appelle inscrirePatient() seulement si le parcours n’a pas encore reçu d’ID.
    $tentative['empreinte'] = hash('sha256', serialize($_POST));
    $tentative['id'] ??= Bolingo\inscrirePatient(Bolingo\connexion(), $_POST, $tentative['cle']);
    // Une fois l’inscription validée, le patient peut accéder à son espace sans ressaisir son ID.
    if (($_SESSION['patient'] ?? null) !== $tentative['id']) {
        ouvrirSessionPatient($tentative['id']);
    }
    repondre(200, ['id' => $tentative['id']]);
} catch (InvalidArgumentException $e) {
    repondre(422, ['erreur' => $e->getMessage()]);
} catch (Throwable $e) {
    error_log('Bolingo inscription : ' . get_class($e) . ' (' . $e->getCode() . ')');
    repondre(503, ['erreur' => 'Enregistrement indisponible. Réessayez avec ce formulaire dans quelques instants.']);
}
