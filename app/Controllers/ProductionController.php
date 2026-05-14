<?php

namespace App\Controllers;

use PDO;

class ProductionController {
    private $db;

    public function __construct(PDO $db = null) {
        if ($db === null) {
            $this->db = new PDO('mysql:host=localhost;dbname=current-system;charset=utf8', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        } else {
            $this->db = $db;
        }
    }

    private function getOrCreateEntity($userId) {
        // Quick helper to fetch the entity (could abstract this to an EntityModel later)
        $stmt = $this->db->prepare("
            SELECT e.* 
            FROM entities e 
            JOIN entity_user_roles eur ON e.id = eur.entity_id 
            WHERE eur.user_id = ? LIMIT 1
        ");
        $stmt->execute([$userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    private function checkModuleAccess($moduleName) {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            return false;
        }

        $userId = $_SESSION['user_id'];
        $isOwner = $_SESSION['is_studio_owner'] ?? false;

        // Owners have access to everything
        if ($isOwner) {
            return true;
        }

        // Check if user is an employee and has specific permissions
        $userStmt = $this->db->prepare("SELECT hired_at_studio_id FROM users WHERE id = ?");
        $userStmt->execute([$userId]);
        $userData = $userStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($userData['hired_at_studio_id']) {
            return $this->hasPermission($userId, $userData['hired_at_studio_id'], $moduleName);
        }

        return false;
    }

    private function hasPermission($userId, $entityId, $moduleName) {
        $stmt = $this->db->prepare("
            SELECT is_allowed FROM studio_permissions 
            WHERE user_id = ? AND studio_id = ? AND module_name = ?
        ");
        $stmt->execute([$userId, $entityId, $moduleName]);
        $permission = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $permission && $permission['is_allowed'];
    }

    public function dashboard() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) { header('Location: /current-system/'); exit; }

        // Check module access using the centralized method
        if (!$this->checkModuleAccess('Production & Fulfillment')) {
            // Allow access to module even without permissions - will show as locked on dashboard
            // No redirect needed
        }

        $entity = $this->getOrCreateEntity($_SESSION['user_id']);
        if (!$entity) {
            die("Unauthorized: No entity assigned.");
        }
        $entityId = $entity['id'];

        // Get all bookings that are not cancelled or completed yet (i.e. active pipeline)
        $stmtBookings = $this->db->prepare("
            SELECT cb.*, p.name as package_name 
            FROM client_bookings cb 
            LEFT JOIN studio_packages p ON cb.package_id = p.id
            WHERE cb.studio_id = ? AND cb.status IN ('LOGISTICS', 'CONFIRMED', 'Reserved')
            ORDER BY cb.shoot_date ASC
        ");
        $stmtBookings->execute([$entityId]);
        $bookings = $stmtBookings->fetchAll(PDO::FETCH_ASSOC);

        // Get all media for this entity's bookings
        $stmtMedia = $this->db->prepare("
            SELECT bm.*, cb.shoot_date, p.name as package_name, u.first_name as uploader_first 
            FROM booking_media bm
            JOIN client_bookings cb ON bm.booking_id = cb.id
            LEFT JOIN studio_packages p ON cb.package_id = p.id
            JOIN users u ON bm.uploader_id = u.id
            WHERE cb.studio_id = ?
            ORDER BY bm.created_at DESC
        ");
        $stmtMedia->execute([$entityId]);
        $mediaFiles = $stmtMedia->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ . '/../Views/studio/production.php';
    }

    public function uploadMedia() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) return;

        $bookingId = filter_input(INPUT_POST, 'booking_id', FILTER_SANITIZE_NUMBER_INT);
        $stage = filter_input(INPUT_POST, 'stage', FILTER_SANITIZE_STRING) ?: 'Raw';

        if (!isset($_FILES['media']) || $_FILES['media']['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['status' => 'error', 'message' => 'File upload error']);
            return;
        }

        // Handle File Upload
        $uploadDir = __DIR__ . '/../../public/uploads/media/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9.\-_]/', '', basename($_FILES['media']['name']));
        $targetFilePath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['media']['tmp_name'], $targetFilePath)) {
            $dbPath = 'public/uploads/media/' . $fileName;
            
            $stmt = $this->db->prepare("INSERT INTO booking_media (booking_id, uploader_id, file_path, stage) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$bookingId, $_SESSION['user_id'], $dbPath, $stage])) {
                echo json_encode(['status' => 'success', 'message' => 'Media uploaded']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Database error during upload']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to move uploaded file']);
        }
    }

    public function updateMediaStage() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) return;

        $mediaId = filter_input(INPUT_POST, 'media_id', FILTER_SANITIZE_NUMBER_INT);
        $stage = filter_input(INPUT_POST, 'stage', FILTER_SANITIZE_STRING);

        $stmt = $this->db->prepare("UPDATE booking_media SET stage = ? WHERE id = ?");
        if ($stmt->execute([$stage, $mediaId])) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error']);
        }
    }
}
