<?php

namespace app\models;
use PDO;

class CustomerModel {
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function findById($id)
    {
        $query = "SELECT * FROM customer WHERE id = ?";

        $stmt = $this->db->prepare($query);
        $stmt->execute([(int)$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function emailExists($email)
    {
        $query = "SELECT COUNT(*) FROM customer WHERE email = ?";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$email]);

        return $stmt->fetchColumn() > 0;
    }

    public function telephoneExists($telephone)
    {
        $query = "SELECT COUNT(*) FROM customer WHERE telephone = ?";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$telephone]);

        return $stmt->fetchColumn() > 0;
    }

    public function insert($values) 
    {
        $query = "INSERT INTO customer (nom, email, telephone, adresse) VALUES (?, ?, ?, ?)";

        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            $values['nom'],
            $values['email'],
            $values['telephone'],
            $values['adresse']
        ]);
    }

    public function insertWithLog($values, $userId) {
        $res = $this->insert($values);
        if ($res) {
            $query = "INSERT INTO audit_log (user_id, action, date_action) VALUES (?, ?, datetime('now'))";

            $stmt = $this->db->prepare($query);
            $action = "Ajout d'un client : " . $values['nom'] . " (Email: " . $values['email'] . ", Téléphone: " . $values['telephone'] . ", Adresse: " . $values['adresse'] . ")";

            $stmt->execute([$userId, $action]);
        }
    }

    public function update($values) 
    {
        $query = "UPDATE customer SET nom = ?, email = ?, telephone = ?, adresse = ? WHERE id = ?";

        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            $values['nom'],
            $values['email'],
            $values['telephone'],
            $values['adresse'],
            (int)$values['id']
        ]);
    }

    public function updateWithLog($values, $userId) {
        $res = $this->update($values);
        if ($res) {
            $query = "INSERT INTO audit_log (user_id, action, date_action) VALUES (?, ?, datetime('now'))";

            $stmt = $this->db->prepare($query);
            $action = "Modification d'un client : " . $values['nom'] . " (Email: " . $values['email'] . ", Téléphone: " . $values['telephone'] . ", Adresse: " . $values['adresse'] . ")";

            $stmt->execute([$userId, $action]);
        }
    }
}