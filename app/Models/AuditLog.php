<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/**
 * AuditLog — auto-provisions the audit_logs table and provides
 * helper methods to write and query security/action log entries.
 *
 * Schema
 * ------
 *  id          INT AUTO_INCREMENT PRIMARY KEY
 *  actor_id    INT            — users.id of the person who triggered the action
 *  actor_name  VARCHAR(120)   — display name at the time of the action
 *  role        VARCHAR(40)    — 'counselor' | 'student' | 'head_counselor' | 'system'
 *  action      VARCHAR(255)   — human-readable description of the action
 *  ip_address  VARCHAR(45)    — IPv4 or IPv6
 *  created_at  DATETIME       — server timestamp
 */
class AuditLog
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->ensureTable();
    }

    // ------------------------------------------------------------------
    // Schema bootstrap
    // ------------------------------------------------------------------

    private static bool $tableEnsured = false;

    private function ensureTable(): void
    {
        if (self::$tableEnsured) {
            return;
        }
        $this->db->query(
            "CREATE TABLE IF NOT EXISTS audit_logs (
                id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                actor_id    INT UNSIGNED NOT NULL DEFAULT 0,
                actor_name  VARCHAR(120) NOT NULL DEFAULT '',
                role        VARCHAR(40)  NOT NULL DEFAULT 'system',
                action      VARCHAR(255) NOT NULL,
                ip_address  VARCHAR(45)  NOT NULL DEFAULT '',
                created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_role (role),
                INDEX idx_actor (actor_id),
                INDEX idx_created (created_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );
        self::$tableEnsured = true;
    }

    // ------------------------------------------------------------------
    // Write
    // ------------------------------------------------------------------

    /**
     * Write a new audit entry.
     *
     * @param int    $actorId   users.id (0 for system events)
     * @param string $actorName Display name
     * @param string $role      'counselor' | 'student' | 'head_counselor' | 'system'
     * @param string $action    Human-readable description
     */
    public function log(int $actorId, string $actorName, string $role, string $action): void
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';

        try {
            $this->db->query(
                "INSERT INTO audit_logs (actor_id, actor_name, role, action, ip_address)
                 VALUES (?, ?, ?, ?, ?)",
                [$actorId, $actorName, $role, $action, $ip]
            );
        } catch (\Throwable $e) {
            // Never let audit logging break the main flow
            error_log('[AuditLog] Failed to write log: ' . $e->getMessage());
        }
    }

    // ------------------------------------------------------------------
    // Read
    // ------------------------------------------------------------------

    /**
     * Fetch the latest N audit log entries for a given role group.
     * Pass null to get all roles.
     *
     * @param string|null $role   'counselor' | 'student' | null (all)
     * @param int         $limit  Max rows to return
     */
    public function getByRole(?string $role = null, int $limit = 200): array
    {
        if ($role !== null) {
            return $this->db->fetchAll(
                "SELECT * FROM audit_logs WHERE role = ?
                 ORDER BY created_at DESC LIMIT ?",
                [$role, $limit]
            );
        }

        return $this->db->fetchAll(
            "SELECT * FROM audit_logs ORDER BY created_at DESC LIMIT ?",
            [$limit]
        );
    }

    /**
     * Fetch audit logs for a specific user (actor_id).
     */
    public function getByUser(int $actorId, int $limit = 100): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM audit_logs WHERE actor_id = ?
             ORDER BY created_at DESC LIMIT ?",
            [$actorId, $limit]
        );
    }

    /**
     * Total count for a role.
     */
    public function countByRole(string $role): int
    {
        $row = $this->db->fetchOne(
            "SELECT COUNT(*) AS total FROM audit_logs WHERE role = ?",
            [$role]
        );
        return (int) ($row['total'] ?? 0);
    }
}
