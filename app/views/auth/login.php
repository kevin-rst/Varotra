<?php
require_once(__DIR__ ."/../../utils/utils.php");
$flashSuccess = getFlash('success');
$flashError = getFlash('error');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Biblio</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <h1>Login</h1>

    <?php if ($flashSuccess): ?>
        <div class="alert alert-success" role="alert">
            <?= e($flashSuccess) ?>
        </div>
    <?php elseif ($flashError): ?>
        <div class="alert alert-danger" role="alert">
            <?= e($flashError) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success" role="alert">
            Login successful!
        </div>
    <?php endif; ?>

    <?php if (!empty($errors['login'])): ?>
        <div class="alert alert-danger" role="alert">
            <?= e($errors['login']) ?>
        </div>
    <?php endif; ?>
    <form action="<?= BASE_URL ?>/login" method="post">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" class="form-control <?= cls_invalid($errors, 'email') ?>" value="<?= e($values['email'] ?? '') ?>" placeholder="Votre adresse e-mail">
        <div class="invalid-feedback" id="email-error"><?= e($errors['email'] ?? '') ?></div>
        <br>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" class="form-control <?= cls_invalid($errors, 'password') ?>" placeholder="Votre mot de passe">
        <div class="invalid-feedback" id="password-error"><?= e($errors['password'] ?? '') ?></div>
        <br>
        <button type="submit">Se connecter</button>
    </form>

    <a href="<?= BASE_URL ?>/register">Pas encore de compte ? S'inscrire</a>
    <a href="<?= BASE_URL ?>/reset">Mot de passe oublié ?</a>
</body>
</html>