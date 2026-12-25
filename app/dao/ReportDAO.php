<?php
declare(strict_types=1);

final class ReportDAO
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function logReport(string $type, int $userId): void
    {
        $stmt = $this->db->prepare('INSERT INTO reports_log (report_type, generated_by, generated_at) VALUES (?, ?, NOW())');
        $stmt->execute([$type, $userId]);
    }

    public function recentLogs(int $limit = 15): array
    {
        $stmt = $this->db->prepare(
            'SELECT rl.*, u.full_name AS generated_by_name
             FROM reports_log rl
             JOIN users u ON u.id = rl.generated_by
             ORDER BY rl.id DESC LIMIT ?'
        );
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function studentReport(string $status = ''): array
    {
        $sql = 'SELECT s.roll_no, s.name, s.program, s.phone, s.guardian_name, s.guardian_phone, s.status,
                       COALESCE(r.room_no, "Unallocated") AS room_no
                FROM students s
                LEFT JOIN room_allocations ra ON ra.student_id = s.id AND ra.status = "Active"
                LEFT JOIN rooms r ON r.id = ra.room_id';
        if ($status !== '') {
            $sql .= ' WHERE s.status = ? ORDER BY s.roll_no ASC';
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$status]);
            return $stmt->fetchAll();
        }
        return $this->db->query($sql . ' ORDER BY s.roll_no ASC')->fetchAll();
    }

    public function roomOccupancyReport(string $status = ''): array
    {
        $sql = 'SELECT r.room_no, r.capacity, r.occupied_beds, (r.capacity - r.occupied_beds) AS free_beds, r.status,
                       GROUP_CONCAT(CONCAT(s.roll_no, " (", s.name, ")") SEPARATOR ", ") AS occupants
                FROM rooms r
                LEFT JOIN room_allocations ra ON ra.room_id = r.id AND ra.status = "Active"
                LEFT JOIN students s ON s.id = ra.student_id';
        if ($status !== '') {
            $sql .= ' WHERE r.status = ? GROUP BY r.id ORDER BY r.room_no ASC';
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$status]);
            return $stmt->fetchAll();
        }
        return $this->db->query($sql . ' GROUP BY r.id ORDER BY r.room_no ASC')->fetchAll();
    }

    public function feeStatusReport(string $status = ''): array
    {
        $sql = 'SELECT s.roll_no, s.name AS student_name, f.fee_title, f.total_amount, f.amount_paid,
                       (f.total_amount - f.amount_paid) AS remaining, f.status, f.due_date, f.payment_date
                FROM fees f
                JOIN students s ON s.id = f.student_id';
        if ($status !== '') {
            $sql .= ' WHERE f.status = ? ORDER BY f.due_date ASC';
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$status]);
            return $stmt->fetchAll();
        }
        return $this->db->query($sql . ' ORDER BY f.due_date ASC')->fetchAll();
    }

    public function attendanceReport(string $fromDate, string $toDate): array
    {
        $stmt = $this->db->prepare(
            'SELECT a.att_date, s.roll_no, s.name AS student_name, a.status, a.remarks
             FROM attendance a
             JOIN students s ON s.id = a.student_id
             WHERE a.att_date BETWEEN ? AND ?
             ORDER BY a.att_date DESC, s.roll_no ASC'
        );
        $stmt->execute([$fromDate, $toDate]);
        return $stmt->fetchAll();
    }

    public function complaintsReport(string $status = ''): array
    {
        $sql = 'SELECT c.id, s.roll_no, s.name AS student_name, c.category, c.subject, c.status, c.remarks, c.created_at
                FROM complaints c
                JOIN students s ON s.id = c.student_id';
        if ($status !== '') {
            $sql .= ' WHERE c.status = ? ORDER BY c.id DESC';
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$status]);
            return $stmt->fetchAll();
        }
        return $this->db->query($sql . ' ORDER BY c.id DESC')->fetchAll();
    }

    public function visitorsReport(string $fromDate, string $toDate): array
    {
        $stmt = $this->db->prepare(
            'SELECT v.visit_date, v.visitor_name, v.visitor_phone, s.roll_no, s.name AS student_name,
                    v.purpose, v.time_in, v.time_out, v.status
             FROM visitors v
             JOIN students s ON s.id = v.student_id
             WHERE v.visit_date BETWEEN ? AND ?
             ORDER BY v.visit_date DESC, v.id DESC'
        );
        $stmt->execute([$fromDate, $toDate]);
        return $stmt->fetchAll();
    }
}
