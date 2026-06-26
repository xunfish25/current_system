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
        header('Content-Type: application/json');
        $entityId = filter_input(INPUT_POST, 'entity_id', FILTER_SANITIZE_NUMBER_INT);
        $date = filter_input(INPUT_POST, 'date', FILTER_SANITIZE_STRING);
        $clientBookingId = filter_input(INPUT_POST, 'client_booking_id', FILTER_SANITIZE_STRING);
        $serviceType = filter_input(INPUT_POST, 'service_type', FILTER_SANITIZE_STRING);
        $amount = filter_input(INPUT_POST, 'amount', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $paymentMethod = filter_input(INPUT_POST, 'payment_method', FILTER_SANITIZE_STRING);

        if ($this->financeModel->isDateInLockedPeriod((int) $entityId, $date)) {
            echo json_encode(['status' => 'error', 'message' => 'This business period has been locked and approved by the Studio Owner.']);
            return;
        }

        if ($this->financeModel->addIncome($entityId, $date, $clientBookingId, $serviceType, $amount, $paymentMethod)) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to add income']);
        }
    }

    public function addOpex() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        header('Content-Type: application/json');
        $entityId = filter_input(INPUT_POST, 'entity_id', FILTER_SANITIZE_NUMBER_INT);
        $date = filter_input(INPUT_POST, 'date', FILTER_SANITIZE_STRING);
        $expenseCategory = filter_input(INPUT_POST, 'expense_category', FILTER_SANITIZE_STRING);
        $description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_STRING);
        $amount = filter_input(INPUT_POST, 'amount', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $frequency = filter_input(INPUT_POST, 'frequency', FILTER_SANITIZE_STRING) ?: 'Monthly';

        if ($this->financeModel->isDateInLockedPeriod((int) $entityId, $date)) {
            echo json_encode(['status' => 'error', 'message' => 'This business period has been locked and approved by the Studio Owner.']);
            return;
        }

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
        $category = filter_input(INPUT_POST, 'category', FILTER_SANITIZE_STRING) ?: 'Equipment';

        // Fetch the current global recovery period, default to 12
        $recoveryPeriodMonths = $this->financeModel->getCurrentCapexRecoveryPeriod($entityId);

        if ($this->financeModel->addCapex($entityId, $itemName, $cost, $purchaseDate, $recoveryPeriodMonths, $category)) {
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

    public function addLiability() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $entityId = filter_input(INPUT_POST, 'entity_id', FILTER_SANITIZE_NUMBER_INT);
        $category = filter_input(INPUT_POST, 'category', FILTER_SANITIZE_STRING);
        $type = filter_input(INPUT_POST, 'type', FILTER_SANITIZE_STRING);
        $description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_STRING);
        $amount = filter_input(INPUT_POST, 'amount', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $dateIncurred = filter_input(INPUT_POST, 'date_incurred', FILTER_SANITIZE_STRING);

        if ($this->financeModel->addLiability($entityId, $category, $type, $description, $amount, $dateIncurred)) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to add liability']);
        }
    }

    public function getBuildingsImprovementsAudit() {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        $entityId = filter_input(INPUT_GET, 'entity_id', FILTER_SANITIZE_NUMBER_INT);
        $data = $this->financeModel->getBuildingsImprovementsAudit($entityId);
        $total = array_sum(array_column($data, 'cost'));
        echo json_encode(['status' => 'success', 'data' => $data, 'total' => $total]);
    }

    public function getEquipmentAudit() {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        $entityId = filter_input(INPUT_GET, 'entity_id', FILTER_SANITIZE_NUMBER_INT);
        $data = $this->financeModel->getEquipmentAudit($entityId);
        $total = array_sum(array_column($data, 'cost'));
        echo json_encode(['status' => 'success', 'data' => $data, 'total' => $total]);
    }

    public function getAccountsReceivableAudit() {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        $entityId = filter_input(INPUT_GET, 'entity_id', FILTER_SANITIZE_NUMBER_INT);
        $data = $this->financeModel->getAccountsReceivableAudit($entityId);
        $total = array_sum(array_column($data, 'balance'));
        echo json_encode(['status' => 'success', 'data' => $data, 'total' => $total]);
    }

    public function addAssetAdjustment() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $entityId = filter_input(INPUT_POST, 'entity_id', FILTER_SANITIZE_NUMBER_INT);
        $type = filter_input(INPUT_POST, 'type', FILTER_SANITIZE_STRING);
        $description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_STRING);
        $amount = filter_input(INPUT_POST, 'amount', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $date = filter_input(INPUT_POST, 'date', FILTER_SANITIZE_STRING);

        if ($this->financeModel->addAssetAdjustment($entityId, $type, $description, $amount, $date)) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to add asset adjustment']);
        }
    }

    public function collectBalance() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $entityId = filter_input(INPUT_POST, 'entity_id', FILTER_SANITIZE_NUMBER_INT);
        $bookingId = filter_input(INPUT_POST, 'booking_id', FILTER_SANITIZE_NUMBER_INT);
        $amount = filter_input(INPUT_POST, 'amount', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $clientName = filter_input(INPUT_POST, 'client_name', FILTER_SANITIZE_STRING);
        $packageName = filter_input(INPUT_POST, 'package_name', FILTER_SANITIZE_STRING);

        $result = $this->financeModel->collectBookingBalance($entityId, $bookingId, $amount, $clientName, $packageName);
        echo json_encode($result);
    }

    public function generateIncomeStatement() {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        $entityId = (int) filter_input(INPUT_POST, 'entity_id', FILTER_SANITIZE_NUMBER_INT);
        $periodType = filter_input(INPUT_POST, 'period_type', FILTER_SANITIZE_STRING) ?: 'this_month';
        $customStart = filter_input(INPUT_POST, 'start_date', FILTER_SANITIZE_STRING);
        $customEnd = filter_input(INPUT_POST, 'end_date', FILTER_SANITIZE_STRING);

        $period = $this->financeModel->resolveStatementPeriod($periodType, $customStart, $customEnd);
        $statement = $this->financeModel->buildIncomeStatement(
            $entityId,
            $period['period_start'],
            $period['period_end']
        );

        // Check if there was a rejected statement for this period
        $latestRejected = $this->financeModel->getLatestRejectedStatement($entityId, $period['period_start'], $period['period_end']);
        $status = 'Generated';
        $comments = null;
        if ($latestRejected) {
            $status = 'Revised';
            $comments = $latestRejected['manager_comments'];
        }

        // Save generated statement to archive
        $statementId = $this->financeModel->saveStatementLog($entityId, $statement, $status, $comments);
        
        $statement['statement_id'] = $statementId;
        $statement['status'] = $status;
        $statement['manager_comments'] = $comments;

        echo json_encode(['status' => 'success', 'data' => $statement]);
    }

    public function submitStatementReview() {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (empty($_SESSION['is_studio_owner'])) {
            echo json_encode(['status' => 'error', 'message' => 'Only the Studio Owner can approve or reject statements.']);
            return;
        }

        $entityId = (int) filter_input(INPUT_POST, 'entity_id', FILTER_SANITIZE_NUMBER_INT);
        $action = filter_input(INPUT_POST, 'action', FILTER_SANITIZE_STRING);
        $comments = filter_input(INPUT_POST, 'manager_comments', FILTER_SANITIZE_STRING);
        $periodStart = filter_input(INPUT_POST, 'period_start', FILTER_SANITIZE_STRING);
        $periodEnd = filter_input(INPUT_POST, 'period_end', FILTER_SANITIZE_STRING);

        if (!in_array($action, ['Approved', 'Rejected'], true)) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid review action.']);
            return;
        }

        $statement = $this->financeModel->buildIncomeStatement($entityId, $periodStart, $periodEnd);
        $statementId = $this->financeModel->saveStatementLog($entityId, $statement, $action, $comments);

        echo json_encode([
            'status' => 'success',
            'statement_id' => $statementId,
            'message' => $action === 'Approved'
                ? 'Statement approved and period locked.'
                : 'Statement rejected — ledger edits remain open for corrections.',
        ]);
    }

    public function getStatementsArchive() {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        $entityId = (int) filter_input(INPUT_GET, 'entity_id', FILTER_SANITIZE_NUMBER_INT);
        $page = max(1, (int) (filter_input(INPUT_GET, 'page', FILTER_SANITIZE_NUMBER_INT) ?: 1));
        $search = trim(filter_input(INPUT_GET, 'search', FILTER_SANITIZE_STRING) ?: '');

        $archive = $this->financeModel->getStatementsArchive($entityId, $page, 10, $search);
        echo json_encode(['status' => 'success', 'data' => $archive]);
    }

    public function resolveStatement() {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        $entityId = (int) filter_input(INPUT_POST, 'entity_id', FILTER_SANITIZE_NUMBER_INT);
        $statementId = (int) filter_input(INPUT_POST, 'statement_id', FILTER_SANITIZE_NUMBER_INT);

        if ($this->financeModel->resolveStatement($statementId, $entityId)) {
            echo json_encode(['status' => 'success', 'message' => 'Statement marked as Resolved.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to resolve statement.']);
        }
    }

    public function getStatementDetail() {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        $entityId = (int) filter_input(INPUT_GET, 'entity_id', FILTER_SANITIZE_NUMBER_INT);
        $statementId = (int) filter_input(INPUT_GET, 'statement_id', FILTER_SANITIZE_NUMBER_INT);
        $row = $this->financeModel->getStatementById($statementId, $entityId);

        if (!$row) {
            echo json_encode(['status' => 'error', 'message' => 'Statement not found.']);
            return;
        }

        echo json_encode(['status' => 'success', 'data' => $row]);
    }

    public function getLockedPeriods() {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        $entityId = (int) filter_input(INPUT_GET, 'entity_id', FILTER_SANITIZE_NUMBER_INT);
        $periods = $this->financeModel->getLockedPeriods($entityId);
        echo json_encode(['status' => 'success', 'data' => $periods]);
    }

    public function updateBalanceSheetItem() {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        $entityId = (int) filter_input(INPUT_POST, 'entity_id', FILTER_SANITIZE_NUMBER_INT);
        $type = filter_input(INPUT_POST, 'type', FILTER_SANITIZE_STRING);
        $id = (int) filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
        $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
        $balance = (float) filter_input(INPUT_POST, 'balance', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

        $result = $this->financeModel->updateBalanceSheetItem($entityId, $type, $id, $name, $balance);
        if ($result) {
            $newBS = $this->financeModel->getBalanceSheet($entityId);
            $dashboardMetrics = $this->financeModel->getDashboardMetrics($entityId);
            echo json_encode([
                'status' => 'success',
                'balanceSheet' => $newBS,
                'dashboardMetrics' => $dashboardMetrics
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update balance sheet item.']);
        }
    }
}

