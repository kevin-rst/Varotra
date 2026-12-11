# Suivi d'avancement du binôme : niveau 3, partie 2 (confort et robustesse)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ                                       | Valeur                                                              |
| ------------------------------------------- | ------------------------------------------------------------------- |
| Membre 1 (nom, prénom)                     | ainamanoa                                                           |
| ETU 1 (numéro étudiant du membre 1)       | 4079                                                                |
| Membre 2 (nom, prénom)                     | kevin-rst                                                           |
| ETU 2 (numéro étudiant du membre 2)       | 4170                                                                |
| Contexte choisi (gargote, papeterie, autre) | shopping en ligne                                                   |
| Nom du projet                               | Varotra                                                             |
| Adresse du dépôt Git                      | [github.com/kevin-rst/Varotra](https://github.com/kevin-rst/Varotra) |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 3, partie 1 validée

- [X] Mot de passe oublié fonctionnel (jeton expirant et à usage unique)
- [X] Vérification de l'adresse e-mail fonctionnelle
- [X] Journal des actions sensibles consultable par l'administrateur
- [X] Historique des changements de statut visible dans le détail d'une commande
- [X] Les tests de sécurité de la partie 1 sont réussis

**Points de la partie 1 encore fragiles à corriger avant de continuer :** …

---

## Vue d'ensemble

| # | Étape                                    | Statut   | Date de fin |
| - | ----------------------------------------- | -------- | ----------- |
| 1 | Corbeille et restauration                 | Terminé | 2026-12-11  |
| 2 | Alertes du tableau de bord                | Terminé | 2026-12-11  |
| 3 | Préférences de l'utilisateur            | Terminé | 2026-12-11  |
| 4 | Gestion de la perte de connexion          | En cours | …          |
| 5 | Contrôle qualité final                  | En cours | …          |
| 6 | Jalon final du niveau 3 et démonstration | À faire | …          |

---

## Étape 1 : Corbeille et restauration

| Fonction                                                                    | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| --------------------------------------------------------------------------- | ---- | ---------- | ---------------------------------------- |
| Écran de la corbeille (éléments dont `deleted_at` est rempli)          | [ x] | 2026-12-11 | 1                                        |
| Restauration d'un élément                                                 | [ x] | 2026-12-11 | 1                                        |
| Suppression définitive depuis la corbeille, réservée à l'administrateur | [ ]  | …         | …                                       |
| Restauration et suppression définitive écrites dans le journal            | [ x] | 2026-12-11 | 1                                        |
| Règle appliquée aux données liées lors d'une restauration               | [ ]  | …         | …                                       |

**Règle retenue pour les données liées (exemple : restaurer un client restaure-t-il ses commandes ?) et justification :**

Le gestionnaire peut juste restaurer et supprimer ce qu'il veut

**Question à trancher et réponse du binôme : faut-il vider la corbeille automatiquement après un certain délai ? Pourquoi ?**

Oui pour libérer de l'espace. Fonctionnalité tenue pour la prochaine fois.

---

## Étape 2 : Alertes du tableau de bord

| Fonction                                                             | Fait  | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| -------------------------------------------------------------------- | ----- | ---------- | ---------------------------------------- |
| Alerte de stock bas, avec un seuil défini                           | [x ]  | 2026-12-11 | 1                                        |
| Alerte de commandes en retard                                        | [ x]  | 2026-12-11 | 1                                        |
| Alertes affichées avec un texte et une icône, pas la couleur seule | [x ]  | 2026-12-11 | 1                                        |
| Lien de chaque alerte vers la liste filtrée correspondante          | [ x]  | 2026-12-11 | 1                                        |
| Calcul des alertes réalisé côté base de données                 | [x ] | 2026-12-11 | 1                                        |

**Définitions retenues :**

- Seuil de stock bas (valeur fixe ou propre à chaque produit) :  propre pour  chaque produit.
- Critère d'une commande en retard : lorsque la date de livraison est dépassée.

**Requête SQL de l'alerte de stock bas (à coller) :**

```sql
SELECT
    p.id,
    p.nom AS produit,
    p.stock AS stock_actuel,
    c.libelle AS categorie,
    c.seuil_stock_bas AS seuil
FROM product p
JOIN category c ON c.id = p.category_id
WHERE p.deleted_at IS NULL
  AND p.actif = 1
  AND p.stock < c.seuil_stock_bas
ORDER BY (c.seuil_stock_bas - p.stock) DESC, p.stock ASC, p.nom ASC;
```

---

## Étape 3 : Préférences de l'utilisateur

| Fonction                                                                                | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| --------------------------------------------------------------------------------------- | ---- | ---------- | ---------------------------------------- |
| Table des préférences (par exemple `UserPreference`) ajoutée au schéma            | [ x] | 2026-12-11 | 2                                        |
| Choix de la langue (au moins deux langues pour les libellés principaux)                | [ x] | 2026-12-11 | 2                                        |
| Activation et désactivation des notifications                                          | []   |            |                                          |
| Préférences enregistrées côté serveur                                              | [ x] | 2026-12-11 | 2                                        |
| Préférences retrouvées après déconnexion puis connexion depuis un autre navigateur | [ x] | 2026-12-11 | 2                                        |

**Organisation retenue pour les textes traduits (fichiers de langue, tableau, autre) et justification :**

Dans 'utils/i18n.php' : tableau de configuration clé - valeur par langue

---

## Étape 4 : Gestion de la perte de connexion

| Fonction                                                   | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ---------------------------------------------------------- | ---- | ---------- | ---------------------------------------- |
| Message clair lorsqu'une requête échoue faute de réseau | [ ]  | …         | …                                       |
| Saisie du formulaire conservée après l'échec            | [ x] | 2026-12-07 | 2                                        |
| Bouton pour réessayer                                     | [ x] | 2026-12-08 | 2                                        |
| Détection de l'état en ligne ou hors ligne               | [ x] | 2026-12-11 | 1                                        |
| Aucun doublon créé lorsque l'utilisateur réessaie       | [ ]  | ...        | ...                                      |

**Méthode du test (par exemple coupure du réseau dans les outils du navigateur) et résultat :**

…

**Explication en 3 lignes : pourquoi un nouvel essai peut créer un doublon et comment l'éviter :**

Un essai peut créer un doublon car les donnés sont insérer deux fois de suite. Pour éviter celà utiliser des tokens ou jetons pour chaque formulaire.

---

## Étape 5 : Contrôle qualité final

- [X] Aucun secret (mot de passe, clé, identifiant de messagerie) dans le dépôt Git
- [X] Droits vérifiés sur chaque route, y compris les nouvelles (corbeille, journal, préférences)
- [ ] Base SQLite recréée de zéro à partir des scripts, sans erreur
- [X] Parcours principaux relus par le binôme sur téléphone et sur ordinateur
- [ ] Liste des fonctions non terminées, avec leur état, rédigée dans le `README`
- [ ] (Optionnel) Tests automatisés sur les parcours critiques

**Faiblesses connues du projet, expliquées honnêtement :**

- Pas de protections csrf(): flight ne gere pas les filtres csrf() par defaut.
- Message clair lorsqu'une requête échoue faute de réseau: enonce incompris.

---

## Étape 6 : Jalon final du niveau 3 et démonstration

- [X] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` à jour (installation, lancement, comptes de démonstration)
- [X] `schema.sql` et `seed.sql` à jour
- [X] Note de recherche complète, sources incluses

**Scénario de démonstration du niveau 3 réalisé sans erreur :**

- [X] Demander la réinitialisation d'un mot de passe et suivre le lien reçu
- [X] Vérifier une adresse e-mail à l'inscription
- [X] Changer le statut d'une commande et consulter son historique
- [X] Supprimer un élément, le retrouver dans la corbeille, puis le restaurer
- [X] Montrer une alerte de stock bas et suivre son lien vers la liste filtrée
- [X] Changer la langue et vérifier qu'elle est conservée après reconnexion
- [X] Consulter le journal en tant qu'administrateur et y retrouver les actions précédentes
- [ ] Simuler une perte de connexion pendant un envoi de formulaire

**Adresse du dernier commit : 41ea16e4d50e5177a3635492cfa52112d6a73b2a**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé  | Demande faite (résumée)                                                                                  | Vérification effectuée | Modifications apportées au résultat |
| ------ | --------------- | ---------------------------------------------------------------------------------------------------------- | ------------------------ | ------------------------------------- |
| 3      | Gemini hydrogen | Comment faire pour implementer les preferences utilisateurs, langue uniquement et les stocker cote serveur | test                     | …                                    |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

…

---

## Journal de séance

Une ligne par séance de travail.

| Date       | Durée | Réalisé                                      | Reste à faire      | Blocages |
| ---------- | ------ | ---------------------------------------------- | ------------------- | -------- |
| 2026-12-11 | …     | Mise en place de la corbeille                  | …                  | …       |
| 2026-12-11 |        | Insertion dans les logs pour journal d'actions |                     |          |
| 2026-12-11 |        | Preferences utilisateurs (langue)              |                     |          |
| 2026-12-11 |        | Mise en place de regles de gestion dahsboard   |                     |          |
| 2026-12-11 |        | Alerte stock insuffisant                       | Affichage dashboard |          |
| 2026-12-11 |        | Affichage dashboard                            |                     |          |
| 2026-12-11 |        | Alerte commande retard                         |                     |          |
| 2026-12-11 |        | Liste filtree des alertes                      |                     |          |

---

## Répartition du travail pour la partie 2

| Membre           | Principales contributions                                                 |
| ---------------- | ------------------------------------------------------------------------- |
| Membre 1 (ETU 1) | Corbeille et logs, Alerte commandes et stocks, Liste filtrees des alertes |
| Membre 2 (ETU 2) | Preferences user                                                          |

---

## Bilan final du projet

**Points réussis :**  Alerte dashboard, Connexion, Preferences user

**Difficultés principales du projet :**  Preferences user, filtre csrf()

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Évolution de la façon de travailler avec l'IA entre le niveau 1 et le niveau 3 :** …

**Points à reprendre avec l'enseignant :** …
