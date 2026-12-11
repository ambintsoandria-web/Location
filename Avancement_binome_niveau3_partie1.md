# Suivi d'avancement du binôme : niveau 3, partie 1 (sécurité du compte et traçabilité)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | ambintsoandria-web |
| ETU 1 (numéro étudiant du membre 1) | 3943 |
| Membre 2 (nom, prénom) | r-tokiniaina |
| ETU 2 (numéro étudiant du membre 2) | 4158 |
| Contexte choisi (gargote, papeterie, autre) | location |
| Nom du projet | Location |
| Adresse du dépôt Git | https://github.com/ambintsoandria-web/Location |


**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 2 validé

- [x] Produits, commandes et lignes de commande fonctionnent, avec le total recalculé
- [x] Tri, recherche et filtres fonctionnent côté serveur
- [x] La suppression logique (`deleted_at`) fonctionne
- [x] Le tableau de bord, le profil et les retours à l'utilisateur sont en place
- [x] Le `README` et les scripts `schema.sql` et `seed.sql` sont à jour

**Points du niveau 2 encore fragiles à corriger avant de continuer :** …


---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Mot de passe oublié | Terminé | 11/12/2026 |
| 2 | Vérification de l'adresse e-mail | Terminé | 11/12/2026 |
| 3 | Journal des actions sensibles | Terminé | 11/12/2026 |
| 4 | Historique des changements de statut des commandes | Terminé | 11/12/2026 |
| 5 | Tests de sécurité de la partie 1 | Terminé | 11/12/2026 |
| 6 | Jalon de la partie 1 | Terminé | 11/12/2026 |

---

## Étape 1 : Mot de passe oublié

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Page de demande de réinitialisation | [x] | 11/12/2026 | ETU 2 |
| Jeton aléatoire stocké avec une date d'expiration | [x] | 11/12/2026 | ETU 2 |
| Lien de réinitialisation envoyé (envoi réel ou simulé) | [x] | 11/12/2026 | ETU 2 |
| Page de saisie du nouveau mot de passe | [x] | 11/12/2026 | ETU 2 |
| Jeton à usage unique, invalidé après emploi | [x] | 11/12/2026 | ETU 2 |
| Message identique que le compte existe ou non | [x] | 11/12/2026 | ETU 2 |
| Limite du nombre de demandes par adresse ou par période | [x] | 11/12/2026 | ETU 2 |

**Choix à justifier :**

- Durée de validité du jeton et raison de ce choix : Le jeton est valide pendant 1 heure. Ce n’est ni trop court, ni trop long.
- Jeton stocké en clair ou haché, avec la raison : stocké en hash. Comme ça, si quelqu’un accède à la base, directement utiliser le lien.
- Envoi réel d'e-mail ou envoi simulé (fichier de log, outil de test) : …

**Explication en 3 lignes : pourquoi le jeton doit expirer et ne servir qu'une fois :**

L’expiration limite la durée pendant laquelle un lien de réinitialisation volé ou intercepté peut être utilisé.
L’usage unique empêche toute réutilisation du jeton après un changement de mot de passe réussi.
Cela réduit les risques d'accès non autorisé au compte et protège l'utilisateur.

---

## Étape 2 : Vérification de l'adresse e-mail

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Champ de suivi de la vérification (par exemple `email_verified_at`) | [x] | 11/12/2026 | ETU1 |
| Lien de vérification envoyé à l'inscription | [x] | 11/12/2026 | ETU1 |
| Renvoi possible du lien | [x] | 11/12/2026 | ETU1 |
| Accès limité tant que l'adresse n'est pas vérifiée | [x] | 11/12/2026 | ETU1 |
| Changement d'adresse : nouvelle adresse vérifiée avant remplacement | [x] | 11/12/2026 | ETU1 |
| Ancienne adresse conservée jusqu'à la confirmation | [x] | 11/12/2026 | ETU1 |

**Règle retenue pour l'accès avant vérification (fonctions bloquées ou non) et justification :**
- L'utilisateur a le droit de se connecter
- L'utilisateur n'a pas le droit de : de voir la vue d'ensemble ,ses logements , ses visites, ses loyers, ses incidents car il se peut que l'email soit une fausse email alors que toutes ces informations sont importantes donc on a bloqué
---

## Étape 3 : Journal des actions sensibles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table `AuditLog` ajoutée au schéma | [x] | 06/12/2026 | ETU1 |
| Connexions échouées enregistrées | [x] | 11/12/2026 | ETU1 |
| Suppressions (logiques et définitives) enregistrées | [x] | 11/12/2026 | ETU1|
| Changements de rôle enregistrés | [x] | 11/12/2026 | ETU1|
| Écran `/admin/journal` réservé à l'administrateur | [x] | 11/12/2026 | ETU1|
| Liste paginée avec filtre par action, utilisateur et date | [x] | 11/12/2026 | ETU1|
| Aucune donnée sensible écrite dans le journal (mots de passe, jetons) | [x] | 11/12/2026 | ETU1|

**Liste des actions journalisées et justification de chacune :**

| Action | Raison de la journaliser |
|---|---|
| Connexion échouée | On peut repérer ce qui tentent de se connecter trop rapidement, pour voir les spams |
| Supression  | On supprime pour pouvoir voir l'historique du bien pour éviter de totu perdre |
| Changementde role  | On enregistre cela dans le journal pour voir si on tente de voler un role comme un client qui passe à admin |


---

## Étape 4 : Historique des changements de statut des commandes

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table d'historique (commande, ancien statut, nouveau statut, utilisateur, date) | [x] | 11/12/2026 | ETU 2 |
| Enregistrement automatique à chaque changement de statut | [x] | 11/12/2026 | ETU 2 |
| Affichage chronologique dans le détail d'une commande | [x] | 11/12/2026 | ETU 2 |
| Transitions de statut autorisées définies et contrôlées côté serveur | [x] | 11/12/2026 | ETU 2 |

**Transitions autorisées (à compléter) :**

| Statut de départ | Statuts possibles ensuite | Rôle autorisé |
|---|---|---|
|  | EN_ATTENTE | client |
| EN_ATTENTE | CONFIRMEE, ANNULEE | agent |
| CONFIRMEE | EFFECTUEE | agent |

---

## Étape 5 : Tests de sécurité de la partie 1

| Test | Résultat attendu | Résultat constaté |
|---|---|---|
| Jeton de réinitialisation expiré | Refusé avec un message clair | Message lien invalide ou expiré |
| Jeton de réinitialisation déjà utilisé | Refusé | Message lien invalide ou expiré |
| Demande de réinitialisation pour une adresse inconnue | Même message que pour une adresse connue | Lien invalide |
| Plusieurs demandes rapprochées | Limite appliquée | On a une limtie qui s'applique |
| Accès au journal avec un compte non administrateur | Refus (403) | Message d'erreur : action impossible |
| Changement de statut non autorisé par un utilisateur | Refus | … |

**Autres tests réalisés :** …

---

## Étape 6 : Jalon de la partie 1

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration, méthode d'envoi des e-mails)
- [x] `schema.sql` et `seed.sql` à jour
- [x] Les trois fonctions (mot de passe oublié, vérification de l'e-mail, journal) présentables en démonstration

**Adresse du dernier commit : https://github.com/ambintsoandria-web/Location/commit/347b1c487756046fe2a6b81a67bdacf08f3110e0**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| Mise en page (UI) | IA générative | Aide à la rédaction des règles CSS pour structurer les formulaires, tableaux et listes | Vérification visuelle du rendu sur navigateur et responsive | Ajustement des couleurs, marges et tailles de boutons selon notre charte |
| Développement PHP / SQL | IA générative | Rappel et correction de syntaxes (requêtes SQLite, pagination, formulaires HTML) | Exécution et tests fonctionnels sur notre serveur local | Adaptation des noms de variables et méthodes aux conventions de notre squelette |

Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :

- Lors d'une demande de syntaxe pour importer notre script SQLite en ligne de commande, l'IA a proposé l'opérateur de redirection <, qui génère une erreur de syntaxe sous PowerShell. Nous l'avons repéré immédiatement à l'exécution dans le terminal et remplacé par la commande interne .read directement dans sqlite3.

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**
Dans la conception de la base de donnée, comme dans la génération du log de l'email qui était un simple fichier totalement faussé
---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 05/12/2026 | 2h00 | Choix du thème (locations immobilières), définition des rôles et de la matrice des droits. | Concevoir la base SQLite et installer FlightPHP MVC. | Écarter les thèmes trop vastes (e-commerce, école). |
| 06/12/2026 | 2h30 | Création du schéma SQLite (location.sql), initialisation de location.db et configuration de Flight. | Coder l'inscription, la connexion et la vérification d'e-mail. | Erreur de redirection < sous PowerShell, résolue avec .read dans sqlite3. |
| 11/12/2026 | 3h00 | Implémentation de la vérification d'e-mail (mails.log, changement d'adresse) et du journal d'audit (/admin/journal). | Finaliser le suivi des baux, paiements de loyers et tableau de bord admin. | Conflits Git sur location.db, réglés en ajoutant database/*.db au .gitignore. |
---

## Répartition du travail pour la partie 1
| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | Schéma SQLite, configuration Flight, authentification, vérification d'e-mail et simulation via mails.log. |
| Membre 2 (ETU 2) | Gestion des droits et blocages avant vérification, changement d'adresse e-mail, journal d'audit et pagination /admin/journal. |

---

## Bilan de la partie 1

**Points réussis :**
- Mise en place fonctionnelle de l'authentification sécurisée et du hashage des mots de passe.
- Vérification d'e-mail complète avec simulation locale (mails.log), renvoi de lien et conservation de l'ancienne adresse avant validation.
- Journal d'audit fonctionnel (/admin/journal) avec enregistrement des connexions échouées, suppressions et changements de rôle, accompagné de filtres et d'une pagination.



**Difficultés principales :** 
- Gestion des conflits Git liés au fichier de base de données local location.db lors des échanges entre membres du binôme.
- Respect strict de l'architecture MVC en évitant de placer des requêtes SQL directement dans les contrôleurs.



**Notion de sécurité mieux comprise après cette partie, expliquée avec les mots du binôme :** 
- Nous avons compris que cacher un bouton dans l'interface ne suffit pas à sécuriser une action. Il faut systématiquement vérifier les rôles, la propriété des données et la validité des jetons côté serveur avant d'exécuter une opération, tout en gardant une trace des actions sensibles dans un journal sans jamais y inscrire de données confidentielles comme les mots de passe ou les tokens.


**Points à reprendre avec l'enseignant :** 
- Validation de l'organisation de notre journal d'audit et des règles de traçabilité lors des suppressions définitives.
