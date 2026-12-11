<?php
require_once __DIR__ . '/../../utils/utils.php';
$flashSuccess = getFlash('success');
$flashError = getFlash('error');
$presence = getPresenceStatus();
?>
<aside class="sidebar" id="appSidebar">
    <a href="<?= BASE_URL ?>/visiteur" class="sidebar-brand">
        <div class="logo-icon">
            <i class="bi bi-shop"></i>
        </div>
        <div>
            <div class="brand-name">Varotra</div>
            <div class="brand-sub">Catalogue public</div>
        </div>
    </a>

    <div class="sidebar-section">Navigation</div>
    <nav class="sidebar-nav">
        <a href="<?= BASE_URL ?>/visiteur" class="nav-item">
            <i class="bi bi-house"></i>
            <span>Accueil</span>
        </a>
        <a href="<?= BASE_URL ?>/visiteur/products" class="nav-item">
            <i class="bi bi-box-seam"></i>
            <span>Produits</span>
        </a>
    </nav>

    <div class="sidebar-section">Accès</div>
    <nav class="sidebar-nav">
        <a href="<?= BASE_URL ?>/login" class="nav-item">
            <i class="bi bi-box-arrow-in-right"></i>
            <span>Se connecter</span>
        </a>
        <a href="<?= BASE_URL ?>/register" class="nav-item">
            <i class="bi bi-person-plus"></i>
            <span>S'inscrire</span>
        </a>
    </nav>

    <div class="sidebar-bottom">
        <a href="<?= BASE_URL ?>/login" class="user-row">
            <div class="avatar"><i class="bi bi-person"></i></div>
            <div class="user-info">
                <div class="name">Visiteur</div>
                <div class="role">Accès public</div>
            </div>
        </a>
    </div>
</aside>
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<header class="topbar">
    <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Menu">
        <i class="bi bi-list fs-5"></i>
    </button>
    <div class="topbar-title">Varotra — Catalogue</div>
    <div class="topbar-actions">
        <span class="v-badge <?= e($presence['class']) ?>"><?= e($presence['label']) ?></span>
        <a href="<?= BASE_URL ?>/login" class="btn btn-sm btn-primary">
            <i class="bi bi-box-arrow-in-right"></i>
            <span>Se connecter</span>
        </a>
    </div>
</header>

<?php if ($flashSuccess): ?>
    <div class="app-flash">
        <div class="alert alert-success d-flex align-items-center gap-2 mb-0" role="alert">
            <i class="bi bi-check-circle-fill"></i>
            <span><?= e($flashSuccess) ?></span>
        </div>
    </div>
<?php elseif ($flashError): ?>
    <div class="app-flash">
        <div class="alert alert-danger d-flex align-items-center gap-2 mb-0" role="alert">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span><?= e($flashError) ?></span>
        </div>
    </div>
<?php endif; ?>

<script src="<?= BASE_URL ?>/public/assets/js/varotra.js"></script>
