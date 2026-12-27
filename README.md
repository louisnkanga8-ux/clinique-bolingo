# BOLINGO — Clinique Médicale

L’inscription en trois étapes utilise PHP et MariaDB. Le [guide de démarrage](database/README.md) décrit l’installation du schéma, les accès à la base et la vérification du dossier créé.

## Tester sur son poste

1. Installer PHP 8.1 ou supérieur avec le pilote `pdo_mysql`, ainsi que MariaDB. Dans phpMyAdmin, créer et sélectionner une base vide `bolingo_local` en `utf8mb4_general_ci`.
2. Depuis `database/`, importer les neuf fichiers SQL numérotés de `01-schema.sql` à `09-connexion-patient.sql` dans l’ordre. Le script 03 fournit les médecins, les salles et les créneaux de démonstration.
3. Configurer le compte applicatif et ses droits selon le [guide MariaDB](database/README.md). Définir dans le terminal `BOLINGO_DB_HOST=127.0.0.1`, `BOLINGO_DB_NAME=bolingo_local`, `BOLINGO_DB_USER` et `BOLINGO_DB_PASSWORD`. Si MariaDB utilise un autre port que 3306, définir aussi `BOLINGO_DB_PORT`. Pour tester la gestion, suivre la [création des comptes fictifs du personnel](gestion/README.md) avec des mots de passe propres au poste.
4. Depuis la racine du projet et dans ce même terminal, lancer `php -S 127.0.0.1:8877 -t public`. Ouvrir le [site public](http://127.0.0.1:8877/html/index.html) ou la [gestion](http://127.0.0.1:8877/gestion/).

Pour un premier essai, inscrire un patient fictif, réserver un créneau, puis ouvrir **Mon profil** et **Mes rendez-vous** depuis l’icône de compte. Dans la gestion, retrouver le rendez-vous avec sa référence.

## Inscription patient

Avec la base configurée, servir le dossier `public` via PHP et ouvrir `/html/inscription.html`. La confirmation envoie les huit champs au contrôleur `public/api/inscription.php`. Le service PHP attribue un ID unique et enregistre une notification dans la même transaction. Le patient retrouve cet ID sur la confirmation et dans la cloche de l’onglet. La connexion locale est disponible pour les essais avec des patients fictifs.

## Prise de rendez-vous

Le patient connecté choisit un créneau sur `/html/rendez-vous.html`. PHP enregistre sa demande en attente, vérifie les disponibilités et actualise le statut. La cloche donne accès au reçu et à la référence du rendez-vous. Pour une nouvelle installation, suivre les étapes ci-dessus.

## Animation Cascade douce

Les 17 pages publiques et de gestion chargent `public/css/cascade.css` et `public/js/cascade.js`. Le fondu avec une légère remontée reprend le rythme de la première version : l'entrée dans l'écran déclenche une animation complète et fluide, indépendante de la vitesse du scroll. Elle se termine même pendant une pause de lecture.

Les titres, paragraphes et grandes images sont concernés dans toutes les pages. Les cartes, tableaux et formulaires sont animés comme des blocs cohérents pour préserver leur lisibilité. Les menus, la vidéo de fond et les éléments décoratifs restent stables. Aucun conteneur supplémentaire n'est ajouté.

L'effet est réarmé lorsqu'un élément sort entièrement de l'écran, avec une marge de 64 px contre les oscillations au bord. Il se rejoue à chaque nouvelle entrée, dans les deux sens, et après un retour sur une page déjà visitée. Aucun état de visite n'est stocké. Sur l'accueil, la cascade attend la fin du chargement circulaire.

Les réglages se trouvent au début de **`public/css/cascade.css`**, dans `:root` :

- `--cascade-duration: 900ms` : durée du fondu et de la remontée. Augmenter pour ralentir.
- `--cascade-stagger: 120ms` : délai entre les éléments d'un groupe, limité à trois décalages.
- `--cascade-distance: 12px` : amplitude de la remontée.
- `--cascade-easing` : courbe de fluidité.

Le bloc `@media (max-width: 760px)` règle le mobile à 800 ms, 90 ms et 8 px. La propriété `translate` est indépendante des effets `transform` existants. Les bascules des formulaires sont conservées.

Le focus clavier et les ancres révèlent immédiatement leur contenu. Sans JavaScript, sans prise en charge du navigateur, à l'impression ou avec la préférence de réduction des animations, le contenu reste visible.

## Ouvrir le projet

Pour les parcours PHP, servir le dossier `public` et suivre le [guide de démarrage](database/README.md).

- [Site public](public/html/index.html)
- [Connexion patient](public/html/connexion.html) et [inscription patient](public/html/inscription.html)
- [Connexion du personnel](http://127.0.0.1:8877/gestion/) et [guide des profils](gestion/README.md)

Les pages publiques statiques restent consultables directement. La gestion nécessite PHP et une base configurée.

## Organisation

```text
public/
  html/
    index.html                Accueil
    apropos.html              Présentation de la clinique
    contact.html              Coordonnées et contact
    medecins.html             Annuaire public
    services.html             Catalogue des services
    connexion.html            Connexion du patient avant la réservation
    inscription.html          Inscription en trois étapes
    rendez-vous.html          Parcours de rendez-vous : six étapes dans une seule page
  css/
    site.css                  Styles du site public
    cascade.css               Réglages communs de Cascade douce
    inscription.css           Parcours accompagné et adaptation mobile
    patient-ui.css            Notifications et menus patient
  js/
    home-intro.js             Ciblage du logo pour la fermeture circulaire
    cascade.js                Apparitions au défilement des deux interfaces
    inscription.js            Étapes et confirmation via PHP
    patient-demo.js           Reçu d’inscription dans le même onglet
    patient-entry.js          Compatibilité des anciennes adresses
  assets/
    images/                   Photos, portraits et références visuelles
    videos/                   Vidéo de présentation et affiche de repli
    icons/                    Icônes SVG locales
    fonts/                    Poppins (site public), Source Sans et Source Serif (gestion), licences OFL
  gestion/                    Contrôleur PHP et styles du personnel
gestion/
  html/                       Redirections locales des anciennes adresses
  vues/                       Pages PHP et navigation du personnel
  DONNEES.md                  Mapping du classeur et futur raccordement
  demarrer.ps1                Ouverture de la gestion locale avec PHP
  README.md                   Guide de l’espace de gestion
README.md                     Ce guide
LICENSE                       Licence du code et de la documentation
```

Chaque interface conserve sa feuille principale et charge le complément commun public/css/cascade.css. `public/css/site.css` regroupe, dans l’ordre, les fondations communes, les composants partagés, puis les sections Accueil et À propos, Catalogues, Contact et Rendez-vous. `public/gestion/gestion.css` reprend les mêmes fondations communes, puis la mise en page de gestion, la navigation et les fiches, les graphiques des rapports et la présentation des données fictives. Chaque partie est signalée par un titre en commentaire. Les deux interfaces utilisent `public/assets/` sans duplication des images ou polices. Les chemins sont relatifs aux fichiers qui les utilisent : déplacer un fichier nécessite d’adapter ses liens.

Les fondations communes (polices, couleurs, accessibilité) sont présentes dans les deux feuilles : une modification de ces règles doit être reportée dans l’autre fichier. Aucun style inline n’est nécessaire.

Le parcours de rendez-vous tient dans `public/html/rendez-vous.html` : chaque étape est un bloc dont l’identifiant sert d’adresse (`rendez-vous.html#medecin`, `#date-heure`, `#informations`, `#verification`, `#confirmation`). Le CSS n’affiche que l’étape désignée grâce à `:target`, et la première étape (service) quand l’adresse n’en désigne aucune. Les autres pages possèdent chacune leur propre document HTML. Les menus et en-têtes sont répétés volontairement, car HTML seul ne fournit pas d’inclusion de fragments. Les liens de navigation, les ancres et les éléments natifs `details`/`summary` assurent les interactions disponibles sans script.

## Périmètre actuel

La connexion du personnel et ses droits fonctionnent avec PHP. La liste des rendez-vous, les compteurs et le planning médecin lisent MariaDB. Excel sert uniquement à définir les champs et les relations décrits dans [DONNEES.md](gestion/DONNEES.md). Ses données individuelles ne sont pas copiées dans les pages.

L’administration et la réception peuvent reporter, annuler et clôturer les réservations de la clinique. Le médecin peut clôturer ses propres consultations à partir de leur heure de début. Chaque médecin voit uniquement ses consultations et ses créneaux libres dans son planning. La [rubrique Patients](gestion/README.md#gestion-des-patients) permet à l’administration et à la réception de chercher un dossier, de consulter ses rendez-vous, d’inscrire un patient et de mettre à jour ses coordonnées. Configurer les [droits sur les patients](database/README.md#annuaire-des-patients). La [rubrique Médecins](gestion/README.md#gestion-des-médecins) partage ses horaires et ses absences avec le calendrier public. Appliquer les [droits SQL des médecins](database/README.md#gestion-des-médecins) sur une installation existante. La [rubrique Salles](gestion/README.md#gestion-des-salles) gère les équipements, les ouvertures et les fermetures du calendrier public. Appliquer les [droits SQL des salles](database/README.md#gestion-des-salles). La [rubrique Spécialités](gestion/README.md#gestion-des-spécialités) synchronise les fiches médecins et le site public. Pour le planning et l’annuaire, appliquer la [migration 07 et ses droits](database/README.md#gestion-des-spécialités). Les [paramètres du personnel et de la clinique](gestion/README.md#paramètres-et-accès-du-personnel) nécessitent la [migration 08 et ses droits SQL](database/README.md#paramètres-et-comptes-du-personnel), également nécessaires pour le planning public. La [rubrique Rapports](gestion/README.md#rapports-et-statistiques), réservée à l’administration, calcule les indicateurs et les taux d’occupation à partir des données du planning.

L’ajout d’un patient, l’actualisation de la liste et la génération d’un PDF à jour seront réalisés avec PHP/MySQL. Le bouton PDF est désactivé dans la maquette. Le registre complet et le PDF figé de la précédente version ont été retirés. Le classeur source n’a pas été modifié.

Voir le [guide de gestion](gestion/README.md). L’accueil public utilise maintenant une vidéo de présentation et le parcours de rendez-vous est regroupé dans une page.

L’accueil s’ouvre avec une introduction de 10 secondes sur le même dégradé bleu que la connexion. Le cœur blanc qui se remplit reste centré au-dessus du titre animé « Bolingo », du sous-titre « Clinique Médicale » et de « des soins avec amour ». Les textes clairs reprennent la hiérarchie de la marque du site. Dans le bloc `.home-intro` de `public/css/site.css`, `--intro-duration: 10s` règle le temps total et `--intro-cycle-duration: 3s` règle les boucles du cœur et des lettres sur ordinateur et mobile. Le cœur s’efface doucement avant chaque nouveau remplissage, et les lettres retrouvent leur état initial sans saut. La fermeture circulaire occupe les 1,5 dernières secondes. Le fond bleu se referme autour du cœur de l’en-tête pendant que le cœur central rejoint sa position et devient bleu. Le script `public/js/home-intro.js` mesure les positions réelles, les recalcule au redimensionnement et après le chargement des polices, puis retire l’introduction et ses écouteurs à la fin. Les animations sont définies en CSS et se rejouent à chaque chargement de l’accueil. Un fondu simple assure la sortie si le script est indisponible. Elle est temporisée et ne suit pas le téléchargement réel des ressources. Le site apparaît immédiatement avec la préférence de réduction des animations ou dès la navigation au clavier.

## Organisation de l’annuaire public

La page `public/html/medecins.html` présente deux groupes : **Nos meilleurs médecins**, avec un profil mis en avant par spécialité, puis **Nos autres médecins**. Les huit profils actuels ont des spécialités distinctes : ils figurent dans le premier groupe et le second affiche un état vide. Aucun médecin n’est dupliqué ou ajouté artificiellement.

Le premier médecin par spécialité dans l’ordre des identifiants est mis en avant. Les notes et portraits proviennent des profils fictifs. Les autres praticiens apparaissent dans le second groupe.

Les fiches se parcourent sur une rangée horizontale grâce au composant `doctors-carousel` : geste tactile, pavé tactile, barre de défilement ou flèches du clavier lorsque la zone a le focus. Tab permet de rejoindre chaque profil, y compris hors écran. Le défilement est manuel, sans script, sans duplication de cartes et sans animation automatique. Quand le second groupe contiendra des profils, il reprendra le même conteneur et son aide accessible ; son état vide reste un simple message.

## Travail futur PHP/MySQL

L’accueil reste public. Les liens « Se connecter » et « Prendre rendez-vous » ouvrent `connexion.html`, tandis que « S’inscrire » ouvre le parcours indépendant `inscription.html`. La connexion conserve son panneau bleu et son retour à l’accueil ; l’inscription utilise le nouveau panneau d’accompagnement et un en-tête avec notifications, compte et navigation. Les anciennes adresses avec ancre sont redirigées vers le bon document.


Les pages `connexion.html` et `inscription.html` réutilisent cette introduction de 10 secondes et les cycles de 3 secondes, avec leurs textes dédiés :

- Connexion : « Heureux de vous revoir ! » puis « Vous avez déjà un compte ? Connectez-vous pour poursuivre votre prise de rendez-vous. »
- Inscription : « Bienvenue chez Bolingo » puis « Votre santé, notre priorité. Créez votre compte pour accéder à votre espace patient. »

La fermeture rejoint le cœur blanc du panneau de connexion ou du bandeau d’inscription. Les titres animés se répartissent par mots sur mobile. Cascade douce attend la sortie du chargement ; son cœur cible reste stable. La réduction des animations et la navigation au clavier permettent un accès immédiat.

Le passage de la connexion à l’inscription ouvre désormais un document dédié et son introduction. Les anciennes règles de couvercle dans `site.css` ne pilotent pas les étapes d’inscription. Leurs champs restent dans le même formulaire et sont conservés lors des retours entre étapes.

La page `connexion.html` accepte l’ID des patients inscrits sur le poste de test. Le contrôleur `public/api/patient.php` vérifie le dossier et ouvre une session PHP. L’inscription ouvre aussi une session après validation. Le parcours de réservation dirige les visiteurs sans session vers la connexion. L’avatar permet de se déconnecter.

Le mode ID seul est limité aux bases locales de développement et nécessite la [migration 09 et ses droits SQL](database/README.md#connexion-locale-de-démonstration). La vérification de l’identité pour de vrais dossiers reste à définir. Les notifications de confirmation sont chargées depuis MariaDB pour le patient en session. Le patient retrouve les changements de rendez-vous dans la cloche et sur son reçu.

Dans l’annuaire, la recherche conserve « Nom ou spécialité » et le sélecteur permet de choisir une spécialité. Deux groupes de pastilles complètent ces champs : **Disponibilité** (Toutes les dates, Aujourd’hui, Cette semaine) et **Horaire** (Indifférent, Matin, Après-midi). Ils restent visibles sur mobile et ne classent pas les médecins selon leur qualité. Les filtres sont activés après réception du [planning PHP](database/README.md). La période et l’horaire doivent correspondre au même créneau. La semaine se termine le dimanche et l’après-midi commence à midi, heure de Kinshasa.

Les points d’entrée PHP publics sont dans le dossier `public/api/`.

## Ressources et conventions

Les textes et commentaires sont en français. Conserver les titres hiérarchisés, associations `label`/`for`, textes alternatifs, liens d’évitement et styles de focus lors des modifications. Les tableaux peuvent défiler horizontalement sur un petit écran.

Les portraits et photos fournis restent dans `public/assets/images/`. Les versions WebP et leurs variantes de résolution limitent le poids sans recadrer les originaux. La vidéo de l’accueil, sa version mobile et son affiche de repli sont dans `public/assets/videos/`. Les références et originaux d’images sont conservés localement ; certains PNG et fichiers intermédiaires sont exclus du dépôt par `.gitignore`.

Des enseignes photographiées et portraits ont été adaptés avec ImageGen pour remplacer MEDORA par BOLINGO. Les originaux permettent de retrouver les images fournies. Les icônes SVG locales sont réutilisées par les deux interfaces. Le site public utilise Poppins, la gestion Source Sans et Source Serif.

## Vérifier cette version

Ouvrir les pages directement, parcourir chaque menu, tester les liens vers le site public, les ancres et les fiches `details`/`summary` au clavier. Vérifier les ressources et les mises en page sur ordinateur, tablette et téléphone. Les actions désactivées doivent rester clairement identifiables et ne rien transmettre.

Pour imprimer le rapport, ouvrir [Rapports](http://127.0.0.1:8877/gestion/?page=rapports), appliquer la période puis choisir **Imprimer / PDF**.

La maquette actuelle nécessite une vérification des liens, tableaux, ancres et mises en page ; voir le [guide de gestion](gestion/README.md#vérification).

## Dépôt et licence

Dépôt de référence : [louisnkanga8-ux/clinique-bolingo](https://github.com/louisnkanga8-ux/clinique-bolingo). Les modifications locales ne sont pas automatiquement partagées ou déployées.

Le code HTML/CSS, les icônes SVG et la documentation sont distribués sous [licence MIT](LICENSE). Poppins conserve sa [licence SIL Open Font License 1.1](public/assets/fonts/OFL.txt), comme [Source Sans](public/assets/fonts/OFL-source-sans.txt) et [Source Serif](public/assets/fonts/OFL-source-serif.txt), utilisées par la gestion. Les images fournies et leurs retouches ne sont pas couvertes par la licence MIT du code.

Présentation du 30 octobre 2026 : les bandeaux de maquette et les explications techniques sont retirés des pages visibles. Les données restent fictives et les actions nécessitant le backend restent désactivées. Les limites sont documentées ici, sans encombrer les écrans.
