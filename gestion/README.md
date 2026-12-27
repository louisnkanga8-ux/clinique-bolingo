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

Importer `database/05-personnel.sql` après le schéma initial et compléter les migrations jusqu’à [08-parametres.sql et ses droits](../database/README.md#paramètres-et-comptes-du-personnel).

Le script CLI `php database/creer-personnel-demo.php` requiert une base locale fictive nommée `bolingo_local` ou `bolingo_validation` et le médecin de démonstration DEMO01. Utiliser les variables BOLINGO_DB_* avec l’hôte 127.0.0.1 et un compte autorisé à créer les lignes de personnel. Définir dans le processus les trois secrets distincts BOLINGO_TEST_ADMIN, BOLINGO_TEST_ACCUEIL et BOLINGO_TEST_MEDECIN de 16 à 72 octets. Seuls les hachages sont enregistrés dans MariaDB. Le script conserve les comptes existants.

## Repères PHP

1. Le formulaire `gestion/vues/connexion.php` envoie les identifiants par POST et transmet un jeton lié à la session.
2. `backend/personnel.php` recherche le compte par adresse e-mail avec PDO et vérifie le mot de passe avec `password_verify()`. Après cinq erreurs, la connexion est suspendue cinq minutes.
3. `public/gestion/index.php` relit le profil actif et vérifie la page demandée avec la liste PAGES avant d’inclure la vue. Les menus ordinateur et mobile utilisent cette même liste.
4. La session du personnel expire après 30 minutes d’inactivité. La déconnexion via le menu du compte conserve la session patient.

## Lire les rendez-vous

L’accueil de la gestion affiche le prochain rendez-vous, le nombre de rendez-vous par statut (`gestion/vues/synthese-accueil.php`) et un aperçu de cinq rendez-vous groupés par jour (`gestion/vues/agenda-accueil.php`). Les fiches communes à l’accueil, à la liste et au planning sont dans `gestion/vues/fiches-rdv.php`. La rubrique **Rendez-vous** donne accès à la liste complète, par pages de dix, en commençant par les consultations en cours ou à venir. La date et la recherche délimitent les compteurs. Le filtre de statut affine la liste. La cloche ouvre les demandes en attente.

1. Dans `public/gestion/index.php`, PHP vérifie le compte connecté avant de charger la liste.
2. Dans `backend/liste-rendez-vous.php`, la requête `SELECT` choisit les colonnes utiles. Chaque `JOIN` relie un identifiant à sa fiche dans les tables des patients, des médecins et des salles. Pour le profil médecin, `WHERE r.Medecin = ?` limite la lecture au praticien associé au compte.
3. `fetchAll(PDO::FETCH_ASSOC)` fournit une ligne par rendez-vous avec des clés telles que `patient_nom`. Dans `gestion/vues/tableau-rdv.php`, `foreach` parcourt ces lignes et `echapper()` protège les valeurs affichées.
4. Le script `public/gestion/rendez-vous.js` vérifie les changements toutes les 15 secondes quand l’onglet est visible. Une fiche ouverte reste stable jusqu’au retour à la liste. Cette actualisation ne repousse pas la fin de session.

## Vérification

Ouvrir chaque profil successivement. Vérifier que la réception ne peut pas ouvrir `/gestion/?page=rapports`, même directement. Vérifier que le médecin ne voit que son planning. Après déconnexion, une page protégée doit ramener au formulaire.

Comparer la référence du reçu patient avec la ligne de la rubrique Rendez-vous, puis choisir **Ouvrir la fiche**. Tester le filtre par date, le statut et la recherche par référence ou ID patient. Le médecin affecté au rendez-vous doit le voir dans son planning. Les autres médecins ne doivent pas le voir.

## Modifier une consultation

Installer [le journal et les droits nécessaires](../database/README.md#suivi-des-rendez-vous). Ouvrir **Rendez-vous → Ouvrir la fiche**, puis choisir une action et confirmer. Le médecin ouvre la fiche depuis son planning.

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
- Cliquer sur le nom du patient pour retrouver les coordonnées et les consultations reliées à l’ID exact du patient. La liste des patients et celle des consultations proposent dix lignes par page.
- Avant une inscription, rechercher le patient pour éviter de créer un second dossier. **Ajouter un patient** attribue un ID et enregistre une notification dans l’espace patient. Sur la base de démonstration, tester cet ID dans une fenêtre privée sur le site public.
- **Modifier les coordonnées** permet de corriger le téléphone, la province, la ville et la commune. L’identité, l’ID et les consultations restent inchangés. Tester dans deux onglets pour vérifier qu’une ancienne fiche ne peut pas écraser une correction plus récente.

Configurer [les droits SQL des patients](../database/README.md#annuaire-des-patients) avant le premier essai. Utiliser uniquement des données fictives.

## Gestion des médecins

Appliquer les [droits SQL](../database/README.md#gestion-des-médecins) avant le premier essai. La réception et l’administration peuvent rechercher un praticien par nom, spécialité ou ID. La fiche réunit les horaires, les absences et les consultations du médecin, avec des liens vers les patients et les rendez-vous.

L’administration peut ajouter un médecin, corriger sa fiche, créer ou modifier une plage et la retirer après confirmation. Elle seule voit les motifs internes des absences. Le médecin conserve son planning personnel. Créer une fiche ne crée aucun compte de connexion. Le nom et la spécialité sont ceux du dossier courant, y compris sur les anciens rendez-vous.

### Vérification sur données fictives

1. Depuis **Médecins**, ajouter un praticien fictif et choisir une spécialité. Vérifier sa présence dans l’annuaire public après actualisation.
2. Dans **Fiche**, ajouter un horaire sur un jour ouvré des 28 prochains jours, par exemple de 9 h à 12 h. Vérifier les heures proposées sur le site public quand une salle est libre.
3. Déclarer une absence de 10 h à 11 h. Actualiser le site public et vérifier le retrait des créneaux concernés. Dans la gestion, ouvrir **Modifier**, puis **Annuler cette absence** et confirmer le retrait.
4. Réserver un créneau de test puis vérifier qu’une absence sur ce créneau ou la désactivation de l’horaire est refusée. Un rendez-vous en cours ou à venir doit être traité avant de retirer sa plage.
5. Vérifier en réception que la fiche est consultable sans commande d’édition ni motif interne. Le profil médecin accède uniquement à son propre planning.

## Gestion des salles

Configurer les [droits SQL des salles](../database/README.md#gestion-des-salles). Dans **Salles**, rechercher par nom, identifiant ou équipement. Le filtre compte les horaires actifs dont la date de fin est aujourd’hui ou plus tard. Une salle ayant des horaires peut déjà être réservée ou fermée.

L’administration crée et corrige les fiches. La réception consulte les horaires, les fermetures et les rendez-vous sans voir les motifs internes. Le profil médecin conserve son propre planning. Un changement de nom s’affiche aussi sur les anciens rendez-vous liés à cet identifiant.

### Essais sur la base de démonstration

1. Ajouter une salle fictive et son équipement. Vérifier qu’elle figure dans le filtre **Sans horaire**.
2. Ouvrir la fiche et ajouter un horaire hebdomadaire de 9 h à 12 h, un jour où un médecin est disponible. Vérifier que le formulaire refuse un second horaire qui recouvre le premier.
3. Choisir **Planifier une fermeture** de 10 h à 11 h, puis actualiser le calendrier public. Si une autre salle est libre, le créneau reste proposé. Pour constater le retrait du créneau, tester une plage où seule cette salle est ouverte.
4. Ouvrir **Modifier** puis **Annuler cette fermeture** et confirmer. Réserver un créneau fictif et consulter la salle attribuée depuis la fiche du rendez-vous.
5. Sur la salle attribuée, tenter de fermer ce créneau ou de retirer son horaire. La gestion doit afficher la référence du rendez-vous en conflit et conserver la réservation.
6. Tester en réception et vérifier que les commandes de modification sont absentes. Ouvrir la même fiche dans deux onglets administrateur et vérifier que le second enregistrement est refusé après une modification dans le premier.

## Gestion des spécialités

Appliquer la [migration et les droits SQL](../database/README.md#gestion-des-spécialités). La réception peut consulter le catalogue et les équipes. L’administration ajoute et renomme les spécialités et choisit celle de chaque médecin. Le profil médecin conserve son planning personnel.

### Essais sur une base de démonstration

1. Dans **Spécialités**, chercher « cardio » et ouvrir la fiche. Vérifier les médecins affichés et le compteur.
2. Ajouter une spécialité fictive et sélectionner **Sans médecin**. La spécialité reste en gestion. Vérifier qu’une seconde saisie du même nom est refusée.
3. Depuis la fiche, choisir **Associer un médecin**. Vérifier la spécialité précédente avant de confirmer. La nouvelle affectation la remplace, y compris dans l’affichage des anciens rendez-vous. On peut aussi choisir une spécialité dans le formulaire **Médecins**.
4. Ouvrir **Voir dans l’annuaire** et vérifier le filtre. Actualiser la page **Services** et le parcours de rendez-vous. Une spécialité avec médecin est visible même sans créneau, mais la réservation exige une plage libre.
5. Renommer la spécialité puis contrôler les fiches liées. Ouvrir deux onglets sur le même formulaire et vérifier qu’une modification dans le premier empêche d’enregistrer une version périmée dans le second.
6. Se connecter en réception. Vérifier l’absence de boutons d’édition et le refus d’accès à `/gestion/?page=specialites&mode=ajouter`.

## Rapports et statistiques

Ouvrir [Rapports](http://127.0.0.1:8877/gestion/?page=rapports) avec le compte administrateur. Le module lit les tables déjà utilisées pour les consultations et le planning. Aucune nouvelle table à installer.

- Le rapport s’ouvre sur le mois en cours à Kinshasa. Les deux dates sont incluses. **Toutes les dates** couvre la période entre le premier et le dernier rendez-vous. Si la base est vide, la période par défaut est le mois courant.
- Le rapport utilise le statut et la date actuels de chaque rendez-vous ainsi que la spécialité actuelle du médecin. Une consultation reportée est comptée à sa nouvelle date. Une annulation compte dans les graphiques, sans réserver de temps.
- L’évolution est quotidienne jusqu’à 42 jours, mensuelle jusqu’à 731 jours, puis annuelle. Les périodes intermédiaires vides restent affichées. Sur une seule journée, seul le total est affiché. **Voir tous les chiffres** donne le détail du graphique.
- Chaque anneau montre le taux d’occupation d’une salle ou d’un médecin. À partir de huit fiches, les six qui ont le plus d’heures réservées sont visibles et les autres s’ouvrent avec **Voir les autres**. L’impression les montre toutes.
- **Réservées** cumule les heures des rendez-vous en attente, confirmés, reportés et terminés. Les horaires qui se chevauchent sont fusionnés. Un horaire incomplet est exclu si la durée ou la tranche horaire ne permet pas de déduire l’heure de fin.
- **Ouverture** représente les horaires hebdomadaires actuellement enregistrés, sur leurs dates de validité, déduction faite des fermetures ou absences. Il s’agit d’une estimation pour les périodes passées si les horaires ont été modifiés depuis.
- **Taux** divise les secondes réservées pendant les heures ouvertes par les secondes d’ouverture. Un tiret signale l’absence d’ouverture. Les durées affichées sont arrondies à la minute.

### Vérifications sur une base de démonstration

1. Sélectionner **Toutes les dates**. Comparer le total du tableau de bord avec la somme des statuts, des spécialités et des colonnes de l’évolution.
2. Choisir la même date de début et de fin puis **Afficher**. Comparer avec la rubrique **Rendez-vous** filtrée sur cette journée. Une journée vide doit afficher zéro, une période inversée doit afficher une erreur.
3. Vérifier une ressource ouverte de 8 h à 12 h et fermée de 10 h à 11 h. Avec un rendez-vous de 9 h à 9 h 30, le taux attendu est de 16,7 % (30 minutes sur 180).
4. Choisir **Imprimer / PDF** puis la destination **Enregistrer au format PDF**. Vérifier que la période, les graphiques et toutes les lignes sont présents. Les menus et les noms de patients sont absents.
5. Vérifier que la réception et les médecins ne peuvent pas ouvrir directement cette rubrique.

Le calcul se trouve dans `backend/rapports.php`, la présentation dans `gestion/vues/rapports.php` et le bouton d’impression dans `public/gestion/rapports.js`.


## Paramètres et accès du personnel

Appliquer [la migration 08 et les droits](../database/README.md#paramètres-et-comptes-du-personnel). Utiliser uniquement des comptes fictifs pour les essais. Les accès de démonstration fournis par le script local ne sont pas synchronisés avec les changements effectués dans le site. Conserver un compte administrateur fonctionnel.

1. Avec le compte administrateur, ouvrir [Paramètres → Personnel](http://127.0.0.1:8877/gestion/?page=parametres). Choisir **Ajouter un compte** et le rôle **Médecin**. Choisir une fiche libre. Chaque compte médecin a une seule fiche et chaque fiche un seul compte.
2. Saisir un mot de passe temporaire distinct, le confirmer puis renseigner son propre mot de passe administrateur. Minimum de 15 caractères et maximum de 72 octets pour les nouveaux mots de passe. Transmettre le mot de passe temporaire en privé. Aucun e-mail automatique n’est envoyé.
3. Ouvrir une fenêtre privée et se connecter avec le compte créé. Remplacer le mot de passe temporaire. Vérifier que seul le planning du médecin associé est accessible. Pour changer son propre mot de passe ensuite, ouvrir **Profil → Mon mot de passe**.
4. Dans la première fenêtre, choisir **Gérer** puis tester une réaffectation, un changement de rôle, une réinitialisation et une désactivation. Après chaque modification, actualiser la fenêtre privée pour vérifier la révocation de l’ancienne session. Un changement vers un rôle non médical libère la fiche. La désactivation conserve le rattachement, les consultations et les horaires. Pour retirer les disponibilités, utiliser **Médecins**.
5. Vérifier que l’administrateur ne peut pas se désactiver ou se retirer son propre rôle. La réception et les médecins ne doivent pas accéder aux paramètres. Les permissions suivent les rôles définis dans `backend/personnel.php`.
6. Dans [Paramètres → Clinique](http://127.0.0.1:8877/gestion/?page=parametres&mode=clinique), tester les coordonnées et les heures d’accueil du lundi au vendredi. Actualiser la page Contact et le pied de page. Les horaires du week-end restent ceux du site. Les plannings des médecins et des salles déterminent les créneaux réservables.
7. Tester une autre durée sur le planning patient puis rétablir la valeur initiale. Les réservations existantes gardent leur durée. La préférence pour les demandes en attente agit uniquement sur le témoin de la cloche de gestion.

Le traitement est réparti entre `backend/personnel.php` pour la connexion, `backend/parametres.php` pour les comptes et `backend/clinique.php` pour les coordonnées. Le contrôleur commun se trouve dans `gestion/controleur-parametres.php`.
