<?php

namespace app\models;
use PDO;

class OrderCollectionModel {
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function findById($id)
    {
        $query = "SELECT oc.*, c.nom AS customer_nom, c.email AS customer_email,
                         c.telephone AS customer_telephone, c.adresse AS customer_adresse
                  FROM order_collection oc
                  JOIN customer c ON c.id = oc.customer_id
                  WHERE oc.id = ?";

        $stmt = $this->db->prepare($query);
        $stmt->execute([(int)$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findCustomers(): array
    {
        $query = "SELECT id, nom FROM customer WHERE actif = 1 AND deleted_at is null ORDER BY nom ASC";
        $stmt = $this->db->query($query);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function canBeEdited($mostRecentHistory): bool
    {
        if (!$mostRecentHistory) {
            return true;
        }

        $status = $mostRecentHistory['status'];
        return !in_array($status, ['Annulee', 'Validee'], true);
    }

    public function validateOrder($id, $userId) 
    {
        $query = "INSERT INTO order_history (order_id, status_id, date_status, user_id)
                  VALUES (:order_id, (SELECT id FROM order_status WHERE libelle = 'Validee'), datetime('now'), :user_id)";

        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':order_id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();

        $this->logAction(
            $userId,
            "Validation commande #{$id}"
        );
    }

    public function cancelOrder($id, $userId) 
    {
        $query = "INSERT INTO order_history (order_id, status_id, date_status, user_id)
                  VALUES (:order_id, (SELECT id FROM order_status WHERE libelle = 'Annulee'), datetime('now'), :user_id)";

        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':order_id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();

        $this->logAction(
            $userId,
            "Annulation commande #{$id}"
        );
    }

    public function findProducts(): array
    {
        $query = "SELECT id, nom, prix_unitaire, stock, actif FROM product WHERE deleted_at is null ORDER BY nom ASC";
        $stmt = $this->db->query($query);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findProductById(int $id): ?array
    {
        $query = "SELECT id, nom, prix_unitaire, stock, actif FROM product WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);

        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        return $product ?: null;
    }

    public function findLinesByOrderId($orderId)
    {
        $query = "SELECT ol.id, ol.product_id, ol.quantite, ol.prix_unitaire,
                         p.nom AS product_nom,
                         (ol.quantite * ol.prix_unitaire) AS sous_total
                  FROM order_line ol
                  JOIN product p ON p.id = ol.product_id
                  WHERE ol.order_id = ?
                  ORDER BY ol.id ASC";

        $stmt = $this->db->prepare($query);
        $stmt->execute([(int)$orderId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
  
    public function findAll($filters, $limit, $offset)
    {
        [$where, $params] = $this->buildFilters($filters);
        $sql = "SELECT id, customer_name, date_commande, date_livraison_prevue, montant_total
                FROM v_order{$where}
                ORDER BY id DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAll($filters)
    {
        [$where, $params] = $this->buildFilters($filters);
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM v_order{$where}");
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    public function findByCustomerId($customerId)
    {
        $query = "SELECT * FROM v_order WHERE customer_id = ?";

        $stmt = $this->db->prepare($query);
        $stmt->execute([(int)$customerId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function canUserEditOrder(int $orderId, int $userId, string $role): bool
    {
        if ($role === 'gestionnaire') {
            return true;
        }

        if ($role !== 'utilisateur') {
            return false;
        }

        $query = "SELECT 1
        FROM order_collection oc
        WHERE oc.id = :order_id
            AND oc.user_id = :user_id
        LIMIT 1";

        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':order_id', $orderId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchColumn() !== false;
    }

    public function insertWithLines(array $values, array $lines, int $userId): int
    {
        $this->db->beginTransaction();

        try {
            $insertOrder = $this->db->prepare(
                "INSERT INTO order_collection (customer_id, user_id, date_commande, date_livraison_prevue, montant_total) VALUES (?, ?, ?, ?, ?)"
            );

            $insertOrder->execute([
                (int) $values['customer_id'],
                $userId,
                $values['date_commande'],
                $values['date_livraison_prevue'] ?? null,
                (float) $values['montant_total'],
            ]);

            $orderId = (int) $this->db->lastInsertId();

            $insertLine = $this->db->prepare(
                "INSERT INTO order_line (order_id, product_id, quantite, prix_unitaire) VALUES (?, ?, ?, ?)"
            );
            $decreaseStock = $this->db->prepare("UPDATE product SET stock = stock - ? WHERE id = ?");

            foreach ($lines as $line) {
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
                $userId,
                "Ajout commande #{$orderId} - client #" . (int) $values['customer_id'] . " - total " . (float) $values['montant_total']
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

    public function updateWithLines(int $orderId, array $values, array $lines, int $userId): void
    {
        $this->db->beginTransaction();

        try {
            $existingLines = $this->findLinesByOrderId($orderId);

            $restoreStock = $this->db->prepare("UPDATE product SET stock = stock + ? WHERE id = ?");
            foreach ($existingLines as $line) {
                $restoreStock->execute([
                    (int) $line['quantite'],
                    (int) $line['product_id'],
                ]);
            }

            $deleteLines = $this->db->prepare("DELETE FROM order_line WHERE order_id = ?");
            $deleteLines->execute([$orderId]);

            $updateOrder = $this->db->prepare(
                "UPDATE order_collection SET customer_id = ?, date_commande = ?, date_livraison_prevue = ?, montant_total = ? WHERE id = ?"
            );
            $updateOrder->execute([
                (int) $values['customer_id'],
                $values['date_commande'],
                $values['date_livraison_prevue'] ?? null,
                (float) $values['montant_total'],
                $orderId,
            ]);

            $insertLine = $this->db->prepare(
                "INSERT INTO order_line (order_id, product_id, quantite, prix_unitaire) VALUES (?, ?, ?, ?)"
            );
            $decreaseStock = $this->db->prepare("UPDATE product SET stock = stock - ? WHERE id = ?");

            foreach ($lines as $line) {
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
                $userId,
                "Modification commande #{$orderId} - client #" . (int) $values['customer_id'] . " - total " . (float) $values['montant_total']
            );

            $this->db->commit();
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    private function buildFilters($filters)
    {
        $conditions = [];
        $params = [];

        if ($filters['search_customer_name'] !== '') {
            $conditions[] = 'customer_name LIKE :customer_name';
            $params['customer_name'] = '%' . $filters['search_customer_name'] . '%';
        }

        if ($filters['search_date_from'] !== '') {
            $conditions[] = 'date(date_commande) >= :date_from';
            $params['date_from'] = $filters['search_date_from'];
        }

        if ($filters['search_date_to'] !== '') {
            $conditions[] = 'date(date_commande) <= :date_to';
            $params['date_to'] = $filters['search_date_to'];
        }

        if ($filters['search_total_min'] !== '') {
            $conditions[] = 'montant_total >= :total_min';
            $params['total_min'] = $filters['search_total_min'];
        }

        if ($filters['search_total_max'] !== '') {
            $conditions[] = 'montant_total <= :total_max';
            $params['total_max'] = $filters['search_total_max'];
        }

        if (!empty($filters['overdue'])) {
            $conditions[] = "date_livraison_prevue IS NOT NULL
                AND datetime(date_livraison_prevue) < datetime('now')
                AND COALESCE(
                    (
                        SELECT os.libelle
                        FROM order_history oh
                        JOIN order_status os ON os.id = oh.status_id
                        WHERE oh.order_id = v_order.id
                        ORDER BY oh.date_status DESC, oh.id DESC
                        LIMIT 1
                    ),
                    'Creee'
                ) NOT IN ('Validee', 'Annulee')";
        }

        return [
            $conditions ? ' WHERE ' . implode(' AND ', $conditions) : '',
            $params
        ];
    }

    private function logAction(int $userId, string $action): void
    {
        $query = "INSERT INTO audit_log (user_id, action, date_action) VALUES (?, ?, datetime('now'))";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$userId, $action]);
    }
}