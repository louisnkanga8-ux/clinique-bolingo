# BOLINGO — Clinique Médicale

Projet universitaire en **HTML et CSS uniquement**. Le site public et l’espace de gestion sont deux interfaces distinctes, avec des ressources visuelles communes. Aucun JavaScript, PHP, backend, compte utilisateur ou stockage des saisies n’est intégré dans cette version.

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
    inscription.html          Création du compte patient
    rendez-vous.html          Parcours de rendez-vous : six étapes dans une seule page
  css/
    site.css                  Feuille de style unique du site public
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

Chaque interface a une seule feuille de style. `public/css/site.css` regroupe, dans l’ordre, les fondations communes, les composants partagés, puis les sections Accueil et À propos, Catalogues, Contact et Rendez-vous. `gestion/css/gestion.css` reprend les mêmes fondations communes, puis la mise en page de gestion, la navigation et les fiches, les graphiques des rapports et la présentation des données fictives. Chaque partie est signalée par un titre en commentaire. Les deux interfaces utilisent `public/assets/` sans duplication des images ou polices. Les chemins sont relatifs aux fichiers qui les utilisent : déplacer un fichier nécessite d’adapter ses liens.

Les fondations communes (polices, couleurs, accessibilité) sont présentes dans les deux feuilles : une modification de ces règles doit être reportée dans l’autre fichier. Aucun style inline n’est nécessaire.

Le parcours de rendez-vous tient dans `public/html/rendez-vous.html` : chaque étape est un bloc dont l’identifiant sert d’adresse (`rendez-vous.html#medecin`, `#date-heure`, `#informations`, `#verification`, `#confirmation`). Le CSS n’affiche que l’étape désignée grâce à `:target`, et la première étape (service) quand l’adresse n’en désigne aucune. Les autres pages possèdent chacune leur propre document HTML. Les menus et en-têtes sont répétés volontairement, car HTML seul ne fournit pas d’inclusion de fragments. Les liens de navigation, les ancres et les éléments natifs `details`/`summary` assurent les interactions disponibles sans script.

## Périmètre actuel

Le frontend de gestion est une maquette HTML/CSS. Excel sert uniquement à définir les champs et les relations décrits dans [DONNEES.md](gestion/DONNEES.md). Ses données individuelles ne sont pas copiées dans les pages.

Trois patients, trois médecins, deux salles et trois rendez-vous entièrement fictifs présentent les tableaux et formulaires. Les noms et identifiants affichés servent uniquement à la présentation ; ce ne sont pas des dossiers importés du classeur. Les statistiques sont également fictives.

L’ajout d’un patient, l’actualisation de la liste et la génération d’un PDF à jour seront réalisés avec PHP/MySQL. Le bouton PDF est désactivé dans la maquette. Le registre complet et le PDF figé de la précédente version ont été retirés. Le classeur source n’a pas été modifié.

Voir le [guide de gestion](gestion/README.md). L’accueil public utilise maintenant une vidéo de présentation et le parcours de rendez-vous est regroupé dans une page.

## Organisation de l’annuaire public

La page `public/html/medecins.html` présente deux groupes : **Nos meilleurs médecins**, avec un profil mis en avant par spécialité, puis **Nos autres médecins**. Les huit profils actuels ont des spécialités distinctes : ils figurent dans le premier groupe et le second affiche un état vide. Aucun médecin n’est dupliqué ou ajouté artificiellement.

La sélection est manuelle dans cette phase HTML/CSS. Lors du raccordement à la base de données, la règle de mise en avant devra être validée avec la clinique. Le serveur produira les deux listes sans doublons et utilisera le même composant `doctor-card`, avec un titre `h3` sous le `h2` de chaque groupe. L’état vide sera remplacé par les profils supplémentaires ; les notes actuelles ne déclenchent aucun classement automatique.

Les fiches se parcourent sur une rangée horizontale grâce au composant `doctors-carousel` : geste tactile, pavé tactile, barre de défilement ou flèches du clavier lorsque la zone a le focus. Tab permet de rejoindre chaque profil, y compris hors écran. Le défilement est manuel, sans script, sans duplication de cartes et sans animation automatique. Quand le second groupe contiendra des profils, il reprendra le même conteneur et son aide accessible ; son état vide reste un simple message.

## Travail futur PHP/MySQL

L’accueil reste public. L’en-tête des cinq pages publiques propose « Se connecter » vers `connexion.html` et « S’inscrire » vers `inscription.html`, ce dernier en bouton bleu. Les deux accès sont aussi présents dans le menu mobile. Le bouton « Prendre rendez-vous » de la section principale de l’accueil ouvre toujours `connexion.html`. Les écrans d’accès au compte occupent tout l’écran, sans navbar ni bandeau supérieur ou pied de page. Le bouton blanc « Retour à l’accueil » apparaît dans le panneau bleu, sous « Créer un compte » ou « Se connecter ». Les deux formulaires partagent ce même espace et basculent dans le même document avec les ancres `#connexion` et `#inscription`. `inscription.html` reste un point d’entrée compatible, avec l’inscription comme état initial. Les deux fichiers partagent la même structure et doivent être maintenus ensemble jusqu’à l’introduction de gabarits côté serveur.

Le panneau bleu se ferme sur le formulaire puis revient à sa place en 1,2 seconde. Le formulaire change à mi-course, quand il est couvert. Les animations CSS se relancent dans les deux sens ; aucun script ni rechargement n’est nécessaire et les saisies sont conservées pendant la bascule. `visibility` retire le formulaire inactif du clavier et de l’arbre d’accessibilité. Sur mobile, le mouvement est vertical ; avec `prefers-reduced-motion`, le changement est immédiat. La hauteur reste libre pour le zoom et les petits écrans.

Les champs sont accessibles et les mots de passe masqués. Les groupes `role="form"` ne sont pas des formulaires de soumission : Entrée et les boutons désactivés n’envoient ni identifiant ni mot de passe. Le lien distinct « Voir l’aperçu du parcours » permet de vérifier les étapes sans simuler une connexion réussie.

Le parcours présente l’état visuel prévu pour un patient déjà connecté : icône de profil et menu « Mon profil », « Mes rendez-vous », « Se déconnecter ». Ces actions sont désactivées. Aucun nom de patient connecté, compte réel, cookie de session ni contrôle d’accès n’est implémenté. Cette interface patient est séparée de la connexion du personnel.

Au raccordement, le serveur devra vérifier la session à l’entrée du parcours : un visiteur non connecté sera dirigé vers la connexion/inscription, un patient déjà connecté accédera directement à la réservation. Après une authentification ou une inscription réussie, rediriger vers le parcours. Remplacer les groupes statiques par des formulaires POST avec validation serveur, erreurs associées aux champs, hachage des mots de passe et protection CSRF. La déconnexion devra terminer la session côté serveur. L’aperçu et les accès directs aux fichiers HTML ne constituent aucune protection.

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
