<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/**
 * Message model – chat between student and counselor.
 */
class Message
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // ------------------------------------------------------------------
    // Send
    // ------------------------------------------------------------------

    public function send(int $senderId, int $receiverId, string $body): int
    {
        $this->db->query(
            "INSERT INTO messages (sender_id, receiver_id, body) VALUES (?, ?, ?)",
            [$senderId, $receiverId, $body]
        );
        return (int) $this->db->lastInsertId();
    }

    // ------------------------------------------------------------------
    // Read
    // ------------------------------------------------------------------

    /**
     * All messages in a conversation between two users, chronological.
     */
    public function conversation(int $userA, int $userB): array
    {
        return $this->db->fetchAll(
            "SELECT m.*,
                    CONCAT(s.first_name, ' ', s.last_name) AS sender_student_name,
                    CONCAT(c.first_name, ' ', c.last_name) AS sender_counselor_name
             FROM messages m
             LEFT JOIN students   s ON s.user_id  = m.sender_id
             LEFT JOIN counselors c ON c.user_id  = m.sender_id
             WHERE (m.sender_id = ? AND m.receiver_id = ?)
                OR (m.sender_id = ? AND m.receiver_id = ?)
             ORDER BY m.sent_at ASC",
            [$userA, $userB, $userB, $userA]
        );
    }

    /**
     * Latest message per conversation partner (for the conversation list sidebar).
     */
    public function conversationList(int $userId): array
    {
        return $this->db->fetchAll(
            "SELECT
                partner_id,
                MAX(sent_at)  AS last_sent,
                SUM(unread)   AS unread_count,
                last_body
             FROM (
                SELECT
                    IF(sender_id = ?, receiver_id, sender_id) AS partner_id,
                    sent_at,
                    IF(receiver_id = ? AND is_read = 0, 1, 0) AS unread,
                    body AS last_body
                FROM messages
                WHERE sender_id = ? OR receiver_id = ?
             ) t
             GROUP BY partner_id
             ORDER BY last_sent DESC",
            [$userId, $userId, $userId, $userId]
        );
    }

    /**
     * Mark all messages from a sender to a receiver as read.
     */
    public function markRead(int $senderId, int $receiverId): void
    {
        $this->db->query(
            "UPDATE messages SET is_read = 1
             WHERE sender_id = ? AND receiver_id = ? AND is_read = 0",
            [$senderId, $receiverId]
        );
    }

    /**
     * Count unread messages for a user.
     */
    public function unreadCount(int $userId): int
    {
        $row = $this->db->fetchOne(
            "SELECT COUNT(*) AS total FROM messages WHERE receiver_id = ? AND is_read = 0",
            [$userId]
        );
        return (int) ($row['total'] ?? 0);
    }
}
