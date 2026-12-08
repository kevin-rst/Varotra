<?php

namespace app\models;
use PDO;

class CustomerModel {
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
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
}