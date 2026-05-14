<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Marketplace Orders | Heartifact</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #050505;
            --panel: #111111;
            --border: #30363d;
            --text: #c9d1d9;
            --text-dim: #8b949e;
            --accent: #58a6ff;
            --success: #10b981;
            --warning: #d29922;
        }
        body { background-color: var(--bg); color: var(--text); font-family: 'Inter', sans-serif; margin: 0; padding: 0; }
        .header { background-color: var(--panel); padding: 20px 40px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; }
        .header h1 { margin: 0; font-size: 20px; font-weight: 600; }
        .nav-links a { color: var(--accent); text-decoration: none; font-size: 14px; margin-left: 20px; }
        .container { max-width: 1000px; margin: 40px auto; padding: 0 20px; }
        .order-card { background-color: var(--panel); border: 1px solid var(--border); border-radius: 12px; margin-bottom: 24px; overflow: hidden; }
        .order-header { padding: 16px 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; background-color: #161b22; }
        .order-info { display: flex; gap: 40px; }
        .info-group { display: flex; flex-direction: column; gap: 4px; }
        .info-label { font-size: 11px; color: var(--text-dim); text-transform: uppercase; letter-spacing: 0.5px; }
        .info-value { font-size: 14px; font-weight: 500; }
        .order-status { padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; text-transform: capitalize; }
        .status-paid { background-color: rgba(16, 185, 129, 0.15); color: var(--success); }
        .status-pending { background-color: rgba(210, 153, 34, 0.15); color: var(--warning); }
        
        .order-body { padding: 24px; }
        .item-list { display: flex; flex-direction: column; gap: 16px; }
        .item-row { display: flex; justify-content: space-between; align-items: center; }
        .item-main { display: flex; gap: 16px; align-items: center; }
        .item-img { width: 48px; height: 48px; background-color: #21262d; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 20px; }
        .item-details { display: flex; flex-direction: column; gap: 2px; }
        .item-name { font-size: 15px; font-weight: 500; }
        .item-supplier { font-size: 12px; color: var(--text-dim); }
        
        .item-fulfillment { text-align: right; }
        .fulfillment-badge { font-size: 11px; font-weight: 600; padding: 2px 8px; border-radius: 4px; background-color: #21262d; color: var(--text-dim); }
        .fulfillment-Shipped { color: var(--accent); background-color: rgba(88, 166, 255, 0.1); }
        .fulfillment-Delivered { color: var(--success); background-color: rgba(16, 185, 129, 0.1); }
        
        .order-footer { padding: 16px 24px; border-top: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; font-size: 13px; }
        .shipping-preview { color: var(--text-dim); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 400px; }
        
        .empty-state { text-align: center; padding: 80px 0; }
        .empty-icon { font-size: 48px; margin-bottom: 16px; opacity: 0.5; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Marketplace Orders</h1>
        <div class="nav-links">
            <a href="/current-system/studio/dashboard">Dashboard</a>
            <a href="/current-system/studio/equipment-marketplace">Marketplace</a>
            <a href="/current-system/studio/recommendations">Evaluation Reports</a>
        </div>
    </div>

    <div class="container">
        <?php if (empty($orders)): ?>
            <div class="empty-state">
                <div class="empty-icon">📦</div>
                <h3>No orders yet</h3>
                <p style="color: var(--text-dim);">When you purchase equipment, your orders will appear here.</p>
                <br>
                <a href="/current-system/studio/recommendations" class="nav-links" style="margin:0">Go Shopping &rarr;</a>
            </div>
        <?php else: ?>
            <?php foreach ($orders as $order): ?>
                <div class="order-card">
                    <div class="order-header">
                        <div class="order-info">
                            <div class="info-group">
                                <span class="info-label">Order Placed</span>
                                <span class="info-value"><?= date('F d, Y', strtotime($order['created_at'])) ?></span>
                            </div>
                            <div class="info-group">
                                <span class="info-label">Total</span>
                                <span class="info-value">₱<?= number_format($order['total_amount'], 2) ?></span>
                            </div>
                            <div class="info-group">
                                <span class="info-label">Ship To</span>
                                <span class="info-value" title="<?= htmlspecialchars($order['shipping_street']) ?>"><?= htmlspecialchars($order['shipping_city']) ?></span>
                            </div>
                        </div>
                        <div>
                            <span class="order-status status-<?= strtolower($order['status']) ?>">
                                <?= htmlspecialchars($order['status']) ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="order-body">
                        <div class="item-list">
                            <?php foreach ($order['items'] as $item): ?>
                                <div class="item-row">
                                    <div class="item-main">
                                        <div class="item-img">🛠️</div>
                                        <div class="item-details">
                                            <div class="item-name"><?= htmlspecialchars($item['product_name']) ?></div>
                                            <div class="item-supplier">Sold by: <?= htmlspecialchars($order['supplier_name']) ?></div>
                                        </div>
                                    </div>
                                    <div class="item-fulfillment">
                                        <div class="info-label" style="margin-bottom: 4px;">Fulfillment Status</div>
                                        <span class="fulfillment-badge fulfillment-<?= $item['fulfillment_status'] ?>">
                                            <?= htmlspecialchars($item['fulfillment_status']) ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div class="order-footer">
                        <div class="shipping-preview">
                            <strong>Shipping Address:</strong> 
                            <?= htmlspecialchars(implode(', ', array_filter([$order['shipping_street'], $order['shipping_barangay'], $order['shipping_city'], $order['shipping_province']]))) ?>
                        </div>
                        <div style="color: var(--text-dim);">
                            Order ID: #<?= str_pad($order['id'], 6, '0', STR_PAD_LEFT) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</body>
</html>
