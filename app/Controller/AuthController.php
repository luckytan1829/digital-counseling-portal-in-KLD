<?php
declare(strict_types=1);

namespace App\Controller;

use App\Core\Controller;
use App\Models\User;
use App\Models\Student;
use App\Models\AuditLog;

class AuthController extends Controller
{
    private User    $userModel;
    private Student $studentModel;

    public function __construct()
    {
        $this->userModel    = new User();
        $this->studentModel = new Student();
    }

    // ------------------------------------------------------------------
    // POST /auth/login
    // ------------------------------------------------------------------
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectHome();
            return;
        }

        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            $this->flashAndRedirect('error', 'Please enter your email and password.');
            return;
        }

        $user = $this->userModel->findByEmail($email);

        if ($user === null || !password_verify($password, $user['password_hash'])) {
            $this->flashAndRedirect('error', 'Invalid email or password. Please try again.');
            return;
        }

        if (empty($user['is_verified']) || (int)$user['is_verified'] !== 1) {
            $this->flashAndRedirect('error', 'Your account is not verified yet. Please complete email OTP verification before logging in.');
            return;
        }

        if (empty($user['is_active']) || (int)$user['is_active'] !== 1) {
            $this->flashAndRedirect('error', 'Your account has been deactivated. Please contact the administrator.');
            return;
        }

        // Store auth data in session
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_email']= $user['email'];

        // Resolve display name for counselors
        if ($user['role'] === 'counselor') {
            $counselorModel = new \App\Models\Counselor();
            $counselor = $counselorModel->findByUserId((int)$user['id']);
            $_SESSION['user_name'] = $counselor
                ? trim(($counselor['first_name'] ?? '') . ' ' . ($counselor['last_name'] ?? ''))
                : ($user['email'] ?? 'User');
        } else {
            $_SESSION['user_name'] = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''))
                                     ?: ($user['email'] ?? 'User');
        }

        // Check if force password change is required
        if (!empty($user['force_password_change'])) {
            $_SESSION['force_password_change'] = true;
            header('Location: ' . BASE_PATH . '/counselor/forceChangePassword');
            exit;
        }

        // Redirect based on role and designation
        if ($user['role'] === 'superadmin' || $user['role'] === 'admin') {
            $_SESSION['user_dashboard_path'] = 'superadmin';
            $_SESSION['user_name'] = 'Super Administrator';
            $auditLog = new AuditLog();
            $auditLog->log((int)$user['id'], $_SESSION['user_name'], 'superadmin', 'Super Admin logged into administration portal');
            header('Location: ' . BASE_PATH . '/superadmin');
            exit;
        } elseif ($user['role'] === 'counselor') {
            if (isset($counselor) && ($counselor['designation'] ?? '') === 'Head Guidance Counselor') {
                $_SESSION['user_dashboard_path'] = 'headcounselor';
                // Audit log
                $auditLog = new AuditLog();
                $auditLog->log((int)$user['id'], $_SESSION['user_name'], 'counselor', 'Head Counselor logged into dashboard');
                header('Location: ' . BASE_PATH . '/headcounselor');
            } else {
                $_SESSION['user_dashboard_path'] = 'counselor';
                // Audit log
                $auditLog = new AuditLog();
                $auditLog->log((int)$user['id'], $_SESSION['user_name'], 'counselor', 'Counselor logged into dashboard');
                header('Location: ' . BASE_PATH . '/counselor');
            }
        } else {
            $_SESSION['user_dashboard_path'] = 'student';
            // Audit log
            $auditLog = new AuditLog();
            $auditLog->log((int)$user['id'], $_SESSION['user_name'], 'student', 'Student logged into portal');
            header('Location: ' . BASE_PATH . '/student');
        }
        exit;
    }

    // ------------------------------------------------------------------
    // POST /auth/register  (Step 1 — store registration, send OTP)
    // ------------------------------------------------------------------
    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectHome();
            return;
        }

        $fname    = trim($_POST['first_name'] ?? '');
        $lname    = trim($_POST['last_name']  ?? '');
        $email    = strtolower(trim($_POST['email']    ?? ''));
        $password = $_POST['password']  ?? '';
        $confirm  = $_POST['password2'] ?? '';

        // Validate
        if (!$fname || !$lname || !$email || !$password) {
            $this->flashAndRedirect('error', 'All fields are required.');
            return;
        }
        if (!str_ends_with($email, '@kld.edu.ph')) {
            $this->flashAndRedirect('error', 'Please use a valid KLD school email (@kld.edu.ph).');
            return;
        }
        if (strlen($password) < 8) {
            $this->flashAndRedirect('error', 'Password must be at least 8 characters.');
            return;
        }
        if ($password !== $confirm) {
            $this->flashAndRedirect('error', 'Passwords do not match.');
            return;
        }

        $existing = $this->userModel->findByEmail($email);
        if ($existing !== null && !empty($existing['is_verified']) && (int)$existing['is_verified'] === 1) {
            $this->flashAndRedirect('error', 'An account with that email already exists. Please log in.');
            return;
        }

        // Store pending registration in session for the OTP step
        $_SESSION['pending_reg'] = [
            'email'      => $email,
            'password'   => $password,
            'first_name' => $fname,
            'last_name'  => $lname,
        ];

        // Generate and send OTP
        $otp = $this->userModel->createOtp($email, 'register');

        try {
            $mailer = new \App\Services\EmailService();
            $mailer->sendRegistrationOtp($email, "$fname $lname", $otp);
        } catch (\Throwable $e) {
            error_log('Auth register email error: ' . $e->getMessage());
        }

        $this->flashAndRedirect('otp_sent', $otp);
    }

    // ------------------------------------------------------------------
    // POST /auth/verifyotp  (Step 2 — confirm OTP, mark account verified)
    // ------------------------------------------------------------------
    public function verifyotp(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectHome();
            return;
        }

        $code = trim($_POST['otp'] ?? '');
        $pending = $_SESSION['pending_reg'] ?? null;

        if (!$pending || empty($pending['email']) || $code === '') {
            $this->flashAndRedirect('error', 'Invalid session. Please register again.');
            return;
        }

        $existing = $this->userModel->findByEmail($pending['email']);
        if ($existing !== null && !empty($existing['is_verified']) && (int)$existing['is_verified'] === 1) {
            unset($_SESSION['pending_reg']);
            $this->flashAndRedirect('success', 'Account created successfully. You can now log in.');
            return;
        }

        if (!$this->userModel->verifyOtp($pending['email'], $code, 'register')) {
            $this->flashAndRedirect('error', 'Incorrect or expired OTP. Please try again.');
            return;
        }

        $db = \App\Core\Database::getInstance();
        $pdo = $db->getPdo();
        $pdo->beginTransaction();

        try {
            if ($existing !== null) {
                $userId = (int) $existing['id'];
                $hash = password_hash($pending['password'], PASSWORD_BCRYPT, ['cost' => 12]);
                $db->query("UPDATE users SET password_hash = ?, is_verified = 1, is_active = 1 WHERE id = ?", [$hash, $userId]);
            } else {
                $userId = $this->userModel->register($pending['email'], $pending['password'], 'student');
                $this->userModel->markVerified($userId);
            }

            $student = $this->studentModel->findByUserId($userId);
            if (!$student) {
                $this->studentModel->create(
                    $userId,
                    null,
                    $pending['first_name'],
                    $pending['last_name']
                );
            } else {
                $this->studentModel->update((int)$student['id'], [
                    'first_name' => $pending['first_name'],
                    'last_name'  => $pending['last_name']
                ]);
            }

            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('Auth verifyotp error: ' . $e->getMessage());
            $this->flashAndRedirect('error', 'Account creation failed. Please try again.');
            return;
        }

        // Audit log — student account created
        (new AuditLog())->log(
            $userId,
            trim($pending['first_name'] . ' ' . $pending['last_name']),
            'student',
            'Student account registered and verified via OTP (' . $pending['email'] . ')'
        );

        unset($_SESSION['pending_reg']);

        $this->flashAndRedirect('success', 'Account created successfully. You can now log in.');
        return;
    }

    // ------------------------------------------------------------------
    // POST /auth/resendotp
    // ------------------------------------------------------------------
    public function resendotp(): void
    {
        $pending = $_SESSION['pending_reg'] ?? null;
        if (!$pending) {
            $this->flashAndRedirect('error', 'Session expired. Please register again.');
            return;
        }

        $otp = $this->userModel->createOtp($pending['email'], 'register');
        $this->flashAndRedirect('otp_sent', $otp);
    }

    // ------------------------------------------------------------------
    // POST /auth/resetrequest  (Password reset — Step 1)
    // ------------------------------------------------------------------
    public function resetrequest(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectHome();
            return;
        }

        $email = strtolower(trim($_POST['email'] ?? ''));
        if (!$email) {
            $this->flashAndRedirect('error', 'Please enter your email.');
            return;
        }

        // Create OTP regardless (don't leak whether email exists)
        if ($this->userModel->emailExists($email)) {
            $otp = $this->userModel->createOtp($email, 'reset');
            $_SESSION['pending_reset'] = ['email' => $email];
            // In production: email the OTP. For now flash it.
            $this->flashAndRedirect('reset_otp_sent', $otp);
        } else {
            $this->flashAndRedirect('reset_otp_sent', '');
        }
    }

    // ------------------------------------------------------------------
    // POST /auth/resetverify  (Password reset — Step 2 verify OTP)
    // ------------------------------------------------------------------
    public function resetverify(): void
    {
        $email = $_SESSION['pending_reset']['email'] ?? '';
        $code  = trim($_POST['otp'] ?? '');

        if (!$email || !$code) {
            $this->flashAndRedirect('error', 'Invalid session.');
            return;
        }

        if (!$this->userModel->verifyOtp($email, $code, 'reset')) {
            $this->flashAndRedirect('error', 'Incorrect or expired OTP.');
            return;
        }

        $_SESSION['pending_reset']['verified'] = true;
        $this->flashAndRedirect('reset_verified', '');
    }

    // ------------------------------------------------------------------
    // POST /auth/resetpassword  (Password reset — Step 3 set new password)
    // ------------------------------------------------------------------
    public function resetpassword(): void
    {
        $email    = $_SESSION['pending_reset']['email']    ?? '';
        $verified = $_SESSION['pending_reset']['verified'] ?? false;
        $password = $_POST['password']  ?? '';
        $confirm  = $_POST['password2'] ?? '';

        if (!$email || !$verified) {
            $this->flashAndRedirect('error', 'Invalid session.');
            return;
        }
        if (strlen($password) < 8) {
            $this->flashAndRedirect('error', 'Password must be at least 8 characters.');
            return;
        }
        if ($password !== $confirm) {
            $this->flashAndRedirect('error', 'Passwords do not match.');
            return;
        }

        $this->userModel->resetPassword($email, $password);
        unset($_SESSION['pending_reset']);
        $this->flashAndRedirect('reset_done', '');
    }

    // ------------------------------------------------------------------
    // GET /auth/logout
    // ------------------------------------------------------------------
    public function logout(): void
    {
        // Capture session data before destroying it
        $userId   = (int) ($_SESSION['user_id']   ?? 0);
        $userName = $_SESSION['user_name']  ?? 'Unknown';
        $role     = $_SESSION['user_role']  ?? 'unknown';

        if ($userId) {
            $auditRole = in_array($role, ['superadmin', 'admin'], true) ? 'superadmin' : (($role === 'student') ? 'student' : 'counselor');
            $label     = in_array($role, ['superadmin', 'admin'], true) ? 'Super Admin' : (($role === 'student') ? 'Student' : 'Counselor');
            (new AuditLog())->log($userId, $userName, $auditRole, $label . ' logged out');
        }

        $_SESSION = [];
        if (session_id() !== '' || isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 3600, '/');
        }
        session_destroy();
        header('Location: ' . BASE_PATH . '/');
        exit;
    }

    // ------------------------------------------------------------------
    // Helpers
    // ------------------------------------------------------------------

    private function flashAndRedirect(string $key, string $value): void
    {
        $_SESSION['flash'] = [$key => $value];
        header('Location: ' . BASE_PATH . '/');
        exit;
    }

    private function redirectHome(): void
    {
        header('Location: ' . BASE_PATH . '/');
        exit;
    }
}
