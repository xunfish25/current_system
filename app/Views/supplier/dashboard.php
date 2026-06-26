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
            color: #c9d1d9;
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
        }

        .header {
            background-color: #111111;
            padding: 20px 40px;
            border-bottom: 1px solid #30363d;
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
            color: #58a6ff;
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
            background-color: #111111;
            border: 1px solid #30363d;
            border-radius: 8px;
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
            color: #8b949e;
            font-size: 14px;
            text-transform: uppercase;
        }

        .widget .value {
            font-size: 36px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 10px;
        }

        .widget.profit .value {
            color: #10b981;
        }

        .widget.warning .value {
            color: #d29922;
        }

        .widget-btn {
            display: inline-block;
            background-color: #21262d;
            border: 1px solid #363f4a;
            color: #c9d1d9;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
        }

        .widget-btn:hover {
            background-color: #30363d;
        }

        .modules-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
        }

        .module-card {
            background-color: #111111;
            border: 1px solid #30363d;
            border-radius: 8px;
            padding: 30px;
            display: flex;
            flex-direction: column;
        }

        .module-card h2 {
            margin-top: 0;
            color: #ffffff;
            font-size: 20px;
        }

        .module-card p {
            color: #8b949e;
            line-height: 1.5;
            flex-grow: 1;
        }

        .module-card .btn {
            display: block;
            text-align: center;
            background-color: #10b981;
            color: #ffffff;
            text-decoration: none;
            padding: 12px;
            border-radius: 6px;
            font-weight: 600;
            margin-top: 20px;
            border: none;
            cursor: pointer;
            transition: 0.2s;
        }

        .module-card .btn:hover {
            background-color: #059669;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1><?= htmlspecialchars($entity['name']) ?> | Command Center</h1>
        <div class="nav-links">
            <a href="/current-system/homepage">Exit to Homepage</a>
        </div>
    </div>

    <div class="container">

        <div class="widget-grid">
            <div class="widget profit">
                <h3>Total Sales</h3>
                <div class="value">₱<?= number_format($totalRevenue, 2) ?></div>
                <a href="/current-system/supplier/orders" class="widget-btn">View Earnings</a>
            </div>
            <div class="widget">
                <h3>Pending Orders</h3>
                <div class="value"><?= htmlspecialchars($pendingOrders) ?></div>
                <a href="/current-system/supplier/orders" class="widget-btn">Fulfill Orders</a>
            </div>
            <div class="widget">
                <h3>Active Products</h3>
                <div class="value"><?= htmlspecialchars($activeProducts) ?></div>
                <a href="/current-system/supplier/products" class="widget-btn">View Catalog</a>
            </div>
            <div class="widget warning">
                <h3>Low Stock Alerts</h3>
                <div class="value"><?= htmlspecialchars($lowStockAlerts) ?></div>
                <a href="/current-system/supplier/products" class="widget-btn">Restock Items</a>
            </div>
        </div>

    </div>

    <div class="modules-grid">
        <div class="module-card">
            <h2>🛍️ Product Management</h2>
            <p>Manage your wholesale catalog. Add new equipment, update bulk pricing, and monitor stock levels for
                studio buyers.</p>
            <a href="/current-system/supplier/products" class="btn">Manage Products</a>
        </div>
        <div class="module-card">
            <h2>📦 Order Fulfillment</h2>
            <p>Track incoming orders from Studio Owners. Process payments and mark items as delivered to trigger
                automatic inventory transfers.</p>
            <a href="/current-system/supplier/orders" class="btn">View Orders</a>
        </div>
        <?php if ($isOwner): ?>
            <div class="module-card" style="border-color:rgba(16,185,129,.3);background:rgba(16,185,129,.04)">
                <h2>⚡ Payment Gateway</h2>
                <p>Connect your PayMongo account to enable studio owners to pay for approved batch orders via GCash, Credit
                    Card, or Bank Transfer.</p>
                <a href="/current-system/supplier/payment-gateway" class="btn">Configure Gateway</a>
            </div>
        <?php else: ?>
            <div class="module-card" style="opacity:.45;filter:grayscale(1)">
                <h2>⚡ Payment Gateway</h2>
                <p>Only the supplier account owner can configure payment credentials.</p>
                <span class="btn" style="background:#374151;cursor:not-allowed">🔒 Owner Only</span>
            </div>
        <?php endif; ?>
    </div>


    </div>

</body>

</html>