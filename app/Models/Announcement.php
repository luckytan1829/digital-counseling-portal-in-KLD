<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

/**
 * Announcement Model — manages guidance memos and official announcements.
 */
class Announcement
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getPdo();
        $this->ensureTableExists();
    }

    /**
     * Ensure announcements table exists with correct schema and default records.
     */
    private function ensureTableExists(): void
    {
        $sql = "CREATE TABLE IF NOT EXISTS `announcements` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `title` VARCHAR(255) NOT NULL,
            `description` TEXT NOT NULL,
            `audience` VARCHAR(100) NOT NULL DEFAULT 'All Staff & Students',
            `priority` VARCHAR(50) NOT NULL DEFAULT 'General',
            `author` VARCHAR(150) NOT NULL DEFAULT 'Head Guidance Counselor',
            `status` VARCHAR(50) NOT NULL DEFAULT 'Published',
            `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
        
        $this->db->exec($sql);

        // Check if table is empty, seed defaults
        $count = (int) $this->db->query("SELECT COUNT(*) FROM `announcements`")->fetchColumn();
        if ($count === 0) {
            $stmt = $this->db->prepare("INSERT INTO `announcements` (`title`, `description`, `audience`, `priority`, `author`, `status`, `created_at`) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                'Counselor Documentation & Session Guidelines',
                'All handling counselors are reminded to complete and file detailed session notes within 24 hours of concluding each student counseling appointment. Ensure confidentiality guidelines are strictly maintained.',
                'Counselors Only',
                'Urgent',
                'Head Guidance Counselor',
                'Published',
                '2026-07-10 09:00:00'
            ]);
            $stmt->execute([
                'Schedule for Academic Advice Sessions (AY 2026–2027)',
                'Bookings for academic guidance for the first semester are now open. Counselors assigned to BSIS, BSN, and BSCE are advised to monitor intake requests and coordinate with the head office for caseload reallocations.',
                'All Staff & Students',
                'Important',
                'Head Guidance Counselor',
                'Published',
                '2026-04-10 10:30:00'
            ]);
            $stmt->execute([
                'Welcome to KLD GCSCAU Digital Guidance Portal',
                'The digital counseling system is now fully live and available for all Kolehiyo ng Lungsod ng Dasmariñas students and staff.',
                'General Notice',
                'General',
                'Head Guidance Counselor',
                'Published',
                '2026-03-20 08:00:00'
            ]);
            $stmt->execute([
                'Upcoming Career Development Seminars',
                'Join us next week for a series of seminars on building outstanding resumes and portfolio designs.',
                'All Staff & Students',
                'Normal',
                'Head Guidance Counselor',
                'Draft',
                '2026-07-18 14:00:00'
            ]);
        }
    }

    /**
     * Retrieve all announcements, optionally filtered by status.
     */
    public function all(?string $status = null): array
    {
        if ($status === 'active') {
            $stmt = $this->db->query("SELECT id, title, description, audience, priority, author, status, DATE_FORMAT(created_at, '%Y-%m-%d') AS `date`, created_at FROM `announcements` WHERE `status` != 'Archived' ORDER BY `created_at` DESC");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        if ($status !== null) {
            $stmt = $this->db->prepare("SELECT id, title, description, audience, priority, author, status, DATE_FORMAT(created_at, '%Y-%m-%d') AS `date`, created_at FROM `announcements` WHERE `status` = ? ORDER BY `created_at` DESC");
            $stmt->execute([$status]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        return $this->db->query("SELECT id, title, description, audience, priority, author, status, DATE_FORMAT(created_at, '%Y-%m-%d') AS `date`, created_at FROM `announcements` ORDER BY `created_at` DESC")->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retrieve announcements targeted for students (excludes internal counselor-only memos).
     */
    public function forStudents(): array
    {
        $stmt = $this->db->query("SELECT id, title, description, audience, priority, author, status, DATE_FORMAT(created_at, '%Y-%m-%d') AS `date`, created_at 
            FROM `announcements` 
            WHERE `status` IN ('Published', 'active') 
              AND LOWER(`audience`) NOT LIKE '%counselor%' 
            ORDER BY `created_at` DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Find a single announcement by ID.
     */
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT id, title, description, audience, priority, author, status, DATE_FORMAT(created_at, '%Y-%m-%d') AS `date`, created_at FROM `announcements` WHERE `id` = ?");
        $stmt->execute([$id]);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res ?: null;
    }

    /**
     * Create a new announcement.
     */
    public function create(array $data): int
    {
        $stmt = $this->db->prepare("INSERT INTO `announcements` (`title`, `description`, `audience`, `priority`, `author`, `status`) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $data['title'],
            $data['description'],
            $data['audience'] ?? 'All Staff & Students',
            $data['priority'] ?? 'General',
            $data['author'] ?? 'Head Guidance Counselor',
            $data['status'] ?? 'Published'
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Update an announcement.
     */
    public function update(int $id, array $data): bool
    {
        $fields = [];
        $params = [];
        foreach (['title', 'description', 'audience', 'priority', 'status'] as $key) {
            if (isset($data[$key])) {
                $fields[] = "`$key` = ?";
                $params[] = $data[$key];
            }
        }
        if (empty($fields)) return false;
        $params[] = $id;
        $stmt = $this->db->prepare("UPDATE `announcements` SET " . implode(', ', $fields) . " WHERE `id` = ?");
        return $stmt->execute($params);
    }

    /**
     * Archive an announcement (soft delete).
     */
    public function archive(int $id): bool
    {
        $stmt = $this->db->prepare("UPDATE `announcements` SET `status` = 'Archived' WHERE `id` = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Restore an archived announcement back to Published.
     */
    public function restore(int $id): bool
    {
        $stmt = $this->db->prepare("UPDATE `announcements` SET `status` = 'Published' WHERE `id` = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Permanently delete an announcement.
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM `announcements` WHERE `id` = ?");
        return $stmt->execute([$id]);
    }
}
