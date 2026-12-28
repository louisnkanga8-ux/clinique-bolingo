<?php
// L'entrée /gestion/ a déjà vérifié la session, le rôle et le jeton CSRF du POST.
use function Bolingo\Gestion\{catalogueSpecialites, lireSpecialite, enregistrerSpecialite, annuaireMedecins};
require_once $racine . '/backend/specialites.php';

$adminSpec = $agent['Profil'] === 'administrateur';
$modeSpec = $_GET['mode'] ?? '';
$idSpec = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) : 0;
if ($idSpec === false || !in_array($modeSpec, ['', 'ajouter', 'modifier', 'associer'], true)
    || ($modeSpec !== '' && ($modeSpec === 'ajouter') !== ($idSpec === 0))) {
    erreur(400, 'Adresse de spécialité invalide.');
}
if (!$adminSpec && ($modeSpec !== '' || $methode === 'POST')) erreur(403, 'Accès refusé.');
$contexteSpec = array_filter(array_intersect_key($_GET, array_flip(['recherche','equipe','numero'])), 'is_string');
// Formulaire envoyé : enregistrer, puis rediriger pour qu’une actualisation ne le renvoie pas.
if ($methode === 'POST') {
    if (!$modeSpec || ($_POST['mode'] ?? null) !== $modeSpec || ($_POST['id'] ?? null) !== (string) $idSpec) {
        erreur(400, 'Formulaire invalide.');
    }
    try {
        $idSpec = enregistrerSpecialite($pdo, $agent, $idSpec, $modeSpec, $_POST);
        $_SESSION['info_fiche']['specialites'] = [$idSpec, match ($modeSpec) {
            'ajouter' => 'Spécialité ajoutée. Vous pouvez maintenant lui associer un médecin.',
            'modifier' => 'Spécialité mise à jour sur les fiches des médecins concernés.',
            'associer' => 'Médecin associé à la spécialité.',
        }];
        header('Location: /gestion/?' . http_build_query(['page'=>'specialites','id'=>$idSpec] + $contexteSpec), true, 303);
        exit;
    } catch (InvalidArgumentException | DomainException $e) {
        $message = $e->getMessage();
        // 409 signale un conflit avec l’état actuel, 422 une saisie à corriger.
        http_response_code($e instanceof DomainException ? 409 : 422);
    }
}

// Charger les données que la vue specialites.php affichera.
try {
    $spec = $idSpec ? lireSpecialite($pdo, $idSpec) : null;
    if (!$modeSpec && !$spec) {
        $catalogue = catalogueSpecialites($pdo, $_GET);
    } elseif ($spec && $modeSpec === 'associer') {
        $selection = $pdo->prepare("SELECT ID_Medecin, Nom, Postnom, Prenom, Specialite FROM medecins
            WHERE Specialite IS NULL OR TRIM(Specialite) <> ? ORDER BY Nom, Postnom, Prenom, ID_Medecin");
        $selection->execute([$spec['Nom']]);
        $candidats = $selection->fetchAll(PDO::FETCH_ASSOC);
    } elseif ($spec) {
        $equipe = annuaireMedecins($pdo, ['specialite'=>$spec['Nom'], 'numero'=>$_GET['liste'] ?? 1]);
    }
} catch (InvalidArgumentException $e) {
    erreur(400, $e->getMessage());
} catch (DomainException $e) {
    erreur(404, $e->getMessage());
}
