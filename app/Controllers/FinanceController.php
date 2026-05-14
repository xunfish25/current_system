<?php

namespace App\Controllers;

use App\Models\FinanceModel;
use PDO;

class FinanceController {
    private $financeModel;

    public function __construct(PDO $db) {
        $this->financeModel = new FinanceModel($db);
    }

    public function addIncome() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $entityId = filter_input(INPUT_POST, 'entity_id', FILTER_SANITIZE_NUMBER_INT);
        $date = filter_input(INPUT_POST, 'date', FILTER_SANITIZE_STRING);
        $clientBookingId = filter_input(INPUT_POST, 'client_booking_id', FILTER_SANITIZE_STRING);
        $serviceType = filter_input(INPUT_POST, 'service_type', FILTER_SANITIZE_STRING);
        $amount = filter_input(INPUT_POST, 'amount', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $paymentMethod = filter_input(INPUT_POST, 'payment_method', FILTER_SANITIZE_STRING);

        if ($this->financeModel->addIncome($entityId, $date, $clientBookingId, $serviceType, $amount, $paymentMethod)) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to add income']);
        }
    }

    public function addOpex() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $entityId = filter_input(INPUT_POST, 'entity_id', FILTER_SANITIZE_NUMBER_INT);
        $date = filter_input(INPUT_POST, 'date', FILTER_SANITIZE_STRING);
        $expenseCategory = filter_input(INPUT_POST, 'expense_category', FILTER_SANITIZE_STRING);
        $description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_STRING);
        $amount = filter_input(INPUT_POST, 'amount', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $frequency = filter_input(INPUT_POST, 'frequency', FILTER_SANITIZE_STRING) ?: 'Monthly';

        if ($this->financeModel->addOpex($entityId, $date, $expenseCategory, $description, $amount, $frequency)) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to add opex']);
        }
    }

    public function addCapex() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $entityId = filter_input(INPUT_POST, 'entity_id', FILTER_SANITIZE_NUMBER_INT);
        $itemName = filter_input(INPUT_POST, 'item_name', FILTER_SANITIZE_STRING);
        $cost = filter_input(INPUT_POST, 'cost', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $purchaseDate = filter_input(INPUT_POST, 'purchase_date', FILTER_SANITIZE_STRING);

        // Fetch the current global recovery period, default to 12
        $recoveryPeriodMonths = $this->financeModel->getCurrentCapexRecoveryPeriod($entityId);

        if ($this->financeModel->addCapex($entityId, $itemName, $cost, $purchaseDate, $recoveryPeriodMonths)) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to add capex']);
        }
    }

    public function updateRecoveryPeriod() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['is_studio_owner'])) return;
        
        $entityId = filter_input(INPUT_POST, 'entity_id', FILTER_SANITIZE_NUMBER_INT);
        $recoveryPeriod = filter_input(INPUT_POST, 'recovery_period', FILTER_SANITIZE_NUMBER_INT);

        if ($recoveryPeriod <= 0) {
            echo json_encode(['status' => 'error', 'message' => 'Recovery period must be at least 1 month.']);
            return;
        }

        if ($this->financeModel->updateCapexRecovery($entityId, $recoveryPeriod)) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update recovery period']);
        }
    }

    public function addInvestment() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $entityId = filter_input(INPUT_POST, 'entity_id', FILTER_SANITIZE_NUMBER_INT);
        $initialCapital = filter_input(INPUT_POST, 'initial_capital', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $source = filter_input(INPUT_POST, 'source', FILTER_SANITIZE_STRING);
        $dateAdded = filter_input(INPUT_POST, 'date_added', FILTER_SANITIZE_STRING);

        if ($this->financeModel->addInvestment($entityId, $initialCapital, $source, $dateAdded)) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to add investment']);
        }
    }

    public function getDashboardData($entityId) {
        // Enforce RBAC 'access_finance' here as well
        $summary = $this->financeModel->getSummary($entityId);
        echo json_encode(['status' => 'success', 'data' => $summary]);
    }

    public function placeOrder() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['is_studio_owner'])) return;
        
        $entityId = filter_input(INPUT_POST, 'entity_id', FILTER_SANITIZE_NUMBER_INT);
        $orderTotal = filter_input(INPUT_POST, 'order_total', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $itemName = filter_input(INPUT_POST, 'item_name', FILTER_SANITIZE_STRING);

        // Hardcoding supplier_id to 1 for demonstration purposes since we don't have a supplier picker UI yet.
        $supplierId = 1; 

        $result = $this->financeModel->placeSupplierOrder($entityId, $supplierId, $itemName, $orderTotal);
        
        echo json_encode($result);
    }
}
