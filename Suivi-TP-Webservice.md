# Suivi — TP Webservices REST avec versions

**Binôme** : ETU003943 - ETU004158
**Classe / promotion** : S5 / P18A
**Dépôt Git** : https://github.com/ambintsoandria-web/Location

> Remplissez ce fichier au fil du TP, après chaque partie. Il sera récupéré en fin de séance.
> Statuts possibles : `À faire` · `En cours` · `Fait` · `Bloqué`

---

## 1. Avancement

| Partie | Intitulé | Statut | Temps passé (min) | Commit (hash court) |
|--------|----------|--------|-------------------|---------------------|
| 0 | Préparation | Fait | 10min | 6e122bd107882dd0363b6daca7365ab62ca3b24b |
| 1 | Isoler le modèle | Fait | 10min | 2ae6089548f12e63e030a1d41dc0968915bd0a4b |
| 2 | Première route API v1 | Fait | 10min | f515e406c6dd6e789300fceb606dd20743db8257 |
| 3 | Codes HTTP et erreurs JSON | Fait | 10min | 61780b87b9a4b095e6d5425a94bd3f965060d889 |
| 4 | POST, PUT, DELETE | Fait | 10min | 43f1a2272f29efebd0f5387aadd30dc9af1dc1b2 |
| 5 | Validation et format d'erreur v1 | Fait | 20min | 13c5ad8ce4969f9d42fc8d4d25267c4942a1dd02 |
| 6 | Pourquoi versionner (exercice) | Fait | 10min | 0676537e6c9b3bad5c0dc15f9a1b1e91f568f2d4 |
| 7 | Version 2 | Fait | 20min | 598f5488bd5adf955508b096085158b2f084b151 |
| 8 | Dépréciation de la v1 | Fait | 10min | a090febafcaa62fa65c512023a3d10de7b959c8e |
| 9 | Documentation | Fait | 20min | d8c823e67ffd6aac0b4225bf581a97e71bce62e8 |
| 10 | Facultatif | À faire | | |

---

## 2. Preuves de fonctionnement

Collez, pour chaque partie terminée, la commande `curl` utilisée et les premières lignes de la réponse (code de statut compris).

### Partie 2 — `GET /api/v1/commandes`

```
curl -i http://localhost:8000/api/v1/contrats

HTTP/1.1 200 OK
Host: localhost:8000
Date: Tue, 15 Dec 2026 07:31:22 GMT
Connection: close
X-Powered-By: PHP/8.5.12
Set-Cookie: tracy-session=77aa892a30; expires=Wed, 15 Dec 2027 13:31:22 GMT; Max-Age=31557600; path=/; HttpOnly; SameSite=Lax
Set-Cookie: location_session=e21f689bae6f473dcf18f0cd5c1204f4; path=/; HttpOnly; SameSite=Lax
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Content-Type: application/json

[{"id":1,"numero_bail":"BAIL-2026-001","bien_id":1,"locataire_id":4,"agent_id":2,"date_debut":"2026-08-01","date_fin":"2027-07-31","jour_echeance":5,"loyer_fixe":1500000,"caution_versee":1500000,"statut":"ACTIF","created_at":"2026-12-15 07:43:11"},{"id":4,"numero_bail":"BAIL-2026-004","bien_id":4,"locataire_id":7,"agent_id":2,"date_debut":"2026-09-15","date_fin":"2028-09-14","jour_echeance":15,"loyer_fixe":2200000,"caution_versee":2200000,"statut":"ACTIF","created_at":"2026-12-15 07:43:11"},{"id":5,"numero_bail":"BAIL-2026-005","bien_id":5,"locataire_id":8,"agent_id":3,"date_debut":"2026-10-01","date_fin":null,"jour_echeance":5,"loyer_fixe":900000,"caution_versee":900000,"statut":"ACTIF","created_at":"2026-12-15 07:43:11"},{"id":6,"numero_bail":"BAIL-2026-006","bien_id":7,"locataire_id":4,"agent_id":3,"date_debut":"2026-11-01","date_fin":"2027-10-31","jour_echeance":8,"loyer_fixe":2800000,"caution_versee":2800000,"statut":"ACTIF","created_at":"2026-12-15 07:43:11"},{"id":9,"numero_bail":"BAIL-2026-099","bien_id":2,"locataire_id":6,"agent_id":3,"date_debut":"2026-12-15","date_fin":null,"jour_echeance":10,"loyer_fixe":1800000,"caution_versee":1800000,"statut":"ACTIF","created_at":"2026-12-15 08:12:58"}]
```

### Partie 3 — 404 JSON

```
curl -i http://localhost:8000/api/v1/contrats/99999

HTTP/1.1 404 Not Found
Host: localhost:8000
Date: Tue, 15 Dec 2026 07:50:17 GMT
Connection: close
X-Powered-By: PHP/8.5.12
Set-Cookie: tracy-session=eb1c928a6a; expires=Wed, 15 Dec 2027 13:50:17 GMT; Max-Age=31557600; path=/; HttpOnly; SameSite=Lax
Set-Cookie: location_session=8186d6c2f89a9cfcb20e2fb6c2da172f; path=/; HttpOnly; SameSite=Lax
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Content-Type: application/json

{"erreur":"Contrat introuvable"}
```


```
curl -i http://localhost:8000/api/v1/inconnu

HTTP/1.1 404 Not Found
Host: localhost:8000
Date: Tue, 15 Dec 2026 07:50:48 GMT
Connection: close
X-Powered-By: PHP/8.5.12
Set-Cookie: tracy-session=92e3a483bf; expires=Wed, 15 Dec 2027 13:50:48 GMT; Max-Age=31557600; path=/; HttpOnly; SameSite=Lax
Set-Cookie: location_session=a97c7c5a3b3294c23ba45611ce70ad04; path=/; HttpOnly; SameSite=Lax
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Content-Type: application/json

{"erreur":"Route introuvable"}
```

### Partie 4 — POST / PUT / DELETE

```
curl -i -X POST http://localhost:8000/api/v1/contrats \
  -H "Content-Type: application/json" \
  -d '{
    "numero_bail": "BAIL-DEMO-001",
    "bien_id": 1,
    "locataire_id": 5,
    "agent_id": 2,
    "date_debut": "2026-12-15",
    "jour_echeance": 5,
    "loyer_fixe": 650000,
    "caution_versee": 1300000
  }'

HTTP/1.1 201 Created
Host: localhost:8000
Date: Tue, 15 Dec 2026 09:35:09 GMT
Connection: close
X-Powered-By: PHP/8.5.12
Set-Cookie: tracy-session=b80bd0b09d; expires=Wed, 15 Dec 2027 15:35:09 GMT; Max-Age=31557600; path=/; HttpOnly; SameSite=Lax
Set-Cookie: location_session=ae022dd72f00874b66f96c6bbed204f7; path=/; HttpOnly; SameSite=Lax
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Deprecation: true
Sunset: Wed, 30 Jun 2027 23:59:59 GMT
Link: </api/v2>; rel="successor-version"
Location: /api/v1/contrats/10
Content-Type: application/json

{"id":10}
```

```
curl -i -X PUT http://localhost:8000/api/v1/contrats/10 \
  -H "Content-Type: application/json" \
  -d '{
    "numero_bail": "BAIL-DEMO-001",
    "bien_id": 1,
    "locataire_id": 5,
    "agent_id": 2,
    "date_debut": "2026-12-15",
    "jour_echeance": 10,
    "loyer_fixe": 700000,
    "caution_versee": 1300000,
    "statut": "ACTIF"
  }'

HTTP/1.1 200 OK
Host: localhost:8000
Date: Tue, 15 Dec 2026 09:35:54 GMT
Connection: close
X-Powered-By: PHP/8.5.12
Set-Cookie: tracy-session=a8ab5cd1c1; expires=Wed, 15 Dec 2027 15:35:54 GMT; Max-Age=31557600; path=/; HttpOnly; SameSite=Lax
Set-Cookie: location_session=1aba8c94c7651be417be80cd059e4860; path=/; HttpOnly; SameSite=Lax
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Deprecation: true
Sunset: Wed, 30 Jun 2027 23:59:59 GMT
Link: </api/v2>; rel="successor-version"
Content-Type: application/json

{"message":"Contrat modifi\u00e9","id":10}
```

```
curl -i -X DELETE http://localhost:8000/api/v1/contrats/10

HTTP/1.1 200 OK
Host: localhost:8000
Date: Tue, 15 Dec 2026 09:37:40 GMT
Connection: close
X-Powered-By: PHP/8.5.12
Set-Cookie: tracy-session=3fc2cb60ca; expires=Wed, 15 Dec 2027 15:37:40 GMT; Max-Age=31557600; path=/; HttpOnly; SameSite=Lax
Set-Cookie: location_session=74c3a251f88b447f4b9b68df95c5cf75; path=/; HttpOnly; SameSite=Lax
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Deprecation: true
Sunset: Wed, 30 Jun 2027 23:59:59 GMT
Link: </api/v2>; rel="successor-version"
Content-Type: application/json

{"message":"Contrat supprim\u00e9","id":10}
```

### Partie 5 — Validation (400)

```
curl -i -X POST http://localhost:8000/api/v1/contrats \
  -H "Content-Type: application/json" -d '{"bien_id":999999,"locataire_id":999999,"agent_id":999999,"date_debut":"2026-10-30","date_fin":"2026-10-20","jour_echeance":30,"loyer_fixe":-5,"caution_versee":-5,"statut":"INVALIDE"}'

HTTP/1.1 400 Bad Request
Host: localhost:8000
Date: Tue, 15 Dec 2026 08:47:32 GMT
Connection: close
X-Powered-By: PHP/8.5.12
Set-Cookie: tracy-session=5974a3f9bc; expires=Wed, 15 Dec 2027 14:47:32 GMT; Max-Age=31557600; path=/; HttpOnly; SameSite=Lax
Set-Cookie: location_session=e0c41c46510f99a93759be2b22864497; path=/; HttpOnly; SameSite=Lax
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Content-Type: application/json

{"erreur":"bien_id : inexistant ; locataire_id : inexistant ; agent_id : inexistant ; date_fin : doit \u00eatre apr\u00e8s date_debut ; jour_echeance : nombre entre 1 et 28 attendu ; loyer_fixe : entier positif attendu ; caution_versee : invalide"}
```

### Partie 7 — Liste v2 avec pagination et filtre

```
curl -s "http://localhost:8000/api/v2/contrats?page=1&limite=3&statut=ACTIF"

{"data":[{"id":1,"numero_contrat":"BAIL-2026-001","bien_id":1,"locataire_id":4,"agent_id":2,"date_contrat":"2026-08-01","date_fin":"2027-07-31","jour_echeance":5,"loyer_fixe":{"valeur":1500000,"devise":"MGA"},"caution_versee":{"valeur":1500000,"devise":"MGA"},"statut":"ACTIF","created_at":"2026-12-15 07:43:11"},{"id":4,"numero_contrat":"BAIL-2026-004","bien_id":4,"locataire_id":7,"agent_id":2,"date_contrat":"2026-09-15","date_fin":"2028-09-14","jour_echeance":15,"loyer_fixe":{"valeur":2200000,"devise":"MGA"},"caution_versee":{"valeur":2200000,"devise":"MGA"},"statut":"ACTIF","created_at":"2026-12-15 07:43:11"},{"id":5,"numero_contrat":"BAIL-2026-005","bien_id":5,"locataire_id":8,"agent_id":3,"date_contrat":"2026-10-01","date_fin":null,"jour_echeance":5,"loyer_fixe":{"valeur":900000,"devise":"MGA"},"caution_versee":{"valeur":900000,"devise":"MGA"},"statut":"ACTIF","created_at":"2026-12-15 07:43:11"}],"meta":{"page":1,"limite":3,"total":5}}
```

```
curl -s  http://localhost:8000/api/v1/contrats

[{"id":1,"0":1,"numero_bail":"BAIL-2026-001","1":"BAIL-2026-001","bien_id":1,"2":1,"locataire_id":4,"3":4,"agent_id":2,"4":2,"date_debut":"2026-08-01","5":"2026-08-01","date_fin":"2027-07-31","6":"2027-07-31","jour_echeance":5,"7":5,"loyer_fixe":1500000,"8":1500000,"caution_versee":1500000,"9":1500000,"statut":"ACTIF","10":"ACTIF","created_at":"2026-12-15 07:43:11","11":"2026-12-15 07:43:11"},{"id":4,"0":4,"numero_bail":"BAIL-2026-004","1":"BAIL-2026-004","bien_id":4,"2":4,"locataire_id":7,"3":7,"agent_id":2,"4":2,"date_debut":"2026-09-15","5":"2026-09-15","date_fin":"2028-09-14","6":"2028-09-14","jour_echeance":15,"7":15,"loyer_fixe":2200000,"8":2200000,"caution_versee":2200000,"9":2200000,"statut":"ACTIF","10":"ACTIF","created_at":"2026-12-15 07:43:11","11":"2026-12-15 07:43:11"},{"id":5,"0":5,"numero_bail":"BAIL-2026-005","1":"BAIL-2026-005","bien_id":5,"2":5,"locataire_id":8,"3":8,"agent_id":3,"4":3,"date_debut":"2026-10-01","5":"2026-10-01","date_fin":null,"6":null,"jour_echeance":5,"7":5,"loyer_fixe":900000,"8":900000,"caution_versee":900000,"9":900000,"statut":"ACTIF","10":"ACTIF","created_at":"2026-12-15 07:43:11","11":"2026-12-15 07:43:11"},{"id":6,"0":6,"numero_bail":"BAIL-2026-006","1":"BAIL-2026-006","bien_id":7,"2":7,"locataire_id":4,"3":4,"agent_id":3,"4":3,"date_debut":"2026-11-01","5":"2026-11-01","date_fin":"2027-10-31","6":"2027-10-31","jour_echeance":8,"7":8,"loyer_fixe":2800000,"8":2800000,"caution_versee":2800000,"9":2800000,"statut":"ACTIF","10":"ACTIF","created_at":"2026-12-15 07:43:11","11":"2026-12-15 07:43:11"},{"id":9,"0":9,"numero_bail":"BAIL-2026-099","1":"BAIL-2026-099","bien_id":2,"2":2,"locataire_id":6,"3":6,"agent_id":3,"4":3,"date_debut":"2026-12-15","5":"2026-12-15","date_fin":null,"6":null,"jour_echeance":10,"7":10,"loyer_fixe":1800000,"8":1800000,"caution_versee":1800000,"9":1800000,"statut":"ACTIF","10":"ACTIF","created_at":"2026-12-15 08:12:58","11":"2026-12-15 08:12:58"}]
```

### Partie 8 — En-têtes de dépréciation sur la v1

```
curl -i http://localhost:8000/api/v1/contrats | head -n 14

HTTP/1.1 200 OK
Host: localhost:8000
Date: Tue, 15 Dec 2026 08:58:48 GMT
Connection: close
X-Powered-By: PHP/8.5.12
Set-Cookie: tracy-session=365fff4f0b; expires=Wed, 15 Dec 2027 14:58:48 GMT; Max-Age=31557600; path=/; HttpOnly; SameSite=Lax
Set-Cookie: location_session=c3e1fcceeb4c568e92dc1912a4329419; path=/; HttpOnly; SameSite=Lax
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Deprecation: true
Sunset: Wed, 30 Jun 2027 23:59:59 GMT
Link: </api/v2>; rel="successor-version"
Content-Type: application/json
```

---

## 3. Exercice de la partie 6 : classement des changements

| # | Changement | Compatible ou cassant | Justification (1 phrase) |
|---|------------|-----------------------|--------------------------|
| 1 | Ajouter le champ `email` |Compatible| Le client prends le serveur renvoi juste des données et meme si l'user ne le prend pas ca n'a aucun impact car ce sont des données à traiter ou pas |
| 2 | Renommer `date_cmd` en `date_commande` |cassant| il se peut que des requetes utilisent ce champ et cela peut affecter les clients qui s'appuient sur l'ancien nom |
| 3 | Passer `montant` à un objet `{valeur, devise}` |cassant| cela modifie la structure des données renvoyées et peut affecter les clients qui s'appuient sur l'ancienne structure |
| 4 | Ajouter le paramètre facultatif `?statut=` |Compatible| L'ajout d'un paramètre facultatif ne change pas le comportement par défaut et est donc compatible |
| 5 | Entourer la liste d'un objet `{ "data": [...] }` |cassant| cela modifie la structure des données renvoyées et peut affecter les clients qui s'appuient sur l'ancienne structure |
| 6 | Renvoyer 404 au lieu d'une liste vide |cassant| cela change le comportement de l'API et peut affecter les clients qui s'appuient sur le comportement précédent |

---

## 4. Questions de réflexion

**Partie 2 — Que renvoie l'API quand la table est vide ? Est-ce du JSON valide ?**

L’API renvoie une liste vide. C’est du JSON valide.

**Partie 7 — Pourquoi n'est-il pas nécessaire de dupliquer le SQL entre la v1 et la v2 ?**
Il n'est pas nécessaire de dupliquer le SQL entre la v1 et la v2 car les deux versions peuvent partager le même modèle de données et les mêmes requêtes SQL. La logique de présentation des données peut être différente, mais la récupération des données reste identique.

**Partie 7 — Où modifier le code si une nouvelle règle de validation apparaît ? Combien de fichiers sont concernés ?**

La modification du code pour une nouvelle règle de validation se ferait dans le contrôleur de l'API, plus précisément dans la méthode qui gère la création ou la mise à jour des ressources. Le nombre de fichiers concernés dépend de l'architecture de l'application, mais généralement, cela pourrait impliquer le fichier du contrôleur correspondant à la ressource concernée et éventuellement le modèle si la validation est effectuée au niveau du modèle.
**Partie 7 — Quel changement du cahier aurait pu être ajouté à la v1 sans la casser ? Pourquoi ne l'a-t-on pas fait ?**
Un changement qui aurait pu être ajouté à la v1 sans la casser est l'ajout d'un champ facultatif dans la réponse JSON, par exemple un champ "description" pour les contrats. Cela n'aurait pas cassé la compatibilité car les clients existants ignoreraient simplement ce nouveau champ s'ils ne l'utilisent pas. Cependant, cela n'a pas été fait probablement pour maintenir la simplicité de l'API et éviter d'introduire des champs qui ne sont pas encore nécessaires ou définis dans le cahier des charges initial.
---

## 5. Test de non-régression de la v1

| Appel testé | Réponse identique avant/après la v2 ? (oui/non) | Si non, correction apportée |
|-------------|-----------------------------------------------|-----------------------------|
| Liste | oui | |
| Un élément | oui | |
| Élément inexistant (404) | oui | |
| Création | oui | |
| Validation (400) | oui | |
| Suppression | oui | |

---

## 6. Difficultés rencontrées

| Partie | Difficulté | Solution trouvée (ou question restée ouverte) |
|--------|------------|-----------------------------------------------|
| api/routes.php | Ce n’était pas évident où il fallait l’appeler | Il fallait revoir tout le parcours d’une requête à partir de public/index.php |

---

## 7. Usage de l'IA

L'IA est autorisée. Notez chaque usage significatif.

| Partie | Outil utilisé | Demande formulée (résumé) | Réponse utilisée telle quelle, adaptée ou rejetée ? | Vérification faite (test, lecture, curl) |
|--------|---------------|---------------------------|------------------------------------------------------|-------------------------------------------|
| Documentation de l’API | ChatGPT | Génération de la documentation | Adaptée | Vérification du résultat |
| Aide pour le codage | ChatGPT | Questions sur l’utilisation des fonctions PHP et Flight | Adaptée | Lecture du code et test |

Question : citez une proposition de l'IA que vous avez dû corriger, et expliquez l'erreur.

Les propositions ne sont pas toujours cohérents avec notre base de données, et il fallait alors les adapter.

---

## 8. Répartition du travail dans le binôme

| Membre | Travaux principalement réalisés | Travaux relus ou testés pour l'autre |
|--------|----------------------------------|-------------------------------------|
| Étudiant 1 | Extraction du modèle Commande, gestion des erreurs HTTP, création des routes POST/PUT/DELETE, étude de la compatibilité, création de la version 2 avec pagination et présentateurs. | Routes de lecture API, validation des données, middleware de dépréciation et documentation. |
| Étudiant 2 | Création des routes API GET, gestion de la lecture des commandes, validation des données, middleware de dépréciation et documentation de l'API. | Modèle, gestion des erreurs HTTP, routes d'écriture et versionnement de l'API. |

---

## 9. Bilan

**Trois notions retenues :**

1. La séparation entre le modèle, les contrôleurs et les routes permet d'avoir un code mieux organisé et plus facile à maintenir.
2. Les codes HTTP permettent d'indiquer clairement le résultat d'une requête API, tandis que JSON facilite l'échange de données.
3. Le versionnement permet de faire évoluer une API sans perturber les applications qui utilisent encore une ancienne version.

**Une chose à améliorer dans notre API si nous avions deux heures de plus :**

Nous aimerions renforcer la sécurité de l'API avec un système d'authentification.
