# Base Bolingo et raccordement PHP

Le site public fonctionne actuellement en démonstration. Le code de `backend/` fournit au futur contrôleur PHP une connexion PDO et une opération d’inscription testable. Les fichiers publics n’écrivent pas encore en base.

## Installer le schéma

Utiliser MariaDB avec InnoDB et PHP 8 avec le pilote `pdo_mysql`. Choisir l’un des parcours suivants dans phpMyAdmin.

1. **Nouvelle base de développement.** Créer et sélectionner une base vide nommée `gestion_de_rendezvous_medicaux` en `utf8mb4_general_ci`. Importer `01-schema.sql`, puis `02-inscriptions.sql`. Le premier fichier crée les neuf tables d’Anna et initialise les cinq durées de consultation. Le second crée les tables de suivi des inscriptions web et des notifications.
2. **Base d’Anna déjà importée.** Sauvegarder la base, vérifier la présence des neuf tables de référence et appliquer uniquement `02-inscriptions.sql`, une fois. Pour reproduire l’export privé sur une machine autorisée, importer l’original dans une base vide puis suivre ce second parcours.

L’export complet contient des coordonnées et des rendez-vous. Le dépôt partage le schéma et les durées de référence. Conserver l’export original en dehors du répertoire servi par le site.

## Ce que contient l’export du 10 novembre 2026

| Données | Lignes |
| --- | ---: |
| Patients | 437 |
| Médecins | 500 |
| Salles | 100 |
| Rendez-vous | 10 000 |
| Tranches horaires | 5 |
| Disponibilités médecins / salles | 508 / 501 |
| Indisponibilités médecins / salles | 388 / 80 |

Les neuf tables possèdent une clé primaire. Le contrôle des lignes a trouvé zéro doublon de clé primaire et zéro référence orpheline sur les sept relations déclarées. Pour chacun des 10 000 rendez-vous, la différence entre début et fin correspond à la durée enregistrée et au libellé de tranche.

Le planning contient toutefois des réservations qui se recouvrent. En comptant les **paires** sur une même date parmi les statuts « Confirmé » et « En attente », on trouve 2 paires pour un même médecin, 34 pour une même salle et 6 pour un même patient. Ces décomptes peuvent se recouper. Deux intervalles qui se touchent seulement à l’heure de fin sont compatibles. La clinique devra arbitrer ces cas avant d’utiliser ce planning en service.

## Relier l’inscription au futur contrôleur

Définir les variables d’environnement côté serveur. `BOLINGO_DB_USER` et `BOLINGO_DB_PASSWORD` fournissent les accès d’un compte applicatif. `BOLINGO_DB_HOST`, `BOLINGO_DB_PORT` et `BOLINGO_DB_NAME` prennent par défaut les valeurs `127.0.0.1`, `3306` et `gestion_de_rendezvous_medicaux`. Le compte utilisé pour importer le schéma peut être distinct du compte applicatif.

Dans le futur contrôleur de confirmation, après vérification de la session et du jeton CSRF, appeler le service depuis la racine du projet :

```php
require_once __DIR__ . '/backend/connexion.php';
require_once __DIR__ . '/backend/inscription.php';

$idPatient = \Bolingo\inscrirePatient(\Bolingo\connexion(), $champsValidesDuParcours, $cleEnvoiEnSession);
```

- **Données du formulaire.** Fournir les huit champs `Nom`, `Postnom`, `Prenom`, `Sexe`, `Province`, `Ville`, `Commune` et `Telephone`. Réunir les valeurs des étapes validées. Le formulaire actuel désactive les étapes masquées, donc une lecture de la seule dernière étape omettrait les saisies précédentes.
- **Reprise et double clic.** Générer la clé avec `bin2hex(random_bytes(32))` côté serveur pour chaque nouveau parcours. La conserver en session pour toute nouvelle tentative de la même confirmation. La renouveler pour une nouvelle inscription. Elle sert à reconnaître un envoi répété et doit rester distincte du jeton CSRF.
- **Écriture.** Une transaction attribue un ID, insère le patient et sa notification, puis retourne l’ID après validation en base. Les anciens ID de type `PAT0001` sont conservés. La convention proposée pour les nouveaux ID web est `PAT` suivi de sept chiffres, compatible avec les dix caractères de la colonne. Deux soumissions de la même tentative obtiennent le même ID.
- **Affichage.** Le futur contrôleur remplacera la confirmation `DEMO-001` par l’ID retourné et redirigera après le POST. Il devra récupérer les notifications du patient authentifié par `ID_Patient`, par date puis par ID décroissants. La lecture renseigne `Lu_Le` sur une notification appartenant à ce patient. L’ID du dossier ne suffit pas à prouver l’identité.

## Écarts à traiter pour les rendez-vous

- Le formulaire public accepte les 26 provinces de la RDC. L’export contient cinq libellés distincts, dont `Kasaï Oriental` écrit sans trait d’union. Le choix web est `Kasaï-Oriental`. Prévoir cette correspondance lors des recherches ou agrégations.
- L’inscription demande huit champs. Plusieurs colonnes sont facultatives dans le SQL historique. Le parcours web les exige et limite les noms, la ville et la commune à 50 caractères, le téléphone à 20.
- La date de naissance, l’e-mail et le motif affichés dans la maquette de réservation sont absents des tables `patients` et `rendezvous`. Décider lesquels collecter avant de câbler ce formulaire. Le champ `Motif` des indisponibilités décrit une absence du médecin ou de la salle.
- Les spécialités proviennent de `medecins.Specialite`. Le serveur devra associer le service affiché à une spécialité et utiliser les identifiants du médecin, de la salle et du patient.
- La création, le report et l’annulation des rendez-vous restent à développer. À la confirmation, calculer l’heure de fin depuis la tranche, vérifier les disponibilités et absences, puis sérialiser les réservations concurrentes d’un même médecin, d’une même salle ou d’un même patient. Les clés étrangères seules ne détectent pas les chevauchements.
