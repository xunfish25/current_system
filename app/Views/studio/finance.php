<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Financial Management | <?= htmlspecialchars($entity['name']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { background-color: #050505; color: #f0f0f0; font-family: 'Inter', sans-serif; margin: 0; padding: 0; }
        .header { background: rgba(22, 22, 26, 0.85); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(255, 255, 255, 0.1); padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { margin: 0; font-size: 20px; font-weight: 600; }
        .header a { color: #10b981; text-decoration: none; font-size: 14px; }
        .header a:hover { text-decoration: underline; }
        
        .container { max-width: 1400px; margin: 40px auto; padding: 0 20px; }
        
        .summary-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 20px; margin-bottom: 40px; }
        .summary-box { 
            background: rgba(22, 27, 34, 0.6); 
            backdrop-filter: blur(10px); 
            border: 1px solid rgba(255, 255, 255, 0.1); 
            border-radius: 12px; 
            padding: 25px; 
            text-align: left; 
        }
        .summary-box h3 { margin: 0 0 10px 0; color: #8b949e; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; }
        .summary-box .value { font-size: 32px; font-weight: 700; color: #ffffff; margin-bottom: 5px; }
        
        .profit-card { background: linear-gradient(135deg, rgba(16,185,129,0.2), rgba(5,150,105,0.1)); border-color: rgba(16,185,129,0.3); grid-column: span 2; }
        .profit-card h3 { color: #34d399; }
        .profit-card p { margin: 0; font-size: 13px; color: #8b949e; }

        .value.expense { color: #da3633; }
        .value.income { color: #3fb950; }
        .value.neutral { color: #58a6ff; }

        .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        .section-header h2 { margin: 0; font-size: 20px; color: #ffffff; }

        .glass-panel { 
            background: rgba(22, 27, 34, 0.6); 
            backdrop-filter: blur(10px); 
            border: 1px solid rgba(255, 255, 255, 0.1); 
            border-radius: 12px; 
            padding: 20px; 
            margin-bottom: 30px; 
        }

        .btn { background-color: #10b981; color: white; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 13px; transition: background 0.2s;}
        .btn:hover { background-color: #059669; }
        .btn-outline { background: transparent; border: 1px solid #30363d; color: #c9d1d9; }
        .btn-outline:hover { background: rgba(255,255,255,0.05); }

        .btn.locked {
            background: #4b5563;
            color: #9ca3af;
            cursor: not-allowed;
            position: relative;
            padding-left: 40px;
        }

        .btn.locked:hover {
            background: #4b5563;
        }

        .lock-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            fill: #9ca3af;
        }

        .section-header.locked {
            opacity: 0.6;
        }

        .glass-panel.locked {
            opacity: 0.5;
            filter: grayscale(50%);
        }

        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { text-align: left; padding: 12px 15px; border-bottom: 1px solid rgba(255,255,255,0.05); }
        th { color: #8b949e; font-weight: 500; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px; }
        tbody tr:hover { background: rgba(255,255,255,0.02); }

        .progress-bar { width: 100%; height: 6px; background-color: rgba(0,0,0,0.3); border-radius: 3px; overflow: hidden; margin-top: 5px; }
        .progress-fill { height: 100%; background: #3fb950; border-radius: 3px; }

        .modal-overlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.7); backdrop-filter: blur(5px); display: none; align-items: center; justify-content: center; z-index: 1000; }
        .modal { background: #161b22; border: 1px solid #30363d; border-radius: 12px; width: 400px; padding: 25px; }
        .modal h3 { margin-top: 0; margin-bottom: 20px; }
        
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-size: 13px; color: #8b949e; }
        .form-group input, .form-group select { width: 100%; box-sizing: border-box; padding: 10px; background-color: #0d1117; border: 1px solid #30363d; color: #c9d1d9; border-radius: 6px; font-family: inherit; }

        .strategy-tool { background: linear-gradient(135deg, #1e1e2e, #181825); border: 1px solid #313244; }
        .strategy-tool h2 { color: #cba6f7; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Financial Command Center</h1>
        <a href="/current-system/studio/dashboard">&larr; Back to Dashboard</a>
    </div>

    <div class="container">
        
        <?php
        // Check user permissions for finance access
        $isOwner = $_SESSION['is_studio_owner'] ?? false;
        $permissions = $_SESSION['permissions'] ?? [];
        $canAccessFinance = $isOwner || ($permissions['finance_access'] ?? false);
        ?>
        
        <!-- HEADER STATUS CARDS -->
        <div class="summary-grid">
            <div class="summary-box profit-card">
                <h3>Current Month Take Home Profit</h3>
                <div class="value">₱<?= number_format($takeHomeProfit, 2) ?></div>
                <p>Gross: ₱<?= number_format($currentMonthRevenue, 2) ?> | OPEX: ₱<?= number_format($currentMonthOpex, 2) ?> | ROI Goal: ₱<?= number_format($monthlyRoiGoal, 2) ?></p>
            </div>
            <div class="summary-box">
                <h3>Investment Balance</h3>
                <div class="value neutral">₱<?= number_format($currentInvestmentBalance, 2) ?></div>
                <p style="margin: 0; font-size: 13px; color: #8b949e;">Initial: ₱<?= number_format($totalInvestment, 2) ?></p>
            </div>
            <div class="summary-box">
                <h3>Total Booking Revenue</h3>
                <div class="value income">₱<?= number_format($totalRevenue, 2) ?></div>
                <p style="margin: 0; font-size: 13px; color: #8b949e;">Lifetime Earnings</p>
            </div>
            <div class="summary-box">
                <h3>Total OPEX</h3>
                <div class="value expense">₱<?= number_format($summary['OPEX'], 2) ?></div>
                <p style="margin: 0; font-size: 13px; color: #8b949e;">All-time Expenses</p>
            </div>
        </div>

        <!-- TWO COLUMN LAYOUT -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
            
            <!-- LEFT COLUMN -->
            <div>
                <!-- A. INCOME LEDGER -->
                <div class="section-header <?= $canAccessFinance ? '' : 'locked' ?>">
                    <h2>Income (Revenue)</h2>
                    <?php if ($canAccessFinance): ?>
                        <button class="btn" onclick="openModal('incomeModal')">+ Add Income</button>
                    <?php else: ?>
                        <span class="btn locked">
                            <svg class="lock-icon" viewBox="0 0 24 24">
                                <path d="M12 17a1 1 0 0 1-1-1v-4a1 1 0 1 1 2 0v4a1 1 0 0 1-1 1zm1-11a1 1 0 1 0-2 0v1h2V6zm0-2a3 3 0 0 1 3 3v1h1a1 1 0 1 1 0 2h-1v7a3 3 0 0 1-3 3H9a3 3 0 0 1-3-3V10H5a1 1 0 0 1 0-2h1V7a3 3 0 0 1 3-3h4z"/>
                            </svg>
                            Access Restricted
                        </span>
                    <?php endif; ?>
                </div>
                <div class="glass-panel <?= $canAccessFinance ? '' : 'locked' ?>" style="border-left: 3px solid #3fb950;">
                    <table>
                        <thead><tr><th>Date</th><th>Service</th><th>Method</th><th>Amount</th></tr></thead>
                        <tbody>
                            <?php if(empty($incomeRecords)): ?><tr><td colspan="4">No income recorded.</td></tr><?php endif; ?>
                            <?php foreach($incomeRecords as $inc): ?>
                            <tr>
                                <td><?= htmlspecialchars($inc['date']) ?></td>
                                <td><?= htmlspecialchars($inc['service_type']) ?></td>
                                <td><?= htmlspecialchars($inc['payment_method']) ?></td>
                                <td class="income">&#8369;<?= number_format($inc['amount'], 2) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- B. OPEX LEDGER -->
                <div class="section-header <?= $canAccessFinance ? '' : 'locked' ?>">
                    <h2>OPEX (Operating Expenses)</h2>
                    <?php if ($canAccessFinance): ?>
                        <button class="btn" onclick="openModal('opexModal')" style="background-color: #da3633;">+ Add Expense</button>
                    <?php else: ?>
                        <span class="btn locked">
                            <svg class="lock-icon" viewBox="0 0 24 24">
                                <path d="M12 17a1 1 0 0 1-1-1v-4a1 1 0 1 1 2 0v4a1 1 0 0 1-1 1zm1-11a1 1 0 1 0-2 0v1h2V6zm0-2a3 3 0 0 1 3 3v1h1a1 1 0 1 1 0 2h-1v7a3 3 0 0 1-3 3H9a3 3 0 0 1-3-3V10H5a1 1 0 0 1 0-2h1V7a3 3 0 0 1 3-3h4z"/>
                            </svg>
                            Access Restricted
                        </span>
                    <?php endif; ?>
                </div>
                <div class="glass-panel <?= $canAccessFinance ? '' : 'locked' ?>" style="border-left: 3px solid #da3633;">
                    <table>
                        <thead><tr><th>Date</th><th>Expense Type</th><th>Desc</th><th>Frequency</th><th>Amount</th></tr></thead>
                        <tbody>
                            <?php if(empty($opexRecords)): ?><tr><td colspan="5">No OPEX recorded.</td></tr><?php endif; ?>
                            <?php foreach($opexRecords as $op): ?>
                            <tr>
                                <td><?= htmlspecialchars($op['date']) ?></td>
                                <td><?= htmlspecialchars($op['expense_category']) ?></td>
                                <td style="font-size: 12px; color: #8b949e;"><?= htmlspecialchars($op['description']) ?></td>
                                <td style="font-size: 12px; color: #58a6ff;"><?= htmlspecialchars($op['frequency']) ?></td>
                                <td class="expense">-₱<?= number_format($op['amount'], 2) ?></td>
                                <td class="expense">-&#8369;<?= number_format($op['amount'], 2) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" style="text-align: right; font-weight: 600; color: #8b949e; text-transform: uppercase; font-size: 12px; padding: 15px;">Total OPEX</td>
                                <td style="padding: 15px; font-weight: 700; color: #da3633; font-size: 16px;">-&#8369;<?= number_format($summary['OPEX'] ?? 0, 2) ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="section-header <?= $canAccessFinance ? '' : 'locked' ?>" style="margin-top: 30px;">
                    <h2>Booking Payment Tracker</h2>
                </div>
                <div class="glass-panel <?= $canAccessFinance ? '' : 'locked' ?>" style="border-left: 3px solid #8b5cf6;">
                    <table>
                        <thead><tr><th>Client / Package</th><th>Payment Type</th><th>Amount Paid</th><th>Receipt</th></tr></thead>
                        <tbody>
                            <?php if(empty($clientBookings)): ?><tr><td colspan="4">No client bookings tracked.</td></tr><?php endif; ?>
                            <?php foreach($clientBookings as $cb): ?>
                            <tr>
                                <td>
                                    <div style="font-weight: 600;"><?= htmlspecialchars($cb['client_name']) ?></div>
                                    <div style="font-size: 11px; color: #8b949e;"><?= htmlspecialchars($cb['package_name'] ?: 'Custom Package') ?></div>
                                </td>
                                <td>
                                    <span style="font-size: 11px; padding: 2px 6px; border-radius: 4px; background: rgba(139, 92, 246, 0.2); color: #a78bfa; text-transform: uppercase;">
                                        <?= htmlspecialchars(str_replace('_', ' ', $cb['payment_type'] ?? 'downpayment')) ?>
                                    </span>
                                </td>
                                <td class="income">&#8369;<?= number_format($cb['reservation_fee'] ?? 0, 2) ?></td>
                                <td>
                                    <?php if(!empty($cb['receipt_url'])): ?>
                                        <div style="display: flex; gap: 5px;">
                                            <a href="<?= htmlspecialchars($cb['receipt_url']) ?>" target="_blank" class="btn btn-outline" style="font-size: 10px; padding: 4px 8px; flex: 1;">View Receipt</a>
                                            <button class="btn" style="font-size: 10px; padding: 4px 8px; background: #374151; width: auto;" onclick="generateReceipt(<?= $cb['id'] ?>)" title="Regenerate">🔄</button>
                                        </div>
                                    <?php else: ?>
                                        <button class="btn" style="font-size: 10px; padding: 4px 8px; background: #8b5cf6;" onclick="generateReceipt(<?= $cb['id'] ?>)">Generate</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- RIGHT COLUMN -->
            <div>
                <!-- C. CAPEX LEDGER -->
                <div class="section-header <?= $canAccessFinance ? '' : 'locked' ?>">
                    <h2>CAPEX (Assets & ROI)</h2>
                    <?php if ($canAccessFinance): ?>
                        <button class="btn" onclick="openModal('capexModal')" style="background-color: #58a6ff;">+ Add Asset</button>
                    <?php else: ?>
                        <span class="btn locked">
                            <svg class="lock-icon" viewBox="0 0 24 24">
                                <path d="M12 17a1 1 0 0 1-1-1v-4a1 1 0 1 1 2 0v4a1 1 0 0 1-1 1zm1-11a1 1 0 1 0-2 0v1h2V6zm0-2a3 3 0 0 1 3 3v1h1a1 1 0 1 1 0 2h-1v7a3 3 0 0 1-3 3H9a3 3 0 0 1-3-3V10H5a1 1 0 0 1 0-2h1V7a3 3 0 0 1 3-3h4z"/>
                            </svg>
                            Access Restricted
                        </span>
                    <?php endif; ?>
                </div>
                <div class="glass-panel <?= $canAccessFinance ? '' : 'locked' ?>" style="border-left: 3px solid #58a6ff;">
                    <table>
                        <thead><tr><th>Item</th><th>Cost</th><th>Recovery (Mo)</th><th>ROI Progress</th></tr></thead>
                        <tbody>
                            <?php if(empty($capexRecords)): ?><tr><td colspan="4">No CAPEX recorded.</td></tr><?php endif; ?>
                            <?php foreach($capexRecords as $cap): 
                                // ROI Progress: income-based formula
                                // ROI% = net_profit / investment * 100
                                // Net profit is shared proportionally across all assets.
                                // If sumCapex = 0 or no net profit, progress stays at 0.
                                $assetROIPct = 0;
                                $recoveredAmount = 0;
                                if ($sumCapex > 0 && $totalNetProfit > 0 && $cap['cost'] > 0) {
                                    // Each asset's share = its cost / total CAPEX
                                    $assetShare = $cap['cost'] / $sumCapex;
                                    $assetNetProfit = $totalNetProfit * $assetShare;
                                    $assetROIPct = min(($assetNetProfit / $cap['cost']) * 100, 100);
                                    $recoveredAmount = $cap['cost'] * ($assetROIPct / 100);
                                }
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($cap['asset_name']) ?><?php if ($cap['linked_from_inventory']): ?><svg width="16" height="16" viewBox="0 0 24 24" fill="#58a6ff" style="display: inline-block; vertical-align: middle; margin-left: 5px;" title="Linked from Inventory"><path d="M9 16.17L4.83 2.83l-1.42 1.42L2.83 6.83l1.42 1.42L6.83 16.17L9 16.17l-2.83 2.83z"/></svg><?php endif; ?><br><span style="font-size: 11px; color:#8b949e;"><?= $cap['purchase_date'] ?></span></td>
                                <td class="expense">-₱<?= number_format($cap['cost'], 2) ?></td>
                                <td><?= $cap['recovery_period_months'] ?> mo<br><span style="font-size: 11px; color:#58a6ff;">₱<?= number_format($cap['monthly_roi_requirement'], 2) ?>/mo</span></td>
                                <td>
                                    <div style="font-size: 11px; display:flex; justify-content:space-between;">
                                        <span>₱<?= number_format($recoveredAmount, 2) ?> Recovered</span>
                                        <span style="color: <?= $assetROIPct >= 100 ? '#3fb950' : ($assetROIPct > 0 ? '#58a6ff' : '#8b949e') ?>; font-weight:600;"><?= number_format($assetROIPct, 1) ?>%</span>
                                    </div>
                                    <div class="progress-bar"><div class="progress-fill" style="width: <?= $assetROIPct ?>%; background: <?= $assetROIPct >= 100 ? '#3fb950' : '#58a6ff' ?>;"></div></div>
                                    <?php if ($assetROIPct == 0): ?>
                                        <div style="font-size: 10px; color: #8b949e; margin-top:3px;">Awaiting net income</div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" style="background: rgba(255,255,255,0.02); border-top: 1px solid rgba(255,255,255,0.1);">
                                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0;">
                                        <div>
                                            <span style="color: #8b949e; font-size: 12px; text-transform: uppercase;">Total CAPEX Cost</span><br>
                                            <span style="font-size: 18px; font-weight: 600; color: #58a6ff;">₱<?= number_format($sumCapex, 2) ?></span>
                                        </div>
                                        <div style="display: flex; align-items: center; gap: 15px;">
                                            <div>
                                                <label for="global_recovery" style="font-size: 11px; color: #8b949e; display: block;">Global Recovery Period</label>
                                                <input type="number" id="global_recovery" value="<?= $recoveryPeriodMonths ?>" style="width: 70px; padding: 5px; background: #0d1117; border: 1px solid #30363d; color: #c9d1d9; border-radius: 4px; text-align: center;">
                                                <span style="font-size: 12px; color: #8b949e;">months</span>
                                            </div>
                                            <button class="btn btn-outline" style="padding: 5px 10px; font-size: 12px;" onclick="updateCapexRecovery()">Apply</button>
                                        </div>
                                        <div style="text-align: right;">
                                            <span style="color: #8b949e; font-size: 12px; text-transform: uppercase;">Total Monthly ROI</span><br>
                                            <span style="font-size: 18px; font-weight: 600; color: #34d399;">₱<?= number_format($monthlyRoiGoal, 2) ?></span>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- D. INVESTMENT LEDGER -->
                <div class="section-header <?= $canAccessFinance ? '' : 'locked' ?>">
                    <h2>Investment Tracking</h2>
                    <?php if ($canAccessFinance): ?>
                        <button class="btn btn-outline" onclick="openModal('investModal')">+ Inject Capital</button>
                    <?php else: ?>
                        <span class="btn locked">
                            <svg class="lock-icon" viewBox="0 0 24 24">
                                <path d="M12 17a1 1 0 0 1-1-1v-4a1 1 0 1 1 2 0v4a1 1 0 0 1-1 1zm1-11a1 1 0 1 0-2 0v1h2V6zm0-2a3 3 0 0 1 3 3v1h1a1 1 0 1 1 0 2h-1v7a3 3 0 0 1-3 3H9a3 3 0 0 1-3-3V10H5a1 1 0 0 1 0-2h1V7a3 3 0 0 1 3-3h4z"/>
                            </svg>
                            Access Restricted
                        </span>
                    <?php endif; ?>
                </div>
                <div class="glass-panel <?= $canAccessFinance ? '' : 'locked' ?>" style="border-left: 3px solid #d4af37;">
                    <table>
                        <thead><tr><th>Date</th><th>Source</th><th>Amount</th></tr></thead>
                        <tbody>
                            <?php if(empty($investmentRecords)): ?><tr><td colspan="3">No capital injections.</td></tr><?php endif; ?>
                            <?php foreach($investmentRecords as $inv): ?>
                            <tr>
                                <td><?= htmlspecialchars($inv['date_added']) ?></td>
                                <td><?= htmlspecialchars($inv['source']) ?></td>
                                <td style="color: #d4af37;">+₱<?= number_format($inv['initial_capital'], 2) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- E. PAYMENT CREDENTIALS -->
                <div class="section-header <?= $canAccessFinance ? '' : 'locked' ?>">
                    <h2>💳 Payment Credentials</h2>
                    <?php if ($isOwner): ?>
                        <button class="btn" onclick="openModal('paymentCredentialModal')" style="background-color: #8b5cf6;">+ Add Payment Credential</button>
                    <?php elseif ($canAccessFinance): ?>
                        <span class="btn locked" style="background-color: #6b7280;">
                            <svg class="lock-icon" viewBox="0 0 24 24">
                                <path d="M12 17a1 1 0 0 1-1-1v-4a1 1 0 1 1 2 0v4a1 1 0 0 1-1 1zm1-11a1 1 0 1 0-2 0v1h2V6zm0-2a3 3 0 0 1 3 3v1h1a1 1 0 1 1 0 2h-1v7a3 3 0 0 1-3 3H9a3 3 0 0 1-3-3V10H5a1 1 0 0 1 0-2h1V7a3 3 0 0 1 3-3h4z"/>
                            </svg>
                            Owner Only
                        </span>
                    <?php else: ?>
                        <span class="btn locked">
                            <svg class="lock-icon" viewBox="0 0 24 24">
                                <path d="M12 17a1 1 0 0 1-1-1v-4a1 1 0 1 1 2 0v4a1 1 0 0 1-1 1zm1-11a1 1 0 1 0-2 0v1h2V6zm0-2a3 3 0 0 1 3 3v1h1a1 1 0 1 1 0 2h-1v7a3 3 0 0 1-3 3H9a3 3 0 0 1-3-3V10H5a1 1 0 0 1 0-2h1V7a3 3 0 0 1 3-3h4z"/>
                            </svg>
                            Access Restricted
                        </span>
                    <?php endif; ?>
                </div>
                <div class="glass-panel <?= $canAccessFinance ? '' : 'locked' ?>" style="border-left: 3px solid #8b5cf6;">
                    <div id="credentialsContainer">
                        <?php if (empty($credentials)): ?>
                            <div style="text-align: center; padding: 40px; color: #8b949e;">
                                <div style="font-size: 48px; margin-bottom: 10px;">📋</div>
                                <p>No payment credentials saved yet</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($credentials as $cred): ?>
                                <div style="background: rgba(139, 92, 246, 0.1); border: 1px solid rgba(139, 92, 246, 0.3); border-radius: 8px; padding: 15px; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center;">
                                    <div>
                                        <h4 style="margin: 0 0 5px 0; color: #a78bfa; font-size: 16px;"><?= htmlspecialchars($cred['platform_name']) ?></h4>
                                        <?php if ($cred['platform_name'] === 'PayMongo'): ?>
                                            <p style="margin: 0; font-size: 14px; color: #e5e7eb;"><strong>Public Key:</strong> <code style="background: #374151; padding: 2px 4px; border-radius: 3px; font-size: 12px;"><?= htmlspecialchars(substr($cred['public_key'], 0, 20)) ?>...</code></p>
                                            <p style="margin: 0; font-size: 14px; color: #e5e7eb;"><strong>Secret Key:</strong> <code style="background: #374151; padding: 2px 4px; border-radius: 3px; font-size: 12px;">••••••••</code></p>
                                        <?php else: ?>
                                            <p style="margin: 0; font-size: 14px; color: #e5e7eb;"><strong>Name:</strong> <?= htmlspecialchars($cred['account_name']) ?></p>
                                            <p style="margin: 0; font-size: 14px; color: #e5e7eb;"><strong>Number/Address:</strong> <?= htmlspecialchars($cred['account_number']) ?></p>
                                            <?php if ($cred['qr_code_path']): ?>
                                                <img src="<?= htmlspecialchars($cred['qr_code_path']) ?>" alt="QR Code" style="max-width: 60px; max-height: 60px; border-radius: 4px; margin-top: 5px;">
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($isOwner): ?>
                                        <button class="btn" style="background-color: #ef4444; padding: 6px 12px; font-size: 12px;" onclick="deleteCredential(<?= $cred['id'] ?>)">Delete</button>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                </div>
            </div>
            
        </div>

        <!-- PRICING STRATEGY TOOL -->
        <div class="glass-panel strategy-tool">
            <div style="display: flex; gap: 40px; align-items: center;">
                <div style="flex: 1;">
                    <h2>Pricing & Break-Even Simulator</h2>
                    <p style="color: #a6adc8; font-size: 14px; margin-bottom: 20px;">Input a hypothetical package price to instantly calculate how many bookings you need to cover this month's OPEX and CAPEX ROI contributions.</p>
                    <div class="form-group">
                        <label for="sim_price">Target Package Price (₱)</label>
                        <input type="number" id="sim_price" value="5000" oninput="calculateBreakEven()" style="font-size: 18px; font-weight: bold; padding: 15px; border-color: #89b4fa; color: #89b4fa;">
                    </div>
                </div>
                <div style="flex: 1; text-align: center; border-left: 1px solid #313244; padding-left: 40px;">
                    <h3 style="color: #bac2de; font-size: 16px; margin: 0 0 10px 0; text-transform: uppercase;">Required Bookings</h3>
                    <div id="sim_result" style="font-size: 72px; font-weight: 700; color: #a6e3a1; line-height: 1;">0</div>
                    <p style="color: #89dceb; font-size: 14px; margin-top: 10px;">To break even this month.</p>
                </div>
            </div>
        </div>

    </div>

    <!-- MODALS -->
    <!-- Income Modal -->
    <div id="incomeModal" class="modal-overlay">
        <div class="modal">
            <h3>Add Income</h3>
            <form id="formIncome">
                <div class="form-group"><label for="inc_date">Date</label><input type="date" id="inc_date" name="date" required value="<?= date('Y-m-d') ?>"></div>
                <div class="form-group"><label for="inc_client">Client / Booking ID</label><input type="text" id="inc_client" name="client_booking_id"></div>
                <div class="form-group"><label for="inc_service">Service Type</label><input type="text" id="inc_service" name="service_type" required></div>
                <div class="form-group"><label for="inc_amount">Amount (₱)</label><input type="number" id="inc_amount" step="0.01" name="amount" required></div>
                <div class="form-group">
                    <label for="inc_payment">Payment Method</label>
                    <select id="inc_payment" name="payment_method" required><option>GCash</option><option>Bank Transfer</option><option>Cash</option></select>
                </div>
                <button type="button" class="btn btn-outline" onclick="closeModal('incomeModal')" style="width: 48%;">Cancel</button>
                <button type="submit" class="btn" style="width: 48%; float: right;">Save</button>
            </form>
        </div>
    </div>

    <!-- OPEX Modal -->
    <div id="opexModal" class="modal-overlay">
        <div class="modal">
            <h3>Add OPEX</h3>
            <form id="formOpex">
                <div class="form-group"><label for="op_date">Date</label><input type="date" id="op_date" name="date" required value="<?= date('Y-m-d') ?>"></div>
                <div class="form-group">
                    <label for="op_cat">Expense Type</label>
                    <select id="op_cat" name="expense_category" required>
                        <option>Fixed overhead</option>
                        <option>Software & Subscriptions</option>
                        <option>Admin & Compliances</option>
                        <option>Operational</option>
                    </select>
                </div>
                <div class="form-group"><label for="op_desc">Description</label><input type="text" id="op_desc" name="description" required></div>
                <div class="form-group">
                    <label for="op_frequency">Frequency</label>
                    <select id="op_frequency" name="frequency" required>
                        <option value="Monthly">Monthly</option>
                        <option value="Bimonthly">Bimonthly</option>
                        <option value="Quarterly">Quarterly</option>
                        <option value="Semiannual">Semiannual</option>
                        <option value="Annual">Annual</option>
                        <option value="Biennial">Biennial</option>
                    </select>
                </div>
                <div class="form-group"><label for="op_amount">Amount (₱)</label><input type="number" id="op_amount" step="0.01" name="amount" required></div>
                <button type="button" class="btn btn-outline" onclick="closeModal('opexModal')" style="width: 48%;">Cancel</button>
                <button type="submit" class="btn" style="background-color:#da3633; width: 48%; float: right;">Save</button>
            </form>
        </div>
    </div>

    <!-- CAPEX Modal -->
    <div id="capexModal" class="modal-overlay">
        <div class="modal">
            <h3>Add CAPEX Asset</h3>
            <form id="formCapex">
                <div class="form-group"><label for="cap_item">Item Name</label><input type="text" id="cap_item" name="item_name" required></div>
                <div class="form-group"><label for="cap_cost">Cost (₱)</label><input type="number" id="cap_cost" step="0.01" name="cost" required></div>
                <div class="form-group"><label for="cap_date">Purchase Date</label><input type="date" id="cap_date" name="purchase_date" required value="<?= date('Y-m-d') ?>"></div>
                <button type="button" class="btn btn-outline" onclick="closeModal('capexModal')" style="width: 48%;">Cancel</button>
                <button type="submit" class="btn" style="background-color:#58a6ff; width: 48%; float: right;">Save</button>
            </form>
        </div>
    </div>

    <!-- Invest Modal -->
    <div id="investModal" class="modal-overlay">
        <div class="modal">
            <h3>Inject Capital</h3>
            <form id="formInvest">
                <div class="form-group"><label for="inv_amount">Initial Capital (₱)</label><input type="number" id="inv_amount" step="0.01" name="initial_capital" required></div>
                <div class="form-group"><label for="inv_source">Source</label><input type="text" id="inv_source" name="source" required placeholder="e.g. Personal Savings, Bank Loan"></div>
                <div class="form-group"><label for="inv_date">Date Added</label><input type="date" id="inv_date" name="date_added" required value="<?= date('Y-m-d') ?>"></div>
                <button type="button" class="btn btn-outline" onclick="closeModal('investModal')" style="width: 48%;">Cancel</button>
                <button type="submit" class="btn" style="background-color:#d4af37; color:#000; width: 48%; float: right;">Save</button>
            </form>
        </div>
    </div>

    <!-- Payment Integration Modal -->
    <div id="paymentCredentialModal" class="modal-overlay">
        <div class="modal">
            <h3>Add Payment Integration</h3>
            <p style="color: #8b949e; margin-bottom: 20px;">Connect your PayMongo account to automatically accept payments via E-wallets, Credit Cards, and more.</p>
            
            <form id="formPaymentCredential">
                <div class="form-group">
                    <label for="public_key">PayMongo Public Key</label>
                    <input type="text" id="public_key" name="public_key" placeholder="pk_test_... or pk_live_..." required>
                    <small style="color: #666; font-size: 12px; margin-top: 5px;">Your public key for PayMongo API authentication</small>
                </div>
                
                <div class="form-group">
                    <label for="secret_key">PayMongo Secret Key</label>
                    <input type="password" id="secret_key" name="secret_key" placeholder="sk_test_... or sk_live_..." required>
                    <small style="color: #666; font-size: 12px; margin-top: 5px;">Your secret key for PayMongo API authentication</small>
                </div>
                
                <div style="background: rgba(139, 92, 246, 0.1); border: 1px solid rgba(139, 92, 246, 0.3); border-radius: 8px; padding: 15px; margin-top: 20px;">
                    <p style="margin: 0; color: #a78bfa; font-size: 14px; font-weight: 600;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" style="display: inline-block; vertical-align: middle; margin-right: 8px;">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10 10 4.48 10-10S17.52 2 12 2zm-2 15l-5 5-5 5v3l5-5 5-5v-3zm7.5-8c.83 0 1.5.67 1.5 1.5S19.67 9.5 18.75 9.5 17.58 8.42 16.5 7.33 16.5 6.5c0-1.83.67-3.33 1.5-4.5S18.67 2 17.5 2 15.75 2 15 3.25 15 5 15 7.5 15 8.58 16.08 9.5 17.17 9.5 18.33c0 1.83-.67 3.33-1.5 4.5-.83.67-1.5 1.5-1.5zm0-15l5-5 5-5v3l-5 5 5-5v-3z"/>
                        </svg>
                        Where to find your keys
                    </p>
                    <p style="margin: 8px 0 0 0; color: #e5e7eb; font-size: 13px; line-height: 1.4;">
                        You can find these keys in your PayMongo Dashboard &gt; Settings &gt; API Keys.
                    </p>
                </div>
                
                <button type="button" class="btn btn-outline" onclick="closeModal('paymentCredentialModal')" style="width: 48%;">Cancel</button>
                <button type="submit" class="btn" style="background-color:#8b5cf6; width: 48%; float: right;">Connect PayMongo</button>
            </form>
        </div>
    </div>

    <script>
        const entityId = <?= $entity['id'] ?>;
        
        function openModal(id) { document.getElementById(id).style.display = 'flex'; }
        function closeModal(id) { document.getElementById(id).style.display = 'none'; }
        
        function togglePlatformFields() {
            const platform = document.getElementById('platform_name').value;
            const bankFields = document.getElementById('bankFields');
            const ewalletFields = document.getElementById('ewalletFields');
            
            if (platform === 'E-Wallet') {
                bankFields.style.display = 'none';
                ewalletFields.style.display = 'block';
            } else {
                bankFields.style.display = 'block';
                ewalletFields.style.display = 'none';
            }
        }

        async function handleFormSubmit(formId, endpoint) {
            document.getElementById(formId).addEventListener('submit', async (e) => {
                e.preventDefault();
                const formData = new FormData(e.target);
                formData.append('entity_id', entityId);
                
                const res = await fetch(endpoint, {
                    method: 'POST',
                    body: new URLSearchParams(formData)
                });
                
                const result = await res.json();
                if (result.status === 'success') {
                    window.location.reload();
                } else {
                    alert(result.message || 'Error saving entry.');
                }
            });
        }

        handleFormSubmit('formIncome', '/current-system/api/studio/finance/income');
        handleFormSubmit('formOpex', '/current-system/api/studio/finance/opex');
        handleFormSubmit('formCapex', '/current-system/api/studio/finance/capex');
        handleFormSubmit('formInvest', '/current-system/api/studio/finance/investment');

        // Handle Payment Credential Form
        document.getElementById('formPaymentCredential').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = new FormData(e.target);
            
            try {
                const response = await fetch('/current-system/api/studio/payment-credential/save', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.status === 'success') {
                    showToast('Payment credential saved successfully', 'success');
                    closeModal('paymentCredentialModal');
                    e.target.reset();
                    // Reload page to show new credential
                    setTimeout(() => window.location.reload(), 1500);
                } else {
                    showToast(result.message || 'Failed to save credential', 'error');
                }
            } catch (error) {
                showToast('Network error. Please try again.', 'error');
            }
        });

        async function deleteCredential(credentialId) {
            if (!confirm('Are you sure you want to delete this payment credential?')) {
                return;
            }
            
            const formData = new FormData();
            formData.append('credential_id', credentialId);
            
            try {
                const response = await fetch('/current-system/api/studio/payment-credential/delete', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.status === 'success') {
                    showToast('Payment credential deleted successfully', 'success');
                    setTimeout(() => window.location.reload(), 1500);
                } else {
                    showToast(result.message || 'Failed to delete credential', 'error');
                }
            } catch (error) {
                showToast('Network error. Please try again.', 'error');
            }
        }

        function showToast(message, type = 'success') {
            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            toast.textContent = message;
            toast.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 15px 25px;
                border-radius: 8px;
                color: #ffffff;
                font-weight: 500;
                z-index: 1000;
                animation: slideIn 0.3s ease-out;
                background: ${type === 'success' ? '#10b981' : '#ef4444'};
            `;
            document.body.appendChild(toast);
            
            setTimeout(() => {
                toast.remove();
            }, 3000);
        }

        // Strategy Tool Logic
        const monthlyOpex = <?= $currentMonthOpex ?>;
        const monthlyRoiGoal = <?= $monthlyRoiGoal ?>;
        
        function calculateBreakEven() {
            const price = parseFloat(document.getElementById('sim_price').value);
            const targetEl = document.getElementById('sim_result');
            
            if (!price || price <= 0) {
                targetEl.textContent = '0';
                return;
            }
            
            const totalMonthlyCost = monthlyOpex + monthlyRoiGoal;
            const required = Math.ceil(totalMonthlyCost / price);
            targetEl.textContent = required;
        }

        async function updateCapexRecovery() {
            const recoveryInput = document.getElementById('global_recovery').value;
            const res = await fetch('/current-system/api/studio/finance/capex/recovery', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({
                    entity_id: entityId,
                    recovery_period: recoveryInput
                })
            });
            const result = await res.json();
            if (result.status === 'success') {
                window.location.reload();
            } else {
                alert(result.message);
            }
        }

        async function generateReceipt(bookingId) {
            if (!confirm('Generate receipt for this booking?')) return;
            
            try {
                const res = await fetch('/current-system/api/studio/finance/booking/receipt/generate', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({ booking_id: bookingId })
                });
                const result = await res.json();
                if (result.status === 'success') {
                    showToast('Receipt generated successfully!');
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    showToast(result.message || 'Error generating receipt.', 'error');
                }
            } catch (e) {
                showToast('Network error.', 'error');
            }
        }

        // Init calc
        calculateBreakEven();
    </script>
</body>
</html>
