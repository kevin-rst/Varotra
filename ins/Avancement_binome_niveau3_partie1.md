# Suivi d'avancement du binôme : niveau 3, partie 1 (sécurité du compte et traçabilité)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ                                       | Valeur                                                              |
| ------------------------------------------- | ------------------------------------------------------------------- |
| Membre 1 (user git)                         | ainamanoa                                                           |
| ETU 1 (numéro étudiant du membre 1)       | 4079                                                                |
| Membre 2 (user git)                         | kevin-rst                                                           |
| ETU 2 (numéro étudiant du membre 2)       | 4170                                                                |
| Contexte choisi (gargote, papeterie, autre) | shopping en ligne                                                   |
| Nom du projet                               | Varotra                                                             |
| Adresse du dépôt Git                      | [github.com/kevin-rst/Varotra](https://github.com/kevin-rst/Varotra) |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 2 validé

- [X] Produits, commandes et lignes de commande fonctionnent, avec le total recalculé
- [X] Tri, recherche et filtres fonctionnent côté serveur
- [X] La suppression logique (`deleted_at`) fonctionne
- [X] Le tableau de bord, le profil et les retours à l'utilisateur sont en place
- [X] Le `README` et les scripts `schema.sql` et `seed.sql` sont à jour

**Points du niveau 2 encore fragiles à corriger avant de continuer :**  suppression définitive par l'administrateur

---

## Vue d'ensemble

| # | Étape                                             | Statut   | Date de fin |
| - | -------------------------------------------------- | -------- | ----------- |
| 1 | Mot de passe oublié                               | Terminé | 2026-12-11  |
| 2 | Vérification de l'adresse e-mail                  | Terminé | 2026-12-11  |
| 3 | Journal des actions sensibles                      | Terminé | 2026-12-11  |
| 4 | Historique des changements de statut des commandes | Terminé | 2026-12-11  |
| 5 | Tests de sécurité de la partie 1                 | Terminé | 2026-12-11  |
| 6 | Jalon de la partie 1                               | À faire | …          |

---

## Étape 1 : Mot de passe oublié

| Fonction                                                   | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ---------------------------------------------------------- | ---- | ---------- | ---------------------------------------- |
| Page de demande de réinitialisation                       | [x ] | 2026-12-07 | 1                                        |
| Jeton aléatoire stocké avec une date d'expiration        | [ x] | 2026-12-11 | 1                                        |
| Lien de réinitialisation envoyé (envoi réel ou simulé) | [ x] | 2026-12-11 | 1                                        |
| Page de saisie du nouveau mot de passe                     | [ x] | 2026-12-11 | 1                                        |
| Jeton à usage unique, invalidé après emploi             | [ x] | 2026-12-11 | 1                                        |
| Message identique que le compte existe ou non              | [x ] | 2026-12-11 | 1                                        |
| Limite du nombre de demandes par adresse ou par période   | [ x] | 2026-12-11 | 1                                        |

**Choix à justifier :**

- Durée de validité du jeton et raison de ce choix : 30 mn
- Jeton stocké en clair ou haché, avec la raison :  token hash, en cas de fuite de données, personne ne peut voir le token
- Envoi réel d'e-mail ou envoi simulé (fichier de log, outil de test) : app/log/mail.log

**Explication en 3 lignes : pourquoi le jeton doit expirer et ne servir qu'une fois :**

Un jeton doit expirer et ne servir qu'une seule fois pour qu'une seule puisse utiliser ce jeton.

---

## Étape 2 : Vérification de l'adresse e-mail

| Fonction                                                               | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ---------------------------------------------------------------------- | ---- | ---------- | ---------------------------------------- |
| Champ de suivi de la vérification (par exemple `email_verified_at`) | [ x] | 2026-12-11 | 1                                        |
| Lien de vérification envoyé à l'inscription                         | [ x] | 2026-12-11 | 1                                        |
| Renvoi possible du lien                                                | [ x] | 2026-12-11 | 1                                        |
| Accès limité tant que l'adresse n'est pas vérifiée                 | [ x] | 2026-12-11 | 1                                        |
| Changement d'adresse : nouvelle adresse vérifiée avant remplacement  | [ x] | 2026-12-11 | 1                                        |
| Ancienne adresse conservée jusqu'à la confirmation                   | [ x] | 2026-12-11 | 1                                        |

**Règle retenue pour l'accès avant vérification (fonctions bloquées ou non) et justification :**

…

---

## Étape 3 : Journal des actions sensibles

| Fonction                                                                | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ----------------------------------------------------------------------- | ---- | ---------- | ---------------------------------------- |
| Table `AuditLog` ajoutée au schéma                                  | [ x] | 2026-12-07 | 1-2                                      |
| Connexions échouées enregistrées                                     | [ x] | 2026-12-11 | 2                                        |
| Suppressions (logiques et définitives) enregistrées                   | [x ] | 2026-12-08 | 2                                        |
| Changements de rôle enregistrés                                       | [ x] | 2026-12-08 | 2                                        |
| Écran `/admin/journal` réservé à l'administrateur                 | [ x] | 2026-12-08 | 2                                        |
| Liste paginée avec filtre par action, utilisateur et date              | [ x] | 2026-12-11 | 2                                        |
| Aucune donnée sensible écrite dans le journal (mots de passe, jetons) | [ x] | 2026-12-11 | 2                                        |

**Liste des actions journalisées et justification de chacune :**

| Action | Raison de la journaliser |
| ------ | ------------------------ |
| …     | …                       |

---

## Étape 4 : Historique des changements de statut des commandes

| Fonction                                                                        | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ------------------------------------------------------------------------------- | ---- | ---------- | ---------------------------------------- |
| Table d'historique (commande, ancien statut, nouveau statut, utilisateur, date) | [x ] | 2026-12-11 | 2                                        |
| Enregistrement automatique à chaque changement de statut                       | [x ] | 2026-12-11 | 2                                        |
| Affichage chronologique dans le détail d'une commande                          | [ x] | 2026-12-11 | 2                                        |
| Transitions de statut autorisées définies et contrôlées côté serveur      | [ x] | 2026-12-11 | 2                                        |

**Transitions autorisées (à compléter) :**

| Statut de départ | Statuts possibles ensuite | Rôle autorisé                      |
| ----------------- | ------------------------- | ------------------------------------ |
| Créée           | Annulée ou validée      | utilisateur - gestionnaire - admin   |
| Annulée          |                           | gestionnaire                         |
| Validée          |                           | gestionnaire - utilisateur créateur |

---

## Étape 5 : Tests de sécurité de la partie 1

| Test                                                   | Résultat attendu                         | Résultat constaté                              |
| ------------------------------------------------------ | ----------------------------------------- | ------------------------------------------------ |
| Jeton de réinitialisation expiré                     | Refusé avec un message clair             | "Lien de réinitialisation invalide"             |
| Jeton de réinitialisation déjà utilisé             | Refusé                                   | "Lien de réinitialisation invalide"             |
| Demande de réinitialisation pour une adresse inconnue | Même message que pour une adresse connue | Redirection vers formulaire de ré initilisation |
| Plusieurs demandes rapprochées                        | Limite appliquée                         | …                                               |
| Accès au journal avec un compte non administrateur    | Refus (403)                               | Redirigé vers la page 403                       |
| Changement de statut non autorisé par un utilisateur  | Refus                                     | Redirigé vers la page 403                       |

**Autres tests réalisés :** …

---

## Étape 6 : Jalon de la partie 1

- [X] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` à jour (installation, lancement, comptes de démonstration, méthode d'envoi des e-mails)
- [X] `schema.sql` et `seed.sql` à jour
- [X] Les trois fonctions (mot de passe oublié, vérification de l'e-mail, journal) présentables en démonstration

**Adresse du dernier commit : 4409c0b6b2afcdaf6bb40df188d05e55c9a9c7ca**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé  | Demande faite (résumée)                                                       | Vérification effectuée | Modifications apportées au résultat |
| ------ | --------------- | ------------------------------------------------------------------------------- | ------------------------ | ------------------------------------- |
| 1      | Gemini hydogen  | Comment faire pour simuler un envoi d'email (generation de code)                | test de l'application    | …                                    |
| 1      | Gemini hydrogen | Comment faire pour limiter la période de demande de changement de mot de passe | test de l'application    |                                       |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

---

## Journal de séance

Une ligne par séance de travail.

| Date       | Durée | Réalisé                                              | Reste à faire                                              | Blocages                                |
| ---------- | ------ | ------------------------------------------------------ | ----------------------------------------------------------- | --------------------------------------- |
| 2026-12-11 | …     | Creation de la table password_reset                    | Implementation du "mot de passe oublie"                     | choix des colonnes                      |
| 2026-12-11 |        | Création de la fonction "validate_token()"            | Invalidation après usage du jeton<br />Limite de connexion | Limite de connexion                     |
| 2026-12-11 |        | En cas de connexion échoué, insertion dans Audit_log | Pagination et filtre par date de la liste des logs          |                                         |
| 2026-12-11 |        | Simulation d'envoi d'email dans app/log/mail.log       | Invalidation après usage du jeton<br />Limite de connexion | simulation d'email                      |
| 2026-12-11 |        | Pagination et filtre par date de la liste des logs     |                                                             |                                         |
| 2026-12-11 |        | Invalidation du jeton + limite de connexion            |                                                             | Mise en place de la limite de connexion |
| 2026-12-11 |        | Merge conflict dans git                                |                                                             | Commit direct dans branche dev          |
| 2026-12-11 |        | Remplissage du .md                                     |                                                             |                                         |

---

## Répartition du travail pour la partie 1

| Membre           | Principales contributions                 |
| ---------------- | ----------------------------------------- |
| Membre 1 (ETU 1) | Mot de passe oublié; vérification email |
| Membre 2 (ETU 2) | Audit log et suivi du statut de commande  |

---

## Bilan de la partie 1

**Points réussis :**  Mot de passe oublié, email vérifié, audit log ajouté, suivi du statut mis en place (validation et annulation)

**Difficultés principales :** Mot de passe (jeton, expiration, simulation email), vérification email

**Notion de sécurité mieux comprise après cette partie, expliquée avec les mots du binôme :** …

**Points à reprendre avec l'enseignant :** …
