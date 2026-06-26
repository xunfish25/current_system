<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Studio Operations | <?= htmlspecialchars($entity['name']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --accent: #10b981; }
        body { background-color: #0d1117; color: #c9d1d9; font-family: 'Inter', sans-serif; margin: 0; padding: 0; }
        .header { background-color: #161b22; padding: 20px 40px; border-bottom: 1px solid #30363d; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { margin: 0; font-size: 20px; font-weight: 600; }
        .header a { color: #58a6ff; text-decoration: none; font-size: 14px; }
        .header a:hover { text-decoration: underline; }
        
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        
        .layout-grid { display: grid; grid-template-columns: 1fr 2fr; gap: 30px; margin-bottom: 30px; }
        
        .panel { background-color: #161b22; border: 1px solid #30363d; border-radius: 8px; padding: 20px; margin-bottom: 20px; }
        .panel h2 { margin-top: 0; font-size: 18px; border-bottom: 1px solid #30363d; padding-bottom: 10px; margin-bottom: 20px; }
        
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-size: 14px; color: #8b949e; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; box-sizing: border-box; padding: 10px; background-color: #0d1117; border: 1px solid #30363d; color: #c9d1d9; border-radius: 6px; font-family: inherit; }
        .form-group textarea { resize: vertical; min-height: 80px; }
        
        .btn { background-color: #238636; color: white; border: none; padding: 10px 15px; border-radius: 6px; cursor: pointer; font-weight: 600; width: 100%; margin-bottom: 10px; }
        .btn:hover { background-color: #2ea043; }

        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #30363d; }
        th { color: #8b949e; font-weight: 600; }
        .badge { display: inline-block; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 600; }
        
        .kanban { display: flex; gap: 15px; overflow-x: auto; padding-bottom: 10px; }
        .kanban-col { background-color: #0d1117; border: 1px solid #30363d; border-radius: 8px; flex: 1; min-width: 250px; padding: 15px; }
        .kanban-col h3 { margin-top: 0; color: #8b949e; font-size: 14px; text-transform: uppercase; border-bottom: 1px solid #30363d; padding-bottom: 10px; }
        
        .card { background-color: #161b22; border: 1px solid #30363d; border-radius: 6px; padding: 15px; margin-bottom: 10px; }
        .card h4 { margin: 0 0 5px 0; color: #ffffff; }
        .card p { margin: 0 0 10px 0; color: #8b949e; font-size: 12px; }
        .card select { width: 100%; padding: 5px; background-color: #0d1117; color: #c9d1d9; border: 1px solid #30363d; border-radius: 4px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Studio Operations</h1>
        <a href="/current-system/studio/dashboard">&larr; Back to Dashboard</a>
    </div>

    <div class="container">
        
        <div class="panel">
            <h2>Booking Pipeline</h2>
            <div class="kanban">
                <?php 
                $stages = ['Booking', 'Reserved', 'Logistics', 'Completed', 'Cancelled'];
                foreach ($stages as $stage): 
                ?>
                <div class="kanban-col">
                    <?php 
                    $stageBookings = array_filter($bookings, function($b) use ($stage) {
                        $s = strtoupper($b['status']);
                        $mapped = ($s === 'INQUIRY' || $s === 'PENDING' || empty($s)) ? 'Booking' : 
                                  ($s === 'CONFIRMED' || $s === 'RESERVED' ? 'Reserved' : 
                                  ($s === 'LOGISTICS' || $s === 'IN_PROGRESS' ? 'Logistics' : 
                                  ($s === 'COMPLETED' ? 'Completed' : 
                                  ($s === 'CANCELLED' ? 'Cancelled' : 'Booking'))));
                        return $mapped === $stage;
                    });
                    $totalStageCount = count($stageBookings);
                    ?>
                    <h3><?= $stage ?> <span style="float: right; opacity: 0.5; font-size: 12px; background: rgba(255,255,255,0.1); padding: 2px 6px; border-radius: 10px;"><?= $totalStageCount ?></span></h3>
                    
                    <?php foreach ($stageBookings as $b): 
                        $s = strtoupper($b['status']);
                        
                        // Define inline helper for backward compatibility/dynamic evaluation
                        if (!function_exists('getGranularPaymentStatus')) {
                            function getGranularPaymentStatus($booking) {
                                $dbStatus = $booking['payment_status'] ?? 'pending';
                                // If the DB already has a granular milestone, trust it completely
                                if (in_array($dbStatus, ['Downpayment', 'Partial Payment', 'Full Payment', 'failed'])) {
                                    return $dbStatus;
                                }
                                // Only infer from reservation_fee for legacy rows where the booking has
                                // already been CONFIRMED or COMPLETED by the webhook but payment_status
                                // was never updated (old data). Never infer for INQUIRY bookings —
                                // they are created with a reservation_fee BEFORE payment is confirmed.
                                $bookingStatus = strtoupper($booking['status'] ?? '');
                                $isConfirmed = in_array($bookingStatus, ['CONFIRMED', 'RESERVED', 'IN_PROGRESS', 'COMPLETED']);
                                if (!$isConfirmed) {
                                    return 'Pending';
                                }
                                $amtPaid = (float)($booking['reservation_fee'] ?? 0);
                                $pkgPrice = (float)($booking['package_price'] ?? 0);
                                if ($amtPaid <= 0) {
                                    return 'Pending';
                                }
                                if ($pkgPrice > 0 && $amtPaid >= $pkgPrice) {
                                    return 'Full Payment';
                                }
                                if ($amtPaid == 1000.00) {
                                    return 'Downpayment';
                                }
                                if ($amtPaid > 1000.00 && $amtPaid < $pkgPrice) {
                                    return 'Partial Payment';
                                }
                                return 'Downpayment'; // confirmed booking with some payment
                            }
                        }
                        
                        $pStatus = getGranularPaymentStatus($b);
                        $pColor = '#f59e0b'; // default orange/warning
                        if ($pStatus === 'Full Payment') {
                            $pColor = '#10b981'; // emerald green
                        } else if ($pStatus === 'Downpayment' || $pStatus === 'Partial Payment') {
                            $pColor = '#3b82f6'; // progress blue
                        }
                        $b['payment_status'] = $pStatus;
                    ?>
                        <div class="card" style="border-left: 3px solid <?= $pColor ?>; position: relative; padding: 15px; margin-bottom: 15px;" onclick='showBookingDetails(<?= htmlspecialchars(json_encode($b), ENT_QUOTES, 'UTF-8') ?>)'>
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                                <div style="font-size: 10px; padding: 2px 6px; border-radius: 4px; background: rgba(255,255,255,0.05); color: #8b949e; font-weight: 700;">
                                    <?= $b['client_user_id'] ? 'CLIENT' : 'GUEST' ?>
                                </div>
                                <div style="font-size: 10px; color: <?= $pColor ?>; font-weight: 700;">
                                    <?= strtoupper(str_replace('_', ' ', $pStatus)) ?>
                                </div>
                            </div>

                            <div style="font-weight: 800; font-size: 15px; margin-bottom: 2px; color: #fff;"><?= htmlspecialchars($b['client_name']) ?></div>
                            <div style="font-size: 12px; color: var(--accent); font-weight: 600; margin-bottom: 8px;">
                                <?= htmlspecialchars($b['package_name'] ?: 'Custom Package') ?>
                            </div>

                            <div style="font-size: 12px; color: #9ca3af; margin-bottom: 10px; display: flex; align-items: center; gap: 5px;">
                                <span>📅 <?= date('M d, Y', strtotime($b['shoot_date'])) ?></span>
                                <?php if ($b['shoot_time'] !== '00:00:00'): ?>
                                    <span style="opacity: 0.5;">|</span>
                                    <span>⏰ <?= date('h:i A', strtotime($b['shoot_time'])) ?></span>
                                <?php endif; ?>
                            </div>
                            
                            <?php if(!empty($b['venue'])): ?>
                            <div style="font-size: 11px; color: #8b949e; background: rgba(16, 185, 129, 0.03); padding: 8px; border-radius: 8px; margin-bottom: 12px; border: 1px dashed rgba(16, 185, 129, 0.2);">
                                📍 <?= htmlspecialchars(substr($b['venue'], 0, 50)) ?><?= strlen($b['venue']) > 50 ? '...' : '' ?>
                            </div>
                            <?php endif; ?>

                            <div style="display: flex; gap: 8px; align-items: center;">
                                <select style="flex: 2; min-width: 0; font-size: 11px; padding: 6px; background: #111; border: 1px solid #333; color: #fff; border-radius: 4px;" onchange="updateBookingStatus(<?= $b['id'] ?>, this.value); event.stopPropagation();" onclick="event.stopPropagation();">
                                    <option value="INQUIRY" <?= ($s === 'INQUIRY' || $s === 'PENDING') ? 'selected' : '' ?>>Booking</option>
                                    <option value="CONFIRMED" <?= ($s === 'CONFIRMED' || $s === 'RESERVED') ? 'selected' : '' ?>>Reserved</option>
                                    <option value="IN_PROGRESS" <?= $s === 'IN_PROGRESS' ? 'selected' : '' ?>>Logistics</option>
                                    <option value="COMPLETED" <?= $s === 'COMPLETED' ? 'selected' : '' ?>>Completed</option>
                                </select>
                                
                                <button class="btn" style="flex: 1; margin: 0; font-size: 10px; padding: 6px; background: #374151; white-space: nowrap;" onclick='showBookingDetails(<?= htmlspecialchars(json_encode($b), ENT_QUOTES, 'UTF-8') ?>); event.stopPropagation();'>
                                    Details
                                </button>
                            </div>

                            <?php if(!empty($b['receipt_url'])): ?>
                                <button class="btn" style="margin-top: 8px; width: 100%; font-size: 10px; padding: 6px; background: #10b98122; color: #10b981; border: 1px solid #10b98144;" onclick="sendReceiptToChat(<?= $b['id'] ?>, '<?= $b['receipt_url'] ?>', <?= $b['client_user_id'] ?: 'null' ?>); event.stopPropagation();">
                                    Send Receipt to Chat
                                </button>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="layout-grid">
            <div class="panel">
                <h2>Create Service Package</h2>
                <form id="packageForm">
                    <div class="form-group">
                        <label>Package Name</label>
                        <input type="text" id="p_name" required>
                    </div>
                    <div class="form-group">
                        <label>Description & Inclusions</label>
                        <textarea id="p_desc" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Price (₱)</label>
                        <input type="number" step="0.01" id="p_price" required>
                    </div>
                    <button type="submit" class="btn">Add Package</button>
                </form>

                <h2 style="margin-top: 30px;">Manual Booking</h2>
                <form id="bookingForm">
                    <div class="form-group">
                        <label>Customer</label>
                        <select id="b_customer" required>
                            <?php foreach ($users as $u): ?>
                                <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['first_name'] . ' ' . $u['last_name'] . ' (' . $u['email'] . ')') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Package</label>
                        <select id="b_package" required>
                            <?php foreach ($packages as $p): ?>
                                <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?> (₱<?= number_format($p['price'], 2) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Scheduled Date</label>
                        <input type="datetime-local" id="b_date" required>
                    </div>
                    <div class="form-group">
                        <label>Notes</label>
                        <textarea id="b_notes"></textarea>
                    </div>
                    <button type="submit" class="btn">Create Booking</button>
                </form>
            </div>

            <div class="panel">
                <h2>Service Catalog</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Package</th>
                            <th>Description</th>
                            <th>Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($packages)): ?>
                            <tr><td colspan="3" style="text-align: center; color: #8b949e;">No packages created.</td></tr>
                        <?php else: ?>
                            <?php foreach ($packages as $p): ?>
                            <tr>
                                <td style="font-weight: 600;"><?= htmlspecialchars($p['name']) ?></td>
                                <td><?= htmlspecialchars($p['description']) ?></td>
                                <td>₱<?= number_format($p['price'], 2) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>

                <h2 style="margin-top: 30px;">Equipment Inventory</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Item Name</th>
                            <th>Quantity</th>
                            <th>Condition</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($inventory)): ?>
                            <tr><td colspan="3" style="text-align: center; color: #8b949e;">No inventory items tracked yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($inventory as $inv): ?>
                            <tr>
                                <td><?= htmlspecialchars($inv['item_name']) ?></td>
                                <td><?= htmlspecialchars($inv['quantity']) ?></td>
                                <td><?= htmlspecialchars($inv['item_condition']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="panel" style="margin-top: 30px;">
            <h2>Recent Booking History</h2>
            <table>
                <thead>
                    <tr>
                        <th>Shoot Date</th>
                        <th>Client Name</th>
                        <th>Package</th>
                        <th>Status</th>
                        <th>Payment Type</th>
                        <th>Amount Paid</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($bookings)): ?>
                        <tr><td colspan="7" style="text-align: center; color: #8b949e;">No booking history available.</td></tr>
                    <?php else: ?>
                        <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td><?= date('M d, Y', strtotime($b['shoot_date'])) ?></td>
                            <td>
                                <div style="font-weight: 600;"><?= htmlspecialchars($b['client_name']) ?></div>
                                <div style="font-size: 11px; color: #8b949e;"><?= htmlspecialchars($b['client_email']) ?></div>
                            </td>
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
                            <td>
                                <span style="font-size: 11px; text-transform: uppercase; color: #8b949e;">
                                    <?= htmlspecialchars(str_replace('_', ' ', $b['payment_type'] ?? 'downpayment')) ?>
                                </span>
                            </td>
                            <td style="color: #10b981; font-weight: 600;">₱<?= number_format($b['reservation_fee'], 2) ?></td>
                            <td>
                                <?php if(!empty($b['receipt_url'])): ?>
                                    <div style="display: flex; gap: 5px; margin-top: 5px;">
                                        <a href="<?= htmlspecialchars($b['receipt_url']) ?>" target="_blank" class="btn btn-outline" style="font-size: 10px; padding: 4px 8px; flex: 1; text-align: center; text-decoration: none; background: #30363d; border-radius: 4px;">View Receipt</a>
                                    </div>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Booking Details Modal -->
    <div id="detailsModal" class="modal-overlay">
        <div class="modal" style="max-width: 600px; padding: 0; overflow: hidden;">
            <div style="background: #1f2937; padding: 20px; border-bottom: 1px solid #374151; display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0;">Booking Intelligence</h3>
                <button onclick="closeModal('detailsModal')" style="background: none; border: none; color: #9ca3af; font-size: 24px; cursor: pointer;">&times;</button>
            </div>
            <div id="detailsContent" style="padding: 24px; max-height: 70vh; overflow-y: auto;">
                <!-- Dynamically populated -->
            </div>
            <div style="background: #111827; padding: 15px 24px; border-top: 1px solid #374151; text-align: right;">
                <button class="btn" onclick="closeModal('detailsModal')" style="background: #4b5563;">Close</button>
            </div>
        </div>
    </div>

    <script>
        function showBookingDetails(b) {
            const content = document.getElementById('detailsContent');
            const shootDate = new Date(b.shoot_date).toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
            
            content.innerHTML = `
                <div style="display: grid; gap: 20px;">
                    <div style="display: flex; gap: 15px; align-items: center; background: rgba(16, 185, 129, 0.05); padding: 15px; border-radius: 12px; border: 1px solid rgba(16, 185, 129, 0.1);">
                        <div style="font-size: 32px;">👤</div>
                        <div>
                            <div style="font-size: 14px; color: #9ca3af;">Client Name</div>
                            <div style="font-size: 18px; font-weight: 700;">${b.client_name}</div>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div style="background: #1f2937; padding: 15px; border-radius: 12px;">
                            <div style="font-size: 12px; color: #9ca3af; text-transform: uppercase;">Shoot Date</div>
                            <div style="font-weight: 600;">${shootDate}</div>
                        </div>
                        <div style="background: #1f2937; padding: 15px; border-radius: 12px;">
                            <div style="font-size: 12px; color: #9ca3af; text-transform: uppercase;">Shoot Time</div>
                            <div style="font-weight: 600;">${b.shoot_time === '00:00:00' ? 'Not Set' : b.shoot_time}</div>
                        </div>
                    </div>

                    <div style="background: #1f2937; padding: 15px; border-radius: 12px;">
                        <div style="font-size: 12px; color: #9ca3af; text-transform: uppercase; margin-bottom: 5px;">Service Package</div>
                        <div style="font-size: 16px; font-weight: 700; color: #10b981;">${b.package_name || 'Custom Package'}</div>
                    </div>

                    <div style="background: #1f2937; padding: 15px; border-radius: 12px;">
                        <div style="font-size: 12px; color: #9ca3af; text-transform: uppercase; margin-bottom: 5px;">Venue / Logistics Notes</div>
                        <p style="margin: 0; color: #e5e7eb; font-size: 14px; line-height: 1.5;">${b.venue || 'No specific venue or notes provided by client.'}</p>
                    </div>

                    <div style="border-top: 1px dashed #374151; padding-top: 20px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                            <span style="color: #9ca3af;">Payment Type</span>
                            <span style="text-transform: capitalize; font-weight: 600;">${b.payment_type || 'downpayment'}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                            <span style="color: #9ca3af;">Payment Status</span>
                            <span style="text-transform: uppercase; font-weight: 700; color: ${b.payment_status === 'Full Payment' ? '#10b981' : (b.payment_status === 'Downpayment' || b.payment_status === 'Partial Payment' ? '#3b82f6' : '#f59e0b')};">${b.payment_status || 'pending'}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="color: #9ca3af;">Amount Collected</span>
                            <span style="font-size: 20px; font-weight: 800; color: #10b981;">&#8369;${parseFloat(b.reservation_fee).toLocaleString(undefined, {minimumFractionDigits: 2})}</span>
                        </div>
                    </div>

                    ${b.receipt_url ? `
                        <a href="${b.receipt_url}" target="_blank" style="display: block; text-align: center; padding: 12px; background: rgba(139, 92, 246, 0.1); border: 1px solid rgba(139, 92, 246, 0.2); border-radius: 10px; color: #a78bfa; text-decoration: none; font-weight: 600;">
                            📄 View Digital Receipt
                        </a>
                    ` : ''}
                </div>
            `;
            openModal('detailsModal');
        }

        function openModal(id) {
            document.getElementById(id).classList.add('active');
        }
        function closeModal(id) {
            document.getElementById(id).classList.remove('active');
        }

        document.getElementById('packageForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const res = await fetch('/current-system/api/studio/operations/package/create', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({
                    name: document.getElementById('p_name').value,
                    description: document.getElementById('p_desc').value,
                    price: document.getElementById('p_price').value
                })
            });
            const result = await res.json();
            if (result.status === 'success') window.location.reload();
            else alert(result.message || 'Error creating package');
        });

        document.getElementById('bookingForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const res = await fetch('/current-system/api/studio/operations/booking/create', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({
                    customer_id: document.getElementById('b_customer').value,
                    package_id: document.getElementById('b_package').value,
                    scheduled_date: document.getElementById('b_date').value,
                    notes: document.getElementById('b_notes').value
                })
            });
            const result = await res.json();
            if (result.status === 'success') window.location.reload();
            else alert(result.message || 'Error creating booking');
        });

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
                    alert('Error: ' + data.message);
                }
            } catch (e) {
                alert('Network error while updating status.');
            }
        }

        async function updateInteractiveStatus(bookingId, status) {
            const res = await fetch('/current-system/api/studio/operations/client-booking/update', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ booking_id: bookingId, status: status })
            });
            const result = await res.json();
            if (result.status === 'success') window.location.reload();
            else alert(result.message || 'Error updating interactive status');
        }

        async function generateReceipt(bookingId) {
            if (!confirm('Generate/Regenerate receipt for this booking?')) return;
            
            try {
                const res = await fetch('/current-system/api/studio/finance/booking/receipt/generate', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({ booking_id: bookingId })
                });
                const result = await res.json();
                if (result.status === 'success') {
                    alert('Receipt generated successfully!');
                    window.location.reload();
                } else {
                    alert(result.message || 'Error generating receipt.');
                }
            } catch (e) {
                alert('Network error.');
            }
        }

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
    </script>
</body>
</html>
