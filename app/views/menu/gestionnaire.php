<?php
require_once __DIR__ . '/../../utils/utils.php';
$flashSuccess = getFlash('success');
$flashError = getFlash('error');
$userName = $_SESSION['user']['nom'] ?? 'Gestionnaire';
?>
<aside class="sidebar" id="appSidebar">
    <a href="<?= BASE_URL ?>/gestionnaire" class="sidebar-brand">
        <div class="logo-icon">
            <i class="bi bi-shop"></i>
        </div>
        <div>
            <div class="brand-name">Varotra</div>
            <div class="brand-sub"><?= e(t('brand_sub_gestionnaire')) ?></div>
        </div>
    </a>

    <div class="sidebar-section"><?= e(t('nav_section_navigation')) ?></div>
    <nav class="sidebar-nav">
        <a href="<?= BASE_URL ?>/gestionnaire" class="nav-item">
            <i class="bi bi-house"></i>
            <span><?= e(t('nav_home')) ?></span>
        </a>
        <a href="<?= BASE_URL ?>/gestionnaire/dashboard" class="nav-item">
            <i class="bi bi-speedometer2"></i>
            <span><?= e(t('nav_dashboard')) ?></span>
        </a>
    </nav>

    <div class="sidebar-section"><?= e(t('nav_section_commerce')) ?></div>
    <nav class="sidebar-nav">
        <a href="<?= BASE_URL ?>/gestionnaire/products" class="nav-item">
            <i class="bi bi-box-seam"></i>
            <span><?= e(t('nav_products')) ?></span>
        </a>
        <a href="<?= BASE_URL ?>/gestionnaire/clients" class="nav-item">
            <i class="bi bi-people"></i>
            <span><?= e(t('nav_clients')) ?></span>
        </a>
        <a href="<?= BASE_URL ?>/gestionnaire/commands" class="nav-item">
            <i class="bi bi-receipt"></i>
            <span><?= e(t('nav_commands')) ?></span>
        </a>
        <a href="#corbeilleSubmenu" class="nav-item d-flex align-items-center justify-content-between" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="corbeilleSubmenu">
            <span class="d-flex align-items-center gap-2">
                <i class="bi bi-trash3"></i>
                <span>Corbeille</span>
            </span>
            <i class="bi bi-chevron-down small"></i>
        </a>
        <div class="collapse" id="corbeilleSubmenu">
            <a href="<?= BASE_URL ?>/gestionnaire/corbeille/clients" class="nav-item ps-4">
                <i class="bi bi-people"></i>
                <span>Clients</span>
            </a>
            <a href="<?= BASE_URL ?>/gestionnaire/corbeille/products" class="nav-item ps-4">
                <i class="bi bi-box-seam"></i>
                <span>Produits</span>
            </a>
        </div>
    </nav>

    <div class="sidebar-section"><?= e(t('nav_section_account')) ?></div>
    <nav class="sidebar-nav">
        <a href="<?= BASE_URL ?>/gestionnaire/profile" class="nav-item">
            <i class="bi bi-person-circle"></i>
            <span><?= e(t('nav_profile')) ?></span>
        </a>
        <a href="<?= BASE_URL ?>/logout" class="nav-item">
            <i class="bi bi-box-arrow-right"></i>
            <span><?= e(t('nav_logout')) ?></span>
        </a>
    </nav>

    <div class="sidebar-bottom">
        <a href="<?= BASE_URL ?>/gestionnaire/profile" class="user-row">
            <div class="avatar"><?= e(strtoupper(substr((string) $userName, 0, 2))) ?></div>
            <div class="user-info">
                <div class="name"><?= e($userName) ?></div>
                <div class="role"><?= e(t('role_gestionnaire')) ?></div>
            </div>
        </a>
    </div>
</aside>
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<header class="topbar">
    <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Menu">
        <i class="bi bi-list fs-5"></i>
    </button>
    <div class="topbar-title"><?= e(t('topbar_gestionnaire')) ?></div>
    <div class="topbar-actions">
        <?php $presence = getPresenceStatus(); ?>
        <span class="v-badge <?= e($presence['class']) ?>"><?= e($presence['label']) ?></span>
        <a href="<?= BASE_URL ?>/gestionnaire/profile" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-person-circle"></i>
            <span class="d-none d-sm-inline"><?= e(t('nav_profile')) ?></span>
        </a>
        <a href="<?= BASE_URL ?>/logout" class="btn btn-sm btn-outline-danger">
            <i class="bi bi-box-arrow-right"></i>
            <span class="d-none d-sm-inline"><?= e(t('nav_logout')) ?></span>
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
