<?php 
require_once __DIR__ . '/../../utils/utils.php';
$flashSuccess = getFlash('success');
$flashError = getFlash('error');
?>

<header>
    <nav>
        <a href="<?= BASE_URL ?>/visiteur"><button>Accueil</button></a>
        <a href="<?= BASE_URL ?>/visiteur/products"><button>Produits</button></a>
        <a href="<?= BASE_URL ?>/login"><button>Se connecter</button></a>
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