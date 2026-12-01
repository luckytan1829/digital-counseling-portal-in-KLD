<?php
declare(strict_types=1);

namespace App\Controller;

use App\Core\Controller;
use App\Models\Student;
use App\Models\CounselingRequest;
use App\Models\Session;
use App\Models\Counselor;
use App\Models\Message;
use App\Models\AuditLog;
use App\Models\Announcement;
use App\Models\InformationService;
use App\Models\WellnessAssessment;
use App\Models\ConcernCategory;

/**
 * StudentController — requires an authenticated student session.
 */
class StudentController extends Controller
{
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

        if ($role === 'counselor') {
            $dest = (($_SESSION['user_dashboard_path'] ?? '') === 'headcounselor') ? 'headcounselor' : 'counselor';
            header('Location: ' . BASE_PATH . '/' . $dest);
            exit;
        }
    }

    public function index(): void
    {
        $userId = (int) $_SESSION['user_id'];

        // Load student record (includes course, year_level, student_number, etc.)
        $studentModel = new Student();
        $student      = $studentModel->findByUserId($userId);

        // Load extended profile (personal, family, medical, etc.)
        $profile = null;
        if ($student) {
            $profile = $studentModel->getProfileDecoded((int) $student['id']);
        }

        // Load counseling request stats for the dashboard
        $requestModel  = new CounselingRequest();
        $allRequests   = $student ? $requestModel->forStudent((int) $student['id']) : [];

        $pendingCount       = 0;
        $approvedCount      = 0;
        $doneCount          = 0;
        $nextAppt           = null;
        $approvedScheduled  = []; // For dashboard notification banner
        $cancelledScheduled = []; // For dashboard cancellation notification banner

        foreach ($allRequests as $req) {
            if ($req['status'] === 'Pending')   $pendingCount++;
            if ($req['status'] === 'Approved')  $approvedCount++;
            if ($req['status'] === 'Done')      $doneCount++;
            if ($req['status'] === 'Cancelled' && !empty($req['counselor_remarks'])) {
                $cancelledScheduled[] = $req;
            }
            // Closest upcoming approved appointment (using scheduled_date)
            if ($req['status'] === 'Approved' && !empty($req['scheduled_date'])) {
                if ($nextAppt === null || $req['scheduled_date'] < $nextAppt) {
                    $nextAppt = $req['scheduled_date'];
                }
                $approvedScheduled[] = $req;
            }
        }

        // Total (completed) sessions from the sessions table
        $sessionModel  = new Session();
        $sessionList   = $student ? $sessionModel->forStudent((int) $student['id']) : [];
        $totalSessions = count($sessionList);

        // Recent requests for the overview table (latest 5)
        $recentRequests = array_slice($allRequests, 0, 5);

        $counselorModel = new Counselor();
        $studentId = $student ? (int)$student['id'] : 0;

        // ── Determine verification status FIRST so unverified students never see counselors ──
        $verificationStatus = (int)($student['is_profile_verified'] ?? 0);
        $isVerified         = $verificationStatus === 1;

        // Only load counselors for VERIFIED students.
        // Unverified students must not be able to message anyone.
        $allCounselors = [];
        if ($isVerified && $studentId) {
            // 1. Counselors from existing case requests
            $allCounselors = $counselorModel->forStudentCases($studentId, $userId);

            // 2. Also show the assigned counselor by program/year level so verified
            //    students can message immediately without a prior request.
            if (!empty($student['course']) && !empty($student['year_level'])) {
                $assignedCounselors = $counselorModel->findAssignedCounselorForStudent(
                    $student['course'],
                    $student['year_level']
                );
                // Merge: add assigned counselors not already in the case list
                $existingIds = array_column($allCounselors, 'id');
                foreach ($assignedCounselors as $ac) {
                    if (!in_array($ac['id'], $existingIds, true)) {
                        $allCounselors[] = $ac;
                        $existingIds[]   = $ac['id'];
                    }
                }
            }
        }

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

        // Map and sort all counselors
        foreach ($allCounselors as &$c) {
            $pid = (int)$c['user_id'];
            $c['unread_count'] = $convoMap[$pid]['unread_count'] ?? 0;
            $c['last_sent']    = $convoMap[$pid]['last_sent']    ?? '0000-00-00 00:00:00';
            $c['last_body']    = $convoMap[$pid]['last_body']    ?? '';
        }
        unset($c);

        usort($allCounselors, function($a, $b) {
            return strcmp($b['last_sent'], $a['last_sent']); // Descending sort
        });

        // Determine if profile is incomplete (missing key personal information)
        $isProfileIncomplete = false;
        if (
            !$student ||
            empty($student['last_name']) ||
            empty($student['first_name']) ||
            empty($student['middle_name']) ||
            empty($student['student_number']) ||
            empty($student['course']) ||
            empty($student['year_level'])
        ) {
            $isProfileIncomplete = true;
        } elseif (
            !$profile ||
            empty($profile['date_of_birth']) ||
            empty($profile['place_of_birth']) ||
            empty($profile['nationality']) ||
            empty($profile['address']) ||
            empty($profile['phone']) ||
            empty($profile['ec_name']) ||
            empty($profile['ec_relationship']) ||
            empty($profile['ec_contact_number'])
        ) {
            $isProfileIncomplete = true;
        }

        // Submission status
        $isProfileSubmitted = ((int)($student['is_profile_submitted'] ?? 0)) === 1;

        // Load active/published general student announcements (excludes counselor-only internal memos)
        $announcementModel = new Announcement();
        $announcements     = $announcementModel->forStudents();

        // Load active guidance information services and student programs
        $serviceModel = new InformationService();
        $services     = $serviceModel->forStudent($student['year_level'] ?? '');

        // ── Wellness assessment status map for existing requests ──
        $wellnessModel    = new WellnessAssessment();
        $allRequestIds    = array_column($allRequests, 'id');
        $wellnessStatusMap = $wellnessModel->getStatusMapForRequests(array_map('intval', $allRequestIds));

        $this->view('student', [
            'student'              => $student,
            'profile'              => $profile,
            'isProfileIncomplete'  => $isProfileIncomplete,
            'isVerified'           => $isVerified,
            'verificationStatus'   => $verificationStatus,
            'isProfileSubmitted'   => $isProfileSubmitted,
            'pendingCount'         => $pendingCount,
            'approvedCount'        => $approvedCount,
            'doneCount'            => $doneCount,
            'totalSessions'        => $totalSessions,
            'nextAppt'             => $nextAppt,
            'approvedScheduled'    => $approvedScheduled,
            'cancelledScheduled'   => $cancelledScheduled,
            'recentRequests'       => $recentRequests,
            'allRequests'          => $allRequests,
            'allCounselors'        => $allCounselors,
            'sessionList'          => $sessionList,
            'totalUnreadCount'     => $totalUnreadCount,
            'announcements'        => $announcements,
            'services'             => $services,
            'wellnessStatusMap'    => $wellnessStatusMap,
            'activeConcernCategories' => (new ConcernCategory())->getActiveTree(),
            'dassQuestions'        => WellnessAssessment::QUESTIONS,
            'dassResponseLabels'   => WellnessAssessment::RESPONSE_LABELS,
        ]);
    }

    // ------------------------------------------------------------------
    // GET /student/printProfile — standalone printable profile view
    // ------------------------------------------------------------------
    public function printProfile(): void
    {
        $userId = (int) $_SESSION['user_id'];

        $studentModel = new Student();
        $student      = $studentModel->findByUserId($userId);

        $profile = null;
        if ($student) {
            $profile = $studentModel->getProfileDecoded((int) $student['id']);
        }

        $this->view('student_print', [
            'student' => $student,
            'profile' => $profile
        ]);
    }

    // ------------------------------------------------------------------
    // POST /student/uploadphoto — uploads the student profile photo
    // ------------------------------------------------------------------
    public function uploadphoto(): void
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['ok' => false, 'error' => 'Invalid request method.']);
            exit;
        }

        $userId = (int) $_SESSION['user_id'];
        $studentModel = new Student();
        $student = $studentModel->findByUserId($userId);

        if (!$student) {
            echo json_encode(['ok' => false, 'error' => 'Student record not found.']);
            exit;
        }

        $studentId = (int) $student['id'];

        try {
            if (isset($_FILES['profile_photo'])) {
                $file = $_FILES['profile_photo'];
                if ($file['error'] !== UPLOAD_ERR_OK) {
                    echo json_encode(['ok' => false, 'error' => 'Photo upload failed. Error code: ' . $file['error']]);
                    exit;
                }

                $allowed  = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
                $maxBytes = 5 * 1024 * 1024; // 5 MB

                if (!in_array($file['type'], $allowed, true)) {
                    echo json_encode(['ok' => false, 'error' => 'Only JPG, PNG, WebP or GIF photos are allowed.']);
                    exit;
                }
                if ($file['size'] > $maxBytes) {
                    echo json_encode(['ok' => false, 'error' => 'Photo must be 5 MB or smaller.']);
                    exit;
                }

                $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $filename = 'student_' . $studentId . '_' . time() . '.' . $ext;
                $uploadDir = dirname(__DIR__, 2) . '/public/uploads/photos/';
                $destPath  = $uploadDir . $filename;

                $oldPhoto = $student['profile_photo'] ?? '';
                if ($oldPhoto) {
                    $oldPath = dirname(__DIR__, 2) . '/public' . str_replace(BASE_PATH, '', $oldPhoto);
                    if (file_exists($oldPath)) @unlink($oldPath);
                }

                if (!move_uploaded_file($file['tmp_name'], $destPath)) {
                    echo json_encode(['ok' => false, 'error' => 'Failed to save photo to disk.']);
                    exit;
                }

                $photoWebPath = BASE_PATH . '/uploads/photos/' . $filename;
                $studentModel->update($studentId, ['profile_photo' => $photoWebPath]);

                echo json_encode(['ok' => true, 'photo_url' => $photoWebPath]);
            } else {
                echo json_encode(['ok' => false, 'error' => 'No photo uploaded.']);
            }
        } catch (\Throwable $e) {
            echo json_encode(['ok' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
    }

    // ------------------------------------------------------------------
    // POST /student/saveprofile  — saves the student profile form data
    // ------------------------------------------------------------------
    public function saveprofile(): void
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['ok' => false, 'error' => 'Invalid request method.']);
            exit;
        }

        $userId = (int) $_SESSION['user_id'];
        $studentModel = new Student();
        $student = $studentModel->findByUserId($userId);

        if (!$student) {
            echo json_encode(['ok' => false, 'error' => 'Student record not found.']);
            exit;
        }

        $studentId = (int) $student['id'];

        // Helper: get trimmed POST value or null
        $p = fn(string $key): ?string => isset($_POST[$key]) && trim($_POST[$key]) !== '' ? trim($_POST[$key]) : null;

        // ── Validation: Check required fields ──
        $requiredMap = [
            'last_name'         => 'Surname',
            'first_name'        => 'First Name',
            'middle_name'       => 'Middle Name',
            'student_number'    => 'Student No.',
            'course'            => 'Course',
            'year_level'        => 'Year Level',
            'date_of_birth'     => 'Date of Birth',
            'place_of_birth'    => 'Place of Birth',
            'nationality'       => 'Nationality',
            'address'           => 'Home Address',
            'phone'             => 'Contact No.',
            'ec_name'           => 'Emergency Contact Name',
            'ec_relationship'   => 'Emergency Contact Relationship',
            'ec_contact_number' => 'Emergency Contact Number',
        ];

        $missingFields = [];
        foreach ($requiredMap as $fieldKey => $fieldLabel) {
            $val = $p($fieldKey);
            if ($val === null || $val === '') {
                $missingFields[] = $fieldLabel;
            }
        }

        if (!empty($missingFields)) {
            echo json_encode([
                'ok'    => false,
                'error' => 'Please fill in all required fields: ' . implode(', ', $missingFields) . '.'
            ]);
            exit;
        }

        // ── Guard: student_number uniqueness ──
        $newStudentNo = $p('student_number');
        if ($newStudentNo !== null) {
            $existing = $studentModel->findByStudentNumber($newStudentNo);
            if ($existing && (int)$existing['id'] !== $studentId) {
                echo json_encode(['ok' => false, 'error' => 'That student number is already used by another account.']);
                exit;
            }
        }

        try {
            // ── Handle profile photo upload ──
            if (isset($_FILES['profile_photo'])) {
                $file = $_FILES['profile_photo'];
                if ($file['error'] !== UPLOAD_ERR_OK) {
                    if ($file['error'] !== UPLOAD_ERR_NO_FILE) {
                        echo json_encode(['ok' => false, 'error' => 'Photo upload failed. Error code: ' . $file['error']]);
                        exit;
                    }
                } else {
                    $allowed  = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
                    $maxBytes = 5 * 1024 * 1024; // 5 MB

                    if (!in_array($file['type'], $allowed, true)) {
                        echo json_encode(['ok' => false, 'error' => 'Only JPG, PNG, WebP or GIF photos are allowed.']);
                        exit;
                    }
                    if ($file['size'] > $maxBytes) {
                        echo json_encode(['ok' => false, 'error' => 'Photo must be 5 MB or smaller.']);
                        exit;
                    }

                    $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                    $filename = 'student_' . $studentId . '_' . time() . '.' . $ext;
                    $uploadDir = dirname(__DIR__, 2) . '/public/uploads/photos/';
                    $destPath  = $uploadDir . $filename;

                    // Delete old photo if it exists
                    $oldPhoto = $student['profile_photo'] ?? '';
                    if ($oldPhoto) {
                        $oldPath = dirname(__DIR__, 2) . '/public' . str_replace(BASE_PATH, '', $oldPhoto);
                        if (file_exists($oldPath)) @unlink($oldPath);
                    }

                    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
                        echo json_encode(['ok' => false, 'error' => 'Failed to save photo to disk. Path: ' . $destPath]);
                        exit;
                    }

                    // Save relative web path to DB
                    $photoWebPath = BASE_PATH . '/uploads/photos/' . $filename;
                    $studentModel->update($studentId, ['profile_photo' => $photoWebPath]);
                }
            }

            // ── Update students table (basic info) ──
            $studentData = array_filter([
                'first_name'     => $p('first_name'),
                'last_name'      => $p('last_name'),
                'middle_name'    => $p('middle_name'),
                'course'         => $p('course'),
                'year_level'     => $p('year_level'),
                'student_number' => $newStudentNo,
            ], fn($v) => $v !== null);

            if (!empty($studentData)) {
                $studentModel->update($studentId, $studentData);
            }


        // ── Update normalized sub-tables via Student::saveProfile() ──
        // Note: age is derived from date_of_birth on read — never stored directly.
        $profileData = array_filter([
            'date_of_birth'        => $p('date_of_birth'),
            'place_of_birth'       => $p('place_of_birth'),
            'gender'               => $p('gender'),
            'civil_status'         => $p('civil_status'),
            'blood_type'           => $p('blood_type'),
            'nationality'          => $p('nationality'),
            'religion'             => $p('religion'),
            'language_spoken'      => $p('language_spoken'),
            'address'              => $p('address'),
            'phone'                => $p('phone'),
            'number_of_children'   => $p('number_of_children'),
            'employment_status'    => $p('employment_status'),
            'company_name'         => $p('company_name'),
            // Emergency contact
            'ec_name'              => $p('ec_name'),
            'ec_relationship'      => $p('ec_relationship'),
            'ec_contact_number'    => $p('ec_contact_number'),
            // Household
            'living_arrangement'   => $p('living_arrangement'),
            'hh_persons'           => $p('hh_persons'),
            'hh_family_members'    => $p('hh_family_members'),
            'hh_others'            => $p('hh_others'),
            // Medical
            'medical_description'  => $p('medical_description'),
            'medication_name'      => $p('medication_name'),
            'medication_dosage'    => $p('medication_dosage'),
            'medication_frequency' => $p('medication_frequency'),
            'medication_duration'  => $p('medication_duration'),
            'childhood_experiences'=> $p('childhood_experiences'),
            // Educational (JSON string sent from JS)
            'educational_background' => $p('educational_background'),
            'extra_curricular'     => $p('extra_curricular'),
            // Family Background → student_family_bg (JSON array sent from JS)
            // JS serialises all parent/spouse rows as 'parents_spouse' JSON.
            // Student::saveProfile() deletes old rows then inserts one DB row per member.
            'parents_spouse'       => $p('parents_spouse'),
            // Siblings → student_family_bg, relationship = 'sibling' (JSON array from JS)
            'siblings'             => $p('siblings'),
            // Guardian → student_emergency_contacts
            'guardian_name'    => $p('guardian_name'),
            'guardian_tel'     => $p('guardian_tel'),
            'guardian_address' => $p('guardian_address'),
            // Student signature → student_personal_info
            'student_signature' => $p('student_signature'),
            'signature_date'    => $p('signature_date'),
        ], fn($v) => $v !== null);

        // Booleans — JS always sends '0' or '1' as strings
        $profileData['sought_counseling']  = (isset($_POST['sought_counseling'])  && $_POST['sought_counseling']  === '1') ? 1 : 0;
        $profileData['received_therapy']   = (isset($_POST['received_therapy'])   && $_POST['received_therapy']   === '1') ? 1 : 0;
        $profileData['taking_medications'] = (isset($_POST['taking_medications']) && $_POST['taking_medications'] === '1') ? 1 : 0;

        if (!empty($profileData)) {
            $studentModel->saveProfile($studentId, $profileData);
        }

        echo json_encode(['ok' => true]);
        exit;

        } catch (\Throwable $e) {
            echo json_encode(['ok' => false, 'error' => 'Database error: ' . $e->getMessage()]);
            exit;
        }
    }

    // ------------------------------------------------------------------
    // POST /student/submitrequest  — submits a counseling request
    // ------------------------------------------------------------------
    public function submitrequest(): void
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['ok' => false, 'error' => 'Invalid request method.']);
            exit;
        }

        $userId = (int) $_SESSION['user_id'];
        $studentModel = new Student();
        $student = $studentModel->findByUserId($userId);

        if (!$student) {
            echo json_encode(['ok' => false, 'error' => 'Student record not found.']);
            exit;
        }

        $studentId = (int) $student['id'];

        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? $_POST;

        $category      = trim($data['concern_category'] ?? '');
        $categoryId    = !empty($data['category_id']) ? (int)$data['category_id'] : null;
        $subcategoryId = !empty($data['subcategory_id']) ? (int)$data['subcategory_id'] : null;
        $detail        = trim($data['concern_detail'] ?? '');
        $urgency       = trim($data['urgency'] ?? 'Normal');
        $mode          = trim($data['mode_of_session'] ?? 'Face-to-Face');

        $isVerified = ((int) ($student['is_profile_verified'] ?? 0)) === 1;
        if (!$isVerified) {
            $verStatus = (int) ($student['is_profile_verified'] ?? 0);
            $isSubmitted = ((int) ($student['is_profile_submitted'] ?? 0)) === 1;
            if ($verStatus === -1) {
                $error = 'Your profile verification was rejected. Please update and resubmit your profile before requesting a counseling session.';
            } elseif (!$isSubmitted) {
                $error = 'Please complete and submit your profile for counselor review before requesting a counseling session.';
            } else {
                $error = 'Your profile is currently pending verification. Please wait for a counselor to verify your profile before requesting a counseling session.';
            }
            echo json_encode(['ok' => false, 'error' => $error]);
            exit;
        }

        if (!$category) {
            echo json_encode(['ok' => false, 'error' => 'Concern category is required.']);
            exit;
        }

        // If "Others" is selected, require the student to describe their concern in the Brief Description field
        if (stripos($category, 'Other') !== false && empty($detail)) {
            echo json_encode(['ok' => false, 'error' => 'Please provide a brief description of your concern when selecting Others.']);
            exit;
        }

        $concernId = !empty($data['concern_id']) ? (int)$data['concern_id'] : $subcategoryId;

        // Auto-resolve category_id & concern_id if not explicitly provided
        if ((!$categoryId || !$concernId) && !empty($category)) {
            $matchedConcern = (new \App\Core\Database())->getInstance()->fetchOne(
                "SELECT cn.id, cn.category_id FROM concerns cn WHERE LOWER(TRIM(cn.concern_name)) = LOWER(TRIM(?)) LIMIT 1",
                [$category]
            );
            if ($matchedConcern) {
                $concernId     = (int)$matchedConcern['id'];
                $subcategoryId = $concernId;
                $categoryId    = (int)$matchedConcern['category_id'];
            }
        }

        // ── Wellness Assessment (DASS-21) Validation ──────────────────
        // Required for all regular counseling requests (frontend + backend enforcement)
        $consentGiven = !empty($data['consent']) || !empty($data['dass_consent']);
        if (!$consentGiven) {
            echo json_encode([
                'ok'    => false,
                'error' => 'Please complete the Wellness Assessment before submitting your counseling request.',
            ]);
            exit;
        }

        $wellnessModel = new WellnessAssessment();
        $missingQuestions = [];
        $assessmentAnswers = [];
        for ($q = 1; $q <= 21; $q++) {
            $val = null;
            if (isset($data['q' . $q]) && is_numeric($data['q' . $q])) {
                $val = (int) $data['q' . $q];
            } elseif (isset($data['dass_q' . $q]) && is_numeric($data['dass_q' . $q])) {
                $val = (int) $data['dass_q' . $q];
            }

            if ($val === null || $val < 0 || $val > 3) {
                $missingQuestions[] = $q;
            } else {
                $assessmentAnswers[$q] = $val;
            }
        }

        if (!empty($missingQuestions)) {
            echo json_encode([
                'ok'                => false,
                'error'             => 'Please complete the Wellness Assessment before submitting your counseling request.',
                'missing_questions' => $missingQuestions,
            ]);
            exit;
        }

        // Check for active counseling requests
        $requestModel = new CounselingRequest();
        $allRequests = $requestModel->forStudent($studentId);
        $hasActiveRequest = false;
        foreach ($allRequests as $req) {
            if ($req['status'] === 'Pending' || $req['status'] === 'Approved') {
                $hasActiveRequest = true;
                break;
            }
        }

        if ($hasActiveRequest) {
            echo json_encode(['ok' => false, 'error' => 'You already have an active counseling request (Pending or Approved). Please wait for it to be completed before submitting a new one.']);
            exit;
        }

        try {
            $requestModel = new CounselingRequest();
            $requestId = $requestModel->create($studentId, [
                'concern_category' => $category,
                'category_id'      => $categoryId,
                'subcategory_id'   => $subcategoryId,
                'concern_id'       => $concernId,
                'concern_detail'   => $detail,
                'urgency'          => $urgency,
                'mode_of_session'  => $mode,
            ]);

            // Save the assessment responses and scores together with the counseling request
            $wellnessResult = $wellnessModel->createAndSubmitForRequest($requestId, $studentId, $assessmentAnswers);
            $assessmentId   = (int) $wellnessResult['assessment_id'];

            // Audit log
            $studentName = trim(($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? ''));
            (new AuditLog())->log(
                $userId,
                $studentName ?: $student['student_number'] ?? 'Unknown',
                'student',
                'Submitted counseling request [' . $category . '] with completed DASS-21 wellness assessment #' . $assessmentId
            );

            echo json_encode([
                'ok'                => true,
                'request_id'        => $requestId,
                'assessment_id'     => $assessmentId,
                'assessment_status' => $wellnessResult['assessment_status'],
            ]);
            exit;
        } catch (\Throwable $e) {
            echo json_encode(['ok' => false, 'error' => 'Database error: ' . $e->getMessage()]);
            exit;
        }
    }

    // ------------------------------------------------------------------
    // POST /student/submitprofile — submit profile for counselor review
    // ------------------------------------------------------------------
    public function submitprofile(): void
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['ok' => false, 'error' => 'Invalid request method.']);
            exit;
        }

        $userId = (int) $_SESSION['user_id'];
        $studentModel = new Student();
        $student = $studentModel->findByUserId($userId);

        if (!$student) {
            echo json_encode(['ok' => false, 'error' => 'Student record not found.']);
            exit;
        }

        $studentId = (int) $student['id'];

        // Check if profile is already submitted and pending/verified
        $currentVerification = (int)($student['is_profile_verified'] ?? 0);
        $alreadySubmitted    = (int)($student['is_profile_submitted'] ?? 0);

        if ($alreadySubmitted === 1 && $currentVerification === 0) {
            echo json_encode(['ok' => false, 'error' => 'Your profile is already submitted and awaiting review.']);
            exit;
        }

        if ($currentVerification === 1) {
            echo json_encode(['ok' => false, 'error' => 'Your profile is already verified.']);
            exit;
        }

        // Validate that profile has all required fields
        $profile = $studentModel->getProfile($studentId);
        $missingSubmit = [];
        if (empty($student['last_name'])) $missingSubmit[] = 'Surname';
        if (empty($student['first_name'])) $missingSubmit[] = 'First Name';
        if (empty($student['middle_name'])) $missingSubmit[] = 'Middle Name';
        if (empty($student['student_number'])) $missingSubmit[] = 'Student No.';
        if (empty($student['course'])) $missingSubmit[] = 'Course';
        if (empty($student['year_level'])) $missingSubmit[] = 'Year Level';
        if (empty($profile['date_of_birth'])) $missingSubmit[] = 'Date of Birth';
        if (empty($profile['place_of_birth'])) $missingSubmit[] = 'Place of Birth';
        if (empty($profile['nationality'])) $missingSubmit[] = 'Nationality';
        if (empty($profile['address'])) $missingSubmit[] = 'Home Address';
        if (empty($profile['phone'])) $missingSubmit[] = 'Contact No.';
        if (empty($profile['ec_name'])) $missingSubmit[] = 'Emergency Contact Name';
        if (empty($profile['ec_relationship'])) $missingSubmit[] = 'Emergency Contact Relationship';
        if (empty($profile['ec_contact_number'])) $missingSubmit[] = 'Emergency Contact Number';

        if (!empty($missingSubmit)) {
            echo json_encode([
                'ok'    => false,
                'error' => 'Your profile is still incomplete. Please fill in all required fields (' . implode(', ', $missingSubmit) . ') before submitting.'
            ]);
            exit;
        }

        try {
            // Mark as submitted, and reset verification to pending (for resubmissions after rejection)
            $studentModel->update($studentId, [
                'is_profile_submitted'      => 1,
                'is_profile_verified'       => 0,
                'profile_rejection_reason'  => null,
                'profile_rejection_remarks' => null,
            ]);

            // Audit log
            $studentName = trim(($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? ''));
            (new AuditLog())->log(
                $userId,
                $studentName ?: $student['student_number'] ?? 'Unknown',
                'student',
                'Submitted profile for counselor review'
            );

            echo json_encode(['ok' => true]);
        } catch (\Throwable $e) {
            echo json_encode(['ok' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
        exit;
    }

    // ------------------------------------------------------------------
    // POST /student/submitassessment — DASS-21 wellness assessment answers
    // ------------------------------------------------------------------
    public function submitassessment(): void
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['ok' => false, 'error' => 'Invalid request method.']);
            exit;
        }

        $userId = (int) $_SESSION['user_id'];
        $studentModel = new Student();
        $student = $studentModel->findByUserId($userId);

        if (!$student) {
            echo json_encode(['ok' => false, 'error' => 'Student record not found.']);
            exit;
        }

        $studentId = (int) $student['id'];

        $raw  = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? $_POST;

        $assessmentId = (int) ($data['assessment_id'] ?? 0);

        if (!$assessmentId) {
            echo json_encode(['ok' => false, 'error' => 'Assessment ID is required.']);
            exit;
        }

        // Validate consent
        if (empty($data['consent'])) {
            echo json_encode(['ok' => false, 'error' => 'You must acknowledge the informed consent to submit the assessment.']);
            exit;
        }

        // Validate that this assessment belongs to this student
        $wellnessModel = new WellnessAssessment();
        $assessment = $this->findAssessmentByIdAndStudent($assessmentId, $studentId);

        if (!$assessment) {
            echo json_encode(['ok' => false, 'error' => 'Assessment not found or access denied.']);
            exit;
        }

        // Validate all 21 answers are present and in range 0-3
        $answers = [];
        $questionSubscales = $wellnessModel->getQuestionSubscales();
        $missing = [];
        for ($q = 1; $q <= 21; $q++) {
            $key = 'q' . $q;
            if (!isset($data[$key]) || !is_numeric($data[$key])) {
                $missing[] = $q;
            } else {
                $val = (int) $data[$key];
                if ($val < 0 || $val > 3) {
                    echo json_encode(['ok' => false, 'error' => 'Invalid response value for question ' . $q . '.']);
                    exit;
                }
                $answers[$q] = $val;
            }
        }

        if (!empty($missing)) {
            echo json_encode(['ok' => false, 'error' => 'Please answer all 21 questions before submitting. Missing: ' . implode(', ', $missing)]);
            exit;
        }

        try {
            $status = $wellnessModel->submitAnswers($assessmentId, $studentId, $answers);

            // Audit log
            $studentName = trim(($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? ''));
            (new AuditLog())->log(
                $userId,
                $studentName ?: $student['student_number'] ?? 'Unknown',
                'student',
                'Submitted DASS-21 wellness assessment #' . $assessmentId
            );

            echo json_encode(['ok' => true, 'assessment_status' => $status]);
        } catch (\Throwable $e) {
            echo json_encode(['ok' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
        exit;
    }

    // ------------------------------------------------------------------
    // GET /student/getconcerncategories — active categories & subcategories
    // ------------------------------------------------------------------
    public function getconcerncategories(): void
    {
        header('Content-Type: application/json');
        try {
            $categories = (new ConcernCategory())->getActiveTree();
            echo json_encode(['ok' => true, 'categories' => $categories]);
        } catch (\Throwable $e) {
            echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }

    // ------------------------------------------------------------------
    // Private helper
    // ------------------------------------------------------------------
    private function findAssessmentByIdAndStudent(int $assessmentId, int $studentId): ?array
    {
        $db = \App\Core\Database::getInstance();
        return $db->fetchOne(
            "SELECT * FROM wellness_assessments WHERE id = ? AND student_id = ?",
            [$assessmentId, $studentId]
        );
    }
}
