<?php
$receiptNo = 'HF-REC-2026-' . str_pad($booking['id'], 4, '0', STR_PAD_LEFT);
if ($payment && !empty($payment['receipt_url'])) {
    $parts = parse_url($payment['receipt_url']);
    if (isset($parts['query'])) {
        parse_str($parts['query'], $queryArr);
        if (isset($queryArr['no'])) {
            $receiptNo = $queryArr['no'];
        }
    }
}

// Parse addons
$addons = [];
$notes = $booking['notes'] ?? '';
if (!empty($notes) && strpos($notes, '[Selected Add-ons]:') !== false) {
    $parts = explode('[Selected Add-ons]:', $notes);
    if (count($parts) >= 2) {
        $addonsSection = $parts[1];
        $lines = explode("\n", $addonsSection);
        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) continue;
            if (strpos($line, '-') === 0) {
                $addonText = trim(substr($line, 1));
                if (preg_match('/^(.*?)\s*\(\+₱([\d,\.]+)\)$/u', $addonText, $matches)) {
                    $desc = trim($matches[1]);
                    $price = (float)str_replace(',', '', $matches[2]);
                    $addons[] = ['desc' => $desc, 'price' => $price];
                } else {
                    $addons[] = ['desc' => $addonText, 'price' => 0.00];
                }
            } else {
                break;
            }
        }
    }
}

$basePrice = (float)($booking['package_price'] ?? 0);
$totalPackagePrice = $basePrice;
foreach ($addons as $addon) {
    $totalPackagePrice += $addon['price'];
}

$amountPaid = $payment ? (float)$payment['amount'] : 0.00;
$paymentDate = $payment ? date('F d, Y h:i A', strtotime($payment['created_at'])) : date('F d, Y h:i A');
$paymentMethod = $payment ? $payment['payment_method'] : 'N/A';

// Dynamic labels
$remainingBalance = max(0.00, $totalPackagePrice - (float)($booking['reservation_fee'] ?? 0));
$isFullyPaid = ($booking['payment_status'] === 'Full Payment' || $remainingBalance <= 0);

$paymentTypeLabel = 'Downpayment / Reservation Fee';
if ($isFullyPaid) {
    $paymentTypeLabel = 'Full Payment';
} elseif ($payment && strpos($payment['receipt_url'] ?? '', '-B') !== false) {
    $paymentTypeLabel = 'Remaining Balance Settlement';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - <?= htmlspecialchars($receiptNo) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Roboto+Mono:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #050505;
            --surface: #111111;
            --surface-hover: #161616;
            --border: rgba(255, 255, 255, 0.08);
            --text-main: #f0f0f0;
            --text-muted: #9ca3af;
            --accent: #10b981;
            --accent-glow: rgba(16, 185, 129, 0.2);
            --danger: #ef4444;
            --warning: #f59e0b;
        }

        body {
            margin: 0;
            padding: 40px 20px;
            background-color: var(--bg-dark);
            color: var(--text-main);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .receipt-container {
            width: 100%;
            max-width: 550px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6);
            position: relative;
            overflow: hidden;
        }

        .receipt-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(to right, var(--accent), #059669);
        }

        .receipt-header {
            text-align: center;
            margin-bottom: 35px;
        }

        .studio-logo-text {
            font-size: 26px;
            font-weight: 800;
            background: linear-gradient(to right, #fff, #9ca3af);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 5px;
            letter-spacing: -0.5px;
        }

        .receipt-badge {
            display: inline-block;
            background: rgba(16, 185, 129, 0.1);
            color: var(--accent);
            padding: 4px 14px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .receipt-meta {
            display: flex;
            justify-content: space-between;
            border-top: 1px dashed var(--border);
            border-bottom: 1px dashed var(--border);
            padding: 18px 0;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .meta-group {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .meta-label {
            font-size: 11px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }

        .meta-value {
            font-weight: 600;
            color: #fff;
        }

        .section-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--text-muted);
            margin-bottom: 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            padding-bottom: 6px;
        }

        .info-grid {
            display: grid;
            gap: 12px;
            margin-bottom: 30px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
        }

        .info-label {
            color: var(--text-muted);
        }

        .info-value {
            font-weight: 500;
            text-align: right;
            color: #fff;
        }

        .breakdown-card {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 30px;
        }

        .breakdown-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 13.5px;
        }

        .breakdown-row.total-pkg {
            border-top: 1px solid var(--border);
            margin-top: 10px;
            padding-top: 14px;
            font-weight: 700;
            font-size: 14.5px;
            color: #fff;
        }

        .amount-highlight {
            background: rgba(16, 185, 129, 0.05);
            border: 1px solid rgba(16, 185, 129, 0.15);
            border-radius: 16px;
            padding: 22px;
            text-align: center;
            margin-bottom: 25px;
        }

        .amount-title {
            font-size: 12px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }

        .amount-val {
            font-size: 32px;
            font-weight: 800;
            color: var(--accent);
            font-family: 'Roboto Mono', monospace;
        }

        .amount-sub {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 4px;
            font-weight: 500;
        }

        .status-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 20px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid var(--border);
            font-size: 14px;
            margin-bottom: 35px;
        }

        .status-label {
            color: var(--text-muted);
            font-weight: 500;
        }

        .status-value {
            font-weight: 700;
            font-family: 'Roboto Mono', monospace;
        }

        .status-value.paid {
            color: var(--accent);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .status-value.unpaid {
            color: var(--danger);
        }

        .receipt-footer {
            text-align: center;
            color: var(--text-muted);
            font-size: 12.5px;
            line-height: 1.6;
        }

        .receipt-footer p {
            margin: 4px 0;
        }

        .badge-verified {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 15px;
            color: var(--accent);
            font-weight: 600;
            font-size: 12px;
        }

        .btn-print-container {
            display: flex;
            justify-content: center;
            margin-top: 30px;
            gap: 15px;
        }

        .btn-print {
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
            border: 1px solid var(--border);
            padding: 10px 24px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-print:hover {
            background: rgba(255, 255, 255, 0.10);
            border-color: #fff;
        }

        .btn-back {
            background: var(--accent);
            color: #000;
            border: none;
            padding: 10px 24px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-back:hover {
            background: #14d392;
            transform: translateY(-1px);
        }

        @media print {
            body {
                background: #fff;
                color: #000;
                padding: 0;
            }
            .receipt-container {
                box-shadow: none;
                border: none;
                max-width: 100%;
                padding: 0;
                background: #fff;
                color: #000;
            }
            .receipt-container::before {
                display: none;
            }
            .btn-print-container {
                display: none;
            }
            .meta-value, .info-value, .breakdown-row.total-pkg, .status-value {
                color: #000 !important;
            }
            .amount-highlight {
                background: #f4f4f4;
                border: 1px solid #ddd;
            }
            .amount-val {
                color: #000 !important;
            }
            .breakdown-card {
                background: #fafafa;
                border: 1px solid #ddd;
            }
            .status-box {
                background: #fafafa;
                border: 1px solid #ddd;
            }
        }
    </style>
</head>
<body>

<div style="display: flex; flex-direction: column; align-items: center;">
    <div class="receipt-container">
        <div class="receipt-header">
            <div class="studio-logo-text"><?= htmlspecialchars($booking['studio_name']) ?></div>
            <div class="receipt-badge">Official Receipt</div>
        </div>

        <div class="receipt-meta">
            <div class="meta-group">
                <span class="meta-label">Receipt No</span>
                <span class="meta-value"><?= htmlspecialchars($receiptNo) ?></span>
            </div>
            <div class="meta-group" style="text-align: right;">
                <span class="meta-label">Payment Date</span>
                <span class="meta-value"><?= $paymentDate ?></span>
            </div>
        </div>

        <div class="section-title">Booking Details</div>
        <div class="info-grid">
            <div class="info-row">
                <span class="info-label">Client Name</span>
                <span class="info-value"><?= htmlspecialchars($booking['client_name']) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Shoot Date</span>
                <span class="info-value"><?= date('F d, Y', strtotime($booking['shoot_date'])) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Shoot Time</span>
                <span class="info-value"><?= $booking['shoot_time'] !== '00:00:00' ? date('g:i A', strtotime($booking['shoot_time'])) : 'TBD' ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Venue</span>
                <span class="info-value"><?= htmlspecialchars($booking['venue'] ?: 'Studio / Specified Location') ?></span>
            </div>
        </div>

        <div class="section-title">Payment Breakdown</div>
        <div class="breakdown-card">
            <div class="breakdown-row">
                <span class="info-label"><?= htmlspecialchars($booking['package_name'] ?: 'Custom Package') ?> (Base)</span>
                <span class="info-value" style="font-family: 'Roboto Mono', monospace;">₱<?= number_format($basePrice, 2) ?></span>
            </div>
            <?php foreach ($addons as $addon): ?>
                <div class="breakdown-row">
                    <span class="info-label" style="font-size: 12.5px;">+ <?= htmlspecialchars($addon['desc']) ?></span>
                    <span class="info-value" style="font-family: 'Roboto Mono', monospace;">₱<?= number_format($addon['price'], 2) ?></span>
                </div>
            <?php endforeach; ?>
            <div class="breakdown-row total-pkg">
                <span>Total Contract Price</span>
                <span style="font-family: 'Roboto Mono', monospace;">₱<?= number_format($totalPackagePrice, 2) ?></span>
            </div>
        </div>

        <div class="amount-highlight">
            <div class="amount-title">Amount Paid on this Transaction</div>
            <div class="amount-val">₱<?= number_format($amountPaid, 2) ?></div>
            <div class="amount-sub">Via <?= htmlspecialchars($paymentMethod) ?> • <?= htmlspecialchars($paymentTypeLabel) ?></div>
        </div>

        <div class="status-box">
            <span class="status-label">Overall Payment Status</span>
            <?php if ($isFullyPaid): ?>
                <span class="status-value paid">
                    <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24" style="display:inline-block; vertical-align:middle;"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                    PAID IN FULL
                </span>
            <?php else: ?>
                <span class="status-value unpaid">
                    BALANCE DUE: ₱<?= number_format($remainingBalance, 2) ?>
                </span>
            <?php endif; ?>
        </div>

        <div class="receipt-footer">
            <p>Thank you for choosing <?= htmlspecialchars($booking['studio_name']) ?>!</p>
            <p>This official receipt acts as a formal proof of payment.</p>
            <div class="badge-verified">
                <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                Securely Verified by Heartifact Engine
            </div>
        </div>
    </div>

    <div class="btn-print-container">
        <a href="/current-system/bookings" class="btn-back">
            &larr; Back to Bookings
        </a>
        <button class="btn-print" onclick="window.print()">
            🖨️ Print Receipt
        </button>
    </div>
</div>

</body>
</html>
