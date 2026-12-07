<?php 
require_once __DIR__ . '/../../utils/utils.php';
?>

<header>
    <nav>
        <a href="<?= BASE_URL ?>/gestionnaire"><button>Accueil</button></a>
        <a href="<?= BASE_URL ?>/gestionnaire/dashboard"><button>Dashboard</button></a>
        <a href="<?= BASE_URL ?>/gestionnaire/products"><button>Produits</button></a>
        <a href="<?= BASE_URL ?>/gestionnaire/clients"><button>Clients</button></a>
        <a href="<?= BASE_URL ?>/gestionnaire/commands"><button>Commandes</button></a>
        <a href="<?= BASE_URL ?>/gestionnaire/profile"><button>Profil</button></a>
        <a href="<?= BASE_URL ?>/logout"><button>Déconnexion</button></a>
    </nav>
</header>