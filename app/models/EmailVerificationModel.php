<?php

namespace app\models;

use PDO;

class EmailVerificationModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function create(int $userId, string $email, string $tokenHash, string $expiresAt): bool
    {
        $query = "INSERT INTO email_verification (user_id, email, token_hash, expires_at) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$userId, $email, $tokenHash, $expiresAt]);
    }

    public function issueToken(int $userId, string $email, int $ttlSeconds = 86400): string
    {
        $this->invalidateActiveForUser($userId);

        $rawToken = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $rawToken);
        $expiresAt = gmdate('Y-m-d H:i:s', time() + $ttlSeconds);

        $this->create($userId, $email, $tokenHash, $expiresAt);

        return $rawToken;
    }

    public function countRecentByUserId(int $userId, int $minutes = 15): int
    {
        $query = "
            SELECT COUNT(*)
            FROM email_verification
            WHERE user_id = ?
              AND created_at >= datetime('now', ?)
        ";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$userId, '-' . $minutes . ' minutes']);
        return (int) $stmt->fetchColumn();
    }

    public function findByTokenHash(string $tokenHash): ?array
    {
        $query = "SELECT * FROM email_verification WHERE token_hash = ? LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$tokenHash]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    public function markAsUsed(int $id): bool
    {
        $query = "UPDATE email_verification SET used_at = CURRENT_TIMESTAMP WHERE id = ? AND used_at IS NULL";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$id]);
    }

    public function invalidateActiveForUser(int $userId): bool
    {
        $query = "UPDATE email_verification SET used_at = CURRENT_TIMESTAMP WHERE user_id = ? AND used_at IS NULL";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$userId]);
    }

    public function validateToken(string $rawToken): array
    {
        if ($rawToken === '') {
            return [
                'ok' => false,
                'error' => 'Lien de vérification invalide.',
                'row' => null,
            ];
        }

        $tokenHash = hash('sha256', $rawToken);
        $row = $this->findByTokenHash($tokenHash);

        if (!$row) {
            return [
                'ok' => false,
                'error' => 'Lien de vérification invalide.',
                'row' => null,
            ];
        }

        if ($row['used_at'] !== null) {
            return [
                'ok' => false,
                'error' => 'Ce lien de vérification a déjà été utilisé.',
                'row' => $row,
            ];
        }

        if (strtotime($row['expires_at']) < time()) {
            return [
                'ok' => false,
                'error' => 'Ce lien de vérification a expiré.',
                'row' => $row,
            ];
        }

        return [
            'ok' => true,
            'error' => '',
            'row' => $row,
        ];
    }
}
