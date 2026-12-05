# BOLINGO — Maquette de gestion HTML/CSS

Ouvrir [html/accueil.html](html/accueil.html) directement dans un navigateur. Aucun serveur, JavaScript ou PHP n’est nécessaire à cette étape.

## Contenu et organisation

Les neuf pages sont dans `html/` : tableau de bord, rendez-vous, patients, médecins, spécialités, salles, rapports, paramètres et connexion. La feuille de style unique est `css/gestion.css` et les ressources communes dans `../public/assets/`.

Excel sert uniquement de référence à la structure des champs. Les dossiers du classeur ne sont plus copiés dans les pages. Quelques exemples fictifs, utilisés uniquement pour présenter les pages, montrent le rendu : 3 patients, 3 médecins, 2 salles et 3 rendez-vous. Les chiffres des rapports sont eux aussi fictifs.

## Interactions et limites

La navigation, les fiches par ancre et les sections `details`/`summary` fonctionnent sans script. Les champs de saisie sont hors formulaire actif et aucun enregistrement ne se produit. Recherche, confirmation, report, annulation et export PDF restent désactivés jusqu’au raccordement.

Le registre HTML complet et le PDF prérempli ont été supprimés. Le bouton « Télécharger en PDF » présente la fonction à venir, sans lien vers un document figé. PHP devra produire le PDF depuis la liste enregistrée en MySQL, après validation des ajouts.

Les noms de champs sont documentés dans [DONNEES.md](DONNEES.md), ainsi que le futur parcours ajout → enregistrement → liste actualisée → PDF. Le [guide MariaDB et PHP](../database/README.md) décrit les fichiers à importer et le service d’inscription. Le raccordement des pages de gestion reste à réaliser.

## Vérification

Contrôler les liens, les ancres, les libellés et l’absence de script ou de formulaire soumis. Vérifier que les identifiants de dossiers affichés sont tous fictifs. Examiner le rendu actuel dans un navigateur sur ordinateur et téléphone après chaque modification.

Présentation du 30 octobre 2026 : les bandeaux de maquette et les explications techniques sont retirés des pages visibles. Les données restent fictives et les actions nécessitant le backend restent désactivées. Les limites sont documentées ici, sans encombrer les écrans.
