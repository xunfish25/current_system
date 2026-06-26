<?php

namespace App\Controllers;

use PDO;

class PayMongoController
{

    private $db;
    // AES encryption key
    private $encrypt_key;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->encrypt_key = getenv('PAYMONGO_ENCRYPT_KEY') ?: 'HeartifactPayMongoEncKey2026!!';
    }

    // ─── Entity Helper (mirrors SupplierController) ────────────────────────────

    private function getOrCreateSupplierEntity(int $userId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM entities WHERE owner_id = ? AND type = 'Supplier' LIMIT 1");
        $stmt->execute([$userId]);
        $entity = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($entity)
            return $entity;

        // Auto-create on first access
        $uStmt = $this->db->prepare("SELECT first_name, last_name FROM users WHERE id = ?");
        $uStmt->execute([$userId]);
        $user = $uStmt->fetch(PDO::FETCH_ASSOC);
        $name = ($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '') . ' Supplier Store';

        $ins = $this->db->prepare("INSERT INTO entities (owner_id, name, type) VALUES (?, ?, 'Supplier')");
        $ins->execute([$userId, trim($name)]);
        return ['id' => $this->db->lastInsertId(), 'owner_id' => $userId, 'name' => $name, 'type' => 'Supplier'];
    }

    // ─── Encryption Helpers ────────────────────────────────────────────────────

    private function encrypt(string $plaintext): array
    {
        $iv = random_bytes(16);
        $ciphertext = openssl_encrypt($plaintext, 'AES-256-CBC', $this->encrypt_key, OPENSSL_RAW_DATA, $iv);
        return [
            'ciphertext' => base64_encode($ciphertext),
            'iv' => base64_encode($iv),
        ];
    }

    private function decrypt(string $ciphertext, string $iv): string
    {
        $raw = openssl_decrypt(
            base64_decode($ciphertext),
            'AES-256-CBC',
            $this->encrypt_key,
            OPENSSL_RAW_DATA,
            base64_decode($iv)
        );
        return $raw ?: '';
    }

    // ─── Supplier: Show Payment Gateway Page ───────────────────────────────────

    public function paymentGateway()
    {
        if (session_status() === PHP_SESSION_NONE)
            session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: /current-system/');
            exit;
        }

        $userId = (int) $_SESSION['user_id'];
        $entity = $this->getOrCreateSupplierEntity($userId);

        // Gate: must be the account owner
        if ((int) $entity['owner_id'] !== $userId) {
            header('Location: /current-system/access-denied');
            exit;
        }

        // Load existing config
        $stmt = $this->db->prepare("SELECT * FROM supplier_configs WHERE supplier_entity_id = ?");
        $stmt->execute([$entity['id']]);
        $config = $stmt->fetch(PDO::FETCH_ASSOC);

        $gatewayEnabled = $config && $config['gateway_enabled'];
        $publicKey = $config['paymongo_public_key'] ?? '';

        require_once __DIR__ . '/../Views/supplier/payment_gateway.php';
    }

    // ─── Supplier: Save Encrypted API Keys ────────────────────────────────────

    public function savePaymentGateway()
    {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE)
            session_start();
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Not authenticated']);
            return;
        }

        $userId = (int) $_SESSION['user_id'];
        $entity = $this->getOrCreateSupplierEntity($userId);

        // Owner-only gate
        if ((int) $entity['owner_id'] !== $userId) {
            echo json_encode(['status' => 'error', 'message' => 'Access denied — supplier owner only.']);
            return;
        }
        $supplierEntityId = (int) $entity['id'];

        $publicKey = trim($_POST['public_key'] ?? '');
        $secretKey = trim($_POST['secret_key'] ?? '');

        if (!$publicKey || !$secretKey) {
            echo json_encode(['status' => 'error', 'message' => 'Both keys are required.']);
            return;
        }
        // PHP 7-compatible prefix check
        if (strpos($publicKey, 'pk_') !== 0) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid public key format. Must start with pk_live_ or pk_test_']);
            return;
        }
        if (strpos($secretKey, 'sk_') !== 0) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid secret key format. Must start with sk_live_ or sk_test_']);
            return;
        }

        $encrypted = $this->encrypt($secretKey);

        try {
            $stmt = $this->db->prepare("
                INSERT INTO supplier_configs (supplier_entity_id, paymongo_public_key, paymongo_secret_key, encryption_iv, gateway_enabled)
                VALUES (?, ?, ?, ?, 1)
                ON DUPLICATE KEY UPDATE
                    paymongo_public_key = VALUES(paymongo_public_key),
                    paymongo_secret_key = VALUES(paymongo_secret_key),
                    encryption_iv       = VALUES(encryption_iv),
                    gateway_enabled     = 1,
                    updated_at          = CURRENT_TIMESTAMP
            ");
            $stmt->execute([$supplierEntityId, $publicKey, $encrypted['ciphertext'], $encrypted['iv']]);
            echo json_encode(['status' => 'success']);
        } catch (\PDOException $e) {
            error_log("PayMongo key save error: " . $e->getMessage());
            echo json_encode(['status' => 'error', 'message' => 'Database error.']);
        }
    }

    // ─── Studio: Get Session Info for Checkout Modal ───────────────────────────

    public function checkoutSessionInfo()
    {
        header('Content-Type: application/json');
        // Session already started in index.php
        error_log("checkoutSessionInfo - Session data: " . json_encode($_SESSION));
        error_log("checkoutSessionInfo - user_id set: " . (isset($_SESSION['user_id']) ? 'yes' : 'no'));
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        $userId = (int) $_SESSION['user_id'];

        // Get user info directly - works for both studio owners and regular clients
        $stmt = $this->db->prepare("
            SELECT
                CONCAT(TRIM(u.first_name),' ',TRIM(u.last_name)) as name,
                u.email
            FROM users u
            WHERE u.id = ?
            LIMIT 1
        ");
        $stmt->execute([$userId]);
        $info = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$info) {
            echo json_encode(['status' => 'error', 'message' => 'User not found']);
            return;
        }

        echo json_encode([
            'status' => 'success',
            'name' => $info['name'],
            'email' => $info['email'],
        ]);
    }

    // ─── Studio: Approve Single Recommendation ────────────────────────────────

    public function approveRecommendation()
    {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE)
            session_start();
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        $userId = $_SESSION['user_id'];
        $recId = (int) ($_POST['recommendation_id'] ?? 0);
        $action = $_POST['action'] ?? ''; // 'Approved' or 'Rejected'
        $rejectionNote = trim($_POST['rejection_note'] ?? '');

        if (!in_array($action, ['Approved', 'Rejected'])) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid action.']);
            return;
        }

        // Verify studio ownership
        $stmt = $this->db->prepare("SELECT id FROM entities WHERE owner_id = ? AND type = 'Studio' LIMIT 1");
        $stmt->execute([$userId]);
        $studioId = $stmt->fetchColumn();

        if (!$studioId) {
            echo json_encode(['status' => 'error', 'message' => 'Only studio owners can approve.']);
            return;
        }

        try {
            error_log("[APPROVE_REC] ID: $recId, Action: $action, Studio: $studioId");
            $sql = "UPDATE product_recommendations 
                    SET status = ?, rejection_note = ?, updated_at = CURRENT_TIMESTAMP
                    WHERE id = ? AND studio_id = ? AND status = 'Pending'";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$action, $action === 'Rejected' ? $rejectionNote : null, $recId, $studioId]);

            if ($stmt->rowCount() > 0) {
                echo json_encode(['status' => 'success', 'action' => $action]);
            } else {
                error_log("[APPROVE_REC] No rows updated. ID: $recId, Studio: $studioId");
                echo json_encode(['status' => 'error', 'message' => 'Recommendation not found or already processed.']);
            }
        } catch (\PDOException $e) {
            error_log("Approve Recommendation Error: " . $e->getMessage() . " | SQL: " . ($sql ?? 'N/A'));
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
        }
    }

    // ─── Studio: Create PayMongo Checkout Session ─────────────────────────────

    public function createCheckout()
    {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE)
            session_start();
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        $userId = $_SESSION['user_id'];
        $supplierId = (int) ($_POST['supplier_id'] ?? 0);
        $recIdsRaw = $_POST['recommendation_ids'] ?? '';
        $recIds = array_filter(array_map('intval', explode(',', $recIdsRaw)));
        
            // Allow direct cart checkout: accept comma-separated product IDs as fallback
            $productIdsRaw = $_POST['product_ids'] ?? '';
            $productIds = array_filter(array_map('intval', explode(',', $productIdsRaw)));

        // Shipping / contact / payment method from form
        $contactPhone = trim($_POST['contact_phone'] ?? '');
        $paymentMethod = trim($_POST['payment_method'] ?? 'gcash');
        $shipRegion = trim($_POST['ship_region'] ?? '');
        $shipProvince = trim($_POST['ship_province'] ?? '');
        $shipCity = trim($_POST['ship_city'] ?? '');
        $shipBarangay = trim($_POST['ship_barangay'] ?? '');
        $shipStreet = trim($_POST['ship_street'] ?? '');
        $ownerName = trim($_POST['owner_name'] ?? 'Studio Owner');
        $studioName = trim($_POST['studio_name'] ?? '');

            if (!$supplierId || (empty($recIds) && empty($productIds))) {
                echo json_encode(['status' => 'error', 'message' => 'Missing supplier or recommendation IDs.']);
                return;
        }

        // Verify studio ownership
        $stmt = $this->db->prepare("SELECT id FROM entities WHERE owner_id = ? AND type = 'Studio' LIMIT 1");
        $stmt->execute([$userId]);
        $studioId = $stmt->fetchColumn();

        if (!$studioId) {
            echo json_encode(['status' => 'error', 'message' => 'Studio owner access required.']);
            return;
        }

        try {
            // Fetch approved recommendations + product details (or direct products if product_ids provided)
            if (!empty($recIds)) {
                $placeholders = implode(',', array_fill(0, count($recIds), '?'));
                $params = array_merge($recIds, [$studioId]);
                $stmt = $this->db->prepare("
                    SELECT pr.id, pr.supplier_id, pr.product_id,
                           sp.item_name as product_name,
                           sp.tax_inclusive_price as unit_price
                    FROM product_recommendations pr
                    JOIN supplier_products sp ON pr.product_id = sp.id
                    WHERE pr.id IN ($placeholders)
                      AND pr.studio_id = ?
                      AND pr.status = 'Approved'
                      AND pr.batch_order_id IS NULL
                ");
                $stmt->execute($params);
                $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
            } else {
                $placeholders = implode(',', array_fill(0, count($productIds), '?'));
                $stmt = $this->db->prepare("
                    SELECT NULL as id, sp.supplier_id, sp.id as product_id,
                           sp.item_name as product_name,
                           sp.tax_inclusive_price as unit_price
                    FROM supplier_products sp
                    WHERE sp.id IN ($placeholders)
                ");
                $stmt->execute($productIds);
                $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
            }

            if (empty($items)) {
                echo json_encode(['status' => 'error', 'message' => 'No approved items found (may already be in another batch).']);
                return;
            }

            // Verify all items belong to same supplier
            $supplierIds = array_unique(array_column($items, 'supplier_id'));
            if (count($supplierIds) > 1 || $supplierIds[0] != $supplierId) {
                echo json_encode(['status' => 'error', 'message' => 'All items must belong to the same supplier.']);
                return;
            }

            // Fetch supplier's API keys
            $keys = $this->getSupplierKeys($supplierId);
            $secretKey = $keys['secret_key'] ?? '';
            
            // Get supplier name for display
            $stmt = $this->db->prepare("SELECT name FROM entities WHERE id = ?");
            $stmt->execute([$supplierId]);
            $supplierName = $stmt->fetchColumn() ?: 'Supplier';
            $config = ['supplier_name' => $supplierName]; // For backward compatibility in mapping

            if (!$secretKey) {
                echo json_encode(['status' => 'error', 'message' => 'Supplier has not configured their PayMongo gateway yet.']);
                return;
            }


            // Calculate totals (12% VAT already inclusive in tax_inclusive_price)
            $subtotal = array_sum(array_column($items, 'unit_price'));
            $vatAmount = round($subtotal * 0.12 / 1.12, 2); // Extract VAT from VAT-inclusive price
            $totalAmount = round($subtotal, 2);

            // Build PayMongo line items
            $lineItems = array_map(function($item) use ($config) {
                return [
                    'currency' => 'PHP',
                    'amount' => (int) round($item['unit_price'] * 100), // centavos
                    'name' => $item['product_name'],
                    'quantity' => 1,
                    'description' => 'Approved by studio — supplier: ' . $config['supplier_name'],
                ];
            }, $items);

            // Create batch_order record first
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("
                INSERT INTO batch_orders 
                    (studio_id, supplier_id, total_amount, vat_amount, status,
                     contact_phone, payment_method, shipping_region, shipping_province,
                     shipping_city, shipping_barangay, shipping_street)
                VALUES (?, ?, ?, ?, 'pending', ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $studioId,
                $supplierId,
                $totalAmount,
                $vatAmount,
                $contactPhone,
                $paymentMethod,
                $shipRegion,
                $shipProvince,
                $shipCity,
                $shipBarangay,
                $shipStreet
            ]);
            $batchOrderId = $this->db->lastInsertId();

            // Insert line items
            foreach ($items as $item) {
                $recId = !empty($item['id']) ? $item['id'] : null;
                $itemStmt = $this->db->prepare("
                    INSERT INTO batch_order_items (batch_order_id, recommendation_id, product_id, product_name, unit_price, quantity, line_total)
                    VALUES (?, ?, ?, ?, ?, 1, ?)
                ");
                $itemStmt->execute([$batchOrderId, $recId, $item['product_id'], $item['product_name'], $item['unit_price'], $item['unit_price']]);

                // Link recommendation to batch (only if this was a recommendation)
                if ($recId) {
                    $linkStmt = $this->db->prepare("UPDATE product_recommendations SET batch_order_id = ? WHERE id = ?");
                    $linkStmt->execute([$batchOrderId, $recId]);
                }
            }

            // Call PayMongo Checkout Sessions API
            $baseUrl = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'];
            $successUrl = $baseUrl . '/current-system/studio/marketplace/orders?payment=success&batch_order_id=' . $batchOrderId;
            $cancelUrl = $baseUrl . '/current-system/studio/marketplace/orders?payment=cancelled';

            // Dynamic payment method types based on selection
            $pmTypeMap = [
                'gcash' => ['gcash'],
                'card' => ['card'],
                'maya' => ['paymaya'],
                'bank' => ['dob', 'brankas_bdo', 'brankas_metrobank', 'brankas_landbank'],
            ];
            $pmTypes = $pmTypeMap[$paymentMethod] ?? ['gcash', 'card', 'paymaya', 'dob'];

            // Build full shipping address string
            $fullAddress = implode(', ', array_filter([$shipStreet, $shipBarangay, $shipCity, $shipProvince, $shipRegion]));

            $payload = [
                'data' => [
                    'attributes' => [
                        'billing' => [
                            'name' => $ownerName ?: 'Studio Owner',
                            'email' => '',
                            'phone' => $contactPhone ?: '',
                            'address' => [
                                'line1' => $shipStreet,
                                'line2' => $shipBarangay,
                                'city' => $shipCity,
                                'state' => $shipProvince,
                                'postal_code' => '',
                                'country' => 'PH',
                            ]
                        ],
                        'send_email_receipt' => false,
                        'show_description' => true,
                        'show_line_items' => true,
                        'line_items' => $lineItems,
                        'payment_method_types' => $pmTypes,
                        'success_url' => $successUrl,
                        'cancel_url' => $cancelUrl,
                        'description' => 'Items: ' . (strlen($itemNames = implode(', ', array_column($items, 'product_name'))) > 150 ? substr($itemNames, 0, 147) . '...' : $itemNames) . ' from ' . $config['supplier_name'],
                        'metadata' => [
                            'batch_order_id' => $batchOrderId,
                            'studio_id' => $studioId,
                            'studio_name' => $studioName,
                            'shipping_address' => $fullAddress,
                            'contact_phone' => $contactPhone,
                        ],
                    ]
                ]
            ];

            $ch = curl_init('https://api.paymongo.com/v1/checkout_sessions');
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => json_encode($payload),
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json',
                    'Authorization: Basic ' . base64_encode($secretKey . ':'),
                ],
            ]);
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            $paymongoData = json_decode($response, true);

            if ($httpCode !== 200 || empty($paymongoData['data']['attributes']['checkout_url'])) {
                $this->db->rollBack();
                $errMsg = $paymongoData['errors'][0]['detail'] ?? 'PayMongo API error.';
                error_log("PayMongo API error ($httpCode): $response");
                echo json_encode(['status' => 'error', 'message' => $errMsg]);
                return;
            }

            $checkoutUrl = $paymongoData['data']['attributes']['checkout_url'];
            $checkoutSessionId = $paymongoData['data']['id'];

            // Store checkout session reference
            $stmt = $this->db->prepare("
                UPDATE batch_orders 
                SET checkout_session_id = ?, checkout_url = ?, status = 'pending'
                WHERE id = ?
            ");
            $stmt->execute([$checkoutSessionId, $checkoutUrl, $batchOrderId]);

            $this->db->commit();

            echo json_encode([
                'status' => 'success',
                'checkout_url' => $checkoutUrl,
                'batch_id' => $batchOrderId,
            ]);

        } catch (\Exception $e) {
            if ($this->db->inTransaction())
                $this->db->rollBack();
            error_log("Checkout creation error: " . $e->getMessage());
            echo json_encode(['status' => 'error', 'message' => 'Internal error: ' . $e->getMessage()]);
        }
    }

    // ─── PayMongo Webhook Handler ─────────────────────────────────────────────

    public function handleWebhook()
    {
        // Read raw body
        $rawBody = file_get_contents('php://input');
        $signature = $_SERVER['HTTP_PAYMONGO_SIGNATURE'] ?? '';

        // Minimal signature verification (in production: verify HMAC with webhook secret)
        if (empty($rawBody)) {
            http_response_code(400);
            echo json_encode(['error' => 'Empty payload']);
            return;
        }

        $event = json_decode($rawBody, true);
        if (!$event || empty($event['data']['attributes']['type'])) {
            http_response_code(400);
            return;
        }

        $eventType = $event['data']['attributes']['type'];

        if ($eventType !== 'checkout_session.payment.paid') {
            http_response_code(200);
            echo json_encode(['received' => true, 'action' => 'ignored']);
            return;
        }

        $sessionId = $event['data']['attributes']['data']['id'] ?? null;
        $metadata = $event['data']['attributes']['data']['attributes']['metadata'] ?? [];
        $batchOrderId = (int) ($metadata['batch_order_id'] ?? 0);

        if (!$batchOrderId) {
            http_response_code(200);
            return;
        }

        // Get supplier keys from batch order
        $stmt = $this->db->prepare("SELECT supplier_id FROM batch_orders WHERE id = ?");
        $stmt->execute([$batchOrderId]);
        $supplierId = $stmt->fetchColumn();
        $keys = $this->getSupplierKeys($supplierId);
        $activeSecretKey = $keys['secret_key'] ?? getenv('PAYMONGO_SECRET_KEY');


        if (!$batchOrderId || !$sessionId) {
            http_response_code(200);
            echo json_encode(['received' => true, 'action' => 'skipped — no batch_order_id']);
            return;
        }

        try {
            // Fetch batch order
            $stmt = $this->db->prepare("SELECT * FROM batch_orders WHERE id = ? AND checkout_session_id = ? AND status = 'pending'");
            $stmt->execute([$batchOrderId, $sessionId]);
            $batch = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$batch) {
                http_response_code(200);
                echo json_encode(['received' => true, 'action' => 'already processed or not found']);
                return;
            }

            // Centralized processing for all payment confirmations
            $this->processSuccessfulPayment($batch, $sessionId);

            http_response_code(200);
            echo json_encode(['received' => true, 'action' => 'processed', 'batch_id' => $batchOrderId]);

        } catch (\Exception $e) {
            error_log("Webhook processing error: " . $e->getMessage());
            http_response_code(500);
            echo json_encode(['error' => 'Internal error']);
        }
    }

    // ─── Verify Batch Payment (poll fallback) ─────────────────────────────────

    public function verifyBatchPayment()
    {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE)
            session_start();
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error']);
            return;
        }

        $batchId = (int) ($_GET['batch_id'] ?? 0);
        if (!$batchId) {
            echo json_encode(['status' => 'error', 'message' => 'Missing batch_id']);
            return;
        }

        $stmt = $this->db->prepare("SELECT status FROM batch_orders WHERE id = ?");
        $stmt->execute([$batchId]);
        $batch = $stmt->fetch(PDO::FETCH_ASSOC);

        echo json_encode(['status' => 'success', 'payment_status' => $batch['status'] ?? 'not_found']);
    }

    public function handleBookingWebhook()
    {
        $rawBody = file_get_contents('php://input');
        $event = json_decode($rawBody, true);

        if (!$event || empty($event['data']['attributes']['type'])) {
            http_response_code(400);
            return;
        }

        $eventType = $event['data']['attributes']['type'];
        if ($eventType !== 'checkout_session.payment.paid') {
            http_response_code(200);
            return;
        }

        $sessionId = $event['data']['attributes']['data']['id'] ?? null;
        $metadata = $event['data']['attributes']['data']['attributes']['metadata'] ?? [];
        $bookingId = (int) ($metadata['booking_id'] ?? 0);
        $type = $metadata['type'] ?? '';

        if (($type !== 'client_booking' && $type !== 'client_booking_balance') || !$bookingId) {
            http_response_code(200); // Not for us
            return;
        }

        try {
            $result = $this->processSuccessfulBookingUpdate($bookingId, $type, $sessionId);
            http_response_code(200);
            echo json_encode(['received' => true, 'action' => $result['action'] ?? 'confirmed']);
        } catch (\Exception $e) {
            error_log("Booking Webhook Error: " . $e->getMessage());
            http_response_code(500);
        }
    }

    private function getTotalPackagePrice(array $booking): float
    {
        $stmtPkg = $this->db->prepare("SELECT price FROM studio_packages WHERE id = ?");
        $stmtPkg->execute([$booking['package_id']]);
        $packagePrice = (float) $stmtPkg->fetchColumn();

        foreach ($this->parseSelectedAddons($booking['notes'] ?? '') as $addon) {
            $packagePrice += (float) ($addon['price'] ?? 0);
        }

        return $packagePrice;
    }

    private function bookingIncomeExists(int $bookingId, float $amount, string $paymentMethod = null): bool
    {
        $sql = "SELECT id FROM finance_income WHERE client_booking_id = ? AND amount = ?";
        $params = [(string) $bookingId, $amount];
        if ($paymentMethod !== null) {
            $sql .= " AND payment_method = ?";
            $params[] = $paymentMethod;
        }
        $sql .= " LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (bool) $stmt->fetchColumn();
    }

    private function resolveInitialPaymentStatus(array $booking, float $totalPackagePrice): array
    {
        $paymentType = $booking['payment_type'] ?? 'downpayment';
        $amountPaid = (float) ($booking['reservation_fee'] ?? 0);

        if ($totalPackagePrice > 0 && $amountPaid >= $totalPackagePrice) {
            return ['Full Payment', 'COMPLETED'];
        }
        if ($paymentType === 'partial') {
            return ['Partial Payment', 'CONFIRMED'];
        }
        if ($paymentType === 'full') {
            return ['Full Payment', 'COMPLETED'];
        }
        return ['Downpayment', 'CONFIRMED'];
    }

    /**
     * Backfill finance_income + receipt for bookings already confirmed but missing ledger rows.
     */
    public function ensureBookingFinancialRecords(int $bookingId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM client_bookings WHERE id = ?");
        $stmt->execute([$bookingId]);
        $booking = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$booking) {
            return ['status' => 'error', 'message' => 'Booking not found'];
        }

        $bookingStatus = strtoupper($booking['status'] ?? '');
        $isPaidBooking = in_array($bookingStatus, ['CONFIRMED', 'IN_PROGRESS', 'COMPLETED'], true)
            && (float) ($booking['reservation_fee'] ?? 0) > 0;

        if (!$isPaidBooking) {
            return ['status' => 'skipped', 'message' => 'Booking not in a paid state'];
        }

        $totalPackagePrice = $this->getTotalPackagePrice($booking);
        [$paymentStatus, $status] = $this->resolveInitialPaymentStatus($booking, $totalPackagePrice);
        $amountPaid = (float) $booking['reservation_fee'];

        if (!in_array($booking['payment_status'], ['Downpayment', 'Partial Payment', 'Full Payment'], true)) {
            $this->db->prepare("
                UPDATE client_bookings
                SET payment_status = ?, status = ?, updated_at = NOW()
                WHERE id = ?
            ")->execute([$paymentStatus, $status, $bookingId]);
            $booking['payment_status'] = $paymentStatus;
            $booking['status'] = $status;
        }

        $stmtSum = $this->db->prepare("SELECT COALESCE(SUM(amount), 0) FROM finance_income WHERE client_booking_id = ?");
        $stmtSum->execute([(string) $bookingId]);
        $alreadyRecorded = (float) $stmtSum->fetchColumn();
        $actions = [];

        if ($alreadyRecorded < $amountPaid) {
            $missingAmount = round($amountPaid - $alreadyRecorded, 2);
            if ($missingAmount > 0 && !$this->bookingIncomeExists($bookingId, $missingAmount)) {
                $stmtInc = $this->db->prepare("
                    INSERT INTO finance_income (entity_id, date, client_booking_id, service_type, amount, payment_method)
                    VALUES (?, CURDATE(), ?, ?, ?, 'PayMongo')
                ");
                $stmtInc->execute([
                    $booking['studio_id'],
                    (string) $bookingId,
                    $booking['shoot_type'],
                    $missingAmount
                ]);
                $incomeId = (int) $this->db->lastInsertId();
                $actions[] = 'income_inserted';

                $receiptUrl = $this->generateAndSaveReceipt($bookingId, 'client_booking', $missingAmount);
                if ($receiptUrl && $incomeId) {
                    $this->db->prepare("UPDATE finance_income SET receipt_url = ? WHERE id = ?")
                        ->execute([$receiptUrl, $incomeId]);
                    $actions[] = 'receipt_generated';
                }
            }
        } elseif ($alreadyRecorded === 0.0 && !$this->bookingIncomeExists($bookingId, $amountPaid, 'PayMongo')) {
            $stmtInc = $this->db->prepare("
                INSERT INTO finance_income (entity_id, date, client_booking_id, service_type, amount, payment_method)
                VALUES (?, CURDATE(), ?, ?, ?, 'PayMongo')
            ");
            $stmtInc->execute([
                $booking['studio_id'],
                (string) $bookingId,
                $booking['shoot_type'],
                $amountPaid
            ]);
            $incomeId = (int) $this->db->lastInsertId();
            $actions[] = 'income_inserted';

            $receiptUrl = $this->generateAndSaveReceipt($bookingId, 'client_booking', $amountPaid);
            if ($receiptUrl && $incomeId) {
                $this->db->prepare("UPDATE finance_income SET receipt_url = ? WHERE id = ?")
                    ->execute([$receiptUrl, $incomeId]);
                $actions[] = 'receipt_generated';
            }
        } elseif (empty($booking['receipt_url'])) {
            $receiptUrl = $this->generateAndSaveReceipt($bookingId, 'client_booking', $amountPaid);
            if ($receiptUrl) {
                $this->db->prepare("
                    UPDATE finance_income SET receipt_url = ?
                    WHERE client_booking_id = ? AND payment_method = 'PayMongo'
                    ORDER BY id DESC LIMIT 1
                ");
                $upd = $this->db->prepare("
                    UPDATE finance_income SET receipt_url = ?
                    WHERE id = (
                        SELECT id FROM (
                            SELECT id FROM finance_income
                            WHERE client_booking_id = ? AND payment_method = 'PayMongo'
                            ORDER BY id DESC LIMIT 1
                        ) t
                    )
                ");
                $upd->execute([$receiptUrl, (string) $bookingId]);
                $actions[] = 'receipt_backfilled';
            }
        }

        return ['status' => 'success', 'actions' => $actions];
    }

    /**
     * Sync a single booking against PayMongo (used on page load + verify endpoint).
     */
    public function syncBookingPaymentRecord(int $bookingId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM client_bookings WHERE id = ?");
        $stmt->execute([$bookingId]);
        $booking = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$booking) {
            return ['status' => 'error', 'message' => 'Booking not found'];
        }

        if ($booking['payment_status'] === 'Full Payment') {
            $this->ensureBookingFinancialRecords($bookingId);
            return ['status' => 'success', 'action' => 'already_paid'];
        }

        if (in_array($booking['payment_status'], ['Downpayment', 'Partial Payment'], true)) {
            $stmtSum = $this->db->prepare("SELECT COALESCE(SUM(amount), 0) FROM finance_income WHERE client_booking_id = ? AND payment_method = 'PayMongo'");
            $stmtSum->execute([(string) $bookingId]);
            if ((float) $stmtSum->fetchColumn() >= (float) $booking['reservation_fee']) {
                return ['status' => 'success', 'action' => 'already_synced'];
            }
        }

        $sessionId = $booking['paymongo_session_id'] ?? '';
        if (!$sessionId) {
            return $this->ensureBookingFinancialRecords($bookingId);
        }

        $stmtCred = $this->db->prepare("
            SELECT secret_key FROM payment_credentials
            WHERE user_id = (SELECT owner_id FROM entities WHERE id = ?)
            AND platform_name = 'PayMongo' LIMIT 1
        ");
        $stmtCred->execute([$booking['studio_id']]);
        $secretKey = $stmtCred->fetchColumn();
        if (!$secretKey) {
            return ['status' => 'error', 'message' => 'PayMongo not configured for studio'];
        }

        $ch = curl_init('https://api.paymongo.com/v1/checkout_sessions/' . $sessionId);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'accept: application/json',
                'authorization: Basic ' . base64_encode($secretKey . ':'),
            ],
            CURLOPT_SSL_VERIFYPEER => false,
        ]);
        $response = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($response, true);
        $sessionStatus = $data['data']['attributes']['status'] ?? '';
        $isPaid = ($sessionStatus === 'paid');
        if (!$isPaid) {
            $payments = $data['data']['attributes']['payments'] ?? [];
            foreach ($payments as $p) {
                if (($p['attributes']['status'] ?? '') === 'paid') {
                    $isPaid = true;
                    break;
                }
            }
        }

        if (!$isPaid) {
            return ['status' => 'pending', 'message' => 'Payment not yet confirmed'];
        }

        $metadata = $data['data']['attributes']['metadata'] ?? [];
        $type = $metadata['type'] ?? '';
        if ($type === '') {
            $type = in_array($booking['payment_status'], ['Downpayment', 'Partial Payment'], true)
                ? 'client_booking_balance'
                : 'client_booking';
        }

        return $this->processSuccessfulBookingUpdate($bookingId, $type, $sessionId);
    }

    public function syncUserPendingBookings(int $userId): void
    {
        $stmt = $this->db->prepare("
            SELECT id FROM client_bookings
            WHERE client_user_id = ?
              AND paymongo_session_id IS NOT NULL
              AND paymongo_session_id != ''
              AND payment_status NOT IN ('Full Payment')
              AND status IN ('INQUIRY', 'CONFIRMED', 'IN_PROGRESS')
        ");
        $stmt->execute([$userId]);
        foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $bookingId) {
            try {
                $this->syncBookingPaymentRecord((int) $bookingId);
            } catch (\Throwable $e) {
                error_log("syncUserPendingBookings booking {$bookingId}: " . $e->getMessage());
            }
        }

        $stmtPaid = $this->db->prepare("
            SELECT id FROM client_bookings
            WHERE client_user_id = ?
              AND status IN ('CONFIRMED', 'IN_PROGRESS', 'COMPLETED')
              AND reservation_fee > 0
        ");
        $stmtPaid->execute([$userId]);
        foreach ($stmtPaid->fetchAll(PDO::FETCH_COLUMN) as $bookingId) {
            try {
                $this->ensureBookingFinancialRecords((int) $bookingId);
            } catch (\Throwable $e) {
                error_log("ensureBookingFinancialRecords booking {$bookingId}: " . $e->getMessage());
            }
        }
    }

    private function processSuccessfulBookingUpdate($bookingId, $type, $sessionId)
    {
        // Check if transaction is already in progress, else start one
        $ownTransaction = !$this->db->inTransaction();
        if ($ownTransaction) {
            $this->db->beginTransaction();
        }

        try {
            // Fetch booking details
            $stmt = $this->db->prepare("SELECT * FROM client_bookings WHERE id = ?");
            $stmt->execute([$bookingId]);
            $booking = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$booking) {
                if ($ownTransaction) {
                    $this->db->commit();
                }
                return ['status' => 'error', 'message' => 'booking_not_found', 'action' => 'booking_not_found'];
            }

            // Determine if this is a balance payment
            if ($type === 'client_booking_balance') {
                if ($booking['payment_status'] === 'Full Payment') {
                    $this->ensureBookingFinancialRecords($bookingId);
                    if ($ownTransaction) {
                        $this->db->commit();
                    }
                    return ['status' => 'success', 'action' => 'already_paid'];
                }

                $totalPackagePrice = $this->getTotalPackagePrice($booking);
                $balanceAmount = max(0, $totalPackagePrice - (float) $booking['reservation_fee']);

                if ($balanceAmount <= 0) {
                    $stmt = $this->db->prepare("
                        UPDATE client_bookings 
                        SET status = 'COMPLETED', payment_status = 'Full Payment', updated_at = NOW() 
                        WHERE id = ?
                    ");
                    $stmt->execute([$bookingId]);
                } else {
                    $stmt = $this->db->prepare("
                        UPDATE client_bookings 
                        SET status = 'COMPLETED', payment_status = 'Full Payment', reservation_fee = reservation_fee + ?, updated_at = NOW() 
                        WHERE id = ?
                    ");
                    $stmt->execute([$balanceAmount, $bookingId]);

                    if (!$this->bookingIncomeExists($bookingId, $balanceAmount, 'PayMongo')) {
                        $stmtInc = $this->db->prepare("
                            INSERT INTO finance_income (entity_id, date, client_booking_id, service_type, amount, payment_method)
                            VALUES (?, CURDATE(), ?, ?, ?, 'PayMongo')
                        ");
                        $stmtInc->execute([
                            $booking['studio_id'],
                            (string) $bookingId,
                            $booking['shoot_type'] . ' - Balance Payment',
                            $balanceAmount
                        ]);
                        $incomeId = $this->db->lastInsertId();

                        $receiptUrl = $this->generateAndSaveReceipt($bookingId, $type, $balanceAmount);
                        if ($receiptUrl && $incomeId) {
                            $stmtUpdateInc = $this->db->prepare("UPDATE finance_income SET receipt_url = ? WHERE id = ?");
                            $stmtUpdateInc->execute([$receiptUrl, $incomeId]);
                        }

                        require_once __DIR__ . '/../Models/SessionReminderModel.php';
                        $reminder = new \App\Models\SessionReminderModel($this->db);
                        $reminder->notifyPaymentSuccess($bookingId, $balanceAmount, true);
                        $reminder->notifyStudioPaymentReceived($bookingId, $balanceAmount, true);
                    }
                }
            } else {
                $totalPackagePrice = $this->getTotalPackagePrice($booking);
                [$paymentStatus, $status] = $this->resolveInitialPaymentStatus($booking, $totalPackagePrice);
                $amountPaid = (float) $booking['reservation_fee'];

                if ($booking['payment_status'] === 'pending' || !in_array($booking['payment_status'], ['Downpayment', 'Partial Payment', 'Full Payment'], true)) {
                    $stmt = $this->db->prepare("
                        UPDATE client_bookings 
                        SET status = ?, payment_status = ?, updated_at = NOW() 
                        WHERE id = ?
                    ");
                    $stmt->execute([$status, $paymentStatus, $bookingId]);
                    if (in_array($status, ['CONFIRMED', 'IN_PROGRESS'], true)) {
                        require_once __DIR__ . '/../Models/SessionReminderModel.php';
                        (new \App\Models\SessionReminderModel($this->db))->applyLateBookingGuard((int) $bookingId);
                    }
                }

                $stmtSum = $this->db->prepare("SELECT COALESCE(SUM(amount), 0) FROM finance_income WHERE client_booking_id = ?");
                $stmtSum->execute([(string) $bookingId]);
                $alreadyRecorded = (float) $stmtSum->fetchColumn();

                if ($alreadyRecorded < $amountPaid && !$this->bookingIncomeExists($bookingId, $amountPaid, 'PayMongo')) {
                    $insertAmount = round($amountPaid - $alreadyRecorded, 2);
                    if ($insertAmount > 0) {
                        $stmtInc = $this->db->prepare("
                            INSERT INTO finance_income (entity_id, date, client_booking_id, service_type, amount, payment_method)
                            VALUES (?, CURDATE(), ?, ?, ?, 'PayMongo')
                        ");
                        $stmtInc->execute([
                            $booking['studio_id'],
                            (string) $bookingId,
                            $booking['shoot_type'],
                            $insertAmount
                        ]);
                        $incomeId = $this->db->lastInsertId();

                        $receiptUrl = $this->generateAndSaveReceipt($bookingId, $type, $insertAmount);
                        if ($receiptUrl && $incomeId) {
                            $stmtUpdateInc = $this->db->prepare("UPDATE finance_income SET receipt_url = ? WHERE id = ?");
                            $stmtUpdateInc->execute([$receiptUrl, $incomeId]);
                        }
                    }
                } elseif (empty($booking['receipt_url'])) {
                    $this->generateAndSaveReceipt($bookingId, $type, $amountPaid);
                }

                require_once __DIR__ . '/../Models/SessionReminderModel.php';
                $reminder = new \App\Models\SessionReminderModel($this->db);
                $reminder->notifyBookingConfirmed($bookingId);
                $reminder->notifyPaymentSuccess($bookingId, $amountPaid, false);
                $reminder->notifyStudioPaymentReceived($bookingId, $amountPaid, false);
            }

            if ($ownTransaction) {
                $this->db->commit();
            }
            return ['status' => 'success', 'action' => 'confirmed'];

        } catch (\Exception $e) {
            if ($ownTransaction && $this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function verifyBookingPayment()
    {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        $bookingId = (int) ($_POST['booking_id'] ?? 0);
        if (!$bookingId) {
            echo json_encode(['status' => 'error', 'message' => 'Missing booking ID.']);
            return;
        }

        try {
            // Fetch booking details
            $stmt = $this->db->prepare("SELECT * FROM client_bookings WHERE id = ?");
            $stmt->execute([$bookingId]);
            $booking = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$booking) {
                echo json_encode(['status' => 'error', 'message' => 'Booking not found.']);
                return;
            }

            // Ensure booking belongs to user
            if ((int)$booking['client_user_id'] !== (int)$_SESSION['user_id']) {
                echo json_encode(['status' => 'error', 'message' => 'Unauthorized access to this booking.']);
                return;
            }

            // If already fully paid, return success directly
            if ($booking['payment_status'] === 'Full Payment') {
                echo json_encode(['status' => 'success', 'message' => 'Payment verified successfully.']);
                return;
            }

            // Get checkout session ID
            $sessionId = $booking['paymongo_session_id'];
            if (!$sessionId) {
                echo json_encode(['status' => 'error', 'message' => 'No payment session associated with this booking.']);
                return;
            }

            $studioId = $booking['studio_id'];

            // Get studio's PayMongo keys
            $stmtCred = $this->db->prepare("
                SELECT secret_key, public_key FROM payment_credentials 
                WHERE user_id = (SELECT owner_id FROM entities WHERE id = ?) 
                AND platform_name = 'PayMongo' LIMIT 1
            ");
            $stmtCred->execute([$studioId]);
            $creds = $stmtCred->fetch(PDO::FETCH_ASSOC);

            if (!$creds || empty($creds['secret_key'])) {
                echo json_encode(['status' => 'error', 'message' => 'Studio has not configured PayMongo payments yet.']);
                return;
            }

            $secretKey = $creds['secret_key'];

            // Query PayMongo Checkout Session
            $ch = curl_init('https://api.paymongo.com/v1/checkout_sessions/' . $sessionId);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'accept: application/json',
                'authorization: Basic ' . base64_encode($secretKey . ':'),
            ]);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            $response = curl_exec($ch);
            curl_close($ch);

            $data = json_decode($response, true);
            $sessionStatus = $data['data']['attributes']['status'] ?? '';
            $isPaid = ($sessionStatus === 'paid');

            // Fallback: check if payments array has a successful payment
            if (!$isPaid) {
                $payments = $data['data']['attributes']['payments'] ?? [];
                foreach ($payments as $p) {
                    if (($p['attributes']['status'] ?? '') === 'paid') {
                        $isPaid = true;
                        break;
                    }
                }
            }

            if ($isPaid) {
                $metadata = $data['data']['attributes']['metadata'] ?? [];
                $type = $metadata['type'] ?? '';
                if (empty($type)) {
                    $type = in_array($booking['payment_status'], ['Downpayment', 'Partial Payment'], true)
                        ? 'client_booking_balance'
                        : 'client_booking';
                }

                $result = $this->processSuccessfulBookingUpdate($bookingId, $type, $sessionId);
                echo json_encode(['status' => 'success', 'message' => 'Payment verified and status updated successfully.', 'action' => $result['action'] ?? 'confirmed']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Payment not yet confirmed by PayMongo. Status: ' . $sessionStatus]);
            }

        } catch (\Throwable $e) {
            error_log("Booking Verification Error: " . $e->getMessage());
            echo json_encode(['status' => 'error', 'message' => 'Server error: ' . $e->getMessage()]);
        }
    }

    public function createBalanceCheckout()
    {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE)
            session_start();
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        $userId = $_SESSION['user_id'];
        $bookingId = (int) ($_POST['booking_id'] ?? 0);

        if (!$bookingId) {
            echo json_encode(['status' => 'error', 'message' => 'Missing booking ID.']);
            return;
        }

        try {
            // Fetch booking details
            $stmt = $this->db->prepare("SELECT * FROM client_bookings WHERE id = ?");
            $stmt->execute([$bookingId]);
            $booking = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$booking) {
                echo json_encode(['status' => 'error', 'message' => 'Booking not found.']);
                return;
            }

            // Ensure booking belongs to user
            if ((int)$booking['client_user_id'] !== (int)$userId) {
                echo json_encode(['status' => 'error', 'message' => 'Unauthorized access to this booking.']);
                return;
            }

            // Get the total package price (base + add-ons)
            $totalPackagePrice = $this->getTotalPackagePrice($booking);
            $balanceAmount = max(0, $totalPackagePrice - (float) $booking['reservation_fee']);

            if ($balanceAmount <= 0) {
                echo json_encode(['status' => 'error', 'message' => 'Booking is already fully paid.']);
                return;
            }

            $studioId = $booking['studio_id'];

            // Get studio's PayMongo keys
            $stmtCred = $this->db->prepare("
                SELECT secret_key, public_key FROM payment_credentials 
                WHERE user_id = (SELECT owner_id FROM entities WHERE id = ?) 
                AND platform_name = 'PayMongo' LIMIT 1
            ");
            $stmtCred->execute([$studioId]);
            $creds = $stmtCred->fetch(PDO::FETCH_ASSOC);

            if (!$creds || empty($creds['secret_key'])) {
                echo json_encode(['status' => 'error', 'message' => 'Studio has not configured PayMongo payments yet.']);
                return;
            }

            $secretKey = $creds['secret_key'];
            $paymentMethod = trim($_POST['payment_method'] ?? 'gcash');

            // Map client payment method choice to PayMongo payment_method_types
            $pmTypeMap = [
                'gcash'  => ['gcash'],
                'maya'   => ['paymaya'],
                'card'   => ['card'],
                'bank'   => ['dob', 'brankas_bdo', 'brankas_metrobank', 'brankas_landbank'],
            ];
            $pmTypes = $pmTypeMap[$paymentMethod] ?? ['gcash', 'card', 'paymaya'];

            $baseUrl = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'];
            $payload = [
                'data' => [
                    'attributes' => [
                        'send_email_receipt' => true,
                        'show_description' => true,
                        'show_line_items' => true,
                        'description' => 'Remaining Balance Payment for ' . $booking['shoot_type'],
                        'line_items' => [
                            [
                                'currency' => 'PHP',
                                'amount' => (int)($balanceAmount * 100), // convert to cents
                                'name' => 'Remaining Balance',
                                'quantity' => 1,
                                'description' => 'Remaining outstanding balance payment for booking'
                            ]
                        ],
                        'payment_method_types' => $pmTypes,
                        'success_url' => $baseUrl . "/current-system/bookings?status=success&booking_id=" . $bookingId,
                        'cancel_url' => $baseUrl . "/current-system/bookings?status=cancelled",
                        'metadata' => [
                            'booking_id' => (string)$bookingId,
                            'studio_id' => (string)$studioId,
                            'type' => 'client_booking_balance'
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

                // Update booking with session ID and checkout URL
                $updateStmt = $this->db->prepare("UPDATE client_bookings SET paymongo_session_id = ?, paymongo_checkout_url = ? WHERE id = ?");
                $updateStmt->execute([$sessionId, $checkoutUrl, $bookingId]);

                echo json_encode(['status' => 'success', 'checkout_url' => $checkoutUrl]);
            } else {
                error_log("PayMongo Balance Session Error: " . $response);
                echo json_encode(['status' => 'error', 'message' => 'Failed to create payment session. Please try again.']);
            }

        } catch (\Throwable $e) {
            error_log("Balance Payment Create Error: " . $e->getMessage());
            echo json_encode(['status' => 'error', 'message' => 'Server error: ' . $e->getMessage()]);
        }
    }
    public function syncPayment() {
        header('Content-Type: application/json');
        $batchId = filter_input(INPUT_POST, 'batch_order_id', FILTER_SANITIZE_NUMBER_INT);
        if (!$batchId) {
            echo json_encode(['status' => 'error', 'message' => 'Missing batch ID']);
            return;
        }

        $result = $this->performSync($batchId);
        echo json_encode($result);
    }

    public function performSync($batchId) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM batch_orders WHERE id = ?");
            $stmt->execute([$batchId]);
            $batch = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$batch) return ['status' => 'error', 'message' => 'Batch not found'];
            if ($batch['status'] === 'paid') return ['status' => 'success', 'message' => 'Already paid'];

            $keys = $this->getSupplierKeys($batch['supplier_id']);
            $activeSecretKey = $keys['secret_key'] ?? getenv('PAYMONGO_SECRET_KEY');

            $ch = curl_init('https://api.paymongo.com/v1/checkout_sessions/' . $batch['checkout_session_id']);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'accept: application/json',
                'authorization: Basic ' . base64_encode($activeSecretKey . ':'),
            ]);
            $response = curl_exec($ch);
            curl_close($ch);

            $data = json_decode($response, true);
            $sessionStatus = $data['data']['attributes']['status'] ?? '';
            $isPaid = ($sessionStatus === 'paid');

            if (!$isPaid) {
                $payments = $data['data']['attributes']['payments'] ?? [];
                foreach ($payments as $p) {
                    if (($p['attributes']['status'] ?? '') === 'paid') {
                        $isPaid = true;
                        break;
                    }
                }
            }

            if ($isPaid) {
                $this->processSuccessfulPayment($batch, $batch['checkout_session_id']);
                return ['status' => 'success', 'message' => 'Payment verified and synced'];
            } else {
                return ['status' => 'error', 'message' => 'Payment not yet confirmed by PayMongo.'];
            }
        } catch (\Exception $e) {
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    private function processSuccessfulPayment($batch, $sessionId) {
        $batchOrderId = $batch['id'];
        
        // Double check status to prevent double-fulfillment
        $stmt = $this->db->prepare("SELECT status FROM batch_orders WHERE id = ?");
        $stmt->execute([$batchOrderId]);
        if ($stmt->fetchColumn() === 'paid') return;

        $this->db->beginTransaction();
        try {
            // 1. Deduct from studio investment balance
            $stmt = $this->db->prepare("
                UPDATE entities SET current_investment_balance = current_investment_balance - ?
                WHERE id = ?
            ");
            $stmt->execute([$batch['total_amount'], $batch['studio_id']]);

            // 2. Fetch all batch items with their categories
            $stmt = $this->db->prepare("
                SELECT boi.*, sp.category 
                FROM batch_order_items boi
                JOIN supplier_products sp ON boi.product_id = sp.id
                WHERE boi.batch_order_id = ?
            ");
            $stmt->execute([$batchOrderId]);
            $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // 3. (Removed summary CAPEX entry - now recorded individually below)

            // 4. Insert each item into studio_inventory and individual CAPEX
            foreach ($items as $item) {
                $invStmt = $this->db->prepare("
                    INSERT INTO studio_inventory 
                        (studio_id, name, category, item_condition, stock_level, purchase_price_vat_inc, 
                         purchase_date, supplier, source, marketplace_sync, marketplace_order_id, last_updated)
                    VALUES (?, ?, ?, 'New', 1, ?, CURDATE(), 
                            (SELECT name FROM entities WHERE id = ?),
                            'Marketplace Purchase', 'pending', ?, NOW())
                ");
                $invStmt->execute([
                    $batch['studio_id'],
                    $item['product_name'],
                    $item['category'],
                    $item['unit_price'],
                    $batch['supplier_id'],
                    $batchOrderId
                ]);
                $newInventoryId = $this->db->lastInsertId();

                $capexStmt = $this->db->prepare("
                    INSERT INTO studio_capex 
                        (entity_id, asset_name, cost, purchase_date, source, recovery_period_months, 
                         monthly_roi_requirement, linked_from_inventory, inventory_item_id)
                    VALUES (?, ?, ?, CURDATE(), 'Marketplace Purchase', 12, ?, 1, ?)
                ");
                $itemMonthlyROI = round($item['unit_price'] / 12, 2);
                $capexStmt->execute([
                    $batch['studio_id'],
                    $item['product_name'],
                    $item['unit_price'],
                    $itemMonthlyROI,
                    $newInventoryId
                ]);

                // 5. Deduct supplier stock
                $stockStmt = $this->db->prepare("
                    UPDATE supplier_products SET quantity = GREATEST(0, quantity - ?)
                    WHERE id = ?
                ");
                $stockStmt->execute([$item['quantity'], $item['product_id']]);
            }

            // 6. Build shipping info
            $shippingAddr = implode(', ', array_filter([
                $batch['shipping_street'] ?? '',
                $batch['shipping_barangay'] ?? '',
                $batch['shipping_city'] ?? '',
                $batch['shipping_province'] ?? '',
                $batch['shipping_region'] ?? '',
            ]));

            // 7. Fulfillment tracking is now handled directly via batch_order_items

            // 8. Mark recommendations as Purchased
            $stmt = $this->db->prepare("UPDATE product_recommendations SET status = 'Purchased' WHERE batch_order_id = ?");
            $stmt->execute([$batchOrderId]);

            // 9. Mark batch as paid
            $stmt = $this->db->prepare("UPDATE batch_orders SET status = 'paid', updated_at = NOW() WHERE id = ?");
            $stmt->execute([$batchOrderId]);

            // 10. Clear purchased items from studio cart
            foreach ($items as $item) {
                $stmt = $this->db->prepare("DELETE FROM studio_cart WHERE studio_id = ? AND product_id = ?");
                $stmt->execute([$batch['studio_id'], $item['product_id']]);
            }

            $this->db->commit();
        } catch (\Exception $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }
    private function getSupplierKeys($supplierId) {
        if (!$supplierId) return null;
        
        // 1. Try supplier_configs (marketplace-specific)
        $stmt = $this->db->prepare("
            SELECT paymongo_secret_key, paymongo_public_key, encryption_iv 
            FROM supplier_configs 
            WHERE supplier_entity_id = ? AND gateway_enabled = 1
            LIMIT 1
        ");
        $stmt->execute([$supplierId]);
        $config = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($config && !empty($config['paymongo_secret_key'])) {
            return [
                'secret_key' => $this->decrypt($config['paymongo_secret_key'], $config['encryption_iv']),
                'public_key' => $config['paymongo_public_key']
            ];
        }

        // 2. Fallback to general payment_credentials
        $stmt = $this->db->prepare("
            SELECT COALESCE(NULLIF(pc.paymongo_secret_key, ''), pc.secret_key) as secret_key,
                   COALESCE(NULLIF(pc.paymongo_public_key, ''), pc.public_key) as public_key
            FROM payment_credentials pc
            JOIN entities e ON pc.user_id = e.owner_id
            WHERE e.id = ? AND pc.platform_name = 'PayMongo'
            LIMIT 1
        ");
        $stmt->execute([$supplierId]);
        $creds = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($creds) return $creds;

        // 3. Last resort: use platform default keys from environment
        return [
            'secret_key' => getenv('PAYMONGO_SECRET_KEY'),
            'public_key' => getenv('PAYMONGO_PUBLIC_KEY')
        ];
    }

    private function parseSelectedAddons($notes)
    {
        $addons = [];
        if (empty($notes)) return $addons;
        if (strpos($notes, '[Selected Add-ons]:') === false) return $addons;
        
        $parts = explode('[Selected Add-ons]:', $notes);
        if (count($parts) < 2) return $addons;
        
        $addonsSection = $parts[1];
        $lines = explode("\n", $addonsSection);
        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) continue;
            if (strpos($line, '-') === 0) {
                $addonText = trim(substr($line, 1));
                if (preg_match('/^(.*?)\s*\(\+₱([\d,\.]+)\)$/u', $addonText, $matches)) {
                    $desc = trim($matches[1]);
                    $price = (float)str_replace(',', '', $matches[2]);
                    $addons[] = ['desc' => $desc, 'price' => $price];
                } else {
                    $addons[] = ['desc' => $addonText, 'price' => 0.00];
                }
            } else {
                break;
            }
        }
        return $addons;
    }

    private function generateAndSaveReceipt($bookingId, $type, $amountPaid)
    {
        try {
            // Fetch booking details
            $stmt = $this->db->prepare("
                SELECT cb.*, e.name as studio_name, sp.name as package_name, sp.price as package_price
                FROM client_bookings cb
                JOIN entities e ON cb.studio_id = e.id
                LEFT JOIN studio_packages sp ON cb.package_id = sp.id
                WHERE cb.id = ?
            ");
            $stmt->execute([$bookingId]);
            $booking = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$booking) {
                return null;
            }

            $studioName = htmlspecialchars($booking['studio_name']);
            $clientName = htmlspecialchars($booking['client_name']);
            $packageName = htmlspecialchars($booking['package_name'] ?: 'Custom Package');
            $packagePrice = (float)($booking['package_price'] ?: 0);
            
            // Format dates
            $date = date('Y-m-d H:i:s');
            $shootDateDisplay = date('F d, Y', strtotime($booking['shoot_date']));
            $shootTimeDisplay = date('g:i A', strtotime($booking['shoot_time']));
            $venueDisplay = htmlspecialchars($booking['venue'] ?: 'Studio / Specified Venue');

            // Parse selected addons
            $addons = $this->parseSelectedAddons($booking['notes'] ?? '');

            // Build addons HTML and sum total package price
            $addonsHtml = '';
            $totalPackagePrice = $packagePrice;
            foreach ($addons as $addon) {
                $addonDesc = htmlspecialchars($addon['desc']);
                $addonPriceFormatted = number_format($addon['price'], 2);
                $totalPackagePrice += $addon['price'];
                $addonsHtml .= '<div class="breakdown-row"><span>+ ' . $addonDesc . '</span><span>₱' . $addonPriceFormatted . '</span></div>';
            }

            // Formatting prices
            $packagePriceFormatted = number_format($packagePrice, 2);
            $totalPackagePriceFormatted = number_format($totalPackagePrice, 2);
            $amountPaidFormatted = number_format($amountPaid, 2);

            // Determine labels and remaining balance
            $paymentTypeLabel = '';
            $balanceHtml = '';
            $receiptNo = 'RCPT-' . str_pad($bookingId, 6, '0', STR_PAD_LEFT);

            if ($type === 'client_booking_balance') {
                $paymentTypeLabel = 'Remaining Balance Payment';
                $receiptNo .= '-B';
                $balanceHtml = '<span class="paid-in-full"><svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24" style="display:inline-block; vertical-align:middle; margin-right:4px;"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>PAID IN FULL</span>';
            } else {
                $bookingPaymentType = $booking['payment_type'] ?? 'downpayment';
                if ($bookingPaymentType === 'full') {
                    $paymentTypeLabel = 'Full Payment';
                    $receiptNo .= '-F';
                    $balanceHtml = '<span class="paid-in-full"><svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24" style="display:inline-block; vertical-align:middle; margin-right:4px;"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>PAID IN FULL</span>';
                } else {
                    $paymentTypeLabel = 'Downpayment / Reservation Fee';
                    $receiptNo .= '-D';
                    $remainingBalance = $totalPackagePrice - $amountPaid;
                    $remainingBalanceFormatted = number_format($remainingBalance, 2);
                    $balanceHtml = '<span>Balance: ₱' . $remainingBalanceFormatted . '</span>';
                }
            }

            // Build full HTML content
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
        .header { text-align: center; margin-bottom: 30px; }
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
            margin-bottom: 25px; 
            padding: 15px 0;
            border-top: 1px dashed var(--border);
            border-bottom: 1px dashed var(--border);
        }
        .meta-item { display: flex; flex-direction: column; gap: 4px; }
        .meta-lbl { font-size: 11px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; }
        .meta-val { font-size: 14px; font-weight: 600; }

        .section-title {
            font-size: 11px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .details { margin-bottom: 25px; }
        .detail-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .detail-lbl { color: var(--text-muted); font-size: 14px; }
        .detail-val { font-weight: 500; text-align: right; font-size: 14px; }

        .breakdown-box {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 25px;
        }
        .breakdown-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 13px;
        }
        .breakdown-row.total-row {
            border-top: 1px solid var(--border);
            margin-top: 8px;
            padding-top: 12px;
            font-weight: 700;
            font-size: 14px;
        }

        .amount-section { 
            background: rgba(16, 185, 129, 0.05); 
            border: 1px solid rgba(16, 185, 129, 0.15);
            padding: 20px; 
            border-radius: 16px; 
            text-align: center;
            margin-bottom: 25px;
        }
        .total-lbl { font-size: 13px; color: var(--text-muted); margin-bottom: 4px; }
        .total-val { font-size: 32px; font-weight: 800; color: var(--primary); }
        .payment-type-badge {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            margin-top: 4px;
        }

        .balance-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid var(--border);
            border-radius: 12px;
            margin-bottom: 25px;
            font-size: 14px;
        }
        .balance-lbl { color: var(--text-muted); }
        .balance-val { font-weight: 700; }
        .paid-in-full {
            color: #10b981;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 4px;
        }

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

        <div class="section-title">Booking Details</div>
        <div class="details">
            <div class="detail-row">
                <span class="detail-lbl">Client</span>
                <span class="detail-val">$clientName</span>
            </div>
            <div class="detail-row">
                <span class="detail-lbl">Shoot Date & Time</span>
                <span class="detail-val">$shootDateDisplay @ $shootTimeDisplay</span>
            </div>
            <div class="detail-row">
                <span class="detail-lbl">Venue</span>
                <span class="detail-val">$venueDisplay</span>
            </div>
        </div>

        <div class="section-title">Payment Breakdown</div>
        <div class="breakdown-box">
            <div class="breakdown-row">
                <span>$packageName (Base Package)</span>
                <span>₱$packagePriceFormatted</span>
            </div>
            $addonsHtml
            <div class="breakdown-row total-row">
                <span>Total Package Price</span>
                <span>₱$totalPackagePriceFormatted</span>
            </div>
        </div>

        <div class="amount-section">
            <div class="total-lbl">Amount Paid on this Transaction</div>
            <div class="total-val">₱$amountPaidFormatted</div>
            <div class="payment-type-badge">$paymentTypeLabel</div>
        </div>

        <div class="balance-section">
            <span class="balance-lbl">Status / Balance</span>
            <span class="balance-val">$balanceHtml</span>
        </div>

        <div class="footer">
            <p>Thank you for choosing $studioName!</p>
            <p>Your payment is processed securely.</p>
            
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

            return $receiptUrl;
        } catch (\Exception $e) {
            error_log("Error in generateAndSaveReceipt: " . $e->getMessage());
            return null;
        }
    }
}
