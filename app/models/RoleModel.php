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

    public function findAssignableRoles(): array
    {
        $query = "SELECT id, libelle FROM role WHERE libelle <> 'admin' ORDER BY libelle";

        return $this->db->query($query)->fetchAll(PDO::FETCH_ASSOC);
    }
}