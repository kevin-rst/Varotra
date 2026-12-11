<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des utilisateurs — Varotra</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/varotra.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include_once __DIR__ . '/../../menu/admin.php'; ?>

    <main>
        <div class="page-header">
            <div>
                <h1><?= e(t('title_users_list')) ?></h1>
                <div class="page-breadcrumb">Accueil / <span>Utilisateurs</span></div>
            </div>
            <a class="btn btn-primary btn-sm" href="<?= BASE_URL ?>/admin/users/showForm">
                <i class="bi bi-person-plus"></i>
                Ajouter un utilisateur
            </a>
        </div>

        <div class="v-card mb-4">
            <form method="GET" action="<?= BASE_URL ?>/admin/users" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="search-nom" class="form-label">Nom</label>
                    <input id="search-nom" class="form-control" type="text" name="search_nom" value="<?= e($filters['search_nom']) ?>" placeholder="Rechercher par nom">
                    <?php if ($errors['search_nom']): ?><div class="text-danger small mt-1"><?= e($errors['search_nom']) ?></div><?php endif; ?>
                </div>
                <div class="col-md-3">
                    <label for="search-email" class="form-label">Email</label>
                    <input id="search-email" class="form-control" type="text" name="search_email" value="<?= e($filters['search_email']) ?>" placeholder="Rechercher par e-mail">
                    <?php if ($errors['search_email']): ?><div class="text-danger small mt-1"><?= e($errors['search_email']) ?></div><?php endif; ?>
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
                    <?php if ($errors['search_role']): ?><div class="text-danger small mt-1"><?= e($errors['search_role']) ?></div><?php endif; ?>
                </div>
                <div class="col-md-3">
                    <label for="search-actif" class="form-label">Statut</label>
                    <select id="search-actif" class="form-select" name="search_actif">
                        <option value="">Tous les statuts</option>
                        <option value="1" <?= $filters['search_actif'] === '1' ? 'selected' : '' ?>>Actif</option>
                        <option value="0" <?= $filters['search_actif'] === '0' ? 'selected' : '' ?>>Désactivé</option>
                    </select>
                    <?php if ($errors['search_actif']): ?><div class="text-danger small mt-1"><?= e($errors['search_actif']) ?></div><?php endif; ?>
                </div>
                <div class="col-12 d-flex flex-wrap gap-2">
                    <button class="btn btn-primary btn-sm" type="submit">
                        <i class="bi bi-funnel"></i>
                        Filtrer
                    </button>
                    <a class="btn btn-outline-secondary btn-sm" href="<?= BASE_URL ?>/admin/users">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        Effacer les filtres
                    </a>
                </div>
            </form>
        </div>

        <div class="table-card">
            <div class="d-flex align-items-center justify-content-between px-3 py-2 border-bottom bg-light">
                <span class="small fw-semibold text-muted"><?= (int) $totalUsers ?> utilisateur(s)</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle js-sortable">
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
                                <td><a href="<?= BASE_URL ?>/admin/users/<?= (int) $user['id'] ?>" class="fw-semibold text-decoration-none">#<?= (int) $user['id'] ?></a></td>
                                <td class="fw-semibold"><?= e($user['nom']) ?></td>
                                <td class="text-muted"><?= e($user['email']) ?></td>
                                <td><span class="v-badge v-badge-blue"><?= e($user['role']) ?></span></td>
                                <td>
                                    <span class="v-badge <?= $user['actif'] ? 'v-badge-green' : 'v-badge-gray' ?>">
                                        <?= $user['actif'] ? 'Actif' : 'Désactivé' ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="td-actions">
                                        <a class="action-btn" href="<?= BASE_URL ?>/admin/users/<?= (int) $user['id'] ?>" title="Détail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a class="action-btn" href="<?= BASE_URL ?>/admin/users/showForm/<?= (int) $user['id'] ?>" title="Modifier">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <?php if ($user['actif']): ?>
                                            <a class="action-btn del" href="<?= BASE_URL ?>/admin/users/deactivate/<?= (int) $user['id'] ?>" title="Désactiver">
                                                <i class="bi bi-person-slash"></i>
                                            </a>
                                        <?php else: ?>
                                            <a class="action-btn" href="<?= BASE_URL ?>/admin/users/activate/<?= (int) $user['id'] ?>" title="Activer">
                                                <i class="bi bi-person-check"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$users): ?>
                            <tr><td colspan="6" class="text-center text-muted py-4">Aucun utilisateur trouvé.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex align-items-center justify-content-between px-3 py-3 border-top flex-wrap gap-2">
                <span class="small text-muted">Page <?= (int) $page ?> sur <?= max(1, (int) $totalPages) ?></span>
                <nav aria-label="Pagination des utilisateurs">
                    <ul class="pagination pagination-sm mb-0">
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
            </div>
        </div>
    </main>
    <script src="<?= BASE_URL ?>/public/assets/js/sort.js"></script>
</body>
</html>
