<?php
declare(strict_types=1);

namespace App\Controller;

use App\Core\Controller;
use App\Models\User;
use App\Models\Student;
use App\Services\EmailService;

/**
 * ApiController — JSON endpoints for login, registration (with real email OTP), and password reset.
 */
class ApiController extends Controller
{
    private function json(array $data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    private function requirePost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['ok' => false, 'error' => 'Method not allowed'], 405);
        }
    }

    private function body(): array
    {
        $raw = file_get_contents('php://input');
        return json_decode($raw, true) ?? $_POST;
    }

    // ------------------------------------------------------------------
    // POST /api/login
    // ------------------------------------------------------------------
    public function login(): void
    {
        $this->requirePost();
        $body     = $this->body();
        $email    = strtolower(trim($body['email']    ?? ''));
        $password = $body['password'] ?? '';

        if (!$email || !$password) {
            $this->json(['ok' => false, 'error' => 'Email and password are required.']);
            return;
        }

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if ($user === null || !password_verify($password, $user['password_hash'])) {
            $this->json(['ok' => false, 'error' => 'Invalid email or password. Please try again.']);
            return;
        }

        if (empty($user['is_verified']) || (int)$user['is_verified'] !== 1) {
            $this->json([
                'ok' => false,
                'error' => 'Your account is not verified yet. Please complete email OTP verification before logging in.',
                'unverified' => true
            ]);
            return;
        }

        if (empty($user['is_active']) || (int)$user['is_active'] !== 1) {
            $this->json(['ok' => false, 'error' => 'Your account has been deactivated. Please contact the administrator.']);
            return;
        }

        $_SESSION['user_id']    = $user['id'];
        $_SESSION['user_role']  = $user['role'];
        $_SESSION['user_email'] = $user['email'];

        // Resolve display name — check counselors table for counselor role
        $displayName = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''));
        if (!$displayName && $user['role'] === 'counselor') {
            $counselor = (new \App\Models\Counselor())->findByUserId((int)$user['id']);
            if ($counselor) {
                $displayName = trim(($counselor['first_name'] ?? '') . ' ' . ($counselor['last_name'] ?? ''));
            }
        }
        $_SESSION['user_name'] = $displayName ?: ($user['email'] ?? 'User');

        // Check if force password change is required
        if (!empty($user['force_password_change'])) {
            $_SESSION['force_password_change'] = true;
            $this->json([
                'ok' => true,
                'role' => $user['role'],
                'redirect' => BASE_PATH . '/counselor/forceChangePassword',
                'force_password_change' => true
            ]);
            return;
        }

        $redirect = BASE_PATH . '/' . $user['role'];
        if ($user['role'] === 'counselor') {
            $counselor = (new \App\Models\Counselor())->findByUserId((int)$user['id']);
            if ($counselor && ($counselor['designation'] ?? '') === 'Head Guidance Counselor') {
                $_SESSION['user_dashboard_path'] = 'headcounselor';
                $redirect = BASE_PATH . '/headcounselor';
            } else {
                $_SESSION['user_dashboard_path'] = 'counselor';
                $redirect = BASE_PATH . '/counselor';
            }
        } else {
            $_SESSION['user_dashboard_path'] = 'student';
            $redirect = BASE_PATH . '/student';
        }

        $this->json(['ok' => true, 'role' => $user['role'], 'redirect' => $redirect]);
    }

    // ------------------------------------------------------------------
    // POST /api/register  — Step 1: validate + send OTP (no verified user created yet)
    // ------------------------------------------------------------------
    public function register(): void
    {
        $this->requirePost();
        $body     = $this->body();
        $fname    = trim($body['first_name'] ?? '');
        $lname    = trim($body['last_name']  ?? '');
        $email    = strtolower(trim($body['email']    ?? ''));
        $password = $body['password']  ?? '';
        $confirm  = $body['password2'] ?? '';

        if (!$fname || !$lname || !$email || !$password) {
            $this->json(['ok' => false, 'error' => 'All fields are required.']);
            return;
        }
        if (!str_ends_with($email, '@kld.edu.ph')) {
            $this->json(['ok' => false, 'error' => 'Please use your KLD school email (@kld.edu.ph).']);
            return;
        }
        if (strlen($password) < 8) {
            $this->json(['ok' => false, 'error' => 'Password must be at least 8 characters.']);
            return;
        }
        if (!preg_match('/[A-Z]/', $password)) {
            $this->json(['ok' => false, 'error' => 'Password must contain at least one uppercase letter.']);
            return;
        }
        if (!preg_match('/[0-9]/', $password)) {
            $this->json(['ok' => false, 'error' => 'Password must contain at least one number.']);
            return;
        }
        if (!preg_match('/[^A-Za-z0-9]/', $password)) {
            $this->json(['ok' => false, 'error' => 'Password must contain at least one special character (e.g. @, #, !).']);
            return;
        }
        if ($password !== $confirm) {
            $this->json(['ok' => false, 'error' => 'Passwords do not match.']);
            return;
        }

        $userModel = new User();
        $existing = $userModel->findByEmail($email);
        if ($existing !== null && !empty($existing['is_verified']) && (int)$existing['is_verified'] === 1) {
            $this->json(['ok' => false, 'error' => 'An account with that email already exists. Please log in.']);
            return;
        }

        // Store registration data in session — account is NOT verified yet
        $_SESSION['pending_reg'] = [
            'email'      => $email,
            'password'   => $password,   // temporary plain text stored server-side in session
            'first_name' => $fname,
            'last_name'  => $lname,
        ];

        $otp = $userModel->createOtp($email, 'register');

        // Send OTP email
        try {
            $mailer = new EmailService();
            $sent = $mailer->sendRegistrationOtp($email, "$fname $lname", $otp);
        } catch (\Throwable $e) {
            error_log('Email send failed: ' . $e->getMessage());
            $sent = false;
        }

        $response = ['ok' => true, 'email' => $email, 'email_sent' => $sent];
        if (!$sent) {
            $response['otp_dev'] = $otp;
            $response['notice']  = 'Email could not be sent. Use this dev OTP: ' . $otp;
        }

        $this->json($response);
    }

    // ------------------------------------------------------------------
    // POST /api/verifyotp  — Step 2: verify OTP then mark account verified
    // ------------------------------------------------------------------
    public function verifyotp(): void
    {
        $this->requirePost();
        $body    = $this->body();
        $code    = trim($body['otp'] ?? '');
        $pending = $_SESSION['pending_reg'] ?? null;

        if (!$pending || empty($pending['email']) || $code === '') {
            $this->json(['ok' => false, 'error' => 'Session expired or invalid. Please register again.']);
            return;
        }

        $userModel = new User();
        $existing = $userModel->findByEmail($pending['email']);

        // Prevent duplicate account creation if already verified
        if ($existing !== null && !empty($existing['is_verified']) && (int)$existing['is_verified'] === 1) {
            unset($_SESSION['pending_reg']);
            $this->json([
                'ok'      => true,
                'message' => 'Account created successfully. You can now log in.',
                'email'   => $pending['email']
            ]);
            return;
        }

        // Validate OTP
        if (!$userModel->verifyOtp($pending['email'], $code, 'register')) {
            $this->json(['ok' => false, 'error' => 'Incorrect or expired OTP. Please try again.']);
            return;
        }

        // OTP verified — create / activate user & student records atomically
        $db = \App\Core\Database::getInstance();
        $pdo = $db->getPdo();
        $pdo->beginTransaction();

        try {
            if ($existing !== null) {
                $userId = (int) $existing['id'];
                $hash = password_hash($pending['password'], PASSWORD_BCRYPT, ['cost' => 12]);
                $db->query("UPDATE users SET password_hash = ?, is_verified = 1, is_active = 1 WHERE id = ?", [$hash, $userId]);
            } else {
                $userId = $userModel->register($pending['email'], $pending['password'], 'student');
                $userModel->markVerified($userId);
            }

            $studentModel = new Student();
            $student = $studentModel->findByUserId($userId);
            if (!$student) {
                $studentModel->create($userId, null, $pending['first_name'], $pending['last_name']);
            } else {
                $studentModel->update((int)$student['id'], [
                    'first_name' => $pending['first_name'],
                    'last_name'  => $pending['last_name']
                ]);
            }

            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('Registration OTP verification error: ' . $e->getMessage());
            $this->json(['ok' => false, 'error' => 'An error occurred while creating your account. Please try again.']);
            return;
        }

        // Audit log after successful commit
        (new \App\Models\AuditLog())->log(
            $userId,
            trim($pending['first_name'] . ' ' . $pending['last_name']),
            'student',
            'Student account registered and verified via OTP (' . $pending['email'] . ')'
        );

        $email = $pending['email'];
        unset($_SESSION['pending_reg']);

        $this->json([
            'ok'      => true,
            'message' => 'Account created successfully. You can now log in.',
            'email'   => $email
        ]);
    }

    // ------------------------------------------------------------------
    // POST /api/resendotp
    // ------------------------------------------------------------------
    public function resendotp(): void
    {
        $pending = $_SESSION['pending_reg'] ?? null;
        if (!$pending || empty($pending['email'])) {
            $this->json(['ok' => false, 'error' => 'Session expired. Please register again.']);
            return;
        }

        $userModel = new User();
        $otp = $userModel->createOtp($pending['email'], 'register');

        $sent = false;
        try {
            $mailer = new EmailService();
            $sent = $mailer->sendRegistrationOtp(
                $pending['email'],
                $pending['first_name'] . ' ' . $pending['last_name'],
                $otp
            );
        } catch (\Throwable $e) {
            error_log('Resend OTP email failed: ' . $e->getMessage());
        }

        $response = ['ok' => true, 'email_sent' => $sent];
        if (!$sent) {
            $response['otp_dev'] = $otp;
        }
        $this->json($response);
    }

    // ------------------------------------------------------------------
    // POST /api/resetrequest
    // ------------------------------------------------------------------
    public function resetrequest(): void
    {
        $this->requirePost();
        $body  = $this->body();
        $email = strtolower(trim($body['email'] ?? ''));

        if (!$email) {
            $this->json(['ok' => false, 'error' => 'Please enter your email.']);
            return;
        }

        $userModel = new User();
        $sent = false;
        if ($userModel->emailExists($email)) {
            $otp = $userModel->createOtp($email, 'reset');
            $_SESSION['pending_reset'] = ['email' => $email];

            try {
                $mailer = new EmailService();
                $sent = $mailer->sendPasswordResetOtp($email, $otp);
            } catch (\Throwable $e) {
                error_log('Reset OTP email failed: ' . $e->getMessage());
            }

            $response = ['ok' => true, 'email_sent' => $sent];
            if (!$sent) {
                $response['otp_dev'] = $otp;
            }
            $this->json($response);
        } else {
            // Don't leak that email doesn't exist
            $this->json(['ok' => true, 'email_sent' => true]);
        }
    }

    // ------------------------------------------------------------------
    // POST /api/resetverify
    // ------------------------------------------------------------------
    public function resetverify(): void
    {
        $this->requirePost();
        $body  = $this->body();
        $code  = trim($body['otp'] ?? '');
        $email = $_SESSION['pending_reset']['email'] ?? '';

        if (!$email || !$code) {
            $this->json(['ok' => false, 'error' => 'Invalid session.']);
            return;
        }

        $userModel = new User();
        if (!$userModel->verifyOtp($email, $code, 'reset')) {
            $this->json(['ok' => false, 'error' => 'Incorrect or expired OTP.']);
            return;
        }

        $_SESSION['pending_reset']['verified'] = true;
        $this->json(['ok' => true]);
    }

    // ------------------------------------------------------------------
    // POST /api/resetpassword
    // ------------------------------------------------------------------
    public function resetpassword(): void
    {
        $this->requirePost();
        $body     = $this->body();
        $password = $body['password']  ?? '';
        $confirm  = $body['password2'] ?? '';
        $email    = $_SESSION['pending_reset']['email']    ?? '';
        $verified = $_SESSION['pending_reset']['verified'] ?? false;

        if (!$email || !$verified) {
            $this->json(['ok' => false, 'error' => 'Invalid session.']);
            return;
        }
        if (strlen($password) < 8) {
            $this->json(['ok' => false, 'error' => 'Password must be at least 8 characters.']);
            return;
        }
        if ($password !== $confirm) {
            $this->json(['ok' => false, 'error' => 'Passwords do not match.']);
            return;
        }

        $userModel = new User();
        $userModel->resetPassword($email, $password);
        unset($_SESSION['pending_reset']);

        $this->json(['ok' => true]);
    }

    // ------------------------------------------------------------------
    // POST /api/contact  — Contact Us form submission
    // ------------------------------------------------------------------
    public function contact(): void
    {
        $this->requirePost();
        $body    = $this->body();
        $name    = trim($body['name']    ?? '');
        $email   = trim($body['email']   ?? '');
        $message = trim($body['message'] ?? '');

        if (!$name || !$email || !$message) {
            $this->json(['ok' => false, 'error' => 'All fields are required.']);
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->json(['ok' => false, 'error' => 'Please enter a valid email address.']);
            return;
        }

        try {
            $mailer = new EmailService();
            $sent   = $mailer->sendContactMessage($name, $email, $message);
        } catch (\Throwable $e) {
            error_log('Contact form email failed: ' . $e->getMessage());
            $sent = false;
        }

        if ($sent) {
            $this->json(['ok' => true]);
        } else {
            $this->json(['ok' => false, 'error' => 'Message could not be sent. Please try again later.']);
        }
    }
}
