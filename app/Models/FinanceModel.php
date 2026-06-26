<?php

namespace App\Models;

use PDO;

class FinanceModel
{
    private $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function addIncome($entityId, $date, $clientBookingId, $serviceType, $amount, $paymentMethod)
    {
        $stmt = $this->db->prepare("INSERT INTO finance_income (entity_id, date, client_booking_id, service_type, amount, payment_method) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$entityId, $date, $clientBookingId, $serviceType, $amount, $paymentMethod]);
    }

    public function addOpex($entityId, $date, $expenseCategory, $description, $amount, $frequency = 'Monthly')
    {
        $stmt = $this->db->prepare("INSERT INTO studio_opex (entity_id, date, expense_category, description, amount, frequency) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$entityId, $date, $expenseCategory, $description, $amount, $frequency]);
    }

    public function addCapex($entityId, $itemName, $cost, $purchaseDate, $recoveryPeriodMonths, $category = 'Equipment')
    {
        try {
            $this->db->beginTransaction();
            $stmt = $this->db->prepare("INSERT INTO studio_capex (entity_id, asset_name, cost, purchase_date, recovery_period_months, category) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$entityId, $itemName, $cost, $purchaseDate, $recoveryPeriodMonths, $category]);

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

    public function addInvestment($entityId, $initialCapital, $source, $dateAdded)
    {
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

    public function placeSupplierOrder($studioId, $supplierId, $itemName, $amount)
    {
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
            // We now insert into studio_capex
            $date = date('Y-m-d');
            $stmtCapex = $this->db->prepare("
                INSERT INTO studio_capex (entity_id, asset_name, cost, purchase_date, recovery_period_months, category) 
                VALUES (?, ?, ?, ?, 12, 'Equipment')
            ");
            $stmtCapex->execute([$studioId, $itemName, $amount, $date]);

            $this->db->commit();
            return ['status' => 'success'];
        } catch (\Exception $e) {
            $this->db->rollBack();
            return ['status' => 'error', 'message' => 'Database error during ordering.'];
        }
    }

    public function getSummary($entityId)
    {
        $summary = ['Investment' => 0, 'CAPEX' => 0, 'OPEX' => 0, 'Income' => 0];

        $stmt = $this->db->prepare("SELECT SUM(amount) FROM finance_income WHERE entity_id = ?");
        $stmt->execute([$entityId]);
        $summary['Income'] = (float) $stmt->fetchColumn();

        // Calculate dynamic OPEX
        $stmtMin = $this->db->prepare("SELECT MIN(date) FROM studio_opex WHERE entity_id = ?");
        $stmtMin->execute([$entityId]);
        $minDate = $stmtMin->fetchColumn();
        if ($minDate) {
            $opexData = $this->calculateOpexForPeriod((int)$entityId, $minDate, date('Y-m-d'));
            $summary['OPEX'] = $opexData['total_opex'];
        } else {
            $summary['OPEX'] = 0.0;
        }

        $stmt = $this->db->prepare("SELECT SUM(cost) FROM studio_capex WHERE entity_id = ?");
        $stmt->execute([$entityId]);
        $summary['CAPEX'] = (float) $stmt->fetchColumn();

        $stmt = $this->db->prepare("SELECT SUM(initial_capital) FROM studio_investment WHERE entity_id = ?");
        $stmt->execute([$entityId]);
        $summary['Investment'] = (float) $stmt->fetchColumn();

        // Calculate Net Profit: Income - (OPEX + CAPEX)
        $summary['Net_Profit'] = $summary['Income'] - ($summary['OPEX'] + $summary['CAPEX']);

        return $summary;
    }

    /**
     * Dashboard analytics wired to Income ledger, OPEX, CAPEX Section B, and booking revenue pipelines.
     */
    public function getDashboardMetrics($entityId)
    {
        $metrics = [
            'current_month_gross_income' => 0.0,
            'current_month_opex' => 0.0,
            'take_home_profit' => 0.0,
            'total_investment' => 0.0,
            'section_b_capex_spent' => 0.0,
            'investment_balance' => 0.0,
            'total_booking_revenue' => 0.0,
            'total_opex' => 0.0,
            'monthly_depreciation_estimate' => 0.0,
        ];

        // Card 1 — Gross monthly income (Cash Transactions Ledger, current month via created_at)
        $stmt = $this->db->prepare("
            SELECT COALESCE(SUM(amount), 0) FROM finance_income
            WHERE entity_id = ?
              AND MONTH(created_at) = MONTH(CURRENT_DATE())
              AND YEAR(created_at) = YEAR(CURRENT_DATE())
        ");
        $stmt->execute([$entityId]);
        $metrics['current_month_gross_income'] = (float) $stmt->fetchColumn();

        // Card 1 — Current month OPEX (standalone OPEX module using new frequency engine)
        $currentMonthOpexData = $this->calculateOpexForPeriod((int)$entityId, date('Y-m-01'), date('Y-m-t'));
        $metrics['current_month_opex'] = $currentMonthOpexData['total_opex'];

        $metrics['take_home_profit'] = $metrics['current_month_gross_income'] - $metrics['current_month_opex'];

        // Card 2 — Initial injected capital
        $stmt = $this->db->prepare("SELECT COALESCE(SUM(initial_capital), 0) FROM studio_investment WHERE entity_id = ?");
        $stmt->execute([$entityId]);
        $metrics['total_investment'] = (float) $stmt->fetchColumn();

        // Card 2 — Section B spent: infrastructure (Buildings) + gear registry + direct equipment CAPEX
        $stmt = $this->db->prepare("
            SELECT COALESCE(SUM(cost), 0) FROM studio_capex
            WHERE entity_id = ? AND category IN ('Buildings and Improvements', 'Equipment')
        ");
        $stmt->execute([$entityId]);
        $sectionBCapex = (float) $stmt->fetchColumn();

        $gearRegistrySpent = 0.0;
        try {
            $stmt = $this->db->prepare("
                SELECT COALESCE(SUM(purchase_price_vat_inc * stock_level), 0)
                FROM studio_inventory
                WHERE studio_id = ? AND category IN ('Camera Bodies', 'Lenses', 'Flashes & Lighting', 'Light Modifiers')
            ");
            $stmt->execute([$entityId]);
            $gearRegistrySpent = (float) $stmt->fetchColumn();
        } catch (\Exception $e) {
            $gearRegistrySpent = 0.0;
        }

        $metrics['section_b_capex_spent'] = $sectionBCapex + $gearRegistrySpent;
        $metrics['investment_balance'] = $metrics['total_investment'] - $metrics['section_b_capex_spent'];

        // Card 3 — Lifetime Cash Transactions Ledger total
        $stmt = $this->db->prepare("SELECT COALESCE(SUM(amount), 0) FROM finance_income WHERE entity_id = ?");
        $stmt->execute([$entityId]);
        $metrics['total_booking_revenue'] = (float) $stmt->fetchColumn();

        // Card 4 — All-time OPEX module total (synced to current month's opex total)
        $metrics['total_opex'] = $currentMonthOpexData['total_opex'];

        // Break-even simulator — monthly depreciation estimate from depreciable CAPEX assets
        $stmt = $this->db->prepare("
            SELECT COALESCE(SUM(cost / GREATEST(recovery_period_months, 1)), 0)
            FROM studio_capex
            WHERE entity_id = ? AND category NOT IN ('Land / Studio Real Estate', 'Intangible Assets')
        ");
        $stmt->execute([$entityId]);
        $metrics['monthly_depreciation_estimate'] = round((float) $stmt->fetchColumn(), 2);

        return $metrics;
    }

    public function getCurrentCapexRecoveryPeriod($entityId)
    {
        // Read from studio_capex — the table the finance view actually uses
        $stmt = $this->db->prepare("SELECT COALESCE(MAX(recovery_period_months), 12) FROM studio_capex WHERE entity_id = ?");
        $stmt->execute([$entityId]);
        $val = $stmt->fetchColumn();
        return $val ? (int) $val : 12;
    }

    public function updateCapexRecovery($entityId, $recoveryPeriodMonths)
    {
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

    public function getPaymentCredentials($entityId)
    {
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

    /**
     * Calculate complete Balance Sheet for an entity
     * Returns structured array with Assets, Liabilities, and Equity
     */
    public function getBalanceSheet($entityId)
    {
        try {
            $balanceSheet = [
                'assets' => [
                    'current_assets' => [
                        'cash_and_equivalents' => 0,
                        'cash_and_equivalents_details' => [],
                        'accounts_receivable' => 0,
                        'accounts_receivable_details' => [],
                        'inventory' => 0,
                        'inventory_details' => [],
                        'total_current_assets' => 0
                    ],
                    'property_equipment' => [
                        'land_real_estate' => 0,
                        'land_real_estate_details' => [],
                        'buildings_improvements' => 0,
                        'buildings_improvements_details' => [],
                        'equipment' => 0,
                        'equipment_capex_details' => [],
                        'equipment_inventory_details' => [],
                        'total_at_cost' => 0,
                        'accumulated_depreciation' => 0,
                        'net_property_equipment' => 0
                    ],
                    'other_assets' => [
                        'intangible_assets' => 0,
                        'intangible_assets_details' => [],
                        'total_other_assets' => 0
                    ],
                    'total_assets' => 0
                ],
                'liabilities_equity' => [
                    'current_liabilities' => [
                        'accounts_payable' => 0,
                        'accounts_payable_details' => [],
                        'accrued_expenses' => 0,
                        'accrued_expenses_details' => [],
                        'deferred_revenue' => 0,
                        'deferred_revenue_details' => [],
                        'out_of_pocket_debt' => 0,
                        'out_of_pocket_debt_details' => [],
                        'total_current_liabilities' => 0
                    ],
                    'long_term_liabilities' => [
                        'structural_loans' => 0,
                        'structural_loans_details' => [],
                        'notes_payable' => 0,
                        'notes_payable_details' => [],
                        'total_long_term_liabilities' => 0
                    ],
                    'shareholders_equity' => [
                        'paid_in_capital' => 0,
                        'paid_in_capital_details' => [],
                        'retained_earnings' => 0,
                        'retained_earnings_details' => [],
                        'total_shareholders_equity' => 0
                    ],
                    'total_liabilities_equity' => 0
                ],
                'validation' => [
                    'assets_equal_liabilities_equity' => false,
                    'difference' => 0
                ]
            ];

            // --- FETCH DATA FOR SYNTHETIC BALANCING ---
            $stmt = $this->db->prepare("SELECT COALESCE(SUM(initial_capital), 0) FROM studio_investment WHERE entity_id = ?");
            $stmt->execute([$entityId]);
            $totalInvestment = (float) $stmt->fetchColumn();

            $stmt = $this->db->prepare("SELECT COALESCE(SUM(amount), 0) FROM finance_income WHERE entity_id = ?");
            $stmt->execute([$entityId]);
            $totalIncome = (float) $stmt->fetchColumn();

            // Calculate dynamic OPEX for all time (retained earnings)
            $stmtMin = $this->db->prepare("SELECT MIN(date) FROM studio_opex WHERE entity_id = ?");
            $stmtMin->execute([$entityId]);
            $minDate = $stmtMin->fetchColumn();
            if ($minDate) {
                $opexData = $this->calculateOpexForPeriod((int)$entityId, $minDate, date('Y-m-d'));
                $totalOpexAllTime = $opexData['total_opex'];
            } else {
                $totalOpexAllTime = 0.0;
            }

            $stmt = $this->db->prepare("SELECT COALESCE(SUM(cost), 0) FROM studio_capex WHERE entity_id = ?");
            $stmt->execute([$entityId]);
            $totalCapex = (float) $stmt->fetchColumn();

            // --- CASH & CASH EQUIVALENTS DETAILS ---
            $stmt = $this->db->prepare("SELECT id, account_name AS name, balance FROM studio_cash_accounts WHERE entity_id = ?");
            $stmt->execute([$entityId]);
            $cashDetails = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $balanceSheet['assets']['current_assets']['cash_and_equivalents_details'] = $cashDetails;
            $cashSum = array_sum(array_column($cashDetails, 'balance'));
            $balanceSheet['assets']['current_assets']['cash_and_equivalents'] = $cashSum;

            // --- ACCOUNTS RECEIVABLE ---
            try {
                $stmt = $this->db->prepare("
                    SELECT cb.id, cb.client_name, COALESCE(sp.name, 'Custom Package') AS service, 
                           cb.package_id, COALESCE(sp.price, 0) AS package_price, cb.reservation_fee,
                           CASE WHEN cb.package_id IS NULL THEN COALESCE(cb.reservation_fee, 0) ELSE (COALESCE(sp.price, 0) - COALESCE(cb.reservation_fee, 0)) END AS balance 
                    FROM client_bookings cb
                    LEFT JOIN studio_packages sp ON cb.package_id = sp.id
                    WHERE cb.studio_id = ? AND cb.status NOT IN ('COMPLETED', 'CANCELLED') AND cb.payment_status != 'Full Payment'
                    ORDER BY cb.created_at ASC
                ");
                $stmt->execute([$entityId]);
                $arDetails = $stmt->fetchAll(PDO::FETCH_ASSOC);
                $balanceSheet['assets']['current_assets']['accounts_receivable_details'] = $arDetails;
                $balanceSheet['assets']['current_assets']['accounts_receivable'] = max(0.00, array_sum(array_column($arDetails, 'balance')));
            } catch (\Exception $e) {
                $balanceSheet['assets']['current_assets']['accounts_receivable'] = 0;
            }

            // --- INVENTORY ---
            try {
                $stmt = $this->db->prepare("
                    SELECT id, name, (purchase_price_vat_inc * stock_level) AS balance, stock_level, purchase_price_vat_inc
                    FROM studio_inventory 
                    WHERE studio_id = ? AND category NOT IN ('Camera Bodies', 'Lenses', 'Flashes & Lighting', 'Light Modifiers')
                    ORDER BY created_at DESC
                ");
                $stmt->execute([$entityId]);
                $invDetails = $stmt->fetchAll(PDO::FETCH_ASSOC);
                $balanceSheet['assets']['current_assets']['inventory_details'] = $invDetails;
                $balanceSheet['assets']['current_assets']['inventory'] = array_sum(array_column($invDetails, 'balance'));
            } catch (\Exception $e) {
                $balanceSheet['assets']['current_assets']['inventory'] = 0;
            }

            // --- PROPERTY & EQUIPMENT ---
            $stmt = $this->db->prepare("
                SELECT id, category, asset_name, cost, purchase_date, recovery_period_months
                FROM studio_capex 
                WHERE entity_id = ?
            ");
            $stmt->execute([$entityId]);
            $capexRecords = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $curYear = (int) date('Y');
            $curMonth = (int) date('m');
            $totalAccumulatedDepreciation = 0;
            $buildingsDetails = [];
            $landDetails = [];
            $equipmentCapexDetails = [];

            foreach ($capexRecords as $cap) {
                $category = $cap['category'] ?? 'Equipment';
                $cost = (float) $cap['cost'];

                if ($category === 'Land / Studio Real Estate') {
                    $balanceSheet['assets']['property_equipment']['land_real_estate'] += $cost;
                    $landDetails[] = [
                        'id' => $cap['id'],
                        'name' => $cap['asset_name'] ?? 'Land/Real Estate',
                        'balance' => $cost
                    ];
                } elseif ($category === 'Buildings and Improvements') {
                    $balanceSheet['assets']['property_equipment']['buildings_improvements'] += $cost;
                    $buildingsDetails[] = [
                        'id' => $cap['id'],
                        'name' => $cap['asset_name'] ?? ('Renovation #' . $cap['id']),
                        'balance' => $cost
                    ];
                } elseif ($category === 'Equipment') {
                    $balanceSheet['assets']['property_equipment']['equipment'] += $cost;
                    $equipmentCapexDetails[] = [
                        'id' => $cap['id'],
                        'name' => $cap['asset_name'] ?? ('Equipment #' . $cap['id']),
                        'balance' => $cost
                    ];
                }

                if ($category !== 'Land / Studio Real Estate') {
                    $purchYear = (int) date('Y', strtotime($cap['purchase_date']));
                    $purchMonth = (int) date('m', strtotime($cap['purchase_date']));
                    $elapsedMonths = ($curYear - $purchYear) * 12 + ($curMonth - $purchMonth);
                    if ($elapsedMonths < 0)
                         $elapsedMonths = 0;

                    $recMonths = (int) ($cap['recovery_period_months'] ?: 12);
                    if ($recMonths > 0) {
                        $depValue = $cost * (min($elapsedMonths, $recMonths) / $recMonths);
                        $totalAccumulatedDepreciation += round($depValue, 2);
                    }
                }
            }

            $balanceSheet['assets']['property_equipment']['land_real_estate_details'] = $landDetails;
            $balanceSheet['assets']['property_equipment']['buildings_improvements_details'] = $buildingsDetails;
            $balanceSheet['assets']['property_equipment']['equipment_capex_details'] = $equipmentCapexDetails;

            // Bind equipment value directly to studio_inventory Operational Hardware sum
            try {
                $stmt = $this->db->prepare("
                    SELECT id, name, (purchase_price_vat_inc * stock_level) AS balance
                    FROM studio_inventory
                    WHERE studio_id = ? AND category IN ('Camera Bodies', 'Lenses', 'Flashes & Lighting', 'Light Modifiers')
                    ORDER BY purchase_date ASC, id ASC
                ");
                $stmt->execute([$entityId]);
                $equipmentInventoryDetails = $stmt->fetchAll(PDO::FETCH_ASSOC);
                $balanceSheet['assets']['property_equipment']['equipment_inventory_details'] = $equipmentInventoryDetails;
                $balanceSheet['assets']['property_equipment']['equipment'] = array_sum(array_column($equipmentInventoryDetails, 'balance'));
            } catch (\Exception $e) {
                $balanceSheet['assets']['property_equipment']['equipment_inventory_details'] = [];
                $balanceSheet['assets']['property_equipment']['equipment'] = 0;
            }

            // Total equipment includes both capex equipment and inventory equipment
            $totalEqCapex = array_sum(array_column($equipmentCapexDetails, 'balance'));
            $totalEqInv = $balanceSheet['assets']['property_equipment']['equipment'];
            $balanceSheet['assets']['property_equipment']['equipment'] = $totalEqCapex + $totalEqInv;

            $balanceSheet['assets']['property_equipment']['total_at_cost'] =
                $balanceSheet['assets']['property_equipment']['land_real_estate'] +
                $balanceSheet['assets']['property_equipment']['buildings_improvements'] +
                $balanceSheet['assets']['property_equipment']['equipment'];

            $balanceSheet['assets']['property_equipment']['accumulated_depreciation'] = $totalAccumulatedDepreciation;
            $balanceSheet['assets']['property_equipment']['net_property_equipment'] =
                $balanceSheet['assets']['property_equipment']['total_at_cost'] - $totalAccumulatedDepreciation;

            // --- OTHER ASSETS ---
            try {
                $stmt = $this->db->prepare("
                    SELECT id, asset_name AS name, cost AS balance
                    FROM studio_capex
                    WHERE entity_id = ? AND category = 'Intangible Assets'
                    ORDER BY purchase_date ASC, id ASC
                ");
                $stmt->execute([$entityId]);
                $intangibleDetails = $stmt->fetchAll(PDO::FETCH_ASSOC);
                $balanceSheet['assets']['other_assets']['intangible_assets_details'] = $intangibleDetails;
                $balanceSheet['assets']['other_assets']['intangible_assets'] = array_sum(array_column($intangibleDetails, 'balance'));
            } catch (\Exception $e) {
                $balanceSheet['assets']['other_assets']['intangible_assets_details'] = [];
                $balanceSheet['assets']['other_assets']['intangible_assets'] = 0;
            }
            $balanceSheet['assets']['other_assets']['total_other_assets'] = $balanceSheet['assets']['other_assets']['intangible_assets'];

            // --- LIABILITIES ---
            // Accounts Payable
            $batchOrdersDetails = [];
            try {
                $stmt = $this->db->prepare("
                    SELECT id, CONCAT('Pending Batch Order #', id) AS name, total_amount AS balance 
                    FROM batch_orders 
                    WHERE studio_id = ? AND status = 'pending'
                    ORDER BY order_date ASC
                ");
                $stmt->execute([$entityId]);
                $batchOrdersDetails = $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (\Exception $e) {}

            $manualApDetails = [];
            try {
                $stmt = $this->db->prepare("
                    SELECT id, description AS name, amount AS balance 
                    FROM studio_liabilities 
                    WHERE entity_id = ? AND type = 'Accounts Payable'
                    ORDER BY date_incurred ASC
                ");
                $stmt->execute([$entityId]);
                $manualApDetails = $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (\Exception $e) {}

            $balanceSheet['liabilities_equity']['current_liabilities']['accounts_payable_details'] = array_merge(
                array_map(function($x) { $x['row_type'] = 'batch_order'; return $x; }, $batchOrdersDetails),
                array_map(function($x) { $x['row_type'] = 'liability'; return $x; }, $manualApDetails)
            );
            $balanceSheet['liabilities_equity']['current_liabilities']['accounts_payable'] = 
                array_sum(array_column($batchOrdersDetails, 'balance')) + 
                array_sum(array_column($manualApDetails, 'balance'));

            // Sync Accrued Expenses with current month's dynamic opex!
            $stmtOpexRec = $this->db->prepare("SELECT id, description, amount, frequency FROM studio_opex WHERE entity_id = ? AND frequency != 'As Needed'");
            $stmtOpexRec->execute([$entityId]);
            $recurringConfigs = $stmtOpexRec->fetchAll(PDO::FETCH_ASSOC);
            
            $recurringOpexDetails = [];
            $curMonthNum = (int)date('m');
            $curYearNum = (int)date('Y');
            foreach ($recurringConfigs as $config) {
                $active = false;
                $freq = $config['frequency'];
                if ($freq === 'Monthly') {
                    $active = true;
                } elseif ($freq === 'Bimonthly') {
                    $active = ($curMonthNum % 2 === 0);
                } elseif ($freq === 'Quarterly') {
                    $active = in_array($curMonthNum, [3, 6, 9, 12]);
                } elseif ($freq === 'Semiannual') {
                    $active = in_array($curMonthNum, [6, 12]);
                } elseif ($freq === 'Annual') {
                    $active = ($curMonthNum === 12);
                } elseif ($freq === 'Biennial') {
                    $active = ($curMonthNum === 12 && $curYearNum % 2 === 0);
                }
                
                if ($active) {
                    $recurringOpexDetails[] = [
                        'id' => $config['id'],
                        'name' => $config['description'] . ' (' . $config['frequency'] . ')',
                        'balance' => (float)$config['amount'],
                        'row_type' => 'opex'
                    ];
                }
            }

            $manualAccruedDetails = [];
            try {
                $stmt = $this->db->prepare("
                    SELECT id, description AS name, amount AS balance 
                    FROM studio_liabilities 
                    WHERE entity_id = ? AND type = 'Accrued Expenses'
                    ORDER BY date_incurred ASC
                ");
                $stmt->execute([$entityId]);
                $manualAccruedDetails = $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (\Exception $e) {}

            $balanceSheet['liabilities_equity']['current_liabilities']['accrued_expenses_details'] = array_merge(
                $recurringOpexDetails,
                array_map(function($x) { $x['row_type'] = 'liability'; return $x; }, $manualAccruedDetails)
            );
            $balanceSheet['liabilities_equity']['current_liabilities']['accrued_expenses'] = 
                array_sum(array_column($recurringOpexDetails, 'balance')) + 
                array_sum(array_column($manualAccruedDetails, 'balance'));

            // Deferred Revenue
            $deferredRevenueDetails = [];
            try {
                $stmt = $this->db->prepare("
                    SELECT id, CONCAT(client_name, ' (Shoot: ', COALESCE(shoot_date, 'Not Set'), ')') AS name, reservation_fee AS balance 
                    FROM client_bookings 
                    WHERE studio_id = ? AND status IN ('INQUIRY', 'CONFIRMED') AND payment_status = 'paid' AND shoot_date > CURRENT_DATE()
                    ORDER BY shoot_date ASC
                ");
                $stmt->execute([$entityId]);
                $deferredRevenueDetails = $stmt->fetchAll(PDO::FETCH_ASSOC);
                $balanceSheet['liabilities_equity']['current_liabilities']['deferred_revenue_details'] = $deferredRevenueDetails;
                $balanceSheet['liabilities_equity']['current_liabilities']['deferred_revenue'] = array_sum(array_column($deferredRevenueDetails, 'balance'));
            } catch (\Exception $e) {
                $balanceSheet['liabilities_equity']['current_liabilities']['deferred_revenue_details'] = [];
                $balanceSheet['liabilities_equity']['current_liabilities']['deferred_revenue'] = 0;
            }

            // Out-of-pocket Operational Debt
            $outOfPocketDebtDetails = [];
            try {
                $stmt = $this->db->prepare("
                    SELECT id, description AS name, amount AS balance 
                    FROM studio_liabilities 
                    WHERE entity_id = ? AND type = 'Out-of-pocket Operational Debt'
                    ORDER BY date_incurred ASC
                ");
                $stmt->execute([$entityId]);
                $outOfPocketDebtDetails = $stmt->fetchAll(PDO::FETCH_ASSOC);
                $balanceSheet['liabilities_equity']['current_liabilities']['out_of_pocket_debt_details'] = $outOfPocketDebtDetails;
                $balanceSheet['liabilities_equity']['current_liabilities']['out_of_pocket_debt'] = array_sum(array_column($outOfPocketDebtDetails, 'balance'));
            } catch (\Exception $e) {
                $balanceSheet['liabilities_equity']['current_liabilities']['out_of_pocket_debt_details'] = [];
                $balanceSheet['liabilities_equity']['current_liabilities']['out_of_pocket_debt'] = 0;
            }

            // Long-Term Liabilities: Structural Loans & Notes Payable
            $structuralLoansDetails = [];
            try {
                $stmt = $this->db->prepare("
                    SELECT id, description AS name, amount AS balance 
                    FROM studio_liabilities 
                    WHERE entity_id = ? AND type = 'Structural Loan'
                    ORDER BY date_incurred ASC
                ");
                $stmt->execute([$entityId]);
                $structuralLoansDetails = $stmt->fetchAll(PDO::FETCH_ASSOC);
                $balanceSheet['liabilities_equity']['long_term_liabilities']['structural_loans_details'] = $structuralLoansDetails;
                $balanceSheet['liabilities_equity']['long_term_liabilities']['structural_loans'] = array_sum(array_column($structuralLoansDetails, 'balance'));
            } catch (\Exception $e) {
                $balanceSheet['liabilities_equity']['long_term_liabilities']['structural_loans_details'] = [];
                $balanceSheet['liabilities_equity']['long_term_liabilities']['structural_loans'] = 0;
            }

            $notesPayableDetails = [];
            try {
                $stmt = $this->db->prepare("
                    SELECT id, description AS name, amount AS balance 
                    FROM studio_liabilities 
                    WHERE entity_id = ? AND type = 'Notes Payable'
                    ORDER BY date_incurred ASC
                ");
                $stmt->execute([$entityId]);
                $notesPayableDetails = $stmt->fetchAll(PDO::FETCH_ASSOC);
                $balanceSheet['liabilities_equity']['long_term_liabilities']['notes_payable_details'] = $notesPayableDetails;
                $balanceSheet['liabilities_equity']['long_term_liabilities']['notes_payable'] = array_sum(array_column($notesPayableDetails, 'balance'));
            } catch (\Exception $e) {
                $balanceSheet['liabilities_equity']['long_term_liabilities']['notes_payable_details'] = [];
                $balanceSheet['liabilities_equity']['long_term_liabilities']['notes_payable'] = 0;
            }

            $balanceSheet['liabilities_equity']['current_liabilities']['total_current_liabilities'] =
                $balanceSheet['liabilities_equity']['current_liabilities']['accounts_payable'] +
                $balanceSheet['liabilities_equity']['current_liabilities']['accrued_expenses'] +
                $balanceSheet['liabilities_equity']['current_liabilities']['deferred_revenue'] +
                $balanceSheet['liabilities_equity']['current_liabilities']['out_of_pocket_debt'];

            $balanceSheet['liabilities_equity']['long_term_liabilities']['total_long_term_liabilities'] =
                $balanceSheet['liabilities_equity']['long_term_liabilities']['structural_loans'] +
                $balanceSheet['liabilities_equity']['long_term_liabilities']['notes_payable'];

            $totalLiabilities = $balanceSheet['liabilities_equity']['current_liabilities']['total_current_liabilities'] +
                $balanceSheet['liabilities_equity']['long_term_liabilities']['total_long_term_liabilities'];

            // --- SHAREHOLDERS' EQUITY ---
            // Retained Earnings = Total Income Sub-Tab Cash - (Total OPEX + Total Depreciation)
            $retainedEarnings = $totalIncome - ($totalOpexAllTime + $totalAccumulatedDepreciation);

            $paidInCapitalDetails = [];
            try {
                $stmt = $this->db->prepare("
                    SELECT id, source AS name, initial_capital AS balance 
                    FROM studio_investment 
                    WHERE entity_id = ? 
                    ORDER BY date_added ASC
                ");
                $stmt->execute([$entityId]);
                $paidInCapitalDetails = $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (\Exception $e) {}

            $balanceSheet['liabilities_equity']['shareholders_equity']['paid_in_capital_details'] = $paidInCapitalDetails;
            $balanceSheet['liabilities_equity']['shareholders_equity']['paid_in_capital'] = $totalInvestment;
            $balanceSheet['liabilities_equity']['shareholders_equity']['retained_earnings'] = $retainedEarnings;
            $balanceSheet['liabilities_equity']['shareholders_equity']['retained_earnings_details'] = [
                ['id' => 1, 'name' => 'All-Time Booking Revenue (Income Sub-Tab)', 'balance' => $totalIncome, 'read_only' => true],
                ['id' => 2, 'name' => 'Less: All-Time OPEX (Operating Expenses)', 'balance' => -$totalOpexAllTime, 'read_only' => true],
                ['id' => 3, 'name' => 'Less: Accumulated Depreciation', 'balance' => -$totalAccumulatedDepreciation, 'read_only' => true]
            ];
            
            $balanceSheet['liabilities_equity']['shareholders_equity']['total_shareholders_equity'] =
                $totalInvestment + $retainedEarnings;

            // Total Liabilities and Equity
            $balanceSheet['liabilities_equity']['total_liabilities_equity'] =
                $totalLiabilities + $balanceSheet['liabilities_equity']['shareholders_equity']['total_shareholders_equity'];

            $balanceSheet['assets']['current_assets']['total_current_assets'] =
                $balanceSheet['assets']['current_assets']['cash_and_equivalents'] +
                $balanceSheet['assets']['current_assets']['accounts_receivable'] +
                $balanceSheet['assets']['current_assets']['inventory'];

            // Total Assets
            $balanceSheet['assets']['total_assets'] =
                $balanceSheet['assets']['current_assets']['total_current_assets'] +
                $balanceSheet['assets']['property_equipment']['net_property_equipment'] +
                $balanceSheet['assets']['other_assets']['total_other_assets'];

            // --- ACCOUNTING EQUATION VALIDATION ---
            $difference = $balanceSheet['assets']['total_assets'] - $balanceSheet['liabilities_equity']['total_liabilities_equity'];
            $balanceSheet['validation']['difference'] = $difference;
            $balanceSheet['validation']['assets_equal_liabilities_equity'] = abs($difference) < 0.01;

            return $balanceSheet;
        } catch (\Exception $e) {
            error_log("Balance Sheet calculation error: " . $e->getMessage());
            return [
                'assets' => [
                    'current_assets' => [
                        'cash_and_equivalents' => 0,
                        'cash_and_equivalents_details' => [],
                        'accounts_receivable' => 0,
                        'accounts_receivable_details' => [],
                        'inventory' => 0,
                        'inventory_details' => [],
                        'total_current_assets' => 0
                    ],
                    'property_equipment' => [
                        'land_real_estate' => 0,
                        'land_real_estate_details' => [],
                        'buildings_improvements' => 0,
                        'buildings_improvements_details' => [],
                        'equipment' => 0,
                        'equipment_capex_details' => [],
                        'equipment_inventory_details' => [],
                        'total_at_cost' => 0,
                        'accumulated_depreciation' => 0,
                        'net_property_equipment' => 0
                    ],
                    'other_assets' => [
                        'intangible_assets' => 0,
                        'intangible_assets_details' => [],
                        'total_other_assets' => 0
                    ],
                    'total_assets' => 0
                ],
                'liabilities_equity' => [
                    'current_liabilities' => [
                        'accounts_payable' => 0,
                        'accounts_payable_details' => [],
                        'accrued_expenses' => 0,
                        'accrued_expenses_details' => [],
                        'deferred_revenue' => 0,
                        'deferred_revenue_details' => [],
                        'out_of_pocket_debt' => 0,
                        'out_of_pocket_debt_details' => [],
                        'total_current_liabilities' => 0
                    ],
                    'long_term_liabilities' => [
                        'structural_loans' => 0,
                        'structural_loans_details' => [],
                        'notes_payable' => 0,
                        'notes_payable_details' => [],
                        'total_long_term_liabilities' => 0
                    ],
                    'shareholders_equity' => [
                        'paid_in_capital' => 0,
                        'paid_in_capital_details' => [],
                        'retained_earnings' => 0,
                        'retained_earnings_details' => [],
                        'total_shareholders_equity' => 0
                    ],
                    'total_liabilities_equity' => 0
                ],
                'validation' => [
                    'assets_equal_liabilities_equity' => false,
                    'difference' => 0
                ]
            ];
        }
    }

    public function addLiability($entityId, $category, $type, $description, $amount, $dateIncurred)
    {
        $stmt = $this->db->prepare("
            INSERT INTO studio_liabilities (entity_id, category, type, description, amount, date_incurred) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([$entityId, $category, $type, $description, $amount, $dateIncurred]);
    }

    public function getBuildingsImprovementsAudit($entityId)
    {
        $stmt = $this->db->prepare("
            SELECT purchase_date AS date, asset_name AS description, cost 
            FROM studio_capex 
            WHERE entity_id = ? AND category = 'Buildings and Improvements'
            ORDER BY purchase_date ASC
        ");
        $stmt->execute([$entityId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getEquipmentAudit($entityId)
    {
        $stmt = $this->db->prepare("
            SELECT COALESCE(serial_number, '') AS serial, name, COALESCE(purchase_price_vat_inc, 0) AS cost 
            FROM studio_inventory 
            WHERE studio_id = ? AND category IN ('Camera Bodies', 'Lenses', 'Flashes & Lighting', 'Light Modifiers')
            ORDER BY purchase_date ASC, id ASC
        ");
        $stmt->execute([$entityId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAccountsReceivableAudit($entityId)
    {
        $stmt = $this->db->prepare("
            SELECT cb.client_name, COALESCE(sp.name, 'Custom Package') AS service, 
                   CASE WHEN cb.package_id IS NULL THEN COALESCE(cb.reservation_fee, 0) ELSE (COALESCE(sp.price, 0) - COALESCE(cb.reservation_fee, 0)) END AS balance 
            FROM client_bookings cb
            LEFT JOIN studio_packages sp ON cb.package_id = sp.id
            WHERE cb.studio_id = ? AND cb.status NOT IN ('COMPLETED', 'CANCELLED') AND cb.payment_status != 'Full Payment'
            ORDER BY cb.created_at ASC
        ");
        $stmt->execute([$entityId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addAssetAdjustment($entityId, $type, $description, $amount, $date)
    {
        if ($type === 'Cash Adjustment') {
            return $this->addIncome($entityId, $date, NULL, $description, $amount, 'Cash');
        } elseif ($type === 'Inventory Log') {
            $stmt = $this->db->prepare("
                INSERT INTO studio_inventory (studio_id, name, category, item_condition, stock_level, purchase_date, purchase_price_vat_inc, source) 
                VALUES (?, ?, 'Storage & Power', 'New', 1, ?, ?, 'Manual Entry')
            ");
            return $stmt->execute([$entityId, $description, $date, $amount]);
        } elseif ($type === 'Accounts Receivable Manual Override' || $type === 'Manual AR Override') {
            $stmt = $this->db->prepare("
                INSERT INTO client_bookings (studio_id, client_name, package_id, reservation_fee, status, payment_status, shoot_date) 
                VALUES (?, ?, NULL, 0, 'CONFIRMED', 'pending', ?)
            ");
            // Wait, reservation_fee is the paid amount, so manual AR override has 0 reservation_fee (unpaid) and package_price (Total contract value) is what defines AR.
            // Let's verify: client_bookings has reservation_fee and package_id. Since package_id is NULL, package_price is 0.
            // To make manual override work with the formula (package_price - reservation_fee), let's insert a package or use the price column?
            // Wait, client_bookings doesn't have package_price column. The price is pulled from studio_packages.
            // If package_id is NULL, the package_price is 0.
            // So if reservation_fee is 0, (package_price - reservation_fee) = 0 - 0 = 0!
            // Wait! In the original code, manual override was:
            // INSERT INTO client_bookings (studio_id, client_name, package_id, reservation_fee, status, payment_status, shoot_date) VALUES (?, ?, NULL, ?, 'CONFIRMED', 'pending', ?)
            // where reservation_fee was set to the override amount!
            // In their original code, Accounts Receivable was SUM(reservation_fee) from client_bookings where status in ('INQUIRY','CONFIRMED') and payment_status != 'paid'.
            // Because they used reservation_fee to store the outstanding balance for manual entries!
            // Let's check: in manual override, if package_id is NULL, how do we represent outstanding balance?
            // If we use (COALESCE(sp.price, 0) - COALESCE(cb.reservation_fee, 0)) for bookings with package, but for bookings without package (package_id IS NULL) we treat reservation_fee as the negative paid amount, or we can treat the booking as having a price equal to the reservation_fee and paid amount equal to 0?
            // Let's see: in client_bookings, reservation_fee was used as the amount.
            // Let's write the query for Accounts Receivable to handle both:
            // If package_id IS NULL: the outstanding balance is the reservation_fee (representing the total override amount, and paid is 0).
            // If package_id IS NOT NULL: the outstanding balance is (package_price - reservation_fee).
            // Let's verify this! This is incredibly smart!
            // Let's write this query:
            // SELECT COALESCE(SUM(CASE WHEN cb.package_id IS NULL THEN COALESCE(cb.reservation_fee, 0) ELSE COALESCE(sp.price, 0) - COALESCE(cb.reservation_fee, 0) END), 0)
            // This is absolutely perfect! It works for both standard packages and manual AR overrides!
            // Let's update this query in both getBalanceSheet and getAccountsReceivableAudit!
            return $stmt = $this->db->prepare("
                INSERT INTO client_bookings (studio_id, client_name, package_id, reservation_fee, status, payment_status, shoot_date) 
                VALUES (?, ?, NULL, ?, 'CONFIRMED', 'pending', ?)
            ")->execute([$entityId, $description, $amount, $date]);
        }
        return false;
    }

    public function collectBookingBalance($entityId, $bookingId, $amount, $clientName, $packageName)
    {
        try {
            $date = date('Y-m-d');
            if ($this->isDateInLockedPeriod((int) $entityId, $date)) {
                return ['status' => 'error', 'message' => 'This business period has been locked and approved by the Studio Owner.'];
            }

            $this->db->beginTransaction();

            $stmt = $this->db->prepare("SELECT * FROM client_bookings WHERE id = ? AND studio_id = ? FOR UPDATE");
            $stmt->execute([$bookingId, $entityId]);
            $booking = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$booking) {
                $this->db->rollBack();
                return ['status' => 'error', 'message' => 'Booking not found.'];
            }

            // Insert cash entry into finance_income
            $serviceType = $packageName . " - Balance Settlement";
            $stmtInc = $this->db->prepare("
                INSERT INTO finance_income (entity_id, date, client_booking_id, service_type, amount, payment_method) 
                VALUES (?, ?, ?, ?, ?, 'Cash')
            ");
            $stmtInc->execute([$entityId, $date, $bookingId, $serviceType, $amount]);

            // Update client_bookings payment status and reservation_fee
            $newReservationFee = (float) $booking['reservation_fee'] + $amount;

            // If this is a manual override, since package_id is NULL, to drop the remaining balance to 0 we should set reservation_fee to 0? Or set payment_status to 'Full Payment'?
            // In our CASE statement, if payment_status is 'Full Payment', it will be excluded from the AR sum!
            // So setting payment_status = 'Full Payment' is sufficient to drop the balance from AR.
            $stmtUpdate = $this->db->prepare("
                UPDATE client_bookings 
                SET reservation_fee = ?, payment_status = 'Full Payment', status = 'COMPLETED', updated_at = NOW() 
                WHERE id = ?
            ");
            $stmtUpdate->execute([$newReservationFee, $bookingId]);

            $this->db->commit();
            return ['status' => 'success'];
        } catch (\Exception $e) {
            $this->db->rollBack();
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    public function ensureFinancialStatementsTable(): void
    {
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS `financial_statements_log` (
                `statement_id` INT AUTO_INCREMENT PRIMARY KEY,
                `entity_id` INT NOT NULL,
                `reporting_period` VARCHAR(64) NOT NULL,
                `period_start` DATE NOT NULL,
                `period_end` DATE NOT NULL,
                `gross_revenue` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
                `total_opex` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
                `net_profit` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
                `revenue_breakdown` JSON NULL,
                `opex_breakdown` JSON NULL,
                `status` ENUM('Approved', 'Rejected', 'Generated', 'Revised', 'Resolved') NOT NULL,
                `manager_comments` TEXT NULL,
                `generated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                `processed_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX `idx_entity_processed` (`entity_id`, `processed_at` DESC),
                INDEX `idx_entity_status` (`entity_id`, `status`),
                INDEX `idx_entity_period` (`entity_id`, `period_start`, `period_end`)
            )
        ");
        try {
            $this->db->exec("ALTER TABLE `financial_statements_log` MODIFY COLUMN `status` ENUM('Approved', 'Rejected', 'Generated', 'Revised', 'Resolved') NOT NULL");
        } catch (\Exception $e) {}
    }

    public function resolveStatementPeriod(string $periodType, ?string $customStart = null, ?string $customEnd = null): array
    {
        if ($periodType === 'last_month') {
            $start = date('Y-m-01', strtotime('first day of last month'));
            $end = date('Y-m-t', strtotime('last day of last month'));
        } elseif ($periodType === 'custom' && $customStart && $customEnd) {
            $start = $customStart;
            $end = $customEnd;
        } else {
            $start = date('Y-m-01');
            $end = date('Y-m-t');
        }

        return [
            'period_start' => $start,
            'period_end' => $end,
            'reporting_period' => $start . ' to ' . $end,
        ];
    }

    public function buildIncomeStatement(int $entityId, string $startDate, string $endDate): array
    {
        $stmt = $this->db->prepare("
            SELECT service_type, COALESCE(SUM(amount), 0) AS total
            FROM finance_income
            WHERE entity_id = ? AND date BETWEEN ? AND ?
            GROUP BY service_type
            ORDER BY total DESC
        ");
        $stmt->execute([$entityId, $startDate, $endDate]);
        $revenueStreams = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Calculate opex using the new calculation engine
        $opexData = $this->calculateOpexForPeriod($entityId, $startDate, $endDate);
        
        $grossRevenue = array_sum(array_column($revenueStreams, 'total'));
        $totalOpex = $opexData['total_opex'];

        return [
            'period_start' => $startDate,
            'period_end' => $endDate,
            'reporting_period' => $startDate . ' to ' . $endDate,
            'revenue_streams' => $revenueStreams,
            'opex_rows' => $opexData['opex_rows'],
            'fixed_opex_rows' => $opexData['fixed_opex_rows'],
            'incidental_opex_rows' => $opexData['incidental_opex_rows'],
            'gross_revenue' => round((float) $grossRevenue, 2),
            'total_opex' => round((float) $totalOpex, 2),
            'net_profit' => round((float) $grossRevenue - (float) $totalOpex, 2),
        ];
    }

    public function saveStatementLog(int $entityId, array $statement, string $status, ?string $comments): int
    {
        $this->ensureFinancialStatementsTable();

        $stmt = $this->db->prepare("
            INSERT INTO financial_statements_log
                (entity_id, reporting_period, period_start, period_end,
                 gross_revenue, total_opex, net_profit,
                 revenue_breakdown, opex_breakdown, status, manager_comments)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $entityId,
            $statement['reporting_period'],
            $statement['period_start'],
            $statement['period_end'],
            $statement['gross_revenue'],
            $statement['total_opex'],
            $statement['net_profit'],
            json_encode($statement['revenue_streams']),
            json_encode($statement['opex_rows']),
            $status,
            $comments ?: null,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function getStatementsArchive(int $entityId, int $page = 1, int $limit = 10, string $search = ''): array
    {
        $this->ensureFinancialStatementsTable();
        $offset = max(0, ($page - 1) * $limit);
        $params = [$entityId];
        $where = 'entity_id = ?';

        if ($search !== '') {
            $where .= ' AND (reporting_period LIKE ? OR status LIKE ? OR manager_comments LIKE ?)';
            $like = '%' . $search . '%';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        $countStmt = $this->db->prepare("SELECT COUNT(*) FROM financial_statements_log WHERE {$where}");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $limitVal = (int) $limit;
        $offsetVal = (int) $offset;
        $stmt = $this->db->prepare("
            SELECT statement_id, reporting_period, period_start, period_end,
                   gross_revenue, total_opex, net_profit, status,
                   manager_comments, generated_at, processed_at
            FROM financial_statements_log
            WHERE {$where}
            ORDER BY processed_at DESC
            LIMIT {$limitVal} OFFSET {$offsetVal}
        ");
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            'rows' => $rows,
            'total' => $total,
            'page' => $page,
            'limit' => $limit,
            'total_pages' => max(1, (int) ceil($total / $limit)),
        ];
    }

    public function getStatementById(int $statementId, int $entityId): ?array
    {
        $this->ensureFinancialStatementsTable();
        $stmt = $this->db->prepare("
            SELECT * FROM financial_statements_log
            WHERE statement_id = ? AND entity_id = ?
            LIMIT 1
        ");
        $stmt->execute([$statementId, $entityId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }

        $row['revenue_streams'] = json_decode($row['revenue_breakdown'] ?? '[]', true) ?: [];
        $row['opex_rows'] = json_decode($row['opex_breakdown'] ?? '[]', true) ?: [];

        // Split opex_rows into fixed and incidental
        $row['fixed_opex_rows'] = [];
        $row['incidental_opex_rows'] = [];
        foreach ($row['opex_rows'] as $r) {
            $freq = $r['frequency'] ?? '';
            // If the historic opex row has no frequency, we assume it's fixed recurring if it has a common recurring name/category
            if ($freq === 'As Needed' || in_array($r['expense_category'] ?? '', ['Incidental / Petty Cash', 'Maintenance & Contingency'])) {
                $row['incidental_opex_rows'][] = $r;
            } else {
                $row['fixed_opex_rows'][] = $r;
            }
        }

        return $row;
    }

    public function isDateInLockedPeriod(int $entityId, string $date): bool
    {
        $this->ensureFinancialStatementsTable();
        $stmt = $this->db->prepare("
            SELECT COUNT(*) FROM financial_statements_log
            WHERE entity_id = ? AND status IN ('Approved', 'Resolved')
              AND ? BETWEEN period_start AND period_end
        ");
        $stmt->execute([$entityId, $date]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function getLockedPeriods(int $entityId): array
    {
        $this->ensureFinancialStatementsTable();
        $stmt = $this->db->prepare("
            SELECT statement_id, reporting_period, period_start, period_end, processed_at
            FROM financial_statements_log
            WHERE entity_id = ? AND status IN ('Approved', 'Resolved')
            ORDER BY period_start DESC
        ");
        $stmt->execute([$entityId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getLatestRejectedStatement(int $entityId, string $periodStart, string $periodEnd): ?array
    {
        $this->ensureFinancialStatementsTable();
        $stmt = $this->db->prepare("
            SELECT * FROM financial_statements_log
            WHERE entity_id = ? AND period_start = ? AND period_end = ? AND status = 'Rejected'
            ORDER BY processed_at DESC LIMIT 1
        ");
        $stmt->execute([$entityId, $periodStart, $periodEnd]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function resolveStatement(int $statementId, int $entityId): bool
    {
        $this->ensureFinancialStatementsTable();
        $stmt = $this->db->prepare("
            UPDATE financial_statements_log
            SET status = 'Resolved', processed_at = CURRENT_TIMESTAMP
            WHERE statement_id = ? AND entity_id = ?
        ");
        return $stmt->execute([$statementId, $entityId]);
    }

    public function calculateOpexForPeriod(int $entityId, string $startDate, string $endDate): array
    {
        $start = new \DateTime($startDate);
        $end = new \DateTime($endDate);
        
        $months = [];
        $curr = clone $start;
        $curr->modify('first day of this month');
        $endCompare = clone $end;
        $endCompare->modify('first day of this month');

        while ($curr <= $endCompare) {
            $months[] = [
                'year' => (int)$curr->format('Y'),
                'month' => (int)$curr->format('m'),
            ];
            $curr->modify('+1 month');
        }

        $stmt = $this->db->prepare("SELECT * FROM studio_opex WHERE entity_id = ? AND frequency != 'As Needed'");
        $stmt->execute([$entityId]);
        $recurringConfigs = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $fixedRows = [];
        $totalOpex = 0.0;

        foreach ($recurringConfigs as $config) {
            $configTotal = 0.0;
            foreach ($months as $m) {
                $m_month = $m['month'];
                $m_year = $m['year'];
                
                $active = false;
                $freq = $config['frequency'];
                if ($freq === 'Monthly') {
                    $active = true;
                } elseif ($freq === 'Bimonthly') {
                    $active = ($m_month % 2 === 0);
                } elseif ($freq === 'Quarterly') {
                    $active = in_array($m_month, [3, 6, 9, 12]);
                } elseif ($freq === 'Semiannual') {
                    $active = in_array($m_month, [6, 12]);
                } elseif ($freq === 'Annual') {
                    $active = ($m_month === 12);
                } elseif ($freq === 'Biennial') {
                    $active = ($m_month === 12 && $m_year % 2 === 0);
                }

                if ($active) {
                    $configTotal += (float)$config['amount'];
                }
            }

            if ($configTotal > 0) {
                $fixedRows[] = [
                    'expense_category' => $config['expense_category'],
                    'description' => $config['description'],
                    'frequency' => $config['frequency'],
                    'total' => $configTotal,
                    'amount' => $configTotal
                ];
                $totalOpex += $configTotal;
            }
        }

        $stmtInc = $this->db->prepare("
            SELECT * FROM studio_opex 
            WHERE entity_id = ? AND frequency = 'As Needed' 
              AND date BETWEEN ? AND ?
        ");
        $stmtInc->execute([$entityId, $startDate, $endDate]);
        $incidentalItems = $stmtInc->fetchAll(PDO::FETCH_ASSOC);

        $incidentalRows = [];
        foreach ($incidentalItems as $item) {
            $amt = (float)$item['amount'];
            $incidentalRows[] = [
                'expense_category' => $item['expense_category'],
                'description' => $item['description'],
                'frequency' => 'As Needed',
                'date' => $item['date'],
                'total' => $amt,
                'amount' => $amt
            ];
            $totalOpex += $amt;
        }

        $categoryTotals = [];
        foreach (array_merge($fixedRows, $incidentalRows) as $r) {
            $cat = $r['expense_category'];
            if (!isset($categoryTotals[$cat])) {
                $categoryTotals[$cat] = 0.0;
            }
            $categoryTotals[$cat] += (float)$r['total'];
        }

        $opexRowsGrouped = [];
        foreach ($categoryTotals as $cat => $total) {
            $opexRowsGrouped[] = [
                'expense_category' => $cat,
                'total' => $total,
                'amount' => $total
            ];
        }

        return [
            'total_opex' => round($totalOpex, 2),
            'fixed_opex_rows' => $fixedRows,
            'incidental_opex_rows' => $incidentalRows,
            'opex_rows' => $opexRowsGrouped
        ];
    }

    public function updateBalanceSheetItem(int $entityId, string $type, int $id, string $name, float $balance): bool
    {
        try {
            if ($type === 'cash') {
                $stmt = $this->db->prepare("
                    UPDATE studio_cash_accounts 
                    SET account_name = ?, balance = ?, updated_at = CURRENT_TIMESTAMP 
                    WHERE id = ? AND entity_id = ?
                ");
                return $stmt->execute([$name, $balance, $id, $entityId]);
            } elseif ($type === 'ar') {
                $stmt = $this->db->prepare("SELECT package_id, reservation_fee FROM client_bookings WHERE id = ? AND studio_id = ?");
                $stmt->execute([$id, $entityId]);
                $booking = $stmt->fetch(PDO::FETCH_ASSOC);
                if (!$booking) return false;

                if ($booking['package_id'] === null) {
                    $stmtUpdate = $this->db->prepare("
                        UPDATE client_bookings 
                        SET client_name = ?, reservation_fee = ?, updated_at = CURRENT_TIMESTAMP 
                        WHERE id = ? AND studio_id = ?
                    ");
                    return $stmtUpdate->execute([$name, $balance, $id, $entityId]);
                } else {
                    $stmtPkg = $this->db->prepare("SELECT price FROM studio_packages WHERE id = ?");
                    $stmtPkg->execute([$booking['package_id']]);
                    $pkgPrice = (float) $stmtPkg->fetchColumn();

                    $newReservationFee = $pkgPrice - $balance;
                    $stmtUpdate = $this->db->prepare("
                        UPDATE client_bookings 
                        SET client_name = ?, reservation_fee = ?, updated_at = CURRENT_TIMESTAMP 
                        WHERE id = ? AND studio_id = ?
                    ");
                    return $stmtUpdate->execute([$name, $newReservationFee, $id, $entityId]);
                }
            } elseif ($type === 'inventory') {
                $stmt = $this->db->prepare("SELECT stock_level FROM studio_inventory WHERE id = ? AND studio_id = ?");
                $stmt->execute([$id, $entityId]);
                $stockLevel = (int) $stmt->fetchColumn() ?: 1;

                $unitPrice = $balance / $stockLevel;
                $stmtUpdate = $this->db->prepare("
                    UPDATE studio_inventory 
                    SET name = ?, purchase_price_vat_inc = ?, updated_at = CURRENT_TIMESTAMP 
                    WHERE id = ? AND studio_id = ?
                ");
                return $stmtUpdate->execute([$name, $unitPrice, $id, $entityId]);
            } elseif (in_array($type, ['buildings', 'land', 'equipment_capex', 'intangible'])) {
                $stmt = $this->db->prepare("
                    UPDATE studio_capex 
                    SET asset_name = ?, cost = ?, updated_at = CURRENT_TIMESTAMP 
                    WHERE id = ? AND entity_id = ?
                ");
                return $stmt->execute([$name, $balance, $id, $entityId]);
            } elseif ($type === 'liability') {
                $stmt = $this->db->prepare("
                    UPDATE studio_liabilities 
                    SET description = ?, amount = ? 
                    WHERE id = ? AND entity_id = ?
                ");
                return $stmt->execute([$name, $balance, $id, $entityId]);
            } elseif ($type === 'batch_order') {
                $stmt = $this->db->prepare("
                    UPDATE batch_orders 
                    SET total_amount = ? 
                    WHERE id = ? AND studio_id = ?
                ");
                return $stmt->execute([$balance, $id, $entityId]);
            } elseif ($type === 'opex') {
                $stmt = $this->db->prepare("
                    UPDATE studio_opex 
                    SET description = ?, amount = ? 
                    WHERE id = ? AND entity_id = ?
                ");
                return $stmt->execute([$name, $balance, $id, $entityId]);
            } elseif ($type === 'deferred_revenue') {
                $stmtUpdate = $this->db->prepare("
                    UPDATE client_bookings 
                    SET client_name = ?, reservation_fee = ?, updated_at = CURRENT_TIMESTAMP 
                    WHERE id = ? AND studio_id = ?
                ");
                return $stmtUpdate->execute([$name, $balance, $id, $entityId]);
            } elseif ($type === 'investment') {
                try {
                    $this->db->beginTransaction();
                    $stmtOrig = $this->db->prepare("SELECT initial_capital FROM studio_investment WHERE id = ? AND entity_id = ?");
                    $stmtOrig->execute([$id, $entityId]);
                    $origVal = (float)$stmtOrig->fetchColumn();

                    $diff = $balance - $origVal;

                    $stmtUpdate = $this->db->prepare("
                        UPDATE studio_investment 
                        SET source = ?, initial_capital = ?, date_added = CURRENT_TIMESTAMP 
                        WHERE id = ? AND entity_id = ?
                    ");
                    $stmtUpdate->execute([$name, $balance, $id, $entityId]);

                    $stmtEnt = $this->db->prepare("
                        UPDATE entities 
                        SET current_investment_balance = current_investment_balance + ?, 
                            initial_investment = initial_investment + ? 
                        WHERE id = ?
                    ");
                    $stmtEnt->execute([$diff, $diff, $entityId]);

                    $this->db->commit();
                    return true;
                } catch (\Exception $e) {
                    $this->db->rollBack();
                    return false;
                }
            }
        } catch (\Exception $e) {
            error_log("updateBalanceSheetItem error: " . $e->getMessage());
        }
        return false;
    }
}
