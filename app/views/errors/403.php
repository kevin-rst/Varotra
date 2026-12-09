<?php
require_once __DIR__ . '/../../utils/utils.php';
init_session();

$home = '/';
if (isset($_SESSION['user']['role'])) {
    $home = $home . $_SESSION['user']['role'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — Accès refusé | Varotra</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/varotra.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <div class="error-page">
        <div class="error-card">
            <div class="kpi-icon bg-red-soft mx-auto mb-3" style="width:56px;height:56px;font-size:26px;">
                <i class="bi bi-slash-circle"></i>
            </div>
            <div class="error-code">403</div>
            <h1 class="h4 fw-bold mb-2">Accès interdit</h1>
            <p class="text-muted mb-4">Vous n'avez pas la permission d'accéder à cette ressource.</p>
            <a href="<?= BASE_URL ?><?= $home ?>" class="btn btn-primary">
                <i class="bi bi-house"></i>
                Retour à l'accueil
            </a>
        </div>
    </div>
</body>
</html>
