<?php
declare(strict_types=1);

final class UserDAO
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT u.*, r.name AS role_name, st.staff_code, st.designation
             FROM users u
             JOIN roles r ON r.id = u.role_id
             LEFT JOIN staff st ON st.user_id = u.id
             WHERE u.id = ?'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByUsernameOrEmail(string $login): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT u.*, r.name AS role_name
             FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE u.username = ? OR u.email = ?
             LIMIT 1'
        );
        $stmt->execute([$login, $login]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function existsUsernameOrEmail(string $username, string $email, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare('SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ? LIMIT 1');
            $stmt->execute([$username, $email, $excludeId]);
        } else {
            $stmt = $this->db->prepare('SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1');
            $stmt->execute([$username, $email]);
        }
        return (bool)$stmt->fetch();
    }

    public function findRoleByName(string $name): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM roles WHERE name = ? LIMIT 1');
        $stmt->execute([$name]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function allRoles(): array
    {
        return $this->db->query('SELECT * FROM roles ORDER BY id')->fetchAll();
    }

    public function insert(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (username, email, password_hash, role_id, full_name, phone, is_active)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['username'],
            $data['email'],
            $data['password_hash'],
            $data['role_id'],
            $data['full_name'],
            $data['phone'] ?? null,
            $data['is_active'] ?? 1,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function updateLastLogin(int $id): void
    {
        $stmt = $this->db->prepare('UPDATE users SET last_login = NOW() WHERE id = ?');
        $stmt->execute([$id]);
    }

    public function toggleActive(int $id, int $isActive): void
    {
        $stmt = $this->db->prepare('UPDATE users SET is_active = ? WHERE id = ?');
        $stmt->execute([$isActive, $id]);
    }

    public function listAll(int $limit = ITEMS_PER_PAGE, int $offset = 0): array
    {
        $stmt = $this->db->prepare(
            'SELECT u.id, u.username, u.email, u.full_name, u.phone, u.is_active, u.last_login, u.created_at,
                    r.name AS role_name, st.staff_code, st.designation
             FROM users u
             JOIN roles r ON r.id = u.role_id
             LEFT JOIN staff st ON st.user_id = u.id
             ORDER BY u.id DESC
             LIMIT ? OFFSET ?'
        );
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->bindValue(2, $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countAll(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM users')->fetchColumn();
    }

    public function deleteStaff(int $id, int $currentUserId): void
    {
        if ($id === $currentUserId) {
            throw new RuntimeException('You cannot delete your own logged-in account.');
        }
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                'SELECT u.id, r.name AS role_name
                 FROM users u JOIN roles r ON r.id = u.role_id
                 WHERE u.id = ? FOR UPDATE'
            );
            $stmt->execute([$id]);
            $user = $stmt->fetch();
            if (!$user) {
                throw new RuntimeException('User account not found.');
            }
            if ($user['role_name'] === 'student') {
                throw new RuntimeException('Delete student accounts from Student Records.');
            }
            if ($user['role_name'] === 'admin') {
                $adminCount = (int)$this->db->query(
                    'SELECT COUNT(*) FROM users u JOIN roles r ON r.id = u.role_id WHERE r.name = "admin"'
                )->fetchColumn();
                if ($adminCount <= 1) {
                    throw new RuntimeException('Cannot delete the last administrator account.');
                }
            }

            $this->db->prepare('DELETE FROM notifications WHERE user_id = ?')->execute([$id]);
            $this->db->prepare('DELETE FROM staff WHERE user_id = ?')->execute([$id]);
            $this->db->prepare('DELETE FROM users WHERE id = ?')->execute([$id]);
            $this->db->commit();
        } catch (PDOException $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            if ($e->getCode() === '23000') {
                throw new RuntimeException('Cannot delete user because they have historical activity logs (allocations, attendance, visitors, movements, or reports). Disable the account instead.');
            }
            throw $e;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }
}
