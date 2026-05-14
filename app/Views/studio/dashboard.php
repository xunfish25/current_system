<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($businessName ?? 'Studio Dashboard') ?> | Heartifact</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #050505;
            color: #f0f0f0;
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
        }

        .header {
            background: rgba(22, 22, 26, 0.85);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }

        .nav-links a {
            color: #10b981;
            text-decoration: none;
            margin-left: 20px;
            font-size: 14px;
        }

        .nav-links a:hover {
            text-decoration: underline;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .widget-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .widget {
            background: rgba(22, 22, 26, 0.85);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            transition: transform 0.2s;
        }

        .widget:hover {
            transform: translateY(-5px);
            border-color: #10b981;
        }

        .widget h3 {
            margin: 0 0 10px 0;
            color: #9ca3af;
            font-size: 14px;
            text-transform: uppercase;
        }

        .widget .value {
            font-size: 36px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 10px;
        }

        .widget.profit .value { color: #10b981; }
        .widget.warning .value { color: #f59e0b; }

        .widget-btn {
            display: inline-block;
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: #10b981;
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.2s;
        }

        .widget-btn:hover {
            background: rgba(16, 185, 129, 0.2);
            border-color: #10b981;
        }

        .modules-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .module-card {
            background: rgba(22, 22, 26, 0.85);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 30px;
            display: flex;
            flex-direction: column;
            transition: transform 0.2s;
        }

        .module-card:hover {
            transform: translateY(-5px);
            border-color: #10b981;
        }

        .module-card h2 {
            margin-top: 0;
            color: #ffffff;
            font-size: 20px;
        }

        .module-card p {
            color: #9ca3af;
            line-height: 1.5;
            flex-grow: 1;
        }

        .module-card .btn {
            display: block;
            text-align: center;
            background: #10b981;
            color: #ffffff;
            text-decoration: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            margin-top: 20px;
            transition: background 0.2s;
        }

        .module-card .btn:hover {
            background: #059669;
        }

        .module-card.locked {
            opacity: 0.5;
            filter: grayscale(100%);
        }

        .module-card.locked:hover {
            transform: none;
            border-color: rgba(255, 255, 255, 0.1);
        }

        .module-card.locked .btn {
            background: #4b5563;
            color: #9ca3af;
            cursor: not-allowed;
            position: relative;
            padding-left: 40px;
        }

        .module-card.locked .btn:hover {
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

        .module-icon {
            font-size: 48px;
            margin-bottom: 15px;
            text-align: center;
        }

        /* ── Badge ── */
        .badge {
            background: #ef4444;
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 10px;
            margin-left: 4px;
            display: none;
        }
        .badge.show { display: inline-block; }
    </style>
</head>
<body>

    <div class="header">
        <div>
            <h1><?= htmlspecialchars($entity['name']) ?> | Command Center</h1>
            <?php if (isset($userJobTitle)): ?>
                <div style="font-size: 14px; color: #8b949e; margin-top: 4px;">
                    <?= htmlspecialchars($userJobTitle) ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="nav-links">
            <a href="/current-system/studio/messages">Messages <span id="msgCountBadge" class="badge">0</span></a>
            <a href="/current-system/homepage">Exit to Homepage</a>
        </div>
    </div>

    <div class="container">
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
        
        <div class="widget-grid">
            <div class="widget profit">
                <h3>Net Profit</h3>
                <div class="value">₱<?= number_format($netProfit ?? 0, 2) ?></div>
                <?php if ($canAccessFinance): ?>
                    <a href="/current-system/studio/finance" class="widget-btn">View Ledgers</a>
                <?php else: ?>
                    <span class="widget-btn" style="opacity: 0.5; cursor: not-allowed;">Access Restricted</span>
                <?php endif; ?>
            </div>
            <div class="widget">
                <h3>Active Bookings</h3>
                <div class="value"><?= htmlspecialchars($activeBookings) ?></div>
                <div style="font-size: 11px; color: #8b949e; margin-top: -10px; margin-bottom: 10px;">
                    <?= $totalInquiries ?> Inquiries | <?= $totalConfirmed ?> Confirmed
                </div>
                <?php if ($canAccessBookings): ?>
                    <a href="/current-system/studio/operations" class="widget-btn">Manage Pipeline</a>
                <?php else: ?>
                    <span class="widget-btn" style="opacity: 0.5; cursor: not-allowed;">Access Restricted</span>
                <?php endif; ?>
            </div>
            <div class="widget">
                <h3>Open Jobs</h3>
                <div class="value"><?= htmlspecialchars($openJobs) ?></div>
                <?php if ($canAccessHR): ?>
                    <a href="/current-system/studio/hr" class="widget-btn">Review Candidates</a>
                <?php else: ?>
                    <span class="widget-btn" style="opacity: 0.5; cursor: not-allowed;">Access Restricted</span>
                <?php endif; ?>
            </div>
            <div class="widget warning">
                <h3>Pending Media Audits</h3>
                <div class="value"><?= htmlspecialchars($pendingAudits) ?></div>
                <?php if ($canAccessProduction): ?>
                    <a href="/current-system/studio/production" class="widget-btn">Audit Media</a>
                <?php else: ?>
                    <span class="widget-btn" style="opacity: 0.5; cursor: not-allowed;">Access Restricted</span>
                <?php endif; ?>
            </div>
        </div>

        <div class="modules-grid">
            
            <div class="module-card <?= $canAccessHR ? '' : 'locked' ?>">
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
            
            <div class="module-card <?= $canAccessFinance ? '' : 'locked' ?>">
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
            <div class="module-card">
                <div class="module-icon">💬</div>
                <h2>Inquiries & Messages</h2>
                <p>Chat with potential clients and manage existing inquiries.</p>
                <a href="/current-system/studio/messages" class="btn">Open Inbox <span id="moduleMsgBadge" class="badge">0</span></a>
            </div>

            <div class="module-card <?= $canAccessBookings ? '' : 'locked' ?>">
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
            
            <div class="module-card <?= $canAccessInventory ? '' : 'locked' ?>">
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
            
            <div class="module-card <?= $canAccessServices ? '' : 'locked' ?>">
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
            
            <div class="module-card <?= $canAccessProduction ? '' : 'locked' ?>">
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
            
            <div class="module-card <?= $canAccessRecommendations ? '' : 'locked' ?>">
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
            
                        
            <div class="module-card <?= $canAccessMarketplace ? '' : 'locked' ?>">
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
