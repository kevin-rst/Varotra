<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= !empty($values['id']) ? 'Modifier un utilisateur' : 'Ajouter un utilisateur' ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include_once __DIR__ . '/../../menu/admin.php'; ?>

    <?php $editing = !empty($values['id']); ?>
    <main class="container mt-5">
        <h1 class="text-center"><?= $editing ? 'Modifier un utilisateur' : 'Ajouter un utilisateur' ?></h1>
        <form method="POST" action="<?= BASE_URL ?>/admin/users" class="mt-4">
            <input type="hidden" name="id" value="<?= e($values['id'] ?? '') ?>">
            <?php if ($errors['id']): ?><div class="alert alert-danger"><?= e($errors['id']) ?></div><?php endif; ?>

            <div class="mb-3">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" class="form-control <?= cls_invalid($errors, 'nom') ?>" id="nom" name="nom" maxlength="20" value="<?= e($values['nom'] ?? '') ?>" required>
                <div class="invalid-feedback"><?= e($errors['nom']) ?></div>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control <?= cls_invalid($errors, 'email') ?>" id="email" name="email" maxlength="50" value="<?= e($values['email'] ?? '') ?>" required>
                <div class="invalid-feedback"><?= e($errors['email']) ?></div>
            </div>
            <div class="mb-3">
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
            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe <?= $editing ? '(laisser vide pour le conserver)' : '' ?></label>
                <input type="password" class="form-control <?= cls_invalid($errors, 'password') ?>" id="password" name="password" autocomplete="new-password" <?= $editing ? '' : 'required' ?>>
                <div class="invalid-feedback"><?= e($errors['password']) ?></div>
            </div>
            <div class="mb-3">
                <label for="confirm-password" class="form-label">Confirmation du mot de passe</label>
                <input type="password" class="form-control <?= cls_invalid($errors, 'confirm_password') ?>" id="confirm-password" name="confirm_password" autocomplete="new-password" <?= $editing ? '' : 'required' ?>>
                <div class="invalid-feedback"><?= e($errors['confirm_password']) ?></div>
            </div>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="<?= BASE_URL ?>/admin/users" class="btn btn-secondary">Annuler</a>
        </form>
    </main>
</body>
</html>
