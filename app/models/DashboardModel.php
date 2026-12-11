<?php

namespace app\models;

use PDO;

class DashboardModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getUserStatistics(): array
    {
        $query = "
            SELECT
                r.libelle AS role,
                COUNT(u.id) AS total,
                COALESCE(SUM(CASE WHEN u.actif = 1 THEN 1 ELSE 0 END), 0) AS actifs,
                COALESCE(SUM(CASE WHEN u.actif = 0 THEN 1 ELSE 0 END), 0) AS inactifs
            FROM role r
            LEFT JOIN user u ON u.role_id = r.id
            GROUP BY r.id, r.libelle
            ORDER BY r.libelle
        ";

        return $this->db->query($query)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getManagerStatistics(): array
    {
        $query = "
            SELECT
                (SELECT COUNT(*) FROM customer) AS clients,
                (SELECT COUNT(*) FROM product) AS produits,
                (SELECT COUNT(*) FROM order_collection) AS commandes,
                (SELECT COALESCE(SUM(montant_total), 0) FROM order_collection) AS chiffre_affaires
        ";

        return $this->db->query($query)->fetch(PDO::FETCH_ASSOC);
    }

    public function getProductOrderCounts(string $dateFrom = '', string $dateTo = ''): array
    {
        $conditions = ['oc.id = ol.order_id'];
        $params = [];

        if ($dateFrom !== '') {
            $conditions[] = 'date(oc.date_commande) >= :date_from';
            $params['date_from'] = $dateFrom;
        }

        if ($dateTo !== '') {
            $conditions[] = 'date(oc.date_commande) <= :date_to';
            $params['date_to'] = $dateTo;
        }

        $query = "
            SELECT
                p.nom AS produit,
                COUNT(DISTINCT oc.id) AS nombre_commandes
            FROM product p
            LEFT JOIN order_line ol ON ol.product_id = p.id
            LEFT JOIN order_collection oc ON " . implode(' AND ', $conditions) . "
            GROUP BY p.id, p.nom
            ORDER BY nombre_commandes DESC, p.nom
        ";

        $stmt = $this->db->prepare($query);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getLowStockAlerts(): array
    {
        $query = "
            SELECT
                p.id,
                p.nom AS produit,
                p.stock AS stock_actuel,
                c.libelle AS categorie,
                c.seuil_stock_bas AS seuil
            FROM product p
            JOIN category c ON c.id = p.category_id
            WHERE p.deleted_at IS NULL
              AND p.actif = 1
              AND p.stock < c.seuil_stock_bas
            ORDER BY (c.seuil_stock_bas - p.stock) DESC, p.stock ASC, p.nom ASC
        ";

        return $this->db->query($query)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getOverdueOrders(): array
    {
        $query = "
            SELECT
                oc.id,
                oc.date_commande,
                oc.date_livraison_prevue,
                oc.montant_total,
                c.nom AS client,
                COALESCE(
                    (
                        SELECT os.libelle
                        FROM order_history oh
                        JOIN order_status os ON os.id = oh.status_id
                        WHERE oh.order_id = oc.id
                        ORDER BY oh.date_status DESC, oh.id DESC
                        LIMIT 1
                    ),
                    'Creee'
                ) AS statut
            FROM order_collection oc
            JOIN customer c ON c.id = oc.customer_id
            WHERE oc.date_livraison_prevue IS NOT NULL
              AND datetime(oc.date_livraison_prevue) < datetime('now')
              AND COALESCE(
                    (
                        SELECT os.libelle
                        FROM order_history oh
                        JOIN order_status os ON os.id = oh.status_id
                        WHERE oh.order_id = oc.id
                        ORDER BY oh.date_status DESC, oh.id DESC
                        LIMIT 1
                    ),
                    'Creee'
                ) NOT IN ('Validee', 'Annulee')
            ORDER BY datetime(oc.date_livraison_prevue) ASC
        ";

        return $this->db->query($query)->fetchAll(PDO::FETCH_ASSOC);
    }
}
