<?php
declare(strict_types=1);

final class FacilityDAO
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function allFacilities(): array
    {
        return $this->db->query('SELECT * FROM facilities ORDER BY id ASC')->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM facilities WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function insertFacility(string $name, string $description, string $status): int
    {
        $stmt = $this->db->prepare('INSERT INTO facilities (name, description, status) VALUES (?, ?, ?)');
        $stmt->execute([$name, $description, $status]);
        return (int)$this->db->lastInsertId();
    }

    public function updateFacility(int $id, string $name, string $description, string $status): void
    {
        $stmt = $this->db->prepare('UPDATE facilities SET name = ?, description = ?, status = ? WHERE id = ?');
        $stmt->execute([$name, $description, $status, $id]);
    }

    public function listMaintenance(): array
    {
        return $this->db->query(
            'SELECT m.*, f.name AS facility_name, u.full_name AS updated_by_name
             FROM maintenance_records m
             JOIN facilities f ON f.id = m.facility_id
             LEFT JOIN users u ON u.id = m.updated_by
             ORDER BY m.id DESC'
        )->fetchAll();
    }

    public function addMaintenance(int $facilityId, string $issue, string $status, string $reportedOn, ?string $resolvedOn, int $updatedBy): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO maintenance_records (facility_id, issue, status, reported_on, resolved_on, updated_by)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$facilityId, $issue, $status, $reportedOn, $resolvedOn ?: null, $updatedBy]);
        return (int)$this->db->lastInsertId();
    }

    public function updateMaintenanceStatus(int $id, string $status, int $updatedBy): void
    {
        $resolvedOn = ($status === 'Done') ? date('Y-m-d') : null;
        $stmt = $this->db->prepare('UPDATE maintenance_records SET status = ?, resolved_on = ?, updated_by = ? WHERE id = ?');
        $stmt->execute([$status, $resolvedOn, $updatedBy, $id]);
    }

    public function deleteFacility(int $id): void
    {
        $this->db->beginTransaction();
        try {
            $this->db->prepare('DELETE FROM maintenance_records WHERE facility_id = ?')->execute([$id]);
            $this->db->prepare('DELETE FROM facilities WHERE id = ?')->execute([$id]);
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function deleteMaintenance(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM maintenance_records WHERE id = ?');
        $stmt->execute([$id]);
    }
}
