<?php

namespace app\models;
use PDO;

class OrderHistoryModel {
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function findMostRecentByOrderId($orderId)
    {
        $query = "SELECT 
            oh.id, oh.order_id, oh.status_id, oh.date_status, oh.user_id, os.libelle AS status 
            FROM order_history oh JOIN order_status os ON oh.status_id = os.id 
            WHERE oh.order_id = ? 
            ORDER BY oh.date_status DESC, oh.id DESC LIMIT 1";

        $stmt = $this->db->prepare($query);
        $stmt->execute([(int)$orderId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findByOrderId($orderId)
    {
        $query = "SELECT
            oh.id, oh.order_id, oh.status_id, oh.date_status, oh.user_id,
            os.libelle AS status, u.nom AS user_name
            FROM order_history oh
            JOIN order_status os ON os.id = oh.status_id
            JOIN user u ON u.id = oh.user_id
            WHERE oh.order_id = ?
            ORDER BY oh.date_status DESC, oh.id DESC";

        $stmt = $this->db->prepare($query);
        $stmt->execute([(int)$orderId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}