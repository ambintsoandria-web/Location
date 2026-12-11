# Suivi d'avancement du binôme : niveau 3, partie 2 (confort et robustesse)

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

## Prérequis : niveau 3, partie 1 validée

- [x] Mot de passe oublié fonctionnel (jeton expirant et à usage unique)
- [x] Vérification de l'adresse e-mail fonctionnelle
- [x] Journal des actions sensibles consultable par l'administrateur
- [x] Historique des changements de statut visible dans le détail d'une commande
- [x] Les tests de sécurité de la partie 1 sont réussis

**Points de la partie 1 encore fragiles à corriger avant de continuer :** …

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Corbeille et restauration | Terminé | 11/12/2026 |
| 2 | Alertes du tableau de bord | Terminé | 11/12/2026 |
| 3 | Préférences de l'utilisateur | Terminé | 11/12/2026 |
| 4 | Gestion de la perte de connexion | Terminé | 11/12/2026 |
| 5 | Contrôle qualité final | Terminé | 11/12/2026 |
| 6 | Jalon final du niveau 3 et démonstration | Terminé | 11/12/2026 |

---

## Étape 1 : Corbeille et restauration

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Écran de la corbeille (éléments dont `deleted_at` est rempli) | [x] | 11/12/2026 | ETU1 |
| Restauration d'un élément | [x] | 11/12/2026 | ETU1 |
| Suppression définitive depuis la corbeille, réservée à l'administrateur | [x] | 11/12/2026 | ETU1 |
| Restauration et suppression définitive écrites dans le journal | [x] | 11/12/2026 | ETU1 |
| Règle appliquée aux données liées lors d'une restauration | [x] | 11/12/2026 | ETU1 |

**Règle retenue pour les données liées (exemple : restaurer un client restaure-t-il ses commandes ?) et justification :**

- Restaurer un user ne remet pas à sa place les demande de visites cette action change juste ses visites du statut de : ANNULEE à en EN_ATTENTE

- Restaurer un bien change juste le deleted_at à null ca restaure juste aussi visite en statut EN_ATTENTE

**Question à trancher et réponse du binôme : faut-il vider la corbeille automatiquement après un certain délai ? Pourquoi ?**

Oui il faut vider la corbeille automatiquement pour une question de gestion de mémoire et de performances, pour les améliorer

---

## Étape 2 : Alertes du tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Alerte de stock bas, avec un seuil défini | [ ] | … | … |
| Alerte de commandes en retard | [x] | 11/12/2026 | ETU 2 |
| Alertes affichées avec un texte et une icône, pas la couleur seule | [x] | 11/12/2026 | ETU 2 |
| Lien de chaque alerte vers la liste filtrée correspondante | [x] | 11/12/2026 | ETU 2 |
| Calcul des alertes réalisé côté base de données | [x] | 11/12/2026 | ETU 2 |

**Définitions retenues :**

- Seuil de stock bas (valeur fixe ou propre à chaque produit) : …
- Critère d'une commande en retard : dans notre cas, c’est le loyer en retard. Un loyer est en retard, si sa date d’échéance (par défaut, le 5 du mois) est antérieure à aujourd’hui.

**Requête SQL de l'alerte de stock bas (à coller) :**

```sql
UPDATE paiements_loyers SET statut = 'EN_RETARD' WHERE statut = 'EN_ATTENTE' AND date_echeance < datetime('now')
```

---

## Étape 3 : Préférences de l'utilisateur

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table des préférences (par exemple `UserPreference`) ajoutée au schéma | [x] | 11/12/2026 | ETU 2 |
| Choix de la langue (au moins deux langues pour les libellés principaux) | [x] | 11/12/2026 | ETU 2 |
| Activation et désactivation des notifications | [x] | 11/12/2026 | ETU 2 |
| Préférences enregistrées côté serveur | [x] | 11/12/2026 | ETU 2 |
| Préférences retrouvées après déconnexion puis connexion depuis un autre navigateur | [x] | 11/12/2026 | ETU 2 |

**Organisation retenue pour les textes traduits (fichiers de langue, tableau, autre) et justification :**

Les textes traduits sont retenues dans un fichier PHP. Ainsi, l’import des textes est plus simple.

---

## Étape 4 : Gestion de la perte de connexion

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Message clair lorsqu'une requête échoue faute de réseau | [x] | 11/12/2026 | ETU1 |
| Saisie du formulaire conservée après l'échec | [x] | 11/12/2026 | ETU1 |
| Bouton pour réessayer | [x] | 11/12/2026 | ETU1 |
| Détection de l'état en ligne ou hors ligne | [x] | 11/12/2026 | ETU1 |
| Aucun doublon créé lorsque l'utilisateur réessaie | [x] | 11/12/2026 | ETU1 |

**Méthode du test (par exemple coupure du réseau dans les outils du navigateur) et résultat :**

- Utilisation de l'onglet network : on met en offline et on voit que le réseau se coupe et le message d'erreur s'affiche 

**Explication en 3 lignes : pourquoi un nouvel essai peut créer un doublon et comment l'éviter :**
Un nouvel essaie peut créer un doublon car le formulaire est renvoyé une deuxième fois, pour éviter cela on peut utiliser un token unique pour chaque envoi de formulaire et vérifier si ce token a déjà été utilisé avant de traiter la requête.

---

## Étape 5 : Contrôle qualité final

- [x] Aucun secret (mot de passe, clé, identifiant de messagerie) dans le dépôt Git
- [x] Droits vérifiés sur chaque route, y compris les nouvelles (corbeille, journal, préférences)
- [x] Base SQLite recréée de zéro à partir des scripts, sans erreur
- [x] Parcours principaux relus par le binôme sur téléphone et sur ordinateur
- [x] Liste des fonctions non terminées, avec leur état, rédigée dans le `README`
- [x] (Optionnel) Tests automatisés sur les parcours critiques

**Faiblesses connues du projet, expliquées honnêtement :** …

Les faiblesses principales du projet sont : 
- la gestion des erreurs coté serveur n'est pas encore parfaitement gérée, il faut améliorer la gestion des erreurs pour que l'utilisateur puisse comprendre ce qui se passe.
- l'envoi des emails (néanmoins, il peut déjà envoyer des emails sur un serveur mailtip local)

## Étape 6 : Jalon final du niveau 3 et démonstration

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration)
- [x] `schema.sql` et `seed.sql` à jour
- [x] Note de recherche complète, sources incluses

**Scénario de démonstration du niveau 3 réalisé sans erreur :**

- [x] Demander la réinitialisation d'un mot de passe et suivre le lien reçu
- [x] Vérifier une adresse e-mail à l'inscription
- [x] Changer le statut d'une commande et consulter son historique
- [x] Supprimer un élément, le retrouver dans la corbeille, puis le restaurer
- [x] Montrer une alerte de stock bas et suivre son lien vers la liste filtrée
- [x] Changer la langue et vérifier qu'elle est conservée après reconnexion
- [x] Consulter le journal en tant qu'administrateur et y retrouver les actions précédentes
- [x] Simuler une perte de connexion pendant un envoi de formulaire

**Adresse du dernier commit : https://github.com/ambintsoandria-web/Location/commit/469496d3db19266931b67a003ddc26847d5f94b0**

Commit relevé au moment de cette rédaction. Les dernières modifications locales restent à committer.

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).
| Action | Raison de la journaliser |
|---|---|
| Connexion échouée | On peut repérer ce qui tentent de se connecter trop rapidement, pour voir les spams |
| Aide au niveau syntaxique de l'email | l'IA nous a permis d'en savoir plus sur les syntaxes difficiles |
| Design | Elle est utile pour améliorer l'expérience utilisateur, le design général de l'application et tout  |
| Vérification d'erreurs | Elle est utile pour voir ses erreurs cachées très difficiles |



**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

Au début, l’IA mettait trop de requêtes et de logique dans les contrôleurs. Le code fonctionnait peut-être, mais il était difficile à suivre et ne respectait pas notre organisation. On l’a repéré en voyant les appels à `eq()` et les insertions directement dans les contrôleurs. On a demandé de déplacer ces traitements dans les modèles et de découper les gros blocs en petites méthodes.

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

Une coupure réseau ne veut pas forcément dire que le serveur n’a rien enregistré. Il peut avoir reçu le formulaire et créé le bien, alors que le navigateur n’a pas reçu sa réponse. Si on renvoie tout sans vérifier, on risque de créer deux biens. Notre nouvel essai garde donc le même jeton : le serveur le reconnaît et ne refait pas l’action.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 11/12/2026 | À préciser par le binôme | Corbeille, restauration, journalisation, alertes, préférences et gestion de la perte de connexion ; rédaction du bilan. | Refaire la démonstration complète, vérifier les points encore fragiles et committer les derniers fichiers. | Envoi d’e-mails simulé en local ; besoin de simplifier plusieurs propositions de code de l’IA. |

---

## Répartition du travail pour la partie 2

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | Corbeille des biens et des utilisateurs, restauration, suppression définitive et journalisation ; gestion de la perte de connexion, conservation de la saisie et nouvel essai sans doublon. |
| Membre 2 (ETU 2) | Alertes du tableau de bord liées aux loyers en retard ; préférences de langue et de notifications enregistrées côté serveur. |

---

## Bilan final du projet

**Points réussis :** Nous avons adapté le sujet à la location immobilière et relié les principales étapes : bien, visite, contrat, loyer et incident. La navigation est plus claire, les biens peuvent avoir plusieurs photos et les actions sont limitées selon le rôle. La corbeille et le journal permettent aussi de mieux suivre les manipulations.

**Difficultés principales du projet :** Le plus difficile a été de garder un code simple tout en gérant les droits et les liens entre les données. Supprimer un utilisateur ou un bien peut toucher d’autres informations. La vérification des e-mails et les coupures réseau ont aussi demandé plus de réflexion que prévu. L’envoi réel des e-mails reste un point à améliorer.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** Une route associe une adresse et une méthode HTTP à une action. Nous utilisons GET pour consulter et POST pour modifier les données. Le contrôleur récupère la demande, vérifie les accès et appelle le modèle qui travaille avec SQLite. Les données reçues doivent être validées côté serveur et les valeurs affichées dans les vues doivent être échappées.

**Évolution de la façon de travailler avec l'IA entre le niveau 1 et le niveau 3 :** Au début, on demandait surtout de générer des pages entières. Ensuite, on a donné des consignes plus précises : conserver la configuration Flight, mettre les requêtes dans les modèles et écrire de petites méthodes faciles à expliquer. On a aussi appris à demander une correction ciblée et à vérifier le résultat au lieu de considérer qu’un code généré est forcément correct.

**Points à reprendre avec l'enseignant :** La configuration d’un véritable envoi d’e-mails, les règles de suppression des données liées et l’intérêt éventuel d’une purge automatique de la corbeille. Nous souhaitons aussi vérifier les limites de notre protection contre les doublons, qui repose sur la session, et refaire un essai où le serveur enregistre l’action mais où sa réponse est perdue.
