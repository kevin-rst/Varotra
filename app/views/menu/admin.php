<?php 
require_once __DIR__ . '/../../utils/utils.php';
$flashSuccess = getFlash('success');
$flashError = getFlash('error');
?>

<header>
    <nav>
        <a href="<?= BASE_URL ?>/admin"><button>Accueil</button></a>
        <a href="<?= BASE_URL ?>/admin/dashboard"><button>Dashboard</button></a>
        <a href="<?= BASE_URL ?>/admin/users"><button>Utilisateurs</button></a>
        <a href="<?= BASE_URL ?>/admin/logs"><button>Logs</button></a>
        <a href="<?= BASE_URL ?>/admin/profile"><button>Profil</button></a>
        <a href="<?= BASE_URL ?>/logout"><button>Déconnexion</button></a>
    </nav>

    <?php if ($flashSuccess): ?>
        <div class="alert alert-success" role="alert">
            <?= e($flashSuccess) ?>
        </div>
    <?php elseif ($flashError): ?>
        <div class="alert alert-danger" role="alert">
            <?= e($flashError) ?>
        </div>
    <?php endif; ?>
</header>