<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard gestionnaire</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <?php include_once __DIR__ . '/../menu/gestionnaire.php'; ?>

    <main class="container mt-4">
        <h1 class="mb-4">Dashboard gestionnaire</h1>
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="card h-100"><div class="card-body">
                    <h2 class="h5 card-title">Clients</h2>
                    <p class="display-6 mb-0"><?= (int) $statistics['clients'] ?></p>
                </div></div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card h-100"><div class="card-body">
                    <h2 class="h5 card-title">Produits</h2>
                    <p class="display-6 mb-0"><?= (int) $statistics['produits'] ?></p>
                </div></div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card h-100"><div class="card-body">
                    <h2 class="h5 card-title">Commandes</h2>
                    <p class="display-6 mb-0"><?= (int) $statistics['commandes'] ?></p>
                </div></div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card h-100"><div class="card-body">
                    <h2 class="h5 card-title">Chiffre d’affaires</h2>
                    <p class="display-6 mb-0"><?= htmlspecialchars(number_format((float) $statistics['chiffre_affaires'], 2, ',', ' ')) ?></p>
                </div></div>
            </div>
        </div>

        <section class="mb-4">
            <h2 class="h4">Commandes par produit</h2>
            <form method="GET" action="<?= BASE_URL ?>/gestionnaire/dashboard" class="row g-3 align-items-end mb-3">
                <div class="col-sm-4">
                    <label class="form-label" for="date-from">Date de début</label>
                    <input class="form-control" id="date-from" type="date" name="date_from" value="<?= htmlspecialchars($dateFrom) ?>">
                    <?php if ($errors['date_from']): ?><div class="text-danger"><?= htmlspecialchars($errors['date_from']) ?></div><?php endif; ?>
                </div>
                <div class="col-sm-4">
                    <label class="form-label" for="date-to">Date de fin</label>
                    <input class="form-control" id="date-to" type="date" name="date_to" value="<?= htmlspecialchars($dateTo) ?>">
                    <?php if ($errors['date_to']): ?><div class="text-danger"><?= htmlspecialchars($errors['date_to']) ?></div><?php endif; ?>
                </div>
                <div class="col-sm-4">
                    <button class="btn btn-primary" type="submit">Appliquer</button>
                    <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>/gestionnaire/dashboard">Toutes les dates</a>
                </div>
            </form>

            <?php if ($productOrderCounts): ?>
                <div class="card"><div class="card-body">
                    <canvas id="product-orders-chart" aria-label="Nombre de commandes par produit" role="img"></canvas>
                </div></div>
            <?php else: ?>
                <p>Aucun produit à afficher.</p>
            <?php endif; ?>
        </section>
    </main>

    <?php if ($productOrderCounts): ?>
        <script>
            const productLabels = <?= json_encode(array_column($productOrderCounts, 'produit'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_INVALID_UTF8_SUBSTITUTE) ?>;
            const orderCounts = <?= json_encode(array_map('intval', array_column($productOrderCounts, 'nombre_commandes'))) ?>;

            new Chart(document.getElementById('product-orders-chart'), {
                type: 'bar',
                data: {
                    labels: productLabels,
                    datasets: [{
                        label: 'Nombre de commandes',
                        data: orderCounts,
                        backgroundColor: 'rgba(13, 110, 253, 0.65)',
                        borderColor: 'rgb(13, 110, 253)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0 }
                        }
                    }
                }
            });
        </script>
    <?php endif; ?>
</body>
</html>
