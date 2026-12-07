<?php

namespace app\models;
use PDO;

class RoleModel {
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }
    
    public function getRoleByLibelle($libelle)
    {
        $query = "SELECT * FROM role WHERE libelle = ?";

        $stmt = $this->db->prepare($query);
        $stmt->execute([(string)$libelle]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}