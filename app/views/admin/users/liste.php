<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des utilisateurs</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include_once __DIR__ . '/../../menu/admin.php'; ?>

    <main class="container mt-4">
        <h1>Liste des utilisateurs</h1>

        <form method="GET" action="<?= BASE_URL ?>/admin/users" class="row g-3 mb-3">
            <div class="col-md-3">
                <label for="search-nom" class="form-label">Nom</label>
                <input id="search-nom" class="form-control" type="text" name="search_nom" value="<?= e($filters['search_nom']) ?>">
                <?php if ($errors['search_nom']): ?><div class="text-danger"><?= e($errors['search_nom']) ?></div><?php endif; ?>
            </div>
            <div class="col-md-3">
                <label for="search-email" class="form-label">Email</label>
                <input id="search-email" class="form-control" type="text" name="search_email" value="<?= e($filters['search_email']) ?>">
                <?php if ($errors['search_email']): ?><div class="text-danger"><?= e($errors['search_email']) ?></div><?php endif; ?>
            </div>
            <div class="col-md-3">
                <label for="search-role" class="form-label">Rôle</label>
                <select id="search-role" class="form-select" name="search_role">
                    <option value="">Tous les rôles</option>
                    <?php foreach ($roles as $role): ?>
                        <option value="<?= (int) $role['id'] ?>" <?= (string) $role['id'] === $filters['search_role'] ? 'selected' : '' ?>>
                            <?= e($role['libelle']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if ($errors['search_role']): ?><div class="text-danger"><?= e($errors['search_role']) ?></div><?php endif; ?>
            </div>
            <div class="col-md-3">
                <label for="search-actif" class="form-label">Statut</label>
                <select id="search-actif" class="form-select" name="search_actif">
                    <option value="">Tous les statuts</option>
                    <option value="1" <?= $filters['search_actif'] === '1' ? 'selected' : '' ?>>Actif</option>
                    <option value="0" <?= $filters['search_actif'] === '0' ? 'selected' : '' ?>>Désactivé</option>
                </select>
                <?php if ($errors['search_actif']): ?><div class="text-danger"><?= e($errors['search_actif']) ?></div><?php endif; ?>
            </div>
            <div class="col-12">
                <button class="btn btn-primary" type="submit">Filtrer</button>
                <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>/admin/users">Effacer les filtres</a>
                <a class="btn btn-success" href="<?= BASE_URL ?>/admin/users/showForm">Ajouter un utilisateur</a>
            </div>
        </form>

        <p><?= (int) $totalUsers ?> utilisateur(s)</p>
        <div class="table-responsive">
            <table class="table table-striped js-sortable">
                <thead>
                    <tr>
                        <th data-type="number">ID</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><a href="<?= BASE_URL ?>/admin/users/<?= (int) $user['id'] ?>"><?= (int) $user['id'] ?></a></td>
                            <td><?= e($user['nom']) ?></td>
                            <td><?= e($user['email']) ?></td>
                            <td><?= e($user['role']) ?></td>
                            <td>
                                <span class="badge bg-<?= $user['actif'] ? 'success' : 'secondary' ?>">
                                    <?= $user['actif'] ? 'Actif' : 'Désactivé' ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= BASE_URL ?>/admin/users/<?= (int) $user['id'] ?>">Détail</a>
                                <a href="<?= BASE_URL ?>/admin/users/showForm/<?= (int) $user['id'] ?>">Modifier</a>
                                <?php if ($user['actif']): ?>
                                    <a href="<?= BASE_URL ?>/admin/users/deactivate/<?= (int) $user['id'] ?>">Désactiver</a>
                                <?php else: ?>
                                    <a href="<?= BASE_URL ?>/admin/users/activate/<?= (int) $user['id'] ?>">Activer</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$users): ?>
                        <tr><td colspan="6">Aucun utilisateur trouvé.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <nav aria-label="Pagination des utilisateurs">
            <ul class="pagination">
                <?php $previousQuery = http_build_query(array_merge($filters, ['page' => max(1, $page - 1)])); ?>
                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="?<?= e($previousQuery) ?>">Précédent</a>
                </li>
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php $pageQuery = http_build_query(array_merge($filters, ['page' => $i])); ?>
                    <li class="page-item <?= $page === $i ? 'active' : '' ?>">
                        <a class="page-link" href="?<?= e($pageQuery) ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
                <?php $nextQuery = http_build_query(array_merge($filters, ['page' => min($totalPages, $page + 1)])); ?>
                <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                    <a class="page-link" href="?<?= e($nextQuery) ?>">Suivant</a>
                </li>
            </ul>
        </nav>
    </main>
    <script src="<?= BASE_URL ?>/public/assets/js/sort.js"></script>
</body>
</html>
