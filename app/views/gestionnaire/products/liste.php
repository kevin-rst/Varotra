<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste - Produits</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include_once __DIR__ . '/../../menu/gestionnaire.php'; ?>
    <h1>Liste des produits</h1>

    <form method="GET" action="<?= BASE_URL ?>/gestionnaire/products">
        <label for="search-name">Nom :</label>
        <input type="text" name="search_nom" placeholder="Rechercher par nom" value="<?= isset($_GET['search_nom']) ? htmlspecialchars($_GET['search_nom']) : '' ?>">
        
        <label for="search-prix">prix :</label>
        <input type="number" name="search_prix" placeholder="Rechercher par prix" value="<?= isset($_GET['search_prix']) ? htmlspecialchars($_GET['search_prix']) : '' ?>">
        
        <label for="search-category">Catégorie :</label>
        <input type="text" name="search_category" placeholder="Rechercher par catégorie" value="<?= isset($_GET['search_category']) ? htmlspecialchars($_GET['search_category']) : '' ?>">

        <label for="search-stock-min">Stock minimum :</label>
        <input type="number" name="search_stock_min" placeholder="Rechercher par stock minimum" value="<?= isset($_GET['search_stock_min']) ? htmlspecialchars($_GET['search_stock_min']) : '' ?>">

        <label for="search-stock-max">Stock maximum :</label>
        <input type="number" name="search_stock_max" placeholder="Rechercher par stock maximum" value="<?= isset($_GET['search_stock_max']) ? htmlspecialchars($_GET['search_stock_max']) : '' ?>">

        <button type="submit">Rechercher</button>
    </form>

    <br><br>
    <button><a href="<?= BASE_URL ?>/gestionnaire/products/showForm">Ajouter un produit</a></button>
    <br><br>

    <table class="table table-striped js-sortable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>PU</th>
                <th>Category</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><a href="/gestionnaire/products/<?= $product['id'] ?>"><?= htmlspecialchars($product['id']) ?></a></td>
                    <td><?= htmlspecialchars($product['nom']) ?></td>
                    <td><?= htmlspecialchars($product['prix_unitaire']) ?></td>
                    <td><?= htmlspecialchars($product['category']) ?></td>
                    <td><?= htmlspecialchars($product['stock']) ?></td>
                    <td>
                        <a href="<?= BASE_URL ?>/gestionnaire/products/showForm/<?= $product['id'] ?>">Modifier</a>
                        <?php if ($product['actif']): ?>
                            <a href="<?= BASE_URL ?>/gestionnaire/products/deactivate/<?= $product['id'] ?>">Désactiver</a>
                        <?php else: ?>
                            <a href="<?= BASE_URL ?>/gestionnaire/products/activate/<?= $product['id'] ?>">Activer</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <nav>
        <ul class="pagination">

            <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                <a class="page-link"
                href="?page=<?= $page - 1 ?>">
                    Précédent
                </a>
            </li>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                <li class="page-item <?= $page == $i ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?>">
                        <?= $i ?>
                    </a>
                </li>

            <?php endfor; ?>

            <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                <a class="page-link"
                href="?page=<?= $page + 1 ?>">
                    Suivant
                </a>
            </li>

        </ul>
    </nav>
    <script src="<?= BASE_URL ?>/public/assets/js/sort.js"></script>
</body>
</html>