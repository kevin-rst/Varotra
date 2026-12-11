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

    public function findLogs(
        string $keyword = '',
        ?string $dateFrom = null,
        ?string $dateTo = null,
        int $limit = 10,
        int $offset = 0
    ): array {
        $conditions = [];
        $params = [];

        if ($keyword !== '') {
            $conditions[] = "(al.action LIKE :keyword
                              OR u.nom LIKE :keyword
                              OR u.email LIKE :keyword
                              OR r.libelle LIKE :keyword)";
            $params['keyword'] = '%' . $keyword . '%';
        }

        if ($dateFrom !== null && $dateFrom !== '') {
            $conditions[] = 'datetime(al.date_action) >= datetime(:date_from)';
            $params['date_from'] = $dateFrom;
        }

        if ($dateTo !== null && $dateTo !== '') {
            $conditions[] = 'datetime(al.date_action) <= datetime(:date_to)';
            $params['date_to'] = $dateTo;
        }

        $where = $conditions ? ' WHERE ' . implode(' AND ', $conditions) : '';

        $countSql = "SELECT COUNT(*)
                     FROM audit_log al
                     LEFT JOIN user u ON u.id = al.user_id
                     LEFT JOIN role r ON r.id = u.role_id{$where}";
        $countStmt = $this->db->prepare($countSql);
        $countStmt->execute($params);
        $totalMatching = (int) $countStmt->fetchColumn();

        $sql = "SELECT
                    al.id,
                    al.date_action,
                    al.action,
                    u.id AS user_id,
                    u.nom AS user_name,
                    u.email AS user_email,
                    r.libelle AS user_role
                FROM audit_log al
                LEFT JOIN user u ON u.id = al.user_id
                LEFT JOIN role r ON r.id = u.role_id{$where}
                ORDER BY al.date_action DESC, al.id DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'logs' => $stmt->fetchAll(PDO::FETCH_ASSOC),
            'totalMatching' => $totalMatching,
        ];
    }

    public function countAll(): int
    {
        $sql = 'SELECT COUNT(*) FROM audit_log';

        return (int) $this->db->query($sql)->fetchColumn();
    }

    public function logFailedLogin(?int $userId, string $email): void
    {
        $email = trim($email);
        $email = preg_replace('/[\r\n\x00]/', '', $email) ?? '';
        $email = mb_substr($email, 0, 254);

        $action = $email !== ''
            ? "Échec de connexion pour l'adresse : {$email}"
            : 'Échec de connexion avec des identifiants incomplets';

        $this->logAction($userId, $action);
    }

    public function logAction(?int $userId, string $action): bool
    {
        $action = trim($action);
        $action = preg_replace('/[\r\n\x00]/', ' ', $action) ?? '';
        $action = mb_substr($action, 0, 255);

        $stmt = $this->db->prepare(
            "INSERT INTO audit_log (user_id, action, date_action) VALUES (?, ?, datetime('now'))"
        );
        return $stmt->execute([$userId, $action]);
    }
}
