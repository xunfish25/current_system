<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Equipment & Supplies Marketplace | <?= htmlspecialchars($entity['name']) ?> | Command Center</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #050505;
            --surface: rgba(22, 22, 26, 0.85);
            --border: rgba(255, 255, 255, 0.1);
            --text-main: #f0f0f0;
            --text-muted: #9ca3af;
            --accent: #10b981;
            --accent-hover: #059669;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-main);
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
        }

        .header {
            background: rgba(22, 22, 26, 0.85);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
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

        .nav-links {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .nav-links a {
            color: var(--accent);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }

        .nav-links a:hover {
            text-decoration: underline;
        }

        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.7);
            backdrop-filter: blur(5px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .modal {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            width: 700px;
            padding: 30px;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal h3 {
            margin-top: 0;
            margin-bottom: 20px;
            color: var(--text-main);
        }

        .btn-cancel {
            background: transparent;
            color: var(--text-muted);
            border: 1px solid var(--border);
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-cancel:hover {
            background: rgba(255,255,255,0.05);
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .marketplace-header {
            margin-bottom: 40px;
        }

        .marketplace-header h2 {
            font-size: 32px;
            margin: 0 0 10px 0;
            font-weight: 600;
        }

        .marketplace-header p {
            color: var(--text-muted);
            margin: 0;
            font-size: 16px;
        }

        .suppliers-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
        }

        .supplier-card {
            background: var(--surface);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 30px;
            transition: transform 0.2s, border-color 0.2s;
        }

        .supplier-card:hover {
            transform: translateY(-5px);
            border-color: var(--accent);
        }

        .supplier-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .supplier-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), var(--accent-hover));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-right: 16px;
        }

        .supplier-info h3 {
            margin: 0 0 5px 0;
            font-size: 20px;
            font-weight: 600;
        }

        .supplier-info .status {
            color: var(--accent);
            font-size: 14px;
            font-weight: 500;
        }

        .supplier-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }

        .stat {
            text-align: center;
            padding: 15px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
        }

        .stat .value {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 5px;
        }

        .stat .label {
            font-size: 12px;
            color: var(--text-muted);
            text-transform: uppercase;
        }

        .supplier-description {
            color: var(--text-muted);
            line-height: 1.5;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            background: var(--accent);
            color: #ffffff;
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            text-align: center;
            transition: background 0.2s;
            width: 100%;
            box-sizing: border-box;
        }

        .btn:hover {
            background: var(--accent-hover);
        }

        .empty-state {
            text-align: center;
            padding: 60px;
            color: var(--text-muted);
        }

        .empty-state h3 {
            font-size: 20px;
            margin-bottom: 10px;
            color: var(--text-main);
        }
    </style>
</head>
<body>

    <div class="header">
        <h1><?= htmlspecialchars($entity['name']) ?> | Command Center</h1>
        <div class="nav-links">
            <a href="javascript:void(0)" onclick="openCart()" id="cartNavBtn" style="position:relative">🛒 Marketplace Cart <span id="cartCountBadge" style="background:var(--accent);color:white;padding:2px 6px;border-radius:10px;font-size:10px;position:absolute;top:-10px;right:-15px;display:none">0</span></a>
            <a href="/current-system/studio/marketplace/orders" style="color:var(--accent); font-weight:600;">My Orders</a>
            <a href="/current-system/studio/dashboard">← Back to Dashboard</a>
        </div>
    </div>

    <div class="container">
        <div class="marketplace-header">
            <h2>Equipment & Supplies Marketplace</h2>
            <p>Browse verified suppliers and compare wholesale gear for your studio needs.</p>
        </div>

        <div class="suppliers-grid">
            <?php if (empty($suppliers)): ?>
                <div class="empty-state" style="grid-column: 1 / -1;">
                    <h3>No Active Suppliers</h3>
                    <p>There are currently no active suppliers on the marketplace. Check back later for new equipment suppliers.</p>
                </div>
            <?php else: ?>
                <?php foreach ($suppliers as $supplier): ?>
                    <div class="supplier-card">
                        <div class="supplier-header">
                            <div class="supplier-icon">🏪</div>
                            <div class="supplier-info">
                                <h3><?= htmlspecialchars($supplier['name']) ?></h3>
                                <div class="status">✓ Verified Supplier</div>
                            </div>
                        </div>

                        <div class="supplier-stats">
                            <div class="stat">
                                <div class="value"><?= htmlspecialchars($supplier['product_count']) ?></div>
                                <div class="label">Products</div>
                            </div>
                            <div class="stat">
                                <div class="value">⭐ 4.8</div>
                                <div class="label">Rating</div>
                            </div>
                        </div>

                        <div class="supplier-description">
                            Professional photography equipment and supplies provider. Specializing in high-quality gear for studio operations.
                        </div>

                        <a href="/current-system/studio/supplier-catalog?id=<?= htmlspecialchars($supplier['id']) ?>" class="btn">View Shop</a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Cart Modal -->
    <div id="cartModal" class="modal-overlay">
        <div class="modal">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                <h3 style="margin:0">🛒 Your Marketplace Cart</h3>
                <div style="display:flex; gap:12px; align-items:center;">
                    <label style="font-size:13px; color:var(--text-muted); cursor:pointer; display:flex; align-items:center; gap:6px;">
                        <input type="checkbox" id="cartSelectAll" onclick="toggleSelectAll(this.checked)" checked> Select All
                    </label>
                    <button class="btn-cancel" onclick="closeCart()" style="padding:4px 8px; border-radius:4px; font-size:12px;">Close</button>
                </div>
            </div>
            
            <div id="cartItemsList" style="margin-bottom:20px;">
                <!-- Cart items load here -->
                <div style="text-align:center; padding:40px; color:var(--text-muted);">Loading cart...</div>
            </div>

            <div id="cartFooter" style="border-top:1px solid var(--border); padding-top:20px; display:none;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                    <div style="color:var(--text-muted)">Total (VAT Inclusive):</div>
                    <div id="cartTotalPrice" style="font-size:24px; font-weight:700; color:var(--accent);">₱0.00</div>
                </div>
                <div style="display:flex; gap:15px;">
                    <button class="btn-cancel" style="flex:1" onclick="closeCart()">Continue Shopping</button>
                    <button class="btn" style="flex:2" onclick="checkoutFromCart()">Proceed to Checkout</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function escHtml(str) {
            if (!str) return '';
            const div = document.createElement('div');
            div.textContent = str;
            return div.innerHTML;
        }

        let currentCart = [];

        async function updateCartCount() {
            try {
                const r = await fetch('/current-system/api/studio/cart/get');
                const d = await r.json();
                if (d.status === 'success') {
                    currentCart = d.data;
                    const badge = document.getElementById('cartCountBadge');
                    if (currentCart.length > 0) {
                        badge.textContent = currentCart.reduce((sum, item) => sum + item.quantity, 0);
                        badge.style.display = 'inline-block';
                    } else {
                        badge.style.display = 'none';
                    }
                }
            } catch (e) { console.error('Cart count error', e); }
        }

        function openCart() {
            document.getElementById('cartModal').style.display = 'flex';
            renderCart();
        }

        function closeCart() {
            document.getElementById('cartModal').style.display = 'none';
        }

        async function renderCart() {
            const list = document.getElementById('cartItemsList');
            const footer = document.getElementById('cartFooter');
            
            try {
                const r = await fetch('/current-system/api/studio/cart/get');
                const d = await r.json();
                if (d.status === 'success') {
                    currentCart = d.data;
                    if (currentCart.length === 0) {
                        list.innerHTML = '<div style="text-align:center; padding:40px; color:var(--text-muted);">Your cart is empty.</div>';
                        footer.style.display = 'none';
                        updateCartCount();
                        return;
                    }

                    let total = 0;
                    let html = '<div style="display:flex; flex-direction:column; gap:15px;">';
                    currentCart.forEach((item, idx) => {
                        html += `
                            <div style="display:flex; gap:15px; padding:15px; background:rgba(255,255,255,0.03); border-radius:10px; align-items:center;">
                                <input type="checkbox" class="cart-item-check" data-idx="${idx}" onchange="updateCartTotal()" checked style="width:18px; height:18px; cursor:pointer; accent-color:var(--accent);">
                                <div style="width:50px; height:50px; background:#222; border-radius:6px; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                                    ${item.image_path ? `<img src="/current-system/${item.image_path}" style="width:100%; height:100%; object-fit:cover;">` : '📦'}
                                </div>
                                <div style="flex:1">
                                    <div style="font-weight:600; color:var(--text-main);">${item.item_name}</div>
                                    <div style="font-size:12px; color:var(--text-muted);">Supplier: ${item.supplier_name}</div>
                                </div>
                                <div style="display:flex; align-items:center; gap:10px;">
                                    <button onclick="changeQty(${item.cart_item_id}, ${item.quantity - 1})" style="background:rgba(255,255,255,0.1); border:none; color:white; width:24px; height:24px; border-radius:4px; cursor:pointer;">-</button>
                                    <span style="font-weight:600; min-width:20px; text-align:center;">${item.quantity}</span>
                                    <button onclick="changeQty(${item.cart_item_id}, ${item.quantity + 1})" style="background:rgba(255,255,255,0.1); border:none; color:white; width:24px; height:24px; border-radius:4px; cursor:pointer;">+</button>
                                </div>
                                <div style="width:100px; text-align:right; font-weight:600; color:var(--accent);">
                                    ₱${(item.quantity * item.tax_inclusive_price).toLocaleString('en-PH', {minimumFractionDigits:2})}
                                </div>
                                <button onclick="removeItem(${item.cart_item_id})" style="background:transparent; border:none; color:#ef4444; cursor:pointer; font-size:18px;">&times;</button>
                            </div>
                        `;
                    });
                    html += '</div>';
                    list.innerHTML = html;
                    footer.style.display = 'block';
                    updateCartTotal();
                    updateCartCount();
                }
            } catch (e) {
                list.innerHTML = '<div style="text-align:center; padding:40px; color:#ef4444;">Error loading cart.</div>';
            }
        }

        function toggleSelectAll(checked) {
            document.querySelectorAll('.cart-item-check').forEach(cb => cb.checked = checked);
            updateCartTotal();
        }

        function updateCartTotal() {
            let total = 0;
            let checkedCount = 0;
            const checks = document.querySelectorAll('.cart-item-check');
            checks.forEach(cb => {
                if (cb.checked) {
                    const idx = cb.dataset.idx;
                    const item = currentCart[idx];
                    total += item.quantity * item.tax_inclusive_price;
                    checkedCount++;
                }
            });
            document.getElementById('cartTotalPrice').textContent = '₱' + total.toLocaleString('en-PH', {minimumFractionDigits:2});
            document.getElementById('cartSelectAll').checked = (checkedCount === checks.length && checks.length > 0);
        }

        async function changeQty(itemId, newQty) {
            if (newQty < 1) { removeItem(itemId); return; }
            const fd = new FormData();
            fd.append('cart_item_id', itemId);
            fd.append('quantity', newQty);
            try {
                const r = await fetch('/current-system/api/studio/cart/update', { method:'POST', body:fd });
                renderCart();
            } catch (e) {}
        }

        async function removeItem(itemId) {
            if (!confirm('Remove this item from cart?')) return;
            const fd = new FormData();
            fd.append('cart_item_id', itemId);
            try {
                const r = await fetch('/current-system/api/studio/cart/remove', { method:'POST', body:fd });
                renderCart();
            } catch (e) {}
        }

        function checkoutFromCart() {
            const selectedIdxs = Array.from(document.querySelectorAll('.cart-item-check:checked')).map(cb => cb.dataset.idx);
            if (selectedIdxs.length === 0) { alert('Please select at least one item to checkout.'); return; }
            
            const selectedItems = selectedIdxs.map(idx => currentCart[idx]);
            // Save selected items to session storage for the order form to pick up
            sessionStorage.setItem('pending_checkout_items', JSON.stringify(selectedItems));
            
            window.location.href = '/current-system/studio/checkout/order-form';
        }

        // Initial cart count load
        document.addEventListener('DOMContentLoaded', updateCartCount);
    </script>
</html>
