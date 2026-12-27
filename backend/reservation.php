<?php
declare(strict_types=1);

/*
 * Réservation du patient, appelée depuis public/api/rendez-vous.php.
 * Suivre reserver() pour la demande en attente, puis verifierDemande() pour la décision finale.
 */

namespace Bolingo;

use DateTimeImmutable;
use DateTimeZone;
use DomainException;
use InvalidArgumentException;
use PDO;
use Throwable;

require_once __DIR__ . '/planning.php';

/** La référence et l’ID du patient doivent correspondre pour que le reçu soit visible. */
function recu(PDO $pdo, string $patient, string $reference): ?array
{
    $lire = $pdo->prepare("SELECT r.ID_RDV AS reference, r.Statut AS statut,
        r.Date AS jour, TIME_FORMAT(r.Heure_Debut, '%H:%i') AS heure,
        TIME_FORMAT(r.Heure_Fin, '%H:%i') AS fin, r.Duree_Minutes AS minutes,
        CONCAT_WS(' ', m.Prenom, m.Nom, m.Postnom) AS medecin,
        m.Specialite AS service, s.Salle AS salle
        FROM rendezvous r JOIN medecins m ON m.ID_Medecin = r.Medecin
        JOIN salles s ON s.ID_Salle = r.Salle
        WHERE r.Patient = ? AND r.ID_RDV = ?");
    $lire->execute([$patient, $reference]);
    return $lire->fetch(PDO::FETCH_ASSOC) ?: null;
}

/**
 * Classer comme en gestion, selon l’heure de Kinshasa. Un rendez-vous en cours
 * reste dans la première liste jusqu’à sa fin. L’identité provient de la session.
 */
function rendezVousPatient(PDO $pdo, string $patient): array
{
    $maintenant = new DateTimeImmutable('now', new DateTimeZone('Africa/Kinshasa'));
    $lire = $pdo->prepare("SELECT r.ID_RDV AS reference, r.Date AS jour,
        TIME_FORMAT(r.Heure_Debut, '%H:%i') AS heure, r.Statut AS statut,
        CONCAT_WS(' ', m.Prenom, m.Nom, m.Postnom) AS medecin, m.Specialite AS service,
        CASE WHEN r.Statut IN ('Confirmé', 'En attente', 'Reporté')
            AND TIMESTAMP(r.Date, COALESCE(r.Heure_Fin, r.Heure_Debut, '23:59:59')) > ?
            THEN TIMESTAMP(r.Date, COALESCE(r.Heure_Debut, '00:00:00')) END AS prochain
        FROM rendezvous r JOIN medecins m ON m.ID_Medecin = r.Medecin
        WHERE r.Patient = ?
        ORDER BY prochain IS NULL, prochain, r.Date DESC, r.Heure_Debut DESC, r.ID_RDV DESC");
    $lire->execute([$maintenant->format('Y-m-d H:i:s'), $patient]);
    $liste = ['aVenir' => [], 'historique' => []];
    while ($rdv = $lire->fetch(PDO::FETCH_ASSOC)) {
        $groupe = $rdv['prochain'] === null ? 'historique' : 'aVenir';
        unset($rdv['prochain']);
        $liste[$groupe][] = $rdv;
    }
    return $liste;
}

/** Contrôle le format de la sélection. La disponibilité réelle sera vérifiée par creneau(). */
function verifierChoix(string $medecin, string $jour, string $heure): void
{
    if ($medecin === '' || strlen($medecin) > 40
        || !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $jour)
        || !checkdate((int) substr($jour, 5, 2), (int) substr($jour, 8), (int) substr($jour, 0, 4))
        || !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/D', $heure)) {
        throw new InvalidArgumentException('Vérifiez le médecin, la date et l’heure.');
    }
}

// Toutes les écritures du planning passent par ce verrou avant la première lecture.
// InnoDB le libère à la validation ou à l’annulation de la transaction.
function verrouillerJour(PDO $pdo, string $jour): void
{
    $pdo->prepare('INSERT INTO verrous_planning (Jour) VALUES (?)
        ON DUPLICATE KEY UPDATE Jour = VALUES(Jour)')->execute([$jour]);
}

/** Recalcule la journée avec les règles de planning.php et détermine la salle et l’heure de fin. */
function creneau(PDO $pdo, string $patient, string $medecin, string $jour, string $heure, ?string $exclure = null, ?int $duree = null): array
{
    $planning = calculerDisponibilites($pdo, null, $patient, $jour, $exclure, $duree);
    $salle = $planning['medecins'][$medecin]['jours'][$jour][$heure] ?? null;
    if ($salle === null) {
        throw new DomainException('Ce créneau n’est plus disponible pour vous. Choisissez une autre heure.');
    }
    $debut = new DateTimeImmutable("$jour $heure", new DateTimeZone('Africa/Kinshasa'));
    $fin = $debut->modify('+' . $planning['minutes'] . ' minutes');
    return [$salle, $fin->format('H:i:s'), $planning['minutes'], $planning['tranche']];
}

/** Ajoute un message à la cloche dans la même transaction que le changement de statut. */
function notifierRdv(PDO $pdo, string $patient, string $reference, string $type): void
{
    $pdo->prepare('INSERT INTO notifications_patient (ID_Patient, ID_RDV, Type_Message)
        VALUES (?, ?, ?)')->execute([$patient, $reference, $type]);
}

/** Étape 1. Enregistrer la demande en attente et renvoyer son reçu. */
function reserver(PDO $pdo, string $patient, string $medecin, string $jour, string $heure, string $envoi, ?int $dureeAffichee = null): array
{
    verifierChoix($medecin, $jour, $heure);
    if (!preg_match('/^[a-f0-9]{32}$/D', $envoi)) {
        throw new InvalidArgumentException('Actualisez la page pour recommencer.');
    }
    // L’empreinte relie une tentative d’envoi au patient et à sa sélection.
    $cle = hash('sha256', implode('|', [$patient, $medecin, $jour, $heure, $envoi]));
    $pdo->beginTransaction();
    try {
        verrouillerJour($pdo, $jour);
        // Une seconde tentative identique renvoie le même reçu, même après une coupure réseau.
        $lire = $pdo->prepare('SELECT ID_RDV FROM reservations_web WHERE Cle_Envoi = ?');
        $lire->execute([$cle]);
        $reference = $lire->fetchColumn();
        if (!$reference) {
            [$salle, $fin, $minutes, $tranche] = creneau($pdo, $patient, $medecin, $jour, $heure);
            if ($dureeAffichee !== null && $dureeAffichee !== $minutes) {
                throw new DomainException('La durée a changé. Actualisez les horaires avant de confirmer.');
            }
            $pdo->prepare('INSERT INTO reservations_web (Cle_Envoi) VALUES (?)')->execute([$cle]);
            // Le numéro généré par MariaDB sert à construire la référence WEB suivie de sept chiffres.
            $numero = (int) $pdo->lastInsertId();
            if ($numero > 9999999) {
                throw new \OverflowException('Plage des références web épuisée.');
            }
            $reference = sprintf('WEB%07d', $numero);
            $ajout = $pdo->prepare("INSERT INTO rendezvous
                (ID_RDV, Patient, Medecin, Salle, Date, Statut, Heure_Debut, Heure_Fin, Duree_Minutes, Tranche_Horaire)
                VALUES (?, ?, ?, ?, ?, 'En attente', ?, ?, ?, ?)");
            $ajout->execute([$reference, $patient, $medecin, $salle, $jour, $heure, $fin, $minutes, $tranche]);
            $pdo->prepare('UPDATE reservations_web SET ID_RDV = ? WHERE Numero = ?')
                ->execute([$reference, $numero]);
            notifierRdv($pdo, $patient, $reference, 'rdv_attente');
        }
        $resultat = recu($pdo, $patient, $reference);
        if (!$resultat) {
            throw new \RuntimeException('Reçu indisponible.');
        }
        // Après cette validation, la demande existe même si le contrôle final est interrompu.
        $pdo->commit();
        return $resultat;
    } catch (Throwable $erreur) {
        $pdo->rollBack();
        throw $erreur;
    }
}

// Étape 2. Reprendre la demande dans une nouvelle transaction pour confirmer ou annuler.
// Une demande enregistrée reste bloquante pour les autres patients. Lors du contrôle
// final on écarte uniquement cette demande, jamais les autres rendez-vous du patient.
function verifierDemande(PDO $pdo, string $patient, string $reference): array
{
    $demande = recu($pdo, $patient, $reference);
    if (!$demande || !preg_match('/^WEB[0-9]{7}$/D', $reference)) {
        throw new InvalidArgumentException('Demande introuvable.');
    }
    // Si le statut a déjà changé, renvoyer le reçu actuel sans créer une seconde notification.
    if ($demande['statut'] !== 'En attente') {
        return $demande;
    }

    $pdo->beginTransaction();
    try {
        // Verrouiller la journée puis relire la ligne. Entre les deux étapes, la réception a pu annuler la demande.
        verrouillerJour($pdo, $demande['jour']);
        $lire = $pdo->prepare("SELECT r.Medecin, r.Date, r.Statut, r.Duree_Minutes, TIME_FORMAT(r.Heure_Debut, '%H:%i') AS heure FROM rendezvous r
            JOIN reservations_web w ON w.ID_RDV = r.ID_RDV
            WHERE r.ID_RDV = ? AND r.Patient = ? FOR UPDATE");
        $lire->execute([$reference, $patient]);
        $ligne = $lire->fetch(PDO::FETCH_ASSOC);
        if (!$ligne || $ligne['Date'] !== $demande['jour']) {
            throw new DomainException('La demande a changé. Actualisez la page.');
        }
        if ($ligne['Statut'] === 'En attente') {
            try {
                [$salle, $fin, $minutes, $tranche] = creneau($pdo, $patient, $ligne['Medecin'],
                    $ligne['Date'], $ligne['heure'], $reference, $ligne['Duree_Minutes']);
                $pdo->prepare("UPDATE rendezvous SET Statut = 'Confirmé', Salle = ?, Heure_Fin = ?,
                    Duree_Minutes = ?, Tranche_Horaire = ? WHERE ID_RDV = ? AND Patient = ?")
                    ->execute([$salle, $fin, $minutes, $tranche, $reference, $patient]);
                $type = 'rdv_confirme';
            } catch (DomainException $e) {
                // Un conflit avéré libère le créneau. Une panne SQL laisse la demande en attente.
                $pdo->prepare("UPDATE rendezvous SET Statut = 'Annulé' WHERE ID_RDV = ? AND Patient = ?")
                    ->execute([$reference, $patient]);
                $type = 'rdv_annule';
            }
            notifierRdv($pdo, $patient, $reference, $type);
        }
        $resultat = recu($pdo, $patient, $reference);
        $pdo->commit();
        return $resultat;
    } catch (Throwable $erreur) {
        $pdo->rollBack();
        throw $erreur;
    }
}
