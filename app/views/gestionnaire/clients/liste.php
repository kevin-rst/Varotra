<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste - Clients</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include_once __DIR__ . '/../../menu/gestionnaire.php'; ?>
    <h1>Liste des clients</h1>

    <form method="GET" action="<?= BASE_URL ?>/gestionnaire/clients">
        <label for="search-name">Nom :</label>
        <input type="text" name="search_nom" placeholder="Rechercher par nom" value="<?= isset($_GET['search_nom']) ? htmlspecialchars($_GET['search_nom']) : '' ?>">
        
        <label for="search-email">Email :</label>
        <input type="text" name="search_email" placeholder="Rechercher par email" value="<?= isset($_GET['search_email']) ? htmlspecialchars($_GET['search_email']) : '' ?>">
        
        <label for="search-telephone">Téléphone :</label>
        <input type="text" name="search_telephone" placeholder="Rechercher par téléphone" value="<?= isset($_GET['search_telephone']) ? htmlspecialchars($_GET['search_telephone']) : '' ?>">

        <label for="search-adresse">Adresse :</label>
        <input type="text" name="search_adresse" placeholder="Rechercher par adresse" value="<?= isset($_GET['search_adresse']) ? htmlspecialchars($_GET['search_adresse']) : '' ?>">

        <button type="submit">Rechercher</button>
    </form>

    <br><br>
    <button><a href="<?= BASE_URL ?>/gestionnaire/clients/showForm">Ajouter un client</a></button>
    <br><br>

    <table class="table table-striped js-sortable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Telephone</th>
                <th>Adresse</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($customers as $customer): ?>
                <tr>
                    <td><a href="<?= BASE_URL ?>/gestionnaire/clients/<?= htmlspecialchars($customer['id']) ?>"><?= htmlspecialchars($customer['id']) ?></a></td>
                    <td><?= htmlspecialchars($customer['nom']) ?></td>
                    <td><?= htmlspecialchars($customer['email']) ?></td>
                    <td><?= htmlspecialchars($customer['telephone']) ?></td>
                    <td><?= htmlspecialchars($customer['adresse']) ?></td>
                    <td>
                        <a href="<?= BASE_URL ?>/gestionnaire/clients/showForm/<?= $customer['id'] ?>">Modifier</a>
                        <?php if ($customer['actif']): ?>
                            <a href="<?= BASE_URL ?>/gestionnaire/clients/deactivate/<?= $customer['id'] ?>">Désactiver</a>
                        <?php else: ?>
                            <a href="<?= BASE_URL ?>/gestionnaire/clients/activate/<?= $customer['id'] ?>">Activer</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <nav>
        <ul class="pagination">

            <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                <a class="page-link"
                href="?page=<?= $page - 1 ?>">
                    Précédent
                </a>
            </li>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                <li class="page-item <?= $page == $i ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?>">
                        <?= $i ?>
                    </a>
                </li>

            <?php endfor; ?>

            <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                <a class="page-link"
                href="?page=<?= $page + 1 ?>">
                    Suivant
                </a>
            </li>

        </ul>
    </nav>
    <script src="<?= BASE_URL ?>/public/assets/js/sort.js"></script>
</body>
</html>