<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>   
</head>
<body>
    <?php include_once __DIR__ . '/../menu/utilisateur.php'; ?>

    <main class="container mt-5">
        <h1 class="text-center">Bienvenue sur le site de Varotra</h1>
        <p class="text-center">Vous êtes actuellement connecté en tant qu'utilisateur.</p>
    </main>
</body>
</html>