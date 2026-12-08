<?php

namespace app\models;
use PDO;

class CustomerModel {
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function findAll($data) 
    {
        $query = "SELECT * FROM customer WHERE 1=1";

        if (!empty($data['search_nom'])) {
            $query .= " AND nom LIKE :nom";
        }
        if (!empty($data['search_email'])) {
            $query .= " AND email LIKE :email";
        }
        if (!empty($data['search_telephone'])) {
            $query .= " AND telephone LIKE :telephone";
        }
        if (!empty($data['search_adresse'])) {
            $query .= " AND adresse LIKE :adresse";
        }

        $stmt = $this->db->prepare($query);
        
        if (!empty($data['search_nom'])) {
            $stmt->bindValue(':nom', '%' . $data['search_nom'] . '%');
        }
        if (!empty($data['search_email'])) {
            $stmt->bindValue(':email', '%' . $data['search_email'] . '%');
        }
        if (!empty($data['search_telephone'])) {
            $stmt->bindValue(':telephone', '%' . $data['search_telephone'] . '%');
        }
        if (!empty($data['search_adresse'])) {
            $stmt->bindValue(':adresse', '%' . $data['search_adresse'] . '%');
        }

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