<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des clients — Varotra</title>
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
                <h1><?= e(t('title_clients_list')) ?></h1>
                <div class="page-breadcrumb">Accueil / <span>Clients</span></div>
            </div>
            <a href="<?= BASE_URL ?>/gestionnaire/clients/showForm" class="btn btn-primary btn-sm">
                <i class="bi bi-person-plus"></i>
                Ajouter un client
            </a>
        </div>

        <div class="v-card mb-4">
            <form method="GET" action="<?= BASE_URL ?>/gestionnaire/clients" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="search-name" class="form-label">Nom</label>
                    <input id="search-name" class="form-control" type="text" name="search_nom" placeholder="Rechercher par nom" value="<?= isset($_GET['search_nom']) ? htmlspecialchars($_GET['search_nom']) : '' ?>">
                </div>
                <div class="col-md-3">
                    <label for="search-email" class="form-label">Email</label>
                    <input id="search-email" class="form-control" type="text" name="search_email" placeholder="Rechercher par email" value="<?= isset($_GET['search_email']) ? htmlspecialchars($_GET['search_email']) : '' ?>">
                </div>
                <div class="col-md-3">
                    <label for="search-telephone" class="form-label">Téléphone</label>
                    <input id="search-telephone" class="form-control" type="text" name="search_telephone" placeholder="Rechercher par téléphone" value="<?= isset($_GET['search_telephone']) ? htmlspecialchars($_GET['search_telephone']) : '' ?>">
                </div>
                <div class="col-md-3">
                    <label for="search-adresse" class="form-label">Adresse</label>
                    <input id="search-adresse" class="form-control" type="text" name="search_adresse" placeholder="Rechercher par adresse" value="<?= isset($_GET['search_adresse']) ? htmlspecialchars($_GET['search_adresse']) : '' ?>">
                </div>
                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-search"></i>
                        Rechercher
                    </button>
                    <a href="<?= BASE_URL ?>/gestionnaire/clients" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        Réinitialiser
                    </a>
                </div>
            </form>
        </div>

        <div class="table-card">
            <div class="table-responsive">
                <table class="table table-hover align-middle js-sortable">
                    <thead>
                        <tr>
                            <th data-type="number">ID</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Adresse</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($customers as $customer): 
                            if ( $customer['deleted_at'] == null ):?>
                            <tr>
                                <td><a href="<?= BASE_URL ?>/gestionnaire/clients/<?= htmlspecialchars($customer['id']) ?>" class="fw-semibold text-decoration-none">#<?= htmlspecialchars($customer['id']) ?></a></td>
                                <td class="fw-semibold"><?= htmlspecialchars($customer['nom']) ?></td>
                                <td class="text-muted"><?= htmlspecialchars($customer['email']) ?></td>
                                <td><?= htmlspecialchars($customer['telephone']) ?></td>
                                <td><?= htmlspecialchars($customer['adresse']) ?></td>
                                <td>
                                    <div class="td-actions">
                                        <a class="action-btn" href="<?= BASE_URL ?>/gestionnaire/clients/<?= htmlspecialchars($customer['id']) ?>" title="Détails">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a class="action-btn" href="<?= BASE_URL ?>/gestionnaire/clients/showForm/<?= $customer['id'] ?>" title="Modifier">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a class="action-btn" href="<?= BASE_URL ?>/gestionnaire/clients/delete/<?= $customer['id'] ?>" title="Supprimer">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                        <?php if ($customer['actif']): ?>
                                            <a class="action-btn del" href="<?= BASE_URL ?>/gestionnaire/clients/deactivate/<?= $customer['id'] ?>" title="Désactiver">
                                                <i class="bi bi-slash-circle"></i>
                                            </a>
                                        <?php else: ?>
                                            <a class="action-btn" href="<?= BASE_URL ?>/gestionnaire/clients/activate/<?= $customer['id'] ?>" title="Activer">
                                                <i class="bi bi-check-circle"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; endforeach; ?>
                        <?php if (empty($customers)): ?>
                            <tr><td colspan="6" class="text-center text-muted py-4">Aucun client trouvé.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex align-items-center justify-content-between px-3 py-3 border-top flex-wrap gap-2">
                <span class="small text-muted">Page <?= (int) $page ?> sur <?= max(1, (int) $totalPages) ?></span>
                <nav aria-label="Pagination des clients">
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
