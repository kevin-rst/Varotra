<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard gestionnaire — Varotra</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/varotra.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <?php include_once __DIR__ . '/../menu/gestionnaire.php'; ?>

    <main>
        <div class="page-header">
            <div>
                <h1><?= e(t('title_gestionnaire_dashboard')) ?></h1>
                <div class="page-breadcrumb">Accueil / <span>Dashboard</span></div>
            </div>
            <a href="<?= BASE_URL ?>/gestionnaire/commands/showForm" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i>
                Nouvelle commande
            </a>
        </div>

        <div class="kpi-grid">
            <div class="kpi-card">
                <div class="kpi-header">
                    <div class="kpi-label">Clients</div>
                    <div class="kpi-icon bg-blue-soft">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
                <div class="kpi-value"><?= (int) $statistics['clients'] ?></div>
                <div class="kpi-sub">Clients enregistrés</div>
            </div>

            <div class="kpi-card">
                <div class="kpi-header">
                    <div class="kpi-label">Produits</div>
                    <div class="kpi-icon bg-teal-soft">
                        <i class="bi bi-box-seam"></i>
                    </div>
                </div>
                <div class="kpi-value"><?= (int) $statistics['produits'] ?></div>
                <div class="kpi-sub">Références catalogue</div>
            </div>

            <div class="kpi-card">
                <div class="kpi-header">
                    <div class="kpi-label">Commandes</div>
                    <div class="kpi-icon bg-amber-soft">
                        <i class="bi bi-receipt"></i>
                    </div>
                </div>
                <div class="kpi-value"><?= (int) $statistics['commandes'] ?></div>
                <div class="kpi-sub">Commandes enregistrées</div>
            </div>

            <div class="kpi-card">
                <div class="kpi-header">
                    <div class="kpi-label">Chiffre d’affaires</div>
                    <div class="kpi-icon bg-green-soft">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </div>
                <div class="kpi-value"><?= htmlspecialchars(number_format((float) $statistics['chiffre_affaires'], 2, ',', ' ')) ?></div>
                <div class="kpi-sub">Total cumulé</div>
            </div>
        </div>

        <section class="v-card mb-4">
            <div class="v-card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                <h2 class="v-card-title mb-0">
                    <i class="bi bi-exclamation-triangle-fill text-warning"></i>
                    Alertes de stock bas
                </h2>
                <?php if (!empty($lowStockAlerts)): ?>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="v-badge v-badge-red"><?= count($lowStockAlerts) ?> produit(s) sous le seuil</span>
                        <a href="<?= BASE_URL ?>/gestionnaire/products?low_stock=1" class="btn btn-sm btn-outline-warning">
                            Voir la liste filtrée <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                <?php else: ?>
                    <span class="v-badge v-badge-green">Tout est OK</span>
                <?php endif; ?>
            </div>

            <?php if (!empty($lowStockAlerts)): ?>
                <div class="alert alert-warning d-flex align-items-center gap-2 mb-3" role="alert">
                    <i class="bi bi-bell-fill"></i>
                    <span>Attention : <?= count($lowStockAlerts) ?> produit(s) ont un stock inférieur au seuil défini pour leur catégorie.</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Catégorie</th>
                                <th>Produit</th>
                                <th>Seuil</th>
                                <th>Stock actuel</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lowStockAlerts as $alert): ?>
                                <tr>
                                    <td><?= e($alert['categorie']) ?></td>
                                    <td class="fw-semibold">
                                        <a href="<?= BASE_URL ?>/gestionnaire/products/<?= (int) $alert['id'] ?>" class="text-decoration-none">
                                            <?= e($alert['produit']) ?>
                                        </a>
                                    </td>
                                    <td><?= (int) $alert['seuil'] ?></td>
                                    <td>
                                        <span class="v-badge v-badge-red"><?= (int) $alert['stock_actuel'] ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-muted text-center py-3">Aucun produit en alerte de stock bas.</div>
            <?php endif; ?>
        </section>

        <section class="v-card mb-4">
            <div class="v-card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                <h2 class="v-card-title mb-0">
                    <i class="bi bi-clock-history text-danger"></i>
                    Alertes de commandes en retard
                </h2>
                <?php if (!empty($overdueOrders)): ?>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="v-badge v-badge-red"><?= count($overdueOrders) ?> commande(s) en retard</span>
                        <a href="<?= BASE_URL ?>/gestionnaire/commands?overdue=1" class="btn btn-sm btn-outline-danger">
                            Voir la liste filtrée <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                <?php else: ?>
                    <span class="v-badge v-badge-green">Aucun retard</span>
                <?php endif; ?>
            </div>

            <?php if (!empty($overdueOrders)): ?>
                <div class="alert alert-danger d-flex align-items-center gap-2 mb-3" role="alert">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span>Attention : <?= count($overdueOrders) ?> commande(s) ont dépassé leur date de livraison prévue.</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Commande</th>
                                <th>Client</th>
                                <th>Statut</th>
                                <th>Livraison prévue</th>
                                <th>Montant total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($overdueOrders as $order): ?>
                                <tr>
                                    <td class="fw-semibold">
                                        <a href="<?= BASE_URL ?>/gestionnaire/commands/<?= (int) $order['id'] ?>" class="text-decoration-none">
                                            #<?= (int) $order['id'] ?>
                                        </a>
                                    </td>
                                    <td><?= e($order['client']) ?></td>
                                    <td><span class="badge bg-secondary"><?= e($order['statut']) ?></span></td>
                                    <td><span class="v-badge v-badge-red"><?= e($order['date_livraison_prevue']) ?></span></td>
                                    <td><?= e(number_format((float) $order['montant_total'], 2, ',', ' ')) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-muted text-center py-3">Aucune commande en retard.</div>
            <?php endif; ?>
        </section>

        <section class="v-card">
            <div class="v-card-header">
                <h2 class="v-card-title">
                    <i class="bi bi-bar-chart-line text-primary"></i>
                    Commandes par produit
                </h2>
            </div>

            <form method="GET" action="<?= BASE_URL ?>/gestionnaire/dashboard" class="row g-3 align-items-end mb-4">
                <div class="col-sm-4">
                    <label class="form-label" for="date-from">Date de début</label>
                    <input class="form-control" id="date-from" type="date" name="date_from" value="<?= htmlspecialchars($dateFrom) ?>">
                    <?php if ($errors['date_from']): ?><div class="text-danger small mt-1"><?= htmlspecialchars($errors['date_from']) ?></div><?php endif; ?>
                </div>
                <div class="col-sm-4">
                    <label class="form-label" for="date-to">Date de fin</label>
                    <input class="form-control" id="date-to" type="date" name="date_to" value="<?= htmlspecialchars($dateTo) ?>">
                    <?php if ($errors['date_to']): ?><div class="text-danger small mt-1"><?= htmlspecialchars($errors['date_to']) ?></div><?php endif; ?>
                </div>
                <div class="col-sm-4 d-flex gap-2">
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-funnel"></i>
                        Appliquer
                    </button>
                    <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>/gestionnaire/dashboard">Toutes les dates</a>
                </div>
            </form>

            <?php if ($productOrderCounts): ?>
                <canvas id="product-orders-chart" aria-label="Nombre de commandes par produit" role="img"></canvas>
            <?php else: ?>
                <div class="text-muted text-center py-4">Aucun produit à afficher.</div>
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
                        backgroundColor: 'rgba(13, 148, 136, 0.72)',
                        borderColor: 'rgb(13, 148, 136)',
                        borderWidth: 1,
                        borderRadius: 6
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
