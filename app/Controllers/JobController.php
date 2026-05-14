<?php

namespace App\Controllers;

use PDO;

class JobController {
    private $db;

    public function __construct(PDO $db = null) {
        if ($db === null) {
            $this->db = new PDO('mysql:host=localhost;dbname=current-system;charset=utf8', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        } else {
            $this->db = $db;
        }
    }

    public function submitApplication() {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'You must be logged in to apply']);
            return;
        }

        $userId = $_SESSION['user_id'];
        $jobId = filter_input(INPUT_POST, 'job_id', FILTER_SANITIZE_NUMBER_INT);
        $fullName = filter_input(INPUT_POST, 'full_name', FILTER_SANITIZE_STRING);
        $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);

        // Get user's email from database
        $stmt = $this->db->prepare("SELECT email FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        $email = $user['email'] ?? '';

        // Validate required fields
        if (!$jobId || !$fullName || !$email) {
            echo json_encode(['success' => false, 'message' => 'Please fill in all required fields']);
            return;
        }

        // Check if user already applied for this job
        $stmt = $this->db->prepare("SELECT id FROM job_applications WHERE job_id = ? AND user_id = ?");
        $stmt->execute([$jobId, $userId]);
        if ($stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'You have already applied for this position']);
            return;
        }

        // Handle resume upload
        $resumePath = '';
        if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
            $allowedTypes = ['application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
            $maxSize = 5 * 1024 * 1024; // 5MB

            if (!in_array($_FILES['resume']['type'], $allowedTypes)) {
                echo json_encode(['success' => false, 'message' => 'Only PDF and DOCX files are allowed']);
                return;
            }

            if ($_FILES['resume']['size'] > $maxSize) {
                echo json_encode(['success' => false, 'message' => 'File size must be less than 5MB']);
                return;
            }

            $uploadDir = __DIR__ . '/../../public/uploads/resumes/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $filename = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['resume']['name']));
            $targetFilePath = $uploadDir . $filename;

            if (move_uploaded_file($_FILES['resume']['tmp_name'], $targetFilePath)) {
                $resumePath = 'public/uploads/resumes/' . $filename;
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to upload resume']);
                return;
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Resume is required']);
            return;
        }

        // Save application to database
        try {
            $stmt = $this->db->prepare("
                INSERT INTO job_applications (job_id, user_id, full_name, email, phone, resume_path, status)
                VALUES (?, ?, ?, ?, ?, ?, 'Pending')
            ");
            
            if ($stmt->execute([$jobId, $userId, $fullName, $email, $phone, $resumePath])) {
                echo json_encode(['success' => true, 'message' => 'Application submitted successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to save application']);
            }
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
    }

    public function getJob($jobId) {
        header('Content-Type: application/json');
        
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Not authenticated']);
            return;
        }

        $userId = $_SESSION['user_id'];
        
        try {
            // Get user's studio
            $userStmt = $this->db->prepare("SELECT hired_at_studio_id FROM users WHERE id = ?");
            $userStmt->execute([$userId]);
            $userData = $userStmt->fetch(PDO::FETCH_ASSOC);
            
            $studioId = null;
            if ($userData['hired_at_studio_id']) {
                $studioId = $userData['hired_at_studio_id'];
            } else {
                // Studio owner - get their studio
                $studioStmt = $this->db->prepare("SELECT id FROM entities WHERE owner_id = ? AND type = 'Studio'");
                $studioStmt->execute([$userId]);
                $studio = $studioStmt->fetch(PDO::FETCH_ASSOC);
                $studioId = $studio['id'] ?? null;
            }

            if (!$studioId) {
                echo json_encode(['success' => false, 'message' => 'Studio not found']);
                return;
            }

            // Get the job
            $stmt = $this->db->prepare("
                SELECT * FROM job_postings 
                WHERE id = ? AND studio_id = ?
            ");
            $stmt->execute([$jobId, $studioId]);
            $job = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($job) {
                echo json_encode(['success' => true, 'job' => $job]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Job not found']);
            }

        } catch (PDOException $e) {
            error_log("Get job error: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Database error occurred']);
        }
    }
}
