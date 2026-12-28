<?php
declare(strict_types=1);

/*
 * Comptes du personnel et réglages de la clinique.
 * Commencer par enregistrerParametres(), appelée par gestion/controleur-parametres.php.
 */

namespace Bolingo\Personnel;

use DomainException;
use InvalidArgumentException;
use PDO;

require_once __DIR__ . '/personnel.php';
require_once __DIR__ . '/clinique.php';

/** Lit un champ obligatoire, retire les espaces en trop et contrôle sa longueur. */
function texteParametre(array $saisie, string $cle, int $taille): string
{
    $valeur = $saisie[$cle] ?? null;
    if (!is_string($valeur) || !preg_match('/^[^\p{Cc}]{1,' . $taille . '}$/uD', trim($valeur))
        || !preg_match('/\S/u', $valeur)) {
        throw new InvalidArgumentException('Vérifiez les champs obligatoires et leur longueur.');
    }
    return trim($valeur);
}

/** Lit une adresse e-mail et contrôle son format. */
function emailParametre(array $saisie): string
{
    $email = texteParametre($saisie, 'email', 254);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) throw new InvalidArgumentException('Adresse e-mail invalide.');
    return $email;
}

// Les mots de passe ne sont jamais réaffichés. La limite en octets suit celle de la connexion.
function hacherMot(array $saisie, ?string $ancien): string
{
    $mot = $saisie['nouveau'] ?? null;
    if (!is_string($mot) || strlen($mot) > 72 || !preg_match('/^[^\p{Cc}]{15,}$/uD', $mot)
        || !preg_match('/\S/u', $mot)) {
        throw new InvalidArgumentException('Le mot de passe doit contenir au moins 15 caractères et au plus 72 octets.');
    }
    if ($mot !== ($saisie['confirmation'] ?? null)) {
        throw new InvalidArgumentException('Les deux mots de passe ne correspondent pas.');
    }
    if ($ancien !== null && password_verify($mot, $ancien)) {
        throw new InvalidArgumentException('Choisissez un mot de passe différent du précédent.');
    }
    return password_hash($mot, PASSWORD_DEFAULT);
}

/** Rechercher et paginer les comptes sans transmettre leurs mots de passe aux vues. */
function listePersonnel(PDO $pdo, array $entree): array
{
    $recherche = ($entree['recherche'] ?? '') === '' ? '' : texteParametre($entree, 'recherche', 160);
    $profil = $entree['profil'] ?? '';
    $etat = $entree['etat'] ?? '';
    if (!is_string($profil) || ($profil !== '' && !isset(PROFILS[$profil]))
        || !in_array($etat, ['', '0', '1'], true)) throw new InvalidArgumentException('Filtre invalide.');
    $sql = " FROM personnel p LEFT JOIN medecins m ON m.ID_Medecin = p.ID_Medecin
        WHERE LOCATE(?, CONCAT_WS(' ', p.Nom, p.Email, p.ID_Medecin, m.Prenom, m.Nom, m.Postnom)) > 0";
    $params = [$recherche];
    if ($profil !== '') {
        $sql .= ' AND p.Profil = ?';
        $params[] = $profil;
    }
    if ($etat !== '') {
        $sql .= ' AND p.Actif = ?';
        $params[] = $etat;
    }
    $compter = $pdo->prepare("SELECT COUNT(*) $sql");
    $compter->execute($params);
    $total = (int) $compter->fetchColumn();
    $pages = max(1, (int) ceil($total / 10));
    $numero = min($pages, max(1, (int) filter_var($entree['numero'] ?? 1, FILTER_VALIDATE_INT)));
    $decalage = 10 * ($numero - 1);
    $req = $pdo->prepare("SELECT p.ID_Personnel, p.Nom, p.Email, p.Profil, p.Actif, p.Doit_Changer,
        p.ID_Medecin, CONCAT_WS(' ', m.Prenom, m.Nom, m.Postnom) AS praticien
        $sql ORDER BY p.Nom, p.ID_Personnel LIMIT 10 OFFSET $decalage");
    $req->execute($params);
    $lignes = $req->fetchAll(PDO::FETCH_ASSOC);
    return compact('recherche','profil','etat','total','pages','numero','lignes');
}

/** Lit un compte sans son mot de passe. */
function fichePersonnel(PDO $pdo, int $id): array
{
    $lecture = $pdo->prepare('SELECT ID_Personnel, Nom, Email, Profil, Actif, ID_Medecin, Revision, Doit_Changer
        FROM personnel WHERE ID_Personnel = ?');
    $lecture->execute([$id]);
    return $lecture->fetch(PDO::FETCH_ASSOC) ?: throw new DomainException('Compte introuvable.');
}

/** Médecins sans compte, avec celui déjà lié au compte modifié. */
function medecinsDisponibles(PDO $pdo, int $id): array
{
    // Une fiche reste rattachée à son compte même si celui-ci est désactivé.
    $req = $pdo->prepare("SELECT m.ID_Medecin, CONCAT_WS(' ', m.Prenom, m.Nom, m.Postnom) AS nom
        FROM medecins m LEFT JOIN personnel p ON p.ID_Medecin = m.ID_Medecin
        WHERE p.ID_Personnel IS NULL OR p.ID_Personnel = ? ORDER BY m.Nom, m.Prenom, m.ID_Medecin");
    $req->execute([$id]);
    return $req->fetchAll(PDO::FETCH_ASSOC);
}

/** La révision augmente à chaque modification. Une valeur différente signale une fiche périmée. */
function verifierRevision(array $saisie, array $fiche): void
{
    if (($saisie['revision'] ?? null) !== (string) $fiche['Revision']) {
        throw new DomainException('Cette fiche a changé. Rouvrez-la avant de continuer.');
    }
}

/** Applique l’action choisie. Appelée dans la transaction ouverte par enregistrerParametres(). */
function ecrirePersonnel(PDO $pdo, string $mode, int $id, array $saisie, ?array $cible, bool $moi): void
{
    if ($mode === 'activer' || $mode === 'desactiver') {
        if ($moi) throw new DomainException('Vous ne pouvez pas désactiver votre propre compte.');
        $actif = (int) ($mode === 'activer');
        if ((int) $cible['Actif'] === $actif) throw new DomainException('Ce compte est déjà dans cet état.');
        $pdo->prepare('UPDATE personnel SET Actif = ?, Revision = Revision + 1 WHERE ID_Personnel = ?')
            ->execute([$actif, $id]);
        return;
    }
    if ($mode === 'mot' || $mode === 'reinitialiser') {
        if (($mode === 'mot') !== $moi) throw new DomainException('Action interdite.');
        $hash = hacherMot($saisie, $cible['Mot_De_Passe']);
        // Un mot de passe donné par l’administrateur est temporaire. Doit_Changer impose son remplacement.
        $pdo->prepare('UPDATE personnel SET Mot_De_Passe = ?, Doit_Changer = ?, Revision = Revision + 1,
            Echecs = 0, Bloque_Jusqua = NULL WHERE ID_Personnel = ?')->execute([$hash, (int) !$moi, $id]);
        return;
    }
    $nom = texteParametre($saisie, 'nom', 100);
    $email = emailParametre($saisie);
    $profil = texteParametre($saisie, 'profil', 24);
    if (!isset(PROFILS[$profil])) throw new InvalidArgumentException('Profil inconnu.');
    if ($moi && $profil !== 'administrateur') throw new DomainException('Vous ne pouvez pas retirer votre propre rôle administrateur.');
    $medecin = null;
    if ($profil === 'medecin') {
        $medecin = texteParametre($saisie, 'medecin', 10);
        $req = $pdo->prepare('SELECT ID_Medecin FROM medecins WHERE ID_Medecin = ?');
        $req->execute([$medecin]);
        if ($req->fetchColumn() !== $medecin) throw new InvalidArgumentException('Choisissez une fiche médecin valide.');
    }
    if ($mode === 'ajouter') {
        $hash = hacherMot($saisie, null);
        $pdo->prepare('INSERT INTO personnel (Nom, Email, Profil, ID_Medecin, Mot_De_Passe, Doit_Changer)
            VALUES (?, ?, ?, ?, ?, 1)')->execute([$nom, $email, $profil, $medecin, $hash]);
    } elseif ($mode === 'modifier') {
        $pdo->prepare('UPDATE personnel SET Nom = ?, Email = ?, Profil = ?, ID_Medecin = ?,
            Revision = Revision + 1 WHERE ID_Personnel = ?')->execute([$nom, $email, $profil, $medecin, $id]);
    } else {
        throw new InvalidArgumentException('Action invalide.');
    }
}

/** Confirmer l’identité de l’auteur puis verrouiller les comptes dans un ordre stable.
 * Le mot de passe personnel ne permet de modifier que son propre compte.
 */
function enregistrerParametres(PDO $pdo, array $agent, string $mode, int $id, array $saisie): void
{
    $auteur = (int) $agent['ID_Personnel'];
    $moi = $auteur === $id;
    if (!in_array($mode, ['mot','clinique','ajouter','modifier','activer','desactiver','reinitialiser'], true)
        || (in_array($mode, ['clinique','ajouter'], true) !== ($id === 0))
        || ($mode === 'mot' ? !$moi : ($agent['Profil'] !== 'administrateur' || $agent['Doit_Changer']))) {
        throw new DomainException('Action interdite.');
    }
    // Chaque enregistrement demande à l’agent de retaper son propre mot de passe.
    $mot = $saisie['actuel'] ?? '';
    $preuve = is_string($mot) ? verifierIdentifiants($pdo, $agent['Email'], $mot) : null;
    if (!$preuve || (int) $preuve['ID_Personnel'] !== $auteur) {
        throw new InvalidArgumentException('Mot de passe actuel incorrect ou accès temporairement bloqué.');
    }
    $pdo->beginTransaction();
    try {
        $req = $pdo->prepare('SELECT ID_Personnel, Profil, Mot_De_Passe, Actif, Revision, Doit_Changer
            FROM personnel WHERE ID_Personnel IN (?, ?) ORDER BY ID_Personnel FOR UPDATE');
        $req->execute([$auteur, $id]);
        $comptes = $req->fetchAll(PDO::FETCH_UNIQUE | PDO::FETCH_ASSOC);
        $courant = $comptes[$auteur] ?? null;
        // Le compte de l’auteur a pu être modifié ou désactivé pendant la saisie.
        if (!$courant || !$courant['Actif'] || $courant['Revision'] !== $agent['Revision']
            || $courant['Profil'] !== $agent['Profil'] || $courant['Revision'] !== $preuve['Revision']) {
            throw new DomainException('Votre accès a changé. Reconnectez-vous.');
        }
        if ($mode === 'clinique') {
            enregistrerClinique($pdo, $saisie);
        } else {
            $cible = $comptes[$id] ?? null;
            if ($id && !$cible) throw new DomainException('Compte introuvable.');
            if ($id) verifierRevision($saisie, $cible);
            ecrirePersonnel($pdo, $mode, $id, $saisie, $cible, $moi);
        }
        if ($moi) {
            $req->execute([$auteur, $auteur]);
            $maj = $req->fetch(PDO::FETCH_ASSOC);
        }
        $pdo->commit();
    } catch (\Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        // MariaDB renvoie le code 1062 quand une valeur unique existe déjà.
        if ($e instanceof \PDOException && ($e->errorInfo[1] ?? null) === 1062) {
            throw new InvalidArgumentException('Cette adresse e-mail ou cette fiche médecin est déjà utilisée.');
        }
        throw $e;
    }
    // Garder uniquement la session qui a confirmé le changement personnel.
    if ($moi) ouvrirSessionAgent($maj);
}
