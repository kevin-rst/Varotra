<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client - Formulaire</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include_once __DIR__ . '/../../menu/gestionnaire.php'; ?>

    <div class="container mt-5">
        <h1 class="text-center">Formulaire du client</h1>
        <form method="POST" action="<?= BASE_URL ?>/gestionnaire/clients">
            <input type="hidden" name="id" value="<?= e($values['id']) ?>">

            <div class="mb-3">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" class="form-control <?= cls_invalid($errors, 'nom') ?>" id="nom" name="nom" value="<?= e($values['nom']) ?>" required>
                <div class="invalid-feedback">
                    <?= e($errors['nom'] ?? '') ?>
                </div>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control <?= cls_invalid($errors, 'email') ?>" id="email" name="email" value="<?= e($values['email']) ?>" required>
                <div class="invalid-feedback">
                    <?= e($errors['email'] ?? '') ?>
                </div>
            </div>
            <div class="mb-3">
                <label for="telephone" class="form-label">Téléphone</label>
                <input type="text" class="form-control <?= cls_invalid($errors, 'telephone') ?>" id="telephone" name="telephone" value="<?= e($values['telephone']) ?>" required>
                <div class="invalid-feedback">
                    <?= e($errors['telephone'] ?? '') ?>
                </div>
            </div>
            <div class="mb-3">
                <label for="adresse" class="form-label">Adresse</label>
                <input type="text" class="form-control <?= cls_invalid($errors, 'adresse') ?>" id="adresse" name="adresse" value="<?= e($values['adresse']) ?>" required>
                <div class="invalid-feedback">
                    <?= e($errors['adresse'] ?? '') ?>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="<?= BASE_URL ?>/gestionnaire/clients" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
</body>
</html>