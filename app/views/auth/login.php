<?php
require_once(__DIR__ . "/../../utils/utils.php");
$flashSuccess = getFlash('success');
$flashError = getFlash('error');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — Varotra</title>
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

        <h2>Connexion</h2>
        <p class="auth-subtitle">Connectez-vous à votre espace de travail</p>

        <?php if ($flashSuccess): ?>
            <div class="alert alert-success d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-check-circle-fill"></i>
                <span><?= e($flashSuccess) ?></span>
            </div>
        <?php elseif ($flashError): ?>
            <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span><?= e($flashError) ?></span>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-check-circle-fill"></i>
                <span>Connexion réussie.</span>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors['login'])): ?>
            <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span><?= e($errors['login']) ?></span>
            </div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>/login" method="post">
            <div class="mb-3">
                <label for="email" class="form-label">Adresse e-mail</label>
                <div class="input-icon-wrap">
                    <i class="bi bi-envelope"></i>
                    <input type="email" id="email" name="email" class="form-control <?= cls_invalid($errors, 'email') ?>" value="<?= e($values['email'] ?? '') ?>" placeholder="Votre adresse e-mail">
                    <div class="invalid-feedback" id="email-error"><?= e($errors['email'] ?? '') ?></div>
                </div>
            </div>

            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label for="password" class="form-label mb-0">Mot de passe</label>
                    <a href="<?= BASE_URL ?>/reset" class="small text-decoration-none">Mot de passe oublié ?</a>
                </div>
                <div class="input-icon-wrap">
                    <i class="bi bi-lock"></i>
                    <input type="password" id="password" name="password" class="form-control <?= cls_invalid($errors, 'password') ?>" placeholder="Votre mot de passe">
                    <div class="invalid-feedback" id="password-error"><?= e($errors['password'] ?? '') ?></div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2">
                <i class="bi bi-box-arrow-in-right"></i>
                Se connecter
            </button>
        </form>

        <div class="auth-footer">
            <span>Pas encore de compte ? <a href="<?= BASE_URL ?>/register">S'inscrire</a></span>
        </div>
    </div>
</div>
</body>
</html>
