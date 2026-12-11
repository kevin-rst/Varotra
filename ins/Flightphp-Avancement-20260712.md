# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ                                       | Valeur                                                                      |
| ------------------------------------------- | --------------------------------------------------------------------------- |
| Membre 1 (nom, prénom)                     | ainamanoa                                                                   |
| ETU 1 (numéro étudiant du membre 1)       | 4079                                                                        |
| Membre 2 (nom, prénom)                     | kevin-rst                                                                   |
| ETU 2 (numéro étudiant du membre 2)       | 4170                                                                        |
| Contexte choisi (gargote, papeterie, autre) | shopping en ligne                                                           |
| Nom du projet                               | Varotra                                                                     |
| Adresse du dépôt Git                      | [github.com/kevin-rst/Varotra.git](https://github.com/kevin-rst/Varotra.git) |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble

| # | Étape                                                | Statut   | Date de fin |
| - | ----------------------------------------------------- | -------- | ----------- |
| 1 | Organisation du binôme                               | Terminé | 2026-12-07  |
| 2 | Environnement installé                               | Terminé | 2026-12-07  |
| 3 | Premier « Hello » avec Flight                       | Terminé | 2026-12-07  |
| 4 | Cahier des charges lu et note de recherche commencée | Terminé | 2026-12-07  |
| 5 | Modèle de données et base SQLite                    | Terminé | 2026-12-07  |
| 6 | Première entité de bout en bout (clients)           | Terminé | 2026-12-08  |
| 7 | Authentification et rôles                            | Terminé | 2026-12-07  |
| 8 | Maquettes et retours visuels                          | À faire | …          |
| 9 | Jalon de fin de séance                               | À faire | …          |

---

## Étape 1 : Organisation du binôme

- [X] Contexte et nom du projet choisis
- [X] Dépôt Git partagé créé, les deux membres y ont accès
- [X] `.gitignore` en place (au minimum `vendor/`)
- [X] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** 1-4: ETU004079, 2-3: ETU004170

**Difficultés rencontrées :** aucune

---

## Étape 2 : Environnement

- [X] PHP installé (version : 8.3.6)
- [X] Composer installé (version : 2.7.1)
- [X] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [X] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** aucune difficulté

---

## Étape 3 : Premier « Hello » avec Flight

- [X] FlightPHP installé
- [X] Une première route répond dans le navigateur
- [X] Choix de départ : minimal / ~~squelette~~ (barrer la mention inutile)
- [X] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**

- Navigateur: On tape "localhost:8000" dans la barre d'adresse du navigateur.

route: Ce bout de code permet d'intercepter la requête et redirige vers la page 'views/index.php'

```php
$router->get('/', function () use ($app) {
		$app->render('index');
});
```

réponse: views/index.php. Affiche son contenu dans le navigateur

---

## Étape 4 : Cahier des charges et note de recherche

- [X] Cahier des charges lu par les deux membres
- [X] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [X] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Action                    | Visiteur | Utilisateur | Gestionnaire | Administrateur |
| ------------------------- | -------- | ----------- | ------------ | -------------- |
| Voir liste des produits   | oui      | oui         | oui          | oui            |
| Voir fiche produit        | oui      | oui         | oui          | oui            |
| Enregistrement produit    | non      | non         | oui          | oui            |
| Suppression produit       | non      | non         | oui          | oui            |
| Voir la liste des clients | non      | oui         | oui          | oui            |
| Fiche d'un client         | non      | oui         | oui          | oui            |
| Enregistrement client     | non      | oui         | oui          | oui            |
| Suppression client        | non      | oui         | oui          | oui            |
| Liste des commandes       | non      | oui         | oui          | oui            |
| Fiche d'une commande      | non      | oui         | oui          | oui            |
| Enregistrement commande   | non      | oui         | oui          | oui            |

**Pistes de recherche traitées :**

| Piste                 | Réponse en 3 à 5 lignes                                                                                                                                                                                     | Source consultée                          |
| --------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------ |
| Authentification      | - Stockage d'un mot de passe en sécurité: utilisation d'une fonction de hashage<br />- Jeton: plutôt utilisé quand le back et le front sont différents<br />- Session: application même serveur        | modèle: projet S3 (takalo)                |
| Autorisation          | - Authentification: est-ce que l'user est connecté ?<br />- Autorisation: si l'user est connecté, quelles actions il a le droit de faire ?<br />- Vérifier les droits dans app/middlewares/rolemiddleware  | connaissances requises via les projets CI4 |
| Navigation            | - Une route définie une requête (son chemin)<br />- Redirection vers une page view/errors/404.php                                                                                                           | inspiration                                |
| Liste                 | - Pagination côté serveur<br />- Filtre par js                                                                                                                                                              | inspiration et projets précédents        |
| Détail               | - Le problème N+1 c'est lorsqu'une entité est lié à une entité qui est lié à d'autres entités. Tout est chargé en un seul coup<br />- Identifiant inexistant, redirection vers: views/errors/404.php | explication en cours                       |
| Formulaire            | - Validation côté serveur<br />- Eviter double envoi, utilisation d'un token pour chaque formulaire (csrf)                                                                                                  | connaissances déjà acquises              |
| Suppression           | - Suppression logique<br />- Aucun impact sur une donnée liée                                                                                                                                               | inspiration                                |
| Tableau de bord       |                                                                                                                                                                                                               |                                            |
| Profil et paramètres | - Modification info personnelles (demande mot de passe de confirmation)<br />- Modification mot de passe (demande ancien mot de passe + confirmation du nouveau)                                              | plateforme en ligne (ex: facebook, ...)    |
| Retour uilisateur     | - Flash data qui dit "erreur lors de [action]"                                                                                                                                                                | anciens projets réalisés                 |

---

## Étape 5 : Modèle de données et base SQLite

- [X] Attributs, types, clés et contraintes définis pour chaque entité
- [ ] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [X] Fichier `schema.sql` écrit
- [X] Fichier `seed.sql` avec des données de démonstration
- [X] Base SQLite créée à partir des scripts
- [X] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

- Dans chaque entité: primary key (id)
- Dans chaque entité (lié): contrainte foreign key (id)
- Suppression logique via la colonne: actif

**Difficultés rencontrées :** …

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction                                               | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ------------------------------------------------------ | ---- | ---------- | ---------------------------------------- |
| Liste                                                  | [x]  | 2026-12-08 | 1                                        |
| Pagination                                             | [x ] | 2026-12-08 | 1                                        |
| Détail                                                | [x]  | 2026-12-07 | 2                                        |
| Page 404 pour un identifiant inexistant                | [x]  | 2026-12-07 | 2                                        |
| Formulaire de création avec validation côté serveur | [x]  | 2026-12-07 | 2                                        |
| Modification                                           | [x]  | 2026-12-07 | 2                                        |
| Suppression avec confirmation                          | [x]  | 2026-12-08 | 1                                        |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

…

---

## Étape 7 : Authentification et rôles

| Fonction                              | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ------------------------------------- | ---- | ---------- | ---------------------------------------- |
| Inscription                           | [x]  | 2026-12-07 | 1                                        |
| Connexion avec mot de passe haché    | [x]  | 2026-12-07 | 1                                        |
| Déconnexion                          | [x]  | 2026-12-07 | 1                                        |
| Protection des pages selon le rôle   | [x]  | 2026-12-07 | 2                                        |
| Contrôle des droits sur chaque route | [x]  | 2026-12-07 | 2                                        |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

- User non connecté mais tente de changer le lien: redirection page 401.php
- User non autorisé: redirection vers page: 403.php
- Identifiant inexistant: redirection vers page: 404.php

---

## Étape 8 : Maquettes et retours visuels

- [ ] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [X] Messages de succès et d'erreur présents
- [X] État « liste vide » présent
- [X] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** …

---

## Étape 9 : Jalon de fin de séance

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [X] `README` expliquant comment installer et lancer le projet
- [X] Base SQLite créée par script
- [X] Liste des clients affichée depuis la base

**Adresse du dernier commit : …**

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
| ---- | ------ | --------- | -------------- | -------- |
| …   | …     | …        | …             | …       |

---

## Répartition globale du travail

| Membre   | Principales contributions                                                      |
| -------- | ------------------------------------------------------------------------------ |
| Membre 1 | Authentification<br />Liste Clients (filtre, pagination, tri)<br />Suppression |
| Membre 2 | Autorisation<br />Formulaire Clients (ajout, update)<br />Detail               |

---

## Bilan du binôme

**Points réussis :**  Authentification, autorisation, clients (CRUD)

**Difficultés principales du projet :** Organisation du code par rôle

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** données envoyées, routes (render/redirect)

**Points à reprendre avec l'enseignant :** …
