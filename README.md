# Location — Gestion immobilière

Le bilan, l’usage de l’IA, le journal de séance et la répartition du travail sont dans le [suivi du binôme, niveau 3, partie 2](Avancement_binome_niveau3_partie2.md#usage-de-lia).

Application Flight PHP + SQLite avec vues PHP natives. Les accès aux données et les écritures sont dans les modèles. Les fichiers de configuration et leurs commentaires Flight sont conservés.

## Démarrer

PHP avec PDO SQLite, Fileinfo et GD est nécessaire. cURL sert aux tests et au téléchargement facultatif des photos.

```bash
composer install
composer start
```

Ouvrir http://localhost:8000. Seul le dossier `public` doit être exposé par le serveur. Si `app/config/config.php` manque, copier `config_sample.php` dans ce dossier et le renommer `config.php`.

Les e-mails de vérification et de réinitialisation du mot de passe sont envoyés via Mailpit (SMTP `127.0.0.1:1025`; interface `http://localhost:8025`). Pour l’application lancée avec Docker Compose, le conteneur utilise `host.docker.internal:1025` et l’application est accessible sur `http://localhost:8080`. Ces valeurs peuvent être ajustées dans `app/config/config.php` ou via `LOCATION_MAILER_DSN` et `LOCATION_APP_URL`.

La base existante est `database/location.db`. Son chemin est dans la configuration. Les dates utilisent `Indian/Antananarivo`. Aucun réamorçage de la base n’est effectué au démarrage.

## Comptes et démonstration

| Rôle | Email principal | Mot de passe |
| --- | --- | --- |
| Admin | `admin@location.test` | `aaaaaaaa` |
| Agent | `agent@location.test` | `aaaaaaaa` |
| Client | `client@location.test` | `aaaaaaaa` |

Le jeu de démonstration comprend dix comptes et dix biens. L’état de la base fournie peut avoir évolué au fil des essais. Les autres comptes sont `agent2@location.test`, `agent3@location.test`, puis `client2@location.test` à `client6@location.test`.

```bash
php tools/seed-demo.php
php tools/seed-photos.php
```

Ces commandes conservent les données existantes et évitent les doublons. Elles ne réinitialisent ni les mots de passe ni l’état des biens déjà présents. Les photos sont livrées avec le projet : aucun accès réseau n’est nécessaire pour les afficher. `tools/download-photos.php` permet de les télécharger de nouveau si nécessaire, avec cURL et des certificats TLS configurés.

Pour créer un compte agent ou administrateur supplémentaire :

```bash
php tools/create-agent.php
```

Le schéma est livré dans [database/schema.sql](database/schema.sql). Le jeu de données importable dans une base contenant déjà ce schéma est [database/seed.sql](database/seed.sql) : dix comptes, dix biens et trente liens de photos. Pour une ancienne base sans table des types, `php tools/migrate.php` applique la migration avec sauvegarde.

## Navigation et parcours

Toutes les rubriques sont accessibles dans la barre supérieure, avec un menu mobile. Chaque rubrique possède une adresse distincte.

- Public : `/biens`, recherche, filtres, tri, pagination et détail avec galerie.
- Agent/Admin : `/agent`, `/agent/biens`, `/agent/visites`, `/agent/contrats`, `/agent/loyers`, `/agent/incidents`.
- Client : `/client`, `/client/logement`, `/client/visites`, `/client/loyers`, `/client/incidents`.
- Admin : `/admin/users`, recherche, rôle, état, tri, pagination et création de comptes.
- Tous les comptes : `/profil` et `/profil/modifier`.

L’agent crée un bien, le client demande une visite, l’agent la confirme puis crée le bail. Une transaction active le contrat, marque le bien comme loué et crée la première échéance. Le client enregistre son règlement et peut signaler un incident ; l’agent propriétaire du contrat peut le résoudre.

La fiche d’un bien permet sa modification. Son archivage nécessite une confirmation et conserve ses données liées. Un bail actif empêche l’archivage. Le tableau de bord agent présente les indicateurs de son portefeuille, la répartition des biens par statut et l’évolution mensuelle des loyers encaissés pour l’année sélectionnée.

## Photos depuis l’ordinateur

Le formulaire utilise un champ fichier multiple, avec aperçu local. Aucun lien d’image à coller.

- Fichiers utilisateurs : `public/uploads/biens/`.
- Photographies d’illustration livrées : `public/uploads/demo/`.
- Formats acceptés : JPG, PNG, WEBP.
- Limites applicatives : dix photos par bien, cinq Mo par photo.
- L’édition permet d’ajouter ou retirer des photos.
- Les contrôles serveur portent sur le MIME réel, les dimensions, le nom de stockage et la taille.

`composer start` configure les limites PHP nécessaires. Pour Apache/PHP-FPM, vérifier aussi les limites PHP du serveur ; `public/.user.ini` fournit celles du projet pour les modes qui le prennent en charge. Les scripts sont interdits dans le dossier uploads par la configuration Apache fournie. Le manifeste [demo-photos.json](database/demo-photos.json) conserve les sources et licences des photographies.

## Vérifications et livrables

```bash
php tests/flow.php
```

Les tests démarrent leur serveur et utilisent une base temporaire, sans modifier la base de travail. Ils couvrent le parcours métier, les droits, le CSRF, les images multiples, les faux fichiers, l’archivage, les filtres, le tri, la pagination et les transactions.

- [Bilan du cahier des charges, droits, schéma et scénario](docs/CAHIER_DES_CHARGES.md)
- [Note de recherche avec sources](docs/RECHERCHE.md)
- [Captures desktop et mobile](docs/maquettes/)
- [Schéma SQL](database/schema.sql)
- [Données SQL de démonstration](database/seed.sql)

Les contrôleurs gèrent les entrées HTTP, la validation et les réponses. Les modèles contiennent les recherches simples Active Record et les requêtes SQL préparées pour les listes et agrégats. Un CSS unique définit l’identité et les composants ; le JavaScript natif s’occupe du menu, des aperçus et du carrousel.

Les paiements sont des enregistrements locaux, sans passerelle bancaire. La génération récurrente des échéances, la récupération de mot de passe par email, la séparation Gestionnaire/Admin et les fonctions avancées de journal/corbeille restent ouvertes. Le bilan détaille ces écarts au cahier des charges générique.

---

# Flight PHP Skeleton App

Use this skeleton application to quickly setup and start working on a new Flight PHP application. This application uses the latest version of Flight PHP v3.

This skeleton is designed to be AI-friendly out of the box, with predefined instructions files for popular AI coding assistants such as GitHub Copilot, Cursor, and Windsurf. This helps streamline development and ensures your project is ready for modern, AI-assisted workflows.

This skeleton application was built for Composer. You also could download a zip of this repo, downloading a zip of the [flightphp/core](https://github.com/flightphp/core) repo, and manually autoload the files by running `require('flight/autoload.php')` in your `app/config/# FlightPHP Skeleton Project Instructions

This document provides guidelines and best practices for structuring and developing a project using the FlightPHP framework.

## Installation

Run this command from the directory in which you want to install your new Flight PHP application. (this will require PHP 7.4 or newer)

```bash
composer create-project flightphp/skeleton cool-project-name
```

Replace `cool-project-name` with the desired directory name for your new application.

After you create the project, make sure you go to the `app/config/config.php` and `app/config/services.php` and uncomment the lines related to the database you want to use before you get started.

> _Tip: This skeleton includes configuration files for AI coding assistants (Copilot, Cursor, Windsurf) to help you get the most out of AI-driven development tools from the start._

### Robust Setup of the Application

This skeleton will come with 2 versions of a starter application. The robust version is a fully structured application meant for projects that you anticipate will be a bigger size. This is setup with object oriented programming in mind so that it is easier to unit test and scale your project with multiple developers (or make it easier on yourself).

The robust version adds an `app/` directory where everything has a basic structure. This is how this skeleton is configured by default.meant

### Simple Setup of the Application

This is basically a single file application. The only exception to this is the config file which is still in the `app/config/` directory. This is a good starting point for smaller projects or projects that you don't anticipate will grow much.

To use the simple version, you'll need to move the `index-simple.php` file to the `public/` directory and rename it to `index.php`. You can delete any other controllers, views, or config files (except the `config.php` file of course).

With the simple setup, there is two very import security steps to be aware of. 
- **DO NOT SAVE SENSITIVE CREDENTIALS TO THE `index.php` FILE**. 
- **DO NOT COMMIT ANY TYPE OF SENSITIVE CREDENTIALS TO YOUR REPOSITORY**.

This is what the config file is for. If you need to save sensitive credentials, save them to the config file and then reference them in the `index.php` file.

## Running the Application

### No Dependency Setup

To run the application in development, you can run these commands 

```bash
cd cool-project-name
composer start
```

After that, open `http://localhost:8000` in your browser.

__Note: If you run into an error similar to this `Failed to listen on localhost:8000 (reason: Address already in use)` then you'll need to change the port that the application is running on. You can do this by editing the `composer.json` file and changing the port in the `scripts.start` key.__

### Docker Setup

You can [install Docker](https://docs.docker.com/engine/install/) and use `docker-compose` to run the app with `docker`, so you can run these commands:
```bash
cd cool-project-name
docker-compose up -d
# or if a newer version of docker
docker compose up -d
```
After that, open `http://localhost:8000` in your browser.

### Vagrant Setup
You can [install Vagrant](https://vagrantup.com/download) and a provider like [VirtualBox](https://www.virtualbox.org/wiki/Downloads) and use simple run the following command to bring up an environment with PHP/MariaDB already setup based on [n0nag0n/firefly](https://github.com/n0nag0n/firefly)

```bash
cd cool-project-name
vagrant up
```

After that, open `http://localhost:8000` in your browser.

## Project Structure

This skeleton is organized for clarity and maintainability, and is also structured to be easily navigable by AI coding assistants. The following layout is recommended:

```
project-root/
│
├── app/                # Application-specific code
│   ├── controllers/    # Route controllers (e.g., HomeController.php)
│   ├── middlewares/    # Custom middleware classes/functions
│   ├── models/         # Data models (if needed)
│   ├── utils/          # Utility/helper functions
│   ├── views/          # View templates (if using)
│   └── commands/       # Custom CLI commands for Runway
│
├── public/             # Web root (index.php, assets, etc.)
│
├── config/             # Configuration files (database, app settings, routes)
│
├── vendor/             # Composer dependencies
│
├── tests/              # Unit and integration tests
│
├── composer.json       # Composer config
│
└── README.md           # Project overview
```

> _Predefined instructions for AI tools are included in this skeleton, making it easier for AI assistants to understand and help you with this structure._

## Do it!
That's it! Go build something flipping sweet!
