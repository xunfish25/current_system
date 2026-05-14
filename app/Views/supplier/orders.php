<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Fulfillment | <?= htmlspecialchars($entity['name']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { background-color: #050505; color: #c9d1d9; font-family: 'Inter', sans-serif; margin: 0; padding: 0; }
        .header { background-color: #111111; padding: 20px 40px; border-bottom: 1px solid #30363d; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { margin: 0; font-size: 24px; font-weight: 600; }
        .nav-links a { color: #58a6ff; text-decoration: none; margin-left: 20px; font-size: 14px; }
        .nav-links a:hover { text-decoration: underline; }
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .panel { background-color: #111111; border: 1px solid #30363d; border-radius: 8px; padding: 24px; margin-bottom: 20px; }
        .panel-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .panel h2 { margin: 0; font-size: 18px; }
        .btn { background-color: #10b981; color: white; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: 500; transition: 0.2s; text-decoration: none; }
        .btn:hover { background-color: #059669; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #30363d; }
        th { color: #8b949e; font-weight: 500; }
        .badge { display: inline-block; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 600; }
        .badge-pending { background-color: rgba(210, 153, 34, 0.15); color: #d29922; }
        .badge-shipped { background-color: rgba(88, 166, 255, 0.15); color: #58a6ff; }
        .badge-delivered { background-color: rgba(16, 185, 129, 0.15); color: #10b981; }
        
        select.status-select {
            background-color: #21262d;
            color: #c9d1d9;
            border: 1px solid #30363d;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Order Fulfillment</h1>
        <div class="nav-links">
            <a href="/current-system/supplier/dashboard">&larr; Back to Dashboard</a>
        </div>
    </div>

    <div class="container">
        <div class="panel">
            <div class="panel-header">
                <h2>Incoming Studio Sales</h2>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Studio Name</th>
                        <th>Item Name</th>
                        <th>Shipping Info</th>
                        <th>Amount (₱)</th>
                        <th>Date Ordered</th>
                        <th>Payment</th>
                        <th>Fulfillment</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($orders)): ?>
                        <tr>
                            <td colspan="8" style="text-align: center; color: #8b949e; padding: 40px 0;">
                                No incoming orders yet.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>#<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT) ?></td>
                            <td style="font-weight: 500; color: #fff;"><?= htmlspecialchars($order['studio_name']) ?></td>
                            <td><?= htmlspecialchars($order['item_name']) ?></td>
                            <td>
                                <div style="font-size: 12px; color: #8b949e;">
                                    <strong>Address:</strong> <?= htmlspecialchars(implode(', ', array_filter([$order['shipping_street'], $order['shipping_barangay'], $order['shipping_city'], $order['shipping_province']]))) ?><br>
                                    <strong>Phone:</strong> <?= htmlspecialchars($order['contact_phone'] ?? 'N/A') ?>
                                </div>
                            </td>
                            <td>₱<?= number_format($order['amount'], 2) ?></td>
                            <td><?= date('M d, Y', strtotime($order['order_date'])) ?></td>
                            <td>
                                <?php if ($order['payment_status'] === 'paid'): ?>
                                    <span style="color: #34d399; font-size: 11px; font-weight: 600;">PAID</span>
                                <?php else: ?>
                                    <span style="color: #fbbf24; font-size: 11px; font-weight: 600;">AWAITING</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge badge-<?= strtolower($order['status']) ?>"><?= $order['status'] ?></span>
                            </td>
                            <td>
                                <select class="status-select" onchange="updateStatus(<?= $order['id'] ?>, this.value)" <?= $order['payment_status'] !== 'paid' ? 'disabled' : '' ?>>
                                    <option value="Pending" <?= $order['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
                                    <option value="Shipped" <?= $order['status'] === 'Shipped' ? 'selected' : '' ?>>Shipped</option>
                                    <option value="Delivered" <?= $order['status'] === 'Delivered' ? 'selected' : '' ?>>Delivered</option>
                                </select>
                                <?php if ($order['payment_status'] !== 'paid'): ?>
                                    <div style="font-size: 10px; color: #8b949e; margin-top: 4px;">Wait for payment</div>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        async function updateStatus(orderId, newStatus) {
            const fd = new FormData();
            fd.append('order_id', orderId);
            fd.append('status', newStatus);

            try {
                const r = await fetch('/current-system/api/supplier/orders/fulfill', {
                    method: 'POST',
                    body: fd
                });
                const d = await r.json();

                if (d.status === 'success') {
                    // Update the badge visually without reload for better UX
                    location.reload();
                } else {
                    alert(d.message || 'Failed to update order');
                    location.reload();
                }
            } catch (e) {
                alert('Network error. Please try again.');
            }
        }
    </script>
</body>
</html>
