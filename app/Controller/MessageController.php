<?php
declare(strict_types=1);

namespace App\Controller;

use App\Core\Controller;
use App\Models\Message;
use App\Models\Student;
use App\Models\User;
use App\Services\EmailService;

/**
 * MessageController — JSON endpoints for live polling-based chat.
 */
class MessageController extends Controller
{
    private function json(array $data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    private function body(): array
    {
        $raw = file_get_contents('php://input');
        return json_decode($raw, true) ?? $_POST;
    }

    private function requireAuth(): int
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            $this->json(['ok' => false, 'error' => 'Unauthorized'], 401);
        }
        return (int) $userId;
    }

    // ------------------------------------------------------------------
    // GET /message/fetch?partner_id=...
    // ------------------------------------------------------------------
    public function fetch(): void
    {
        $userId = $this->requireAuth();
        $partnerId = (int) ($_GET['partner_id'] ?? 0);

        if ($partnerId <= 0) {
            $this->json(['ok' => false, 'error' => 'Invalid partner ID']);
        }

        $msgModel = new Message();
        // Mark any messages sent BY the partner TO the current user as read
        $msgModel->markRead($partnerId, $userId);

        $messages = $msgModel->conversation($userId, $partnerId);
        $conversations = $msgModel->conversationList($userId);
        $unreadTotal = $msgModel->unreadCount($userId);

        $this->json([
            'ok' => true,
            'messages' => $messages,
            'current_user_id' => $userId,
            'conversations' => $conversations,
            'unread_total' => $unreadTotal
        ]);
    }

    // ------------------------------------------------------------------
    // GET /message/updates?partner_id=...
    // Polls conversation messages, partner unread counts & total badge
    // ------------------------------------------------------------------
    public function updates(): void
    {
        $userId = $this->requireAuth();
        $partnerId = (int) ($_GET['partner_id'] ?? 0);

        $msgModel = new Message();
        $messages = [];
        if ($partnerId > 0) {
            $msgModel->markRead($partnerId, $userId);
            $messages = $msgModel->conversation($userId, $partnerId);
        }

        $conversations = $msgModel->conversationList($userId);
        $unreadTotal = $msgModel->unreadCount($userId);

        $this->json([
            'ok' => true,
            'partner_id' => $partnerId,
            'messages' => $messages,
            'current_user_id' => $userId,
            'conversations' => $conversations,
            'unread_total' => $unreadTotal
        ]);
    }

    // ------------------------------------------------------------------
    // POST /message/send
    // ------------------------------------------------------------------
    public function send(): void
    {
        $userId = $this->requireAuth();
        $body = $this->body();
        $receiverId = (int) ($body['receiver_id'] ?? 0);
        $text = trim($body['body'] ?? '');

        if ($receiverId <= 0 || empty($text)) {
            $this->json(['ok' => false, 'error' => 'Invalid payload']);
        }

        // ── Server-side guard: students must have a verified profile before messaging ──
        $userModel = new User();
        $sender    = $userModel->findById($userId);
        if ($sender && $sender['role'] === 'student') {
            $studentModel = new Student();
            $studentRec   = $studentModel->findByUserId($userId);
            if (!$studentRec || (int)($studentRec['is_profile_verified'] ?? 0) !== 1) {
                $this->json([
                    'ok'    => false,
                    'error' => 'You must have a verified profile before sending messages.'
                ], 403);
            }
        }

        $msgModel = new Message();
        $msgId = $msgModel->send($userId, $receiverId, $text);

        if ($msgId > 0) {
            // Fetch receiver's info to send email notification
            $userModel = new User();
            $receiver = $userModel->findById($receiverId);
            $sender = $userModel->findById($userId);
            
            if ($receiver && !empty($receiver['email']) && $sender) {
                // Determine names
                $receiverName = $receiver['role'] === 'student' ? 'Student' : 'Counselor';
                $senderName = $sender['role'] === 'student' ? 'Student' : 'Counselor';
                
                // Get actual names if possible by reusing findByEmail which joins the tables
                // or just rely on the query to get first_name last_name.
                // findByEmail joins students. Let's see...
                $receiverFull = $userModel->findByEmail($receiver['email']);
                if ($receiverFull && !empty($receiverFull['first_name'])) {
                    $receiverName = trim($receiverFull['first_name'] . ' ' . ($receiverFull['last_name'] ?? ''));
                }
                
                $senderFull = $userModel->findByEmail($sender['email']);
                if ($senderFull && !empty($senderFull['first_name'])) {
                    $senderName = trim($senderFull['first_name'] . ' ' . ($senderFull['last_name'] ?? ''));
                }

                $emailService = new EmailService();
                $emailService->sendNewMessageNotification($receiver['email'], $receiverName, $senderName);
            }

            $this->json(['ok' => true, 'message_id' => $msgId]);
        } else {
            $this->json(['ok' => false, 'error' => 'Failed to send message'], 500);
        }
    }
}
