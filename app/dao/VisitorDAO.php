<?php
declare(strict_types=1);

final class VisitorDAO
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO visitors (visitor_name, visitor_phone, student_id, purpose, visit_date, time_in, time_out, registered_by, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['visitor_name'],
            $data['visitor_phone'],
            $data['student_id'],
            $data['purpose'],
            $data['visit_date'],
            $data['time_in'] ?? null,
            $data['time_out'] ?? null,
            $data['registered_by'],
            $data['status'] ?? 'Expected',
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function checkIn(int $id): void
    {
        $stmt = $this->db->prepare(
            'UPDATE visitors SET status = "Checked In", time_in = COALESCE(time_in, CURTIME()) WHERE id = ? AND status = "Expected"'
        );
        $stmt->execute([$id]);
    }

    public function checkOut(int $id): void
    {
        $stmt = $this->db->prepare(
            'UPDATE visitors SET status = "Checked Out", time_out = CURTIME() WHERE id = ? AND status = "Checked In"'
        );
        $stmt->execute([$id]);
    }

    public function countFiltered(string $date = '', string $status = '', ?int $studentId = null): int
    {
        $where = [];
        $params = [];
        if ($date !== '') {
            $where[] = 'visit_date = ?';
            $params[] = $date;
        }
        if ($status !== '') {
            $where[] = 'status = ?';
            $params[] = $status;
        }
        if ($studentId !== null) {
            $where[] = 'student_id = ?';
            $params[] = $studentId;
        }
        $sql = 'SELECT COUNT(*) FROM visitors' . ($where ? ' WHERE ' . implode(' AND ', $where) : '');
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public function listFiltered(string $date = '', string $status = '', ?int $studentId = null, int $limit = ITEMS_PER_PAGE, int $offset = 0): array
    {
        $where = [];
        $params = [];
        if ($date !== '') {
            $where[] = 'v.visit_date = ?';
            $params[] = $date;
        }
        if ($status !== '') {
            $where[] = 'v.status = ?';
            $params[] = $status;
        }
        if ($studentId !== null) {
            $where[] = 'v.student_id = ?';
            $params[] = $studentId;
        }
        $sql = 'SELECT v.*, s.roll_no, s.name AS student_name, u.full_name AS registered_by_name
                FROM visitors v
                JOIN students s ON s.id = v.student_id
                JOIN users u ON u.id = v.registered_by'
            . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
            . ' ORDER BY v.visit_date DESC, v.id DESC LIMIT ? OFFSET ?';
        $stmt = $this->db->prepare($sql);
        $i = 1;
        foreach ($params as $p) {
            $stmt->bindValue($i++, $p);
        }
        $stmt->bindValue($i++, $limit, PDO::PARAM_INT);
        $stmt->bindValue($i, $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countToday(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM visitors WHERE visit_date = CURDATE()')->fetchColumn();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM visitors WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM visitors WHERE id = ?');
        $stmt->execute([$id]);
    }
}
