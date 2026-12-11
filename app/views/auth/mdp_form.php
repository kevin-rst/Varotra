<?php
require_once(__DIR__ . '/../../utils/utils.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau mot de passe — Varotra</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/varotra.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
<div class="auth-page">
    <div class="auth-card">
        <a href="<?= BASE_URL ?>/visiteur" class="auth-logo">
            <div class="logo-icon">
                <i class="bi bi-shop"></i>
            </div>
            <div>
                <h1>Varotra</h1>
                <span>Gestion commerciale</span>
            </div>
        </a>

        <h2>Nouveau mot de passe</h2>
        <p class="auth-subtitle">Choisissez un nouveau mot de passe sécurisé</p>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-check-circle-fill"></i>
                <span><?= e($success) ?></span>
            </div>
        <?php endif; ?>

        <?php if (!empty($tokenError)): ?>
            <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span><?= e($tokenError) ?></span>
            </div>
            <div class="d-grid mt-3">
                <a href="<?= BASE_URL ?>/reset" class="btn btn-outline-primary">
                    Demander un nouveau lien
                </a>
            </div>
        <?php else: ?>
            <form action="<?= BASE_URL ?>/resetMdp" method="post">
                <input type="hidden" name="token" value="<?= e($token ?? '') ?>">
                <div class="mb-4">
                    <label for="password" class="form-label">Nouveau mot de passe</label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-lock"></i>
                        <input type="password" id="password" name="password" class="form-control <?= cls_invalid($errors, 'password') ?>" value="<?= e($values['password'] ?? '') ?>" placeholder="Votre nouveau mot de passe">
                        <div class="invalid-feedback" id="password-error"><?= e($errors['password'] ?? '') ?></div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">
                    <i class="bi bi-check-lg"></i>
                    Réinitialiser le mot de passe
                </button>
            </form>
        <?php endif; ?>

        <div class="auth-footer">
            <a href="<?= BASE_URL ?>/login"><i class="bi bi-arrow-left me-1"></i>Retour à la connexion</a>
        </div>
    </div>
</div>
</body>
</html>
