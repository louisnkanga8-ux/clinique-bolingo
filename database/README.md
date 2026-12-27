# Base Bolingo et raccordement PHP

Le formulaire public enregistre le patient et sa notification lors de la confirmation finale. Le serveur doit exécuter PHP et disposer du pilote PDO MySQL. L’inscription ouvre une session et la cloche récupère la confirmation dans MariaDB.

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

### Contrôler le planning avant le raccordement

Dans phpMyAdmin, sélectionner la base de préparation contenant une copie autorisée des données, puis exécuter [controle-conflits-planning.sql](controle-conflits-planning.sql). Ce contrôle en lecture seule reprend les trois statuts qui occupent un créneau dans le backend, y compris « Reporté ». La première ligne donne le total des paires distinctes et le nombre de conflits par motif. Chaque ligne de détail contient la date, les deux références et leurs horaires. La valeur 1 signale le médecin, la salle ou le patient en commun.

Sur les 10 000 rendez-vous du fichier d’Anna, cette règle donne **114 paires distinctes concernant 226 rendez-vous**. On compte 10 paires pour un médecin, 86 pour une salle et 19 pour un patient. Une paire cumule deux motifs. Le bilan précédent de 2, 34 et 6 porte sur les seuls statuts « Confirmé » et « En attente ».

Pour chaque paire, la clinique vérifie les deux références et décide si le statut, la salle ou l’horaire doit changer. Après les corrections approuvées, relancer le contrôle sur la base de préparation. Conserver le rapport détaillé avec les données de travail privées de la clinique.

## Lancer et vérifier l’inscription

Définir les variables d’environnement côté serveur. `BOLINGO_DB_USER` et `BOLINGO_DB_PASSWORD` fournissent les accès d’un compte applicatif. `BOLINGO_DB_HOST`, `BOLINGO_DB_PORT` et `BOLINGO_DB_NAME` prennent par défaut les valeurs `127.0.0.1`, `3306` et `gestion_de_rendezvous_medicaux`. Le compte utilisé pour importer le schéma peut être distinct du compte applicatif.

Depuis la racine du projet, lancer `php -S 127.0.0.1:8877 -t public`, puis ouvrir [la page d’inscription](http://127.0.0.1:8877/html/inscription.html). Pour Windows avec PHP portable, activer au besoin le pilote en ajoutant `-d extension_dir=chemin/vers/php/ext -d extension=pdo_mysql` après `php`. Un serveur de fichiers statiques comme Live Server ne peut pas exécuter le contrôleur.

1. Utiliser des données fictives sur la base de développement. Remplir les deux premières étapes, vérifier le récapitulatif et confirmer. Les huit champs sont transmis ensemble au dernier clic.
2. Le contrôleur `public/api/inscription.php` vérifie le jeton CSRF et retrouve la clé de la tentative en session. Il appelle `Bolingo\inscrirePatient()` dans `backend/inscription.php`. Le service valide les champs, écrit le dossier et la notification dans une transaction et renvoie l’ID web (PAT et sept chiffres).
3. Comparer l’ID affiché et celui de la cloche avec la requête suivante. Remplacer la valeur d’exemple par l’ID obtenu.

```sql
SELECT p.ID_Patient, n.Type_Message, n.Cree_Le
FROM patients AS p
JOIN notifications_patient AS n ON n.ID_Patient = p.ID_Patient
WHERE p.ID_Patient = 'PAT0000001' AND n.Type_Message = 'inscription_confirmee';
```

Un rafraîchissement restaure la confirmation via la session PHP. Une nouvelle tentative du même envoi réutilise sa clé. La cloche charge les confirmations d’inscription du patient en session. Ouvrir un message enregistre la date de lecture.

## Connexion locale de démonstration

Le serveur PHP intégré, lancé sur 127.0.0.1, autorise la connexion avec le seul ID web dans les bases de test `bolingo_local` et `bolingo_validation` hébergées sur le poste. Configurer `BOLINGO_DB_NAME` en conséquence. Réserver ces bases aux dossiers fictifs. Le mode ID seul suppose que toute personne connaissant l’ID peut ouvrir le profil de test. Pour les dossiers réels, prévoir une vérification d’identité indépendante.

Après le script 08, appliquer [09-connexion-patient.sql](09-connexion-patient.sql) sur chaque base de démonstration puis donner au compte PHP les droits suivants. Remplacer `bolingo_local` par `bolingo_validation` pour les tests.

```sql
GRANT SELECT, UPDATE (Echecs, Echeance)
    ON bolingo_local.limite_connexion_patient TO 'bolingo_web'@'127.0.0.1';
```

Sur une même base, tous les navigateurs du poste partagent un compteur. Cinq ID de bon format mais inconnus dans une période de cinq minutes déclenchent une pause de cinq minutes à partir du dernier échec. Une connexion réussie remet le compteur à zéro. Pendant la pause, le serveur renvoie le statut HTTP 429 et le nombre de secondes restantes dans `Retry-After`. Les nouveaux essais pendant la pause ne la prolongent pas. Le compteur ne stocke aucun ID patient.

Le compte applicatif doit pouvoir lire les colonnes ID_Patient, Nom, Postnom et Prenom de patients, lire inscriptions_web et notifications_patient, et modifier Lu_Le dans notifications_patient, en complément des droits d’inscription. Le serveur limite la lecture et la mise à jour au patient en session. Le bouton de déconnexion détruit la session. Les sessions patient et personnel expirent après 30 minutes sans activité ou 8 heures après la connexion, même en cas d’activité régulière. Le serveur contrôle ces délais à la requête suivante. Les actualisations automatiques signalées par `X-Bolingo-Refresh` ne prolongent pas la session. Un changement de base ou la première installation de cette mise à jour impose de se reconnecter. Les deux durées se règlent dans [duree-session.php](../backend/duree-session.php).

Pour rejouer les tests, lancer `php database/test-connexion.php` avec le pilote PDO MySQL et les variables de la base locale `bolingo_validation`. Utiliser un compte de test pouvant créer des tables temporaires et lire la structure du compteur. Conserver les droits restreints du compte web. Le script simule les échéances sur sa propre connexion sans attendre les délais réels.

## Étape 4 – Consulter les disponibilités

1. Sur une base locale de démonstration, importer si nécessaire `03-planning-demo.sql` après les deux premiers fichiers. Le script ajoute huit médecins et deux salles si les tables des médecins, des salles et des rendez-vous sont vides. Les horaires fictifs sont valables un an à compter de l’import. Une seconde exécution laisse les données existantes intactes.
2. Accorder au compte PHP la lecture de `medecins`, `tranches_horaire`, `disponibilites_medecins` et `disponibilites_salles`. Pour les deux tables d’indisponibilités, lire seulement l’ID du médecin ou de la salle, les dates, les heures et le statut. Dans `rendezvous`, seules les colonnes `Medecin, Salle, Date, Statut, Heure_Debut, Heure_Fin, Duree_Minutes, Tranche_Horaire` sont utiles à cette étape.
3. Appliquer la [migration 07 et les droits des spécialités](#gestion-des-spécialités). Ouvrir `/html/medecins.html`. Rechercher « cardio » et sélectionner « Après-midi ». Le profil de cardiologie de la démonstration apparaît uniquement le matin. Revenir à « Indifférent » pour retrouver le profil.

### Comment PHP calcule les horaires

Le navigateur appelle `GET /api/planning.php`. Le point d’entrée ouvre la connexion PDO et appelle `planning()` dans `backend/planning.php`. Le code charge les plages sur 28 jours à l’heure de Kinshasa. Appliquer aussi la [migration 08 et ses droits](#paramètres-et-comptes-du-personnel). La durée du planning vient des paramètres de la clinique, initialement 30 minutes dans la base fournie.

Pour chaque début de consultation futur, `libre()` vérifie les conflits de médecin et `salleLibre()` cherche une salle ouverte sur toute la durée. Les rendez-vous en attente, confirmés et reportés bloquent leur créneau actuel. Une absence sur plusieurs jours est interprétée comme un intervalle continu. Les salles sont supposées interchangeables en attendant les règles de matériel par spécialité.

L’API renvoie les médecins, leurs spécialités et les horaires encore libres. Le site filtre ces données et compose un récapitulatif local. Les créneaux sont recalculés à l’ouverture de la page. Le calendrier du patient connecté écarte également ses propres rendez-vous.

## Étape 5 – Enregistrer et vérifier une demande

Appliquer `04-reservations.sql` à la base MariaDB après `01-schema.sql` et `02-inscriptions.sql`, avant de mettre à jour les API. Le fichier 03 est réservé aux démonstrations. Les anciennes notifications restent lisibles.

En complément des droits précédents, le compte PHP doit pouvoir lire et insérer dans `rendezvous`, modifier uniquement `Statut, Salle, Heure_Fin, Duree_Minutes, Tranche_Horaire` et lire `salles.ID_Salle`, `salles.Salle` et `notifications_patient.ID_RDV`. Il lui faut également SELECT, INSERT et UPDATE sur `verrous_planning` et `reservations_web`.

### Lecture du code PHP

1. `public/api/rendez-vous.php` lit le patient dans la session et vérifie le jeton CSRF. Le navigateur envoie le médecin, la date, l’heure et une clé de tentative. PHP détermine la salle, la durée et le statut.
2. `reserver()` dans `backend/reservation.php` ouvre une transaction. Une écriture sur la ligne du jour oblige les demandes concurrentes pour ce jour à attendre leur tour. Après contrôle, PHP enregistre le rendez-vous **En attente** et sa notification, puis valide la transaction. Une seconde tentative identique récupère la même référence.
3. `verifierDemande()` relit le planning sous le même verrou en excluant uniquement la demande concernée. Elle passe à **Confirmé** si une salle, le médecin et le patient sont libres sur toute la durée. Un conflit avéré entraîne le statut **Annulé** et libère le créneau. La notification finale est enregistrée avec le changement de statut.
4. Une panne après le premier enregistrement laisse la demande en attente. Ouvrir le reçu depuis la cloche et utiliser « Relancer la vérification ». Le reçu est toujours relu en base pour le patient de la session.

Pour tester avec deux comptes fictifs, ouvrir une fenêtre normale et une fenêtre privée, sélectionner le même médecin et le même horaire dans les deux, puis confirmer. Vérifier qu’une seule référence est créée. Actualiser le reçu puis le rouvrir depuis la cloche. La référence reste identique.

## Suivi des rendez-vous

Après les scripts 01, 02, 04 et 05, importer `06-suivi-rendez-vous.sql` avant de servir les nouvelles API, y compris celle de la cloche patient. Le script crée un journal vide sans modifier les rendez-vous existants.

Compléter les droits du compte PHP en adaptant la base, le compte et son hôte à votre installation.

```sql
GRANT UPDATE (Date, Heure_Debut) ON bolingo_local.rendezvous TO 'bolingo_web'@'127.0.0.1';
GRANT INSERT, SELECT (ID_Notification, Ancien_Debut, Nouveau_Debut)
    ON bolingo_local.suivi_rendezvous TO 'bolingo_web'@'127.0.0.1';
```

La gestion verrouille les jours concernés dans l’ordre chronologique et relit la fiche. Un report vérifie à nouveau le médecin, une salle et le patient sur toute la durée prévue. Le rendez-vous, la notification et le journal sont mis à jour dans une seule transaction. Si le report échoue, l’ancien créneau est conservé. Une écriture SQL directe ne suit pas ce protocole.

## Écarts à traiter pour les rendez-vous

- Le formulaire public accepte les 26 provinces de la RDC. L’export contient cinq libellés distincts, dont `Kasaï Oriental` écrit sans trait d’union. Le choix web est `Kasaï-Oriental`. La rubrique Patients regroupe les deux graphies pour le filtre et le décompte des provinces.
- L’inscription demande huit champs. Plusieurs colonnes sont facultatives dans le SQL historique. Le parcours web les exige et limite les noms, la ville et la commune à 50 caractères, le téléphone à 20.
- L’étape d’identité utilise le nom et l’ID du compte. La date de naissance, l’e-mail et le motif ne sont pas collectés lors de la réservation. Leur conservation reste à décider. Le champ `Motif` des indisponibilités décrit une absence du médecin ou de la salle.
- La table `specialites` regroupe les noms que les fiches médecins utilisent dans `medecins.Specialite`. Chaque service correspond à une spécialité. L’attribution de la salle et l’association au patient se font à la réservation.

## Connexion du personnel

Appliquer `05-personnel.sql` puis suivre le [guide des comptes et des droits](../gestion/README.md). Le script de création des trois comptes fictifs fonctionne uniquement en ligne de commande sur les bases locales de démonstration.

## Annuaire des patients

La [gestion des patients](../gestion/README.md#gestion-des-patients) réutilise les tables existantes, les droits de l’inscription publique et ceux de la consultation des rendez-vous. Compléter ces droits pour le compte PHP en adaptant la base et le compte à votre installation.

```sql
GRANT SELECT (Sexe, Province, Ville, Commune, Telephone),
      UPDATE (Province, Ville, Commune, Telephone)
ON bolingo_local.patients TO 'bolingo_web'@'127.0.0.1';
```

Une inscription depuis la réception suit le même parcours de création en base que sur le site public. Elle utilise une clé de tentative distincte et conserve la session du personnel. Le changement de coordonnées verrouille le dossier pendant la vérification de sa version et la mise à jour. Le profil médecin reste limité à son planning.

## Gestion des médecins

La gestion réutilise les tables existantes du script 01 et les verrous du script 04. Compléter les droits du compte PHP sur la base de démonstration choisie. Adapter le nom de la base, du compte et de l’hôte si nécessaire.

```sql
GRANT INSERT, UPDATE (Nom, Postnom, Prenom, Specialite)
  ON bolingo_local.medecins TO 'bolingo_web'@'127.0.0.1';
GRANT SELECT, INSERT, UPDATE (Jour_Semaine, Heure_Debut, Heure_Fin, Valide_Du, Valide_Au, Statut)
  ON bolingo_local.disponibilites_medecins TO 'bolingo_web'@'127.0.0.1';
GRANT SELECT, INSERT, UPDATE (Date_Debut, Date_Fin, Heure_Debut, Heure_Fin, Motif, Statut)
  ON bolingo_local.indisponibilites_medecins TO 'bolingo_web'@'127.0.0.1';
```

Les horaires suivent le jour de semaine et les dates de validité incluses. Une absence s’étend de l’heure de début du premier jour à l’heure de fin du dernier jour, à Kinshasa. Le retrait change le statut de la ligne. Le motif reste réservé à la gestion administrative. Voir les [essais sur données fictives](../gestion/README.md#gestion-des-médecins).


## Gestion des salles

Les trois tables sont déjà présentes dans `01-schema.sql`. Adapter le nom de base et le compte à l’installation. Les droits s’ajoutent à ceux de la gestion des rendez-vous.

```sql
GRANT SELECT, INSERT, UPDATE (Salle, Equipement)
  ON bolingo_local.salles TO 'bolingo_web'@'127.0.0.1';
GRANT SELECT, INSERT, UPDATE (Jour_Semaine, Heure_Debut, Heure_Fin, Valide_Du, Valide_Au, Statut)
  ON bolingo_local.disponibilites_salles TO 'bolingo_web'@'127.0.0.1';
GRANT SELECT, INSERT, UPDATE (Date_Debut, Date_Fin, Heure_Debut, Heure_Fin, Motif, Statut)
  ON bolingo_local.indisponibilites_salles TO 'bolingo_web'@'127.0.0.1';
```

Les ouvertures hebdomadaires et les fermetures ponctuelles utilisent les mêmes règles de dates que les médecins. La gestion écrit les statuts « Ouverte » et « Planifiée ». Le retrait conserve la ligne avec le statut « Inactif » ou « Annulée ». Les rendez-vous en attente, confirmés ou reportés sont protégés. L’équipement est descriptif tant que la clinique n’a pas défini les exigences de chaque spécialité. Voir les [essais sur données fictives](../gestion/README.md#gestion-des-salles).


## Gestion des spécialités

Après l'import des médecins, exécuter [07-specialites.sql](07-specialites.sql) dans la base sélectionnée. Cette étape est requise pour le catalogue, le planning et la réservation. Le script crée la table `specialites` et reprend les noms distincts renseignés dans `medecins.Specialite`. On peut le rejouer après un nouvel import. Il conserve les spécialités déjà créées et les fiches médecins.

Le compte PHP doit déjà disposer des [droits sur les médecins](#gestion-des-médecins). Ajouter les droits suivants en adaptant le nom de la base et le compte.

```sql
GRANT SELECT, INSERT (Nom), UPDATE (Nom)
  ON bolingo_local.specialites TO 'bolingo_web'@'127.0.0.1';
```

La fiche médecin conserve une seule spécialité. En cas de renommage, PHP met à jour le catalogue et les médecins liés dans une transaction. Une erreur annule les deux changements. Le planning et les écrans de rendez-vous affichent la spécialité actuelle du praticien, y compris sur les anciens rendez-vous. Les champs vides de l’import ne créent pas de spécialité. Voir les [essais en gestion](../gestion/README.md#gestion-des-spécialités).


## Paramètres et comptes du personnel

Exécuter [08-parametres.sql](08-parametres.sql) après les migrations précédentes, avant de charger la gestion ou le planning public. Conserver au moins une durée positive dans `tranches_horaire`. Ce script MariaDB peut être rejoué. Il complète `personnel` avec `Revision` et `Doit_Changer`, puis crée la fiche de la clinique à partir des coordonnées de démonstration. Il conserve les identifiants existants. Les sessions ouvertes avant cette mise à jour nécessitent une nouvelle connexion.

Ajouter ces droits au compte PHP en adaptant le nom de la base et du compte.

```sql
GRANT SELECT, INSERT (Nom, Email, Mot_De_Passe, Profil, ID_Medecin, Doit_Changer),
    UPDATE (Nom, Email, Mot_De_Passe, Profil, ID_Medecin, Actif, Echecs, Bloque_Jusqua, Revision, Doit_Changer)
    ON bolingo_local.personnel TO 'bolingo_web'@'127.0.0.1';
GRANT SELECT, UPDATE (Nom, Telephone, Email, Adresse, Ouverture, Fermeture, Duree, Alerte_Attente, Revision)
    ON bolingo_local.parametres_clinique TO 'bolingo_web'@'127.0.0.1';
```

Seuls le nom, les coordonnées et les heures d’accueil de semaine sont renvoyés par `GET /api/clinique.php`. La durée des nouvelles consultations est choisie dans `tranches_horaire`. La vérification d’une demande existante et le report utilisent sa durée enregistrée.

Les opérations d’administration nécessitent une session administrateur, le jeton CSRF et la confirmation du mot de passe actuel de l’administrateur. Les changements du compte incrémentent sa révision. À la requête suivante, une session ancienne est refusée même si un compte a été réactivé entre-temps. Voir les [essais de gestion](../gestion/README.md#paramètres-et-accès-du-personnel).
