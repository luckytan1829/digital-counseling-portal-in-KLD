<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/**
 * Session model – counselor-side session record management.
 */
class Session
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // ------------------------------------------------------------------
    // Create
    // ------------------------------------------------------------------

    public function create(int $studentId, int $counselorId, array $data): int
    {
        $this->db->query(
            "INSERT INTO sessions
                (student_id, counselor_id, request_id, session_date, duration_minutes,
                 concern_category, session_notes, status, counselor_remarks)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $studentId,
                $counselorId,
                $data['request_id']       ?? null,
                $data['session_date'],
                $data['duration_minutes'] ?? 60,
                $data['concern_category'] ?? null,
                $data['session_notes']    ?? null,
                $data['status']           ?? 'Ongoing',
                $data['counselor_remarks']?? null,
            ]
        );
        return (int) $this->db->lastInsertId();
    }

    // ------------------------------------------------------------------
    // Read
    // ------------------------------------------------------------------

    public function findById(int $id): ?array
    {
        return $this->db->fetchOne(
            "SELECT se.*,
                    CONCAT(s.first_name, ' ', s.last_name) AS student_name,
                    s.student_number, s.course,
                    CONCAT(c.first_name, ' ', c.last_name) AS counselor_name
             FROM sessions se
             JOIN students  s ON s.id = se.student_id
             JOIN counselors c ON c.id = se.counselor_id
             WHERE se.id = ?",
            [$id]
        );
    }

    /** All sessions handled by a counselor, recent first. */
    public function forCounselor(int $counselorId): array
    {
        return $this->db->fetchAll(
            "SELECT se.*,
                    CONCAT(s.first_name, ' ', s.last_name) AS student_name,
                    s.student_number, s.course,
                    COALESCE(cr.urgency, 'Normal') AS urgency
             FROM sessions se
             JOIN students s ON s.id = se.student_id
             LEFT JOIN counseling_requests cr ON cr.id = se.request_id
             WHERE se.counselor_id = ? AND se.is_archived = 0
             ORDER BY
               CASE COALESCE(cr.urgency, 'Normal')
                 WHEN 'High'   THEN 1
                 WHEN 'Urgent' THEN 1
                 WHEN 'Medium' THEN 2
                 ELSE 3
               END ASC,
               se.session_date DESC",
            [$counselorId]
        );
    }


    /** All sessions for a student (confidential notes excluded). */
    public function forStudent(int $studentId): array
    {
        return $this->db->fetchAll(
            "SELECT se.id, se.student_id, se.counselor_id, se.request_id,
                    se.session_date, se.duration_minutes, se.concern_category,
                    se.status, se.is_archived, se.created_at,
                    CONCAT(c.first_name, ' ', c.last_name) AS counselor_name,
                    c.designation
             FROM sessions se
             JOIN counselors c ON c.id = se.counselor_id
             WHERE se.student_id = ?
             ORDER BY se.session_date DESC",
            [$studentId]
        );
    }

    /** Count sessions this month (counselor dashboard stat). */
    public function countThisMonth(int $counselorId): int
    {
        $row = $this->db->fetchOne(
            "SELECT COUNT(*) AS total FROM sessions
             WHERE counselor_id = ?
               AND YEAR(session_date)  = YEAR(NOW())
               AND MONTH(session_date) = MONTH(NOW())",
            [$counselorId]
        );
        return (int) ($row['total'] ?? 0);
    }

    /** Today's scheduled sessions for a counselor. */
    public function todayForCounselor(int $counselorId): array
    {
        return $this->db->fetchAll(
            "SELECT se.*,
                    CONCAT(s.first_name, ' ', s.last_name) AS student_name
             FROM sessions se
             JOIN students s ON s.id = se.student_id
             WHERE se.counselor_id = ? AND se.session_date = CURDATE()
             ORDER BY se.id ASC",
            [$counselorId]
        );
    }

    // ------------------------------------------------------------------
    // Update
    // ------------------------------------------------------------------

    public function updateStatusOnly(int $id, string $status): void
    {
        $this->db->query(
            "UPDATE sessions SET status = ? WHERE id = ?",
            [$status, $id]
        );
    }

    public function updateStatus(int $id, string $status, string $remarks = ''): void
    {
        $this->db->query(
            "UPDATE sessions SET status = ?, counselor_remarks = ? WHERE id = ?",
            [$status, $remarks, $id]
        );
    }

    public function update(int $id, array $data): void
    {
        $this->db->query(
            "UPDATE sessions SET
                session_date = ?,
                duration_minutes = ?,
                concern_category = ?,
                session_notes = ?,
                status = ?,
                counselor_remarks = ?
             WHERE id = ?",
            [
                $data['session_date'],
                $data['duration_minutes'] ?? 60,
                $data['concern_category'] ?? null,
                $data['session_notes']    ?? null,
                $data['status']           ?? 'Ongoing',
                $data['counselor_remarks']?? null,
                $id
            ]
        );
    }

    // ------------------------------------------------------------------
    // Additional Notes History (Append-Only)
    // ------------------------------------------------------------------

    /**
     * Append a new confidential note to the session's history.
     */
    public function addNote(int $sessionId, int $counselorId, string $noteContent, string $noteType = 'Session Note'): int
    {
        $allowedTypes = ['Session Note', "Counselor's Remark"];
        if (!in_array($noteType, $allowedTypes, true)) {
            $noteType = 'Session Note';
        }

        $this->db->query(
            "INSERT INTO session_notes_history (session_id, counselor_id, note_type, note_content, created_at)
             VALUES (?, ?, ?, ?, NOW())",
            [$sessionId, $counselorId, $noteType, $noteContent]
        );
        return (int) $this->db->lastInsertId();
    }

    /**
     * Retrieve all historical notes for a session in chronological order (newest first).
     */
    public function getNotesHistory(int $sessionId): array
    {
        return $this->db->fetchAll(
            "SELECT snh.*,
                    CONCAT(c.first_name, ' ', c.last_name) AS counselor_name
             FROM session_notes_history snh
             JOIN counselors c ON c.id = snh.counselor_id
             WHERE snh.session_id = ?
             ORDER BY snh.created_at DESC, snh.id DESC",
            [$sessionId]
        );
    }
}
