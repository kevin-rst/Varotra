<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des produits — Varotra</title>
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
                <h1><?= e(t('title_products_list')) ?></h1>
                <div class="page-breadcrumb">Accueil / <span>Produits</span></div>
            </div>
            <a href="<?= BASE_URL ?>/gestionnaire/products/showForm" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i>
                Ajouter un produit
            </a>
        </div>

        <div class="v-card mb-4">
            <form method="GET" action="<?= BASE_URL ?>/gestionnaire/products" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="search-name" class="form-label">Nom</label>
                    <input id="search-name" class="form-control" type="text" name="search_nom" placeholder="Rechercher par nom" value="<?= isset($_GET['search_nom']) ? htmlspecialchars($_GET['search_nom']) : '' ?>">
                </div>
                <div class="col-md-2">
                    <label for="search-prix" class="form-label">Prix</label>
                    <input id="search-prix" class="form-control" type="number" name="search_prix" placeholder="Prix" value="<?= isset($_GET['search_prix']) ? htmlspecialchars($_GET['search_prix']) : '' ?>">
                </div>
                <div class="col-md-3">
                    <label for="search-category" class="form-label">Catégorie</label>
                    <input id="search-category" class="form-control" type="text" name="search_category" placeholder="Catégorie" value="<?= isset($_GET['search_category']) ? htmlspecialchars($_GET['search_category']) : '' ?>">
                </div>
                <div class="col-md-2">
                    <label for="search-stock-min" class="form-label">Stock min</label>
                    <input id="search-stock-min" class="form-control" type="number" name="search_stock_min" placeholder="Min" value="<?= isset($_GET['search_stock_min']) ? htmlspecialchars($_GET['search_stock_min']) : '' ?>">
                </div>
                <div class="col-md-2">
                    <label for="search-stock-max" class="form-label">Stock max</label>
                    <input id="search-stock-max" class="form-control" type="number" name="search_stock_max" placeholder="Max" value="<?= isset($_GET['search_stock_max']) ? htmlspecialchars($_GET['search_stock_max']) : '' ?>">
                </div>
                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-search"></i>
                        Rechercher
                    </button>
                    <a href="<?= BASE_URL ?>/gestionnaire/products" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        Réinitialiser
                    </a>
                </div>
            </form>
        </div>

        <?php if (!empty($filters['low_stock'])): ?>
            <div class="alert alert-warning d-flex align-items-center justify-content-between gap-2 mb-3" role="alert">
                <span><i class="bi bi-exclamation-triangle-fill me-1"></i> Filtre actif : produits en alerte de stock bas (stock &lt; seuil de catégorie).</span>
                <a href="<?= BASE_URL ?>/gestionnaire/products" class="btn btn-sm btn-outline-dark">Voir tous les produits</a>
            </div>
        <?php endif; ?>

        <div class="table-card">
            <div class="table-responsive">
                <table class="table table-hover align-middle js-sortable">
                    <thead>
                        <tr>
                            <th data-type="number">ID</th>
                            <th>Nom</th>
                            <th data-type="number">Prix unitaire</th>
                            <th>Catégorie</th>
                            <th data-type="number">Stock</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): 
                            if ($product['deleted_at'] == null): ?>
                            <tr>
                                <td><a href="<?= BASE_URL ?>/gestionnaire/products/<?= $product['id'] ?>" class="fw-semibold text-decoration-none">#<?= htmlspecialchars($product['id']) ?></a></td>
                                <td class="fw-semibold"><?= htmlspecialchars($product['nom']) ?></td>
                                <td><?= htmlspecialchars($product['prix_unitaire']) ?></td>
                                <td><span class="v-badge v-badge-teal"><?= htmlspecialchars($product['category']) ?></span></td>
                                <td>
                                    <span class="v-badge <?= ((int) $product['stock']) > 0 ? 'v-badge-green' : 'v-badge-red' ?>">
                                        <?= htmlspecialchars($product['stock']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="td-actions">
                                        <a class="action-btn" href="<?= BASE_URL ?>/gestionnaire/products/<?= $product['id'] ?>" title="Détails">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a class="action-btn" href="<?= BASE_URL ?>/gestionnaire/products/showForm/<?= $product['id'] ?>" title="Modifier">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a class="action-btn" href="<?= BASE_URL ?>/gestionnaire/products/delete/<?= $product['id'] ?>" title="Supprimer">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                        <?php if ($product['actif']): ?>
                                            <a class="action-btn del" href="<?= BASE_URL ?>/gestionnaire/products/deactivate/<?= $product['id'] ?>" title="Désactiver">
                                                <i class="bi bi-slash-circle"></i>
                                            </a>
                                        <?php else: ?>
                                            <a class="action-btn" href="<?= BASE_URL ?>/gestionnaire/products/activate/<?= $product['id'] ?>" title="Activer">
                                                <i class="bi bi-check-circle"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; endforeach; ?>
                        <?php if (empty($products)): ?>
                            <tr><td colspan="6" class="text-center text-muted py-4">Aucun produit trouvé.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex align-items-center justify-content-between px-3 py-3 border-top flex-wrap gap-2">
                <span class="small text-muted">Page <?= (int) $page ?> sur <?= max(1, (int) $totalPages) ?></span>
                <nav aria-label="Pagination des produits">
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                            <a class="page-link" href="?page=<?= $page - 1 ?>">Précédent</a>
                        </li>
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?= $page == $i ? 'active' : '' ?>">
                                <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                            <a class="page-link" href="?page=<?= $page + 1 ?>">Suivant</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </main>
    <script src="<?= BASE_URL ?>/public/assets/js/sort.js"></script>
</body>
</html>
