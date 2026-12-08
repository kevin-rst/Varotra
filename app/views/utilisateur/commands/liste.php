<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des commandes</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include_once __DIR__ . '/../../menu/utilisateur.php'; ?>
    <h1>Liste des commandes</h1>

    <button><a href="<?= BASE_URL ?>/utilisateur/commands/showForm">Ajouter une commande</a></button>
    <br><br>

    <form method="GET" action="<?= BASE_URL ?>/utilisateur/commands">
        <label for="search-customer-name">Nom du client :</label>
        <input id="search-customer-name" type="text" name="search_customer_name" value="<?= htmlspecialchars($filters['search_customer_name']) ?>">
        <?php if ($errors['search_customer_name']): ?><span class="text-danger"><?= htmlspecialchars($errors['search_customer_name']) ?></span><?php endif; ?>

        <label for="search-date-from">Du :</label>
        <input id="search-date-from" type="date" name="search_date_from" value="<?= htmlspecialchars($filters['search_date_from']) ?>">
        <?php if ($errors['search_date_from']): ?><span class="text-danger"><?= htmlspecialchars($errors['search_date_from']) ?></span><?php endif; ?>

        <label for="search-date-to">Au :</label>
        <input id="search-date-to" type="date" name="search_date_to" value="<?= htmlspecialchars($filters['search_date_to']) ?>">
        <?php if ($errors['search_date_to']): ?><span class="text-danger"><?= htmlspecialchars($errors['search_date_to']) ?></span><?php endif; ?>

        <label for="search-total-min">Montant min. :</label>
        <input id="search-total-min" type="number" min="0" step="0.01" name="search_total_min" value="<?= htmlspecialchars($filters['search_total_min']) ?>">
        <?php if ($errors['search_total_min']): ?><span class="text-danger"><?= htmlspecialchars($errors['search_total_min']) ?></span><?php endif; ?>

        <label for="search-total-max">Montant max. :</label>
        <input id="search-total-max" type="number" min="0" step="0.01" name="search_total_max" value="<?= htmlspecialchars($filters['search_total_max']) ?>">
        <?php if ($errors['search_total_max']): ?><span class="text-danger"><?= htmlspecialchars($errors['search_total_max']) ?></span><?php endif; ?>

        <button type="submit">Filtrer</button>
        <a href="<?= BASE_URL ?>/utilisateur/commands">Effacer les filtres</a>
    </form>

    <p><?= (int) $totalOrders ?> commande(s)</p>
    <table class="table table-striped js-sortable">
        <thead>
            <tr>
                <th data-type="number">N° commande</th>
                <th>Client</th>
                <th data-type="date">Date</th>
                <th data-type="number">Montant total</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><a href="<?= BASE_URL ?>/utilisateur/commands/<?= $order['id'] ?>"><?= htmlspecialchars((string) $order['id']) ?></a></td>
                    <td><?= htmlspecialchars((string) $order['customer_name']) ?></td>
                    <td><?= htmlspecialchars($order['date_commande']) ?></td>
                    <td><?= htmlspecialchars((string) $order['montant_total']) ?></td>
                    <td>
                        <a href="<?= BASE_URL ?>/utilisateur/commands/<?= $order['id'] ?>">Voir</a>
                        <?php if (!empty($order['can_edit'])): ?>
                            <a href="<?= BASE_URL ?>/utilisateur/commands/showForm/<?= $order['id'] ?>">Modifier</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$orders): ?>
                <tr><td colspan="5">Aucune commande trouvée.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <nav aria-label="Pagination des commandes">
        <ul class="pagination">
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
    <script src="<?= BASE_URL ?>/public/assets/js/sort.js"></script>
</body>
</html>
