<?php
declare(strict_types=1);

namespace App\Controller;

use App\Core\Controller;
use App\Core\Database;
use App\Models\User;
use App\Models\Counselor;
use App\Models\CounselingRequest;
use App\Models\Session;
use App\Models\Student;
use App\Models\Announcement;
use App\Models\AuditLog;
use App\Services\DatabaseBackupService;

class SuperadminController extends Controller
{
    private Database $db;
    private Counselor $counselorModel;
    private AuditLog $auditLog;
    private DatabaseBackupService $backupService;

    public function __construct()
    {
        // Guard: only logged-in superadmins (or admins) may access this
        if (empty($_SESSION['user_id'])) {
            header('Location: ' . BASE_PATH . '/auth/logout');
            exit;
        }

        $role = $_SESSION['user_role'] ?? '';
        if (!in_array($role, ['superadmin', 'admin'], true)) {
            $dest = ($role === 'counselor') ? (($_SESSION['user_dashboard_path'] ?? '') === 'headcounselor' ? 'headcounselor' : 'counselor') : 'student';
            header('Location: ' . BASE_PATH . '/' . $dest);
            exit;
        }

        $this->db = Database::getInstance();
        $this->counselorModel = new Counselor();
        $this->auditLog = new AuditLog();
        $this->backupService = new DatabaseBackupService();
    }

    // ------------------------------------------------------------------
    // GET /superadmin — Main Super Admin Portal
    // ------------------------------------------------------------------
    public function index(): void
    {
        $requestModel  = new CounselingRequest();
        $sessionModel  = new Session();
        $announcementModel = new Announcement();

        // ── 1. Counselor Directory & Workload ─────────────────────────
        $counselors = $this->counselorModel->all();
        foreach ($counselors as &$c) {
            $cId = (int)$c['id'];
            // Active assigned cases
            $activeCases = $this->db->fetchOne(
                "SELECT COUNT(*) AS total FROM counseling_requests WHERE counselor_id = ? AND status IN ('Approved', 'Pending')",
                [$cId]
            );
            $c['active_cases'] = (int)($activeCases['total'] ?? 0);

            // Completed sessions
            $completed = $this->db->fetchOne(
                "SELECT COUNT(*) AS total FROM sessions WHERE counselor_id = ? AND status = 'Completed'",
                [$cId]
            );
            $c['completed_sessions'] = (int)($completed['total'] ?? 0);
        }
        unset($c);

        // ── 2. Audit Logs & System Activity ───────────────────────────
        $auditLogs = $this->db->fetchAll("SELECT * FROM audit_logs ORDER BY id DESC LIMIT 250");
        $recentActivities = array_slice($auditLogs, 0, 15);

        // ── 3. Archive / Past Records ─────────────────────────────────
        $archivedRequests = $requestModel->getArchived();
        $archivedSessions = $requestModel->getArchivedSessions();
        $archivedAnnouncements = $announcementModel->all('Archived');

        // ── 4. Database Backups ───────────────────────────────────────
        $backups = $this->backupService->listBackups();

        // ── 5. System Statistics ──────────────────────────────────────
        $totalUsers      = (int)($this->db->fetchOne("SELECT COUNT(*) AS t FROM users")['t'] ?? 0);
        $totalCounselors  = count($counselors);
        $totalStudents   = (int)($this->db->fetchOne("SELECT COUNT(*) AS t FROM students")['t'] ?? 0);
        $totalRequests   = (int)($this->db->fetchOne("SELECT COUNT(*) AS t FROM counseling_requests")['t'] ?? 0);
        $totalSessions   = (int)($this->db->fetchOne("SELECT COUNT(*) AS t FROM sessions")['t'] ?? 0);
        $totalLogs       = (int)($this->db->fetchOne("SELECT COUNT(*) AS t FROM audit_logs")['t'] ?? 0);

        // DB Data Size
        $dbSizeRow = $this->db->fetchOne(
            "SELECT SUM(data_length + index_length) AS size 
             FROM information_schema.TABLES 
             WHERE table_schema = DATABASE()"
        );
        $dbSizeBytes = (int)($dbSizeRow['size'] ?? 0);
        $dbSizeFmt = $this->formatBytes($dbSizeBytes);

        $this->view('superadmin', [
            'counselors'             => $counselors,
            'auditLogs'              => $auditLogs,
            'recentActivities'       => $recentActivities,
            'archivedRequests'       => $archivedRequests,
            'archivedSessions'       => $archivedSessions,
            'archivedAnnouncements'  => $archivedAnnouncements,
            'backups'                => $backups,
            'totalUsers'             => $totalUsers,
            'totalCounselors'        => $totalCounselors,
            'totalStudents'          => $totalStudents,
            'totalRequests'          => $totalRequests,
            'totalSessions'          => $totalSessions,
            'totalLogs'              => $totalLogs,
            'dbSize'                 => $dbSizeFmt,
        ]);
    }

    // ------------------------------------------------------------------
    // POST /superadmin/addCounselor
    // ------------------------------------------------------------------
    public function addCounselor(): void
    {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
            return;
        }

        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? $_POST;

        $fname = trim($data['first_name'] ?? '');
        $lname = trim($data['last_name'] ?? '');
        $email = trim($data['email'] ?? '');
        $program = trim($data['assigned_program'] ?? '-');
        $specialization = trim($data['specialization'] ?? '-');
        if (!empty($data['assignments']) && is_array($data['assignments'])) {
            $formatted = Counselor::formatAssignments($data['assignments']);
            $program = $formatted['assigned_program'];
            $specialization = $formatted['specialization'];
        }
        $designation = trim($data['designation'] ?? 'Guidance Counselor');
        $canManageRequests = (int)($data['can_manage_requests'] ?? 1);

        if ($fname === '' || $lname === '' || $email === '') {
            echo json_encode(['ok' => false, 'error' => 'Please fill in first name, last name, and email.']);
            return;
        }

        $userModel = new User();
        if ($userModel->emailExists($email)) {
            echo json_encode(['ok' => false, 'error' => 'Email address is already in use by another user account.']);
            return;
        }

        try {
            $tempPassword = 'KLD@Counselor' . date('Y');
            $userId = $userModel->register($email, $tempPassword, 'counselor');

            // Automatically verify and activate counselor accounts created by Super Admin
            $this->db->query("UPDATE users SET is_verified = 1, is_active = 1, force_password_change = 1 WHERE id = ?", [$userId]);

            $this->db->query(
                "INSERT INTO counselors (user_id, first_name, last_name, designation, assigned_program, specialization, can_manage_requests)
                 VALUES (?, ?, ?, ?, ?, ?, ?)",
                [$userId, $fname, $lname, $designation, $program, $specialization, $canManageRequests]
            );

            $this->auditLog->log(
                (int)$_SESSION['user_id'],
                $_SESSION['user_name'] ?? 'Super Admin',
                'superadmin',
                "Created new counselor account for $fname $lname ($email) with default password."
            );

            echo json_encode([
                'ok' => true,
                'message' => "Counselor account created successfully! Temporary login password: $tempPassword",
                'temp_password' => $tempPassword
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
    }

    // ------------------------------------------------------------------
    // POST /superadmin/updateCounselor
    // ------------------------------------------------------------------
    public function updateCounselor(): void
    {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
            return;
        }

        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? $_POST;

        $cId = (int)($data['id'] ?? 0);
        $email = trim($data['email'] ?? '');
        $program = trim($data['assigned_program'] ?? '-');
        $designation = trim($data['designation'] ?? 'Guidance Counselor');
        $specialization = trim($data['specialization'] ?? '-');
        if (!empty($data['assignments']) && is_array($data['assignments'])) {
            $formatted = Counselor::formatAssignments($data['assignments']);
            $program = $formatted['assigned_program'];
            $specialization = $formatted['specialization'];
        }
        $availability = trim($data['availability'] ?? 'Mon–Fri (8:00 AM - 5:00 PM)');
        $canManageRequests = (int)($data['can_manage_requests'] ?? 1);

        if ($cId <= 0) {
            echo json_encode(['ok' => false, 'error' => 'Invalid counselor ID.']);
            return;
        }

        $counselor = $this->counselorModel->findById($cId);
        if (!$counselor) {
            echo json_encode(['ok' => false, 'error' => 'Counselor record not found.']);
            return;
        }

        try {
            if ($email !== '') {
                $existing = $this->db->fetchOne("SELECT id FROM users WHERE email = ? AND id != ?", [$email, $counselor['user_id']]);
                if ($existing) {
                    echo json_encode(['ok' => false, 'error' => 'This email is already taken by another account.']);
                    return;
                }
                $this->db->query("UPDATE users SET email = ? WHERE id = ?", [$email, $counselor['user_id']]);
            }

            $this->db->query(
                "UPDATE counselors SET 
                    assigned_program = ?, 
                    designation = ?, 
                    specialization = ?, 
                    availability = ?, 
                    can_manage_requests = ?
                 WHERE id = ?",
                [$program, $designation, $specialization, $availability, $canManageRequests, $cId]
            );

            $this->auditLog->log(
                (int)$_SESSION['user_id'],
                $_SESSION['user_name'] ?? 'Super Admin',
                'superadmin',
                "Updated counselor #$cId details ({$counselor['first_name']} {$counselor['last_name']}) - Programs: $program, Handled: $specialization"
            );

            echo json_encode(['ok' => true, 'message' => 'Counselor profile and permissions updated successfully.']);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
    }

    // ------------------------------------------------------------------
    // POST /superadmin/toggleRequestAuthority
    // ------------------------------------------------------------------
    public function toggleRequestAuthority(): void
    {
        header('Content-Type: application/json');
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? $_POST;

        $cId = (int)($data['id'] ?? 0);
        $newStatus = (int)($data['can_manage_requests'] ?? 0);

        if ($cId <= 0) {
            echo json_encode(['ok' => false, 'error' => 'Invalid counselor ID.']);
            return;
        }

        $counselor = $this->counselorModel->findById($cId);
        if (!$counselor) {
            echo json_encode(['ok' => false, 'error' => 'Counselor record not found.']);
            return;
        }

        $this->db->query("UPDATE counselors SET can_manage_requests = ? WHERE id = ?", [$newStatus, $cId]);

        $actionText = $newStatus === 1 ? 'Granted' : 'Revoked';
        $this->auditLog->log(
            (int)$_SESSION['user_id'],
            $_SESSION['user_name'] ?? 'Super Admin',
            'superadmin',
            "$actionText request form management authority for counselor {$counselor['first_name']} {$counselor['last_name']}"
        );

        echo json_encode([
            'ok' => true,
            'message' => "Request management authority successfully {$actionText} for {$counselor['first_name']} {$counselor['last_name']}."
        ]);
    }

    // ------------------------------------------------------------------
    // POST /superadmin/resetCounselorPassword
    // ------------------------------------------------------------------
    public function resetCounselorPassword(): void
    {
        header('Content-Type: application/json');
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? $_POST;

        $cId = (int)($data['id'] ?? 0);
        $counselor = $this->counselorModel->findById($cId);
        if (!$counselor) {
            echo json_encode(['ok' => false, 'error' => 'Counselor not found.']);
            return;
        }

        $tempPassword = 'KLD@Reset' . rand(1000, 9999);
        $hash = password_hash($tempPassword, PASSWORD_BCRYPT, ['cost' => 12]);

        $this->db->query(
            "UPDATE users SET password_hash = ?, force_password_change = 1 WHERE id = ?",
            [$hash, $counselor['user_id']]
        );

        $this->auditLog->log(
            (int)$_SESSION['user_id'],
            $_SESSION['user_name'] ?? 'Super Admin',
            'superadmin',
            "Reset credentials for counselor {$counselor['first_name']} {$counselor['last_name']} (User #{$counselor['user_id']})"
        );

        echo json_encode([
            'ok' => true,
            'message' => "Password reset successfully! New temporary password: $tempPassword",
            'temp_password' => $tempPassword
        ]);
    }

    // ------------------------------------------------------------------
    // POST /superadmin/deleteCounselor
    // ------------------------------------------------------------------
    public function deleteCounselor(): void
    {
        header('Content-Type: application/json');
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? $_POST;

        $cId = (int)($data['id'] ?? 0);
        $counselor = $this->counselorModel->findById($cId);
        if (!$counselor) {
            echo json_encode(['ok' => false, 'error' => 'Counselor not found.']);
            return;
        }

        $userId = (int)$counselor['user_id'];
        $cName = $counselor['first_name'] . ' ' . $counselor['last_name'];

        $this->db->query("DELETE FROM counselors WHERE id = ?", [$cId]);
        if ($userId > 0) {
            $this->db->query("DELETE FROM users WHERE id = ?", [$userId]);
        }

        $this->auditLog->log(
            (int)$_SESSION['user_id'],
            $_SESSION['user_name'] ?? 'Super Admin',
            'superadmin',
            "Permanently deleted counselor account: $cName (Counselor #$cId)"
        );

        echo json_encode(['ok' => true, 'message' => "Counselor account $cName has been deleted."]);
    }

    // ------------------------------------------------------------------
    // Database Backup & Restore Endpoints
    // ------------------------------------------------------------------

    public function createBackup(): void
    {
        header('Content-Type: application/json');
        try {
            $raw = file_get_contents('php://input');
            $data = json_decode($raw, true) ?? $_POST;
            $label = trim($data['label'] ?? 'manual');

            $result = $this->backupService->createBackup($label);

            $this->auditLog->log(
                (int)$_SESSION['user_id'],
                $_SESSION['user_name'] ?? 'Super Admin',
                'superadmin',
                "Created database backup snapshot: {$result['filename']} ({$result['size_fmt']})"
            );

            echo json_encode(['ok' => true, 'backup' => $result, 'message' => 'Database backup snapshot created successfully.']);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Backup failed: ' . $e->getMessage()]);
        }
    }

    public function downloadBackup(): void
    {
        $filename = trim($_GET['file'] ?? '');
        $path = $this->backupService->getBackupPath($filename);

        if (!$path || !file_exists($path)) {
            http_response_code(404);
            echo "Backup file not found.";
            return;
        }

        $this->auditLog->log(
            (int)$_SESSION['user_id'],
            $_SESSION['user_name'] ?? 'Super Admin',
            'superadmin',
            "Downloaded database backup file: $filename"
        );

        header('Content-Description: File Transfer');
        header('Content-Type: application/sql');
        header('Content-Disposition: attachment; filename="' . basename($path) . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($path));
        readfile($path);
        exit;
    }

    public function restoreBackup(): void
    {
        header('Content-Type: application/json');
        try {
            $raw = file_get_contents('php://input');
            $data = json_decode($raw, true) ?? $_POST;
            $filename = trim($data['filename'] ?? '');

            if (!$filename) {
                echo json_encode(['ok' => false, 'error' => 'Missing backup filename.']);
                return;
            }

            $this->backupService->restoreBackup($filename);

            $this->auditLog->log(
                (int)$_SESSION['user_id'],
                $_SESSION['user_name'] ?? 'Super Admin',
                'superadmin',
                "Restored system database from backup snapshot: $filename"
            );

            echo json_encode(['ok' => true, 'message' => "Database restored successfully from $filename."]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Restore failed: ' . $e->getMessage()]);
        }
    }

    public function deleteBackup(): void
    {
        header('Content-Type: application/json');
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? $_POST;
        $filename = trim($data['filename'] ?? '');

        if (!$filename) {
            echo json_encode(['ok' => false, 'error' => 'Missing backup filename.']);
            return;
        }

        $deleted = $this->backupService->deleteBackup($filename);
        if ($deleted) {
            $this->auditLog->log(
                (int)$_SESSION['user_id'],
                $_SESSION['user_name'] ?? 'Super Admin',
                'superadmin',
                "Deleted database backup snapshot: $filename"
            );
            echo json_encode(['ok' => true, 'message' => "Backup file $filename deleted."]);
        } else {
            echo json_encode(['ok' => false, 'error' => 'Could not delete backup file or file not found.']);
        }
    }

    // ------------------------------------------------------------------
    // Past Records / Archive Endpoints
    // ------------------------------------------------------------------

    public function restoreArchivedRequest(): void
    {
        header('Content-Type: application/json');
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? $_POST;
        $id = (int)($data['request_id'] ?? 0);

        if ($id <= 0) {
            echo json_encode(['ok' => false, 'error' => 'Missing request ID.']);
            return;
        }

        $this->db->query("UPDATE counseling_requests SET status = 'Pending', is_archived = 0 WHERE id = ?", [$id]);

        $this->auditLog->log(
            (int)$_SESSION['user_id'],
            $_SESSION['user_name'] ?? 'Super Admin',
            'superadmin',
            "Restored counseling request #$id from system archive"
        );

        echo json_encode(['ok' => true, 'message' => "Request #$id restored successfully."]);
    }

    public function deleteArchivedRequest(): void
    {
        header('Content-Type: application/json');
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? $_POST;
        $id = (int)($data['request_id'] ?? 0);

        if ($id <= 0) {
            echo json_encode(['ok' => false, 'error' => 'Missing request ID.']);
            return;
        }

        $this->db->query("DELETE FROM counseling_requests WHERE id = ?", [$id]);

        $this->auditLog->log(
            (int)$_SESSION['user_id'],
            $_SESSION['user_name'] ?? 'Super Admin',
            'superadmin',
            "Permanently purged archived counseling request #$id"
        );

        echo json_encode(['ok' => true, 'message' => "Request #$id permanently purged."]);
    }

    public function restoreArchivedSession(): void
    {
        header('Content-Type: application/json');
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? $_POST;
        $id = (int)($data['session_id'] ?? 0);

        if ($id <= 0) {
            echo json_encode(['ok' => false, 'error' => 'Missing session ID.']);
            return;
        }

        $this->db->query("UPDATE sessions SET status = 'Completed', is_archived = 0 WHERE id = ?", [$id]);

        $this->auditLog->log(
            (int)$_SESSION['user_id'],
            $_SESSION['user_name'] ?? 'Super Admin',
            'superadmin',
            "Restored session record #$id from archive"
        );

        echo json_encode(['ok' => true, 'message' => "Session record #$id restored."]);
    }

    public function restoreAnnouncement(): void
    {
        header('Content-Type: application/json');
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? $_POST;
        $id = (int)($data['id'] ?? 0);

        if ($id <= 0) {
            echo json_encode(['ok' => false, 'error' => 'Missing announcement ID.']);
            return;
        }

        $this->db->query("UPDATE announcements SET status = 'Published' WHERE id = ?", [$id]);

        $this->auditLog->log(
            (int)$_SESSION['user_id'],
            $_SESSION['user_name'] ?? 'Super Admin',
            'superadmin',
            "Restored archived announcement #$id to Published"
        );

        echo json_encode(['ok' => true, 'message' => 'Announcement restored to active notices.']);
    }

    // ------------------------------------------------------------------
    // Audit Log Management Endpoints
    // ------------------------------------------------------------------

    public function clearAuditLogs(): void
    {
        header('Content-Type: application/json');
        $this->db->query("TRUNCATE TABLE audit_logs");

        $this->auditLog->log(
            (int)$_SESSION['user_id'],
            $_SESSION['user_name'] ?? 'Super Admin',
            'superadmin',
            "Cleared system audit log history."
        );

        echo json_encode(['ok' => true, 'message' => 'Audit logs have been cleared.']);
    }

    public function exportAuditLogs(): void
    {
        $logs = $this->db->fetchAll("SELECT * FROM audit_logs ORDER BY id DESC");

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="audit_logs_' . date('Y-m-d_His') . '.csv"');

        $output = fopen('php://output', 'w');
        fputcsv($output, ['Log ID', 'Actor ID', 'Actor Name', 'Role', 'Action Description', 'IP Address', 'Timestamp']);

        foreach ($logs as $l) {
            fputcsv($output, [
                $l['id'],
                $l['actor_id'],
                $l['actor_name'],
                $l['role'],
                $l['action'],
                $l['ip_address'],
                $l['created_at']
            ]);
        }
        fclose($output);
        exit;
    }

    private function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));
        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}
