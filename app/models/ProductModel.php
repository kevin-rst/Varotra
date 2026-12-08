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
        $stmt = $this->db->prepare('SELECT * FROM v_product WHERE id = ?');
        $stmt->execute([$id]);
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
        $stmt = $this->db->prepare('UPDATE product SET nom = ?, description = ?, prix_unitaire = ?, category_id = ? WHERE id = ?');
        return $stmt->execute([
            $values['nom'],
            $values['description'],
            $values['prix_unitaire'],
            $values['category_id'],
            $values['id']
        ]);
    }

    public function updateWithLog($values, $userId)
    {
        $res = $this->update($values);
        if ($res) {
            $query = "INSERT INTO audit_log (user_id, action, date_action) VALUES (?, ?, datetime('now'))";

            $stmt = $this->db->prepare($query);
            $action = 'Modification du produit ID: ' . $values['id'] . " - Nouveau nom: " . $values['nom'] . "(Description: " . $values['description'] . ", Prix unitaire: " . $values['prix_unitaire'] . ", Catégorie ID: " . $values['category_id'] . ")";

            $stmt->execute([$userId, $action]);
        }
    }
}