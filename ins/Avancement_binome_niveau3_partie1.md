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
| 1 | Mot de passe oublié                               | À faire | …          |
| 2 | Vérification de l'adresse e-mail                  | Terminé | 2026-12-11 |
| 3 | Journal des actions sensibles                      | À faire | …          |
| 4 | Historique des changements de statut des commandes | Terminé | 2026-12-11  |
| 5 | Tests de sécurité de la partie 1                 | À faire | …          |
| 6 | Jalon de la partie 1                               | À faire | …          |

---

## Étape 1 : Mot de passe oublié

| Fonction                                                   | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ---------------------------------------------------------- | ---- | ---------- | ---------------------------------------- |
| Page de demande de réinitialisation                       | [x ] | 2026-12-07 | 1                                        |
| Jeton aléatoire stocké avec une date d'expiration        | [ ]  | …         | …                                       |
| Lien de réinitialisation envoyé (envoi réel ou simulé) | [ ]  | …         | …                                       |
| Page de saisie du nouveau mot de passe                     | [ ]  | …         | …                                       |
| Jeton à usage unique, invalidé après emploi             | [ ]  | …         | …                                       |
| Message identique que le compte existe ou non              | [ ]  | …         | …                                       |
| Limite du nombre de demandes par adresse ou par période   | [ ]  | …         | …                                       |

**Choix à justifier :**

- Durée de validité du jeton et raison de ce choix : …
- Jeton stocké en clair ou haché, avec la raison : …
- Envoi réel d'e-mail ou envoi simulé (fichier de log, outil de test) : …

**Explication en 3 lignes : pourquoi le jeton doit expirer et ne servir qu'une fois :**

…

---

## Étape 2 : Vérification de l'adresse e-mail

| Fonction                                                               | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ---------------------------------------------------------------------- | ---- | ---- | ---------------------------------------- |
| Champ de suivi de la vérification (par exemple `email_verified_at`) | [x]  | 2026-12-11 | 1 et 2                                   |
| Lien de vérification envoyé à l'inscription                         | [x]  | 2026-12-11 | 1 et 2                                   |
| Renvoi possible du lien                                                | [x]  | 2026-12-11 | 1 et 2                                   |
| Accès limité tant que l'adresse n'est pas vérifiée                 | [x]  | 2026-12-11 | 1 et 2                                   |
| Changement d'adresse : nouvelle adresse vérifiée avant remplacement  | [x]  | 2026-12-11 | 1 et 2                                   |
| Ancienne adresse conservée jusqu'à la confirmation                   | [x]  | 2026-12-11 | 1 et 2                                   |

**Règle retenue pour l'accès avant vérification (fonctions bloquées ou non) et justification :**

Tant que `email_verified_at` est nul, l'utilisateur peut accéder à l'espace visiteur (`/visiteur`), à la page de vérification (`/email/verify-notice`, `/email/resend`, `/verify-email`), à son profil (`/*/profile`) pour corriger son adresse ou renvoyer le lien, et à la déconnexion (`/logout`). Toutes les autres routes protégées (clients, produits, commandes, tableaux de bord, administration) sont bloquées par `AuthMiddleware` avec redirection vers `/email/verify-notice`, afin d'empêcher toute opération commerciale par un compte dont l'adresse e-mail n'est pas confirmée tout en permettant à l'utilisateur de finaliser sa vérification.

---

## Étape 3 : Journal des actions sensibles

| Fonction                                                                | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ----------------------------------------------------------------------- | ---- | ---------- | ---------------------------------------- |
| Table `AuditLog` ajoutée au schéma                                  | [x]  | 2026-12-07 | 1-2                                      |
| Connexions échouées enregistrées                                     | [ ]  | …         | …                                       |
| Suppressions (logiques et définitives) enregistrées                   | [x]  | 2026-12-08 | 2                                        |
| Changements de rôle enregistrés                                       | [x]  | 2026-12-08 | 2                                        |
| Écran `/admin/journal` réservé à l'administrateur                 | [x]  | 2026-12-08 | 2                                        |
| Liste paginée avec filtre par action, utilisateur et date              | [ ]  | …         | …                                       |
| Aucune donnée sensible écrite dans le journal (mots de passe, jetons) | [ ]  | …         | …                                       |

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

| Test                                                   | Résultat attendu                         | Résultat constaté        |
| ------------------------------------------------------ | ----------------------------------------- | -------------------------- |
| Jeton de réinitialisation expiré                     | Refusé avec un message clair             | …                         |
| Jeton de réinitialisation déjà utilisé             | Refusé                                   | …                         |
| Demande de réinitialisation pour une adresse inconnue | Même message que pour une adresse connue | …                         |
| Plusieurs demandes rapprochées                        | Limite appliquée                         | …                         |
| Accès au journal avec un compte non administrateur    | Refus (403)                               | Redirigé vers la page 403 |
| Changement de statut non autorisé par un utilisateur  | Refus                                     | Redirigé vers la page 403 |

**Autres tests réalisés :** …

---

## Étape 6 : Jalon de la partie 1

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` à jour (installation, lancement, comptes de démonstration, méthode d'envoi des e-mails)
- [ ] `schema.sql` et `seed.sql` à jour
- [ ] Les trois fonctions (mot de passe oublié, vérification de l'e-mail, journal) présentables en démonstration

**Adresse du dernier commit : …**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
| ------ | -------------- | ------------------------- | ------------------------ | ------------------------------------- |
| …     | …             | …                        | …                       | …                                    |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
| ---- | ------ | --------- | -------------- | -------- |
| 2026-12-11 | 1h00 | Étape 2 (vérification d'adresse e-mail) : ajout de `email_verified_at` et `pending_email` sur `user`, table `email_verification`, `EmailVerificationModel`, `EmailVerificationController`, envoi simulé à l'inscription, renvoi du lien (limité à 3 / 15 min), restriction d'accès via `AuthMiddleware`, et changement d'adresse avec conservation de l'ancienne jusqu'à confirmation | Finaliser les filtres/logs de l'étape 3, tests de sécurité de l'étape 5 et jalon de l'étape 6 | Aucun |

---

## Répartition du travail pour la partie 1

| Membre           | Principales contributions |
| ---------------- | ------------------------- |
| Membre 1 (ETU 1) | …                        |
| Membre 2 (ETU 2) | …                        |

---

## Bilan de la partie 1

**Points réussis :** …

**Difficultés principales :** …

**Notion de sécurité mieux comprise après cette partie, expliquée avec les mots du binôme :** …

**Points à reprendre avec l'enseignant :** …
