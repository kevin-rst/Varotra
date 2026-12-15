<?php

namespace app\models;
use Flight;
use PDO;
require_once __DIR__ . '/../utils/utils.php';

class CommandeModel
{
    public static function findMostRecentStatusById($orderId)
    {
        $pdo = Flight::db();

        $query = "SELECT 
            oh.id, oh.order_id, oh.status_id, oh.date_status, oh.user_id, os.libelle AS status 
            FROM order_history oh JOIN order_status os ON oh.status_id = os.id 
            WHERE oh.order_id = ? 
            ORDER BY oh.date_status DESC, oh.id DESC LIMIT 1";

        $stmt = $pdo->prepare($query);
        $stmt->execute([(int)$orderId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function lister(?string $statut = null, ?int $limite = null, int $decalage = 0): array
    {
        $pdo = Flight::db();
        $sql = 'SELECT * FROM order_collection';
        if ($statut !== null) {
            $sql .= ' WHERE EXISTS (
                SELECT 1
                FROM order_history oh
                JOIN order_status os ON os.id = oh.status_id
                WHERE oh.order_id = order_collection.id
                  AND oh.id = (
                      SELECT oh2.id
                      FROM order_history oh2
                      WHERE oh2.order_id = order_collection.id
                      ORDER BY oh2.date_status DESC, oh2.id DESC
                      LIMIT 1
                  )
                  AND os.libelle = :statut
            )';
        }
        $sql .= ' ORDER BY id';

        if ($limite !== null) {
            $sql .= ' LIMIT :limite OFFSET :decalage';
        }

        $stmt = $pdo->prepare($sql);
        if ($statut !== null) {
            $stmt->bindValue(':statut', $statut, PDO::PARAM_STR);
        }
        if ($limite !== null) {
            $stmt->bindValue(':limite', max(1, $limite), PDO::PARAM_INT);
            $stmt->bindValue(':decalage', max(0, $decalage), PDO::PARAM_INT);
        }
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function compter(?string $statut = null): int
    {
        $pdo = Flight::db();
        $sql = 'SELECT COUNT(*) FROM order_collection';

        if ($statut !== null) {
            $sql .= ' WHERE EXISTS (
                SELECT 1
                FROM order_history oh
                JOIN order_status os ON os.id = oh.status_id
                WHERE oh.order_id = order_collection.id
                  AND oh.id = (
                      SELECT oh2.id
                      FROM order_history oh2
                      WHERE oh2.order_id = order_collection.id
                      ORDER BY oh2.date_status DESC, oh2.id DESC
                      LIMIT 1
                  )
                  AND os.libelle = :statut
            )';
        }

        $stmt = $pdo->prepare($sql);
        if ($statut !== null) {
            $stmt->bindValue(':statut', $statut, PDO::PARAM_STR);
        }
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    public static function trouver($id)
    {
        // TODO : requête préparée, retourne null si absent

        $pdo = Flight::db();
        $query = "SELECT * FROM order_collection WHERE id = ?";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute([(int)$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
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
                (int) $data['user_id'],
                $data['date_commande'],
                $data['date_livraison_prevue'] ?? null,
                (float) $data['montant_total'],
            ]);

            $orderId = (int) $pdo->lastInsertId();

            $insertHistory = $pdo->prepare(
                "INSERT INTO order_history (order_id, status_id, date_status, user_id) VALUES (?, ?, ?, ?)"
            );
            $insertHistory->execute([
                $orderId,
                (int) $data['status_id'],
                $data['date_commande'],
                (int) $data['user_id'],
            ]);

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

            // self::logAction(
            //     (int) $_SESSION['user_id'],
            //     "Ajout commande #{$orderId} - client #" . (int) $data['customer_id'] . " - total " . (float) $data['montant_total']
            // );

            $pdo->commit();

            return $orderId;
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public static function findLinesByOrderId($orderId)
    {
        $pdo = Flight::db();
        $query = "SELECT ol.id, ol.product_id, ol.quantite, ol.prix_unitaire,
                         p.nom AS product_nom,
                         (ol.quantite * ol.prix_unitaire) AS sous_total
                  FROM order_line ol
                  JOIN product p ON p.id = ol.product_id
                  WHERE ol.order_id = ?
                  ORDER BY ol.id ASC";

        $stmt = $pdo->prepare($query);
        $stmt->execute([(int)$orderId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function modifier(int $id, array $data): bool
    {
        // TODO : UPDATE, retourne false si aucune ligne modifiée
        $pdo = Flight::db();
        $pdo->beginTransaction();

        try {
            $existingLines = self::findLinesByOrderId($id);

            $restoreStock = $pdo->prepare("UPDATE product SET stock = stock + ? WHERE id = ?");
            foreach ($existingLines as $line) {
                $restoreStock->execute([
                    (int) $line['quantite'],
                    (int) $line['product_id'],
                ]);
            }

            $deleteLines = $pdo->prepare("DELETE FROM order_line WHERE order_id = ?");
            $deleteLines->execute([$id]);

            $updateOrder = $pdo->prepare(
                "UPDATE order_collection SET customer_id = ?, date_commande = ?, date_livraison_prevue = ?, montant_total = ? WHERE id = ?"
            );
            $updateOrder->execute([
                (int) $data['customer_id'],
                $data['date_commande'],
                $data['date_livraison_prevue'] ?? null,
                (float) $data['montant_total'],
                $id,
            ]);

            if ($updateOrder->rowCount() === 0) {
                $pdo->rollBack();
                return false;
            }

            $insertHistory = $pdo->prepare(
                "INSERT INTO order_history (order_id, status_id, date_status, user_id) VALUES (?, ?, ?, ?)"
            );
            $insertHistory->execute([
                $id,
                (int) $data['status_id'],
                $data['date_commande'],
                (int) $data['user_id'],
            ]);

            $insertLine = $pdo->prepare(
                "INSERT INTO order_line (order_id, product_id, quantite, prix_unitaire) VALUES (?, ?, ?, ?)"
            );
            $decreaseStock = $pdo->prepare("UPDATE product SET stock = stock - ? WHERE id = ?");

            foreach ($data['lines'] as $line) {
                $insertLine->execute([
                    $id,
                    (int) $line['product_id'],
                    (int) $line['quantite'],
                    (float) $line['prix_unitaire'],
                ]);

                $decreaseStock->execute([
                    (int) $line['quantite'],
                    (int) $line['product_id'],
                ]);
            }

            $pdo->commit();
            return true;
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public static function supprimer(int $id): bool
    {
        // TODO : DELETE
        $pdo = Flight::db();
        $pdo->beginTransaction();

        try {
            $existingLines = self::findLinesByOrderId($id);

            $deleteLines = $pdo->prepare("DELETE FROM order_line WHERE order_id = ?");
            $deleteLines->execute([$id]);

            $deleteOrder = $pdo->prepare("DELETE FROM order_collection WHERE id = ?");
            $deleteOrder->execute([$id]);

            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }

        return true;
    }

    public static function valider(array $data): array
    {
        $erreurs = [];

        $customerModel = new CustomerModel(Flight::db());
        $customer = $customerModel->findById($data['customer_id'] ?? null);

        if (empty($data['customer_id'])) $erreurs['customer_id'] = 'Le client est requis.';
        if (!$customer) $erreurs['customer_id'] = 'Client introuvable.';
        if (!isset($data['montant_total']) || $data['montant_total'] < 0) $erreurs['montant_total'] = 'Entier positif attendu';
        
        $statusModel = new OrderStatusModel(Flight::db());
        $status = $statusModel->findById($data['status_id'] ?? null);

        if (!$status) $erreurs['status_id'] = 'Statut invalide.';
        if (!estDateValide($data['date_commande'] ?? '')) $erreurs['date_commande'] = 'Le format de la date est invalide, (YYYY-MM-DD attendu).';

        return $erreurs;
    }
}