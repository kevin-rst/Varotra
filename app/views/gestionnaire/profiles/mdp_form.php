<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - Form</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include_once __DIR__ . '/../../menu/gestionnaire.php'; ?>

    <div class="container mt-5">
        <h1 class="text-center">Modifier votre mot de passe</h1>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success" role="alert">
                Mot de passe mis à jour avec succès.
            </div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>/gestionnaire/profile/saveMdp" method="post">
            <input type="hidden" name="id" value="<?= e($values['id']) ?>">

            <div class="mb-3">
                <label for="current_password" class="form-label">Mot de passe actuel</label>
                <input type="password" class="form-control <?= cls_invalid($errors, 'current_password') ?>" id="current_password" name="current_password" value="<?= e($values['current_password'] ?? '') ?>" required>
                <div class="invalid-feedback">
                    <?= e($errors['current_password'] ?? '') ?>
                </div>
            </div>
            <div class="mb-3">
                <label for="new_password" class="form-label">Nouveau mot de passe</label>
                <input type="password" class="form-control <?= cls_invalid($errors, 'new_password') ?>" id="new_password" name="new_password" value="<?= e($values['new_password'] ?? '') ?>" required>
                <div class="invalid-feedback">
                    <?= e($errors['new_password'] ?? '') ?>
                </div>
            </div>
            <div class="mb-3">
                <label for="confirm_new_password" class="form-label">Confirmer le nouveau mot de passe</label>
                <input type="password" class="form-control <?= cls_invalid($errors, 'confirm_new_password') ?>" id="confirm_new_password" name="confirm_new_password" value="<?= e($values['confirm_new_password'] ?? '') ?>" required>
                <div class="invalid-feedback">
                    <?= e($errors['confirm_new_password'] ?? '') ?>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="<?= BASE_URL ?>/gestionnaire/profile" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
</body>
</html>