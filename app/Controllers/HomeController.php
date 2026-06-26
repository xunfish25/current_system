<?php

namespace App\Controllers;

use PDO;

class HomeController {
    private $db;

    public function __construct(PDO $db = null) {
        if ($db === null) {
            $this->db = new PDO('mysql:host=localhost;dbname=current-system;charset=utf8', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        } else {
            $this->db = $db;
        }
    }

    public function index() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: /current-system/');
            exit;
        }

        // Handle search functionality
        $searchQuery = $_GET['search'] ?? '';
        $studios = [];
        
        if (!empty($searchQuery)) {
            // Search for studios by name or location
            $stmt = $this->db->prepare("
                SELECT * FROM entities 
                WHERE type = 'Studio' 
                AND status = 'Active'
                AND (name LIKE ? OR name LIKE ? OR name LIKE ?)
                ORDER BY created_at DESC
            ");
            $searchPattern = "%{$searchQuery}%";
            $stmt->execute([$searchPattern, $searchPattern, $searchPattern]);
            $studios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } else {
            // Fetch all Studio entities to display in the marketplace
            $stmt = $this->db->prepare("SELECT * FROM entities WHERE type = 'Studio' AND status = 'Active' ORDER BY created_at DESC");
            $stmt->execute();
            $studios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        // Fetch lowest package price for each studio to display
        foreach ($studios as &$studio) {
            $stmtPrice = $this->db->prepare("SELECT MIN(price) as min_price FROM studio_packages WHERE entity_id = ?");
            $stmtPrice->execute([$studio['id']]);
            $price = $stmtPrice->fetchColumn();
            $studio['starting_price'] = $price ? $price : null;
        }
        unset($studio);

        require_once __DIR__ . '/../Views/home/homepage.php';
    }

    public function gatekeeper() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        // Debug: Log gatekeeper access
        error_log("[GATEKEEPER] Studio portal accessed");
        error_log("[GATEKEEPER] Session user_id: " . ($_SESSION['user_id'] ?? 'NOT SET'));
        error_log("[GATEKEEPER] Session is_studio_owner: " . ($_SESSION['is_studio_owner'] ?? 'NOT SET'));
        error_log("[GATEKEEPER] Session is_supplier: " . ($_SESSION['is_supplier'] ?? 'NOT SET'));
        
        if (!isset($_SESSION['user_id'])) {
            error_log("[GATEKEEPER] No user_id in session - redirecting to landing page");
            header('Location: /current-system/');
            exit;
        }

        $userId = $_SESSION['user_id'];
        $roleRequested = $_GET['role'] ?? 'Studio_Owner'; // Studio_Owner or Supplier
        
        error_log("[GATEKEEPER] User ID: $userId, Role requested: $roleRequested");

        // 1. Check if user is already approved for this role via session flags
        if ($roleRequested === 'Studio_Owner' && !empty($_SESSION['is_studio_owner'])) {
            error_log("[GATEKEEPER] Session check passed - is_studio_owner is set");
            header('Location: /current-system/studio/dashboard');
            exit;
        }
        if ($roleRequested === 'Supplier' && !empty($_SESSION['is_supplier'])) {
            error_log("[GATEKEEPER] Session check passed - is_supplier is set");
            // Note: We haven't built the supplier dashboard yet, but we'll mock the URL
            header('Location: /current-system/supplier/dashboard');
            exit;
        }

        error_log("[GATEKEEPER] Session check failed - proceeding to employee check");

        // 2. Check if user is an employee trying to access studio portal
        if ($roleRequested === 'Studio_Owner') {
            $userStmt = $this->db->prepare("SELECT hired_at_studio_id FROM users WHERE id = ?");
            $userStmt->execute([$userId]);
            $userData = $userStmt->fetch(PDO::FETCH_ASSOC);
            
            if (!empty($userData['hired_at_studio_id'])) {
                error_log("[GATEKEEPER] Employee check passed - hired_at_studio_id: {$userData['hired_at_studio_id']}");
                // User is employed, redirect to their studio's dashboard
                header('Location: /current-system/studio/dashboard');
                exit;
            } else {
                error_log("[GATEKEEPER] Employee check failed - no hired_at_studio_id");
            }
        }

        // 2. Check if user is a studio owner in database (even if not in session)
        if ($roleRequested === 'Studio_Owner') {
            $userStmt = $this->db->prepare("SELECT is_studio_owner, hired_at_studio_id FROM users WHERE id = ?");
            $userStmt->execute([$userId]);
            $userData = $userStmt->fetch(PDO::FETCH_ASSOC);
            
            error_log("[GATEKEEPER] Database check - is_studio_owner: " . ($userData['is_studio_owner'] ?? 'NULL'));
            error_log("[GATEKEEPER] Database check - hired_at_studio_id: " . ($userData['hired_at_studio_id'] ?? 'NULL'));
            
            // If user is a studio owner in database, allow access
            if ($userData['is_studio_owner'] == 1) {
                error_log("[GATEKEEPER] User is studio owner in DB - redirecting to studio dashboard");
                $_SESSION['is_studio_owner'] = 1;
                header('Location: /current-system/studio/dashboard');
                exit;
            }
            
            // If user is employed at a studio, allow access as employee
            if (!empty($userData['hired_at_studio_id'])) {
                error_log("[GATEKEEPER] User is employee - redirecting to studio dashboard");
                header('Location: /current-system/studio/dashboard');
                exit;
            }
            
            error_log("[GATEKEEPER] User is not studio owner or employee");
        }

        // 3. If not a studio owner/employee, check compliance application
        $stmt = $this->db->prepare("
            SELECT status, admin_notes 
            FROM compliance_applications 
            WHERE user_id = ? AND role_requested = ? 
            ORDER BY created_at DESC LIMIT 1
        ");
        $stmt->execute([$userId, $roleRequested]);
        $application = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$application) {
            // Never applied - redirect to compliance
            header('Location: /current-system/compliance?role=' . urlencode($roleRequested));
            exit;
        }

        $status = $application['status'];

        if ($status === 'pending') {
            // Show a pending modal/status page
            header('Location: /current-system/my-application?role=' . urlencode($roleRequested));
            exit;
        }

        if ($status === 'revision') {
            // Needs revision
            header('Location: /current-system/my-application?role=' . urlencode($roleRequested));
            exit;
        }

        if ($status === 'approved') {
            // Approved but session wasn't updated? Update session and redirect
            if ($roleRequested === 'Studio_Owner') {
                $_SESSION['is_studio_owner'] = 1;
                header('Location: /current-system/studio/dashboard');
            } else {
                $_SESSION['is_supplier'] = 1;
                header('Location: /current-system/supplier/dashboard');
            }
            exit;
        }

        // Fallback - only if none of the above conditions met
        error_log("[GATEKEEPER] Fallback - redirecting to homepage (no studio access)");
        header('Location: /current-system/homepage');
        exit;
    }

    public function bookings() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: /current-system/');
            exit;
        }

        $userId = $_SESSION['user_id'];
        
        try {
            require_once __DIR__ . '/PayMongoController.php';
            $payMongo = new PayMongoController($this->db);
            $payMongo->syncUserPendingBookings((int) $userId);

            // Auto-archive past bookings (move past bookings to completed status if not already completed or cancelled)
            $this->db->exec("
                UPDATE client_bookings 
                SET status = 'COMPLETED', updated_at = NOW() 
                WHERE shoot_date < CURRENT_DATE() 
                  AND status NOT IN ('COMPLETED', 'CANCELLED')
            ");

            // Fetch user's bookings with studio and package details
            $stmt = $this->db->prepare("
                SELECT cb.*, e.name as studio_name, e.profile_picture as studio_logo,
                       sp.name as package_name, sp.price as package_price
                FROM client_bookings cb
                JOIN entities e ON cb.studio_id = e.id
                LEFT JOIN studio_packages sp ON cb.package_id = sp.id
                WHERE cb.client_user_id = ?
                ORDER BY cb.shoot_date ASC, cb.shoot_time ASC
            ");
            $stmt->execute([$userId]);
            $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Fetch user's payment transactions
            $stmtTx = $this->db->prepare("
                SELECT fi.*, cb.shoot_type, cb.payment_type, cb.notes, e.name as studio_name
                FROM finance_income fi
                JOIN client_bookings cb ON fi.client_booking_id = cb.id
                JOIN entities e ON fi.entity_id = e.id
                WHERE cb.client_user_id = ?
                ORDER BY fi.created_at DESC
            ");
            $stmtTx->execute([$userId]);
            $transactions = $stmtTx->fetchAll(PDO::FETCH_ASSOC);

            require_once __DIR__ . '/../Models/SessionReminderModel.php';
            $reminderModel = new \App\Models\SessionReminderModel($this->db);
            $sessionNotifications = $reminderModel->getNotificationsForUser((int) $userId, 'customer', 25);

            require_once __DIR__ . '/../Views/home/bookings.php';
        } catch (PDOException $e) {
            error_log("[BOOKINGS_ERROR] " . $e->getMessage());
            echo "A system error occurred. Please try again later.";
        }
    }

    public function jobs() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: /current-system/');
            exit;
        }

        $userId = $_SESSION['user_id'];
        
        // Check if user is employed
        $userStmt = $this->db->prepare("SELECT hired_at_studio_id, e.name as studio_name FROM users u LEFT JOIN entities e ON u.hired_at_studio_id = e.id WHERE u.id = ?");
        $userStmt->execute([$userId]);
        $userData = $userStmt->fetch(PDO::FETCH_ASSOC);
        
        $isEmployed = !empty($userData['hired_at_studio_id']);
        $employerStudio = $userData['studio_name'] ?? '';

        // Fetch active jobs for the marketplace with application status
        $stmt = $this->db->prepare("
            SELECT j.*, e.name as studio_name,
                   CASE WHEN ja.id IS NOT NULL THEN 1 ELSE 0 END as has_applied
            FROM jobs j
            JOIN entities e ON j.entity_id = e.id
            LEFT JOIN job_applications ja ON j.id = ja.job_id AND ja.user_id = ?
            WHERE j.status = 'Open' 
            AND (j.closing_date IS NULL OR j.closing_date >= CURRENT_DATE)
            ORDER BY j.created_at DESC
        ");
        $stmt->execute([$userId]);
        $marketplaceJobs = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Set variables for view
        $isEmployed = !empty($userData['hired_at_studio_id']);
        $employerStudio = $userData['studio_name'] ?? '';

        // Load view
        require_once __DIR__ . '/../Views/home/jobs.php';
    }

    public function viewReceipt() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: /current-system/');
            exit;
        }

        $no = $_GET['no'] ?? '';
        $bookingId = $_GET['booking_id'] ?? '';

        $payment = null;
        $booking = null;

        if (!empty($no)) {
            // Fetch by receipt number
            $stmt = $this->db->prepare("
                SELECT * FROM finance_income 
                WHERE receipt_url LIKE ? OR receipt_url = ? 
                LIMIT 1
            ");
            $likeNo = "%no=" . $no;
            $stmt->execute([$likeNo, $no]);
            $payment = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($payment && !empty($payment['client_booking_id'])) {
                $bookingId = $payment['client_booking_id'];
            }
        }

        if (!empty($bookingId)) {
            // Fetch booking details
            $stmt = $this->db->prepare("
                SELECT cb.*, e.name as studio_name, sp.name as package_name, sp.price as package_price
                FROM client_bookings cb
                JOIN entities e ON cb.studio_id = e.id
                LEFT JOIN studio_packages sp ON cb.package_id = sp.id
                WHERE cb.id = ? OR cb.paymongo_session_id = ?
                LIMIT 1
            ");
            $stmt->execute([$bookingId, $bookingId]);
            $booking = $stmt->fetch(PDO::FETCH_ASSOC);
        }

        if (!$booking) {
            echo "Receipt or booking not found.";
            return;
        }

        // If payment wasn't found by receipt number but we have booking, get the last payment for this booking
        if (!$payment) {
            $stmt = $this->db->prepare("
                SELECT * FROM finance_income 
                WHERE client_booking_id = ? OR client_booking_id = ? 
                ORDER BY created_at DESC LIMIT 1
            ");
            $stmt->execute([$booking['id'], $booking['paymongo_session_id']]);
            $payment = $stmt->fetch(PDO::FETCH_ASSOC);
        }

        // Load the view
        require_once __DIR__ . '/../Views/home/receipt.php';
    }

    public function updatePortfolioConsent() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        header('Content-Type: application/json');
        
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        $userId = $_SESSION['user_id'];
        $bookingId = filter_input(INPUT_POST, 'booking_id', FILTER_VALIDATE_INT);
        $consent = trim($_POST['portfolio_consent'] ?? '');
        $constraints = trim($_POST['portfolio_constraints'] ?? '');

        if (!$bookingId || !in_array($consent, ['Granted', 'Restricted', 'Denied'], true)) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid inputs']);
            return;
        }

        try {
            // Verify ownership
            $stmt = $this->db->prepare("SELECT id FROM client_bookings WHERE id = ? AND client_user_id = ?");
            $stmt->execute([$bookingId, $userId]);
            if (!$stmt->fetch()) {
                echo json_encode(['status' => 'error', 'message' => 'Booking not found or access denied']);
                return;
            }

            $this->db->beginTransaction();

            // Update client_bookings
            $stmt1 = $this->db->prepare("UPDATE client_bookings SET portfolio_consent = ?, portfolio_constraints = ?, updated_at = NOW() WHERE id = ?");
            $stmt1->execute([$consent, $constraints ?: null, $bookingId]);

            // Update bookings
            $stmt2 = $this->db->prepare("UPDATE bookings SET portfolio_consent = ?, portfolio_constraints = ? WHERE id = ?");
            $stmt2->execute([$consent, $constraints ?: null, $bookingId]);

            $this->db->commit();
            echo json_encode(['status' => 'success']);
        } catch (\Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
        }
    }
}

