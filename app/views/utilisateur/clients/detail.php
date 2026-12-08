<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client - Detail</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include_once __DIR__ . '/../../menu/utilisateur.php'; ?>

    <div class="container mt-5">
        <h1 class="text-center">Détails du client</h1>
        <div class="card mt-4">
            <div class="card-body">
                <h5 class="card-title"><?= e($client['nom']) ?></h5>
                <p class="card-text"><strong>Email:</strong> <?= e($client['email']) ?></p>
                <p class="card-text"><strong>Téléphone:</strong> <?= e($client['telephone']) ?></p>
                <p class="card-text"><strong>Adresse:</strong> <?= e($client['adresse']) ?></p>
                <p class="card-text"><strong>Statut:</strong> <?= $client['actif'] ? 'Actif' : 'Inactif' ?></p>

                <div>
                    <a href="<?= BASE_URL ?>/utilisateur/clients/showForm/<?= e($client['id']) ?>"><button>Modifier</button></a>
                    <?php if ($client['actif']): ?>
                        <a href="<?= BASE_URL ?>/utilisateur/clients/deactivate/<?= $client['id'] ?>">Désactiver</a>
                    <?php else: ?>
                        <a href="<?= BASE_URL ?>/utilisateur/clients/activate/<?= $client['id'] ?>">Activer</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card-footer">
                <a href="<?= BASE_URL ?>/utilisateur/clients" class="btn btn-secondary">Retour à la liste</a>
            </div>
        </div>
    </div>
</body>
</html>