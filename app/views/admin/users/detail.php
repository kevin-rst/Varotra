<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détail utilisateur — Varotra</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/varotra.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include_once __DIR__ . '/../../menu/admin.php'; ?>

    <main>
        <div class="page-header">
            <div>
                <h1><?= e(t('title_users_detail')) ?></h1>
                <div class="page-breadcrumb">Accueil / Utilisateurs / <span>Détail</span></div>
            </div>
            <a class="btn btn-outline-secondary btn-sm" href="<?= BASE_URL ?>/admin/users">
                <i class="bi bi-arrow-left"></i>
                Retour à la liste
            </a>
        </div>

        <div class="form-card">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar" style="width:48px;height:48px;font-size:16px;">
                        <?= e(strtoupper(substr((string) $user['nom'], 0, 2))) ?>
                    </div>
                    <div>
                        <h2 class="h5 fw-bold mb-1"><?= e($user['nom']) ?></h2>
                        <span class="v-badge <?= $user['actif'] ? 'v-badge-green' : 'v-badge-gray' ?>">
                            <?= $user['actif'] ? 'Actif' : 'Désactivé' ?>
                        </span>
                    </div>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <a class="btn btn-primary btn-sm" href="<?= BASE_URL ?>/admin/users/showForm/<?= (int) $user['id'] ?>">
                        <i class="bi bi-pencil"></i>
                        Modifier
                    </a>
                    <?php if ($user['actif']): ?>
                        <a class="btn btn-outline-danger btn-sm" href="<?= BASE_URL ?>/admin/users/deactivate/<?= (int) $user['id'] ?>">
                            <i class="bi bi-person-slash"></i>
                            Désactiver
                        </a>
                    <?php else: ?>
                        <a class="btn btn-outline-success btn-sm" href="<?= BASE_URL ?>/admin/users/activate/<?= (int) $user['id'] ?>">
                            <i class="bi bi-person-check"></i>
                            Activer
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="detail-list">
                <div class="detail-item">
                    <div class="detail-item-label">Nom</div>
                    <div class="detail-item-value"><?= e($user['nom']) ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-item-label">Email</div>
                    <div class="detail-item-value"><?= e($user['email']) ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-item-label">Rôle</div>
                    <div class="detail-item-value"><?= e($user['role']) ?></div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
