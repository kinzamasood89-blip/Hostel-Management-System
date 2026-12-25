<?php
declare(strict_types=1);

final class StudentDAO
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT s.*, u.username, u.email,
                    ra.id AS allocation_id, ra.room_id, r.room_no
             FROM students s
             LEFT JOIN users u ON u.id = s.user_id
             LEFT JOIN room_allocations ra ON ra.student_id = s.id AND ra.status = "Active"
             LEFT JOIN rooms r ON r.id = ra.room_id
             WHERE s.id = ?'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByUserId(int $userId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM students WHERE user_id = ? LIMIT 1');
        $stmt->execute([$userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByRollNo(string $rollNo, ?int $excludeId = null): ?array
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare('SELECT * FROM students WHERE roll_no = ? AND id != ? LIMIT 1');
            $stmt->execute([$rollNo, $excludeId]);
        } else {
            $stmt = $this->db->prepare('SELECT * FROM students WHERE roll_no = ? LIMIT 1');
            $stmt->execute([$rollNo]);
        }
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function countFiltered(string $search = '', string $status = ''): int
    {
        $where = [];
        $params = [];
        if ($search !== '') {
            $where[] = '(s.roll_no LIKE ? OR s.name LIKE ? OR s.program LIKE ?)';
            $like = '%' . $search . '%';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }
        if ($status !== '') {
            $where[] = 's.status = ?';
            $params[] = $status;
        }
        $sql = 'SELECT COUNT(*) FROM students s' . ($where ? ' WHERE ' . implode(' AND ', $where) : '');
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public function listFiltered(string $search = '', string $status = '', int $limit = ITEMS_PER_PAGE, int $offset = 0): array
    {
        $where = [];
        $params = [];
        if ($search !== '') {
            $where[] = '(s.roll_no LIKE ? OR s.name LIKE ? OR s.program LIKE ?)';
            $like = '%' . $search . '%';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }
        if ($status !== '') {
            $where[] = 's.status = ?';
            $params[] = $status;
        }
        $sql = 'SELECT s.*, u.username, r.room_no
                FROM students s
                LEFT JOIN users u ON u.id = s.user_id
                LEFT JOIN room_allocations ra ON ra.student_id = s.id AND ra.status = "Active"
                LEFT JOIN rooms r ON r.id = ra.room_id'
            . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
            . ' ORDER BY s.id DESC LIMIT ? OFFSET ?';
        $stmt = $this->db->prepare($sql);
        $idx = 1;
        foreach ($params as $p) {
            $stmt->bindValue($idx++, $p);
        }
        $stmt->bindValue($idx++, $limit, PDO::PARAM_INT);
        $stmt->bindValue($idx, $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function allActive(): array
    {
        return $this->db->query(
            'SELECT s.*, r.room_no, r.capacity AS room_capacity
             FROM students s
             LEFT JOIN room_allocations ra ON ra.student_id = s.id AND ra.status = "Active"
             LEFT JOIN rooms r ON r.id = ra.room_id
             WHERE s.status = "Active"
             ORDER BY s.roll_no ASC'
        )->fetchAll();
    }

    public function unallocatedActive(): array
    {
        return $this->db->query(
            'SELECT s.*
             FROM students s
             LEFT JOIN room_allocations ra ON ra.student_id = s.id AND ra.status = "Active"
             WHERE s.status = "Active" AND ra.id IS NULL
             ORDER BY s.roll_no ASC'
        )->fetchAll();
    }

    public function insert(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO students (user_id, roll_no, name, program, phone, guardian_name, guardian_phone, address, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['user_id'] ?? null,
            $data['roll_no'],
            $data['name'],
            $data['program'],
            $data['phone'],
            $data['guardian_name'],
            $data['guardian_phone'],
            $data['address'],
            $data['status'] ?? 'Active',
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $stmt = $this->db->prepare(
            'UPDATE students
             SET roll_no = ?, name = ?, program = ?, phone = ?, guardian_name = ?, guardian_phone = ?, address = ?, status = ?
             WHERE id = ?'
        );
        $stmt->execute([
            $data['roll_no'],
            $data['name'],
            $data['program'],
            $data['phone'],
            $data['guardian_name'],
            $data['guardian_phone'],
            $data['address'],
            $data['status'],
            $id,
        ]);
    }

    public function setStatus(int $id, string $status): void
    {
        $stmt = $this->db->prepare('UPDATE students SET status = ? WHERE id = ?');
        $stmt->execute([$status, $id]);
    }

    public function linkUser(int $studentId, int $userId): void
    {
        $stmt = $this->db->prepare('UPDATE students SET user_id = ? WHERE id = ?');
        $stmt->execute([$userId, $studentId]);
    }

    public function delete(int $id): void
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare('SELECT id, user_id FROM students WHERE id = ? FOR UPDATE');
            $stmt->execute([$id]);
            $student = $stmt->fetch();
            if (!$student) {
                throw new RuntimeException('Student record not found.');
            }

            $chk = $this->db->prepare('SELECT id FROM room_allocations WHERE student_id = ? AND status = "Active" LIMIT 1');
            $chk->execute([$id]);
            if ($chk->fetch()) {
                throw new RuntimeException('Cannot delete student: Vacate the room first.');
            }

            $this->db->prepare('DELETE p FROM payments p JOIN fees f ON f.id = p.fee_id WHERE f.student_id = ?')->execute([$id]);
            $this->db->prepare('DELETE FROM fees WHERE student_id = ?')->execute([$id]);
            $this->db->prepare('DELETE FROM attendance WHERE student_id = ?')->execute([$id]);
            $this->db->prepare('DELETE FROM movements WHERE student_id = ?')->execute([$id]);
            $this->db->prepare('DELETE FROM complaints WHERE student_id = ?')->execute([$id]);
            $this->db->prepare('DELETE FROM visitors WHERE student_id = ?')->execute([$id]);
            $this->db->prepare('DELETE FROM room_applications WHERE student_id = ?')->execute([$id]);
            $this->db->prepare('DELETE FROM room_allocations WHERE student_id = ?')->execute([$id]);
            $this->db->prepare('DELETE FROM students WHERE id = ?')->execute([$id]);

            if (!empty($student['user_id'])) {
                $uid = (int)$student['user_id'];
                $this->db->prepare('DELETE FROM notifications WHERE user_id = ?')->execute([$uid]);
                $this->db->prepare('DELETE FROM users WHERE id = ?')->execute([$uid]);
            }

            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }
}
