<?php

namespace App\Controllers;

use PDO;
use Exception;

class ProductionController
{
    private $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    private function getStudioIdOrDie()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id'])) {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            exit;
        }

        $userId = $_SESSION['user_id'];

        // Check if studio owner
        $stmt = $this->db->prepare("SELECT id FROM entities WHERE owner_id = ? AND type = 'Studio' LIMIT 1");
        $stmt->execute([$userId]);
        $studioId = $stmt->fetchColumn();

        if (!$studioId) {
            // Check if employee
            $stmt = $this->db->prepare("SELECT hired_at_studio_id FROM users WHERE id = ? LIMIT 1");
            $stmt->execute([$userId]);
            $studioId = $stmt->fetchColumn();
        }

        if (!$studioId) {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => 'Studio access denied']);
            exit;
        }

        return (int)$studioId;
    }

    public function dashboard()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id'])) {
            header('Location: /current-system/');
            exit;
        }

        $studioId = $this->getStudioIdOrDie();

        // Fetch Studio Name
        $stmt = $this->db->prepare("SELECT name FROM entities WHERE id = ? LIMIT 1");
        $stmt->execute([$studioId]);
        $studioName = $stmt->fetchColumn() ?: 'Studio';

        // Fetch all active bookings (Confirmed or In Progress or Reserved or Completed)
        $stmt = $this->db->prepare("
            SELECT 
                'client' as booking_source,
                cb.id,
                cb.client_name as customer_name,
                cb.client_email as customer_email,
                cb.shoot_type as service_type,
                cb.shoot_date,
                cb.shoot_time,
                cb.venue,
                cb.notes,
                cb.status,
                sp.name as package_name,
                bf.status as fulfillment_status,
                bf.editor_id,
                bf.editor_notes,
                bf.qa_notes,
                bf.raw_photos_link,
                bf.edited_photos_link,
                bf.audit_status,
                bf.audit_notes,
                CONCAT(u.first_name, ' ', u.last_name) as editor_name
            FROM client_bookings cb
            LEFT JOIN studio_packages sp ON cb.package_id = sp.id
            LEFT JOIN booking_fulfillments bf ON cb.id = bf.client_booking_id
            LEFT JOIN users u ON bf.editor_id = u.id
            WHERE cb.studio_id = ? AND cb.status NOT IN ('CANCELLED', 'INQUIRY')
            
            UNION ALL
            
            SELECT 
                'manual' as booking_source,
                b.id,
                CONCAT(c.first_name, ' ', c.last_name) as customer_name,
                c.email as customer_email,
                sp.name as service_type,
                b.scheduled_date as shoot_date,
                '00:00:00' as shoot_time,
                '' as venue,
                b.notes,
                b.status,
                sp.name as package_name,
                bf.status as fulfillment_status,
                bf.editor_id,
                bf.editor_notes,
                bf.qa_notes,
                bf.raw_photos_link,
                bf.edited_photos_link,
                bf.audit_status,
                bf.audit_notes,
                CONCAT(u.first_name, ' ', u.last_name) as editor_name
            FROM bookings b
            JOIN users c ON b.customer_id = c.id
            JOIN studio_packages sp ON b.package_id = sp.id
            LEFT JOIN booking_fulfillments bf ON b.id = bf.booking_id
            LEFT JOIN users u ON bf.editor_id = u.id
            WHERE b.entity_id = ? AND b.status NOT IN ('Cancelled', 'Inquiry')
            
            ORDER BY shoot_date DESC
        ");
        $stmt->execute([$studioId, $studioId]);
        $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Fetch employees for assignment
        $stmt = $this->db->prepare("SELECT id, first_name, last_name FROM users WHERE hired_at_studio_id = ? OR id = (SELECT owner_id FROM entities WHERE id = ?)");
        $stmt->execute([$studioId, $studioId]);
        $editors = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Fetch inventory gear for allocation dropdown
        $stmt = $this->db->prepare("SELECT id, name, category, stock_level FROM studio_inventory WHERE studio_id = ?");
        $stmt->execute([$studioId]);
        $gearItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ . '/../Views/studio/production.php';
    }

    public function getDetails()
    {
        header('Content-Type: application/json');
        $studioId = $this->getStudioIdOrDie();

        $bookingId = isset($_GET['booking_id']) ? (int)$_GET['booking_id'] : 0;
        $source = isset($_GET['source']) ? $_GET['source'] : 'client'; // 'client' or 'manual'

        if (!$bookingId) {
            echo json_encode(['status' => 'error', 'message' => 'Missing booking ID']);
            return;
        }

        // Fetch Booking
        if ($source === 'client') {
            $stmt = $this->db->prepare("
                SELECT 
                    cb.id, 
                    cb.client_name as name, 
                    cb.shoot_type as service, 
                    cb.notes,
                    cb.shoot_date,
                    cb.shoot_time,
                    cb.venue,
                    sp.name as package_name
                FROM client_bookings cb
                LEFT JOIN studio_packages sp ON cb.package_id = sp.id
                WHERE cb.id = ? AND cb.studio_id = ?
            ");
        } else {
            $stmt = $this->db->prepare("
                SELECT 
                    b.id, 
                    CONCAT(c.first_name, ' ', c.last_name) as name, 
                    sp.name as service, 
                    b.notes,
                    b.scheduled_date as shoot_date,
                    '00:00:00' as shoot_time,
                    '' as venue,
                    sp.name as package_name
                FROM bookings b
                JOIN users c ON b.customer_id = c.id
                JOIN studio_packages sp ON b.package_id = sp.id
                WHERE b.id = ? AND b.entity_id = ?
            ");
        }
        $stmt->execute([$bookingId, $studioId]);
        $booking = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$booking) {
            echo json_encode(['status' => 'error', 'message' => 'Booking not found']);
            return;
        }

        // Ensure booking fulfillment status exists
        $col = ($source === 'client') ? 'client_booking_id' : 'booking_id';
        $stmt = $this->db->prepare("SELECT * FROM booking_fulfillments WHERE $col = ?");
        $stmt->execute([$bookingId]);
        $fulfillment = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$fulfillment) {
            $stmt = $this->db->prepare("INSERT INTO booking_fulfillments ($col, status) VALUES (?, 'Raw Uploaded')");
            $stmt->execute([$bookingId]);
            
            $stmt = $this->db->prepare("SELECT * FROM booking_fulfillments WHERE $col = ?");
            $stmt->execute([$bookingId]);
            $fulfillment = $stmt->fetch(PDO::FETCH_ASSOC);
        }

        // Fetch Dynamic Checklist — starts empty per design spec; tasks are added manually
        $stmt = $this->db->prepare("SELECT * FROM booking_checklists WHERE $col = ? ORDER BY created_at ASC");
        $stmt->execute([$bookingId]);
        $checklist = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Fetch Allocated Gear
        $stmt = $this->db->prepare("
            SELECT bga.*, si.name as gear_name, si.category 
            FROM booking_gear_allocations bga
            JOIN studio_inventory si ON bga.gear_id = si.id
            WHERE bga.$col = ?
        ");
        $stmt->execute([$bookingId]);
        $gearAllocations = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Fetch Uploaded Media
        $stmt = $this->db->prepare("SELECT * FROM booking_media WHERE $col = ? ORDER BY created_at DESC");
        $stmt->execute([$bookingId]);
        $media = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $auditComments = $this->fetchAuditComments($bookingId, $source);

        echo json_encode([
            'status' => 'success',
            'booking' => $booking,
            'fulfillment' => $fulfillment,
            'checklist' => $checklist,
            'gear' => $gearAllocations,
            'media' => $media,
            'audit_comments' => $auditComments
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    private function getBookingColumn($source)
    {
        return ($source === 'client') ? 'client_booking_id' : 'booking_id';
    }

    private function getAuthorRole($userId, $studioId)
    {
        $stmt = $this->db->prepare("SELECT owner_id FROM entities WHERE id = ? LIMIT 1");
        $stmt->execute([$studioId]);
        $ownerId = (int) $stmt->fetchColumn();
        return ($ownerId === (int) $userId) ? 'Manager' : 'Auditor';
    }

    private function ensureFulfillmentRow($bookingId, $source)
    {
        $col = $this->getBookingColumn($source);
        $stmt = $this->db->prepare("SELECT id FROM booking_fulfillments WHERE $col = ? LIMIT 1");
        $stmt->execute([$bookingId]);
        if (!$stmt->fetchColumn()) {
            $stmt = $this->db->prepare("INSERT INTO booking_fulfillments ($col, status) VALUES (?, 'Raw Uploaded')");
            $stmt->execute([$bookingId]);
        }
    }

    private function ensureAuditCommentsTable()
    {
        static $ensured = false;
        if ($ensured) {
            return;
        }
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS `booking_audit_comments` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `client_booking_id` INT NULL,
                `booking_id` INT NULL,
                `author_id` INT NOT NULL,
                `author_role` ENUM('Manager', 'Auditor') NOT NULL DEFAULT 'Manager',
                `comment_text` TEXT NOT NULL,
                `reference_image_path` VARCHAR(512) NULL,
                `reference_images` TEXT NULL,
                `status` ENUM('Pending Revision', 'Resolved') NOT NULL DEFAULT 'Pending Revision',
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (`client_booking_id`) REFERENCES `client_bookings`(`id`) ON DELETE CASCADE,
                FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`id`) ON DELETE CASCADE,
                FOREIGN KEY (`author_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
            )
        ");
        $this->ensureReferenceImagesColumn();
        $ensured = true;
    }

    private function ensureReferenceImagesColumn()
    {
        try {
            $stmt = $this->db->query("SHOW COLUMNS FROM booking_audit_comments LIKE 'reference_images'");
            if (!$stmt->fetch()) {
                $this->db->exec("ALTER TABLE booking_audit_comments ADD COLUMN reference_images TEXT NULL AFTER reference_image_path");
            }
        } catch (\Exception $e) {
            // Table may not exist yet on first run
        }
    }

    private function formatAuditComment(array $row)
    {
        $images = [];
        if (!empty($row['reference_images'])) {
            $decoded = json_decode($row['reference_images'], true);
            if (is_array($decoded)) {
                $images = array_values(array_filter($decoded));
            }
        }
        if (empty($images) && !empty($row['reference_image_path'])) {
            $images = [$row['reference_image_path']];
        }
        $row['reference_images'] = $images;
        return $row;
    }

    private function storeMultipleReferenceImages()
    {
        $paths = [];

        if (!empty($_FILES['reference_images']['name'])) {
            $names = $_FILES['reference_images']['name'];
            if (!is_array($names)) {
                $names = [$names];
            }

            foreach (array_keys($names) as $i) {
                if (($_FILES['reference_images']['error'][$i] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                    continue;
                }
                $file = [
                    'name' => $_FILES['reference_images']['name'][$i],
                    'type' => $_FILES['reference_images']['type'][$i],
                    'tmp_name' => $_FILES['reference_images']['tmp_name'][$i],
                    'error' => $_FILES['reference_images']['error'][$i],
                    'size' => $_FILES['reference_images']['size'][$i],
                ];
                $path = $this->storeAuditReferenceImage($file);
                if ($path === false) {
                    return false;
                }
                $paths[] = $path;
            }
        }

        if (empty($paths) && !empty($_FILES['reference_image']['name']) && $_FILES['reference_image']['error'] === UPLOAD_ERR_OK) {
            $path = $this->storeAuditReferenceImage($_FILES['reference_image']);
            if ($path === false) {
                return false;
            }
            $paths[] = $path;
        }

        return $paths;
    }

    private function deleteReferenceImageFiles(array $paths)
    {
        foreach ($paths as $imagePath) {
            if (!$imagePath) {
                continue;
            }
            $fullPath = __DIR__ . '/../../public' . str_replace('/current-system/public', '', $imagePath);
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
        }
    }

    private function fetchAuditComments($bookingId, $source)
    {
        try {
            $this->ensureAuditCommentsTable();
            $col = $this->getBookingColumn($source);
            $stmt = $this->db->prepare("
                SELECT id, author_id, author_role, comment_text, reference_image_path, reference_images, status, created_at, updated_at
                FROM booking_audit_comments
                WHERE $col = ?
                ORDER BY created_at ASC
            ");
            $stmt->execute([$bookingId]);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return array_map([$this, 'formatAuditComment'], $rows);
        } catch (\Exception $e) {
            return [];
        }
    }

    private function mapKanbanStatusForAudit($auditStatus, $currentStatus = 'Raw Uploaded')
    {
        if ($auditStatus === 'Approved for Client Delivery') {
            return 'Published';
        }
        if ($auditStatus === 'Changes Required') {
            return 'In Editing';
        }
        return $currentStatus ?: 'Raw Uploaded';
    }

    /**
     * saveAuditParameters — Updates audit status and optionally appends a revision comment.
     * POST /api/studio/production/audit/save
     */
    public function saveAuditParameters()
    {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $studioId = $this->getStudioIdOrDie();
        $userId = (int) $_SESSION['user_id'];

        $bookingId = isset($_POST['booking_id']) ? (int) $_POST['booking_id'] : 0;
        $source = isset($_POST['source']) ? $_POST['source'] : 'client';
        $auditStatus = isset($_POST['audit_status']) ? trim($_POST['audit_status']) : 'Pending Review';
        $commentText = isset($_POST['comment_text']) ? trim($_POST['comment_text']) : '';

        $validAuditStatuses = ['Pending Review', 'Changes Required', 'Approved for Client Delivery'];

        if (!$bookingId) {
            echo json_encode(['status' => 'error', 'message' => 'Missing booking ID']);
            return;
        }

        if (!in_array($auditStatus, $validAuditStatuses, true)) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid audit status']);
            return;
        }

        if ($auditStatus === 'Changes Required' && $commentText === '') {
            echo json_encode(['status' => 'error', 'message' => 'Please enter revision instructions before saving.']);
            return;
        }

        $col = $this->getBookingColumn($source);
        $this->ensureAuditCommentsTable();
        $this->ensureFulfillmentRow($bookingId, $source);

        $stmt = $this->db->prepare("SELECT status FROM booking_fulfillments WHERE $col = ? LIMIT 1");
        $stmt->execute([$bookingId]);
        $currentKanban = $stmt->fetchColumn() ?: 'Raw Uploaded';
        $kanbanStatus = $this->mapKanbanStatusForAudit($auditStatus, $currentKanban);

        $stmt = $this->db->prepare("
            UPDATE booking_fulfillments
            SET audit_status = ?, status = ?
            WHERE $col = ?
        ");
        $stmt->execute([$auditStatus, $kanbanStatus, $bookingId]);

        $newComment = null;
        if ($commentText !== '') {
            $imagePaths = $this->storeMultipleReferenceImages();
            if ($imagePaths === false) {
                echo json_encode(['status' => 'error', 'message' => 'Failed to upload one or more reference images.']);
                return;
            }

            $imagesJson = !empty($imagePaths) ? json_encode($imagePaths) : null;
            $legacyPath = !empty($imagePaths) ? $imagePaths[0] : null;

            $authorRole = $this->getAuthorRole($userId, $studioId);
            $stmt = $this->db->prepare("
                INSERT INTO booking_audit_comments ($col, author_id, author_role, comment_text, reference_image_path, reference_images, status)
                VALUES (?, ?, ?, ?, ?, ?, 'Pending Revision')
            ");
            $stmt->execute([$bookingId, $userId, $authorRole, $commentText, $legacyPath, $imagesJson]);

            $commentId = (int) $this->db->lastInsertId();
            $stmt = $this->db->prepare("
                SELECT id, author_id, author_role, comment_text, reference_image_path, reference_images, status, created_at, updated_at
                FROM booking_audit_comments WHERE id = ?
            ");
            $stmt->execute([$commentId]);
            $newComment = $this->formatAuditComment($stmt->fetch(PDO::FETCH_ASSOC));
        }

        echo json_encode([
            'status' => 'success',
            'message' => 'Audit parameters saved.',
            'audit_status' => $auditStatus,
            'comment' => $newComment
        ]);
    }

    private function storeAuditReferenceImage(array $file)
    {
        $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, $allowed, true)) {
            return false;
        }

        $uploadDir = __DIR__ . '/../../public/uploads/audit_references/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION) ?: 'jpg';
        $fileName = 'audit_' . uniqid('', true) . '.' . preg_replace('/[^a-zA-Z0-9]/', '', $ext);
        $dest = $uploadDir . $fileName;

        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            return false;
        }

        return '/current-system/public/uploads/audit_references/' . $fileName;
    }

    /**
     * POST /api/studio/production/audit/comment/update
     */
    public function updateAuditComment()
    {
        header('Content-Type: application/json');
        $studioId = $this->getStudioIdOrDie();
        $this->ensureAuditCommentsTable();

        $commentId = isset($_POST['comment_id']) ? (int) $_POST['comment_id'] : 0;
        $commentText = isset($_POST['comment_text']) ? trim($_POST['comment_text']) : '';

        if (!$commentId || $commentText === '') {
            echo json_encode(['status' => 'error', 'message' => 'Comment ID and text are required.']);
            return;
        }

        if (!$this->commentBelongsToStudio($commentId, $studioId)) {
            echo json_encode(['status' => 'error', 'message' => 'Comment not found.']);
            return;
        }

        $stmt = $this->db->prepare("UPDATE booking_audit_comments SET comment_text = ? WHERE id = ?");
        $stmt->execute([$commentText, $commentId]);

        echo json_encode(['status' => 'success', 'comment_text' => $commentText]);
    }

    /**
     * POST /api/studio/production/audit/comment/delete
     */
    public function deleteAuditComment()
    {
        header('Content-Type: application/json');
        $studioId = $this->getStudioIdOrDie();
        $this->ensureAuditCommentsTable();

        $commentId = isset($_POST['comment_id']) ? (int) $_POST['comment_id'] : 0;
        if (!$commentId) {
            echo json_encode(['status' => 'error', 'message' => 'Missing comment ID.']);
            return;
        }

        if (!$this->commentBelongsToStudio($commentId, $studioId)) {
            echo json_encode(['status' => 'error', 'message' => 'Comment not found.']);
            return;
        }

        $stmt = $this->db->prepare("SELECT reference_image_path, reference_images FROM booking_audit_comments WHERE id = ?");
        $stmt->execute([$commentId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $formatted = $this->formatAuditComment($row);
            $this->deleteReferenceImageFiles($formatted['reference_images']);
        }

        $stmt = $this->db->prepare("DELETE FROM booking_audit_comments WHERE id = ?");
        $stmt->execute([$commentId]);

        echo json_encode(['status' => 'success']);
    }

    /**
     * POST /api/studio/production/audit/comment/resolve
     */
    public function resolveAuditComment()
    {
        header('Content-Type: application/json');
        $studioId = $this->getStudioIdOrDie();
        $this->ensureAuditCommentsTable();

        $commentId = isset($_POST['comment_id']) ? (int) $_POST['comment_id'] : 0;
        if (!$commentId) {
            echo json_encode(['status' => 'error', 'message' => 'Missing comment ID.']);
            return;
        }

        if (!$this->commentBelongsToStudio($commentId, $studioId)) {
            echo json_encode(['status' => 'error', 'message' => 'Comment not found.']);
            return;
        }

        $stmt = $this->db->prepare("UPDATE booking_audit_comments SET status = 'Resolved' WHERE id = ?");
        $stmt->execute([$commentId]);

        echo json_encode(['status' => 'success']);
    }

    private function commentBelongsToStudio($commentId, $studioId)
    {
        try {
            $stmt = $this->db->prepare("
                SELECT bac.id
                FROM booking_audit_comments bac
                LEFT JOIN client_bookings cb ON bac.client_booking_id = cb.id
                LEFT JOIN bookings b ON bac.booking_id = b.id
                WHERE bac.id = ?
                  AND (cb.studio_id = ? OR b.entity_id = ?)
                LIMIT 1
            ");
            $stmt->execute([$commentId, $studioId, $studioId]);
            return (bool) $stmt->fetchColumn();
        } catch (\Exception $e) {
            return false;
        }
    }

    private function generateDefaultChecklist($bookingId, $source, $serviceType, $notes)
    {
        $col = ($source === 'client') ? 'client_booking_id' : 'booking_id';
        
        $tasks = [
            'Pre-Event Preparation' => [
                'Client initial consultation and creative brief finalization',
                'Timeline layout and production logistics coordination',
                'Scout location, check lightning conditions and angles'
            ],
            'Equipment Check' => [
                'Camera main bodies sensor cleaning and battery charges',
                'Verify lens elements, inspect focal ranges & autofocus',
                'Trigger and speedlight synchronization verification',
                'Format primary and secondary high-speed storage memory cards'
            ],
            'Day of the Event' => [
                'On-site arrival 30 minutes early to check in with coordinator',
                'Environmental detail captures (venue layout, styling features)',
                'Essential portrait/moment captures following key client brief',
                'Immediate dual-source secure local backup of raw files'
            ]
        ];

        // Service Type adjustments
        $serviceTypeLower = strtolower($serviceType);
        if (strpos($serviceTypeLower, 'video') !== false || strpos($serviceTypeLower, 'cinema') !== false) {
            $tasks['Equipment Check'][] = 'Microphone batteries, transmitter links, and audio monitoring check';
            $tasks['Equipment Check'][] = 'Gimbal calibration and camera stabilizing balance check';
            $tasks['Day of the Event'][] = 'Conduct scratch audio test and confirm secondary sound source sync';
        }

        // Custom Notes analysis
        $notesLower = strtolower($notes);
        if (strpos($notesLower, 'sunset') !== false || strpos($notesLower, 'golden') !== false) {
            $tasks['Pre-Event Preparation'][] = 'Identify exact golden hour/sunset timestamp and angle coordinates';
        }
        if (strpos($notesLower, 'aerial') !== false || strpos($notesLower, 'drone') !== false) {
            $tasks['Equipment Check'][] = 'Drone calibration, controller updates, and flight battery pre-charge';
            $tasks['Pre-Event Preparation'][] = 'Check local airspace permissions and zone regulations';
        }

        foreach ($tasks as $cat => $list) {
            foreach ($list as $task) {
                $stmt = $this->db->prepare("INSERT INTO booking_checklists ($col, category, task_name, is_completed) VALUES (?, ?, ?, 0)");
                $stmt->execute([$bookingId, $cat, $task]);
            }
        }
    }

    public function toggleChecklist()
    {
        header('Content-Type: application/json');
        $this->getStudioIdOrDie();

        $taskId = isset($_POST['task_id']) ? (int)$_POST['task_id'] : 0;
        $isCompleted = isset($_POST['is_completed']) ? (int)$_POST['is_completed'] : 0;

        if (!$taskId) {
            echo json_encode(['status' => 'error', 'message' => 'Missing task ID']);
            return;
        }

        $stmt = $this->db->prepare("UPDATE booking_checklists SET is_completed = ? WHERE id = ?");
        $stmt->execute([$isCompleted, $taskId]);

        echo json_encode(['status' => 'success']);
    }

    public function createChecklistTask()
    {
        header('Content-Type: application/json');
        $this->getStudioIdOrDie();

        $bookingId = isset($_POST['booking_id']) ? (int)$_POST['booking_id'] : 0;
        $source = isset($_POST['source']) ? $_POST['source'] : 'client';
        $category = isset($_POST['category']) ? $_POST['category'] : 'Pre-Event Preparation';
        $taskName = isset($_POST['task_name']) ? trim($_POST['task_name']) : '';

        if (!$bookingId || !$taskName) {
            echo json_encode(['status' => 'error', 'message' => 'Missing parameters']);
            return;
        }

        $col = ($source === 'client') ? 'client_booking_id' : 'booking_id';

        $stmt = $this->db->prepare("INSERT INTO booking_checklists ($col, category, task_name, is_completed) VALUES (?, ?, ?, 0)");
        $stmt->execute([$bookingId, $category, $taskName]);

        echo json_encode(['status' => 'success']);
    }

    public function allocateGear()
    {
        header('Content-Type: application/json');
        $studioId = $this->getStudioIdOrDie();

        $bookingId = isset($_POST['booking_id']) ? (int)$_POST['booking_id'] : 0;
        $source = isset($_POST['source']) ? $_POST['source'] : 'client';
        $gearId = isset($_POST['gear_id']) ? (int)$_POST['gear_id'] : 0;
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

        if (!$bookingId || !$gearId) {
            echo json_encode(['status' => 'error', 'message' => 'Missing parameters']);
            return;
        }

        // Validate gear belongs to studio
        $stmt = $this->db->prepare("SELECT stock_level FROM studio_inventory WHERE id = ? AND studio_id = ?");
        $stmt->execute([$gearId, $studioId]);
        $stock = $stmt->fetchColumn();

        if ($stock === false) {
            echo json_encode(['status' => 'error', 'message' => 'Gear item not found']);
            return;
        }

        $col = ($source === 'client') ? 'client_booking_id' : 'booking_id';

        // Check if already allocated
        $stmt = $this->db->prepare("SELECT id, quantity FROM booking_gear_allocations WHERE $col = ? AND gear_id = ?");
        $stmt->execute([$bookingId, $gearId]);
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existing) {
            $stmt = $this->db->prepare("UPDATE booking_gear_allocations SET quantity = quantity + ? WHERE id = ?");
            $stmt->execute([$quantity, $existing['id']]);
        } else {
            $stmt = $this->db->prepare("INSERT INTO booking_gear_allocations ($col, gear_id, quantity, status) VALUES (?, ?, ?, 'Allocated')");
            $stmt->execute([$bookingId, $gearId, $quantity]);
        }

        echo json_encode(['status' => 'success']);
    }

    public function toggleGearStatus()
    {
        header('Content-Type: application/json');
        $this->getStudioIdOrDie();

        $allocationId = isset($_POST['allocation_id']) ? (int)$_POST['allocation_id'] : 0;
        $status = isset($_POST['status']) ? $_POST['status'] : '';

        if (!$allocationId || !in_array($status, ['Allocated', 'Checked Out', 'Returned'])) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid parameters']);
            return;
        }

        $stmt = $this->db->prepare("UPDATE booking_gear_allocations SET status = ? WHERE id = ?");
        $stmt->execute([$status, $allocationId]);

        echo json_encode(['status' => 'success']);
    }

    public function uploadMedia()
    {
        header('Content-Type: application/json');
        $studioId = $this->getStudioIdOrDie();

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $uploaderId = $_SESSION['user_id'];

        $bookingId = isset($_POST['booking_id']) ? (int)$_POST['booking_id'] : 0;
        $source = isset($_POST['source']) ? $_POST['source'] : 'client';
        $stage = isset($_POST['stage']) ? $_POST['stage'] : 'Raw';

        if (!$bookingId || empty($_FILES['file'])) {
            echo json_encode(['status' => 'error', 'message' => 'Missing file or booking identifier']);
            return;
        }

        $col = ($source === 'client') ? 'client_booking_id' : 'booking_id';

        // Check if locked
        $stmt = $this->db->prepare("SELECT is_locked FROM booking_fulfillments WHERE $col = ?");
        $stmt->execute([$bookingId]);
        $isFulfillmentLocked = $stmt->fetchColumn();

        if ($isFulfillmentLocked) {
            echo json_encode(['status' => 'error', 'message' => 'This booking post-production is verified and locked.']);
            return;
        }

        $file = $_FILES['file'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['status' => 'error', 'message' => 'Upload error code: ' . $file['error']]);
            return;
        }

        $uploadDir = __DIR__ . '/../../public/uploads/booking_media/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = 'media_' . $bookingId . '_' . time() . '_' . basename($file['name']);
        $filePath = $uploadDir . $fileName;

        if (move_uploaded_file($file['tmp_name'], $filePath)) {
            $webPath = '/current-system/public/uploads/booking_media/' . $fileName;
            
            $stmt = $this->db->prepare("
                INSERT INTO booking_media ($col, uploader_id, file_path, file_name, file_size, stage, status, is_locked)
                VALUES (?, ?, ?, ?, ?, ?, 'Uploaded', 0)
            ");
            $stmt->execute([
                $bookingId,
                $uploaderId,
                $webPath,
                $file['name'],
                $file['size'],
                $stage
            ]);

            echo json_encode([
                'status' => 'success',
                'file' => [
                    'name' => $file['name'],
                    'path' => $webPath,
                    'size' => $file['size']
                ]
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to write uploaded file.']);
        }
    }

    public function verifyMedia()
    {
        header('Content-Type: application/json');
        $this->getStudioIdOrDie();

        $bookingId = isset($_POST['booking_id']) ? (int)$_POST['booking_id'] : 0;
        $source = isset($_POST['source']) ? $_POST['source'] : 'client';
        $isLocked = isset($_POST['is_locked']) ? (int)$_POST['is_locked'] : 1;

        if (!$bookingId) {
            echo json_encode(['status' => 'error', 'message' => 'Missing booking ID']);
            return;
        }

        $col = ($source === 'client') ? 'client_booking_id' : 'booking_id';

        $stmt = $this->db->prepare("UPDATE booking_media SET is_locked = ? WHERE $col = ?");
        $stmt->execute([$isLocked, $bookingId]);

        echo json_encode(['status' => 'success']);
    }

    public function updateKanban()
    {
        header('Content-Type: application/json');
        $this->getStudioIdOrDie();

        $bookingId = isset($_POST['booking_id']) ? (int)$_POST['booking_id'] : 0;
        $source = isset($_POST['source']) ? $_POST['source'] : 'client';
        $status = isset($_POST['status']) ? $_POST['status'] : '';
        $editorId = isset($_POST['editor_id']) && $_POST['editor_id'] !== '' ? (int)$_POST['editor_id'] : null;
        $editorNotes = isset($_POST['editor_notes']) ? trim($_POST['editor_notes']) : null;
        $qaNotes = isset($_POST['qa_notes']) ? trim($_POST['qa_notes']) : null;

        if (!$bookingId || !in_array($status, ['Raw Uploaded', 'In Editing', 'Studio QA Audit', 'Published'])) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid parameters']);
            return;
        }

        $col = ($source === 'client') ? 'client_booking_id' : 'booking_id';

        $stmt = $this->db->prepare("
            UPDATE booking_fulfillments 
            SET status = ?, editor_id = ?, editor_notes = ?, qa_notes = ?
            WHERE $col = ?
        ");
        $stmt->execute([
            $status,
            $editorId,
            $editorNotes,
            $qaNotes,
            $bookingId
        ]);

        echo json_encode(['status' => 'success']);
    }

    /**
     * updateMediaLinks — Persists raw/edited photo storage links and audit status/notes
     * POST /api/studio/production/media/links
     */
    public function updateMediaLinks()
    {
        header('Content-Type: application/json');
        $this->getStudioIdOrDie();

        $bookingId = isset($_POST['booking_id']) ? (int)$_POST['booking_id'] : 0;
        $source = isset($_POST['source']) ? $_POST['source'] : 'client';
        $rawLink = isset($_POST['raw_photos_link']) ? trim($_POST['raw_photos_link']) : null;
        $editedLink = isset($_POST['edited_photos_link']) ? trim($_POST['edited_photos_link']) : null;
        $auditStatus = isset($_POST['audit_status']) ? trim($_POST['audit_status']) : 'Pending Review';
        $auditNotes = isset($_POST['audit_notes']) ? trim($_POST['audit_notes']) : null;

        $validAuditStatuses = ['Pending Review', 'Changes Required', 'Approved for Client Delivery'];

        if (!$bookingId) {
            echo json_encode(['status' => 'error', 'message' => 'Missing booking ID']);
            return;
        }

        if (!in_array($auditStatus, $validAuditStatuses)) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid audit status']);
            return;
        }

        $col = ($source === 'client') ? 'client_booking_id' : 'booking_id';

        // Ensure fulfillment row exists
        $stmt = $this->db->prepare("SELECT id FROM booking_fulfillments WHERE $col = ? LIMIT 1");
        $stmt->execute([$bookingId]);
        $exists = $stmt->fetchColumn();

        if (!$exists) {
            $stmt = $this->db->prepare("INSERT INTO booking_fulfillments ($col, status) VALUES (?, 'Raw Uploaded')");
            $stmt->execute([$bookingId]);
        }

        $stmt = $this->db->prepare("
            UPDATE booking_fulfillments 
            SET raw_photos_link = ?, edited_photos_link = ?, audit_status = ?, audit_notes = ?
            WHERE $col = ?
        ");
        $stmt->execute([
            $rawLink ?: null,
            $editedLink ?: null,
            $auditStatus,
            $auditNotes ?: null,
            $bookingId
        ]);

        echo json_encode(['status' => 'success', 'message' => 'Media links and audit status saved.']);
    }
}
