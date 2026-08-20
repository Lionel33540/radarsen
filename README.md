# Radarsen

Radarsen est un projet WordPress réalisé dans le cadre de ma formation DWWM.

Le site permet de découvrir des événements musicaux à Bordeaux et aux alentours
et de les consulter selon leurs genres musicaux.

## Fonctionnalités principales

- Affichage des événements
- Fiches détaillées des événements
- Filtrage par genre musical
- Custom Post Type Événement
- Shortcode pour afficher les événements
- Site responsive
- Thème WordPress personnalisé
- API REST permettant de récupérer les événements au format JSON

## Organisation du projet

Le projet contient :

- un thème personnalisé `radarsen`
- un plugin `radarsen-events`
- un dossier `documentation` contenant la documentation technique

Le thème se trouve dans :

`wp-content/themes/radarsen/`

Le plugin se trouve dans :

`wp-content/plugins/radarsen-events/`

## Installation

Le projet a été développé en local avec WampServer et WordPress.

Le thème doit être placé dans le dossier `wp-content/themes/` puis activé depuis
l'administration WordPress.

Le plugin doit être placé dans le dossier `wp-content/plugins/` puis activé depuis
l'administration.

## API REST

Le projet contient un endpoint REST permettant de récupérer la liste des événements
au format JSON.

La route utilisée est :

`/wp-json/radarsen/v1/evenements`

La route utilise la méthode GET et retourne pour chaque événement son identifiant,
son titre, son extrait et son lien.

## Documentation

La documentation technique du projet est disponible dans :

`documentation/documentation-technique.md`