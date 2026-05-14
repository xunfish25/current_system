<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Gateway | Supplier Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box
        }

        body {
            background: #050505;
            color: #f0f0f0;
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0
        }

        .header {
            background: rgba(22, 22, 26, .9);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, .1);
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center
        }

        .header h1 {
            margin: 0;
            font-size: 20px;
            font-weight: 600
        }

        .header a {
            color: #10b981;
            text-decoration: none;
            font-size: 14px
        }

        .container {
            max-width: 760px;
            margin: 50px auto;
            padding: 0 20px
        }

        .card {
            background: rgba(22, 27, 34, .85);
            border: 1px solid rgba(255, 255, 255, .1);
            border-radius: 16px;
            overflow: hidden
        }

        .card-header {
            padding: 28px 32px;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
            background: rgba(16, 185, 129, .05)
        }

        .card-header h2 {
            margin: 0 0 6px;
            font-size: 20px;
            font-weight: 700
        }

        .card-header p {
            margin: 0;
            color: #8b949e;
            font-size: 14px
        }

        .card-body {
            padding: 32px
        }

        .security-banner {
            background: rgba(245, 158, 11, .08);
            border: 1px solid rgba(245, 158, 11, .2);
            border-radius: 10px;
            padding: 14px 18px;
            margin-bottom: 28px;
            display: flex;
            gap: 12px;
            align-items: center;
            font-size: 13px;
            color: #fbbf24
        }

        .form-group {
            margin-bottom: 22px
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #c9d1d9;
            margin-bottom: 8px
        }

        .form-group label span {
            font-weight: 400;
            color: #8b949e;
            margin-left: 6px
        }

        .key-input-wrap {
            position: relative
        }

        .key-input-wrap input {
            width: 100%;
            padding: 12px 48px 12px 14px;
            background: #0d1117;
            border: 1px solid #30363d;
            color: #c9d1d9;
            border-radius: 10px;
            font-size: 13px;
            font-family: 'Courier New', monospace;
            transition: border-color .2s
        }

        .key-input-wrap input:focus {
            outline: none;
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, .1)
        }

        .key-input-wrap input::placeholder {
            font-family: inherit;
            font-size: 13px
        }

        .toggle-visibility {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #8b949e;
            cursor: pointer;
            font-size: 16px;
            padding: 0;
            transition: color .2s
        }

        .toggle-visibility:hover {
            color: #10b981
        }

        .key-hint {
            font-size: 12px;
            color: #8b949e;
            margin-top: 6px
        }

        .divider {
            border: none;
            border-top: 1px solid rgba(255, 255, 255, .07);
            margin: 28px 0
        }

        .status-indicator {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 18px;
            background: rgba(22, 22, 26, .6);
            border: 1px solid rgba(255, 255, 255, .07);
            border-radius: 10px;
            margin-bottom: 24px
        }

        .status-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            flex-shrink: 0
        }

        .status-dot.active {
            background: #10b981;
            box-shadow: 0 0 8px #10b981
        }

        .status-dot.inactive {
            background: #4b5563
        }

        .status-text {
            font-size: 13px;
            color: #c9d1d9
        }

        .btn {
            padding: 12px 24px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            border: none;
            transition: all .2s
        }

        .btn-primary {
            background: #10b981;
            color: #fff;
            width: 100%
        }

        .btn-primary:hover {
            background: #059669;
            transform: translateY(-1px)
        }

        .btn-primary:active {
            transform: translateY(0)
        }

        .btn-primary:disabled {
            background: #374151;
            cursor: not-allowed;
            transform: none
        }

        .toast {
            position: fixed;
            top: 24px;
            right: 24px;
            padding: 14px 20px;
            border-radius: 10px;
            font-weight: 500;
            font-size: 14px;
            z-index: 9999;
            transform: translateX(120%);
            transition: transform .3s ease;
            max-width: 320px
        }

        .toast.success {
            background: #059669;
            color: #fff
        }

        .toast.error {
            background: #dc2626;
            color: #fff
        }

        .toast.show {
            transform: translateX(0)
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 24px
        }

        .info-tile {
            background: rgba(255, 255, 255, .03);
            border: 1px solid rgba(255, 255, 255, .07);
            border-radius: 8px;
            padding: 14px
        }

        .info-tile .label {
            font-size: 11px;
            text-transform: uppercase;
            color: #8b949e;
            margin-bottom: 4px
        }

        .info-tile .value {
            font-size: 15px;
            font-weight: 600;
            color: #f0f0f0
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>⚡ Payment Gateway Settings</h1>
        <a href="/current-system/supplier/dashboard">← Back to Portal</a>
    </div>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h2>🔐 PayMongo API Integration</h2>
                <p>Connect your PayMongo account so studios can pay for approved orders via GCash, Credit Card, or Bank
                    Transfer.</p>
            </div>
            <div class="card-body">
                <div class="security-banner">
                    <span style="font-size:18px">🔒</span>
                    <div><strong>Server-Side Encryption:</strong> Your Secret Key is encrypted with AES-256-CBC before
                        storage and is <u>never</u> exposed to the browser or frontend code.</div>
                </div>

                <div class="status-indicator">
                    <?php if ($gatewayEnabled): ?>
                        <div class="status-dot active"></div>
                        <div class="status-text"><strong style="color:#10b981">Gateway Active</strong> — Your PayMongo
                            integration is configured and accepting payments.</div>
                    <?php else: ?>
                        <div class="status-dot inactive"></div>
                        <div class="status-text"><strong>Gateway Not Configured</strong> — Enter your API keys below to
                            enable checkout for studio orders.</div>
                    <?php endif; ?>
                </div>

                <?php if ($gatewayEnabled): ?>
                    <div class="info-grid">
                        <div class="info-tile">
                            <div class="label">Public Key</div>
                            <div class="value" style="font-family:monospace;font-size:12px;color:#10b981">
                                <?= htmlspecialchars(substr($publicKey, 0, 8)) ?>••••••••••••</div>
                        </div>
                        <div class="info-tile">
                            <div class="label">Secret Key</div>
                            <div class="value" style="font-family:monospace;font-size:12px;color:#f59e0b">sk_••••••••••••••
                            </div>
                        </div>
                    </div>
                    <hr class="divider">
                    <p style="font-size:13px;color:#8b949e;margin:0 0 20px">Update your keys below to replace the existing
                        configuration:</p>
                <?php endif; ?>

                <form id="gatewayForm">
                    <div class="form-group">
                        <label for="public_key">PayMongo Public Key <span>(starts with pk_live_ or
                                pk_test_)</span></label>
                        <div class="key-input-wrap">
                            <input type="text" id="public_key" name="public_key"
                                placeholder="pk_live_xxxxxxxxxxxxxxxxxxxxxxxx" autocomplete="off" spellcheck="false">
                        </div>
                        <div class="key-hint">Found in your <a href="https://dashboard.paymongo.com/developers"
                                target="_blank" style="color:#10b981">PayMongo Dashboard → Developers → API Keys</a>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="secret_key">PayMongo Secret Key <span>(starts with sk_live_ or
                                sk_test_)</span></label>
                        <div class="key-input-wrap">
                            <input type="password" id="secret_key" name="secret_key" placeholder="sk_live_key"
                                autocomplete="off" spellcheck="false">
                            <button type="button" class="toggle-visibility" onclick="toggleKey(this, 'secret_key')"
                                title="Show/Hide">👁</button>
                        </div>
                        <div class="key-hint">Never share this key. It is encrypted before being saved to the database.
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary" id="saveBtn">Save & Activate Gateway</button>
                </form>
            </div>
        </div>
    </div>

    <div class="toast" id="toast"></div>

    <script>
        function toggleKey(btn, inputId) {
            const input = document.getElementById(inputId);
            input.type = input.type === 'password' ? 'text' : 'password';
            btn.textContent = input.type === 'password' ? '👁' : '🙈';
        }

        function showToast(msg, type = 'success') {
            const t = document.getElementById('toast');
            t.textContent = msg;
            t.className = `toast ${type} show`;
            setTimeout(() => t.classList.remove('show'), 3500);
        }

        document.getElementById('gatewayForm').addEventListener('submit', async function (e) {
            e.preventDefault();
            const btn = document.getElementById('saveBtn');
            const pub = document.getElementById('public_key').value.trim();
            const sec = document.getElementById('secret_key').value.trim();

            if (!pub || !sec) { showToast('Both API keys are required.', 'error'); return; }
            if (!pub.startsWith('pk_')) { showToast('Public key must start with pk_live_ or pk_test_', 'error'); return; }
            if (!sec.startsWith('sk_')) { showToast('Secret key must start with sk_live_ or sk_test_', 'error'); return; }

            btn.disabled = true; btn.textContent = 'Saving...';
            const fd = new FormData();
            fd.append('public_key', pub);
            fd.append('secret_key', sec);

            try {
                const res = await fetch('/current-system/api/supplier/payment-gateway/save', { method: 'POST', body: fd });
                const r = await res.json();
                if (r.status === 'success') {
                    showToast('✅ Gateway configured successfully!');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showToast(r.message || 'Failed to save keys.', 'error');
                }
            } catch {
                showToast('Network error. Please try again.', 'error');
            } finally {
                btn.disabled = false; btn.textContent = 'Save & Activate Gateway';
            }
        });
    </script>
</body>

</html>