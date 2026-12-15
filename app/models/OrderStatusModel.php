<?php

namespace app\models;
use PDO;

class OrderStatusModel {
    protected PDO $db;

    public function __construct(PDO $db) 
    {
        $this->db = $db;
    }

    public function findAll()
    {
        $stmt = $this->db->query('SELECT * FROM order_status ORDER BY libelle ASC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM order_status WHERE id = ?');
        $stmt->execute([(int)$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}