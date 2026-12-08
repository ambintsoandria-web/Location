# Location · Adaptation du cahier des charges ITUniversity

Version du 7 décembre 2026. Contexte choisi : une agence immobilière et ses locataires. Le projet conserve Flight PHP, SQLite, PHP natif et les rôles existants. Ce document distingue les fonctionnalités réalisées des écarts au sujet générique.

## Navigation et écrans

Le menu principal reste dans le header en haut de l’écran. Les onglets placés au milieu du tableau de bord ont été remplacés par des routes distinctes. Sur mobile, le bouton Menu ouvre les mêmes rubriques ; le profil et la déconnexion restent dans le menu du compte.

| Espace | Écrans |
| --- | --- |
| Public | Catalogue, fiche d’un bien, inscription, connexion, page introuvable |
| Client | Vue d’ensemble, logement, visites, loyers, incidents, profil et paramètres |
| Agent | Vue d’ensemble, biens, création/modification/archivage d’un bien, visites, contrats, loyers, incidents |
| Administrateur | Espace agent et gestion des utilisateurs, recherche, filtres, création et activation/désactivation |

## Droits

| Action | Visiteur | Client | Agent | Admin |
| --- | --- | --- | --- | --- |
| Parcourir les biens disponibles | Oui | Oui | Oui | Oui |
| S’inscrire comme client | Oui | — | — | — |
| Demander une visite | Non | Pour lui-même | Non | Non |
| Consulter ses démarches et modifier son profil | Non | Oui | Oui | Oui |
| Créer et modifier un bien | Non | Non | Ses biens | Ses biens |
| Archiver un bien | Non | Non | Ses biens sans bail actif | Ses biens sans bail actif |
| Confirmer une visite et créer un bail | Non | Non | Ses biens | Ses biens |
| Enregistrer un règlement | Non | Ses loyers | Non | Non |
| Signaler un incident | Non | Son bail actif | Non | Non |
| Résoudre un incident | Non | Non | Ses contrats | Ses contrats |
| Créer, filtrer, activer ou désactiver des utilisateurs | Non | Non | Non | Oui |

Le rôle Admin ne donne pas automatiquement la propriété des biens des autres agents. Les contrôles serveur restent nécessaires même lorsqu’un lien est absent du menu. Dans ce contexte, l’agent correspond à l’employé ; les responsabilités de gestionnaire et d’administrateur du sujet générique restent regroupées dans Admin. Le rôle Client est conservé pour le parcours locataire.

## Fonctionnalités et périmètre

| Besoin | Réalisation |
| --- | --- |
| Authentification | Inscription, connexion, déconnexion, session et mots de passe hachés |
| Autorisation | Middleware de session, de rôle, CSRF et vérification de propriété dans les actions |
| Liste des biens | Recherche, quartier, type, budget, tri et pagination SQL |
| Liste des utilisateurs | Recherche, rôle, statut, tri et pagination SQL |
| Fiche détaillée | Données du bien et galerie de plusieurs photos locales |
| Formulaires | Création et modification d’un bien, paramètres du compte et contrôles serveur |
| Suppression | Page de confirmation, archivage logique, conservation des données liées ; blocage si bail actif |
| Tableau de bord | Indicateurs réels, répartition des biens par statut et évolution mensuelle des loyers encaissés pour l’année sélectionnée |
| Retours utilisateur | Messages de succès et d’erreur, états vides, aperçu des photos et état d’enregistrement |
| Réinitialisation du mot de passe par e-mail | Non raccordée à un service d’envoi |
| Historique avancé, corbeille, exploitation du journal d’audit | Non réalisés |
| Toutes les listes paginées | Biens et utilisateurs uniquement ; les autres rubriques restent des listes simples |

L’entité « produit » correspond ici au bien immobilier, la catégorie à son type, le client au locataire et la commande au bail. Un bail concerne un seul bien : le modèle OrderLine multi-produit du sujet général n’est donc pas reproduit. Ce choix métier et le regroupement Gestionnaire/Admin sont à valider avec l’enseignant.

Le bouton Payer enregistre un règlement, sans encaissement bancaire. La création du bail génère la première échéance ; un traitement de génération des mois suivants reste à prévoir. Ces limites ne sont pas masquées par l’interface.

## Images locales

- Les fichiers envoyés par l’agent sont placés dans `public/uploads/biens/`.
- Les photographies d’illustration sont livrées dans `public/uploads/demo/`.
- Un bien peut recevoir plusieurs photos ; la galerie permet de les parcourir au clavier, avec les boutons ou par défilement.
- Le formulaire propose un aperçu avant enregistrement. L’édition permet d’ajouter et de retirer des photos.
- Le type réel, la taille et les dimensions sont contrôlés côté serveur. Les noms enregistrés sont générés par le serveur.
- Les limites de produit sont dix photos par bien et cinq Mo par photo. Ce sont des décisions du projet, pas des seuils imposés par une norme.
- Les sources et la licence des photographies sont dans [le manifeste](../database/demo-photos.json). Elles illustrent des biens fictifs et ne constituent pas des photographies vérifiées d’adresses réelles.

## Modèle de données

Le schéma complet, avec attributs, types, clés et contraintes, est dans [schema.sql](../database/schema.sql). Le jeu SQL de démonstration est dans [seed.sql](../database/seed.sql). Il contient dix comptes, dix biens et trente associations de photos, et peut être réexécuté sans doublons.

```mermaid
erDiagram
    USERS ||--o{ BIENS : gere
    TYPE_BIENS ||--o{ BIENS : classe
    BIENS ||--o{ BIEN_PHOTOS : illustre
    USERS ||--o{ VISITES : demande
    BIENS ||--o{ VISITES : concerne
    USERS ||--o{ CONTRATS : signe_ou_gere
    BIENS ||--o{ CONTRATS : loue
    CONTRATS ||--o{ PAIEMENTS_LOYERS : echeance
    CONTRATS ||--o{ INCIDENTS : signale
    USERS ||--o{ AUTH_TOKENS : possede
    USERS ||--o{ NOTIFICATIONS : recoit
    USERS o|--o{ AUDIT_LOGS : journalise

    USERS {
        INTEGER id PK
        TEXT email UK
        TEXT mot_de_passe
        TEXT role
        TEXT deleted_at
    }
    TYPE_BIENS {
        INTEGER id PK
        TEXT code UK
        TEXT libelle
    }
    BIENS {
        INTEGER id PK
        INTEGER agent_id FK
        TEXT type_bien FK
        TEXT reference UK
        REAL loyer_mensuel
        TEXT statut
        TEXT deleted_at
    }
    BIEN_PHOTOS {
        INTEGER id PK
        INTEGER bien_id FK
        TEXT url_photo
        INTEGER est_principale
    }
    VISITES {
        INTEGER id PK
        INTEGER bien_id FK
        INTEGER client_id FK
        TEXT date_visite
        TEXT statut
    }
    CONTRATS {
        INTEGER id PK
        INTEGER bien_id FK
        INTEGER locataire_id FK
        INTEGER agent_id FK
        TEXT numero_bail UK
        REAL loyer_fixe
    }
    PAIEMENTS_LOYERS {
        INTEGER id PK
        INTEGER contrat_id FK
        TEXT mois_concerne
        REAL montant
        TEXT statut
    }
    INCIDENTS {
        INTEGER id PK
        INTEGER contrat_id FK
        TEXT priorite
        TEXT statut
    }
```

Les identifiants sont des clés primaires entières. Les clés étrangères protègent les relations. Les statuts et valeurs monétaires ont des contraintes dans le SQL ; un couple contrat/mois est unique. La prévention des baux actifs concurrents est également contrôlée dans la transaction métier du modèle Contrat.

## Identité visuelle et captures

L’identité utilise une base bleu nuit, un accent bleu, des surfaces claires, des photographies immobilières et des titres éditoriaux. Les tableaux, champs, boutons, badges et états de focus utilisent un CSS commun. Les polices sont celles du système et Georgia ; aucun service de polices externe n’est nécessaire.

Les contrastes calculés sur les principaux aplats sont : texte `#172d45` sur blanc, 14,02:1 ; texte secondaire `#607086` sur fond `#f6f7f9`, 4,71:1 ; blanc sur bouton `#2859c5`, 6,31:1. Le calcul suit la luminance relative de WCAG. Cela vérifie ces couples précis, sans constituer un audit complet de toute l’application. Le repère pour le texte courant est 4,5:1, selon [WCAG – contraste](https://www.w3.org/WAI/WCAG20/Understanding/contrast-minimum.html).

Les boutons usuels dépassent le minimum de cible de 24 pixels CSS décrit par [WCAG 2.5.8](https://www.w3.org/WAI/WCAG22/Understanding/target-size-minimum.html). Les tailles et espacements internes sont des choix visuels du projet ; ils restent à ajuster après tests utilisateurs.

Les captures sont celles de l’interface implémentée, pas la preuve d’un atelier de conception effectué par le binôme :

- [Catalogue sur ordinateur](maquettes/catalogue-desktop.png)
- [Catalogue sur mobile](maquettes/catalogue-mobile.png)
- [Fiche et galerie](maquettes/detail-desktop.png)
- [Tableau de bord](maquettes/dashboard-desktop.png)
- [Liste des biens](maquettes/biens-desktop.png)
- [Formulaire sur ordinateur](maquettes/formulaire-desktop.png)
- [Formulaire sur mobile](maquettes/formulaire-mobile.png)
- [Navigation mobile ouverte](maquettes/navbar-mobile.png)
- [Utilisateurs](maquettes/utilisateurs-desktop.png)

## Démonstration et validation

1. S’inscrire comme client et se connecter.
2. Ouvrir le catalogue, rechercher un quartier, trier puis changer de page.
3. Avec un agent, créer un bien avec plusieurs fichiers image puis ouvrir sa galerie.
4. Avec un client, demander une visite ; avec l’agent propriétaire, la confirmer et créer le bail.
5. Essayer une modification depuis un autre agent : l’action doit être interdite.
6. Enregistrer un règlement et signaler puis résoudre un incident.
7. Modifier un bien disponible et l’archiver après confirmation ; vérifier qu’un bien avec bail actif ne peut pas être archivé.
8. Consulter les indicateurs, le graphique et la gestion des comptes.

Les tests automatisés utilisent une base temporaire. Les tests dans le navigateur vérifient l’absence de débordement aux largeurs inspectées, les images locales, le carrousel, le menu mobile et les aperçus. Les sessions de tests avec des personnes réelles et la répartition effective du travail en binôme restent à organiser et à consigner.
