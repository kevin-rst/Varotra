## 1 - API des commandes

Base URL locale : `http://localhost:8000`.

## Version 1 (`BASE=http://localhost:8000/api/v1`)

| Verbe  | Adresse                    | Description                                                                                     | Codes de retour    |
| ------ | -------------------------- | ----------------------------------------------------------------------------------------------- | ------------------ |
| GET    | `/api/v1/commandes`      | Liste toutes les commandes.                                                                     | 200                |
| GET    | `/api/v1/commandes/{id}` | Récupère une commande par son identifiant.                                                    | 200, 404           |
| POST   | `/api/v1/commandes`      | Crée une commande ; le corps doit être un JSON valide et respecter la validation.             | 201, 400, 500      |
| PUT    | `/api/v1/commandes/{id}` | Modifie une commande existante ; le corps doit être un JSON valide et respecter la validation. | 200, 400, 404, 500 |
| DELETE | `/api/v1/commandes/{id}` | Supprime une commande existante.                                                                | 204, 404, 500      |

### Tests:

```Shell
curl -i $BASE/commandes
```

HTTP/1.1 200 OK
Host: localhost:8000
Date: Tue, 15 Dec 2026 13:03:45 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: tracy-session=5560a9d36d; expires=Wed, 15 Dec 2027 19:03:45 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json

[{"id":5,"customer_id":1,"date_commande":"2023-10-01 10:00:00","montant_total":1034.97,"user_id":2,"date_livraison_prevue":null,"status":"Validee"},{"id":6,"customer_id":2,"date_commande":"2023-10-02 14:30:00","montant_total":34.98,"user_id":3,"date_livraison_prevue":null,"status":"Annulee"},{"id":7,"customer_id":2,"date_commande":"2026-12-15","montant_total":18000,"user_id":4,"date_livraison_prevue":"2026-12-20","status":"Validee"},{"id":8,"customer_id":1,"date_commande":"2026-12-15","montant_total":15000,"user_id":1,"date_livraison_prevue":"2026-12-16","status":null},{"id":10,"customer_id":1,"date_commande":"2026-12-15","montant_total":15000,"user_id":3,"date_livraison_prevue":"2026-12-20","status":"Creee"},{"id":11,"customer_id":2,"date_commande":"2026-12-15","montant_total":10000,"user_id":3,"date_livraison_prevue":"2026-12-20","status":"Creee"}]

```Shell
curl -i $BASE/commandes/7
```

HTTP/1.1 200 OK
Host: localhost:8000
Date: Tue, 15 Dec 2026 13:08:13 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: tracy-session=9ae0ed83e0; expires=Wed, 15 Dec 2027 19:08:13 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json

{"id":7,"customer_id":2,"date_commande":"2026-12-15","montant_total":18000,"user_id":4,"date_livraison_prevue":"2026-12-20","status":"Validee"}

```Shell
curl -i -X POST $BASE/commandes \
  -H "Content-Type: application/json" \
  -d '{"customer_id":"","user_id":3, "status_id":1, "montant_total": -5, "lines":[],"date_commande":"2026-12-15","date_livraison_prevue":"2026-12-20"}'
```

HTTP/1.1 400 Bad Request
Host: localhost:8000
Date: Tue, 15 Dec 2026 13:09:25 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: tracy-session=2ab142c32d; expires=Wed, 15 Dec 2027 19:09:25 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json

{"erreur":"customer id : client introuvable.; montant total : entier positif attendu"}

```Shell
curl -i -X PUT $BASE/commandes/7 \
  -H "Content-Type: application/json" \
  -d '{"customer_id":2,"user_id":3,"status_id":2, "montant_total": 18000, "lines":[], "date_commande":"2026-12-15","date_livraison_prevue":"2026-12-20"}'
```

HTTP/1.1 200 OK
Host: localhost:8000
Date: Tue, 15 Dec 2026 13:14:04 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: tracy-session=0de556d137; expires=Wed, 15 Dec 2027 19:14:04 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json

{"id":7,"customer_id":2,"date_commande":"2026-12-15","montant_total":18000,"user_id":4,"date_livraison_prevue":"2026-12-20"}

```Shell
curl -i -X DELETE $BASE/commandes/10
```

HTTP/1.1 204 No Content
Host: localhost:8000
Date: Tue, 15 Dec 2026 13:14:49 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: tracy-session=a7661d8718; expires=Wed, 15 Dec 2027 19:14:49 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json

## Version 2 (`BASE=http://localhost:8000/api/v2`)

| Verbe | Adresse                    | Description                                                                                                                   | Codes de retour    |
| ----- | -------------------------- | ----------------------------------------------------------------------------------------------------------------------------- | ------------------ |
| GET   | `/api/v2/commandes`      | Liste les commandes avec enveloppe `data`/`meta`. Accepte les paramètres facultatifs `page`, `limite` et `statut`. | 200                |
| GET   | `/api/v2/commandes/{id}` | Récupère une commande par son identifiant, enveloppée dans `data`.                                                       | 200, 404           |
| POST  | `/api/v2/commandes`      | Crée une commande ; le corps doit être un JSON valide et respecter la validation.                                           | 201, 400, 500      |
| PUT   | `/api/v2/commandes/{id}` | Modifie une commande existante ; le corps doit être un JSON valide et respecter la validation.                               | 200, 400, 404, 500 |

### Tests:

```Shell
curl -i $BASE/commandes
```

HTTP/1.1 200 OK
Host: localhost:8000
Date: Tue, 15 Dec 2026 13:22:00 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: tracy-session=5edcc21aec; expires=Wed, 15 Dec 2027 19:22:00 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json

{"data":[{"id":5,"customer_id":1,"date_commande":"2023-10-01 10:00:00","montant_total":{"valeur":1034,"devise":"MGA"},"user_id":2,"date_livraison_prevue":null,"status":"Validee"},{"id":6,"customer_id":2,"date_commande":"2023-10-02 14:30:00","montant_total":{"valeur":34,"devise":"MGA"},"user_id":3,"date_livraison_prevue":null,"status":"Annulee"},{"id":7,"customer_id":2,"date_commande":"2026-12-15","montant_total":{"valeur":18000,"devise":"MGA"},"user_id":4,"date_livraison_prevue":"2026-12-20","status":"Validee"},{"id":8,"customer_id":1,"date_commande":"2026-12-15","montant_total":{"valeur":15000,"devise":"MGA"},"user_id":1,"date_livraison_prevue":"2026-12-16","status":null}],"meta":{"page":1,"limite":10,"total":4}}

```Shell
curl -i $BASE/commandes/7
```

HTTP/1.1 200 OK
Host: localhost:8000
Date: Tue, 15 Dec 2026 13:22:43 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: tracy-session=9c1a915125; expires=Wed, 15 Dec 2027 19:22:43 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json

{"data":{"id":7,"customer_id":2,"date_commande":"2026-12-15","montant_total":{"valeur":18000,"devise":"MGA"},"user_id":4,"date_livraison_prevue":"2026-12-20","status":"Validee"}}

```Shell
curl -i -X POST $BASE/commandes \
  -H "Content-Type: application/json" \
  -d '{"customer_id":"","user_id":3, "status_id":1, "montant_total": -5, "lines":[],"date_commande":"2026-12-15","date_livraison_prevue":"2026-12-20"}'
```

HTTP/1.1 400 Bad Request
Host: localhost:8000
Date: Tue, 15 Dec 2026 13:23:40 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: tracy-session=1479b748bd; expires=Wed, 15 Dec 2027 19:23:40 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json

{"erreur":{"code":"VALIDATION","message":"Erreur de validation","champs":{"customer_id":"Client introuvable.","montant_total":"Entier positif attendu"}}}

```Shell
curl -i -X PUT $BASE/commandes/7 \
  -H "Content-Type: application/json" \
  -d '{"customer_id":2,"user_id":3,"status_id":2, "montant_total": 18000, "lines":[], "date_commande":"2026-12-15","date_livraison_prevue":"2026-12-20"}'
```

HTTP/1.1 200 OK
Host: localhost:8000
Date: Tue, 15 Dec 2026 13:24:42 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: tracy-session=fea830081f; expires=Wed, 15 Dec 2027 19:24:42 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json

{"id":7,"customer_id":2,"date_commande":"2026-12-15","montant_total":18000,"user_id":4,"date_livraison_prevue":"2026-12-20"}

## 3 - Tableau des différences entre v1 et v2

| #  | Changement                                 | v1                                                                                                | v2                                                                                                                                                |
| -- | ------------------------------------------ | ------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------- |
| 1  | Enveloppe de la réponse                   | `[ {...}, {...} ]`                                                                              | `{ "data": [...], "meta": {...} }`                                                                                                              |
| 2  | Nom du champ date                          | `date_cmd`                                                                                      | `date_commande`                                                                                                                                 |
| 3  | Forme du montant                           | `15000`                                                                                         | `{ "valeur": 15000, "devise": "MGA" }`                                                                                                          |
| 4  | Pagination                                 | Aucune                                                                                            | `?page=1&limite=10` avec les métadonnées dans `meta`                                                                                        |
| 5  | Filtre                                     | Aucun                                                                                             | `?statut=payee`                                                                                                                                 |
| 6  | Format d'erreur                            | `{ "erreur": "..." }`                                                                           | `{ "erreur": { "code": "VALIDATION", "message": "...", "champs": {...} } }`                                                                     |
| 7  | Réponse de lecture par identifiant        | Objet de commande directement à la racine                                                        | Objet de commande enveloppé dans `{ "data": ... }`                                                                                             |
| 8  | Réponse de création et de modification   | Objet brut retourné après l'opération                                                          | Actuellement, l'objet brut est retourné aussi ; l'enveloppe `data` du cahier n'est pas appliquée à ces routes                                |
| 9  | Champs de commande réellement présentés | Champs bruts de la base, dont `customer_id`, `montant_total`, `date_commande` et `status` | `customer_id`, `montant_total` sous forme `{ "valeur", "devise" }`, `date_commande`, `user_id`, `date_livraison_prevue` et `status` |
| 10 | Erreurs de validation                      | Réponse sous la clé `erreurs` avec les champs invalides                                       | Réponse sous la clé `erreur`, avec `code`, `message` et détails par champ dans `champs`                                                |
| 11 | Suppression                                | Route `DELETE /api/v1/commandes/{id}` disponible                                                | Aucune route DELETE n'est déclarée pour la v2                                                                                                   |

## 4 - Calendrier de dépréciation et de retrait

| Événement               | Date / valeur                                | Détail                                                                                                      |
| ------------------------- | -------------------------------------------- | ------------------------------------------------------------------------------------------------------------ |
| Dépréciation de la v1   | `Deprecation: true` — date non précisée | L'en-tête indique que la v1 est dépréciée, sans fournir de date de début.                               |
| Retrait de la v1 (Sunset) | 30 juin 2027 à 23:59:59 GMT                 | Valeur de l'en-tête `Sunset: Wed, 30 Jun 2027 23:59:59 GMT`, conformément à la partie 8 du suivi du TP. |

## 5 - Conseil de migration de v1 vers v2

1. Utilisez `/api/v2` et adaptez le parseur aux réponses de liste enveloppées dans `data`/`meta`.
2. Tenez compte de `montant_total.valeur` et `montant_total.devise` ; les autres noms de champs restent ceux du présentateur v2 actuel.
3. Utilisez `page`, `limite` et `statut` pour paginer et filtrer la liste.
4. Adaptez la gestion des erreurs de validation à `erreur.code`, `erreur.message` et `erreur.champs` (HTTP 400).
5. La v2 n'ayant pas de route DELETE, conservez la v1 pour les suppressions jusqu'à évolution de l'API.
