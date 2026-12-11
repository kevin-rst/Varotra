<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des commandes — Varotra</title>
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
                <h1><?= e(t('title_commands_list')) ?></h1>
                <div class="page-breadcrumb">Accueil / <span>Commandes</span></div>
            </div>
            <a href="<?= BASE_URL ?>/gestionnaire/commands/showForm" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i>
                Ajouter une commande
            </a>
        </div>

        <div class="v-card mb-4">
            <form method="GET" action="<?= BASE_URL ?>/gestionnaire/commands" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="search-customer-name" class="form-label">Nom du client</label>
                    <input id="search-customer-name" class="form-control" type="text" name="search_customer_name" value="<?= htmlspecialchars($filters['search_customer_name']) ?>" placeholder="Rechercher un client">
                    <?php if ($errors['search_customer_name']): ?><div class="text-danger small mt-1"><?= htmlspecialchars($errors['search_customer_name']) ?></div><?php endif; ?>
                </div>
                <div class="col-md-2">
                    <label for="search-date-from" class="form-label">Du</label>
                    <input id="search-date-from" class="form-control" type="date" name="search_date_from" value="<?= htmlspecialchars($filters['search_date_from']) ?>">
                    <?php if ($errors['search_date_from']): ?><div class="text-danger small mt-1"><?= htmlspecialchars($errors['search_date_from']) ?></div><?php endif; ?>
                </div>
                <div class="col-md-2">
                    <label for="search-date-to" class="form-label">Au</label>
                    <input id="search-date-to" class="form-control" type="date" name="search_date_to" value="<?= htmlspecialchars($filters['search_date_to']) ?>">
                    <?php if ($errors['search_date_to']): ?><div class="text-danger small mt-1"><?= htmlspecialchars($errors['search_date_to']) ?></div><?php endif; ?>
                </div>
                <div class="col-md-2">
                    <label for="search-total-min" class="form-label">Montant min.</label>
                    <input id="search-total-min" class="form-control" type="number" min="0" step="0.01" name="search_total_min" value="<?= htmlspecialchars($filters['search_total_min']) ?>" placeholder="0.00">
                    <?php if ($errors['search_total_min']): ?><div class="text-danger small mt-1"><?= htmlspecialchars($errors['search_total_min']) ?></div><?php endif; ?>
                </div>
                <div class="col-md-2">
                    <label for="search-total-max" class="form-label">Montant max.</label>
                    <input id="search-total-max" class="form-control" type="number" min="0" step="0.01" name="search_total_max" value="<?= htmlspecialchars($filters['search_total_max']) ?>" placeholder="0.00">
                    <?php if ($errors['search_total_max']): ?><div class="text-danger small mt-1"><?= htmlspecialchars($errors['search_total_max']) ?></div><?php endif; ?>
                </div>
                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-funnel"></i>
                        Filtrer
                    </button>
                    <a href="<?= BASE_URL ?>/gestionnaire/commands" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        Effacer les filtres
                    </a>
                </div>
            </form>
        </div>

        <?php if (!empty($filters['overdue'])): ?>
            <div class="alert alert-danger d-flex align-items-center justify-content-between gap-2 mb-3" role="alert">
                <span><i class="bi bi-clock-history me-1"></i> Filtre actif : commandes en retard de livraison.</span>
                <a href="<?= BASE_URL ?>/gestionnaire/commands" class="btn btn-sm btn-outline-dark">Voir toutes les commandes</a>
            </div>
        <?php endif; ?>

        <div class="table-card">
            <div class="d-flex align-items-center justify-content-between px-3 py-2 border-bottom bg-light">
                <span class="small fw-semibold text-muted"><?= (int) $totalOrders ?> commande(s)</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle js-sortable">
                    <thead>
                        <tr>
                            <th data-type="number">N° commande</th>
                            <th>Client</th>
                            <th data-type="date">Date</th>
                            <th data-type="date">Livraison prévue</th>
                            <th data-type="number">Montant total</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><a href="<?= BASE_URL ?>/gestionnaire/commands/<?= $order['id'] ?>" class="fw-semibold text-decoration-none">#<?= htmlspecialchars((string) $order['id']) ?></a></td>
                                <td class="fw-semibold"><?= htmlspecialchars($order['customer_name']) ?></td>
                                <td class="text-muted"><?= htmlspecialchars($order['date_commande']) ?></td>
                                <td class="text-muted">
                                    <?php if (!empty($order['date_livraison_prevue'])): ?>
                                        <?= htmlspecialchars($order['date_livraison_prevue']) ?>
                                        <?php
                                        $statut = $order['most_recent_history']['status'] ?? 'Creee';
                                        if (!in_array($statut, ['Validee', 'Annulee'], true) && strtotime($order['date_livraison_prevue']) < time()):
                                        ?>
                                            <span class="v-badge v-badge-red ms-1">En retard</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        —
                                    <?php endif; ?>
                                </td>
                                <td><span class="v-badge v-badge-teal"><?= htmlspecialchars((string) $order['montant_total']) ?></span></td>
                                <td><span class="badge bg-secondary"><?= $order['most_recent_history'] ? htmlspecialchars($order['most_recent_history']['status']) : 'Aucun statut' ?></span></td>
                                <td>
                                    <div class="td-actions">
                                        <a class="action-btn" href="<?= BASE_URL ?>/gestionnaire/commands/<?= $order['id'] ?>" title="Voir">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <?php if (!empty($order['can_edit']) && $order['can_be_edited']): ?>
                                            <a class="action-btn" href="<?= BASE_URL ?>/gestionnaire/commands/showForm/<?= $order['id'] ?>" title="Modifier">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php if (!empty($order['can_edit']) && $order['most_recent_history'] && $order['most_recent_history']['status'] === 'Creee'): ?>
                                            <a class="action-btn" href="<?= BASE_URL ?>/gestionnaire/commands/cancel/<?= $order['id'] ?>" title="Annuler" onclick="return confirm('Êtes-vous sûr de vouloir annuler cette commande ?');">
                                                <i class="bi bi-x-circle"></i>
                                            </a>
                                            <a class="action-btn" href="<?= BASE_URL ?>/gestionnaire/commands/validate/<?= $order['id'] ?>" title="Valider" onclick="return confirm('Êtes-vous sûr de vouloir valider cette commande ?');">
                                                <i class="bi bi-check-circle"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$orders): ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">Aucune commande trouvée.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex align-items-center justify-content-between px-3 py-3 border-top flex-wrap gap-2">
                <span class="small text-muted">Page <?= (int) $page ?> sur <?= max(1, (int) $totalPages) ?></span>
                <nav aria-label="Pagination des commandes">
                    <ul class="pagination pagination-sm mb-0">
                        <?php $previousQuery = http_build_query(array_merge($filters, ['page' => max(1, $page - 1)])); ?>
                        <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                            <a class="page-link" href="?<?= htmlspecialchars($previousQuery) ?>">Précédent</a>
                        </li>
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <?php $pageQuery = http_build_query(array_merge($filters, ['page' => $i])); ?>
                            <li class="page-item <?= $page === $i ? 'active' : '' ?>">
                                <a class="page-link" href="?<?= htmlspecialchars($pageQuery) ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                        <?php $nextQuery = http_build_query(array_merge($filters, ['page' => min($totalPages, $page + 1)])); ?>
                        <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                            <a class="page-link" href="?<?= htmlspecialchars($nextQuery) ?>">Suivant</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </main>
    <script src="<?= BASE_URL ?>/public/assets/js/sort.js"></script>
</body>
</html>
