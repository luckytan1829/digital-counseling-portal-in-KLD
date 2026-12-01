<?php
declare(strict_types=1);

namespace App\Controller;

use App\Core\Controller;
use App\Models\Counselor;
use App\Models\CounselingRequest;
use App\Models\Announcement;
use App\Models\InformationService;
use App\Models\AuditLog;
use App\Models\Referral;
use App\Models\ConcernCategory;
use App\Core\Database;

/**
 * HeadcounselorController — requires an authenticated counselor session
 * with the "Head Guidance Counselor" designation.
 */
class HeadcounselorController extends Controller
{
    private Counselor $counselorModel;
    private Database $db;

    public function __construct()
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: ' . BASE_PATH . '/auth/logout');
            exit;
        }

        $role = $_SESSION['user_role'] ?? '';
        if ($role === 'superadmin' || $role === 'admin') {
            header('Location: ' . BASE_PATH . '/superadmin');
            exit;
        }

        if ($role !== 'counselor') {
            header('Location: ' . BASE_PATH . '/student');
            exit;
        }

        $this->db = Database::getInstance();
        $this->counselorModel = new Counselor();

        // Further check: must have Head Guidance Counselor designation
        $userId = (int) $_SESSION['user_id'];
        $counselor = $this->counselorModel->findByUserId($userId);
        if (!$counselor || ($counselor['designation'] ?? '') !== 'Head Guidance Counselor') {
            header('Location: ' . BASE_PATH . '/counselor');
            exit;
        }
    }

    // ------------------------------------------------------------------
    // GET /headcounselor — main dashboard
    // ------------------------------------------------------------------
    public function index(): void
    {
        $userId = (int) $_SESSION['user_id'];
        $headCounselor = $this->counselorModel->findByUserId($userId);
        $userRow = $this->db->fetchOne("SELECT email FROM users WHERE id = ?", [$userId]);
        $headCounselorEmail = $userRow['email'] ?? '';
        if ($headCounselor) {
            $headCounselor['email'] = $headCounselorEmail;
        }

        // ── Real-Time statistics ──────────────────────────────────────
        $totalStudents = $this->counselorModel->totalStudents();
        $allStudents = $this->counselorModel->allStudents();
        $rawCounselors = $this->counselorModel->all();

        // Filter out Head Guidance Counselor (Ma'am Hannah) from the counselors list
        $allCounselors = array_values(array_filter($rawCounselors, function($c) {
            return ($c['designation'] ?? '') !== 'Head Guidance Counselor' 
                && stripos($c['designation'] ?? '', 'Head') === false;
        }));

        // Total Counselors count (excluding Head Guidance Counselor)
        $totalCounselorsCount = count($allCounselors);

        // Pending counseling requests
        $pendingCountRow = $this->db->fetchOne("SELECT COUNT(*) AS total FROM counseling_requests WHERE status = 'Pending'");
        $pendingCount = (int) ($pendingCountRow['total'] ?? 0);

        // Today's Appointments count
        $todayApptsRow = $this->db->fetchOne("SELECT COUNT(*) AS total FROM counseling_requests WHERE status = 'Approved' AND DATE(scheduled_date) = CURDATE()");
        $todayApptsCount = (int) ($todayApptsRow['total'] ?? 0);

        // Completed Sessions count
        $completedSessionsRow = $this->db->fetchOne("SELECT COUNT(*) AS total FROM sessions WHERE status = 'Completed'");
        $completedSessionsCount = (int) ($completedSessionsRow['total'] ?? 0);

        // Active Referrals count (mocked to match mockup requirements)
        $activeReferralsCount = 3;

        // ── Student Enrollment Stats (for bar chart) ───────────────────
        // Enrolled in Guidance: verified & submitted profile
        $enrolledRow = $this->db->fetchOne(
            "SELECT COUNT(*) AS total FROM students WHERE is_profile_submitted = 1 AND is_profile_verified = 1"
        );
        $enrolledInGuidance = (int) ($enrolledRow['total'] ?? 0);

        // Pending: submitted but not yet verified
        $pendingVerifRow = $this->db->fetchOne(
            "SELECT COUNT(*) AS total FROM students WHERE is_profile_submitted = 1 AND is_profile_verified = 0"
        );
        $pendingVerification = (int) ($pendingVerifRow['total'] ?? 0);

        // Registered Only: created account but profile not yet submitted
        $registeredOnlyRow = $this->db->fetchOne(
            "SELECT COUNT(*) AS total FROM students WHERE is_profile_submitted = 0"
        );
        $registeredOnly = (int) ($registeredOnlyRow['total'] ?? 0);

        // Archived: students who have completed all sessions (Done requests, no active)
        $archivedRow = $this->db->fetchOne(
            "SELECT COUNT(DISTINCT s.id) AS total
             FROM students s
             WHERE s.is_profile_verified = 1
               AND s.id NOT IN (
                   SELECT DISTINCT student_id FROM counseling_requests
                   WHERE status IN ('Pending','Approved')
               )
               AND s.id IN (
                   SELECT DISTINCT student_id FROM counseling_requests
                   WHERE status IN ('Done','Rejected','Cancelled')
               )"
        );
        $archivedStudents = (int) ($archivedRow['total'] ?? 0);

        // Per-course breakdown
        $courseBreakdown = $this->db->fetchAll(
            "SELECT COALESCE(NULLIF(course,''), 'Unspecified') AS label, COUNT(*) AS total
             FROM students
             WHERE is_profile_submitted = 1
             GROUP BY course
             ORDER BY total DESC
             LIMIT 8"
        );

        // Per-year-level breakdown
        $yearBreakdown = $this->db->fetchAll(
            "SELECT COALESCE(NULLIF(year_level,''), 'Unspecified') AS label, COUNT(*) AS total
             FROM students
             WHERE is_profile_submitted = 1
             GROUP BY year_level
             ORDER BY FIELD(year_level,'1st Year','2nd Year','3rd Year','4th Year'), year_level"
        );

        // Monthly counseling requests (last 7 months) for the existing chart
        $monthlyRequests = $this->db->fetchAll(
            "SELECT DATE_FORMAT(submitted_at, '%b') AS month_label,
                    MONTH(submitted_at) AS month_num,
                    COUNT(*) AS total
             FROM counseling_requests
             WHERE submitted_at >= DATE_SUB(NOW(), INTERVAL 7 MONTH)
             GROUP BY MONTH(submitted_at), DATE_FORMAT(submitted_at, '%b')
             ORDER BY MONTH(submitted_at)"
        );

        // ── Concern Analytics & Top 5 Concerns (Real DB counts + Grouped by Category) ──
        $concernModel = new ConcernCategory();
        $allDbConcernCategories = $concernModel->getAll();

        // Count counseling requests by concern
        $concernDbCounts = $this->db->fetchAll(
            "SELECT 
                COALESCE(cn.concern_name, r.concern_category, 'Other') AS label,
                MAX(COALESCE(cat.name,
                    CASE 
                        WHEN r.concern_category LIKE '%failed%' OR r.concern_category LIKE '%class%' OR r.concern_category LIKE '%absence%' OR r.concern_category LIKE '%learning%' OR r.concern_category LIKE '%Academic%' THEN 'Academic'
                        ELSE 'Social/Personal'
                    END
                )) AS category_name,
                COUNT(*) AS total
             FROM counseling_requests r
             LEFT JOIN concerns cn ON (cn.id = r.concern_id OR LOWER(TRIM(cn.concern_name)) = LOWER(TRIM(r.concern_category)))
             LEFT JOIN concern_categories cat ON (cat.id = cn.category_id OR cat.id = r.category_id)
             WHERE r.concern_category IS NOT NULL AND r.concern_category != ''
             GROUP BY COALESCE(cn.concern_name, r.concern_category, 'Other')
             ORDER BY total DESC"
        );

        $totalConcernsCount = 0;
        $dbCategoryMap = [];
        foreach ($concernDbCounts as $row) {
            $totalConcernsCount += (int)$row['total'];
            $dbCategoryMap[$row['label']] = (int)$row['total'];
        }

        $top5Concerns = [];
        foreach ($concernDbCounts as $row) {
            if (count($top5Concerns) >= 5) break;
            $cnt = (int)$row['total'];
            $pct = $totalConcernsCount > 0 ? round(($cnt / $totalConcernsCount) * 100, 1) : 0;
            $top5Concerns[] = [
                'label'      => $row['label'],
                'category'   => $row['category_name'],
                'total'      => $cnt,
                'percentage' => $pct
            ];
        }

        // Fill remaining from database concerns if fewer than 5 have counts
        foreach ($allDbConcernCategories as $grp) {
            foreach ($grp['concerns'] ?? [] as $dbCon) {
                if (count($top5Concerns) >= 5) break 2;
                $cName = $dbCon['concern_name'];
                $alreadyInList = false;
                foreach ($top5Concerns as $existing) {
                    if ($existing['label'] === $cName) {
                        $alreadyInList = true;
                        break;
                    }
                }
                if (!$alreadyInList) {
                    $cnt = $dbCategoryMap[$cName] ?? 0;
                    $pct = $totalConcernsCount > 0 ? round(($cnt / $totalConcernsCount) * 100, 1) : 0;
                    $top5Concerns[] = [
                        'label'      => $cName,
                        'category'   => $grp['name'],
                        'total'      => $cnt,
                        'percentage' => $pct
                    ];
                }
            }
        }

        $concernCategories = $top5Concerns;

        // Group concern statistics under Academic and Social/Personal
        $concernsGrouped = [
            'Academic' => ['total' => 0, 'items' => []],
            'Social/Personal' => ['total' => 0, 'items' => []]
        ];
        foreach ($allDbConcernCategories as $grp) {
            $grpName = $grp['name'];
            if (!isset($concernsGrouped[$grpName])) {
                $concernsGrouped[$grpName] = ['total' => 0, 'items' => []];
            }
            foreach ($grp['concerns'] ?? [] as $dbCon) {
                $cName = $dbCon['concern_name'];
                $cnt = $dbCategoryMap[$cName] ?? 0;
                $concernsGrouped[$grpName]['total'] += $cnt;
                $concernsGrouped[$grpName]['items'][] = [
                    'id'         => (int)$dbCon['id'],
                    'name'       => $cName,
                    'total'      => $cnt,
                    'is_active'  => (int)$dbCon['is_active']
                ];
            }
        }

        // Per-program student counts (for bar chart)
        $programCounts = $this->db->fetchAll(
            "SELECT COALESCE(NULLIF(course,''), 'Unspecified') AS label, COUNT(*) AS total
             FROM students
             GROUP BY course
             ORDER BY total DESC
             LIMIT 6"
        );

        // Weekly counseling sessions (Monday to Sunday) - default to current week
        $now = new \DateTime();
        $dayOfWeek = (int) $now->format('N'); // 1 = Monday, 7 = Sunday
        $curMonday = (clone $now)->modify('-' . ($dayOfWeek - 1) . ' days');
        $curSunday = (clone $curMonday)->modify('+6 days');

        $weeklySessionsMap = [];
        $dbWeeklySessions = $this->db->fetchAll(
            "SELECT DATE(session_date) AS sdate, COUNT(*) AS total
             FROM sessions
             WHERE session_date >= ? AND session_date <= ?
             GROUP BY DATE(session_date)",
            [$curMonday->format('Y-m-d 00:00:00'), $curSunday->format('Y-m-d 23:59:59')]
        );
        foreach ($dbWeeklySessions as $row) {
            $weeklySessionsMap[$row['sdate']] = (int) $row['total'];
        }

        $weeklySessions = [];
        $dayLoop = clone $curMonday;
        while ($dayLoop <= $curSunday) {
            $ymd = $dayLoop->format('Y-m-d');
            $weeklySessions[] = [
                'date'  => $ymd,
                'day'   => $dayLoop->format('D'),
                'label' => $dayLoop->format('D, M j'), // e.g. "Mon, Oct 12"
                'total' => $weeklySessionsMap[$ymd] ?? 0
            ];
            $dayLoop->modify('+1 day');
        }

        $weeklySessionsPeriod = $curMonday->format('M j') . ' – ' . $curSunday->format('M j, Y'); // e.g. "Oct 12 – Oct 18, 2026"
        $weeklySessionsStart  = $curMonday->format('Y-m-d');
        $weeklySessionsEnd    = $curSunday->format('Y-m-d');

        // ── All requests lists ─────────────────────────────────────────
        $requestModel = new CounselingRequest();

        // Trigger PHP-based auto-archive (backup for MySQL event scheduler)
        $requestModel->runAutoArchive();

        $allRequests = $requestModel->all(); // List of all active student counseling requests

        // Build counselor assignment map: "course|year_level" => counselor name
        // Used to display actual assigned counselor even when counselor_id is NULL
        $counselorAssignmentMap = [];
        foreach ($rawCounselors as $rc) {
            if (($rc['designation'] ?? '') === 'Head Guidance Counselor'
                || stripos($rc['designation'] ?? '', 'Head') !== false
                || ($rc['designation'] ?? '') === 'OIC Vice President for Regal Formation and Student Life'
                || ($rc['designation'] ?? '') === 'Psychometrician') {
                continue;
            }
            $rcAssignments = \App\Models\Counselor::parseAssignments($rc['assigned_program'] ?? '', $rc['specialization'] ?? '');
            foreach ($rcAssignments as $prog => $years) {
                foreach ($years as $yr) {
                    $key = strtolower(trim($prog)) . '|' . strtolower(trim($yr));
                    if (!isset($counselorAssignmentMap[$key])) {
                        $counselorAssignmentMap[$key] = trim(($rc['first_name'] ?? '') . ' ' . ($rc['last_name'] ?? ''));
                    }
                }
                // Also map program-only key for counselors handling all years
                $progKey = strtolower(trim($prog)) . '|*';
                if (!isset($counselorAssignmentMap[$progKey])) {
                    $counselorAssignmentMap[$progKey] = trim(($rc['first_name'] ?? '') . ' ' . ($rc['last_name'] ?? ''));
                }
            }
        }

        // Fetch all sessions (counseling records)
        $allSessions = $this->db->fetchAll(
            "SELECT se.*,
                    CONCAT(s.first_name, ' ', s.last_name) AS student_name,
                    s.student_number, s.course, s.year_level,
                    CONCAT(c.first_name, ' ', c.last_name) AS counselor_name
             FROM sessions se
             JOIN students s ON s.id = se.student_id
             JOIN counselors c ON c.id = se.counselor_id
             ORDER BY se.session_date DESC"
        );

        // ── Counselor Workloads ────────────────────────────────────────
        $counselorsWorkload = [];
        foreach ($allCounselors as $c) {
            if (($c['designation'] ?? '') === 'Head Guidance Counselor') {
                continue;
            }
            $cId = (int) $c['id'];

            // Active Cases: approved requests assigned to this counselor
            $activeCasesRow = $this->db->fetchOne(
                "SELECT COUNT(*) AS total FROM counseling_requests WHERE counselor_id = ? AND status = 'Approved'",
                [$cId]
            );
            $activeCases = (int) ($activeCasesRow['total'] ?? 0);

            // Sessions this week
            $sessionsThisWeekRow = $this->db->fetchOne(
                "SELECT COUNT(*) AS total FROM sessions WHERE counselor_id = ? AND YEARWEEK(session_date, 1) = YEARWEEK(CURDATE(), 1)",
                [$cId]
            );
            $sessionsThisWeek = (int) ($sessionsThisWeekRow['total'] ?? 0);

            // Fake pending requests for workloads breakdown
            $pendingReqs = ($cId % 2 === 0) ? 2 : 1;

            $counselorFullName = trim(($c['first_name'] ?? '') . ' ' . ($c['last_name'] ?? ''));
            if (empty($counselorFullName)) {
                $counselorFullName = 'Counselor #' . $cId;
            }

            // Real completed sessions count from sessions table
            $completedSessionsRow = $this->db->fetchOne(
                "SELECT COUNT(*) AS total FROM sessions WHERE counselor_id = ? AND status = 'Completed'",
                [$cId]
            );
            $counselorCompletedSessions = (int) ($completedSessionsRow['total'] ?? 0);

            // Students handled count
            $studentsHandledRow = $this->db->fetchOne(
                "SELECT COUNT(DISTINCT student_id) AS total FROM sessions WHERE counselor_id = ?",
                [$cId]
            );
            $counselorStudentsHandled = (int) ($studentsHandledRow['total'] ?? 0);

            // Ongoing / follow-up cases
            $ongoingCasesRow = $this->db->fetchOne(
                "SELECT COUNT(*) AS total FROM sessions WHERE counselor_id = ? AND status IN ('Ongoing', 'For Follow-up')",
                [$cId]
            );
            $counselorOngoingCases = (int) ($ongoingCasesRow['total'] ?? 0);

            $counselorsWorkload[] = [
                'id' => $c['id'],
                'name' => $counselorFullName,
                'first_name' => $c['first_name'],
                'last_name' => $c['last_name'],
                'assigned_program' => $c['assigned_program'] ?? 'General',
                'designation' => $c['designation'] ?? 'Guidance Counselor',
                'specialization' => $c['specialization'] ?? 'General Counseling',
                'availability' => $c['availability'] ?? 'Mon–Fri',
                'profile_photo' => $c['profile_photo'] ?? null,
                'active_cases' => $activeCases,
                'sessions_this_week' => $sessionsThisWeek,
                'completed_sessions' => $counselorCompletedSessions,
                'students_handled' => $counselorStudentsHandled,
                'ongoing_cases' => $counselorOngoingCases,
                'pending_requests' => $pendingReqs
            ];
        }

        // ── REFERRALS — live from DB ────────────────────────────────────
        $referralModel = new Referral();
        // Ensure table exists
        $this->db->query(
            "CREATE TABLE IF NOT EXISTS referrals (
                id INT AUTO_INCREMENT PRIMARY KEY,
                student_id INT NOT NULL,
                student_number VARCHAR(50) NOT NULL DEFAULT '',
                student_name VARCHAR(150) NOT NULL DEFAULT '',
                counselor_id INT NULL,
                counselor_name VARCHAR(150) NULL,
                reason TEXT NOT NULL,
                referred_to VARCHAR(255) NOT NULL DEFAULT '',
                status ENUM('Pending','Referred','Completed','Cancelled') NOT NULL DEFAULT 'Pending',
                referred_by VARCHAR(100) DEFAULT 'Head Guidance',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                INDEX idx_student_id (student_id),
                INDEX idx_counselor_id (counselor_id),
                INDEX idx_status (status)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );
        $referrals = $referralModel->all();
        $activeReferralsCount = $referralModel->countActive();

        // Students list for Add Referral modal dropdown
        $allStudentsForReferral = $this->db->fetchAll(
            "SELECT id, student_number, first_name, middle_name, last_name, course, year_level
             FROM students
             WHERE student_number IS NOT NULL AND student_number != ''
             ORDER BY last_name, first_name ASC"
        );

        // Active counselors for assignment logic
        $counselorsForReferral = array_values(array_filter($allCounselors, function($c) {
            return stripos($c['designation'] ?? '', 'Head') === false
                && stripos($c['designation'] ?? '', 'Vice President') === false;
        }));

        // Information Services (loaded from database)
        $informationServiceModel = new InformationService();
        $services = $informationServiceModel->all();

        // Announcements (loaded from database)
        $announcementModel = new Announcement();
        $announcements     = $announcementModel->all('active');
        $archivedAnnouncements = $announcementModel->all('Archived');

        // Audit Logs — live from DB
        $auditLogModel = new AuditLog();
        $counselorLogs = $auditLogModel->getByRole('counselor', 150);
        $studentLogs   = $auditLogModel->getByRole('student',   150);

        // Recent Activity log items (Timeline)
        $activities = [
            ['icon' => '✔️', 'text' => 'Counselor Maria Reyes approved a counseling request.', 'time' => '10 mins ago'],
            ['icon' => '📝', 'text' => 'Student Juan Dela Cruz completed their student profile.', 'time' => '1 hour ago'],
            ['icon' => '📅', 'text' => 'New counseling request submitted by student Nursing1.', 'time' => '2 hours ago'],
            ['icon' => '🔗', 'text' => 'Referral completed for Ana Santos by Juan Cruz.', 'time' => '1 day ago'],
            ['icon' => '📢', 'text' => 'Announcement posted: Upcoming Career Development Seminars.', 'time' => '2 days ago'],
            ['icon' => '👤', 'text' => 'New counselor account created for head@kld.edu.ph.', 'time' => '3 days ago']
        ];

        // Render view
        $this->view('headcounselor', [
            'headCounselor'       => $headCounselor,
            'headCounselorEmail'  => $headCounselorEmail,
            'totalStudents'       => $totalStudents,
            'allStudents'         => $allStudents,
            'allCounselors'       => $allCounselors,
            'totalCounselorsCount'=> $totalCounselorsCount,
            'pendingCount'        => $pendingCount,
            'todayApptsCount'     => $todayApptsCount,
            'completedSessionsCount' => $completedSessionsCount,
            'activeReferralsCount'     => $activeReferralsCount,
            'allRequests'             => $allRequests,
            'allSessions'             => $allSessions,
            'counselorsWorkload'       => $counselorsWorkload,
            'referrals'               => $referrals,
            'allStudentsForReferral'  => $allStudentsForReferral,
            'counselorsForReferral'   => $counselorsForReferral,
            'services'            => $services,
            'announcements'       => $announcements,
            'archivedAnnouncements' => $archivedAnnouncements,
            'counselorLogs'       => $counselorLogs,
            'studentLogs'         => $studentLogs,
            'activities'          => $activities,
            // Enrollment stats
            'enrolledInGuidance'  => $enrolledInGuidance,
            'pendingVerification' => $pendingVerification,
            'registeredOnly'      => $registeredOnly,
            'archivedStudents'    => $archivedStudents,
            'courseBreakdown'     => $courseBreakdown,
            'yearBreakdown'       => $yearBreakdown,
            'monthlyRequests'     => $monthlyRequests,
            'concernCategories'   => $concernCategories,
            'top5Concerns'        => $top5Concerns,
            'totalConcernsCount'  => $totalConcernsCount,
            'programCounts'       => $programCounts,
            'weeklySessions'       => $weeklySessions,
            'weeklySessionsPeriod' => $weeklySessionsPeriod,
            'weeklySessionsStart'  => $weeklySessionsStart,
            'weeklySessionsEnd'    => $weeklySessionsEnd,
            'dailySessions'        => $weeklySessions,
            'dailySessionsPeriod'  => $weeklySessionsPeriod,
            // Archive data
            'archivedRequests'    => $requestModel->getArchived(),
            'archivedSessions'    => $requestModel->getArchivedSessions(),
            // Counselor assignment map for resolving Unassigned requests
            'counselorAssignmentMap' => $counselorAssignmentMap,
            // Master dynamic concern categories & subcategories
            'allConcernCategories'   => (new ConcernCategory())->getAll(),
            'concernsGrouped'        => $concernsGrouped,
        ]);
    }

    // ------------------------------------------------------------------
    // POST /headcounselor/updateCounselor
    // ------------------------------------------------------------------
    public function updateCounselor(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $counselorId = (int) $input['id'];
        $email = trim($input['email'] ?? '');
        $designation = trim($input['designation'] ?? '');
        $specialization = trim($input['specialization'] ?? '');
        $assignedProgram = trim($input['assigned_program'] ?? '');
        if (!empty($input['assignments']) && is_array($input['assignments'])) {
            $formatted = \App\Models\Counselor::formatAssignments($input['assignments']);
            $assignedProgram = $formatted['assigned_program'];
            $specialization = $formatted['specialization'];
        }
        $availability = trim($input['availability'] ?? '');
        $canManageRequests = isset($input['can_manage_requests']) ? (int)$input['can_manage_requests'] : 1;

        try {
            $cRow = $this->db->fetchOne("SELECT user_id FROM counselors WHERE id = ?", [$counselorId]);
            if ($cRow && !empty($email)) {
                $this->db->query("UPDATE users SET email = ? WHERE id = ?", [$email, (int)$cRow['user_id']]);
            }

            $this->db->query(
                "UPDATE counselors SET designation = ?, specialization = ?, assigned_program = ?, availability = ?, can_manage_requests = ? WHERE id = ?",
                [$designation, $specialization, $assignedProgram, $availability, $canManageRequests, $counselorId]
            );

            $authText = $canManageRequests ? 'Authorized' : 'Restricted';

            // Audit log
            (new AuditLog())->log(
                (int) $_SESSION['user_id'],
                $_SESSION['user_name'] ?? 'Head Counselor',
                'counselor',
                'Counselor record updated for counselor ID ' . $counselorId . ' — ' . $designation . ', ' . $specialization . ' [Request Authority: ' . $authText . ']'
            );

            echo json_encode(['ok' => true]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Database update failed']);
        }
    }

    // ------------------------------------------------------------------
    // POST /headcounselor/toggleRequestAuthority
    // ------------------------------------------------------------------
    public function toggleRequestAuthority(): void
    {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $counselorId = (int) ($input['id'] ?? 0);
        $hasAuthority = (int) ($input['can_manage_requests'] ?? 0);

        if (!$counselorId) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Counselor ID is required']);
            return;
        }

        try {
            $this->db->query(
                "UPDATE counselors SET can_manage_requests = ? WHERE id = ?",
                [$hasAuthority, $counselorId]
            );
            $counselor = $this->counselorModel->findById($counselorId);
            $cName = $counselor ? ($counselor['first_name'] . ' ' . $counselor['last_name']) : "Counselor #{$counselorId}";
            $statusText = $hasAuthority ? 'granted' : 'revoked';

            (new AuditLog())->log(
                (int) $_SESSION['user_id'],
                $_SESSION['user_name'] ?? 'Head Counselor',
                'counselor',
                "Request form management authority {$statusText} for {$cName}"
            );

            echo json_encode([
                'ok' => true,
                'message' => "Request form management authority {$statusText} for {$cName} successfully.",
                'can_manage_requests' => $hasAuthority
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Failed to update authority: ' . $e->getMessage()]);
        }
    }

    // ------------------------------------------------------------------
    // POST /headcounselor/updateProfile
    // ------------------------------------------------------------------
    public function updateProfile(): void
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
            return;
        }

        $userId = (int) ($_SESSION['user_id'] ?? 0);
        if (!$userId) {
            http_response_code(401);
            echo json_encode(['ok' => false, 'error' => 'Not authenticated']);
            return;
        }

        $counselor = $this->counselorModel->findByUserId($userId);
        if (!$counselor) {
            http_response_code(404);
            echo json_encode(['ok' => false, 'error' => 'Head counselor profile not found']);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;

        $firstName     = trim($input['first_name'] ?? '');
        $lastName      = trim($input['last_name'] ?? '');
        $email         = trim($input['email'] ?? '');
        $specialization= trim($input['specialization'] ?? '');
        $availability  = trim($input['availability'] ?? '');
        $licenseNumber = trim($input['license_number'] ?? '');

        if ($firstName === '' || $lastName === '') {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'First name and last name are required.']);
            return;
        }

        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Invalid email address format.']);
            return;
        }

        if ($email !== '' && !str_ends_with(strtolower($email), '@kld.edu.ph')) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Email must end with @kld.edu.ph']);
            return;
        }

        // Check if email is already taken by another user
        if ($email !== '') {
            $existing = $this->db->fetchOne("SELECT id FROM users WHERE email = ? AND id != ?", [$email, $userId]);
            if ($existing) {
                http_response_code(400);
                echo json_encode(['ok' => false, 'error' => 'This email address is already in use by another account.']);
                return;
            }
        }

        try {
            $pdo = $this->db->getPdo();
            $pdo->beginTransaction();

            $this->db->query(
                "UPDATE counselors SET first_name = ?, last_name = ?, specialization = ?, availability = ?, license_number = ? WHERE id = ?",
                [$firstName, $lastName, $specialization, $availability, $licenseNumber, (int)$counselor['id']]
            );

            if ($email !== '') {
                $this->db->query("UPDATE users SET email = ? WHERE id = ?", [$email, $userId]);
            }

            $pdo->commit();

            $_SESSION['user_name'] = $firstName . ' ' . $lastName;

            // Audit log
            (new AuditLog())->log(
                $userId,
                $firstName . ' ' . $lastName,
                'counselor',
                'Head Guidance Counselor updated their personal profile details.'
            );

            echo json_encode(['ok' => true, 'message' => 'Profile updated successfully']);
        } catch (\Exception $e) {
            if (isset($pdo) && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Failed to update profile: ' . $e->getMessage()]);
        }
    }

    // ------------------------------------------------------------------
    // POST /headcounselor/addCounselor
    // ------------------------------------------------------------------
    public function addCounselor(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            return;
        }

        header('Content-Type: application/json');
        $input = json_decode(file_get_contents('php://input'), true);

        $firstName      = trim($input['first_name'] ?? '');
        $lastName       = trim($input['last_name'] ?? '');
        $email          = strtolower(trim($input['email'] ?? ''));
        $designation    = trim($input['designation'] ?? 'Guidance Counselor');
        $specialization = trim($input['specialization'] ?? '');
        $assignedProgram = trim($input['assigned_program'] ?? '');
        if (!empty($input['assignments']) && is_array($input['assignments'])) {
            $formatted = \App\Models\Counselor::formatAssignments($input['assignments']);
            $assignedProgram = $formatted['assigned_program'];
            $specialization = $formatted['specialization'];
        }

        // ── Validation ───────────────────────────────────────────────
        if (!$firstName || !$lastName || !$email) {
            http_response_code(400);
            echo json_encode(['error' => 'First name, last name, and email are required.']);
            return;
        }
        if (!str_ends_with($email, '@kld.edu.ph')) {
            http_response_code(400);
            echo json_encode(['error' => 'Email must end with @kld.edu.ph']);
            return;
        }

        // Check if email already exists
        $existing = $this->db->fetchOne("SELECT id FROM users WHERE email = ?", [$email]);
        if ($existing) {
            http_response_code(409);
            echo json_encode(['error' => 'An account with that email already exists.']);
            return;
        }

        // ── Create user account ──────────────────────────────────────
        $tempPassword = 'KLD@2026';
        $hash = password_hash($tempPassword, PASSWORD_BCRYPT, ['cost' => 12]);

        try {
            $this->db->query(
                "INSERT INTO users (email, password_hash, role, is_verified, is_active, force_password_change)
                 VALUES (?, ?, 'counselor', 1, 1, 1)",
                [$email, $hash]
            );
            $userId = (int) $this->db->lastInsertId();

            $canManageRequests = isset($input['can_manage_requests']) ? (int)$input['can_manage_requests'] : 1;

            // ── Create counselor record ──────────────────────────────
            $this->db->query(
                "INSERT INTO counselors (user_id, first_name, last_name, designation, specialization, assigned_program, can_manage_requests)
                 VALUES (?, ?, ?, ?, ?, ?, ?)",
                [$userId, $firstName, $lastName, $designation, $specialization, $assignedProgram, $canManageRequests]
            );

            // ── Store welcome notification in messages table ─────────
            $welcomeMessage = "Dear Mr./Ms. {$lastName},\n\n"
                . "Your Guidance Counselor account for the GCSCAU Digital Guidance Counseling Management System has been created.\n\n"
                . "You may now log in using the following credentials:\n\n"
                . "Email: {$email}\n"
                . "Temporary Password: {$tempPassword}\n\n"
                . "For security purposes, you will be required to change your password upon your first login.\n\n"
                . "Thank you.\n"
                . "GCSCAU\nKolehiyo ng Lungsod ng Dasmariñas";

            $this->db->query(
                "INSERT INTO messages (sender_id, receiver_id, body, sent_at)
                 VALUES (?, ?, ?, NOW())",
                [$_SESSION['user_id'], $userId, $welcomeMessage]
            );

            // ── Send Actual Email ────────────────────────────────────
            require_once APP_ROOT . '/app/Services/EmailService.php';
            $emailService = new \App\Services\EmailService();
            $emailSent = $emailService->sendCounselorWelcome($email, $lastName, $tempPassword);

            // Audit log
            (new AuditLog())->log(
                (int) $_SESSION['user_id'],
                $_SESSION['user_name'] ?? 'Head Counselor',
                'counselor',
                'Counselor account created for ' . $firstName . ' ' . $lastName . ' (' . $email . ')'
            );

            echo json_encode([
                'ok' => true,
                'message' => "Counselor account for {$firstName} {$lastName} has been created successfully. Temporary password: {$tempPassword}"
            ]);

        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to create counselor account: ' . $e->getMessage()]);
        }
    }

    // ------------------------------------------------------------------
    // POST /headcounselor/changePassword  (Force password change)
    // ------------------------------------------------------------------
    public function changePassword(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            return;
        }

        header('Content-Type: application/json');
        $input = json_decode(file_get_contents('php://input'), true);

        $currentPassword = $input['current_password'] ?? '';
        $newPassword     = $input['new_password'] ?? '';
        $confirmPassword = $input['confirm_password'] ?? '';

        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            http_response_code(401);
            echo json_encode(['error' => 'Not authenticated']);
            return;
        }

        if (strlen($newPassword) < 8) {
            http_response_code(400);
            echo json_encode(['error' => 'New password must be at least 8 characters.']);
            return;
        }
        if ($newPassword !== $confirmPassword) {
            http_response_code(400);
            echo json_encode(['error' => 'New password and confirmation do not match.']);
            return;
        }

        // Verify current password
        $user = $this->db->fetchOne("SELECT * FROM users WHERE id = ?", [$userId]);
        if (!$user || !password_verify($currentPassword, $user['password_hash'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Current password is incorrect.']);
            return;
        }

        // Update password and clear the flag
        $newHash = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12]);
        $this->db->query(
            "UPDATE users SET password_hash = ?, force_password_change = 0 WHERE id = ?",
            [$newHash, $userId]
        );

        $_SESSION['force_password_change'] = false;

        echo json_encode(['ok' => true, 'message' => 'Password changed successfully. Your account is now activated.']);
    }

    // ------------------------------------------------------------------
    // POST /headcounselor/postAnnouncement
    // ------------------------------------------------------------------
    public function postAnnouncement(): void
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;

        $title       = trim($input['title'] ?? '');
        $description = trim($input['description'] ?? '');
        $audience    = trim($input['audience'] ?? 'All Staff & Students');
        $priority    = trim($input['priority'] ?? 'General');
        $status      = trim($input['status'] ?? 'Published');

        if (empty($title) || empty($description)) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Title and description are required.']);
            return;
        }

        try {
            $announcementModel = new Announcement();
            $id = $announcementModel->create([
                'title'       => $title,
                'description' => $description,
                'audience'    => $audience,
                'priority'    => $priority,
                'author'      => 'Head Guidance Counselor',
                'status'      => $status
            ]);

            echo json_encode([
                'ok'      => true,
                'message' => 'Announcement posted and published successfully.',
                'id'      => $id,
                'date'    => date('Y-m-d')
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Failed to save announcement: ' . $e->getMessage()]);
        }
    }

    // ------------------------------------------------------------------
    // POST /headcounselor/archiveAnnouncement
    // ------------------------------------------------------------------
    public function archiveAnnouncement(): void
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $id = (int) ($input['id'] ?? 0);

        if (!$id) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Announcement ID is required.']);
            return;
        }

        try {
            $announcementModel = new Announcement();
            $announcementModel->archive($id);

            echo json_encode([
                'ok'      => true,
                'message' => 'Announcement archived successfully.'
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Failed to archive announcement: ' . $e->getMessage()]);
        }
    }

    // ------------------------------------------------------------------
    // POST /headcounselor/restoreAnnouncement
    // ------------------------------------------------------------------
    public function restoreAnnouncement(): void
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $id = (int) ($input['id'] ?? 0);

        if (!$id) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Announcement ID is required.']);
            return;
        }

        try {
            $announcementModel = new Announcement();
            $announcementModel->restore($id);

            echo json_encode([
                'ok'      => true,
                'message' => 'Announcement restored successfully and is now active.'
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Failed to restore announcement: ' . $e->getMessage()]);
        }
    }

    // ------------------------------------------------------------------
    // POST /headcounselor/publishAnnouncement
    // ------------------------------------------------------------------
    public function publishAnnouncement(): void
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $id = (int) ($input['id'] ?? 0);

        if (!$id) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Announcement ID is required.']);
            return;
        }

        try {
            $announcementModel = new Announcement();
            $announcementModel->update($id, ['status' => 'Published']);

            echo json_encode([
                'ok'      => true,
                'message' => 'Announcement published successfully.'
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Failed to publish announcement: ' . $e->getMessage()]);
        }
    }

    // ------------------------------------------------------------------
    // POST /headcounselor/archiverequest — manually archive a request
    // ------------------------------------------------------------------
    public function archiverequest(): void
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $requestId = (int) ($input['request_id'] ?? 0);

        if (!$requestId) {
            echo json_encode(['ok' => false, 'error' => 'Request ID is required.']);
            return;
        }

        try {
            $requestModel = new CounselingRequest();
            $requestModel->archive($requestId);

            (new AuditLog())->log(
                (int) $_SESSION['user_id'],
                $_SESSION['user_name'] ?? 'Head Counselor',
                'counselor',
                'Archived counseling request #' . $requestId
            );

            echo json_encode(['ok' => true, 'message' => 'Request archived successfully.']);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Failed to archive: ' . $e->getMessage()]);
        }
    }

    // ------------------------------------------------------------------
    // POST /headcounselor/restorerequest — restore an archived request
    // ------------------------------------------------------------------
    public function restorerequest(): void
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $requestId = (int) ($input['request_id'] ?? 0);

        if (!$requestId) {
            echo json_encode(['ok' => false, 'error' => 'Request ID is required.']);
            return;
        }

        try {
            $requestModel = new CounselingRequest();
            $requestModel->restore($requestId);

            (new AuditLog())->log(
                (int) $_SESSION['user_id'],
                $_SESSION['user_name'] ?? 'Head Counselor',
                'counselor',
                'Restored counseling request #' . $requestId . ' from archive'
            );

            echo json_encode(['ok' => true, 'message' => 'Request restored from archive.']);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Failed to restore: ' . $e->getMessage()]);
        }
    }

    // ------------------------------------------------------------------
    // GET /headcounselor/getAuditLogs — live AJAX polling endpoint
    // ------------------------------------------------------------------
    public function getAuditLogs(): void
    {
        header('Content-Type: application/json');

        $role  = trim($_GET['role'] ?? '');  // 'counselor' | 'student'
        $limit = min((int) ($_GET['limit'] ?? 200), 500);

        $auditLogModel = new AuditLog();

        if (in_array($role, ['counselor', 'student'], true)) {
            $logs = $auditLogModel->getByRole($role, $limit);
        } else {
            $logs = $auditLogModel->getByRole(null, $limit);
        }

        // Normalise timestamps for the front-end
        $out = array_map(function(array $row): array {
            return [
                'id'         => (int) $row['id'],
                'actor_name' => $row['actor_name'],
                'role'       => $row['role'],
                'action'     => $row['action'],
                'date'       => date('M j, Y',  strtotime($row['created_at'])),
                'time'       => date('H:i:s',   strtotime($row['created_at'])),
                'datetime'   => $row['created_at'],
            ];
        }, $logs);

        echo json_encode(['ok' => true, 'logs' => $out, 'total' => count($out)]);
    }

    // ------------------------------------------------------------------
    // POST /headcounselor/addService — Create guidance information service
    // ------------------------------------------------------------------
    public function addService(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
            return;
        }

        header('Content-Type: application/json');
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? $_POST;

        $title = trim($data['title'] ?? '');
        $serviceType = trim($data['service_type'] ?? 'Guidance Activities');
        $description = trim($data['description'] ?? '');
        $targetDate = trim($data['target_date'] ?? '');
        $targetTime = trim($data['target_time'] ?? '');
        $venue = trim($data['venue'] ?? 'Guidance Office / Main Hall');
        $targetAudience = trim($data['target_audience'] ?? 'All Students');
        $status = trim($data['status'] ?? 'Planned');

        if ($title === '' || $targetDate === '') {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Activity title and target date are required.']);
            return;
        }

        try {
            $serviceModel = new InformationService();
            $newId = $serviceModel->create([
                'title' => $title,
                'service_type' => $serviceType,
                'description' => $description,
                'target_date' => $targetDate,
                'target_time' => $targetTime,
                'venue' => $venue,
                'target_audience' => $targetAudience,
                'status' => $status,
                'created_by' => (int)$_SESSION['user_id']
            ]);

            (new AuditLog())->log(
                (int)$_SESSION['user_id'],
                $_SESSION['user_name'] ?? 'Head Counselor',
                'counselor',
                'Created guidance information service: ' . $title
            );

            echo json_encode([
                'ok' => true,
                'message' => 'Information service activity created successfully.',
                'id' => $newId
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
    }

    // ------------------------------------------------------------------
    // POST /headcounselor/updateService — Update guidance information service
    // ------------------------------------------------------------------
    public function updateService(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
            return;
        }

        header('Content-Type: application/json');
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? $_POST;

        $id = (int)($data['id'] ?? 0);
        $title = trim($data['title'] ?? '');
        $targetDate = trim($data['target_date'] ?? '');

        if ($id <= 0 || $title === '' || $targetDate === '') {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Missing ID, title, or target date.']);
            return;
        }

        try {
            $serviceModel = new InformationService();
            $updated = $serviceModel->update($id, [
                'title' => $title,
                'service_type' => trim($data['service_type'] ?? 'Guidance Activities'),
                'description' => trim($data['description'] ?? ''),
                'target_date' => $targetDate,
                'target_time' => trim($data['target_time'] ?? ''),
                'venue' => trim($data['venue'] ?? 'Guidance Office / Main Hall'),
                'target_audience' => trim($data['target_audience'] ?? 'All Students'),
                'status' => trim($data['status'] ?? 'Planned')
            ]);

            if ($updated) {
                (new AuditLog())->log(
                    (int)$_SESSION['user_id'],
                    $_SESSION['user_name'] ?? 'Head Counselor',
                    'counselor',
                    'Updated guidance information service #' . $id . ': ' . $title
                );
                echo json_encode(['ok' => true, 'message' => 'Information service updated successfully.']);
            } else {
                echo json_encode(['ok' => false, 'error' => 'No changes made or service not found.']);
            }
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
    }

    // ------------------------------------------------------------------
    // ------------------------------------------------------------------
    // GET /headcounselor/getStudentCounselor — AJAX: get assigned counselor
    // ------------------------------------------------------------------
    public function getStudentCounselor(): void
    {
        header('Content-Type: application/json');
        $studentId = (int) ($_GET['student_id'] ?? 0);
        if (!$studentId) {
            echo json_encode(['error' => 'Missing student_id']);
            return;
        }

        $student = $this->db->fetchOne(
            "SELECT id, student_number, first_name, middle_name, last_name, course, year_level FROM students WHERE id = ?",
            [$studentId]
        );
        if (!$student) {
            echo json_encode(['error' => 'Student not found']);
            return;
        }

        $course     = strtolower(trim($student['course'] ?? ''));
        $yearLevel  = strtolower(trim($student['year_level'] ?? ''));

        // Fetch all relevant counselors (exclude Head / VP / dummy accounts)
        $counselors = $this->db->fetchAll(
            "SELECT id, first_name, middle_name, last_name, assigned_program, specialization
             FROM counselors
             WHERE designation NOT LIKE '%Vice President%'
               AND designation NOT LIKE '%Head%'
               AND id NOT IN (1,2,4)
             ORDER BY id ASC"
        );

        $bestMatch  = null;
        $bestScore  = -1;

        foreach ($counselors as $c) {
            $assignments = \App\Models\Counselor::parseAssignments($c['assigned_program'] ?? '', $c['specialization'] ?? '');
            $score = 0;

            if (\App\Models\Counselor::studentMatchesAssignments($assignments, $student['course'] ?? '', $student['year_level'] ?? '')) {
                // Perfect match for program and handled year level
                $score += 25;
            } else {
                // Partial check: course match only
                $cCourse = strtolower($student['course'] ?? '');
                foreach (array_keys($assignments) as $pName) {
                    if (stripos($cCourse, $pName) !== false || stripos($pName, $cCourse) !== false) {
                        $score += 10;
                        break;
                    }
                }
            }

            if ($score > $bestScore && $score > 0) {
                $bestScore = $score;
                $bestMatch = $c;
            }
        }

        $result = [
            'student' => [
                'id'             => (int)$student['id'],
                'student_number' => $student['student_number'],
                'full_name'      => trim($student['first_name'] . ' ' . ($student['middle_name'] ? $student['middle_name'] . ' ' : '') . $student['last_name']),
                'course'         => $student['course'],
                'year_level'     => $student['year_level'],
            ],
            'counselor' => $bestMatch ? [
                'id'   => (int)$bestMatch['id'],
                'name' => trim($bestMatch['first_name'] . ' ' . $bestMatch['last_name']),
            ] : null,
        ];

        echo json_encode($result);
    }

    // ------------------------------------------------------------------
    // POST /headcounselor/addReferral — Save a new referral
    // ------------------------------------------------------------------
    public function addReferral(): void
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            return;
        }

        $studentId    = (int)   trim($_POST['student_id']    ?? '');
        $counselorId  = (int)   trim($_POST['counselor_id']  ?? 0);
        $counselorName = trim($_POST['counselor_name'] ?? '');
        $reason       =         trim($_POST['reason']         ?? '');
        $referredTo   =         trim($_POST['referred_to']    ?? '');
        $status       =         trim($_POST['status']         ?? 'Pending');

        if (!$studentId || empty($reason) || empty($referredTo)) {
            echo json_encode(['error' => 'Required fields: student, reason, and referred_to.']);
            return;
        }

        $allowed = ['Pending', 'Referred', 'Completed', 'Cancelled'];
        if (!in_array($status, $allowed, true)) {
            $status = 'Pending';
        }

        // Fetch student info
        $student = $this->db->fetchOne(
            "SELECT id, student_number, first_name, middle_name, last_name, course, year_level FROM students WHERE id = ?",
            [$studentId]
        );
        if (!$student) {
            echo json_encode(['error' => 'Student not found.']);
            return;
        }

        $studentName   = trim($student['first_name'] . ' ' . ($student['middle_name'] ? $student['middle_name'] . ' ' : '') . $student['last_name']);
        $studentNumber = $student['student_number'];

        $userId = (int)($_SESSION['user_id'] ?? 0);
        $hcRow  = $this->counselorModel->findByUserId($userId);
        $hcName = $hcRow ? trim(($hcRow['first_name'] ?? '') . ' ' . ($hcRow['last_name'] ?? '')) : 'Head Guidance';

        // Persist referral
        $this->db->query(
            "INSERT INTO referrals (student_id, student_number, student_name, counselor_id, counselor_name, reason, referred_to, status, referred_by, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())",
            [
                $studentId,
                $studentNumber,
                $studentName,
                $counselorId ?: null,
                $counselorName ?: null,
                $reason,
                $referredTo,
                $status,
                $hcName,
            ]
        );
        $newId = (int)$this->db->lastInsertId();

        // Audit log
        try {
            $auditLog = new AuditLog();
            $auditLog->log($userId, $hcName, 'head_counselor', "Added referral for student {$studentName} ({$studentNumber}) → {$referredTo} [{$status}]");
        } catch (\Throwable) {}

        echo json_encode([
            'success'        => true,
            'referral_id'    => $newId,
            'student_name'   => $studentName,
            'student_number' => $studentNumber,
            'course'         => $student['course'],
            'year_level'     => $student['year_level'],
            'counselor_name' => $counselorName ?: 'Unassigned',
            'reason'         => $reason,
            'referred_to'    => $referredTo,
            'status'         => $status,
            'created_at'     => date('Y-m-d H:i:s'),
        ]);
    }

    // ------------------------------------------------------------------
    // POST /headcounselor/updateReferralStatus — Update status of a referral
    // ------------------------------------------------------------------
    public function updateReferralStatus(): void
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            return;
        }

        $raw  = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? $_POST;

        $referralId = (int)($data['referral_id'] ?? 0);
        $status     = trim($data['status'] ?? '');

        if (!$referralId) {
            echo json_encode(['error' => 'Missing referral ID.']);
            return;
        }

        $allowed = ['Pending', 'Referred', 'Completed', 'Cancelled'];
        if (!in_array($status, $allowed, true)) {
            echo json_encode(['error' => 'Invalid status. Must be Pending, Referred, Completed, or Cancelled.']);
            return;
        }

        $referral = $this->db->fetchOne("SELECT * FROM referrals WHERE id = ?", [$referralId]);
        if (!$referral) {
            echo json_encode(['error' => 'Referral record not found.']);
            return;
        }

        // Update status
        $this->db->query("UPDATE referrals SET status = ?, updated_at = NOW() WHERE id = ?", [$status, $referralId]);

        // Audit log
        $userId = (int)($_SESSION['user_id'] ?? 0);
        $hcRow  = $this->counselorModel->findByUserId($userId);
        $hcName = $hcRow ? trim(($hcRow['first_name'] ?? '') . ' ' . ($hcRow['last_name'] ?? '')) : 'Head Guidance';

        try {
            $auditLog = new AuditLog();
            $auditLog->log(
                $userId,
                $hcName,
                'head_counselor',
                "Updated referral #{$referralId} status for student {$referral['student_name']} ({$referral['student_number']}) to [{$status}]"
            );
        } catch (\Throwable) {}

        echo json_encode([
            'success'     => true,
            'referral_id' => $referralId,
            'status'      => $status,
        ]);
        exit;
    }

    // POST /headcounselor/deleteService — Delete guidance information service
    // ------------------------------------------------------------------
    public function deleteService(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
            return;
        }

        header('Content-Type: application/json');
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? $_POST;

        $id = (int)($data['id'] ?? 0);
        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Missing service ID.']);
            return;
        }

        try {
            $serviceModel = new InformationService();
            $existing = $serviceModel->findById($id);
            $deleted = $serviceModel->delete($id);

            if ($deleted) {
                (new AuditLog())->log(
                    (int)$_SESSION['user_id'],
                    $_SESSION['user_name'] ?? 'Head Counselor',
                    'counselor',
                    'Deleted guidance information service #' . $id . ' (' . ($existing['title'] ?? 'activity') . ')'
                );
                echo json_encode(['ok' => true, 'message' => 'Information service deleted successfully.']);
            } else {
                echo json_encode(['ok' => false, 'error' => 'Service not found.']);
            }
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
    }

    // ------------------------------------------------------------------
    // POST /headcounselor/saveconcerncategory
    // ------------------------------------------------------------------
    public function saveconcerncategory(): void
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['ok' => false, 'error' => 'Invalid request method.']);
            exit;
        }

        $userId = (int) $_SESSION['user_id'];
        $headCounselor = $this->counselorModel->findByUserId($userId);
        $headName = trim(($headCounselor['first_name'] ?? '') . ' ' . ($headCounselor['last_name'] ?? ''));

        $raw  = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? $_POST;

        $id   = (int) ($data['id'] ?? 0);
        $name = trim($data['name'] ?? '');

        // Restriction: Do not allow the creation of additional main categories
        echo json_encode([
            'ok' => false,
            'error' => 'Creation of additional main categories is restricted. Only Academic and Social/Personal are allowed.'
        ]);
        exit;
    }

    // ------------------------------------------------------------------
    // POST /headcounselor/toggleconcerncategorystatus
    // ------------------------------------------------------------------
    public function toggleconcerncategorystatus(): void
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['ok' => false, 'error' => 'Invalid request method.']);
            exit;
        }

        $userId = (int) $_SESSION['user_id'];
        $headCounselor = $this->counselorModel->findByUserId($userId);
        $headName = trim(($headCounselor['first_name'] ?? '') . ' ' . ($headCounselor['last_name'] ?? ''));

        $raw  = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? $_POST;

        $id       = (int) ($data['id'] ?? 0);
        $isActive = !empty($data['is_active']);

        if (!$id) {
            echo json_encode(['ok' => false, 'error' => 'Category ID is required.']);
            exit;
        }

        $model = new ConcernCategory();
        $cat = $model->findById($id);
        if (!$cat) {
            echo json_encode(['ok' => false, 'error' => 'Category not found.']);
            exit;
        }

        try {
            $model->setCategoryStatus($id, $isActive, $userId);
            $actionLabel = $isActive ? 'activated' : 'deactivated';
            (new AuditLog())->log($userId, $headName, 'headcounselor', "{$actionLabel} concern category: {$cat['name']} (#{$id})");

            echo json_encode([
                'ok' => true,
                'is_active' => $isActive ? 1 : 0,
                'message' => "Category successfully {$actionLabel}."
            ]);
        } catch (\Throwable $e) {
            echo json_encode(['ok' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
        exit;
    }

    // ------------------------------------------------------------------
    // POST /headcounselor/saveconcern OR /headcounselor/saveconcernsubcategory
    // ------------------------------------------------------------------
    public function saveconcern(): void
    {
        $this->saveconcernsubcategory();
    }

    public function saveconcernsubcategory(): void
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['ok' => false, 'error' => 'Invalid request method.']);
            exit;
        }

        $userId = (int) $_SESSION['user_id'];
        $headCounselor = $this->counselorModel->findByUserId($userId);
        $headName = trim(($headCounselor['first_name'] ?? '') . ' ' . ($headCounselor['last_name'] ?? ''));

        $raw  = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? $_POST;

        $id         = (int) ($data['id'] ?? 0);
        $categoryId = (int) ($data['category_id'] ?? 0);
        $name       = trim($data['concern_name'] ?? ($data['name'] ?? ''));

        if (!$categoryId) {
            echo json_encode(['ok' => false, 'error' => 'Please select a parent category (Academic or Social/Personal).']);
            exit;
        }

        if ($name === '') {
            echo json_encode(['ok' => false, 'error' => 'Concern name cannot be empty.']);
            exit;
        }

        $model = new ConcernCategory();
        $cat = $model->findById($categoryId);
        if (!$cat || !in_array($cat['name'], ['Academic', 'Social/Personal'], true)) {
            echo json_encode(['ok' => false, 'error' => 'Concerns can only be added under existing Academic or Social/Personal categories.']);
            exit;
        }

        // Prevent duplicate concern names under the same category
        if ($model->concernExists($categoryId, $name, $id > 0 ? $id : null)) {
            echo json_encode(['ok' => false, 'error' => "A concern named '{$name}' already exists under {$cat['name']}."]);
            exit;
        }

        try {
            if ($id > 0) {
                $model->updateConcern($id, $categoryId, $name, $userId);
                (new AuditLog())->log($userId, $headName, 'headcounselor', "Updated concern #{$id} name to: {$name} (Category: {$cat['name']})");
                $subId = $id;
            } else {
                $subId = $model->createConcern($categoryId, $name, $userId);
                (new AuditLog())->log($userId, $headName, 'headcounselor', "Created new concern: {$name} under {$cat['name']}");
            }

            echo json_encode([
                'ok' => true,
                'id' => $subId,
                'category_id' => $categoryId,
                'concern_name' => $name,
                'name' => $name,
                'message' => $id > 0 ? 'Concern updated successfully.' : 'Concern created successfully.'
            ]);
        } catch (\Throwable $e) {
            echo json_encode(['ok' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
        exit;
    }

    // ------------------------------------------------------------------
    // POST /headcounselor/toggleconcernstatus OR /headcounselor/toggleconcernsubcategorystatus
    // ------------------------------------------------------------------
    public function toggleconcernstatus(): void
    {
        $this->toggleconcernsubcategorystatus();
    }

    public function toggleconcernsubcategorystatus(): void
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['ok' => false, 'error' => 'Invalid request method.']);
            exit;
        }

        $userId = (int) $_SESSION['user_id'];
        $headCounselor = $this->counselorModel->findByUserId($userId);
        $headName = trim(($headCounselor['first_name'] ?? '') . ' ' . ($headCounselor['last_name'] ?? ''));

        $raw  = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? $_POST;

        $id       = (int) ($data['id'] ?? 0);
        $isActive = !empty($data['is_active']);

        if (!$id) {
            echo json_encode(['ok' => false, 'error' => 'Concern ID is required.']);
            exit;
        }

        $model = new ConcernCategory();
        $sub = $model->findConcernById($id);
        if (!$sub) {
            echo json_encode(['ok' => false, 'error' => 'Concern not found.']);
            exit;
        }

        try {
            $model->setConcernStatus($id, $isActive, $userId);
            $actionLabel = $isActive ? 'activated' : 'deactivated';
            (new AuditLog())->log($userId, $headName, 'headcounselor', "{$actionLabel} concern: {$sub['concern_name']} (#{$id})");

            echo json_encode([
                'ok' => true,
                'is_active' => $isActive ? 1 : 0,
                'message' => "Concern successfully {$actionLabel}."
            ]);
        } catch (\Throwable $e) {
            echo json_encode(['ok' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
        exit;
    }

    // ------------------------------------------------------------------
    // GET /headcounselor/getconcerncategories
    // ------------------------------------------------------------------
    public function getconcerncategories(): void
    {
        header('Content-Type: application/json');
        try {
            $model = new ConcernCategory();
            echo json_encode([
                'ok' => true,
                'categories' => $model->getAll()
            ]);
        } catch (\Throwable $e) {
            echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }
}
