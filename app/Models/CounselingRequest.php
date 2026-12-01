<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/**
 * CounselingRequest model – handles student counseling booking requests.
 */
class CounselingRequest
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // ------------------------------------------------------------------
    // Create
    // ------------------------------------------------------------------

    public function create(int $studentId, array $data): int
    {
        $concernId = $data['concern_id'] ?? ($data['subcategory_id'] ?? null);
        $subId     = $data['subcategory_id'] ?? $concernId;

        $this->db->query(
            "INSERT INTO counseling_requests
                (student_id, concern_category, category_id, subcategory_id, concern_id, concern_detail, preferred_date, preferred_time, mode_of_session, urgency)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $studentId,
                $data['concern_category'],
                $data['category_id']     ?? null,
                $subId,
                $concernId,
                $data['concern_detail']  ?? null,
                $data['preferred_date']  ?? null,
                $data['preferred_time']  ?? null,
                $data['mode_of_session'] ?? 'Face-to-Face',
                $data['urgency']         ?? 'Normal',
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
            "SELECT r.*,
                    CONCAT(s.first_name, ' ', s.last_name) AS student_name,
                    s.student_number, s.course, s.year_level,
                    u.email AS student_email,
                    CONCAT(c.first_name, ' ', c.last_name) AS counselor_name
             FROM counseling_requests r
             JOIN students   s ON s.id = r.student_id
             JOIN users      u ON u.id = s.user_id
             LEFT JOIN counselors c ON c.id = r.counselor_id
             WHERE r.id = ?",
            [$id]
        );
    }

    /** All requests for a specific student, newest first. */
    public function forStudent(int $studentId): array
    {
        return $this->db->fetchAll(
            "SELECT r.*,
                    CONCAT(c.first_name, ' ', c.last_name) AS counselor_name
             FROM counseling_requests r
             LEFT JOIN counselors c ON c.id = r.counselor_id
             WHERE r.student_id = ?
             ORDER BY r.submitted_at DESC",
            [$studentId]
        );
    }

    /** All requests (head counselor / counselor view), newest first, with optional filters. */
    public function all(?string $status = null, ?string $concern = null, ?string $search = null, ?string $courseFilter = null, ?int $counselorId = null, ?string $yearFilter = null, ?array $assignments = null): array
    {
        $sql = "SELECT r.*,
                       CONCAT(s.first_name, ' ', s.last_name) AS student_name,
                       s.student_number, s.course, s.year_level,
                       CONCAT(c.first_name, ' ', c.last_name) AS counselor_name,
                       c.id AS counselor_record_id
                FROM counseling_requests r
                JOIN students s ON s.id = r.student_id
                LEFT JOIN counselors c ON c.id = r.counselor_id
                WHERE r.is_archived = 0";
        $params = [];

        if ($counselorId !== null) {
            if (!empty($assignments)) {
                $built = \App\Models\Counselor::buildAssignmentConditions($assignments, 's');
                $sql .= " AND (r.counselor_id = ? OR (r.counselor_id IS NULL AND {$built['sql']}))";
                $params[] = $counselorId;
                $params = array_merge($params, $built['params']);
            } else {
                $progConds = [];
                $progParams = [];
                if ($courseFilter && $courseFilter !== '-') {
                    $programs = array_filter(array_map('trim', explode(',', $courseFilter)));
                    foreach ($programs as $p) {
                        $progConds[] = "s.course LIKE ?";
                        $progParams[] = '%' . $p . '%';
                    }
                }

                $yearConds = [];
                $yearParams = [];
                if ($yearFilter && $yearFilter !== '-') {
                    $years = array_filter(array_map('trim', explode(',', $yearFilter)));
                    foreach ($years as $yr) {
                        $yearConds[] = "s.year_level LIKE ?";
                        $yearParams[] = '%' . $yr . '%';
                    }
                }

                $matchConds = [];
                $matchParams = [];
                if (!empty($progConds)) {
                    $matchConds[] = '(' . implode(' OR ', $progConds) . ')';
                    $matchParams = array_merge($matchParams, $progParams);
                }
                if (!empty($yearConds)) {
                    $matchConds[] = '(' . implode(' OR ', $yearConds) . ')';
                    $matchParams = array_merge($matchParams, $yearParams);
                }

                if (!empty($matchConds)) {
                    $sql .= " AND (r.counselor_id = ? OR (r.counselor_id IS NULL AND " . implode(' AND ', $matchConds) . "))";
                    $params[] = $counselorId;
                    $params = array_merge($params, $matchParams);
                } else {
                    $sql .= " AND (r.counselor_id = ? OR r.counselor_id IS NULL)";
                    $params[] = $counselorId;
                }
            }
        } else {
            if (!empty($assignments)) {
                $built = \App\Models\Counselor::buildAssignmentConditions($assignments, 's');
                $sql .= " AND {$built['sql']}";
                $params = array_merge($params, $built['params']);
            } else {
                if ($courseFilter && $courseFilter !== '-') {
                    $programs = array_filter(array_map('trim', explode(',', $courseFilter)));
                    if (!empty($programs)) {
                        $progConds = [];
                        foreach ($programs as $p) {
                            $progConds[] = "s.course LIKE ?";
                            $params[] = '%' . $p . '%';
                        }
                        $sql .= " AND (" . implode(' OR ', $progConds) . ")";
                    }
                }
                if ($yearFilter && $yearFilter !== '-') {
                    $years = array_filter(array_map('trim', explode(',', $yearFilter)));
                    if (!empty($years)) {
                        $yearConds = [];
                        foreach ($years as $yr) {
                            $yearConds[] = "s.year_level LIKE ?";
                            $params[] = '%' . $yr . '%';
                        }
                        $sql .= " AND (" . implode(' OR ', $yearConds) . ")";
                    }
                }
            }
        }

        if ($status) {
            $sql .= " AND r.status = ?";
            $params[] = $status;
        }
        if ($concern) {
            $sql .= " AND r.concern_category = ?";
            $params[] = $concern;
        }
        if ($search) {
            $sql .= " AND (s.first_name LIKE ? OR s.last_name LIKE ? OR s.student_number LIKE ?)";
            $like      = "%$search%";
            $params[]  = $like;
            $params[]  = $like;
            $params[]  = $like;
        }

        $sql .= " ORDER BY r.submitted_at DESC";
        return $this->db->fetchAll($sql, $params);
    }

    // ------------------------------------------------------------------
    // Update
    // ------------------------------------------------------------------


    public function approve(int $id, int $counselorId, string $scheduledDate = '', string $remarks = '', ?string $urgency = null): void
    {
        if ($urgency) {
            $this->db->query(
                "UPDATE counseling_requests SET status = 'Approved', counselor_id = ?, scheduled_date = ?, counselor_remarks = ?, urgency = ? WHERE id = ?",
                [$counselorId, $scheduledDate ?: null, $remarks ?: null, $urgency, $id]
            );
        } else {
            $this->db->query(
                "UPDATE counseling_requests SET status = 'Approved', counselor_id = ?, scheduled_date = ?, counselor_remarks = ? WHERE id = ?",
                [$counselorId, $scheduledDate ?: null, $remarks ?: null, $id]
            );
        }
    }

    public function reject(int $id, string $remarks = ''): void
    {
        $this->db->query(
            "UPDATE counseling_requests SET status = 'Rejected', counselor_remarks = ? WHERE id = ?",
            [$remarks, $id]
        );
    }

    public function markDone(int $id): void
    {
        $this->db->query(
            "UPDATE counseling_requests SET status = 'Done', done_at = COALESCE(done_at, NOW()) WHERE id = ?",
            [$id]
        );
    }

    public function cancel(int $id, string $reason = ''): void
    {
        if ($reason !== '') {
            $this->db->query(
                "UPDATE counseling_requests SET status = 'Cancelled', counselor_remarks = ? WHERE id = ?",
                [$reason, $id]
            );
        } else {
            $this->db->query(
                "UPDATE counseling_requests SET status = 'Cancelled' WHERE id = ?",
                [$id]
            );
        }
    }

    public function updateStatus(int $id, string $status): void
    {
        if ($status === 'Done') {
            $this->db->query(
                "UPDATE counseling_requests SET status = ?, done_at = COALESCE(done_at, NOW()) WHERE id = ?",
                [$status, $id]
            );
        } else {
            $this->db->query(
                "UPDATE counseling_requests SET status = ? WHERE id = ?",
                [$status, $id]
            );
        }
    }

    // ------------------------------------------------------------------
    // Archive
    // ------------------------------------------------------------------

    /** Manually archive a request. */
    public function archive(int $id): void
    {
        $this->db->query(
            "UPDATE counseling_requests
             SET is_archived = 1, archived_at = NOW(),
                 done_at = COALESCE(done_at, NOW())
             WHERE id = ?",
            [$id]
        );
    }

    /** Restore an archived request to active view. */
    public function restore(int $id): void
    {
        $this->db->query(
            "UPDATE counseling_requests
             SET is_archived = 0, archived_at = NULL
             WHERE id = ?",
            [$id]
        );
    }

    /**
     * PHP fallback for auto-archiving Done requests older than 7 days.
     * Call this on every page load or via a cron endpoint.
     */
    public function runAutoArchive(): int
    {
        $this->db->query(
            "UPDATE counseling_requests
             SET is_archived = 1,
                 archived_at = NOW(),
                 done_at = COALESCE(done_at, updated_at)
             WHERE status = 'Done'
               AND is_archived = 0
               AND COALESCE(done_at, updated_at) <= DATE_SUB(NOW(), INTERVAL 7 DAY)"
        );

        // Also archive sessions linked to newly archived requests
        $this->db->query(
            "UPDATE sessions s
             INNER JOIN counseling_requests r ON r.id = s.request_id
             SET s.is_archived = 1, s.archived_at = NOW()
             WHERE r.is_archived = 1 AND s.is_archived = 0"
        );

        $row = $this->db->fetchOne(
            "SELECT COUNT(*) AS total FROM counseling_requests WHERE is_archived = 1"
        );
        return (int) ($row['total'] ?? 0);
    }

    /** Get all archived counseling requests with student/counselor info. */
    public function getArchived(
        ?string $search        = null,
        ?string $courseFilter  = null,
        ?int    $counselorId   = null,
        ?string $yearFilter    = null,
        ?string $sectionFilter = null,
        ?array  $assignments   = null
    ): array {
        $sql = "SELECT r.*,
                       CONCAT(s.first_name, ' ', s.last_name) AS student_name,
                       s.student_number, s.course, s.year_level, s.section,
                       CONCAT(c.first_name, ' ', c.last_name) AS counselor_name
                FROM counseling_requests r
                JOIN students s ON s.id = r.student_id
                LEFT JOIN counselors c ON c.id = r.counselor_id
                WHERE r.is_archived = 1";
        $params = [];

        if ($counselorId !== null) {
            $sql .= " AND r.counselor_id = ?";
            $params[] = $counselorId;
        }

        if (!empty($assignments)) {
            $built = \App\Models\Counselor::buildAssignmentConditions($assignments, 's');
            $sql .= " AND {$built['sql']}";
            $params = array_merge($params, $built['params']);
        } else {
            if ($courseFilter && $courseFilter !== '-') {
                $programs = array_filter(array_map('trim', explode(',', $courseFilter)));
                if (!empty($programs)) {
                    $progConds = [];
                    foreach ($programs as $p) {
                        $progConds[] = "s.course LIKE ?";
                        $params[] = '%' . $p . '%';
                    }
                    $sql .= " AND (" . implode(' OR ', $progConds) . ")";
                }
            }
            if ($yearFilter && $yearFilter !== '-') {
                $years = array_filter(array_map('trim', explode(',', $yearFilter)));
                if (!empty($years)) {
                    $yearConds = [];
                    foreach ($years as $yr) {
                        $yearConds[] = "s.year_level LIKE ?";
                        $params[] = '%' . $yr . '%';
                    }
                    $sql .= " AND (" . implode(' OR ', $yearConds) . ")";
                }
            }
        }
        if ($sectionFilter && $sectionFilter !== '-') {
            $sql .= " AND s.section = ?";
            $params[] = $sectionFilter;
        }
        if ($search) {
            $sql .= " AND (s.first_name LIKE ? OR s.last_name LIKE ? OR s.student_number LIKE ?)";
            $like = "%$search%";
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }
        $sql .= " ORDER BY s.course ASC, FIELD(s.year_level, '1st Year', '2nd Year', '3rd Year', '4th Year', '5th Year') ASC, s.section ASC, r.archived_at DESC";
        return $this->db->fetchAll($sql, $params);
    }

    /** Get archived sessions. */
    public function getArchivedSessions(
        ?string $courseFilter   = null,
        ?int    $counselorId    = null,
        ?string $yearFilter     = null,
        ?string $sectionFilter  = null,
        ?array  $assignments    = null
    ): array {
        $sql = "SELECT se.*,
                       CONCAT(s.first_name, ' ', s.last_name) AS student_name,
                       s.student_number, s.course, s.year_level, s.section,
                       CONCAT(c.first_name, ' ', c.last_name) AS counselor_name,
                       se.session_notes, se.counselor_remarks
                FROM sessions se
                JOIN students s ON s.id = se.student_id
                JOIN counselors c ON c.id = se.counselor_id
                WHERE se.is_archived = 1";
        $params = [];
        if ($counselorId !== null) {
            $sql .= " AND se.counselor_id = ?";
            $params[] = $counselorId;
        }
        if (!empty($assignments)) {
            $built = \App\Models\Counselor::buildAssignmentConditions($assignments, 's');
            $sql .= " AND {$built['sql']}";
            $params = array_merge($params, $built['params']);
        } else {
            if ($courseFilter && $courseFilter !== '-') {
                $programs = array_filter(array_map('trim', explode(',', $courseFilter)));
                if (!empty($programs)) {
                    $progConds = [];
                    foreach ($programs as $p) {
                        $progConds[] = "s.course LIKE ?";
                        $params[] = '%' . $p . '%';
                    }
                    $sql .= " AND (" . implode(' OR ', $progConds) . ")";
                }
            }
            if ($yearFilter && $yearFilter !== '-') {
                $years = array_filter(array_map('trim', explode(',', $yearFilter)));
                if (!empty($years)) {
                    $yearConds = [];
                    foreach ($years as $yr) {
                        $yearConds[] = "s.year_level LIKE ?";
                        $params[] = '%' . $yr . '%';
                    }
                    $sql .= " AND (" . implode(' OR ', $yearConds) . ")";
                }
            }
        }
        if ($sectionFilter && $sectionFilter !== '-') {
            $sql .= " AND s.section = ?";
            $params[] = $sectionFilter;
        }
        $sql .= " ORDER BY s.course ASC, FIELD(s.year_level, '1st Year', '2nd Year', '3rd Year', '4th Year', '5th Year') ASC, s.section ASC, se.session_date DESC";
        return $this->db->fetchAll($sql, $params);
    }

    // ------------------------------------------------------------------
    // Stats (for dashboard counters)
    // ------------------------------------------------------------------

    public function countByStatus(string $status): int
    {
        $row = $this->db->fetchOne(
            "SELECT COUNT(*) AS total FROM counseling_requests WHERE status = ?",
            [$status]
        );
        return (int) ($row['total'] ?? 0);
    }
}
