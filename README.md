# BOLINGO — Clinique Médicale

Projet universitaire en **HTML et CSS**, avec JavaScript pour les introductions, les apparitions au défilement et le parcours d’inscription de démonstration. Le site public et l’espace de gestion sont deux interfaces distinctes, avec des ressources visuelles communes. Le [guide de raccordement PHP/MariaDB](database/README.md) présente le schéma d’Anna, l’installation et la fonction d’inscription transactionnelle. Le formulaire public reste en démonstration.

## Inscription accompagnée — démonstration

`public/html/inscription.html` propose trois étapes : identité (`Nom`, `Postnom`, `Prenom`, `Sexe`), coordonnées (`Telephone`, `Province`, `Ville`, `Commune`), puis récapitulatif modifiable. Les champs sont vérifiés avant de continuer ; Retour conserve les valeurs, Annuler revient à l’accueil. Le panneau bleu devient un bandeau au-dessus du formulaire à 760 px et moins. L’en-tête mobile conserve la cloche, le compte et le menu sur une seule ligne.

Après confirmation, **DEMO-001 est un numéro fictif**, sans compte ni session authentifiée. Seul le marqueur `bolingo:registration-demo:v1=complete` est écrit dans `sessionStorage` pour retrouver la notification dans la cloche des pages publiques du même onglet. Aucune coordonnée saisie n’est enregistrée ou transmise. Si le stockage est bloqué, la confirmation reste disponible sur la page et la limite est indiquée. Utiliser des données fictives.

Les styles du parcours sont isolés dans `public/css/inscription.css`, ceux des notifications dans `public/css/patient-ui.css`. La logique des étapes est dans `public/js/inscription.js`, celle de la notification dans `public/js/patient-demo.js`. `patient-entry.js` conserve les anciennes adresses `connexion.html#inscription` et `inscription.html#connexion` en les redirigeant vers le bon document. L’introduction existante de 10 secondes reste en place et cible le cœur blanc du bandeau.

La connexion affiche maintenant uniquement le numéro patient ; son bouton demeure désactivé tant que l’authentification réelle n’est pas définie. Un identifiant seul ne constitue pas une preuve d’identité. Le service PHP attribue un ID et enregistre la notification dans la même transaction. Le futur contrôleur devra vérifier les accès et relier ces opérations aux écrans.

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

Ouvrir directement l’un de ces fichiers dans un navigateur récent :

- [Site public](public/html/index.html)
- [Connexion patient](public/html/connexion.html) et [inscription patient](public/html/inscription.html)
- [Gestion de la clinique](gestion/html/accueil.html)
- [Écran de connexion](gestion/html/connexion.html)

Aucune installation, compilation ou serveur n’est nécessaire. Les images, icônes et polices sont locales. Le lanceur facultatif `gestion/demarrer.ps1` ouvre le fichier HTML de gestion dans le navigateur ; il ne démarre aucun serveur.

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
    inscription.html          Inscription accompagnée en trois étapes (démonstration)
    rendez-vous.html          Parcours de rendez-vous : six étapes dans une seule page
  css/
    site.css                  Styles du site public
    cascade.css               Réglages communs de Cascade douce
    inscription.css           Parcours accompagné et adaptation mobile
    patient-ui.css            Notifications et menus patient
  js/
    home-intro.js             Ciblage du logo pour la fermeture circulaire
    cascade.js                Apparitions au défilement des deux interfaces
    inscription.js            Étapes, validation et confirmation fictive
    patient-demo.js           Notification de démonstration dans le même onglet
    patient-entry.js          Compatibilité des anciennes adresses
  assets/
    images/                   Photos, portraits et références visuelles
    videos/                   Vidéo de présentation et affiche de repli
    icons/                    Icônes SVG locales
    fonts/                    Poppins et licence OFL
gestion/
  html/
    accueil.html              Tableau de bord
    rendez-vous.html          Liste et présentation des actions
    patients.html             Extrait de patients, fiches et champs de saisie
    medecins.html             Médecins, horaires et absences
    specialites.html          Spécialités médicales
    salles.html               Salles, équipements et disponibilités
    rapports.html             Présentation de rapport avec valeurs fictives
    parametres.html           Présentation des réglages
    connexion.html            Présentation de la connexion
  css/
    gestion.css               Feuille de style unique de la gestion
  DONNEES.md                  Mapping du classeur et futur raccordement
  demarrer.ps1                Ouverture locale du fichier HTML, sans serveur
  README.md                   Guide de l’espace de gestion
README.md                     Ce guide
LICENSE                       Licence du code et de la documentation
```

Chaque interface conserve sa feuille principale et charge le complément commun public/css/cascade.css. `public/css/site.css` regroupe, dans l’ordre, les fondations communes, les composants partagés, puis les sections Accueil et À propos, Catalogues, Contact et Rendez-vous. `gestion/css/gestion.css` reprend les mêmes fondations communes, puis la mise en page de gestion, la navigation et les fiches, les graphiques des rapports et la présentation des données fictives. Chaque partie est signalée par un titre en commentaire. Les deux interfaces utilisent `public/assets/` sans duplication des images ou polices. Les chemins sont relatifs aux fichiers qui les utilisent : déplacer un fichier nécessite d’adapter ses liens.

Les fondations communes (polices, couleurs, accessibilité) sont présentes dans les deux feuilles : une modification de ces règles doit être reportée dans l’autre fichier. Aucun style inline n’est nécessaire.

Le parcours de rendez-vous tient dans `public/html/rendez-vous.html` : chaque étape est un bloc dont l’identifiant sert d’adresse (`rendez-vous.html#medecin`, `#date-heure`, `#informations`, `#verification`, `#confirmation`). Le CSS n’affiche que l’étape désignée grâce à `:target`, et la première étape (service) quand l’adresse n’en désigne aucune. Les autres pages possèdent chacune leur propre document HTML. Les menus et en-têtes sont répétés volontairement, car HTML seul ne fournit pas d’inclusion de fragments. Les liens de navigation, les ancres et les éléments natifs `details`/`summary` assurent les interactions disponibles sans script.

## Périmètre actuel

Le frontend de gestion est une maquette HTML/CSS. Excel sert uniquement à définir les champs et les relations décrits dans [DONNEES.md](gestion/DONNEES.md). Ses données individuelles ne sont pas copiées dans les pages.

Trois patients, trois médecins, deux salles et trois rendez-vous entièrement fictifs présentent les tableaux et formulaires. Les noms et identifiants affichés servent uniquement à la présentation ; ce ne sont pas des dossiers importés du classeur. Les statistiques sont également fictives.

L’ajout d’un patient, l’actualisation de la liste et la génération d’un PDF à jour seront réalisés avec PHP/MySQL. Le bouton PDF est désactivé dans la maquette. Le registre complet et le PDF figé de la précédente version ont été retirés. Le classeur source n’a pas été modifié.

Voir le [guide de gestion](gestion/README.md). L’accueil public utilise maintenant une vidéo de présentation et le parcours de rendez-vous est regroupé dans une page.

L’accueil s’ouvre avec une introduction de 10 secondes sur le même dégradé bleu que la connexion. Le cœur blanc qui se remplit reste centré au-dessus du titre animé « Bolingo », du sous-titre « Clinique Médicale » et de « des soins avec amour ». Les textes clairs reprennent la hiérarchie de la marque du site. Dans le bloc `.home-intro` de `public/css/site.css`, `--intro-duration: 10s` règle le temps total et `--intro-cycle-duration: 3s` règle les boucles du cœur et des lettres sur ordinateur et mobile. Le cœur s’efface doucement avant chaque nouveau remplissage, et les lettres retrouvent leur état initial sans saut. La fermeture circulaire occupe les 1,5 dernières secondes. Le fond bleu se referme autour du cœur de l’en-tête pendant que le cœur central rejoint sa position et devient bleu. Le script `public/js/home-intro.js` mesure les positions réelles, les recalcule au redimensionnement et après le chargement des polices, puis retire l’introduction et ses écouteurs à la fin. Les animations sont définies en CSS et se rejouent à chaque chargement de l’accueil. Un fondu simple assure la sortie si le script est indisponible. Elle est temporisée et ne suit pas le téléchargement réel des ressources. Le site apparaît immédiatement avec la préférence de réduction des animations ou dès la navigation au clavier.

## Organisation de l’annuaire public

La page `public/html/medecins.html` présente deux groupes : **Nos meilleurs médecins**, avec un profil mis en avant par spécialité, puis **Nos autres médecins**. Les huit profils actuels ont des spécialités distinctes : ils figurent dans le premier groupe et le second affiche un état vide. Aucun médecin n’est dupliqué ou ajouté artificiellement.

La sélection est manuelle dans cette phase HTML/CSS. Lors du raccordement à la base de données, la règle de mise en avant devra être validée avec la clinique. Le serveur produira les deux listes sans doublons et utilisera le même composant `doctor-card`, avec un titre `h3` sous le `h2` de chaque groupe. L’état vide sera remplacé par les profils supplémentaires ; les notes actuelles ne déclenchent aucun classement automatique.

Les fiches se parcourent sur une rangée horizontale grâce au composant `doctors-carousel` : geste tactile, pavé tactile, barre de défilement ou flèches du clavier lorsque la zone a le focus. Tab permet de rejoindre chaque profil, y compris hors écran. Le défilement est manuel, sans script, sans duplication de cartes et sans animation automatique. Quand le second groupe contiendra des profils, il reprendra le même conteneur et son aide accessible ; son état vide reste un simple message.

## Travail futur PHP/MySQL

L’accueil reste public. Les liens « Se connecter » et « Prendre rendez-vous » ouvrent `connexion.html`, tandis que « S’inscrire » ouvre le parcours indépendant `inscription.html`. La connexion conserve son panneau bleu et son retour à l’accueil ; l’inscription utilise le nouveau panneau d’accompagnement et un en-tête avec notifications, compte et navigation. Les anciennes adresses avec ancre sont redirigées vers le bon document.


Les pages `connexion.html` et `inscription.html` réutilisent cette introduction de 10 secondes et les cycles de 3 secondes, avec leurs textes dédiés :

- Connexion : « Heureux de vous revoir ! » puis « Vous avez déjà un compte ? Connectez-vous pour poursuivre votre prise de rendez-vous. »
- Inscription : « Bienvenue chez Bolingo » puis « Votre santé, notre priorité. Créez votre compte pour accéder à votre espace patient. »

La fermeture rejoint le cœur blanc du panneau de connexion ou du bandeau d’inscription. Les titres animés se répartissent par mots sur mobile. Cascade douce attend la sortie du chargement ; son cœur cible reste stable. La réduction des animations et la navigation au clavier permettent un accès immédiat.

Le passage de la connexion à l’inscription ouvre désormais un document dédié et son introduction. Les anciennes règles de couvercle dans `site.css` ne pilotent pas les étapes d’inscription. Leurs champs restent dans le même formulaire et sont conservés lors des retours entre étapes.

Le formulaire de connexion ne comporte qu’un numéro patient. Son bouton reste désactivé. Le lien « Voir l’aperçu du parcours » ouvre les rendez-vous sans simuler une authentification. L’inscription est un formulaire interactif local : le script intercepte sa soumission et ne transmet rien.

Le parcours présente l’état visuel prévu pour un patient déjà connecté. L’en-tête reprend la présentation de gestion avec une cloche, un avatar rond, « Mon espace patient », le rôle « Patient » et un chevron ouvrant le menu « Mon profil », « Mes rendez-vous », « Se déconnecter ». Ces actions sont désactivées. La cloche ouvre un panneau « Notifications », vide au départ puis alimenté par la confirmation fictive du parcours d’inscription. Les deux menus utilisent `details`/`summary` et un nom de groupe commun pour ouvrir un seul panneau à la fois dans les navigateurs compatibles. Sur téléphone et tablette jusqu’à 1024 px, l’en-tête tient sur une seule ligne avec le logo, la cloche, l’icône utilisateur puis le bouton du menu de navigation. Le nom, le rôle et le chevron du compte sont masqués à ces largeurs. Les panneaux du compte et des notifications restent accessibles et sont alignés sur le bord droit du bouton menu. L’avatar est générique et aucun nom de patient connecté, compte réel, cookie de session ni contrôle d’accès n’est implémenté. Cette interface patient est séparée de la connexion du personnel. La réception des notifications de la clinique et leur état lu/non lu devront être raccordés côté serveur au compte patient authentifié.

Au raccordement, le serveur devra vérifier la session à l’entrée du parcours : un visiteur non connecté sera dirigé vers la connexion/inscription, un patient déjà connecté accédera directement à la réservation. Après une authentification ou une inscription réussie, rediriger vers le parcours. Remplacer les groupes statiques par des formulaires POST avec validation serveur, erreurs associées aux champs, vérification d’identité adaptée à la connexion sans mot de passe et protection CSRF. La déconnexion devra terminer la session côté serveur. L’aperçu et les accès directs aux fichiers HTML ne constituent aucune protection.

Dans l’annuaire, la recherche conserve « Nom ou spécialité » et le sélecteur permet de choisir une spécialité. Deux groupes de pastilles complètent ces champs : **Disponibilité** (Toutes les dates, Aujourd’hui, Cette semaine) et **Horaire** (Indifférent, Matin, Après-midi). Ils restent visibles sur mobile et ne classent pas les médecins selon leur qualité. Ces contrôles sont désactivés en HTML/CSS. Le futur traitement devra combiner la recherche et la spécialité avec un créneau réellement libre satisfaisant à la fois la période et l’horaire choisis. Les dates seront calculées dans le fuseau de la clinique ; les limites matin/après-midi seront définies avec ses horaires de consultation.

Le backend sera développé séparément avec l’équipe. Il reste à définir et raccorder les traitements PHP, MySQL et PDO :

- Recherches, filtres et pagination par formulaires `GET` et paramètres validés.
- Vrais formulaires avec `action` et `method="post"` pour les créations et modifications ; validation serveur et retours d’erreur accessibles.
- Authentification, sessions et autorisations serveur des administrateurs, réceptionnistes et médecins.
- Requêtes PDO préparées, protection CSRF et contrôle des données reçues.
- Gestion réelle des horaires, absences, disponibilités, conflits et réservations simultanées.
- Import initial à préparer, calcul des rapports et synchronisation du site public avec l’espace de gestion.
- Ajout patient par `POST`, validation serveur, `INSERT` PDO puis redirection `GET` vers la liste ; génération du PDF côté PHP après un enregistrement validé.

Aucune route API, table MySQL ou règle de sécurité effective n’est supposée par les pages actuelles.

## Ressources et conventions

Les textes et commentaires sont en français. Conserver les titres hiérarchisés, associations `label`/`for`, textes alternatifs, liens d’évitement et styles de focus lors des modifications. Les tableaux peuvent défiler horizontalement sur un petit écran.

Les portraits et photos fournis restent dans `public/assets/images/`. Les versions WebP et leurs variantes de résolution limitent le poids sans recadrer les originaux. La vidéo de l’accueil, sa version mobile et son affiche de repli sont dans `public/assets/videos/`. Les références et originaux d’images sont conservés localement ; certains PNG et fichiers intermédiaires sont exclus du dépôt par `.gitignore`.

Des enseignes photographiées et portraits ont été adaptés avec ImageGen pour remplacer MEDORA par BOLINGO. Les originaux permettent de retrouver les images fournies. La police Poppins et les icônes SVG locales sont réutilisées par les deux interfaces.

## Vérifier cette version

Ouvrir les pages directement, parcourir chaque menu, tester les liens vers le site public, les ancres et les fiches `details`/`summary` au clavier. Vérifier les ressources et les mises en page sur ordinateur, tablette et téléphone. Les actions désactivées doivent rester clairement identifiables et ne rien transmettre.

Pour imprimer le rapport, ouvrir `gestion/html/rapports.html` et utiliser `Ctrl+P`, puis « Enregistrer au format PDF » si nécessaire.

La maquette actuelle nécessite une vérification des liens, tableaux, ancres et mises en page ; voir le [guide de gestion](gestion/README.md#vérification).

## Dépôt et licence

Dépôt de référence : [louisnkanga8-ux/clinique-bolingo](https://github.com/louisnkanga8-ux/clinique-bolingo). Les modifications locales ne sont pas automatiquement partagées ou déployées.

Le code HTML/CSS, les icônes SVG et la documentation sont distribués sous [licence MIT](LICENSE). Poppins conserve sa [licence SIL Open Font License 1.1](public/assets/fonts/OFL.txt). Les images fournies et leurs retouches ne sont pas couvertes par la licence MIT du code.

Présentation du 30 octobre 2026 : les bandeaux de maquette et les explications techniques sont retirés des pages visibles. Les données restent fictives et les actions nécessitant le backend restent désactivées. Les limites sont documentées ici, sans encombrer les écrans.
