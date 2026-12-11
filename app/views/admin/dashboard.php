<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard administrateur — Varotra</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/varotra.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include_once __DIR__ . '/../menu/admin.php'; ?>

    <main>
        <div class="page-header">
            <div>
                <h1><?= e(t('title_admin_dashboard')) ?></h1>
                <div class="page-breadcrumb">Accueil / <span>Dashboard</span></div>
            </div>
            <a href="<?= BASE_URL ?>/admin/users" class="btn btn-primary btn-sm">
                <i class="bi bi-people"></i>
                Gérer les utilisateurs
            </a>
        </div>

        <div class="kpi-grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
            <div class="kpi-card">
                <div class="kpi-header">
                    <div class="kpi-label">Utilisateurs</div>
                    <div class="kpi-icon bg-teal-soft">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
                <div class="kpi-value"><?= (int) $totalUsers ?></div>
                <div class="kpi-sub">Tous les comptes utilisateurs</div>
            </div>

            <div class="kpi-card">
                <div class="kpi-header">
                    <div class="kpi-label">Comptes actifs</div>
                    <div class="kpi-icon bg-green-soft">
                        <i class="bi bi-person-check"></i>
                    </div>
                </div>
                <div class="kpi-value"><?= (int) $activeUsers ?></div>
                <div class="kpi-sub">Comptes autorisés</div>
            </div>

            <div class="kpi-card">
                <div class="kpi-header">
                    <div class="kpi-label">Comptes désactivés</div>
                    <div class="kpi-icon bg-red-soft">
                        <i class="bi bi-person-slash"></i>
                    </div>
                </div>
                <div class="kpi-value"><?= (int) $inactiveUsers ?></div>
                <div class="kpi-sub">Comptes suspendus</div>
            </div>
        </div>

        <div class="v-card">
            <div class="v-card-header">
                <h2 class="v-card-title">
                    <i class="bi bi-diagram-3 text-primary"></i>
                    Répartition par rôle
                </h2>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Rôle</th>
                            <th>Total</th>
                            <th>Actifs</th>
                            <th>Désactivés</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($roleStatistics as $role): ?>
                            <tr>
                                <td class="fw-semibold"><?= htmlspecialchars($role['role']) ?></td>
                                <td><span class="v-badge v-badge-teal"><?= (int) $role['total'] ?></span></td>
                                <td><span class="v-badge v-badge-green"><?= (int) $role['actifs'] ?></span></td>
                                <td><span class="v-badge v-badge-red"><?= (int) $role['inactifs'] ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$roleStatistics): ?>
                            <tr><td colspan="4" class="text-muted text-center py-4">Aucun rôle à afficher.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
