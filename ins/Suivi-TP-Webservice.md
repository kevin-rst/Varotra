HTTP/1.1 201 Created
Host: localhost:8001
Date: Tue, 15 Dec 2026 08:36:10 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: tracy-session=de47c8b21d; expires=Wed, 15 Dec 2027 14:36:10 GMT; Max-Age=31557600; path=/; HttpOnly
Set-Cookie: PHPSESSID=gios54ctj1rhvqaf0tajqjdqed; path=/
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Location: /api/v1/commandes/8
Content-Type: application/json

{"id":8,"customer_id":1,"date_commande":"2026-12-15","montant_total":15000,"user_id":1,"date_livraison_prevue":"2026-12-16","customer_nom":"Jean Dupont","customer_email":"jeanDupont@gmail.com","customer_telephone":"0330000000","customer_adresse":"Ambohimal

# Suivi — TP Webservices REST avec versions

**Binôme** : ETU004079 - ETU004170
**Classe / promotion** : S5 / P18
**Dépôt Git** : [github.com/kevin-rst/Varotra](https://github.com/kevin-rst/Varotra)

> Remplissez ce fichier au fil du TP, après chaque partie. Il sera récupéré en fin de séance.
> Statuts possibles : `À faire` · `En cours` · `Fait` · `Bloqué`

---

## 1. Avancement

| Partie | Intitulé                        | Statut   | Temps passé (min) | Commit (hash court)                      |
| ------ | -------------------------------- | -------- | ------------------ | ---------------------------------------- |
| 0      | Préparation                     | Terminé | 5 mn               | e2f8f49d1f8536d2f8f07b1c2b0bd529caf4338e |
| 1      | Isoler le modèle                | Terminé | 20 mn              | 4e3bd4fbb4b875b8b46e4b7730af3d020a3f80d7 |
| 2      | Première route API v1           | Terminé | 20 mn              | 4aabc82c735ba638f8fafcfe26a3c4ecd4666c68 |
| 3      | Codes HTTP et erreurs JSON       | Terminé | 20 mn              | 106c8b3009de9578a9490d96de5ff7cf59441dae |
| 4      | POST, PUT, DELETE                | Terminé | 40 mn              | 1d97e3a48990cd60119b2e6460458771fbc56426 |
| 5      | Validation et format d'erreur v1 | Terminé | 35 mn              | 95a47cbeadcdbca11fcaa4608b21446fb4cd8c0e |
| 6      | Pourquoi versionner (exercice)   | Terminé | 15 mn              |                                          |
| 7      | Version 2                        | Terminé | 40 mn              |                                          |
| 8      | Dépréciation de la v1          | À faire |                    |                                          |
| 9      | Documentation                    | À faire |                    |                                          |
| 10     | Facultatif                       | À faire |                    |                                          |

---

## 2. Preuves de fonctionnement

Collez, pour chaque partie terminée, la commande `curl` utilisée et les premières lignes de la réponse (code de statut compris).

### Partie 2 — `GET /api/v1/commandes`

```
Commande: curl -i http://localhost:8001/api/v1/commandes

Réponse:
HTTP/1.1 200 OK
Host: localhost:8001
Date: Tue, 15 Dec 2026 07:39:50 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: tracy-session=d60fabf587; expires=Wed, 15 Dec 2027 13:39:50 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json

[{"id":5,"customer_id":1,"date_commande":"2023-10-01 10:00:00","montant_total":1034.97,"user_id":2,"date_livraison_prevue":null},{"id":6,"customer_id":2,"date_commande":"2023-10-02 14:30:00","montant_total":34.98,"user_id":3,"date_livraison_prevue":null},{"id":7,"customer_id":3,"date_commande":"2026-12-10 10:25:00","montant_total":999.99,"user_id":4,"date_livraison_prevue":"2026-12-10 10:25:00"}]
```

### Partie 3 — 404 JSON

```
Commande: 
curl -i http://localhost:8001/api/v1/commandes/99999

Réponse;
HTTP/1.1 404 Not Found
Host: localhost:8001
Date: Tue, 15 Dec 2026 08:02:41 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: tracy-session=d5fc6b39d6; expires=Wed, 15 Dec 2027 14:02:41 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json

{"erreur":"Commande 99999 non trouv\u00e9e"}

Commande: curl -i http://localhost:8001/api/v1/inconnu         

Réponse:
HTTP/1.1 404 Not Found
Host: localhost:8001
Date: Tue, 15 Dec 2026 08:05:09 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: tracy-session=ac31d41c86; expires=Wed, 15 Dec 2027 14:05:09 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json

{"erreur":"Route introuvable"}
```

### Partie 4 — POST / PUT / DELETE

```
POST:
Commande:
 curl -i -X POST http://localhost:8001/api/v1/commandes   -H "Content-Type: application/json"   -d '{"customer_id":"1","date_commande":"2026-12-15","date_livraison_prevue":"2026-12-16","mont
ant_total":"15000","lines":[],"user_id":"1"}'

Réponse:
HTTP/1.1 201 Created
Host: localhost:8001
Date: Tue, 15 Dec 2026 08:36:10 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: tracy-session=de47c8b21d; expires=Wed, 15 Dec 2027 14:36:10 GMT; Max-Age=31557600; path=/; HttpOnly
Set-Cookie: PHPSESSID=gios54ctj1rhvqaf0tajqjdqed; path=/
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Location: /api/v1/commandes/8
Content-Type: application/json

{"id":8,"customer_id":1,"date_commande":"2026-12-15","montant_total":15000,"user_id":1,"date_livraison_prevue":"2026-12-16","customer_nom":"Jean Dupont","customer_email":"jeanDupont@gmail.com","customer_telephone":"0330000000","customer_adresse":"Ambohimalaza"

Code: 201

PUT:
Commande:
curl -i -X PUT http://localhost:8000/api/v1/commandes/6 \
  -H "Content-Type: application/json" \
  -d '{"customer_id":2,"montant_total": 18000, "lines":[],"date_commande":"2026-12-15","date_livraison_prevue":"2026-12-20"}'

Réponse:
HTTP/1.1 200 OK
Host: localhost:8000
Date: Tue, 15 Dec 2026 08:38:44 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: tracy-session=f683a5a19c; expires=Wed, 15 Dec 2027 14:38:44 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json

{"id":6,"customer_id":2,"date_commande":"2026-12-15","montant_total":18000,"user_id":3,"date_livraison_prevue":"2026-12-20","customer_nom":"Alice Martin","customer_email":"alice.martin@gmail.com","customer_telephone":"0330000001","customer_adresse":"Analakely"}

Code: 200

DELETE:
Commande:
curl -i -X DELETE http://localhost:8000/api/v1/commandes/8

Réponse:
HTTP/1.1 204 No Content
Host: localhost:8000
Date: Tue, 15 Dec 2026 08:41:30 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: tracy-session=9bfd3d9c61; expires=Wed, 15 Dec 2027 14:41:30 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json

Code: 204
```

### Partie 5 — Validation (400)

```
Commande:
curl -i -X POST http://localhost:8000/api/v1/commandes \
  -H "Content-Type: application/json" \
  -d '{"customer_id":"","user_id":3, "status_id":1, "montant_total": -5, "lines":[],"date_commande":"2026-12-15","date_livraison_prevue":"2026-12-20"}'  

Réponse:
HTTP/1.1 400 Bad Request
Host: localhost:8000
Date: Tue, 15 Dec 2026 09:37:53 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: tracy-session=b8a85f6def; expires=Wed, 15 Dec 2027 15:37:53 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json

{"erreurs":{"customer_id":"Client introuvable.","montant_total":"Entier positif attendu"}}
```

### Partie 7 — Liste v2 avec pagination et filtre

```
(commande + réponse)
```

### Partie 8 — En-têtes de dépréciation sur la v1

```
(commande + en-têtes reçus)
```

---

## 3. Exercice de la partie 6 : classement des changements

| # | Changement                                          | Compatible ou cassant | Justification (1 phrase)                                         |
| - | --------------------------------------------------- | --------------------- | ---------------------------------------------------------------- |
| 1 | Ajouter le champ `email`                          | compatible            | Les clients existants peuvent ignorer ce champ.                  |
| 2 | Renommer `date_cmd` en `date_commande`          | cassant               | Les clients attendent l'ancien nom dans leur frontend ou autres. |
| 3 | Passer `montant` à un objet `{valeur, devise}` | cassant               | Celà change le type et la structure des données.               |
| 4 | Ajouter le paramètre facultatif `?statut=`       | compatible            | C'est falcultatif, le code marche toujours avec ou sans          |
| 5 | Entourer la liste d'un objet `{ "data": [...] }`  | cassant               | Celà change la structure de la réponse                         |
| 6 | Renvoyer 404 au lieu d'une liste vide               | cassant               | Modification du comportement attendu par le client               |

---

## 4. Questions de réflexion

**Partie 2 — Que renvoie l'API quand la table est vide ? Est-ce du JSON valide ?**

- Quand la table est vide, l'API renvoie un corps JSON [] et oui c'est du JSON valide

**Partie 7 — Pourquoi n'est-il pas nécessaire de dupliquer le SQL entre la v1 et la v2 ?**

- Parce que ça marche même sans duplication si on sait construire la requête

**Partie 7 — Où modifier le code si une nouvelle règle de validation apparaît ? Combien de fichiers sont concernés ?**

- Dans CommandeModel.php, fonction valider()

**Partie 7 — Quel changement du cahier aurait pu être ajouté à la v1 sans la casser ? Pourquoi ne l'a-t-on pas fait ?**

- Tout ce qui est cité dans le tableau partie 6 et compatible.
- Parce que c'est le principe de versionning, en cas de changement, laisser l'ancienne version intacte et créer une  nouvelle.

---

## 5. Test de non-régression de la v1

| Appel testé               | Réponse identique avant/après la v2 ? (oui/non) | Si non, correction apportée  |
| -------------------------- | ------------------------------------------------- | ----------------------------- |
| Liste                      | non                                               | Format de la réponse changé |
| Un élément               | oui                                               |                               |
| Élément inexistant (404) | oui                                               |                               |
| Création                  | oui                                               |                               |
| Validation (400)           | non                                               | Format d'erreur changé       |
| Suppression                | oui                                               |                               |

---

## 6. Difficultés rencontrées

| Partie | Difficulté                                 | Solution trouvée (ou question restée ouverte) |
| ------ | ------------------------------------------- | ----------------------------------------------- |
| 7      | fonction lister() avec pagination et filtre | Revu des anciennes codes                        |
|        |                                             |                                                 |
|        |                                             |                                                 |

---

## 7. Usage de l'IA

L'IA est autorisée. Notez chaque usage significatif.

| Partie | Outil utilisé | Demande formulée (résumé)                                       | Réponse utilisée telle quelle, adaptée ou rejetée ? | Vérification faite (test, lecture, curl) |
| ------ | -------------- | ------------------------------------------------------------------ | ------------------------------------------------------- | ----------------------------------------- |
| 2      | chatGPT        | Comment retourner du json avec Flight ?                            | réponse utilisée telle quelle                         | test + curl                               |
| 5      | chatGPT        | Comment généraliser une fonction pour un format d'erreur précis | adaptée                                                | lecture                                   |
|        |                |                                                                    |                                                         |                                           |

Question : citez une proposition de l'IA que vous avez dû corriger, et expliquez l'erreur.

…

---

## 8. Répartition du travail dans le binôme

| Membre | Parties principalement réalisées                                                                                                                                                                                                                                             | Parties relues ou testées pour l'autre                   |
| ------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ | --------------------------------------------------------- |
| 4170   | - partie 0<br />- partie 1 / CommandeModel: delete(), update()<br />- partie 3 / <br />- partie 4 / DELETE - PUT<br />- partie 5 / test<br />- partie 6<br />- partie 7/ 1, 4, 5                                                                                             | - Création fonction dans Reponses.php/erreurValidation() |
| 4079   | - partie 1: <br />    - CommandeModel: creer(), trouver()<br />- partie 2:<br />    - routes.php<br />    -controller/CommandeControllerV1<br />- partie 4: POST <br />- partie 5: <br />  - CommandeModel.php/valider()<br />- partie  6<br />- partie 7/ 2, 3, 6 |                                                           |

---

## 9. Bilan

**Trois notions retenues :**

1. …
2. …
3. …

**Une chose à améliorer dans votre API si vous aviez deux heures de plus :**

…
