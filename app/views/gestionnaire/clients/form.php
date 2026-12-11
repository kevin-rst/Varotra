<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire client — Varotra</title>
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
                <h1><?= e(t(!empty($values['id']) ? 'title_clients_edit' : 'title_clients_add')) ?></h1>
                <div class="page-breadcrumb">Accueil / Clients / <span><?= !empty($values['id']) ? 'Modifier' : 'Nouveau' ?></span></div>
            </div>
            <a href="<?= BASE_URL ?>/gestionnaire/clients" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i>
                Retour à la liste
            </a>
        </div>

        <div class="form-card">
            <div class="form-section-title">
                <i class="bi bi-person-lines-fill"></i>
                Coordonnées du client
            </div>

            <form method="POST" action="<?= BASE_URL ?>/gestionnaire/clients">
                <input type="hidden" name="id" value="<?= e($values['id']) ?>">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nom" class="form-label">Nom</label>
                        <input type="text" class="form-control <?= cls_invalid($errors, 'nom') ?>" id="nom" name="nom" value="<?= e($values['nom']) ?>" required>
                        <div class="invalid-feedback"><?= e($errors['nom'] ?? '') ?></div>
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control <?= cls_invalid($errors, 'email') ?>" id="email" name="email" value="<?= e($values['email']) ?>" required>
                        <div class="invalid-feedback"><?= e($errors['email'] ?? '') ?></div>
                    </div>
                    <div class="col-md-6">
                        <label for="telephone" class="form-label">Téléphone</label>
                        <input type="text" class="form-control <?= cls_invalid($errors, 'telephone') ?>" id="telephone" name="telephone" value="<?= e($values['telephone']) ?>" required>
                        <div class="invalid-feedback"><?= e($errors['telephone'] ?? '') ?></div>
                    </div>
                    <div class="col-md-6">
                        <label for="adresse" class="form-label">Adresse</label>
                        <input type="text" class="form-control <?= cls_invalid($errors, 'adresse') ?>" id="adresse" name="adresse" value="<?= e($values['adresse']) ?>" required>
                        <div class="invalid-feedback"><?= e($errors['adresse'] ?? '') ?></div>
                    </div>
                </div>

                <div class="form-footer">
                    <a href="<?= BASE_URL ?>/gestionnaire/clients" class="btn btn-outline-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i>
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
