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
}