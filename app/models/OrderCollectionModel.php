<?php

namespace app\models;
use PDO;

class OrderCollectionModel {
    private $db;

    public function __construct($db)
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

    public function findByCustomerId($customerId)
    {
        $query = "SELECT * FROM order_collection WHERE customer_id = ?";

        $stmt = $this->db->prepare($query);
        $stmt->execute([(int)$customerId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}