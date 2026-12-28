<?php
declare(strict_types=1);

/*
 * Enregistrement des fiches des médecins et des salles, réservé à l’administrateur.
 * Commencer par enregistrerFiche(), appelée par gestion/controleur-ressources.php.
 */

namespace Bolingo\Gestion;

use DateTimeImmutable;
use DateTimeZone;
use DomainException;
use InvalidArgumentException;
use PDO;
use const Bolingo\JOURS;
use function Bolingo\verrouillerJour;

require_once __DIR__ . '/specialites.php';
require_once __DIR__ . '/salles.php';
require_once __DIR__ . '/reservation.php';

// Une consultation doit tenir tout entière dans une plage du médecin ou de la salle.
function couvreConsultation(array $p, array $rdv): bool
{
    return $p['jour'] === JOURS[(int) (new DateTimeImmutable($rdv['debut']))->format('N') - 1]
        && $p['debut'] <= $rdv['debut'] && $p['fin'] >= $rdv['debut']
        && $p['h1'] <= $rdv['h1'] && $p['h2'] >= $rdv['h2'];
}

/** Protéger les réservations en cours ou à venir, y compris celles issues d'un import. */
function protegerConsultations(PDO $pdo, array $fiche, string $type, ?array $ancien, ?array $nouveau, string $instant): void
{
    // Ajouter un horaire ou annuler une absence ne gêne aucun rendez-vous existant.
    if (($type === 'horaire' && !$ancien) || ($type === 'absence' && !$nouveau)) return;
    $objet = isset($fiche['ID_Salle']) ? 'Salle' : 'Medecin';
    $lire = $pdo->prepare("SELECT r.ID_RDV, r.Date AS debut, r.Date AS fin,
        COALESCE(r.Heure_Debut,'00:00:00') AS h1,
        COALESCE(r.Heure_Fin, ADDTIME(r.Heure_Debut, SEC_TO_TIME(60 * COALESCE(r.Duree_Minutes,t.Minutes))),
            '24:00:00') AS h2
        FROM rendezvous r LEFT JOIN tranches_horaire t ON t.Tranche = r.Tranche_Horaire
        WHERE r.$objet = ? AND r.Date >= ? AND r.Statut IN ('En attente','Confirmé','Reporté')
        ORDER BY r.Date, r.Heure_Debut");
    $lire->execute([$fiche['ID_' . $objet], substr($instant, 0, 10)]);
    foreach ($lire as $rdv) {
        if ($rdv['fin'].' '.$rdv['h2'] <= $instant) continue;
        if ($type === 'absence') {
            if (!periodesCommunes($nouveau, $rdv, 'absence')) continue;
        } else {
            if (!couvreConsultation($ancien, $rdv)) continue;
            if ($nouveau && couvreConsultation($nouveau, $rdv)) continue;
            // Un autre horaire peut encore couvrir la consultation. continue 2 passe au rendez-vous suivant.
            foreach ($fiche['horaire'] as $autre) {
                if ($autre['id'] !== $ancien['id'] && couvreConsultation($autre, $rdv)) continue 2;
            }
        }
        throw new DomainException('Conflit avec le rendez-vous ' . $rdv['ID_RDV']
            . '. Choisissez un autre horaire ou traitez ce rendez-vous avant de modifier le planning.');
    }
}

/** Insérer ou corriger la période choisie. Un retrait conserve la ligne pour l'historique. */
function ecrirePeriode(PDO $pdo, array $fiche, string $type, array $saisie, string $instant): void
{
    $salle = isset($fiche['ID_Salle']);
    $objet = $salle ? 'Salle' : 'Medecin';
    $ressource = $salle ? 'salles' : 'medecins';
    $id = $fiche['ID_' . $objet];
    $ref = champFiche($saisie, 'periode', 10, false);
    $ancien = array_column($fiche[$type], null, 'id')[$ref] ?? null;
    $retirer = isset($saisie['retirer']);
    if (!$ancien && ($ref !== '' || $retirer)) throw new DomainException('Période introuvable.');
    $p = $retirer ? null : periodePlanning($saisie, $type);
    if ($p) {
        foreach ($fiche[$type] as $autre) {
            if ($autre['id'] !== $ref && periodesCommunes($autre, $p, $type)) {
                throw new InvalidArgumentException('Cette période chevauche une autre ligne du même type.');
            }
        }
    }
    protegerConsultations($pdo, $fiche, $type, $ancien, $p, $instant);
    // Les noms des tables et colonnes viennent uniquement de ces deux choix internes.
    if ($type === 'horaire') {
        $table = 'disponibilites_' . $ressource;
        $cle = 'ID_Disponibilite_' . $objet;
        $colonnes = 'Valide_Du = ?, Valide_Au = ?, Jour_Semaine = ?';
        $statut = $retirer ? 'Inactif' : ($salle ? 'Ouverte' : 'Actif');
    } else {
        $table = 'indisponibilites_' . $ressource;
        $cle = 'ID_Indisponibilite_' . $objet;
        $colonnes = 'Date_Debut = ?, Date_Fin = ?, Motif = ?';
        $statut = $retirer ? 'Annulée' : ($salle ? 'Planifiée' : 'Validée');
    }
    $set = 'Statut = ?';
    $params = [$statut];
    if ($p) {
        $set .= ", Heure_Debut = ?, Heure_Fin = ?, $colonnes";
        array_push($params, $p['h1'], $p['h2'], $p['debut'], $p['fin'], $p['jour'] ?? $p['motif']);
    }
    if ($ancien) {
        $pdo->prepare("UPDATE $table SET $set WHERE ID_{$objet} = ? AND $cle = ?")->execute([...$params, $id, $ref]);
    } else {
        $ref = strtoupper(bin2hex(random_bytes(5)));
        $pdo->prepare("INSERT INTO $table SET $set, ID_{$objet} = ?, $cle = ?")->execute([...$params, $id, $ref]);
    }
}

/** Une seule transaction pour les deux types de fiche, avec les mêmes règles de concurrence. */
function enregistrerFiche(PDO $pdo, array $agent, string $id, string $mode, array $saisie, string $csrf, bool $salle): string
{
    if ($agent['Profil'] !== 'administrateur') throw new DomainException('Accès refusé.');
    $version = champFiche($saisie, 'version', 64);
    if (!preg_match('/^[a-f0-9]{64}$/D', $version) || !in_array($mode, ['ajouter','modifier','horaire','absence'], true)
        || ($mode === 'ajouter') !== ($id === '')) {
        throw new InvalidArgumentException('Formulaire invalide.');
    }
    $planning = in_array($mode, ['horaire','absence'], true);
    $maintenant = new DateTimeImmutable('now', new DateTimeZone('Africa/Kinshasa'));
    $pdo->beginTransaction();
    try {
        if ($planning) {
            // Le site propose les 28 prochains jours. Prendre les mêmes verrous, dans le même
            // ordre que les reports, avant de vérifier les rendez-vous concernés.
            for ($j = 0; $j < 28; $j++) {
                verrouillerJour($pdo, $maintenant->modify("+$j days")->format('Y-m-d'));
            }
        }
        if (!$planning && !$salle) {
            $specialite = verifierSpecialite($pdo, champFiche($saisie, 'Specialite', 100));
        }
        if ($id !== '') {
            $fiche = $salle ? dossierSalle($pdo, $id, true, true) : dossierMedecin($pdo, $id, true, true);
            if (!hash_equals(versionFiche($fiche), $version)) {
                throw new DomainException('La fiche a changé. Rouvrez-la avant de continuer.');
            }
        }
        // Écrire selon la demande : une période du planning, une salle ou un médecin.
        if ($planning) {
            ecrirePeriode($pdo, $fiche, $mode, $saisie, $maintenant->format('Y-m-d H:i:s'));
        } elseif ($salle) {
            $id = ecrireSalle($pdo, $id, $saisie, $version, $csrf);
        } else {
            $valeurs = [champFiche($saisie,'Nom',50), champFiche($saisie,'Postnom',50,false),
                champFiche($saisie,'Prenom',50,false), $specialite];
            if ($mode === 'ajouter') {
                // Un double envoi du même formulaire produit la même clé primaire.
                $id = 'M' . strtoupper(substr(hash_hmac('sha256', $version . json_encode($valeurs, JSON_THROW_ON_ERROR), $csrf), 0, 9));
                $sql = 'INSERT INTO medecins (Nom, Postnom, Prenom, Specialite, ID_Medecin) VALUES (?,?,?,?,?)';
            } else {
                $sql = 'UPDATE medecins SET Nom = ?, Postnom = ?, Prenom = ?, Specialite = ? WHERE ID_Medecin = ?';
            }
            $pdo->prepare($sql)->execute([...$valeurs, $id]);
        }
        $pdo->commit();
        return $id;
    } catch (\Throwable $e) {
        $pdo->rollBack();
        // MariaDB renvoie le code 1062 quand une valeur unique existe déjà.
        if ($e instanceof \PDOException && ($e->errorInfo[1] ?? null) === 1062) {
            throw new DomainException('Cet identifiant existe déjà. Vérifiez la fiche avant de recommencer.');
        }
        throw $e;
    }
}
