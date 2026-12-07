<?php
require_once(__DIR__ . "/../../utils/utils.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register-Biblio</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php if (!empty($success)): ?>
    <div class="alert alert-success d-flex align-items-center mb-4" role="alert">
        <span class="bi bi-check-circle-fill me-2"></span>
        <span>Inscription confirmée • Vous pouvez vous connecter</span>
        </div>
    <?php endif; ?>

    <h1>Formulaire d'inscription</h1>

    <form method="post" action="<?= BASE_URL ?>/register">
        <label for="nom">Nom d'utilisateur:</label>
        <input type="text" id="nom" name="nom" class="form-control <?= cls_invalid($errors, 'nom') ?>" value="<?= e($values['nom'] ?? '') ?>">
        <div class="invalid-feedback" id="nomError"><?= e($errors['nom'] ?? '') ?></div>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" class="form-control <?= cls_invalid($errors, 'email') ?>" value="<?= e($values['email'] ?? '') ?>">
        <div class="invalid-feedback" id="emailError"><?= e($errors['email'] ?? '') ?></div>

        <label for="password">Mot de passe:</label>
        <input type="password" id="password" name="password" class="form-control <?= cls_invalid($errors, 'password') ?>" value="<?= e($values['password'] ?? '') ?>" placeholder="8 caractères minimum"><br><br>
        <div class="invalid-feedback" id="passwordError"><?= e($errors['password'] ?? '') ?></div>

        <button type="submit">S'inscrire</button>
    </form>

    <a href="<?= BASE_URL ?>/login">Déjà inscrit ? Connecte-toi</a>
</body>
</html>