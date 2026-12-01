<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/**
 * User model – handles registration, login, OTP, and password reset.
 * Passwords are stored as bcrypt hashes using PHP's password_hash() / password_verify().
 */
class User
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // ------------------------------------------------------------------
    // Registration
    // ------------------------------------------------------------------

    /**
     * Create a new user account.
     * Password is hashed with bcrypt (PASSWORD_BCRYPT, cost 12).
     *
     * @return int  The new user's ID.
     */
    public function register(string $email, string $plainPassword, string $role = 'student'): int
    {
        $hash = password_hash($plainPassword, PASSWORD_BCRYPT, ['cost' => 12]);

        $this->db->query(
            "INSERT INTO users (email, password_hash, role) VALUES (?, ?, ?)",
            [$email, $hash, $role]
        );

        return (int) $this->db->lastInsertId();
    }

    // ------------------------------------------------------------------
    // Login / Authentication
    // ------------------------------------------------------------------

    /**
     * Attempt login. Returns the user row on success, null on failure.
     */
    public function attempt(string $email, string $plainPassword): ?array
    {
        $user = $this->findByEmail($email);

        if ($user === null) {
            return null;
        }

        if (!$user['is_verified']) {
            return null; // account not yet email-verified
        }

        if (!password_verify($plainPassword, $user['password_hash'])) {
            return null;
        }

        // Rehash if bcrypt cost or algorithm has changed.
        if (password_needs_rehash($user['password_hash'], PASSWORD_BCRYPT, ['cost' => 12])) {
            $this->updatePasswordHash($user['id'], $plainPassword);
        }

        return $user;
    }

    // ------------------------------------------------------------------
    // Finders
    // ------------------------------------------------------------------

    public function findById(int $id): ?array
    {
        return $this->db->fetchOne("SELECT * FROM users WHERE id = ?", [$id]);
    }

    public function findByEmail(string $email): ?array
    {
        return $this->db->fetchOne(
            "SELECT u.*, s.first_name, s.last_name
             FROM users u
             LEFT JOIN students s ON s.user_id = u.id
             WHERE u.email = ?",
            [$email]
        );
    }

    public function emailExists(string $email): bool
    {
        return $this->findByEmail($email) !== null;
    }

    // ------------------------------------------------------------------
    // OTP
    // ------------------------------------------------------------------

    /**
     * Generate and store a 6-digit OTP valid for 15 minutes.
     */
    public function createOtp(string $email, string $type): string
    {
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Invalidate any previous unused OTPs for this email+type
        $this->db->query(
            "UPDATE otp_codes SET used = 1 WHERE email = ? AND type = ? AND used = 0",
            [$email, $type]
        );

        // Use MySQL's NOW() to avoid PHP ↔ MySQL timezone mismatch
        $this->db->query(
            "INSERT INTO otp_codes (email, code, type, expires_at)
             VALUES (?, ?, ?, DATE_ADD(NOW(), INTERVAL 15 MINUTE))",
            [$email, $code, $type]
        );

        return $code;
    }

    /**
     * Verify an OTP code. Marks it as used on success.
     */
    public function verifyOtp(string $email, string $code, string $type): bool
    {
        $row = $this->db->fetchOne(
            "SELECT id FROM otp_codes
             WHERE email = ? AND code = ? AND type = ? AND used = 0
               AND expires_at > NOW()
             ORDER BY id DESC LIMIT 1",
            [$email, $code, $type]
        );

        if ($row === null) {
            return false;
        }

        $this->db->query("UPDATE otp_codes SET used = 1 WHERE id = ?", [$row['id']]);
        return true;
    }

    /**
     * Mark a user's account as email-verified.
     */
    public function markVerified(int $userId): void
    {
        $this->db->query("UPDATE users SET is_verified = 1 WHERE id = ?", [$userId]);
    }

    // ------------------------------------------------------------------
    // Password Reset
    // ------------------------------------------------------------------

    /**
     * Update the password (used in password-reset flow).
     */
    public function resetPassword(string $email, string $newPlainPassword): bool
    {
        $user = $this->findByEmail($email);
        if ($user === null) {
            return false;
        }
        $this->updatePasswordHash($user['id'], $newPlainPassword);
        return true;
    }

    // ------------------------------------------------------------------
    // Helpers
    // ------------------------------------------------------------------

    private function updatePasswordHash(int $userId, string $plainPassword): void
    {
        $hash = password_hash($plainPassword, PASSWORD_BCRYPT, ['cost' => 12]);
        $this->db->query("UPDATE users SET password_hash = ? WHERE id = ?", [$hash, $userId]);
    }
}
