<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil — Visiteur | Varotra</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/varotra.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include_once __DIR__ . '/../menu/visiteur.php'; ?>

    <main>
        <div class="page-header">
            <div>
                <h1>Accueil</h1>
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
                    <p class="text-muted mb-0">Vous êtes actuellement considéré comme un visiteur. Parcourez le catalogue ou connectez-vous.</p>
                </div>
            </div>
        </div>

        <div class="quick-actions-grid">
            <a href="<?= BASE_URL ?>/visiteur/products" class="quick-link-card">
                <div class="kpi-icon bg-teal-soft"><i class="bi bi-box-seam"></i></div>
                <div>
                    <div class="ql-title">Catalogue produits</div>
                    <div class="ql-desc">Découvrir nos produits</div>
                </div>
            </a>
            <a href="<?= BASE_URL ?>/login" class="quick-link-card">
                <div class="kpi-icon bg-blue-soft"><i class="bi bi-box-arrow-in-right"></i></div>
                <div>
                    <div class="ql-title">Se connecter</div>
                    <div class="ql-desc">Accéder à votre espace</div>
                </div>
            </a>
        </div>
    </main>
</body>
</html>
