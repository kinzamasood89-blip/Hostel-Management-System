<?php
declare(strict_types=1);

final class FeeDAO
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT f.*, s.roll_no, s.name AS student_name, s.user_id
             FROM fees f
             JOIN students s ON s.id = f.student_id
             WHERE f.id = ?'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function insert(int $studentId, string $title, float $totalAmount, string $dueDate): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO fees (student_id, fee_title, total_amount, amount_paid, status, due_date)
             VALUES (?, ?, ?, 0.00, "Unpaid", ?)'
        );
        $stmt->execute([$studentId, $title, $totalAmount, $dueDate]);
        return (int)$this->db->lastInsertId();
    }

    public function countFiltered(string $status = '', ?int $studentId = null): int
    {
        $where = [];
        $params = [];
        if ($status !== '') {
            $where[] = 'f.status = ?';
            $params[] = $status;
        }
        if ($studentId !== null) {
            $where[] = 'f.student_id = ?';
            $params[] = $studentId;
        }
        $sql = 'SELECT COUNT(*) FROM fees f' . ($where ? ' WHERE ' . implode(' AND ', $where) : '');
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public function listFiltered(string $status = '', ?int $studentId = null, int $limit = ITEMS_PER_PAGE, int $offset = 0): array
    {
        $where = [];
        $params = [];
        if ($status !== '') {
            $where[] = 'f.status = ?';
            $params[] = $status;
        }
        if ($studentId !== null) {
            $where[] = 'f.student_id = ?';
            $params[] = $studentId;
        }
        $sql = 'SELECT f.*, s.roll_no, s.name AS student_name
                FROM fees f
                JOIN students s ON s.id = f.student_id'
            . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
            . ' ORDER BY f.id DESC LIMIT ? OFFSET ?';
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

    public function listPendingDues(): array
    {
        return $this->db->query(
            'SELECT f.*, s.roll_no, s.name AS student_name, s.phone,
                    (f.total_amount - f.amount_paid) AS remaining_amount
             FROM fees f
             JOIN students s ON s.id = f.student_id
             WHERE f.status IN ("Unpaid", "Partial")
             ORDER BY f.due_date ASC, f.id DESC'
        )->fetchAll();
    }

    public function totalPendingDuesAmount(): float
    {
        return (float)$this->db->query(
            'SELECT COALESCE(SUM(total_amount - amount_paid), 0) FROM fees WHERE status IN ("Unpaid", "Partial")'
        )->fetchColumn();
    }

    public function countPendingDues(): int
    {
        return (int)$this->db->query(
            'SELECT COUNT(*) FROM fees WHERE status IN ("Unpaid", "Partial")'
        )->fetchColumn();
    }

    public function delete(int $id): void
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare('SELECT id FROM fees WHERE id = ? FOR UPDATE');
            $stmt->execute([$id]);
            if (!$stmt->fetch()) {
                throw new RuntimeException('Fee record not found.');
            }
            $chk = $this->db->prepare('SELECT COUNT(*) FROM payments WHERE fee_id = ?');
            $chk->execute([$id]);
            if ((int)$chk->fetchColumn() > 0) {
                throw new RuntimeException('Cannot delete fee: Delete the payments first.');
            }
            $this->db->prepare('DELETE FROM fees WHERE id = ?')->execute([$id]);
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }
}
