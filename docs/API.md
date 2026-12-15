
# Location — Gestion immobilière — Documentation de l’API

## 1. Présentation

Cette documentation décrit les deux versions de l'API REST de gestion des contrats de location.

- **v1** : version historique, dépréciée depuis le 15 décembre 2026.
- **v2** : nouvelle version avec des réponses structurées, la pagination, le filtrage et une gestion détaillée des erreurs.

### URL de base

```text
/api/v1
/api/v2
```

Les requêtes utilisant un corps doivent transmettre du JSON avec l'en-tête :

```http
Content-Type: application/json
```

---

# 2. API v1 – Contrats

La version 1 propose cinq opérations CRUD.

## 2.1 Liste des routes

| Méthode | Adresse | Description | Codes HTTP |
|---|---|---|---|
| POST | `/api/v1/contrats` | Créer un contrat | 201, 400, 404 |
| GET | `/api/v1/contrats` | Lister les contrats | 200 |
| GET | `/api/v1/contrats/{id}` | Consulter un contrat | 200, 404 |
| PUT | `/api/v1/contrats/{id}` | Modifier un contrat | 200, 400, 404 |
| DELETE | `/api/v1/contrats/{id}` | Supprimer un contrat | 200, 404 |

## 2.2 Création d'un contrat

**POST** `/api/v1/contrats`

Permet de créer un nouveau contrat de location.

Exemple :

```bash
curl -X POST http://localhost/api/v1/contrats \
-H "Content-Type: application/json" \
-d '{
  "bien_id": 1,
  "locataire_id": 2,
  "agent_id": 3,
  "date_debut": "2026-12-15",
  "jour_echeance": 5,
  "loyer_fixe": 150000,
  "caution_versee": 150000
}'
```

Réponse – `201 Created` :

```json
{
  "id": 1
}
```

En-tête de réponse :

```http
Location: /api/v1/contrats/1
```

Autres réponses possibles :

- `400 Bad Request` : corps JSON invalide ou erreur lors de la création.
- `404 Not Found` : erreurs de validation selon l'implémentation actuelle.

## 2.3 Liste des contrats

**GET** `/api/v1/contrats`

Retourne la liste complète des contrats, triés par identifiant croissant.

Exemple :

```bash
curl -X GET http://localhost/api/v1/contrats
```

Réponse – `200 OK` :

```json
[
  {
    "id": 1,
    "numero_bail": "BAIL-001",
    "bien_id": 1,
    "locataire_id": 2,
    "agent_id": 3,
    "date_debut": "2026-12-15",
    "date_fin": null,
    "jour_echeance": 5,
    "loyer_fixe": 150000,
    "caution_versee": 150000,
    "statut": "ACTIF",
    "created_at": "2026-12-15 10:00:00"
  }
]
```

## 2.4 Consultation d'un contrat

**GET** `/api/v1/contrats/{id}`

Permet de consulter un contrat à partir de son identifiant.

Exemple :

```bash
curl -X GET http://localhost/api/v1/contrats/1
```

Réponse – `200 OK` :

```json
{
  "id": 1,
  "numero_bail": "BAIL-001",
  "bien_id": 1,
  "locataire_id": 2,
  "agent_id": 3,
  "date_debut": "2026-12-15",
  "date_fin": null,
  "jour_echeance": 5,
  "loyer_fixe": 150000,
  "caution_versee": 150000,
  "statut": "ACTIF",
  "created_at": "2026-12-15 10:00:00"
}
```

Réponse – `404 Not Found` :

```json
{
  "erreur": "Contrat introuvable"
}
```

## 2.5 Modification d'un contrat

**PUT** `/api/v1/contrats/{id}`

Permet de modifier les informations d'un contrat existant.

Exemple :

```bash
curl -X PUT http://localhost/api/v1/contrats/1 \
-H "Content-Type: application/json" \
-d '{
  "numero_bail": "BAIL-001",
  "bien_id": 1,
  "locataire_id": 2,
  "agent_id": 3,
  "date_debut": "2026-12-15",
  "jour_echeance": 10,
  "loyer_fixe": 175000,
  "caution_versee": 150000,
  "statut": "ACTIF"
}'
```

Réponse – `200 OK` :

```json
{
  "message": "Contrat modifié",
  "id": 1
}
```

Autres réponses possibles :

- `400 Bad Request` : corps JSON invalide.
- `404 Not Found` : contrat introuvable ou erreur de validation.

## 2.6 Suppression d'un contrat

**DELETE** `/api/v1/contrats/{id}`

Permet de supprimer un contrat à partir de son identifiant.

Exemple :

```bash
curl -X DELETE http://localhost/api/v1/contrats/1
```

Réponse – `200 OK` :

```json
{
  "message": "Contrat supprimé",
  "id": 1
}
```

Une erreur peut être retournée si la suppression échoue.

---

# 3. API v2 – Contrats

La version 2 conserve les cinq opérations CRUD, mais améliore la structure des réponses et la gestion des erreurs.

Les principales nouveautés sont :

- Une enveloppe JSON contenant `data` et `meta` pour les listes.
- Des montants représentés avec une valeur et une devise.
- Une pagination.
- Un filtrage par statut.
- Des erreurs structurées avec un code et le détail des champs concernés.

## 3.1 Liste des routes

| Méthode | Adresse | Description | Codes HTTP |
|---|---|---|---|
| POST | `/api/v2/contrats` | Créer un contrat | 201, 400 |
| GET | `/api/v2/contrats` | Lister les contrats | 200 |
| GET | `/api/v2/contrats/{id}` | Consulter un contrat | 200, 404 |
| PUT | `/api/v2/contrats/{id}` | Modifier un contrat | 200, 400, 404 |
| DELETE | `/api/v2/contrats/{id}` | Supprimer un contrat | 200, 404 |

## 3.2 Création d'un contrat

**POST** `/api/v2/contrats`

Permet de créer un contrat. Les montants sont représentés sous forme d'objets contenant une valeur et une devise.

Exemple :

```bash
curl -X POST http://localhost/api/v2/contrats \
-H "Content-Type: application/json" \
-d '{
  "bien_id": 1,
  "locataire_id": 2,
  "agent_id": 3,
  "date_debut": "2026-12-15",
  "jour_echeance": 5,
  "loyer_fixe": {
    "valeur": 150000,
    "devise": "MGA"
  },
  "caution_versee": {
    "valeur": 150000,
    "devise": "MGA"
  }
}'
```

Réponse – `201 Created` :

```json
{
  "data": {
    "id": 1
  }
}
```

## 3.3 Liste des contrats

**GET** `/api/v2/contrats`

Retourne les contrats avec une enveloppe `data` et des métadonnées `meta`.

Paramètres de requête :

| Paramètre | Description | Valeur par défaut |
|---|---|---|
| page | Numéro de page | 1 |
| limite | Nombre de résultats par page | 10 |
| statut | Filtre selon le statut du contrat | Aucun |

Exemple :

```bash
curl -X GET "http://localhost/api/v2/contrats?page=1&limite=10&statut=ACTIF"
```

Réponse – `200 OK` :

```json
{
  "data": [
    {
      "id": 1,
      "numero_bail": "BAIL-001",
      "bien_id": 1,
      "locataire_id": 2,
      "agent_id": 3,
      "date_debut": "2026-12-15",
      "date_fin": null,
      "jour_echeance": 5,
      "loyer_fixe": {
        "valeur": 150000,
        "devise": "MGA"
      },
      "caution_versee": {
        "valeur": 150000,
        "devise": "MGA"
      },
      "statut": "ACTIF"
    }
  ],
  "meta": {
    "page": 1,
    "limite": 10,
    "total": 42
  }
}
```

## 3.4 Consultation d'un contrat

**GET** `/api/v2/contrats/{id}`

Permet de consulter un contrat avec les nouveaux formats de données.

Exemple :

```bash
curl -X GET http://localhost/api/v2/contrats/1
```

Réponse – `200 OK` :

```json
{
  "data": {
    "id": 1,
    "numero_bail": "BAIL-001",
    "bien_id": 1,
    "locataire_id": 2,
    "agent_id": 3,
    "date_debut": "2026-12-15",
    "date_fin": null,
    "jour_echeance": 5,
    "loyer_fixe": {
      "valeur": 150000,
      "devise": "MGA"
    },
    "caution_versee": {
      "valeur": 150000,
      "devise": "MGA"
    },
    "statut": "ACTIF"
  }
}
```

Réponse – `404 Not Found` :

```json
{
  "erreur": {
    "code": "NOT_FOUND",
    "message": "Contrat introuvable",
    "champs": {}
  }
}
```

## 3.5 Modification d'un contrat

**PUT** `/api/v2/contrats/{id}`

Permet de modifier les informations d'un contrat en utilisant le nouveau format des montants.

Exemple :

```bash
curl -X PUT http://localhost/api/v2/contrats/1 \
-H "Content-Type: application/json" \
-d '{
  "numero_bail": "BAIL-001",
  "bien_id": 1,
  "locataire_id": 2,
  "agent_id": 3,
  "date_debut": "2026-12-15",
  "jour_echeance": 10,
  "loyer_fixe": {
    "valeur": 175000,
    "devise": "MGA"
  },
  "caution_versee": {
    "valeur": 150000,
    "devise": "MGA"
  },
  "statut": "ACTIF"
}'
```

Réponse – `200 OK` :

```json
{
  "data": {
    "message": "Contrat modifié",
    "id": 1
  }
}
```

Réponse en cas d'erreur de validation – `400 Bad Request` :

```json
{
  "erreur": {
    "code": "VALIDATION",
    "message": "Les données fournies sont invalides",
    "champs": {
      "loyer_fixe": "Une valeur positive est attendue"
    }
  }
}
```

## 3.6 Suppression d'un contrat

**DELETE** `/api/v2/contrats/{id}`

Permet de supprimer un contrat à partir de son identifiant.

Exemple :

```bash
curl -X DELETE http://localhost/api/v2/contrats/1
```

Réponse – `200 OK` :

```json
{
  "data": {
    "message": "Contrat supprimé",
    "id": 1
  }
}
```

Réponse – `404 Not Found` :

```json
{
  "erreur": {
    "code": "NOT_FOUND",
    "message": "Contrat introuvable",
    "champs": {}
  }
}
```

---

# 4. Tableau comparatif v1 / v2

| Élément | Version 1 | Version 2 |
|---|---|---|
| Enveloppe de réponse | Tableau JSON direct pour les listes | Objet contenant `data` et `meta` |
| Format des montants | Nombre simple : `150000` | Objet : `{"valeur":150000,"devise":"MGA"}` |
| Pagination | Aucune | `?page=1&limite=10` |
| Filtrage | Aucun | `?statut=ACTIF` |
| Format des erreurs | `{"erreur":"..."}` | Objet avec `code`, `message` et `champs` |
| Consultation individuelle | Objet JSON direct | Objet enveloppé dans `data` |
| Modification | Montants numériques | Montants avec valeur et devise |
| Architecture | Présentation directe des données | Présentateur propre à chaque version |

---

# 5. Calendrier de dépréciation et de retrait

La version 1 est officiellement dépréciée à compter du 15 décembre 2026.

Elle reste accessible pendant la période de transition afin de permettre aux clients existants de migrer progressivement vers la version 2.

| Événement | Date |
|---|---|
| Dépréciation de v1 | 15 décembre 2026 |
| Retrait définitif de v1 (Sunset) | 30 juin 2027 à 23:59:59 GMT |

### En-têtes HTTP

Les réponses de la v1 doivent annoncer sa dépréciation et sa date de retrait.

```http
Deprecation: true
Sunset: Wed, 30 Jun 2027 23:59:59 GMT
```

Après la date de retrait, les clients devront obligatoirement utiliser la version 2.

---

# 6. Conseil de migration v1 vers v2

Pour migrer un client v1 vers v2 :

1. Remplacer toutes les URL `/api/v1/` par `/api/v2/`.
2. Adapter le traitement des réponses en utilisant `data` et `meta`.
3. Transformer les montants numériques en objets contenant `valeur` et `devise`.
4. Ajouter la gestion de la pagination, du filtre par statut et des erreurs structurées.
5. Tester toutes les opérations CRUD en v2 avant d'abandonner définitivement v1.
