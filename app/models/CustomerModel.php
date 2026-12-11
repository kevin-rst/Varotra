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

    public function findAll($data, $limit, $offset)
    {
        $sql = "SELECT * FROM customer WHERE 1=1";

        $params = [];

        if (!empty($data['search_nom'])) {
            $sql .= " AND nom LIKE :nom";
            $params['nom'] = '%' . $data['search_nom'] . '%';
        }

        if (!empty($data['search_email'])) {
            $sql .= " AND email LIKE :email";
            $params['email'] = '%' . $data['search_email'] . '%';
        }

        if (!empty($data['search_telephone'])) {
            $sql .= " AND telephone LIKE :telephone";
            $params['telephone'] = '%' . $data['search_telephone'] . '%';
        }

        if (!empty($data['search_adresse'])) {
            $sql .= " AND adresse LIKE :adresse";
            $params['adresse'] = '%' . $data['search_adresse'] . '%';
        }

        $sql .= " ORDER BY id DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);

        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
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

    public function countAll(array $data): int
    {
        $sql = "SELECT COUNT(*) FROM customer WHERE 1=1";

        $params = [];

        if (!empty($data['search_nom'])) {
            $sql .= " AND nom LIKE :nom";
            $params['nom'] = '%' . $data['search_nom'] . '%';
        }

        if (!empty($data['search_email'])) {
            $sql .= " AND email LIKE :email";
            $params['email'] = '%' . $data['search_email'] . '%';
        }

        if (!empty($data['search_telephone'])) {
            $sql .= " AND telephone LIKE :telephone";
            $params['telephone'] = '%' . $data['search_telephone'] . '%';
        }

        if (!empty($data['search_adresse'])) {
            $sql .= " AND adresse LIKE :adresse";
            $params['adresse'] = '%' . $data['search_adresse'] . '%';
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    public function getPaginated($limit, $offset)
    {
        $query = "SELECT * FROM customer LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function deleteCustomer($id)
    {
        $date = date('Y-m-d');
        $query = "UPDATE customer SET deleted_at = ? WHERE id = ?";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$date, (int)$id]);
    }

    public function logSuppression(int $userId, int $customerId): bool
    {
        $query = "INSERT INTO suppression_client (user_id, customer_id, date_action) VALUES (?, ?, CURRENT_TIMESTAMP)";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$userId, $customerId]);
    }

    public function getDeletedCustomers(): array
    {
        $query = "
            SELECT c.*
            FROM customer c
            WHERE c.deleted_at IS NOT NULL
            ORDER BY c.deleted_at DESC, c.id DESC
        ";
        return $this->db->query($query)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function restoreCustomer(int $id): bool
    {
        $query = "UPDATE customer SET deleted_at = NULL WHERE id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$id]);
    }
}