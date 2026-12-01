<?php
declare(strict_types=1);

namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception as MailException;

/**
 * EmailService — wraps PHPMailer for sending OTP emails.
 */
class EmailService
{
    private PHPMailer $mailer;

    public function __construct()
    {
        // Load PHPMailer classes from our vendor folder
        require_once APP_ROOT . '/vendor/phpmailer/src/Exception.php';
        require_once APP_ROOT . '/vendor/phpmailer/src/PHPMailer.php';
        require_once APP_ROOT . '/vendor/phpmailer/src/SMTP.php';

        $cfg = require APP_ROOT . '/config/mail.php';

        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = $cfg['smtp_host'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $cfg['smtp_user'];
        $mail->Password   = $cfg['smtp_pass'];
        $mail->SMTPSecure = $cfg['encryption'];
        $mail->Port       = $cfg['smtp_port'];
        $mail->setFrom($cfg['from_email'], $cfg['from_name']);
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';

        $this->mailer = $mail;
    }

    /**
     * Send a registration OTP email.
     */
    public function sendRegistrationOtp(string $toEmail, string $toName, string $otp): bool
    {
        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($toEmail, $toName);
            $this->mailer->Subject = 'Your GCSCAU Registration OTP Code';
            $this->mailer->Body    = $this->otpTemplate($otp, 'Complete Your Registration', 'registration', 15);
            $this->mailer->AltBody = "Your GCSCAU registration OTP is: $otp — valid for 15 minutes.";
            $this->mailer->send();
            return true;
        } catch (MailException $e) {
            error_log('EmailService sendRegistrationOtp failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Forward a contact-form message to the guidance office inbox.
     */
    public function sendContactMessage(string $senderName, string $senderEmail, string $message): bool
    {
        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress('jlsgerero@kld.edu.ph', 'GCSCAU Guidance Office');
            $this->mailer->addReplyTo($senderEmail, $senderName);
            $this->mailer->Subject = 'New Contact Message from ' . $senderName . ' — GCSCAU Website';

            $safeMessage = nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));
            $safeName    = htmlspecialchars($senderName,  ENT_QUOTES, 'UTF-8');
            $safeEmail   = htmlspecialchars($senderEmail, ENT_QUOTES, 'UTF-8');

            $this->mailer->Body = <<<HTML
<!DOCTYPE html>
<html>
<body style="margin:0;padding:0;background:#f4f6f9;font-family:'Segoe UI',Arial,sans-serif">
  <div style="max-width:520px;margin:40px auto;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.1)">
    <div style="background:linear-gradient(135deg,#0B6B3A,#1a8a50);padding:32px 40px;text-align:center">
      <h1 style="color:#fff;margin:0;font-size:1.5rem;font-weight:700">GCSCAU</h1>
      <p style="color:rgba(255,255,255,.8);margin:6px 0 0;font-size:.9rem">New Contact Form Submission</p>
    </div>
    <div style="padding:40px">
      <h2 style="color:#1a1a2e;margin:0 0 20px;font-size:1.1rem">Message Details</h2>
      <table style="width:100%;border-collapse:collapse;font-size:.93rem">
        <tr>
          <td style="padding:8px 12px;background:#f8f9fa;border-radius:6px;font-weight:600;color:#555;width:30%">Name</td>
          <td style="padding:8px 12px;color:#1a1a2e">$safeName</td>
        </tr>
        <tr>
          <td style="padding:8px 12px;font-weight:600;color:#555">Email</td>
          <td style="padding:8px 12px;color:#0B6B3A"><a href="mailto:$safeEmail" style="color:#0B6B3A;text-decoration:none">$safeEmail</a></td>
        </tr>
      </table>
      <div style="margin-top:24px;padding:20px;background:#f0faf4;border-left:4px solid #0B6B3A;border-radius:0 8px 8px 0">
        <p style="margin:0 0 8px;font-weight:600;color:#555;font-size:.85rem;text-transform:uppercase;letter-spacing:.5px">Message</p>
        <p style="margin:0;color:#1a1a2e;line-height:1.7;font-size:.95rem">$safeMessage</p>
      </div>
      <p style="margin-top:24px;color:#888;font-size:.82rem;text-align:center">
        You can reply directly to this email to respond to the sender.
      </p>
    </div>
    <div style="background:#f8f9fa;padding:18px 40px;text-align:center">
      <p style="color:#aaa;font-size:.78rem;margin:0">© 2026 Kolehiyo ng Lungsod ng Dasmariñas · GCSCAU</p>
    </div>
  </div>
</body>
</html>
HTML;
            $this->mailer->AltBody = "New contact message from $senderName <$senderEmail>:\n\n$message";
            $this->mailer->send();
            return true;
        } catch (MailException $e) {
            error_log('EmailService sendContactMessage failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send a password reset OTP email.
     */
    public function sendPasswordResetOtp(string $toEmail, string $otp): bool
    {
        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($toEmail);
            $this->mailer->Subject = 'Your GCSCAU Password Reset Code';
            $this->mailer->Body    = $this->otpTemplate($otp, 'Reset Your Password', 'password reset', 15);
            $this->mailer->AltBody = "Your GCSCAU password reset OTP is: $otp — valid for 15 minutes.";
            $this->mailer->send();
            return true;
        } catch (MailException $e) {
            error_log('EmailService sendPasswordResetOtp failed: ' . $e->getMessage());
            return false;
        }
    }

    private function otpTemplate(string $otp, string $title, string $purpose, int $minutes): string
    {
        $digits = implode('', array_map(
            fn($c) => "<span style='display:inline-block;min-width:38px;padding:10px 6px;margin:0 3px;background:#f0faf4;border:2px solid #0B6B3A;border-radius:8px;font-size:1.6rem;font-weight:800;color:#0B6B3A;text-align:center;letter-spacing:0'>$c</span>",
            str_split($otp)
        ));

        return <<<HTML
<!DOCTYPE html>
<html>
<body style="margin:0;padding:0;background:#f4f6f9;font-family:'Segoe UI',Arial,sans-serif">
  <div style="max-width:520px;margin:40px auto;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.1)">
    <div style="background:linear-gradient(135deg,#0B6B3A,#1a8a50);padding:32px 40px;text-align:center">
      <h1 style="color:#fff;margin:0;font-size:1.5rem;font-weight:700">GCSCAU</h1>
      <p style="color:rgba(255,255,255,.8);margin:6px 0 0;font-size:.9rem">Digital Guidance Counseling System</p>
    </div>
    <div style="padding:40px">
      <h2 style="color:#1a1a2e;margin:0 0 8px;font-size:1.2rem">$title</h2>
      <p style="color:#555;font-size:.95rem;line-height:1.6;margin:0 0 28px">
        Use the code below to complete your $purpose. This code expires in <strong>$minutes minutes</strong>.
      </p>
      <div style="text-align:center;margin:0 0 28px">
        $digits
      </div>
      <p style="color:#888;font-size:.82rem;text-align:center;margin:0">
        If you did not request this, you can safely ignore this email.
      </p>
    </div>
    <div style="background:#f8f9fa;padding:18px 40px;text-align:center">
      <p style="color:#aaa;font-size:.78rem;margin:0">© 2026 Kolehiyo ng Lungsod ng Dasmariñas · GCSCAU</p>
    </div>
  </div>
</body>
</html>
HTML;
    }

    /**
     * Send appointment approval notification to student.
     */
    public function sendApprovalNotification(
        string $toEmail,
        string $studentName,
        string $scheduledDate,
        string $modeOfSession,
        string $concernCategory,
        string $counselorName,
        string $remarks = ''
    ): bool {
        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($toEmail, $studentName);
            $this->mailer->Subject = 'Your Counseling Appointment Has Been Approved — GCSCAU';

            $formattedDate = date('F j, Y \a\t g:i A', strtotime($scheduledDate));
            $safeName      = htmlspecialchars($studentName, ENT_QUOTES, 'UTF-8');
            $safeConcern   = htmlspecialchars($concernCategory, ENT_QUOTES, 'UTF-8');
            $safeCounselor = htmlspecialchars($counselorName, ENT_QUOTES, 'UTF-8');
            $safeRemarks   = $remarks ? htmlspecialchars($remarks, ENT_QUOTES, 'UTF-8') : '';

            // Mode-specific instructions
            if ($modeOfSession === 'Face-to-Face') {
                $whereIcon = '🏢';
                $whereText = 'Please proceed to the <strong>Guidance Office</strong> at the scheduled time.';
            } elseif ($modeOfSession === 'Online') {
                $whereIcon = '💻';
                $whereText = 'The counselor will contact you <strong>online</strong> at the scheduled time.';
            } else {
                $whereIcon = '📞';
                $whereText = 'The counselor will <strong>call/message your number</strong> at the scheduled time.';
            }

            $remarksBlock = $safeRemarks
                ? "<tr><td style=\"padding:10px 14px;font-weight:600;color:#555;background:#f8f9fa;border-radius:6px 0 0 6px\">📝 Note</td><td style=\"padding:10px 14px;color:#1a1a2e\">$safeRemarks</td></tr>"
                : '';

            $this->mailer->Body = <<<HTML
<!DOCTYPE html>
<html>
<body style="margin:0;padding:0;background:#f4f6f9;font-family:'Segoe UI',Arial,sans-serif">
  <div style="max-width:520px;margin:40px auto;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.1)">
    <div style="background:linear-gradient(135deg,#0B6B3A,#1a8a50);padding:32px 40px;text-align:center">
      <h1 style="color:#fff;margin:0;font-size:1.5rem;font-weight:700">GCSCAU</h1>
      <p style="color:rgba(255,255,255,.8);margin:6px 0 0;font-size:.9rem">Digital Guidance Counseling System</p>
    </div>
    <div style="padding:40px">
      <h2 style="color:#0B6B3A;margin:0 0 12px;font-size:1.3rem;font-weight:700">Appointment Approved</h2>
      <p style="color:#555;font-size:.95rem;line-height:1.6;margin:0 0 16px">
        Hi <strong>$safeName</strong>, your counseling request has been approved. Here are your appointment details:
      </p>
      <p style="color:#555;font-size:.95rem;line-height:1.6;margin:0 0 20px">
        We understand that seeking support can be a big step. This session is a safe and confidential space where you can freely discuss your concerns, and your counselor is here to guide and support you through it.
      </p>
      <div style="background:#f0faf4;border-radius:12px;padding:20px;margin-bottom:20px;border:1px solid #c8e6c9">
        <table style="width:100%;border-collapse:collapse;font-size:.93rem">
          <tr>
            <td style="padding:10px 14px;font-weight:600;color:#555;background:#f8f9fa;border-radius:6px 0 0 6px;width:35%">📅 Date & Time</td>
            <td style="padding:10px 14px;color:#0B6B3A;font-weight:700;font-size:1rem">$formattedDate</td>
          </tr>
          <tr>
            <td style="padding:10px 14px;font-weight:600;color:#555;background:#f8f9fa;border-radius:6px 0 0 6px">$whereIcon Mode</td>
            <td style="padding:10px 14px;color:#1a1a2e">$modeOfSession</td>
          </tr>
          <tr>
            <td style="padding:10px 14px;font-weight:600;color:#555;background:#f8f9fa;border-radius:6px 0 0 6px">📋 Concern</td>
            <td style="padding:10px 14px;color:#1a1a2e">$safeConcern</td>
          </tr>
          <tr>
            <td style="padding:10px 14px;font-weight:600;color:#555;background:#f8f9fa;border-radius:6px 0 0 6px">👤 Counselor</td>
            <td style="padding:10px 14px;color:#1a1a2e">$safeCounselor</td>
          </tr>
          $remarksBlock
        </table>
      </div>
      <div style="background:#fff8e1;border-radius:8px;padding:14px 18px;border:1px solid #ffe082;margin-bottom:24px">
        <p style="margin:0;color:#795548;font-size:.88rem;line-height:1.5">
          <strong>$whereIcon Where to go:</strong> $whereText
        </p>
      </div>
      <p style="color:#555;font-size:.95rem;line-height:1.6;margin:0 0 12px">
        We encourage you to attend your appointment so we can help you address what you are currently experiencing.
      </p>
      <p style="color:#555;font-size:.95rem;line-height:1.6;margin:0 0 24px">
        Thank you.
      </p>
      <p style="color:#888;font-size:.82rem;text-align:center;margin:0">
        If you have questions, please contact the Guidance Office or reply to this email.
      </p>
    </div>
    <div style="background:#f8f9fa;padding:18px 40px;text-align:center">
      <p style="color:#aaa;font-size:.78rem;margin:0">© 2026 Kolehiyo ng Lungsod ng Dasmariñas · GCSCAU</p>
    </div>
  </div>
</body>
</html>
HTML;
            $this->mailer->AltBody = "Hi $studentName,\n\nYour counseling request has been approved. Here are your appointment details:\n\nSchedule: $formattedDate\nMode: $modeOfSession\nConcern: $concernCategory\nCounselor: $counselorName" . ($remarks ? "\nNote: $remarks" : '') . "\n\nWe understand that seeking support can be a big step. This session is a safe and confidential space where you can freely discuss your concerns, and your counselor is here to guide and support you through it.\n\nWe encourage you to attend your appointment so we can help you address what you are currently experiencing.\n\nThank you.";
            $this->mailer->send();
            return true;
        } catch (MailException $e) {
            error_log('EmailService sendApprovalNotification failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send appointment cancellation notification to student.
     */
    public function sendAppointmentCancellation(
        string $toEmail,
        string $studentName,
        string $scheduledDate,
        string $modeOfSession,
        string $concernCategory,
        string $counselorName,
        string $reason
    ): bool {
        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($toEmail, $studentName);
            $this->mailer->Subject = 'Your Counseling Appointment Has Been Cancelled — GCSCAU';

            $formattedDate = $scheduledDate ? date('F j, Y \a\t g:i A', strtotime($scheduledDate)) : 'Previously Scheduled Session';
            $safeName      = htmlspecialchars($studentName, ENT_QUOTES, 'UTF-8');
            $safeConcern   = htmlspecialchars($concernCategory, ENT_QUOTES, 'UTF-8');
            $safeCounselor = htmlspecialchars($counselorName, ENT_QUOTES, 'UTF-8');
            $safeReason    = htmlspecialchars($reason, ENT_QUOTES, 'UTF-8');

            $this->mailer->Body = <<<HTML
<!DOCTYPE html>
<html>
<body style="margin:0;padding:0;background:#f4f6f9;font-family:'Segoe UI',Arial,sans-serif">
  <div style="max-width:520px;margin:40px auto;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.1)">
    <div style="background:linear-gradient(135deg,#b91c1c,#dc2626);padding:32px 40px;text-align:center">
      <h1 style="color:#fff;margin:0;font-size:1.5rem;font-weight:700">GCSCAU</h1>
      <p style="color:rgba(255,255,255,.85);margin:6px 0 0;font-size:.9rem">Digital Guidance Counseling System</p>
    </div>
    <div style="padding:40px">
      <h2 style="color:#b91c1c;margin:0 0 12px;font-size:1.3rem;font-weight:700">Appointment Cancelled</h2>
      <p style="color:#555;font-size:.95rem;line-height:1.6;margin:0 0 16px">
        Hi <strong>$safeName</strong>, please be informed that your counseling appointment has been cancelled by your guidance counselor.
      </p>
      <div style="background:#fef2f2;border-radius:12px;padding:20px;margin-bottom:20px;border:1px solid #fecaca">
        <table style="width:100%;border-collapse:collapse;font-size:.93rem">
          <tr>
            <td style="padding:10px 14px;font-weight:600;color:#555;background:#f8f9fa;border-radius:6px 0 0 6px;width:35%">📅 Schedule</td>
            <td style="padding:10px 14px;color:#991b1b;font-weight:700">$formattedDate</td>
          </tr>
          <tr>
            <td style="padding:10px 14px;font-weight:600;color:#555;background:#f8f9fa;border-radius:6px 0 0 6px">📋 Concern</td>
            <td style="padding:10px 14px;color:#1a1a2e">$safeConcern</td>
          </tr>
          <tr>
            <td style="padding:10px 14px;font-weight:600;color:#555;background:#f8f9fa;border-radius:6px 0 0 6px">👤 Counselor</td>
            <td style="padding:10px 14px;color:#1a1a2e">$safeCounselor</td>
          </tr>
          <tr>
            <td style="padding:10px 14px;font-weight:600;color:#555;background:#f8f9fa;border-radius:6px 0 0 6px">⚠️ Reason</td>
            <td style="padding:10px 14px;color:#7f1d1d;font-weight:600">$safeReason</td>
          </tr>
        </table>
      </div>
      <div style="background:#eff6ff;border-radius:10px;padding:16px 20px;border:1px solid #bfdbfe;margin-bottom:24px">
        <p style="margin:0 0 6px;font-weight:700;font-size:.85rem;color:#1e40af">Need to reschedule or have questions?</p>
        <p style="margin:0;color:#1e3a8a;font-size:.9rem;line-height:1.6">
          If you still need counseling guidance, you are encouraged to submit a new counseling request through the Student Portal or reach out to your counselor through the messaging system.
        </p>
      </div>
      <p style="color:#888;font-size:.82rem;text-align:center;margin:0">
        Thank you for your understanding. Kolehiyo ng Lungsod ng Dasmariñas · Guidance Office
      </p>
    </div>
    <div style="background:#f8f9fa;padding:18px 40px;text-align:center">
      <p style="color:#aaa;font-size:.78rem;margin:0">© 2026 Kolehiyo ng Lungsod ng Dasmariñas · GCSCAU</p>
    </div>
  </div>
</body>
</html>
HTML;
            $this->mailer->AltBody = "Hi $studentName,\n\nYour counseling appointment has been cancelled.\n\nSchedule: $formattedDate\nConcern: $concernCategory\nCounselor: $counselorName\nReason for Cancellation: $reason\n\nIf you still need counseling assistance, please feel free to submit a new request through your student portal.\n\nThank you.";
            $this->mailer->send();
            return true;
        } catch (MailException $e) {
            error_log('EmailService sendAppointmentCancellation failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send profile rejection notification to student.
     */
    public function sendProfileRejection(
        string $toEmail,
        string $studentName,
        string $reason,
        string $remarks = '',
        string $counselorName = ''
    ): bool {
        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($toEmail, $studentName);
            $this->mailer->Subject = 'Action Required: Your Profile Needs Correction — GCSCAU';

            $safeName      = htmlspecialchars($studentName,   ENT_QUOTES, 'UTF-8');
            $safeReason    = htmlspecialchars($reason,        ENT_QUOTES, 'UTF-8');
            $safeRemarks   = htmlspecialchars($remarks,       ENT_QUOTES, 'UTF-8');
            $safeCounselor = htmlspecialchars($counselorName, ENT_QUOTES, 'UTF-8');

            $remarksBlock = $safeRemarks
                ? "<div style=\"margin-top:18px;padding:16px 20px;background:#fff8e1;border-left:4px solid #f59e0b;border-radius:0 8px 8px 0\">
                     <p style=\"margin:0 0 4px;font-weight:700;font-size:.82rem;color:#92400e;text-transform:uppercase;letter-spacing:.5px\">Counselor's Remarks</p>
                     <p style=\"margin:0;color:#78350f;font-size:.93rem;line-height:1.6\">$safeRemarks</p>
                   </div>"
                : '';

            $counselorLine = $safeCounselor
                ? "<p style=\"margin:0;color:#6b7280;font-size:.82rem;text-align:center;margin-top:12px\">Reviewed by: <strong>$safeCounselor</strong></p>"
                : '';

            $this->mailer->Body = <<<HTML
<!DOCTYPE html>
<html>
<body style="margin:0;padding:0;background:#f4f6f9;font-family:'Segoe UI',Arial,sans-serif">
  <div style="max-width:520px;margin:40px auto;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.1)">
    <div style="background:linear-gradient(135deg,#c0392b,#e74c3c);padding:32px 40px;text-align:center">
      <h1 style="color:#fff;margin:0;font-size:1.5rem;font-weight:700">GCSCAU</h1>
      <p style="color:rgba(255,255,255,.8);margin:6px 0 0;font-size:.9rem">Digital Guidance Counseling System</p>
    </div>
    <div style="padding:40px">
      <h2 style="color:#c0392b;margin:0 0 12px;font-size:1.15rem">Profile Needs Correction</h2>
      <p style="color:#555;font-size:.95rem;line-height:1.6;margin:0 0 24px">
        Hi <strong>$safeName</strong>, your student profile has been reviewed and requires corrections before it can be approved.
      </p>
      <div style="background:#fef2f2;border-radius:12px;padding:20px;margin-bottom:4px;border:1px solid #fecaca">
        <p style="margin:0 0 6px;font-weight:700;font-size:.82rem;color:#991b1b;text-transform:uppercase;letter-spacing:.5px">Reason for Rejection</p>
        <p style="margin:0;color:#7f1d1d;font-size:.95rem;font-weight:600">$safeReason</p>
      </div>
      $remarksBlock
      <div style="margin-top:24px;padding:16px 20px;background:#f0faf4;border-radius:10px;border:1px solid #bbf7d0">
        <p style="margin:0 0 6px;font-weight:700;font-size:.85rem;color:#065f46">What to do next</p>
        <p style="margin:0;color:#047857;font-size:.9rem;line-height:1.6">
          Log in to the GCSCAU portal, go to <strong>My Profile</strong>, correct the indicated information, and save your changes. Your profile will be reviewed again.
        </p>
      </div>
      $counselorLine
      <p style="margin-top:20px;color:#888;font-size:.82rem;text-align:center">
        If you believe this was a mistake, please contact the Guidance Office.
      </p>
    </div>
    <div style="background:#f8f9fa;padding:18px 40px;text-align:center">
      <p style="color:#aaa;font-size:.78rem;margin:0">© 2026 Kolehiyo ng Lungsod ng Dasmariñas · GCSCAU</p>
    </div>
  </div>
</body>
</html>
HTML;
            $this->mailer->AltBody = "Hi $studentName,\n\nYour student profile has been rejected.\n\nReason: $reason" . ($remarks ? "\n\nRemarks: $remarks" : '') . "\n\nPlease log in and correct your profile information.";
            $this->mailer->send();
            return true;
        } catch (MailException $e) {
            error_log('EmailService sendProfileRejection failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send profile verification success notification to student.
     */
    public function sendProfileVerified(
        string $toEmail,
        string $studentName,
        string $counselorName = ''
    ): bool {
        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($toEmail, $studentName);
            $this->mailer->Subject = 'Your Profile Has Been Verified — GCSCAU';

            $safeName      = htmlspecialchars($studentName,   ENT_QUOTES, 'UTF-8');
            $safeCounselor = htmlspecialchars($counselorName, ENT_QUOTES, 'UTF-8');

            $counselorLine = $safeCounselor
                ? "<p style=\"margin:0;color:#6b7280;font-size:.82rem;text-align:center;margin-top:12px\">Verified by: <strong>$safeCounselor</strong></p>"
                : '';

            $this->mailer->Body = <<<HTML
<!DOCTYPE html>
<html>
<body style="margin:0;padding:0;background:#f4f6f9;font-family:'Segoe UI',Arial,sans-serif">
  <div style="max-width:520px;margin:40px auto;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.1)">
    <div style="background:linear-gradient(135deg,#0B6B3A,#1a8a50);padding:32px 40px;text-align:center">
      <h1 style="color:#fff;margin:0;font-size:1.5rem;font-weight:700">GCSCAU</h1>
      <p style="color:rgba(255,255,255,.8);margin:6px 0 0;font-size:.9rem">Digital Guidance Counseling System</p>
    </div>
    <div style="padding:40px">
      <div style="text-align:center;margin-bottom:28px">
        <div style="width:72px;height:72px;background:#dcfce7;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;margin-bottom:16px">
          <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        </div>
        <h2 style="color:#15803d;margin:0 0 8px;font-size:1.3rem;font-weight:700">Profile Verified!</h2>
        <p style="color:#555;font-size:.95rem;line-height:1.6;margin:0">
          Congratulations, <strong>$safeName</strong>! Your student profile has been reviewed and <strong style="color:#15803d">successfully verified</strong>.
        </p>
      </div>
      <div style="background:#f0faf4;border-radius:12px;padding:24px;margin-bottom:24px;border:1px solid #bbf7d0;text-align:center">
        <p style="margin:0 0 8px;font-weight:700;font-size:1rem;color:#065f46">You can now request a counseling session!</p>
        <p style="margin:0;color:#047857;font-size:.9rem;line-height:1.6">
          Log in to the GCSCAU portal and go to <strong>New Request</strong> to submit a counseling appointment request.
        </p>
      </div>
      <div style="border-radius:10px;border:1px solid #e5e7eb;overflow:hidden;margin-bottom:20px">
        <div style="background:#f9fafb;padding:12px 16px;border-bottom:1px solid #e5e7eb">
          <p style="margin:0;font-size:.82rem;font-weight:700;color:#374151;text-transform:uppercase;letter-spacing:.5px">What happens next?</p>
        </div>
        <div style="padding:16px 20px">
          <div style="display:flex;gap:12px;align-items:flex-start;margin-bottom:12px">
            <div style="width:24px;height:24px;background:#dcfce7;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;font-weight:700;font-size:.8rem;color:#15803d">1</div>
            <p style="margin:0;font-size:.88rem;color:#374151;line-height:1.5">Log in to the <strong>GCSCAU Portal</strong></p>
          </div>
          <div style="display:flex;gap:12px;align-items:flex-start;margin-bottom:12px">
            <div style="width:24px;height:24px;background:#dcfce7;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;font-weight:700;font-size:.8rem;color:#15803d">2</div>
            <p style="margin:0;font-size:.88rem;color:#374151;line-height:1.5">Go to <strong>New Request</strong> from the sidebar</p>
          </div>
          <div style="display:flex;gap:12px;align-items:flex-start">
            <div style="width:24px;height:24px;background:#dcfce7;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;font-weight:700;font-size:.8rem;color:#15803d">3</div>
            <p style="margin:0;font-size:.88rem;color:#374151;line-height:1.5">Fill in your concern and <strong>submit your request</strong></p>
          </div>
        </div>
      </div>
      $counselorLine
      <p style="margin-top:16px;color:#888;font-size:.82rem;text-align:center">
        If you have any questions, please contact the Guidance Office.
      </p>
    </div>
    <div style="background:#f8f9fa;padding:18px 40px;text-align:center">
      <p style="color:#aaa;font-size:.78rem;margin:0">© 2026 Kolehiyo ng Lungsod ng Dasmariñas · GCSCAU</p>
    </div>
  </div>
</body>
</html>
HTML;
            $this->mailer->AltBody = "Hi $studentName,\n\nCongratulations! Your student profile has been successfully verified.\n\nYou can now log in to the GCSCAU portal and submit a counseling request." . ($counselorName ? "\n\nVerified by: $counselorName" : '');
            $this->mailer->send();
            return true;
        } catch (MailException $e) {
            error_log('EmailService sendProfileVerified failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send counselor welcome email with temporary credentials.
     */
    public function sendCounselorWelcome(
        string $toEmail,
        string $lastName,
        string $tempPassword
    ): bool {
        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($toEmail);
            $this->mailer->Subject = 'Your GCSCAU Counselor Account Has Been Created';

            $safeName  = htmlspecialchars($lastName, ENT_QUOTES, 'UTF-8');
            $safeEmail = htmlspecialchars($toEmail, ENT_QUOTES, 'UTF-8');
            $safePass  = htmlspecialchars($tempPassword, ENT_QUOTES, 'UTF-8');
            $loginUrl  = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http')
                       . '://' . ($_SERVER['HTTP_HOST'] ?? 'kld-gcscau.great-site.net') . '/';


            $this->mailer->Body = <<<HTML
<!DOCTYPE html>
<html>
<body style="margin:0;padding:0;background:#f4f6f9;font-family:'Segoe UI',Arial,sans-serif">
  <div style="max-width:520px;margin:40px auto;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.1)">
    <div style="background:linear-gradient(135deg,#0B6B3A,#1a8a50);padding:32px 40px;text-align:center">
      <h1 style="color:#fff;margin:0;font-size:1.5rem;font-weight:700">GCSCAU</h1>
      <p style="color:rgba(255,255,255,.8);margin:6px 0 0;font-size:.9rem">Digital Guidance Counseling System</p>
    </div>
    <div style="padding:40px">
      <p style="color:#555;font-size:1rem;line-height:1.6;margin:0 0 16px">
        Dear Mr./Ms. <strong>$safeName</strong>,
      </p>
      <p style="color:#555;font-size:.95rem;line-height:1.6;margin:0 0 20px">
        Your Guidance Counselor account for the GCSCAU Digital Guidance Counseling Management System has been created.
      </p>
      <p style="color:#555;font-size:.95rem;line-height:1.6;margin:0 0 12px">
        You may now log in using the following credentials:
      </p>
      <div style="background:#f0faf4;border-radius:12px;padding:20px;margin-bottom:20px;border:1px solid #c8e6c9">
        <table style="width:100%;border-collapse:collapse;font-size:.93rem">
          <tr>
            <td style="padding:8px;font-weight:600;color:#555;width:35%">Email:</td>
            <td style="padding:8px;color:#0B6B3A;font-weight:700">$safeEmail</td>
          </tr>
          <tr>
            <td style="padding:8px;font-weight:600;color:#555">Temporary Password:</td>
            <td style="padding:8px;color:#1a1a2e;font-weight:700;letter-spacing:1px">$safePass</td>
          </tr>
        </table>
      </div>
      <p style="color:#555;font-size:.95rem;line-height:1.6;margin:0 0 24px">
        For security purposes, you will be required to change your password upon your first login.
      </p>
      <div style="text-align:center;margin-bottom:32px">
        <a href="$loginUrl" style="display:inline-block;padding:12px 28px;background:#0B6B3A;color:#fff;text-decoration:none;border-radius:8px;font-weight:600;font-size:.95rem">Login Here</a>
      </div>
      <p style="color:#555;font-size:.95rem;line-height:1.6;margin:0 0 4px">Thank you.</p>
      <p style="color:#555;font-size:.95rem;line-height:1.6;font-weight:600;margin:0">GCSCAU</p>
      <p style="color:#888;font-size:.85rem;line-height:1.6;margin:0">Kolehiyo ng Lungsod ng Dasmariñas</p>
    </div>
    <div style="background:#f8f9fa;padding:18px 40px;text-align:center">
      <p style="color:#aaa;font-size:.78rem;margin:0">© 2026 Kolehiyo ng Lungsod ng Dasmariñas · GCSCAU</p>
    </div>
  </div>
</body>
</html>
HTML;
            $this->mailer->AltBody = "Dear Mr./Ms. $lastName,\n\nYour Guidance Counselor account for the GCSCAU Digital Guidance Counseling Management System has been created.\n\nYou may now log in using the following credentials:\nEmail: $toEmail\nTemporary Password: $tempPassword\n\nFor security purposes, you will be required to change your password upon your first login.\n\nLogin here: $loginUrl\n\nThank you.\nGCSCAU\nKolehiyo ng Lungsod ng Dasmariñas";
            $this->mailer->send();
            return true;
        } catch (MailException $e) {
            error_log('EmailService sendCounselorWelcome failed: ' . $e->getMessage());
            return false;
        }
    }

    public function sendSessionCompletedEmail(
        string $toEmail,
        string $studentName,
        string $counselorName
    ): bool {
        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($toEmail, $studentName);
            $this->mailer->Subject = 'Session Completed - Thank You';

            $html = <<<HTML
<!DOCTYPE html>
<html>
<body style="margin:0;padding:0;background:#f4f6f9;font-family:'Segoe UI',Arial,sans-serif">
  <div style="max-width:520px;margin:40px auto;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.1)">
    <div style="background:linear-gradient(135deg,#0B6B3A,#1a8a50);padding:32px 40px;text-align:center">
      <h1 style="color:#fff;margin:0;font-size:1.5rem;font-weight:700">GCSCAU</h1>
      <p style="color:rgba(255,255,255,.8);margin:6px 0 0;font-size:.9rem">Digital Guidance Counseling System</p>
    </div>
    <div style="padding:40px">
      <h2 style="color:#1a1a2e;margin:0 0 16px;font-size:1.2rem">Session Completed</h2>
      <p style="color:#555;font-size:.95rem;line-height:1.6;margin:0 0 20px">
        Hi $studentName,
      </p>
      <p style="color:#555;font-size:.95rem;line-height:1.6;margin:0 0 20px">
        Your counseling session with <strong>$counselorName</strong> has been marked as completed. We want to thank you for reaching out to the guidance team and taking a step towards your well-being.
      </p>
      <p style="color:#555;font-size:.95rem;line-height:1.6;margin:0 0 20px">
        If you have any further concerns in the future, please don't hesitate to request another session. We are always here to help.
      </p>
      <div style="border-top:1px solid #eee;margin:32px 0;padding-top:24px">
        <p style="margin:0;color:#888;font-size:.82rem;text-align:center">
          Best regards,<br>
          <strong>GCSCAU Guidance Team</strong>
        </p>
      </div>
      <p style="margin-top:24px;color:#888;font-size:.82rem;text-align:center">
        This is an automated system email. Do not reply directly.
      </p>
    </div>
  </div>
</body>
</html>
HTML;

            $this->mailer->Body = $html;
            $this->mailer->AltBody = "Hi $studentName,\n\nYour counseling session with $counselorName has been marked as completed. Thank you for reaching out to the guidance team.\n\nBest regards,\nGCSCAU Guidance Team";

            $this->mailer->send();
            return true;
        } catch (MailException $e) {
            error_log('EmailService sendSessionCompletedEmail failed: ' . $e->getMessage());
            return false;
        }
    }
}
