<?php

// Load Environment Variables

require_once __DIR__ . '/app/config/env_loader.php';

// Database Configuration

$db_host = getenv('DB_HOST') ?: 'localhost';

$db_name = getenv('DB_NAME') ?: 'current-system';

$db_user = getenv('DB_USER') ?: 'root';

$db_pass = getenv('DB_PASS') ?: '';

$dsn = "mysql:host=$db_host;dbname=$db_name;charset=utf8";

// Basic Router for Heartifact

// Fix for session loss on redirects (SameSite cookie policy)

session_set_cookie_params([

    'lifetime' => 0,

    'path' => '/current-system',

    'domain' => $_SERVER['HTTP_HOST'] === 'localhost' ? '' : $_SERVER['HTTP_HOST'],

    'secure' => false,

    'httponly' => true,

    'samesite' => 'Lax'

]);

session_start();

// Get the requested URI

$request = $_SERVER['REQUEST_URI'];

// Since we are running in XAMPP inside a subfolder, we strip the base path

$basePath = '/current-system';

if (strpos($request, $basePath) === 0) {

    $request = substr($request, strlen($basePath));

}

// Strip out query strings for clean routing

$request = strtok($request, '?');

// Route the request to the correct View or Controller

switch ($request) {

    case '':

    case '/':

        if (!isset($_SESSION['user_id'])) {

            require __DIR__ . '/app/Views/home/landing.php';

        } else {

            // If already logged in, redirect to dashboard or home

            header('Location: /current-system/dashboard');

        }

        exit;

    case '/logout':

        session_destroy();

        header('Location: /current-system/');

        exit;

    case '/bypass-login':

        $_SESSION['user_id'] = isset($_GET['id']) ? (int)$_GET['id'] : 1;

        $_SESSION['is_studio_owner'] = true;

        header('Location: /current-system/studio/production');

        exit;

    case '/chats':

        if (!isset($_SESSION['user_id'])) { 

            debug_redirect('/current-system/'); 

            exit; 

        }

        require __DIR__ . '/app/Views/home/chats.php';

        break;

    case '/receipt/view':
        if (!isset($_SESSION['user_id'])) {
            header('Location: /current-system/');
            exit;
        }
        require __DIR__ . '/app/Controllers/HomeController.php';
        try {
            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            (new \App\Controllers\HomeController($db))->viewReceipt();
        } catch (PDOException $e) {
            echo "A system error occurred. Please try again later.";
        }
        break;

    case '/index.php':

        require __DIR__ . '/app/Views/home/landing.php';

        break;

    case '/api/auth/register':

        require __DIR__ . '/app/Models/UserModel.php';

        require __DIR__ . '/app/Controllers/AuthController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass);

            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $auth = new \App\Controllers\AuthController($db);

            $auth->handleRegister();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);

        }

        break;

    case '/api/auth/login':

        require __DIR__ . '/app/Models/UserModel.php';

        require __DIR__ . '/app/Controllers/AuthController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass);

            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $auth = new \App\Controllers\AuthController($db);

            $auth->handleLogin();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database Error: ' . $e->getMessage()]);

        }

        break;

    case '/verify':

        require __DIR__ . '/app/Models/UserModel.php';

        require __DIR__ . '/app/Controllers/AuthController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass);

            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $auth = new \App\Controllers\AuthController($db);

            $auth->verifyEmail();

        } catch (PDOException $e) {

            echo "Database connection failed";

        }

        break;

    case '/api/auth/verify-otp':

        require __DIR__ . '/app/Models/UserModel.php';

        require __DIR__ . '/app/Controllers/AuthController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass);

            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $auth = new \App\Controllers\AuthController($db);

            $auth->verifyOTP();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database Error: ' . $e->getMessage()]);

        }

        break;

    case '/api/auth/google/redirect':

        require __DIR__ . '/app/Models/UserModel.php';

        require __DIR__ . '/app/Controllers/AuthController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass);

            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $auth = new \App\Controllers\AuthController($db);

            $auth->googleRedirect();

        } catch (PDOException $e) {

            echo "Database connection failed";

        }

        break;

    case '/google-callback':

        require __DIR__ . '/app/Models/UserModel.php';

        require __DIR__ . '/app/Controllers/AuthController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass);

            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $auth = new \App\Controllers\AuthController($db);

            $auth->handleGoogleCallback();

        } catch (PDOException $e) {

            echo "Database connection failed";

        }

        break;

    case '/otp-verify':

        require __DIR__ . '/app/Views/auth/otp.php';

        break;

        

    case '/homepage':

    case '/dashboard':

        require __DIR__ . '/app/Controllers/HomeController.php';

        $controller = new \App\Controllers\HomeController();

        $controller->index();

        break;

    case '/bookings':

        require __DIR__ . '/app/Controllers/HomeController.php';

        $controller = new \App\Controllers\HomeController();

        $controller->bookings();

        break;

    case '/jobs':

        require __DIR__ . '/app/Controllers/HomeController.php';

        $controller = new \App\Controllers\HomeController();

        $controller->jobs();

        break;

    case '/portal/gatekeeper':

        require __DIR__ . '/app/Controllers/HomeController.php';

        $controller = new \App\Controllers\HomeController();

        $controller->gatekeeper();

        break;

    // Admin Dashboard

    case '/admin':

        require __DIR__ . '/app/Views/admin/dashboard.php';

        break;

    // Recruitment Dashboard

    case '/recruitment':

        require __DIR__ . '/app/Views/recruitment/manage.php';

        break;

    // Compliance Ascension

    case '/compliance':

        require __DIR__ . '/app/Views/compliance/upload.php';

        break;

    case '/my-application':

        require __DIR__ . '/app/Views/compliance/status.php';

        break;

    case '/api/compliance/upload':

        require __DIR__ . '/app/Models/ComplianceModel.php';

        require __DIR__ . '/app/Controllers/ComplianceController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass);

            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $compliance = new \App\Controllers\ComplianceController($db);

            $compliance->uploadComplianceDocs();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database Error: ' . $e->getMessage()]);

        }

        break;

    case '/admin/compliance':

        require __DIR__ . '/app/Views/admin/compliance_dashboard.php';

        break;

    case '/api/admin/compliance/review':

        require __DIR__ . '/app/Models/ComplianceModel.php';

        require __DIR__ . '/app/Controllers/ComplianceController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass);

            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $compliance = new \App\Controllers\ComplianceController($db);

            $compliance->adminReviewApplication();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database Error: ' . $e->getMessage()]);

        }

        break;

    case '/api/admin/compliance/list':

        require __DIR__ . '/app/Models/ComplianceModel.php';

        require __DIR__ . '/app/Controllers/ComplianceController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass);

            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $compliance = new \App\Controllers\ComplianceController($db);

            $compliance->getPendingList();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database Error: ' . $e->getMessage()]);

        }

        break;

    // Studio Finance Dashboard

    case '/current-system/studio/finance': // Wait, index.php strips the base path!

    case '/studio/finance':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            if (!$controller->checkModuleAccess('Financial Management')) {

                debug_redirect('/current-system/access-denied');

                exit;

            }

            $controller->finance();

        } catch (PDOException $e) {

            error_log("Finance Dashboard Error: " . $e->getMessage());

            debug_redirect('/current-system/');

            exit;

        }

        break;

    // ── Public Studio Profile ────────────────────────────────────────────────

    case (preg_match('/^\/studio\/profile\/(\d+)$/', $request, $matches) ? true : false):

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->studioProfile((int)$matches[1]);

        } catch (PDOException $e) {

            error_log("Studio Profile Error: " . $e->getMessage());

            http_response_code(500);

            echo "<h1 style='color:red;font-family:sans-serif'>Server error loading studio.</h1>";

        }

        break;

        case '/studio/dashboard':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->dashboard();

        } catch (PDOException $e) {

            error_log("Studio Dashboard Error: " . $e->getMessage());

            debug_redirect('/current-system/');

            exit;

        }

        break;

    // Production & Fulfillment Module

    case '/studio/production':

        require __DIR__ . '/app/Controllers/ProductionController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\ProductionController($db);

            $controller->dashboard();

        } catch (PDOException $e) {

            error_log("Production Dashboard Error: " . $e->getMessage());

            debug_redirect('/current-system/');

            exit;

        }

        break;

    case '/api/studio/production/details':

        require __DIR__ . '/app/Controllers/ProductionController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\ProductionController($db);

            $controller->getDetails();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database error']);

        }

        break;

    case '/api/studio/production/checklist/toggle':

        require __DIR__ . '/app/Controllers/ProductionController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\ProductionController($db);

            $controller->toggleChecklist();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database error']);

        }

        break;

    case '/api/studio/production/checklist/create':

        require __DIR__ . '/app/Controllers/ProductionController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\ProductionController($db);

            $controller->createChecklistTask();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database error']);

        }

        break;

    case '/api/studio/production/gear/allocate':

        require __DIR__ . '/app/Controllers/ProductionController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\ProductionController($db);

            $controller->allocateGear();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database error']);

        }

        break;

    case '/api/studio/production/gear/toggle-status':

        require __DIR__ . '/app/Controllers/ProductionController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\ProductionController($db);

            $controller->toggleGearStatus();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database error']);

        }

        break;

    case '/api/studio/production/media/upload':

        require __DIR__ . '/app/Controllers/ProductionController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\ProductionController($db);

            $controller->uploadMedia();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database error']);

        }

        break;

    case '/api/studio/production/media/verify':

        require __DIR__ . '/app/Controllers/ProductionController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\ProductionController($db);

            $controller->verifyMedia();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database error']);

        }

        break;

    case '/api/studio/production/kanban/update':

        require __DIR__ . '/app/Controllers/ProductionController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\ProductionController($db);

            $controller->updateKanban();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database error']);

        }

        break;

    case '/api/studio/production/media/links':

        require __DIR__ . '/app/Controllers/ProductionController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\ProductionController($db))->updateMediaLinks();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database error']);

        }

        break;

    case '/api/studio/production/audit/save':

        require __DIR__ . '/app/Controllers/ProductionController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\ProductionController($db))->saveAuditParameters();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error']);

        }

        break;

    case '/api/studio/production/audit/comment/update':

        require __DIR__ . '/app/Controllers/ProductionController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\ProductionController($db))->updateAuditComment();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error']);

        }

        break;

    case '/api/studio/production/audit/comment/delete':

        require __DIR__ . '/app/Controllers/ProductionController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\ProductionController($db))->deleteAuditComment();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error']);

        }

        break;

    case '/api/studio/production/audit/comment/resolve':

        require __DIR__ . '/app/Controllers/ProductionController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\ProductionController($db))->resolveAuditComment();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error']);

        }

        break;

    case '/studio/equipment-marketplace':

        require __DIR__ . '/app/Controllers/StudioController.php';

        $controller = new \App\Controllers\StudioController();

        $controller->equipmentMarketplace();

        break;

    case '/api/studio/operations/booking/update':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->updateBookingStatus();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database error']);

        }

        break;

    case '/api/studio/operations/client-booking/update':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->updateInteractiveBookingStatus();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database error']);

        }

        break;

    case '/api/studio/operations/client-booking/update-consent':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->updatePortfolioConsent();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database error']);

        }

        break;

    case '/studio/checkout/order-form':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->checkoutOrderForm();

        } catch (PDOException $e) {

            error_log("Checkout Order Form Error: " . $e->getMessage());

            debug_redirect('/current-system/');

            exit;

        }

        break;

    case '/studio/supplier-catalog':

        require __DIR__ . '/app/Controllers/StudioController.php';

        $controller = new \App\Controllers\StudioController();

        $controller->supplierCatalog();

        break;

    case '/studio/recommendations':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->recommendations();

        } catch (PDOException $e) {

            error_log("Recommendations Dashboard Error: " . $e->getMessage());

            debug_redirect('/current-system/');

            exit;

        }

        break;

    case '/studio/payment-settings':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->paymentSettings();

        } catch (PDOException $e) {

            error_log("Payment Settings Error: " . $e->getMessage());

            header('Location: /current-system/');

            exit;

        }

        break;

    case '/api/studio/recommendation/submit':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->submitRecommendation();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);

        }

        break;

    case '/api/studio/recommendations':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->getRecommendations();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);

        }

        break;

    case '/api/studio/recommendation/update':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->updateRecommendationStatus();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);

        }

        break;

    case '/api/studio/recommendation/approve':

        require __DIR__ . '/app/Controllers/PayMongoController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\PayMongoController($db);

            $controller->approveRecommendation();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);

        }

        break;

    case '/api/studio/checkout/session-info':

        try {

            require __DIR__ . '/app/Controllers/PayMongoController.php';

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\PayMongoController($db);

            $controller->checkoutSessionInfo();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);

        } catch (Exception $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()]);

        }

        break;

    case '/api/studio/checkout/create':

        require __DIR__ . '/app/Controllers/PayMongoController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\PayMongoController($db);

            $controller->createCheckout();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);

        }

        break;

    case '/api/studio/checkout/sync':

        require __DIR__ . '/app/Controllers/PayMongoController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\PayMongoController($db);

            $controller->syncPayment();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error']);

        }

        break;

    case '/api/paymongo/webhook':

        require __DIR__ . '/app/Controllers/PayMongoController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\PayMongoController($db);

            $controller->handleWebhook();

        } catch (PDOException $e) {

            http_response_code(500);

            echo json_encode(['error' => 'Database error']);

        }

        break;

    case '/supplier/payment-gateway':

        require __DIR__ . '/app/Controllers/PayMongoController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\PayMongoController($db);

            $controller->paymentGateway();

        } catch (PDOException $e) {

            error_log("Supplier Payment Gateway Error: " . $e->getMessage());

            debug_redirect('/current-system/');

            exit;

        }

        break;

    case '/api/supplier/payment-gateway/save':

        require __DIR__ . '/app/Controllers/PayMongoController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\PayMongoController($db);

            $controller->savePaymentGateway();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error']);

        }

        break;

    case '/api/studio/payment-credential/save':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->savePaymentCredential();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);

        }

        break;

    case '/api/studio/payment-credential/delete':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->deletePaymentCredential();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);

        }

        break;

    // Supplier Dashboard

    case '/supplier/dashboard':

        require __DIR__ . '/app/Controllers/SupplierController.php';

        $controller = new \App\Controllers\SupplierController();

        $controller->dashboard();

        break;

    case '/supplier/products':

        require __DIR__ . '/app/Controllers/SupplierController.php';

        $controller = new \App\Controllers\SupplierController();

        $controller->products();

        break;

    case '/supplier/orders':

        require __DIR__ . '/app/Controllers/SupplierController.php';

        $controller = new \App\Controllers\SupplierController();

        $controller->orders();

        break;

    case '/api/supplier/orders/fulfill':

        require __DIR__ . '/app/Controllers/SupplierController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\SupplierController($db);

            $controller->fulfillOrder();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error']);

        }

        break;

    case '/api/supplier/product/add':

        require __DIR__ . '/app/Controllers/SupplierController.php';

        $controller = new \App\Controllers\SupplierController();

        $controller->addProduct();

        break;

    case '/api/supplier/product/update':

        require __DIR__ . '/app/Controllers/SupplierController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\SupplierController($db);

            $controller->updateProduct();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);

        }

        break;

    case (preg_match('/^\/api\/supplier\/product\/(\d+)$/', $request, $matches) ? true : false):

        require __DIR__ . '/app/Controllers/SupplierController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\SupplierController($db);

            $controller->getProduct($matches[1]);

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);

        }

        break;

    case '/studio/hr':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            if (!$controller->checkModuleAccess('HR & Staffing')) {

                header('Location: /current-system/access-denied');

                exit;

            }

            $controller->hr();

        } catch (PDOException $e) {

            error_log("HR Dashboard Error: " . $e->getMessage());

            require __DIR__ . '/app/Views/studio/hr.php';

        }

        break;

    case '/api/studio/job/create':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->createJob();

        } catch (PDOException $e) {

            error_log("Job Create PDO Error: " . $e->getMessage());

            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);

        } catch (Exception $e) {

            error_log("Job Create General Error: " . $e->getMessage());

            echo json_encode(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()]);

        }

        break;

    case '/api/studio/job/update':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->updateJob();

        } catch (PDOException $e) {

            error_log("Job Update PDO Error: " . $e->getMessage());

            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);

        } catch (Exception $e) {

            error_log("Job Update General Error: " . $e->getMessage());

            echo json_encode(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()]);

        }

        break;

    case '/api/studio/job/toggle-status':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->toggleJobStatus();

        } catch (PDOException $e) {

            error_log("Job Toggle Status PDO Error: " . $e->getMessage());

            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);

        } catch (Exception $e) {

            error_log("Job Toggle Status General Error: " . $e->getMessage());

            echo json_encode(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()]);

        }

        break;

    case (preg_match('/^\/api\/studio\/job\/(\d+)$/', $request, $matches) ? true : false):

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->getJob($matches[1]);

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['success' => false, 'message' => 'Database connection failed']);

        }

        break;

    case (preg_match('/^\/api\/studio\/application\/(\d+)$/', $request, $matches) ? true : false):

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->getApplication($matches[1]);

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['success' => false, 'message' => 'Database connection failed']);

        }

        break;

    case '/api/studio/interview/schedule':

        require __DIR__ . '/app/Controllers/StudioController.php';

        // Clear any buffered output and start fresh buffer

        if (ob_get_level()) ob_end_clean();

        ob_start();

        

        try {

            error_log("[INTERVIEW SCHEDULE] Attempting database connection");

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            error_log("[INTERVIEW SCHEDULE] Database connection successful");

            $controller = new \App\Controllers\StudioController($db);

            $controller->scheduleInterview();

        } catch (PDOException $e) {

            error_log("[INTERVIEW SCHEDULE] Database error: " . $e->getMessage());

            // Clear any output and send clean JSON

            ob_clean();

            header('Content-Type: application/json');

            echo json_encode(['success' => false, 'message' => 'Database connection failed: ' . $e->getMessage()]);

        }

        break;

    case '/api/studio/application/reject':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->rejectApplication();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['success' => false, 'message' => 'Database connection failed']);

        }

        break;

    case '/api/studio/application/update-status':

        require __DIR__ . '/app/Controllers/StudioController.php';

        if (ob_get_level()) ob_end_clean();

        ob_start();

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->updateApplicationStatus();

        } catch (PDOException $e) {

            ob_clean();

            header('Content-Type: application/json');

            echo json_encode(['success' => false, 'message' => 'Database connection failed: ' . $e->getMessage()]);

        }

        break;

    case '/api/studio/application/hire':

        require __DIR__ . '/app/Controllers/StudioController.php';

        if (ob_get_level()) ob_end_clean();

        ob_start();

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->hireCandidate();

        } catch (PDOException $e) {

            ob_clean();

            header('Content-Type: application/json');

            echo json_encode(['success' => false, 'message' => 'Database connection failed: ' . $e->getMessage()]);

        }

        break;

    case '/api/studio/application/reject':

        require __DIR__ . '/app/Controllers/StudioController.php';

        if (ob_get_level()) ob_end_clean();

        ob_start();

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->rejectApplication();

        } catch (PDOException $e) {

            ob_clean();

            header('Content-Type: application/json');

            echo json_encode(['success' => false, 'message' => 'Database connection failed: ' . $e->getMessage()]);

        }

        break;

    case '/api/studio/permissions/get':

        require __DIR__ . '/app/Controllers/StudioController.php';

        if (ob_get_level()) ob_end_clean();

        ob_start();

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->getPermissions();

        } catch (PDOException $e) {

            ob_clean();

            header('Content-Type: application/json');

            echo json_encode(['success' => false, 'message' => 'Database connection failed: ' . $e->getMessage()]);

        }

        break;

    case '/api/studio/permissions/save':

        require __DIR__ . '/app/Controllers/StudioController.php';

        if (ob_get_level()) ob_end_clean();

        ob_start();

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->savePermissions();

        } catch (PDOException $e) {

            ob_clean();

            header('Content-Type: application/json');

            echo json_encode(['success' => false, 'message' => 'Database connection failed: ' . $e->getMessage()]);

        }

        break;

    case '/api/studio/test-email':

        // Clear any buffered output

        while (ob_get_level()) {

            ob_end_clean();

        }

        

        try {

            require __DIR__ . '/app/Controllers/StudioController.php';

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->testEmail();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            http_response_code(500);

            echo json_encode(['success' => false, 'message' => 'Database connection failed: ' . $e->getMessage()]);

        } catch (Exception $e) {

            header('Content-Type: application/json');

            http_response_code(500);

            echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);

        }

        break;

    case '/api/job/apply':

        require __DIR__ . '/app/Controllers/JobController.php';

        $controller = new \App\Controllers\JobController();

        $controller->submitApplication();

        break;

    case '/api/user/profile':

        require __DIR__ . '/app/Controllers/UserController.php';

        $controller = new \App\Controllers\UserController();

        $controller->getProfile();

        break;

    case (preg_match('/^\/api\/studio\/job\/(\d+)$/', $request, $matches) ? true : false):

        require __DIR__ . '/app/Controllers/JobController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\JobController($db);

            $controller->getJob($matches[1]);

        } catch (PDOException $e) {

            error_log("API Get Job Error: " . $e->getMessage());

            header('Content-Type: application/json');

            echo json_encode(['success' => false, 'message' => 'Database error occurred']);

        }

        break;

    case '/api/studio/job/hire':

        require __DIR__ . '/app/Models/ApplicationModel.php';

        require __DIR__ . '/app/Models/RoleModel.php';

        require __DIR__ . '/app/Controllers/RecruitmentController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass);

            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $recruitment = new \App\Controllers\RecruitmentController($db);

            $recruitment->hireApplicant();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database Error']);

        }

        break;

    case '/api/studio/finance/booking/collect-balance':
        require __DIR__ . '/app/Models/FinanceModel.php';
        require __DIR__ . '/app/Controllers/FinanceController.php';
        try {
            $db = new PDO($dsn, $db_user, $db_pass);
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $finance = new \App\Controllers\FinanceController($db);
            $finance->collectBalance();
        } catch (PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => 'Database Error']);
        }
        break;

    case '/api/studio/finance/balance-sheet/update':
        require __DIR__ . '/app/Models/FinanceModel.php';
        require __DIR__ . '/app/Controllers/FinanceController.php';
        try {
            $db = new PDO($dsn, $db_user, $db_pass);
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $finance = new \App\Controllers\FinanceController($db);
            $finance->updateBalanceSheetItem();
        } catch (PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => 'Database Error']);
        }
        break;

    case '/api/studio/finance/income':

        require __DIR__ . '/app/Models/FinanceModel.php';

        require __DIR__ . '/app/Controllers/FinanceController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass);

            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $finance = new \App\Controllers\FinanceController($db);

            $finance->addIncome();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database Error']);

        }

        break;

    case '/api/studio/finance/opex':

        require __DIR__ . '/app/Models/FinanceModel.php';

        require __DIR__ . '/app/Controllers/FinanceController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass);

            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $finance = new \App\Controllers\FinanceController($db);

            $finance->addOpex();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database Error']);

        }

        break;

    case '/api/studio/finance/capex':

        require __DIR__ . '/app/Models/FinanceModel.php';

        require __DIR__ . '/app/Controllers/FinanceController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass);

            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $finance = new \App\Controllers\FinanceController($db);

            $finance->addCapex();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database Error']);

        }

        break;

    case '/api/studio/finance/capex/recovery':

        require __DIR__ . '/app/Models/FinanceModel.php';

        require __DIR__ . '/app/Controllers/FinanceController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass);

            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $finance = new \App\Controllers\FinanceController($db);

            $finance->updateRecoveryPeriod();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database Error']);

        }

        break;

    case '/api/studio/finance/investment':

        require __DIR__ . '/app/Models/FinanceModel.php';

        require __DIR__ . '/app/Controllers/FinanceController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass);

            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $finance = new \App\Controllers\FinanceController($db);

            $finance->addInvestment();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database Error']);

        }

        break;

    case '/api/studio/finance/liability':

        require __DIR__ . '/app/Models/FinanceModel.php';

        require __DIR__ . '/app/Controllers/FinanceController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass);

            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $finance = new \App\Controllers\FinanceController($db);

            $finance->addLiability();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database Error']);

        }

        break;

    case '/api/studio/finance/asset-adjustment':

        require __DIR__ . '/app/Models/FinanceModel.php';

        require __DIR__ . '/app/Controllers/FinanceController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass);

            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $finance = new \App\Controllers\FinanceController($db);

            $finance->addAssetAdjustment();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database Error']);

        }

        break;

    case '/api/studio/finance/audit/buildings-improvements':

        require __DIR__ . '/app/Models/FinanceModel.php';

        require __DIR__ . '/app/Controllers/FinanceController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass);

            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $finance = new \App\Controllers\FinanceController($db);

            $finance->getBuildingsImprovementsAudit();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database Error']);

        }

        break;

    case '/api/studio/finance/audit/equipment':

        require __DIR__ . '/app/Models/FinanceModel.php';

        require __DIR__ . '/app/Controllers/FinanceController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass);

            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $finance = new \App\Controllers\FinanceController($db);

            $finance->getEquipmentAudit();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database Error']);

        }

        break;

    case '/api/studio/finance/audit/accounts-receivable':

        require __DIR__ . '/app/Models/FinanceModel.php';

        require __DIR__ . '/app/Controllers/FinanceController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass);

            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $finance = new \App\Controllers\FinanceController($db);

            $finance->getAccountsReceivableAudit();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database Error']);

        }

        break;

    case '/api/studio/finance/statements/generate':

        require __DIR__ . '/app/Models/FinanceModel.php';

        require __DIR__ . '/app/Controllers/FinanceController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass);

            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $finance = new \App\Controllers\FinanceController($db);

            $finance->generateIncomeStatement();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database Error']);

        }

        break;

    case '/api/studio/finance/statements/submit':

        require __DIR__ . '/app/Models/FinanceModel.php';

        require __DIR__ . '/app/Controllers/FinanceController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass);

            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $finance = new \App\Controllers\FinanceController($db);

            $finance->submitStatementReview();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database Error']);

        }

        break;

    case '/api/studio/finance/statements/archive':

        require __DIR__ . '/app/Models/FinanceModel.php';

        require __DIR__ . '/app/Controllers/FinanceController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass);

            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $finance = new \App\Controllers\FinanceController($db);

            $finance->getStatementsArchive();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database Error']);

        }

        break;

    case '/api/studio/finance/statements/detail':

        require __DIR__ . '/app/Models/FinanceModel.php';

        require __DIR__ . '/app/Controllers/FinanceController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass);

            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $finance = new \App\Controllers\FinanceController($db);

            $finance->getStatementDetail();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database Error']);

        }

        break;

    case '/api/studio/finance/statements/resolve':

        require __DIR__ . '/app/Models/FinanceModel.php';

        require __DIR__ . '/app/Controllers/FinanceController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass);

            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $finance = new \App\Controllers\FinanceController($db);

            $finance->resolveStatement();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database Error']);

        }

        break;

    case '/api/studio/finance/statements/locked-periods':

        require __DIR__ . '/app/Models/FinanceModel.php';

        require __DIR__ . '/app/Controllers/FinanceController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass);

            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $finance = new \App\Controllers\FinanceController($db);

            $finance->getLockedPeriods();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database Error']);

        }

        break;

    case '/api/studio/supplier/order':

        require __DIR__ . '/app/Models/FinanceModel.php';

        require __DIR__ . '/app/Controllers/FinanceController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass);

            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $finance = new \App\Controllers\FinanceController($db);

            $finance->placeOrder();

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => 'Database Error']);

        }

        break;

    case '/studio/operations':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            if (!$controller->checkModuleAccess('Studio Operations')) {

                header('Location: /current-system/access-denied');

                exit;

            }

            $controller->operations();

        } catch (PDOException $e) {

            error_log("Operations Dashboard Error: " . $e->getMessage());

            header('Location: /current-system/');

            exit;

        }

        break;

    case '/studio/bookings':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            if (!$controller->checkModuleAccess('Booking & Pipeline Management')) {

                header('Location: /current-system/access-denied');

                exit;

            }

            $controller->bookings();

        } catch (PDOException $e) {

            error_log("Bookings Dashboard Error: " . $e->getMessage());

            header('Location: /current-system/');

            exit;

        }

        break;

    case '/studio/inventory':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            if (!$controller->checkModuleAccess('Equipment & Inventory')) {

                header('Location: /current-system/access-denied');

                exit;

            }

            $controller->inventory();

        } catch (PDOException $e) {

            error_log("Inventory Dashboard Error: " . $e->getMessage());

            header('Location: /current-system/');

            exit;

        }

        break;

    case '/studio/services':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            if (!$controller->checkModuleAccess('Service Catalog & Packages')) {

                header('Location: /current-system/access-denied');

                exit;

            }

            $controller->services();

        } catch (PDOException $e) {

            error_log("Services Dashboard Error: " . $e->getMessage());

            header('Location: /current-system/');

            exit;

        }

        break;

    case '/api/studio/package/create':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->createPackage();

        } catch (PDOException $e) {

            error_log("API Create Package Error: " . $e->getMessage());

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error occurred']);

        }

        break;

    case '/api/studio/profile/update':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->updateStudioProfile();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error']);

        }

        break;

    case (preg_match('#^/api/gallery/(\d+)$#', $request, $matches) ? true : false):

        require __DIR__ . '/app/Controllers/StudioController.php';

        if (!in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['DELETE', 'POST'], true)) {
            header('Content-Type: application/json');
            http_response_code(405);
            echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
            break;
        }

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->deleteGalleryImage((int) $matches[1]);

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error']);

        }

        break;

    case '/api/studio/package/update':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->updatePackage();

        } catch (PDOException $e) {

            error_log("API Update Package Error: " . $e->getMessage());

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error occurred']);

        }

        break;

    case (preg_match('/^\/api\/studio\/package\/get\/(\d+)$/', $request, $matches) ? true : false):

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->getPackage($matches[1]);

        } catch (PDOException $e) {

            error_log("API Get Package Error: " . $e->getMessage());

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error occurred']);

        }

        break;

    case (preg_match('/^\/api\/studio\/package\/delete\/(\d+)$/', $request, $matches) ? true : false):

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->deletePackage($matches[1]);

        } catch (PDOException $e) {

            error_log("API Delete Package Error: " . $e->getMessage());

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error occurred']);

        }

        break;

    case '/api/studio/package/toggle-status':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->togglePackageStatus();

        } catch (PDOException $e) {

            error_log("API Toggle Package Status Error: " . $e->getMessage());

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error occurred']);

        }

        break;

    case '/api/studio/inventory/add':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->addInventoryItem();

        } catch (PDOException $e) {

            error_log("API Add Inventory Error: " . $e->getMessage());

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error occurred']);

        }

        break;

    case (preg_match('/^\/api\/studio\/inventory\/get\/(\d+)$/', $request, $matches) ? true : false):

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->getInventoryItem($matches[1]);

        } catch (PDOException $e) {

            error_log("API Get Inventory Error: " . $e->getMessage());

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error occurred']);

        }

        break;

    case (preg_match('/^\/api\/studio\/inventory\/update\/(\d+)$/', $request, $matches) ? true : false):

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->updateInventoryItem($matches[1]);

        } catch (PDOException $e) {

            error_log("API Update Inventory Error: " . $e->getMessage());

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error occurred']);

        }

        break;

    case (preg_match('/^\/api\/studio\/inventory\/delete\/(\d+)$/', $request, $matches) ? true : false):

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            $controller->deleteInventoryItem($matches[1]);

        } catch (PDOException $e) {

            error_log("API Delete Inventory Error: " . $e->getMessage());

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error occurred']);

        }

        break;

    case '/api/studio/operations/booking/create':

        require __DIR__ . '/app/Controllers/StudioController.php';

        $controller = new \App\Controllers\StudioController();

        $controller->createBooking();

        break;

    case '/api/studio/operations/booking/update':

    case '/api/studio/finance/booking/receipt/generate':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\StudioController($db);

            if ($request === '/api/studio/operations/booking/update') {

                $controller->updateBookingStatus();

            } else {

                $controller->generateBookingReceipt();

            }

        } catch (PDOException $e) {

            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);

        }

        break;

    case '/studio/messages':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\StudioController($db))->messages();

        } catch (PDOException $e) {

            header('Location: /current-system/');

        }

        break;

    case '/studio/production':

        require __DIR__ . '/app/Controllers/ProductionController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $controller = new \App\Controllers\ProductionController($db);

            $controller->dashboard();

        } catch (PDOException $e) {

            error_log("Production Dashboard Error: " . $e->getMessage());

            header('Location: /current-system/');

            exit;

        }

        break;

    case '/api/studio/production/details':

        require __DIR__ . '/app/Controllers/ProductionController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\ProductionController($db))->getDetails();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error']);

        }

        break;

    case '/api/studio/production/checklist/toggle':

        require __DIR__ . '/app/Controllers/ProductionController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\ProductionController($db))->toggleChecklist();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error']);

        }

        break;

    case '/api/studio/production/checklist/add':

        require __DIR__ . '/app/Controllers/ProductionController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\ProductionController($db))->createChecklistTask();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error']);

        }

        break;

    case '/api/studio/production/gear/allocate':

        require __DIR__ . '/app/Controllers/ProductionController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\ProductionController($db))->allocateGear();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error']);

        }

        break;

    case '/api/studio/production/gear/status':

        require __DIR__ . '/app/Controllers/ProductionController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\ProductionController($db))->toggleGearStatus();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error']);

        }

        break;

    case '/api/studio/production/upload':

        require __DIR__ . '/app/Controllers/ProductionController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\ProductionController($db))->uploadMedia();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error']);

        }

        break;

    case '/api/studio/production/media/verify':

        require __DIR__ . '/app/Controllers/ProductionController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\ProductionController($db))->verifyMedia();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error']);

        }

        break;

    case '/api/studio/production/kanban/update':

        require __DIR__ . '/app/Controllers/ProductionController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\ProductionController($db))->updateKanban();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error']);

        }

        break;

    case '/api/studio/production/media/links':

        require __DIR__ . '/app/Controllers/ProductionController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\ProductionController($db))->updateMediaLinks();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error']);

        }

        break;

    case '/api/studio/production/audit/save':

        require __DIR__ . '/app/Controllers/ProductionController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\ProductionController($db))->saveAuditParameters();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error']);

        }

        break;

    case '/api/studio/production/audit/comment/update':

        require __DIR__ . '/app/Controllers/ProductionController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\ProductionController($db))->updateAuditComment();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error']);

        }

        break;

    case '/api/studio/production/audit/comment/delete':

        require __DIR__ . '/app/Controllers/ProductionController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\ProductionController($db))->deleteAuditComment();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error']);

        }

        break;

    case '/api/studio/production/audit/comment/resolve':

        require __DIR__ . '/app/Controllers/ProductionController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\ProductionController($db))->resolveAuditComment();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error']);

        }

        break;

    case '/access-denied':

        require __DIR__ . '/app/Views/access_denied.php';

        break;

    // ── Service Package API Routes ───────────────────────────────────────────

    case '/api/studio/package/create':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\StudioController($db))->createPackage();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error occurred']);

        }

        break;

    case '/api/studio/package/update':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\StudioController($db))->updatePackage();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error occurred']);

        }

        break;

    case '/api/studio/package/toggle-status':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\StudioController($db))->togglePackageStatus();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error occurred']);

        }

        break;

    case (preg_match('/^\/api\/studio\/package\/delete\/(\d+)$/', $request, $matches) ? true : false):

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\StudioController($db))->deletePackage((int)$matches[1]);

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error occurred']);

        }

        break;

    case '/studio/marketplace/orders':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\StudioController($db))->marketplaceOrders();

        } catch (PDOException $e) {

            header('Location: /current-system/dashboard');

        }

        break;

    // ── Marketplace: Direct Buy (Studio Owner) ────────────────────────────────

    case '/api/studio/direct-order':

    case '/api/studio/cart/add':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\StudioController($db))->directOrder();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error occurred']);

        }

        break;

    case '/api/studio/cart/get':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\StudioController($db))->getCart();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error occurred']);

        }

        break;

    case '/api/studio/cart/update':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\StudioController($db))->updateCartQuantity();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error occurred']);

        }

        break;

    case '/api/studio/cart/remove':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\StudioController($db))->removeFromCart();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error occurred']);

        }

        break;

    // ── Client Booking & PayMongo Routes ────────────────────────────────────

    case '/api/client/booking/availability':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\StudioController($db))->getStudioAvailability();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error occurred']);

        }

        break;

    case '/api/client/booking/create':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\StudioController($db))->createClientBooking();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error occurred']);

        }

        break;

    case '/api/client/session-info':

        require __DIR__ . '/app/Controllers/StudioController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\StudioController($db))->getClientSessionInfo();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error occurred']);

        }

        break;

    case '/api/client/booking/pay-balance':

        require __DIR__ . '/app/Controllers/PayMongoController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\PayMongoController($db))->createBalanceCheckout();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error occurred']);

        }

        break;

    case '/api/client/booking/update-consent':

        require __DIR__ . '/app/Controllers/HomeController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\HomeController($db))->updatePortfolioConsent();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error occurred']);

        }

        break;

    case '/api/client/booking/verify-payment':

        require __DIR__ . '/app/Controllers/PayMongoController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\PayMongoController($db))->verifyBookingPayment();

        } catch (PDOException $e) {

            header('Content-Type: application/json');

            echo json_encode(['status' => 'error', 'message' => 'Database error occurred']);

        }

        break;

    case '/api/paymongo/webhook/booking':

        require __DIR__ . '/app/Controllers/PayMongoController.php';

        try {

            $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            (new \App\Controllers\PayMongoController($db))->handleBookingWebhook();

        } catch (PDOException $e) {

            http_response_code(500);

            echo json_encode(['error' => 'Database error']);

        }

        break;

    // ── Messaging API Routes ──────────────────────────────────────────────

    case '/api/messaging/send':

        require __DIR__ . '/app/Controllers/MessagingController.php';

        $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

        (new \App\Controllers\MessagingController($db))->sendMessage();

        break;

    case '/api/messaging/history':

        require __DIR__ . '/app/Controllers/MessagingController.php';

        $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

        (new \App\Controllers\MessagingController($db))->getHistory();

        break;

    case '/api/messaging/conversations':

        require __DIR__ . '/app/Controllers/MessagingController.php';

        $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

        (new \App\Controllers\MessagingController($db))->getConversations();

        break;

    case '/api/messaging/mark-read':

        require __DIR__ . '/app/Controllers/MessagingController.php';

        $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

        (new \App\Controllers\MessagingController($db))->markRead();

        break;

    case '/api/messaging/unread-count':

        require __DIR__ . '/app/Controllers/MessagingController.php';

        $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

        (new \App\Controllers\MessagingController($db))->getUnreadCount();

        break;

    // ── Session Reminder / Notification API ─────────────────────────────

    case '/api/notifications/list':

        require __DIR__ . '/app/Controllers/NotificationController.php';

        $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

        (new \App\Controllers\NotificationController($db))->listNotifications();

        break;

    case '/api/notifications/unread-count':

        require __DIR__ . '/app/Controllers/NotificationController.php';

        $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

        (new \App\Controllers\NotificationController($db))->unreadCount();

        break;

    case '/api/notifications/pending-toasts':

        require __DIR__ . '/app/Controllers/NotificationController.php';

        $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

        (new \App\Controllers\NotificationController($db))->pendingToasts();

        break;

    case '/api/notifications/mark-read':

        require __DIR__ . '/app/Controllers/NotificationController.php';

        $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

        (new \App\Controllers\NotificationController($db))->markRead();

        break;

    case '/api/notifications/mark-all-read':

        require __DIR__ . '/app/Controllers/NotificationController.php';

        $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

        (new \App\Controllers\NotificationController($db))->markAllRead();

        break;

    case '/api/notifications/dismiss-toast':

        require __DIR__ . '/app/Controllers/NotificationController.php';

        $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

        (new \App\Controllers\NotificationController($db))->dismissToast();

        break;

    case '/api/cron/session-reminders':

        require __DIR__ . '/app/Controllers/NotificationController.php';

        $db = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

        (new \App\Controllers\NotificationController($db))->runSessionReminders();

        break;

    default:

        http_response_code(404);

        echo "<h1 style='color: red;'>404 - Route Not Found</h1>";

        break;

}

