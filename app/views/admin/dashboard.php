<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard administrateur</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include_once __DIR__ . '/../menu/admin.php'; ?>

    <main class="container mt-4">
        <h1 class="mb-4">Dashboard administrateur</h1>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card h-100"><div class="card-body">
                    <h2 class="h5 card-title">Utilisateurs</h2>
                    <p class="display-6 mb-0"><?= (int) $totalUsers ?></p>
                    <small class="text-muted">Tous les comptes utilisateurs</small>
                </div></div>
            </div>
            <div class="col-md-4">
                <div class="card h-100"><div class="card-body">
                    <h2 class="h5 card-title">Comptes actifs</h2>
                    <p class="display-6 mb-0"><?= (int) $activeUsers ?></p>
                </div></div>
            </div>
            <div class="col-md-4">
                <div class="card h-100"><div class="card-body">
                    <h2 class="h5 card-title">Comptes désactivés</h2>
                    <p class="display-6 mb-0"><?= (int) $inactiveUsers ?></p>
                </div></div>
            </div>
        </div>

        <h2 class="h4">Répartition par rôle</h2>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr><th>Rôle</th><th>Total</th><th>Actifs</th><th>Désactivés</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($roleStatistics as $role): ?>
                        <tr>
                            <td><?= htmlspecialchars($role['role']) ?></td>
                            <td><?= (int) $role['total'] ?></td>
                            <td><?= (int) $role['actifs'] ?></td>
                            <td><?= (int) $role['inactifs'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$roleStatistics): ?>
                        <tr><td colspan="4">Aucun rôle à afficher.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
