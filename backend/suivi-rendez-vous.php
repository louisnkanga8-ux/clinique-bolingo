<?php
declare(strict_types=1);

/*
 * Modifications des rendez-vous par le personnel.
 * La fiche utilise actionsRdv() pour ses boutons et le serveur réapplique ces règles dans modifierRdv().
 */

namespace Bolingo\Gestion;

use DateTimeImmutable;
use DateTimeZone;
use DomainException;
use InvalidArgumentException;
use PDO;
use Throwable;
use function Bolingo\{calculerDisponibilites, notifierRdv, verifierChoix, verrouillerJour};

require_once __DIR__ . '/reservation.php';

/** Détermine les actions autorisées selon le rôle, le statut et l’heure de la consultation. */
function actionsRdv(array $agent, array $rdv): array
{
    $gestion = in_array($agent['Profil'], ['administrateur', 'receptionniste'], true);
    $praticien = $agent['Profil'] === 'medecin' && $agent['ID_Medecin'] === $rdv['Medecin'];
    if ($rdv['Statut'] === 'En attente') {
        return $gestion ? ['annuler'] : [];
    }
    // Une consultation annulée ou terminée reste visible dans l’historique sans action possible.
    if (!in_array($rdv['Statut'], ['Confirmé', 'Reporté'], true)) {
        return [];
    }
    $actions = $gestion ? ['reporter', 'annuler'] : [];
    // La clôture devient possible à l’heure prévue pour le médecin affecté, la réception et l’administration.
    $heure = new DateTimeImmutable('now', new DateTimeZone('Africa/Kinshasa'));
    if (($praticien || $gestion) && $rdv['debut']
        && $rdv['Date'] . ' ' . $rdv['debut'] <= $heure->format('Y-m-d H:i')) {
        $actions[] = 'terminer';
    }
    return $actions;
}

/** Cette empreinte permet de détecter une fiche modifiée depuis l’ouverture du formulaire. */
function versionRdv(array $rdv): string
{
    return hash('sha256', implode('|', [
        $rdv['ID_RDV'], $rdv['Patient'], $rdv['Medecin'], $rdv['Salle'], $rdv['Statut'],
        $rdv['Date'], $rdv['debut'], $rdv['fin'], $rdv['Duree_Minutes'], $rdv['Tranche_Horaire'],
    ]));
}

/** Limite la lecture du médecin à ses propres rendez-vous, y compris lors d’un accès direct par référence. */
function lireRdv(PDO $pdo, string $reference, array $agent, bool $verrou = false): array
{
    $sql = "SELECT ID_RDV, Patient, Medecin, Salle, Statut, Date,
        TIME_FORMAT(Heure_Debut, '%H:%i') AS debut, TIME_FORMAT(Heure_Fin, '%H:%i') AS fin,
        Duree_Minutes, Tranche_Horaire FROM rendezvous WHERE ID_RDV = ?";
    $parametres = [$reference];
    if ($agent['Profil'] === 'medecin') {
        $sql .= ' AND Medecin = ?';
        $parametres[] = $agent['ID_Medecin'];
    }
    $lire = $pdo->prepare($sql . ($verrou ? ' FOR UPDATE' : ''));
    $lire->execute($parametres);
    $rdv = $lire->fetch(PDO::FETCH_ASSOC);
    if (!$rdv) {
        throw new DomainException('Ce rendez-vous est inaccessible.');
    }
    return $rdv;
}

/** Si la durée manque, la déduire des heures de début et de fin lorsqu’elles sont connues. */
function dureeRdv(array $rdv): int
{
    $minutes = (int) $rdv['Duree_Minutes'];
    if (!$minutes && $rdv['debut'] && $rdv['fin']) {
        $minutes = (int) ((strtotime($rdv['fin']) - strtotime($rdv['debut'])) / 60);
    }
    if ($minutes < 1) {
        throw new DomainException('La durée de ce rendez-vous est inconnue.');
    }
    return $minutes;
}

/** Prépare les choix de report avec le même médecin et la même durée, en retirant l’horaire actuel. */
function choixReport(PDO $pdo, array $agent, string $reference, string $version): array
{
    $rdv = lireRdv($pdo, $reference, $agent);
    if (!in_array('reporter', actionsRdv($agent, $rdv), true) || !hash_equals(versionRdv($rdv), $version)) {
        throw new DomainException('Cette fiche a changé ou le report est indisponible. Actualisez la liste.');
    }
    $planning = calculerDisponibilites($pdo, null, $rdv['Patient'], null, $reference, dureeRdv($rdv));
    $jours = [];
    foreach ($planning['medecins'][$rdv['Medecin']]['jours'] ?? [] as $date => $heures) {
        if ($date === $rdv['Date']) unset($heures[$rdv['debut']]);
        if ($heures) {
            ksort($heures);
            $jours[$date] = array_keys($heures);
        }
    }
    return $jours;
}

/** Traite un report, une annulation ou une fin de consultation et produit le message de confirmation. */
function modifierRdv(PDO $pdo, array $agent, array $formulaire): string
{
    foreach (['reference', 'version', 'action'] as $cle) {
        if (!is_string($formulaire[$cle] ?? null) || $formulaire[$cle] === '') {
            throw new InvalidArgumentException('Formulaire incomplet.');
        }
    }
    $reference = $formulaire['reference'];
    $action = $formulaire['action'];
    $avant = lireRdv($pdo, $reference, $agent);
    if (!in_array($action, actionsRdv($agent, $avant), true)) {
        throw new DomainException('Cette action est indisponible pour ce rendez-vous ou votre profil.');
    }
    // Seul le report peut nécessiter de protéger deux dates, celle de départ et celle d’arrivée.
    $jours = [$avant['Date']];
    if ($action === 'reporter') {
        $date = $formulaire['jour'] ?? null;
        $heure = $formulaire['heure'] ?? null;
        if (!is_string($date) || !is_string($heure)) {
            throw new InvalidArgumentException('Choisissez une date et une heure.');
        }
        verifierChoix($avant['Medecin'], $date, $heure);
        if ($date === $avant['Date'] && $heure === $avant['debut']) {
            throw new DomainException('Choisissez un autre créneau.');
        }
        $jours[] = $date;
    }
    // Deux reports croisés verrouillent toujours les jours dans le même ordre.
    sort($jours);
    $pdo->beginTransaction();
    try {
        foreach (array_unique($jours) as $jour) {
            verrouillerJour($pdo, $jour);
        }
        // Une fois les jours verrouillés, revérifier la version et les droits avant toute écriture.
        $rdv = lireRdv($pdo, $reference, $agent, true);
        if ($rdv['Date'] !== $avant['Date'] || !hash_equals(versionRdv($rdv), $formulaire['version'])) {
            throw new DomainException('Ce rendez-vous a déjà été modifié. Consultez sa fiche actualisée.');
        }
        if (!in_array($action, actionsRdv($agent, $rdv), true)) {
            throw new DomainException('Cette action est indisponible pour ce rendez-vous ou votre profil.');
        }
        $ancien = $rdv['debut'] ? $rdv['Date'] . ' ' . $rdv['debut'] : null;
        $nouveau = null;
        if ($action === 'reporter') {
            $minutes = dureeRdv($rdv);
            // Recalcul sous verrou, même si le créneau était libre à l’ouverture du formulaire.
            $dispo = calculerDisponibilites($pdo, null, $rdv['Patient'], $date, $reference, $minutes);
            $salle = $dispo['medecins'][$rdv['Medecin']]['jours'][$date][$heure] ?? null;
            if ($salle === null) {
                throw new DomainException('Ce créneau est indisponible. Le rendez-vous initial est conservé.');
            }
            $nouveau = "$date $heure";
            $debut = new DateTimeImmutable($nouveau, new DateTimeZone('Africa/Kinshasa'));
            $fin = $debut->modify("+$minutes minutes")->format('H:i:s');
            $statut = 'Reporté';
            $type = 'rdv_reporte';
            $pdo->prepare('UPDATE rendezvous SET Date = ?, Heure_Debut = ?, Heure_Fin = ?,
                Salle = ?, Statut = ?, Duree_Minutes = ?, Tranche_Horaire = ? WHERE ID_RDV = ?')
                ->execute([$date, $heure, $fin, $salle, $statut, $minutes, $dispo['tranche'], $reference]);
            $message = 'reporté au ' . $debut->format('d/m/Y à H:i');
        } else {
            $statut = $action === 'annuler' ? 'Annulé' : 'Terminé';
            $type = $action === 'annuler' ? 'rdv_annule' : 'rdv_termine';
            $pdo->prepare('UPDATE rendezvous SET Statut = ? WHERE ID_RDV = ?')->execute([$statut, $reference]);
            $message = $action === 'annuler' ? 'annulé' : 'marqué comme terminé';
        }
        // La notification relie le changement à son historique. La transaction valide ensemble
        // le rendez-vous, le message du patient et la trace de l’intervention de l’agent.
        notifierRdv($pdo, $rdv['Patient'], $rdv['ID_RDV'], $type);
        $notification = $pdo->lastInsertId();
        $pdo->prepare('INSERT INTO suivi_rendezvous
            (ID_Notification, ID_Personnel, Ancien_Statut, Nouveau_Statut, Ancien_Debut, Nouveau_Debut)
            VALUES (?, ?, ?, ?, ?, ?)')
            ->execute([$notification, $agent['ID_Personnel'], $rdv['Statut'], $statut, $ancien, $nouveau]);
        $pdo->commit();
        return "Rendez-vous {$rdv['ID_RDV']} $message. Le patient a reçu une notification.";
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}
