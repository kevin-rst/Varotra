<?php

namespace app\models;
use PDO;

class UserModel {
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function findById($id) 
    {
        $query = "SELECT * FROM user WHERE id = ?";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findManagedById($id)
    {
        $query = "
            SELECT u.id, u.nom, u.email, u.role_id, u.actif, r.libelle AS role
            FROM user u
            JOIN role r ON r.id = u.role_id
            WHERE u.id = ? AND r.libelle <> 'admin'
        ";

        $stmt = $this->db->prepare($query);
        $stmt->execute([(int) $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findManagedUsers(array $filters, int $limit, int $offset): array
    {
        [$where, $params] = $this->buildManagedFilters($filters);
        $query = "
            SELECT u.id, u.nom, u.email, u.role_id, u.actif, r.libelle AS role
            FROM user u
            JOIN role r ON r.id = u.role_id{$where}
            ORDER BY u.id DESC
            LIMIT :limit OFFSET :offset
        ";

        $stmt = $this->db->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countManagedUsers(array $filters): int
    {
        [$where, $params] = $this->buildManagedFilters($filters);
        $stmt = $this->db->prepare("
            SELECT COUNT(*)
            FROM user u
            JOIN role r ON r.id = u.role_id{$where}
        ");
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    public function updateProfile($values) 
    {
        $query = "UPDATE user SET nom = ?, email = ? WHERE id = ?";

        $stmt = $this->db->prepare($query);
        return $stmt->execute([$values['nom'], $values['email'], $values['id']]);
    }

    public function emailExists($email, $excludeId = null)
    {
        $query = "SELECT 1 FROM user WHERE email = ?";
        $params = [$email];

        if ($excludeId !== null) {
            $query .= " AND id <> ?";
            $params[] = (int) $excludeId;
        }

        $query .= " LIMIT 1";

        $stmt = $this->db->prepare($query);
        $stmt->execute($params);

        return $stmt->fetchColumn() !== false;
    
    }

    public function create($nom, $email, $hash, $role)
    {
        $query = "INSERT INTO user (nom, email, mot_de_passe, role_id) VALUES (?, ?, ?, ?)";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$nom, $email, $hash, $role]);
        
        return $this->db->lastInsertId();
    }

    public function updateManaged(array $values, $passwordHash = null): bool
    {
        if ($passwordHash === null) {
            $query = "
                UPDATE user
                SET nom = ?, email = ?, role_id = ?
                WHERE id = ? AND role_id <> (SELECT id FROM role WHERE libelle = 'admin')
            ";
            $params = [$values['nom'], $values['email'], $values['role_id'], $values['id']];
        } else {
            $query = "
                UPDATE user
                SET nom = ?, email = ?, role_id = ?, mot_de_passe = ?
                WHERE id = ? AND role_id <> (SELECT id FROM role WHERE libelle = 'admin')
            ";
            $params = [$values['nom'], $values['email'], $values['role_id'], $passwordHash, $values['id']];
        }

        return $this->db->prepare($query)->execute($params);
    }

    public function setManagedActive(int $id, bool $active): bool
    {
        $stmt = $this->db->prepare("
            UPDATE user
            SET actif = ?
            WHERE id = ? AND role_id <> (SELECT id FROM role WHERE libelle = 'admin')
        ");

        return $stmt->execute([$active ? 1 : 0, $id]);
    }

    public function roleIsManaged($roleId): bool
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*)
            FROM role
            WHERE id = ? AND libelle <> 'admin'
        ");
        $stmt->execute([(int) $roleId]);

        return (int) $stmt->fetchColumn() > 0;
    }

    private function buildManagedFilters(array $filters): array
    {
        $conditions = ["r.libelle <> 'admin'"];
        $params = [];

        foreach (['nom' => 'search_nom', 'email' => 'search_email'] as $column => $key) {
            if ($filters[$key] !== '') {
                $conditions[] = "u.{$column} LIKE :{$column}";
                $params[$column] = '%' . $filters[$key] . '%';
            }
        }

        if ($filters['search_role'] !== '') {
            $conditions[] = 'u.role_id = :role_id';
            $params['role_id'] = $filters['search_role'];
        }

        if ($filters['search_actif'] !== '') {
            $conditions[] = 'u.actif = :actif';
            $params['actif'] = $filters['search_actif'];
        }

        return [' WHERE ' . implode(' AND ', $conditions), $params];
    }


    public function getUser($nom)
    {
        $query = "SELECT * FROM user WHERE nom = ? LIMIT 1";

        $stmt = $this->db->prepare($query);
        $stmt->execute([(string)$nom]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getUserByEmail($email)
    {
        $query = "SELECT * FROM user WHERE email = ? LIMIT 1";

        $stmt = $this->db->prepare($query);
        $stmt->execute([(string)$email]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updatePassword($email, $newPasswordHash)
    {
        $query = "UPDATE user SET mot_de_passe = ? WHERE email = ?";

        $stmt = $this->db->prepare($query);
        return $stmt->execute([$newPasswordHash, (string)$email]);
    }

    public function updatePasswordById($id, $newPasswordHash)
    {
        $query = "UPDATE user SET mot_de_passe = ? WHERE id = ?";

        $stmt = $this->db->prepare($query);
        return $stmt->execute([$newPasswordHash, (int)$id]);
    }

    public function isEmailVerified(int $id): bool
    {
        $stmt = $this->db->prepare("SELECT email_verified_at FROM user WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        $val = $stmt->fetchColumn();
        return $val !== false && $val !== null && $val !== '';
    }

    public function markEmailVerified(int $id): bool
    {
        $stmt = $this->db->prepare("UPDATE user SET email_verified_at = CURRENT_TIMESTAMP WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function setPendingEmail(int $id, string $nom, string $pendingEmail): bool
    {
        $stmt = $this->db->prepare("UPDATE user SET nom = ?, pending_email = ? WHERE id = ?");
        return $stmt->execute([$nom, $pendingEmail, $id]);
    }

    public function confirmPendingEmail(int $id, string $newEmail): bool
    {
        $stmt = $this->db->prepare("
            UPDATE user
            SET email = ?, pending_email = NULL, email_verified_at = CURRENT_TIMESTAMP
            WHERE id = ?
        ");
        return $stmt->execute([$newEmail, $id]);
    }
}