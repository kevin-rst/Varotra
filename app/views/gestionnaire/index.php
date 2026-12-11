<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil — Gestionnaire | Varotra</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/varotra.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include_once __DIR__ . '/../menu/gestionnaire.php'; ?>

    <main>
        <div class="page-header">
            <div>
                <h1><?= e(t('title_gestionnaire_home')) ?></h1>
                <div class="page-breadcrumb">Varotra / <span>Accueil</span></div>
            </div>
        </div>

        <div class="v-card mb-4">
            <div class="d-flex align-items-center gap-3 flex-wrap">
                <div class="kpi-icon bg-teal-soft" style="width:48px;height:48px;font-size:22px;">
                    <i class="bi bi-shop"></i>
                </div>
                <div>
                    <h2 class="h5 fw-bold mb-1">Bienvenue sur le site de Varotra</h2>
                    <p class="text-muted mb-0">Vous êtes actuellement connecté en tant que gestionnaire.</p>
                </div>
            </div>
        </div>

        <div class="quick-actions-grid">
            <a href="<?= BASE_URL ?>/gestionnaire/dashboard" class="quick-link-card">
                <div class="kpi-icon bg-teal-soft"><i class="bi bi-speedometer2"></i></div>
                <div>
                    <div class="ql-title">Dashboard</div>
                    <div class="ql-desc">Indicateurs et ventes</div>
                </div>
            </a>
            <a href="<?= BASE_URL ?>/gestionnaire/products" class="quick-link-card">
                <div class="kpi-icon bg-blue-soft"><i class="bi bi-box-seam"></i></div>
                <div>
                    <div class="ql-title">Produits</div>
                    <div class="ql-desc">Catalogue et stocks</div>
                </div>
            </a>
            <a href="<?= BASE_URL ?>/gestionnaire/clients" class="quick-link-card">
                <div class="kpi-icon bg-green-soft"><i class="bi bi-people"></i></div>
                <div>
                    <div class="ql-title">Clients</div>
                    <div class="ql-desc">Portefeuille clients</div>
                </div>
            </a>
            <a href="<?= BASE_URL ?>/gestionnaire/commands" class="quick-link-card">
                <div class="kpi-icon bg-amber-soft"><i class="bi bi-receipt"></i></div>
                <div>
                    <div class="ql-title">Commandes</div>
                    <div class="ql-desc">Suivi des commandes</div>
                </div>
            </a>
        </div>
    </main>
</body>
</html>
