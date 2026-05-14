<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking & Pipeline Management | <?= htmlspecialchars($entity['name']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --accent: #10b981; }
        body { background-color: #050505; color: #f0f0f0; font-family: 'Inter', sans-serif; margin: 0; padding: 0; }
        .header { background: rgba(22, 22, 26, 0.85); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(255, 255, 255, 0.1); padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { margin: 0; font-size: 20px; font-weight: 600; }
        .header a { color: #10b981; text-decoration: none; font-size: 14px; }
        .header a:hover { text-decoration: underline; }
        
        .container { max-width: 1400px; margin: 40px auto; padding: 0 20px; }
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
        .btn-outline { background: transparent; border: 1px solid #10b981; color: #10b981; }

        /* View Toggle */
        .view-toggle { display: flex; background: rgba(255,255,255,0.05); padding: 4px; border-radius: 8px; gap: 4px; }
        .toggle-btn { padding: 6px 16px; border-radius: 6px; border: none; background: transparent; color: #8b949e; cursor: pointer; font-weight: 600; font-size: 12px; transition: all 0.2s; }
        .toggle-btn.active { background: #10b981; color: #fff; }

        /* Pipeline */
        .pipeline { display: flex; gap: 20px; overflow-x: auto; padding: 10px 0; }
        .pipeline-stage { flex: 1; min-width: 250px; background: rgba(255,255,255,0.02); border-radius: 8px; padding: 15px; border: 1px solid rgba(255,255,255,0.05); }
        .pipeline-stage h3 { margin: 0 0 15px 0; font-size: 14px; text-transform: uppercase; color: #8b949e; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 10px; }
        .booking-card { background: rgba(22, 27, 34, 0.8); border-radius: 6px; padding: 12px; margin-bottom: 10px; border-left: 3px solid #10b981; border: 1px solid rgba(255,255,255,0.05); }
        .booking-card h4 { margin: 0 0 5px 0; font-size: 13px; color: #ffffff; }
        .booking-card p { margin: 0; font-size: 11px; color: #8b949e; }

        /* Custom Calendar Styles */
        .custom-calendar { background: rgba(13, 17, 23, 0.6); border-radius: 12px; border: 1px solid rgba(255, 255, 255, 0.1); padding: 20px; }
        .cal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .cal-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 1px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.1); }
        .cal-day-label { background: rgba(22, 27, 34, 0.8); padding: 10px; text-align: center; font-size: 12px; font-weight: 600; color: #8b949e; }
        .cal-cell { background: #0d1117; min-height: 100px; padding: 5px; position: relative; }
        .cal-cell.today { background: rgba(16, 185, 129, 0.05); }
        .cal-cell.other-month { opacity: 0.3; }
        .cal-date { font-size: 12px; color: #8b949e; margin-bottom: 5px; }
        .cal-event { 
            font-size: 10px; 
            padding: 4px 6px; 
            border-radius: 3px; 
            margin-bottom: 2px; 
            white-space: nowrap; 
            overflow: hidden; 
            text-overflow: ellipsis;
            cursor: pointer;
        }
        .cal-event.inquiry { background: #451a03; color: #fbbf24; border-left: 2px solid #fbbf24; }
        .cal-event.confirmed { background: #065f46; color: #34d399; border-left: 2px solid #34d399; }
        .cal-event.progress { background: #1e3a8a; color: #60a5fa; border-left: 2px solid #60a5fa; }

        /* Table Styles */
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid rgba(255, 255, 255, 0.1); }
        th { background: rgba(255, 255, 255, 0.05); font-weight: 600; color: #ffffff; font-size: 13px; }
        td { color: #c9d1d9; font-size: 13px; }

        /* Modal */
        .modal { display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); backdrop-filter: blur(4px); }
        .modal-content { background: #0d1117; margin: 5% auto; width: 90%; max-width: 500px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.1); overflow: hidden; }
        .modal-header { padding: 20px; border-bottom: 1px solid rgba(255,255,255,0.1); display: flex; justify-content: space-between; align-items: center; }
        .modal-body { padding: 20px; }
        .modal-footer { padding: 15px 20px; background: rgba(255,255,255,0.02); display: flex; justify-content: flex-end; gap: 10px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-size: 13px; color: #8b949e; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 10px; background: #050505; border: 1px solid rgba(255,255,255,0.1); border-radius: 6px; color: #fff; font-size: 14px; }

        .hidden { display: none !important; }
    </style>
</head>
<body>
    <div class="header">
        <h1><?= htmlspecialchars($entity['name']) ?> | Operations</h1>
        <a href="/current-system/studio/dashboard">← Dashboard</a>
    </div>

    <div class="container">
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
                    <?php foreach($stageBookings as $b): $s = strtoupper($b['status']); ?>
                        <div class="booking-card" style="border-left: 3px solid <?= $b['payment_status'] === 'paid' ? '#10b981' : '#f59e0b' ?>; cursor: pointer; position: relative; padding: 15px; margin-bottom: 15px;" onclick='showBookingDetails(<?= htmlspecialchars(json_encode($b), ENT_QUOTES, 'UTF-8') ?>)'>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                <div style="font-size: 9px; color: #8b949e; font-weight: 800;">
                                    <?= $b['client_user_id'] ? 'CLIENT' : 'GUEST' ?>
                                </div>
                                <div style="font-size: 9px; color: <?= $b['payment_status'] === 'paid' ? '#10b981' : '#f59e0b' ?>; font-weight: 700;">
                                    <?= strtoupper($b['payment_status'] ?: 'unpaid') ?>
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

        <div class="section-header" style="margin-top: 40px;">
            <h2>Recent History</h2>
        </div>
        <div class="glass-panel" style="padding: 0; overflow: hidden;">
            <table>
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

    <!-- Manual Booking Modal -->
    <div id="bookingModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 style="margin: 0; color: #fff;">Manual Booking</h3>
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
    <div id="detailsModal" class="modal">
        <div class="modal-content" style="max-width: 600px; background: #0d1117;">
            <div class="modal-header">
                <h3 style="margin: 0; color: #fff;">Shoot Intelligence</h3>
                <span style="cursor: pointer;" onclick="closeModal('detailsModal')">✕</span>
            </div>
            <div id="detailsContent" class="modal-body" style="max-height: 70vh; overflow-y: auto;">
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
            
            content.innerHTML = `
                <div style="display: grid; gap: 20px;">
                    <div style="display: flex; gap: 15px; align-items: center; background: rgba(16, 185, 129, 0.05); padding: 15px; border-radius: 12px; border: 1px solid rgba(16, 185, 129, 0.1);">
                        <div style="font-size: 32px;">👤</div>
                        <div>
                            <div style="font-size: 14px; color: #9ca3af;">Client Name</div>
                            <div style="font-size: 18px; font-weight: 700; color: #fff;">${b.client_name}</div>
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
                    </div>

                    <div style="border-top: 1px dashed rgba(255,255,255,0.1); padding-top: 20px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                            <span style="color: #8b949e; font-size: 13px;">Payment Status</span>
                            <span style="text-transform: uppercase; font-size: 12px; font-weight: 700; color: ${b.payment_status === 'paid' ? '#10b981' : '#f59e0b'};">
                                ${b.payment_status || 'unpaid'}
                            </span>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="color: #8b949e; font-size: 13px;">Amount Collected</span>
                            <span style="font-size: 20px; font-weight: 800; color: #10b981;">&#8369;${parseFloat(b.reservation_fee || 0).toLocaleString(undefined, {minimumFractionDigits: 2})}</span>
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
