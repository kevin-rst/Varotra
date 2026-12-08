<?php

namespace app\models;
use PDO;

class CustomerModel {
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function findAll() 
    {
        $query = "SELECT * FROM customer";

        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}