<?php
require_once(__DIR__ . '/../../utils/utils.php');
$flashSuccess = getFlash('success');
$flashError = getFlash('error');
$flashWarning = getFlash('warning');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérification d'adresse e-mail — Varotra</title>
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

        <h2>Vérification de l'adresse e-mail</h2>
        <p class="auth-subtitle">Confirmez votre adresse pour débloquer l'accès complet à votre espace</p>

        <?php if (!empty($verifyError)): ?>
            <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span><?= e($verifyError) ?></span>
            </div>
        <?php endif; ?>

        <?php if (!empty($flashSuccess)): ?>
            <div class="alert alert-success d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-check-circle-fill"></i>
                <span><?= e($flashSuccess) ?></span>
            </div>
        <?php endif; ?>

        <?php if (!empty($flashError)): ?>
            <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span><?= e($flashError) ?></span>
            </div>
        <?php endif; ?>

        <?php if (!empty($flashWarning)): ?>
            <div class="alert alert-warning d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-shield-exclamation"></i>
                <span><?= e($flashWarning) ?></span>
            </div>
        <?php endif; ?>

        <?php if (!empty($user)): ?>
            <?php
            $targetEmail = !empty($user['pending_email']) ? $user['pending_email'] : $user['email'];
            ?>
            <div class="alert alert-light border mb-3">
                <?php if (!empty($user['pending_email'])): ?>
                    <div><strong>Adresse actuelle conservée :</strong> <?= e($user['email']) ?></div>
                    <div><strong>Nouvelle adresse à confirmer :</strong> <?= e($user['pending_email']) ?></div>
                <?php else: ?>
                    <div><strong>Adresse à vérifier :</strong> <?= e($targetEmail) ?></div>
                <?php endif; ?>
                <small class="text-muted d-block mt-1">
                    En environnement local, consultez le lien envoyé dans <code>app/log/mail.log</code>.
                </small>
            </div>

            <form action="<?= BASE_URL ?>/email/resend" method="post" class="mb-3">
                <button type="submit" class="btn btn-primary w-100 py-2">
                    <i class="bi bi-envelope-arrow-up"></i>
                    Renvoyer le lien de vérification
                </button>
            </form>

            <div class="d-flex justify-content-between small">
                <a href="<?= BASE_URL ?>/<?= e($role ?? 'utilisateur') ?>/profile">Mon profil</a>
                <a href="<?= BASE_URL ?>/logout" class="text-danger">Se déconnecter</a>
            </div>
        <?php else: ?>
            <div class="auth-footer">
                <a href="<?= BASE_URL ?>/login"><i class="bi bi-arrow-left me-1"></i>Retour à la connexion</a>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
