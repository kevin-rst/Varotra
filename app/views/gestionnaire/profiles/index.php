<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include_once __DIR__ . '/../../menu/gestionnaire.php'; ?>
    
    <div class="container mt-5">
        <h1 class="text-center">Profil</h1>
        <p class="text-center">Nom: <?= htmlspecialchars($utilisateur['nom']) ?></p>
        <p class="text-center">Email: <?= htmlspecialchars($utilisateur['email']) ?></p>
        <p class="text-center">Compte: <span class="badge bg-<?= $utilisateur['actif'] ? 'success' : 'danger' ?>"><?= htmlspecialchars($utilisateur['actif'] ? 'Actif' : 'Inactif') ?></span></p>

        <div>
            <a href="<?= BASE_URL ?>/gestionnaire/profile/showForm/<?= $utilisateur['id'] ?>"><button class="btn btn-primary">Modifier le profil</button></a>
            <a href="<?= BASE_URL ?>/gestionnaire/profile/showMdpForm/<?= $utilisateur['id'] ?>" class="btn btn-secondary">Modifier le mot de passe</a>
        </div>
    </div>
</body>
</html>