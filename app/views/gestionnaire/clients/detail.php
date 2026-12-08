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
    <?php include_once __DIR__ . '/../../menu/gestionnaire.php'; ?>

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
                    <a href="<?= BASE_URL ?>/gestionnaire/clients/showForm/<?= e($client['id']) ?>"><button>Modifier</button></a>
                    <?php if ($client['actif']): ?>
                        <a href="<?= BASE_URL ?>/gestionnaire/clients/deactivate/<?= $client['id'] ?>">Désactiver</a>
                    <?php else: ?>
                        <a href="<?= BASE_URL ?>/gestionnaire/clients/activate/<?= $client['id'] ?>">Activer</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card-footer">
                <a href="<?= BASE_URL ?>/gestionnaire/clients" class="btn btn-secondary">Retour à la liste</a>
            </div>

            <?php if (!empty($orderCollections)): ?>
                <div class="card-body">
                    <h5 class="card-title">Historique des commandes</h5>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Date</th>
                                <th>Montant total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orderCollections as $order): ?>
                                <tr>
                                    <td><?= e($order['id']) ?></td>
                                    <td><?= e($order['date_commande']) ?></td>
                                    <td><?= e($order['montant_total']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="card-body">
                    <p class="card-text">Aucune commande enregistrée pour ce client.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>