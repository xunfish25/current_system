<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Evaluation Reports | <?= htmlspecialchars($entity['name'] ?? '') ?> | Command Center</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--bg:#050505;--surface:rgba(22,22,26,.85);--border:rgba(255,255,255,.1);--text:#f0f0f0;--muted:#9ca3af;--accent:#10b981;--warn:#f59e0b;--danger:#ef4444}
        *{box-sizing:border-box}
        body{background:var(--bg);color:var(--text);font-family:'Inter',sans-serif;margin:0;padding:0}
        .header{background:rgba(22,22,26,.9);backdrop-filter:blur(12px);border-bottom:1px solid var(--border);padding:20px 40px;display:flex;justify-content:space-between;align-items:center}
        .header h1{margin:0;font-size:22px;font-weight:600}
        .nav-links a{color:var(--accent);text-decoration:none;margin-left:20px;font-size:14px}
        .container{max-width:1300px;margin:0 auto;padding:36px 20px}
        .page-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:30px;background:var(--surface);border:1px solid var(--border);border-radius:14px;padding:24px 28px}
        .page-header h2{margin:0;font-size:22px;font-weight:700}
        .stats-row{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:16px;margin-bottom:28px}
        .stat{background:var(--surface);border:1px solid var(--border);border-radius:12px;padding:18px;text-align:center}
        .stat .value{font-size:30px;font-weight:700;margin-bottom:4px}
        .stat .label{color:var(--muted);font-size:12px;text-transform:uppercase}
        .stat.pending .value{color:var(--warn)}
        .stat.approved .value{color:var(--accent)}
        .stat.rejected .value{color:var(--danger)}
        .stat.purchased .value{color:#60a5fa}

        /* Payment success banner */
        .payment-banner{display:flex;gap:14px;align-items:center;background:rgba(16,185,129,.1);border:1px solid rgba(16,185,129,.3);border-radius:12px;padding:16px 20px;margin-bottom:24px}
        .payment-banner h4{margin:0 0 4px;font-size:15px;color:var(--accent)}
        .payment-banner p{margin:0;font-size:13px;color:var(--muted)}

        /* Supplier group */
        .supplier-group{margin-bottom:32px}
        .supplier-group-header{display:flex;justify-content:space-between;align-items:center;background:rgba(16,185,129,.06);border:1px solid rgba(16,185,129,.15);border-radius:12px 12px 0 0;padding:16px 22px}
        .supplier-group-header h3{margin:0;font-size:16px;font-weight:600;display:flex;align-items:center;gap:10px}
        .checkout-btn{background:linear-gradient(135deg,#10b981,#059669);color:#fff;border:none;padding:10px 22px;border-radius:10px;font-weight:700;font-size:14px;cursor:pointer;transition:all .2s;display:flex;align-items:center;gap:8px}
        .checkout-btn:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(16,185,129,.4)}
        .checkout-btn:disabled{background:#374151;cursor:not-allowed;transform:none;box-shadow:none}
        .checkout-total{font-size:13px;color:var(--muted);margin-top:4px}

        /* Cards */
        .cards-list{border:1px solid rgba(255,255,255,.07);border-top:none;border-radius:0 0 12px 12px;overflow:hidden}
        .rec-card{background:var(--surface);border-bottom:1px solid rgba(255,255,255,.07);padding:20px 22px;display:grid;grid-template-columns:80px 1fr auto;gap:18px;align-items:start;transition:background .2s}
        .rec-card:last-child{border-bottom:none}
        .rec-card:hover{background:rgba(22,27,34,.95)}
        .rec-card.approved-card{border-left:3px solid var(--accent)}
        .rec-card.rejected-card{border-left:3px solid var(--danger);opacity:.6}
        .rec-card.purchased-card{border-left:3px solid #60a5fa;opacity:.7}
        .prod-img{width:80px;height:80px;object-fit:cover;border-radius:10px;background:#1f2937;display:flex;align-items:center;justify-content:center;color:var(--muted);font-size:24px;flex-shrink:0;overflow:hidden}
        .prod-img img{width:100%;height:100%;object-fit:cover}
        .prod-info h4{margin:0 0 4px;font-size:16px;font-weight:600}
        .prod-price{color:var(--accent);font-size:18px;font-weight:700;margin-bottom:6px}
        .prod-meta{font-size:13px;color:var(--muted);margin-bottom:8px}
        .employee-badge{display:inline-flex;align-items:center;gap:6px;background:rgba(16,185,129,.08);border:1px solid rgba(16,185,129,.15);color:var(--accent);padding:4px 10px;border-radius:20px;font-size:12px;font-weight:500;margin-bottom:8px}
        .notes-box{background:rgba(255,255,255,.04);border:1px solid var(--border);border-radius:8px;padding:10px 14px;font-size:13px;color:var(--text);line-height:1.5;max-width:500px}
        .card-actions{display:flex;flex-direction:column;gap:8px;min-width:130px}
        .btn{padding:9px 18px;border-radius:8px;font-weight:600;font-size:13px;border:none;cursor:pointer;transition:all .2s;text-align:center}
        .btn-approve{background:var(--accent);color:#fff}
        .btn-approve:hover{background:#059669}
        .btn-reject{background:transparent;border:1px solid var(--danger);color:var(--danger)}
        .btn-reject:hover{background:var(--danger);color:#fff}
        .btn:disabled{opacity:.5;cursor:not-allowed}
        .status-badge{display:inline-block;padding:5px 12px;border-radius:20px;font-size:12px;font-weight:600;text-transform:uppercase}
        .status-pending{background:rgba(245,158,11,.1);color:var(--warn);border:1px solid rgba(245,158,11,.2)}
        .status-approved{background:rgba(16,185,129,.1);color:var(--accent);border:1px solid rgba(16,185,129,.2)}
        .status-rejected{background:rgba(239,68,68,.1);color:var(--danger);border:1px solid rgba(239,68,68,.2)}
        .status-purchased{background:rgba(96,165,250,.1);color:#60a5fa;border:1px solid rgba(96,165,250,.2)}

        /* Rejection Note Styles */
        .rejection-box {
            background: rgba(239,68,68,.08);
            border: 1px solid rgba(239,68,68,.15);
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 13px;
            color: #fca5a5;
            line-height: 1.5;
            margin-top: 10px;
        }
        .rejection-box strong { color: var(--danger); }
        
        .badge-read-only {
            background: #374151;
            color: #9ca3af;
            font-size: 10px;
            padding: 2px 8px;
            border-radius: 4px;
            text-transform: uppercase;
            font-weight: 700;
            margin-left: 8px;
            vertical-align: middle;
        }

        /* Filter bar */
        .filter-bar{display:flex;gap:12px;margin-bottom:22px;flex-wrap:wrap}
        .filter-bar select{padding:9px 14px;background:var(--surface);border:1px solid var(--border);color:var(--text);border-radius:8px;font-family:inherit;font-size:13px;min-width:150px}
        .filter-bar select:focus{outline:none;border-color:var(--accent)}

        /* Detailed Expansion View */
        .rec-card {
            cursor: pointer;
            display: flex;
            flex-direction: column;
            padding: 0 !important;
            transition: all 0.3s ease;
        }
        .rec-card:hover { background: rgba(255,255,255,0.02); }
        
        .card-main {
            padding: 20px 22px;
            display: grid;
            grid-template-columns: 80px 1fr auto;
            gap: 18px;
            align-items: center;
        }
        
        .item-detail-view {
            display: none;
            padding: 30px;
            background: rgba(10, 10, 10, 0.4);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            animation: slideDown 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .item-detail-view.show { display: block; }
        
        .detail-grid {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 35px;
        }
        .detail-img-wrap {
            width: 100%;
            aspect-ratio: 1;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid var(--border);
            background: #111;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        .detail-img-wrap img { width: 100%; height: 100%; object-fit: cover; }
        .detail-img-wrap div { height: 100%; display: flex; align-items: center; justify-content: center; font-size: 60px; }

        .detail-header { margin-bottom: 25px; }
        .detail-header h3 { margin: 0 0 5px; font-size: 24px; font-weight: 700; color: #fff; }
        .detail-category { color: var(--accent); font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }

        .detail-row { 
            display: grid; 
            grid-template-columns: repeat(3, 1fr); 
            gap: 20px; 
            margin-bottom: 30px; 
            background: rgba(255,255,255,0.03);
            padding: 20px;
            border-radius: 12px;
            border: 1px solid var(--border);
        }
        .detail-item label { display: block; font-size: 10px; text-transform: uppercase; color: var(--muted); margin-bottom: 6px; font-weight: 800; letter-spacing: 0.5px; }
        .detail-item .val { font-size: 16px; font-weight: 600; color: #fff; }
        .detail-item .price-val { color: var(--accent); font-size: 20px; }

        .detail-section-label { font-size: 11px; text-transform: uppercase; color: var(--muted); margin-bottom: 10px; font-weight: 800; display: block; border-left: 3px solid var(--accent); padding-left: 10px; }
        .detail-text { font-size: 14px; line-height: 1.7; color: #d1d5db; white-space: pre-line; margin-bottom: 25px; }
        
        .rec-box-detailed {
            padding: 20px;
            background: rgba(16,185,129,0.07);
            border: 1px solid rgba(16,185,129,0.2);
            border-radius: 12px;
            position: relative;
        }
        .rec-box-detailed::before {
            content: '“';
            position: absolute;
            top: 10px;
            left: 15px;
            font-size: 40px;
            color: rgba(16,185,129,0.2);
            font-family: serif;
        }
        .rec-text { position: relative; z-index: 1; padding-left: 15px; font-style: italic; color: #ecfdf5; font-size: 15px; }
        
        .expand-hint { font-size: 11px; color: var(--accent); opacity: 0.7; transition: opacity 0.2s; }
        .rec-card:hover .expand-hint { opacity: 1; }

        /* Checkout modal */
        .overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.7);z-index:900;align-items:center;justify-content:center}
        .overlay.show{display:flex}
        .modal{background:#0d1117;border:1px solid rgba(255,255,255,.1);border-radius:16px;padding:32px;max-width:520px;width:94%;max-height:90vh;overflow-y:auto}
        .modal h3{margin:0 0 6px;font-size:18px}
        .modal p{color:var(--muted);font-size:14px;margin:0 0 20px}
        .line-items-table{width:100%;border-collapse:collapse;margin-bottom:18px}
        .line-items-table th{text-align:left;font-size:12px;text-transform:uppercase;color:var(--muted);padding:8px 0;border-bottom:1px solid var(--border)}
        .line-items-table td{padding:10px 0;font-size:13px;border-bottom:1px solid rgba(255,255,255,.05)}
        .line-items-table .amount{text-align:right;color:var(--accent);font-weight:600}
        .total-row{display:flex;justify-content:space-between;align-items:center;background:rgba(16,185,129,.07);border:1px solid rgba(16,185,129,.15);border-radius:10px;padding:14px 18px;margin-bottom:20px}
        .total-row .total-label{font-size:13px;color:var(--muted)}
        .total-row .total-value{font-size:20px;font-weight:700;color:var(--accent)}
        .vat-note{font-size:12px;color:var(--muted);margin-top:4px}
        .modal-actions{display:flex;gap:12px}
        .btn-proceed{flex:1;background:linear-gradient(135deg,#10b981,#059669);color:#fff;padding:14px;border-radius:10px;font-weight:700;font-size:15px;border:none;cursor:pointer;transition:all .2s}
        .btn-proceed:hover{transform:translateY(-1px);box-shadow:0 6px 20px rgba(16,185,129,.4)}
        .btn-cancel{background:transparent;border:1px solid var(--border);color:var(--muted);padding:14px 20px;border-radius:10px;font-weight:600;cursor:pointer}
        .spinner{width:18px;height:18px;border:2px solid rgba(255,255,255,.3);border-top-color:#fff;border-radius:50%;animation:spin .7s linear infinite;display:inline-block;vertical-align:middle;margin-right:8px}
        @keyframes spin{to{transform:rotate(360deg)}}
        .empty-state{text-align:center;padding:60px;color:var(--muted)}
        .empty-state h3{font-size:20px;color:var(--text);margin-bottom:10px}
        .toast{position:fixed;top:24px;right:24px;padding:14px 20px;border-radius:10px;font-weight:600;font-size:14px;z-index:9999;transform:translateX(120%);transition:transform .3s;max-width:320px}
        .toast.success{background:#059669;color:#fff}
        .toast.error{background:#dc2626;color:#fff}
        .toast.show{transform:translateX(0)}
        /* ── Modal sections ── */
        .modal-section{background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.08);border-radius:10px;padding:16px 18px;margin-bottom:14px}
        .modal-section-title{font-size:12px;text-transform:uppercase;letter-spacing:.08em;color:var(--accent);font-weight:700;margin-bottom:12px}
        .info-grid2{display:grid;grid-template-columns:1fr 1fr;gap:12px}
        .info-field label{display:block;font-size:12px;color:var(--muted);margin-bottom:4px}
        .info-field .req{color:var(--danger)}
        .auto-field{background:rgba(16,185,129,.06);border:1px solid rgba(16,185,129,.15);border-radius:7px;padding:9px 12px;font-size:14px;font-weight:600;color:var(--text);min-height:38px;display:flex;align-items:center}
        .auto-spinner{width:14px;height:14px;border:2px solid rgba(255,255,255,.2);border-top-color:var(--accent);border-radius:50%;animation:spin .7s linear infinite}
        .modal-input{width:100%;padding:9px 12px;background:rgba(255,255,255,.05);border:1px solid var(--border);border-radius:7px;color:var(--text);font-family:inherit;font-size:13px;box-sizing:border-box;transition:border-color .2s}
        .modal-input:focus{outline:none;border-color:var(--accent)}
        .modal-input:disabled{opacity:.4;cursor:not-allowed}
        /* Force dark background on select options so they're visible on dark UI */
        .modal-input option{background:#0d1117;color:#f0f0f0}
        /* Payment method cards */
        .pm-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:10px}
        .pm-option{cursor:pointer}
        .pm-option input[type=radio]{display:none}
        .pm-card{border:2px solid rgba(255,255,255,.1);border-radius:10px;padding:12px 8px;text-align:center;transition:all .2s;background:rgba(255,255,255,.03)}
        .pm-card:hover{border-color:rgba(16,185,129,.4);background:rgba(16,185,129,.05)}
        .pm-card.selected{border-color:var(--accent);background:rgba(16,185,129,.1);box-shadow:0 0 0 2px rgba(16,185,129,.2)}
        .pm-icon{font-size:24px;margin-bottom:4px}
        .pm-label{font-size:13px;font-weight:700;color:var(--text)}
        .pm-sub{font-size:11px;color:var(--muted)}

    </style>
</head>
<body>
<div class="header">
    <h1><?= htmlspecialchars($entity['name'] ?? 'Studio') ?> | Command Center</h1>
    <div class="nav-links">
        <a href="/current-system/studio/dashboard">← Dashboard</a>
        <a href="/current-system/studio/equipment-marketplace">Marketplace</a>
        <a href="/current-system/studio/marketplace/orders" style="color:var(--accent); font-weight:600;">My Orders</a>
    </div>
</div>

<div class="container">
    <?php if(($_GET['payment'] ?? '') === 'success'): ?>
    <div class="payment-banner">
        <span style="font-size:32px">✅</span>
        <div>
            <h4>Payment Successful!</h4>
            <p>Your batch purchase has been confirmed. Items are being synced to your inventory and financial ledger automatically.</p>
        </div>
    </div>
    <?php elseif(($_GET['payment'] ?? '') === 'cancelled'): ?>
    <div class="payment-banner" style="background:rgba(245,158,11,.08);border-color:rgba(245,158,11,.2)">
        <span style="font-size:32px">⚠️</span>
        <div>
            <h4 style="color:var(--warn)">Payment Cancelled</h4>
            <p>Your approved items are still queued. You can retry checkout anytime.</p>
        </div>
    </div>
    <?php endif; ?>

    <div class="page-header">
        <h2>📋 Product Evaluation Reports <?php if (!$isOwner): ?><span class="badge-read-only">Read-Only View</span><?php endif; ?></h2>
        <div style="display:flex; gap:12px; align-items:center;">
            <a href="javascript:void(0)" onclick="openCart()" id="cartNavBtn" style="position:relative; color:var(--accent); text-decoration:none; font-size:14px; font-weight:500;">🛒 Marketplace Cart <span id="cartCountBadge" style="background:var(--accent);color:white;padding:2px 6px;border-radius:10px;font-size:10px;position:absolute;top:-10px;right:-15px;display:none">0</span></a>
        </div>
    </div>

    <div class="stats-row">
        <div class="stat pending"><div class="value" id="cntPending">0</div><div class="label">Pending Review</div></div>
        <div class="stat approved"><div class="value" id="cntApproved">0</div><div class="label">Approved</div></div>
        <div class="stat rejected"><div class="value" id="cntRejected">0</div><div class="label">Rejected</div></div>
        <div class="stat purchased"><div class="value" id="cntPurchased">0</div><div class="label">Purchased</div></div>
    </div>

    <div class="filter-bar">
        <select id="statusFilter" onchange="render()">
            <option value="">All Status</option>
            <option value="Pending">Pending</option>
            <option value="Approved">Approved</option>
            <option value="Rejected">Rejected</option>
            <option value="Purchased">Purchased</option>
        </select>
        <select id="sortBy" onchange="render()">
            <option value="newest">Newest First</option>
            <option value="oldest">Oldest First</option>
        </select>
    </div>

    <div id="mainContainer">
        <div class="empty-state"><div style="font-size:40px;margin-bottom:16px">⏳</div><h3>Loading...</h3></div>
    </div>
</div>

        <div class="modal-actions">
            <button class="btn-cancel" onclick="closeCheckout()">Cancel</button>
            <button class="btn-proceed" id="proceedBtn" onclick="proceedCheckout()" disabled style="opacity:.5;cursor:not-allowed">
                Proceed to Payment →
            </button>
        </div>
    </div>
</div>


<!-- Rejection Modal -->
<div class="overlay" id="rejectionOverlay">
    <div class="modal" style="max-width:400px">
        <h3>❌ Reject Recommendation</h3>
        <p>Please provide feedback for the employee on why this suggestion was rejected.</p>
        <div class="modal-section">
            <textarea id="rejectionNote" class="modal-input" style="min-height:100px; padding:12px;" placeholder="e.g., Too expensive for current budget..."></textarea>
        </div>
        <div class="modal-actions">
            <button class="btn-cancel" onclick="closeRejection()">Cancel</button>
            <button class="btn btn-reject" style="flex:1; border:none; background:var(--danger); color:#fff;" onclick="submitRejection()">Confirm Rejection</button>
        </div>
    </div>
</div>

<div class="toast" id="toast"></div>

<!-- Cart Modal -->
<div id="cartModal" class="overlay">
    <div class="modal" style="width: 700px; background: #0d1117;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h3 style="margin:0">🛒 Your Marketplace Cart</h3>
            <button class="btn-cancel" onclick="closeCart()" style="padding:4px 8px; border-radius:4px; font-size:12px;">Close</button>
        </div>
        
        <div id="cartItemsList" style="margin-bottom:20px;">
            <!-- Cart items load here -->
            <div style="text-align:center; padding:40px; color:var(--muted);">Loading cart...</div>
        </div>

        <div id="cartFooter" style="border-top:1px solid var(--border); padding-top:20px; display:none;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                <div style="color:var(--muted)">Total (VAT Inclusive):</div>
                <div id="cartTotalPrice" style="font-size:24px; font-weight:700; color:var(--accent);">₱0.00</div>
            </div>
            <div style="display:flex; gap:15px;">
                <button class="btn-cancel" style="flex:1" onclick="closeCart()">Continue Shopping</button>
                <button class="btn btn-approve" style="flex:2" onclick="openDirectCheckout()">Proceed to Checkout</button>
            </div>
        </div>
    </div>
</div>

<script>
let allRecs        = [];
const isOwner      = <?= json_encode($isOwner) ?>;
let pendingCheckout = null;   // { supplierId, items[] }
let pendingRejectionId = null;
const checkoutGroups = {};    // keyed by supplierId — avoids JSON-in-onclick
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
    document.getElementById('cartModal').classList.add('show');
    renderCart();
}

function closeCart() {
    document.getElementById('cartModal').classList.remove('show');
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
                list.innerHTML = '<div style="text-align:center; padding:40px; color:var(--muted);">Your cart is empty.</div>';
                footer.style.display = 'none';
                updateCartCount();
                return;
            }

            let total = 0;
            let html = '<div style="display:flex; flex-direction:column; gap:15px;">';
            currentCart.forEach(item => {
                const subtotal = item.quantity * item.tax_inclusive_price;
                total += subtotal;
                html += `
                    <div style="display:flex; gap:15px; padding:15px; background:rgba(255,255,255,0.03); border-radius:10px; align-items:center;">
                        <div style="width:50px; height:50px; background:#222; border-radius:6px; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                            ${item.image_path ? `<img src="/current-system/${item.image_path}" style="width:100%; height:100%; object-fit:cover;">` : '📦'}
                        </div>
                        <div style="flex:1">
                            <div style="font-weight:600; color:var(--text-main);">${item.item_name}</div>
                            <div style="font-size:12px; color:var(--muted);">Supplier: ${item.supplier_name}</div>
                        </div>
                        <div style="display:flex; align-items:center; gap:10px;">
                            <button onclick="changeQty(${item.cart_item_id}, ${item.quantity - 1})" style="background:rgba(255,255,255,0.1); border:none; color:white; width:24px; height:24px; border-radius:4px; cursor:pointer;">-</button>
                            <span style="font-weight:600; min-width:20px; text-align:center; color:white;">${item.quantity}</span>
                            <button onclick="changeQty(${item.cart_item_id}, ${item.quantity + 1})" style="background:rgba(255,255,255,0.1); border:none; color:white; width:24px; height:24px; border-radius:4px; cursor:pointer;">+</button>
                        </div>
                        <div style="width:100px; text-align:right; font-weight:600; color:var(--accent);">
                            ₱${subtotal.toLocaleString('en-PH', {minimumFractionDigits:2})}
                        </div>
                        <button onclick="removeItem(${item.cart_item_id})" style="background:transparent; border:none; color:#ef4444; cursor:pointer; font-size:18px;">&times;</button>
                    </div>
                `;
            });
            html += '</div>';
            list.innerHTML = html;
            document.getElementById('cartTotalPrice').textContent = '₱' + total.toLocaleString('en-PH', {minimumFractionDigits:2});
            footer.style.display = 'block';
            updateCartCount();
        }
    } catch (e) {
        list.innerHTML = '<div style="text-align:center; padding:40px; color:#ef4444;">Error loading cart.</div>';
    }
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

function openDirectCheckout() {
    if (currentCart.length === 0) return;
    
    // Save current cart to session for the order form
    sessionStorage.setItem('pending_checkout_items', JSON.stringify(currentCart));
    window.location.href = '/current-system/studio/checkout/order-form';
}

async function addToCartFromRec(productId, recId, btn) {
    const originalText = btn.textContent;
    btn.disabled = true;
    btn.textContent = 'Adding...';

    const fd = new FormData();
    fd.append('product_id', productId);
    fd.append('recommendation_id', recId);
    
    try {
        const r = await fetch('/current-system/api/studio/cart/add', { method:'POST', body:fd });
        const d = await r.json();
        if (d.status === 'success') {
            showToast('✅ Added to cart!');
            updateCartCount();
            btn.textContent = 'Added ✓';
            setTimeout(() => { btn.disabled = false; btn.textContent = originalText; }, 2000);
        } else {
            showToast(d.message || 'Error', 'error');
            btn.disabled = false;
            btn.textContent = originalText;
        }
    } catch {
        showToast('Network error', 'error');
        btn.disabled = false;
        btn.textContent = originalText;
    }
}

// Initial cart count load
document.addEventListener('DOMContentLoaded', updateCartCount);
async function loadRecommendations() {
    try {
        const res  = await fetch('/current-system/api/studio/recommendations');
        const data = await res.json();
        if (data.status === 'success') {
            allRecs = data.data;
            render();
            updateStats();

            // Check for selective checkout from cart
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('checkout') === 'true') {
                window.location.href = '/current-system/studio/checkout/order-form';
            }
        } else {
            showError(data.message);
        }
    } catch { showError('Network error'); }
}

function updateStats() {
    document.getElementById('cntPending').textContent   = allRecs.filter(r => r.status === 'Pending').length;
    document.getElementById('cntApproved').textContent  = allRecs.filter(r => r.status === 'Approved').length;
    document.getElementById('cntRejected').textContent  = allRecs.filter(r => r.status === 'Rejected').length;
    document.getElementById('cntPurchased').textContent = allRecs.filter(r => r.status === 'Purchased').length;
}

// ── Render ────────────────────────────────────────────────────────
function render() {
    const statusF = document.getElementById('statusFilter').value;
    const sort    = document.getElementById('sortBy').value;
    const mc      = document.getElementById('mainContainer');

    let filtered = allRecs.filter(r => !statusF || r.status === statusF);
    filtered.sort((a,b) => sort === 'newest' ? new Date(b.created_at)-new Date(a.created_at) : new Date(a.created_at)-new Date(b.created_at));

    if (!filtered.length) {
        mc.innerHTML = `<div class="empty-state"><div style="font-size:40px;margin-bottom:16px">📭</div><h3>No Recommendations</h3><p>${statusF ? `No ${statusF.toLowerCase()} items` : 'No recommendations submitted yet'}</p></div>`;
        return;
    }

    // Group Approved by supplier
    const approvedBySupplier = {};
    filtered.filter(r => r.status === 'Approved' && !r.batch_order_id).forEach(r => {
        if (!approvedBySupplier[r.supplier_id]) approvedBySupplier[r.supplier_id] = { name: r.supplier_name, items: [] };
        approvedBySupplier[r.supplier_id].items.push(r);
    });

    let html = '';

    // Render checkout groups for approved items
    if (!statusF || statusF === 'Approved') {
        Object.entries(approvedBySupplier).forEach(([supplierId, grp]) => {
            checkoutGroups[supplierId] = grp; // safe reference, no HTML injection risk
            const total   = grp.items.reduce((s,i) => s + parseFloat(i.product_price), 0);
            const vatPart = (total * 0.12 / 1.12).toFixed(2);
            html += `
            <div class="supplier-group">
                <div class="supplier-group-header">
                    <div>
                        <h3>🏪 ${escHtml(grp.name)} <span style="font-size:13px;color:var(--muted);font-weight:400">${grp.items.length} approved item${grp.items.length > 1 ? 's' : ''}</span></h3>
                        <div class="checkout-total">Items ready for cart</div>
                    </div>
                </div>
                <div class="cards-list">
                    ${grp.items.map(r => recCard(r)).join('')}
                </div>
            </div>`;
        });
    }

    // Render all other cards (non-approved or filtered)
    const others = filtered.filter(r => {
        if (r.status !== 'Approved') return true;
        if (r.batch_order_id) return true;
        return statusF !== 'Approved';
    });

    if (others.length && !Object.keys(approvedBySupplier).length) {
        html += `<div class="cards-list" style="border-radius:12px;border:1px solid rgba(255,255,255,.07)">
            ${others.map(r => recCard(r)).join('')}
        </div>`;
    } else if (!statusF || statusF !== 'Approved') {
        const nonApproved = filtered.filter(r => r.status !== 'Approved');
        if (nonApproved.length) {
            html += `<div class="cards-list" style="border-radius:12px;border:1px solid rgba(255,255,255,.07);margin-top:${Object.keys(approvedBySupplier).length?'0':'0'}">
                ${nonApproved.map(r => recCard(r)).join('')}
            </div>`;
        }
    }

    mc.innerHTML = html || `<div class="empty-state"><h3>No items to display</h3></div>`;
}

function recCard(r) {
    const isPending  = r.status === 'Pending';
    const date       = new Date(r.created_at).toLocaleDateString('en-PH',{year:'numeric',month:'short',day:'numeric'});
    const statusCls  = r.status.toLowerCase();
    const imgHtml    = r.image_path
        ? `<img src="/current-system/${escHtml(r.image_path)}" alt="">`
        : `<div>📦</div>`;

    let rejectionHtml = '';
    if (r.rejection_note) {
        rejectionHtml = `
            <div class="rejection-box" style="margin-top: 20px;">
                <strong>Owner's Rejection Note:</strong><br>
                ${escHtml(r.rejection_note)}
            </div>`;
    }

    const priceFormatted = parseFloat(r.product_price).toLocaleString('en-PH',{minimumFractionDigits:2});

    return `
    <div class="rec-card ${statusCls}-card" id="card-${r.id}" onclick="toggleDescription(${r.id}, event)">
        <div class="card-main">
            <div class="prod-img">${imgHtml}</div>
            <div class="prod-info">
                <div class="employee-badge">👤 ${escHtml(r.first_name)} ${escHtml(r.last_name)}</div>
                <h4>${escHtml(r.product_name)}</h4>
                <div class="prod-price">₱${priceFormatted}</div>
                <div class="prod-meta">📅 Submitted ${date} &nbsp;·&nbsp; <span class="expand-hint">Click to view details</span></div>
            </div>
            <div class="card-actions" onclick="event.stopPropagation()">
                <span class="status-badge status-${statusCls}">${r.status}</span>
                ${(isPending && isOwner) ? `
                <button class="btn btn-approve" onclick="doApprove(${r.id},'Approved',this)">✅ Approve</button>
                <button class="btn btn-reject"  onclick="openRejection(${r.id})">❌ Reject</button>
                ` : ''}
                ${(r.status === 'Approved' && !r.batch_order_id && isOwner) ? `
                <button class="btn btn-approve" style="background:var(--accent); border:none;" onclick="addToCartFromRec(${r.product_id}, ${r.id}, this)">🛒 Add to Cart</button>
                ` : ''}
            </div>
        </div>

        <div id="desc-${r.id}" class="item-detail-view" onclick="event.stopPropagation()">
            <div class="detail-grid">
                <div class="detail-img-wrap">
                    ${imgHtml}
                </div>
                <div class="detail-info">
                    <div class="detail-header">
                        <div class="detail-category">${escHtml(r.product_category || 'General Equipment')}</div>
                        <h3>${escHtml(r.product_name)}</h3>
                    </div>

                    <div class="detail-row">
                        <div class="detail-item">
                            <label>Unit Price</label>
                            <div class="val price-val">₱${priceFormatted}</div>
                        </div>
                        <div class="detail-item">
                            <label>Warranty</label>
                            <div class="val">${escHtml(r.product_warranty || 'Standard Warranty')}</div>
                        </div>
                        <div class="detail-item">
                            <label>Supplier</label>
                            <div class="val">${escHtml(r.supplier_name)}</div>
                        </div>
                    </div>

                    <div class="detail-section-label">Item Description</div>
                    <div class="detail-text">${escHtml(r.product_description || 'No description provided.')}</div>

                    <div class="detail-section-label">Recommendation from ${escHtml(r.first_name)}</div>
                    <div class="rec-box-detailed">
                        <div class="rec-text">${escHtml(r.employee_notes || 'No notes provided.')}</div>
                    </div>

                    ${rejectionHtml}
                </div>
            </div>
        </div>
    </div>`;
}

function openRejection(id) {
    pendingRejectionId = id;
    document.getElementById('rejectionNote').value = '';
    document.getElementById('rejectionOverlay').classList.add('show');
}

function toggleDescription(id, event) {
    // If user clicked a button or link inside the card, don't toggle
    if (event && (event.target.tagName === 'BUTTON' || event.target.closest('.card-actions'))) return;

    const desc = document.getElementById(`desc-${id}`);
    const card = document.getElementById(`card-${id}`);
    
    // Close other open details
    document.querySelectorAll('.item-detail-view.show').forEach(el => {
        if (el.id !== `desc-${id}`) el.classList.remove('show');
    });

    desc.classList.toggle('show');
}

function closeRejection() {
    document.getElementById('rejectionOverlay').classList.remove('show');
    pendingRejectionId = null;
}

async function submitRejection() {
    if (!pendingRejectionId) return;
    const note = document.getElementById('rejectionNote').value.trim();
    if (!note) {
        showToast('Please provide a reason for rejection', 'error');
        return;
    }
    
    const btn = document.querySelector('#rejectionOverlay .btn-reject');
    btn.disabled = true;
    
    const fd = new FormData();
    fd.append('recommendation_id', pendingRejectionId);
    fd.append('action', 'Rejected');
    fd.append('rejection_note', note);

    try {
        const res = await fetch('/current-system/api/studio/recommendation/approve', { method:'POST', body:fd });
        const r   = await res.json();
        if (r.status === 'success') {
            showToast('❌ Recommendation Rejected');
            closeRejection();
            await loadRecommendations();
        } else {
            showToast(r.message || 'Error', 'error');
            btn.disabled = false;
        }
    } catch {
        showToast('Network error', 'error');
        btn.disabled = false;
    }
}

// ── Approve / Reject ──────────────────────────────────────────────
async function doApprove(recId, action, btn) {
    btn.disabled = true;
    const fd = new FormData();
    fd.append('recommendation_id', recId);
    fd.append('action', action);

    try {
        const res = await fetch('/current-system/api/studio/recommendation/approve', { method:'POST', body:fd });
        const r   = await res.json();
        if (r.status === 'success') {
            showToast(`${action === 'Approved' ? '✅' : '❌'} Recommendation ${action}`);
            await loadRecommendations();
        } else {
            showToast(r.message || 'Error', 'error');
            btn.disabled = false;
        }
    } catch {
        showToast('Network error', 'error');
        btn.disabled = false;
    }
}


// ── Utilities ─────────────────────────────────────────────────────
function showError(msg) {
    document.getElementById('mainContainer').innerHTML = `<div class="empty-state"><h3>Error</h3><p>${msg}</p></div>`;
}

function showToast(msg, type = 'success') {
    const t = document.getElementById('toast');
    t.textContent = msg;
    t.className   = `toast ${type} show`;
    setTimeout(() => t.classList.remove('show'), 3500);
}

function escHtml(str) {
    if (!str) return '';
    return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// Logic updated
document.addEventListener('DOMContentLoaded', () => {
    loadRecommendations();
    
    // Auto-sync payment if returning from PayMongo
    const urlParams = new URLSearchParams(window.location.search);
    const batchId = urlParams.get('batch_order_id') || urlParams.get('batch');
    
    if (urlParams.get('payment') === 'success' && batchId) {
        showToast('🔄 Syncing payment with PayMongo...');
        
        const fd = new FormData();
        fd.append('batch_order_id', batchId);
        
        fetch('/current-system/api/studio/checkout/sync', {
            method: 'POST',
            body: fd
        })
        .then(r => r.json())
        .then(d => {
            if (d.status === 'success') {
                showToast('✅ Payment verified! Orders sent to suppliers.');
                loadRecommendations(); // Refresh stats
            } else {
                console.log('Sync info:', d.message);
            }
        })
        .catch(e => console.error('Sync error:', e));
    }
});
</script>
</body>
</html>
