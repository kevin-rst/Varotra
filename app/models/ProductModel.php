<?php

namespace app\models;
use PDO;

class ProductModel {
    protected PDO $db;

    public function __construct(PDO $db) 
    {
        $this->db = $db;
    }

    public function findById($id)
    {
        $query = "SELECT * FROM v_product WHERE id = ?";

        $stmt = $this->db->prepare($query);
        $stmt->execute([(int)$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function nomExists($nom) 
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM product WHERE nom = ?');
        $stmt->execute([$nom]);
        return $stmt->fetchColumn() > 0;
    }

    public function insert($values)
    {
        $stmt = $this->db->prepare('INSERT INTO product (nom, description, prix_unitaire, category_id) VALUES (?, ?, ?, ?)');
        return $stmt->execute([
            $values['nom'],
            $values['description'],
            $values['prix_unitaire'],
            $values['category_id']
        ]);
    }

    public function insertWithLog($values, $userId)
    {
        $res = $this->insert($values);
        if ($res) {
            $query = "INSERT INTO audit_log (user_id, action, date_action) VALUES (?, ?, datetime('now'))";

            $stmt = $this->db->prepare($query);
            $action = 'Ajout du produit : ' . $values['nom'] . "(Description: " . $values['description'] . ", Prix unitaire: " . $values['prix_unitaire'] . ", Catégorie ID: " . $values['category_id'] . ")";

            $stmt->execute([$userId, $action]);
        }
    }

    public function update($values)
    {
        $stmt = $this->db->prepare('UPDATE product SET nom = ?, description = ?, prix_unitaire = ?, category_id = ?, stock = ? WHERE id = ?');
        return $stmt->execute([
            $values['nom'],
            $values['description'],
            $values['prix_unitaire'],
            $values['category_id'],
            $values['stock'],
            $values['id']
        ]);
    }

    public function updateWithLog($values, $userId)
    {
        $res = $this->update($values);
        if ($res) {
            $query = "INSERT INTO audit_log (user_id, action, date_action) VALUES (?, ?, datetime('now'))";

            $stmt = $this->db->prepare($query);
            $action = 'Modification du produit ID: ' . $values['id'] . " - Nouveau nom: " . $values['nom'] . "(Description: " . $values['description'] . ", Prix unitaire: " . $values['prix_unitaire'] . ", Catégorie ID: " . $values['category_id'] . ", Stock: " . $values['stock'] . ")";

            $stmt->execute([$userId, $action]);
        }
    }

    public function findAll(array $data, int $limit, int $offset): array
    {
        $sql = "SELECT * FROM v_product WHERE 1=1";

        $params = [];

        if (!empty($data['search_nom'])) {
            $sql .= " AND nom LIKE :nom";
            $params['nom'] = '%' . $data['search_nom'] . '%';
        }

        if (!empty($data['search_prix'])) {
            $sql .= " AND prix_unitaire LIKE :prix_unitaire";
            $params['prix_unitaire'] = '%' . $data['search_prix'] . '%';
        }

        if (!empty($data['search_category'])) {
            $sql .= " AND category LIKE :category";
            $params['category'] = '%' . $data['search_category'] . '%';
        }

        $stockMin = $data['search_stock_min'] ?? '';
        $stockMax = $data['search_stock_max'] ?? '';

        if ($stockMin !== '' && $stockMax !== '') {

            $sql .= " AND stock BETWEEN :stock_min AND :stock_max";
            $params['stock_min'] = $stockMin;
            $params['stock_max'] = $stockMax;

        } elseif ($stockMin !== '') {

            $sql .= " AND stock >= :stock_min";
            $params['stock_min'] = $stockMin;

        } elseif ($stockMax !== '') {

            $sql .= " AND stock <= :stock_max";
            $params['stock_max'] = $stockMax;
        }

        $sql .= " ORDER BY id DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);

        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function switch($id)
    {
        $product = $this->findById($id);

        if ($product['actif'] == 0)
        {
            $query = "UPDATE product SET actif = 1 WHERE id = ".$id;
        } else {
            $query = "UPDATE product SET actif = 0 WHERE id = ".$id;
        }

        $stmt = $this->db->prepare($query);
        $stmt->execute();
    }

    public function countAll(array $data): int
    {
        $sql = "SELECT COUNT(*) FROM v_product WHERE 1=1";

        $params = [];

        if (!empty($data['search_nom'])) {
            $sql .= " AND nom LIKE :nom";
            $params['nom'] = '%' . $data['search_nom'] . '%';
        }

        if (!empty($data['search_prix'])) {
            $sql .= " AND prix_unitaire LIKE :prix_unitaire";
            $params['prix_unitaire'] = '%' . $data['search_prix'] . '%';
        }

        if (!empty($data['search_category'])) {
            $sql .= " AND category LIKE :category";
            $params['category'] = '%' . $data['search_category'] . '%';
        }

        $stockMin = $data['search_stock_min'] ?? '';
        $stockMax = $data['search_stock_max'] ?? '';

        if ($stockMin !== '' && $stockMax !== '') {

            $sql .= " AND stock BETWEEN :stock_min AND :stock_max";
            $params['stock_min'] = $stockMin;
            $params['stock_max'] = $stockMax;

        } elseif ($stockMin !== '') {

            $sql .= " AND stock >= :stock_min";
            $params['stock_min'] = $stockMin;

        } elseif ($stockMax !== '') {

            $sql .= " AND stock <= :stock_max";
            $params['stock_max'] = $stockMax;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    public function getPaginated($limit, $offset)
    {
        $query = "SELECT * FROM v_product LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function deleteProduct($id)
    {
        $date = date('Y-m-d');
        $query = "UPDATE product SET deleted_at = ? WHERE id = ?";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$date, (int)$id]);
    }

    public function logSuppression(int $userId, int $productId): bool
    {
        $query = "INSERT INTO suppression_produit (user_id, product_id, date_action) VALUES (?, ?, CURRENT_TIMESTAMP)";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$userId, $productId]);
    }

    public function getDeletedProducts(): array
    {
        $query = "
            SELECT p.*
            FROM v_product p
            WHERE p.deleted_at IS NOT NULL
            ORDER BY p.deleted_at DESC, p.id DESC
        ";
        return $this->db->query($query)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function restoreProduct(int $id): bool
    {
        $query = "UPDATE product SET deleted_at = NULL WHERE id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$id]);
    }
}