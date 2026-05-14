<?php

namespace App\Controllers;

use PDO;

class UserController {
    private $db;

    public function __construct(PDO $db = null) {
        if ($db === null) {
            $this->db = new PDO('mysql:host=localhost;dbname=current-system;charset=utf8', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        } else {
            $this->db = $db;
        }
    }

    public function getProfile() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Not logged in']);
            return;
        }

        $userId = $_SESSION['user_id'];

        try {
            $stmt = $this->db->prepare("SELECT first_name, last_name, email FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                echo json_encode([
                    'status' => 'success',
                    'full_name' => trim($user['first_name'] . ' ' . $user['last_name']),
                    'email' => $user['email']
                ]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'User not found']);
            }
        } catch (PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => 'Database error']);
        }
    }
}
