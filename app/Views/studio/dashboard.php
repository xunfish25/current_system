<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($businessName ?? 'Studio Dashboard') ?> | Heartifact</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Roboto+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/current-system/public/css/global.css">
    <style>
        .widget {
            text-align: center;
        }
        .widget h3 {
            margin: 0 0 1vh 0;
            color: var(--text-muted);
            font-size: var(--font-size-sm);
            text-transform: uppercase;
        }
        .widget .value {
            font-size: clamp(28px, 4vh, 36px);
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 1vh;
            font-family: 'Roboto Mono', ui-monospace, monospace;
            letter-spacing: -0.02em;
        }
        .widget.profit .value { color: var(--accent-primary); }
        .widget.traffic .value { color: #10b981; }
        .widget.warning .value { color: var(--warning); }
        .widget .sub-metrics {
            font-size: var(--font-size-xs);
            color: var(--text-muted);
            margin-top: -0.5vh;
            margin-bottom: 1vh;
            line-height: 1.5;
        }
        .dashboard-metrics-row {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: var(--spacing-md);
            margin-bottom: var(--spacing-xl);
        }
        @media (max-width: 1200px) {
            .dashboard-metrics-row {
                grid-template-columns: repeat(auto-fit, minmax(min(100%, 220px), 1fr));
            }
        }
        .widget-btn {
            display: inline-block;
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: var(--accent-primary);
            padding: 0.5rem 1rem;
            border-radius: var(--radius-md);
            text-decoration: none;
            font-size: var(--font-size-xs);
            font-weight: 600;
            transition: all var(--transition-base);
        }
        .widget-btn:hover {
            background: rgba(16, 185, 129, 0.2);
            border-color: var(--accent-primary);
        }
        .module-card {
            display: flex;
            flex-direction: column;
        }
        .module-card h2 {
            margin-top: 0;
            color: var(--text-primary);
            font-size: var(--font-size-lg);
        }
        .module-card p {
            color: var(--text-muted);
            line-height: 1.5;
            flex-grow: 1;
        }
        .module-card .btn {
            display: block;
            text-align: center;
            background: var(--accent-primary);
            color: white;
            text-decoration: none;
            padding: 0.75rem;
            border-radius: var(--radius-md);
            font-weight: 600;
            margin-top: var(--spacing-md);
            transition: background var(--transition-base);
        }
        .module-card .btn:hover {
            background: var(--accent-secondary);
        }
        .module-card.locked {
            opacity: 0.5;
            filter: grayscale(100%);
        }
        .module-card.locked:hover {
            transform: none;
            border-color: var(--border-color);
        }
        .module-card.locked .btn {
            background: #4b5563;
            color: #9ca3af;
            cursor: not-allowed;
            position: relative;
            padding-left: 2.5rem;
        }
        .module-card.locked .btn:hover {
            background: #4b5563;
        }
        .lock-icon {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            width: 1rem;
            height: 1rem;
            fill: #9ca3af;
        }
        .module-icon {
            font-size: clamp(32px, 5vh, 48px);
            margin-bottom: 1vh;
            text-align: center;
        }
        .badge {
            background: var(--error);
            color: #fff;
            font-size: var(--font-size-xs);
            font-weight: 700;
            padding: 0.125rem 0.375rem;
            border-radius: 9999px;
            margin-left: 0.25rem;
            display: none;
        }
        .badge.show { display: inline-block; }
        .nav-links a {
            color: var(--accent-primary);
            text-decoration: none;
            margin-left: var(--spacing-md);
            font-size: var(--font-size-sm);
        }
        .nav-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body class="viewport-full">

    <div class="viewport-header">
        <div>
            <h1><?= htmlspecialchars($entity['name']) ?> | Command Center</h1>
            <?php if (isset($userJobTitle)): ?>
                <div class="text-muted text-small" style="margin-top: 0.25rem;">
                    <?= htmlspecialchars($userJobTitle) ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="nav-links">
            <?php $notifRole = 'studio_admin'; require __DIR__ . '/../partials/notification_bell.php'; ?>
            <a href="/current-system/studio/messages">Messages <span id="msgCountBadge" class="badge">0</span></a>
            <a href="/current-system/homepage">Exit to Homepage</a>
        </div>
    </div>

    <div class="viewport-content">
        <?php
        // Check user permissions for each module
        $isOwner = $_SESSION['is_studio_owner'] ?? false;
        
        $permissions = $_SESSION['permissions'] ?? [];
        
        // Check if user is Supplier (for Payment Vault access)
        $isSupplier = false;
        if (isset($_SESSION['user_id'])) {
            try {
                $db = new PDO('mysql:host=localhost;dbname=current-system;charset=utf8', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
                $stmt = $db->prepare("SELECT type FROM entities WHERE owner_id = ? LIMIT 1");
                $stmt->execute([$_SESSION['user_id']]);
                $entityType = $stmt->fetchColumn();
                $isSupplier = ($entityType === 'Supplier');
            } catch (PDOException $e) {
                $isSupplier = false;
            }
        }
        
        // Force consistent permission logic - owners get full access, employees need explicit permissions
        $canAccessHR = $isOwner || ($permissions['hr_access'] ?? false);
        $canAccessFinance = $isOwner || ($permissions['finance_access'] ?? false);
        $canAccessBookings = $isOwner || ($permissions['bookings_access'] ?? false);
        $canAccessInventory = $isOwner || ($permissions['inventory_access'] ?? false);
        $canAccessServices = $isOwner || ($permissions['services_access'] ?? false);
        $canAccessProduction = $isOwner || ($permissions['production_access'] ?? false);
        $canAccessMarketplace = $isOwner || ($permissions['marketplace_access'] ?? false);
        $canAccessRecommendations = $isOwner || ($permissions['recommendations_access'] ?? false);
                ?>
        
        <div class="dashboard-metrics-row">
            <div class="card widget profit">
                <h3>Net Profit</h3>
                <div class="value">₱<?= number_format($netProfit ?? 0, 2) ?></div>
                <div class="sub-metrics">Current Month Take Home</div>
                <?php if ($canAccessFinance): ?>
                    <a href="/current-system/studio/finance" class="widget-btn">View Ledgers</a>
                <?php else: ?>
                    <span class="widget-btn" style="opacity: 0.5; cursor: not-allowed;">Access Restricted</span>
                <?php endif; ?>
            </div>
            <div class="card widget">
                <h3>Active Bookings</h3>
                <div class="value"><?= htmlspecialchars($activeBookings) ?></div>
                <div class="sub-metrics">
                    <?= $totalInquiries ?> Inquiries | <?= $totalConfirmed ?> Confirmed
                </div>
                <?php if ($canAccessBookings): ?>
                    <a href="/current-system/studio/operations" class="widget-btn">Manage Pipeline</a>
                <?php else: ?>
                    <span class="widget-btn" style="opacity: 0.5; cursor: not-allowed;">Access Restricted</span>
                <?php endif; ?>
            </div>
            <div class="card widget traffic">
                <h3>Studio Traffic</h3>
                <div class="value"><?= number_format($trafficStats['total_views'] ?? 0) ?> Views</div>
                <div class="sub-metrics">
                    <?= number_format($trafficStats['clicks_24h'] ?? 0) ?> Clicks Last 24h
                    | <?= number_format($trafficStats['package_inquiries'] ?? 0) ?> Package Inquiries
                </div>
                <?php if ($canAccessServices): ?>
                    <a href="/current-system/studio/profile/<?= (int) $entity['id'] ?>" class="widget-btn" target="_blank" rel="noopener">View Public Profile</a>
                <?php else: ?>
                    <span class="widget-btn" style="opacity: 0.5; cursor: not-allowed;">Profile Interest</span>
                <?php endif; ?>
            </div>
            <div class="card widget">
                <h3>Open Jobs</h3>
                <div class="value"><?= htmlspecialchars($openJobs) ?></div>
                <?php if ($canAccessHR): ?>
                    <a href="/current-system/studio/hr" class="widget-btn">Review Candidates</a>
                <?php else: ?>
                    <span class="widget-btn" style="opacity: 0.5; cursor: not-allowed;">Access Restricted</span>
                <?php endif; ?>
            </div>
            <div class="card widget warning">
                <h3>Pending Media Audits</h3>
                <div class="value"><?= htmlspecialchars($pendingAudits) ?></div>
                <?php if ($canAccessProduction): ?>
                    <a href="/current-system/studio/production" class="widget-btn">Audit Media</a>
                <?php else: ?>
                    <span class="widget-btn" style="opacity: 0.5; cursor: not-allowed;">Access Restricted</span>
                <?php endif; ?>
            </div>
        </div>

        <div class="grid grid-auto-fit">
            
            <div class="card module-card <?= $canAccessHR ? '' : 'locked' ?>">
                <div class="module-icon">👥</div>
                <h2>HR & Staffing</h2>
                <p>Post job openings for Lead Photographers, Photo Editors, and Marketing Officers. Review applicants, schedule interviews, and assign roles using our granular access control system.</p>
                <?php if ($canAccessHR): ?>
                    <a href="/current-system/studio/hr" class="btn">Manage Staffing</a>
                <?php else: ?>
                    <span class="btn">
                        <svg class="lock-icon" viewBox="0 0 24 24">
                            <path d="M12 17a1 1 0 0 1-1-1v-4a1 1 0 1 1 2 0v4a1 1 0 0 1-1 1zm1-11a1 1 0 1 0-2 0v1h2V6zm0-2a3 3 0 0 1 3 3v1h1a1 1 0 1 1 0 2h-1v7a3 3 0 0 1-3 3H9a3 3 0 0 1-3-3V10H5a1 1 0 0 1 0-2h1V7a3 3 0 0 1 3-3h4z"/>
                        </svg>
                        Access Restricted
                    </span>
                <?php endif; ?>
            </div>
            
            <div class="card module-card <?= $canAccessFinance ? '' : 'locked' ?>">
                <div class="module-icon">💰</div>
                <h2>Financial Management</h2>
                <p>Record all financial transactions (Income, OPEX, CAPEX, Investments). Automate invoice and receipt generation for your customers.</p>
                <?php if ($canAccessFinance): ?>
                    <a href="/current-system/studio/finance" class="btn">Open Ledgers</a>
                <?php else: ?>
                    <span class="btn">
                        <svg class="lock-icon" viewBox="0 0 24 24">
                            <path d="M12 17a1 1 0 0 1-1-1v-4a1 1 0 1 1 2 0v4a1 1 0 0 1-1 1zm1-11a1 1 0 1 0-2 0v1h2V6zm0-2a3 3 0 0 1 3 3v1h1a1 1 0 1 1 0 2h-1v7a3 3 0 0 1-3 3H9a3 3 0 0 1-3-3V10H5a1 1 0 0 1 0-2h1V7a3 3 0 0 1 3-3h4z"/>
                        </svg>
                        Access Restricted
                    </span>
                <?php endif; ?>
            </div>
            
            <!-- Messages Module -->
            <div class="card module-card">
                <div class="module-icon">💬</div>
                <h2>Inquiries & Messages</h2>
                <p>Chat with potential clients and manage existing inquiries.</p>
                <a href="/current-system/studio/messages" class="btn">Open Inbox <span id="moduleMsgBadge" class="badge">0</span></a>
            </div>

            <div class="card module-card <?= $canAccessBookings ? '' : 'locked' ?>">
                <div class="module-icon">📅</div>
                <h2>Booking & Pipeline Management</h2>
                <p>Manage your reservation calendar, track the logistics pipeline from booking to completion, and handle manual entries.</p>
                <?php if ($canAccessBookings): ?>
                    <a href="/current-system/studio/bookings" class="btn">Open Pipeline</a>
                <?php else: ?>
                    <span class="btn">
                        <svg class="lock-icon" viewBox="0 0 24 24">
                            <path d="M12 17a1 1 0 0 1-1-1v-4a1 1 0 1 1 2 0v4a1 1 0 0 1-1 1zm1-11a1 1 0 1 0-2 0v1h2V6zm0-2a3 3 0 0 1 3 3v1h1a1 1 0 1 1 0 2h-1v7a3 3 0 0 1-3 3H9a3 3 0 0 1-3-3V10H5a1 1 0 0 1 0-2h1V7a3 3 0 0 1 3-3h4z"/>
                        </svg>
                        Access Restricted
                    </span>
                <?php endif; ?>
            </div>
            
            <div class="card module-card <?= $canAccessInventory ? '' : 'locked' ?>">
                <div class="module-icon">📦</div>
                <h2>Equipment & Inventory</h2>
                <p>Track your gear's condition and stock levels. Automatically synced with Equipment Marketplace deliveries.</p>
                <?php if ($canAccessInventory): ?>
                    <a href="/current-system/studio/inventory" class="btn">Manage Inventory</a>
                <?php else: ?>
                    <span class="btn">
                        <svg class="lock-icon" viewBox="0 0 24 24">
                            <path d="M12 17a1 1 0 0 1-1-1v-4a1 1 0 1 1 2 0v4a1 1 0 0 1-1 1zm1-11a1 1 0 1 0-2 0v1h2V6zm0-2a3 3 0 0 1 3 3v1h1a1 1 0 1 1 0 2h-1v7a3 3 0 0 1-3 3H9a3 3 0 0 1-3-3V10H5a1 1 0 0 1 0-2h1V7a3 3 0 0 1 3-3h4z"/>
                        </svg>
                        Access Restricted
                    </span>
                <?php endif; ?>
            </div>
            
            <div class="card module-card <?= $canAccessServices ? '' : 'locked' ?>">
                <div class="module-icon">🎯</div>
                <h2>Service Catalog & Packages</h2>
                <p>Define your photography packages, set public pricing, and manage your service inclusions.</p>
                <?php if ($canAccessServices): ?>
                    <a href="/current-system/studio/services" class="btn">Edit Services</a>
                <?php else: ?>
                    <span class="btn">
                        <svg class="lock-icon" viewBox="0 0 24 24">
                            <path d="M12 17a1 1 0 0 1-1-1v-4a1 1 0 1 1 2 0v4a1 1 0 0 1-1 1zm1-11a1 1 0 1 0-2 0v1h2V6zm0-2a3 3 0 0 1 3 3v1h1a1 1 0 1 1 0 2h-1v7a3 3 0 0 1-3 3H9a3 3 0 0 1-3-3V10H5a1 1 0 0 1 0-2h1V7a3 3 0 0 1 3-3h4z"/>
                        </svg>
                        Access Restricted
                    </span>
                <?php endif; ?>
            </div>
            
            <div class="card module-card <?= $canAccessProduction ? '' : 'locked' ?>">
                <div class="module-icon">🎬</div>
                <h2>Production & Fulfillment</h2>
                <p>Control the raw media upload pipeline. Track photos as they move from Lead Photographers to Editors, and audit final outputs before publishing to the public gallery.</p>
                <?php if ($canAccessProduction): ?>
                    <a href="/current-system/studio/production" class="btn">View Production Pipeline</a>
                <?php else: ?>
                    <span class="btn">
                        <svg class="lock-icon" viewBox="0 0 24 24">
                            <path d="M12 17a1 1 0 0 1-1-1v-4a1 1 0 1 1 2 0v4a1 1 0 0 1-1 1zm1-11a1 1 0 1 0-2 0v1h2V6zm0-2a3 3 0 0 1 3 3v1h1a1 1 0 1 1 0 2h-1v7a3 3 0 0 1-3 3H9a3 3 0 0 1-3-3V10H5a1 1 0 0 1 0-2h1V7a3 3 0 0 1 3-3h4z"/>
                        </svg>
                        Access Restricted
                    </span>
                <?php endif; ?>
            </div>
            
            <div class="card module-card <?= $canAccessRecommendations ? '' : 'locked' ?>">
                <div class="module-icon">📋</div>
                <h2>Product Recommendations</h2>
                <p>Review equipment recommendations submitted by your studio employees. Approve or reject product evaluation reports.</p>
                <?php if ($canAccessRecommendations): ?>
                    <a href="/current-system/studio/recommendations" class="btn">Review Recommendations</a>
                <?php else: ?>
                    <span class="btn">
                        <svg class="lock-icon" viewBox="0 0 24 24">
                            <path d="M12 17a1 1 0 0 1-1-1v-4a1 1 0 1 1 2 0v4a1 1 0 0 1-1 1zm1-11a1 1 0 1 0-2 0v1h2V6zm0-2a3 3 0 0 1 3 3v1h1a1 1 0 1 1 0 2h-1v7a3 3 0 0 1-3 3H9a3 3 0 0 1-3-3V10H5a1 1 0 0 1 0-2h1V7a3 3 0 0 1 3-3h4z"/>
                        </svg>
                        Access Restricted
                    </span>
                <?php endif; ?>
            </div>
            
                        
            <div class="card module-card <?= $canAccessMarketplace ? '' : 'locked' ?>">
                <div class="module-icon">🛒</div>
                <h2>Equipments & Supplies Marketplace</h2>
                <p>Browse verified suppliers, compare wholesale gear, and order equipment using your Investment Budget.</p>
                <?php if ($canAccessMarketplace): ?>
                    <a href="/current-system/studio/equipment-marketplace" class="btn">Browse Suppliers</a>
                    <a href="/current-system/studio/marketplace/orders" class="btn" style="background:transparent; border:1px solid #10b981; margin-top:10px; color:#10b981;">View My Orders</a>
                <?php else: ?>
                    <span class="btn">
                        <svg class="lock-icon" viewBox="0 0 24 24">
                            <path d="M12 17a1 1 0 0 1-1-1v-4a1 1 0 1 1 2 0v4a1 1 0 0 1-1 1zm1-11a1 1 0 1 0-2 0v1h2V6zm0-2a3 3 0 0 1 3 3v1h1a1 1 0 1 1 0 2h-1v7a3 3 0 0 1-3 3H9a3 3 0 0 1-3-3V10H5a1 1 0 0 1 0-2h1V7a3 3 0 0 1 3-3h4z"/>
                        </svg>
                        Access Restricted
                    </span>
                <?php endif; ?>
            </div>
        </div>

    </div>

    </div>

    <script>
        async function updateUnreadCount() {
            try {
                const res = await fetch('/current-system/api/messaging/unread-count');
                const data = await res.json();
                if (data.status === 'success' && data.count > 0) {
                    const b1 = document.getElementById('msgCountBadge');
                    const b2 = document.getElementById('moduleMsgBadge');
                    b1.textContent = data.count;
                    b2.textContent = data.count;
                    b1.classList.add('show');
                    b2.classList.add('show');
                }
            } catch(e) {}
        }
        setInterval(updateUnreadCount, 5000);
        updateUnreadCount();
    </script>
</body>
</html>
