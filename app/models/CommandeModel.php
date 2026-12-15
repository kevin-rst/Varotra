<?php

namespace App\Models;
require_once __DIR__ . '/../../utils/utils.php';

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

        $pdo = Flight::db();

        $pdo->beginTransaction();

        try {
            $insertOrder = $pdo->prepare(
                "INSERT INTO order_collection (customer_id, user_id, date_commande, date_livraison_prevue, montant_total) VALUES (?, ?, ?, ?, ?)"
            );

            init_session();

            $insertOrder->execute([
                (int) $data['customer_id'],
                (int) $_SESSION['user_id'],
                $data['date_commande'],
                $data['date_livraison_prevue'] ?? null,
                (float) $data['montant_total'],
            ]);

            $orderId = (int) $pdo->lastInsertId();

            $insertLine = $pdo->prepare(
                "INSERT INTO order_line (order_id, product_id, quantite, prix_unitaire) VALUES (?, ?, ?, ?)"
            );
            $decreaseStock = $pdo->prepare("UPDATE product SET stock = stock - ? WHERE id = ?");

            foreach ($data['lines'] as $line) {
                $insertLine->execute([
                    $orderId,
                    (int) $line['product_id'],
                    (int) $line['quantite'],
                    (float) $line['prix_unitaire'],
                ]);

                $decreaseStock->execute([
                    (int) $line['quantite'],
                    (int) $line['product_id'],
                ]);
            }

            $this->logAction(
                (int) $_SESSION['user_id'],
                "Ajout commande #{$orderId} - client #" . (int) $data['customer_id'] . " - total " . (float) $data['montant_total']
            );

            $this->db->commit();

            return $orderId;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public static function modifier(int $id, array $data): bool
    {
        // TODO : UPDATE, retourne false si aucune ligne modifiée
    }

    public static function supprimer(int $id): bool
    {
        // TODO : DELETE
    }

    private function logAction(int $userId, string $action): void
    {
        $query = "INSERT INTO audit_log (user_id, action, date_action) VALUES (?, ?, datetime('now'))";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$userId, $action]);
    }
}