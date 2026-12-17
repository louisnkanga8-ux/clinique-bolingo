<?php
declare(strict_types=1);

/*
 * Inscription commune au site public et à la réception.
 * Les appels viennent de public/api/inscription.php et de backend/patients.php.
 */

namespace Bolingo;

use InvalidArgumentException;
use OverflowException;
use PDO;
use Throwable;

// Cette liste sert à remplir les menus de gestion et à contrôler la province reçue.
const PROVINCES = [
    'Bas-Uélé', 'Équateur', 'Haut-Katanga', 'Haut-Lomami', 'Haut-Uélé', 'Ituri',
    'Kasaï', 'Kasaï-Central', 'Kasaï-Oriental', 'Kinshasa', 'Kongo Central', 'Kwango',
    'Kwilu', 'Lomami', 'Lualaba', 'Mai-Ndombe', 'Maniema', 'Mongala', 'Nord-Kivu',
    'Nord-Ubangi', 'Sankuru', 'Sud-Kivu', 'Sud-Ubangi', 'Tanganyika', 'Tshopo', 'Tshuapa',
];

/**
 * Renvoie uniquement les champs autorisés, après vérification et retrait des espaces en trop.
 * En mode coordonnées seules, les champs d’identité ne sont jamais copiés.
 */
function validerPatient(array $champs, bool $coordonneesSeules = false): array
{
    $cles = ['Province', 'Ville', 'Commune', 'Telephone'];
    if (!$coordonneesSeules) {
        $cles = array_merge(['Nom', 'Postnom', 'Prenom', 'Sexe'], $cles);
    }
    $patient = [];
    foreach ($cles as $nom) {
        $valeur = $champs[$nom] ?? null;
        if (!is_string($valeur) || !preg_match('/^[^\p{Cc}]{1,50}$/uD', trim($valeur))) {
            throw new InvalidArgumentException("Champ manquant ou invalide : $nom.");
        }
        $patient[$nom] = trim($valeur);
    }
    if ((!$coordonneesSeules && !in_array($patient['Sexe'], ['F', 'M'], true)) || !in_array($patient['Province'], PROVINCES, true)) {
        throw new InvalidArgumentException('Sexe ou province invalide.');
    }
    // Conserver le format saisi. Pour vérifier la longueur du numéro, compter aussi les chiffres seuls.
    $telephone = $patient['Telephone'];
    if (strlen($telephone) > 20 || !preg_match('/^\+?[0-9 ().-]+$/D', $telephone)
        || !preg_match('/^[0-9]{8,15}$/D', preg_replace('/\D/', '', $telephone))) {
        throw new InvalidArgumentException('Téléphone invalide.');
    }
    return $patient;
}

/** La clé est générée côté serveur pour une tentative et réutilisée en cas de nouvel envoi. */
function inscrirePatient(PDO $pdo, array $champs, string $cleEnvoi): string
{
    if (!preg_match('/^[a-f0-9]{64}$/D', $cleEnvoi)) {
        throw new InvalidArgumentException('Clé de confirmation invalide.');
    }

    $patient = validerPatient($champs);
    // La transaction regroupe la création du patient, son ID et sa notification.
    // commit() confirme l’ensemble des écritures et rollBack() les annule en cas d’erreur.
    $pdo->beginTransaction();
    try {
        // La clé unique regroupe les envois du même formulaire. FOR UPDATE verrouille la ligne
        // pendant la vérification pour éviter que deux envois simultanés créent deux dossiers.
        $reserve = $pdo->prepare('INSERT INTO inscriptions_web (Cle_Envoi) VALUES (?)
            ON DUPLICATE KEY UPDATE Cle_Envoi = VALUES(Cle_Envoi)');
        $reserve->execute([$cleEnvoi]);
        $lecture = $pdo->prepare('SELECT Numero, ID_Patient FROM inscriptions_web WHERE Cle_Envoi = ? FOR UPDATE');
        $lecture->execute([$cleEnvoi]);
        $inscription = $lecture->fetch(PDO::FETCH_ASSOC);
        // Si le premier envoi a déjà abouti, renvoyer l’ID attribué à ce moment-là.
        if ($inscription['ID_Patient'] !== null) {
            $pdo->commit();
            return $inscription['ID_Patient'];
        }
        // PAT + sept chiffres réserve un espace distinct des ID importés PAT + quatre chiffres.
        if ((int) $inscription['Numero'] > 9999999) {
            throw new OverflowException('Plage des identifiants web épuisée.');
        }
        $id = sprintf('PAT%07d', $inscription['Numero']);
        // prepare() définit la requête. execute() associe chaque paramètre comme :Nom à la valeur correspondante.
        $ajout = $pdo->prepare('INSERT INTO patients
            (ID_Patient, Nom, Postnom, Prenom, Sexe, Province, Ville, Commune, Telephone)
            VALUES (:ID_Patient, :Nom, :Postnom, :Prenom, :Sexe, :Province, :Ville, :Commune, :Telephone)');
        $ajout->execute(['ID_Patient' => $id] + $patient);
        $pdo->prepare('UPDATE inscriptions_web SET ID_Patient = ? WHERE Cle_Envoi = ?')->execute([$id, $cleEnvoi]);
        $pdo->prepare('INSERT INTO notifications_patient (ID_Patient, Type_Message) VALUES (?, ?)')
            ->execute([$id, 'inscription_confirmee']);
        $pdo->commit();
        return $id;
    } catch (Throwable $error) {
        $pdo->rollBack();
        throw $error;
    }
}
