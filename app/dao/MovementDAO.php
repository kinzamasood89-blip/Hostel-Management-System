<?php
declare(strict_types=1);

final class MovementDAO
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function log(int $studentId, string $direction, int $loggedBy, string $note = ''): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO movements (student_id, direction, logged_at, logged_by, note) VALUES (?, ?, NOW(), ?, ?)'
        );
        $stmt->execute([$studentId, $direction, $loggedBy, $note]);
        return (int)$this->db->lastInsertId();
    }

    public function latestMovements(int $limit = 30): array
    {
        $stmt = $this->db->prepare(
            'SELECT m.*, s.roll_no, s.name AS student_name, u.full_name AS logged_by_name
             FROM movements m
             JOIN students s ON s.id = m.student_id
             JOIN users u ON u.id = m.logged_by
             ORDER BY m.logged_at DESC, m.id DESC
             LIMIT ?'
        );
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function currentStudentStates(): array
    {
        return $this->db->query(
            'SELECT s.id, s.roll_no, s.name,
                    COALESCE((SELECT m.direction FROM movements m WHERE m.student_id = s.id ORDER BY m.logged_at DESC, m.id DESC LIMIT 1), "IN") AS current_state,
                    (SELECT m.logged_at FROM movements m WHERE m.student_id = s.id ORDER BY m.logged_at DESC, m.id DESC LIMIT 1) AS last_logged_at
             FROM students s
             WHERE s.status = "Active"
             ORDER BY s.roll_no ASC'
        )->fetchAll();
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM movements WHERE id = ?');
        $stmt->execute([$id]);
    }
}
