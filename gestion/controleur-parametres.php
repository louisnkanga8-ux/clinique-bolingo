<?php
// Deux entrées distinctes. « compte » est personnel, « parametres » est réservé à l’administration.
use function Bolingo\Personnel\{enregistrerParametres, listePersonnel, fichePersonnel,
    medecinsDisponibles, lireClinique, dureesClinique};
require_once $racine . '/backend/parametres.php';

$personnel = $page === 'compte';
$modeCompte = $personnel ? 'mot' : ($_GET['mode'] ?? 'liste');
$idCompte = $personnel ? (int) $agent['ID_Personnel'] : (isset($_GET['id'])
    ? filter_var($_GET['id'], FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) : 0);
$avecId = in_array($modeCompte, ['modifier','activer','desactiver','reinitialiser','mot'], true);
if (!$personnel && !in_array($modeCompte, ['liste','ajouter','modifier','activer','desactiver','reinitialiser','clinique'], true)
    || $idCompte === false || $avecId !== ($idCompte > 0)) {
    erreur(400, 'Adresse de compte invalide.');
}
$moi = $idCompte === (int) $agent['ID_Personnel'];
if ($moi && !$personnel && $modeCompte !== 'modifier') erreur(403, 'Utilisez votre menu personnel.');
// Formulaire envoyé : enregistrer, puis rediriger pour qu’une actualisation ne le renvoie pas.
if ($methode === 'POST') {
    if ($modeCompte === 'liste' || ($_POST['mode'] ?? null) !== $modeCompte
        || ($_POST['id'] ?? null) !== (string) $idCompte) erreur(400, 'Formulaire invalide.');
    try {
        enregistrerParametres($pdo, $agent, $modeCompte, $idCompte, $_POST);
        $_SESSION['info_reglages'] = match ($modeCompte) {
            'mot'=>'Votre mot de passe a été modifié.',
            'ajouter'=>'Compte créé. Remettez le mot de passe temporaire en privé à son titulaire.',
            'modifier'=>'Compte mis à jour.',
            'activer'=>'Compte réactivé.',
            'desactiver'=>'Compte désactivé. Son historique est conservé.',
            'reinitialiser'=>'Mot de passe réinitialisé. Le titulaire devra le changer à la connexion.',
            'clinique'=>'Informations de la clinique enregistrées.',
        };
        $suite = $modeCompte === 'clinique' ? '&mode=clinique' : '';
        header('Location: /gestion/?page=' . $page . $suite, true, 303);
        exit;
    } catch (DomainException | InvalidArgumentException $e) {
        $message = $e->getMessage();
        // 409 signale un conflit avec l’état actuel, 422 une saisie à corriger.
        http_response_code($e instanceof DomainException ? 409 : 422);
    }
}
// Charger les données que la vue parametres.php affichera.
try {
    if ($modeCompte === 'liste') {
        $annuaire = listePersonnel($pdo, $_GET);
    } elseif ($modeCompte === 'clinique') {
        $clinique = lireClinique($pdo);
        $durees = dureesClinique($pdo);
    } else {
        $ficheCompte = $avecId ? fichePersonnel($pdo, $idCompte) : null;
        if (in_array($modeCompte, ['ajouter', 'modifier'], true)) {
            $praticiens = medecinsDisponibles($pdo, $idCompte);
        }
    }
} catch (InvalidArgumentException $e) {
    erreur(400, $e->getMessage());
} catch (DomainException $e) {
    erreur(404, $e->getMessage());
}
