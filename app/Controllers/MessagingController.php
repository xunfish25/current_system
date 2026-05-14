<?php

namespace App\Controllers;

use PDO;

class MessagingController {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function sendMessage() {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Not authenticated']);
            return;
        }

        $senderId   = $_SESSION['user_id'];
        $receiverId = $_POST['receiver_id'] ?? null;
        $message    = trim($_POST['message_text'] ?? '');

        if (!$receiverId || !$message) {
            echo json_encode(['status' => 'error', 'message' => 'Missing data']);
            return;
        }

        $stmt = $this->db->prepare("INSERT INTO messages (sender_id, receiver_id, message_text) VALUES (?, ?, ?)");
        $result = $stmt->execute([$senderId, $receiverId, $message]);

        if ($result) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to send message']);
        }
    }

    public function getHistory() {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Not authenticated']);
            return;
        }

        $userId      = $_SESSION['user_id'];
        $otherUserId = $_GET['other_user_id'] ?? null;

        if (!$otherUserId) {
            echo json_encode(['status' => 'error', 'message' => 'Missing peer ID']);
            return;
        }

        $stmt = $this->db->prepare("
            SELECT * FROM messages 
            WHERE (sender_id = ? AND receiver_id = ?) 
               OR (sender_id = ? AND receiver_id = ?) 
            ORDER BY timestamp ASC
        ");
        $stmt->execute([$userId, $otherUserId, $otherUserId, $userId]);
        $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode(['status' => 'success', 'data' => $messages]);
    }

    public function getConversations() {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Not authenticated']);
            return;
        }

        $userId = $_SESSION['user_id'];

        // Fetch unique pairs and last message
        $stmt = $this->db->prepare("
            SELECT 
                u.id as peer_id,
                u.first_name,
                u.last_name,
                e.name as studio_name,
                m.message_text as last_message,
                m.timestamp,
                m.sender_id,
                m.is_read
            FROM messages m
            JOIN (
                SELECT MAX(id) as max_id
                FROM messages
                WHERE sender_id = :uid OR receiver_id = :uid
                GROUP BY LEAST(sender_id, receiver_id), GREATEST(sender_id, receiver_id)
            ) as last_m ON m.id = last_m.max_id
            JOIN users u ON (u.id = IF(m.sender_id = :uid, m.receiver_id, m.sender_id))
            LEFT JOIN entities e ON (e.owner_id = u.id AND e.type = 'Studio')
            ORDER BY m.timestamp DESC
        ");
        $stmt->execute(['uid' => $userId]);
        $conversations = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode(['status' => 'success', 'data' => $conversations]);
    }

    public function markRead() {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Not authenticated']);
            return;
        }

        $userId      = $_SESSION['user_id'];
        $otherUserId = $_POST['other_user_id'] ?? null;

        if (!$otherUserId) {
            echo json_encode(['status' => 'error', 'message' => 'Missing peer ID']);
            return;
        }

        $stmt = $this->db->prepare("UPDATE messages SET is_read = 1 WHERE sender_id = ? AND receiver_id = ?");
        $stmt->execute([$otherUserId, $userId]);

        echo json_encode(['status' => 'success']);
    }

    public function getUnreadCount() {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Not authenticated', 'count' => 0]);
            return;
        }

        $userId = $_SESSION['user_id'];
        $stmt = $this->db->prepare("SELECT COUNT(*) as unread FROM messages WHERE receiver_id = ? AND is_read = 0");
        $stmt->execute([$userId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        echo json_encode(['status' => 'success', 'count' => (int)$row['unread']]);
    }
}
