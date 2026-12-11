<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le mot de passe — Varotra</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/varotra.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include_once __DIR__ . '/../../menu/gestionnaire.php'; ?>

    <main>
        <div class="page-header">
            <div>
                <h1><?= e(t('title_profile_password')) ?></h1>
                <div class="page-breadcrumb">Accueil / Profil / <span>Mot de passe</span></div>
            </div>
            <a href="<?= BASE_URL ?>/gestionnaire/profile" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i>
                Retour au profil
            </a>
        </div>

        <div class="form-card">
            <?php if (!empty($success)): ?>
                <div class="alert alert-success d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Mot de passe mis à jour avec succès.</span>
                </div>
            <?php endif; ?>

            <div class="form-section-title">
                <i class="bi bi-shield-lock"></i>
                Sécurité du compte
            </div>

            <form action="<?= BASE_URL ?>/gestionnaire/profile/saveMdp" method="post">
                <input type="hidden" name="id" value="<?= e($values['id']) ?>">

                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="current_password" class="form-label">Mot de passe actuel</label>
                        <input type="password" class="form-control <?= cls_invalid($errors, 'current_password') ?>" id="current_password" name="current_password" value="<?= e($values['current_password'] ?? '') ?>" required>
                        <div class="invalid-feedback"><?= e($errors['current_password'] ?? '') ?></div>
                    </div>
                    <div class="col-md-4">
                        <label for="new_password" class="form-label">Nouveau mot de passe</label>
                        <input type="password" class="form-control <?= cls_invalid($errors, 'new_password') ?>" id="new_password" name="new_password" value="<?= e($values['new_password'] ?? '') ?>" required>
                        <div class="invalid-feedback"><?= e($errors['new_password'] ?? '') ?></div>
                    </div>
                    <div class="col-md-4">
                        <label for="confirm_new_password" class="form-label">Confirmer le nouveau mot de passe</label>
                        <input type="password" class="form-control <?= cls_invalid($errors, 'confirm_new_password') ?>" id="confirm_new_password" name="confirm_new_password" value="<?= e($values['confirm_new_password'] ?? '') ?>" required>
                        <div class="invalid-feedback"><?= e($errors['confirm_new_password'] ?? '') ?></div>
                    </div>
                </div>

                <div class="form-footer">
                    <a href="<?= BASE_URL ?>/gestionnaire/profile" class="btn btn-outline-secondary">Annuler</a>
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
