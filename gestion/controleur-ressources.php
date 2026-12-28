<?php
// Le contrôleur principal a déjà vérifié les droits de la page et le jeton des formulaires.
use function Bolingo\Gestion\{annuaireMedecins, annuaireSalles, dossierMedecin, dossierSalle, enregistrerFiche, listeRdv};
require_once $racine . '/backend/gestion-planning.php';

// Le même parcours gère les disponibilités des médecins et les ouvertures des salles.
$estSalle = $page === 'salles';
$paramId = $estSalle ? 'salle' : 'medecin';
$cleId = $estSalle ? 'ID_Salle' : 'ID_Medecin';
$clesRecherche = ['recherche', $estSalle ? 'horaires' : 'specialite', 'numero'];
$adminFiche = $agent['Profil'] === 'administrateur';
$idFiche = $_GET[$paramId] ?? '';
$modeFiche = $_GET['mode'] ?? '';
$idPeriode = $_GET['periode'] ?? '';
if (!is_string($idFiche) || strlen($idFiche) > 40 || !is_string($idPeriode) || strlen($idPeriode) > 40
    || !in_array($modeFiche, ['', 'ajouter','modifier','horaire','absence'], true)
    || ($modeFiche !== '' && (($modeFiche === 'ajouter') !== ($idFiche === '')))
    || ($idPeriode !== '' && !in_array($modeFiche, ['horaire','absence'], true))) {
    erreur(400, 'Adresse de fiche invalide.');
}
if (!$adminFiche && ($modeFiche !== '' || $methode === 'POST')) erreur(403, 'Accès refusé.');
// Formulaire envoyé : enregistrer, puis rediriger pour qu’une actualisation ne le renvoie pas.
if ($methode === 'POST') {
    if ($modeFiche === '' || [$_POST[$paramId] ?? null, $_POST['periode'] ?? null, $_POST['mode'] ?? null]
        !== [$idFiche, $idPeriode, $modeFiche]) erreur(400, 'Formulaire invalide.');
    try {
        $idFiche = enregistrerFiche($pdo, $agent, $idFiche, $modeFiche, $_POST, $_SESSION['csrf'], $estSalle);
        $_SESSION['info_fiche'][$page] = [$idFiche, match ($modeFiche) {
            'ajouter' => $estSalle ? 'Salle ajoutée. Définissez ses horaires pour la rendre disponible.' : 'Médecin ajouté. Vous pouvez maintenant définir ses horaires.',
            'modifier' => 'Fiche mise à jour.',
            'horaire' => isset($_POST['retirer']) ? 'Horaire désactivé.' : 'Horaire enregistré.',
            'absence' => $estSalle
                ? (isset($_POST['retirer']) ? 'Fermeture annulée.' : 'Fermeture enregistrée.')
                : (isset($_POST['retirer']) ? 'Absence annulée.' : 'Absence enregistrée.'),
        }];
        $params = ['page'=>$page,$paramId=>$idFiche] + array_intersect_key($_GET, array_flip($clesRecherche));
        header('Location: /gestion/?' . http_build_query($params), true, 303);
        exit;
    } catch (DomainException | InvalidArgumentException $e) {
        $message = $e->getMessage();
        // 409 signale un conflit avec l’état actuel, 422 une saisie à corriger.
        http_response_code($e instanceof DomainException ? 409 : 422);
    }
}

// GET ou réaffichage du formulaire après une erreur.
try {
    $fiche = $idFiche === '' ? null : ($estSalle
        ? dossierSalle($pdo, $idFiche, $adminFiche) : dossierMedecin($pdo, $idFiche, $adminFiche));
    $periode = null;
    if ($idPeriode !== '') {
        $periode = array_column($fiche[$modeFiche], null, 'id')[$idPeriode] ?? null;
        if (!$periode && !$message) erreur(404, 'Période introuvable.');
    }
    if (!$fiche && !$modeFiche) $annuaire = $estSalle ? annuaireSalles($pdo, $_GET) : annuaireMedecins($pdo, $_GET);
    if ($fiche && !$modeFiche) {
        $consultations = listeRdv($pdo, $agent, $page, ['numero' => $_GET['historique'] ?? 1],
            medecin: $estSalle ? null : $idFiche, salle: $estSalle ? $idFiche : null);
    }
    if (!$estSalle) $specialites = $pdo->query("SELECT Nom FROM specialites ORDER BY Nom")->fetchAll(PDO::FETCH_COLUMN);
} catch (InvalidArgumentException $e) {
    erreur(400, $e->getMessage());
} catch (DomainException $e) {
    erreur(404, $e->getMessage());
}
