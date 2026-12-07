# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | ambintsoandria-web |
| ETU 1 (numéro étudiant du membre 1) | ETU003943 |
| Membre 2 (nom, prénom) | r-tokiniaina |
| ETU 2 (numéro étudiant du membre 2) | ETU004158 |
| Contexte choisi (gargote, papeterie, autre) | location |
| Nom du projet | Location |
| Adresse du dépôt Git | https://github.com/ambintsoandria-web/Location |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Organisation du binôme | Terminé | 05/12/2026 |
| 2 | Environnement installé | Terminé | 05/12/2026 |
| 3 | Premier « Hello » avec Flight | Terminé | 05/12/2026 |
| 4 | Cahier des charges lu et note de recherche commencée | À faire | … |
| 5 | Modèle de données et base SQLite | En cours | ... |
| 6 | Première entité de bout en bout (clients) | Terminé | 05/12/2026 |
| 7 | Authentification et rôles | Terminé | 05/12/2026 |
| 8 | Maquettes et retours visuels | En cours | … |
| 9 | Jalon de fin de séance | À faire | … |

---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis
- [x] Dépôt Git partagé créé, les deux membres y ont accès
- [ ] `.gitignore` en place (au minimum `vendor/`)
- [x] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** …

**Difficultés rencontrées :** …

---

## Étape 2 : Environnement

- [x] PHP installé (version : 8.5.11)
- [x] Composer installé (version : 2.11.3)
- [x] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [x] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** …

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé
- [x] Une première route répond dans le navigateur
- [x] Choix de départ : minimal / squelette (barrer la mention inutile)
- [ ] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**
la requete va d'abord dans le navigateur, puis elle est traitée par le serveur web via : routes.php.
Ensuite, Le serveur renvoie la requete vers un controlleur ensuite le controller la retransmet à routes puis ensuite vers l'affichage du navigateur

---

## Étape 4 : Cahier des charges et note de recherche

- [x] Cahier des charges lu par les deux membres
- [ ] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [ ] Réponses aux pistes de recherche commencées

**Droits par rôle :**


| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
| :--- | :---: | :---: | :---: | :---: |
| Consulter la liste des biens disponibles (recherche & filtres) | Oui | Oui | Oui | Oui |
| Voir la fiche détail d'un bien et ses photos | Oui | Oui | Oui | Oui |
| Créer un compte / Se connecter | Oui | Non | Non | Non |
| Modifier son profil et son mot de passe | Non | Oui | Oui | Oui |
| Demander une visite sur un bien disponible | Non | Oui | Non | Non |
| Voir et annuler ses propres demandes de visite | Non | Oui | Non | Non |
| Ajouter ou modifier un bien immobilier | Non | Non | Oui (les siens) | Oui (tous) |
| Archiver / Supprimer un bien (mise à la corbeille) | Non | Non | Oui (les siens) | Oui (tous) |
| Confirmer, reporter ou annuler une visite client | Non | Non | Oui | Oui |
| Créer ou clôturer un contrat de location (Bail) | Non | Non | Oui | Oui |
| Consulter son bail actif et l'historique de ses loyers | Non | Oui (si locataire) | Oui (ses biens) | Oui (tous) |
| Enregistrer / Valider l'encaissement d'un loyer | Non | Non | Oui | Oui |
| Déclarer un incident technique dans son logement | Non | Oui (si locataire) | Non | Non |
| Prendre en charge et résoudre un incident technique | Non | Non | Oui | Oui |
| Accéder au tableau de bord et aux statistiques | Non | Non | Partiel (ses biens) | Oui (agence globale) |
| Gérer les comptes, modifier les rôles et restaurer la corbeille | Non | Non | Non | Oui |
| Consulter le journal d'audit | Non | Non | Non | Oui |

**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| … | … | … |

---

## Étape 5 : Modèle de données et base SQLite

- [x] Attributs, types, clés et contraintes définis pour chaque entité
- [ ] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [x] Fichier `schema.sql` écrit
- [x] Fichier `seed.sql` avec des données de démonstration
- [x] Base SQLite créée à partir des scripts
- [x] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

* **users** : `id`, `nom`, `prenom`, `email` (unique), `mot_de_passe` (hashé), `telephone`, `role` (`CLIENT`, `AGENT`, `ADMIN`), `email_verifie`, `tentatives_connexion`, `bloque_jusqua`, `created_at`, `deleted_at`. Suppression logique avec `deleted_at` pour ne pas casser l'historique des anciens locataires.
* **auth_tokens** : `id`, `user_id` (clé étrangère), `token_hash` (unique), `type` (`EMAIL_VERIFICATION` ou `RESET_PASSWORD`), `expires_at` (date limite obligatoire), `utilise`. Suppression physique en cascade si le compte est supprimé.
* **type_biens** : `id`, `code` (unique), `libelle`. Petite table de référence (`APPARTEMENT`, `MAISON`, `STUDIO`, `VILLA`, `BUREAU`) pour alimenter les listes déroulantes et les filtres.
* **biens** : `id`, `agent_id` (clé étrangère), `reference` (unique), `titre`, `description`, `type_bien`, `quartier`, `adresse`, `surface_m2` (> 0), `nb_pieces` (>= 1), `meuble`, `loyer_mensuel` (> 0), `caution` (>= 0), `statut` (`DISPONIBLE`, `LOUE`, `MAINTENANCE`), `created_at`, `deleted_at`. Suppression logique (mise à la corbeille) pour garder la trace des biens déjà loués par le passé.
* **bien_photos** : `id`, `bien_id` (clé étrangère), `url_photo`, `est_principale`. Suppression physique directe quand on retire une photo.
* **visites** : `id`, `bien_id`, `client_id` (clés étrangères), `date_visite`, `message_client`, `statut` (`EN_ATTENTE`, `CONFIRMEE`, `EFFECTUEE`, `ANNULEE`), `created_at`. Pas de suppression : une visite annulée passe juste en statut `ANNULEE`.
* **contrats** : `id`, `numero_bail` (unique), `bien_id`, `locataire_id`, `agent_id` (clés étrangères), `date_debut`, `date_fin`, `jour_echeance` (entre 1 et 28), `loyer_fixe` (> 0), `caution_versee`, `statut` (`ACTIF`, `TERMINE`, `RESILIE`), `created_at`. Pas de suppression pour garder une preuve des baux signés.
* **paiements_loyers** : `id`, `contrat_id` (clé étrangère), `mois_concerne`, `montant` (> 0), `date_echeance`, `date_paiement`, `mode_paiement` (`ESPECES`, `MOBILE_MONEY`, `VIREMENT`, `CHEQUE`), `statut` (`EN_ATTENTE`, `PAYE`, `EN_RETARD`), `created_at`. Contrainte `UNIQUE(contrat_id, mois_concerne)` pour éviter de payer ou facturer deux fois le même mois. Aucune suppression autorisée.
* **incidents** : `id`, `contrat_id` (clé étrangère), `titre`, `description`, `priorite` (`BASSE`, `NORMALE`, `URGENTE`), `statut` (`OUVERT`, `EN_COURS`, `RESOLU`), `commentaire_resolution`, `created_at`, `resolved_at`. Pas de suppression pour garder l'historique des réparations du logement.
* **notifications** : `id`, `user_id` (clé étrangère), `titre`, `message`, `type` (`INFO`, `SUCCESS`, `WARNING`, `ERROR`), `lien_url`, `lu`, `created_at`. Suppression physique autorisée.
* **audit_logs** : `id`, `user_id` (clé étrangère), `action`, `table_cible`, `enregistrement_id`, `created_at`. Trace les actions importantes (suppressions, création de contrat, encaissement) sans jamais être supprimé.

**Difficultés rencontrées :** 
écriture des fonction avec flight , on a l'embarrat du choix entre utiliser une simple requete ou bien utiliser les fonctions du framework

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [x] | 05/12/2026 | ETU 1 |
| Pagination | [ ] | … | … |
| Détail | [x] | 05/12/2026 | ETU 1 |
| Page 404 pour un identifiant inexistant | [ ] | … | … |
| Formulaire de création avec validation côté serveur | [x] | 06/12/2026 | les deux |
| Modification | [x] | 07/12/2026 | ETU 2 |
| Suppression avec confirmation | [] | … | … |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

on a mis les entités php dans models , les controlleurs dans Controllers, la gestion de la sécurité dans middlewares comme la gestion des roles , la protection des routes dans : routes.php , la gestion des erreurs se fait aussi via les controlleurs en cas de erreur on redirige vers une page d'erreur 404 ou 500 selon le cas, la validation se fait dans les controlleurs avant l'enregistrement dans la base de données

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [x] | 05/12/2026 | ETU 1 |
| Connexion avec mot de passe haché | [x] | 05/12/2026 | ETU 1 |
| Déconnexion | [x] | 05/12/2026 | ETU 2 |
| Protection des pages selon le rôle | [x] | 05/12/2026 | les deux |
| Contrôle des droits sur chaque route | [x] | 07/12/2026 | ETU 2 |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

Changement de l'identifiant dans l'adresse pour accéder à un autre compte a été testé, le système redirige vers une page d'erreur 403 (accès interdit) si l'utilisateur n'a pas les droits nécessaires pour accéder à cette ressource.

---

## Étape 8 : Maquettes et retours visuels

- [ ] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [x] Messages de succès et d'erreur présents
- [x] État « liste vide » présent
- [ ] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** 
Couleurs : bleu et blanc pour le thème principal, rouge pour les messages d'erreur, vert pour les messages de succès.
Polices : Roboto pour le texte principal, Arial pour les titres.

composants : boutons, formulaires, tableaux, modales pour les confirmations, Filtre de recherche cartes ...
---

## Étape 9 : Jalon de fin de séance

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` expliquant comment installer et lancer le projet
- [x] Base SQLite créée par script
- [x] Liste des clients affichée depuis la base

**Adresse du dernier commit : …**
https://github.com/ambintsoandria-web/Location/commit/fdc1a82837d5a3b8496047c0e1912a147ec4dc16
---

## Journal de séance

Une ligne par séance de travail.

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 05/12/2026 | 2h00 | Analyse des 10 besoins fondamentaux du cours et recherche d'un thème d'application métier adapté (choix final : gestion de locations immobilières, agences et baux). Définition des 4 profils utilisateurs (Visiteur, Utilisateur, Gestionnaire, Administrateur) et de la matrice des autorisations. | Concevoir le modèle de base de données et installer le squelette FlightPHP MVC. | Écarter les thèmes trop vastes (e-commerce, gestion d'école) pour éviter une application incomplète. |
| 06/12/2026 | 2h30 | Rédaction du schéma complet de la base de données SQLite (11 tables avec contraintes, clés étrangères, suppression logique `deleted_at` et journal d'audit). Installation du squelette `flightphp/skeleton` et création du fichier `database/location.db` via `sqlite3`. | Configurer `app/config/config.php` pour relier Flight à `location.db` et coder les premiers écrans (inscription et connexion). | Erreur de redirection `<` sous PowerShell lors de l'import SQL, résolue en utilisant `.read location.sql` directement dans la console `sqlite3`. |
| 07/12/2026 | 2h00 | Configuration de la connexion SQLite dans `app/config/config.php`, création de la vue `inscription.php` (champs typés, conservation des saisies, protection double envoi) et rédaction de la documentation technique du projet. | Coder `UserModel.php` et `AuthController.php` (inscription, connexion, gestion de session), puis développer le CRUD des biens immobiliers et le suivi des visites. | Aucun blocage majeur, base et environnement prêts pour le développement backend. |
---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 | Mise en place de l'architecture MVC et configuration de la base de données, Mise en place des pages et du design de base, architechture de base du projet , sécurisation de base , Pagination, avancement de la base de donnée |
| Membre 2 | Perfectionnement de la base de données implementation des sécurités, mise en place de la mise en page complete et redesign |

---

## Bilan du binôme

**Points réussis :** 
- Mise en place de la structure MVC générale du projet et des fonctionnalités de base (insertion en base, affichage avec pagination et filtres de recherche).
- Modélisation et création des entités relationnelles sous SQLite avec gestion des contraintes et de la suppression logique.
- Sécurisation des routes, des formulaires et du contrôle d'accès selon les rôles utilisateurs.

**Difficultés principales du projet :** 
- Conception de la mise en page, notamment du côté de l'interface utilisateur (UI) et de l'expérience utilisateur globale (UX).
- Définition et articulation du flux général de l'application (workflow métier entre les différents rôles et parcours utilisateur).

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** 
- Sécurisation des routes et protection des pages sensibles via la vérification des sessions et des rôles côté serveur.
- Validation et traitement sécurisé des données envoyées par formulaires (conservation des saisies, requêtes préparées PDO et hashage des mots de passe).
- Gestion cohérente des états et de l'intégrité des données lors des opérations CRUD en base de données.

**Points à reprendre avec l'enseignant :** 
- Validation des choix d'architecture pour la gestion des transitions d'états (passage de prospect à locataire et archivage logique des biens).
- Bonnes pratiques d'ergonomie et d'organisation des vues pour simplifier la navigation entre les différents espaces (Client, Agent, Administrateur).
