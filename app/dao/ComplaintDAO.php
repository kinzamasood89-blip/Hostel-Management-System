<?php
declare(strict_types=1);

final class ComplaintDAO
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create(int $studentId, string $category, string $subject, string $description): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO complaints (student_id, category, subject, description, status)
             VALUES (?, ?, ?, ?, "Pending")'
        );
        $stmt->execute([$studentId, $category, $subject, $description]);
        return (int)$this->db->lastInsertId();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT c.*, s.roll_no, s.name AS student_name, s.user_id, u.email, ub.full_name AS updated_by_name
             FROM complaints c
             JOIN students s ON s.id = c.student_id
             LEFT JOIN users u ON u.id = s.user_id
             LEFT JOIN users ub ON ub.id = c.updated_by
             WHERE c.id = ?'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function updateStatus(int $id, string $status, string $remarks, int $updatedBy): void
    {
        $complaint = $this->findById($id);
        if (!$complaint) {
            throw new RuntimeException('Complaint not found.');
        }
        $stmt = $this->db->prepare(
            'UPDATE complaints SET status = ?, remarks = ?, updated_by = ?, updated_at = NOW() WHERE id = ?'
        );
        $stmt->execute([$status, $remarks, $updatedBy, $id]);

        EventDispatcher::getInstance()->dispatch('ComplaintStatusChanged', [
            'user_id' => $complaint['user_id'] ? (int)$complaint['user_id'] : 0,
            'email' => $complaint['email'] ?? '',
            'complaint_id' => $id,
            'subject' => $complaint['subject'],
            'status' => $status,
            'remarks' => $remarks,
        ]);
    }

    public function countFiltered(string $status = '', ?int $studentId = null): int
    {
        $where = [];
        $params = [];
        if ($status !== '') {
            $where[] = 'status = ?';
            $params[] = $status;
        }
        if ($studentId !== null) {
            $where[] = 'student_id = ?';
            $params[] = $studentId;
        }
        $sql = 'SELECT COUNT(*) FROM complaints' . ($where ? ' WHERE ' . implode(' AND ', $where) : '');
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public function listFiltered(string $status = '', ?int $studentId = null, int $limit = ITEMS_PER_PAGE, int $offset = 0): array
    {
        $where = [];
        $params = [];
        if ($status !== '') {
            $where[] = 'c.status = ?';
            $params[] = $status;
        }
        if ($studentId !== null) {
            $where[] = 'c.student_id = ?';
            $params[] = $studentId;
        }
        $sql = 'SELECT c.*, s.roll_no, s.name AS student_name
                FROM complaints c
                JOIN students s ON s.id = c.student_id'
            . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
            . ' ORDER BY c.id DESC LIMIT ? OFFSET ?';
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

    public function countOpen(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM complaints WHERE status IN ("Pending", "In Progress")')->fetchColumn();
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM complaints WHERE id = ?');
        $stmt->execute([$id]);
    }
}
