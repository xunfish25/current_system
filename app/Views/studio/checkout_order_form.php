<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | <?= htmlspecialchars($entity['name'] ?? 'Studio') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #050505;
            --surface: rgba(22, 22, 26, 0.85);
            --border: rgba(255, 255, 255, 0.1);
            --text: #f0f0f0;
            --muted: #9ca3af;
            --accent: #10b981;
            --accent-hover: #059669;
            --danger: #ef4444;
            --glass: rgba(255, 255, 255, 0.03);
        }

        * { box-sizing: border-box; }
        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .header {
            background: rgba(22, 22, 26, 0.9);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header h1 { margin: 0; font-size: 20px; font-weight: 600; }
        .nav-links a { color: var(--accent); text-decoration: none; font-size: 14px; font-weight: 500; }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
            width: 100%;
            flex: 1;
        }

        .checkout-grid {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 30px;
        }

        @media (max-width: 850px) {
            .checkout-grid { grid-template-columns: 1fr; }
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 24px;
        }

        .card-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .form-section { margin-bottom: 30px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        .form-group { display: flex; flex-direction: column; gap: 8px; }
        .form-group.full-width { grid-column: 1 / -1; }
        
        label { font-size: 13px; font-weight: 600; color: var(--muted); }
        .req { color: var(--danger); }

        input, select, textarea {
            background: var(--glass);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 12px 16px;
            color: var(--text);
            font-family: inherit;
            font-size: 14px;
            transition: all 0.2s;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--accent);
            background: rgba(16, 185, 129, 0.05);
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        }

        select option { background: #111; color: #fff; }

        .order-summary {
            position: sticky;
            top: 100px;
        }

        .item-list {
            margin-bottom: 20px;
            max-height: 400px;
            overflow-y: auto;
        }

        .item-row {
            display: flex;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid var(--border);
        }

        .item-row:last-child { border-bottom: none; }

        .item-img {
            width: 50px;
            height: 50px;
            background: #222;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
        }

        .item-img img { width: 100%; height: 100%; object-fit: cover; }

        .item-info { flex: 1; }
        .item-name { font-size: 14px; font-weight: 600; margin-bottom: 2px; }
        .item-meta { font-size: 12px; color: var(--muted); }

        .price-breakdown {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .price-row { display: flex; justify-content: space-between; font-size: 14px; }
        .price-row.total {
            font-size: 18px;
            font-weight: 700;
            color: var(--accent);
            margin-top: 8px;
            padding-top: 12px;
            border-top: 1px solid var(--border);
        }

        .btn-checkout {
            width: 100%;
            background: linear-gradient(135deg, var(--accent), var(--accent-hover));
            color: white;
            border: none;
            padding: 16px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 24px;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.2);
        }

        .btn-checkout:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.3);
        }

        .btn-checkout:disabled {
            background: #374151;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
            opacity: 0.7;
        }

        .pm-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }

        .pm-option { cursor: pointer; }
        .pm-option input { display: none; }
        .pm-card {
            border: 2px solid var(--border);
            border-radius: 12px;
            padding: 16px;
            text-align: center;
            transition: all 0.2s;
            background: var(--glass);
        }

        .pm-option input:checked + .pm-card {
            border-color: var(--accent);
            background: rgba(16, 185, 129, 0.1);
        }

        .pm-icon { font-size: 24px; margin-bottom: 4px; }
        .pm-label { font-size: 14px; font-weight: 700; }

        .spinner {
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,0.2);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            display: inline-block;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        .toast {
            position: fixed;
            top: 30px;
            right: 30px;
            padding: 16px 24px;
            border-radius: 12px;
            background: #333;
            color: white;
            font-weight: 600;
            z-index: 1000;
            transform: translateY(-100px);
            opacity: 0;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .toast.show { transform: translateY(0); opacity: 1; }
        .toast.error { background: var(--danger); }
        .toast.success { background: var(--accent); }
    </style>
</head>
<body>

<div class="header">
    <h1>Finalize Your Order</h1>
    <div class="nav-links">
        <a href="/current-system/studio/equipment-marketplace">← Back to Marketplace</a>
    </div>
</div>

<div class="container">
    <div class="checkout-grid">
        <div class="checkout-form">
            <div class="card">
                <div class="card-title">👤 Contact Information</div>
                <div class="form-row">
                    <div class="form-group full-width">
                        <label>Full Name <span class="req">*</span></label>
                        <input type="text" id="inp_fullname" placeholder="John Doe" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group full-width">
                        <label>Phone Number <span class="req">*</span></label>
                        <input type="tel" id="inp_phone" placeholder="09171234567" required>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-title">📦 Shipping Address</div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Region <span class="req">*</span></label>
                        <select id="sel_region" onchange="loadProvinces()">
                            <option value="">Select Region...</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Province <span class="req">*</span></label>
                        <select id="sel_province" onchange="loadCities()" disabled>
                            <option value="">Select Province...</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>City / Municipality <span class="req">*</span></label>
                        <select id="sel_city" onchange="loadBarangays()" disabled>
                            <option value="">Select City...</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Barangay <span class="req">*</span></label>
                        <select id="sel_barangay" disabled>
                            <option value="">Select Barangay...</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group full-width">
                        <label>Postal Code <span class="req">*</span></label>
                        <input type="text" id="inp_postal" placeholder="e.g. 1000" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group full-width">
                        <label>House No. / Building / Street Name</label>
                        <input type="text" id="inp_street_address" placeholder="e.g. Unit 4B, Sky Tower, 12 Maharlika St.">
                    </div>
                </div>

            </div>

            <div class="card">
                <div class="card-title">💳 Payment Method</div>
                <div class="pm-grid">
                    <label class="pm-option">
                        <input type="radio" name="pm" value="gcash" checked>
                        <div class="pm-card">
                            <div class="pm-icon">💙</div>
                            <div class="pm-label">GCash</div>
                        </div>
                    </label>
                    <label class="pm-option">
                        <input type="radio" name="pm" value="maya">
                        <div class="pm-card">
                            <div class="pm-icon">💚</div>
                            <div class="pm-label">Maya</div>
                        </div>
                    </label>
                    <label class="pm-option">
                        <input type="radio" name="pm" value="card">
                        <div class="pm-card">
                            <div class="pm-icon">💳</div>
                            <div class="pm-label">Card</div>
                        </div>
                    </label>
                    <label class="pm-option">
                        <input type="radio" name="pm" value="bank">
                        <div class="pm-card">
                            <div class="pm-icon">🏦</div>
                            <div class="pm-label">Bank</div>
                        </div>
                    </label>
                </div>
            </div>
        </div>

        <div class="order-summary">
            <div class="card">
                <div class="card-title">🛒 Order Summary</div>
                <div class="item-list" id="summaryItems">
                    <!-- Items will be injected here -->
                </div>
                <div class="price-breakdown">
                    <div class="price-row">
                        <span>Subtotal</span>
                        <span id="summarySubtotal">₱0.00</span>
                    </div>
                    <div class="price-row">
                        <span>VAT (12% included)</span>
                        <span id="summaryVat">₱0.00</span>
                    </div>
                    <div class="price-row total">
                        <span>Total</span>
                        <span id="summaryTotal">₱0.00</span>
                    </div>
                </div>
                <button class="btn-checkout" id="btnPlaceOrder" onclick="placeOrder()">Place Order</button>
            </div>
        </div>
    </div>
</div>

<div class="toast" id="toast"></div>

<script>
    const PSGC = 'https://psgc.gitlab.io/api';
    let selectedItems = [];

    document.addEventListener('DOMContentLoaded', () => {
        loadItemsFromSession();
        loadRegions();
        loadStudioInfo();
    });

    async function loadStudioInfo() {
        try {
            const r = await fetch('/current-system/api/studio/checkout/session-info');
            const d = await r.json();
            if (d.status === 'success') {
                document.getElementById('inp_fullname').value = d.owner_name || '';
            }
        } catch(e) {}
    }

    function loadItemsFromSession() {
        const raw = sessionStorage.getItem('pending_checkout_items');
        if (!raw) {
            window.location.href = '/current-system/studio/equipment-marketplace';
            return;
        }

        selectedItems = JSON.parse(raw);
        renderSummary();
    }

    function renderSummary() {
        const list = document.getElementById('summaryItems');
        let total = 0;
        
        list.innerHTML = selectedItems.map(item => {
            const price = parseFloat(item.tax_inclusive_price || item.product_price);
            const sub = price * (item.quantity || 1);
            total += sub;
            
            return `
                <div class="item-row">
                    <div class="item-img">
                        ${item.image_path ? `<img src="/current-system/${item.image_path}">` : '📦'}
                    </div>
                    <div class="item-info">
                        <div class="item-name">${item.item_name || item.product_name}</div>
                        <div class="item-meta">Qty: ${item.quantity || 1} &middot; ₱${price.toLocaleString('en-PH', {minimumFractionDigits:2})}</div>
                    </div>
                    <div style="font-weight:600">₱${sub.toLocaleString('en-PH', {minimumFractionDigits:2})}</div>
                </div>
            `;
        }).join('');

        const vat = total * 0.12 / 1.12;
        document.getElementById('summarySubtotal').textContent = '₱' + (total - vat).toLocaleString('en-PH', {minimumFractionDigits:2});
        document.getElementById('summaryVat').textContent = '₱' + vat.toLocaleString('en-PH', {minimumFractionDigits:2});
        document.getElementById('summaryTotal').textContent = '₱' + total.toLocaleString('en-PH', {minimumFractionDigits:2});
    }

    // ── PSGC API ──
    async function loadRegions() {
        try {
            const r = await fetch(`${PSGC}/regions/`);
            const d = await r.json();
            const sel = document.getElementById('sel_region');
            d.sort((a,b) => a.name.localeCompare(b.name)).forEach(item => {
                const opt = document.createElement('option');
                opt.value = item.code;
                opt.textContent = item.name;
                sel.appendChild(opt);
            });
        } catch(e) { console.error('Failed to load regions', e); }
    }

    async function loadProvinces() {
        const code = document.getElementById('sel_region').value;
        const sel = document.getElementById('sel_province');
        sel.innerHTML = '<option value="">Loading...</option>';
        sel.disabled = true;
        
        if (!code) { sel.innerHTML = '<option value="">Select Province...</option>'; return; }

        try {
            const r = await fetch(`${PSGC}/regions/${code}/provinces/`);
            const d = await r.json();
            sel.innerHTML = '<option value="">Select Province...</option>';
            d.sort((a,b) => a.name.localeCompare(b.name)).forEach(item => {
                const opt = document.createElement('option');
                opt.value = item.code;
                opt.textContent = item.name;
                sel.appendChild(opt);
            });
            sel.disabled = false;
        } catch(e) { sel.innerHTML = '<option value="">Error loading provinces</option>'; }
    }

    async function loadCities() {
        const code = document.getElementById('sel_province').value;
        const sel = document.getElementById('sel_city');
        sel.innerHTML = '<option value="">Loading...</option>';
        sel.disabled = true;

        if (!code) { sel.innerHTML = '<option value="">Select City...</option>'; return; }

        try {
            const [r1, r2] = await Promise.all([
                fetch(`${PSGC}/provinces/${code}/cities/`).then(r => r.json()),
                fetch(`${PSGC}/provinces/${code}/municipalities/`).then(r => r.json())
            ]);
            const all = [...r1, ...r2].sort((a,b) => a.name.localeCompare(b.name));
            sel.innerHTML = '<option value="">Select City...</option>';
            all.forEach(item => {
                const opt = document.createElement('option');
                opt.value = item.code;
                opt.textContent = item.name;
                sel.appendChild(opt);
            });
            sel.disabled = false;
        } catch(e) { sel.innerHTML = '<option value="">Error loading cities</option>'; }
    }

    async function loadBarangays() {
        const code = document.getElementById('sel_city').value;
        const sel = document.getElementById('sel_barangay');
        sel.innerHTML = '<option value="">Loading...</option>';
        sel.disabled = true;

        if (!code) { sel.innerHTML = '<option value="">Select Barangay...</option>'; return; }

        try {
            const r = await fetch(`${PSGC}/cities-municipalities/${code}/barangays/`);
            const d = await r.json();
            sel.innerHTML = '<option value="">Select Barangay...</option>';
            d.sort((a,b) => a.name.localeCompare(b.name)).forEach(item => {
                const opt = document.createElement('option');
                opt.value = item.code;
                opt.textContent = item.name;
                sel.appendChild(opt);
            });
            sel.disabled = false;
        } catch(e) { sel.innerHTML = '<option value="">Error loading barangays</option>'; }
    }

    async function placeOrder() {
        const btn = document.getElementById('btnPlaceOrder');
        const fields = {
            name: document.getElementById('inp_fullname').value.trim(),
            phone: document.getElementById('inp_phone').value.trim(),
            region: document.getElementById('sel_region'),
            province: document.getElementById('sel_province'),
            city: document.getElementById('sel_city'),
            barangay: document.getElementById('sel_barangay'),
            postal: document.getElementById('inp_postal').value.trim(),
            street: document.getElementById('inp_street_address').value.trim(),
            pm: document.querySelector('input[name="pm"]:checked').value
        };

        if (!fields.name || !fields.phone || !fields.region.value || !fields.province.value || !fields.city.value || !fields.barangay.value || !fields.postal) {
            showToast('Please fill in all required fields.', 'error');
            return;
        }

        btn.disabled = true;
        btn.innerHTML = '<span class="spinner"></span> Processing...';

        const fd = new FormData();
        fd.append('supplier_id', selectedItems[0].supplier_id);
        fd.append('recommendation_ids', selectedItems.map(i => i.recommendation_id || '').filter(id => id).join(','));
        // Also send product IDs for cart-based checkouts (fallback)
        fd.append('product_ids', selectedItems.map(i => i.product_id || '').filter(id => id).join(','));
        fd.append('payment_method', fields.pm);
        fd.append('contact_phone', fields.phone);
        fd.append('customer_name', fields.name);
        fd.append('ship_region', fields.region.options[fields.region.selectedIndex].text);
        fd.append('ship_province', fields.province.options[fields.province.selectedIndex].text);
        fd.append('ship_city', fields.city.options[fields.city.selectedIndex].text);
        fd.append('ship_barangay', fields.barangay.options[fields.barangay.selectedIndex].text);
        fd.append('ship_postal', fields.postal);
        fd.append('ship_street', fields.street);

        // Map items for PayMongo
        // Note: The existing API might expect items in a certain way if it's recommendation-based
        // But the user wants a proper order form. I'll use the existing /api/studio/checkout/create but adapt it if needed.

        try {
            const r = await fetch('/current-system/api/studio/checkout/create', { method: 'POST', body: fd });
            const text = await r.text();
            let d = null;
            try {
                d = JSON.parse(text);
            } catch (pe) {
                console.error('Failed to parse JSON response from checkout/create:', text);
                showToast('Server error. Check console for details.', 'error');
                btn.disabled = false;
                btn.textContent = 'Place Order';
                return;
            }

            if (d.status === 'success' && d.checkout_url) {
                showToast('Redirecting to payment gateway...', 'success');
                setTimeout(() => window.location.href = d.checkout_url, 1000);
            } else {
                showToast(d.message || 'Checkout failed. Please try again.', 'error');
                btn.disabled = false;
                btn.textContent = 'Place Order';
            }
        } catch(e) {
            console.error('Network or fetch error:', e);
            showToast('Network error. Please try again.', 'error');
            btn.disabled = false;
            btn.textContent = 'Place Order';
        }
    }

    function showToast(msg, type = 'success') {
        const t = document.getElementById('toast');
        t.textContent = msg;
        t.className = 'toast ' + type + ' show';
        setTimeout(() => t.classList.remove('show'), 4000);
    }
</script>

</body>
</html>
