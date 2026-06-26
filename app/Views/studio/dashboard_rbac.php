<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($entity['name']) ?> | Command Center</title>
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
            position: relative;
            z-index: 200;
            overflow: visible;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }

        .user-badge {
            background: rgba(16, 185, 129, 0.1);
            color: #10b981;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
        }

        .user-badge.employee {
            background: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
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
            padding: 24px;
            text-align: center;
        }

        .widget.profit {
            border-color: #10b981;
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(22, 22, 26, 0.85));
        }

        .widget.warning {
            border-color: #f59e0b;
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.1), rgba(22, 22, 26, 0.85));
        }

        .widget h3 {
            margin: 0 0 12px 0;
            color: #9ca3af;
            font-size: 14px;
            font-weight: 500;
        }

        .widget .value {
            font-size: 32px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 16px;
        }

        .widget-btn {
            display: inline-block;
            background: rgba(16, 185, 129, 0.1);
            color: #10b981;
            padding: 8px 16px;
            border: 1px solid #10b981;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .widget-btn:hover {
            background: rgba(16, 185, 129, 0.2);
            border-color: #10b981;
        }

        .widget-btn.disabled {
            background: rgba(107, 114, 128, 0.1);
            color: #6b7280;
            border-color: #4b5563;
            cursor: not-allowed;
            text-decoration: none;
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
            position: relative;
        }

        .module-card:hover {
            transform: translateY(-5px);
        }

        .module-card.locked {
            opacity: 0.6;
            border-color: #4b5563;
        }

        .module-card.locked:hover {
            transform: none;
            border-color: #4b5563;
        }

        .lock-icon {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 24px;
            color: #6b7280;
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

        .module-card .btn.disabled {
            background: #4b5563;
            color: #9ca3af;
            cursor: not-allowed;
            text-decoration: none;
        }

        .module-card .btn.disabled:hover {
            background: #4b5563;
        }

        .permission-notice {
            background: rgba(59, 130, 246, 0.1);
            border: 1px solid #3b82f6;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 30px;
            text-align: center;
        }

        .permission-notice p {
            margin: 0;
            color: #60a5fa;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1><?= htmlspecialchars($entity['name']) ?> | Command Center</h1>
        <div style="display: flex; align-items: center; gap: 20px;">
            <?php if ($isEmployee): ?>
                <div class="user-badge employee">Employee Access</div>
            <?php else: ?>
                <div class="user-badge">Studio Owner</div>
            <?php endif; ?>
            <div class="nav-links" style="display:flex;align-items:center;">
                <?php $notifRole = 'studio_admin'; require __DIR__ . '/../partials/notification_bell.php'; ?>
                <a href="/current-system/homepage">Exit to Homepage</a>
            </div>
        </div>
    </div>

    <div class="container">
        
        <?php if ($isEmployee): ?>
            <div class="permission-notice">
                <p>You have limited access to this studio dashboard. Some modules may be locked based on your permissions.</p>
            </div>
        <?php endif; ?>

        <div class="widget-grid">
            <div class="widget profit">
                <h3>Net Profit</h3>
                <div class="value">₱<?= number_format($netProfit, 2) ?></div>
                <?php if ($userPermissions['Financial Management'] ?? false): ?>
                    <a href="/current-system/studio/finance" class="widget-btn">View Ledgers</a>
                <?php else: ?>
                    <span class="widget-btn disabled">Access Locked</span>
                <?php endif; ?>
            </div>
            <div class="widget">
                <h3>Active Bookings</h3>
                <div class="value"><?= htmlspecialchars($activeBookings) ?></div>
                <?php if ($userPermissions['Studio Operations'] ?? false): ?>
                    <a href="/current-system/studio/operations" class="widget-btn">Manage Pipeline</a>
                <?php else: ?>
                    <span class="widget-btn disabled">Access Locked</span>
                <?php endif; ?>
            </div>
            <div class="widget">
                <h3>Open Jobs</h3>
                <div class="value"><?= htmlspecialchars($openJobs) ?></div>
                <?php if ($userPermissions['HR & Staffing'] ?? false): ?>
                    <a href="/current-system/studio/hr" class="widget-btn">Review Candidates</a>
                <?php else: ?>
                    <span class="widget-btn disabled">Access Locked</span>
                <?php endif; ?>
            </div>
            <div class="widget warning">
                <h3>Pending Media Audits</h3>
                <div class="value"><?= htmlspecialchars($pendingAudits) ?></div>
                <?php if ($userPermissions['Production & Fulfillment'] ?? false): ?>
                    <a href="/current-system/studio/production" class="widget-btn">Audit Media</a>
                <?php else: ?>
                    <span class="widget-btn disabled">Access Locked</span>
                <?php endif; ?>
            </div>
        </div>

        <div class="modules-grid">
            <div class="module-card <?= ($userPermissions['HR & Staffing'] ?? false) ? '' : 'locked' ?>">
                <?php if (!($userPermissions['HR & Staffing'] ?? false)): ?>
                    <div class="lock-icon">🔒</div>
                <?php endif; ?>
                <h2>HR & Staffing</h2>
                <p>Post job openings for Lead Photographers, Photo Editors, and Marketing Officers. Review applicants, schedule interviews, and assign roles using our granular access control system.</p>
                <?php if ($userPermissions['HR & Staffing'] ?? false): ?>
                    <a href="/current-system/studio/hr" class="btn">Manage Staffing</a>
                <?php else: ?>
                    <span class="btn disabled">Access Locked</span>
                <?php endif; ?>
            </div>
            <div class="module-card <?= ($userPermissions['Financial Management'] ?? false) ? '' : 'locked' ?>">
                <?php if (!($userPermissions['Financial Management'] ?? false)): ?>
                    <div class="lock-icon">🔒</div>
                <?php endif; ?>
                <h2>Financial Management</h2>
                <p>Record all financial transactions (Income, OPEX, CAPEX, Investments). Automate invoice and receipt generation for your customers.</p>
                <?php if ($userPermissions['Financial Management'] ?? false): ?>
                    <a href="/current-system/studio/finance" class="btn">Open Ledgers</a>
                <?php else: ?>
                    <span class="btn disabled">Access Locked</span>
                <?php endif; ?>
            </div>
            <div class="module-card <?= ($userPermissions['Studio Operations'] ?? false) ? '' : 'locked' ?>">
                <?php if (!($userPermissions['Studio Operations'] ?? false)): ?>
                    <div class="lock-icon">🔒</div>
                <?php endif; ?>
                <h2>Studio Operations</h2>
                <p>Define your Service Catalog and photography packages. Track equipment inventory conditions, and manage the complete booking pipeline from reservation to completion.</p>
                <?php if ($userPermissions['Studio Operations'] ?? false): ?>
                    <a href="/current-system/studio/operations" class="btn">Manage Operations</a>
                <?php else: ?>
                    <span class="btn disabled">Access Locked</span>
                <?php endif; ?>
            </div>
            <div class="module-card <?= ($userPermissions['Production & Fulfillment'] ?? false) ? '' : 'locked' ?>">
                <?php if (!($userPermissions['Production & Fulfillment'] ?? false)): ?>
                    <div class="lock-icon">🔒</div>
                <?php endif; ?>
                <h2>Production & Fulfillment</h2>
                <p>Control the raw media upload pipeline. Track photos as they move from Lead Photographers to Editors, and audit final outputs before publishing to the public gallery.</p>
                <?php if ($userPermissions['Production & Fulfillment'] ?? false): ?>
                    <a href="/current-system/studio/production" class="btn">View Production Pipeline</a>
                <?php else: ?>
                    <span class="btn disabled">Access Locked</span>
                <?php endif; ?>
            </div>
        </div>

    </div>

</body>
</html>
