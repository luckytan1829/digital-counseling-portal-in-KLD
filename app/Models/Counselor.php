<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/**
 * Counselor model — look up and manage counselor records.
 */
class Counselor
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /** Find a counselor row by its linked user_id. */
    public function findByUserId(int $userId): ?array
    {
        return $this->db->fetchOne(
            "SELECT * FROM counselors WHERE user_id = ?",
            [$userId]
        );
    }

    /** Find a counselor row by primary key. */
    public function findById(int $id): ?array
    {
        return $this->db->fetchOne(
            "SELECT * FROM counselors WHERE id = ?",
            [$id]
        );
    }

    /** Total number of students in the system (optionally filtered by course/program and year level). */
    public function totalStudents(?string $courseFilter = null, ?string $yearFilter = null, ?array $assignments = null): int
    {
        $sql = "SELECT COUNT(*) AS total FROM students";
        $conditions = [];
        $params = [];

        if (!empty($assignments)) {
            $built = self::buildAssignmentConditions($assignments);
            $conditions[] = $built['sql'];
            $params = array_merge($params, $built['params']);
        } else {
            if ($courseFilter && $courseFilter !== '-') {
                $programs = array_filter(array_map('trim', explode(',', $courseFilter)));
                if (!empty($programs)) {
                    $progConds = [];
                    foreach ($programs as $prog) {
                        $progConds[] = "course LIKE ?";
                        $params[] = '%' . $prog . '%';
                    }
                    $conditions[] = '(' . implode(' OR ', $progConds) . ')';
                }
            }

            if ($yearFilter && $yearFilter !== '-') {
                $years = array_filter(array_map('trim', explode(',', $yearFilter)));
                if (!empty($years)) {
                    $yearConds = [];
                    foreach ($years as $yr) {
                        $yearConds[] = "year_level LIKE ?";
                        $params[] = '%' . $yr . '%';
                    }
                    $conditions[] = '(' . implode(' OR ', $yearConds) . ')';
                }
            }
        }

        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }

        $row = $this->db->fetchOne($sql, $params);
        return (int) ($row['total'] ?? 0);
    }

    public function allStudents(?string $courseFilter = null, bool $onlySubmitted = false, ?string $yearFilter = null, ?array $assignments = null): array
    {
        $sql = "SELECT id, user_id, student_number, first_name, last_name, course, year_level,
                    COALESCE(is_profile_verified, 0) AS is_profile_verified,
                    COALESCE(is_profile_submitted, 0) AS is_profile_submitted
             FROM students";
        $params = [];
        $conditions = [];

        if ($onlySubmitted) {
            $conditions[] = "is_profile_submitted = 1";
        }

        if (!empty($assignments)) {
            $built = self::buildAssignmentConditions($assignments);
            $conditions[] = $built['sql'];
            $params = array_merge($params, $built['params']);
        } else {
            if ($courseFilter && $courseFilter !== '-') {
                $programs = array_filter(array_map('trim', explode(',', $courseFilter)));
                if (!empty($programs)) {
                    $progConds = [];
                    foreach ($programs as $prog) {
                        $progConds[] = "course LIKE ?";
                        $params[] = '%' . $prog . '%';
                    }
                    $conditions[] = '(' . implode(' OR ', $progConds) . ')';
                }
            }

            if ($yearFilter && $yearFilter !== '-') {
                $years = array_filter(array_map('trim', explode(',', $yearFilter)));
                if (!empty($years)) {
                    $yearConds = [];
                    foreach ($years as $yr) {
                        $yearConds[] = "year_level LIKE ?";
                        $params[] = '%' . $yr . '%';
                    }
                    $conditions[] = '(' . implode(' OR ', $yearConds) . ')';
                }
            }
        }

        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }

        $sql .= " ORDER BY last_name, first_name";
        return $this->db->fetchAll($sql, $params);
    }

    /** Concern-category breakdown across requests (optionally filtered by course and year). */
    public function concernBreakdown(?string $courseFilter = null, ?string $yearFilter = null, ?array $assignments = null): array
    {
        $conditions = [];
        $params = [];

        if (!empty($assignments)) {
            $built = self::buildAssignmentConditions($assignments, 's');
            $conditions[] = $built['sql'];
            $params = array_merge($params, $built['params']);
        } else {
            if ($courseFilter && $courseFilter !== '-') {
                $programs = array_filter(array_map('trim', explode(',', $courseFilter)));
                if (!empty($programs)) {
                    $progConds = [];
                    foreach ($programs as $prog) {
                        $progConds[] = "s.course LIKE ?";
                        $params[] = '%' . $prog . '%';
                    }
                    $conditions[] = '(' . implode(' OR ', $progConds) . ')';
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
                    $conditions[] = '(' . implode(' OR ', $yearConds) . ')';
                }
            }
        }

        if (!empty($conditions)) {
            $where = implode(' AND ', $conditions);
            return $this->db->fetchAll(
                "SELECT r.concern_category, COUNT(*) AS total
                 FROM counseling_requests r
                 JOIN students s ON s.id = r.student_id
                 WHERE $where
                 GROUP BY r.concern_category
                 ORDER BY total DESC",
                $params
            );
        }

        return $this->db->fetchAll(
            "SELECT concern_category, COUNT(*) AS total
             FROM counseling_requests
             GROUP BY concern_category
             ORDER BY total DESC"
        );
    }

    /**
     * Parse counselor assigned_program and specialization into a structured map:
     * [ 'Program Name' => ['1st Year', '2nd Year'], ... ]
     */
    public static function parseAssignments(?string $assignedProgram, ?string $specialization): array
    {
        $assignments = [];
        $progRaw = trim($assignedProgram ?? '');
        $specRaw = trim($specialization ?? '');

        if ($progRaw === '' || $progRaw === '-') {
            return [];
        }

        // Check if specialization has per-program syntax: "Program 1: Years; Program 2: Years"
        if (strpos($specRaw, ':') !== false) {
            $parts = array_filter(array_map('trim', explode(';', $specRaw)));
            foreach ($parts as $part) {
                if (strpos($part, ':') !== false) {
                    list($pName, $yList) = explode(':', $part, 2);
                    $pName = trim($pName);
                    $years = array_filter(array_map('trim', explode(',', $yList)));
                    if ($pName !== '') {
                        $assignments[$pName] = array_values($years);
                    }
                }
            }
        }

        $programs = array_filter(array_map('trim', explode(',', $progRaw)));
        if (empty($assignments)) {
            $globalYears = [];
            if ($specRaw !== '' && $specRaw !== '-') {
                $rawYears = array_filter(array_map('trim', explode(',', $specRaw)));
                foreach ($rawYears as $ry) {
                    if (preg_match('/\b\d(?:st|nd|rd|th)\s+Year\b/i', $ry, $m)) {
                        $globalYears[] = ucwords(strtolower($m[0]));
                    }
                }
            }
            foreach ($programs as $prog) {
                $assignments[$prog] = $globalYears;
            }
        } else {
            foreach ($programs as $prog) {
                $foundKey = null;
                foreach ($assignments as $aProg => $yList) {
                    if (strcasecmp($aProg, $prog) === 0 || stripos($aProg, $prog) !== false || stripos($prog, $aProg) !== false) {
                        $foundKey = $aProg;
                        break;
                    }
                }
                if (!$foundKey) {
                    $assignments[$prog] = [];
                }
            }
        }

        return $assignments;
    }

    /**
     * Format an assignments array into database column strings:
     * ['assigned_program' => '...', 'specialization' => '...']
     */
    public static function formatAssignments(array $assignments): array
    {
        $progs = [];
        $specs = [];

        foreach ($assignments as $key => $val) {
            $prog = '';
            $years = [];
            if (is_array($val) && isset($val['program'])) {
                $prog = trim((string)$val['program']);
                $years = array_filter(array_map('trim', (array)($val['years'] ?? [])));
            } elseif (is_string($key)) {
                $prog = trim($key);
                $years = array_filter(array_map('trim', (array)$val));
            }
            if ($prog !== '') {
                $progs[] = $prog;
                if (!empty($years)) {
                    $specs[] = $prog . ': ' . implode(', ', $years);
                } else {
                    $specs[] = $prog . ': All Years';
                }
            }
        }

        return [
            'assigned_program' => !empty($progs) ? implode(', ', $progs) : '-',
            'specialization'   => !empty($specs) ? implode('; ', $specs) : '-',
        ];
    }

    /**
     * Check if a student course & year level match the counselor's assignments.
     */
    public static function studentMatchesAssignments(array $assignments, ?string $studentCourse, ?string $studentYear): bool
    {
        if (empty($assignments)) {
            return false;
        }

        $studentCourse = trim($studentCourse ?? '');
        $studentYear = trim($studentYear ?? '');

        // Normalization map for common program abbreviations / synonyms
        $progKeywords = [
            'Information Systems' => ['BSIS', 'Information Systems'],
            'Civil Engineering'   => ['BSCE', 'Civil Engineering'],
            'Nursing'             => ['BSN', 'Nursing'],
            'Psychology'          => ['BSP', 'Psychology', 'Psych'],
            'Midwifery'           => ['BSM', 'Midwifery'],
            'Social Work'         => ['BSSW', 'Social Work'],
            'Legal Studies'       => ['BSLS', 'Legal Studies'],
        ];

        foreach ($assignments as $prog => $years) {
            $prog = trim((string)$prog);
            if ($prog === '') continue;

            $courseMatch = false;
            if (stripos($prog, 'all') !== false) {
                $courseMatch = true;
            } elseif (stripos($studentCourse, $prog) !== false || stripos($prog, $studentCourse) !== false) {
                $courseMatch = true;
            } else {
                foreach ($progKeywords as $key => $synonyms) {
                    if (stripos($prog, $key) !== false) {
                        foreach ($synonyms as $syn) {
                            if (stripos($studentCourse, $syn) !== false) {
                                $courseMatch = true;
                                break 2;
                            }
                        }
                    }
                }
            }

            if ($courseMatch) {
                if (empty($years)) {
                    return true;
                }
                foreach ($years as $yr) {
                    $yr = trim((string)$yr);
                    if ($yr === '' || stripos($yr, 'all') !== false) {
                        return true;
                    }
                    if (stripos($studentYear, $yr) !== false || stripos($yr, $studentYear) !== false) {
                        return true;
                    }
                    if (preg_match('/(\d+)/', $studentYear, $m1) && preg_match('/(\d+)/', $yr, $m2)) {
                        if ($m1[1] === $m2[1]) {
                            return true;
                        }
                    }
                }
            }
        }

        return false;
    }

    /**
     * Build parameterized SQL condition for assigned programs and specific year levels.
     */
    public static function buildAssignmentConditions(array $assignments, string $tablePrefix = ''): array
    {
        $prefix = $tablePrefix !== '' ? $tablePrefix . '.' : '';
        $progYearConditions = [];
        $params = [];

        foreach ($assignments as $prog => $years) {
            $prog = trim($prog);
            if ($prog === '') continue;
            $progClause = "{$prefix}course LIKE ?";
            $params[] = '%' . $prog . '%';

            $years = array_filter(array_map('trim', (array)$years));
            if (!empty($years)) {
                $yearOrs = [];
                foreach ($years as $yr) {
                    $yearOrs[] = "{$prefix}year_level LIKE ?";
                    $params[] = '%' . $yr . '%';
                }
                $progYearConditions[] = "($progClause AND (" . implode(' OR ', $yearOrs) . "))";
            } else {
                $progYearConditions[] = "($progClause)";
            }
        }

        if (empty($progYearConditions)) {
            return ['sql' => '1=0', 'params' => []];
        }

        return [
            'sql' => '(' . implode(' OR ', $progYearConditions) . ')',
            'params' => $params
        ];
    }

    /** All counselors (for head counselor management panels). */
    public function all(): array
    {
        return $this->db->fetchAll(
            "SELECT c.*, u.email 
             FROM counselors c 
             JOIN users u ON u.id = c.user_id 
             ORDER BY c.id ASC"
        );
    }

    /**
     * Get counselors who have taken/handled this student's case
     * (approved/assigned counseling requests, session records, or active message threads).
     */
    public function forStudentCases(int $studentId, int $studentUserId): array
    {
        $sql = "SELECT DISTINCT c.*, u.email 
                FROM counselors c 
                JOIN users u ON u.id = c.user_id 
                WHERE c.id IN (
                    SELECT counselor_id FROM counseling_requests WHERE student_id = ? AND counselor_id IS NOT NULL
                    UNION
                    SELECT counselor_id FROM sessions WHERE student_id = ? AND counselor_id IS NOT NULL
                )
                OR c.user_id IN (
                    SELECT sender_id FROM messages WHERE receiver_id = ?
                    UNION
                    SELECT receiver_id FROM messages WHERE sender_id = ?
                )
                ORDER BY c.last_name, c.first_name";
        return $this->db->fetchAll($sql, [$studentId, $studentId, $studentUserId, $studentUserId]);
    }

    /**
     * Find counselors assigned to handle a student's program and year level.
     * Returns all counselors whose assigned_program contains the student's course
     * AND whose specialization includes the student's year level (per-program aware).
     *
     * Used to show the student their designated counselor immediately after verification,
     * even without an active counseling request.
     */
    public function findAssignedCounselorForStudent(string $course, string $yearLevel): array
    {
        if (empty(trim($course)) || empty(trim($yearLevel))) {
            return [];
        }

        // Fetch all counselors with assigned programs
        $rows = $this->db->fetchAll(
            "SELECT c.*, u.email 
             FROM counselors c
             JOIN users u ON u.id = c.user_id
             WHERE c.assigned_program IS NOT NULL
               AND c.assigned_program != ''
               AND c.assigned_program != '-'
             ORDER BY c.last_name, c.first_name"
        );

        // Filter: ensure program and year level match according to counselor assignments
        $matched = [];
        foreach ($rows as $row) {
            $assignments = self::parseAssignments($row['assigned_program'], $row['specialization']);
            if (self::studentMatchesAssignments($assignments, $course, $yearLevel)) {
                $matched[] = $row;
            }
        }

        return $matched;
    }
}
