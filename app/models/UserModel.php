<?php

namespace app\models;
use PDO;

class UserModel {
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function findById($id) 
    {
        $query = "SELECT * FROM user WHERE id = ?";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateProfile($values) 
    {
        $query = "UPDATE user SET nom = ?, email = ? WHERE id = ?";

        $stmt = $this->db->prepare($query);
        return $stmt->execute([$values['nom'], $values['email'], $values['id']]);
    }

    public function emailExists($email) 
    {
        $query = "SELECT 1 FROM user WHERE email = ? LIMIT 1";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$email]);

        return $stmt->fetchColumn() !== false;
    
    }

    public function create($nom, $email, $hash, $role)
    {
        $query = "INSERT INTO user (nom, email, mot_de_passe, role_id) VALUES (?, ?, ?, ?)";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$nom, $email, $hash, $role]);
        
        return $this->db->lastInsertId();
    }


    public function getUser($nom)
    {
        $query = "SELECT * FROM user WHERE nom = ? LIMIT 1";

        $stmt = $this->db->prepare($query);
        $stmt->execute([(string)$nom]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getUserByEmail($email)
    {
        $query = "SELECT * FROM user WHERE email = ? LIMIT 1";

        $stmt = $this->db->prepare($query);
        $stmt->execute([(string)$email]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updatePassword($email, $newPasswordHash)
    {
        $query = "UPDATE user SET mot_de_passe = ? WHERE email = ?";

        $stmt = $this->db->prepare($query);
        return $stmt->execute([$newPasswordHash, (string)$email]);
    }

    public function updatePasswordById($id, $newPasswordHash)
    {
        $query = "UPDATE user SET mot_de_passe = ? WHERE id = ?";

        $stmt = $this->db->prepare($query);
        return $stmt->execute([$newPasswordHash, (int)$id]);
    }
}