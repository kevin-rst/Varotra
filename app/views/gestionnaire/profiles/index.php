<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil — Varotra</title>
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
                <h1>Mon profil</h1>
                <div class="page-breadcrumb">Accueil / <span>Profil</span></div>
            </div>
        </div>

        <div class="form-card">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar" style="width:48px;height:48px;font-size:16px;">
                        <?= e(strtoupper(substr((string) $utilisateur['nom'], 0, 2))) ?>
                    </div>
                    <div>
                        <h2 class="h5 fw-bold mb-1"><?= htmlspecialchars($utilisateur['nom']) ?></h2>
                        <span class="v-badge <?= $utilisateur['actif'] ? 'v-badge-green' : 'v-badge-red' ?>">
                            <?= htmlspecialchars($utilisateur['actif'] ? 'Actif' : 'Inactif') ?>
                        </span>
                    </div>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="<?= BASE_URL ?>/gestionnaire/profile/showForm/<?= $utilisateur['id'] ?>" class="btn btn-primary btn-sm">
                        <i class="bi bi-pencil"></i>
                        Modifier le profil
                    </a>
                    <a href="<?= BASE_URL ?>/gestionnaire/profile/showMdpForm/<?= $utilisateur['id'] ?>" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-key"></i>
                        Modifier le mot de passe
                    </a>
                </div>
            </div>

            <div class="detail-list">
                <div class="detail-item">
                    <div class="detail-item-label">Nom</div>
                    <div class="detail-item-value"><?= htmlspecialchars($utilisateur['nom']) ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-item-label">Email</div>
                    <div class="detail-item-value"><?= htmlspecialchars($utilisateur['email']) ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-item-label">Statut du compte</div>
                    <div class="detail-item-value"><?= htmlspecialchars($utilisateur['actif'] ? 'Actif' : 'Inactif') ?></div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
