<?php
declare(strict_types=1);

/*
 * Fiche de la clinique : coordonnées, heures d’accueil et durée des consultations.
 * Lue par public/api/clinique.php et modifiée dans la rubrique Paramètres de la gestion.
 */

namespace Bolingo\Personnel;

use PDO;
use InvalidArgumentException;

/** Lit l’unique ligne de la fiche. Revision permet de détecter une modification entre-temps. */
function lireClinique(PDO $pdo): array
{
    $fiche = $pdo->query("SELECT Nom, Telephone, Email, Adresse, TIME_FORMAT(Ouverture,'%H:%i') AS Ouverture,
        TIME_FORMAT(Fermeture,'%H:%i') AS Fermeture, Duree, Alerte_Attente, Revision
        FROM parametres_clinique WHERE Id = 1")->fetch(PDO::FETCH_ASSOC);
    return $fiche ?: throw new \RuntimeException('Fiche clinique manquante.');
}

/** Durées de consultation proposées, en minutes, de la plus courte à la plus longue. */
function dureesClinique(PDO $pdo): array
{
    return array_map('intval', $pdo->query('SELECT DISTINCT Minutes FROM tranches_horaire
        WHERE Minutes > 0 ORDER BY Minutes')->fetchAll(PDO::FETCH_COLUMN));
}

// Cette écriture fait partie de la transaction ouverte par enregistrerParametres().
function enregistrerClinique(PDO $pdo, array $saisie): void
{
    $nom = texteParametre($saisie, 'nom', 120);
    $email = emailParametre($saisie);
    $tel = texteParametre($saisie, 'telephone', 30);
    if (!preg_match('/^\+?[\d ().-]+$/D', $tel) || !preg_match('/^\d{6,15}$/D', preg_replace('/\D/', '', $tel))) {
        throw new InvalidArgumentException('Vérifiez le numéro de téléphone.');
    }
    $adresse = $saisie['adresse'] ?? null;
    if (!is_string($adresse)) throw new InvalidArgumentException('Adresse invalide.');
    // L’adresse est le seul champ qui accepte des retours à la ligne.
    $adresse = trim(str_replace(["\r\n", "\r"], "\n", $adresse));
    if (!preg_match('/^[^\x00-\x09\x0B-\x1F\x7F]{1,300}$/uD', $adresse)) {
        throw new InvalidArgumentException('Indiquez une adresse de 300 caractères maximum.');
    }
    $ouverture = texteParametre($saisie, 'ouverture', 5);
    $fermeture = texteParametre($saisie, 'fermeture', 5);
    $heure = '/^(?:[01]\d|2[0-3]):[0-5]\d$/D';
    if (!preg_match($heure, $ouverture) || !preg_match($heure, $fermeture) || $fermeture <= $ouverture) {
        throw new InvalidArgumentException('La fermeture doit suivre l’ouverture le même jour.');
    }
    $duree = filter_var($saisie['duree'] ?? null, FILTER_VALIDATE_INT);
    if (!in_array($duree, dureesClinique($pdo), true)) {
        throw new InvalidArgumentException('Choisissez une durée de consultation disponible.');
    }
    // Verrouiller la fiche, puis comparer la révision reçue à celle de la base avant d’écrire.
    $revision = $pdo->query('SELECT Revision FROM parametres_clinique WHERE Id = 1 FOR UPDATE')->fetch(PDO::FETCH_ASSOC);
    verifierRevision($saisie, $revision);
    $pdo->prepare('UPDATE parametres_clinique SET Nom=?, Telephone=?, Email=?, Adresse=?,
        Ouverture=?, Fermeture=?, Duree=?, Alerte_Attente=?, Revision=Revision+1 WHERE Id=1')
        ->execute([$nom,$tel,$email,$adresse,$ouverture,$fermeture,$duree,(int) isset($saisie['alerte'])]);
}
