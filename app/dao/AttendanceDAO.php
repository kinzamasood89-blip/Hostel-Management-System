<?php
declare(strict_types=1);

final class AttendanceDAO
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function markSingle(int $studentId, string $date, string $status, int $markedBy, ?string $remarks = null): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO attendance (student_id, att_date, status, marked_by, remarks) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$studentId, $date, $status, $markedBy, $remarks]);
        return (int)$this->db->lastInsertId();
    }

    public function saveDayBulk(string $date, array $entries, int $markedBy): void
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO attendance (student_id, att_date, status, marked_by, remarks)
                 VALUES (?, ?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE status = VALUES(status), marked_by = VALUES(marked_by), remarks = VALUES(remarks)'
            );
            foreach ($entries as $studentId => $row) {
                $stmt->execute([
                    (int)$studentId,
                    $date,
                    $row['status'],
                    $markedBy,
                    $row['remarks'] ?? null,
                ]);
            }
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function getForDate(string $date): array
    {
        $stmt = $this->db->prepare('SELECT * FROM attendance WHERE att_date = ?');
        $stmt->execute([$date]);
        $map = [];
        foreach ($stmt->fetchAll() as $row) {
            $map[(int)$row['student_id']] = $row;
        }
        return $map;
    }

    public function listRecords(?int $studentId = null, ?string $fromDate = null, ?string $toDate = null, int $limit = ITEMS_PER_PAGE, int $offset = 0): array
    {
        $where = [];
        $params = [];
        if ($studentId !== null) {
            $where[] = 'a.student_id = ?';
            $params[] = $studentId;
        }
        if ($fromDate !== null && $fromDate !== '') {
            $where[] = 'a.att_date >= ?';
            $params[] = $fromDate;
        }
        if ($toDate !== null && $toDate !== '') {
            $where[] = 'a.att_date <= ?';
            $params[] = $toDate;
        }
        $sql = 'SELECT a.*, s.roll_no, s.name AS student_name, u.full_name AS marked_by_name
                FROM attendance a
                JOIN students s ON s.id = a.student_id
                JOIN users u ON u.id = a.marked_by'
            . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
            . ' ORDER BY a.att_date DESC, s.roll_no ASC LIMIT ? OFFSET ?';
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

    public function countRecords(?int $studentId = null, ?string $fromDate = null, ?string $toDate = null): int
    {
        $where = [];
        $params = [];
        if ($studentId !== null) {
            $where[] = 'student_id = ?';
            $params[] = $studentId;
        }
        if ($fromDate !== null && $fromDate !== '') {
            $where[] = 'att_date >= ?';
            $params[] = $fromDate;
        }
        if ($toDate !== null && $toDate !== '') {
            $where[] = 'att_date <= ?';
            $params[] = $toDate;
        }
        $sql = 'SELECT COUNT(*) FROM attendance' . ($where ? ' WHERE ' . implode(' AND ', $where) : '');
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public function studentSummary(int $studentId): array
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) AS total,
                    SUM(CASE WHEN status = "Present" THEN 1 ELSE 0 END) AS present_days,
                    SUM(CASE WHEN status = "Absent" THEN 1 ELSE 0 END) AS absent_days,
                    SUM(CASE WHEN status = "Leave" THEN 1 ELSE 0 END) AS leave_days
             FROM attendance WHERE student_id = ?'
        );
        $stmt->execute([$studentId]);
        $row = $stmt->fetch() ?: ['total' => 0, 'present_days' => 0, 'absent_days' => 0, 'leave_days' => 0];
        $total = (int)$row['total'];
        $present = (int)$row['present_days'];
        $pct = $total > 0 ? round(($present / $total) * 100, 1) : 0.0;
        return [
            'total' => $total,
            'present' => $present,
            'absent' => (int)$row['absent_days'],
            'leave' => (int)$row['leave_days'],
            'percentage' => $pct,
        ];
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM attendance WHERE id = ?');
        $stmt->execute([$id]);
    }
}
