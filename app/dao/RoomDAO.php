<?php
declare(strict_types=1);

final class RoomDAO
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM rooms WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByRoomNo(string $roomNo, ?int $excludeId = null): ?array
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare('SELECT * FROM rooms WHERE room_no = ? AND id != ? LIMIT 1');
            $stmt->execute([$roomNo, $excludeId]);
        } else {
            $stmt = $this->db->prepare('SELECT * FROM rooms WHERE room_no = ? LIMIT 1');
            $stmt->execute([$roomNo]);
        }
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function countFiltered(string $status = ''): int
    {
        if ($status !== '') {
            $stmt = $this->db->prepare('SELECT COUNT(*) FROM rooms WHERE status = ?');
            $stmt->execute([$status]);
            return (int)$stmt->fetchColumn();
        }
        return (int)$this->db->query('SELECT COUNT(*) FROM rooms')->fetchColumn();
    }

    public function listFiltered(string $status = '', int $limit = ITEMS_PER_PAGE, int $offset = 0): array
    {
        if ($status !== '') {
            $stmt = $this->db->prepare('SELECT * FROM rooms WHERE status = ? ORDER BY room_no ASC LIMIT ? OFFSET ?');
            $stmt->bindValue(1, $status);
            $stmt->bindValue(2, $limit, PDO::PARAM_INT);
            $stmt->bindValue(3, $offset, PDO::PARAM_INT);
        } else {
            $stmt = $this->db->prepare('SELECT * FROM rooms ORDER BY room_no ASC LIMIT ? OFFSET ?');
            $stmt->bindValue(1, $limit, PDO::PARAM_INT);
            $stmt->bindValue(2, $offset, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function availableRooms(): array
    {
        return $this->db->query(
            'SELECT * FROM rooms WHERE status = "Available" AND occupied_beds < capacity ORDER BY room_no ASC'
        )->fetchAll();
    }

    public function insert(string $roomNo, int $capacity, string $status = 'Available'): int
    {
        $stmt = $this->db->prepare('INSERT INTO rooms (room_no, capacity, occupied_beds, status) VALUES (?, ?, 0, ?)');
        $stmt->execute([$roomNo, $capacity, $status]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, string $roomNo, int $capacity, string $status): void
    {
        $room = $this->findById($id);
        if (!$room) {
            throw new RuntimeException('Room not found.');
        }
        $occupied = (int)$room['occupied_beds'];
        if ($capacity < $occupied) {
            throw new InvalidArgumentException("Capacity ({$capacity}) cannot be less than occupied beds ({$occupied}).");
        }
        if ($status !== 'Maintenance') {
            $status = ($occupied >= $capacity) ? 'Occupied' : 'Available';
        }
        $stmt = $this->db->prepare('UPDATE rooms SET room_no = ?, capacity = ?, status = ? WHERE id = ?');
        $stmt->execute([$roomNo, $capacity, $status, $id]);
    }

    public function setStatus(int $id, string $status): void
    {
        $stmt = $this->db->prepare('UPDATE rooms SET status = ? WHERE id = ?');
        $stmt->execute([$status, $id]);
    }

    public function countsByStatus(): array
    {
        $rows = $this->db->query('SELECT status, COUNT(*) AS cnt FROM rooms GROUP BY status')->fetchAll();
        $out = ['Available' => 0, 'Occupied' => 0, 'Maintenance' => 0];
        foreach ($rows as $r) {
            $out[$r['status']] = (int)$r['cnt'];
        }
        return $out;
    }

    public function delete(int $id): void
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare('SELECT id FROM rooms WHERE id = ? FOR UPDATE');
            $stmt->execute([$id]);
            if (!$stmt->fetch()) {
                throw new RuntimeException('Room not found.');
            }

            $chk = $this->db->prepare('SELECT id FROM room_allocations WHERE room_id = ? AND status = "Active" LIMIT 1');
            $chk->execute([$id]);
            if ($chk->fetch()) {
                throw new RuntimeException('Cannot delete room: Active allocation exists. Vacate residents first.');
            }

            $this->db->prepare('UPDATE room_applications SET preferred_room_id = NULL WHERE preferred_room_id = ?')->execute([$id]);
            $this->db->prepare('DELETE FROM room_allocations WHERE room_id = ?')->execute([$id]);
            $this->db->prepare('DELETE FROM rooms WHERE id = ?')->execute([$id]);

            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }
}
