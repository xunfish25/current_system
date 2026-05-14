<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings | Heartifact</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #050505;
            --surface: #111111;
            --surface-hover: #161616;
            --border: rgba(255, 255, 255, 0.08);
            --text-main: #f0f0f0;
            --text-muted: #9ca3af;
            --accent: #10b981;
            --accent-glow: rgba(16, 185, 129, 0.2);
            --danger: #ef4444;
            --warning: #f59e0b;
        }

        body {
            margin: 0;
            padding: 0;
            background-color: var(--bg-dark);
            color: var(--text-main);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
        }

        .navbar {
            background: rgba(10, 10, 10, 0.85);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            padding: 16px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .brand {
            font-size: 22px;
            font-weight: 700;
            background: linear-gradient(to right, #fff, #9ca3af);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-decoration: none;
            letter-spacing: -0.5px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .header-section {
            margin-bottom: 40px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }

        .header-section h1 {
            font-size: 36px;
            font-weight: 800;
            margin: 0 0 8px 0;
            letter-spacing: -1px;
        }

        .header-section p {
            color: var(--text-muted);
            margin: 0;
            font-size: 16px;
        }

        .booking-grid {
            display: grid;
            gap: 20px;
        }

        .booking-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .booking-card:hover {
            background: var(--surface-hover);
            border-color: rgba(255, 255, 255, 0.15);
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
        }

        .studio-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .studio-logo {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            background: #222;
            object-fit: cover;
            border: 1px solid var(--border);
        }

        .details h3 {
            margin: 0 0 4px 0;
            font-size: 18px;
            font-weight: 700;
        }

        .details .pkg-name {
            color: var(--accent);
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            display: block;
        }

        .shoot-meta {
            display: flex;
            gap: 16px;
            color: var(--text-muted);
            font-size: 13px;
        }

        .shoot-meta span {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .status-section {
            text-align: right;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 12px;
        }

        .status-badge {
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-Reserved, .status-CONFIRMED, .status-RESERVED { background: rgba(16, 185, 129, 0.1); color: var(--accent); }
        .status-Booking, .status-INQUIRY, .status-PENDING { background: rgba(245, 158, 11, 0.1); color: var(--warning); }
        .status-Logistics, .status-IN_PROGRESS { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }
        .status-Completed, .status-COMPLETED { background: rgba(139, 92, 246, 0.1); color: #a78bfa; }
        .status-CANCELLED { background: rgba(239, 68, 68, 0.1); color: var(--danger); }

        .actions {
            display: flex;
            gap: 10px;
        }

        .btn-action {
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            border: 1px solid transparent;
        }

        .btn-receipt {
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
            border-color: var(--border);
        }

        .btn-receipt:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: #fff;
        }

        .btn-chat {
            background: var(--accent);
            color: #000;
        }

        .btn-chat:hover {
            background: #14d392;
            transform: scale(1.02);
        }

        .empty-state {
            text-align: center;
            padding: 80px 20px;
            background: var(--surface);
            border-radius: 24px;
            border: 1px dashed var(--border);
        }

        .empty-state h3 { font-size: 24px; margin-bottom: 12px; }
        .empty-state p { color: var(--text-muted); margin-bottom: 24px; }
        
        .btn-browse {
            display: inline-block;
            background: var(--accent);
            color: #000;
            padding: 14px 30px;
            border-radius: 12px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 10px 20px var(--accent-glow);
            transition: all 0.2s;
        }

        .btn-browse:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px var(--accent-glow);
        }

        @media (max-width: 768px) {
            .booking-card { flex-direction: column; align-items: flex-start; gap: 20px; }
            .status-section { text-align: left; align-items: flex-start; width: 100%; }
            .actions { width: 100%; }
            .btn-action { flex: 1; justify-content: center; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="/current-system/homepage" class="brand">Heartifact</a>
        <div style="display: flex; gap: 20px;">
            <a href="/current-system/chats" style="color: var(--text-muted); text-decoration: none; font-size: 14px; font-weight: 500;">Messages</a>
            <a href="/current-system/logout" style="color: var(--danger); text-decoration: none; font-size: 14px; font-weight: 500;">Sign Out</a>
        </div>
    </nav>

    <div class="container">
        <div class="header-section">
            <div>
                <h1>My Bookings</h1>
                <p>Manage your studio reservations and viewing receipts.</p>
            </div>
            <div style="color: var(--text-muted); font-size: 14px; font-weight: 500;">
                Total: <?= count($bookings) ?>
            </div>
        </div>

        <div class="booking-grid">
            <?php if (empty($bookings)): ?>
                <div class="empty-state">
                    <div style="font-size: 64px; margin-bottom: 20px;">📸</div>
                    <h3>No bookings yet</h3>
                    <p>Discover beautiful studios in Davao and book your first session today.</p>
                    <a href="/current-system/homepage" class="btn-browse">Browse Studios</a>
                </div>
            <?php else: ?>
                <?php foreach ($bookings as $b): ?>
                    <div class="booking-card" style="cursor: pointer;" onclick='showBookingDetails(<?= htmlspecialchars(json_encode($b), ENT_QUOTES, 'UTF-8') ?>)'>
                        <div class="studio-info">
                            <?php if ($b['studio_logo']): ?>
                                <img src="<?= $b['studio_logo'] ?>" class="studio-logo" alt="Studio Logo">
                            <?php else: ?>
                                <div class="studio-logo" style="display:flex;align-items:center;justify-content:center;font-size:24px;">🏢</div>
                            <?php endif; ?>
                            
                            <div class="details">
                                <h3><?= htmlspecialchars($b['studio_name']) ?></h3>
                                <span class="pkg-name"><?= htmlspecialchars($b['package_name'] ?: 'Custom Package') ?></span>
                                <div class="shoot-meta">
                                    <span>📅 <?= date('M d, Y', strtotime($b['shoot_date'])) ?></span>
                                    <?php if ($b['shoot_time'] !== '00:00:00'): ?>
                                        <span>⏰ <?= date('h:i A', strtotime($b['shoot_time'])) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="status-section">
                            <?php 
                                $s = strtoupper($b['status']);
                                $mapped = ($s === 'INQUIRY' || $s === 'PENDING' || empty($s)) ? 'Booking' : 
                                          ($s === 'CONFIRMED' || $s === 'RESERVED' ? 'Reserved' : 
                                          ($s === 'LOGISTICS' || $s === 'IN_PROGRESS' ? 'Logistics' : 
                                          ($s === 'COMPLETED' ? 'Completed' : 
                                          ($s === 'CANCELLED' ? 'Cancelled' : 'Booking'))));
                            ?>
                            <span class="status-badge status-<?= $mapped ?>">
                                <?= $mapped ?>
                            </span>
                            
                            <div class="actions">
                                <?php if (!empty($b['receipt_url'])): ?>
                                    <a href="<?= htmlspecialchars($b['receipt_url']) ?>" target="_blank" class="btn-action btn-receipt">
                                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
                                        Receipt
                                    </a>
                                <?php endif; ?>
                                
                                <a href="/current-system/chats" class="btn-action btn-chat">
                                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/></svg>
                                    Message
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Details Modal -->
    <div id="detailsModal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.85); backdrop-filter: blur(8px); align-items: center; justify-content: center;">
        <div style="background: var(--surface); width: 90%; max-width: 500px; border-radius: 24px; border: 1px solid var(--border); overflow: hidden; position: relative; animation: modalIn 0.3s cubic-bezier(0.16, 1, 0.3, 1);">
            <div style="padding: 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
                <h2 style="margin: 0; font-size: 20px; font-weight: 700;">Booking Intelligence</h2>
                <button onclick="closeModal()" style="background: none; border: none; color: var(--text-muted); cursor: pointer; font-size: 20px;">✕</button>
            </div>
            <div id="modalBody" style="padding: 32px;">
                <!-- Content goes here -->
            </div>
            <div style="padding: 20px; background: rgba(255,255,255,0.02); display: flex; justify-content: center;">
                <button onclick="closeModal()" style="background: var(--surface); color: #fff; border: 1px solid var(--border); padding: 10px 30px; border-radius: 12px; font-weight: 600; cursor: pointer;">Close Details</button>
            </div>
        </div>
    </div>

    <style>
        @keyframes modalIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
    </style>

    <script>
        function showBookingDetails(b) {
            const modal = document.getElementById('detailsModal');
            const body = document.getElementById('modalBody');
            
            const shootDate = new Date(b.shoot_date).toLocaleDateString('en-US', { 
                weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' 
            });

            const s = (b.status || '').toUpperCase();
            const mappedStatus = (s === 'INQUIRY' || s === 'PENDING' || s === '') ? 'Booking' : 
                                 (s === 'CONFIRMED' || s === 'RESERVED' ? 'Reserved' : 
                                 (s === 'LOGISTICS' || s === 'IN_PROGRESS' ? 'Logistics' : 
                                 (s === 'COMPLETED' ? 'Completed' : 
                                 (s === 'CANCELLED' ? 'Cancelled' : 'Booking'))));

            body.innerHTML = `
                <div style="display: grid; gap: 24px;">
                    <div style="display: flex; gap: 16px; align-items: center;">
                        <img src="${b.studio_logo || ''}" style="width: 50px; height: 50px; border-radius: 12px; background: #222;" onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%2250%22 height=%2250%22><rect width=%22100%%22 height=%22100%%22 fill=%22%23222%22/><text x=%2250%%22 y=%2250%%22 font-size=%2220%22 text-anchor=%22middle%22 dy=%22.3em%22>🏢</text></svg>'">
                        <div>
                            <div style="font-size: 14px; color: var(--text-muted);">Studio</div>
                            <div style="font-size: 18px; font-weight: 700;">${b.studio_name}</div>
                        </div>
                    </div>

                    <div style="background: rgba(16, 185, 129, 0.05); padding: 16px; border-radius: 16px; border: 1px solid var(--accent-glow);">
                        <div style="font-size: 12px; color: var(--accent); text-transform: uppercase; font-weight: 700; margin-bottom: 4px;">Service Package</div>
                        <div style="font-size: 16px; font-weight: 600;">${b.package_name || 'Custom Package'}</div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div>
                            <div style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; font-weight: 700; margin-bottom: 4px;">Date</div>
                            <div style="font-weight: 600;">${shootDate}</div>
                        </div>
                        <div>
                            <div style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; font-weight: 700; margin-bottom: 4px;">Time</div>
                            <div style="font-weight: 600;">${b.shoot_time === '00:00:00' ? 'To be finalized' : b.shoot_time}</div>
                        </div>
                    </div>

                    <div>
                        <div style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; font-weight: 700; margin-bottom: 4px;">Venue / Logistics</div>
                        <p style="margin: 0; color: #fff; font-size: 14px; line-height: 1.5;">${b.venue || 'No specific venue notes provided.'}</p>
                    </div>

                    <div style="border-top: 1px solid var(--border); padding-top: 20px; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <div style="font-size: 12px; color: var(--text-muted);">Amount Paid</div>
                            <div style="font-size: 20px; font-weight: 800; color: var(--accent);">&#8369;${parseFloat(b.reservation_fee || 0).toLocaleString(undefined, {minimumFractionDigits: 2})}</div>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-size: 12px; color: var(--text-muted);">Current Stage</div>
                            <div style="font-weight: 700; color: var(--accent); text-transform: uppercase;">${mappedStatus}</div>
                        </div>
                    </div>
                </div>
            `;
            modal.style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('detailsModal').style.display = 'none';
        }

        // Close on background click
        window.onclick = function(event) {
            const modal = document.getElementById('detailsModal');
            if (event.target == modal) closeModal();
        }
    </script>
</body>
</html>
