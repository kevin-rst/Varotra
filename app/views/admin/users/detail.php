<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détail utilisateur</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include_once __DIR__ . '/../../menu/admin.php'; ?>

    <main class="container mt-5">
        <h1 class="text-center">Détail de l’utilisateur</h1>
        <div class="card mt-4">
            <div class="card-body">
                <h2 class="h5 card-title"><?= e($user['nom']) ?></h2>
                <p class="card-text"><strong>Email :</strong> <?= e($user['email']) ?></p>
                <p class="card-text"><strong>Rôle :</strong> <?= e($user['role']) ?></p>
                <p class="card-text">
                    <strong>Statut :</strong>
                    <span class="badge bg-<?= $user['actif'] ? 'success' : 'secondary' ?>">
                        <?= $user['actif'] ? 'Actif' : 'Désactivé' ?>
                    </span>
                </p>
                <a class="btn btn-primary" href="<?= BASE_URL ?>/admin/users/showForm/<?= (int) $user['id'] ?>">Modifier</a>
                <?php if ($user['actif']): ?>
                    <a class="btn btn-outline-danger" href="<?= BASE_URL ?>/admin/users/deactivate/<?= (int) $user['id'] ?>">Désactiver</a>
                <?php else: ?>
                    <a class="btn btn-outline-success" href="<?= BASE_URL ?>/admin/users/activate/<?= (int) $user['id'] ?>">Activer</a>
                <?php endif; ?>
                <a class="btn btn-secondary" href="<?= BASE_URL ?>/admin/users">Retour à la liste</a>
            </div>
        </div>
    </main>
</body>
</html>
