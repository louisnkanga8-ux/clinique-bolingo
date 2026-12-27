<?php
declare(strict_types=1);

/*
 * Calcul des créneaux commun au calendrier public, à la réservation et au report.
 * Commencer par planning() pour l’affichage ou calculerDisponibilites() pour les règles de disponibilité.
 */

namespace Bolingo;

use DateTimeImmutable;
use DateTimeZone;
use PDO;

const JOURS = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];

// Les heures SQL représentent l'heure locale de la clinique.
// Un rendez-vous qui finit à 10 h laisse libre le créneau de 10 h.
function libre(int $debut, int $fin, array $blocages): bool
{
    foreach ($blocages as [$de, $a]) {
        if ($debut < $a && $fin > $de) {
            return false;
        }
    }
    return true;
}

/** Renvoie la première salle ouverte et libre pendant toute la consultation, ou null si aucune ne convient. */
function salleLibre(int $debut, int $fin, array $salles, array $blocages): ?string
{
    foreach ($salles as $salle) {
        if ($salle['debut'] <= $debut && $salle['fin'] >= $fin
            && libre($debut, $fin, $blocages[$salle['id']] ?? [])) {
            return $salle['id'];
        }
    }
    return null;
}

// Un seul chargement des plages pour les 28 jours, sans requête par créneau.
function planning(PDO $pdo, ?DateTimeImmutable $maintenant = null, ?string $patient = null): array
{
    $resultat = calculerDisponibilites($pdo, $maintenant, $patient);
    // Seules les heures libres quittent le serveur. Les salles restent internes.
    foreach ($resultat['medecins'] as &$medecin) {
        foreach ($medecin['jours'] as $date => $heures) {
            ksort($heures);
            $medecin['jours'][$date] = array_keys($heures);
        }
    }
    unset($resultat['tranche']);
    $resultat['medecins'] = array_values($resultat['medecins']);
    return $resultat;
}

// Le résultat interne associe chaque médecin, date et heure de début à une salle disponible.
// $exclure permet de recontrôler un rendez-vous sans qu’il bloque lui-même son créneau.
// La réservation réutilise les règles du calendrier sur la seule journée demandée.
function calculerDisponibilites(PDO $pdo, ?DateTimeImmutable $maintenant, ?string $patient,
    ?string $dateCible = null, ?string $exclure = null, ?int $dureeDemandee = null): array
{
    // 1. Définir la période en heure de Kinshasa. Aujourd’hui compte comme le premier des 28 jours.
    $zone = new DateTimeZone('Africa/Kinshasa');
    $maintenant = ($maintenant ?? new DateTimeImmutable())->setTimezone($zone);
    $jour = $maintenant->setTime(0, 0);
    $du = $jour->format('Y-m-d');
    $au = $jour->modify('+27 days')->format('Y-m-d');
    if ($dateCible !== null) {
        if ($dateCible < $du || $dateCible > $au) {
            throw new \DomainException('Choisissez une date dans les 28 prochains jours.');
        }
        $du = $au = $dateCible;
        $jour = new DateTimeImmutable($du, $zone);
    }
    // 2. Une nouvelle consultation suit le réglage de la clinique. Un report ou une
    // demande en attente conserve la durée initiale, même après une modification.
    if ($dureeDemandee === null) {
        $dureeDemandee = (int) $pdo->query('SELECT Duree FROM parametres_clinique WHERE Id = 1')->fetchColumn();
    }
    $requeteDuree = $pdo->prepare('SELECT Tranche, Minutes FROM tranches_horaire
        WHERE Minutes > 0 AND Minutes = ? ORDER BY Id LIMIT 1');
    $requeteDuree->execute([$dureeDemandee]);
    $tranche = $requeteDuree->fetch(PDO::FETCH_ASSOC);
    if (!$tranche) {
        throw new \DomainException('La durée initiale ne figure pas dans les durées de la clinique.');
    }
    $duree = (int) ($tranche['Minutes'] ?? 0);
    if (!$duree) {
        throw new \RuntimeException('Durée de consultation manquante.');
    }

    // 3. Préparer une entrée pour chaque médecin, même si aucune heure libre ne sera trouvée.
    $medecins = [];
    $sql = "SELECT m.ID_Medecin, CONCAT_WS(' ', m.Prenom, m.Nom, m.Postnom) AS nom,
            COALESCE(s.Nom, m.Specialite) AS Specialite
            FROM medecins m LEFT JOIN specialites s ON s.Nom = TRIM(m.Specialite)
            ORDER BY m.ID_Medecin";
    foreach ($pdo->query($sql) as $ligne) {
        $id = $ligne['ID_Medecin'];
        $medecins[$id] = [
            'id' => $id, 'nom' => trim($ligne['nom']),
            'specialite' => trim($ligne['Specialite'] ?? '') ?: 'Autre spécialité',
            'jours' => [],
        ];
    }

    // 4. Charger les horaires habituels et les exceptions. TIME_TO_SEC convertit les heures
    // en secondes depuis minuit pour faciliter les comparaisons.
    $plages = $absences = $occupe = [];
    // Les deux types de ressources ont les mêmes colonnes de planning.
    foreach (['medecins' => 'ID_Medecin', 'salles' => 'ID_Salle'] as $type => $cle) {
        $requete = $pdo->prepare("SELECT $cle AS id, Jour_Semaine, Valide_Du, Valide_Au,
            TIME_TO_SEC(Heure_Debut) AS debut, TIME_TO_SEC(Heure_Fin) AS fin
            FROM disponibilites_$type WHERE Valide_Du <= ? AND Valide_Au >= ?
            AND Statut IN ('Actif', 'Ouverte')");
        $requete->execute([$au, $du]);
        foreach ($requete->fetchAll(PDO::FETCH_ASSOC) as $plage) {
            $plages[$type][ucfirst(trim($plage['Jour_Semaine']))][] = $plage;
        }

        $requete = $pdo->prepare("SELECT $cle AS id, Date_Debut, Date_Fin,
            TIME_TO_SEC(Heure_Debut) AS debut, TIME_TO_SEC(Heure_Fin) AS fin
            FROM indisponibilites_$type WHERE Date_Debut <= ? AND Date_Fin >= ?
            AND Statut IN ('Validée', 'Planifiée', 'Actif', 'En cours')");
        $requete->execute([$au, $du]);
        $absences[$type] = $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    // 5. Recenser les consultations qui occupent encore une salle et un médecin.
    // L’alias personnel indique ici un rendez-vous du patient qui consulte le calendrier.
    $requete = $pdo->prepare("SELECT r.Medecin, r.Salle, r.Date, (r.Patient = ?) AS personnel,
        TIME_TO_SEC(r.Heure_Debut) AS debut,
        COALESCE(TIME_TO_SEC(r.Heure_Fin),
          TIME_TO_SEC(r.Heure_Debut) + 60 * COALESCE(r.Duree_Minutes, t.Minutes)) AS fin
        FROM rendezvous r LEFT JOIN tranches_horaire t ON r.Tranche_Horaire = t.Tranche
        WHERE r.Date BETWEEN ? AND ? AND r.Statut IN ('Confirmé', 'En attente', 'Reporté')
            AND (? IS NULL OR r.ID_RDV <> ?)");
    $requete->execute([$patient, $du, $au, $exclure, $exclure]);
    foreach ($requete as $rdv) {
        $intervalle = [$rdv['debut'] ?? 0, $rdv['fin'] ?? 86400];
        if ($rdv['personnel']) {
            $occupe[$rdv['Date']]['patient'][] = $intervalle;
        }
        $occupe[$rdv['Date']]['medecins'][$rdv['Medecin']][] = $intervalle;
        $occupe[$rdv['Date']]['salles'][$rdv['Salle']][] = $intervalle;
    }

    // 6. Pour chaque jour, ajouter les absences aux heures déjà occupées par les rendez-vous.
    $nombreJours = $dateCible === null ? 28 : 1;
    for ($i = 0; $i < $nombreJours; $i++, $jour = $jour->modify('+1 day')) {
        $date = $jour->format('Y-m-d');
        $semaine = JOURS[$jour->format('N') - 1];
        $blocages = $occupe[$date] ?? [];
        foreach ($absences as $type => $liste) {
            foreach ($liste as $absence) {
                if ($absence['Date_Debut'] <= $date && $date <= $absence['Date_Fin']) {
                    // Une absence de plusieurs jours couvre aussi les jours intermédiaires.
                    $blocages[$type][$absence['id']][] = [
                        $date === $absence['Date_Debut'] ? $absence['debut'] : 0,
                        $date === $absence['Date_Fin'] ? $absence['fin'] : 86400,
                    ];
                }
            }
        }
        $valide = static fn(array $p): bool => $p['Valide_Du'] <= $date && $date <= $p['Valide_Au'];
        $salles = array_filter($plages['salles'][$semaine] ?? [], $valide);
        if (!$salles) {
            continue;
        }
        // 7. Découper chaque plage en consultations entières. Écarter les heures passées,
        // les conflits du patient ou du médecin et les créneaux sans salle libre.
        $disponible = [];
        foreach (array_filter($plages['medecins'][$semaine] ?? [], $valide) as $plage) {
            $id = $plage['id'];
            $pas = 60 * $duree;
            $limite = min(86400, $plage['fin']);
            for ($h = max(0, $plage['debut']); $h + $pas <= $limite; $h += $pas) {
                if ($jour->getTimestamp() + $h <= $maintenant->getTimestamp()
                    || !libre($h, $h + $pas, $blocages['patient'] ?? [])
                    || !libre($h, $h + $pas, $blocages['medecins'][$id] ?? [])) {
                    continue;
                }
                // Pour un même jour, réutiliser la salle déjà trouvée si deux médecins proposent la même heure.
                $disponible[$h] ??= salleLibre($h, $h + $pas, $salles, $blocages['salles'] ?? []);
                if ($disponible[$h] !== null) {
                    $medecins[$id]['jours'][$date][gmdate('H:i', $h)] = $disponible[$h];
                }
            }
        }
    }
    return ['du' => $du, 'au' => $au, 'minutes' => $duree, 'tranche' => $tranche['Tranche'],
        'medecins' => $medecins];
}

