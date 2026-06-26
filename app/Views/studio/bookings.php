<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking & Pipeline Management | <?= htmlspecialchars($entity['name']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/current-system/public/css/global.css">
    <style>
        :root { --accent: #10b981; }
        .header h1 { margin: 0; font-size: var(--font-size-xl); font-weight: 600; }
        .header a { color: var(--accent-primary); text-decoration: none; font-size: var(--font-size-sm); }
        .header a:hover { text-decoration: underline; }
        
        .section-header h2 { margin: 0; font-size: var(--font-size-xl); color: var(--text-primary); }

        .glass-panel { 
            background: var(--bg-glass); 
            backdrop-filter: blur(10px); 
            border: 1px solid var(--border-color); 
            border-radius: var(--radius-lg); 
            padding: var(--spacing-md); 
            margin-bottom: var(--spacing-xl); 
        }

        .btn { background-color: var(--accent-primary); color: white; border: none; padding: 0.5rem 1rem; border-radius: var(--radius-md); cursor: pointer; font-weight: 600; font-size: var(--font-size-sm); transition: background var(--transition-base);}
        .btn:hover { background-color: var(--accent-secondary); }
        .btn-outline { background: transparent; border: 1px solid var(--accent-primary); color: var(--accent-primary); }

        /* View Toggle */
        .view-toggle { display: flex; background: rgba(255,255,255,0.05); padding: 0.25rem; border-radius: var(--radius-md); gap: 0.25rem; }
        .toggle-btn { padding: 0.375rem 1rem; border-radius: var(--radius-sm); border: none; background: transparent; color: var(--text-muted); cursor: pointer; font-weight: 600; font-size: var(--font-size-xs); transition: all var(--transition-base); }
        .toggle-btn.active { background: var(--accent-primary); color: #fff; }

        /* Pipeline */
        .pipeline { display: flex; gap: var(--spacing-md); overflow-x: auto; padding: var(--spacing-sm) 0; }
        .pipeline-stage { flex: 1; min-width: 250px; background: rgba(255,255,255,0.02); border-radius: var(--radius-md); padding: var(--spacing-md); border: 1px solid rgba(255,255,255,0.05); }
        .pipeline-stage h3 { margin: 0 0 var(--spacing-md) 0; font-size: var(--font-size-sm); text-transform: uppercase; color: var(--text-muted); border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: var(--spacing-sm); }
        .booking-card { background: var(--bg-glass); border-radius: var(--radius-md); padding: var(--spacing-md); margin-bottom: var(--spacing-md); border-left: 3px solid var(--accent-primary); border: 1px solid rgba(255,255,255,0.05); }
        .booking-card h4 { margin: 0 0 0.3125rem 0; font-size: var(--font-size-sm); color: var(--text-primary); }
        .booking-card p { margin: 0; font-size: var(--font-size-xs); color: var(--text-muted); }

        /* Custom Calendar Styles */
        .custom-calendar { background: var(--bg-secondary); border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: var(--spacing-md); }
        .cal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--spacing-md); }
        .cal-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 1px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.1); }
        .cal-day-label { background: var(--bg-glass); padding: var(--spacing-sm); text-align: center; font-size: var(--font-size-xs); font-weight: 600; color: var(--text-muted); }
        .cal-cell { background: var(--bg-secondary); min-height: 100px; padding: 0.3125rem; position: relative; }
        .cal-cell.today { background: rgba(16, 185, 129, 0.05); }
        .cal-cell.other-month { opacity: 0.3; }
        .cal-date { font-size: var(--font-size-xs); color: var(--text-muted); margin-bottom: 0.3125rem; }
        .cal-event { 
            font-size: var(--font-size-xs); 
            padding: 0.25rem 0.375rem; 
            border-radius: 0.1875rem; 
            margin-bottom: 0.125rem; 
            white-space: nowrap; 
            overflow: hidden; 
            text-overflow: ellipsis;
            cursor: pointer;
        }
        .cal-event.inquiry { background: #451a03; color: #fbbf24; border-left: 2px solid #fbbf24; }
        .cal-event.confirmed { background: #065f46; color: #34d399; border-left: 2px solid #34d399; }
        .cal-event.progress { background: #1e3a8a; color: #60a5fa; border-left: 2px solid #60a5fa; }

        .hidden { display: none !important; }
    </style>
</head>
<body class="viewport-full">
    <div class="viewport-header">
        <h1><?= htmlspecialchars($entity['name']) ?> | Operations</h1>
        <a href="/current-system/studio/dashboard">← Dashboard</a>
    </div>

    <div class="viewport-content">
        <div class="section-header">
            <div style="display: flex; align-items: center; gap: 20px;">
                <h2>Booking Pipeline</h2>
                <div class="view-toggle">
                    <button id="btnPipeline" class="toggle-btn active" onclick="showView('pipeline')">Pipeline</button>
                    <button id="btnCalendar" class="toggle-btn" onclick="showView('calendar')">Calendar View</button>
                </div>
            </div>
            <button class="btn" onclick="openModal('bookingModal')">+ Manual Booking</button>
        </div>

        <!-- Pipeline View -->
        <div id="pipelineView">
            <div class="pipeline">
                <?php 
                $stages = ['Booking', 'Reserved', 'Logistics', 'Completed'];
                foreach($stages as $stage): 
                    $stageBookings = array_filter($bookings, function($b) use ($stage) {
                        $s = strtoupper($b['status']);
                        $mapped = ($s === 'INQUIRY' || $s === 'PENDING' || empty($s)) ? 'Booking' : 
                                  ($s === 'CONFIRMED' || $s === 'RESERVED' ? 'Reserved' : 
                                  ($s === 'LOGISTICS' || $s === 'IN_PROGRESS' ? 'Logistics' : 
                                  ($s === 'COMPLETED' ? 'Completed' : 
                                  ($s === 'CANCELLED' ? 'Cancelled' : 'Booking'))));
                        return $mapped === $stage;
                    });
                ?>
                <div class="pipeline-stage">
                    <h3><?= $stage ?> <span style="float: right; opacity: 0.5; font-size: 11px;"><?= count($stageBookings) ?></span></h3>
                    <?php foreach($stageBookings as $b): 
                        $s = strtoupper($b['status']);
                        // Trust granular statuses set by the PayMongo webhook.
                        // For unconfirmed bookings (INQUIRY), always show Pending —
                        // reservation_fee is written at creation time, before payment.
                        $dbPayStatus = $b['payment_status'] ?? 'pending';
                        $isConfirmedStatus = in_array($s, ['CONFIRMED', 'RESERVED', 'IN_PROGRESS', 'COMPLETED']);
                        if (in_array($dbPayStatus, ['Downpayment', 'Partial Payment', 'Full Payment', 'failed'])) {
                            $pStatus = $dbPayStatus;
                        } elseif ($isConfirmedStatus) {
                            // Legacy row: confirmed but payment_status not yet granular
                            $amtPaid = (float)($b['reservation_fee'] ?? 0);
                            $pkgPrice = (float)($b['package_price'] ?? 0);
                            if ($pkgPrice > 0 && $amtPaid >= $pkgPrice) {
                                $pStatus = 'Full Payment';
                            } elseif ($amtPaid > 1000.00) {
                                $pStatus = 'Partial Payment';
                            } else {
                                $pStatus = 'Downpayment';
                            }
                        } else {
                            $pStatus = 'Pending';
                        }
                        $pColor = '#f59e0b'; // default orange/warning
                        if ($pStatus === 'Full Payment') {
                            $pColor = '#10b981'; // emerald green
                        } else if ($pStatus === 'Downpayment' || $pStatus === 'Partial Payment') {
                            $pColor = '#3b82f6'; // progress blue
                        }
                    ?>
                        <div class="booking-card" style="border-left: 3px solid <?= $pColor ?>; cursor: pointer; position: relative; padding: 15px; margin-bottom: 15px;" onclick='showBookingDetails(<?= htmlspecialchars(json_encode($b), ENT_QUOTES, 'UTF-8') ?>)'>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                <div style="font-size: 9px; color: #8b949e; font-weight: 800;">
                                    <?= $b['client_user_id'] ? 'CLIENT' : 'GUEST' ?>
                                </div>
                                <?php
                                $cVal = $b['portfolio_consent'] ?? 'Pending';
                                $cColor = '#8b949e'; // default grey
                                if ($cVal === 'Granted') $cColor = '#10b981'; // green
                                elseif ($cVal === 'Restricted') $cColor = '#fbbf24'; // yellow
                                elseif ($cVal === 'Denied') $cColor = '#ef4444'; // red
                                ?>
                                <div style="font-size: 9px; color: <?= $cColor ?>; font-weight: 700; background: rgba(255,255,255,0.03); padding: 2px 6px; border-radius: 4px; border: 1px solid <?= $cColor ?>44;" title="Portfolio Consent Choice">
                                    CONSENT: <?= strtoupper($cVal) ?>
                                </div>
                                <div style="font-size: 9px; color: <?= $pColor ?>; font-weight: 700;">
                                    <?= strtoupper(str_replace('_', ' ', $pStatus)) ?>
                                </div>
                            </div>
                            <div style="font-weight: 700; font-size: 14px; color: #fff; margin-bottom: 2px;"><?= htmlspecialchars($b['client_name']) ?></div>
                            <div style="font-size: 11px; color: var(--accent); margin-bottom: 10px;"><?= htmlspecialchars($b['package_name'] ?: 'Custom Package') ?></div>
                            
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 8px; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 8px;">
                                <div style="font-size: 12px; color: #10b981; font-weight: 700;">
                                    &#8369;<?= number_format($b['reservation_fee'] ?? 0, 2) ?>
                                </div>
                                <div style="font-size: 10px; color: #9ca3af;">
                                    📅 <?= date('M j', strtotime($b['shoot_date'])) ?>
                                </div>
                            </div>

                            <?php
                            $pkgPriceCard = (float)($b['package_price'] ?? 0);
                            $amtPaidCard = (float)($b['reservation_fee'] ?? 0);
                            $balanceCard = $pkgPriceCard - $amtPaidCard;
                            if (($pStatus === 'Downpayment' || $pStatus === 'Partial Payment') && $balanceCard > 0): ?>
                                <div style="margin-top: 8px; background: rgba(239,68,68,0.08); border: 1px solid rgba(239,68,68,0.2); border-radius: 6px; padding: 5px 8px; display: flex; justify-content: space-between; align-items: center;">
                                    <span style="font-size: 9px; color: #ef4444; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">Balance Due</span>
                                    <span style="font-size: 11px; color: #ef4444; font-weight: 800;">&#8369;<?= number_format($balanceCard, 2) ?></span>
                                </div>
                            <?php elseif ($pStatus === 'Full Payment'): ?>
                                <div style="margin-top: 8px; background: rgba(16,185,129,0.08); border: 1px solid rgba(16,185,129,0.2); border-radius: 6px; padding: 5px 8px; text-align: center;">
                                    <span style="font-size: 9px; color: #10b981; font-weight: 700;">&#10003; FULLY PAID</span>
                                </div>
                            <?php endif; ?>

                            <div style="margin-top: 10px; display: flex; gap: 5px;">
                                <select style="flex: 2; min-width: 0; font-size: 10px; padding: 4px; background: #111; border: 1px solid #333; color: #fff; border-radius: 4px;" onchange="updateBookingStatus(<?= $b['id'] ?>, this.value); event.stopPropagation();" onclick="event.stopPropagation();">
                                    <option value="INQUIRY" <?= ($s === 'INQUIRY' || $s === 'PENDING') ? 'selected' : '' ?>>Booking</option>
                                    <option value="CONFIRMED" <?= ($s === 'CONFIRMED' || $s === 'RESERVED') ? 'selected' : '' ?>>Reserved</option>
                                    <option value="IN_PROGRESS" <?= $s === 'IN_PROGRESS' ? 'selected' : '' ?>>Logistics</option>
                                    <option value="COMPLETED" <?= $s === 'COMPLETED' ? 'selected' : '' ?>>Completed</option>
                                </select>
                                <button class="btn" style="flex: 1; font-size: 9px; padding: 4px; background: #374151;" onclick='showBookingDetails(<?= htmlspecialchars(json_encode($b), ENT_QUOTES, 'UTF-8') ?>); event.stopPropagation();'>Info</button>
                            </div>

                            <?php if(!empty($b['receipt_url'])): ?>
                                <button class="btn" style="margin-top: 8px; width: 100%; font-size: 10px; padding: 5px; background: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.2);" onclick="sendReceiptToChat(<?= $b['id'] ?>, '<?= $b['receipt_url'] ?>', <?= $b['client_user_id'] ?: 'null' ?>); event.stopPropagation();">
                                    Send Receipt
                                </button>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                    <?php if(empty($stageBookings)): ?>
                        <p style="text-align: center; color: #444; font-size: 11px; margin-top: 20px;">No bookings in this stage</p>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Custom Calendar View -->
        <div id="calendarView" class="hidden">
            <div class="custom-calendar">
                <div class="cal-header">
                    <button class="btn btn-outline" onclick="changeMonth(-1)">←</button>
                    <h3 id="currentMonthYear" style="margin: 0; color: #fff;">Month Year</h3>
                    <button class="btn btn-outline" onclick="changeMonth(1)">→</button>
                </div>
                <div class="cal-grid">
                    <div class="cal-day-label">SUN</div>
                    <div class="cal-day-label">MON</div>
                    <div class="cal-day-label">TUE</div>
                    <div class="cal-day-label">WED</div>
                    <div class="cal-day-label">THU</div>
                    <div class="cal-day-label">FRI</div>
                    <div class="cal-day-label">SAT</div>
                </div>
                <div id="calendarBody" class="cal-grid" style="border-top: none;">
                    <!-- JS Generated -->
                </div>
            </div>
        </div>

        <div class="section-header" style="margin-top: var(--spacing-xl);">
            <h2>Recent History</h2>
        </div>
        <div class="glass-panel" style="padding: 0; overflow: hidden;">
            <div class="table-container">
            <table class="responsive">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Package</th>
                        <th>Status</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($bookings as $b): ?>
                    <tr>
                        <td><?= date('M j, Y', strtotime($b['shoot_date'])) ?></td>
                        <td><?= htmlspecialchars($b['client_name']) ?></td>
                        <td><?= htmlspecialchars($b['package_name'] ?: 'Custom Package') ?></td>
                        <td>
                            <?php 
                                $s = strtoupper($b['status']);
                                $mapped = ($s === 'INQUIRY' || $s === 'PENDING' || empty($s)) ? 'Booking' : 
                                          ($s === 'CONFIRMED' || $s === 'RESERVED' ? 'Reserved' : 
                                          ($s === 'LOGISTICS' || $s === 'IN_PROGRESS' ? 'Logistics' : 
                                          ($s === 'COMPLETED' ? 'Completed' : 
                                          ($s === 'CANCELLED' ? 'Cancelled' : 'Booking'))));
                                
                                $color = ($mapped === 'Reserved') ? '#10b981' : (($mapped === 'Booking') ? '#f59e0b' : (($mapped === 'Logistics') ? '#60a5fa' : '#8b949e'));
                            ?>
                            <span style="font-size: 10px; padding: 2px 6px; border-radius: 4px; background: rgba(255,255,255,0.05); color: <?= $color ?>; border: 1px solid <?= $color ?>33; font-weight: 600;">
                                <?= $mapped ?>
                            </span>
                        </td>
                        <td style="color: #10b981; font-weight: 600;">&#8369;<?= number_format($b['reservation_fee'] ?? 0, 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>

    <!-- Manual Booking Modal -->
    <div id="bookingModal" class="modal-overlay">
        <div class="modal">
            <div class="modal-header">
                <h3 style="margin: 0;">Manual Booking</h3>
                <span style="cursor: pointer;" onclick="closeModal('bookingModal')">✕</span>
            </div>
            <form id="manualBookingForm">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Customer</label>
                        <select name="customer_id" required>
                            <option value="">Select Client</option>
                            <?php foreach($allUsers as $u): ?>
                                <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['first_name'].' '.$u['last_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Package</label>
                        <select name="package_id" required>
                            <option value="">Select Package</option>
                            <?php foreach($packages as $p): ?>
                                <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?> - ₱<?= number_format($p['price'], 2) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Date</label>
                        <input type="date" name="booking_date" required value="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="form-group">
                        <label>Notes</label>
                        <textarea name="notes" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" onclick="closeModal('bookingModal')">Cancel</button>
                    <button type="submit" class="btn">Confirm Booking</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Booking Details Modal -->
    <div id="detailsModal" class="modal-overlay">
        <div class="modal modal-large">
            <div class="modal-header">
                <h3 style="margin: 0;">Shoot Intelligence</h3>
                <span style="cursor: pointer;" onclick="closeModal('detailsModal')">✕</span>
            </div>
            <div id="detailsContent" class="modal-body">
                <!-- Dynamically populated -->
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline" onclick="closeModal('detailsModal')">Close</button>
            </div>
        </div>
    </div>

    <script>
        async function updateBookingStatus(bookingId, status) {
            try {
                const res = await fetch('/current-system/api/studio/operations/client-booking/update', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({ booking_id: bookingId, status: status })
                });
                const data = await res.json();
                if (data.status === 'success') {
                    location.reload();
                } else {
                    alert('Error updating status: ' + data.message);
                }
            } catch (e) {
                alert('Network error while updating status.');
            }
        }

        function showBookingDetails(b) {
            const content = document.getElementById('detailsContent');
            const shootDate = new Date(b.shoot_date).toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });

            const packagePrice = parseFloat(b.package_price || 0);
            const amtPaid = parseFloat(b.reservation_fee || 0);
            const balance = packagePrice - amtPaid;
            const payStatus = b.payment_status || 'pending';

            const payStatusColor = payStatus === 'Full Payment' ? '#10b981' :
                                   (payStatus === 'Downpayment' || payStatus === 'Partial Payment') ? '#3b82f6' : '#f59e0b';

            // Financial breakdown section
            let financialHtml = '';
            if (packagePrice > 0) {
                financialHtml = `
                    <div style="background: rgba(16,185,129,0.03); padding: 15px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.05); margin-top: 4px;">
                        <div style="font-size: 11px; color: #8b949e; text-transform: uppercase; font-weight: 700; margin-bottom: 12px; letter-spacing: 0.5px;">Payment Breakdown</div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 13px;">
                            <span style="color: #8b949e;">Total Package Price</span>
                            <span style="font-weight: 600; color: #fff;">&#8369;${packagePrice.toLocaleString(undefined, {minimumFractionDigits: 2})}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 13px;">
                            <span style="color: #8b949e;">Amount Collected</span>
                            <span style="font-weight: 700; color: #10b981;">&#8369;${amtPaid.toLocaleString(undefined, {minimumFractionDigits: 2})}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding-top: 8px; border-top: 1px dashed rgba(255,255,255,0.08); font-size: 14px;">
                            <span style="font-weight: 700; color: #fff;">Remaining Balance</span>
                            <span style="font-weight: 800; color: ${balance > 0 ? '#ef4444' : '#10b981'}; font-size: 16px;">${balance <= 0 ? '&#10003; FULLY PAID' : '&#8369;' + balance.toLocaleString(undefined, {minimumFractionDigits: 2})}</span>
                        </div>
                    </div>
                `;
            }
            
            const html = `
                <div style="display: grid; gap: 20px;">
                    <div style="display: flex; gap: 15px; align-items: center; background: rgba(16, 185, 129, 0.05); padding: 15px; border-radius: 12px; border: 1px solid rgba(16, 185, 129, 0.1);">
                        <div style="font-size: 32px;">👤</div>
                        <div>
                            <div style="font-size: 14px; color: #9ca3af;">Client Name</div>
                            <div style="font-size: 18px; font-weight: 700; color: #fff;">${b.client_name}</div>
                            ${b.client_user_id ? '<div style="font-size: 11px; color: #10b981; margin-top: 2px;">Registered Client</div>' : '<div style="font-size: 11px; color: #9ca3af; margin-top: 2px;">Guest Booking</div>'}
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div style="background: rgba(255,255,255,0.03); padding: 15px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.05);">
                            <div style="font-size: 11px; color: #8b949e; text-transform: uppercase;">Shoot Date</div>
                            <div style="font-weight: 600; color: #fff;">${shootDate}</div>
                        </div>
                        <div style="background: rgba(255,255,255,0.03); padding: 15px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.05);">
                            <div style="font-size: 11px; color: #8b949e; text-transform: uppercase;">Shoot Time</div>
                            <div style="font-weight: 600; color: #fff;">${b.shoot_time === '00:00:00' ? 'Not Set' : b.shoot_time}</div>
                        </div>
                    </div>

                    <div style="background: rgba(16, 185, 129, 0.03); padding: 15px; border-radius: 12px; border: 1px solid rgba(16, 185, 129, 0.1);">
                        <div style="font-size: 11px; color: #8b949e; text-transform: uppercase; margin-bottom: 5px;">Service Package</div>
                        <div style="font-size: 16px; font-weight: 700; color: #10b981;">${b.package_name || 'Custom Package'}</div>
                    </div>

                    <div style="background: rgba(255,255,255,0.03); padding: 15px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.05);">
                        <div style="font-size: 11px; color: #8b949e; text-transform: uppercase; margin-bottom: 5px;">Venue / Logistics Notes</div>
                        <p style="margin: 0; color: #e5e7eb; font-size: 13px; line-height: 1.5;">${b.venue || 'No specific venue or notes provided by client.'}</p>
                        <div style="background: rgba(255,255,255,0.03); padding: 15px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.05); margin-top: 15px;">
                        <div style="font-size: 11px; color: #8b949e; text-transform: uppercase; margin-bottom: 10px;">Client Portfolio Consent</div>
                        ${(() => {
                            const cv = b.portfolio_consent || 'Pending';
                            const map = {
                                'Granted':    { icon: '🟢', color: '#10b981', bg: 'rgba(16, 185, 129, 0.08)', border: 'rgba(16, 185, 129, 0.25)' },
                                'Restricted': { icon: '🟡', color: '#fbbf24', bg: 'rgba(245, 158, 11, 0.08)', border: 'rgba(245, 158, 11, 0.25)' },
                                'Denied':     { icon: '🔴', color: '#ef4444', bg: 'rgba(239, 68, 68, 0.08)',  border: 'rgba(239, 68, 68, 0.25)' },
                                'Pending':    { icon: '⏳', color: '#8b949e', bg: 'rgba(255,255,255,0.03)',   border: 'rgba(255,255,255,0.08)' }
                            };
                            const s = map[cv] || map['Pending'];
                            let html = `
                                <div style="display: flex; align-items: center; gap: 10px; padding: 12px; border-radius: 10px; background: ${s.bg}; border: 1px solid ${s.border};">
                                    <span style="font-size: 20px;">${s.icon}</span>
                                    <div>
                                        <div style="font-size: 15px; font-weight: 700; color: ${s.color};">${cv}</div>
                                        <div style="font-size: 10px; color: #6b7280; margin-top: 2px;">Set by client · Read-only</div>
                                    </div>
                                </div>`;
                            if (cv === 'Restricted' && b.portfolio_constraints) {
                                html += `
                                <div style="margin-top: 10px; padding: 10px; background: rgba(245, 158, 11, 0.04); border: 1px solid rgba(245, 158, 11, 0.12); border-radius: 8px;">
                                    <div style="font-size: 10px; color: #fbbf24; text-transform: uppercase; font-weight: 700; margin-bottom: 4px;">Client Constraints</div>
                                    <div style="font-size: 13px; color: #e5e7eb; line-height: 1.5;">${b.portfolio_constraints}</div>
                                </div>`;
                            }
                            return html;
                        })()}
                    </div>
                    </div>

                    <div style="border-top: 1px dashed rgba(255,255,255,0.1); padding-top: 16px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                        <span style="color: #8b949e; font-size: 13px;">Payment Status</span>
                        <span style="text-transform: uppercase; font-size: 12px; font-weight: 700; padding: 4px 10px; border-radius: 8px; background: ${payStatusColor}22; color: ${payStatusColor};">${payStatus}</span>
                    </div>

                    ${financialHtml}

                    ${b.receipt_url ? `
                        <a href="${b.receipt_url}" target="_blank" style="display: block; text-align: center; padding: 12px; background: rgba(139, 92, 246, 0.1); border: 1px solid rgba(139, 92, 246, 0.2); border-radius: 10px; color: #a78bfa; text-decoration: none; font-weight: 600;">
                            &#128196; View Digital Receipt
                        </a>
                    ` : ''}
                </div>
            `;
            content.innerHTML = html;
            
            // Set up active consent state tracker
            activeConsentVal = b.portfolio_consent || 'Granted';

            openModal('detailsModal');
        }

        let activeConsentVal = 'Granted';
        window.selectConsentOption = function(val) {
            activeConsentVal = val;
            
            // Toggle container for constraints
            const container = document.getElementById('consentConstraintsContainer');
            if (container) {
                container.style.display = val === 'Restricted' ? 'block' : 'none';
            }
            
            // Highlight selected option
            const options = ['Granted', 'Restricted', 'Denied'];
            const colors = { Granted: 'var(--accent)', Restricted: '#fbbf24', Denied: '#ef4444' };
            const bgs = { Granted: 'rgba(16, 185, 129, 0.08)', Restricted: 'rgba(245, 158, 11, 0.08)', Denied: 'rgba(239, 68, 68, 0.08)' };
            
            options.forEach(opt => {
                const el = document.getElementById('btn-consent-' + opt);
                if (el) {
                    if (opt === val) {
                        el.style.borderColor = colors[opt];
                        el.style.background = bgs[opt];
                        el.style.color = '#fff';
                    } else {
                        el.style.borderColor = 'rgba(255,255,255,0.08)';
                        el.style.background = 'rgba(255,255,255,0.01)';
                        el.style.color = '#8b949e';
                    }
                }
            });
        };

        window.saveConsentSetting = async function(bookingId) {
            const constraints = document.getElementById('consentConstraintsInput')?.value || '';
            const btn = document.getElementById('btnSaveConsent');
            if (!btn) return;
            
            btn.disabled = true;
            btn.textContent = 'Saving...';
            
            try {
                const res = await fetch('/current-system/api/studio/operations/client-booking/update-consent', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({
                        booking_id: bookingId,
                        portfolio_consent: activeConsentVal,
                        portfolio_constraints: constraints
                    })
                });
                const result = await res.json();
                if (result.status === 'success') {
                    alert('Consent preference updated successfully!');
                    location.reload();
                } else {
                    alert(result.message || 'Error updating consent.');
                    btn.disabled = false;
                    btn.textContent = 'Update Consent Settings';
                }
            } catch (e) {
                alert('Network error while updating consent.');
                btn.disabled = false;
                btn.textContent = 'Update Consent Settings';
            }
        };

        // Data from PHP
        const bookingsData = <?= json_encode($bookings ?: []) ?>;
        let currentDate = new Date();

        function showView(view) {
            const pv = document.getElementById('pipelineView');
            const cv = document.getElementById('calendarView');
            const bp = document.getElementById('btnPipeline');
            const bc = document.getElementById('btnCalendar');

            if (view === 'pipeline') {
                pv.classList.remove('hidden');
                cv.classList.add('hidden');
                bp.classList.add('active');
                bc.classList.remove('active');
            } else {
                pv.classList.add('hidden');
                cv.classList.remove('hidden');
                bp.classList.remove('active');
                bc.classList.add('active');
                renderCustomCalendar();
            }
        }

        function renderCustomCalendar() {
            const body = document.getElementById('calendarBody');
            const monthYear = document.getElementById('currentMonthYear');
            body.innerHTML = '';

            const year = currentDate.getFullYear();
            const month = currentDate.getMonth();
            
            const firstDay = new Date(year, month, 1).getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            const monthNames = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
            
            monthYear.innerText = `${monthNames[month]} ${year}`;

            // Empty cells before month
            for (let i = 0; i < firstDay; i++) {
                const cell = document.createElement('div');
                cell.className = 'cal-cell other-month';
                body.appendChild(cell);
            }

            // Days of the month
            for (let day = 1; day <= daysInMonth; day++) {
                const cell = document.createElement('div');
                cell.className = 'cal-cell';
                const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                
                // Today highlight
                if (new Date().toDateString() === new Date(year, month, day).toDateString()) {
                    cell.classList.add('today');
                }

                cell.innerHTML = `<div class="cal-date">${day}</div>`;

                // Find bookings for this day
                const dayBookings = bookingsData.filter(b => (b.shoot_date || '').startsWith(dateStr));
                dayBookings.forEach(b => {
                    const event = document.createElement('div');
                    event.className = `cal-event ${b.status.toLowerCase().replace(' ', '')}`;
                    event.innerText = `${b.client_name} - ${b.package_name || 'Custom'}`;
                    event.title = `${b.client_name}\n${b.package_name || 'Custom'}\n${b.status}`;
                    cell.appendChild(event);
                });

                body.appendChild(cell);
            }
        }

        function changeMonth(dir) {
            currentDate.setMonth(currentDate.getMonth() + dir);
            renderCustomCalendar();
        }

        function openModal(id) { document.getElementById(id).style.display = 'block'; }
        function closeModal(id) { document.getElementById(id).style.display = 'none'; }

        // Form Submission
        document.getElementById('manualBookingForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const fd = new FormData(this);
            const res = await fetch('/current-system/api/studio/operations/booking/create', {
                method: 'POST',
                body: new URLSearchParams(fd)
            });
            const data = await res.json();
            if (data.status === 'success') {
                alert('Booking Confirmed!');
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        });

        async function sendReceiptToChat(bookingId, receiptUrl, clientId) {
            if (!clientId) {
                alert('This is a Guest booking. Receipts can only be sent via chat to registered users.');
                return;
            }

            if (!confirm('Send receipt to customer via chat?')) return;

            const fullMessage = `It is a pleasure to serve you! We sincerely appreciate your trust and for choosing our services.\n\nYou can view your receipt here: ${window.location.origin}${receiptUrl}`;

            const fd = new FormData();
            fd.append('receiver_id', clientId);
            fd.append('message_text', fullMessage);

            try {
                const res = await fetch('/current-system/api/messaging/send', {
                    method: 'POST',
                    body: fd
                });
                const result = await res.json();
                if (result.status === 'success') {
                    alert('Receipt and message sent successfully!');
                } else {
                    alert('Failed to send message: ' + result.message);
                }
            } catch (e) {
                alert('Network error while sending receipt.');
            }
        }

        // Initialize
        renderCustomCalendar();
    </script>
</body>
</html>
