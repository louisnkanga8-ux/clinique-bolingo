<?php
declare(strict_types=1);

namespace Bolingo;

use InvalidArgumentException;
use OverflowException;
use PDO;
use Throwable;

const PROVINCES = [
    'Bas-Uélé', 'Équateur', 'Haut-Katanga', 'Haut-Lomami', 'Haut-Uélé', 'Ituri',
    'Kasaï', 'Kasaï-Central', 'Kasaï-Oriental', 'Kinshasa', 'Kongo Central', 'Kwango',
    'Kwilu', 'Lomami', 'Lualaba', 'Mai-Ndombe', 'Maniema', 'Mongala', 'Nord-Kivu',
    'Nord-Ubangi', 'Sankuru', 'Sud-Kivu', 'Sud-Ubangi', 'Tanganyika', 'Tshopo', 'Tshuapa',
];

/** La clé est générée côté serveur pour une tentative et réutilisée en cas de nouvel envoi. */
function inscrirePatient(PDO $pdo, array $champs, string $cleEnvoi): string
{
    if (!preg_match('/^[a-f0-9]{64}$/D', $cleEnvoi)) {
        throw new InvalidArgumentException('Clé de confirmation invalide.');
    }

    $patient = [];
    foreach (['Nom', 'Postnom', 'Prenom', 'Sexe', 'Province', 'Ville', 'Commune', 'Telephone'] as $nom) {
        $valeur = $champs[$nom] ?? null;
        if (!is_string($valeur) || !preg_match('/^[^\p{Cc}]{1,50}$/uD', trim($valeur))) {
            throw new InvalidArgumentException("Champ manquant ou invalide : $nom.");
        }
        $patient[$nom] = trim($valeur);
    }
    if (!in_array($patient['Sexe'], ['F', 'M'], true) || !in_array($patient['Province'], PROVINCES, true)) {
        throw new InvalidArgumentException('Sexe ou province invalide.');
    }
    $telephone = $patient['Telephone'];
    if (strlen($telephone) > 20 || !preg_match('/^\+?[0-9 ().-]+$/D', $telephone)
        || !preg_match('/^[0-9]{8,15}$/D', preg_replace('/\D/', '', $telephone))) {
        throw new InvalidArgumentException('Téléphone invalide.');
    }

    $pdo->beginTransaction();
    try {
        $reserve = $pdo->prepare('INSERT INTO inscriptions_web (Cle_Envoi) VALUES (?)
            ON DUPLICATE KEY UPDATE Cle_Envoi = VALUES(Cle_Envoi)');
        $reserve->execute([$cleEnvoi]);
        $lecture = $pdo->prepare('SELECT Numero, ID_Patient FROM inscriptions_web WHERE Cle_Envoi = ? FOR UPDATE');
        $lecture->execute([$cleEnvoi]);
        $inscription = $lecture->fetch(PDO::FETCH_ASSOC);
        if ($inscription['ID_Patient'] !== null) {
            $pdo->commit();
            return $inscription['ID_Patient'];
        }
        // PAT + sept chiffres réserve un espace distinct des ID importés PAT + quatre chiffres.
        if ((int) $inscription['Numero'] > 9999999) {
            throw new OverflowException('Plage des identifiants web épuisée.');
        }
        $id = sprintf('PAT%07d', $inscription['Numero']);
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
