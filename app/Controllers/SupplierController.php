<?php

namespace App\Controllers;

use PDO;

class SupplierController {
    private $db;

    public function __construct() {
        $this->db = new PDO('mysql:host=localhost;dbname=current-system;charset=utf8', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    }

    private function getOrCreateEntity($userId) {
        $stmt = $this->db->prepare("SELECT * FROM entities WHERE owner_id = ? AND type = 'Supplier'");
        $stmt->execute([$userId]);
        $entity = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($entity) return $entity;

        $stmtUser = $this->db->prepare("SELECT first_name, last_name FROM users WHERE id = ?");
        $stmtUser->execute([$userId]);
        $user = $stmtUser->fetch(PDO::FETCH_ASSOC);
        $businessName = $user['first_name'] . ' ' . $user['last_name'] . ' Supplier Store';

        $stmtInsert = $this->db->prepare("INSERT INTO entities (owner_id, name, type) VALUES (?, ?, 'Supplier')");
        $stmtInsert->execute([$userId, $businessName]);
        $newEntityId = $this->db->lastInsertId();

        return [
            'id' => $newEntityId,
            'owner_id' => $userId,
            'name' => $businessName,
            'type' => 'Supplier'
        ];
    }

    public function dashboard() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id']) || empty($_SESSION['is_supplier'])) {
            header('Location: /current-system/');
            exit;
        }

        $entity = $this->getOrCreateEntity($_SESSION['user_id']);

        // Is the logged-in user the actual owner of this supplier entity?
        $isOwner = ((int)$entity['owner_id'] === (int)$_SESSION['user_id']);

        $totalRevenue  = 0.00;
        $pendingOrders = 0;

        $stmtProd = $this->db->prepare("SELECT COUNT(*) FROM supplier_products WHERE supplier_id = ? AND status = 'Active'");
        $stmtProd->execute([$entity['id']]);
        $activeProducts = $stmtProd->fetchColumn();

        $stmtLow = $this->db->prepare("SELECT COUNT(*) FROM supplier_products WHERE supplier_id = ? AND quantity < 5");
        $stmtLow->execute([$entity['id']]);
        $lowStockAlerts = $stmtLow->fetchColumn();

        require_once __DIR__ . '/../Views/supplier/dashboard.php';
    }

    public function products() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id']) || empty($_SESSION['is_supplier'])) { header('Location: /current-system/'); exit; }

        $entity = $this->getOrCreateEntity($_SESSION['user_id']);
        
        $stmt = $this->db->prepare("SELECT * FROM supplier_products WHERE supplier_id = ? ORDER BY created_at DESC");
        $stmt->execute([$entity['id']]);
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ . '/../Views/supplier/products.php';
    }

    public function orders() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id']) || empty($_SESSION['is_supplier'])) { header('Location: /current-system/'); exit; }

        $entity = $this->getOrCreateEntity($_SESSION['user_id']);

        // Auto-sync any pending orders for this supplier before display
        $pendingStmt = $this->db->prepare("SELECT id FROM batch_orders WHERE supplier_id = ? AND status = 'pending'");
        $pendingStmt->execute([$entity['id']]);
        $pendingBatches = $pendingStmt->fetchAll(PDO::FETCH_COLUMN);

        if (!empty($pendingBatches)) {
            require_once __DIR__ . '/PayMongoController.php';
            $pm = new \App\Controllers\PayMongoController($this->db);
            foreach ($pendingBatches as $batchId) {
                $pm->performSync($batchId);
            }
        }

        $stmt = $this->db->prepare("
            SELECT 
                boi.id, 
                bo.id as batch_order_id,
                boi.product_name as item_name, 
                boi.line_total as amount, 
                boi.fulfillment_status as status,
                bo.status as payment_status,
                bo.created_at as order_date, 
                e.name as studio_name,
                bo.contact_phone,
                bo.shipping_street, bo.shipping_barangay, bo.shipping_city, bo.shipping_province, bo.shipping_region
            FROM batch_order_items boi
            JOIN batch_orders bo ON boi.batch_order_id = bo.id
            JOIN entities e ON bo.studio_id = e.id
            WHERE bo.supplier_id = ? AND bo.status IN ('paid', 'pending')
            ORDER BY bo.created_at DESC
        ");
        $stmt->execute([$entity['id']]);
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);


        require_once __DIR__ . '/../Views/supplier/orders.php';
    }

    public function addProduct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id']) || !$_SESSION['is_supplier']) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        $userId = $_SESSION['user_id'];
        $entity = $this->getOrCreateEntity($userId);
        $supplierId = $entity['id'];

        $category = filter_input(INPUT_POST, 'category', FILTER_SANITIZE_STRING);
        $itemName = filter_input(INPUT_POST, 'item_name', FILTER_SANITIZE_STRING);
        $quantity = filter_input(INPUT_POST, 'quantity', FILTER_SANITIZE_NUMBER_INT);
        $basePrice = filter_input(INPUT_POST, 'base_price', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $taxInclusivePrice = filter_input(INPUT_POST, 'tax_inclusive_price', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $warranty = filter_input(INPUT_POST, 'warranty', FILTER_SANITIZE_STRING);
        $description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_STRING);

        // Handle image upload
        $imagePath = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
            $maxSize = 5 * 1024 * 1024; // 5MB

            if (!in_array($_FILES['image']['type'], $allowedTypes)) {
                echo json_encode(['status' => 'error', 'message' => 'Only JPEG, PNG, and WebP images are allowed']);
                return;
            }

            if ($_FILES['image']['size'] > $maxSize) {
                echo json_encode(['status' => 'error', 'message' => 'Image size must be less than 5MB']);
                return;
            }

            $uploadDir = __DIR__ . '/../../public/uploads/products/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $filename = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['image']['name']));
            $targetFilePath = $uploadDir . $filename;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFilePath)) {
                $imagePath = 'public/uploads/products/' . $filename;
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to upload image']);
                return;
            }
        }

        try {
            $stmt = $this->db->prepare("
                INSERT INTO supplier_products (supplier_id, category, item_name, quantity, base_price, tax_inclusive_price, warranty, description, image_path, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Active')
            ");
            
            if ($stmt->execute([$supplierId, $category, $itemName, $quantity, $basePrice, $taxInclusivePrice, $warranty, $description, $imagePath])) {
                echo json_encode(['status' => 'success', 'message' => 'Product added successfully']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to add product']);
            }
        } catch (PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
        }
    }

    public function getProduct($productId) {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id']) || !$_SESSION['is_supplier']) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        $userId = $_SESSION['user_id'];
        $entity = $this->getOrCreateEntity($userId);
        $supplierId = $entity['id'];

        try {
            $stmt = $this->db->prepare("
                SELECT * FROM supplier_products 
                WHERE id = ? AND supplier_id = ?
            ");
            $stmt->execute([$productId, $supplierId]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($product) {
                echo json_encode(['success' => true, 'product' => $product]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Product not found']);
            }
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
    }

    public function updateProduct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id']) || !$_SESSION['is_supplier']) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        $userId = $_SESSION['user_id'];
        $entity = $this->getOrCreateEntity($userId);
        $supplierId = $entity['id'];

        $productId = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
        $category = filter_input(INPUT_POST, 'category', FILTER_SANITIZE_STRING);
        $itemName = filter_input(INPUT_POST, 'item_name', FILTER_SANITIZE_STRING);
        $quantity = filter_input(INPUT_POST, 'quantity', FILTER_SANITIZE_NUMBER_INT);
        $basePrice = filter_input(INPUT_POST, 'base_price', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $taxInclusivePrice = filter_input(INPUT_POST, 'tax_inclusive_price', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $warranty = filter_input(INPUT_POST, 'warranty', FILTER_SANITIZE_STRING);
        $description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_STRING);

        if (!$productId) {
            echo json_encode(['status' => 'error', 'message' => 'Product ID is required']);
            return;
        }

        // Verify product belongs to this supplier
        $verifyStmt = $this->db->prepare("SELECT id, image_path FROM supplier_products WHERE id = ? AND supplier_id = ?");
        $verifyStmt->execute([$productId, $supplierId]);
        $existingProduct = $verifyStmt->fetch(PDO::FETCH_ASSOC);

        if (!$existingProduct) {
            echo json_encode(['status' => 'error', 'message' => 'Product not found or unauthorized']);
            return;
        }

        // Handle image upload only if new image is provided
        $imagePath = $existingProduct['image_path'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
            $maxSize = 5 * 1024 * 1024; // 5MB

            if (!in_array($_FILES['image']['type'], $allowedTypes)) {
                echo json_encode(['status' => 'error', 'message' => 'Only JPEG, PNG, and WebP images are allowed']);
                return;
            }

            if ($_FILES['image']['size'] > $maxSize) {
                echo json_encode(['status' => 'error', 'message' => 'Image size must be less than 5MB']);
                return;
            }

            $uploadDir = __DIR__ . '/../../public/uploads/products/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $filename = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['image']['name']));
            $targetFilePath = $uploadDir . $filename;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFilePath)) {
                // Delete old image if exists
                if ($existingProduct['image_path'] && file_exists(__DIR__ . '/../../' . $existingProduct['image_path'])) {
                    unlink(__DIR__ . '/../../' . $existingProduct['image_path']);
                }
                $imagePath = 'public/uploads/products/' . $filename;
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to upload image']);
                return;
            }
        }

        try {
            $stmt = $this->db->prepare("
                UPDATE supplier_products 
                SET category = ?, item_name = ?, quantity = ?, base_price = ?, tax_inclusive_price = ?, warranty = ?, description = ?, image_path = ?
                WHERE id = ? AND supplier_id = ?
            ");
            
            if ($stmt->execute([$category, $itemName, $quantity, $basePrice, $taxInclusivePrice, $warranty, $description, $imagePath, $productId, $supplierId])) {
                echo json_encode(['success' => true, 'message' => 'Product updated successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update product']);
            }
        } catch (PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
        }
    }
    public function fulfillOrder() {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id']) || empty($_SESSION['is_supplier'])) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        $orderId = filter_input(INPUT_POST, 'order_id', FILTER_SANITIZE_NUMBER_INT);
        $status = filter_input(INPUT_POST, 'status', FILTER_SANITIZE_STRING);

        if (!$orderId || !$status) {
            echo json_encode(['status' => 'error', 'message' => 'Order ID and Status are required']);
            return;
        }

        // Validate status
        $allowedStatuses = ['Pending', 'Shipped', 'Delivered'];
        if (!in_array($status, $allowedStatuses)) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid status value']);
            return;
        }

        $entity = $this->getOrCreateEntity($_SESSION['user_id']);

        try {
            // Update the specific item in the batch
            $stmt = $this->db->prepare("
                UPDATE batch_order_items boi
                JOIN batch_orders bo ON boi.batch_order_id = bo.id
                SET boi.fulfillment_status = ? 
                WHERE boi.id = ? AND bo.supplier_id = ?
            ");
            if ($stmt->execute([$status, $orderId, $entity['id']])) {
                // If status is Delivered, update corresponding studio_inventory items
                if ($status === 'Delivered') {
                    // Find the batch order ID and product name for this item
                    $infoStmt = $this->db->prepare("SELECT batch_order_id, product_name FROM batch_order_items WHERE id = ?");
                    $infoStmt->execute([$orderId]);
                    $itemInfo = $infoStmt->fetch(PDO::FETCH_ASSOC);

                    if ($itemInfo) {
                        $updateInvStmt = $this->db->prepare("
                            UPDATE studio_inventory 
                            SET marketplace_sync = 'synced', last_updated = NOW() 
                            WHERE marketplace_order_id = ? AND name = ? AND marketplace_sync = 'pending'
                        ");
                        $updateInvStmt->execute([$itemInfo['batch_order_id'], $itemInfo['product_name']]);
                    }
                }
                echo json_encode(['status' => 'success', 'message' => "Order marked as $status"]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to update order status']);
            }
        } catch (PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
        }
    }
}
