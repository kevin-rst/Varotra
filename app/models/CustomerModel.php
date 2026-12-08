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

    public function findById($id)
    {
        $query = "SELECT * FROM customer WHERE id =".$id;
        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function switch($id)
    {
        $customer = $this->findById($id);

        if ($customer['actif'] == 0)
        {
            $query = "UPDATE customer SET actif = 1 WHERE id = ".$id;
        } else {
            $query = "UPDATE customer SET actif = 0 WHERE id = ".$id;
        }

        $stmt = $this->db->prepare($query);
        $stmt->execute();
    }
}