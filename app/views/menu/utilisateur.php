<?php 
require_once __DIR__ . '/../../utils/utils.php';
?>

<header>
    <nav>
        <a href="<?= BASE_URL ?>/utilisateur"><button>Accueil</button></a>
        <a href="<?= BASE_URL ?>/utilisateur/products"><button>Produits</button></a>
        <a href="<?= BASE_URL ?>/utilisateur/clients"><button>Clients</button></a>
        <a href="<?= BASE_URL ?>/utilisateur/commandes"><button>Commandes</button></a>
        <a href="<?= BASE_URL ?>/utilisateur/profile"><button>Profil</button></a>
        <a href="<?= BASE_URL ?>/logout"><button>Déconnexion</button></a>
    </nav>
</header>