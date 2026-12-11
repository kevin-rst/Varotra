# Suivi d'avancement du binôme : niveau 2

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ                                       | Valeur                                                                      |
| ------------------------------------------- | --------------------------------------------------------------------------- |
| Membre 1 (user git)                         | ainamanoa                                                                   |
| ETU 1 (numéro étudiant du membre 1)       | 4079                                                                        |
| Membre 2 (user git)                         | kevin-rst                                                                   |
| ETU 2 (numéro étudiant du membre 2)       | 4170                                                                        |
| Contexte choisi (gargote, papeterie, autre) | shopping en ligne                                                           |
| Nom du projet                               | Varotra                                                                     |
| Adresse du dépôt Git                      | [github.com/kevin-rst/Varotra.git](https://github.com/kevin-rst/Varotra.git) |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 1 validé

- [X] Inscription, connexion et déconnexion fonctionnent (mot de passe haché)
- [X] Les rôles et la protection des routes fonctionnent
- [X] Les clients : liste, détail, création, modification et suppression avec confirmation
- [X] La base SQLite se recrée à partir de `schema.sql` et `seed.sql`
- [X] Le `README` permet de lancer le projet

**Points du niveau 1 encore fragiles à corriger avant de continuer :** …

---

## Vue d'ensemble

| #  | Étape                                         | Statut   | Date de fin |
| -- | ---------------------------------------------- | -------- | ----------- |
| 1  | Produits et catégories                        | Terminé | 2026-12-08  |
| 2  | Commandes et lignes de commande                | Terminé | 2026-12-08  |
| 3  | Tri, recherche et filtres                      | Terminé | 2026-12-08  |
| 4  | Formulaires complets                           | Terminé | 2026-12-08  |
| 5  | Suppression logique et suppression définitive | Terminé | 2026-12-11  |
| 6  | Tableau de bord                                | Terminé | 2026-12-08  |
| 7  | Profil et paramètres                          | Terminé | 2026-12-08  |
| 8  | Navigation et retours à l'utilisateur         | Terminé | 2026-12-07  |
| 9  | Design finalisé                               | Terminé | 2026-12-08  |
| 10 | Jalon final et démonstration                  | À faire | …          |

---

## Étape 1 : Produits et catégories

| Fonction                                                            | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ------------------------------------------------------------------- | ---- | ---------- | ---------------------------------------- |
| Tables `Category` et `Product` ajoutées au schéma             | [ x] | 2026-12-08 | 1-2                                      |
| Liste des produits avec leur catégorie                             | [x ] | 2026-12-08 | 1                                        |
| Détail d'un produit                                                | [x ] | 2026-12-08 | 2                                        |
| Création et modification d'un produit (prix, stock, catégorie)    | [ x] | 2026-12-08 | 2                                        |
| Droits : lecture pour l'utilisateur, écriture pour le gestionnaire | [ x] | 2026-12-08 | 1-2                                      |

**Choix de modélisation justifiés (clés étrangères, contraintes sur le prix et le stock) :**

- User non connecté mais tente de changer le lien: redirection page 401.php
- User non autorisé: redirection vers page: 403.php
- Identifiant inexistant: redirection vers page: 404.php

---

## Étape 2 : Commandes et lignes de commande

| Fonction                                                                  | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ------------------------------------------------------------------------- | ---- | ---------- | ---------------------------------------- |
| Tables `Order` et `OrderLine` ajoutées au schéma                    | [ x] | 2026-12-08 | 1-2                                      |
| Création d'une commande avec plusieurs lignes                            | [ x] | 2026-12-08 | 2                                        |
| Prix unitaire copié dans la ligne (`unit_price`)                       | [ x] | 2026-12-08 | 1-2                                      |
| Total de la commande recalculé à chaque modification des lignes         | [x]  | 2026-12-08 | 2                                        |
| Statuts (draft, validated, delivered, cancelled) et changements de statut | [ x] | 2026-12-08 | 2                                        |
| Liste et détail d'une commande avec le client et les lignes              | [ x] | 2026-12-08 | 1                                        |
| Un utilisateur ne modifie que ses propres commandes                       | [ x] | 2026-12-08 | 2                                        |
| Annulation d'une commande par le gestionnaire                             | []   | …         | …                                       |

**Explication en 3 lignes : comment le total d'une commande est calculé et pourquoi le prix unitaire est copié :**

- Total d'une commande: pour chaque ligne sous-total =  (qtt * pu), somme des sous totals
- Prix unitaire copié pour éviter `JOIN` est de mettre en désordre les calculs au futur en cas d'update

**Test réalisé pour vérifier la règle des droits (exemple : un utilisateur ouvre la commande d'un autre) et résultat :**

Cet utilisateur ne peut juste pas modifier la commande de l'utilisateur propriétaire

---

## Étape 3 : Tri, recherche et filtres

| Fonction                                                                | Fait             | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ----------------------------------------------------------------------- | ---------------- | ---------- | ---------------------------------------- |
| Tri par colonne sur l'ensemble des données (côté serveur)            | [ côté client] | 2026-12-08 | 1                                        |
| Recherche textuelle avec délai de déclenchement                       | [ x]             | 2026-12-08 | 1                                        |
| Filtres (statut, date, catégorie)                                      | [ x]             | 2026-12-08 | 1                                        |
| Paramètres de tri, de recherche et de filtre conservés dans l'adresse | [ x]             | 2026-12-08 | 1                                        |
| Message clair quand aucun résultat ne correspond                       | [ x]             | 2026-12-08 | 2                                        |

**Explication en 3 lignes : chemin d'un filtre depuis la page jusqu'à la requête SQL :**

- Formulaire dans la liste.php: method: GET, action: /$SESSSION[role]/
- Controller: liste()
- Redirect: liste.php

**Test avec un grand nombre de lignes (nombre utilisé, temps constaté) :** …

---

## Étape 4 : Formulaires complets

- [X] Message d'erreur affiché près du champ concerné
- [X] Saisie conservée après une erreur
- [X] Protection contre le double envoi (bouton désactivé ou jeton)
- [X] Validation côté serveur au moins aussi stricte que côté client
- [X] Règles de validation de chaque formulaire listées dans le tableau ci-dessous

| Formulaire | Règles de validation | Message d'erreur affiché |
| ---------- | --------------------- | ------------------------- |
|            |                       |                           |

---

## Étape 5 : Suppression logique et suppression définitive

- [X] Champ `deleted_at` présent sur les entités concernées
- [X] La suppression normale remplit `deleted_at` au lieu d'effacer la ligne
- [X] Les listes et les recherches ignorent les lignes supprimées
- [ ] Suppression définitive réservée à l'administrateur
- [ ] Règle appliquée aux données liées (blocage, cascade ou autre) documentée

**Règle choisie pour les données liées et justification :**

Suppression logique: ajout d'une colonne "actif" pour les entités concernées.
Avec activate() et deactivate() la colonne devient 0 ou 1 et insertion d'une ligne dans audit_log.

NB: **Modification**: ajout de la colonne deleted_at et les autres règles de gestion qui va avec

---

## Étape 6 : Tableau de bord

| Fonction                                     | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| -------------------------------------------- | ---- | ---------- | ---------------------------------------- |
| Commandes du jour                            | [ x] | 2026-12-08 | 1                                        |
| Chiffre d'affaires                           | [ x] | 2026-12-08 | 1                                        |
| Commandes en attente                         | [x]  | 2026-12-11 | 2                                        |
| Choix de la période                         | [ x] | 2026-12-08 | 1                                        |
| Graphique d'évolution adapté à la donnée | [ x] | 2026-12-08 | 1                                        |
| Totaux identiques à ceux des listes         | [ x] | 2026-12-08 | 1                                        |

**Type de graphique choisi et justification :** barre, montre l'évolution des commandes de chaque produit

**Requête SQL principale du tableau de bord (à coller) :**

```sql
-- User statistic:
SELECT
                r.libelle AS role,
                COUNT(u.id) AS total,
                COALESCE(SUM(CASE WHEN u.actif = 1 THEN 1 ELSE 0 END), 0) AS actifs,
                COALESCE(SUM(CASE WHEN u.actif = 0 THEN 1 ELSE 0 END), 0) AS inactifs
            FROM role r
            LEFT JOIN user u ON u.role_id = r.id
            GROUP BY r.id, r.libelle
            ORDER BY r.libelle
-- Manager static:
SELECT
                (SELECT COUNT(*) FROM customer) AS clients,
                (SELECT COUNT(*) FROM product) AS produits,
                (SELECT COUNT(*) FROM order_collection) AS commandes,
                (SELECT COALESCE(SUM(montant_total), 0) FROM order_collection) AS chiffre_affaires
```

---

## Étape 7 : Profil et paramètres

- [X] Modification du nom et de l'e-mail
- [X] Changement de mot de passe avec saisie de l'ancien
- [X] Aucun champ « rôle » accepté dans une requête de profil
- [X] Test réalisé pour vérifier que le rôle ne peut pas être modifié depuis le profil

**Résultat du test :** …

---

## Étape 8 : Navigation et retours à l'utilisateur

- [X] Fil d'Ariane sur les écrans de détail et de formulaire
- [X] Retour arrière et rafraîchissement sans perte de contexte
- [X] Message de succès et d'erreur après chaque action
- [ ] Indicateur de chargement ou retour visuel après une action
- [X] État « liste vide » avec consigne
- [ ] Aucune trace technique affichée à l'utilisateur
- [X] Messages accompagnés d'un texte ou d'une icône, pas seulement de la couleur

**Écrans testés avec le bouton « retour » du navigateur et le rafraîchissement :** …

---

## Étape 9 : Design finalisé

- [X] Charte d'une page (logo, couleur principale, couleur d'accent, ton des messages)
- [X] Composants cohérents (trois niveaux de boutons au maximum, champs et tableaux homogènes)
- [ ] Contraste du texte vérifié avec un outil (valeur mesurée : …)
- [X] Affichage correct sur téléphone
- [ ] Parcours « prendre une commande » testé auprès d'au moins une personne extérieure au binôme

**Remarques de la personne qui a testé et corrections apportées :**

…

---

## Étape 10 : Jalon final et démonstration

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [X] `README` à jour (installation, lancement, comptes de démonstration)
- [X] `schema.sql` et `seed.sql` à jour
- [ ] Maquettes et charte ajoutées au dépôt
- [ ] Note de recherche complète, sources incluses

**Scénario de démonstration réalisé sans erreur :**

- [X] S'inscrire, puis se connecter
- [X] Créer un client avec une erreur volontaire dans le formulaire, puis la corriger
- [ ] Créer une commande de deux lignes pour ce client
- [ ] Filtrer et trier la liste des commandes, puis ouvrir le détail de l'une d'elles
- [X] Tenter une action interdite avec un compte utilisateur et obtenir un refus clair
- [ ] Supprimer un élément avec confirmation et vérifier le comportement des données liées
- [ ] Consulter le tableau de bord et vérifier la cohérence des totaux avec les listes
- [X] Changer son mot de passe en saisissant l'ancien

**Adresse du dernier commit : 325a9dd1abcdda4c772bab1098c53e5a34f319a6**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée)                                                | Vérification effectuée            | Modifications apportées au résultat    |
| ------ | -------------- | ------------------------------------------------------------------------ | ----------------------------------- | ---------------------------------------- |
| …     | chatGPT        | est ce que flight a une fonction intégrée de pagination                | …                                  | …                                       |
|        | chatGPT        | Pouvez vous me donner un exemple de code pour les filtre multi-critères | Pas de gestion de valeur min et max | Ajout de la gestion de valeur min et maz |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

…

---

## Journal de séance

Une ligne par séance de travail.

| Date       | Durée | Réalisé                                                          | Reste à faire                                                      | Blocages |
| ---------- | ------ | ------------------------------------------------------------------ | ------------------------------------------------------------------- | -------- |
| 2026-12-08 | ...    | Produit/ détails                                                  | formulaire<br />liste<br />activation                               | …       |
| 2026-12-08 | ...    | Produit/liste                                                      | formulaire<br />activation                                          |          |
| 2026-12-08 | ...    | Produit/liste-pagination et filtre                                 | formulaire<br />activation                                          |          |
| 2026-12-08 | ...    | Produit/formulaire - insert and update                             | activation                                                          |          |
| 2026-12-08 | ...    | Produit/activate and deactivate                                    |                                                                     |          |
| 2026-12-08 |        | Fixation des git conflicts                                         |                                                                     |          |
| 2026-12-08 |        | Commande/liste                                                     | formulaire<br />detail<br />update<br />annulation<br />suppression |          |
| 2026-12-08 |        | Commande/fiche                                                     | formulaire<br />update<br />annulation<br />suppression             |          |
| 2026-12-08 |        | Commande/update-ajout                                              | annulation<br />suppression                                         |          |
| 2026-12-08 |        | User/CRUD                                                          | audit_log                                                           |          |
| 2026-12-08 |        | audit_log/liste + filtre                                           | design                                                              |          |
| 2026-12-11 |        | Ajout d'une colonne deleted_at                                     | suppression<br />masquer les produits déjà supprimés202          |          |
| 2026-12-11 |        | ajout de la table "order_history" et d'une table "order_status"    | Ajout du bouton "annuler" et "valider"                              |          |
| 2026-12-11 |        | création de la route "gestionnaire/client/delete/@id"             | fonction de suppression<br />Appele de la fonction                  |          |
| 2026-12-11 |        | création fonction : findMostRecentByOrderId()                     |                                                                     |          |
| 2026-12-11 |        | CustomerModel: creation de la fonction deleteCustomer($id)         | Appel de la fonction                                                |          |
| 2026-12-11 |        | Affichage de la statut courante d'une commande                     | Masquer bouton modifier si la commande est annulée ou validée     |          |
| 2026-12-11 |        | Appel de la fonction dans CustomerController avec "supprimer(id)"  | Test                                                                |          |
| 2026-12-11 |        | Masquer "modifier" si le statut courant est "annulé" ou "validé" |                                                                     |          |
| 2026-12-11 |        | Meme processus mais pour PRODUIT                                   |                                                                     |          |

---

## Répartition globale du travail

| Membre           | Principales contributions                                                      |
| ---------------- | ------------------------------------------------------------------------------ |
| Membre 1 (ETU 1) | - Liste (recherche, tri, pagination)<br />- Suppression (activate, deactivate) |
| Membre 2 (ETU 2) | - Formulaire (modif, ajout)<br />- Details (historiques)                       |

---

## Bilan du binôme

**Points réussis :**  Commandes, Produits, design discuté

**Difficultés principales du projet :**  Design, dashboard

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :**  Toujours vérifier les vues utilisées pour des fonctions en cas d'ajout d'une colonne dans la table principale.

**Points à reprendre avec l'enseignant :** …
