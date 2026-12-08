<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commande - Formulaire</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include_once __DIR__ . '/../../menu/gestionnaire.php'; ?>

    <div class="container mt-5">
        <h1 class="text-center"><?= $values['id'] ? 'Modifier la commande' : 'Ajouter une commande' ?></h1>

        <form method="POST" action="<?= BASE_URL ?>/gestionnaire/commands" id="order-form" data-role-prefix="gestionnaire">
            <input type="hidden" name="id" value="<?= e($values['id']) ?>">

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="customer_id" class="form-label">Client</label>
                    <select class="form-select <?= cls_invalid($errors, 'customer_id') ?>" id="customer_id" name="customer_id" required>
                        <option value="">Sélectionnez un client</option>
                        <?php foreach ($customers as $customer): ?>
                            <option value="<?= e($customer['id']) ?>" <?= (string) $values['customer_id'] === (string) $customer['id'] ? 'selected' : '' ?>>
                                <?= e($customer['nom']) ?> (ID: <?= e($customer['id']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback"><?= e($errors['customer_id'] ?? '') ?></div>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="date_commande" class="form-label">Date de commande</label>
                    <input type="datetime-local" class="form-control <?= cls_invalid($errors, 'date_commande') ?>" id="date_commande" name="date_commande" value="<?= e($values['date_commande']) ?>" required>
                    <div class="invalid-feedback"><?= e($errors['date_commande'] ?? '') ?></div>
                </div>
            </div>

            <h4 class="mt-3">Lignes de commande</h4>
            <?php if (!empty($errors['lines'])): ?>
                <div class="alert alert-danger py-2"><?= e($errors['lines']) ?></div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-bordered" id="order-lines-table">
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th style="width: 120px;">Quantité</th>
                            <th style="width: 160px;">Prix unitaire</th>
                            <th style="width: 160px;">Sous-total</th>
                            <th style="width: 120px;">Action</th>
                        </tr>
                    </thead>
                    <tbody id="order-lines-body">
                        <?php if (empty($lineValues)): ?>
                            <?php $lineValues = [['product_id' => '', 'quantite' => '', 'prix_unitaire' => '', 'sous_total' => '']]; ?>
                        <?php endif; ?>

                        <?php foreach ($lineValues as $index => $line): ?>
                            <?php $lineErr = $lineErrors[$index] ?? ['product_id' => '', 'quantite' => '']; ?>
                            <tr data-line-row>
                                <td>
                                    <select class="form-select js-product <?= $lineErr['product_id'] ? 'is-invalid' : '' ?>" name="lines[<?= (int) $index ?>][product_id]" required>
                                        <option value="">Sélectionnez un produit</option>
                                        <?php foreach ($products as $product): ?>
                                            <option value="<?= e($product['id']) ?>"
                                                    data-price="<?= e($product['prix_unitaire']) ?>"
                                                    data-stock="<?= e($product['stock']) ?>"
                                                    <?= (string) ($line['product_id'] ?? '') === (string) $product['id'] ? 'selected' : '' ?>>
                                                <?= e($product['nom']) ?> (Stock: <?= e($product['stock']) ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <?php if (!empty($lineErr['product_id'])): ?>
                                        <div class="invalid-feedback d-block"><?= e($lineErr['product_id']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <input type="number" min="1" class="form-control js-qty <?= $lineErr['quantite'] ? 'is-invalid' : '' ?>" name="lines[<?= (int) $index ?>][quantite]" value="<?= e($line['quantite'] ?? '') ?>" required>
                                    <?php if (!empty($lineErr['quantite'])): ?>
                                        <div class="invalid-feedback d-block"><?= e($lineErr['quantite']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="js-price">0.00</span> Ar
                                </td>
                                <td>
                                    <span class="js-subtotal">0.00</span> Ar
                                </td>
                                <td>
                                    <button type="button" class="btn btn-outline-danger btn-sm js-remove-line">Supprimer</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <button type="button" class="btn btn-outline-primary" id="add-line-btn">Ajouter une ligne</button>

            <div class="mt-3">
                <strong>Montant total :</strong>
                <span id="montant-total-display"><?= e(number_format((float) ($values['montant_total'] ?? 0), 2, '.', '')) ?></span> Ar
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><?= $values['id'] ? 'Mettre à jour' : 'Enregistrer' ?></button>
                <a href="<?= BASE_URL ?>/gestionnaire/commands" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>

    <template id="order-line-template">
        <tr data-line-row>
            <td>
                <select class="form-select js-product" required>
                    <option value="">Sélectionnez un produit</option>
                    <?php foreach ($products as $product): ?>
                        <option value="<?= e($product['id']) ?>" data-price="<?= e($product['prix_unitaire']) ?>" data-stock="<?= e($product['stock']) ?>">
                            <?= e($product['nom']) ?> (Stock: <?= e($product['stock']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </td>
            <td>
                <input type="number" min="1" class="form-control js-qty" required>
            </td>
            <td><span class="js-price">0.00</span> Ar</td>
            <td><span class="js-subtotal">0.00</span> Ar</td>
            <td><button type="button" class="btn btn-outline-danger btn-sm js-remove-line">Supprimer</button></td>
        </tr>
    </template>

    <script src="<?= BASE_URL ?>/public/assets/js/order-form.js"></script>
</body>
</html>
