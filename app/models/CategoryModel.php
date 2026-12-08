<?php

namespace app\models;
use PDO;

class CategoryModel {
    protected PDO $db;

    public function __construct(PDO $db) 
    {
        $this->db = $db;
    }

    public function findAll()
    {
        $stmt = $this->db->query('SELECT * FROM category ORDER BY libelle ASC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}