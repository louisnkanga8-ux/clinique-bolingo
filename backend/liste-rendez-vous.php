<?php
declare(strict_types=1);

/*
 * Lecture des rendez-vous pour le tableau de bord, le planning et les fiches patients.
 * Les actions du personnel sont regroupées dans backend/suivi-rendez-vous.php.
 */

namespace Bolingo\Gestion;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;
use PDO;

// Les clés sont les statuts reconnus, les valeurs déterminent la couleur des badges dans les vues.
const STATUTS = [
    'En attente' => 'orange',
    'Confirmé' => 'blue',
    'Terminé' => 'green',
    'Annulé' => 'red',
    'Reporté' => 'purple',
];

/** Valide la recherche, la date et le statut reçus dans l’adresse de la page. */
function filtresRdv(array $entree): array
{
    $filtre = [];
    foreach (['date', 'statut', 'recherche'] as $champ) {
        $valeur = $entree[$champ] ?? '';
        if (!is_string($valeur) || strlen($valeur) > 320 || !preg_match('//u', $valeur)) {
            throw new InvalidArgumentException('Filtre invalide.');
        }
        $filtre[$champ] = trim($valeur);
    }
    $date = $filtre['date'];
    if ($date !== '' && (!preg_match('/^\d{4}-\d{2}-\d{2}$/D', $date)
        || !checkdate((int) substr($date, 5, 2), (int) substr($date, 8), (int) substr($date, 0, 4)))) {
        throw new InvalidArgumentException('Date invalide.');
    }
    if ($filtre['statut'] !== '' && !isset(STATUTS[$filtre['statut']])) {
        throw new InvalidArgumentException('Statut inconnu.');
    }
    return $filtre;
}

/** Transforme une date SQL au format année-mois-jour en date lisible dans les tableaux. */
function dateFrancaise(string $date): string
{
    $mois = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août',
        'septembre', 'octobre', 'novembre', 'décembre'];
    [$annee, $numero, $jour] = explode('-', $date);
    return (int) $jour . ' ' . $mois[(int) $numero - 1] . ' ' . $annee;
}

// Prépare les compteurs et une page de résultats à partir du même ensemble de rendez-vous.
// Le rôle et l'identifiant du médecin proviennent exclusivement de la session vérifiée.
function listeRdv(PDO $pdo, array $agent, string $page, array $entree, ?string $patient = null, ?string $medecin = null, ?string $salle = null): array
{
    $maintenant = new DateTimeImmutable('now', new DateTimeZone('Africa/Kinshasa'));
    $jour = $maintenant->format('Y-m-d');
    $instant = $maintenant->format('Y-m-d H:i:s');
    $filtre = filtresRdv($page === 'rendez-vous' ? $entree : []);
    $conditions = [];
    $valeurs = [];
    // Restreindre la requête du médecin à ses consultations avant d’appliquer les filtres de recherche.
    if ($agent['Profil'] === 'medecin') {
        if (!$agent['ID_Medecin']) {
            throw new \LogicException('Médecin non associé.');
        }
        $conditions[] = 'r.Medecin = ?';
        $valeurs[] = $agent['ID_Medecin'];
    } elseif (!in_array($agent['Profil'], ['administrateur', 'receptionniste'], true)) {
        throw new \LogicException('Profil non autorisé.');
    }

    // L’historique d’un patient repose sur son ID exact, même lorsque plusieurs personnes portent le même nom.
    if ($patient !== null) {
        $conditions[] = 'r.Patient = ?';
        $valeurs[] = $patient;
    }
    // Depuis la fiche du médecin, limiter les résultats à son identifiant exact.
    if ($medecin !== null) {
        $conditions[] = 'r.Medecin = ?';
        $valeurs[] = $medecin;
    }
    if ($salle !== null) {
        $conditions[] = 'r.Salle = ?';
        $valeurs[] = $salle;
    }
    $nomPatient = "TRIM(CONCAT_WS(' ', p.Prenom, p.Nom, p.Postnom))";
    $nomMedecin = "TRIM(CONCAT_WS(' ', m.Prenom, m.Nom, m.Postnom))";
    // Les quatre tables sont reliées par leurs identifiants, jamais par les noms.
    $sources = " FROM rendezvous r
        JOIN patients p ON p.ID_Patient = r.Patient
        JOIN medecins m ON m.ID_Medecin = r.Medecin
        JOIN salles s ON s.ID_Salle = r.Salle";
    if ($filtre['date'] !== '') {
        $conditions[] = 'r.Date = ?';
        $valeurs[] = $filtre['date'];
    }
    if ($filtre['recherche'] !== '') {
        $conditions[] = "LOCATE(?, CONCAT_WS(' ', r.ID_RDV, r.Patient, $nomPatient,
            p.Nom, p.Postnom, p.Prenom, $nomMedecin, m.Specialite, s.Salle)) > 0";
        $valeurs[] = $filtre['recherche'];
    }

    // Les compteurs décrivent la date et la recherche avant le choix du statut.
    $where = $conditions ? ' WHERE ' . implode(' AND ', $conditions) : '';
    $compter = $pdo->prepare("SELECT r.Statut, COUNT(*) AS nombre $sources $where GROUP BY r.Statut");
    $compter->execute($valeurs);
    // FETCH_KEY_PAIR associe directement chaque statut au nombre de rendez-vous correspondants.
    $comptes = $compter->fetchAll(PDO::FETCH_KEY_PAIR);
    $total = array_sum($comptes);
    if ($filtre['statut'] !== '') {
        $conditions[] = 'r.Statut = ?';
        $valeurs[] = $filtre['statut'];
        $total = (int) ($comptes[$filtre['statut']] ?? 0);
    }

    // Le tableau de bord affiche un aperçu de cinq lignes. Les autres écrans avancent par pages de dix.
    $taille = $page === 'accueil' ? 5 : 10;
    $pages = max(1, (int) ceil($total / $taille));
    $numero = $page === 'accueil' ? 1 : min($pages, max(1,
        (int) filter_var($entree['numero'] ?? 1, FILTER_VALIDATE_INT)));
    $decalage = ($numero - 1) * $taille;
    $where = $conditions ? ' WHERE ' . implode(' AND ', $conditions) : '';

    // Priorité aux consultations à venir, puis aux rendez-vous passés les plus récents.
    $sql = "SELECT r.ID_RDV, r.Date, r.Statut, r.Patient, r.Medecin, r.Salle,
        TIME_FORMAT(r.Heure_Debut, '%H:%i') AS debut, TIME_FORMAT(r.Heure_Fin, '%H:%i') AS fin,
        r.Tranche_Horaire, r.Duree_Minutes, $nomPatient AS patient_nom,
        $nomMedecin AS medecin_nom, m.Specialite, s.Salle AS salle_nom,
        CASE WHEN TIMESTAMP(r.Date, COALESCE(r.Heure_Fin, r.Heure_Debut, '23:59:59')) > ?
            AND r.Statut IN ('En attente', 'Confirmé', 'Reporté')
            THEN TIMESTAMP(r.Date, COALESCE(r.Heure_Debut, '00:00:00')) END AS prochain
        $sources $where
        ORDER BY prochain IS NULL, prochain ASC, r.Date DESC, r.Heure_Debut DESC, r.ID_RDV DESC
        LIMIT $taille OFFSET $decalage";
    $lecture = $pdo->prepare($sql);
    $lecture->execute([$instant, ...$valeurs]);
    $lignes = $lecture->fetchAll(PDO::FETCH_ASSOC);
    // compact() regroupe les variables sous leur propre nom pour les vues, par exemple $liste['lignes'].
    return compact('jour', 'filtre', 'comptes', 'total', 'pages', 'numero', 'lignes');
}
