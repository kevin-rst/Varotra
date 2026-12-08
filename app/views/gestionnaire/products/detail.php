<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produit - Detail</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include_once __DIR__ . '/../../menu/gestionnaire.php'; ?>

    <div class="container mt-5">
        <h1 class="text-center">Détails du produit</h1>
        <div class="card mt-4">
            <div class="card-body">
                <h5 class="card-title"><?= e($product['nom']) ?></h5>
                <p class="card-text"><strong>Description:</strong> <?= e($product['description']) ?></p>
                <p class="card-text"><strong>Prix:</strong> <?= e($product['prix_unitaire']) ?></p>
                <p class="card-text"><strong>Category:</strong> <?= e($product['category']) ?></p>
                <p class="card-text"><strong>Stock:</strong> <?= e($product['stock']) ?></p>

                <div>
                    <a href="<?= BASE_URL ?>/gestionnaire/products/showForm/<?= e($product['id']) ?>"><button>Modifier</button></a>
                    <?php if ($product['actif']): ?>
                        <a href="<?= BASE_URL ?>/gestionnaire/products/deactivate/<?= e($product['id']) ?>"><button>Désactiver</button></a>
                    <?php else: ?>
                        <a href="<?= BASE_URL ?>/gestionnaire/products/activate/<?= e($product['id']) ?>"><button>Activer</button></a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card-footer">
                <a href="<?= BASE_URL ?>/gestionnaire/products" class="btn btn-secondary">Retour à la liste</a>
            </div>
        </div>
    </div>
</body>
</html>