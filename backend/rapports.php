<?php
declare(strict_types=1);

/*
 * Calculs de la rubrique Rapports, en lecture seule. Commencer par rapportActivite().
 * Une plage est un couple [début, fin] exprimé en secondes.
 */

namespace Bolingo\Gestion;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;
use PDO;
use const Bolingo\JOURS;

require_once __DIR__ . '/planning.php';
require_once __DIR__ . '/liste-rendez-vous.php';

/** La date de consultation fait foi, y compris après un report. Les deux bornes sont incluses. */
function periodeRapport(PDO $pdo, array $entree): array
{
    $jour = new DateTimeImmutable('today', new DateTimeZone('Africa/Kinshasa'));
    $mois = [$jour->format('Y-m-01'), $jour->format('Y-m-t')];
    $choix = [
        'jour'=>[$jour->format('Y-m-d'), $jour->format('Y-m-d')],
        'mois'=>$mois, 'annee'=>[$jour->format('Y-01-01'), $jour->format('Y-12-31')],
    ];
    if (isset($entree['du']) || isset($entree['au'])) {
        $du = filtresRdv(['date'=>$entree['du'] ?? ''])['date'];
        $au = filtresRdv(['date'=>$entree['au'] ?? ''])['date'];
        if ($du < '1000-01-01' || $au < '1000-01-01' || $du > $au) {
            throw new InvalidArgumentException('Choisissez deux dates valides dans l’ordre chronologique.');
        }
        $periode = 'personnalisee';
    } else {
        $periode = $entree['periode'] ?? 'mois';
        if ($periode === 'tout') {
            [$min, $max] = $pdo->query('SELECT MIN(Date), MAX(Date) FROM rendezvous')->fetch(PDO::FETCH_NUM);
            [$du, $au] = $min ? [$min, $max] : $mois;
        } elseif (is_string($periode) && isset($choix[$periode])) {
            [$du, $au] = $choix[$periode];
        } else {
            throw new InvalidArgumentException('Période inconnue.');
        }
    }
    return compact('du', 'au', 'periode');
}

/** Réunir les plages adjacentes ou superposées. Une même minute ne peut compter qu’une fois. */
function fusionnerPlages(array $plages): array
{
    sort($plages);
    $resultat = [];
    foreach ($plages as [$debut, $fin]) {
        if ($debut >= $fin) continue;
        $i = count($resultat) - 1;
        if ($i >= 0 && $debut <= $resultat[$i][1]) {
            $resultat[$i][1] = max($fin, $resultat[$i][1]);
        } else {
            $resultat[] = [$debut, $fin];
        }
    }
    return $resultat;
}

// Les deux listes sont déjà triées et fusionnées. Découper les horaires autour des fermetures.
function retirerPlages(array $horaires, array $blocages): array
{
    $reste = [];
    $i = 0;
    foreach ($horaires as [$debut, $fin]) {
        while (isset($blocages[$i]) && $blocages[$i][1] <= $debut) $i++;
        for ($j = $i; isset($blocages[$j]) && $blocages[$j][0] < $fin; $j++) {
            [$avant, $apres] = $blocages[$j];
            if ($avant > $debut) $reste[] = [$debut, $avant];
            $debut = max($debut, $apres);
            if ($debut >= $fin) break;
        }
        if ($debut < $fin) $reste[] = [$debut, $fin];
    }
    return $reste;
}

/** Additionne la durée des plages. */
function secondesPlages(array $plages): int
{
    $total = 0;
    foreach ($plages as [$debut, $fin]) $total += $fin - $debut;
    return $total;
}

/**
 * Les jours sont des numéros de calendrier MariaDB (TO_DAYS). Chaque heure locale est
 * représentée par un nombre de secondes depuis minuit, sans conversion de fuseau.
 * Charger les plannings en bloc pour éviter une requête par médecin ou par salle.
 */
function chargeRapport(PDO $pdo, bool $salle, string $du, string $au, array $reservations): array
{
    $table = $salle ? 'salles' : 'medecins';
    $cle = $salle ? 'ID_Salle' : 'ID_Medecin';
    $nom = $salle ? 'Salle' : "TRIM(CONCAT_WS(' ', 'Dr', Prenom, Nom, Postnom))";
    $ressources = $pdo->query("SELECT $cle, $nom FROM $table ORDER BY 2, 1")->fetchAll(PDO::FETCH_KEY_PAIR);
    $ouvrables = $fermetures = [];
    $req = $pdo->prepare("SELECT $cle AS id, Jour_Semaine AS jour,
        TO_DAYS(GREATEST(Valide_Du, CAST(? AS DATE))) AS debut,
        WEEKDAY(GREATEST(Valide_Du, CAST(? AS DATE))) AS semaine,
        TO_DAYS(LEAST(Valide_Au, CAST(? AS DATE))) AS fin,
        TIME_TO_SEC(Heure_Debut) AS h1, TIME_TO_SEC(Heure_Fin) AS h2
        FROM disponibilites_$table WHERE Statut IN ('Actif','Ouverte')
        AND Valide_Du <= ? AND Valide_Au >= ?");
    $req->execute([$du, $du, $au, $au, $du]);
    foreach ($req as $ligne) $ouvrables[$ligne['id']][] = $ligne;

    $req = $pdo->prepare("SELECT $cle AS id,
        TO_DAYS(Date_Debut) * 86400 + TIME_TO_SEC(Heure_Debut) AS debut,
        TO_DAYS(Date_Fin) * 86400 + TIME_TO_SEC(Heure_Fin) AS fin
        FROM indisponibilites_$table WHERE Statut IN ('Validée','Planifiée','Actif','En cours')
        AND Date_Debut <= ? AND Date_Fin >= ?");
    $req->execute([$au, $du]);
    foreach ($req as $ligne) $fermetures[$ligne['id']][] = [(int) $ligne['debut'], (int) $ligne['fin']];

    $lignes = [];
    foreach ($ressources as $id=>$libelle) {
        $plages = [];
        foreach ($ouvrables[$id] ?? [] as $p) {
            $numero = array_search(ucfirst(trim($p['jour'])), JOURS, true);
            if ($numero === false) continue;
            // Aller directement au premier jour concerné, puis avancer de semaine en semaine.
            $premier = $p['debut'] + ($numero + 7 - $p['semaine']) % 7;
            for ($j = $premier; $j <= $p['fin']; $j += 7) {
                $plages[] = [$j * 86400 + max(0, $p['h1']), $j * 86400 + min(86400, $p['h2'])];
            }
        }
        // Temps ouvert : les horaires de la semaine, moins les absences ou les fermetures.
        $ouvert = retirerPlages(fusionnerPlages($plages), fusionnerPlages($fermetures[$id] ?? []));
        $pris = fusionnerPlages($reservations[$id] ?? []);
        $capacite = secondesPlages($ouvert);
        $duree = secondesPlages($pris);
        $horsPlage = secondesPlages(retirerPlages($pris, $ouvert));
        // Taux d’occupation : temps réservé pendant les heures ouvertes, divisé par le temps ouvert.
        $taux = $capacite ? ($duree - $horsPlage) / $capacite : null;
        $lignes[] = compact('id', 'libelle', 'duree', 'capacite', 'taux', 'horsPlage');
    }
    // À durée égale, conserver l’ordre alphabétique de la requête.
    usort($lignes, static fn($a, $b) => $b['duree'] <=> $a['duree']);
    return $lignes;
}

// L'axe est préparé avant la lecture des rendez-vous pour garder les jours et mois à zéro.
function axeRapport(string $du, string $au): array
{
    $debut = new DateTimeImmutable($du);
    $fin = new DateTimeImmutable($au);
    $jours = $debut->diff($fin)->days + 1;
    // Un point par jour jusqu’à six semaines, par mois jusqu’à deux ans, puis par année.
    if ($jours <= 42) {
        $unite = 'jour';
        $format = 'Y-m-d';
        $pas = '+1 day';
    } elseif ($jours <= 731) {
        $unite = 'mois';
        $format = 'Y-m';
        $pas = '+1 month';
        $debut = $debut->modify('first day of this month');
    } else {
        $unite = 'année';
        $format = 'Y';
        $pas = '+1 year';
        $debut = $debut->setDate((int) $debut->format('Y'), 1, 1);
    }
    $serie = [];
    for ($d = $debut; $d <= $fin; $d = $d->modify($pas)) $serie[$d->format($format)] = 0;
    return [$unite, $serie];
}

/** Rassemble les compteurs, le graphique et l’occupation des médecins et des salles. */
function rapportActivite(PDO $pdo, array $entree): array
{
    // Un seul instantané de la base pour les compteurs, les graphiques et les ressources.
    $pdo->beginTransaction();
    try {
        $periode = periodeRapport($pdo, $entree);
        ['du'=>$du, 'au'=>$au] = $periode;
        [$unite, $serie] = axeRapport($du, $au);
        $longueur = strlen((string) array_key_first($serie));
        $statuts = array_fill_keys(['Confirmé','En attente','Terminé','Annulé','Reporté'], 0);
        $specialites = $salles = $medecins = [];
        $total = $incomplets = 0;
        // Aucun nom de patient ni motif de consultation n’est lu dans le rapport.
        $req = $pdo->prepare("SELECT r.Date, r.Statut, r.Medecin, r.Salle,
            COALESCE(NULLIF(TRIM(m.Specialite), ''), 'Non renseignée') AS specialite,
            TO_DAYS(r.Date) * 86400 AS minuit, TIME_TO_SEC(r.Heure_Debut) AS debut,
            COALESCE(TIME_TO_SEC(r.Heure_Fin),
                     TIME_TO_SEC(r.Heure_Debut) + 60 * COALESCE(r.Duree_Minutes, t.Minutes)) AS fin
            FROM rendezvous r JOIN medecins m ON m.ID_Medecin = r.Medecin
            LEFT JOIN (SELECT Tranche, MIN(Minutes) AS Minutes FROM tranches_horaire GROUP BY Tranche) t
                ON r.Tranche_Horaire = t.Tranche
            WHERE r.Date BETWEEN ? AND ?");
        $req->execute([$du, $au]);
        while ($r = $req->fetch(PDO::FETCH_ASSOC)) {
            $total++;
            $statut = isset($statuts[$r['Statut']]) ? $r['Statut'] : 'Autre';
            $statuts[$statut] = ($statuts[$statut] ?? 0) + 1;
            $specialites[$r['specialite']] = ($specialites[$r['specialite']] ?? 0) + 1;
            $serie[substr($r['Date'], 0, $longueur)]++;
            // Un rendez-vous annulé compte dans l’activité, mais pas dans l’occupation.
            if ($statut === 'Annulé' || $statut === 'Autre') continue;
            // Sans heures cohérentes, la consultation est comptée à part.
            if ($r['debut'] === null || $r['debut'] < 0 || $r['fin'] === null
                || $r['fin'] <= $r['debut'] || $r['fin'] > 86400) {
                $incomplets++;
                continue;
            }
            $plage = [$r['minuit'] + $r['debut'], $r['minuit'] + $r['fin']];
            $medecins[$r['Medecin']][] = $plage;
            $salles[$r['Salle']][] = $plage;
        }
        arsort($specialites);
        $charges = [
            'salles'=>chargeRapport($pdo, true, $du, $au, $salles),
            'medecins'=>chargeRapport($pdo, false, $du, $au, $medecins),
        ];
        $pdo->commit();
        return compact('periode','unite','serie','total','statuts','specialites','charges','incomplets');
    } catch (\Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $e;
    }
}
