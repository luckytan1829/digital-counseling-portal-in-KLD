<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

/**
 * InformationService Model — manages guidance information services, programs, seminars, and orientation activities.
 */
class InformationService
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getPdo();
        $this->ensureTableExists();
    }

    private function ensureTableExists(): void
    {
        $sql = "CREATE TABLE IF NOT EXISTS information_services (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            service_type VARCHAR(100) NOT NULL,
            description TEXT DEFAULT NULL,
            target_date DATE NOT NULL,
            target_time VARCHAR(60) DEFAULT NULL,
            venue VARCHAR(255) DEFAULT 'Guidance Office / Main Hall',
            target_audience VARCHAR(150) NOT NULL DEFAULT 'All Students',
            status ENUM('Planned', 'Open', 'Ongoing', 'Completed', 'Cancelled') NOT NULL DEFAULT 'Planned',
            created_by INT UNSIGNED DEFAULT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_svc_status (status),
            INDEX idx_svc_date (target_date)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
        $this->db->exec($sql);
    }

    /**
     * Get all information services with optional status/type filter.
     */
    public function all(?string $status = null): array
    {
        $sql = "SELECT * FROM information_services";
        $params = [];
        if ($status !== null && $status !== '' && $status !== 'all') {
            $sql .= " WHERE status = ?";
            $params[] = $status;
        }
        $sql .= " ORDER BY target_date ASC, id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get services relevant for students.
     */
    public function forStudent(string $studentYear = ''): array
    {
        $sql = "SELECT * FROM information_services 
                WHERE status IN ('Open', 'Planned', 'Ongoing')";
        $params = [];

        if ($studentYear !== '') {
            $sql .= " AND (target_audience = 'All Students' 
                          OR target_audience LIKE ? 
                          OR target_audience LIKE '%All%')";
            $params[] = '%' . $studentYear . '%';
        }

        $sql .= " ORDER BY CASE status 
                    WHEN 'Open' THEN 1 
                    WHEN 'Ongoing' THEN 2 
                    WHEN 'Planned' THEN 3 
                    ELSE 4 END, target_date ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM information_services WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare("INSERT INTO information_services 
            (title, service_type, description, target_date, target_time, venue, target_audience, status, created_by)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            trim($data['title']),
            trim($data['service_type'] ?? 'Guidance Activities'),
            trim($data['description'] ?? ''),
            $data['target_date'],
            trim($data['target_time'] ?? '') ?: null,
            trim($data['venue'] ?? '') ?: 'Guidance Office / Main Hall',
            trim($data['target_audience'] ?? 'All Students'),
            $data['status'] ?? 'Planned',
            $data['created_by'] ?? null
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $fields = [];
        $params = [];

        $allowed = ['title', 'service_type', 'description', 'target_date', 'target_time', 'venue', 'target_audience', 'status'];
        foreach ($allowed as $f) {
            if (array_key_exists($f, $data)) {
                $fields[] = "`$f` = ?";
                $params[] = $data[$f];
            }
        }

        if (empty($fields)) {
            return false;
        }

        $params[] = $id;
        $sql = "UPDATE information_services SET " . implode(', ', $fields) . " WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM information_services WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
