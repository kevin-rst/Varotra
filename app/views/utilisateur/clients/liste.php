<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste - Clients</title>
</head>
<body>
    <h1>Liste des clients</h1>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
                <th>telephone</th>
                <th>Adresse</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($customers as $customer): ?>
                <tr>
                    <td><?= htmlspecialchars($customer['id']) ?></td>
                    <td><?= htmlspecialchars($customer['nom']) ?></td>
                    <td><?= htmlspecialchars($customer['email']) ?></td>
                    <td><?= htmlspecialchars($customer['telephone']) ?></td>
                    <td><?= htmlspecialchars($customer['adresse']) ?></td>
                    <td>
                        <a href="/utilisateur/clients/edit/<?= $customer['id'] ?>">Modifier</a>
                        <?php if ($customer['actif']): ?>
                            <a href="/utilisateur/clients/deactivate/<?= $customer['id'] ?>">Désactiver</a>
                        <?php else: ?>
                            <a href="/utilisateur/clients/activate/<?= $customer['id'] ?>">Activer</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>