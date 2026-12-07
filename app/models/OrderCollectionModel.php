<?php

namespace app\models;
use PDO;

class OrderCollectionModel {
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function findByCustomerId($customerId)
    {
        $query = "SELECT * FROM order_collection WHERE customer_id = ?";

        $stmt = $this->db->prepare($query);
        $stmt->execute([(int)$customerId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}