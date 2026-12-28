<?php
declare(strict_types=1);

/*
 * Horaires de la semaine et absences, communs aux médecins et aux salles.
 * Ce fichier lit et contrôle les périodes. gestion-planning.php les enregistre.
 */

namespace Bolingo\Gestion;

use PDO;
use InvalidArgumentException;
use DateTimeImmutable;
use const Bolingo\JOURS;

require_once __DIR__ . '/planning.php';
require_once __DIR__ . '/liste-rendez-vous.php';

// Les deux plannings ont la même structure. Les identifiants SQL sont choisis ici, jamais dans l'URL.
function chargerPeriodes(PDO $pdo, array $fiche, bool $admin): array
{
    $salle = isset($fiche['ID_Salle']);
    $objet = $salle ? 'Salle' : 'Medecin';
    $table = $salle ? 'salles' : 'medecins';
    $id = $fiche['ID_' . $objet];
    $horaires = $pdo->prepare("SELECT ID_Disponibilite_{$objet} AS id, Jour_Semaine AS jour,
        Valide_Du AS debut, Valide_Au AS fin, Heure_Debut AS h1, Heure_Fin AS h2
        FROM disponibilites_{$table} WHERE ID_{$objet} = ? AND Statut IN ('Actif','Ouverte')
        ORDER BY FIELD(Jour_Semaine,'Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi','Dimanche'),
        Heure_Debut, Valide_Du, id");
    $horaires->execute([$id]);
    $fiche['horaire'] = $horaires->fetchAll(PDO::FETCH_ASSOC);
    foreach ($fiche['horaire'] as &$ligne) {
        $ligne['jour'] = ucfirst(trim($ligne['jour']));
    }
    unset($ligne);
    // Le motif éventuel de l'absence reste réservé à l'administration.
    $motif = $admin ? ', Motif AS motif' : '';
    $absences = $pdo->prepare("SELECT ID_Indisponibilite_{$objet} AS id, Date_Debut AS debut,
        Date_Fin AS fin, Heure_Debut AS h1, Heure_Fin AS h2 $motif FROM indisponibilites_{$table}
        WHERE ID_{$objet} = ? AND Statut IN ('Validée','Planifiée','Actif','En cours')
        ORDER BY Date_Debut, Heure_Debut, id");
    $absences->execute([$id]);
    $fiche['absence'] = $absences->fetchAll(PDO::FETCH_ASSOC);
    return $fiche;
}

/** Empreinte de la fiche. Si elle a changé entre l’ouverture et l’envoi, la modification est refusée. */
function versionFiche(array $fiche): string
{
    return hash('sha256', json_encode($fiche, JSON_THROW_ON_ERROR));
}

/** Lit un champ du formulaire, retire les espaces en trop et contrôle sa longueur. */
function champFiche(array $saisie, string $nom, int $max, bool $obligatoire = true): string
{
    $v = $saisie[$nom] ?? '';
    if (!is_string($v) || !preg_match('/^[^\p{Cc}]{0,' . $max . '}$/uD', trim($v))
        || ($obligatoire && trim($v) === '')) {
        throw new InvalidArgumentException('Vérifiez les champs obligatoires et leur longueur.');
    }
    return trim($v);
}

/** Un horaire se répète chaque semaine. Une absence couvre un intervalle continu. */
function periodePlanning(array $saisie, string $type): array
{
    $p = [];
    foreach (['debut','fin'] as $champ) {
        $date = champFiche($saisie, $champ, 10);
        if (!preg_match('/^(\d{4})-(\d\d)-(\d\d)$/D', $date, $m) || $m[1] < 1000
            || !checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
            throw new InvalidArgumentException('Date invalide.');
        }
        $p[$champ] = $date;
    }
    foreach (['h1','h2'] as $champ) {
        $heure = champFiche($saisie, $champ, 5);
        if (!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/D', $heure)) {
            throw new InvalidArgumentException('Heure invalide.');
        }
        $p[$champ] = $heure . ':00';
    }
    // Une absence de plusieurs jours peut finir plus tôt dans la journée que l’heure de son début.
    if ($p['fin'] < $p['debut'] || (($type === 'horaire' || $p['debut'] === $p['fin']) && $p['h2'] <= $p['h1'])) {
        throw new InvalidArgumentException('La fin doit être postérieure au début.');
    }
    if ($type === 'horaire') {
        $p['jour'] = champFiche($saisie, 'jour', 10);
        if (!in_array($p['jour'], JOURS, true) || !jourDansPeriode($p['debut'], $p['fin'], $p['jour'])) {
            throw new InvalidArgumentException('Le jour choisi doit figurer dans la période de validité.');
        }
    } else {
        $p['motif'] = champFiche($saisie, 'motif', 150, false);
    }
    return $p;
}

// Le premier jour de semaine recherché se trouve au plus six jours après la date de départ.
function jourDansPeriode(string $debut, string $fin, string $jour): bool
{
    $date = new DateTimeImmutable($debut);
    $ecart = (array_search($jour, JOURS, true) + 8 - (int) $date->format('N')) % 7;
    return $date->modify("+$ecart days")->format('Y-m-d') <= $fin;
}

/** Vrai si deux périodes se chevauchent. Deux horaires doivent aussi concerner le même jour de semaine. */
function periodesCommunes(array $a, array $b, string $type): bool
{
    if ($type === 'absence') {
        return $a['debut'].' '.$a['h1'] < $b['fin'].' '.$b['h2']
            && $b['debut'].' '.$b['h1'] < $a['fin'].' '.$a['h2'];
    }
    return $a['jour'] === $b['jour'] && $a['h1'] < $b['h2'] && $b['h1'] < $a['h2']
        && jourDansPeriode(max($a['debut'], $b['debut']), min($a['fin'], $b['fin']), $a['jour']);
}
