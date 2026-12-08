<?php

namespace app\models;

use PDO;

class AuditLogModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function findLogs(string $keyword = '', ?int $lineFrom = null, ?int $lineTo = null): array
    {
        $conditions = [];
        $params = [];

        if ($keyword !== '') {
            $conditions[] = "(al.action LIKE :keyword
                              OR u.nom LIKE :keyword
                              OR u.email LIKE :keyword
                              OR r.libelle LIKE :keyword)";
            $params['keyword'] = '%' . $keyword . '%';
        }

        $sql = "SELECT
                    al.id,
                    al.date_action,
                    al.action,
                    u.id AS user_id,
                    u.nom AS user_name,
                    u.email AS user_email,
                    r.libelle AS user_role
                FROM audit_log al
                JOIN user u ON u.id = al.user_id
                JOIN role r ON r.id = u.role_id";

        if ($conditions) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }

        $sql .= ' ORDER BY al.date_action DESC, al.id DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $totalMatching = count($logs);

        if ($lineFrom !== null || $lineTo !== null) {
            $fromIndex = max(0, ($lineFrom ?? 1) - 1);
            $toIndex = $lineTo === null ? $totalMatching : min($lineTo, $totalMatching);
            $length = max(0, $toIndex - $fromIndex);
            $logs = array_slice($logs, $fromIndex, $length);
        }

        return [
            'logs' => $logs,
            'totalMatching' => $totalMatching,
        ];
    }

    public function countAll(): int
    {
        $sql = 'SELECT COUNT(*) FROM audit_log';

        return (int) $this->db->query($sql)->fetchColumn();
    }
}
