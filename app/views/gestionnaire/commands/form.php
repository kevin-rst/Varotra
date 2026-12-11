<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $values['id'] ? 'Modifier la commande' : 'Ajouter une commande' ?> — Varotra</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/varotra.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include_once __DIR__ . '/../../menu/gestionnaire.php'; ?>

    <main>
        <div class="page-header">
            <div>
                <h1><?= e(t($values['id'] ? 'title_commands_edit' : 'title_commands_add')) ?></h1>
                <div class="page-breadcrumb">Accueil / Commandes / <span><?= $values['id'] ? 'Modifier' : 'Nouvelle' ?></span></div>
            </div>
            <a href="<?= BASE_URL ?>/gestionnaire/commands" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i>
                Retour à la liste
            </a>
        </div>

        <form method="POST" action="<?= BASE_URL ?>/gestionnaire/commands" id="order-form" data-role-prefix="gestionnaire">
            <input type="hidden" name="id" value="<?= e($values['id']) ?>">

            <div class="form-card mb-4">
                <div class="form-section-title">
                    <i class="bi bi-receipt"></i>
                    Informations générales
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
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

                    <div class="col-md-6">
                        <label for="date_commande" class="form-label">Date de commande</label>
                        <input type="datetime-local" class="form-control <?= cls_invalid($errors, 'date_commande') ?>" id="date_commande" name="date_commande" value="<?= e($values['date_commande']) ?>" required>
                        <div class="invalid-feedback"><?= e($errors['date_commande'] ?? '') ?></div>
                    </div>

                    <div class="col-md-6">
                        <label for="date_livraison_prevue" class="form-label">Date de livraison prévue</label>
                        <input type="datetime-local" class="form-control <?= cls_invalid($errors, 'date_livraison_prevue') ?>" id="date_livraison_prevue" name="date_livraison_prevue" value="<?= e($values['date_livraison_prevue'] ?? '') ?>">
                        <div class="invalid-feedback"><?= e($errors['date_livraison_prevue'] ?? '') ?></div>
                    </div>
                </div>
            </div>

            <div class="form-card">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                    <div class="form-section-title mb-0 border-0 pb-0">
                        <i class="bi bi-list-check"></i>
                        Lignes de commande
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-sm" id="add-line-btn">
                        <i class="bi bi-plus-lg"></i>
                        Ajouter une ligne
                    </button>
                </div>

                <?php if (!empty($errors['lines'])): ?>
                    <div class="alert alert-danger py-2"><?= e($errors['lines']) ?></div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle" id="order-lines-table">
                        <thead class="table-light">
                            <tr>
                                <th>Produit</th>
                                <th style="width: 130px;">Quantité</th>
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
                                    <td class="fw-semibold">
                                        <span class="js-subtotal">0.00</span> Ar
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-outline-danger btn-sm js-remove-line">
                                            <i class="bi bi-trash"></i>
                                            Supprimer
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end align-items-center gap-2 mt-3 p-3 rounded-3 bg-light border">
                    <span class="text-muted fw-semibold">Montant total :</span>
                    <span class="fs-5 fw-bold text-primary">
                        <span id="montant-total-display"><?= e(number_format((float) ($values['montant_total'] ?? 0), 2, '.', '')) ?></span> Ar
                    </span>
                </div>

                <div class="form-footer">
                    <a href="<?= BASE_URL ?>/gestionnaire/commands" class="btn btn-outline-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i>
                        <?= $values['id'] ? 'Mettre à jour' : 'Enregistrer' ?>
                    </button>
                </div>
            </div>
        </form>
    </main>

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
            <td class="fw-semibold"><span class="js-subtotal">0.00</span> Ar</td>
            <td>
                <button type="button" class="btn btn-outline-danger btn-sm js-remove-line">
                    <i class="bi bi-trash"></i>
                    Supprimer
                </button>
            </td>
        </tr>
    </template>

    <script src="<?= BASE_URL ?>/public/assets/js/order-form.js"></script>
</body>
</html>
