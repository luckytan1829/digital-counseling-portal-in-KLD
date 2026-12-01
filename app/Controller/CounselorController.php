<?php
declare(strict_types=1);

namespace App\Controller;

use App\Core\Controller;
use App\Core\Database;
use App\Models\Counselor;
use App\Models\CounselingRequest;
use App\Models\Session;
use App\Models\Student;
use App\Models\Message;
use App\Models\Announcement;
use App\Models\AuditLog;
use App\Models\InformationService;
use App\Models\WellnessAssessment;
use App\Services\EmailService;

/**
 * CounselorController — requires an authenticated counselor session.
 */
class CounselorController extends Controller
{
    private Counselor $counselorModel;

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

        $this->counselorModel = new Counselor();
    }

    // ------------------------------------------------------------------
    // GET /counselor — main dashboard
    // ------------------------------------------------------------------
    public function index(): void
    {
        $userId   = (int) $_SESSION['user_id'];
        $counselor = $this->counselorModel->findByUserId($userId);

        $counselorId = $counselor ? (int) $counselor['id'] : 0;

        // ── Program-based & Counselor-based filtering ───────────────
        // Head Guidance Counselor sees ALL students & records; regular counselors
        // only see what students/records they are handling.
        $isHead = $counselor && stripos($counselor['designation'] ?? '', 'Head') !== false;

        $db = \App\Core\Database::getInstance();
        $allDbPrograms = array_column(
            $db->fetchAll("SELECT DISTINCT course FROM students WHERE course IS NOT NULL AND TRIM(course) != '' ORDER BY course"),
            'course'
        );
        $allDbYearsRaw = array_column(
            $db->fetchAll("SELECT DISTINCT year_level FROM students WHERE year_level IS NOT NULL AND TRIM(year_level) != ''"),
            'year_level'
        );
        usort($allDbYearsRaw, function ($a, $b) {
            $order = ['1st Year' => 1, '2nd Year' => 2, '3rd Year' => 3, '4th Year' => 4, '5th Year' => 5];
            return ($order[$a] ?? 99) <=> ($order[$b] ?? 99);
        });

        if ($isHead) {
            $counselorPrograms = $allDbPrograms;
            $counselorYearLevels = $allDbYearsRaw;
            $counselorAssignments = [];
            $activeAssignments = null;
            $courseFilter = null;
            $yearFilter = null;
            $counselorFilterId = null;
        } else {
            $assignedProgRaw = trim($counselor['assigned_program'] ?? '');
            $assignedSpecRaw = trim($counselor['specialization'] ?? '');
            $counselorAssignments = Counselor::parseAssignments($assignedProgRaw, $assignedSpecRaw);
            $counselorPrograms = array_keys($counselorAssignments);

            $counselorYearLevels = [];
            foreach ($counselorAssignments as $p => $yrs) {
                foreach ($yrs as $y) {
                    if (!in_array($y, $counselorYearLevels, true)) {
                        $counselorYearLevels[] = $y;
                    }
                }
            }

            if (empty($counselorYearLevels) && !empty($counselorPrograms)) {
                $progPlaceholders = implode(',', array_fill(0, count($counselorPrograms), '?'));
                $matchedYears = $db->fetchAll(
                    "SELECT DISTINCT year_level FROM students WHERE course IN ($progPlaceholders) AND year_level IS NOT NULL AND TRIM(year_level) != ''",
                    $counselorPrograms
                );
                $counselorYearLevels = array_column($matchedYears, 'year_level');
            }

            usort($counselorYearLevels, function ($a, $b) {
                $order = ['1st Year' => 1, '2nd Year' => 2, '3rd Year' => 3, '4th Year' => 4, '5th Year' => 5];
                return ($order[$a] ?? 99) <=> ($order[$b] ?? 99);
            });

            // If a regular counselor has no assigned program, they cannot access any students
            $courseFilter = !empty($counselorPrograms) ? implode(',', $counselorPrograms) : '__NONE__';
            $yearFilter = !empty($counselorYearLevels) ? implode(',', $counselorYearLevels) : null;
            $counselorFilterId = $counselorId;

            $activeAssignments = $counselorAssignments;
            if (empty($counselorPrograms)) {
                $activeAssignments = ['__NONE__' => []];
            }
        }

        // Support optional URL query parameters for program and year filtering on backend
        $reqProgram = trim($_GET['program'] ?? $_GET['course'] ?? '');
        $reqYear = trim($_GET['year_level'] ?? $_GET['year'] ?? '');
        $selectedProgram = '';
        $selectedYearLevel = '';

        if ($reqProgram !== '') {
            if ($isHead || in_array($reqProgram, $counselorPrograms, true)) {
                $selectedProgram = $reqProgram;
                $courseFilter = $reqProgram;
                if (!empty($activeAssignments) && isset($activeAssignments[$reqProgram])) {
                    $activeAssignments = [$reqProgram => $activeAssignments[$reqProgram]];
                }
            }
        }
        if ($reqYear !== '') {
            if ($isHead || in_array($reqYear, $counselorYearLevels, true)) {
                $selectedYearLevel = $reqYear;
                $yearFilter = $reqYear;
                if (!empty($activeAssignments)) {
                    foreach ($activeAssignments as $p => $yrs) {
                        $activeAssignments[$p] = array_values(array_filter($yrs, fn($y) => strcasecmp($y, $reqYear) === 0));
                    }
                }
            }
        }

        // ── Counseling Requests ──────────────────────────────────────
        $requestModel  = new CounselingRequest();

        // Trigger PHP-based auto-archive (backup for MySQL event scheduler)
        $requestModel->runAutoArchive();

        $allRequests   = $requestModel->all(null, null, null, $courseFilter, $counselorFilterId, $yearFilter, $activeAssignments);

        $pendingCount  = 0;
        $approvedCount = 0;
        $doneCount     = 0;
        $upcomingAppts = [];
        foreach ($allRequests as $r) {
            if ($r['status'] === 'Pending')  $pendingCount++;
            if ($r['status'] === 'Approved') $approvedCount++;
            if ($r['status'] === 'Done')     $doneCount++;
            if ($r['status'] === 'Approved' && !empty($r['scheduled_date'])) {
                // For upcoming schedules: only show appointments assigned to THIS counselor
                // (head counselors see all; regular counselors see only their own)
                $apptCounselorId = !empty($r['counselor_id']) ? (int)$r['counselor_id'] : 0;
                if ($isHead || $apptCounselorId === $counselorId || $apptCounselorId === 0) {
                    $upcomingAppts[] = $r;
                }
            }
        }
        // Sort upcoming by scheduled_date ascending (soonest first — final sort is done in PHP view by urgency+date)
        usort($upcomingAppts, fn($a, $b) => strtotime($a['scheduled_date']) - strtotime($b['scheduled_date']));

        // ── Sessions ─────────────────────────────────────────────────
        $sessionModel  = new Session();
        $todaySessions = $counselorId ? $sessionModel->todayForCounselor($counselorId) : [];
        $monthCount    = $counselorId ? $sessionModel->countThisMonth($counselorId)    : 0;
        $allSessions   = $counselorId ? $sessionModel->forCounselor($counselorId)      : [];

        // Prioritize high-urgency cases in the display without changing session schedules
        usort($allSessions, function ($a, $b) {
            $urgA = strtolower($a['urgency'] ?? 'normal');
            $urgB = strtolower($b['urgency'] ?? 'normal');
            $weight = ['urgent' => 3, 'high' => 3, 'medium' => 2, 'low' => 1, 'normal' => 1];
            $wA = $weight[$urgA] ?? 1;
            $wB = $weight[$urgB] ?? 1;
            if ($wA !== $wB) {
                return $wB <=> $wA;
            }
            return strtotime($b['session_date'] ?? '') <=> strtotime($a['session_date'] ?? '');
        });

        // ── Students & Concern Breakdown ─────────────────────────────
        $totalStudents    = $this->counselorModel->totalStudents($courseFilter, $yearFilter, $activeAssignments);
        $allStudents      = $this->counselorModel->allStudents($courseFilter, false, $yearFilter, $activeAssignments);
        $concernBreakdown = $this->counselorModel->concernBreakdown($courseFilter, $yearFilter, $activeAssignments);

        // ── Messaging (Sort & Unread Counts) ──────────────────────────
        $messageModel = new Message();
        $conversations = $messageModel->conversationList($userId);
        
        $convoMap = [];
        $totalUnreadCount = 0;
        foreach ($conversations as $conv) {
            $convoMap[$conv['partner_id']] = [
                'last_sent'   => $conv['last_sent'],
                'unread_count'=> (int)$conv['unread_count'],
                'last_body'   => $conv['last_body'] ?? ''
            ];
            $totalUnreadCount += (int)$conv['unread_count'];
        }

        // Merge any student who has an active conversation thread with this counselor
        $existingStudentUserIds = array_column($allStudents, 'user_id');
        foreach ($conversations as $conv) {
            $pid = (int)$conv['partner_id'];
            if (!in_array($pid, $existingStudentUserIds, true)) {
                $stRow = $db->fetchOne("SELECT id, user_id, student_number, first_name, last_name, course, year_level,
                                        COALESCE(is_profile_verified, 0) AS is_profile_verified,
                                        COALESCE(is_profile_submitted, 0) AS is_profile_submitted
                                        FROM students WHERE user_id = ?", [$pid]);
                if ($stRow) {
                    $allStudents[] = $stRow;
                    $existingStudentUserIds[] = $pid;
                }
            }
        }

        // Map and sort all students
        foreach ($allStudents as &$st) {
            $pid = (int)$st['user_id'];
            $st['unread_count'] = $convoMap[$pid]['unread_count'] ?? 0;
            $st['last_sent']    = $convoMap[$pid]['last_sent']    ?? '0000-00-00 00:00:00';
            $st['last_body']    = $convoMap[$pid]['last_body']    ?? '';
        }
        unset($st);

        usort($allStudents, function($a, $b) {
            return strcmp($b['last_sent'], $a['last_sent']); // Descending sort
        });

        // ── Approved Student IDs (for session form dropdown) ─────────
        $approvedStudentIds = [];
        foreach ($allRequests as $r) {
            if ($r['status'] === 'Approved' && !empty($r['student_id'])) {
                $approvedStudentIds[(int)$r['student_id']] = true;
            }
        }

        // ── Head Counselor Announcements (loaded live from DB) ──────
        $announcementModel    = new Announcement();
        $announcements        = $announcementModel->all('Published');
        $archivedAnnouncements = $announcementModel->all('Archived');

        $canManageRequests = $isHead || ((int)($counselor['can_manage_requests'] ?? 1) === 1);

        // Information Services (live database)
        $services = (new InformationService())->all();

        // Section filter (read-only filter on archived sessions)
        $reqSection = trim($_GET['section'] ?? '');
        $selectedSection = '';
        if ($reqSection !== '') {
            $selectedSection = $reqSection;
        }

        // Fetch archived sessions (filtered by counselor for privacy)
        $archivedSessions = $requestModel->getArchivedSessions(
            $courseFilter,
            $counselorFilterId,
            $yearFilter,
            $selectedSection ?: null,
            $activeAssignments
        );

        // Build unique filter options from the full (non-section-filtered) archived set
        $allArchivedForFilters = ($selectedSection !== '')
            ? $requestModel->getArchivedSessions($courseFilter, $counselorFilterId, $yearFilter, null, $activeAssignments)
            : $archivedSessions;

        // Fetch archived requests (filtered by counselor for privacy)
        $archivedRequests = $requestModel->getArchived(null, $courseFilter, $counselorFilterId, $yearFilter, $selectedSection ?: null, $activeAssignments);

        $allArchivedReqForFilters = ($selectedSection !== '')
            ? $requestModel->getArchived(null, $courseFilter, $counselorFilterId, $yearFilter, null, $activeAssignments)
            : $archivedRequests;

        $db = Database::getInstance();
        $dbSections = array_column($db->fetchAll("SELECT DISTINCT section FROM students WHERE section IS NOT NULL AND TRIM(section) != ''"), 'section');

        $archProgRaw = array_merge(array_column($allArchivedForFilters, 'course'), array_column($allArchivedReqForFilters, 'course'));
        $archYearRaw = array_merge(array_column($allArchivedForFilters, 'year_level'), array_column($allArchivedReqForFilters, 'year_level'));
        $archSecRaw  = array_merge(array_column($allArchivedForFilters, 'section'), array_column($allArchivedReqForFilters, 'section'));

        $archivePrograms = array_values(array_unique(array_filter(array_merge($archProgRaw, $counselorPrograms ?? []))));
        $archiveYears    = array_values(array_unique(array_filter(array_merge($archYearRaw, !empty($counselorYearLevels) ? $counselorYearLevels : ['1st Year', '2nd Year', '3rd Year', '4th Year']))));
        $archiveSections = array_values(array_unique(array_filter(array_merge($archSecRaw, $dbSections))));
        sort($archivePrograms);
        usort($archiveYears, function($a, $b) {
            $order = ['1st Year'=>1,'2nd Year'=>2,'3rd Year'=>3,'4th Year'=>4,'5th Year'=>5];
            return ($order[$a] ?? 99) <=> ($order[$b] ?? 99);
        });
        sort($archiveSections);

        // ── Wellness Assessment status map for All Requests table ──
        $wellnessModel     = new WellnessAssessment();
        $allReqIds         = array_column($allRequests, 'id');
        $wellnessStatusMap = $wellnessModel->getStatusMapForRequests(array_map('intval', $allReqIds));

        $this->view('counselor', [
            'counselor'            => $counselor,
            'canManageRequests'    => $canManageRequests,
            'allRequests'          => $allRequests,
            'pendingCount'         => $pendingCount,
            'approvedCount'        => $approvedCount,
            'doneCount'            => $doneCount,
            'upcomingAppts'        => $upcomingAppts,
            'todaySessions'        => $todaySessions,
            'monthCount'           => $monthCount,
            'allSessions'          => $allSessions,
            'totalStudents'        => $totalStudents,
            'allStudents'          => $allStudents,
            'concernBreakdown'     => $concernBreakdown,
            'totalUnreadCount'     => $totalUnreadCount,
            'approvedStudentIds'   => $approvedStudentIds,
            'announcements'        => $announcements,
            'archivedAnnouncements'=> $archivedAnnouncements,
            'services'             => $services,
            'counselorPrograms'    => $counselorPrograms,
            'counselorYearLevels'  => $counselorYearLevels,
            'selectedProgram'      => $selectedProgram,
            'selectedYearLevel'    => $selectedYearLevel,
            'selectedSection'      => $selectedSection,
            // ── Archive data ─────────────────────────────────────────
            'archivedRequests'     => $archivedRequests,
            'archivedSessions'     => $archivedSessions,
            'archivePrograms'      => $archivePrograms,
            'archiveYears'         => $archiveYears,
            'archiveSections'      => $archiveSections,
            // ── Wellness Assessment ─────────────────────────────────
            'wellnessStatusMap'    => $wellnessStatusMap,
        ]);
    }


    // ------------------------------------------------------------------
    // POST /counselor/updaterequest — approve / reject / mark-done
    // ------------------------------------------------------------------
    public function updaterequest(): void
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['ok' => false, 'error' => 'Invalid request method.']);
            exit;
        }

        $userId    = (int) $_SESSION['user_id'];
        $counselor = $this->counselorModel->findByUserId($userId);

        if (!$counselor) {
            echo json_encode(['ok' => false, 'error' => 'Counselor record not found.']);
            exit;
        }

        $raw  = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? $_POST;

        $requestId = (int) ($data['request_id'] ?? 0);
        $action    = trim($data['action']     ?? '');
        $remarks   = trim($data['remarks']    ?? '');

        if (!$requestId || !$action) {
            echo json_encode(['ok' => false, 'error' => 'Missing request_id or action.']);
            exit;
        }

        $requestModel = new CounselingRequest();
        $reqDetail = $requestModel->findById($requestId);
        if (!$reqDetail) {
            echo json_encode(['ok' => false, 'error' => 'Request not found.']);
            exit;
        }

        $isHead = stripos($counselor['designation'] ?? '', 'Head') !== false;
        $canManageRequests = $isHead || ((int)($counselor['can_manage_requests'] ?? 1) === 1);

        if (!$canManageRequests) {
            echo json_encode(['ok' => false, 'error' => 'You do not have authority from the Head Guidance Counselor to manage request forms.']);
            exit;
        }

        if (!$this->canAccessStudent((int) $reqDetail['student_id'])) {
            echo json_encode(['ok' => false, 'error' => 'Unauthorized. You do not handle this student\'s program.']);
            exit;
        }

        try {
            switch ($action) {
                case 'approve':
                    $scheduledDate = trim($data['scheduled_date'] ?? '');
                    $scheduledDate = $scheduledDate ? str_replace('T', ' ', $scheduledDate) : '';
                    $urgency = trim($data['urgency'] ?? '');
                    $requestModel->approve($requestId, (int) $counselor['id'], $scheduledDate, $remarks, $urgency ?: null);

                    // Audit log — use student name from request record
                    (new AuditLog())->log(
                        (int) $_SESSION['user_id'],
                        trim(($counselor['first_name'] ?? '') . ' ' . ($counselor['last_name'] ?? '')),
                        'counselor',
                        'Counseling request approved for ' . ($reqDetail['student_name'] ?? 'student') . ' [Request #' . $requestId . ']'
                    );

                    // Send email notification to student
                    try {
                        $reqDetail = $requestModel->findById($requestId);
                        if ($reqDetail && !empty($reqDetail['student_email'])) {
                            $counselorName = trim(($counselor['first_name'] ?? '') . ' ' . ($counselor['last_name'] ?? ''));
                            $emailService = new EmailService();
                            $emailService->sendApprovalNotification(
                                $reqDetail['student_email'],
                                $reqDetail['student_name'],
                                $scheduledDate,
                                $reqDetail['mode_of_session'],
                                $reqDetail['concern_category'],
                                $counselorName,
                                $remarks
                            );
                        }
                    } catch (\Throwable $mailErr) {
                        error_log('Approval email failed: ' . $mailErr->getMessage());
                    }
                    break;
                case 'reject':
                    $requestModel->reject($requestId, $remarks);
                    // Audit log
                    (new AuditLog())->log(
                        (int) $_SESSION['user_id'],
                        trim(($counselor['first_name'] ?? '') . ' ' . ($counselor['last_name'] ?? '')),
                        'counselor',
                        'Counseling request rejected for ' . ($reqDetail['student_name'] ?? 'student') . ' [Request #' . $requestId . ']'
                    );
                    break;
                case 'done':
                    $requestModel->markDone($requestId);
                    // Audit log
                    (new AuditLog())->log(
                        (int) $_SESSION['user_id'],
                        trim(($counselor['first_name'] ?? '') . ' ' . ($counselor['last_name'] ?? '')),
                        'counselor',
                        'Counseling request marked Done for ' . ($reqDetail['student_name'] ?? 'student') . ' [Request #' . $requestId . ']'
                    );
                    break;
                case 'cancel':
                    $reason = trim($data['reason'] ?? $data['remarks'] ?? '');
                    if ($reason === '') {
                        echo json_encode(['ok' => false, 'error' => 'Please provide a reason for cancellation.']);
                        exit;
                    }

                    if ($reqDetail['status'] === 'Done') {
                        echo json_encode(['ok' => false, 'error' => 'Cannot cancel an appointment that has already been completed.']);
                        exit;
                    }
                    if ($reqDetail['status'] === 'Cancelled') {
                        echo json_encode(['ok' => false, 'error' => 'This appointment is already cancelled.']);
                        exit;
                    }

                    // Check if session record already exists
                    $sessionModel = new Session();
                    $hasSession = false;
                    foreach ($sessionModel->forStudent((int) $reqDetail['student_id']) as $sess) {
                        if (!empty($sess['request_id']) && (int) $sess['request_id'] === $requestId) {
                            $hasSession = true;
                            break;
                        }
                    }
                    if ($hasSession) {
                        echo json_encode(['ok' => false, 'error' => 'Cannot cancel this appointment because a counseling session has already been recorded.']);
                        exit;
                    }

                    // Update status to Cancelled and save reason in counselor_remarks
                    $requestModel->cancel($requestId, $reason);

                    // Audit log
                    (new AuditLog())->log(
                        (int) $_SESSION['user_id'],
                        trim(($counselor['first_name'] ?? '') . ' ' . ($counselor['last_name'] ?? '')),
                        'counselor',
                        'Counseling appointment cancelled for ' . ($reqDetail['student_name'] ?? 'student') . ' [Request #' . $requestId . ']. Reason: ' . $reason
                    );

                    // Notify student via internal message
                    try {
                        $studentUser = (new \App\Models\Student())->findById((int) $reqDetail['student_id']);
                        if ($studentUser && !empty($studentUser['user_id'])) {
                            $counselorName = trim(($counselor['first_name'] ?? '') . ' ' . ($counselor['last_name'] ?? ''));
                            $schedDateStr = !empty($reqDetail['scheduled_date']) ? date('F j, Y \a\t g:i A', strtotime($reqDetail['scheduled_date'])) : 'N/A';
                            $msgBody = "Dear " . ($reqDetail['student_name'] ?? 'Student') . ",\n\n"
                                . "Please be informed that your counseling appointment scheduled on {$schedDateStr} (" . ($reqDetail['concern_category'] ?? 'Counseling') . ") has been cancelled.\n\n"
                                . "Reason for cancellation: {$reason}\n\n"
                                . "If you need further guidance or would like to request another schedule, please feel free to submit a new request or message your counselor.\n\n"
                                . "Thank you,\n"
                                . ($counselorName ?: 'Guidance Counselor') . "\nGuidance and Counseling Center";

                            \App\Core\Database::getInstance()->query(
                                "INSERT INTO messages (sender_id, receiver_id, body, sent_at) VALUES (?, ?, ?, NOW())",
                                [(int) $_SESSION['user_id'], (int) $studentUser['user_id'], $msgBody]
                            );
                        }
                    } catch (\Throwable $msgErr) {
                        error_log('Internal cancellation message failed: ' . $msgErr->getMessage());
                    }

                    // Send email notification to student
                    try {
                        if (!empty($reqDetail['student_email'])) {
                            $counselorName = trim(($counselor['first_name'] ?? '') . ' ' . ($counselor['last_name'] ?? ''));
                            $emailService = new \App\Services\EmailService();
                            $emailService->sendAppointmentCancellation(
                                $reqDetail['student_email'],
                                $reqDetail['student_name'],
                                $reqDetail['scheduled_date'] ?? '',
                                $reqDetail['mode_of_session'] ?? 'Face-to-Face',
                                $reqDetail['concern_category'] ?? '',
                                $counselorName,
                                $reason
                            );
                        }
                    } catch (\Throwable $mailErr) {
                        error_log('Cancellation email failed: ' . $mailErr->getMessage());
                    }
                    break;
                default:
                    echo json_encode(['ok' => false, 'error' => 'Unknown action.']);
                    exit;
            }

            echo json_encode(['ok' => true]);
        } catch (\Throwable $e) {
            echo json_encode(['ok' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
        exit;
    }

    // ------------------------------------------------------------------
    // POST /counselor/cancelappointment — cancel an upcoming appointment
    // ------------------------------------------------------------------
    public function cancelappointment(): void
    {
        // Re-use updaterequest logic with action = cancel
        $_POST['action'] = 'cancel';
        $this->updaterequest();
    }

    // ------------------------------------------------------------------
    // POST /counselor/savesession — record a counseling session
    // ------------------------------------------------------------------
    public function savesession(): void
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['ok' => false, 'error' => 'Invalid request method.']);
            exit;
        }

        $userId    = (int) $_SESSION['user_id'];
        $counselor = $this->counselorModel->findByUserId($userId);

        if (!$counselor) {
            echo json_encode(['ok' => false, 'error' => 'Counselor record not found.']);
            exit;
        }

        $raw  = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? $_POST;

        $studentId   = (int)   ($data['student_id']       ?? 0);
        $sessionDate = trim($data['session_date']          ?? '');
        $duration    = (int)   ($data['duration_minutes']  ?? 60);
        $category    = trim($data['concern_category']      ?? '');
        $notes       = trim($data['session_notes']         ?? '');
        $status      = trim($data['status']                ?? '');
        $remarksText = trim($data['counselor_remarks']     ?? '');
        $requestId   = !empty($data['request_id']) ? (int) $data['request_id'] : null;

        if (!$studentId || !$sessionDate) {
            echo json_encode(['ok' => false, 'error' => 'Student and session date are required.']);
            exit;
        }

        if (!$this->canAccessStudent($studentId)) {
            echo json_encode(['ok' => false, 'error' => 'Unauthorized. You do not handle this student\'s program.']);
            exit;
        }

        // Normalize referral outcome value
        if ($status === 'Refer to Other Professional' || $status === 'Refer to other professional') {
            $status = 'Referred';
        }

        // Require a final outcome to be selected
        $allowedOutcomes = ['Completed', 'For Follow-up', 'Referred'];
        if (empty($status) || !in_array($status, $allowedOutcomes, true)) {
            echo json_encode(['ok' => false, 'error' => 'Please select a valid session outcome (Completed, For Follow-up, or Refer to Other Professional).']);
            exit;
        }

        $formattedDate = $sessionDate ? str_replace('T', ' ', $sessionDate) : date('Y-m-d H:i:s');

        try {
            // Resolve student name for audit log
            $sessionStudentModel = new Student();
            $sessionStudent = $sessionStudentModel->findById($studentId);
            $sessionStudentName = $sessionStudent
                ? trim(($sessionStudent['first_name'] ?? '') . ' ' . ($sessionStudent['last_name'] ?? ''))
                : 'Student #' . $studentId;

            $sessionModel = new Session();
            $newSessionId = $sessionModel->create($studentId, (int) $counselor['id'], [
                'request_id'       => $requestId,
                'session_date'     => $formattedDate,
                'duration_minutes' => $duration,
                'concern_category' => $category,
                'session_notes'    => $notes,
                'status'           => $status,
                'counselor_remarks'=> $remarksText,
            ]);

            // Audit log — use student name
            (new AuditLog())->log(
                (int) $_SESSION['user_id'],
                trim(($counselor['first_name'] ?? '') . ' ' . ($counselor['last_name'] ?? '')),
                'counselor',
                'Session record created for ' . $sessionStudentName . ' [' . $status . ']'
            );

            if ($status === 'Completed') {
                if (!$requestId) {
                    $reqModel = new CounselingRequest();
                    $reqs = $reqModel->forStudent($studentId);
                    foreach ($reqs as $r) {
                        if ($r['status'] === 'Approved' || $r['status'] === 'Pending') {
                            $requestId = $r['id'];
                            break;
                        }
                    }
                }
                if ($requestId) {
                    $reqModel = new CounselingRequest();
                    $reqModel->updateStatus((int)$requestId, 'Done');
                }
                
                $studentModel = new Student();
                $student = $studentModel->findById($studentId);
                
                if ($student && !empty($student['email'])) {
                    $emailService = new EmailService();
                    $studentName = trim($student['first_name'] . ' ' . $student['last_name']);
                    $counselorName = trim($counselor['first_name'] . ' ' . $counselor['last_name']);
                    $emailService->sendSessionCompletedEmail($student['email'], $studentName, $counselorName);
                }
            }

            echo json_encode(['ok' => true, 'session_id' => $newSessionId ?? 0]);

        } catch (\Throwable $e) {
            echo json_encode(['ok' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
        exit;
    }

    // ------------------------------------------------------------------
    // POST /counselor/updatesession — update an existing session
    // ------------------------------------------------------------------
    public function updatesession(): void
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['ok' => false, 'error' => 'Invalid request method.']);
            exit;
        }

        $userId    = (int) $_SESSION['user_id'];
        $counselor = $this->counselorModel->findByUserId($userId);

        if (!$counselor) {
            echo json_encode(['ok' => false, 'error' => 'Counselor record not found.']);
            exit;
        }

        $raw  = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? $_POST;

        $sessionId = (int) ($data['session_id'] ?? 0);
        $status    = trim($data['status'] ?? '');

        if (!$sessionId) {
            echo json_encode(['ok' => false, 'error' => 'Session ID is required.']);
            exit;
        }

        // Normalize referral outcome value
        if ($status === 'Refer to Other Professional' || $status === 'Refer to other professional') {
            $status = 'Referred';
        }

        $allowedOutcomes = ['Completed', 'For Follow-up', 'Referred'];
        if (empty($status) || !in_array($status, $allowedOutcomes, true)) {
            echo json_encode(['ok' => false, 'error' => 'Please select a valid session outcome (Completed, For Follow-up, or Refer to Other Professional).']);
            exit;
        }

        try {
            $sessionModel = new Session();
            $existing = $sessionModel->findById($sessionId);
            
            if (!$existing) {
                echo json_encode(['ok' => false, 'error' => 'Session not found.']);
                exit;
            }

            // Only allow the counselor who conducted the session to update it
            if ((int) $existing['counselor_id'] !== (int) $counselor['id']) {
                echo json_encode(['ok' => false, 'error' => 'Unauthorized. Only the counselor who conducted this session can update its outcome.']);
                exit;
            }

            if (!$this->canAccessStudent((int) $existing['student_id'])) {
                echo json_encode(['ok' => false, 'error' => 'Unauthorized. You do not handle this student\'s program.']);
                exit;
            }

            // Resolve student name for audit
            $updStudentModel = new Student();
            $updStudent = $updStudentModel->findById((int)$existing['student_id']);
            $updStudentName = $updStudent
                ? trim(($updStudent['first_name'] ?? '') . ' ' . ($updStudent['last_name'] ?? ''))
                : 'Student #' . $existing['student_id'];

            // Permanently read-only: update status ONLY, preserving original notes and remarks
            $sessionModel->updateStatusOnly($sessionId, $status);

            // Audit log — record updated
            (new AuditLog())->log(
                (int) $_SESSION['user_id'],
                trim(($counselor['first_name'] ?? '') . ' ' . ($counselor['last_name'] ?? '')),
                'counselor',
                'Updated session #' . $sessionId . ' outcome to: ' . $status . ' for ' . $updStudentName
            );

            if ($status === 'Completed' && $existing['status'] !== 'Completed') {
                $requestId = $existing['request_id'];
                if (!$requestId) {
                    $reqModel = new CounselingRequest();
                    $reqs = $reqModel->forStudent((int)$existing['student_id']);
                    foreach ($reqs as $r) {
                        if ($r['status'] === 'Approved' || $r['status'] === 'Pending') {
                            $requestId = $r['id'];
                            break;
                        }
                    }
                }
                if ($requestId) {
                    $reqModel = new CounselingRequest();
                    $reqModel->updateStatus((int)$requestId, 'Done');
                }
                
                if ($updStudent && !empty($updStudent['email'])) {
                    $emailService = new EmailService();
                    $studentName = trim($updStudent['first_name'] . ' ' . $updStudent['last_name']);
                    $counselorName = trim($counselor['first_name'] . ' ' . $counselor['last_name']);
                    $emailService->sendSessionCompletedEmail($updStudent['email'], $studentName, $counselorName);
                }
            }

            echo json_encode(['ok' => true]);
        } catch (\Throwable $e) {
            echo json_encode(['ok' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
        exit;
    }

    // ------------------------------------------------------------------
    // GET /counselor/getstudentprofile — returns full student profile JSON
    // ------------------------------------------------------------------
    // POST /counselor/schedulefollowup — schedule a follow-up appointment
    // Validates: required fields, no past dates, working hours, no conflicts
    // Creates a new 'Approved' counseling_request row as follow-up
    // ------------------------------------------------------------------
    public function schedulefollowup(): void
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['ok' => false, 'error' => 'Invalid request method.']);
            exit;
        }

        $userId    = (int) $_SESSION['user_id'];
        $counselor = $this->counselorModel->findByUserId($userId);

        if (!$counselor) {
            echo json_encode(['ok' => false, 'error' => 'Counselor record not found.']);
            exit;
        }

        $raw  = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? $_POST;

        $studentId    = (int) ($data['student_id']       ?? 0);
        $sessionId    = (int) ($data['session_id']       ?? 0);
        $followupDate = trim($data['followup_date']      ?? '');
        $followupTime = trim($data['followup_time']      ?? '');
        $mode         = trim($data['mode']               ?? '');
        $location     = trim($data['location']           ?? '');
        $meetingLink  = trim($data['meeting_link']       ?? '');
        $contactNum   = trim($data['contact_number']     ?? '');
        $duration     = max(15, (int) ($data['duration_minutes'] ?? 60));
        $notes        = trim($data['notes']              ?? '');

        // ── 1. Required fields ─────────────────────────────────────────
        if (!$studentId) {
            echo json_encode(['ok' => false, 'error' => 'Student is required.']); exit;
        }
        if (!$followupDate || !$followupTime) {
            echo json_encode(['ok' => false, 'error' => 'Follow-up date and time are required.']); exit;
        }
        if (!in_array($mode, ['Face-to-Face', 'Online', 'Telephone'], true)) {
            echo json_encode(['ok' => false, 'error' => 'Session mode is required.']); exit;
        }
        if ($mode === 'Face-to-Face' && $location === '') {
            echo json_encode(['ok' => false, 'error' => 'Room/location is required for Face-to-Face sessions.']); exit;
        }
        if ($mode === 'Online' && $meetingLink === '') {
            echo json_encode(['ok' => false, 'error' => 'Meeting link/platform is required for Online sessions.']); exit;
        }
        if ($mode === 'Telephone' && $contactNum === '') {
            echo json_encode(['ok' => false, 'error' => 'Contact number is required for Telephone sessions.']); exit;
        }

        // ── 2. Past-date check ────────────────────────────────────────
        $scheduledTs = strtotime("$followupDate $followupTime:00");
        if ($scheduledTs === false || $scheduledTs <= time()) {
            echo json_encode(['ok' => false, 'error' => 'Follow-up date and time must be in the future.']); exit;
        }

        // ── 3. Working hours (08:00 – 17:00) ─────────────────────────
        $startMin = (int) date('G', $scheduledTs) * 60 + (int) date('i', $scheduledTs);
        $endMin   = $startMin + $duration;
        if ($startMin < 480 || $endMin > 1020) {
            echo json_encode(['ok' => false, 'error' => 'Follow-up must be within working hours (8:00 AM – 5:00 PM) and must end by 5:00 PM.']); exit;
        }

        // ── 4. Access check ──────────────────────────────────────────
        if (!$this->canAccessStudent($studentId)) {
            echo json_encode(['ok' => false, 'error' => 'Unauthorized.']); exit;
        }

        $db          = \App\Core\Database::getInstance();
        $counselorId = (int) $counselor['id'];
        $startDt     = date('Y-m-d H:i:s', $scheduledTs);
        $endDt       = date('Y-m-d H:i:s', $scheduledTs + ($duration * 60));

        // ── 5. Counselor conflict ─────────────────────────────────────
        $cc = $db->fetchOne(
            "SELECT r.id, CONCAT(s.first_name,' ',s.last_name) AS sname, r.scheduled_date
             FROM counseling_requests r JOIN students s ON s.id = r.student_id
             WHERE r.counselor_id = ? AND r.status = 'Approved' AND r.scheduled_date IS NOT NULL
               AND r.scheduled_date < ? AND DATE_ADD(r.scheduled_date, INTERVAL 60 MINUTE) > ?",
            [$counselorId, $endDt, $startDt]
        );
        if ($cc) {
            echo json_encode(['ok' => false, 'error' => 'You already have an appointment with ' . ($cc['sname'] ?? 'another student') . ' at ' . date('M j, Y g:i A', strtotime($cc['scheduled_date'])) . '. Please choose a different time.']);
            exit;
        }

        // ── 6. Student conflict ───────────────────────────────────────
        $sc = $db->fetchOne(
            "SELECT r.id, r.scheduled_date
             FROM counseling_requests r
             WHERE r.student_id = ? AND r.status = 'Approved' AND r.scheduled_date IS NOT NULL
               AND r.scheduled_date < ? AND DATE_ADD(r.scheduled_date, INTERVAL 60 MINUTE) > ?",
            [$studentId, $endDt, $startDt]
        );
        if ($sc) {
            echo json_encode(['ok' => false, 'error' => 'The student already has an appointment at ' . date('M j, Y g:i A', strtotime($sc['scheduled_date'])) . '. Please choose a different time.']);
            exit;
        }

        // ── 7. Duplicate prevention ───────────────────────────────────
        $dup = $db->fetchOne(
            "SELECT id FROM counseling_requests WHERE student_id = ? AND counselor_id = ? AND scheduled_date = ? AND status = 'Approved'",
            [$studentId, $counselorId, $startDt]
        );
        if ($dup) {
            echo json_encode(['ok' => false, 'error' => 'A follow-up appointment is already scheduled at this exact date and time.']); exit;
        }

        // ── 8. Get concern category from source session ───────────────
        $concernCategory = 'Other';
        if ($sessionId) {
            $src = $db->fetchOne("SELECT concern_category FROM sessions WHERE id = ?", [$sessionId]);
            if ($src && !empty($src['concern_category'])) $concernCategory = $src['concern_category'];
        }

        // ── 9. Mode details for remarks ───────────────────────────────
        $modeDetails = match($mode) {
            'Face-to-Face' => "Room/Location: $location",
            'Online'       => "Meeting Details: $meetingLink",
            'Telephone'    => "Contact Number: $contactNum",
            default        => ''
        };
        $followupRemarks = "[Follow-up Appointment]\nMode: $mode\n$modeDetails" . ($notes ? "\nNotes: $notes" : '');

        // ── 10. Save ──────────────────────────────────────────────────
        try {
            $dbMode = in_array($mode, ['Face-to-Face','Online']) ? $mode : 'Face-to-Face';
            $db->query(
                "INSERT INTO counseling_requests
                    (student_id, counselor_id, concern_category, concern_detail,
                     mode_of_session, urgency, status, scheduled_date, counselor_remarks)
                 VALUES (?, ?, ?, 'Follow-up session (scheduled by counselor).', ?, 'Normal', 'Approved', ?, ?)",
                [$studentId, $counselorId, $concernCategory, $dbMode, $startDt, $followupRemarks]
            );
            $newRequestId = (int) $db->lastInsertId();

            $stModel = new Student();
            $st = $stModel->findById($studentId);
            $stName = $st ? trim(($st['first_name'] ?? '') . ' ' . ($st['last_name'] ?? '')) : 'Student #' . $studentId;
            (new AuditLog())->log(
                (int) $_SESSION['user_id'],
                trim(($counselor['first_name'] ?? '') . ' ' . ($counselor['last_name'] ?? '')),
                'counselor',
                'Follow-up appointment scheduled for ' . $stName . ' on ' . date('M j, Y g:i A', $scheduledTs)
            );

            echo json_encode(['ok' => true, 'request_id' => $newRequestId]);
        } catch (\Throwable $e) {
            echo json_encode(['ok' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
        exit;
    }

    // ------------------------------------------------------------------
    // GET /counselor/getstudentprofile — returns full student profile JSON
    // ------------------------------------------------------------------
    public function getstudentprofile(): void
    {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            echo json_encode(['ok' => false, 'error' => 'Invalid request method.']);
            exit;
        }

        $studentId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        if (!$studentId) {
            echo json_encode(['ok' => false, 'error' => 'Missing student ID.']);
            exit;
        }

        if (!$this->canAccessStudent($studentId)) {
            echo json_encode(['ok' => false, 'error' => 'Unauthorized. You do not handle this student\'s program.']);
            exit;
        }

        $studentModel = new Student();
        $student = $studentModel->findById($studentId);
        
        if (!$student) {
            echo json_encode(['ok' => false, 'error' => 'Student not found.']);
            exit;
        }

        $profile = $studentModel->getProfileDecoded($studentId);

        echo json_encode([
            'ok' => true,
            'student' => $student,
            'profile' => $profile ?: []
        ]);
        exit;
    }

    // ------------------------------------------------------------------
    // POST /counselor/verifyprofile — mark a student's profile as verified
    // ------------------------------------------------------------------
    public function verifyprofile(): void
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['ok' => false, 'error' => 'Invalid request method.']);
            exit;
        }

        $raw  = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? $_POST;

        $studentId = isset($data['student_id']) ? (int) $data['student_id'] : 0;

        if (!$studentId) {
            echo json_encode(['ok' => false, 'error' => 'Missing student ID.']);
            exit;
        }

        if (!$this->canAccessStudent($studentId)) {
            echo json_encode(['ok' => false, 'error' => 'Unauthorized. You do not handle this student\'s program.']);
            exit;
        }

        try {
            $studentModel = new Student();
            // Fetch student first for name lookup
            $verStudent = $studentModel->findById($studentId);
            if (!$verStudent) {
                echo json_encode(['ok' => false, 'error' => 'Student not found.']);
                exit;
            }
            $currentStatus = (int)($verStudent['is_profile_verified'] ?? 0);
            if ($currentStatus === 1) {
                echo json_encode(['ok' => false, 'error' => 'This student profile has already been verified.']);
                exit;
            }
            if ($currentStatus === -1) {
                echo json_encode(['ok' => false, 'error' => 'This student profile has already been rejected.']);
                exit;
            }

            $verStudentName = trim(($verStudent['first_name'] ?? '') . ' ' . ($verStudent['last_name'] ?? '')) ?: 'Student #' . $studentId;

            $studentModel->update($studentId, ['is_profile_verified' => 1]);

            // Audit log — use student name
            (new AuditLog())->log(
                (int) $_SESSION['user_id'],
                trim(($counselor['first_name'] ?? '') . ' ' . ($counselor['last_name'] ?? '')),
                'counselor',
                'Student profile verified: ' . $verStudentName
            );

            // Send email notification to student
            $student = $studentModel->findById($studentId);
            if ($student && !empty($student['email'])) {
                $userId       = (int) $_SESSION['user_id'];
                $counselor    = $this->counselorModel->findByUserId($userId);
                $counselorName = $counselor
                    ? trim(($counselor['first_name'] ?? '') . ' ' . ($counselor['last_name'] ?? ''))
                    : '';
                $studentName = trim(($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? ''));

                try {
                    $emailService = new \App\Services\EmailService();
                    $emailService->sendProfileVerified(
                        $student['email'],
                        $studentName,
                        $counselorName
                    );
                } catch (\Throwable $mailErr) {
                    error_log('Profile verification email failed: ' . $mailErr->getMessage());
                }
            }

            echo json_encode(['ok' => true]);
        } catch (\Throwable $e) {
            echo json_encode(['ok' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
        exit;
    }

    // ------------------------------------------------------------------
    // GET /counselor/viewProfile — standalone printable profile view for counselor
    // ------------------------------------------------------------------
    public function viewProfile(): void
    {
        $studentId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        if (!$studentId) {
            die('Missing student ID.');
        }

        if (!$this->canAccessStudent($studentId)) {
            die('Unauthorized. You do not handle this student\'s program.');
        }

        $studentModel = new Student();
        $student      = $studentModel->findById($studentId);

        if (!$student) {
            die('Student not found.');
        }

        $profile = $studentModel->getProfileDecoded($studentId);

        $this->view('student_print', [
            'student' => $student,
            'profile' => $profile
        ]);
    }

    // ------------------------------------------------------------------
    // POST /counselor/rejectprofile — reject a student's profile
    // ------------------------------------------------------------------
    public function rejectprofile(): void
    {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['ok' => false, 'error' => 'Invalid request method.']);
            exit;
        }

        $raw  = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? $_POST;
        $studentId = isset($data['student_id']) ? (int) $data['student_id'] : 0;
        $reason    = trim($data['reason']  ?? 'Profile information is incomplete or incorrect.');
        $remarks   = trim($data['remarks'] ?? '');

        if (!$studentId) {
            echo json_encode(['ok' => false, 'error' => 'Missing student ID.']);
            exit;
        }

        if (!$this->canAccessStudent($studentId)) {
            echo json_encode(['ok' => false, 'error' => 'Unauthorized. You do not handle this student\'s program.']);
            exit;
        }

        try {
            $studentModel = new Student();
            // Fetch student first for name lookup
            $rejStudent = $studentModel->findById($studentId);
            if (!$rejStudent) {
                echo json_encode(['ok' => false, 'error' => 'Student not found.']);
                exit;
            }
            $currentStatus = (int)($rejStudent['is_profile_verified'] ?? 0);
            if ($currentStatus === 1) {
                echo json_encode(['ok' => false, 'error' => 'This student profile is already verified and cannot be rejected.']);
                exit;
            }
            if ($currentStatus === -1) {
                echo json_encode(['ok' => false, 'error' => 'This student profile has already been rejected.']);
                exit;
            }

            $rejStudentName = trim(($rejStudent['first_name'] ?? '') . ' ' . ($rejStudent['last_name'] ?? '')) ?: 'Student #' . $studentId;

            $studentModel->update($studentId, [
                'is_profile_verified'        => -1, // -1 = Rejected
                'is_profile_submitted'       => 0,  // Allow editing & resubmission
                'profile_rejection_reason'   => $reason,
                'profile_rejection_remarks'  => $remarks,
            ]);

            // Audit log — use student name
            (new AuditLog())->log(
                (int) $_SESSION['user_id'],
                trim(($counselor['first_name'] ?? '') . ' ' . ($counselor['last_name'] ?? '')),
                'counselor',
                'Student profile rejected: ' . $rejStudentName
            );

            // Send email notification to student
            $student = $rejStudent;
            if ($student && !empty($student['email'])) {
                $userId    = (int) $_SESSION['user_id'];
                $counselor = $this->counselorModel->findByUserId($userId);
                $counselorName = $counselor
                    ? trim(($counselor['first_name'] ?? '') . ' ' . ($counselor['last_name'] ?? ''))
                    : '';
                $studentName = trim(($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? ''));

                try {
                    $emailService = new \App\Services\EmailService();
                    $emailService->sendProfileRejection(
                        $student['email'],
                        $studentName,
                        $reason,
                        $remarks,
                        $counselorName
                    );
                } catch (\Throwable $mailErr) {
                    error_log('Profile rejection email failed: ' . $mailErr->getMessage());
                }
            }

            echo json_encode(['ok' => true]);
        } catch (\Throwable $e) {
            echo json_encode(['ok' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
        exit;
    }

    // ------------------------------------------------------------------
    // GET /counselor/getrequestdetails — fetch details, scheduled dates & sessions
    // ------------------------------------------------------------------
    public function getrequestdetails(): void
    {
        header('Content-Type: application/json');

        $requestId = (int) ($_GET['id'] ?? 0);
        if (!$requestId) {
            echo json_encode(['ok' => false, 'error' => 'Missing request ID.']);
            exit;
        }

        try {
            $requestModel = new CounselingRequest();
            $req = $requestModel->findById($requestId);
            if (!$req) {
                echo json_encode(['ok' => false, 'error' => 'Counseling request not found.']);
                exit;
            }

            if (!$this->canAccessStudent((int) $req['student_id'])) {
                echo json_encode(['ok' => false, 'error' => 'Unauthorized. You do not handle this student\'s program or year level.']);
                exit;
            }

            // Fetch session records linked to this request or student
            $db = Database::getInstance();
            $sessions = $db->fetchAll(
                "SELECT se.*,
                        CONCAT(c.first_name, ' ', c.last_name) AS counselor_name
                 FROM sessions se
                 LEFT JOIN counselors c ON c.id = se.counselor_id
                 WHERE se.request_id = ? OR se.student_id = ?
                 ORDER BY (se.request_id = ?) DESC, se.session_date DESC",
                [$requestId, $req['student_id'], $requestId]
            );

            // Format scheduled date if present
            $scheduledFmt = '';
            if (!empty($req['scheduled_date'])) {
                $scheduledFmt = date('M j, Y g:i A', strtotime($req['scheduled_date']));
            } elseif (!empty($req['preferred_date'])) {
                $scheduledFmt = date('M j, Y', strtotime($req['preferred_date'])) . (!empty($req['preferred_time']) ? ' ' . $req['preferred_time'] : '');
            }

            $preferredFmt = '';
            if (!empty($req['preferred_date'])) {
                $preferredFmt = date('M j, Y', strtotime($req['preferred_date'])) . (!empty($req['preferred_time']) ? ' · ' . $req['preferred_time'] : '');
            }

            $submittedFmt = !empty($req['submitted_at']) ? date('M j, Y g:i A', strtotime($req['submitted_at'])) : '';
            $doneFmt = !empty($req['done_at']) ? date('M j, Y g:i A', strtotime($req['done_at'])) : '';
            $archivedFmt = !empty($req['archived_at']) ? date('M j, Y g:i A', strtotime($req['archived_at'])) : '';

            $req['scheduled_date_fmt'] = $scheduledFmt;
            $req['preferred_date_fmt'] = $preferredFmt;
            $req['submitted_at_fmt']   = $submittedFmt;
            $req['done_at_fmt']        = $doneFmt;
            $req['archived_at_fmt']    = $archivedFmt;

            $currentCounselor = $this->counselorModel->findByUserId((int) $_SESSION['user_id']);
            $currentCounselorId = $currentCounselor ? (int) $currentCounselor['id'] : 0;
            $isHeadCounselor = $currentCounselor && stripos($currentCounselor['designation'] ?? '', 'Head') !== false;

            foreach ($sessions as &$s) {
                // Privacy restriction: counselors can only view their own session notes
                if (!$isHeadCounselor && (int)($s['counselor_id'] ?? 0) !== $currentCounselorId) {
                    $s['session_notes'] = '[Restricted: Notes only accessible by the authoring counselor]';
                }
                $s['is_direct_session'] = ((int)($s['request_id'] ?? 0) === $requestId);
                $s['session_date_fmt'] = !empty($s['session_date']) ? date('M j, Y g:i A', strtotime($s['session_date'])) : '—';
                $s['created_at_fmt']   = !empty($s['created_at']) ? date('M j, Y g:i A', strtotime($s['created_at'])) : '—';
            }
            unset($s);

            // Include wellness assessment status in request details
            $wellnessModel = new WellnessAssessment();
            $wellness = $wellnessModel->findByRequestId($requestId);
            $wellnessData = null;
            if ($wellness) {
                $wellnessData = [
                    'id'                => (int) $wellness['id'],
                    'assessment_status' => $wellness['assessment_status'],
                    'depression_score'  => $wellness['depression_score'] !== null ? (int) $wellness['depression_score'] : null,
                    'anxiety_score'     => $wellness['anxiety_score']    !== null ? (int) $wellness['anxiety_score']    : null,
                    'stress_score'      => $wellness['stress_score']     !== null ? (int) $wellness['stress_score']     : null,
                    'submitted_at'      => $wellness['submitted_at'],
                ];
                // Include review summary (no confidential notes in this endpoint)
                $latestReview = $wellnessModel->getLatestReview((int) $wellness['id']);
                if ($latestReview) {
                    $wellnessData['review'] = [
                        'concern_level'    => $latestReview['concern_level'],
                        'counselor_action' => $latestReview['counselor_action'],
                        'counselor_name'   => $latestReview['counselor_name'],
                        'reviewed_at'      => $latestReview['reviewed_at'],
                    ];
                }
            }

            echo json_encode([
                'ok'       => true,
                'request'  => $req,
                'sessions' => $sessions,
                'wellness' => $wellnessData,
            ]);
        } catch (\Throwable $e) {
            echo json_encode(['ok' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
        exit;
    }

    // ------------------------------------------------------------------
    // GET /counselor/getsessionnotes — view session notes & history (privacy restricted)
    // ------------------------------------------------------------------
    public function getsessionnotes(): void
    {
        header('Content-Type: application/json');

        $sessionId = (int) ($_GET['id'] ?? 0);
        if (!$sessionId) {
            echo json_encode(['ok' => false, 'error' => 'Missing session ID.']);
            exit;
        }

        try {
            $userId = (int) $_SESSION['user_id'];
            $counselor = $this->counselorModel->findByUserId($userId);
            $counselorId = $counselor ? (int) $counselor['id'] : 0;

            $db = Database::getInstance();
            $sess = $db->fetchOne(
                "SELECT se.*,
                        CONCAT(s.first_name, ' ', s.last_name) AS student_name,
                        s.student_number, s.course, s.year_level, s.section,
                        CONCAT(c.first_name, ' ', c.last_name) AS counselor_name
                 FROM sessions se
                 JOIN students s ON s.id = se.student_id
                 JOIN counselors c ON c.id = se.counselor_id
                 WHERE se.id = ?",
                [$sessionId]
            );

            if (!$sess) {
                echo json_encode(['ok' => false, 'error' => 'Session not found.']);
                exit;
            }

            // Privacy restriction: Only allow the counselor who conducted the session
            // Keep confidential notes hidden from students, other counselors, Head Counselor, and unauthorized administrators.
            if ((int) $sess['counselor_id'] !== $counselorId) {
                echo json_encode(['ok' => false, 'error' => 'Unauthorized. Only the counselor who conducted this session can access confidential notes.']);
                exit;
            }

            $sess['session_date_fmt'] = !empty($sess['session_date']) ? date('M j, Y g:i A', strtotime($sess['session_date'])) : '—';

            $sessionModel = new Session();
            $notesHistory = $sessionModel->getNotesHistory($sessionId);
            foreach ($notesHistory as &$nh) {
                $nh['created_at_fmt'] = !empty($nh['created_at']) ? date('M j, Y g:i A', strtotime($nh['created_at'])) : '—';
            }
            unset($nh);

            echo json_encode([
                'ok'            => true,
                'session'       => $sess,
                'notes_history' => $notesHistory
            ]);
        } catch (\Throwable $e) {
            echo json_encode(['ok' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
        exit;
    }

    // ------------------------------------------------------------------
    // POST /counselor/addsessionnote — append new note to session history
    // ------------------------------------------------------------------
    public function addsessionnote(): void
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['ok' => false, 'error' => 'Invalid request method.']);
            exit;
        }

        $userId    = (int) $_SESSION['user_id'];
        $counselor = $this->counselorModel->findByUserId($userId);
        if (!$counselor) {
            echo json_encode(['ok' => false, 'error' => 'Counselor record not found.']);
            exit;
        }

        $raw  = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? $_POST;

        $sessionId   = (int) ($data['session_id'] ?? 0);
        $noteType    = trim($data['note_type'] ?? 'Session Note');
        $noteContent = trim($data['note_content'] ?? '');

        if (!$sessionId) {
            echo json_encode(['ok' => false, 'error' => 'Session ID is required.']);
            exit;
        }

        if ($noteContent === '') {
            echo json_encode(['ok' => false, 'error' => 'Note content cannot be empty.']);
            exit;
        }

        $allowedTypes = ['Session Note', "Counselor's Remark"];
        if (!in_array($noteType, $allowedTypes, true)) {
            $noteType = 'Session Note';
        }

        try {
            $sessionModel = new Session();
            $sess = $sessionModel->findById($sessionId);
            if (!$sess) {
                echo json_encode(['ok' => false, 'error' => 'Session not found.']);
                exit;
            }

            // Privacy restriction: Only authoring counselor can add notes
            if ((int) $sess['counselor_id'] !== (int) $counselor['id']) {
                echo json_encode(['ok' => false, 'error' => 'Unauthorized. Only the counselor who conducted this session can add notes.']);
                exit;
            }

            $newId = $sessionModel->addNote($sessionId, (int) $counselor['id'], $noteContent, $noteType);

            // Audit log
            $counselorName = trim(($counselor['first_name'] ?? '') . ' ' . ($counselor['last_name'] ?? ''));
            (new AuditLog())->log(
                (int) $_SESSION['user_id'],
                $counselorName,
                'counselor',
                'Added new ' . $noteType . ' to session #' . $sessionId . ' for ' . ($sess['student_name'] ?? ('Student #' . $sess['student_id']))
            );

            echo json_encode([
                'ok' => true,
                'note' => [
                    'id'             => $newId,
                    'session_id'     => $sessionId,
                    'counselor_id'   => (int) $counselor['id'],
                    'counselor_name' => $counselorName,
                    'note_type'      => $noteType,
                    'note_content'   => $noteContent,
                    'created_at_fmt' => date('M j, Y g:i A'),
                ]
            ]);
        } catch (\Throwable $e) {
            echo json_encode(['ok' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
        exit;
    }

    // ------------------------------------------------------------------
    // POST /counselor/archiverequest — manually archive a request
    // ------------------------------------------------------------------
    public function archiverequest(): void
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['ok' => false, 'error' => 'Invalid request method.']);
            exit;
        }

        $raw  = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? $_POST;
        $requestId = (int) ($data['request_id'] ?? 0);

        if (!$requestId) {
            echo json_encode(['ok' => false, 'error' => 'Missing request ID.']);
            exit;
        }

        try {
            $requestModel = new CounselingRequest();
            $reqDetail = $requestModel->findById($requestId);
            if (!$reqDetail) {
                echo json_encode(['ok' => false, 'error' => 'Request not found.']);
                exit;
            }

            if (!$this->canAccessStudent((int) $reqDetail['student_id'])) {
                echo json_encode(['ok' => false, 'error' => 'Unauthorized. You do not handle this student\'s program or year level.']);
                exit;
            }

            $requestModel->archive($requestId);

            $userId    = (int) $_SESSION['user_id'];
            $counselor = $this->counselorModel->findByUserId($userId);
            (new AuditLog())->log(
                $userId,
                trim(($counselor['first_name'] ?? '') . ' ' . ($counselor['last_name'] ?? '')),
                'counselor',
                'Archived counseling request #' . $requestId . ' for ' . ($reqDetail['student_name'] ?? 'student')
            );

            echo json_encode(['ok' => true]);
        } catch (\Throwable $e) {
            echo json_encode(['ok' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
        exit;
    }

    // ------------------------------------------------------------------
    // POST /counselor/restorerequest — restore an archived request
    // ------------------------------------------------------------------
    public function restorerequest(): void
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['ok' => false, 'error' => 'Invalid request method.']);
            exit;
        }

        $raw  = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? $_POST;
        $requestId = (int) ($data['request_id'] ?? 0);

        if (!$requestId) {
            echo json_encode(['ok' => false, 'error' => 'Missing request ID.']);
            exit;
        }

        try {
            $userId    = (int) $_SESSION['user_id'];
            $counselor = $this->counselorModel->findByUserId($userId);
            if (!$counselor) {
                echo json_encode(['ok' => false, 'error' => 'Counselor record not found.']);
                exit;
            }

            $requestModel = new CounselingRequest();
            $reqDetail = $requestModel->findById($requestId);
            if (!$reqDetail) {
                echo json_encode(['ok' => false, 'error' => 'Request not found.']);
                exit;
            }

            $isHead = stripos($counselor['designation'] ?? '', 'Head') !== false;
            if (!$isHead && (int)($reqDetail['counselor_id'] ?? 0) !== (int)$counselor['id'] && !$this->canAccessStudent((int)$reqDetail['student_id'])) {
                echo json_encode(['ok' => false, 'error' => 'Unauthorized. You do not handle this student record.']);
                exit;
            }

            $requestModel->restore($requestId);

            (new AuditLog())->log(
                $userId,
                trim(($counselor['first_name'] ?? '') . ' ' . ($counselor['last_name'] ?? '')),
                'counselor',
                'Restored counseling request #' . $requestId . ' from archive'
            );

            echo json_encode(['ok' => true]);
        } catch (\Throwable $e) {
            echo json_encode(['ok' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
        exit;
    }

    // ------------------------------------------------------------------
    // GET /counselor/forceChangePassword  — render password-change page
    // ------------------------------------------------------------------
    public function forceChangePassword(): void
    {
        // Only show this page if force_password_change is set
        if (empty($_SESSION['force_password_change'])) {
            header('Location: ' . BASE_PATH . '/counselor');
            exit;
        }
        $this->view('force_change_password');
    }

    // ------------------------------------------------------------------
    // POST /counselor/submitPasswordChange  — process password update
    // ------------------------------------------------------------------
    public function submitPasswordChange(): void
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

        $db = \App\Core\Database::getInstance();
        $user = $db->fetchOne("SELECT * FROM users WHERE id = ?", [$userId]);

        if (!$user || !password_verify($currentPassword, $user['password_hash'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Current password is incorrect.']);
            return;
        }

        // Update password and clear the force flag
        $newHash = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12]);
        $db->query(
            "UPDATE users SET password_hash = ?, force_password_change = 0 WHERE id = ?",
            [$newHash, $userId]
        );

        unset($_SESSION['force_password_change']);

        echo json_encode([
            'ok' => true,
            'message' => 'Password changed successfully. Your account is now activated.',
            'redirect' => BASE_PATH . '/counselor'
        ]);
    }

    private function canAccessStudent(int $studentId): bool
    {
        $userId = (int) $_SESSION['user_id'];
        $counselor = $this->counselorModel->findByUserId($userId);
        if (!$counselor) {
            return false;
        }

        // Head Guidance Counselor has access to all students
        if (stripos($counselor['designation'] ?? '', 'Head') !== false) {
            return true;
        }

        $studentModel = new Student();
        $student = $studentModel->findById($studentId);
        if (!$student) {
            return false;
        }

        $counselorId = (int) $counselor['id'];

        // If this counselor has handled a session or counseling request for this student, allow access
        $db = \App\Core\Database::getInstance();
        $hasHandled = $db->fetchOne(
            "SELECT 1 FROM (
                SELECT student_id FROM sessions WHERE counselor_id = ? AND student_id = ?
                UNION
                SELECT student_id FROM counseling_requests WHERE counselor_id = ? AND student_id = ?
             ) AS handled LIMIT 1",
            [$counselorId, $studentId, $counselorId, $studentId]
        );
        if (!empty($hasHandled)) {
            return true;
        }

        $assignments = Counselor::parseAssignments($counselor['assigned_program'] ?? '', $counselor['specialization'] ?? '');
        if (empty($assignments)) {
            return false;
        }

        $studentCourse = trim($student['course'] ?? '');
        $studentYear   = trim($student['year_level'] ?? '');

        return Counselor::studentMatchesAssignments($assignments, $studentCourse, $studentYear);
    }

    // ------------------------------------------------------------------
    // POST /counselor/addService — Create guidance information service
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
        $targetDate = trim($data['target_date'] ?? '');

        if ($title === '' || $targetDate === '') {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Title and target date are required.']);
            return;
        }

        try {
            $serviceModel = new InformationService();
            $newId = $serviceModel->create([
                'title' => $title,
                'service_type' => trim($data['service_type'] ?? 'Guidance Activities'),
                'description' => trim($data['description'] ?? ''),
                'target_date' => $targetDate,
                'target_time' => trim($data['target_time'] ?? ''),
                'venue' => trim($data['venue'] ?? 'Guidance Office / Main Hall'),
                'target_audience' => trim($data['target_audience'] ?? 'All Students'),
                'status' => trim($data['status'] ?? 'Planned'),
                'created_by' => (int)($_SESSION['user_id'] ?? 0)
            ]);

            if ($newId > 0) {
                (new AuditLog())->log(
                    (int)$_SESSION['user_id'],
                    $_SESSION['user_name'] ?? 'Guidance Counselor',
                    'counselor',
                    'Created guidance information service: ' . $title
                );
                echo json_encode(['ok' => true, 'id' => $newId, 'message' => 'Information service created successfully.']);
            } else {
                echo json_encode(['ok' => false, 'error' => 'Failed to save service into database.']);
            }
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
    }

    // ------------------------------------------------------------------
    // POST /counselor/updateService — Update guidance information service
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
                    $_SESSION['user_name'] ?? 'Guidance Counselor',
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
    // POST /counselor/deleteService — Delete guidance information service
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
                    $_SESSION['user_name'] ?? 'Guidance Counselor',
                    'counselor',
                    'Deleted guidance information service #' . $id . ' (' . ($existing['title'] ?? 'service') . ')'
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
    // GET /counselor/getassessmentdetails?id={assessment_id}
    // Returns full DASS-21 responses + scores for a counselor review
    // ------------------------------------------------------------------
    public function getassessmentdetails(): void
    {
        header('Content-Type: application/json');

        $assessmentId = (int) ($_GET['id'] ?? 0);
        if (!$assessmentId) {
            echo json_encode(['ok' => false, 'error' => 'Missing assessment ID.']);
            exit;
        }

        try {
            $wellnessModel = new WellnessAssessment();
            $assessment    = $wellnessModel->findById($assessmentId);

            if (!$assessment) {
                echo json_encode(['ok' => false, 'error' => 'Assessment not found.']);
                exit;
            }

            // Authorization: counselor must be able to access this student
            if (!$this->canAccessStudent((int) $assessment['student_id'])) {
                echo json_encode(['ok' => false, 'error' => 'Unauthorized. You do not handle this student.']);
                exit;
            }

            // Fetch the 21 individual answers, review, and additional notes
            $answers  = $wellnessModel->getAnswers($assessmentId);
            $review   = $wellnessModel->getLatestReview($assessmentId);
            $notes    = $wellnessModel->getReviewNotes($assessmentId);

            if ($review && !empty($review['reviewed_at'])) {
                $review['reviewed_at_fmt'] = date('M j, Y g:i A', strtotime($review['reviewed_at']));
            }

            foreach ($notes as &$note) {
                $note['created_at_fmt'] = date('M j, Y g:i A', strtotime($note['created_at']));
            }
            unset($note);

            // Attach question text for rendering
            $answerMap = [];
            foreach ($answers as $ans) {
                $qNo = (int) $ans['question_no'];
                $answerMap[$qNo] = [
                    'question_no'    => $qNo,
                    'question_text'  => WellnessAssessment::QUESTIONS[$qNo] ?? '',
                    'response_value' => (int) $ans['response_value'],
                    'response_label' => WellnessAssessment::RESPONSE_LABELS[(int)$ans['response_value']] ?? '',
                    'subscale'       => $ans['subscale'],
                ];
            }

            // Mark assessment as 'Under Review' if currently 'Review Required'
            if ($assessment['assessment_status'] === 'Review Required') {
                $db = Database::getInstance();
                $db->query(
                    "UPDATE wellness_assessments SET assessment_status = 'Under Review' WHERE id = ?",
                    [$assessmentId]
                );
                $assessment['assessment_status'] = 'Under Review';

                // Audit log
                $userId    = (int) $_SESSION['user_id'];
                $counselor = $this->counselorModel->findByUserId($userId);
                (new AuditLog())->log(
                    $userId,
                    trim(($counselor['first_name'] ?? '') . ' ' . ($counselor['last_name'] ?? '')),
                    'counselor',
                    'Opened wellness assessment #' . $assessmentId . ' for review'
                );
            }

            echo json_encode([
                'ok'         => true,
                'assessment' => $assessment,
                'answers'    => array_values($answerMap),
                'review'     => $review,
                'notes'      => $notes,
                'questions'  => WellnessAssessment::QUESTIONS,
                'responseLabels' => WellnessAssessment::RESPONSE_LABELS,
            ]);
        } catch (\Throwable $e) {
            echo json_encode(['ok' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
        exit;
    }

    // ------------------------------------------------------------------
    // POST /counselor/savewellnessreview
    // Save counselor review notes + action for a DASS-21 assessment
    // Permanently locked and read-only once saved.
    // ------------------------------------------------------------------
    public function savewellnessreview(): void
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['ok' => false, 'error' => 'Invalid request method.']);
            exit;
        }

        $userId    = (int) $_SESSION['user_id'];
        $counselor = $this->counselorModel->findByUserId($userId);
        if (!$counselor) {
            echo json_encode(['ok' => false, 'error' => 'Counselor record not found.']);
            exit;
        }
        $counselorId = (int) $counselor['id'];

        $raw  = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? $_POST;

        $assessmentId  = (int) ($data['assessment_id']  ?? 0);
        $concernLevel  = trim($data['concern_level']     ?? '');
        $action        = trim($data['action']            ?? '');
        $notes         = trim($data['notes']             ?? '');

        if (!$assessmentId || !$concernLevel || !$action) {
            echo json_encode(['ok' => false, 'error' => 'Assessment ID, concern level, and action are required.']);
            exit;
        }

        $allowedLevels  = ['No Concern', 'Mild', 'Moderate', 'Severe', 'Extremely Severe', 'Requires Immediate Attention'];
        $allowedActions = ['Mark as Reviewed', 'Schedule Counseling', 'Follow-up', 'Refer'];

        if (!in_array($concernLevel, $allowedLevels, true)) {
            echo json_encode(['ok' => false, 'error' => 'Invalid concern level.']);
            exit;
        }
        if (!in_array($action, $allowedActions, true)) {
            echo json_encode(['ok' => false, 'error' => 'Invalid action.']);
            exit;
        }

        try {
            $wellnessModel = new WellnessAssessment();
            $assessment    = $wellnessModel->findById($assessmentId);

            if (!$assessment) {
                echo json_encode(['ok' => false, 'error' => 'Assessment not found.']);
                exit;
            }

            if (!$this->canAccessStudent((int) $assessment['student_id'])) {
                echo json_encode(['ok' => false, 'error' => 'Unauthorized.']);
                exit;
            }

            // Backend enforcement: Prevent editing or modifying a finalized review
            $existingReview = $wellnessModel->getLatestReview($assessmentId);
            if ($existingReview) {
                echo json_encode([
                    'ok' => false,
                    'error' => 'This assessment review has already been saved and is permanently locked. Use "Add Note" to add additional confidential notes.'
                ]);
                exit;
            }

            $wellnessModel->saveReview($assessmentId, $counselorId, $concernLevel, $action, $notes);

            $counselorName = trim(($counselor['first_name'] ?? '') . ' ' . ($counselor['last_name'] ?? ''));
            (new AuditLog())->log(
                $userId,
                $counselorName,
                'counselor',
                'Saved wellness review for assessment #' . $assessmentId . ' [' . $action . ']'
            );

            $newStatus = ($action === 'Mark as Reviewed') ? 'Reviewed' : 'Under Review';
            echo json_encode(['ok' => true, 'assessment_status' => $newStatus]);
        } catch (\Throwable $e) {
            echo json_encode(['ok' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
        exit;
    }

    // ------------------------------------------------------------------
    // POST /counselor/addwellnessreviewnote
    // Append an additional confidential note to a finalized wellness review
    // Append-only, transaction-backed, and strictly read-only after creation.
    // ------------------------------------------------------------------
    public function addwellnessreviewnote(): void
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['ok' => false, 'error' => 'Invalid request method.']);
            exit;
        }

        $userId    = (int) $_SESSION['user_id'];
        $counselor = $this->counselorModel->findByUserId($userId);
        if (!$counselor) {
            echo json_encode(['ok' => false, 'error' => 'Counselor record not found.']);
            exit;
        }
        $counselorId = (int) $counselor['id'];

        $raw  = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? $_POST;

        $assessmentId = (int) ($data['assessment_id'] ?? 0);
        $noteContent  = trim($data['note_content'] ?? ($data['notes'] ?? ''));

        if (!$assessmentId) {
            echo json_encode(['ok' => false, 'error' => 'Assessment ID is required.']);
            exit;
        }

        if ($noteContent === '') {
            echo json_encode(['ok' => false, 'error' => 'Note content cannot be empty.']);
            exit;
        }

        try {
            $wellnessModel = new WellnessAssessment();
            $assessment    = $wellnessModel->findById($assessmentId);

            if (!$assessment) {
                echo json_encode(['ok' => false, 'error' => 'Assessment not found.']);
                exit;
            }

            if (!$this->canAccessStudent((int) $assessment['student_id'])) {
                echo json_encode(['ok' => false, 'error' => 'Unauthorized.']);
                exit;
            }

            $review = $wellnessModel->getLatestReview($assessmentId);
            if (!$review) {
                echo json_encode(['ok' => false, 'error' => 'Cannot add notes: the initial review has not been saved yet.']);
                exit;
            }

            $noteId = $wellnessModel->addReviewNote($assessmentId, (int) $review['id'], $counselorId, $noteContent);

            $counselorName = trim(($counselor['first_name'] ?? '') . ' ' . ($counselor['last_name'] ?? ''));
            (new AuditLog())->log(
                $userId,
                $counselorName,
                'counselor',
                'Added additional confidential note to wellness assessment #' . $assessmentId
            );

            echo json_encode(['ok' => true, 'note_id' => $noteId]);
        } catch (\Throwable $e) {
            echo json_encode(['ok' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
        exit;
    }

    // ------------------------------------------------------------------
    // POST /counselor/flagassessmentreview
    // Allows a counselor to manually request review of any assessment
    // ------------------------------------------------------------------
    public function flagassessmentreview(): void
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['ok' => false, 'error' => 'Invalid request method.']);
            exit;
        }

        $raw  = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? $_POST;

        $assessmentId = (int) ($data['assessment_id'] ?? 0);
        if (!$assessmentId) {
            echo json_encode(['ok' => false, 'error' => 'Assessment ID is required.']);
            exit;
        }

        try {
            $wellnessModel = new WellnessAssessment();
            $assessment    = $wellnessModel->findById($assessmentId);

            if (!$assessment) {
                echo json_encode(['ok' => false, 'error' => 'Assessment not found.']);
                exit;
            }

            if (!$this->canAccessStudent((int) $assessment['student_id'])) {
                echo json_encode(['ok' => false, 'error' => 'Unauthorized.']);
                exit;
            }

            $wellnessModel->flagForReview($assessmentId);

            $userId    = (int) $_SESSION['user_id'];
            $counselor = $this->counselorModel->findByUserId($userId);
            $counselorName = trim(($counselor['first_name'] ?? '') . ' ' . ($counselor['last_name'] ?? ''));
            (new AuditLog())->log(
                $userId,
                $counselorName,
                'counselor',
                'Manually flagged wellness assessment #' . $assessmentId . ' for review'
            );

            echo json_encode(['ok' => true]);
        } catch (\Throwable $e) {
            echo json_encode(['ok' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
        exit;
    }
}
