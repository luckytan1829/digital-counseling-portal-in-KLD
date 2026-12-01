<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Referral
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Get all referral records.
     */
    public function all(): array
    {
        return $this->db->fetchAll(
            "SELECT r.*, s.course, s.year_level
             FROM referrals r
             LEFT JOIN students s ON s.id = r.student_id
             ORDER BY r.created_at DESC, r.id DESC"
        );
    }

    /**
     * Find referral by ID.
     */
    public function findById(int $id): ?array
    {
        return $this->db->fetchOne(
            "SELECT r.*, 
                    s.first_name, s.middle_name, s.last_name, s.suffix, s.course, s.year_level,
                    c.first_name AS c_first_name, c.last_name AS c_last_name
             FROM referrals r
             LEFT JOIN students s ON s.id = r.student_id
             LEFT JOIN counselors c ON c.id = r.counselor_id
             WHERE r.id = ?",
            [$id]
        );
    }

    /**
     * Create a new referral.
     */
    public function create(array $data): int
    {
        $this->db->query(
            "INSERT INTO referrals (student_id, student_number, student_name, counselor_id, counselor_name, reason, referred_to, status, referred_by, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())",
            [
                $data['student_id'],
                $data['student_number'],
                $data['student_name'],
                $data['counselor_id'] ?? null,
                $data['counselor_name'] ?? null,
                $data['reason'],
                $data['referred_to'],
                $data['status'] ?? 'Pending',
                $data['referred_by'] ?? 'Head Guidance'
            ]
        );
        return (int) $this->db->lastInsertId();
    }

    /**
     * Update an existing referral.
     */
    public function update(int $id, array $data): bool
    {
        $this->db->query(
            "UPDATE referrals 
             SET reason = ?, referred_to = ?, status = ?
             WHERE id = ?",
            [
                $data['reason'],
                $data['referred_to'],
                $data['status'],
                $id
            ]
        );
        return true;
    }

    /**
     * Count active referrals (Pending or Referred).
     */
    public function countActive(): int
    {
        $row = $this->db->fetchOne("SELECT COUNT(*) AS total FROM referrals WHERE status IN ('Pending', 'Referred')");
        return (int) ($row['total'] ?? 0);
    }
}
