<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détail commande — Varotra</title>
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
                <h1><?= e(t('title_commands_detail')) ?><?= e($order['id']) ?></h1>
                <div class="page-breadcrumb">Accueil / Commandes / <span>Commande #<?= e($order['id']) ?></span></div>
            </div>
            <div class="d-flex gap-2">
                <?php if (!empty($canEdit) && $order['can_be_edited']): ?>
                    <a href="<?= BASE_URL ?>/gestionnaire/commands/showForm/<?= e($order['id']) ?>" class="btn btn-primary btn-sm">
                        <i class="bi bi-pencil"></i>
                        Modifier
                    </a>
                <?php endif; ?>
                <?php if (!empty($canEdit) && $order['most_recent_history'] && $order['most_recent_history']['status'] === 'Creee'): ?>
                    <a href="<?= BASE_URL ?>/gestionnaire/commands/cancel/<?= e($order['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir annuler cette commande ?');">
                        <i class="bi bi-x-circle"></i>
                        Annuler
                    </a>
                    <a href="<?= BASE_URL ?>/gestionnaire/commands/validate/<?= e($order['id']) ?>" class="btn btn-success btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir valider cette commande ?');">
                        <i class="bi bi-check-circle"></i>
                        Valider
                    </a>
                <?php endif; ?>
                <a href="<?= BASE_URL ?>/gestionnaire/commands" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i>
                    Retour à la liste
                </a>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="v-card h-100">
                    <div class="form-section-title">
                        <i class="bi bi-receipt"></i>
                        Informations de la commande
                    </div>
                    <div class="detail-list" style="grid-template-columns: 1fr;">
                        <div class="detail-item">
                            <div class="detail-item-label">Date</div>
                            <div class="detail-item-value"><?= e($order['date_commande']) ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-item-label">Date de livraison prévue</div>
                            <div class="detail-item-value">
                                <?php if (!empty($order['date_livraison_prevue'])): ?>
                                    <?= e($order['date_livraison_prevue']) ?>
                                    <?php
                                    $statut = $order['most_recent_history']['status'] ?? 'Creee';
                                    if (!in_array($statut, ['Validee', 'Annulee'], true) && strtotime($order['date_livraison_prevue']) < time()):
                                    ?>
                                        <span class="v-badge v-badge-red ms-2">En retard</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-muted">Non définie</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-item-label">Montant total</div>
                            <div class="detail-item-value text-primary fs-5"><?= e(number_format((float)$order['montant_total'], 2, '.', '')) ?> Ar</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-item-label">Statut</div>
                            <div class="detail-item-value">
                                <?php if ($order['most_recent_history']): ?>
                                    <span class="badge bg-secondary"><?= e($order['most_recent_history']['status']) ?></span>
                                <?php else: ?>
                                    <span class="text-muted">Aucun statut</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="v-card h-100">
                    <div class="form-section-title">
                        <i class="bi bi-person"></i>
                        Informations du client
                    </div>
                    <div class="detail-list">
                        <div class="detail-item">
                            <div class="detail-item-label">Nom</div>
                            <div class="detail-item-value"><?= e($order['customer_nom']) ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-item-label">Email</div>
                            <div class="detail-item-value"><?= e($order['customer_email']) ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-item-label">Téléphone</div>
                            <div class="detail-item-value"><?= e($order['customer_telephone']) ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-item-label">Adresse</div>
                            <div class="detail-item-value"><?= e($order['customer_adresse']) ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-card">
            <div class="px-4 py-3 border-bottom">
                <h2 class="v-card-title">
                    <i class="bi bi-list-ul text-primary"></i>
                    Lignes de commande
                </h2>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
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
                                <td colspan="5" class="text-center text-muted py-4">Aucune ligne de commande</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($orderLines as $line): ?>
                                <tr>
                                    <td class="text-muted">#<?= e($line['id']) ?></td>
                                    <td class="fw-semibold"><?= e($line['product_nom']) ?></td>
                                    <td><span class="v-badge v-badge-blue"><?= e($line['quantite']) ?></span></td>
                                    <td><?= e(number_format((float)$line['prix_unitaire'], 2, '.', '')) ?> Ar</td>
                                    <td class="fw-semibold"><?= e(number_format((float)$line['sous_total'], 2, '.', '')) ?> Ar</td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="table-card mt-4 mb-4">
            <div class="px-4 py-3 border-bottom">
                <h2 class="v-card-title">
                    <i class="bi bi-clock-history text-primary"></i>
                    Historique des statuts
                </h2>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Statut</th>
                            <th>Date</th>
                            <th>Utilisateur</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($orderHistory)): ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">Aucun historique de statut</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($orderHistory as $history): ?>
                                <tr>
                                    <td><span class="badge bg-secondary"><?= e($history['status']) ?></span></td>
                                    <td><?= e($history['date_status']) ?></td>
                                    <td><?= e($history['user_name']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
