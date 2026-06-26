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
            z-index: 500;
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

        .btn-pay-balance {
            background: linear-gradient(135deg, #10b981, #059669);
            color: #fff;
            font-weight: 700;
            border: none;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .btn-pay-balance:hover {
            background: linear-gradient(135deg, #0ea572, #047857);
            transform: scale(1.03);
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.45);
        }

        .badge-fully-paid {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            background: rgba(16, 185, 129, 0.12);
            color: #10b981;
            border: 1px solid rgba(16, 185, 129, 0.3);
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.3px;
        }

        /* ── Pay Balance Modal ─────────────────────────────────────── */
        #payBalanceModal {
            display: none;
            position: fixed;
            z-index: 2000;
            inset: 0;
            background: rgba(0,0,0,0.88);
            backdrop-filter: blur(10px);
            align-items: center;
            justify-content: center;
        }

        .pb-modal-box {
            background: #111;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 24px;
            width: 90%;
            max-width: 480px;
            overflow: hidden;
            animation: modalIn 0.3s cubic-bezier(0.16,1,0.3,1);
        }

        .pb-modal-header {
            padding: 22px 28px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .pb-modal-header h2 {
            margin: 0;
            font-size: 18px;
            font-weight: 700;
        }

        .pb-modal-body { padding: 28px; }

        .pb-finance-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            font-size: 14px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .pb-finance-row:last-child { border-bottom: none; }
        .pb-finance-row .label { color: var(--text-muted); }
        .pb-finance-row .value { font-weight: 700; }
        .pb-finance-row.balance .value { color: #ef4444; font-size: 18px; }
        .pb-finance-row.paid .value { color: var(--accent); }

        .pb-section-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--text-muted);
            margin: 20px 0 12px 0;
        }

        .pm-grid-pb {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .pm-option-pb { cursor: pointer; }
        .pm-option-pb input[type=radio] { display: none; }

        .pm-card-pb {
            border: 2px solid rgba(255,255,255,0.08);
            border-radius: 12px;
            padding: 14px 10px;
            text-align: center;
            transition: all 0.2s;
            background: rgba(255,255,255,0.02);
        }

        .pm-option-pb input:checked + .pm-card-pb {
            border-color: var(--accent);
            background: rgba(16, 185, 129, 0.1);
        }

        .pm-icon-pb { font-size: 22px; margin-bottom: 4px; }
        .pm-label-pb { font-size: 13px; font-weight: 700; }
        .pm-sub-pb { font-size: 10px; color: var(--text-muted); margin-top: 2px; }

        .pb-modal-footer {
            padding: 18px 28px;
            background: rgba(255,255,255,0.02);
            display: flex;
            gap: 10px;
        }

        .btn-cancel-pb {
            flex: 1;
            padding: 12px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            background: rgba(255,255,255,0.05);
            color: #fff;
            border: 1px solid rgba(255,255,255,0.1);
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-cancel-pb:hover { background: rgba(255,255,255,0.1); }

        .btn-proceed-pb {
            flex: 2;
            padding: 12px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            background: linear-gradient(135deg, #10b981, #059669);
            color: #fff;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(16,185,129,0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-proceed-pb:hover { transform: translateY(-1px); box-shadow: 0 8px 20px rgba(16,185,129,0.4); }
        .btn-proceed-pb:disabled { background: #374151; cursor: not-allowed; transform: none; box-shadow: none; }

        @media (max-width: 768px) {
            .booking-card { flex-direction: column; align-items: flex-start; gap: 20px; }
            .status-section { text-align: left; align-items: flex-start; width: 100%; }
            .actions { width: 100%; }
            .btn-action { flex: 1; justify-content: center; }
            .pm-grid-pb { grid-template-columns: repeat(2, 1fr); }
        }

        /* ── Tabs and Transactions styling ── */
        .tabs-container {
            display: flex;
            gap: 8px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border);
            padding: 6px;
            border-radius: 16px;
            margin-bottom: 30px;
            width: fit-content;
        }

        .tab-btn {
            background: transparent;
            border: none;
            color: var(--text-muted);
            padding: 10px 24px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .tab-btn:hover {
            color: var(--text-main);
            background: rgba(255, 255, 255, 0.05);
        }

        .tab-btn.active {
            background: var(--accent);
            color: #000;
            box-shadow: 0 4px 12px var(--accent-glow);
        }

        .tab-panel {
            display: none;
            animation: fadeIn 0.3s ease-in-out;
        }

        .tab-panel.active-panel {
            display: block;
        }

        .section-header-title {
            font-size: 18px;
            font-weight: 700;
            margin: 30px 0 15px 0;
            color: #fff;
            border-bottom: 1px solid var(--border);
            padding-bottom: 8px;
        }

        .transactions-table-container {
            overflow-x: auto;
            border-radius: 20px;
            border: 1px solid var(--border);
            background: var(--surface);
        }

        .transactions-table {
            width: 100%;
            border-collapse: collapse;
        }

        .transactions-table th, .transactions-table td {
            padding: 16px 20px;
            text-align: left;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
        }

        .transactions-table th {
            background: rgba(255, 255, 255, 0.02);
            color: var(--text-muted);
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .transactions-table tr:last-child td {
            border-bottom: none;
        }

        .tx-amount {
            font-weight: 700;
            color: var(--accent);
        }

        .btn-receipt-small {
            padding: 6px 12px;
            font-size: 12px;
        }

        /* Session reminder notifications */
        .reminder-panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            margin-bottom: 24px;
            overflow: hidden;
        }
        .reminder-panel-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            background: rgba(16, 185, 129, 0.05);
        }
        .reminder-panel-head h2 {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
            color: var(--accent);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .reminder-count-badge {
            background: rgba(16, 185, 129, 0.15);
            color: var(--accent);
            font-size: 11px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 999px;
        }
        .reminder-list {
            max-height: 350px;
            overflow-y: auto;
            padding: 12px;
        }
        .reminder-item {
            padding: 14px 16px;
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,0.06);
            background: rgba(255,255,255,0.02);
            margin-bottom: 8px;
        }
        .reminder-item.unread { border-left: 3px solid var(--accent); }
        .reminder-item h4 { margin: 0 0 6px; font-size: 14px; color: #fff; }
        .reminder-item .reminder-body { font-size: 13px; color: var(--text-muted); line-height: 1.5; }
        .reminder-item .reminder-body a {
            color: var(--accent);
            font-weight: 700;
            text-decoration: none;
        }
        .reminder-item .reminder-body a:hover { text-decoration: underline; }
        .reminder-balance {
            font-family: 'Roboto Mono', monospace;
            color: var(--accent);
            font-weight: 700;
        }
        .reminder-meta { font-size: 11px; color: #6b7280; margin-top: 8px; }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="/current-system/homepage" class="brand">Heartifact</a>
        <div style="display: flex; gap: 20px; align-items: center;">
            <?php $notifRole = 'customer'; $notifTitle = 'Your Notifications'; $enableToasts = false; require __DIR__ . '/../partials/notification_bell.php'; ?>
            <a href="/current-system/chats" style="color: var(--text-muted); text-decoration: none; font-size: 14px; font-weight: 500;">Messages</a>
            <a href="/current-system/logout" style="color: var(--danger); text-decoration: none; font-size: 14px; font-weight: 500;">Sign Out</a>
        </div>
    </nav>

    <?php
    $sessionNotifications = $sessionNotifications ?? [];
    if (!function_exists('parseBookingAddons')) {
        function parseBookingAddons($notes) {
            $addons = [];
            if (empty($notes) || strpos($notes, '[Selected Add-ons]:') === false) return $addons;
            $parts = explode('[Selected Add-ons]:', $notes);
            if (count($parts) < 2) return $addons;
            foreach (explode("\n", $parts[1]) as $line) {
                $line = trim($line);
                if ($line === '' || strpos($line, '-') !== 0) break;
                $addonText = trim(substr($line, 1));
                if (preg_match('/^(.*?)\s*\(\+₱([\d,\.]+)\)$/u', $addonText, $m)) {
                    $addons[] = (float) str_replace(',', '', $m[2]);
                }
            }
            return $addons;
        }
    }

    if (!function_exists('getEffectivePaymentStatus')) {
        function getEffectivePaymentStatus($booking) {
            $dbPayStatus = $booking['payment_status'] ?? 'pending';
            if (in_array($dbPayStatus, ['Downpayment', 'Partial Payment', 'Full Payment', 'failed'], true)) {
                return $dbPayStatus;
            }
            $bookingStatus = strtoupper($booking['status'] ?? '');
            $isConfirmed = in_array($bookingStatus, ['CONFIRMED', 'RESERVED', 'IN_PROGRESS', 'COMPLETED'], true);
            if (!$isConfirmed) {
                return 'Pending';
            }
            $amtPaid = (float) ($booking['reservation_fee'] ?? 0);
            $pkgPrice = (float) ($booking['package_price'] ?? 0);
            foreach (parseBookingAddons($booking['notes'] ?? '') as $addonPrice) {
                $pkgPrice += $addonPrice;
            }
            if ($pkgPrice > 0 && $amtPaid >= $pkgPrice) {
                return 'Full Payment';
            }
            if ($amtPaid > 1000.00) {
                return 'Partial Payment';
            }
            return 'Downpayment';
        }
    }

    if (!function_exists('getBookingTotalPrice')) {
        function getBookingTotalPrice($booking) {
            $total = (float) ($booking['package_price'] ?? 0);
            foreach (parseBookingAddons($booking['notes'] ?? '') as $addonPrice) {
                $total += $addonPrice;
            }
            return $total;
        }
    }

    $upcomingBookings = [];
    $pastBookings = [];
    $todayDate = date('Y-m-d');
    foreach ($bookings as $b) {
        $shootDate = $b['shoot_date'];
        $status = strtoupper($b['status']);
        if ($shootDate < $todayDate || $status === 'COMPLETED' || $status === 'CANCELLED') {
            $pastBookings[] = $b;
        } else {
            $upcomingBookings[] = $b;
        }
    }
    ?>

    <div class="container">
        <div class="header-section">
            <div>
                <h1>My Bookings</h1>
                <p>Manage your studio reservations and track your payment receipts.</p>
            </div>
            <div style="color: var(--text-muted); font-size: 14px; font-weight: 500;">
                Total: <?= count($bookings) ?>
            </div>
        </div>

        <?php
        $unreadReminders = array_filter($sessionNotifications ?? [], fn($n) => !(int)($n['is_read'] ?? 0));
        if (!empty($sessionNotifications)):
        ?>
        <div class="reminder-panel">
            <div class="reminder-panel-head">
                <h2>
                    🔔 Session Reminders
                    <?php if (count($unreadReminders) > 0): ?>
                        <span class="reminder-count-badge"><?= count($unreadReminders) ?> new</span>
                    <?php endif; ?>
                </h2>
            </div>
            <div class="reminder-list">
                <?php foreach ($sessionNotifications as $sn): ?>
                    <div class="reminder-item <?= !(int)$sn['is_read'] ? 'unread' : '' ?>" data-notification-id="<?= (int)$sn['id'] ?>">
                        <h4><?= htmlspecialchars($sn['title']) ?></h4>
                        <div class="reminder-body">
                            <?php if (!empty($sn['message_html'])): ?>
                                <?= $sn['message_html'] ?>
                            <?php else: ?>
                                <?= htmlspecialchars($sn['message']) ?>
                            <?php endif; ?>
                        </div>
                        <div class="reminder-meta">
                            <?= strtoupper(htmlspecialchars($sn['tier'])) ?> alert · <?= date('M d, Y g:i A', strtotime($sn['created_at'])) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <div class="tabs-container">
            <button id="tab-bookings" class="tab-btn active" onclick="switchTab('bookings')">Bookings</button>
            <button id="tab-transactions" class="tab-btn" onclick="switchTab('transactions')">Transactions</button>
        </div>

        <!-- Bookings Tab Panel -->
        <div id="bookingsPanel" class="tab-panel active-panel">
            <div class="section-header-title">Active & Upcoming Sessions</div>
            <div class="booking-grid" style="margin-bottom: 40px;">
                <?php if (empty($upcomingBookings)): ?>
                    <div class="empty-state" style="padding: 40px 20px;">
                        <p style="color: var(--text-muted); margin: 0;">No active or upcoming bookings found.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($upcomingBookings as $b): ?>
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
                                    <?php
                                    $bPkgPrice = getBookingTotalPrice($b);
                                    $bAmtPaid  = (float)($b['reservation_fee'] ?? 0);
                                    $bBalance  = max(0.00, $bPkgPrice - $bAmtPaid);
                                    if ($bPkgPrice > 0):
                                    ?>
                                    <div style="margin-top: 10px; padding: 8px 10px; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.07); border-radius: 8px; display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 6px; font-size: 11px;">
                                        <div>
                                            <div style="color: #6b7280; font-weight: 600; text-transform: uppercase; letter-spacing: 0.4px;">Package</div>
                                            <div style="font-family: 'Roboto Mono', monospace; font-weight: 700; color: #fff;">₱<?= number_format($bPkgPrice, 2) ?></div>
                                        </div>
                                        <div>
                                            <div style="color: #6b7280; font-weight: 600; text-transform: uppercase; letter-spacing: 0.4px;">Paid</div>
                                            <div style="font-family: 'Roboto Mono', monospace; font-weight: 700; color: #10b981;">₱<?= number_format($bAmtPaid, 2) ?></div>
                                        </div>
                                        <div>
                                            <div style="color: #6b7280; font-weight: 600; text-transform: uppercase; letter-spacing: 0.4px;">Balance</div>
                                            <div style="font-family: 'Roboto Mono', monospace; font-weight: 700; color: <?= $bBalance > 0 ? '#ef4444' : '#10b981' ?>;"><?= $bBalance > 0 ? '₱' . number_format($bBalance, 2) : '✓ Settled' ?></div>
                                        </div>
                                    </div>
                                    <?php endif; ?>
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
                                <div style="display: flex; gap: 8px; margin-bottom: 8px; justify-content: flex-end;">
                                    <span class="status-badge status-<?= $mapped ?>">
                                        <?= $mapped ?>
                                    </span>
                                    <?php
                                    $dbPayStatus = $b['payment_status'] ?? 'pending';
                                    $bookingStatusUp = strtoupper($b['status'] ?? '');
                                    $isConfirmedPay = in_array($bookingStatusUp, ['CONFIRMED', 'RESERVED', 'IN_PROGRESS', 'COMPLETED']);
                                    if (in_array($dbPayStatus, ['Downpayment', 'Partial Payment', 'Full Payment', 'failed'])) {
                                        $payStatus = $dbPayStatus;
                                    } elseif ($isConfirmedPay) {
                                        $amtPaidLeg = (float)($b['reservation_fee'] ?? 0);
                                        $pkgPriceLeg = (float)($b['package_price'] ?? 0);
                                        if ($pkgPriceLeg > 0 && $amtPaidLeg >= $pkgPriceLeg) {
                                            $payStatus = 'Full Payment';
                                        } elseif ($amtPaidLeg > 1000.00) {
                                            $payStatus = 'Partial Payment';
                                        } else {
                                            $payStatus = 'Downpayment';
                                        }
                                    } else {
                                        $payStatus = 'Pending';
                                    }
                                    $payBadgeClass = 'status-Booking';
                                    if ($payStatus === 'Full Payment') { $payBadgeClass = 'status-Reserved'; }
                                    else if ($payStatus === 'Downpayment' || $payStatus === 'Partial Payment') { $payBadgeClass = 'status-Logistics'; }
                                    ?>
                                    <span class="status-badge <?= $payBadgeClass ?>">
                                        <?= htmlspecialchars($payStatus) ?>
                                    </span>
                                    <?php
                                    $consentVal = $b['portfolio_consent'] ?? 'Pending';
                                    $consentBadgeClass = 'status-Booking'; // pending yellow
                                    if ($consentVal === 'Granted') { $consentBadgeClass = 'status-Reserved'; } // green
                                    elseif ($consentVal === 'Denied') { $consentBadgeClass = 'status-CANCELLED'; } // red
                                    elseif ($consentVal === 'Restricted') { $consentBadgeClass = 'status-Logistics'; } // blue
                                    ?>
                                    <span class="status-badge <?= $consentBadgeClass ?>">
                                        Consent: <?= htmlspecialchars($consentVal) ?>
                                    </span>
                                </div>
                                
                                <div class="actions">
                                    <?php 
                                    $effectivePayStatus = getEffectivePaymentStatus($b);
                                    $isFullyPaid  = ($effectivePayStatus === 'Full Payment');
                                    $hasBalance   = in_array($effectivePayStatus, ['Downpayment', 'Partial Payment'], true);
                                    $packagePrice = getBookingTotalPrice($b);
                                    $amtPaid      = (float)($b['reservation_fee'] ?? 0);
                                    $balance      = max(0.00, $packagePrice - $amtPaid);
                                    ?>

                                    <?php if ($isFullyPaid || !empty($b['receipt_url'])): ?>
                                        <a href="/current-system/receipt/view?booking_id=<?= $b['id'] ?>" target="_blank" class="btn-action btn-receipt">
                                            <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
                                            View Receipt
                                        </a>
                                    <?php endif; ?>

                                    <?php if ($hasBalance && $balance > 0): ?>
                                        <button class="btn-action btn-pay-balance" onclick="openPayBalanceModal(<?= $b['id'] ?>, <?= $packagePrice ?>, <?= $amtPaid ?>); event.stopPropagation();">
                                            💳 Settle Balance (₱<?= number_format($balance, 2) ?>)
                                        </button>
                                    <?php elseif (!$isFullyPaid && empty($b['receipt_url'])): ?>
                                        <!-- no action needed if status is pending/inquiry -->
                                    <?php endif; ?>
                                    
                                    <a href="/current-system/chats" class="btn-action btn-chat" onclick="event.stopPropagation();">
                                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/></svg>
                                        Message
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="section-header-title">Past & Completed Sessions</div>
            <div class="booking-grid">
                <?php if (empty($pastBookings)): ?>
                    <div class="empty-state" style="padding: 40px 20px;">
                        <p style="color: var(--text-muted); margin: 0;">No past sessions found.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($pastBookings as $b): ?>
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
                                    <?php
                                    $bPkgPrice = getBookingTotalPrice($b);
                                    $bAmtPaid  = (float)($b['reservation_fee'] ?? 0);
                                    $bBalance  = max(0.00, $bPkgPrice - $bAmtPaid);
                                    if ($bPkgPrice > 0):
                                    ?>
                                    <div style="margin-top: 10px; padding: 8px 10px; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.07); border-radius: 8px; display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 6px; font-size: 11px;">
                                        <div>
                                            <div style="color: #6b7280; font-weight: 600; text-transform: uppercase; letter-spacing: 0.4px;">Package</div>
                                            <div style="font-family: 'Roboto Mono', monospace; font-weight: 700; color: #fff;">₱<?= number_format($bPkgPrice, 2) ?></div>
                                        </div>
                                        <div>
                                            <div style="color: #6b7280; font-weight: 600; text-transform: uppercase; letter-spacing: 0.4px;">Paid</div>
                                            <div style="font-family: 'Roboto Mono', monospace; font-weight: 700; color: #10b981;">₱<?= number_format($bAmtPaid, 2) ?></div>
                                        </div>
                                        <div>
                                            <div style="color: #6b7280; font-weight: 600; text-transform: uppercase; letter-spacing: 0.4px;">Balance</div>
                                            <div style="font-family: 'Roboto Mono', monospace; font-weight: 700; color: <?= $bBalance > 0 ? '#ef4444' : '#10b981' ?>;"><?= $bBalance > 0 ? '₱' . number_format($bBalance, 2) : '✓ Settled' ?></div>
                                        </div>
                                    </div>
                                    <?php endif; ?>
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
                                <div style="display: flex; gap: 8px; margin-bottom: 8px; justify-content: flex-end;">
                                    <span class="status-badge status-<?= $mapped ?>">
                                        <?= $mapped ?>
                                    </span>
                                    <?php
                                    $dbPayStatus = $b['payment_status'] ?? 'pending';
                                    $bookingStatusUp = strtoupper($b['status'] ?? '');
                                    $isConfirmedPay = in_array($bookingStatusUp, ['CONFIRMED', 'RESERVED', 'IN_PROGRESS', 'COMPLETED']);
                                    if (in_array($dbPayStatus, ['Downpayment', 'Partial Payment', 'Full Payment', 'failed'])) {
                                        $payStatus = $dbPayStatus;
                                    } elseif ($isConfirmedPay) {
                                        $amtPaidLeg = (float)($b['reservation_fee'] ?? 0);
                                        $pkgPriceLeg = (float)($b['package_price'] ?? 0);
                                        if ($pkgPriceLeg > 0 && $amtPaidLeg >= $pkgPriceLeg) {
                                            $payStatus = 'Full Payment';
                                        } elseif ($amtPaidLeg > 1000.00) {
                                            $payStatus = 'Partial Payment';
                                        } else {
                                            $payStatus = 'Downpayment';
                                        }
                                    } else {
                                        $payStatus = 'Pending';
                                    }
                                    $payBadgeClass = 'status-Booking';
                                    if ($payStatus === 'Full Payment') { $payBadgeClass = 'status-Reserved'; }
                                    else if ($payStatus === 'Downpayment' || $payStatus === 'Partial Payment') { $payBadgeClass = 'status-Logistics'; }
                                    ?>
                                    <span class="status-badge <?= $payBadgeClass ?>">
                                        <?= htmlspecialchars($payStatus) ?>
                                    </span>
                                </div>
                                    <?php
                                    $consentVal = $b['portfolio_consent'] ?? 'Pending';
                                    $consentBadgeClass = 'status-Booking'; // pending yellow
                                    if ($consentVal === 'Granted') { $consentBadgeClass = 'status-Reserved'; } // green
                                    elseif ($consentVal === 'Denied') { $consentBadgeClass = 'status-CANCELLED'; } // red
                                    elseif ($consentVal === 'Restricted') { $consentBadgeClass = 'status-Logistics'; } // blue
                                    ?>
                                    <span class="status-badge <?= $consentBadgeClass ?>">
                                        Consent: <?= htmlspecialchars($consentVal) ?>
                                    </span>
                                
                                <div class="actions">
                                    <?php
                                    $effectivePayStatus = getEffectivePaymentStatus($b);
                                    $isFullyPaid  = ($effectivePayStatus === 'Full Payment');
                                    $hasBalance   = in_array($effectivePayStatus, ['Downpayment', 'Partial Payment'], true);
                                    $packagePrice = getBookingTotalPrice($b);
                                    $amtPaid      = (float)($b['reservation_fee'] ?? 0);
                                    $balance      = max(0.00, $packagePrice - $amtPaid);
                                    ?>

                                    <?php if ($isFullyPaid || !empty($b['receipt_url'])): ?>
                                        <a href="/current-system/receipt/view?booking_id=<?= $b['id'] ?>" target="_blank" class="btn-action btn-receipt">
                                            <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
                                            View Receipt
                                        </a>
                                    <?php endif; ?>

                                    <?php if ($hasBalance && $balance > 0): ?>
                                        <button class="btn-action btn-pay-balance" onclick="openPayBalanceModal(<?= $b['id'] ?>, <?= $packagePrice ?>, <?= $amtPaid ?>); event.stopPropagation();">
                                            💳 Settle Balance (₱<?= number_format($balance, 2) ?>)
                                        </button>
                                    <?php endif; ?>
                                    
                                    <a href="/current-system/chats" class="btn-action btn-chat" onclick="event.stopPropagation();">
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

        <!-- Transactions Tab Panel -->
        <div id="transactionsPanel" class="tab-panel">
            <?php if (empty($transactions)): ?>
                <div class="empty-state">
                    <div style="font-size: 64px; margin-bottom: 20px;">💳</div>
                    <h3>No transactions yet</h3>
                    <p>Your payment transactions and auto-generated receipts will appear here once bookings are confirmed.</p>
                </div>
            <?php else: ?>
                <div class="transactions-table-container">
                    <table class="transactions-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Studio Name</th>
                                <th>Description</th>
                                <th>Amount Paid</th>
                                <th>Receipt</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($transactions as $tx): 
                                $txDesc = 'Payment';
                                if (!empty($tx['receipt_url'])) {
                                    if (strpos($tx['receipt_url'], '-B') !== false) {
                                        $txDesc = 'Remaining Balance Payment';
                                    } elseif (strpos($tx['receipt_url'], '-F') !== false) {
                                        $txDesc = 'Full Payment';
                                    } elseif (strpos($tx['receipt_url'], '-D') !== false) {
                                        $txDesc = 'Downpayment / Reservation Fee';
                                    }
                                } else {
                                    if ($tx['payment_type'] === 'full') {
                                        $txDesc = 'Full Payment';
                                    } else {
                                        $txDesc = 'Downpayment / Reservation Fee';
                                    }
                                }
                            ?>
                                <tr>
                                    <td><?= date('M d, Y', strtotime($tx['date'])) ?></td>
                                    <td style="font-weight: 600;"><?= htmlspecialchars($tx['studio_name']) ?></td>
                                    <td>
                                        <span class="status-badge" style="background: rgba(255,255,255,0.05); color: #fff; font-size: 11px;">
                                            <?= htmlspecialchars($txDesc) ?>
                                        </span>
                                    </td>
                                    <td class="tx-amount">₱<?= number_format($tx['amount'], 2) ?></td>
                                    <td>
                                        <?php if (!empty($tx['receipt_url'])): ?>
                                            <a href="/current-system/receipt/view?booking_id=<?= urlencode($tx['client_booking_id'] ?? '') ?>" target="_blank" class="btn-action btn-receipt btn-receipt-small" style="display: inline-flex; width: auto; align-items: center; justify-content: center;">
                                                <svg width="12" height="12" fill="currentColor" viewBox="0 0 24 24" style="margin-right: 4px;"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
                                                View Receipt
                                            </a>
                                        <?php else: ?>
                                            <a href="/current-system/receipt/view?booking_id=<?= urlencode($tx['client_booking_id'] ?? '') ?>" target="_blank" class="btn-action btn-receipt btn-receipt-small" style="display: inline-flex; width: auto; align-items: center; justify-content: center; opacity: 0.6;">
                                                <svg width="12" height="12" fill="currentColor" viewBox="0 0 24 24" style="margin-right: 4px;"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
                                                View Receipt
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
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

    <!-- Pay Balance Modal -->
    <div id="payBalanceModal" style="display: none; position: fixed; z-index: 2000; inset: 0; background: rgba(0,0,0,0.88); backdrop-filter: blur(10px); align-items: center; justify-content: center;">
        <div class="pb-modal-box">
            <div class="pb-modal-header">
                <h2>💳 Pay Remaining Balance</h2>
                <button onclick="closePayBalanceModal()" style="background: none; border: none; color: var(--text-muted); cursor: pointer; font-size: 20px; line-height: 1;">✕</button>
            </div>
            <div class="pb-modal-body">
                <!-- Financial Summary -->
                <div id="pbFinanceSummary" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.07); border-radius: 14px; padding: 16px; margin-bottom: 20px;">
                    <div class="pb-finance-row">
                        <span class="label">Total Package Price</span>
                        <span class="value" id="pbTotalPrice">₱0.00</span>
                    </div>
                    <div class="pb-finance-row paid">
                        <span class="label">Amount Already Paid</span>
                        <span class="value" id="pbAmtPaid">₱0.00</span>
                    </div>
                    <div class="pb-finance-row balance" style="border-top: 1px dashed rgba(255,255,255,0.1); padding-top: 12px; margin-top: 4px;">
                        <span class="label" style="font-weight: 700; color: #fff;">Remaining Balance Due</span>
                        <span class="value" id="pbBalance">₱0.00</span>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="pb-section-label">Select Payment Method</div>
                <div class="pm-grid-pb">
                    <label class="pm-option-pb">
                        <input type="radio" name="pb_pm" value="gcash" checked>
                        <div class="pm-card-pb">
                            <div class="pm-icon-pb">💙</div>
                            <div class="pm-label-pb">GCash</div>
                            <div class="pm-sub-pb">E-Wallet</div>
                        </div>
                    </label>
                    <label class="pm-option-pb">
                        <input type="radio" name="pb_pm" value="maya">
                        <div class="pm-card-pb">
                            <div class="pm-icon-pb">💚</div>
                            <div class="pm-label-pb">Maya</div>
                            <div class="pm-sub-pb">E-Wallet</div>
                        </div>
                    </label>
                    <label class="pm-option-pb">
                        <input type="radio" name="pb_pm" value="card">
                        <div class="pm-card-pb">
                            <div class="pm-icon-pb">💳</div>
                            <div class="pm-label-pb">Credit/Debit</div>
                            <div class="pm-sub-pb">Visa / Mastercard</div>
                        </div>
                    </label>
                    <label class="pm-option-pb">
                        <input type="radio" name="pb_pm" value="bank">
                        <div class="pm-card-pb">
                            <div class="pm-icon-pb">🏦</div>
                            <div class="pm-label-pb">Bank Transfer</div>
                            <div class="pm-sub-pb">Online Banking</div>
                        </div>
                    </label>
                </div>

                <p style="font-size: 12px; color: var(--text-muted); margin-top: 12px; margin-bottom: 0; text-align: center;">🔒 Secured by PayMongo. You will be redirected to complete payment.</p>
            </div>
            <div class="pb-modal-footer">
                <button class="btn-cancel-pb" onclick="closePayBalanceModal()">Cancel</button>
                <button class="btn-proceed-pb" id="btnProceedPay" onclick="proceedToPayBalance()">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/></svg>
                    Proceed to Pay
                </button>
            </div>
        </div>
    </div>

    <div class="toast" id="toast"></div>

    <style>
        @keyframes modalIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        .toast {
            position: fixed;
            top: 24px;
            right: 24px;
            padding: 14px 24px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 14px;
            z-index: 3000;
            transform: translateX(120%);
            transition: transform .3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 10px 30px rgba(0,0,0,.3);
        }
        .toast.show { transform: translateX(0); }
        .toast.success { background: #10b981; color: #fff; }
        .toast.error { background: #ef4444; color: #fff; }
    </style>

    <script>
        function switchTab(tabId) {
            document.querySelectorAll('.tab-panel').forEach(panel => {
                panel.classList.remove('active-panel');
            });
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });

            if (tabId === 'bookings') {
                document.getElementById('bookingsPanel').classList.add('active-panel');
                document.getElementById('tab-bookings').classList.add('active');
            } else if (tabId === 'transactions') {
                document.getElementById('transactionsPanel').classList.add('active-panel');
                document.getElementById('tab-transactions').classList.add('active');
            }
        }

        function showToast(msg, type='success') {
            const t = document.getElementById('toast');
            t.textContent = msg;
            t.className = `toast show ${type}`;
            setTimeout(() => t.classList.remove('show'), 4000);
        }

        let _pbBookingId = null;

        function openPayBalanceModal(bookingId, totalPrice, amtPaid) {
            _pbBookingId = bookingId;
            const balance = totalPrice - amtPaid;
            const fmt = (v) => '₱' + v.toLocaleString('en-PH', {minimumFractionDigits: 2});
            document.getElementById('pbTotalPrice').textContent = fmt(totalPrice);
            document.getElementById('pbAmtPaid').textContent = fmt(amtPaid);
            document.getElementById('pbBalance').textContent = fmt(balance);
            // Reset to first payment method
            document.querySelector('input[name="pb_pm"][value="gcash"]').checked = true;
            // Close details modal if open
            document.getElementById('detailsModal').style.display = 'none';
            // Show pay balance modal
            const modal = document.getElementById('payBalanceModal');
            modal.style.display = 'flex';
        }

        function closePayBalanceModal() {
            document.getElementById('payBalanceModal').style.display = 'none';
            _pbBookingId = null;
        }

        async function proceedToPayBalance() {
            if (!_pbBookingId) return;
            const paymentMethod = document.querySelector('input[name="pb_pm"]:checked')?.value || 'gcash';
            const btn = document.getElementById('btnProceedPay');
            btn.disabled = true;
            btn.innerHTML = '<span style="width:16px;height:16px;border:2px solid rgba(255,255,255,0.3);border-top-color:#fff;border-radius:50%;display:inline-block;animation:spin 0.7s linear infinite;"></span> Processing...';

            try {
                const res = await fetch('/current-system/api/client/booking/pay-balance', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({ booking_id: _pbBookingId, payment_method: paymentMethod })
                });
                const result = await res.json();
                if (result.status === 'success') {
                    window.location.href = result.checkout_url;
                } else {
                    showToast(result.message || 'Error creating payment session.', 'error');
                    btn.disabled = false;
                    btn.innerHTML = '<svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/></svg> Proceed to Pay';
                }
            } catch (e) {
                showToast('Network error. Please try again.', 'error');
                btn.disabled = false;
                btn.innerHTML = 'Proceed to Pay';
            }
        }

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

            const payStatus = b.payment_status || 'pending';
            const packagePrice = parseFloat(b.package_price || 0);
            const amtPaid = parseFloat(b.reservation_fee || 0);
            const balance = packagePrice - amtPaid;

            let payBadgeStyle = 'color: #f59e0b; background: rgba(245, 158, 11, 0.1);';
            if (payStatus === 'Full Payment') {
                payBadgeStyle = 'color: #10b981; background: rgba(16, 185, 129, 0.1);';
            } else if (payStatus === 'Downpayment' || payStatus === 'Partial Payment') {
                payBadgeStyle = 'color: #3b82f6; background: rgba(59, 130, 246, 0.1);';
            }

            // Build the financial summary rows
            const financeSummaryHtml = packagePrice > 0 ? `
                <div style="border-top: 1px solid var(--border); padding-top: 16px; margin-top: 16px; display: grid; gap: 8px;">
                    <div style="display: flex; justify-content: space-between; font-size: 13px;">
                        <span style="color: var(--text-muted);">Total Package Price</span>
                        <span style="font-weight: 600;">&#8369;${packagePrice.toLocaleString(undefined, {minimumFractionDigits: 2})}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 13px;">
                        <span style="color: var(--text-muted);">Amount Paid</span>
                        <span style="font-weight: 700; color: #10b981;">&#8369;${amtPaid.toLocaleString(undefined, {minimumFractionDigits: 2})}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 13px; padding-top: 8px; border-top: 1px dashed rgba(255,255,255,0.08);">
                        <span style="font-weight: 700;">Remaining Balance</span>
                        <span style="font-weight: 800; font-size: 16px; color: ${balance > 0 ? '#ef4444' : '#10b981'};">${balance <= 0 ? '✓ PAID IN FULL' : '&#8369;' + balance.toLocaleString(undefined, {minimumFractionDigits: 2})}</span>
                    </div>
                </div>
            ` : '';

            let balanceHtml = '';
            if (payStatus === 'Downpayment' || payStatus === 'Partial Payment') {
                balanceHtml = `
                    ${financeSummaryHtml}
                    <div style="margin-top: 16px;">
                        <button onclick="openPayBalanceModal(${b.id}, ${packagePrice}, ${amtPaid})" style="width: 100%; background: linear-gradient(135deg, #10b981, #059669); color: #fff; border: none; padding: 14px 20px; border-radius: 12px; font-weight: 700; cursor: pointer; font-size: 14px; display: flex; align-items: center; justify-content: center; gap: 10px; box-shadow: 0 4px 12px rgba(16,185,129,0.3); transition: all 0.2s;" onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform='none'">
                            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M20 4H4c-1.11 0-1.99.89-1.99 2L2 18c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V6c0-1.11-.89-2-2-2zm0 14H4v-6h16v6zm0-10H4V6h16v2z"/></svg>
                            Pay Remaining Balance
                        </button>
                    </div>
                `;
            } else if (payStatus === 'Full Payment') {
                balanceHtml = `
                    ${financeSummaryHtml}
                    <div style="margin-top: 16px; text-align: center; padding: 14px; background: rgba(16,185,129,0.08); border: 1px solid rgba(16,185,129,0.2); border-radius: 12px;">
                        <span style="color: #10b981; font-weight: 700; font-size: 14px;">✓ This booking is Fully Paid</span>
                    </div>
                `;
            }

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

                    <div style="border-top: 1px solid var(--border); padding-top: 16px;">
                        <div style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; font-weight: 700; margin-bottom: 8px;">Portfolio Consent</div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 8px; margin-bottom: 12px;" id="consentLabelsContainer">
                            <label id="btn-consent-Granted" style="cursor: pointer; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 10px 5px; border: 1px solid ${b.portfolio_consent === 'Granted' || !b.portfolio_consent ? 'var(--accent)' : 'var(--border)'}; border-radius: 8px; background: ${b.portfolio_consent === 'Granted' || !b.portfolio_consent ? 'rgba(16, 185, 129, 0.08)' : 'rgba(255,255,255,0.01)'}; text-align: center;" onclick="selectConsentOption('Granted')">
                                <span style="font-size: 18px; margin-bottom: 4px;">🟢</span>
                                <span class="consent-label-text" style="font-size: 12px; font-weight: 600; color: ${b.portfolio_consent === 'Granted' || !b.portfolio_consent ? '#fff' : 'var(--text-muted)'};">Granted</span>
                            </label>
                            <label id="btn-consent-Restricted" style="cursor: pointer; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 10px 5px; border: 1px solid ${b.portfolio_consent === 'Restricted' ? 'var(--warning)' : 'var(--border)'}; border-radius: 8px; background: ${b.portfolio_consent === 'Restricted' ? 'rgba(245, 158, 11, 0.08)' : 'rgba(255,255,255,0.01)'}; text-align: center;" onclick="selectConsentOption('Restricted')">
                                <span style="font-size: 18px; margin-bottom: 4px;">🟡</span>
                                <span class="consent-label-text" style="font-size: 12px; font-weight: 600; color: ${b.portfolio_consent === 'Restricted' ? '#fff' : 'var(--text-muted)'};">Restricted</span>
                            </label>
                            <label id="btn-consent-Denied" style="cursor: pointer; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 10px 5px; border: 1px solid ${b.portfolio_consent === 'Denied' ? 'var(--danger)' : 'var(--border)'}; border-radius: 8px; background: ${b.portfolio_consent === 'Denied' ? 'rgba(239, 68, 68, 0.08)' : 'rgba(255,255,255,0.01)'}; text-align: center;" onclick="selectConsentOption('Denied')">
                                <span style="font-size: 18px; margin-bottom: 4px;">🔴</span>
                                <span class="consent-label-text" style="font-size: 12px; font-weight: 600; color: ${b.portfolio_consent === 'Denied' ? '#fff' : 'var(--text-muted)'};">Denied</span>
                            </label>
                        </div>
                        
                        <div id="consentConstraintsContainer" style="display: ${b.portfolio_consent === 'Restricted' ? 'block' : 'none'}; margin-bottom: 12px;">
                            <label style="font-size: 11px; color: var(--text-muted); display: block; margin-bottom: 6px; font-weight: 600;">Specify Constraints & Guidelines</label>
                            <textarea id="consentConstraintsInput" rows="2" style="width: 100%; box-sizing: border-box; background: var(--bg-dark); border: 1px solid var(--border); border-radius: 8px; color: #fff; padding: 8px; font-size: 13px;" placeholder="e.g. Do not show children's faces, silhouette shots only...">${b.portfolio_constraints || ''}</textarea>
                        </div>

                        <button onclick="saveConsentSetting(${b.id})" id="btnSaveConsent" style="width: 100%; background: var(--surface); border: 1px solid var(--border); color: #fff; padding: 10px; border-radius: 10px; font-size: 13px; font-weight: 600; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; transition: all 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.03)'" onmouseout="this.style.background='var(--surface)'">
                            💾 Save Consent Preference
                        </button>
                    </div>

                    <div style="border-top: 1px solid var(--border); padding-top: 16px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                        <div>
                            <div style="font-size: 12px; color: var(--text-muted);">Amount Paid</div>
                            <div style="font-size: 20px; font-weight: 800; color: var(--accent);">&#8369;${amtPaid.toLocaleString(undefined, {minimumFractionDigits: 2})}</div>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-size: 12px; color: var(--text-muted);">Payment Status</div>
                            <div style="font-weight: 700; padding: 4px 10px; border-radius: 12px; font-size: 11px; text-transform: uppercase; ${payBadgeStyle}">${payStatus}</div>
                        </div>
                    </div>

                    ${balanceHtml}
                </div>
            `;
            modal.style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('detailsModal').style.display = 'none';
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
            const colors = { Granted: 'var(--accent)', Restricted: 'var(--warning)', Denied: 'var(--danger)' };
            const bgs = { Granted: 'rgba(16, 185, 129, 0.08)', Restricted: 'rgba(245, 158, 11, 0.08)', Denied: 'rgba(239, 68, 68, 0.08)' };
            
            options.forEach(opt => {
                const el = document.getElementById('btn-consent-' + opt);
                if (el) {
                    if (opt === val) {
                        el.style.borderColor = colors[opt];
                        el.style.background = bgs[opt];
                        el.querySelector('.consent-label-text').style.color = '#fff';
                    } else {
                        el.style.borderColor = 'var(--border)';
                        el.style.background = 'rgba(255,255,255,0.01)';
                        el.querySelector('.consent-label-text').style.color = 'var(--text-muted)';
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
                const res = await fetch('/current-system/api/client/booking/update-consent', {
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
                    showToast('Consent preference saved successfully!', 'success');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showToast(result.message || 'Error saving consent preference.', 'error');
                    btn.disabled = false;
                    btn.textContent = 'Save Consent Preference';
                }
            } catch (e) {
                showToast('Network error while saving.', 'error');
                btn.disabled = false;
                btn.textContent = 'Save Consent Preference';
            }
        };

        function getBookingTotalPriceJs(b) {
            let total = parseFloat(b.package_price || 0);
            const notes = b.notes || '';
            if (notes.includes('[Selected Add-ons]:')) {
                const section = notes.split('[Selected Add-ons]:')[1] || '';
                section.split('\n').forEach(line => {
                    const m = line.trim().match(/\(\+₱([\d,\.]+)\)$/);
                    if (m) total += parseFloat(m[1].replace(/,/g, ''));
                });
            }
            return total;
        }

        window.onclick = function(event) {
            const detailsModal = document.getElementById('detailsModal');
            if (event.target == detailsModal) closeModal();
            const payModal = document.getElementById('payBalanceModal');
            if (event.target == payModal) closePayBalanceModal();
        }

        window.onload = () => {
            document.querySelectorAll('.reminder-item.unread').forEach(el => {
                el.addEventListener('click', () => {
                    const id = el.dataset.notificationId;
                    if (!id) return;
                    fetch('/current-system/api/notifications/mark-read', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: new URLSearchParams({ notification_id: id })
                    }).then(() => el.classList.remove('unread'));
                });
            });

            const urlParams = new URLSearchParams(window.location.search);
            const settleId = urlParams.get('settle');
            if (settleId) {
                const booking = <?= json_encode(array_values($bookings)) ?>.find(b => String(b.id) === String(settleId));
                if (booking) {
                    const total = getBookingTotalPriceJs(booking);
                    const paid = parseFloat(booking.reservation_fee || 0);
                    openPayBalanceModal(parseInt(settleId, 10), total, paid);
                }
            }

            const status = urlParams.get('status');
            const bookingId = urlParams.get('booking_id');

            if (status === 'success') {
                if (bookingId) {
                    showToast('Verifying payment with PayMongo... Please wait.', 'success');
                    
                    fetch('/current-system/api/client/booking/verify-payment', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: new URLSearchParams({ booking_id: bookingId })
                    })
                    .then(res => res.json())
                    .then(res => {
                        if (res.status === 'success') {
                            showToast('Payment confirmed! Booking status updated. 🎉', 'success');
                            setTimeout(() => {
                                window.location.href = '/current-system/bookings';
                            }, 1500);
                        } else {
                            showToast(res.message || 'Payment verification failed.', 'error');
                        }
                    })
                    .catch(err => {
                        showToast('Error verifying payment. Please refresh the page.', 'error');
                    });
                } else {
                    showToast('Payment Successful! Your booking is now confirmed. 🎉', 'success');
                }
            } else if (status === 'cancelled') {
                showToast('Payment was cancelled. You can try booking again.', 'error');
            }
        };
    </script>
</body>
</html>
