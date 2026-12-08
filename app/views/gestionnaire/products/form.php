<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= !empty($values['id']) ? 'Modifier un produit' : 'Ajouter un produit' ?> — Varotra</title>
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
                <h1><?= !empty($values['id']) ? 'Modifier le produit' : 'Ajouter un nouveau produit' ?></h1>
                <div class="page-breadcrumb">Accueil / Produits / <span><?= !empty($values['id']) ? 'Modifier' : 'Nouveau' ?></span></div>
            </div>
            <a href="<?= BASE_URL ?>/gestionnaire/products" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i>
                Retour à la liste
            </a>
        </div>

        <div class="form-card">
            <?php if (!empty($success)): ?>
                <div class="alert alert-success d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Le produit a été ajouté avec succès</span>
                </div>
            <?php endif; ?>

            <div class="form-section-title">
                <i class="bi bi-box-seam"></i>
                Informations produit
            </div>

            <form action="<?= BASE_URL ?>/gestionnaire/products" method="POST">
                <input type="hidden" name="id" value="<?= e($values['id']) ?>">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nom" class="form-label">Nom</label>
                        <input type="text" class="form-control <?= cls_invalid($errors, 'nom') ?>" id="nom" name="nom" value="<?= e($values['nom']) ?>" required>
                        <div class="invalid-feedback"><?= e($errors['nom'] ?? '') ?></div>
                    </div>

                    <div class="col-md-6">
                        <label for="category_id" class="form-label">Catégorie</label>
                        <select class="form-select <?= cls_invalid($errors, 'category_id') ?>" id="category_id" name="category_id" required>
                            <option value="">Sélectionnez une catégorie</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= e($category['id']) ?>" <?= $values['category_id'] == $category['id'] ? 'selected' : '' ?>>
                                    <?= e($category['libelle']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback"><?= e($errors['category_id'] ?? '') ?></div>
                    </div>

                    <div class="col-md-6">
                        <label for="prix_unitaire" class="form-label">Prix unitaire</label>
                        <input type="number" step="0.01" class="form-control <?= cls_invalid($errors, 'prix_unitaire') ?>" id="prix_unitaire" name="prix_unitaire" value="<?= e($values['prix_unitaire']) ?>" required>
                        <div class="invalid-feedback"><?= e($errors['prix_unitaire'] ?? '') ?></div>
                    </div>

                    <?php if ($values['id']): ?>
                        <div class="col-md-6">
                            <label for="stock" class="form-label">Stock</label>
                            <input type="number" class="form-control <?= cls_invalid($errors, 'stock') ?>" id="stock" name="stock" value="<?= e($values['stock']) ?>" required>
                            <div class="invalid-feedback"><?= e($errors['stock'] ?? '') ?></div>
                        </div>
                    <?php endif; ?>

                    <div class="col-12">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control <?= cls_invalid($errors, 'description') ?>" id="description" name="description" rows="3" required><?= e($values['description']) ?></textarea>
                        <div class="invalid-feedback"><?= e($errors['description'] ?? '') ?></div>
                    </div>
                </div>

                <div class="form-footer">
                    <a href="<?= BASE_URL ?>/gestionnaire/products" class="btn btn-outline-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i>
                        <?= !empty($values['id']) ? 'Enregistrer' : 'Ajouter le produit' ?>
                    </button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
