<?php
declare(strict_types=1);

namespace Bolingo\Gestion;

use PDO;
use DomainException;
use InvalidArgumentException;

require_once __DIR__ . '/medecins.php';

/** Le LEFT JOIN garde les spécialités sans médecin dans la gestion. */
function catalogueSpecialites(PDO $pdo, array $entree): array
{
    $recherche = champFiche($entree, 'recherche', 100, false);
    $filtre = $entree['equipe'] ?? '';
    if (!in_array($filtre, ['', 'avec', 'sans'], true)) {
        throw new InvalidArgumentException('Filtre invalide.');
    }
    $requete = $pdo->prepare("SELECT s.ID_Specialite, s.Nom, COUNT(m.ID_Medecin) AS nombre
        FROM specialites s LEFT JOIN medecins m ON TRIM(m.Specialite) = s.Nom
        WHERE LOCATE(?, s.Nom) > 0
        GROUP BY s.ID_Specialite, s.Nom
        HAVING (? = '' OR IF(nombre > 0, 'avec', 'sans') = ?)
        ORDER BY s.Nom");
    $requete->execute([$recherche, $filtre, $filtre]);
    $resultats = $requete->fetchAll(PDO::FETCH_ASSOC);
    $total = count($resultats);
    $effectif = array_sum(array_column($resultats, 'nombre'));
    $pages = max(1, (int) ceil($total / 10));
    $numero = min($pages, max(1, (int) filter_var($entree['numero'] ?? 1, FILTER_VALIDATE_INT)));
    $lignes = array_slice($resultats, 10 * ($numero - 1), 10);
    return compact('recherche','filtre','total','effectif','pages','numero','lignes');
}

function lireSpecialite(PDO $pdo, int $id, bool $verrou = false): array
{
    $req = $pdo->prepare('SELECT ID_Specialite, Nom FROM specialites WHERE ID_Specialite = ?'
        . ($verrou ? ' FOR UPDATE' : ''));
    $req->execute([$id]);
    $fiche = $req->fetch(PDO::FETCH_ASSOC);
    if (!$fiche) throw new DomainException('Spécialité introuvable.');
    return $fiche;
}

// Verrouiller la spécialité avant le médecin, comme lors du renommage.
// Un ancien formulaire ne doit pas réintroduire un nom qui vient de changer.
function verifierSpecialite(PDO $pdo, string $nom): string
{
    $req = $pdo->prepare('SELECT Nom FROM specialites WHERE Nom = ? FOR UPDATE');
    $req->execute([$nom]);
    if ($req->fetchColumn() !== $nom) {
        throw new InvalidArgumentException('Sélectionnez une spécialité du catalogue à jour.');
    }
    return $nom;
}

function enregistrerSpecialite(PDO $pdo, array $agent, int $id, string $mode, array $saisie): int
{
    if ($agent['Profil'] !== 'administrateur') throw new DomainException('Accès refusé.');
    if (!in_array($mode, ['ajouter','modifier','associer'], true) || ($id === 0) !== ($mode === 'ajouter')) {
        throw new InvalidArgumentException('Action invalide.');
    }
    $pdo->beginTransaction();
    try {
        if ($id) {
            $fiche = lireSpecialite($pdo, $id, true);
            if (!hash_equals(versionFiche($fiche), champFiche($saisie, 'version', 64))) {
                throw new DomainException('La spécialité a changé. Rouvrez sa fiche.');
            }
        }
        if ($mode === 'associer') {
            // La base d’origine prévoit une seule spécialité par médecin.
            [$version, $medecin] = array_pad(explode(':', champFiche($saisie, 'medecin', 80), 2), 2, '');
            $actuel = dossierMedecin($pdo, $medecin, true, true);
            if (!hash_equals(versionAffectation($actuel), $version)) {
                throw new DomainException('La fiche du médecin a changé. Vérifiez sa spécialité actuelle.');
            }
            $pdo->prepare('UPDATE medecins SET Specialite = ? WHERE ID_Medecin = ?')
                ->execute([$fiche['Nom'], $medecin]);
        } else {
            $nom = preg_replace('/\s+/u', ' ', champFiche($saisie, 'Nom', 100));
            $nom = trim($nom);
            if ($nom === '') throw new InvalidArgumentException('Saisissez le nom de la spécialité.');
            if ($mode === 'ajouter') {
                $pdo->prepare('INSERT INTO specialites (Nom) VALUES (?)')->execute([$nom]);
                $id = (int) $pdo->lastInsertId();
            } else {
                // Conserver la colonne historique utilisée par les rendez-vous et le site public.
                // Les deux changements sont validés ensemble ou annulés ensemble.
                $pdo->prepare('UPDATE specialites SET Nom = ? WHERE ID_Specialite = ?')->execute([$nom, $id]);
                $pdo->prepare('UPDATE medecins SET Specialite = ? WHERE TRIM(Specialite) = ?')
                    ->execute([$nom, $fiche['Nom']]);
            }
        }
        $pdo->commit();
        return $id;
    } catch (\Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        if ($e instanceof \PDOException && ($e->errorInfo[1] ?? null) === 1062) {
            throw new InvalidArgumentException('Cette spécialité existe déjà dans le catalogue.');
        }
        throw $e;
    }
}

function versionAffectation(array $medecin): string
{
    return versionFiche([$medecin['ID_Medecin'], $medecin['Nom'], $medecin['Postnom'],
        $medecin['Prenom'], $medecin['Specialite']]);
}
