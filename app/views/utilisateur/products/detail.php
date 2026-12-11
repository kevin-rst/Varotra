<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails du produit — Varotra</title>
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
                <h1><?= e(t('title_products_detail')) ?></h1>
                <div class="page-breadcrumb">Accueil / Produits / <span>Détail</span></div>
            </div>
            <a href="<?= BASE_URL ?>/utilisateur/products/delete/<?= e($product['id']) ?>" class="btn btn-primary btn-sm">
                <i class="bi bi-trash"></i>
                Supprimer
            </a>
            <a href="<?= BASE_URL ?>/utilisateur/products" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i>
                Retour à la liste
            </a>
        </div>

        <div class="form-card">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="kpi-icon bg-teal-soft" style="width:48px;height:48px;font-size:22px;">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div>
                    <h2 class="h5 fw-bold mb-0"><?= e($product['nom']) ?></h2>
                </div>
            </div>

            <div class="detail-list mb-3">
                <div class="detail-item">
                    <div class="detail-item-label">Prix unitaire</div>
                    <div class="detail-item-value"><?= e($product['prix_unitaire']) ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-item-label">Catégorie</div>
                    <div class="detail-item-value"><?= e($product['category']) ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-item-label">Stock</div>
                    <div class="detail-item-value"><?= e($product['stock']) ?></div>
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-item-label">Description</div>
                <div class="detail-item-value fw-normal"><?= e($product['description']) ?></div>
            </div>
        </div>
    </main>
</body>
</html>
