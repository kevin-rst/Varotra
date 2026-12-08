<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logs applicatifs</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include_once __DIR__ . '/../menu/admin.php'; ?>

    <main class="container mt-4">
        <h1 class="mb-4">Logs applicatifs</h1>

        <form method="GET" action="<?= BASE_URL ?>/admin/logs" class="row g-3 align-items-end mb-3">
            <div class="col-md-6">
                <label for="keyword" class="form-label">Mot-clé</label>
                <input id="keyword" type="text" class="form-control <?= cls_invalid($errors, 'keyword') ?>" name="keyword" value="<?= e($filters['keyword']) ?>" placeholder="Action, utilisateur, rôle...">
                <div class="invalid-feedback"><?= e($errors['keyword']) ?></div>
            </div>

            <div class="col-md-2">
                <label for="line_from" class="form-label">Ligne de début</label>
                <input id="line_from" type="number" min="1" class="form-control <?= cls_invalid($errors, 'line_from') ?>" name="line_from" value="<?= e($filters['line_from']) ?>">
                <div class="invalid-feedback"><?= e($errors['line_from']) ?></div>
            </div>

            <div class="col-md-2">
                <label for="line_to" class="form-label">Ligne de fin</label>
                <input id="line_to" type="number" min="1" class="form-control <?= cls_invalid($errors, 'line_to') ?>" name="line_to" value="<?= e($filters['line_to']) ?>">
                <div class="invalid-feedback"><?= e($errors['line_to']) ?></div>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Filtrer</button>
            </div>
        </form>

        <div class="d-flex justify-content-between mb-2">
            <span><?= (int) $totalMatching ?> ligne(s) correspondante(s)</span>
            <span class="text-muted"><?= (int) $totalLogs ?> log(s) au total</span>
        </div>

        <div class="border rounded bg-dark text-light p-3" style="height: 520px; overflow-y: auto; font-family: monospace;">
            <?php if (!$logs): ?>
                <div class="text-secondary">Aucun log trouvé.</div>
            <?php else: ?>
                <?php
                    $lineNumber = $filters['line_from'] !== '' ? (int) $filters['line_from'] : 1;
                    foreach ($logs as $log):
                        $date = date('Y-m-d H:i:s', strtotime((string) $log['date_action']));
                        $actor = trim((string) ($log['user_name'] ?: $log['user_email']));
                ?>
                    <div class="border-bottom border-secondary py-1">
                        <span class="text-secondary me-2"><?= str_pad((string) $lineNumber, 5, ' ', STR_PAD_LEFT) ?></span>
                        <span class="text-warning">[<?= e($date) ?>]</span>
                        <span class="text-info ms-2"><?= e($actor) ?></span>
                        <span class="text-light ms-1">(<?= e($log['user_role']) ?>)</span>
                        <span class="text-light ms-2">: <?= e($log['action']) ?></span>
                    </div>
                <?php
                        $lineNumber++;
                    endforeach;
                ?>
            <?php endif; ?>
        </div>

        <div class="mt-3">
            <a href="<?= BASE_URL ?>/admin/logs" class="btn btn-secondary">Effacer les filtres</a>
        </div>
    </main>
</body>
</html>
