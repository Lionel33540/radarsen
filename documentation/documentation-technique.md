# Documentation technique – Radarsen

## 1. Présentation du projet

Radarsen est un site WordPress qui permet de découvrir des événements musicaux
à Bordeaux et aux alentours.

Les événements sont affichés sur le site et il est aussi possible de les retrouver
en fonction de leur genre musical.

Pour réaliser le projet, j'ai créé un thème WordPress personnalisé ainsi qu'un
plugin pour gérer les événements.


## 2. Installation

### Prérequis

Pour faire fonctionner le projet en local, j'ai utilisé :

- WampServer
- Apache
- PHP
- MySQL
- WordPress

### Installation de WordPress

Le projet a été développé en local avec WampServer.

L'adresse utilisée pour accéder au site est :

http://www.radarsen.local

Les données du site sont enregistrées dans une base de données MySQL utilisée
par WordPress.

### Installation du thème

Le thème `radarsen` se trouve dans :

wp-content/themes/radarsen/

Il peut ensuite être activé dans l'administration WordPress depuis :

Apparence > Thèmes

### Installation du plugin

Le plugin `radarsen-events` se trouve dans :

wp-content/plugins/radarsen-events/

Il peut être activé depuis :

Extensions > Extensions installées


## 3. Le thème

J'ai créé un thème personnalisé pour gérer l'affichage du site.

Les principaux fichiers du thème sont :

- `style.css` : contient le CSS du site et le responsive
- `functions.php` : permet de configurer le thème, les menus et de charger le CSS
- `header.php` : contient l'en-tête et le menu
- `footer.php` : contient le pied de page
- `front-page.php` : correspond à la page d'accueil
- `archive-evenement.php` : affiche la liste des événements
- `single-evenement.php` : affiche le détail d'un événement
- `archive.php` : gère notamment l'affichage des événements par genre
- `page.php` : affiche les pages classiques
- `404.php` : affiche la page d'erreur 404

J'ai utilisé la Template Hierarchy de WordPress pour avoir un affichage différent
selon le type de page.


## 4. Le plugin

J'ai créé le plugin `Radarsen Events` pour gérer la partie événement du site.

Le plugin permet :

- de créer le Custom Post Type `evenement` ;
- d'utiliser les catégories et les étiquettes avec les événements ;
- d'utiliser un titre, du contenu, une image mise en avant et un extrait ;
- d'utiliser le shortcode `[radarsen_events]`.
- de proposer une API REST pour récupérer les événements.

Dans le shortcode, j'utilise `WP_Query` pour récupérer les événements et les
afficher.

J'ai également ajouté une route API REST :

`/wp-json/radarsen/v1/evenements`

Cette route utilise la méthode GET. Elle utilise `WP_Query` pour récupérer les
événements et les retourne au format JSON avec leur identifiant, leur titre,
leur extrait et leur lien.


## 5. Les données

Je n'ai pas créé de nouvelle table pour les événements.

J'ai choisi d'utiliser un Custom Post Type car WordPress permet déjà de gérer
les informations dont j'avais besoin.

Un événement peut avoir :

- un titre ;
- une description ;
- un extrait ;
- une image mise en avant ;
- une catégorie ;
- plusieurs étiquettes pour les genres musicaux.

Les données sont donc gérées directement par WordPress.


## 6. Sécurité

J'ai ajouté quelques éléments de sécurité dans le plugin.

La vérification de `ABSPATH` permet d'éviter l'accès direct au fichier PHP du
plugin.

J'utilise également :

- `esc_html()` pour sécuriser l'affichage de texte ;
- `esc_url()` pour sécuriser l'affichage des URL.

Je n'ai pas eu besoin de gérer la sécurité d'un formulaire personnalisé car mon
plugin n'en contient pas.


## 7. Accessibilité

J'ai vérifié plusieurs points concernant l'accessibilité :

- les images ont un texte alternatif ;
- le site peut être parcouru au clavier ;
- le focus est visible ;
- les titres sont organisés avec des H1, H2 et H3 ;
- le texte reste lisible avec les couleurs utilisées ;
- le site est responsive.

Le test Lighthouse donne un résultat de 100/100 pour l'accessibilité.


## 8. SEO

J'ai activé la gestion de la balise `title` par WordPress avec `title-tag`.

J'ai aussi ajouté une meta description dans le `header.php`.

L'indexation du site est volontairement désactivée car Radarsen fonctionne
actuellement uniquement en local.


## 9. Performances

J'ai fait attention à ne pas utiliser des images trop lourdes et à garder des
dimensions adaptées au site.

WordPress génère aussi différentes tailles d'images qui peuvent être utilisées
pour l'affichage.

J'ai réalisé un test Lighthouse en mode mobile avec les résultats suivants :

- Performance : 95/100
- Accessibilité : 100/100
- Bonnes pratiques : 78/100
- SEO : 69/100

Le résultat des bonnes pratiques est notamment diminué car le site local
fonctionne en HTTP et non en HTTPS.

Le score SEO est aussi diminué car j'ai volontairement désactivé l'indexation
du site.


## 10. Tests réalisés

J'ai testé les principales fonctionnalités du site :

- affichage de la page d'accueil ;
- affichage des 3 événements sur l'accueil ;
- affichage de tous les événements sur la page des événements ;
- ouverture des fiches événements ;
- filtrage des événements par genre ;
- liens et boutons ;
- page À propos ;
- page 404 ;
- affichage sur différentes tailles d'écran ;
- navigation au clavier ;
- textes alternatifs des images ;
- test Lighthouse.


## 11. Améliorations possibles

Pour aller plus loin, Radarsen pourrait proposer davantage d'événements et ne
plus être limité à Bordeaux et ses alentours.

Il serait aussi possible d'ajouter des filtres de recherche plus complets.

Enfin, si le site était réellement mis en ligne, il faudrait notamment mettre
en place HTTPS et travailler davantage le référencement.