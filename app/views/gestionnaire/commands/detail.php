<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commande - Détail</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include_once __DIR__ . '/../../menu/gestionnaire.php'; ?>

    <div class="container mt-5">
        <h1 class="text-center">Détails de la commande n°<?= e($order['id']) ?></h1>

        <div class="card mt-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h5 class="card-title">Informations de la commande</h5>
                        <p><strong>Date :</strong> <?= e($order['date_commande']) ?></p>
                        <p><strong>Montant total :</strong> <?= e(number_format((float)$order['montant_total'], 2, '.', '')) ?> Ar</p>
                    </div>
                    <div class="col-md-6">
                        <h5 class="card-title">Informations du client</h5>
                        <p><strong>Nom :</strong> <?= e($order['customer_nom']) ?></p>
                        <p><strong>Email :</strong> <?= e($order['customer_email']) ?></p>
                        <p><strong>Téléphone :</strong> <?= e($order['customer_telephone']) ?></p>
                        <p><strong>Adresse :</strong> <?= e($order['customer_adresse']) ?></p>
                    </div>
                </div>

                <h5 class="mt-4">Lignes de commande</h5>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Produit</th>
                            <th>Quantité</th>
                            <th>Prix unitaire</th>
                            <th>Sous-total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($orderLines)): ?>
                            <tr>
                                <td colspan="5" class="text-center">Aucune ligne de commande</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($orderLines as $line): ?>
                                <tr>
                                    <td><?= e($line['id']) ?></td>
                                    <td><?= e($line['product_nom']) ?></td>
                                    <td><?= e($line['quantite']) ?></td>
                                    <td><?= e(number_format((float)$line['prix_unitaire'], 2, '.', '')) ?> Ar</td>
                                    <td><?= e(number_format((float)$line['sous_total'], 2, '.', '')) ?> Ar</td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>

                <?php if (!empty($canEdit)): ?>
                    <a href="<?= BASE_URL ?>/gestionnaire/commands/showForm/<?= e($order['id']) ?>" class="btn btn-primary">Modifier</a>
                <?php endif; ?>
            </div>
            <div class="card-footer">
                <a href="<?= BASE_URL ?>/gestionnaire/commands" class="btn btn-secondary">Retour à la liste</a>
            </div>
        </div>
    </div>
</body>
</html>
