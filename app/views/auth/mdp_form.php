<?php
require_once( __DIR__ . '/../../utils/utils.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <h1>Mot de passe oublié</h1>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success" role="alert">
            <?= e($success) ?>
        </div>
    <?php endif; ?>

    <form action="<?= BASE_URL ?>/resetMdp" method="post">
        <label for="password">Nouveau mot de passe:</label>
        <input type="password" id="password" name="password" class="form-control <?= cls_invalid($errors, 'password') ?>" value="<?= e($values['password'] ?? '') ?>" placeholder="Votre nouveau mot de passe">
        <div class="invalid-feedback" id="password-error"><?= e($errors['password'] ?? '') ?></div>
        <br>
        <button type="submit">Réinitialiser le mot de passe</button>
    </form>

    <a href="<?= BASE_URL ?>/login">Retour à la connexion</a>
</body>
</html>