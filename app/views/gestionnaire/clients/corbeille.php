<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Corbeille Clients — Varotra</title>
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
                <h1>Corbeille — Clients</h1>
                <div class="page-breadcrumb">Accueil / Corbeille / <span>Clients</span></div>
            </div>
            <a href="<?= BASE_URL ?>/gestionnaire/clients" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i>
                Retour aux clients
            </a>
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
                            <th>Supprimé le</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($customers as $customer): ?>
                            <tr>
                                <td class="fw-semibold">#<?= htmlspecialchars($customer['id']) ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($customer['nom']) ?></td>
                                <td class="text-muted"><?= htmlspecialchars($customer['email']) ?></td>
                                <td><?= htmlspecialchars($customer['telephone']) ?></td>
                                <td><?= htmlspecialchars($customer['adresse']) ?></td>
                                <td>
                                    <span class="v-badge v-badge-red"><?= htmlspecialchars($customer['deleted_at']) ?></span>
                                </td>
                                <td>
                                    <form method="post" action="<?= BASE_URL ?>/gestionnaire/corbeille/clients/restore/<?= (int) $customer['id'] ?>" class="d-inline">
                                        <button type="submit" class="btn btn-sm btn-outline-success">
                                            <i class="bi bi-arrow-counterclockwise"></i>
                                            Restaurer
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($customers)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Aucun client dans la corbeille.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
    <script src="<?= BASE_URL ?>/public/assets/js/sort.js"></script>
</body>
</html>
