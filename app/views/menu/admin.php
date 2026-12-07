<?php 
require_once __DIR__ . '/../../utils/utils.php';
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
</header>