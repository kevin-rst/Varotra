<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le profil — Varotra</title>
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
                <h1><?= e(t('title_profile_edit')) ?></h1>
                <div class="page-breadcrumb">Accueil / Profil / <span>Modifier</span></div>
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
                    <span>Profil mis à jour avec succès.</span>
                </div>
            <?php endif; ?>

            <div class="form-section-title">
                <i class="bi bi-person-gear"></i>
                Informations personnelles
            </div>

            <form action="<?= BASE_URL ?>/gestionnaire/profile/save" method="post">
                <input type="hidden" name="id" value="<?= e($values['id']) ?>">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nom" class="form-label">Nom</label>
                        <input type="text" class="form-control <?= cls_invalid($errors, 'nom') ?>" id="nom" name="nom" value="<?= e($values['nom']) ?>" required>
                        <div class="invalid-feedback"><?= e($errors['nom'] ?? '') ?></div>
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control <?= cls_invalid($errors, 'email') ?>" id="email" name="email" value="<?= e($values['email']) ?>" required>
                        <div class="invalid-feedback"><?= e($errors['email'] ?? '') ?></div>
                    </div>
                    <div class="col-md-6">
                        <label for="confirm_password" class="form-label">Mot de passe de confirmation</label>
                        <input type="password" class="form-control <?= cls_invalid($errors, 'confirm_password') ?>" id="confirm_password" name="confirm_password" value="<?= e($values['confirm_password'] ?? '') ?>" required>
                        <div class="invalid-feedback"><?= e($errors['confirm_password'] ?? '') ?></div>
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
