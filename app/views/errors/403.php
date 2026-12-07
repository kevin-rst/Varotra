<?php
require_once __DIR__ . '/../../utils/utils.php';
init_session();

$home = '/';
if (isset($_SESSION['user']['role'])) {
    $home = $home . $_SESSION['user']['role'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Forbidden</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">403 - Forbidden</h1>
        <p class="text-center">You don't have permission to access this page.</p>

        <p class="text-center">
            <a href="<?= BASE_URL ?><?= $home ?>" class="btn btn-primary">Go to Home</a>
        </p>
    </div>
</body>
</html>