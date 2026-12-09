<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= !empty($values['id']) ? 'Modifier un utilisateur' : 'Ajouter un utilisateur' ?> — Varotra</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/varotra.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include_once __DIR__ . '/../../menu/admin.php'; ?>

    <?php $editing = !empty($values['id']); ?>
    <main>
        <div class="page-header">
            <div>
                <h1><?= $editing ? 'Modifier un utilisateur' : 'Ajouter un utilisateur' ?></h1>
                <div class="page-breadcrumb">Accueil / Utilisateurs / <span><?= $editing ? 'Modifier' : 'Nouveau' ?></span></div>
            </div>
            <a href="<?= BASE_URL ?>/admin/users" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i>
                Retour à la liste
            </a>
        </div>

        <div class="form-card">
            <div class="form-section-title">
                <i class="bi bi-person-badge"></i>
                Informations du compte
            </div>

            <form method="POST" action="<?= BASE_URL ?>/admin/users">
                <input type="hidden" name="id" value="<?= e($values['id'] ?? '') ?>">
                <?php if ($errors['id']): ?><div class="alert alert-danger"><?= e($errors['id']) ?></div><?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nom" class="form-label">Nom</label>
                        <input type="text" class="form-control <?= cls_invalid($errors, 'nom') ?>" id="nom" name="nom" maxlength="20" value="<?= e($values['nom'] ?? '') ?>" required>
                        <div class="invalid-feedback"><?= e($errors['nom']) ?></div>
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control <?= cls_invalid($errors, 'email') ?>" id="email" name="email" maxlength="50" value="<?= e($values['email'] ?? '') ?>" required>
                        <div class="invalid-feedback"><?= e($errors['email']) ?></div>
                    </div>
                    <div class="col-md-6">
                        <label for="role-id" class="form-label">Rôle</label>
                        <select class="form-select <?= cls_invalid($errors, 'role_id') ?>" id="role-id" name="role_id" required>
                            <option value="">Choisir un rôle</option>
                            <?php foreach ($roles as $role): ?>
                                <option value="<?= (int) $role['id'] ?>" <?= (string) $role['id'] === (string) ($values['role_id'] ?? '') ? 'selected' : '' ?>>
                                    <?= e($role['libelle']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback"><?= e($errors['role_id']) ?></div>
                    </div>
                    <div class="col-md-6">
                        <label for="password" class="form-label">Mot de passe <?= $editing ? '(laisser vide pour le conserver)' : '' ?></label>
                        <input type="password" class="form-control <?= cls_invalid($errors, 'password') ?>" id="password" name="password" autocomplete="new-password" <?= $editing ? '' : 'required' ?>>
                        <div class="invalid-feedback"><?= e($errors['password']) ?></div>
                    </div>
                    <div class="col-md-6">
                        <label for="confirm-password" class="form-label">Confirmation du mot de passe</label>
                        <input type="password" class="form-control <?= cls_invalid($errors, 'confirm_password') ?>" id="confirm-password" name="confirm_password" autocomplete="new-password" <?= $editing ? '' : 'required' ?>>
                        <div class="invalid-feedback"><?= e($errors['confirm_password']) ?></div>
                    </div>
                </div>

                <div class="form-footer">
                    <a href="<?= BASE_URL ?>/admin/users" class="btn btn-outline-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i>
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
