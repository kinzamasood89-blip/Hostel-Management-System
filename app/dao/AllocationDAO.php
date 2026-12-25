<?php
declare(strict_types=1);

final class AllocationDAO
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function assignRoom(int $studentId, int $roomId, int $allocatedBy): int
    {
        $this->db->beginTransaction();
        try {
            $stmtRoom = $this->db->prepare('SELECT * FROM rooms WHERE id = ? FOR UPDATE');
            $stmtRoom->execute([$roomId]);
            $room = $stmtRoom->fetch();
            if (!$room) {
                throw new RuntimeException('Selected room does not exist.');
            }
            if ($room['status'] !== 'Available' || (int)$room['occupied_beds'] >= (int)$room['capacity']) {
                throw new RuntimeException("Room {$room['room_no']} is not available for allocation (status: {$room['status']}).");
            }

            $stmtStu = $this->db->prepare('SELECT s.*, u.email FROM students s LEFT JOIN users u ON u.id = s.user_id WHERE s.id = ? FOR UPDATE');
            $stmtStu->execute([$studentId]);
            $student = $stmtStu->fetch();
            if (!$student || $student['status'] !== 'Active') {
                throw new RuntimeException('Student record not found or inactive.');
            }

            $stmtCheck = $this->db->prepare('SELECT id FROM room_allocations WHERE student_id = ? AND status = "Active" FOR UPDATE');
            $stmtCheck->execute([$studentId]);
            if ($stmtCheck->fetch()) {
                throw new RuntimeException('Student already has an active room allocation.');
            }

            $stmtIns = $this->db->prepare(
                'INSERT INTO room_allocations (student_id, room_id, allocated_by, allocated_at, status, active_flag)
                 VALUES (?, ?, ?, NOW(), "Active", 1)'
            );
            $stmtIns->execute([$studentId, $roomId, $allocatedBy]);
            $allocId = (int)$this->db->lastInsertId();

            $newBeds = (int)$room['occupied_beds'] + 1;
            $newStatus = ($newBeds >= (int)$room['capacity']) ? 'Occupied' : 'Available';
            $stmtUpd = $this->db->prepare('UPDATE rooms SET occupied_beds = ?, status = ? WHERE id = ?');
            $stmtUpd->execute([$newBeds, $newStatus, $roomId]);

            $this->db->commit();

            EventDispatcher::getInstance()->dispatch('RoomAllocated', [
                'user_id' => $student['user_id'] ? (int)$student['user_id'] : 0,
                'email' => $student['email'] ?? '',
                'student_name' => $student['name'],
                'room_no' => $room['room_no'],
            ]);

            return $allocId;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function vacate(int $allocationId): void
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare('SELECT * FROM room_allocations WHERE id = ? FOR UPDATE');
            $stmt->execute([$allocationId]);
            $alloc = $stmt->fetch();
            if (!$alloc || $alloc['status'] !== 'Active') {
                throw new RuntimeException('Active allocation record not found.');
            }

            $stmtRoom = $this->db->prepare('SELECT * FROM rooms WHERE id = ? FOR UPDATE');
            $stmtRoom->execute([(int)$alloc['room_id']]);
            $room = $stmtRoom->fetch();

            $this->db->prepare(
                'UPDATE room_allocations SET status = "Vacated", active_flag = NULL, vacated_at = NOW() WHERE id = ?'
            )->execute([$allocationId]);

            if ($room) {
                $newBeds = max(0, (int)$room['occupied_beds'] - 1);
                $newStatus = $room['status'];
                if ($room['status'] !== 'Maintenance') {
                    $newStatus = ($newBeds >= (int)$room['capacity']) ? 'Occupied' : 'Available';
                }
                $this->db->prepare('UPDATE rooms SET occupied_beds = ?, status = ? WHERE id = ?')
                    ->execute([$newBeds, $newStatus, (int)$room['id']]);
            }

            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function getActiveForStudent(int $studentId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT ra.*, r.room_no, r.capacity, r.occupied_beds, r.status AS room_status, u.full_name AS allocated_by_name
             FROM room_allocations ra
             JOIN rooms r ON r.id = ra.room_id
             JOIN users u ON u.id = ra.allocated_by
             WHERE ra.student_id = ? AND ra.status = "Active"
             LIMIT 1'
        );
        $stmt->execute([$studentId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function listAllocations(string $status = 'Active', int $limit = ITEMS_PER_PAGE, int $offset = 0): array
    {
        $sql = 'SELECT ra.*, s.roll_no, s.name AS student_name, r.room_no, u.full_name AS allocated_by_name
                FROM room_allocations ra
                JOIN students s ON s.id = ra.student_id
                JOIN rooms r ON r.id = ra.room_id
                JOIN users u ON u.id = ra.allocated_by';
        if ($status !== '') {
            $sql .= ' WHERE ra.status = ? ORDER BY ra.id DESC LIMIT ? OFFSET ?';
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(1, $status);
            $stmt->bindValue(2, $limit, PDO::PARAM_INT);
            $stmt->bindValue(3, $offset, PDO::PARAM_INT);
        } else {
            $sql .= ' ORDER BY ra.id DESC LIMIT ? OFFSET ?';
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(1, $limit, PDO::PARAM_INT);
            $stmt->bindValue(2, $offset, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countAllocations(string $status = 'Active'): int
    {
        if ($status !== '') {
            $stmt = $this->db->prepare('SELECT COUNT(*) FROM room_allocations WHERE status = ?');
            $stmt->execute([$status]);
            return (int)$stmt->fetchColumn();
        }
        return (int)$this->db->query('SELECT COUNT(*) FROM room_allocations')->fetchColumn();
    }

    // Room Applications
    public function createApplication(int $studentId, ?int $preferredRoomId, string $remarks = ''): int
    {
        $stmt = $this->db->prepare('SELECT id FROM room_applications WHERE student_id = ? AND status = "Pending" LIMIT 1');
        $stmt->execute([$studentId]);
        if ($stmt->fetch()) {
            throw new RuntimeException('You already have a pending room application.');
        }
        $ins = $this->db->prepare(
            'INSERT INTO room_applications (student_id, preferred_room_id, status, remarks) VALUES (?, ?, "Pending", ?)'
        );
        $ins->execute([$studentId, $preferredRoomId ?: null, $remarks]);
        return (int)$this->db->lastInsertId();
    }

    public function listApplicationsForStudent(int $studentId): array
    {
        $stmt = $this->db->prepare(
            'SELECT a.*, r.room_no AS preferred_room_no, u.full_name AS processed_by_name
             FROM room_applications a
             LEFT JOIN rooms r ON r.id = a.preferred_room_id
             LEFT JOIN users u ON u.id = a.processed_by
             WHERE a.student_id = ?
             ORDER BY a.id DESC'
        );
        $stmt->execute([$studentId]);
        return $stmt->fetchAll();
    }

    public function listPendingApplications(): array
    {
        return $this->db->query(
            'SELECT a.*, s.roll_no, s.name AS student_name, r.room_no AS preferred_room_no
             FROM room_applications a
             JOIN students s ON s.id = a.student_id
             LEFT JOIN rooms r ON r.id = a.preferred_room_id
             WHERE a.status = "Pending"
             ORDER BY a.id ASC'
        )->fetchAll();
    }

    public function findApplicationById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT a.*, s.roll_no, s.name AS student_name
             FROM room_applications a
             JOIN students s ON s.id = a.student_id
             WHERE a.id = ?'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function processApplication(int $id, string $status, int $userId, string $remarks = ''): void
    {
        $stmt = $this->db->prepare(
            'UPDATE room_applications SET status = ?, remarks = ?, processed_by = ?, processed_at = NOW() WHERE id = ?'
        );
        $stmt->execute([$status, $remarks, $userId, $id]);
    }

    public function deleteApplication(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM room_applications WHERE id = ?');
        $stmt->execute([$id]);
    }
}
