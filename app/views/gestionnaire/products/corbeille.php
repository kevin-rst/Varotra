<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Corbeille Produits — Varotra</title>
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
                <h1>Corbeille — Produits</h1>
                <div class="page-breadcrumb">Accueil / Corbeille / <span>Produits</span></div>
            </div>
            <a href="<?= BASE_URL ?>/gestionnaire/products" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i>
                Retour aux produits
            </a>
        </div>

        <div class="table-card">
            <div class="table-responsive">
                <table class="table table-hover align-middle js-sortable">
                    <thead>
                        <tr>
                            <th data-type="number">ID</th>
                            <th>Nom</th>
                            <th>Catégorie</th>
                            <th data-type="number">Prix unitaire</th>
                            <th data-type="number">Stock</th>
                            <th>Supprimé le</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td class="fw-semibold">#<?= htmlspecialchars($product['id']) ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($product['nom']) ?></td>
                                <td><?= htmlspecialchars($product['category'] ?? '') ?></td>
                                <td><?= htmlspecialchars(number_format((float) $product['prix_unitaire'], 2, '.', ' ')) ?></td>
                                <td><?= htmlspecialchars($product['stock']) ?></td>
                                <td>
                                    <span class="v-badge v-badge-red"><?= htmlspecialchars($product['deleted_at']) ?></span>
                                </td>
                                <td>
                                    <form method="post" action="<?= BASE_URL ?>/gestionnaire/corbeille/products/restore/<?= (int) $product['id'] ?>" class="d-inline">
                                        <button type="submit" class="btn btn-sm btn-outline-success">
                                            <i class="bi bi-arrow-counterclockwise"></i>
                                            Restaurer
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($products)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Aucun produit dans la corbeille.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
    <script src="<?= BASE_URL ?>/public/assets/js/sort.js"></script>
</body>
</html>
