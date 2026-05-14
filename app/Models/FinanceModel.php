<?php

namespace App\Models;

use PDO;

class FinanceModel {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function addIncome($entityId, $date, $clientBookingId, $serviceType, $amount, $paymentMethod) {
        $stmt = $this->db->prepare("INSERT INTO finance_income (entity_id, date, client_booking_id, service_type, amount, payment_method) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$entityId, $date, $clientBookingId, $serviceType, $amount, $paymentMethod]);
    }

    public function addOpex($entityId, $date, $expenseCategory, $description, $amount, $frequency = 'Monthly') {
        $stmt = $this->db->prepare("INSERT INTO studio_opex (entity_id, date, expense_category, description, amount, frequency) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$entityId, $date, $expenseCategory, $description, $amount, $frequency]);
    }

    public function addCapex($entityId, $itemName, $cost, $purchaseDate, $recoveryPeriodMonths) {
        try {
            $this->db->beginTransaction();
            $stmt = $this->db->prepare("INSERT INTO finance_capex (entity_id, item_name, cost, purchase_date, recovery_period_months) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$entityId, $itemName, $cost, $purchaseDate, $recoveryPeriodMonths]);
            
            // Deduct from investment balance
            $stmtUpdate = $this->db->prepare("UPDATE entities SET current_investment_balance = current_investment_balance - ? WHERE id = ?");
            $stmtUpdate->execute([$cost, $entityId]);
            
            $this->db->commit();
            return true;
        } catch (\Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function addInvestment($entityId, $initialCapital, $source, $dateAdded) {
        try {
            $this->db->beginTransaction();
            $stmt = $this->db->prepare("INSERT INTO studio_investment (entity_id, initial_capital, source, date_added) VALUES (?, ?, ?, ?)");
            $stmt->execute([$entityId, $initialCapital, $source, $dateAdded]);
            
            // Add to investment balance
            $stmtUpdate = $this->db->prepare("UPDATE entities SET current_investment_balance = current_investment_balance + ?, initial_investment = initial_investment + ? WHERE id = ?");
            $stmtUpdate->execute([$initialCapital, $initialCapital, $entityId]);
            
            $this->db->commit();
            return true;
        } catch (\Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function placeSupplierOrder($studioId, $supplierId, $itemName, $amount) {
        try {
            $this->db->beginTransaction();

            // Gatekeeper Check
            $stmtCheck = $this->db->prepare("SELECT current_investment_balance FROM entities WHERE id = ? FOR UPDATE");
            $stmtCheck->execute([$studioId]);
            $balance = (float) $stmtCheck->fetchColumn();

            if ($balance < $amount) {
                $this->db->rollBack();
                return ['status' => 'error', 'message' => 'Budget Exceeded: Insufficient investment balance.'];
            }

            // Deduct balance
            $stmtDeduct = $this->db->prepare("UPDATE entities SET current_investment_balance = current_investment_balance - ? WHERE id = ?");
            $stmtDeduct->execute([$amount, $studioId]);

            // Create Order
            $stmtOrder = $this->db->prepare("INSERT INTO supplier_orders (studio_id, supplier_id, item_name, amount) VALUES (?, ?, ?, ?)");
            $stmtOrder->execute([$studioId, $supplierId, $itemName, $amount]);

            // Move to CAPEX automatically
            // We now insert into finance_capex
            $date = date('Y-m-d');
            $stmtCapex = $this->db->prepare("
                INSERT INTO finance_capex (entity_id, item_name, cost, purchase_date, recovery_period_months) 
                VALUES (?, ?, ?, ?, 12)
            ");
            $stmtCapex->execute([$studioId, $itemName, $amount, $date]);

            $this->db->commit();
            return ['status' => 'success'];
        } catch (\Exception $e) {
            $this->db->rollBack();
            return ['status' => 'error', 'message' => 'Database error during ordering.'];
        }
    }

    public function getSummary($entityId) {
        $summary = ['Investment' => 0, 'CAPEX' => 0, 'OPEX' => 0, 'Income' => 0];

        $stmt = $this->db->prepare("SELECT SUM(amount) FROM finance_income WHERE entity_id = ?");
        $stmt->execute([$entityId]);
        $summary['Income'] = (float)$stmt->fetchColumn();

        $stmt = $this->db->prepare("SELECT SUM(amount) FROM studio_opex WHERE entity_id = ?");
        $stmt->execute([$entityId]);
        $summary['OPEX'] = (float)$stmt->fetchColumn();

        $stmt = $this->db->prepare("SELECT SUM(cost) FROM studio_capex WHERE entity_id = ?");
        $stmt->execute([$entityId]);
        $summary['CAPEX'] = (float)$stmt->fetchColumn();

        $stmt = $this->db->prepare("SELECT SUM(initial_capital) FROM studio_investment WHERE entity_id = ?");
        $stmt->execute([$entityId]);
        $summary['Investment'] = (float)$stmt->fetchColumn();
        
        // Calculate Net Profit: Income - (OPEX + CAPEX)
        $summary['Net_Profit'] = $summary['Income'] - ($summary['OPEX'] + $summary['CAPEX']);
        
        return $summary;
    }

    public function getCurrentCapexRecoveryPeriod($entityId) {
        // Read from studio_capex — the table the finance view actually uses
        $stmt = $this->db->prepare("SELECT COALESCE(MAX(recovery_period_months), 12) FROM studio_capex WHERE entity_id = ?");
        $stmt->execute([$entityId]);
        $val = $stmt->fetchColumn();
        return $val ? (int)$val : 12;
    }

    public function updateCapexRecovery($entityId, $recoveryPeriodMonths) {
        try {
            // Update studio_capex (the table the finance view reads from) and recalculate monthly ROI
            $stmt = $this->db->prepare("
                UPDATE studio_capex 
                SET recovery_period_months = ?,
                    monthly_roi_requirement = ROUND(cost / ?, 2),
                    updated_at = CURRENT_TIMESTAMP
                WHERE entity_id = ?
            ");
            return $stmt->execute([$recoveryPeriodMonths, $recoveryPeriodMonths, $entityId]);
        } catch (\Exception $e) {
            error_log("updateCapexRecovery error: " . $e->getMessage());
            return false;
        }
    }

    public function getPaymentCredentials($entityId) {
        // Get credentials from the studio owner or entity owner
        $stmt = $this->db->prepare("
            SELECT pc.* FROM payment_credentials pc
            JOIN entities e ON pc.user_id = e.owner_id
            WHERE e.id = ? 
            ORDER BY pc.created_at DESC
        ");
        $stmt->execute([$entityId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
