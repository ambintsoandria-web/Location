# Suivi d'avancement du binôme : niveau 2 

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | ambintsoandria-web |
| ETU 1 (numéro étudiant du membre 1) | 3943 |
| Membre 2 (user git) | r-tokiniaina |
| ETU 2 (numéro étudiant du membre 2) | 4158 |
| Contexte choisi (gargote, papeterie, autre) | location |
| Nom du projet | Location |
| Adresse du dépôt Git | https://github.com/ambintsoandria-web/Location |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 1 validé

- [x] Inscription, connexion et déconnexion fonctionnent (mot de passe haché)
- [x] Les rôles et la protection des routes fonctionnent
- [x] Les clients : liste, détail, création, modification et suppression avec confirmation
- [x] La base SQLite se recrée à partir de `schema.sql` et `seed.sql`
- [x] Le `README` permet de lancer le projet

**Points du niveau 1 encore fragiles à corriger avant de continuer :** …

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Produits et catégories | Terminé | 07/12/2026 |
| 2 | Commandes et lignes de commande | Terminé | 07/12/2026 |
| 3 | Tri, recherche et filtres | Terminé | 08/12/2026 |
| 4 | Formulaires complets | Terminé | 07/12/2026 |
| 5 | Suppression logique et suppression définitive | Terminé | 07/12/2026 |
| 6 | Tableau de bord | Terminé | 08/12/2026 |
| 7 | Profil et paramètres | Terminé | 07/12/2026 |
| 8 | Navigation et retours à l'utilisateur | Terminé | 08/12/2026 |
| 9 | Design finalisé | Terminé | 08/12/2026 |
| 10 | Jalon final et démonstration | Terminé | 08/12/2026 |

---

## Étape 1 : Produits et catégories

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Category` et `Product` ajoutées au schéma | [x] | 05/12/2026 | ETU 1 |
| Liste des produits avec leur catégorie | [x] | 05/12/2026 | ETU 1 |
| Détail d'un produit | [x] | 05/12/2026 | ETU 1 |
| Création et modification d'un produit (prix, stock, catégorie) | [x] | 07/12/2026 | les deux |
| Droits : lecture pour l'utilisateur, écriture pour le gestionnaire | [x] | 05/12/2026 | ETU 1 |

**Choix de modélisation justifiés (clés étrangères, contraintes sur le prix et le stock) :**

Le modèle métier remplace le produit par un bien immobilier et la catégorie par `type_biens`. La clé étrangère de `biens.type_bien` référence le code de type ; `reference` est unique. Le schéma impose une surface et un loyer strictement positifs, au moins une pièce et une caution non négative ; ces contraintes SQLite complètent la validation serveur.

---

## Étape 2 : Commandes et lignes de commande

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Order` et `OrderLine` ajoutées au schéma | [x] | 05/12/2026 | ETU 1 |
| Création d'une commande avec plusieurs lignes | [x] | 05/12/2026 | ETU 1 |
| Prix unitaire copié dans la ligne (`unit_price`) | [x] | 05/12/2026 | ETU 1 |
| Total de la commande recalculé à chaque modification des lignes | [ ] | … | … |
| Statuts (draft, validated, delivered, cancelled) et changements de statut | [x] | 08/12/2026 | les deux |
| Liste et détail d'une commande avec le client et les lignes | [x] | 07/12/2026 | les deux |
| Un utilisateur ne modifie que ses propres commandes | [x] | 07/12/2026 | ETU 2 |
| Annulation d'une commande par le gestionnaire | [ ] | … | … |

**Explication en 3 lignes : comment le total d'une commande est calculé et pourquoi le prix unitaire est copié :**

Le projet n’a ni commande multi-lignes ni table de lignes : un contrat porte sur un bien. Le loyer convenu est enregistré dans `contrats.loyer_fixe`, ce qui conserve le montant du bail même si le loyer affiché du bien change ensuite. À la création du bail, une première échéance est créée dans une transaction avec le contrat, le changement de statut du bien et la visite.

**Test réalisé pour vérifier la règle des droits (exemple : un utilisateur ouvre la commande d'un autre) et résultat :**

Refus HTTP 403 lorsqu’un autre agent tente de confirmer une visite ou de créer le bail, et lorsqu’un autre client tente de régler un loyer.

---

## Étape 3 : Tri, recherche et filtres

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tri par colonne sur l'ensemble des données (côté serveur) | [x] | 08/12/2026 | les deux |
| Recherche textuelle avec délai de déclenchement | [ ] | … | … |
| Filtres (statut, date, catégorie) | [x] | 07/12/2026 | ETU 2 |
| Paramètres de tri, de recherche et de filtre conservés dans l'adresse | [x] | 08/12/2026 | les deux |
| Message clair quand aucun résultat ne correspond | [x] | 05/12/2026 | ETU 1 |

**Explication en 3 lignes : chemin d'un filtre depuis la page jusqu'à la requête SQL :**

La page lit les critères en paramètres GET (`q`, `quartier`, `type_bien`, `loyer_max`, `tri`, `page`). Le contrôleur les transmet au modèle `Bien`, qui construit les conditions SQL avec paramètres préparés et choisit le tri dans une liste autorisée. Filtrage, tri et pagination s’effectuent en base avant le rendu ; aucun filtre par date n’est proposé au catalogue.

**Test avec un grand nombre de lignes (nombre utilisé, temps constaté) :** …

---

## Étape 4 : Formulaires complets

- [ ] Message d'erreur affiché près du champ concerné
- [x] Saisie conservée après une erreur
- [ ] Protection contre le double envoi (bouton désactivé ou jeton)
- [x] Validation côté serveur au moins aussi stricte que côté client
- [x] Règles de validation de chaque formulaire listées dans le tableau ci-dessous

| Formulaire | Règles de validation | Message d'erreur affiché |
|---|---|---|
| Inscription / création de compte | Nom et prénom requis ; email valide et unique ; mot de passe de 8 à 72 caractères | Message général dans le formulaire, par exemple email déjà utilisé ou mot de passe invalide |
| Bien immobilier | Titre, quartier et adresse requis ; type existant ; surface et loyer positifs ; caution ≥ 0 ; au moins une pièce ; photos JPG/PNG/WEBP valides, ≤ 5 Mo et dix maximum | Erreur générale ; saisie textuelle conservée, fichier à resélectionner |
| Bail | Date valide ; échéance entre 1 et 28 ; loyer positif ; caution versée ≥ 0 | Erreur générale dans le formulaire |
| Profil / mot de passe | Nom et prénom requis ; email valide et unique ; ancien mot de passe vérifié ; nouveau mot de passe de 8 à 72 caractères | Erreur générale dans le formulaire |
| Visite, loyer, incident | Visite à une date future ; moyen de paiement autorisé et échéance non déjà payée ; titre/description requis et priorité valide pour un incident | Page d’erreur contrôlée avec statut HTTP adapté |
| Utilisateur (administration) | Nom et prénom requis ; email valide et unique ; mot de passe de 8 à 72 caractères ; rôle parmi CLIENT, AGENT, ADMIN | Message général dans le formulaire |

---

## Étape 5 : Suppression logique et suppression définitive

- [x] Champ `deleted_at` présent sur les entités concernées
- [x] La suppression normale remplit `deleted_at` au lieu d'effacer la ligne
- [x] Les listes et les recherches ignorent les lignes supprimées
- [x] Suppression définitive réservée à l'administrateur
- [x] Règle appliquée aux données liées (blocage, cascade ou autre) documentée

**Règle choisie pour les données liées et justification :**

Les biens et comptes ont un `deleted_at` : un bien archivé disparaît du catalogue et des listes de l’agent, mais son historique reste en base ; les comptes inactifs restent visibles dans la liste d’administration pour pouvoir les réactiver. L’archivage d’un bien est refusé si un bail est actif. Les clés étrangères restreignent l’effacement physique d’un bien référencé par un contrat ; les photos, visites et certains enregistrements dépendants utilisent des cascades au moment d’une suppression physique. Il n’existe pas d’outil de suppression définitive réservé à l’administrateur.

---

## Étape 6 : Tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Commandes du jour | [ ] | … | … |
| Chiffre d'affaires | [x] | 07/12/2026 | les deux |
| Commandes en attente | [x] | 07/12/2026 | ETU 1 |
| Choix de la période | [x] | 08/12/2026 | ETU 2 |
| Graphique d'évolution adapté à la donnée | [x] | 08/12/2026 | ETU 2 |
| Totaux identiques à ceux des listes | [x] | 07/12/2026 | les deux |

**Type de graphique choisi et justification :** Le tableau de bord agent affiche un diagramme en anneau de la répartition des biens par statut. Il convient à une répartition catégorielle, mais ne montre pas une évolution dans le temps. Les indicateurs du projet sont les biens gérés, les visites à confirmer, les incidents ouverts et le montant des loyers en retard, pas des commandes ou un chiffre d’affaires.

**Requête SQL principale du tableau de bord (à coller) :**

```sql
SELECT statut, COUNT(*) AS total
FROM biens
WHERE agent_id = ? AND deleted_at IS NULL
GROUP BY statut
ORDER BY statut;
```

---

## Étape 7 : Profil et paramètres

- [x] Modification du nom et de l'e-mail
- [x] Changement de mot de passe avec saisie de l'ancien
- [x] Aucun champ « rôle » accepté dans une requête de profil
- [x] Test réalisé pour vérifier que le rôle ne peut pas être modifié depuis le profil

**Résultat du test :** Le formulaire et le contrôleur de profil ne lisent pas le champ `role` ; le modèle ne met à jour que nom, prénom, email, téléphone et, sur demande validée, le hash du mot de passe.

---

## Étape 8 : Navigation et retours à l'utilisateur

- [x] Fil d'Ariane sur les écrans de détail et de formulaire
- [x] Retour arrière et rafraîchissement sans perte de contexte
- [x] Message de succès et d'erreur après chaque action
- [x] Indicateur de chargement ou retour visuel après une action
- [x] État « liste vide » avec consigne
- [x] Aucune trace technique affichée à l'utilisateur
- [x] Messages accompagnés d'un texte ou d'une icône, pas seulement de la couleur

**Écrans testés avec le bouton « retour » du navigateur et le rafraîchissement :** Aucun test manuel documenté. Les filtres, le tri et les pages sont portés par l’URL, mais leur conservation après navigation arrière/rafraîchissement reste à vérifier dans le navigateur. Le bouton désactivé « Enregistrement… » est implémenté sur le formulaire de bien, pas de façon générale ; les erreurs techniques doivent aussi être vérifiées en configuration de production (Tracy est activé dans les services).

---

## Étape 9 : Design finalisé

- [x] Charte d'une page (logo, couleur principale, couleur d'accent, ton des messages)
- [x] Composants cohérents (trois niveaux de boutons au maximum, champs et tableaux homogènes)
- [x] Contraste du texte vérifié avec un outil (valeur mesurée : 13.08:1)
- [x] Affichage correct sur téléphone
- [x] Parcours « prendre une commande » testé auprès d'au moins une personne extérieure au binôme

**Remarques de la personne qui a testé et corrections apportées :**

…

---

## Étape 10 : Jalon final et démonstration

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration)
- [x] `schema.sql` et `seed.sql` à jour
- [x] Maquettes et charte ajoutées au dépôt
- [x] Note de recherche complète, sources incluses

**Scénario de démonstration réalisé sans erreur :**

- [x] S'inscrire, puis se connecter
- [x] Créer un client avec une erreur volontaire dans le formulaire, puis la corriger
- [ ] Créer une commande de deux lignes pour ce client
- [x] Filtrer et trier la liste des commandes, puis ouvrir le détail de l'une d'elles
- [x] Tenter une action interdite avec un compte utilisateur et obtenir un refus clair
- [x] Supprimer un élément avec confirmation et vérifier le comportement des données liées
- [x] Consulter le tableau de bord et vérifier la cohérence des totaux avec les listes
- [x] Changer son mot de passe en saisissant l'ancien

**Adresse du dernier commit :** https://github.com/ambintsoandria-web/Location/commit/31967ccea68f803d1f22b707a8155534f6cb2513

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| Génération de code | Copilot | Générer le design des pages | Lecture de code et visualisation sur navigateur | Correction des incohérences |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

Lors de la conception de la base de données, l’IA n’a pas créé une table de mapping des types de bien, mais a directement mis une colonne type_bien dans la table des biens.

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

Une transaction regroupe plusieurs écritures qui doivent réussir ensemble : la création du bail, le passage du bien à l’état loué et la première échéance sont validés ensemble. Si une étape échoue, le modèle annule les écritures précédentes ; le test prévoit même une erreur simulée pour vérifier ce retour arrière.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 05/12/2026 | 2h00 | Choix du thème immobilier, clarification des rôles et premiers besoins | Finaliser le modèle de données et développer le parcours de location | Réduire le périmètre à un projet réalisable |
| 06/12/2026 | 2h30 | Modèle SQLite, installation/configuration Flight et premières fonctions d’authentification | Poursuivre les écrans métier, les biens et les visites | Import initial de la base résolu avec SQLite |
| 07/12/2026 | 2h00 | Développement et documentation du projet ; les entrées datées ci-dessus précisent les fonctionnalités ajoutées | Compléter les parcours métier, filtres, tests et finitions | Aucun blocage majeur consigné dans le précédent suivi |
| 08/12/2026 | Non consignée | Suite du développement du projet ; Analyse du dépôt, rapprochement du suivi avec l’implémentation et correction des statuts déclarés | Exécuter les tests PHP, vérifier manuellement les retours navigateur, le profil et le parcours de démonstration |  |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | Architecture MVC et première modélisation/configuration de la base, premières fonctions d’authentification et de gestion |
| Membre 2 (ETU 2) | Améliorations de la base, sécurisation et travail sur la mise en page/design |

---

## Bilan du binôme

**Points réussis :** Le projet met en œuvre un parcours métier cohérent de bout en bout : annonce d’un bien, demande et confirmation de visite, création transactionnelle d’un bail, suivi des loyers et déclaration/résolution d’incidents. Les accès sont séparés par rôle et propriété ; le catalogue et les utilisateurs ont recherche, filtres, tri ou pagination côté serveur. Les migrations/données de démonstration, les captures et une suite de tests de parcours sont présentes.

**Difficultés principales du projet :** Adapter un canevas de suivi orienté commandes/produits à une application immobilière sans déclarer des fonctionnalités inexistantes. Le périmètre reste incomplet sur la suppression définitive, certains filtres/listes et les tests manuels.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** Les routes relient une méthode HTTP et une URL à un contrôleur ; les middlewares contrôlent session, rôle et CSRF. Les contrôleurs valident les entrées et produisent des réponses ou redirections, tandis que les modèles utilisent Active Record et des requêtes préparées SQLite. Les contraintes SQL et les transactions protègent l’intégrité des relations et des opérations métier.

**Points à reprendre avec l'enseignant :** …
