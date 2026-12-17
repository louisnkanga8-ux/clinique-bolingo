# Espace du personnel

Le serveur PHP doit servir uniquement le dossier `public`. Ouvrir [la gestion locale](http://127.0.0.1:8877/gestion/). Les anciens fichiers de `gestion/html` redirigent vers ce serveur local. Les vues PHP restent en dehors de la racine publique.

## Accès de démonstration

| Profil | Adresse fictive | Rubriques |
|---|---|---|
| Administrateur | admin@bolingo.test | Les huit rubriques de gestion |
| Réceptionniste | accueil@bolingo.test | Accueil, rendez-vous, patients, médecins, spécialités et salles |
| Médecin | medecin@bolingo.test | Rendez-vous et créneaux libres du médecin associé au compte |

Sur le poste de développement configuré, les mots de passe sont protégés par le compte Windows et restent hors du dépôt. Depuis PowerShell, remplacer `admin` par `accueil` ou `medecin` pour choisir le profil.

```powershell
Set-Location "$env:USERPROFILE\Documents\Codex\Bolingo-local"
.\Acces-Personnel.ps1 admin
```

## Installation sur une autre base de démonstration

Importer `database/05-personnel.sql` après le schéma initial. Le compte PHP a besoin de SELECT sur `personnel` et de UPDATE pour les seules colonnes `Echecs` et `Bloque_Jusqua`, en plus des droits de consultation du planning.

Le script CLI `php database/creer-personnel-demo.php` requiert une base locale fictive nommée `bolingo_local` ou `bolingo_validation` et le médecin de démonstration DEMO01. Utiliser les variables BOLINGO_DB_* avec l’hôte 127.0.0.1 et un compte autorisé à créer les lignes de personnel. Définir dans le processus les trois secrets distincts BOLINGO_TEST_ADMIN, BOLINGO_TEST_ACCUEIL et BOLINGO_TEST_MEDECIN de 16 à 72 octets. Seuls les hachages sont enregistrés dans MariaDB. Le script conserve les comptes existants.

## Repères PHP

1. Le formulaire `gestion/vues/connexion.php` envoie les identifiants par POST et transmet un jeton lié à la session.
2. `backend/personnel.php` recherche le compte par adresse e-mail avec PDO et vérifie le mot de passe avec `password_verify()`. Après cinq erreurs, la connexion est suspendue cinq minutes.
3. `public/gestion/index.php` relit le profil actif et vérifie la page demandée avec la liste PAGES avant d’inclure la vue. Les menus ordinateur et mobile utilisent cette même liste.
4. La session du personnel expire après 30 minutes d’inactivité. La déconnexion via le menu du compte conserve la session patient.

## Lire les rendez-vous

L’accueil de la gestion affiche un aperçu de cinq rendez-vous. La rubrique **Rendez-vous** donne accès à la liste complète, par pages de dix, en commençant par les consultations en cours ou à venir. La date et la recherche délimitent les compteurs. Le filtre de statut affine la liste. La cloche ouvre les demandes en attente.

1. Dans `public/gestion/index.php`, PHP vérifie le compte connecté avant de charger la liste.
2. Dans `backend/liste-rendez-vous.php`, la requête `SELECT` choisit les colonnes utiles. Chaque `JOIN` relie un identifiant à sa fiche dans les tables des patients, des médecins et des salles. Pour le profil médecin, `WHERE r.Medecin = ?` limite la lecture au praticien associé au compte.
3. `fetchAll(PDO::FETCH_ASSOC)` fournit une ligne par rendez-vous avec des clés telles que `patient_nom`. Dans `gestion/vues/tableau-rdv.php`, `foreach` parcourt ces lignes et `echapper()` protège les valeurs affichées.
4. Le script `public/gestion/rendez-vous.js` vérifie les changements toutes les 15 secondes quand l’onglet est visible. Une fiche ouverte reste stable jusqu’au retour à la liste. Cette actualisation ne repousse pas la fin de session.

## Vérification

Ouvrir chaque profil successivement. Vérifier que la réception ne peut pas ouvrir `/gestion/?page=rapports`, même directement. Vérifier que le médecin ne voit que son planning. Après déconnexion, une page protégée doit ramener au formulaire.

Comparer la référence du reçu patient avec la ligne de la rubrique Rendez-vous, puis ouvrir Fiche. Tester le filtre par date, le statut et la recherche par référence ou ID patient. Le médecin affecté au rendez-vous doit le voir dans son planning. Les autres médecins ne doivent pas le voir.

## Modifier une consultation

Installer [le journal et les droits nécessaires](../database/README.md#suivi-des-rendez-vous). Ouvrir **Rendez-vous → Fiche**, puis choisir une action et confirmer. Le médecin ouvre la fiche depuis son planning.

| Action | Profils autorisés | Conditions |
| --- | --- | --- |
| Reporter | Administration et réception | Rendez-vous confirmé ou reporté. Choisir un autre créneau disponible dans les 28 prochains jours avec le même médecin et la même durée. |
| Annuler | Administration et réception | Rendez-vous en attente, confirmé ou reporté. |
| Marquer comme terminé | Administration, réception et médecin affecté | Rendez-vous confirmé ou reporté, dès son heure de début à Kinshasa. |

Chaque changement crée une notification dans la cloche du patient. Un report y indique les deux horaires. Un rendez-vous annulé ou terminé reste consultable dans l’historique.

Pour tester, utiliser une réservation fictive. Ouvrir deux fois la fiche, effectuer un report dans un onglet et vérifier que l’autre onglet refuse une modification sur la fiche périmée. Contrôler le nouveau créneau dans le planning et la notification dans l’espace patient.

## Gestion des patients

L’administration et la réception ouvrent **Patients** ou suivent le lien du patient sur la fiche d’un rendez-vous. Le profil médecin conserve uniquement son planning.

- Rechercher un nom, un prénom, un postnom ou un ID. Les filtres de sexe et de province se combinent avec le texte. Les compteurs suivent les résultats.
- Ouvrir **Fiche** pour retrouver les coordonnées et les consultations reliées à l’ID exact du patient. La liste des patients et celle des consultations proposent dix lignes par page.
- Avant une inscription, rechercher le patient pour éviter de créer un second dossier. **Ajouter un patient** attribue un ID et enregistre une notification dans l’espace patient. Sur la base de démonstration, tester cet ID dans une fenêtre privée sur le site public.
- **Modifier les coordonnées** permet de corriger le téléphone, la province, la ville et la commune. L’identité, l’ID et les consultations restent inchangés. Tester dans deux onglets pour vérifier qu’une ancienne fiche ne peut pas écraser une correction plus récente.

Configurer [les droits SQL des patients](../database/README.md#annuaire-des-patients) avant le premier essai. Utiliser uniquement des données fictives.

Les rubriques Médecins, Spécialités, Salles et Rapports restent des démonstrations.
