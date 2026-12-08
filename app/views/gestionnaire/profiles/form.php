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
        <h1 class="text-center">Modifier votre profil</h1>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success" role="alert">
                Profil mis à jour avec succès.
            </div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>/gestionnaire/profile/save" method="post">
            <input type="hidden" name="id" value="<?= e($values['id']) ?>">

            <div class="mb-3">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" class="form-control <?= cls_invalid($errors, 'nom') ?>" id="nom" name="nom" value="<?= e($values['nom']) ?>" required>
                <div class="invalid-feedback">
                    <?= e($errors['nom'] ?? '') ?>
                </div>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control <?= cls_invalid($errors, 'email') ?>" id="email" name="email" value="<?= e($values['email']) ?>" required>
                <div class="invalid-feedback">
                    <?= e($errors['email'] ?? '') ?>
                </div>
            </div>
            <div class="mb-3">
                <label for="confirm_password" class="form-label">Mot de passe de confirmation</label>
                <input type="password" class="form-control <?= cls_invalid($errors, 'confirm_password') ?>" id="confirm_password" name="confirm_password" value="<?= e($values['confirm_password'] ?? '') ?>" required>
                <div class="invalid-feedback">
                    <?= e($errors['confirm_password'] ?? '') ?>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="<?= BASE_URL ?>/gestionnaire/profile" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
</body>
</html>