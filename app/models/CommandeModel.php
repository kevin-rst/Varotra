<?php
class CommandeModel
{
    public static function lister(): array
    {
        $pdo = Flight::db();
        return $pdo->query('SELECT * FROM commandes ORDER BY id')
                   ->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function trouver($id)
    {
        // TODO : requête préparée, retourne null si absent

        $pdo = Flight::db();
        $query = "SELECT oc.*, c.nom AS customer_nom, c.email AS customer_email,
                         c.telephone AS customer_telephone, c.adresse AS customer_adresse
                  FROM order_collection oc
                  JOIN customer c ON c.id = oc.customer_id
                  WHERE oc.id = ?";
        
        return $pdo->prepare($query)->execute([(int)$id]) ? $pdo->fetch() : null;
    }

    public static function creer(array $data): int
    {
        // TODO : INSERT, retourne l'id créé
    }

    public static function modifier(int $id, array $data): bool
    {
        // TODO : UPDATE, retourne false si aucune ligne modifiée
    }

    public static function supprimer(int $id): bool
    {
        // TODO : DELETE
    }
}