<?php

namespace App\Controllers;

use PDO;
require_once __DIR__ . '/../config/email.php';
use Exception;

class StudioController {
    private $db;

    public function __construct(PDO $db = null) {
        // Fallback for direct instantiation if container isn't used
        if ($db === null) {
            $this->db = new PDO('mysql:host=localhost;dbname=current-system;charset=utf8', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        } else {
            $this->db = $db;
        }
    }

    // ─── Public Studio Profile Page ────────────────────────────────────────────
    public function studioProfile(int $studioId) {
        if (session_status() === PHP_SESSION_NONE) session_start();

        // Fetch the studio entity
        $stmt = $this->db->prepare("
            SELECT e.*,
                   CONCAT(TRIM(u.first_name),' ',TRIM(u.last_name)) as owner_name,
                   CONCAT(TRIM(u.first_name),' ',TRIM(u.last_name)) as owner_display_name
            FROM entities e
            JOIN users u ON e.owner_id = u.id
            WHERE e.id = ? AND e.type = 'Studio'
            LIMIT 1
        ");
        $stmt->execute([$studioId]);
        $studio = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$studio) {
            http_response_code(404);
            echo "<h1 style='color:red;font-family:sans-serif'>Studio not found.</h1>";
            return;
        }

        // Fetch active service packages
        $pkgStmt = $this->db->prepare("
            SELECT * FROM studio_packages
            WHERE entity_id = ? AND is_active = 1
            ORDER BY created_at DESC
        ");
        $pkgStmt->execute([$studioId]);
        $packages = $pkgStmt->fetchAll(PDO::FETCH_ASSOC);

        $allPkgStmt = $this->db->prepare("
            SELECT * FROM studio_packages
            WHERE entity_id = ?
            ORDER BY created_at DESC
        ");
        $allPkgStmt->execute([$studioId]);
        $allPackages = $allPkgStmt->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ . '/../Models/GalleryModel.php';
        $galleryModel = new \App\Models\GalleryModel($this->db);
        $galleryModel->ensureTables();
        $galleryModel->migrateFromLegacyJson($studioId);
        $galleryModel->backfillAllPackageImages($studioId);
        $galleryItems = $galleryModel->getByEntity($studioId);

        require_once __DIR__ . '/../Models/ProfileTrafficModel.php';
        $trafficModel = new \App\Models\ProfileTrafficModel($this->db);
        $skipTrack = false;
        if (isset($_SESSION['user_id']) && (int) $studio['owner_id'] === (int) $_SESSION['user_id']) {
            $skipTrack = true;
        }
        if (!$skipTrack) {
            $visitorIp = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
            $sessionToken = session_id() ?: null;
            $trafficModel->recordView($studioId, $visitorIp, $sessionToken);
        }

        require_once __DIR__ . '/../Views/home/studio_profile.php';
    }

    public function messages() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) { header('Location: /current-system/'); exit; }
        
        $entityId = $this->getActiveEntityId();
        $stmt = $this->db->prepare("SELECT * FROM entities WHERE id = ?");
        $stmt->execute([$entityId]);
        $entity = $stmt->fetch(PDO::FETCH_ASSOC);

        require __DIR__ . '/../Views/studio/messages.php';
    }

    public function dashboard() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Debug: Log studio dashboard access
        error_log("[STUDIO_DASHBOARD] Studio dashboard accessed");
        error_log("[STUDIO_DASHBOARD] Session user_id: " . ($_SESSION['user_id'] ?? 'NOT SET'));
        error_log("[STUDIO_DASHBOARD] Session is_studio_owner: " . ($_SESSION['is_studio_owner'] ?? 'NOT SET'));
        error_log("[STUDIO_DASHBOARD] Session is_admin: " . ($_SESSION['is_admin'] ?? 'NOT SET'));

        if (!isset($_SESSION['user_id'])) {
            error_log("[STUDIO_DASHBOARD] No user_id in session - redirecting to landing page");
            header('Location: /current-system/');
            exit;
        }

        $userId = $_SESSION['user_id'];
        error_log("[STUDIO_DASHBOARD] User ID: $userId - proceeding with dashboard access");
        
        // Check if user is an employee and get their studio
        $userStmt = $this->db->prepare("SELECT hired_at_studio_id FROM users WHERE id = ?");
        $userStmt->execute([$userId]);
        $userData = $userStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($userData['hired_at_studio_id']) {
            // Employee accessing their hired studio's dashboard
            $entityId = $userData['hired_at_studio_id'];
            $isEmployee = true;
            $isOwner = false;
            
            // Get user permissions and job title
            $userPermissions = $this->getUserPermissions($userId, $entityId);
            
            // Debug: Log permissions to ensure they're being used
            error_log("[DASHBOARD] User $userId permissions: " . json_encode($userPermissions));
            
            // Get employee job title and check if admin
            $jobTitleStmt = $this->db->prepare("SELECT job_title, is_admin FROM users WHERE id = ?");
            $jobTitleStmt->execute([$userId]);
            $userInfo = $jobTitleStmt->fetch(PDO::FETCH_ASSOC);
            $userJobTitle = $userInfo['is_admin'] ? 'Administrator' : $userInfo['job_title'];
            
            // Allow employees to access dashboard even without permissions
            // Modules will show as locked/greyed-out based on permissions
            
            // Get studio info for employee
            $studioStmt = $this->db->prepare("SELECT * FROM entities WHERE id = ?");
            $studioStmt->execute([$entityId]);
            $entity = $studioStmt->fetch(PDO::FETCH_ASSOC);
            
        } else {
            // Studio owner accessing their own dashboard
            error_log("[STUDIO_DASHBOARD] Checking if user $userId is a studio owner using session flag");
            // Simplified: Use session flag instead of entities table
            if (empty($_SESSION['is_studio_owner'])) {
                error_log("[STUDIO_DASHBOARD] User $userId is not a studio owner (session flag) - redirecting to landing page");
                header('Location: /current-system/');
                exit;
            }
            error_log("[STUDIO_DASHBOARD] User $userId confirmed as studio owner using session flag");
            
            $entity = $this->getOrCreateEntity($userId);
            $isEmployee = false;
            $isOwner = true;
            $userPermissions = [
                'Financial Management' => true,
                'HR & Staffing' => true,
                'Booking & Pipeline Management' => true,
                'Equipment & Inventory' => true,
                'Service Catalog & Packages' => true,
                'Production & Fulfillment' => true
            ];
            $entityId = $entity['id'];
            
            // Check if studio owner is also an admin
            $adminStmt = $this->db->prepare("SELECT is_admin FROM users WHERE id = ?");
            $adminStmt->execute([$userId]);
            $isAdmin = $adminStmt->fetchColumn();
            $userJobTitle = $isAdmin ? 'Administrator' : 'Studio Owner';
        }

        if (!$entity) {
            die("Critical Error: Unable to locate or construct your Business Entity.");
        }

        // Fetch Summary Data for Dashboard

        // Bookings count (Unified)
        $stmtInq = $this->db->prepare("SELECT COUNT(*) FROM client_bookings WHERE studio_id = ? AND status IN ('INQUIRY', 'Inquiry')");
        $stmtInq->execute([$entityId]);
        $totalInquiries = (int)$stmtInq->fetchColumn();

        $stmtConf = $this->db->prepare("SELECT COUNT(*) FROM client_bookings WHERE studio_id = ? AND status NOT IN ('INQUIRY', 'Inquiry', 'COMPLETED', 'CANCELLED')");
        $stmtConf->execute([$entityId]);
        $totalConfirmed = (int)$stmtConf->fetchColumn();

        $activeBookings = $totalInquiries + $totalConfirmed;

        // Job postings count
        $stmtJobs = $this->db->prepare("SELECT COUNT(*) as count FROM jobs WHERE entity_id = ? AND status = 'Open'");
        $stmtJobs->execute([$entityId]);
        $openJobs = $stmtJobs->fetchColumn();

        // Pending Media Audits
        $pendingAudits = 0;
        try {
            $stmtAudits = $this->db->prepare("
                SELECT COUNT(*) FROM booking_fulfillments bf
                INNER JOIN client_bookings cb ON (bf.client_booking_id = cb.id OR bf.booking_id = cb.id)
                WHERE cb.studio_id = ? AND bf.audit_status = 'Pending Review'
            ");
            $stmtAudits->execute([$entityId]);
            $pendingAudits = (int) $stmtAudits->fetchColumn();
        } catch (\Exception $e) {
            $pendingAudits = 0;
        }

        // Net Profit — synced to Current Month Take Home Profit engine
        require_once __DIR__ . '/../Models/FinanceModel.php';
        $financeModel = new \App\Models\FinanceModel($this->db);
        $dashboardMetrics = $financeModel->getDashboardMetrics($entityId);
        $netProfit = $dashboardMetrics['take_home_profit'];

        // Studio profile traffic analytics
        require_once __DIR__ . '/../Models/ProfileTrafficModel.php';
        $trafficModel = new \App\Models\ProfileTrafficModel($this->db);
        $trafficStats = $trafficModel->getStats($entityId);

        // Set session variables for dashboard (avoid duplication)
        if (!isset($_SESSION['is_studio_owner']) || $_SESSION['is_studio_owner'] !== $isOwner) {
            $_SESSION['is_studio_owner'] = $isOwner;
        }
        $_SESSION['permissions'] = $this->mapPermissionsForDashboard($userPermissions);

        // Prepare data for view
        $viewData = [
            'activeBookings' => $activeBookings,
            'openJobs' => $openJobs,
            'pendingAudits' => $pendingAudits,
            'netProfit' => $netProfit,
            'trafficStats' => $trafficStats,
            'totalInquiries' => $totalInquiries,
            'totalConfirmed' => $totalConfirmed,
            'entity' => $entity,
            'isEmployee' => $isEmployee,
            'isOwner' => $isOwner,
            'userPermissions' => $userPermissions,
            'entityId' => $entityId,
            'userJobTitle' => $userJobTitle ?? 'Studio Owner'
        ];

        // Extract variables for view
        extract($viewData);

        // Render Dashboard UI with RBAC support
        require_once __DIR__ . '/../Views/studio/dashboard.php';
    }

    private function mapPermissionsForDashboard($userPermissions) {
        $mappedPermissions = [];
        
        foreach ($userPermissions as $module => $hasAccess) {
            switch ($module) {
                case 'Financial Management':
                    $mappedPermissions['finance_access'] = $hasAccess;
                    break;
                case 'HR & Staffing':
                    $mappedPermissions['hr_access'] = $hasAccess;
                    break;
                case 'Booking & Pipeline Management':
                    $mappedPermissions['bookings_access'] = $hasAccess;
                    break;
                case 'Equipment & Inventory':
                    $mappedPermissions['inventory_access'] = $hasAccess;
                    break;
                case 'Service Catalog & Packages':
                    $mappedPermissions['services_access'] = $hasAccess;
                    break;
                case 'Production & Fulfillment':
                    $mappedPermissions['production_access'] = $hasAccess;
                    break;
                case 'Equipment Marketplace':
                    $mappedPermissions['marketplace_access'] = $hasAccess;
                    break;
                case 'Product Recommendations':
                    $mappedPermissions['recommendations_access'] = $hasAccess;
                    break;
            }
        }
        
        return $mappedPermissions;
    }

    private function getOrCreateEntity($userId) {
        $stmt = $this->db->prepare("SELECT * FROM entities WHERE owner_id = ? AND type = 'Studio'");
        $stmt->execute([$userId]);
        $entity = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($entity) {
            return $entity;
        }

        // Auto-create entity using compliance application data
        $stmtApp = $this->db->prepare("
            SELECT profile_json 
            FROM compliance_applications 
            WHERE user_id = ? AND status = 'approved' AND role_requested = 'Studio_Owner'
            ORDER BY created_at DESC LIMIT 1
        ");
        $stmtApp->execute([$userId]);
        $app = $stmtApp->fetch(PDO::FETCH_ASSOC);

        $businessName = "My Studio";
        if ($app && $app['profile_json']) {
            $profile = json_decode($app['profile_json'], true);
            if (!empty($profile['business_name'])) {
                $businessName = $profile['business_name'];
            }
        }

        $stmt = $this->db->prepare("INSERT INTO entities (owner_id, name, type) VALUES (?, ?, 'Studio')");
        $stmt->execute([$userId, $businessName]);
        $id = $this->db->lastInsertId();
        return ['id' => $id, 'name' => $businessName];
    }

    public function checkoutOrderForm() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: /current-system/');
            exit;
        }

        $userId = $_SESSION['user_id'];
        $entity = $this->getOrCreateEntity($userId);
        $isOwner = $_SESSION['is_studio_owner'] ?? false;

        require __DIR__ . '/../Views/studio/checkout_order_form.php';
    }

    private function getActiveEntityId() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) return null;

        // Check if user is an employee
        $userStmt = $this->db->prepare("SELECT hired_at_studio_id FROM users WHERE id = ?");
        $userStmt->execute([$userId]);
        $userData = $userStmt->fetch(PDO::FETCH_ASSOC);
        
        $entityId = null;
        if ($userData && $userData['hired_at_studio_id']) {
            $entityId = $userData['hired_at_studio_id'];
            error_log("[ENTITY_ID] Resolved for Employee $userId: $entityId");
        } else {
            $entity = $this->getOrCreateEntity($userId);
            $entityId = $entity['id'];
            error_log("[ENTITY_ID] Resolved for Owner $userId: $entityId");
        }
        
        return $entityId;
    }


    private function hasPermission($userId, $studioId, $moduleName) {
        try {
            $stmt = $this->db->prepare("
                SELECT COALESCE(is_allowed, can_access) as is_allowed FROM studio_permissions 
                WHERE user_id = ? AND studio_id = ? AND module_name = ?
            ");
            $stmt->execute([$userId, $studioId, $moduleName]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result && (bool)$result['is_allowed'];
        } catch (PDOException $e) {
            return false;
        }
    }

    private function getUserPermissions($userId, $studioId) {
        try {
            $stmt = $this->db->prepare("
                SELECT module_name, COALESCE(is_allowed, can_access) as is_allowed FROM studio_permissions 
                WHERE user_id = ? AND studio_id = ?
            ");
            $stmt->execute([$userId, $studioId]);
            $permissions = [];
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $perm) {
                $permissions[$perm['module_name']] = (bool)$perm['is_allowed'];
            }
            return $permissions;
        } catch (PDOException $e) {
            return [];
        }
    }

    public function checkModuleAccess($moduleName) {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: /current-system/login');
            exit;
        }

        $userId = $_SESSION['user_id'];

        // Check if user is actually a studio owner by checking database
        $ownerStmt = $this->db->prepare("SELECT id FROM entities WHERE owner_id = ? AND type = 'Studio'");
        $ownerStmt->execute([$userId]);
        $studio = $ownerStmt->fetch();
        if ($studio) {
            return true; // Studio owners have access to everything
        }

        // Check if user is an employee by checking database
        $userStmt = $this->db->prepare("SELECT hired_at_studio_id FROM users WHERE id = ?");
        $userStmt->execute([$userId]);
        $userData = $userStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($userData['hired_at_studio_id']) {
            return $this->hasPermission($userId, $userData['hired_at_studio_id'], $moduleName);
        }

        return false;
    }

    public function hr() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: /current-system/login');
            exit;
        }

        // Check module access using the centralized method
        if (!$this->checkModuleAccess('HR & Staffing')) {
            // Allow access to module even without permissions - will show as locked on dashboard
            // No redirect needed
        }

        try {
            $entity = $this->getOrCreateEntity($_SESSION['user_id']);
            $entityId = $entity['id'];

            // Get jobs for this studio
            $jobsStmt = $this->db->prepare("
                SELECT j.*, 
                       COUNT(ja.id) as applicant_count,
                       CASE 
                           WHEN j.closing_date < CURDATE() THEN 'Closed'
                           WHEN j.closing_date = CURDATE() THEN 'Closing Today'
                           ELSE 'Open'
                       END as display_status
                FROM jobs j
                LEFT JOIN job_applications ja ON j.id = ja.job_id
                WHERE j.entity_id = ?
                GROUP BY j.id
                ORDER BY j.created_at DESC
            ");
            $jobsStmt->execute([$entityId]);
            $jobs = $jobsStmt->fetchAll(PDO::FETCH_ASSOC);

            // Get applications for this studio's jobs
            $applicationsStmt = $this->db->prepare("
                SELECT ja.*, j.title as job_title, CONCAT(u.first_name, ' ', u.last_name) as full_name, u.email
                FROM job_applications ja
                JOIN jobs j ON ja.job_id = j.id
                JOIN users u ON ja.user_id = u.id
                WHERE j.entity_id = ?
                ORDER BY ja.created_at DESC
            ");
            $applicationsStmt->execute([$entityId]);
            $applications = $applicationsStmt->fetchAll(PDO::FETCH_ASSOC);

            // Get employees for this studio (users hired by this studio)
            $employeesStmt = $this->db->prepare("
                SELECT 
                    u.id as user_id,
                    CONCAT(u.first_name, ' ', u.last_name) as full_name,
                    u.email,
                    j.title as job_title,
                    ja.created_at as hired_at
                FROM users u
                JOIN job_applications ja ON u.id = ja.user_id
                JOIN jobs j ON ja.job_id = j.id
                WHERE u.hired_at_studio_id = ? AND ja.status = 'Hired'
                ORDER BY ja.created_at DESC
            ");
            $employeesStmt->execute([$entityId]);
            $employees = $employeesStmt->fetchAll(PDO::FETCH_ASSOC);

            // Pass data to view
            $entityData = [
                'entity' => $entity,
                'jobs' => $jobs,
                'applications' => $applications,
                'employees' => $employees
            ];
            
            require __DIR__ . '/../Views/studio/hr.php';
        } catch (PDOException $e) {
            error_log("HR Dashboard Error: " . $e->getMessage());
            require __DIR__ . '/../Views/studio/hr.php';
        }
    }

    public function createJob() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id']) || !$_SESSION['is_studio_owner']) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        $entity = $this->getOrCreateEntity($_SESSION['user_id']);
        $entityId = $entity['id'];
        
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid JSON']);
            return;
        }

        $title = $input['title'] ?? '';
        $description = $input['description'] ?? '';
        $responsibilities = json_encode($input['responsibilities'] ?? []);
        $openings = $input['openings'] ?? 1;
        $closingDate = $input['closing_date'] ?? null;
        $minPay = $input['min_pay'] ?? 0;
        $maxPay = $input['max_pay'] ?? 0;
        $hidePay = $input['hide_pay'] ?? 0;
        $payPeriod = $input['pay_period'] ?? 'Monthly';
        $workweek = json_encode($input['workweek'] ?? []);
        $shift = json_encode($input['shift'] ?? []);
        $duration = $input['duration'] ?? '';
        $minEducation = $input['min_education'] ?? '';
        $minExperienceYears = $input['min_experience_years'] ?? 0;
        $minExperienceMonths = $input['min_experience_months'] ?? 0;
        $licenseCertification = $input['license_certification'] ?? '';
        $supervisoryExperience = $input['supervisory_experience'] ?? 0;

        try {
            $stmt = $this->db->prepare("
                INSERT INTO jobs (
                    entity_id, title, description, responsibilities, openings, closing_date,
                    min_pay, max_pay, hide_pay, pay_period, workweek, shift, duration,
                    min_education, min_experience_years, min_experience_months,
                    license_certification, supervisory_experience, status
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Open')
            ");
            
            if ($stmt->execute([
                $entityId, $title, $description, $responsibilities, $openings, $closingDate,
                $minPay, $maxPay, $hidePay, $payPeriod, $workweek, $shift, $duration,
                $minEducation, $minExperienceYears, $minExperienceMonths,
                $licenseCertification, $supervisoryExperience
            ])) {
                echo json_encode(['status' => 'success', 'message' => 'Job created successfully']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to create job']);
            }
        } catch (PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
        }
    }

    public function getJob($jobId) {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id']) || !$_SESSION['is_studio_owner']) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        $userId = $_SESSION['user_id'];
        $entity = $this->getOrCreateEntity($userId);
        $entityId = $entity['id'];

        try {
            $stmt = $this->db->prepare("
                SELECT * FROM jobs 
                WHERE id = ? AND entity_id = ?
            ");
            $stmt->execute([$jobId, $entityId]);
            $job = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($job) {
                error_log('Job data from DB: ' . print_r($job, true));
                echo json_encode(['success' => true, 'job' => $job]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Job not found']);
            }
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
    }

    public function updateJob() {
        header('Content-Type: application/json');
        
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Not authenticated']);
            return;
        }

        $userId = $_SESSION['user_id'];
        error_log("UpdateJob called by user: $userId");
        
        try {
            $entity = $this->getOrCreateEntity($userId);
            $entityId = $entity['id'];
            error_log("Entity ID: $entityId");
        } catch (Exception $e) {
            error_log("Error getting entity: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error getting entity: ' . $e->getMessage()]);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            echo json_encode(['success' => false, 'message' => 'Invalid JSON']);
            return;
        }

        $jobId = $input['id'] ?? '';
        $title = $input['title'] ?? '';
        $description = $input['description'] ?? '';
        $responsibilities = json_encode($input['responsibilities'] ?? []);
        $openings = $input['openings'] ?? 1;
        $closingDate = $input['closing_date'] ?? null;
        $minPay = $input['min_pay'] ?? 0;
        $maxPay = $input['max_pay'] ?? 0;
        $hidePay = $input['hide_pay'] ?? 0;
        $payPeriod = $input['pay_period'] ?? 'Monthly';
        $workweek = json_encode($input['workweek'] ?? []);
        $shift = json_encode($input['shift'] ?? []);
        $duration = $input['duration'] ?? '';
        $minEducation = $input['min_education'] ?? '';
        $minExperienceYears = $input['min_experience_years'] ?? 0;
        $minExperienceMonths = $input['min_experience_months'] ?? 0;
        $licenseCertification = $input['license_certification'] ?? '';
        $supervisoryExperience = $input['supervisory_experience'] ?? 0;

        if (!$jobId) {
            echo json_encode(['success' => false, 'message' => 'Job ID is required']);
            return;
        }

        // Verify job belongs to this studio
        $verifyStmt = $this->db->prepare("SELECT id FROM jobs WHERE id = ? AND entity_id = ?");
        $verifyStmt->execute([$jobId, $entityId]);
        if (!$verifyStmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Job not found or unauthorized']);
            return;
        }

        // Status sync logic: if closing date has passed, set status to 'Open'
        $status = 'Open';
        if ($closingDate && strtotime($closingDate) < time()) {
            $status = 'Open'; // Reset to Open if editing an expired job
        }

        try {
            // Handle responsibilities
            $responsibilities = $input['responsibilities'] ?? [];
            if (is_array($responsibilities)) {
                $responsibilitiesJson = json_encode($responsibilities);
            } else {
                $responsibilitiesJson = json_encode([]);
            }
            
            $stmt = $this->db->prepare("
                UPDATE jobs SET 
                    title = ?, description = ?, responsibilities = ?, openings = ?, closing_date = ?, status = ?
                WHERE id = ? AND entity_id = ?
            ");
            
            if ($stmt->execute([
                $title, $description, $responsibilitiesJson, $openings, $closingDate, $status, $jobId, $entityId
            ])) {
                echo json_encode(['success' => true, 'message' => 'Job updated successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update job']);
            }
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
    }

    public function toggleJobStatus() {
        header('Content-Type: application/json');
        
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Not authenticated']);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            echo json_encode(['success' => false, 'message' => 'Invalid JSON']);
            return;
        }

        $jobId = $input['id'] ?? '';
        $newStatus = $input['status'] ?? '';

        if (!$jobId || !in_array($newStatus, ['Open', 'Closed'])) {
            echo json_encode(['success' => false, 'message' => 'Invalid input']);
            return;
        }

        $userId = $_SESSION['user_id'];
        
        try {
            $entity = $this->getOrCreateEntity($userId);
            $entityId = $entity['id'];

            // Verify job belongs to this studio
            $verifyStmt = $this->db->prepare("SELECT id FROM jobs WHERE id = ? AND entity_id = ?");
            $verifyStmt->execute([$jobId, $entityId]);
            if (!$verifyStmt->fetch()) {
                echo json_encode(['success' => false, 'message' => 'Job not found or unauthorized']);
                return;
            }

            // Update job status
            $stmt = $this->db->prepare("UPDATE jobs SET status = ? WHERE id = ? AND entity_id = ?");
            
            if ($stmt->execute([$newStatus, $jobId, $entityId])) {
                echo json_encode(['success' => true, 'message' => 'Job status updated successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update job status']);
            }
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
    }

    public function getApplication($applicationId) {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id']) || !$_SESSION['is_studio_owner']) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        $userId = $_SESSION['user_id'];
        $entity = $this->getOrCreateEntity($userId);
        $entityId = $entity['id'];

        try {
            $stmt = $this->db->prepare("
                SELECT ja.*, j.title as job_title, u.email as user_email
                FROM job_applications ja
                JOIN jobs j ON ja.job_id = j.id
                JOIN users u ON ja.user_id = u.id
                WHERE ja.id = ? AND j.entity_id = ?
            ");
            $stmt->execute([$applicationId, $entityId]);
            $application = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($application) {
                echo json_encode(['success' => true, 'application' => $application]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Application not found']);
            }
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
    }

    public function scheduleInterview() {
        // Clear any buffered output to ensure clean JSON
        if (ob_get_level()) ob_end_clean();
        ob_start();
        
        error_log("[INTERVIEW SCHEDULE] Method called - starting interview scheduling");
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id']) || !$_SESSION['is_studio_owner']) {
            error_log("[INTERVIEW SCHEDULE] Unauthorized - user not logged in or not studio owner");
            ob_clean();
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }
        error_log("[INTERVIEW SCHEDULE] User authorized - proceeding with scheduling");

        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            ob_clean();
            echo json_encode(['success' => false, 'message' => 'Invalid JSON']);
            return;
        }

        $applicationId = $input['application_id'] ?? 0;
        $interviewDate = $input['interview_date'] ?? '';
        $platform = $input['platform'] ?? '';
        $meetingLink = $input['meeting_link'] ?? '';
        $meetingPassword = $input['meeting_password'] ?? '';
        $interviewNotes = $input['interview_notes'] ?? '';

        // Debug logging
        error_log("[INTERVIEW SCHEDULE] Received data: " . json_encode($input));
        error_log("[INTERVIEW SCHEDULE] Parsed: applicationId=$applicationId, date=$interviewDate, platform=$platform, link=$meetingLink");

        // More flexible validation - meeting link might not always be required
        if (!$applicationId || !$interviewDate || !$platform) {
            echo json_encode(['success' => false, 'message' => 'Application ID, interview date, and platform are required']);
            return;
        }

        $userId = $_SESSION['user_id'];
        $entity = $this->getOrCreateEntity($userId);
        $entityId = $entity['id'];

        try {
            // Verify application belongs to this studio
            $verifyStmt = $this->db->prepare("
                SELECT ja.id 
                FROM job_applications ja
                JOIN jobs j ON ja.job_id = j.id
                WHERE ja.id = ? AND j.entity_id = ?
            ");
            $verifyStmt->execute([$applicationId, $entityId]);
            if (!$verifyStmt->fetch()) {
                echo json_encode(['success' => false, 'message' => 'Application not found or unauthorized']);
                return;
            }

            // Get application details with candidate and job information
            $appStmt = $this->db->prepare("
                SELECT ja.*, j.title as job_title, u.email as candidate_email, CONCAT(u.first_name, ' ', u.last_name) as candidate_name, e.name as studio_name
                FROM job_applications ja
                JOIN jobs j ON ja.job_id = j.id
                JOIN users u ON ja.user_id = u.id
                JOIN entities e ON j.entity_id = e.id
                WHERE ja.id = ? AND j.entity_id = ?
            ");
            $appStmt->execute([$applicationId, $entityId]);
            $application = $appStmt->fetch(PDO::FETCH_ASSOC);

            if (!$application) {
                error_log("[INTERVIEW SCHEDULE] Application not found for ID: $applicationId");
                echo json_encode(['success' => false, 'message' => 'Application not found']);
                return;
            }

            error_log("[INTERVIEW SCHEDULE] Found application: " . json_encode($application));

            // Create interview record with enhanced fields
            $interviewStmt = $this->db->prepare("
                INSERT INTO interviews (application_id, job_id, candidate_id, studio_id, interview_date, platform, meeting_link, meeting_password, interview_notes, scheduled_by, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Scheduled')
            ");
            
            if ($interviewStmt->execute([
                $applicationId, $application['job_id'], $application['user_id'], $entityId,
                $interviewDate, $platform, $meetingLink, $meetingPassword, $interviewNotes, $userId
            ])) {
                // Update application status to "Invited" after sending interview invite
                $updateStmt = $this->db->prepare("UPDATE job_applications SET status = 'Invited' WHERE id = ?");
                $updateStmt->execute([$applicationId]);

                // Send enhanced email notification
                error_log("[INTERVIEW SCHEDULE] About to send email to candidate");
                $this->sendEnhancedInterviewEmail($application, $interviewDate, $platform, $meetingLink, $meetingPassword, $interviewNotes);
                error_log("[INTERVIEW SCHEDULE] Email sending completed");

                echo json_encode(['success' => true, 'message' => 'Interview scheduled successfully. Email notification sent to candidate.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to schedule interview']);
            }
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
    }

    public function hireCandidate() {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id']) || !$_SESSION['is_studio_owner']) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            echo json_encode(['success' => false, 'message' => 'Invalid JSON']);
            return;
        }

        $applicationId = $input['application_id'] ?? 0;
        if (!$applicationId) {
            echo json_encode(['success' => false, 'message' => 'Application ID required']);
            return;
        }

        try {
            $this->db->beginTransaction();
            
            $userId = $_SESSION['user_id'];
            $entity = $this->getOrCreateEntity($userId);
            $entityId = $entity['id'];

            // Verify application belongs to this studio and get full details
            $verifyStmt = $this->db->prepare("
                SELECT ja.*, j.title as job_title, u.id as user_id, u.email, u.first_name, u.last_name 
                FROM job_applications ja
                JOIN jobs j ON ja.job_id = j.id
                JOIN users u ON ja.user_id = u.id
                WHERE ja.id = ? AND j.entity_id = ?
            ");
            $verifyStmt->execute([$applicationId, $entityId]);
            $application = $verifyStmt->fetch(PDO::FETCH_ASSOC);

            if (!$application) {
                $this->db->rollBack();
                echo json_encode(['success' => false, 'message' => 'Application not found or unauthorized']);
                return;
            }

            // Check if user is already employed elsewhere
            $checkEmployedStmt = $this->db->prepare("SELECT hired_at_studio_id FROM users WHERE id = ?");
            $checkEmployedStmt->execute([$application['user_id']]);
            $userEmployment = $checkEmployedStmt->fetch(PDO::FETCH_ASSOC);
            
            if ($userEmployment['hired_at_studio_id'] && $userEmployment['hired_at_studio_id'] != $entityId) {
                $this->db->rollBack();
                echo json_encode(['success' => false, 'message' => 'Candidate is already employed by another studio']);
                return;
            }

            // Update application status to hired
            $updateStmt = $this->db->prepare("UPDATE job_applications SET status = 'Hired' WHERE id = ?");
            $updateStmt->execute([$applicationId]);

            // Update user's employment status with job title
            $updateUserStmt = $this->db->prepare("
                UPDATE users 
                SET hired_at_studio_id = ?, job_title = ?
                WHERE id = ?
            ");
            $updateUserStmt->execute([$entityId, $application['job_title'], $application['user_id']]);

            // Create default permissions for the new employee
            $defaultModules = ['Financial Management', 'HR & Staffing', 'Booking & Pipeline Management', 'Equipment & Inventory', 'Service Catalog & Packages', 'Production & Fulfillment'];
            $permissionStmt = $this->db->prepare("
                INSERT INTO studio_permissions (user_id, studio_id, module_name, is_allowed) 
                VALUES (?, ?, ?, FALSE)
                ON DUPLICATE KEY UPDATE is_allowed = FALSE
            ");
            
            foreach ($defaultModules as $module) {
                $permissionStmt->execute([$application['user_id'], $entityId, $module]);
            }

            // Reject all other pending applications for this user
            $rejectOthersStmt = $this->db->prepare("
                UPDATE job_applications 
                SET status = 'Rejected' 
                WHERE user_id = ? AND status IN ('Pending', 'Invited', 'Interviewing', 'Interview Scheduled') AND id != ?
            ");
            $rejectOthersStmt->execute([$application['user_id'], $applicationId]);

            $this->db->commit();
            
            echo json_encode([
                'success' => true, 
                'message' => 'Candidate hired successfully and added as employee with default permissions'
            ]);
            
        } catch (PDOException $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
    }

    public function getPermissions() {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id']) || !$_SESSION['is_studio_owner']) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            echo json_encode(['success' => false, 'message' => 'Invalid JSON']);
            return;
        }

        $userId = $input['user_id'] ?? 0;
        if (!$userId) {
            echo json_encode(['success' => false, 'message' => 'User ID required']);
            return;
        }

        try {
            // Get studio ID from database for the current studio owner
            $entityStmt = $this->db->prepare("SELECT id FROM entities WHERE owner_id = ? AND type = 'Studio'");
            $entityStmt->execute([$_SESSION['user_id']]);
            $entity = $entityStmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$entity) {
                echo json_encode(['success' => false, 'message' => 'Studio not found']);
                return;
            }
            
            $studioId = $entity['id'];
            
            $stmt = $this->db->prepare("
                SELECT module_name, is_allowed 
                FROM studio_permissions 
                WHERE user_id = ? AND studio_id = ?
            ");
            $stmt->execute([$userId, $studioId]);
            $permissions = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $allowedModules = [];
            foreach ($permissions as $perm) {
                if ($perm['is_allowed']) {
                    $allowedModules[] = $perm['module_name'];
                }
            }

            echo json_encode(['success' => true, 'permissions' => $allowedModules]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
    }

    public function savePermissions() {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id']) || !$_SESSION['is_studio_owner']) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            echo json_encode(['success' => false, 'message' => 'Invalid JSON']);
            return;
        }

        $userId = $input['user_id'] ?? 0;
        $permissions = $input['permissions'] ?? [];

        if (!$userId) {
            echo json_encode(['success' => false, 'message' => 'User ID required']);
            return;
        }

        try {
            $this->db->beginTransaction();
            
            // Get studio ID from database for the current studio owner
            $entityStmt = $this->db->prepare("SELECT id FROM entities WHERE owner_id = ? AND type = 'Studio'");
            $entityStmt->execute([$_SESSION['user_id']]);
            $entity = $entityStmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$entity) {
                echo json_encode(['success' => false, 'message' => 'Studio not found']);
                return;
            }
            
            $studioId = $entity['id'];
            $allModules = ['Financial Management', 'HR & Staffing', 'Booking & Pipeline Management', 'Equipment & Inventory', 'Equipment Marketplace', 'Product Recommendations', 'Service Catalog & Packages', 'Production & Fulfillment'];

            // Update all permissions for this user
            $updateStmt = $this->db->prepare("
                INSERT INTO studio_permissions (user_id, studio_id, module_name, is_allowed) 
                VALUES (?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE is_allowed = VALUES(is_allowed)
            ");

            foreach ($allModules as $module) {
                $isAllowed = in_array($module, $permissions) ? 1 : 0;
                $updateStmt->execute([$userId, $studioId, $module, $isAllowed]);
            }

            $this->db->commit();
            echo json_encode(['success' => true, 'message' => 'Permissions saved successfully']);
        } catch (PDOException $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
    }

    private function sendEnhancedInterviewEmail($application, $interviewDate, $platform, $meetingLink, $meetingPassword, $interviewNotes = '') {
        $to = $application['candidate_email'];
        $subject = "Interview Invitation - {$application['job_title']} at {$application['studio_name']}";
        
        // Format the interview date and time
        $dateObj = new \DateTime($interviewDate);
        $formattedDate = $dateObj->format('l, F j, Y');
        $formattedTime = $dateObj->format('g:i A');
        
        // Build email body with enhanced formatting
        $message = "
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; background-color: #f4f4f4; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .content { background: #ffffff; padding: 30px; border: 1px solid #e0e0e0; border-radius: 8px; }
                .header { text-align: center; margin-bottom: 30px; }
                .logo { font-size: 24px; font-weight: bold; color: #5D1C34; }
                .title { color: #5D1C34; font-size: 20px; margin-bottom: 20px; }
                .details { background: #f7fafc; padding: 20px; border-radius: 6px; margin: 20px 0; }
                .details h3 { margin-top: 0; color: #5D1C34; }
                .details ul { list-style: none; padding: 0; }
                .details li { margin: 10px 0; padding: 8px 0; border-bottom: 1px solid #e0e0e0; }
                .details li:last-child { border-bottom: none; }
                .details strong { color: #5D1C34; display: inline-block; width: 120px; }
                .meeting-link { background: #5D1C34; color: white; padding: 12px 20px; text-decoration: none; border-radius: 6px; display: inline-block; margin: 15px 0; }
                .meeting-link:hover { background: #4a1529; }
                .notes { background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 6px; margin: 20px 0; }
                .footer { text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #e0e0e0; color: #666; }
                a { color: #5D1C34; text-decoration: none; word-break: break-all; }
                a:hover { text-decoration: underline; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='content'>
                    <div class='header'>
                        <div class='logo'>Heartifact</div>
                    </div>
                    
                    <h2 class='title'>Interview Invitation</h2>
                    
                    <p>Dear {$application['candidate_name']},</p>
                    
                    <p>Congratulations! We are pleased to invite you for an interview for the position of <strong>{$application['job_title']}</strong> at <strong>{$application['studio_name']}</strong>.</p>
                    
                    <div class='details'>
                        <h3>Interview Details</h3>
                        <ul>
                            <li><strong>Date:</strong> {$formattedDate}</li>
                            <li><strong>Time:</strong> {$formattedTime}</li>
                            <li><strong>Platform:</strong> {$platform}</li>
                            <li><strong>Meeting Link:</strong> <a href='{$meetingLink}'>{$meetingLink}</a></li>
                            " . ($meetingPassword ? "<li><strong>Password:</strong> {$meetingPassword}</li>" : "") . "
                        </ul>
                    </div>
                    
                    <p style='text-align: center;'>
                        <a href='{$meetingLink}' class='meeting-link'>Join Interview Meeting</a>
                    </p>
                    
                    " . ($interviewNotes ? "
                    <div class='notes'>
                        <h4>Additional Notes:</h4>
                        <p>" . nl2br(htmlspecialchars($interviewNotes)) . "</p>
                    </div>
                    " : "") . "
                    
                    <p>Please make sure to join the interview <strong>5 minutes before</strong> the scheduled time. We recommend testing your audio and video setup beforehand.</p>
                    
                    <p>If you need to reschedule or have any questions, please reply to this email as soon as possible.</p>
                    
                    <div class='footer'>
                        <p>We look forward to speaking with you!</p>
                        <p><strong>Best regards,</strong><br>
                        The {$application['studio_name']} Team<br>
                        Heartifact</p>
                    </div>
                </div>
            </div>
        </body>
        </html>
        ";
        
        // Send email using the same system as registration
        error_log("[INTERVIEW EMAIL] Sending to: {$to} | Subject: {$subject}");
        error_log("[INTERVIEW EMAIL] Studio: {$application['studio_name']} | Job: {$application['job_title']}");
        
        // Use the same sendEmail function as registration system
        $sent = sendEmail($to, $application['candidate_name'], $subject, $message, true);
        
        if ($sent) {
            error_log("[INTERVIEW EMAIL] ✓ Successfully sent to {$to}");
        } else {
            error_log("[INTERVIEW EMAIL] ✗ Failed to send to {$to}");
            
            // Log additional debugging info
            error_log("[INTERVIEW EMAIL] To: {$to}");
            error_log("[INTERVIEW EMAIL] Subject length: " . strlen($subject));
            error_log("[INTERVIEW EMAIL] Message length: " . strlen($message));
        }
    }

    public function testEmail() {
        // Clear any buffered output and start fresh buffer
        while (ob_get_level()) {
            ob_end_clean();
        }
        ob_start();
        
        // Suppress all warnings and errors during this method
        $originalErrorReporting = error_reporting(0);
        
        try {
            header('Content-Type: application/json');
            
            if (session_status() === PHP_SESSION_NONE) session_start();
            if (!isset($_SESSION['user_id']) || !$_SESSION['is_studio_owner']) {
                http_response_code(401);
                echo json_encode(['success' => false, 'message' => 'Unauthorized']);
                exit;
            }

            // Get test email from both GET and POST
            $testEmail = $_POST['test_email'] ?? $_GET['test_email'] ?? null;
            
            if (!$testEmail) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Test email address required']);
                exit;
            }

            // Test email configuration
            $configTest = [
                'php_mail_available' => function_exists('mail'),
                'phpmailer_available' => class_exists('PHPMailer\PHPMailer\PHPMailer'),
                'smtp_host' => SMTP_HOST,
                'smtp_port' => SMTP_PORT,
                'smtp_user' => SMTP_USER,
                'from_email' => FROM_EMAIL,
                'is_local' => in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1'])
            ];
            
            // Send test email using the same system as registration
            $testSubject = 'Heartifact Email System Test';
            $testMessage = '
            <html>
            <body>
                <h2>Email Test Successful</h2>
                <p>This is a test email from the Heartifact interview scheduling system.</p>
                <p>If you received this email, the email system is working correctly.</p>
                <p><strong>Test Details:</strong></p>
                <ul>
                    <li>Timestamp: ' . date('Y-m-d H:i:s') . '</li>
                    <li>System: Heartifact Interview Scheduling</li>
                    <li>PHP Version: ' . phpversion() . '</li>
                </ul>
                <p>Best regards,<br>Heartifact Team</p>
            </body>
            </html>';
            
            $sent = sendEmail($testEmail, 'Test User', $testSubject, $testMessage, true);
            
            $response = [
                'success' => $sent,
                'message' => $sent ? 'Test email sent successfully' : 'Failed to send test email',
                'config' => $configTest,
                'last_error' => $sent ? '' : 'Check error logs for details'
            ];
            
        } catch (Exception $e) {
            http_response_code(500);
            $response = [
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage(),
                'config' => [],
                'last_error' => $e->getMessage()
            ];
        }
        
        // Restore error reporting
        error_reporting($originalErrorReporting);
        
        // Clean buffer and output clean JSON
        ob_end_clean();
        echo json_encode($response);
        exit;
    }

    private function sendAlternativeEmail($to, $subject, $message, $application) {
        // Alternative method using different headers and simpler format
        // Extract interview details from the application data
        $interviewDate = $application['interview_date'] ?? date('Y-m-d H:i:s');
        $platform = $application['platform'] ?? 'Online';
        $meetingLink = $application['meeting_link'] ?? '';
        $meetingPassword = $application['meeting_password'] ?? '';
        
        $simple_subject = "Interview Invitation - {$application['job_title']}";
        $simple_message = "
Dear {$application['candidate_name']},

Congratulations! We would like to invite you for an interview for the position of {$application['job_title']} at {$application['studio_name']}.

Interview Details:
- Date: " . date('F j, Y \a\t g:i A', strtotime($interviewDate)) . "
- Platform: {$platform}
- Meeting Link: {$meetingLink}
" . ($meetingPassword ? "- Password: {$meetingPassword}\n" : "") . "

Please make sure to join the interview 5 minutes before the scheduled time.
If you need to reschedule, please reply to this email.

Best regards,
The {$application['studio_name']} Team
Heartifact
        ";
        
        $simple_headers = "From: interviews@heartifact.com\r\n";
        $simple_headers .= "Reply-To: contact@heartifact.com\r\n";
        $simple_headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
        
        error_log("[ALT EMAIL] Trying simple text format to {$to}");
        return mail($to, $simple_subject, $simple_message, $simple_headers);
    }

    public function finance() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) { header('Location: /current-system/'); exit; }

        // Check module access using the centralized method
        if (!$this->checkModuleAccess('Financial Management')) {
            // Allow access to module even without permissions - will show as locked on dashboard
            // No redirect needed
        }

        // Check if user is an employee or owner
        $userStmt = $this->db->prepare("SELECT hired_at_studio_id FROM users WHERE id = ?");
        $userStmt->execute([$_SESSION['user_id']]);
        $userData = $userStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($userData['hired_at_studio_id']) {
            // Employee - use their hired studio
            $entityId = $userData['hired_at_studio_id'];
            $stmt = $this->db->prepare("SELECT * FROM entities WHERE id = ?");
            $stmt->execute([$entityId]);
            $entity = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            // Studio owner - get or create their entity
            $entity = $this->getOrCreateEntity($_SESSION['user_id']);
            $entityId = $entity['id'];
        }

        require_once __DIR__ . '/PayMongoController.php';
        $payMongo = new PayMongoController($this->db);
        $stmtSync = $this->db->prepare("
            SELECT id FROM client_bookings
            WHERE studio_id = ? AND reservation_fee > 0
              AND status IN ('CONFIRMED', 'IN_PROGRESS', 'COMPLETED')
        ");
        $stmtSync->execute([$entityId]);
        foreach ($stmtSync->fetchAll(PDO::FETCH_COLUMN) as $bookingId) {
            try {
                $payMongo->ensureBookingFinancialRecords((int) $bookingId);
            } catch (\Throwable $e) {
                error_log("Finance sync booking {$bookingId}: " . $e->getMessage());
            }
        }

        $stmtInc = $this->db->prepare("
            SELECT fi.*, cb.client_name 
            FROM finance_income fi
            LEFT JOIN client_bookings cb ON (fi.client_booking_id = cb.id OR fi.client_booking_id = cb.paymongo_session_id)
            WHERE fi.entity_id = ? 
            ORDER BY fi.date DESC, fi.created_at DESC
        ");
        $stmtInc->execute([$entityId]);
        $incomeRecords = $stmtInc->fetchAll(PDO::FETCH_ASSOC);

        $stmtOpexFetch = $this->db->prepare("SELECT * FROM studio_opex WHERE entity_id = ? ORDER BY date DESC, created_at DESC");
        $stmtOpexFetch->execute([$entityId]);
        $opexRecords = $stmtOpexFetch->fetchAll(PDO::FETCH_ASSOC);

        $stmtCapexFetch = $this->db->prepare("SELECT * FROM studio_capex WHERE entity_id = ? ORDER BY purchase_date DESC, created_at DESC");
        $stmtCapexFetch->execute([$entityId]);
        $capexRecords = $stmtCapexFetch->fetchAll(PDO::FETCH_ASSOC);

        $stmtInvFetch = $this->db->prepare("SELECT * FROM studio_investment WHERE entity_id = ? ORDER BY date_added DESC, created_at DESC");
        $stmtInvFetch->execute([$entityId]);
        $investmentRecords = $stmtInvFetch->fetchAll(PDO::FETCH_ASSOC);

        // Fetch client bookings for the Payment Tracker
        $stmtBookings = $this->db->prepare("
            SELECT cb.*, sp.name as package_name, sp.price as package_price
            FROM client_bookings cb
            LEFT JOIN studio_packages sp ON cb.package_id = sp.id
            WHERE cb.studio_id = ? 
            ORDER BY cb.created_at DESC
        ");
        $stmtBookings->execute([$entityId]);
        $clientBookings = $stmtBookings->fetchAll(PDO::FETCH_ASSOC);

        // Fetch Summary totals from Model
        require_once __DIR__ . '/../Models/FinanceModel.php';
        $financeModel = new \App\Models\FinanceModel($this->db);
        $summary = $financeModel->getSummary($entityId);
        
        $recoveryPeriodMonths = $financeModel->getCurrentCapexRecoveryPeriod($entityId);
        
        // Fetch payment credentials
        $credentials = $financeModel->getPaymentCredentials($entityId);

        // Fetch Balance Sheet data
        $balanceSheet = $financeModel->getBalanceSheet($entityId);

        // Dashboard analytics — synced to Income ledger, OPEX, CAPEX Section B pipelines
        $dashboardMetrics = $financeModel->getDashboardMetrics($entityId);

        $currentMonthOpex = $dashboardMetrics['current_month_opex'];
        $currentMonthRevenue = $dashboardMetrics['current_month_gross_income'];
        $takeHomeProfit = $dashboardMetrics['take_home_profit'];
        $totalInvestment = $dashboardMetrics['total_investment'];
        $sectionBCapexSpent = $dashboardMetrics['section_b_capex_spent'];
        $currentInvestmentBalance = $dashboardMetrics['investment_balance'];
        $totalRevenue = $dashboardMetrics['total_booking_revenue'];
        $monthlyDepreciationEstimate = $dashboardMetrics['monthly_depreciation_estimate'];

        // ROI goal still used on CAPEX tab recovery controls
        $stmtCapexRoi = $this->db->prepare("
            SELECT SUM(monthly_roi_requirement) FROM studio_capex 
            WHERE entity_id = ? 
            AND DATE_ADD(purchase_date, INTERVAL recovery_period_months MONTH) > CURRENT_DATE()
        ");
        $stmtCapexRoi->execute([$entityId]);
        $monthlyRoiGoal = (float) $stmtCapexRoi->fetchColumn();

        $totalNetProfit = max(0, $summary['Income'] - $summary['OPEX']);

        $lockedPeriods = $financeModel->getLockedPeriods($entityId);
        $financeModel->ensureFinancialStatementsTable();

        require_once __DIR__ . '/../Views/studio/finance.php';
    }

    public function operations() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) { header('Location: /current-system/'); exit; }

        // Check module access using the centralized method
        if (!$this->checkModuleAccess('Booking & Pipeline Management')) {
            // Redirect to dashboard instead of access-denied for consistent behavior
            header('Location: /current-system/studio/dashboard');
            exit;
        }

        // Check if user is an employee or owner
        $userStmt = $this->db->prepare("SELECT hired_at_studio_id FROM users WHERE id = ?");
        $userStmt->execute([$_SESSION['user_id']]);
        $userData = $userStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($userData['hired_at_studio_id']) {
            // Employee - use their hired studio
            $entityId = $userData['hired_at_studio_id'];
            $stmt = $this->db->prepare("SELECT * FROM entities WHERE id = ?");
            $stmt->execute([$entityId]);
            $entity = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            // Studio owner - get or create their entity
            $entity = $this->getOrCreateEntity($_SESSION['user_id']);
            $entityId = $entity['id'];
        }

        require_once __DIR__ . '/../Models/OperationsModel.php';
        $opsModel = new \App\Models\OperationsModel($this->db);

        $packages = $opsModel->getPackages($entityId);
        $inventory = $opsModel->getInventory($entityId);
        $bookings = $opsModel->getBookings($entityId);

        // Fetch all users for manual booking creation
        $stmtUsers = $this->db->query("SELECT id, first_name, last_name, email FROM users WHERE is_admin = 0");
        $users = $stmtUsers->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ . '/../Views/studio/operations.php';
    }

    public function bookings() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) { header('Location: /current-system/'); exit; }

        // Check module access using the centralized method
        if (!$this->checkModuleAccess('Booking & Pipeline Management')) {
            // Redirect to dashboard instead of access-denied for consistent behavior
            header('Location: /current-system/studio/dashboard');
            exit;
        }

        // Check if user is an employee or owner
        $userStmt = $this->db->prepare("SELECT hired_at_studio_id FROM users WHERE id = ?");
        $userStmt->execute([$_SESSION['user_id']]);
        $userData = $userStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($userData['hired_at_studio_id']) {
            // Employee - use their hired studio
            $entityId = $userData['hired_at_studio_id'];
            $stmt = $this->db->prepare("SELECT * FROM entities WHERE id = ?");
            $stmt->execute([$entityId]);
            $entity = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            // Studio owner - get or create their entity
            $entity = $this->getOrCreateEntity($_SESSION['user_id']);
            $entityId = $entity['id'];
        }

        require_once __DIR__ . '/../Models/OperationsModel.php';
        $opsModel = new \App\Models\OperationsModel($this->db);

        $bookings = $opsModel->getBookings($entityId);
        $packages = $opsModel->getPackages($entityId);
        
        // Also fetch all users to simulate a generic customer dropdown for manual booking
        $stmtUsers = $this->db->query("SELECT id, first_name, last_name, email FROM users WHERE is_admin = 0");
        $allUsers = $stmtUsers->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ . '/../Views/studio/bookings.php';
    }

    public function inventory() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) { header('Location: /current-system/'); exit; }

        // Check module access using the centralized method
        if (!$this->checkModuleAccess('Equipment & Inventory')) {
            // Allow access to module even without permissions - will show as locked on dashboard
            // No redirect needed
        }

        // Check if user is an employee or owner
        $userStmt = $this->db->prepare("SELECT hired_at_studio_id FROM users WHERE id = ?");
        $userStmt->execute([$_SESSION['user_id']]);
        $userData = $userStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($userData['hired_at_studio_id']) {
            // Employee - use their hired studio
            $entityId = $userData['hired_at_studio_id'];
            $stmt = $this->db->prepare("SELECT * FROM entities WHERE id = ?");
            $stmt->execute([$entityId]);
            $entity = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            // Studio owner - get or create their entity
            $entity = $this->getOrCreateEntity($_SESSION['user_id']);
            $entityId = $entity['id'];
        }

        // Auto-process any delivered marketplace orders
        // TODO: Fix marketplace_orders table structure before re-enabling
        // $processedCount = $this->processMarketplaceDeliveries();
        // if ($processedCount > 0) {
        //     // Optionally, you could add a notification here
        //     error_log("Processed $processedCount marketplace deliveries for studio $entityId");
        // }

        // Get inventory from studio_inventory table
        $stmt = $this->db->prepare("
            SELECT si.*
            FROM studio_inventory si
            WHERE si.studio_id = ?
            ORDER BY si.created_at DESC
        ");
        $stmt->execute([$entityId]);
        $inventory = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ . '/../Views/studio/inventory.php';
    }

    public function services() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) { header('Location: /current-system/'); exit; }

        // Check module access using the centralized method
        if (!$this->checkModuleAccess('Service Catalog & Packages')) {
            // Allow access to module even without permissions - will show as locked on dashboard
            // No redirect needed
        }

        // Check if user is an employee or owner
        $userStmt = $this->db->prepare("SELECT hired_at_studio_id FROM users WHERE id = ?");
        $userStmt->execute([$_SESSION['user_id']]);
        $userData = $userStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($userData['hired_at_studio_id']) {
            // Employee - use their hired studio
            $entityId = $userData['hired_at_studio_id'];
            $stmt = $this->db->prepare("SELECT * FROM entities WHERE id = ?");
            $stmt->execute([$entityId]);
            $entity = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            // Studio owner - get or create their entity
            $entity = $this->getOrCreateEntity($_SESSION['user_id']);
            $entityId = $entity['id'];
        }

        require_once __DIR__ . '/../Models/OperationsModel.php';
        $opsModel = new \App\Models\OperationsModel($this->db);

        $packages = $opsModel->getPackages($entityId);

        require_once __DIR__ . '/../Models/GalleryModel.php';
        $galleryModel = new \App\Models\GalleryModel($this->db);
        $galleryModel->ensureTables();
        $galleryModel->migrateFromLegacyJson($entityId);
        $galleryModel->backfillAllPackageImages($entityId);
        $galleryItems = $galleryModel->getByEntity($entityId);

        require_once __DIR__ . '/../Views/studio/services.php';
    }

    public function createPackage() {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) { echo json_encode(['status'=>'error','message'=>'Not authenticated']); return; }

        $entityId = $this->getActiveEntityId();

        $name           = trim($_POST['name'] ?? '');
        $category       = trim($_POST['category'] ?? '');
        $description    = trim($_POST['description'] ?? '');
        $price          = (float)($_POST['price'] ?? 0);
        $duration       = trim($_POST['duration'] ?? '');
        $pax            = (int)($_POST['pax'] ?? 0);
        $turnaround     = trim($_POST['turnaround_time'] ?? '');
        $addOnsJson     = $_POST['add_ons'] ?? '[]';
        $addOns         = json_decode($addOnsJson, true) ?: [];

        // Inclusions: newline-separated text → array
        $inclusionsRaw  = trim($_POST['inclusions'] ?? '');
        $inclusions     = $inclusionsRaw ? array_values(array_filter(array_map('trim', explode("\n", $inclusionsRaw)))) : [];

        if (!$name || !$price) {
            echo json_encode(['status'=>'error','message'=>'Package name and price are required.']);
            return;
        }

        // Handle sample image uploads
        $uploadDir   = __DIR__ . '/../../public/uploads/packages/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        $sampleImages = [];
        if (!empty($_FILES['sample_images']['name'][0])) {
            $allowed = ['image/jpeg','image/png','image/webp'];
            foreach ($_FILES['sample_images']['tmp_name'] as $i => $tmp) {
                if ($_FILES['sample_images']['error'][$i] !== UPLOAD_ERR_OK) continue;
                if (!in_array($_FILES['sample_images']['type'][$i], $allowed)) continue;
                $ext      = pathinfo($_FILES['sample_images']['name'][$i], PATHINFO_EXTENSION);
                $fileName = uniqid('pkg_', true) . '.' . strtolower($ext);
                if (move_uploaded_file($tmp, $uploadDir . $fileName)) {
                    $sampleImages[] = '/current-system/public/uploads/packages/' . $fileName;
                }
            }
        }

        require_once __DIR__ . '/../Models/OperationsModel.php';
        $opsModel = new \App\Models\OperationsModel($this->db);
        if ($opsModel->addPackage($entityId, $name, $category, $description, $price, $duration, $pax, $turnaround, $inclusions, $sampleImages, $addOns)) {
            $packageId = (int) $this->db->lastInsertId();
            if (!empty($sampleImages)) {
                require_once __DIR__ . '/../Models/GalleryModel.php';
                $galleryModel = new \App\Models\GalleryModel($this->db);
                $galleryModel->syncPackageImages($entityId, $packageId, $sampleImages);
            }
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to save package.']);
        }
    }

    public function updatePackage() {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) { echo json_encode(['status'=>'error','message'=>'Not authenticated']); return; }

        $entityId = $this->getActiveEntityId();
        $packageId = (int)($_POST['package_id'] ?? 0);
        
        error_log("[UPDATE_PACKAGE] Starting update for Package ID: $packageId, Entity: $entityId");
        error_log("[UPDATE_PACKAGE] POST Data: " . json_encode($_POST));

        $name        = trim($_POST['name'] ?? '');
        $category    = trim($_POST['category'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price       = (float)($_POST['price'] ?? 0);
        $duration    = trim($_POST['duration'] ?? '');
        $pax         = (int)($_POST['pax'] ?? 0);
        $turnaround  = trim($_POST['turnaround_time'] ?? '');
        $addOns      = json_decode($_POST['add_ons'] ?? '[]', true) ?: [];
        $inclusionsRaw = trim($_POST['inclusions'] ?? '');
        $inclusions  = $inclusionsRaw ? array_values(array_filter(array_map('trim', explode("\n", $inclusionsRaw)))) : [];

        $existingImages = json_decode($_POST['existing_images'] ?? '[]', true) ?: [];
        $sampleImages   = $existingImages;
        $newlyUploaded  = [];

        $uploadDir = __DIR__ . '/../../public/uploads/packages/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        if (!empty($_FILES['sample_images']['name'][0])) {
            error_log("[UPDATE_PACKAGE] New images found: " . count($_FILES['sample_images']['name']));
            $allowed = ['image/jpeg','image/png','image/webp'];
            foreach ($_FILES['sample_images']['tmp_name'] as $i => $tmp) {
                if ($_FILES['sample_images']['error'][$i] !== UPLOAD_ERR_OK) continue;
                if (!in_array($_FILES['sample_images']['type'][$i], $allowed)) continue;
                $ext      = pathinfo($_FILES['sample_images']['name'][$i], PATHINFO_EXTENSION);
                $fileName = uniqid('pkg_', true) . '.' . strtolower($ext);
                if (move_uploaded_file($tmp, $uploadDir . $fileName)) {
                    $path = '/current-system/public/uploads/packages/' . $fileName;
                    $sampleImages[] = $path;
                    $newlyUploaded[] = $path;
                }
            }
        }

        require_once __DIR__ . '/../Models/OperationsModel.php';
        $opsModel = new \App\Models\OperationsModel($this->db);
        
        $rowCount = $opsModel->updatePackage($packageId, $entityId, $name, $category, $description, $price, $duration, $pax, $turnaround, $inclusions, $sampleImages, $addOns);
        
        error_log("[UPDATE_PACKAGE] Rows affected by real update: $rowCount");

        if ($rowCount >= 0) {
            require_once __DIR__ . '/../Models/GalleryModel.php';
            $galleryModel = new \App\Models\GalleryModel($this->db);
            $galleryModel->syncPackageImages($entityId, $packageId, $sampleImages);
            echo json_encode(['status' => 'success', 'debug_rows' => $rowCount]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update package in database.']);
        }
    }

    public function getPackage($packageId) {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) { echo json_encode(['status'=>'error','message'=>'Not authenticated']); return; }

        $entityId = $this->getActiveEntityId();

        require_once __DIR__ . '/../Models/OperationsModel.php';
        $opsModel = new \App\Models\OperationsModel($this->db);
        $pkg = $opsModel->getPackage($packageId, $entityId);
        if ($pkg) {
            $pkg['inclusions']    = json_decode($pkg['inclusions'] ?? '[]', true) ?: [];
            $pkg['sample_images'] = json_decode($pkg['sample_images'] ?? '[]', true) ?: [];
            $pkg['add_ons']       = json_decode($pkg['add_ons'] ?? '[]', true) ?: [];
            echo json_encode(['status' => 'success', 'package' => $pkg]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Package not found.']);
        }
    }

    public function deletePackage($packageId) {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) { echo json_encode(['status'=>'error','message'=>'Not authenticated']); return; }

        $entityId = $this->getActiveEntityId();
        require_once __DIR__ . '/../Models/OperationsModel.php';
        $opsModel = new \App\Models\OperationsModel($this->db);
        if ($opsModel->deletePackage($packageId, $entityId)) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete package.']);
        }
    }

    public function togglePackageStatus() {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) { echo json_encode(['status'=>'error','message'=>'Not authenticated']); return; }

        $entityId  = $this->getActiveEntityId();
        $packageId = (int)($_POST['package_id'] ?? 0);
        $newStatus = (int)($_POST['is_active'] ?? 0);

        require_once __DIR__ . '/../Models/OperationsModel.php';
        $opsModel = new \App\Models\OperationsModel($this->db);
        if ($opsModel->togglePackageStatus($packageId, $entityId, $newStatus)) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update status.']);
        }
    }

    public function directOrder() {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) { echo json_encode(['status'=>'error','message'=>'Unauthorized']); return; }

        $userId    = (int)$_SESSION['user_id'];
        $productId = (int)($_POST['product_id'] ?? 0);

        if (!$productId) { echo json_encode(['status'=>'error','message'=>'Missing product ID']); return; }

        // Resolve studio entity
        $stmt = $this->db->prepare("SELECT id FROM entities WHERE owner_id = ? AND type = 'Studio' LIMIT 1");
        $stmt->execute([$userId]);
        $studioId = $stmt->fetchColumn();
        if (!$studioId) { echo json_encode(['status'=>'error','message'=>'Studio not found']); return; }

        // Check if item was approved from recommendations
        $recId = (int)($_POST['recommendation_id'] ?? 0);

        try {
            // Add to cart logic
            $stmt = $this->db->prepare("
                INSERT INTO studio_cart (studio_id, product_id, quantity)
                VALUES (?, ?, 1)
                ON DUPLICATE KEY UPDATE quantity = quantity + 1
            ");
            $stmt->execute([$studioId, $productId]);

            // If it came from a recommendation, maybe mark it as 'In Cart' if we had that status, 
            // but for now we just leave it as Approved so it can be added multiple times if desired.

            echo json_encode([
                'status'      => 'success',
                'message'     => 'Item added to your marketplace cart!',
            ]);
        } catch (\PDOException $e) {
            error_log('directOrder/addToCart error: ' . $e->getMessage());
            echo json_encode(['status'=>'error','message'=>'Database error']);
        }
    }

    public function addToCart() {
        $this->directOrder(); // Alias for now as they do the same thing
    }

    public function getCart() {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) { echo json_encode(['status'=>'error','message'=>'Unauthorized']); return; }

        $userId = (int)$_SESSION['user_id'];
        
        try {
            // Resolve studio entity (handle both owner and authorized employees)
            $stmt = $this->db->prepare("
                SELECT e.id FROM entities e 
                WHERE e.owner_id = ? AND e.type = 'Studio'
                LIMIT 1
            ");
            $stmt->execute([$userId]);
            $studioId = $stmt->fetchColumn();

            if (!$studioId) {
                // Check if employee
                $uStmt = $this->db->prepare("SELECT hired_at_studio_id FROM users WHERE id = ?");
                $uStmt->execute([$userId]);
                $studioId = $uStmt->fetchColumn();
            }

            if (!$studioId) { echo json_encode(['status'=>'error','message'=>'Studio not found']); return; }

            $stmt = $this->db->prepare("
                SELECT 
                    sc.id as cart_item_id,
                    sc.quantity,
                    sp.id as product_id,
                    sp.item_name,
                    sp.tax_inclusive_price,
                    sp.image_path,
                    sp.supplier_id,
                    e.name as supplier_name
                FROM studio_cart sc
                JOIN supplier_products sp ON sc.product_id = sp.id
                JOIN entities e ON sp.supplier_id = e.id
                WHERE sc.studio_id = ?
            ");
            $stmt->execute([$studioId]);
            $cart = $stmt->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode(['status' => 'success', 'data' => $cart]);
        } catch (\PDOException $e) {
            echo json_encode(['status'=>'error','message'=>'Database error']);
        }
    }

    public function removeFromCart() {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) { echo json_encode(['status'=>'error','message'=>'Unauthorized']); return; }

        $cartItemId = (int)($_POST['cart_item_id'] ?? 0);
        if (!$cartItemId) { echo json_encode(['status'=>'error','message'=>'Missing item ID']); return; }

        try {
            $stmt = $this->db->prepare("DELETE FROM studio_cart WHERE id = ?");
            $stmt->execute([$cartItemId]);
            echo json_encode(['status' => 'success']);
        } catch (\PDOException $e) {
            echo json_encode(['status'=>'error','message'=>'Database error']);
        }
    }

    public function updateCartQuantity() {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) { echo json_encode(['status'=>'error','message'=>'Unauthorized']); return; }

        $cartItemId = (int)($_POST['cart_item_id'] ?? 0);
        $quantity   = (int)($_POST['quantity'] ?? 1);

        if (!$cartItemId || $quantity < 1) { echo json_encode(['status'=>'error','message'=>'Invalid data']); return; }

        try {
            $stmt = $this->db->prepare("UPDATE studio_cart SET quantity = ? WHERE id = ?");
            $stmt->execute([$quantity, $cartItemId]);
            echo json_encode(['status' => 'success']);
        } catch (\PDOException $e) {
            echo json_encode(['status'=>'error','message'=>'Database error']);
        }
    }

    public function addInventoryItem() {
        header('Content-Type: application/json');

        
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Not authenticated']);
            return;
        }

        $userId = $_SESSION['user_id'];
        error_log("Add inventory called for user: $userId");
        error_log("POST data: " . print_r($_POST, true));
        
        // Check if user is studio owner or employee
        $userStmt = $this->db->prepare("SELECT hired_at_studio_id FROM users WHERE id = ?");
        $userStmt->execute([$userId]);
        $userData = $userStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($userData['hired_at_studio_id']) {
            $entityId = $userData['hired_at_studio_id'];
        } else {
            // Studio owner - get their entity
            $entity = $this->getOrCreateEntity($_SESSION['user_id']);
            $entityId = $entity['id'];
        }
        
        error_log("Entity ID determined: $entityId");

        // Get and validate form data
        $name = isset($_POST['name']) ? trim($_POST['name']) : '';
        $category = isset($_POST['category']) ? trim($_POST['category']) : '';
        $serialNumber = isset($_POST['serial_number']) ? trim($_POST['serial_number']) : '';
        $itemCondition = isset($_POST['item_condition']) ? trim($_POST['item_condition']) : '';
        $stockLevel = isset($_POST['stock_level']) ? (int)$_POST['stock_level'] : 0;
        $purchaseDate = isset($_POST['purchase_date']) ? trim($_POST['purchase_date']) : '';
        $warrantyDuration = isset($_POST['warranty_duration']) ? (int)$_POST['warranty_duration'] : 0;
        $warrantyExpiry = isset($_POST['warranty_expiry']) ? trim($_POST['warranty_expiry']) : '';
        $supplier = isset($_POST['supplier']) ? trim($_POST['supplier']) : '';
        $purchasePrice = isset($_POST['purchase_price_vat_inc']) ? (float)$_POST['purchase_price_vat_inc'] : 0.0;
        $notes = isset($_POST['notes']) ? trim($_POST['notes']) : '';

        error_log("Form data - Name: $name, Category: $category, Condition: $itemCondition, Stock: $stockLevel");

        // Validate required fields
        if (!$name || !$category || !$itemCondition || !$stockLevel) {
            error_log("Missing required fields validation failed");
            echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
            return;
        }

        // Set source based on supplier
        $source = $supplier ? $supplier : 'Manual Entry';

        try {
            // Insert the inventory item
            $stmt = $this->db->prepare("
                INSERT INTO studio_inventory (
                    studio_id, name, serial_number, category, item_condition, stock_level,
                    purchase_date, warranty_duration, warranty_expiry, supplier, 
                    source, purchase_price_vat_inc, notes, marketplace_sync
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $result = $stmt->execute([
                $entityId, $name, $serialNumber, $category, $itemCondition, $stockLevel,
                $purchaseDate, $warrantyDuration, $warrantyExpiry, $supplier,
                $source, $purchasePrice ?: null, $notes, 'pending'
            ]);

            if ($result) {
                $newItemId = $this->db->lastInsertId();
                echo json_encode(['status' => 'success', 'message' => 'Item added successfully']);
                
                // CAPEX Automation: Create automatic entry for equipment purchases
                if ($purchasePrice > 0 && $category !== 'Consumables') {
                    $this->createCAPEXEntry($entityId, $name, $purchasePrice, $purchaseDate, $source, $newItemId);
                }
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to add item']);
            }

        } catch (PDOException $e) {
            error_log("Add inventory PDO error: " . $e->getMessage());
            error_log("Add inventory error trace: " . $e->getTraceAsString());
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
        } catch (Exception $e) {
            error_log("Add inventory general error: " . $e->getMessage());
            error_log("Add inventory error trace: " . $e->getTraceAsString());
            echo json_encode(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    /**
     * Update CAPEX entry when inventory item is edited.
     *
     * Lookup priority:
     *   1. By inventory_item_id = $itemId  (exact, reliable — handles renames too)
     *   2. By asset_name match where inventory_item_id IS NULL (older unlinked records)
     *   3. No match → CREATE a new entry (item was originally added without a price)
     *
     * The broad "most recent linked" fallback is intentionally removed to prevent
     * accidentally overwriting another item's CAPEX record.
     */
    private function updateCAPEXEntry($itemId, $entityId, $newAssetName, $newCost) {
        try {
            // 1. Primary: look up by inventory_item_id (most reliable)
            $stmt = $this->db->prepare("
                SELECT id, recovery_period_months FROM studio_capex 
                WHERE entity_id = ? AND inventory_item_id = ? AND linked_from_inventory = 1
                LIMIT 1
            ");
            $stmt->execute([$entityId, $itemId]);
            $existingCAPEX = $stmt->fetch(PDO::FETCH_ASSOC);

            // 2. Fallback: match by asset_name only when the row has NO inventory_item_id yet
            //    (covers items added before the inventory_item_id column existed)
            //    IMPORTANT: inventory_item_id IS NULL ensures we only match UNLINKED rows,
            //    so we never accidentally update a row that belongs to a different item.
            if (!$existingCAPEX) {
                $stmtFallback = $this->db->prepare("
                    SELECT id, recovery_period_months FROM studio_capex 
                    WHERE entity_id = ? 
                      AND asset_name = ? 
                      AND linked_from_inventory = 1 
                      AND (inventory_item_id IS NULL OR inventory_item_id = 0)
                    LIMIT 1
                ");
                $stmtFallback->execute([$entityId, $newAssetName]);
                $existingCAPEX = $stmtFallback->fetch(PDO::FETCH_ASSOC);
            }

            if ($existingCAPEX) {
                // Found a matching entry — update it
                $recoveryMonths = max(1, (int)$existingCAPEX['recovery_period_months']);
                $newMonthlyROI  = round($newCost / $recoveryMonths, 2);

                $updateStmt = $this->db->prepare("
                    UPDATE studio_capex 
                    SET asset_name = ?, cost = ?, monthly_roi_requirement = ?,
                        inventory_item_id = ?, updated_at = CURRENT_TIMESTAMP
                    WHERE id = ?
                ");
                $updateStmt->execute([$newAssetName, $newCost, $newMonthlyROI, $itemId, $existingCAPEX['id']]);
                error_log("CAPEX updated: $newAssetName (ID {$existingCAPEX['id']}) — Cost: ₱$newCost, Monthly ROI: ₱$newMonthlyROI");

            } else {
                // 3. No existing CAPEX for this item → create a new one.
                //    This happens when the item was originally added without a purchase price.
                error_log("CAPEX not found for inventory item $itemId — creating new entry: $newAssetName ₱$newCost");
                $this->createCAPEXEntry($entityId, $newAssetName, $newCost, date('Y-m-d'), 'Manual Entry', $itemId);
            }

        } catch (PDOException $e) {
            error_log("CAPEX update error: " . $e->getMessage());
        }
    }

    public function getInventoryItem($itemId) {
        header('Content-Type: application/json');
        
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Not authenticated']);
            return;
        }

        $userId = $_SESSION['user_id'];
        
        // Check if user is studio owner or employee
        $userStmt = $this->db->prepare("SELECT hired_at_studio_id FROM users WHERE id = ?");
        $userStmt->execute([$userId]);
        $userData = $userStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($userData['hired_at_studio_id']) {
            $entityId = $userData['hired_at_studio_id'];
        } else {
            // Studio owner - get their entity
            $entity = $this->getOrCreateEntity($_SESSION['user_id']);
            $entityId = $entity['id'];
        }

        try {
            // Get the inventory item
            $stmt = $this->db->prepare("
                SELECT * FROM studio_inventory 
                WHERE id = ? AND studio_id = ?
            ");
            $stmt->execute([$itemId, $entityId]);
            $item = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($item) {
                echo json_encode(['status' => 'success', 'item' => $item]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Item not found']);
            }

        } catch (PDOException $e) {
            error_log("Get inventory item error: " . $e->getMessage());
            echo json_encode(['status' => 'error', 'message' => 'Database error occurred']);
        }
    }

    public function updateInventoryItem($itemId) {
        header('Content-Type: application/json');
        
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Not authenticated']);
            return;
        }

        $userId = $_SESSION['user_id'];
        error_log("Update inventory called for item: $itemId by user: $userId");
        error_log("POST data: " . print_r($_POST, true));
        
        // Check if user is studio owner or employee
        $userStmt = $this->db->prepare("SELECT hired_at_studio_id FROM users WHERE id = ?");
        $userStmt->execute([$userId]);
        $userData = $userStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($userData['hired_at_studio_id']) {
            $entityId = $userData['hired_at_studio_id'];
        } else {
            // Studio owner - get their entity
            $entity = $this->getOrCreateEntity($_SESSION['user_id']);
            $entityId = $entity['id'];
        }

        // Get and validate form data
        $name = isset($_POST['name']) ? trim($_POST['name']) : '';
        $category = isset($_POST['category']) ? trim($_POST['category']) : '';
        $serialNumber = isset($_POST['serial_number']) ? trim($_POST['serial_number']) : '';
        $itemCondition = isset($_POST['item_condition']) ? trim($_POST['item_condition']) : '';
        $stockLevel = isset($_POST['stock_level']) ? (int)$_POST['stock_level'] : 0;
        $purchaseDate = isset($_POST['purchase_date']) ? trim($_POST['purchase_date']) : '';
        $warrantyDuration = isset($_POST['warranty_duration']) ? (int)$_POST['warranty_duration'] : 0;
        $warrantyExpiry = isset($_POST['warranty_expiry']) ? trim($_POST['warranty_expiry']) : '';
        $supplier = isset($_POST['supplier']) ? trim($_POST['supplier']) : '';
        $purchasePrice = isset($_POST['purchase_price_vat_inc']) ? (float)$_POST['purchase_price_vat_inc'] : 0.0;
        $notes = isset($_POST['notes']) ? trim($_POST['notes']) : '';

        error_log("Form data - Name: '$name', Category: '$category', Condition: '$itemCondition', Stock: $stockLevel");

        // Validate required fields
        if (!$name || !$category || !$itemCondition || !$stockLevel) {
            error_log("Missing required fields validation failed");
            echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
            return;
        }

        // Set source based on supplier
        $source = $supplier ? $supplier : 'Manual Entry';

        try {
            error_log("Attempting to update item $itemId for entity $entityId");
            
            // Update the inventory item
            $stmt = $this->db->prepare("
                UPDATE studio_inventory SET 
                    name = ?, serial_number = ?, category = ?, item_condition = ?, 
                    stock_level = ?, purchase_date = ?, warranty_duration = ?, 
                    warranty_expiry = ?, supplier = ?, source = ?, 
                    purchase_price_vat_inc = ?, notes = ?, last_updated = NOW()
                WHERE id = ? AND studio_id = ?
            ");
            
            $result = $stmt->execute([
                $name, $serialNumber, $category, $itemCondition, $stockLevel,
                $purchaseDate, $warrantyDuration, $warrantyExpiry, $supplier,
                $source, $purchasePrice ?: null, $notes, $itemId, $entityId
            ]);

            error_log("Update execute result: " . ($result ? 'true' : 'false'));
            error_log("Rows affected: " . $stmt->rowCount());

            if ($result && $stmt->rowCount() > 0) {
                // Sync changes to the linked CAPEX entry (if any)
                if ($purchasePrice > 0) {
                    $this->updateCAPEXEntry($itemId, $entityId, $name, $purchasePrice);
                }
                echo json_encode(['status' => 'success', 'message' => 'Item updated successfully']);
            } else {
                error_log("Update failed - no rows affected or execute failed");
                echo json_encode(['status' => 'error', 'message' => 'Failed to update item - no changes made or item not found']);
            }

        } catch (PDOException $e) {
            error_log("Update inventory error: " . $e->getMessage());
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
        } catch (Exception $e) {
            error_log("Update inventory general error: " . $e->getMessage());
            echo json_encode(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function deleteInventoryItem($itemId) {
        header('Content-Type: application/json');
        
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Not authenticated']);
            return;
        }

        $userId = $_SESSION['user_id'];
        
        // Check if user is studio owner or employee
        $userStmt = $this->db->prepare("SELECT hired_at_studio_id FROM users WHERE id = ?");
        $userStmt->execute([$userId]);
        $userData = $userStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($userData['hired_at_studio_id']) {
            $entityId = $userData['hired_at_studio_id'];
        } else {
            // Studio owner - get their entity
            $entity = $this->getOrCreateEntity($_SESSION['user_id']);
            $entityId = $entity['id'];
        }

        try {
            // Grab the item name before deleting (for fallback CAPEX match)
            $fetchStmt = $this->db->prepare("SELECT name FROM studio_inventory WHERE id = ? AND studio_id = ?");
            $fetchStmt->execute([$itemId, $entityId]);
            $inventoryItem = $fetchStmt->fetch(PDO::FETCH_ASSOC);

            // Delete the inventory item
            $stmt = $this->db->prepare("
                DELETE FROM studio_inventory 
                WHERE id = ? AND studio_id = ?
            ");
            
            $result = $stmt->execute([$itemId, $entityId]);

            if ($result && $stmt->rowCount() > 0) {
                // Auto-delete linked CAPEX entry (primary: by inventory_item_id)
                $capexDeleted = false;

                $capexStmt = $this->db->prepare("
                    DELETE FROM studio_capex 
                    WHERE entity_id = ? AND inventory_item_id = ? AND linked_from_inventory = 1
                ");
                $capexStmt->execute([$entityId, $itemId]);
                $capexDeleted = $capexStmt->rowCount() > 0;

                // Fallback: match by asset_name for older records without inventory_item_id
                if (!$capexDeleted && $inventoryItem) {
                    $capexFallback = $this->db->prepare("
                        DELETE FROM studio_capex 
                        WHERE entity_id = ? AND asset_name = ? AND linked_from_inventory = 1
                    ");
                    $capexFallback->execute([$entityId, $inventoryItem['name']]);
                }

                echo json_encode(['status' => 'success', 'message' => 'Item deleted successfully']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Item not found or could not be deleted']);
            }

        } catch (PDOException $e) {
            error_log("Delete inventory error: " . $e->getMessage());
            echo json_encode(['status' => 'error', 'message' => 'Database error occurred']);
        } catch (Exception $e) {
            error_log("Delete inventory general error: " . $e->getMessage());
            echo json_encode(['status' => 'error', 'message' => 'Error occurred']);
        }
    }

    public function processMarketplaceDeliveries() {
        // This method can be called when suppliers mark orders as delivered
        // It automatically inserts delivered items into the studio inventory
        
        try {
            // Find all delivered marketplace orders that haven't been processed yet
            $stmt = $this->db->prepare("
                SELECT mo.*
                FROM marketplace_orders mo
                WHERE mo.status = 'Delivered' 
                AND mo.id NOT IN (
                    SELECT DISTINCT marketplace_order_id 
                    FROM studio_inventory 
                    WHERE marketplace_order_id IS NOT NULL
                )
            ");
            $stmt->execute();
            $deliveredOrders = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($deliveredOrders as $order) {
                // Calculate warranty expiry (default 1 year from delivery)
                $warrantyExpiry = date('Y-m-d', strtotime($order['delivery_date'] . ' + 12 months'));

                // Insert into studio inventory
                $insertStmt = $this->db->prepare("
                    INSERT INTO studio_inventory (
                        studio_id, name, category, item_condition, stock_level,
                        location, source, purchase_price_vat_inc, warranty_expiry,
                        marketplace_order_id, marketplace_sync, notes
                    ) VALUES (?, ?, ?, 'New', ?, ?, ?, ?, ?, ?, 'synced', ?)
                ");

                $insertStmt->execute([
                    $order['studio_id'],
                    $order['product_name'],
                    $order['category'],
                    $order['quantity'],
                    'Receiving Area - New Items',
                    'Marketplace',
                    $order['total_price'],
                    $warrantyExpiry,
                    $order['id'],
                    'Auto-added from marketplace order #' . $order['id']
                ]);

                // Update the order to mark it as processed
                $updateStmt = $this->db->prepare("
                    UPDATE marketplace_orders 
                    SET inventory_processed = 1, processed_date = NOW()
                    WHERE id = ?
                ");
                $updateStmt->execute([$order['id']]);
            }

            return count($deliveredOrders);

        } catch (PDOException $e) {
            error_log("Process marketplace deliveries error: " . $e->getMessage());
            return 0;
        }
    }

    public function createBooking() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['is_studio_owner'])) return;
        
        $entity = $this->getOrCreateEntity($_SESSION['user_id']);
        
        $customer = filter_input(INPUT_POST, 'customer_id', FILTER_SANITIZE_NUMBER_INT);
        $package = filter_input(INPUT_POST, 'package_id', FILTER_SANITIZE_NUMBER_INT);
        $date = filter_input(INPUT_POST, 'booking_date', FILTER_SANITIZE_STRING);
        $time = filter_input(INPUT_POST, 'booking_time', FILTER_SANITIZE_STRING) ?: '00:00:00';
        $notes = filter_input(INPUT_POST, 'notes', FILTER_SANITIZE_STRING);
        
        require_once __DIR__ . '/../Models/OperationsModel.php';
        $opsModel = new \App\Models\OperationsModel($this->db);
        if ($opsModel->addBooking($entity['id'], $customer, $package, $date, $time, $notes)) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error']);
        }
    }

    public function updateBookingStatus() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['is_studio_owner'])) return;
        
        $bookingId = filter_input(INPUT_POST, 'booking_id', FILTER_SANITIZE_NUMBER_INT);
        $status = filter_input(INPUT_POST, 'status', FILTER_SANITIZE_STRING);
        
        require_once __DIR__ . '/../Models/OperationsModel.php';
        $opsModel = new \App\Models\OperationsModel($this->db);
        if ($opsModel->updateBookingStatus($bookingId, $status)) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error']);
        }
    }

    public function updateInteractiveBookingStatus() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) return;
        
        // Allow if owner OR if they have bookings_access permission
        $isOwner = $_SESSION['is_studio_owner'] ?? false;
        $permissions = $_SESSION['permissions'] ?? [];
        if (!$isOwner && !($permissions['bookings_access'] ?? false)) {
            echo json_encode(['status' => 'error', 'message' => 'Access denied']);
            return;
        }
        
        $bookingId = filter_input(INPUT_POST, 'booking_id', FILTER_SANITIZE_NUMBER_INT);
        $status = $_POST['status'] ?? ''; // Direct access is safer than filter_input for some multipart/form-data cases
        
        if (!$bookingId || !$status) {
            echo json_encode(['status' => 'error', 'message' => 'Missing ID or status']);
            return;
        }
        
        $stmt = $this->db->prepare("UPDATE client_bookings SET status = ?, updated_at = NOW() WHERE id = ?");
        if ($stmt->execute([$status, $bookingId])) {
            if (in_array(strtoupper($status), ['CONFIRMED', 'IN_PROGRESS'], true)) {
                require_once __DIR__ . '/../Models/SessionReminderModel.php';
                (new \App\Models\SessionReminderModel($this->db))->applyLateBookingGuard((int) $bookingId);
            }
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database update failed']);
        }
    }

    public function equipmentMarketplace() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: /current-system/');
            exit;
        }

        // Check module access using the centralized method
        if (!$this->checkModuleAccess('Equipment & Supplies Marketplace')) {
            // Allow access to module even without permissions - will show as locked on dashboard
            // No redirect needed
        }

        $userId = $_SESSION['user_id'];
        $isOwner = $_SESSION['is_studio_owner'] ?? false;
        
        // Get studio entity (for owners) or employee's studio
        if ($isOwner) {
            $stmt = $this->db->prepare("SELECT * FROM entities WHERE owner_id = ? AND type = 'Studio'");
            $stmt->execute([$userId]);
            $entity = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            // Employee - get their hired studio
            $stmt = $this->db->prepare("SELECT hired_at_studio_id FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $userData = $stmt->fetch(PDO::FETCH_ASSOC);
            $studioId = $userData['hired_at_studio_id'];
            
            $stmt = $this->db->prepare("SELECT * FROM entities WHERE id = ? AND type = 'Studio'");
            $stmt->execute([$studioId]);
            $entity = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Check if employee has Equipment Marketplace permission
            if ($entity) {
                $permissions = $this->getUserPermissions($userId, $entity['id']);
                if (!($permissions['Equipment Marketplace'] ?? false)) {
                    header('Location: /current-system/');
                    exit;
                }
            }
        }

        if (!$entity) {
            header('Location: /current-system/studio/dashboard');
            exit;
        }

        // Get active suppliers with their product counts
        $stmt = $this->db->prepare("
            SELECT e.*, COUNT(sp.id) as product_count 
            FROM entities e 
            LEFT JOIN supplier_products sp ON e.id = sp.supplier_id AND sp.status = 'Active'
            WHERE e.type = 'Supplier' AND e.status = 'Active'
            GROUP BY e.id
            HAVING product_count > 0
            ORDER BY e.name
        ");
        $stmt->execute();
        $suppliers = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ . '/../Views/studio/equipment_marketplace.php';
    }

    public function supplierCatalog() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: /current-system/');
            exit;
        }

        $userId = $_SESSION['user_id'];
        $supplierId = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
        
        if (!$supplierId) {
            header('Location: /current-system/studio/equipment-marketplace');
            exit;
        }

        // Check if user is studio owner or employee
        $isOwner = $_SESSION['is_studio_owner'] ?? false;
        $userRole = $isOwner ? 'Owner' : 'Employee';
        
        // Get studio entity (for owners) or employee's studio
        if ($isOwner) {
            $stmt = $this->db->prepare("SELECT * FROM entities WHERE owner_id = ? AND type = 'Studio'");
            $stmt->execute([$userId]);
            $entity = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            // Employee - get their hired studio
            $stmt = $this->db->prepare("SELECT hired_at_studio_id FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $userData = $stmt->fetch(PDO::FETCH_ASSOC);
            $studioId = $userData['hired_at_studio_id'];
            
            $stmt = $this->db->prepare("SELECT * FROM entities WHERE id = ? AND type = 'Studio'");
            $stmt->execute([$studioId]);
            $entity = $stmt->fetch(PDO::FETCH_ASSOC);
        }

        if (!$entity) {
            header('Location: /current-system/studio/dashboard');
            exit;
        }

        // Get user permissions for employees
        $permissions = [];
        $hasMarketplaceAccess = false;
        if (!$isOwner) {
            $permissions = $this->getUserPermissions($userId, $entity['id']);
            $hasMarketplaceAccess = $permissions['Equipment Marketplace'] ?? false;
        }

        // Get supplier info
        $stmt = $this->db->prepare("SELECT * FROM entities WHERE id = ? AND type = 'Supplier' AND status = 'Active'");
        $stmt->execute([$supplierId]);
        $supplier = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$supplier) {
            header('Location: /current-system/studio/equipment-marketplace');
            exit;
        }

        // Get supplier products
        $stmt = $this->db->prepare("
            SELECT * FROM supplier_products 
            WHERE supplier_id = ? AND status = 'Active'
            ORDER BY category, item_name
        ");
        $stmt->execute([$supplierId]);
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Get existing recommendations for this employee (if employee)
        $recommendations = [];
        if (!$isOwner && $hasMarketplaceAccess) {
            $stmt = $this->db->prepare("
                SELECT product_id FROM product_recommendations 
                WHERE employee_id = ? AND status = 'Pending'
            ");
            $stmt->execute([$userId]);
            $recommendations = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);
        }

        require_once __DIR__ . '/../Views/studio/supplier_catalog.php';
    }

    public function submitRecommendation() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        $userId = $_SESSION['user_id'];
        $isOwner = $_SESSION['is_studio_owner'] ?? false;
        
        // Only employees can submit recommendations
        if ($isOwner) {
            echo json_encode(['status' => 'error', 'message' => 'Studio owners cannot submit recommendations']);
            return;
        }

        // Get employee's studio
        $stmt = $this->db->prepare("SELECT hired_at_studio_id FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $userData = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$userData || !$userData['hired_at_studio_id']) {
            echo json_encode(['status' => 'error', 'message' => 'Employee not assigned to a studio']);
            return;
        }
        
        $studioId = $userData['hired_at_studio_id'];

        // Check if employee has equipment marketplace permissions
        $permissions = $this->getUserPermissions($userId, $studioId);
        if (!($permissions['Equipment Marketplace'] ?? false)) {
            echo json_encode(['status' => 'error', 'message' => 'Insufficient permissions']);
            return;
        }

        $productId = filter_input(INPUT_POST, 'product_id', FILTER_SANITIZE_NUMBER_INT);
        $supplierId = filter_input(INPUT_POST, 'supplier_id', FILTER_SANITIZE_NUMBER_INT);
        $employeeNotes = filter_input(INPUT_POST, 'employee_notes', FILTER_SANITIZE_STRING);

        if (!$productId || !$supplierId || !$employeeNotes) {
            echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
            return;
        }

        try {
            $this->db->beginTransaction();

            // Check if product exists and is active
            $stmt = $this->db->prepare("SELECT id FROM supplier_products WHERE id = ? AND supplier_id = ? AND status = 'Active'");
            $stmt->execute([$productId, $supplierId]);
            if (!$stmt->fetch()) {
                echo json_encode(['status' => 'error', 'message' => 'Product not found or not available']);
                return;
            }

            // Check if already recommended
            $stmt = $this->db->prepare("
                SELECT id FROM product_recommendations 
                WHERE employee_id = ? AND product_id = ? AND status = 'Pending'
            ");
            $stmt->execute([$userId, $productId]);
            if ($stmt->fetch()) {
                echo json_encode(['status' => 'error', 'message' => 'Product already recommended']);
                return;
            }

            // Insert recommendation
            $stmt = $this->db->prepare("
                INSERT INTO product_recommendations (employee_id, studio_id, supplier_id, product_id, employee_notes, status)
                VALUES (?, ?, ?, ?, ?, 'Pending')
            ");
            
            if ($stmt->execute([$userId, $studioId, $supplierId, $productId, $employeeNotes])) {
                $this->db->commit();
                echo json_encode(['status' => 'success', 'message' => 'Recommendation submitted successfully']);
            } else {
                $this->db->rollBack();
                echo json_encode(['status' => 'error', 'message' => 'Failed to submit recommendation']);
            }
        } catch (PDOException $e) {
            $this->db->rollBack();
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
        }
    }

    public function getRecommendations() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        $userId = $_SESSION['user_id'];
        
        // First check if user is an entity owner (automatic full access)
        $stmt = $this->db->prepare("SELECT id FROM entities WHERE owner_id = ? LIMIT 1");
        $stmt->execute([$userId]);
        $studioId = $stmt->fetchColumn();
        
        // If not owner, check explicit permissions
        if (!$studioId) {
            $stmt = $this->db->prepare("SELECT entity_id FROM user_permissions WHERE user_id = ? AND can_access = 1 LIMIT 1");
            $stmt->execute([$userId]);
            $studioId = $stmt->fetchColumn();
        }
        
        if (!$studioId) {
            echo json_encode(['status' => 'error', 'message' => 'No studio access found']);
            return;
        }

        try {

            // Get recommendations with product and employee details
            $stmt = $this->db->prepare("
                SELECT 
                    pr.id,
                    pr.product_id,
                    pr.supplier_id,
                    pr.batch_order_id,
                    pr.employee_notes,
                    pr.rejection_note,
                    pr.status,
                    pr.created_at,
                    sp.item_name as product_name,
                    sp.tax_inclusive_price as product_price,
                    sp.image_path,
                    sp.description as product_description,
                    sp.category as product_category,
                    sp.warranty as product_warranty,
                    s.name as supplier_name,
                    u.first_name,
                    u.last_name,
                    u.email as employee_email
                FROM product_recommendations pr
                JOIN supplier_products sp ON pr.product_id = sp.id
                JOIN entities s ON pr.supplier_id = s.id
                JOIN users u ON pr.employee_id = u.id
                WHERE pr.studio_id = ?
                ORDER BY pr.created_at DESC
            ");
            $stmt->execute([$studioId]);
            $recommendations = $stmt->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode(['status' => 'success', 'data' => $recommendations]);
        } catch (PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
        }
    }

    public function updateRecommendationStatus() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        $userId = $_SESSION['user_id'];
        
        // First check if user is an entity owner (automatic full access)
        $stmt = $this->db->prepare("SELECT id FROM entities WHERE owner_id = ? LIMIT 1");
        $stmt->execute([$userId]);
        $studioId = $stmt->fetchColumn();
        
        // If not owner, check explicit permissions
        if (!$studioId) {
            $stmt = $this->db->prepare("SELECT entity_id FROM user_permissions WHERE user_id = ? AND can_access = 1 LIMIT 1");
            $stmt->execute([$userId]);
            $studioId = $stmt->fetchColumn();
        }
        
        if (!$studioId) {
            echo json_encode(['status' => 'error', 'message' => 'Access denied']);
            return;
        }

        $recommendationId = $_POST['recommendation_id'] ?? '';
        $newStatus = $_POST['status'] ?? '';
        
        if (!in_array($newStatus, ['Approved', 'Rejected'])) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid status']);
            return;
        }

        try {
            $stmt = $this->db->prepare("
                UPDATE product_recommendations 
                SET status = ?, updated_at = CURRENT_TIMESTAMP 
                WHERE id = ?
            ");
            
            if ($stmt->execute([$newStatus, $recommendationId])) {
                echo json_encode(['status' => 'success', 'message' => "Recommendation $newStatus"]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to update recommendation']);
            }
        } catch (PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
        }
    }

    public function recommendations() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        if (!isset($_SESSION['user_id'])) {
            header('Location: /current-system/');
            exit;
        }

        // Check module access using the centralized method
        if (!$this->checkModuleAccess('Product Recommendations')) {
            // Allow access to module even without permissions - will show as locked on dashboard
            // No redirect needed
        }

        $userId = $_SESSION['user_id'];
        
        // First check if user is an entity owner (automatic full access)
        $stmt = $this->db->prepare("SELECT * FROM entities WHERE owner_id = ? LIMIT 1");
        $stmt->execute([$userId]);
        $entity = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // If not owner, check explicit permissions
        if (!$entity) {
            // Check if user is an employee and get their studio
            $userStmt = $this->db->prepare("SELECT hired_at_studio_id FROM users WHERE id = ?");
            $userStmt->execute([$userId]);
            $userData = $userStmt->fetch(PDO::FETCH_ASSOC);
            
            if ($userData && $userData['hired_at_studio_id']) {
                $stmt = $this->db->prepare("SELECT * FROM entities WHERE id = ? LIMIT 1");
                $stmt->execute([$userData['hired_at_studio_id']]);
                $entity = $stmt->fetch(PDO::FETCH_ASSOC);
            }
        }

        if (!$entity) {
            header('Location: /current-system/access-denied');
            exit;
        }

        // Determine if current user is the owner
        $isOwner = (int)$entity['owner_id'] === (int)$userId;
        $_SESSION['is_studio_owner'] = $isOwner;

        $entityId = $entity['id'];
        $entityName = $entity['name'];

        require_once __DIR__ . '/../Views/studio/recommendations.php';
    }

    public function paymentSettings() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        if (!isset($_SESSION['user_id'])) {
            header('Location: /current-system/');
            exit;
        }

        $userId = $_SESSION['user_id'];
        
        // SECURITY BARRIER: Only Owners and Suppliers can access Payment Vault
        // Check if user is an entity owner
        $stmt = $this->db->prepare("SELECT * FROM entities WHERE owner_id = ? LIMIT 1");
        $stmt->execute([$userId]);
        $ownedEntity = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Check if user is a supplier (entity type = 'Supplier')
        $isSupplier = false;
        if ($ownedEntity && $ownedEntity['type'] === 'Supplier') {
            $isSupplier = true;
        }
        
        // Check if user is a studio owner (entity type = 'Studio')
        $isStudioOwner = false;
        if ($ownedEntity && $ownedEntity['type'] === 'Studio') {
            $isStudioOwner = true;
        }
        
        // Hardcoded security check
        if (!$isStudioOwner && !$isSupplier) {
            die('Access Denied');
        }

        // Get existing payment credentials
        $stmt = $this->db->prepare("SELECT * FROM payment_credentials WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$userId]);
        $credentials = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ . '/../Views/studio/payment_settings.php';
    }

    public function savePaymentCredential() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        $userId = $_SESSION['user_id'];
        
        // SECURITY BARRIER: Only Studio Owners can save payment credentials
        $stmt = $this->db->prepare("SELECT * FROM entities WHERE owner_id = ? AND type = 'Studio' LIMIT 1");
        $stmt->execute([$userId]);
        $isStudioOwner = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$isStudioOwner) {
            echo json_encode(['status' => 'error', 'message' => 'Access Denied: Only studio owners can manage payment credentials']);
            return;
        }

        $platformName = 'PayMongo'; // Fixed to PayMongo integration
        $publicKey = $_POST['public_key'] ?? '';
        $secretKey = $_POST['secret_key'] ?? '';
        
        // API keys are required for PayMongo
        if (empty($publicKey) || empty($secretKey)) {
            echo json_encode(['status' => 'error', 'message' => 'PayMongo API keys are required']);
            return;
        }
        
        // Validate key formats
        if (strpos($publicKey, 'pk_') !== 0 || strpos($secretKey, 'sk_') !== 0) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid PayMongo API key format']);
            return;
        }

        // Handle QR code upload
        $qrCodePath = null;
        if (isset($_FILES['qr_code']) && $_FILES['qr_code']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../public/uploads/payment_qr/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $fileName = 'qr_' . $userId . '_' . time() . '_' . basename($_FILES['qr_code']['name']);
            $filePath = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['qr_code']['tmp_name'], $filePath)) {
                $qrCodePath = '/current-system/public/uploads/payment_qr/' . $fileName;
            }
        }

        try {
            $stmt = $this->db->prepare("
                INSERT INTO payment_credentials (user_id, platform_name, account_name, account_number, qr_code_path, secret_key, public_key)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([$userId, $platformName, 'PayMongo Integration', $publicKey, $qrCodePath, $secretKey, $publicKey]);
            
            echo json_encode(['status' => 'success', 'message' => 'Payment credential saved successfully']);
        } catch (PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
        }
    }

    public function deletePaymentCredential() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        $userId = $_SESSION['user_id'];
        $credentialId = $_POST['credential_id'] ?? '';
        
        // SECURITY BARRIER: Only Studio Owners can delete payment credentials
        $stmt = $this->db->prepare("SELECT * FROM entities WHERE owner_id = ? AND type = 'Studio' LIMIT 1");
        $stmt->execute([$userId]);
        $isStudioOwner = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$isStudioOwner) {
            echo json_encode(['status' => 'error', 'message' => 'Access Denied: Only studio owners can manage payment credentials']);
            return;
        }

        try {
            // Verify the credential belongs to the user
            $stmt = $this->db->prepare("SELECT qr_code_path FROM payment_credentials WHERE id = ? AND user_id = ?");
            $stmt->execute([$credentialId, $userId]);
            $credential = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$credential) {
                echo json_encode(['status' => 'error', 'message' => 'Credential not found']);
                return;
            }
            
            // Delete QR code file if exists
            if ($credential['qr_code_path']) {
                $filePath = __DIR__ . '/../../' . ltrim($credential['qr_code_path'], '/');
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }
            
            // Delete from database
            $stmt = $this->db->prepare("DELETE FROM payment_credentials WHERE id = ? AND user_id = ?");
            $stmt->execute([$credentialId, $userId]);
            
            echo json_encode(['status' => 'success', 'message' => 'Payment credential deleted successfully']);
        } catch (PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
        }
    }

    /**
     * Create automatic CAPEX entry for equipment purchases
     */
    private function createCAPEXEntry($entityId, $assetName, $cost, $purchaseDate, $source, $inventoryItemId = null) {
        try {
            // Use the studio's current global recovery period, default 12 months
            $recStmt = $this->db->prepare("
                SELECT COALESCE(MAX(recovery_period_months), 12) 
                FROM studio_capex 
                WHERE entity_id = ? AND linked_from_inventory = 0
            ");
            $recStmt->execute([$entityId]);
            $recoveryMonths = (int) $recStmt->fetchColumn() ?: 12;

            $monthlyROIRequirement = round($cost / $recoveryMonths, 2);
            
            // Insert into CAPEX table, storing the inventory_item_id for future update lookups
            $stmt = $this->db->prepare("
                INSERT INTO studio_capex (
                    entity_id, asset_name, cost, purchase_date, source, 
                    recovery_period_months, monthly_roi_requirement, linked_from_inventory, inventory_item_id
                ) VALUES (?, ?, ?, ?, ?, ?, ?, 1, ?)
            ");
            
            $stmt->execute([
                $entityId, 
                $assetName, 
                $cost, 
                $purchaseDate ?: date('Y-m-d'), 
                $source,
                $recoveryMonths,
                $monthlyROIRequirement,
                $inventoryItemId
            ]);
            
            error_log("CAPEX entry created: $assetName - Cost: ₱$cost - Recovery: $recoveryMonths mo - Source: $source");
            
        } catch (PDOException $e) {
            error_log("CAPEX creation error: " . $e->getMessage());
        }
    }

    public function getStudioAvailability() {
        header('Content-Type: application/json');
        
        $studioId = isset($_GET['studio_id']) ? (int)$_GET['studio_id'] : 0;
        if (!$studioId) {
            echo json_encode(['status' => 'error', 'message' => 'Missing studio ID']);
            return;
        }

        try {
            $stmt = $this->db->prepare("
                SELECT cb.id, cb.shoot_date, cb.shoot_time, cb.package_id, sp.duration as package_duration
                FROM client_bookings cb
                LEFT JOIN studio_packages sp ON cb.package_id = sp.id
                WHERE cb.studio_id = ? 
                AND cb.status != 'CANCELLED'
            ");
            $stmt->execute([$studioId]);
            $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode([
                'status' => 'success',
                'bookings' => $bookings
            ]);
        } catch (\PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    private function parseDurationToMinutes($durationStr) {
        $durationStr = strtolower(trim($durationStr));
        if (strpos($durationStr, 'hour') !== false) {
            preg_match('/([\d\.]+)/', $durationStr, $matches);
            $hours = !empty($matches[1]) ? (float)$matches[1] : 1.0;
            return (int)($hours * 60);
        } elseif (strpos($durationStr, 'min') !== false) {
            preg_match('/([\d\.]+)/', $durationStr, $matches);
            $mins = !empty($matches[1]) ? (float)$matches[1] : 60.0;
            return (int)$mins;
        }
        return 60; // default 1 hour
    }

    public function getClientSessionInfo() {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Guest']);
            return;
        }

        $userId = $_SESSION['user_id'];
        $stmt = $this->db->prepare("SELECT first_name, last_name, email FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            echo json_encode([
                'status' => 'success',
                'name' => $user['first_name'] . ' ' . $user['last_name'],
                'email' => $user['email']
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'User not found']);
        }
    }

    public function createClientBooking() {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();

        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid data']);
            return;
        }

        $studioId = (int)$input['studio_id'];
        $packageId = (int)$input['package_id'];
        $clientName = $input['client_name'] ?? '';
        $clientEmail = $input['client_email'] ?? '';
        $clientPhone = $input['client_phone'] ?? '';
        $shootType = $input['shoot_type'] ?? '';
        $venue = $input['venue'] ?? '';
        $shootDate = $input['shoot_date'] ?? '';
        $shootTime = $input['shoot_time'] ?? '';
        $notes = $input['notes'] ?? '';
        $paymentType = $input['payment_type'] ?? 'downpayment';
        $totalPrice = (float)($input['total_price'] ?? 0);
        $termsAgreed = $input['terms_agreed'] ?? false;

        if (!$termsAgreed) {
            echo json_encode(['status' => 'error', 'message' => 'You must agree to the terms and conditions']);
            return;
        }

        // Validate 24-hour notice (prevent past or same-day bookings)
        $today = new \DateTime('now', new \DateTimeZone('Asia/Manila'));
        $todayStr = $today->format('Y-m-d');
        
        if (strtotime($shootDate) <= strtotime($todayStr)) {
            echo json_encode(['status' => 'error', 'message' => 'Studio requires 24-hour advance booking notice.']);
            return;
        }

        // Fetch package duration
        $pkgStmt = $this->db->prepare("SELECT duration FROM studio_packages WHERE id = ?");
        $pkgStmt->execute([$packageId]);
        $pkgDurationStr = $pkgStmt->fetchColumn() ?: '1 hour';
        $pkgDurationMin = $this->parseDurationToMinutes($pkgDurationStr);

        // Convert selected start time to minutes from midnight
        $timeParts = explode(':', $shootTime);
        $startMin = (int)$timeParts[0] * 60 + (int)($timeParts[1] ?? 0);
        $endMin = $startMin + $pkgDurationMin;

        // Fetch studio opening hours from entities table
        $stmtStudio = $this->db->prepare("SELECT opening_hours FROM entities WHERE id = ?");
        $stmtStudio->execute([$studioId]);
        $openingHoursRaw = $stmtStudio->fetchColumn();
        
        $openingHours = json_decode($openingHoursRaw, true) ?: [
            'days' => [1,2,3,4,5],
            'start' => '09:00',
            'end' => '18:00'
        ];
        
        // Parse opening hours to minutes from midnight
        $startParts = explode(':', $openingHours['start']);
        $endParts = explode(':', $openingHours['end']);
        $operatingStartMin = (int)$startParts[0] * 60 + (int)($startParts[1] ?? 0);
        $operatingEndMin = (int)$endParts[0] * 60 + (int)($endParts[1] ?? 0);

        // Check if selected slot fits within studio's actual operating hours
        if ($startMin < $operatingStartMin || $endMin > $operatingEndMin) {
            $startDisplay = date("g:i A", strtotime($openingHours['start']));
            $endDisplay = date("g:i A", strtotime($openingHours['end']));
            echo json_encode([
                'status' => 'error', 
                'message' => "Selected time falls outside of operating hours ($startDisplay - $endDisplay)."
            ]);
            return;
        }

        // Fetch active bookings on that date to check overlap
        $stmtBookings = $this->db->prepare("
            SELECT cb.id, cb.shoot_time, sp.duration 
            FROM client_bookings cb
            LEFT JOIN studio_packages sp ON cb.package_id = sp.id
            WHERE cb.studio_id = ? 
            AND cb.shoot_date = ? 
            AND cb.status != 'CANCELLED'
        ");
        $stmtBookings->execute([$studioId, $shootDate]);
        $activeBookings = $stmtBookings->fetchAll(PDO::FETCH_ASSOC);

        foreach ($activeBookings as $ab) {
            $abTime = $ab['shoot_time'];
            if ($abTime === '00:00:00') {
                // Manually blocked day
                echo json_encode(['status' => 'error', 'message' => 'This date has been blocked by the studio.']);
                return;
            }

            $abParts = explode(':', $abTime);
            $abStartMin = (int)$abParts[0] * 60 + (int)($abParts[1] ?? 0);
            $abDurationStr = $ab['duration'] ?: '1 hour';
            $abDurationMin = $this->parseDurationToMinutes($abDurationStr);
            $abEndMin = $abStartMin + $abDurationMin;

            if ($startMin < $abEndMin && $abStartMin < $endMin) {
                echo json_encode(['status' => 'error', 'message' => 'This slot was just taken']);
                return;
            }
        }

        // Calculate amount to pay now
        $amountToPay = 1000.00; // Default downpayment
        if ($paymentType === 'partial') {
            $amountToPay = $totalPrice * 0.5;
        } else if ($paymentType === 'full') {
            $amountToPay = $totalPrice;
        }

        try {
            // Get studio's PayMongo keys
            $stmt = $this->db->prepare("
                SELECT secret_key, public_key FROM payment_credentials 
                WHERE user_id = (SELECT owner_id FROM entities WHERE id = ?) 
                AND platform_name = 'PayMongo' LIMIT 1
            ");
            $stmt->execute([$studioId]);
            $creds = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$creds || empty($creds['secret_key'])) {
                echo json_encode(['status' => 'error', 'message' => 'Studio has not configured PayMongo payments yet.']);
                return;
            }

            $this->db->beginTransaction();

            // Insert pending booking with payment_type
            $stmt = $this->db->prepare("
                INSERT INTO client_bookings (
                    studio_id, package_id, client_user_id, client_name, client_email, 
                    client_phone, shoot_type, venue, shoot_date, shoot_time, 
                    terms_agreed, status, reservation_fee, payment_status, payment_type, notes
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'INQUIRY', ?, 'pending', ?, ?)
            ");
            $stmt->execute([
                $studioId, $packageId, $_SESSION['user_id'] ?? null, $clientName, $clientEmail,
                $clientPhone, $shootType, $venue, $shootDate, $shootTime,
                $termsAgreed, $amountToPay, $paymentType, $notes
            ]);
            $bookingId = $this->db->lastInsertId();

            require_once __DIR__ . '/../Models/SessionReminderModel.php';
            (new \App\Models\SessionReminderModel($this->db))->applyLateBookingGuard((int) $bookingId);

            // Create PayMongo Checkout Session
            $secretKey = $creds['secret_key'];
            $baseUrl = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'];
            $payload = [
                'data' => [
                    'attributes' => [
                        'send_email_receipt' => true,
                        'show_description' => true,
                        'show_line_items' => true,
                        'description' => ucfirst($paymentType) . ' for ' . $shootType,
                        'line_items' => [
                            [
                                'currency' => 'PHP',
                                'amount' => (int)($amountToPay * 100), // convert to cents
                                'name' => ucfirst($paymentType),
                                'quantity' => 1,
                                'description' => 'Payment for studio booking services'
                            ]
                        ],
                        'payment_method_types' => ['card', 'gcash', 'paymaya'],
                        'success_url' => $baseUrl . "/current-system/studio/profile/$studioId?status=success&booking_id=$bookingId",
                        'cancel_url' => $baseUrl . "/current-system/studio/profile/$studioId?status=cancelled",
                        'metadata' => [
                            'booking_id' => (string)$bookingId,
                            'studio_id' => (string)$studioId,
                            'type' => 'client_booking'
                        ]
                    ]
                ]
            ];

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, "https://api.paymongo.com/v1/checkout_sessions");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'Authorization: Basic ' . base64_encode($secretKey . ':')
            ]);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            $response = curl_exec($ch);
            curl_close($ch);

            $resData = json_decode($response, true);
            if (isset($resData['data']['attributes']['checkout_url'])) {
                $checkoutUrl = $resData['data']['attributes']['checkout_url'];
                $sessionId = $resData['data']['id'];

                // Update booking with session ID
                $updateStmt = $this->db->prepare("UPDATE client_bookings SET paymongo_session_id = ?, paymongo_checkout_url = ? WHERE id = ?");
                $updateStmt->execute([$sessionId, $checkoutUrl, $bookingId]);

                $this->db->commit();
                echo json_encode(['status' => 'success', 'checkout_url' => $checkoutUrl]);
            } else {
                $this->db->rollBack();
                error_log("PayMongo Session Error: " . $response);
                echo json_encode(['status' => 'error', 'message' => 'Failed to create payment session. Please try again.']);
            }

        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            error_log("Booking Create Error: " . $e->getMessage() . " in " . $e->getFile() . " on line " . $e->getLine());
            echo json_encode(['status' => 'error', 'message' => 'Server error: ' . $e->getMessage()]);
        }
    }
    public function generateBookingReceipt() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['is_studio_owner'])) return;
        
        $bookingId = filter_input(INPUT_POST, 'booking_id', FILTER_SANITIZE_NUMBER_INT);
        if (!$bookingId) {
            echo json_encode(['status' => 'error', 'message' => 'Missing booking ID']);
            return;
        }

        try {
            // Fetch booking details
            $stmt = $this->db->prepare("
                SELECT cb.*, e.name as studio_name, sp.name as package_name 
                FROM client_bookings cb
                JOIN entities e ON cb.studio_id = e.id
                LEFT JOIN studio_packages sp ON cb.package_id = sp.id
                WHERE cb.id = ?
            ");
            $stmt->execute([$bookingId]);
            $booking = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$booking) {
                echo json_encode(['status' => 'error', 'message' => 'Booking not found']);
                return;
            }

            // Create premium HTML receipt content
            $receiptNo = 'RCPT-' . str_pad($bookingId, 6, '0', STR_PAD_LEFT);
            $date = date('Y-m-d H:i:s');
            $packageName = $booking['package_name'] ?: 'Custom Package';
            $amountFormatted = number_format($booking['reservation_fee'], 2);
            $paymentType = ucfirst($booking['payment_type']);
            $studioName = htmlspecialchars($booking['studio_name']);
            $clientName = htmlspecialchars($booking['client_name']);

            $content = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - $receiptNo</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #10b981;
            --primary-dark: #059669;
            --bg: #050505;
            --surface: #111111;
            --border: rgba(255, 255, 255, 0.1);
            --text: #ffffff;
            --text-muted: #9ca3af;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            background: var(--bg); 
            color: var(--text); 
            font-family: 'Inter', sans-serif; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh;
            padding: 20px;
        }
        .receipt-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 24px;
            width: 100%;
            max-width: 500px;
            padding: 40px;
            position: relative;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
            overflow: hidden;
        }
        .receipt-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; height: 6px;
            background: linear-gradient(to right, var(--primary), var(--primary-dark));
        }
        .header { text-align: center; margin-bottom: 40px; }
        .studio-name { font-size: 24px; font-weight: 800; letter-spacing: -0.5px; margin-bottom: 8px; }
        .receipt-label { 
            display: inline-block;
            background: rgba(16, 185, 129, 0.1);
            color: var(--primary);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .meta-info { 
            display: flex; 
            justify-content: space-between; 
            margin-bottom: 30px; 
            padding: 20px 0;
            border-top: 1px dashed var(--border);
            border-bottom: 1px dashed var(--border);
        }
        .meta-item { display: flex; flex-direction: column; gap: 4px; }
        .meta-lbl { font-size: 11px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; }
        .meta-val { font-size: 14px; font-weight: 600; }

        .details { margin-bottom: 40px; }
        .detail-row { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .detail-lbl { color: var(--text-muted); font-size: 14px; }
        .detail-val { font-weight: 500; text-align: right; }

        .amount-section { 
            background: rgba(255,255,255,0.03); 
            padding: 24px; 
            border-radius: 16px; 
            text-align: center;
            margin-bottom: 30px;
        }
        .total-lbl { font-size: 13px; color: var(--text-muted); margin-bottom: 8px; }
        .total-val { font-size: 36px; font-weight: 800; color: var(--primary); }

        .footer { text-align: center; color: var(--text-muted); font-size: 13px; line-height: 1.6; }
        .verified-payment {
            display: flex; align-items: center; justify-content: center; gap: 6px;
            margin-top: 20px; color: var(--primary); font-weight: 600; font-size: 12px;
        }
        
        @media print {
            body { background: white; color: black; }
            .receipt-card { border: 1px solid #eee; box-shadow: none; }
            .receipt-card::before { display: none; }
        }
    </style>
</head>
<body>
    <div class="receipt-card">
        <div class="header">
            <div class="studio-name">$studioName</div>
            <div class="receipt-label">Official Receipt</div>
        </div>

        <div class="meta-info">
            <div class="meta-item">
                <span class="meta-lbl">Receipt No</span>
                <span class="meta-val">$receiptNo</span>
            </div>
            <div class="meta-item" style="text-align: right;">
                <span class="meta-lbl">Date</span>
                <span class="meta-val">$date</span>
            </div>
        </div>

        <div class="details">
            <div class="detail-row">
                <span class="detail-lbl">Client</span>
                <span class="detail-val">$clientName</span>
            </div>
            <div class="detail-row">
                <span class="detail-lbl">Service Package</span>
                <span class="detail-val">$packageName</span>
            </div>
            <div class="detail-row">
                <span class="detail-lbl">Payment Type</span>
                <span class="detail-val">$paymentType</span>
            </div>
        </div>

        <div class="amount-section">
            <div class="total-lbl">Amount Paid</div>
            <div class="total-val">&#8369;$amountFormatted</div>
        </div>

        <div class="footer">
            <p>Thank you for choosing $studioName!</p>
            <p>Your booking is now confirmed. We look forward to seeing you!</p>
            
            <div class="verified-payment">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                Securely Processed via Heartifact
            </div>
        </div>
    </div>
</body>
</html>
HTML;

            // Save to file
            $uploadDir = __DIR__ . '/../../public/uploads/receipts/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            $fileName = $receiptNo . '.html';
            file_put_contents($uploadDir . $fileName, $content);

            $receiptUrl = '/current-system/public/uploads/receipts/' . $fileName;

            // Update database
            $stmtUpdate = $this->db->prepare("UPDATE client_bookings SET receipt_url = ? WHERE id = ?");
            $stmtUpdate->execute([$receiptUrl, $bookingId]);

            echo json_encode(['status' => 'success', 'receipt_url' => $receiptUrl]);
        } catch (\Exception $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }
        
    public function updateStudioProfile() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        header('Content-Type: application/json');

        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        $userId = $_SESSION['user_id'];
        $entityId = $this->getActiveEntityId();
        
        if (!$entityId) {
            echo json_encode(['status' => 'error', 'message' => 'Studio entity not found']);
            return;
        }

        try {
            $bio = $_POST['bio'] ?? '';
            $address = $_POST['address'] ?? '';
            $categories = $_POST['categories'] ?? '';

            require_once __DIR__ . '/../Models/GalleryModel.php';
            $galleryModel = new \App\Models\GalleryModel($this->db);
            $galleryModel->ensureTables();

            // Handle operating hours as JSON
            $operatingDays = $_POST['operating_days'] ?? [1,2,3,4,5];
            $openingTime = $_POST['opening_time'] ?? '09:00';
            $closingTime = $_POST['closing_time'] ?? '18:00';
            $openingHours = json_encode([
                'days' => array_map('intval', $operatingDays),
                'start' => $openingTime,
                'end' => $closingTime
            ]);

            // Handle Profile Picture Upload
            $pfpPath = null;
            if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
                $pfpPath = $this->handleFileUpload($_FILES['profile_picture'], 'profiles');
            }

            // Handle Cover Photo Upload
            $coverPath = null;
            if (isset($_FILES['cover_photo']) && $_FILES['cover_photo']['error'] === UPLOAD_ERR_OK) {
                $coverPath = $this->handleFileUpload($_FILES['cover_photo'], 'covers');
            }

            // Handle Gallery Uploads → studio_gallery table
            $newGalleryPaths = [];
            if (isset($_FILES['portfolio_gallery'])) {
                $files = $_FILES['portfolio_gallery'];
                $fileCount = is_array($files['name']) ? count($files['name']) : 0;
                for ($i = 0; $i < $fileCount; $i++) {
                    if ($files['error'][$i] === UPLOAD_ERR_OK) {
                        $fileData = [
                            'name' => $files['name'][$i],
                            'type' => $files['type'][$i],
                            'tmp_name' => $files['tmp_name'][$i],
                            'error' => $files['error'][$i],
                            'size' => $files['size'][$i]
                        ];
                        $path = $this->handleFileUpload($fileData, 'gallery');
                        if ($path) {
                            $newGalleryPaths[] = $path;
                        }
                    }
                }
            }
            if (!empty($newGalleryPaths)) {
                $galleryModel->addManualImages($entityId, $newGalleryPaths);
            }

            // Update Database
            $sql = "UPDATE entities SET 
                    bio = ?, 
                    address = ?, 
                    opening_hours = ?, 
                    categories = ?";
            
            $params = [$bio, $address, $openingHours, $categories];

            if ($pfpPath) {
                $sql .= ", profile_picture = ?, studio_logo_url = ?";
                $params[] = $pfpPath;
                $params[] = $pfpPath;
            }
            if ($coverPath) {
                $sql .= ", cover_photo = ?";
                $params[] = $coverPath;
            }

            $sql .= " WHERE id = ?";
            $params[] = $entityId;

            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);

            $galleryModel->syncPortfolioGalleryJson($entityId);

            $response = ['status' => 'success', 'message' => 'Profile updated'];
            if ($pfpPath) {
                $response['studio_logo_url'] = $pfpPath . '?v=' . time();
                $response['profile_picture'] = $pfpPath . '?v=' . time();
            }

            echo json_encode($response);

        } catch (Exception $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    private function handleFileUpload($file, $subfolder) {
        $uploadDir = __DIR__ . '/../../public/uploads/' . $subfolder . '/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '.' . $ext;
        $targetPath = $uploadDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            return '/current-system/public/uploads/' . $subfolder . '/' . $filename;
        }
        return null;
    }

    /**
     * DELETE /api/gallery/:id — Remove a Visual Gallery image (DB row + physical file).
     */
    public function deleteGalleryImage(int $galleryId)
    {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        $entityId = $this->getActiveEntityId();
        if (!$entityId) {
            echo json_encode(['status' => 'error', 'message' => 'Studio not found']);
            return;
        }

        require_once __DIR__ . '/../Models/GalleryModel.php';
        $galleryModel = new \App\Models\GalleryModel($this->db);

        if (!$galleryModel->deleteImage($galleryId, $entityId)) {
            echo json_encode(['status' => 'error', 'message' => 'Gallery image not found']);
            return;
        }

        echo json_encode(['status' => 'success']);
    }

    public function marketplaceOrders()
    {
        if (session_status() === PHP_SESSION_NONE)
            session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: /current-system/');
            exit;
        }

        $userId = (int) $_SESSION['user_id'];
        
        // Find the active studio entity (supports owner or employee with permissions)
        $studioId = $this->getActiveEntityId();

        if (!$studioId) {
            header('Location: /current-system/studio/dashboard');
            exit;
        }

        $studio = ['id' => $studioId];

        // Fetch all batch orders for this studio
        $stmt = $this->db->prepare("
            SELECT bo.*, e.name as supplier_name 
            FROM batch_orders bo
            JOIN entities e ON bo.supplier_id = e.id
            WHERE bo.studio_id = ?
            ORDER BY bo.created_at DESC
        ");
        $stmt->execute([$studio['id']]);
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Fetch items for each order
        foreach ($orders as &$order) {
            $itemStmt = $this->db->prepare("SELECT * FROM batch_order_items WHERE batch_order_id = ?");
            $itemStmt->execute([$order['id']]);
            $order['items'] = $itemStmt->fetchAll(PDO::FETCH_ASSOC);
        }

        require_once __DIR__ . '/../Views/studio/orders.php';
    }

    public function updatePortfolioConsent() {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        // Allow if owner OR if they have bookings_access permission
        $isOwner = $_SESSION['is_studio_owner'] ?? false;
        $permissions = $_SESSION['permissions'] ?? [];
        if (!$isOwner && !($permissions['bookings_access'] ?? false)) {
            echo json_encode(['status' => 'error', 'message' => 'Access denied']);
            return;
        }

        $bookingId = filter_input(INPUT_POST, 'booking_id', FILTER_VALIDATE_INT);
        $consent = trim($_POST['portfolio_consent'] ?? '');
        $constraints = trim($_POST['portfolio_constraints'] ?? '');

        if (!$bookingId || !in_array($consent, ['Granted', 'Restricted', 'Denied'], true)) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid inputs']);
            return;
        }

        try {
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

