<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails du client — Varotra</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/varotra.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include_once __DIR__ . '/../../menu/utilisateur.php'; ?>

    <main>
        <div class="page-header">
            <div>
                <h1><?= e(t('title_clients_detail')) ?></h1>
                <div class="page-breadcrumb">Accueil / Clients / <span>Détail</span></div>
            </div>
            <a href="<?= BASE_URL ?>/utilisateur/clients" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i>
                Retour à la liste
            </a>
        </div>

        <div class="form-card">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar" style="width:48px;height:48px;font-size:16px;">
                        <?= e(strtoupper(substr((string) $client['nom'], 0, 2))) ?>
                    </div>
                    <div>
                        <h2 class="h5 fw-bold mb-1"><?= e($client['nom']) ?></h2>
                        <span class="v-badge <?= $client['actif'] ? 'v-badge-green' : 'v-badge-gray' ?>">
                            <?= $client['actif'] ? 'Actif' : 'Inactif' ?>
                        </span>
                    </div>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="<?= BASE_URL ?>/utilisateur/clients/showForm/<?= e($client['id']) ?>" class="btn btn-primary btn-sm">
                        <i class="bi bi-pencil"></i>
                        Modifier
                    </a>
                    <a href="<?= BASE_URL ?>/utilisateur/clients/delete/<?= e($client['id']) ?>" class="btn btn-primary btn-sm">
                        <i class="bi bi-trash"></i>
                        Supprimer
                    </a>
                    <?php if ($client['actif']): ?>
                        <a href="<?= BASE_URL ?>/utilisateur/clients/deactivate/<?= $client['id'] ?>" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-slash-circle"></i>
                            Désactiver
                        </a>
                    <?php else: ?>
                        <a href="<?= BASE_URL ?>/utilisateur/clients/activate/<?= $client['id'] ?>" class="btn btn-outline-success btn-sm">
                            <i class="bi bi-check-circle"></i>
                            Activer
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="detail-list">
                <div class="detail-item">
                    <div class="detail-item-label">Email</div>
                    <div class="detail-item-value"><?= e($client['email']) ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-item-label">Téléphone</div>
                    <div class="detail-item-value"><?= e($client['telephone']) ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-item-label">Adresse</div>
                    <div class="detail-item-value"><?= e($client['adresse']) ?></div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
