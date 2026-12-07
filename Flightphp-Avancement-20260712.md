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

- [ok] Contexte et nom du projet choisis
- [ok] Dépôt Git partagé créé, les deux membres y ont accès
- [ ] `.gitignore` en place (au minimum `vendor/`)
- [ok] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** …

**Difficultés rencontrées :** …

---

## Étape 2 : Environnement

- [ok] PHP installé (version : 8.5.11)
- [ok] Composer installé (version : 2.11.3)
- [ok] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [ok] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** …

---

## Étape 3 : Premier « Hello » avec Flight

- [ok] FlightPHP installé
- [ok] Une première route répond dans le navigateur
- [ok] Choix de départ : minimal / squelette (barrer la mention inutile)
- [ ] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**
la requete va d'abord dans le navigateur, puis elle est traitée par le serveur web via : routes.php.
Ensuite, Le serveur renvoie la requete vers un controlleur ensuite le controller la retransmet à routes puis ensuite vers l'affichage du navigateur

---

## Étape 4 : Cahier des charges et note de recherche

- [ok] Cahier des charges lu par les deux membres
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

- [ok] Attributs, types, clés et contraintes définis pour chaque entité
- [ ] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [ok] Fichier `schema.sql` écrit
- [ok] Fichier `seed.sql` avec des données de démonstration
- [ok] Base SQLite créée à partir des scripts
- [ok] Connexion PDO fonctionnelle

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
| Liste | [ok] | 05/12/2026 | ETU 1 |
| Pagination | [ ] | … | … |
| Détail | [ok] | 05/12/2026 | ETU 1 |
| Page 404 pour un identifiant inexistant | [ ] | … | … |
| Formulaire de création avec validation côté serveur | [ok] | 06/12/2026 | les deux |
| Modification | [ok] | 07/12/2026 | ETU 2 |
| Suppression avec confirmation | [] | … | … |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

on a mis les entités php dans models , les controlleurs dans Controllers, la gestion de la sécurité dans middlewares comme la gestion des roles , la protection des routes dans : routes.php , la gestion des erreurs se fait aussi via les controlleurs en cas de erreur on redirige vers une page d'erreur 404 ou 500 selon le cas, la validation se fait dans les controlleurs avant l'enregistrement dans la base de données

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [ok] | 05/12/2026 | ETU 1 |
| Connexion avec mot de passe haché | [ok] | 05/12/2026 | ETU 1 |
| Déconnexion | [ok] | 05/12/2026 | ETU 2 |
| Protection des pages selon le rôle | [ok] | 05/12/2026 | les deux |
| Contrôle des droits sur chaque route | [ok] | 07/12/2026 | ETU 2 |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

…

---

## Étape 8 : Maquettes et retours visuels

- [ ] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [ ] Messages de succès et d'erreur présents
- [ ] État « liste vide » présent
- [ ] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** …

---

## Étape 9 : Jalon de fin de séance

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` expliquant comment installer et lancer le projet
- [ ] Base SQLite créée par script
- [ ] Liste des clients affichée depuis la base

**Adresse du dernier commit : …**

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| … | … | … | … | … |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 | … |
| Membre 2 | … |

---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Points à reprendre avec l'enseignant :** …
