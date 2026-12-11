<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logs applicatifs — Varotra</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/varotra.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include_once __DIR__ . '/../menu/admin.php'; ?>

    <main>
        <div class="page-header">
            <div>
                <h1><?= e(t('title_admin_logs')) ?></h1>
                <div class="page-breadcrumb">Accueil / <span>Logs</span></div>
            </div>
            <a href="<?= BASE_URL ?>/admin/logs" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-counterclockwise"></i>
                Effacer les filtres
            </a>
        </div>

        <div class="v-card mb-4">
            <form method="GET" action="<?= BASE_URL ?>/admin/logs" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label for="keyword" class="form-label">Mot-clé</label>
                    <input id="keyword" type="text" class="form-control <?= cls_invalid($errors, 'keyword') ?>" name="keyword" value="<?= e($filters['keyword']) ?>" placeholder="Action, utilisateur, rôle...">
                    <div class="invalid-feedback"><?= e($errors['keyword']) ?></div>
                </div>

                <div class="col-md-3">
                    <label for="date_from" class="form-label">Date début</label>
                    <input id="date_from" type="datetime-local" class="form-control <?= cls_invalid($errors, 'date_from') ?>" name="date_from" value="<?= e($filters['date_from']) ?>" required>
                    <div class="invalid-feedback"><?= e($errors['date_from']) ?></div>
                </div>

                <div class="col-md-3">
                    <label for="date_to" class="form-label">Date fin</label>
                    <input id="date_to" type="datetime-local" class="form-control <?= cls_invalid($errors, 'date_to') ?>" name="date_to" value="<?= e($filters['date_to']) ?>" required>
                    <div class="invalid-feedback"><?= e($errors['date_to']) ?></div>
                </div>

                <div class="col-md-1">
                    <button type="submit" class="btn btn-primary w-100" title="Filtrer">
                        <i class="bi bi-funnel"></i>
                    </button>
                </div>
            </form>
        </div>

        <div class="v-card">
            <div class="v-card-header">
                <h2 class="v-card-title">
                    <i class="bi bi-terminal text-primary"></i>
                    Journal système
                </h2>
                <div class="d-flex align-items-center gap-2">
                    <span class="v-badge v-badge-teal"><?= (int) $totalMatching ?> ligne(s) correspondante(s)</span>
                    <span class="v-badge v-badge-gray"><?= (int) $totalLogs ?> au total</span>
                </div>
            </div>

            <div class="border rounded-3 bg-dark text-light p-3" style="font-family: monospace; font-size: 13px;">
                <?php if (!$logs): ?>
                    <div class="text-secondary">Aucun log trouvé.</div>
                <?php else: ?>
                    <?php
                        $lineNumber = (($page - 1) * 20) + 1;
                        foreach ($logs as $log):
                            $date = date('Y-m-d H:i:s', strtotime((string) $log['date_action']));
                            $actor = trim((string) ($log['user_name'] ?: $log['user_email']));
                            if ($actor === '') {
                                $actor = 'Tentative anonyme';
                            }
                            $role = trim((string) ($log['user_role'] ?: 'sécurité'));
                    ?>
                        <div class="border-bottom border-secondary py-1">
                            <span class="text-secondary me-2"><?= str_pad((string) $lineNumber, 5, ' ', STR_PAD_LEFT) ?></span>
                            <span class="text-warning">[<?= e($date) ?>]</span>
                            <span class="text-info ms-2"><?= e($actor) ?></span>
                            <span class="text-light ms-1"><?= e($role) ?></span>
                            <span class="text-light ms-2">: <?= e($log['action']) ?></span>
                        </div>
                    <?php
                            $lineNumber++;
                        endforeach;
                    ?>
                <?php endif; ?>
            </div>

            <div class="d-flex align-items-center justify-content-between px-3 py-3 border-top flex-wrap gap-2">
                <span class="small text-muted">Page <?= (int) $page ?> sur <?= (int) $totalPages ?></span>
                <nav aria-label="Pagination des logs">
                    <ul class="pagination pagination-sm mb-0">
                        <?php $previousQuery = http_build_query(array_merge($filters, ['page' => max(1, $page - 1)])); ?>
                        <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                            <a class="page-link" href="?<?= e($previousQuery) ?>">Précédent</a>
                        </li>
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <?php $pageQuery = http_build_query(array_merge($filters, ['page' => $i])); ?>
                            <li class="page-item <?= $page === $i ? 'active' : '' ?>">
                                <a class="page-link" href="?<?= e($pageQuery) ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                        <?php $nextQuery = http_build_query(array_merge($filters, ['page' => min($totalPages, $page + 1)])); ?>
                        <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                            <a class="page-link" href="?<?= e($nextQuery) ?>">Suivant</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </main>
</body>
</html>
