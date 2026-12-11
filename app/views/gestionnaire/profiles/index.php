<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil — Varotra</title>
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
                <h1><?= e(t('title_profile')) ?></h1>
                <div class="page-breadcrumb">Accueil / <span>Profil</span></div>
            </div>
        </div>

        <div class="form-card">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar" style="width:48px;height:48px;font-size:16px;">
                        <?= e(strtoupper(substr((string) $utilisateur['nom'], 0, 2))) ?>
                    </div>
                    <div>
                        <h2 class="h5 fw-bold mb-1"><?= htmlspecialchars($utilisateur['nom']) ?></h2>
                        <span class="v-badge <?= $utilisateur['actif'] ? 'v-badge-green' : 'v-badge-red' ?>">
                            <?= htmlspecialchars($utilisateur['actif'] ? 'Actif' : 'Inactif') ?>
                        </span>
                    </div>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="<?= BASE_URL ?>/gestionnaire/profile/showForm/<?= $utilisateur['id'] ?>" class="btn btn-primary btn-sm">
                        <i class="bi bi-pencil"></i>
                        Modifier le profil
                    </a>
                    <a href="<?= BASE_URL ?>/gestionnaire/profile/showMdpForm/<?= $utilisateur['id'] ?>" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-key"></i>
                        Modifier le mot de passe
                    </a>
                </div>
            </div>

            <div class="detail-list">
                <div class="detail-item">
                    <div class="detail-item-label">Nom</div>
                    <div class="detail-item-value"><?= htmlspecialchars($utilisateur['nom']) ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-item-label">Email</div>
                    <div class="detail-item-value">
                        <?= htmlspecialchars($utilisateur['email']) ?>
                        <?php if (!empty($utilisateur['email_verified_at'])): ?>
                            <span class="v-badge v-badge-green ms-2">Vérifiée</span>
                        <?php else: ?>
                            <span class="v-badge v-badge-red ms-2">Non vérifiée</span>
                        <?php endif; ?>
                        <?php if (!empty($utilisateur['pending_email'])): ?>
                            <div class="small text-muted mt-1">
                                Nouvelle adresse en attente de confirmation : <strong><?= htmlspecialchars($utilisateur['pending_email']) ?></strong>
                            </div>
                        <?php endif; ?>
                        <?php if (empty($utilisateur['email_verified_at']) || !empty($utilisateur['pending_email'])): ?>
                            <form action="<?= BASE_URL ?>/email/resend" method="post" class="mt-2">
                                <button type="submit" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-envelope-arrow-up"></i> Renvoyer le lien de vérification
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="detail-item">
                    <div class="detail-item-label">Statut du compte</div>
                    <div class="detail-item-value"><?= htmlspecialchars($utilisateur['actif'] ? 'Actif' : 'Inactif') ?></div>
                </div>
            </div>
        </div>

        <div class="form-card mt-4">
            <div class="form-section-title">
                <i class="bi bi-translate"></i>
                <?= e(t('pref_title')) ?>
            </div>
            <p class="text-muted small mb-3"><?= e(t('pref_help')) ?></p>
            <form action="<?= BASE_URL ?>/gestionnaire/profile/preferences" method="post" class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label for="language" class="form-label"><?= e(t('pref_language_label')) ?></label>
                    <select name="language" id="language" class="form-select">
                        <?php $currentLang = $preferences['language'] ?? getUserLang(); ?>
                        <?php foreach (supportedLanguages() as $code => $label): ?>
                            <option value="<?= e($code) ?>" <?= $currentLang === $code ? 'selected' : '' ?>>
                                <?= e($label) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i>
                        <?= e(t('pref_save')) ?>
                    </button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
