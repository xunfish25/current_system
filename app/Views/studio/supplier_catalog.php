<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($supplier['name']) ?> Catalog | <?= htmlspecialchars($entity['name']) ?> | Command Center</title>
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

        .nav-links a {
            color: var(--accent);
            text-decoration: none;
            margin-left: 20px;
            font-size: 14px;
        }

        .nav-links a:hover {
            text-decoration: underline;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .supplier-header {
            display: flex;
            align-items: center;
            margin-bottom: 40px;
            padding: 30px;
            background: var(--surface);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border);
            border-radius: 16px;
        }

        .supplier-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), var(--accent-hover));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin-right: 24px;
        }

        .supplier-info h2 {
            margin: 0 0 8px 0;
            font-size: 28px;
            font-weight: 600;
        }

        .supplier-info .status {
            color: var(--accent);
            font-size: 16px;
            font-weight: 500;
            margin-bottom: 12px;
        }

        .supplier-info .stats {
            display: flex;
            gap: 30px;
        }

        .supplier-info .stat {
            display: flex;
            flex-direction: column;
        }

        .supplier-info .stat .value {
            font-size: 20px;
            font-weight: 700;
            color: var(--text-main);
        }

        .supplier-info .stat .label {
            font-size: 12px;
            color: var(--text-muted);
            text-transform: uppercase;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
        }

        .product-card {
            background: var(--surface);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            transition: transform 0.2s, border-color 0.2s;
        }

        .product-card:hover {
            transform: translateY(-5px);
            border-color: var(--accent);
        }

        .product-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, #1f2937, #374151);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-muted);
            font-size: 14px;
            border-bottom: 1px solid var(--border);
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-info {
            padding: 24px;
        }

        .product-category {
            font-size: 12px;
            color: var(--accent);
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .product-name {
            font-size: 18px;
            font-weight: 600;
            margin: 0 0 12px 0;
            color: var(--text-main);
        }

        .product-specs {
            color: var(--text-muted);
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 20px;
        }

        .product-specs ul {
            margin: 0;
            padding-left: 20px;
        }

        .product-specs li {
            margin-bottom: 4px;
        }

        .warranty-badge {
            display: inline-block;
            background: rgba(16, 185, 129, 0.1);
            color: var(--accent);
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 16px;
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .product-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
        }

        .price-info {
            display: flex;
            flex-direction: column;
        }

        .price {
            font-size: 24px;
            font-weight: 700;
            color: var(--accent);
        }

        .price-note {
            font-size: 11px;
            color: var(--text-muted);
        }

        .quantity-info {
            font-size: 14px;
            color: var(--text-muted);
        }

        .btn {
            background: var(--accent);
            color: #ffffff;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            text-align: center;
            transition: background 0.2s;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background: var(--accent-hover);
        }

        .btn:disabled {
            background: #4b5563;
            cursor: not-allowed;
        }

        .btn-recommend {
            background: transparent;
            color: #10b981;
            border: 2px solid #10b981;
        }

        .btn-recommend:hover {
            background: #10b981;
            color: #ffffff;
        }

        .btn-recommend:disabled {
            background: #4b5563;
            color: #9ca3af;
            border-color: #4b5563;
            cursor: not-allowed;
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
            width: 500px;
            padding: 30px;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal h3 {
            margin-top: 0;
            margin-bottom: 20px;
            color: var(--text-main);
        }

        .modal .form-group {
            margin-bottom: 20px;
        }

        .modal .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            color: var(--text-main);
            font-weight: 500;
        }

        .modal .form-group textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 12px;
            background-color: #0d1117;
            border: 1px solid #30363d;
            color: var(--text-main);
            border-radius: 6px;
            font-family: inherit;
            min-height: 120px;
            resize: vertical;
        }

        .modal .form-group textarea:focus {
            outline: none;
            border-color: var(--accent);
        }

        .modal .product-preview {
            background: rgba(255,255,255,0.05);
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .modal .product-preview img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 6px;
        }

        .modal .product-preview .info h4 {
            margin: 0 0 5px 0;
            color: var(--text-main);
        }

        .modal .product-preview .info .price {
            color: var(--accent);
            font-weight: 600;
        }

        .modal .modal-footer {
            display: flex;
            gap: 15px;
            margin-top: 25px;
        }

        .modal .modal-footer button {
            flex: 1;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
        }

        .modal .modal-footer .btn-cancel {
            background: transparent;
            color: var(--text-muted);
            border: 1px solid var(--border);
        }

        .modal .modal-footer .btn-cancel:hover {
            background: rgba(255,255,255,0.05);
        }

        .modal .modal-footer .btn-submit {
            background: var(--accent);
            color: white;
        }

        .modal .modal-footer .btn-submit:hover {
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

        .filter-bar {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
        }

        .filter-bar select {
            padding: 10px 15px;
            background: var(--surface);
            border: 1px solid var(--border);
            color: var(--text-main);
            border-radius: 8px;
            outline: none;
            font-family: inherit;
        }

        .filter-bar select:focus {
            border-color: var(--accent);
        }
    </style>
</head>
<body>

    <div class="header">
        <h1><?= htmlspecialchars($entity['name']) ?> | Command Center</h1>
        <div class="nav-links">
            <a href="/current-system/studio/equipment-marketplace">← Back to Suppliers</a>
            <a href="javascript:void(0)" onclick="openCart()" id="cartNavBtn" style="position:relative">🛒 Marketplace Cart <span id="cartCountBadge" style="background:var(--accent);color:white;padding:2px 6px;border-radius:10px;font-size:10px;position:absolute;top:-10px;right:-15px;display:none">0</span></a>
            <a href="/current-system/studio/dashboard">Dashboard</a>
        </div>
    </div>

    <div class="container">
        <div class="supplier-header">
            <div class="supplier-icon">🏪</div>
            <div class="supplier-info">
                <h2><?= htmlspecialchars($supplier['name']) ?></h2>
                <div class="status">✓ Verified Supplier</div>
                <div class="stats">
                    <div class="stat">
                        <div class="value"><?= count($products) ?></div>
                        <div class="label">Products</div>
                    </div>
                    <div class="stat">
                        <div class="value">⭐ 4.8</div>
                        <div class="label">Rating</div>
                    </div>
                    <div class="stat">
                        <div class="value">24h</div>
                        <div class="label">Avg. Delivery</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="filter-bar">
            <select id="categoryFilter" onchange="filterProducts()">
                <option value="">All Categories</option>
                <?php 
                $categories = array_unique(array_column($products, 'category'));
                foreach ($categories as $category): 
                ?>
                    <option value="<?= htmlspecialchars($category) ?>"><?= htmlspecialchars($category) ?></option>
                <?php endforeach; ?>
            </select>
            <select id="stockFilter" onchange="filterProducts()">
                <option value="">All Stock Levels</option>
                <option value="instock">In Stock (5+)</option>
                <option value="lowstock">Low Stock (1-4)</option>
                <option value="outofstock">Out of Stock</option>
            </select>
        </div>

        <div class="products-grid" id="productsGrid">
            <?php if (empty($products)): ?>
                <div class="empty-state" style="grid-column: 1 / -1;">
                    <h3>No Products Available</h3>
                    <p>This supplier hasn't listed any products yet.</p>
                </div>
            <?php else: ?>
                <?php foreach ($products as $product): ?>
                    <div class="product-card" data-category="<?= htmlspecialchars($product['category']) ?>" data-stock="<?= $product['quantity'] ?>">
                        <?php if (!empty($product['image_path'])): ?>
                            <div class="product-image">
                                <img src="/current-system/<?= htmlspecialchars($product['image_path']) ?>" alt="<?= htmlspecialchars($product['item_name']) ?>">
                            </div>
                        <?php else: ?>
                            <div class="product-image">No Image Available</div>
                        <?php endif; ?>

                        <div class="product-info">
                            <div class="product-category"><?= htmlspecialchars($product['category']) ?></div>
                            <h3 class="product-name"><?= htmlspecialchars($product['item_name']) ?></h3>

                            <?php if (!empty($product['warranty'])): ?>
                                <div class="warranty-badge">🛡️ <?= htmlspecialchars($product['warranty']) ?></div>
                            <?php endif; ?>

                            <div class="product-specs">
                                <?php 
                                // Aggressive multi-layer cleaning for deeply nested encoding
                                $description = $product['description'];
                                
                                // Multiple passes of HTML entity decoding
                                $cleanDescription = $description;
                                for ($i = 0; $i < 5; $i++) {
                                    $cleanDescription = html_entity_decode($cleanDescription, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                                }
                                
                                // Remove all HTML entity patterns
                                $cleanDescription = preg_replace('/&#\d+;/', '', $cleanDescription);
                                $cleanDescription = preg_replace('/&[a-zA-Z]+;/', '', $cleanDescription);
                                
                                // Remove escape characters
                                $cleanDescription = stripslashes($cleanDescription);
                                
                                // Remove nested brackets and quotes aggressively
                                $cleanDescription = preg_replace('/^\[+|\]+$/m', '', $cleanDescription); // Remove brackets at line start/end
                                $cleanDescription = preg_replace('/^"+|"+$/m', '', $cleanDescription); // Remove quotes at line start/end
                                $cleanDescription = preg_replace('/\\\\+/', '', $cleanDescription); // Remove backslashes
                                
                                // Try to parse as JSON
                                $specs = json_decode($cleanDescription, true);
                                if (is_array($specs)) {
                                    echo "<ul>";
                                    foreach ($specs as $spec) {
                                        // Clean individual spec with aggressive approach
                                        $cleanSpec = $spec;
                                        
                                        // Multiple passes of HTML entity decoding
                                        for ($j = 0; $j < 5; $j++) {
                                            $cleanSpec = html_entity_decode($cleanSpec, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                                        }
                                        
                                        // Remove all HTML entity patterns
                                        $cleanSpec = preg_replace('/&#\d+;/', '', $cleanSpec);
                                        $cleanSpec = preg_replace('/&[a-zA-Z]+;/', '', $cleanSpec);
                                        
                                        // Remove escape characters
                                        $cleanSpec = stripslashes($cleanSpec);
                                        
                                        // Remove nested brackets and quotes aggressively
                                        $cleanSpec = preg_replace('/^\[+|\]+$/m', '', $cleanSpec);
                                        $cleanSpec = preg_replace('/^"+|"+$/m', '', $cleanSpec);
                                        $cleanSpec = preg_replace('/\\\\+/', '', $cleanSpec);
                                        
                                        echo "<li>" . htmlspecialchars($cleanSpec) . "</li>";
                                    }
                                    echo "</ul>";
                                } else {
                                    // If JSON parsing fails, try to parse as comma-separated or display as plain text
                                    $fallbackSpec = html_entity_decode($description, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                                    $fallbackSpec = preg_replace('/&#\d+;/', '', $fallbackSpec);
                                    $fallbackSpec = preg_replace('/&[a-zA-Z]+;/', '', $fallbackSpec);
                                    
                                    // Try to split by comma if it looks like a list
                                    if (strpos($fallbackSpec, ',') !== false && strpos($fallbackSpec, '[') === 0) {
                                        // Remove brackets and split
                                        $fallbackSpec = trim($fallbackSpec, '[]');
                                        $specArray = explode(',', $fallbackSpec);
                                        echo "<ul>";
                                        foreach ($specArray as $spec) {
                                            $spec = trim($spec, '"');
                                            echo "<li>" . htmlspecialchars(trim($spec)) . "</li>";
                                        }
                                        echo "</ul>";
                                    } else {
                                        echo htmlspecialchars($fallbackSpec);
                                    }
                                }
                                ?>
                            </div>

                            <div class="product-footer">
                                <div>
                                    <div class="price">₱<?= number_format($product['tax_inclusive_price'], 2) ?></div>
                                    <div class="price-note">Inclusive of 12% VAT</div>
                                    <div class="quantity-info">
                                        <?php 
                                        if ($product['quantity'] > 4) {
                                            echo "✅ In Stock (" . $product['quantity'] . " units)";
                                        } elseif ($product['quantity'] > 0) {
                                            echo "⚠️ Low Stock (" . $product['quantity'] . " units)";
                                        } else {
                                            echo "❌ Out of Stock";
                                        }
                                        ?>
                                    </div>
                                </div>
                                <?php
                                // Check if user has access to see buttons
                                $showButtons = false;
                                $buttonType = '';
                                $isRecommended = false;
                                
                                if ($userRole === 'Owner') {
                                    $showButtons = true;
                                    $buttonType = 'buy';
                                } elseif ($userRole === 'Employee' && $hasMarketplaceAccess) {
                                    $showButtons = true;
                                    $buttonType = 'recommend';
                                    // Check if already recommended
                                    $isRecommended = in_array($product['id'], $recommendations ?? []);
                                }
                                
                                if ($showButtons):
                                ?>
                                    <?php if ($buttonType === 'buy'): ?>
                                        <button class="btn" 
                                            <?= $product['quantity'] > 0 ? '' : 'disabled' ?>
                                            onclick="orderProduct(<?= htmlspecialchars($product['id']) ?>)">
                                            <?= $product['quantity'] > 0 ? 'Add to Cart' : 'Out of Stock' ?>
                                        </button>
                                    <?php elseif ($buttonType === 'recommend'): ?>
                                        <button class="btn btn-recommend" 
                                            <?= $isRecommended || $product['quantity'] <= 0 ? 'disabled' : '' ?>
                                            onclick="openRecommendModal(<?= htmlspecialchars($product['id']) ?>, '<?= htmlspecialchars($product['item_name']) ?>', '<?= htmlspecialchars($product['tax_inclusive_price']) ?>', <?= htmlspecialchars($supplier['id']) ?>)">
                                            <?= $isRecommended ? '⭐ Recommended' : '📋 Recommend to Owner' ?>
                                        </button>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Recommendation Modal -->
    <div id="recommendModal" class="modal-overlay">
        <div class="modal">
            <h3>📋 Product Evaluation Report</h3>
            
            <div class="product-preview" id="modalProductPreview">
                <div class="placeholder-icon">📦</div>
                <div class="info">
                    <h4 id="modalProductName">Product Name</h4>
                    <div class="price" id="modalProductPrice">₱0.00</div>
                </div>
            </div>

            <form id="recommendForm">
                <input type="hidden" id="modalProductId" name="product_id">
                <input type="hidden" id="modalSupplierId" name="supplier_id">
                
                <div class="form-group">
                    <label for="employeeNotes">Evaluation & Feedback</label>
                    <textarea id="employeeNotes" name="employee_notes" placeholder="Why is this gear a good fit for our current studio setup?" required></textarea>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeRecommendModal()">Cancel</button>
                    <button type="submit" class="btn-submit">Submit Recommendation</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Cart Modal -->
    <div id="cartModal" class="modal-overlay">
        <div class="modal" style="width: 700px;">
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

        function filterProducts() {
            const categoryFilter = document.getElementById('categoryFilter').value.toLowerCase();
            const stockFilter = document.getElementById('stockFilter').value;
            
            const products = document.querySelectorAll('.product-card');
            products.forEach(product => {
                const category = product.dataset.category.toLowerCase();
                const stock = parseInt(product.dataset.stock);
                
                let show = true;
                
                if (categoryFilter && !category.includes(categoryFilter)) {
                    show = false;
                }
                
                if (stockFilter) {
                    if (stockFilter === 'instock' && stock < 5) show = false;
                    if (stockFilter === 'lowstock' && (stock < 1 || stock > 4)) show = false;
                    if (stockFilter === 'outofstock' && stock > 0) show = false;
                }
                
                product.style.display = show ? 'block' : 'none';
            });
        }

        async function orderProduct(productId) {
            const btn = event.target;
            const originalText = btn.textContent;
            btn.disabled = true; 
            btn.textContent = 'Adding...';

            const fd = new FormData();
            fd.append('product_id', productId);
            try {
                const r = await fetch('/current-system/api/studio/cart/add', { method:'POST', body:fd });
                const d = await r.json();
                if (d.status === 'success') {
                    showToast('✅ Added to cart!');
                    updateCartCount();
                    btn.textContent = 'Added ✓';
                    setTimeout(() => { btn.disabled = false; btn.textContent = originalText; }, 2000);
                } else {
                    showToast(d.message || 'Could not add item.', 'error');
                    btn.disabled = false; btn.textContent = originalText;
                }
            } catch {
                showToast('Network error. Please try again.', 'error');
                btn.disabled = false; btn.textContent = originalText;
            }
        }

        // Initial cart count load
        document.addEventListener('DOMContentLoaded', updateCartCount);

        function openRecommendModal(productId, productName, productPrice, supplierId) {
            document.getElementById('modalProductId').value = productId;
            document.getElementById('modalSupplierId').value = supplierId;
            document.getElementById('modalProductName').textContent = productName;
            document.getElementById('modalProductPrice').textContent = '₱' + parseFloat(productPrice).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            document.getElementById('employeeNotes').value = '';
            document.getElementById('recommendModal').style.display = 'flex';
        }

        function closeRecommendModal() {
            document.getElementById('recommendModal').style.display = 'none';
            document.getElementById('recommendForm').reset();
        }

        // Handle recommendation form submission
        document.getElementById('recommendForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = new FormData(e.target);
            
            try {
                const response = await fetch('/current-system/api/studio/recommendation/submit', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.status === 'success') {
                    showToast('Recommendation sent to Studio Owner for review.');
                    closeRecommendModal();
                    // Reload page to update button states
                    setTimeout(() => window.location.reload(), 1500);
                } else {
                    showToast(result.message || 'Failed to submit recommendation', 'error');
                }
            } catch (error) {
                showToast('Network error. Please try again.', 'error');
            }
        });

        function showToast(message, type = 'success') {
            // Create toast notification
            const toast = document.createElement('div');
            toast.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: ${type === 'success' ? '#10b981' : '#ef4444'};
                color: white;
                padding: 15px 20px;
                border-radius: 8px;
                z-index: 2000;
                font-weight: 500;
                box-shadow: 0 4px 12px rgba(0,0,0,0.3);
                transform: translateX(100%);
                transition: transform 0.3s ease;
            `;
            toast.textContent = message;
            document.body.appendChild(toast);
            
            // Animate in
            setTimeout(() => {
                toast.style.transform = 'translateX(0)';
            }, 100);
            
            // Remove after 3 seconds
            setTimeout(() => {
                toast.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    if (document.body.contains(toast)) {
                        document.body.removeChild(toast);
                    }
                }, 300);
            }, 3000);
        }
    </script>
</body>
</html>
