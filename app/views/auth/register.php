<?php
require_once(__DIR__ . "/../../utils/utils.php");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription — Varotra</title>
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

        <h2>Créer un compte</h2>
        <p class="auth-subtitle">Inscrivez-vous pour accéder à votre espace</p>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success d-flex align-items-center gap-2 mb-3" role="alert">
                <i class="bi bi-check-circle-fill"></i>
                <span>Inscription confirmée. Vous pouvez vous connecter.</span>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= BASE_URL ?>/register">
            <div class="mb-3">
                <label for="nom" class="form-label">Nom d'utilisateur</label>
                <div class="input-icon-wrap">
                    <i class="bi bi-person"></i>
                    <input type="text" id="nom" name="nom" class="form-control <?= cls_invalid($errors, 'nom') ?>" value="<?= e($values['nom'] ?? '') ?>" placeholder="Votre nom d'utilisateur">
                    <div class="invalid-feedback" id="nomError"><?= e($errors['nom'] ?? '') ?></div>
                </div>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Adresse e-mail</label>
                <div class="input-icon-wrap">
                    <i class="bi bi-envelope"></i>
                    <input type="email" id="email" name="email" class="form-control <?= cls_invalid($errors, 'email') ?>" value="<?= e($values['email'] ?? '') ?>" placeholder="vous@exemple.com">
                    <div class="invalid-feedback" id="emailError"><?= e($errors['email'] ?? '') ?></div>
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Mot de passe</label>
                <div class="input-icon-wrap">
                    <i class="bi bi-lock"></i>
                    <input type="password" id="password" name="password" class="form-control <?= cls_invalid($errors, 'password') ?>" value="<?= e($values['password'] ?? '') ?>" placeholder="8 caractères minimum">
                    <div class="invalid-feedback" id="passwordError"><?= e($errors['password'] ?? '') ?></div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2">
                <i class="bi bi-person-plus"></i>
                S'inscrire
            </button>
        </form>

        <div class="auth-footer">
            <span>Déjà inscrit ? <a href="<?= BASE_URL ?>/login">Se connecter</a></span>
        </div>
    </div>
</div>
</body>
</html>
