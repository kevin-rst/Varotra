<?php

namespace app\models;
use PDO;

class OrderCollectionModel {
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function findById($id)
    {
        $query = "SELECT oc.*, c.nom AS customer_nom, c.email AS customer_email,
                         c.telephone AS customer_telephone, c.adresse AS customer_adresse
                  FROM order_collection oc
                  JOIN customer c ON c.id = oc.customer_id
                  WHERE oc.id = ?";

        $stmt = $this->db->prepare($query);
        $stmt->execute([(int)$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findLinesByOrderId($orderId)
    {
        $query = "SELECT ol.id, ol.product_id, ol.quantite, ol.prix_unitaire,
                         p.nom AS product_nom,
                         (ol.quantite * ol.prix_unitaire) AS sous_total
                  FROM order_line ol
                  JOIN product p ON p.id = ol.product_id
                  WHERE ol.order_id = ?
                  ORDER BY ol.id ASC";

        $stmt = $this->db->prepare($query);
        $stmt->execute([(int)$orderId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
  
    public function findAll($filters, $limit, $offset)
    {
        [$where, $params] = $this->buildFilters($filters);
        $sql = "SELECT id, customer_name, date_commande, montant_total
                FROM v_order{$where}
                ORDER BY id DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAll($filters)
    {
        [$where, $params] = $this->buildFilters($filters);
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM v_order{$where}");
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    public function findByCustomerId($customerId)
    {
        $query = "SELECT * FROM v_order WHERE customer_id = ?";

        $stmt = $this->db->prepare($query);
        $stmt->execute([(int)$customerId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function buildFilters($filters)
    {
        $conditions = [];
        $params = [];

        if ($filters['search_customer_name'] !== '') {
            $conditions[] = 'customer_name LIKE :customer_name';
            $params['customer_name'] = '%' . $filters['search_customer_name'] . '%';
        }

        if ($filters['search_date_from'] !== '') {
            $conditions[] = 'date(date_commande) >= :date_from';
            $params['date_from'] = $filters['search_date_from'];
        }

        if ($filters['search_date_to'] !== '') {
            $conditions[] = 'date(date_commande) <= :date_to';
            $params['date_to'] = $filters['search_date_to'];
        }

        if ($filters['search_total_min'] !== '') {
            $conditions[] = 'montant_total >= :total_min';
            $params['total_min'] = $filters['search_total_min'];
        }

        if ($filters['search_total_max'] !== '') {
            $conditions[] = 'montant_total <= :total_max';
            $params['total_max'] = $filters['search_total_max'];
        }

        return [
            $conditions ? ' WHERE ' . implode(' AND ', $conditions) : '',
            $params
        ];
    }
}