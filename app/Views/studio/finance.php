<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Financial Management | <?= htmlspecialchars($entity['name']) ?></title>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Roboto+Mono:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="/current-system/public/css/global.css">
    <style>
        .header h1 {
            margin: 0;
            font-size: var(--font-size-xl);
            font-weight: 600;
        }

        .header a {
            color: var(--accent-primary);
            text-decoration: none;
            font-size: var(--font-size-sm);
        }

        .header a:hover {
            text-decoration: underline;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: var(--spacing-md);
            margin-bottom: var(--spacing-xl);
        }

        @media (max-width: 1024px) {
            .summary-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 640px) {
            .summary-grid {
                grid-template-columns: 1fr;
            }
        }

        .summary-box {
            background: var(--bg-glass);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: var(--spacing-md);
            text-align: left;
        }

        .summary-box h3 {
            margin: 0 0 0.625rem 0;
            color: var(--text-muted);
            font-size: var(--font-size-sm);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .summary-box .value {
            font-size: clamp(24px, 3vh, 32px);
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.3125rem;
        }

        .profit-card {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.2), rgba(5, 150, 105, 0.1));
            border-color: rgba(16, 185, 129, 0.3);
            grid-column: span 2;
        }

        @media (max-width: 1024px) {
            .profit-card {
                grid-column: span 1;
            }
        }

        .profit-card h3 {
            color: #34d399;
        }

        .profit-card p {
            margin: 0;
            font-size: var(--font-size-sm);
            color: var(--text-muted);
        }

        .value.expense {
            color: var(--danger);
        }

        .value.income {
            color: var(--success);
        }

        .value.neutral {
            color: var(--accent-blue);
        }

        .metric-currency {
            font-family: 'Roboto Mono', monospace;
            letter-spacing: -0.02em;
        }

        .metric-breakdown {
            margin: 0;
            font-size: 12px;
            line-height: 1.6;
            color: var(--text-muted);
        }

        .metric-breakdown .metric-gross {
            color: #34d399;
            font-family: 'Roboto Mono', monospace;
            font-weight: 600;
        }

        .metric-breakdown .metric-opex {
            color: #f87171;
            font-family: 'Roboto Mono', monospace;
            font-weight: 600;
        }

        .metric-breakdown .metric-target {
            color: #58a6ff;
            font-family: 'Roboto Mono', monospace;
            font-weight: 600;
        }

        .metric-breakdown .metric-capital {
            color: #58a6ff;
            font-family: 'Roboto Mono', monospace;
            font-weight: 600;
        }

        .metric-breakdown .metric-spent {
            color: #f87171;
            font-family: 'Roboto Mono', monospace;
            font-weight: 600;
        }

        .summary-box.investment-card {
            border-left: 3px solid #58a6ff;
        }

        .summary-box.investment-card h3 {
            color: #58a6ff;
        }

        .summary-box.opex-card {
            border-left: 3px solid var(--danger);
        }

        .summary-box.opex-card h3 {
            color: #f87171;
        }

        .simulator-input {
            font-size: 18px;
            font-weight: 700;
            padding: 15px;
            border-color: #58a6ff;
            color: #58a6ff;
            font-family: 'Roboto Mono', monospace;
        }

        .simulator-result {
            font-size: 72px;
            font-weight: 700;
            color: #34d399;
            line-height: 1;
            font-family: 'Roboto Mono', monospace;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: var(--spacing-md);
            position: sticky;
            top: 0;
            z-index: 20;
            background: var(--bg-primary);
            padding: var(--spacing-xs) 0;
            max-width: 100%;
            flex-wrap: wrap;
            gap: var(--spacing-sm);
        }

        .section-header h2 {
            margin: 0;
            font-size: var(--font-size-xl);
            color: var(--text-primary);
            flex: 1;
            min-width: 0;
        }

        .section-header .btn {
            flex-shrink: 0;
            position: relative;
            z-index: 21;
        }

        /* Consolidated section sub-header action buttons */
        .bs-subheader-row td {
            padding: 0 !important;
        }

        .bs-subheader-layout {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            width: 100%;
            box-sizing: border-box;
        }

        .bs-subheader-row td .subheader-label {
            font-weight: 700;
            color: var(--accent-blue);
            font-size: 13px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .btn-section-action {
            background: transparent;
            border: 1px solid rgba(99, 102, 241, 0.5);
            color: #818cf8;
            padding: 3px 10px;
            border-radius: var(--radius-sm);
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .btn-section-action:hover {
            background: rgba(99, 102, 241, 0.1);
            border-color: #818cf8;
            color: #a5b4fc;
        }

        .btn-section-action.danger {
            border-color: rgba(239, 68, 68, 0.5);
            color: #f87171;
        }

        .btn-section-action.danger:hover {
            background: rgba(239, 68, 68, 0.1);
            border-color: #ef4444;
            color: #fca5a5;
        }

        /* Modal form styles for consolidated modals */
        .form-step {
            display: none;
        }

        .form-step.active {
            display: block;
        }

        .modal-select-card {
            display: flex;
            gap: 10px;
            flex-direction: column;
        }

        .modal-select-option {
            padding: 12px 15px;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            cursor: pointer;
            transition: all 0.2s ease;
            background: rgba(255, 255, 255, 0.02);
        }

        .modal-select-option:hover {
            border-color: var(--accent-primary);
            background: rgba(99, 102, 241, 0.08);
        }

        .modal-select-option.selected {
            border-color: var(--accent-primary);
            background: rgba(99, 102, 241, 0.12);
        }

        .modal-select-option strong {
            display: block;
            color: var(--text-primary);
            font-size: 13px;
        }

        .modal-select-option small {
            color: var(--text-muted);
            font-size: 11px;
        }

        .glass-panel {
            background: var(--bg-glass);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: var(--spacing-md);
            margin-bottom: var(--spacing-xl);
        }

        .btn {
            background-color: var(--accent-primary);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: var(--radius-md);
            cursor: pointer;
            font-weight: 600;
            font-size: var(--font-size-sm);
            transition: background var(--transition-base);
        }

        .btn:hover {
            background-color: var(--accent-secondary);
        }

        .btn-outline {
            background: transparent;
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
        }

        .btn-outline:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        .btn.locked {
            background: #4b5563;
            color: #9ca3af;
            cursor: not-allowed;
            position: relative;
            padding-left: 2.5rem;
        }

        .btn.locked:hover {
            background: #4b5563;
        }

        .lock-icon {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            width: 1rem;
            height: 1rem;
            fill: #9ca3af;
        }

        .section-header.locked {
            opacity: 0.6;
        }

        .glass-panel.locked {
            opacity: 0.5;
            filter: grayscale(50%);
        }

        .progress-bar {
            width: 100%;
            height: 0.375rem;
            background-color: rgba(0, 0, 0, 0.3);
            border-radius: 0.1875rem;
            overflow: hidden;
            margin-top: 0.3125rem;
        }

        .progress-fill {
            height: 100%;
            background: var(--success);
            border-radius: 0.1875rem;
        }

        .strategy-tool {
            background: linear-gradient(135deg, #1e1e2e, #181825);
            border: 1px solid #313244;
        }

        .strategy-tool h2 {
            color: #cba6f7;
        }

        /* Tab Bar Styles */
        .tab-bar {
            position: sticky;
            top: 0;
            display: flex;
            background: var(--bg-glass);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 0;
            margin-bottom: var(--spacing-md);
            z-index: 100;
            overflow-x: auto;
        }

        .tab-item {
            flex: 1;
            min-width: 120px;
            padding: 1rem 1.5rem;
            background: transparent;
            border: none;
            color: var(--text-secondary);
            font-size: var(--font-size-sm);
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            border-bottom: 3px solid transparent;
            text-align: center;
            white-space: nowrap;
        }

        .tab-item:hover {
            color: var(--text-primary);
            background: rgba(255, 255, 255, 0.05);
        }

        .tab-item.active {
            color: var(--text-primary);
            background: rgba(16, 185, 129, 0.1);
            border-bottom-color: #10b981;
            font-weight: 600;
        }

        .tab-content-container {
            height: calc(100vh - 180px);
            overflow: hidden;
            width: 100%;
            max-width: 100%;
            min-width: 0;
        }

        .tab-panel {
            display: none;
            height: 100%;
            overflow-y: auto;
            overflow-x: hidden;
            max-width: 100%;
            min-width: 0;
            padding-right: 10px;
            box-sizing: border-box;
        }

        .tab-panel.active {
            display: block;
        }

        .tab-panel::-webkit-scrollbar {
            width: 8px;
        }

        .tab-panel::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.2);
            border-radius: 4px;
        }

        .tab-panel::-webkit-scrollbar-thumb {
            background: var(--border-color);
            border-radius: 4px;
        }

        .tab-panel::-webkit-scrollbar-thumb:hover {
            background: var(--text-muted);
        }

        @media (max-width: 768px) {
            .tab-bar {
                flex-wrap: nowrap;
            }

            .tab-item {
                min-width: 100px;
                padding: 0.75rem 1rem;
                font-size: 13px;
            }

            .tab-content-container {
                height: calc(100vh - 200px);
            }
        }

        /* Dark mode accounting table styling */
        .accounting-table {
            width: 100%;
            border-collapse: collapse;
            white-space: normal;
            table-layout: fixed;
        }

        .accounting-table th,
        .accounting-table td {
            color: var(--text-primary);
            background: transparent;
            word-break: break-word;
        }

        .accounting-table tbody tr:hover {
            background: rgba(255, 255, 255, 0.02);
        }

        #capex .glass-panel {
            max-width: 100%;
            min-width: 0;
            overflow: hidden;
        }

        #capex .table-container {
            max-width: 100%;
            overflow-x: auto;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            background: rgba(0, 0, 0, 0.15);
        }

        .accounting-section-header {
            background-color: rgba(255, 255, 255, 0.03) !important;
            font-weight: 700;
            color: var(--accent-blue) !important;
            font-size: 13px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            padding: 12px 16px !important;
            border-bottom: 1.5px solid var(--border-color) !important;
        }

        .accounting-number {
            font-family: 'Roboto Mono', monospace;
            text-align: right;
            white-space: nowrap;
        }

        .accounting-subtotal-row td {
            font-weight: 600;
            color: var(--text-primary);
            background-color: rgba(255, 255, 255, 0.02);
            border-top: 1.5px solid var(--border-color);
            border-bottom: 1px solid var(--border-color);
        }

        .accounting-depreciation-row td {
            color: var(--error);
            font-style: italic;
            background-color: transparent;
            border-bottom: 1px solid var(--border-color-light);
        }

        .accounting-net-row td {
            font-weight: 700;
            color: var(--text-primary);
            background-color: rgba(88, 166, 255, 0.05);
            border-top: 1.5px solid var(--border-color);
            border-bottom: 3px double var(--accent-blue);
            /* Double underline rule */
            font-size: 15px;
            padding-top: 14px;
            padding-bottom: 14px;
        }

        .accounting-progress-container {
            width: 100%;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
            height: 6px;
            overflow: hidden;
            margin-top: 6px;
        }

        .accounting-progress-fill {
            height: 100%;
            background-color: var(--success);
            border-radius: 4px;
        }

        .clickable-ledger-row {
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .clickable-ledger-row:hover {
            background-color: rgba(255, 255, 255, 0.05) !important;
        }

        .accounting-progress-fill.completed {
            background-color: var(--success);
        }

        /* Nested sub-tab styles */
        .sub-tab-bar {
            display: flex;
            background: rgba(0, 0, 0, 0.2);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 0.25rem;
            margin-bottom: var(--spacing-md);
            gap: 0.25rem;
            max-width: fit-content;
        }

        .sub-tab-item {
            padding: 0.5rem 1rem;
            background: transparent;
            border: none;
            color: var(--text-muted);
            font-size: var(--font-size-xs);
            font-weight: 600;
            cursor: pointer;
            border-radius: var(--radius-sm);
            transition: all 0.2s ease;
            text-align: center;
            white-space: nowrap;
        }

        .sub-tab-item:hover {
            color: var(--text-primary);
            background: rgba(255, 255, 255, 0.05);
        }

        .sub-tab-item.active {
            color: #fff;
            background: var(--accent-primary);
        }

        .sub-tab-panel {
            display: none;
        }

        .sub-tab-panel.active {
            display: block;
        }

        /* Sizing Rule for grids/modals */
        .max-height-scroller {
            max-height: calc(100vh - 260px) !important;
            overflow-y: auto !important;
        }

        .modal-large .modal-body,
        .modal .modal-body {
            max-height: calc(100vh - 260px) !important;
            overflow-y: auto !important;
        }

        /* Filter Pills */
        .filter-pill-container {
            display: flex;
            gap: 8px;
            margin-bottom: var(--spacing-md);
        }

        .filter-pill {
            font-size: 11px;
            padding: 6px 12px;
            border-radius: var(--radius-sm);
            background: transparent;
            color: var(--text-secondary);
            border: 1px solid var(--border-color);
            cursor: pointer;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .filter-pill:hover {
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-primary);
        }

        .filter-pill.active {
            background: var(--accent-primary);
            color: #fff;
            border-color: var(--accent-primary);
        }

        /* Cash Transactions Ledger — time filter & sticky total row */
        .income-sub-tab-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: var(--spacing-sm);
            margin-bottom: var(--spacing-md);
        }

        .income-sub-tab-row .sub-tab-bar {
            margin-bottom: 0;
        }

        .ledger-time-filter-wrap {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .ledger-time-filter-label {
            font-size: 11px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.4px;
            white-space: nowrap;
        }

        .ledger-time-select {
            font-size: 12px;
            font-weight: 600;
            padding: 6px 28px 6px 12px;
            border-radius: var(--radius-sm);
            background: rgba(0, 0, 0, 0.25);
            color: var(--text-primary);
            border: 1px solid var(--border-color);
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%238b949e' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 8px center;
            min-width: 140px;
        }

        .ledger-time-select:hover,
        .ledger-time-select:focus {
            border-color: var(--accent-primary);
            outline: none;
        }

        .ledger-table-container {
            max-height: calc(100vh - 320px);
            overflow-y: auto;
            overflow-x: auto;
        }

        #cashLedgerTable tfoot .ledger-total-row td {
            position: sticky;
            bottom: 0;
            background: #0d1117;
            border-top: 2px solid rgba(255, 255, 255, 0.12);
            z-index: 11;
            padding: 14px 16px;
            box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.35);
        }

        #cashLedgerTable tfoot .ledger-total-label {
            text-align: right;
            font-weight: 700;
            color: var(--text-secondary);
            letter-spacing: 0.3px;
        }

        #cashLedgerTable tfoot .ledger-total-amount {
            text-align: right;
            font-weight: 700;
            color: #34d399;
            font-family: 'Roboto Mono', monospace;
            font-size: 15px;
        }

        .finance-header-actions {
            display: flex;
            align-items: center;
            gap: var(--spacing-md);
        }

        .btn-generate-statement {
            background: linear-gradient(135deg, #10b981, #059669);
            color: #fff;
            border: none;
            padding: 0.625rem 1.25rem;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: var(--font-size-sm);
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-generate-statement:hover {
            background: linear-gradient(135deg, #059669, #047857);
        }

        .period-lock-banner {
            background: rgba(245, 158, 11, 0.12);
            border: 1px solid rgba(245, 158, 11, 0.35);
            border-radius: var(--radius-md);
            padding: 12px 16px;
            margin-bottom: var(--spacing-md);
            color: #fbbf24;
            font-size: 13px;
        }

        .period-lock-banner strong {
            color: #fcd34d;
        }

        .statement-sheet {
            font-family: 'Roboto Mono', monospace;
        }

        .statement-section-title {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: var(--text-muted);
            margin: 18px 0 8px;
            font-weight: 700;
        }

        .statement-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            font-size: 13px;
        }

        .statement-row .label {
            color: var(--text-secondary);
        }

        .statement-row .amount {
            font-family: 'Roboto Mono', monospace;
            font-weight: 600;
        }

        .statement-row.revenue .amount {
            color: #34d399;
        }

        .statement-row.expense .amount {
            color: #f87171;
        }

        .statement-net-line {
            margin-top: 16px;
            padding-top: 16px;
            border-top: 2px solid rgba(16, 185, 129, 0.4);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .statement-net-line .net-label {
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .statement-net-line .net-value {
            font-family: 'Roboto Mono', monospace;
            font-size: 28px;
            font-weight: 700;
            color: #10b981;
        }

        .audit-control-panel {
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid var(--border-color);
        }

        .audit-control-panel textarea {
            width: 100%;
            min-height: 90px;
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            color: var(--text-primary);
            padding: 10px;
            font-size: 13px;
            resize: vertical;
            box-sizing: border-box;
        }

        .audit-actions {
            display: flex;
            gap: 12px;
            margin-top: 14px;
            flex-wrap: wrap;
        }

        .btn-approve {
            background: #10b981;
            color: #fff;
            border: none;
            padding: 10px 18px;
            border-radius: var(--radius-md);
            font-weight: 700;
            cursor: pointer;
        }

        .btn-approve:hover {
            background: #059669;
        }

        .btn-reject {
            background: transparent;
            color: #fbbf24;
            border: 1px solid rgba(245, 158, 11, 0.5);
            padding: 10px 18px;
            border-radius: var(--radius-md);
            font-weight: 700;
            cursor: pointer;
        }

        .btn-reject:hover {
            background: rgba(245, 158, 11, 0.1);
            border-color: #f59e0b;
        }

        .period-picker-options {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .period-picker-option {
            padding: 14px 16px;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            cursor: pointer;
            background: rgba(255, 255, 255, 0.02);
            transition: all 0.2s;
        }

        .period-picker-option:hover,
        .period-picker-option.selected {
            border-color: var(--accent-primary);
            background: rgba(16, 185, 129, 0.08);
        }

        .period-picker-option strong {
            display: block;
            color: var(--text-primary);
        }

        .period-picker-option small {
            color: var(--text-muted);
        }

        .custom-range-fields {
            display: none;
            gap: 12px;
            margin-top: 12px;
        }

        .custom-range-fields.show {
            display: flex;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.3px;
            text-transform: uppercase;
        }

        .status-badge.approved {
            background: rgba(16, 185, 129, 0.2);
            color: #34d399;
            border: 1px solid rgba(16, 185, 129, 0.4);
        }

        .status-badge.rejected {
            background: rgba(245, 158, 11, 0.15);
            color: #fbbf24;
            border: 1px solid rgba(245, 158, 11, 0.4);
        }

        .status-badge.generated {
            background: rgba(99, 102, 241, 0.2);
            color: #818cf8;
            border: 1px solid rgba(99, 102, 241, 0.4);
        }

        .status-badge.revised {
            background: rgba(167, 139, 250, 0.2);
            color: #c084fc;
            border: 1px solid rgba(167, 139, 250, 0.4);
        }

        .status-badge.resolved {
            background: rgba(16, 185, 129, 0.2);
            color: #10b981;
            border: 1px solid rgba(16, 185, 129, 0.5);
        }

        .archive-search-row {
            display: flex;
            gap: 12px;
            margin-bottom: var(--spacing-md);
            flex-wrap: wrap;
        }

        .archive-search-row input {
            flex: 1;
            min-width: 200px;
            padding: 10px 14px;
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            color: var(--text-primary);
        }

        .archive-pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: var(--spacing-md);
            font-size: 13px;
            color: var(--text-muted);
        }

        .btn-icon-view {
            background: transparent;
            border: 1px solid var(--border-color);
            color: var(--accent-primary);
            padding: 6px 10px;
            border-radius: var(--radius-sm);
            cursor: pointer;
            font-size: 14px;
        }

        .btn-icon-view:hover {
            background: rgba(16, 185, 129, 0.1);
        }

        /* Accordion parent row styling */
        .accordion-parent-row:hover {
            background-color: rgba(255, 255, 255, 0.03);
        }

        .accordion-icon {
            display: inline-block;
            width: 15px;
            font-size: 10px;
            transition: transform 0.2s ease;
            margin-right: 5px;
            color: var(--text-muted);
        }

        /* Nested child table styling */
        .nested-child-table {
            background-color: #111111 !important;
            border-radius: 6px;
            margin-top: 5px;
            margin-bottom: 5px;
            border: 1px solid var(--border-color);
        }

        .nested-child-table th {
            font-weight: 600;
            background-color: #151515 !important;
            border-bottom: 1px solid var(--border-color) !important;
        }

        .nested-child-table td {
            background-color: #111111 !important;
            padding: 8px 12px !important;
        }

        .nested-child-table tr:hover td {
            background-color: #181818 !important;
        }

        /* OPEX sub-tab styles */
        .opex-sub-tab-panel {
            transition: opacity 0.2s ease;
        }

        /* Monospace calculations styling */
        .accounting-number,
        .expense,
        .income,
        #val-total-assets,
        #val-total-liabilities-equity,
        .ledger-total-amount,
        #opexRecurringTotal,
        #opexIncidentalsTotal,
        .metric-currency {
            font-family: monospace !important;
            font-weight: bold !important;
        }

        /* Toggle button styles */
        .toggle-btn {
            border: none;
            cursor: pointer;
            outline: none;
            transition: all 0.2s ease;
        }

        .toggle-btn.active {
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>

<body class="viewport-full">

    <?php
    $isOwner = $_SESSION['is_studio_owner'] ?? false;
    $permissions = $_SESSION['permissions'] ?? [];
    $canAccessFinance = $isOwner || ($permissions['finance_access'] ?? false);
    ?>

    <div class="viewport-header"
        style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
        <h1>Financial Command Center</h1>
        <div class="finance-header-actions">
            <?php if ($canAccessFinance): ?>
                <button type="button" class="btn-generate-statement" onclick="openStatementPeriodPicker()">Generate Income
                    Statement</button>
            <?php endif; ?>
            <a href="/current-system/studio/dashboard">&larr; Back to Dashboard</a>
        </div>
    </div>

    <div class="viewport-content">

        <?php // $isOwner and $canAccessFinance already set above ?>

        <!-- TAB BAR -->
        <div class="tab-bar">
            <button class="tab-item active" data-tab="dashboard">Overall Dashboard</button>
            <button class="tab-item" data-tab="capex">CAPEX</button>
            <button class="tab-item" data-tab="opex">OPEX</button>
            <button class="tab-item" data-tab="income">SALES</button>
            <button class="tab-item" data-tab="statements-archive">Statements Archive</button>
            <button class="tab-item" data-tab="credentials">Payment Credentials</button>
        </div>

        <!-- TAB CONTENT CONTAINER -->
        <div class="tab-content-container">

            <!-- DASHBOARD TAB PANEL -->
            <div class="tab-panel active" id="dashboard">
                <!-- HEADER STATUS CARDS -->
                <div class="summary-grid">
                    <div class="summary-box profit-card">
                        <h3>Current Month Take Home Profit</h3>
                        <div class="value metric-currency <?= $takeHomeProfit >= 0 ? 'income' : 'expense' ?>">
                            ₱<?= number_format($takeHomeProfit, 2) ?></div>
                        <p class="metric-breakdown">
                            Gross: <span class="metric-gross">₱<?= number_format($currentMonthRevenue, 2) ?></span>
                            &nbsp;·&nbsp; OPEX: <span
                                class="metric-opex">₱<?= number_format($currentMonthOpex, 2) ?></span>
                            &nbsp;·&nbsp; Depreciation Est.: <span
                                class="metric-target">₱<?= number_format($monthlyDepreciationEstimate, 2) ?></span>
                        </p>
                    </div>
                    <div class="summary-box investment-card">
                        <h3>Investment Balance</h3>
                        <div class="value neutral metric-currency">₱<?= number_format($currentInvestmentBalance, 2) ?>
                        </div>
                        <p class="metric-breakdown">
                            Capital: <span class="metric-capital">₱<?= number_format($totalInvestment, 2) ?></span>
                            &nbsp;·&nbsp; Section B Spent: <span
                                class="metric-spent">₱<?= number_format($sectionBCapexSpent, 2) ?></span>
                        </p>
                    </div>
                    <div class="summary-box">
                        <h3>Total Booking Revenue</h3>
                        <div class="value income metric-currency">₱<?= number_format($totalRevenue, 2) ?></div>
                        <p class="metric-breakdown">Cash Transactions Ledger · All Time</p>
                    </div>
                    <div class="summary-box opex-card">
                        <h3>Total OPEX</h3>
                        <div class="value expense metric-currency">
                            ₱<?= number_format($dashboardMetrics['total_opex'], 2) ?></div>
                        <p class="metric-breakdown">OPEX Module · All Time</p>
                    </div>
                </div>

                <!-- D. INVESTMENT LEDGER -->
                <div class="section-header <?= $canAccessFinance ? '' : 'locked' ?>">
                    <h2>Investment Tracking</h2>
                    <?php if ($canAccessFinance): ?>
                        <button class="btn btn-outline" onclick="openModal('investModal')">+ Inject Capital</button>
                    <?php else: ?>
                        <span class="btn locked">
                            <svg class="lock-icon" viewBox="0 0 24 24">
                                <path
                                    d="M12 17a1 1 0 0 1-1-1v-4a1 1 0 1 1 2 0v4a1 1 0 0 1-1 1zm1-11a1 1 0 1 0-2 0v1h2V6zm0-2a3 3 0 0 1 3 3v1h1a1 1 0 1 1 0 2h-1v7a3 3 0 0 1-3 3H9a3 3 0 0 1-3-3V10H5a1 1 0 0 1 0-2h1V7a3 3 0 0 1 3-3h4z" />
                            </svg>
                            Access Restricted
                        </span>
                    <?php endif; ?>
                </div>
                <div class="glass-panel <?= $canAccessFinance ? '' : 'locked' ?>"
                    style="border-left: 3px solid var(--accent-gold);">
                    <div class="table-container">
                        <table class="responsive">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Source</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($investmentRecords)): ?>
                                    <tr>
                                        <td colspan="3">No capital injections.</td>
                                    </tr><?php endif; ?>
                                <?php foreach ($investmentRecords as $inv): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($inv['date_added']) ?></td>
                                        <td><?= htmlspecialchars($inv['source']) ?></td>
                                        <td style="color: #d4af37;">+₱<?= number_format($inv['initial_capital'], 2) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- PRICING STRATEGY TOOL -->
                <div class="glass-panel strategy-tool">
                    <div style="display: flex; gap: 40px; align-items: center;">
                        <div style="flex: 1;">
                            <h2>Pricing & Break-Even Simulator</h2>
                            <p style="color: #a6adc8; font-size: 14px; margin-bottom: 20px;">Input a target package
                                price to calculate bookings needed to cover this month's OPEX (<span
                                    class="metric-opex">₱<?= number_format($currentMonthOpex, 2) ?></span>) plus monthly
                                depreciation (<span
                                    class="metric-target">₱<?= number_format($monthlyDepreciationEstimate, 2) ?></span>).
                            </p>
                            <div class="form-group">
                                <label for="sim_price">Target Package Price (₱)</label>
                                <input type="number" id="sim_price" class="simulator-input" value="5000" min="1"
                                    step="0.01" oninput="calculateBreakEven()">
                            </div>
                        </div>
                        <div style="flex: 1; text-align: center; border-left: 1px solid #313244; padding-left: 40px;">
                            <h3 style="color: #bac2de; font-size: 16px; margin: 0 0 10px 0; text-transform: uppercase;">
                                Required Bookings</h3>
                            <div id="sim_result" class="simulator-result">0</div>
                            <p style="color: #89dceb; font-size: 14px; margin-top: 10px;">To break even this month.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CAPEX TAB PANEL -->
            <div class="tab-panel" id="capex">
                <!-- BALANCE SHEET -->
                <div class="section-header <?= $canAccessFinance ? '' : 'locked' ?>">
                    <h2>Balance Sheet</h2>
                    <?php if (!$canAccessFinance): ?>
                        <span class="btn locked">
                            <svg class="lock-icon" viewBox="0 0 24 24">
                                <path
                                    d="M12 17a1 1 0 0 1-1-1v-4a1 1 0 1 1 2 0v4a1 1 0 0 1-1 1zm1-11a1 1 0 1 0-2 0v1h2V6zm0-2a3 3 0 0 1 3 3v1h1a1 1 0 1 1 0 2h-1v7a3 3 0 0 1-3 3H9a3 3 0 0 1-3-3V10H5a1 1 0 0 1 0-2h1V7a3 3 0 0 1 3-3h4z" />
                            </svg>
                            Access Restricted
                        </span>
                    <?php endif; ?>
                </div>

                <div class="glass-panel <?= $canAccessFinance ? '' : 'locked' ?>"
                    style="border-left: 3px solid var(--accent-blue);">
                    <div class="table-container" style="overflow-y: auto; max-height: calc(100vh - 280px);">
                        <table class="responsive accounting-table">
                            <thead>
                                <tr>
                                    <th>Account Classification</th>
                                    <th style="text-align: right;">Amount (₱)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- SECTION 1: ASSETS -->
                                <tr>
                                    <td colspan="2" class="accounting-section-header">ASSETS</td>
                                </tr>

                                <!-- A. Current Assets -->
                                <tr class="bs-subheader-row">
                                    <td colspan="2" class="accounting-section-header" style="font-size: 12px;">
                                        <div class="bs-subheader-layout">
                                            <span class="subheader-label">A. Current Assets</span>
                                            <?php if ($canAccessFinance): ?>
                                                <button type="button" class="btn-section-action"
                                                    onclick="openAssetActionsModal()">＋ Asset Actions</button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>

                                <!-- CASH AND CASH EQUIVALENTS Accordion -->
                                <tr class="accordion-parent-row" onclick="toggleAccordion('cash-details-row', this)"
                                    style="cursor: pointer;">
                                    <td style="padding-left: 35px;">
                                        <span class="accordion-icon">▶</span> Cash and Cash Equivalents
                                    </td>
                                    <td class="accounting-number" id="val-cash-and-equivalents"
                                        style="font-family: monospace; font-weight: bold; text-align: right;">
                                        ₱<?= number_format($balanceSheet['assets']['current_assets']['cash_and_equivalents'], 2) ?>
                                    </td>
                                </tr>
                                <tr id="cash-details-row" class="accordion-child-row"
                                    style="display: none; background-color: #111111;">
                                    <td colspan="2" style="padding: 10px 20px 10px 50px;">
                                        <table class="nested-child-table"
                                            style="width: 100%; border-collapse: collapse;">
                                            <thead>
                                                <tr style="border-bottom: 1px solid var(--border-color);">
                                                    <th
                                                        style="text-align: left; padding: 6px; font-size: 11px; color: var(--text-muted);">
                                                        Component Account</th>
                                                    <th
                                                        style="text-align: right; padding: 6px; font-size: 11px; color: var(--text-muted);">
                                                        Balance (₱)</th>
                                                    <th style="text-align: center; padding: 6px; width: 60px;"></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($balanceSheet['assets']['current_assets']['cash_and_equivalents_details'] as $item): ?>
                                                    <tr data-item-id="<?= $item['id'] ?>" data-item-type="cash"
                                                        style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                                        <td class="editable-name"
                                                            style="padding: 8px 6px; font-size: 12px;">
                                                            <?= htmlspecialchars($item['name']) ?></td>
                                                        <td class="editable-balance accounting-number"
                                                            style="padding: 8px 6px; font-size: 12px; text-align: right; font-family: monospace; font-weight: bold;"
                                                            data-raw-val="<?= (float) $item['balance'] ?>">
                                                            ₱<?= number_format($item['balance'], 2) ?>
                                                        </td>
                                                        <td style="text-align: center; padding: 6px;">
                                                            <?php if ($canAccessFinance): ?>
                                                                <button type="button" class="btn-inline-edit"
                                                                    onclick="startInlineEdit(this)"
                                                                    style="background: none; border: none; color: var(--text-muted); cursor: pointer; padding: 2px 5px;"
                                                                    title="Edit">✏️</button>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>

                                <!-- ACCOUNTS RECEIVABLE Accordion -->
                                <tr class="accordion-parent-row" onclick="toggleAccordion('ar-details-row', this)"
                                    style="cursor: pointer;">
                                    <td style="padding-left: 35px;">
                                        <span class="accordion-icon">▶</span> Accounts Receivable
                                    </td>
                                    <td class="accounting-number" id="val-accounts-receivable"
                                        style="font-family: monospace; font-weight: bold; text-align: right;">
                                        ₱<?= number_format($balanceSheet['assets']['current_assets']['accounts_receivable'], 2) ?>
                                    </td>
                                </tr>
                                <tr id="ar-details-row" class="accordion-child-row"
                                    style="display: none; background-color: #111111;">
                                    <td colspan="2" style="padding: 10px 20px 10px 50px;">
                                        <table class="nested-child-table"
                                            style="width: 100%; border-collapse: collapse;">
                                            <thead>
                                                <tr style="border-bottom: 1px solid var(--border-color);">
                                                    <th
                                                        style="text-align: left; padding: 6px; font-size: 11px; color: var(--text-muted);">
                                                        Client & Service</th>
                                                    <th
                                                        style="text-align: right; padding: 6px; font-size: 11px; color: var(--text-muted);">
                                                        Balance (₱)</th>
                                                    <th style="text-align: center; padding: 6px; width: 60px;"></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($balanceSheet['assets']['current_assets']['accounts_receivable_details'] as $item): ?>
                                                    <tr data-item-id="<?= $item['id'] ?>" data-item-type="ar"
                                                        style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                                        <td class="editable-name"
                                                            style="padding: 8px 6px; font-size: 12px;">
                                                            <?= htmlspecialchars($item['client_name']) ?>
                                                            (<?= htmlspecialchars($item['service']) ?>)
                                                        </td>
                                                        <td class="editable-balance accounting-number"
                                                            style="padding: 8px 6px; font-size: 12px; text-align: right; font-family: monospace; font-weight: bold;"
                                                            data-raw-val="<?= (float) $item['balance'] ?>">
                                                            ₱<?= number_format($item['balance'], 2) ?>
                                                        </td>
                                                        <td style="text-align: center; padding: 6px;">
                                                            <?php if ($canAccessFinance): ?>
                                                                <button type="button" class="btn-inline-edit"
                                                                    onclick="startInlineEdit(this)"
                                                                    style="background: none; border: none; color: var(--text-muted); cursor: pointer; padding: 2px 5px;"
                                                                    title="Edit">✏️</button>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>

                                <!-- INVENTORY Accordion -->
                                <tr class="accordion-parent-row"
                                    onclick="toggleAccordion('inventory-details-row', this)" style="cursor: pointer;">
                                    <td style="padding-left: 35px;">
                                        <span class="accordion-icon">▶</span> Inventory
                                    </td>
                                    <td class="accounting-number" id="val-inventory"
                                        style="font-family: monospace; font-weight: bold; text-align: right;">
                                        ₱<?= number_format($balanceSheet['assets']['current_assets']['inventory'], 2) ?>
                                    </td>
                                </tr>
                                <tr id="inventory-details-row" class="accordion-child-row"
                                    style="display: none; background-color: #111111;">
                                    <td colspan="2" style="padding: 10px 20px 10px 50px;">
                                        <table class="nested-child-table"
                                            style="width: 100%; border-collapse: collapse;">
                                            <thead>
                                                <tr style="border-bottom: 1px solid var(--border-color);">
                                                    <th
                                                        style="text-align: left; padding: 6px; font-size: 11px; color: var(--text-muted);">
                                                        Inventory Item</th>
                                                    <th
                                                        style="text-align: right; padding: 6px; font-size: 11px; color: var(--text-muted);">
                                                        Balance (₱)</th>
                                                    <th style="text-align: center; padding: 6px; width: 60px;"></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($balanceSheet['assets']['current_assets']['inventory_details'] as $item): ?>
                                                    <tr data-item-id="<?= $item['id'] ?>" data-item-type="inventory"
                                                        style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                                        <td class="editable-name"
                                                            style="padding: 8px 6px; font-size: 12px;">
                                                            <?= htmlspecialchars($item['name']) ?></td>
                                                        <td class="editable-balance accounting-number"
                                                            style="padding: 8px 6px; font-size: 12px; text-align: right; font-family: monospace; font-weight: bold;"
                                                            data-raw-val="<?= (float) $item['balance'] ?>">
                                                            ₱<?= number_format($item['balance'], 2) ?>
                                                        </td>
                                                        <td style="text-align: center; padding: 6px;">
                                                            <?php if ($canAccessFinance): ?>
                                                                <button type="button" class="btn-inline-edit"
                                                                    onclick="startInlineEdit(this)"
                                                                    style="background: none; border: none; color: var(--text-muted); cursor: pointer; padding: 2px 5px;"
                                                                    title="Edit">✏️</button>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>

                                <tr class="accounting-subtotal-row">
                                    <td style="padding-left: 20px; font-weight: 600;">Total Current Assets</td>
                                    <td class="accounting-number" id="val-total-current-assets"
                                        style="font-weight: 600; text-align: right;">
                                        ₱<?= number_format($balanceSheet['assets']['current_assets']['total_current_assets'], 2) ?>
                                    </td>
                                </tr>

                                <!-- B. Property and Equipment -->
                                <tr class="bs-subheader-row">
                                    <td colspan="2" class="accounting-section-header" style="font-size: 12px;">
                                        <div class="bs-subheader-layout">
                                            <span class="subheader-label">B. Property and Equipment (Fixed
                                                Assets)</span>
                                            <?php if ($canAccessFinance): ?>
                                                <button type="button" class="btn-section-action"
                                                    onclick="openFixedAssetModal()">＋ Add Fixed Asset</button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <!-- LAND / REAL ESTATE Accordion -->
                                <tr class="accordion-parent-row" onclick="toggleAccordion('land-details-row', this)"
                                    style="cursor: pointer;">
                                    <td style="padding-left: 35px;">
                                        <span class="accordion-icon">▶</span> Land / Studio Real Estate
                                    </td>
                                    <td class="accounting-number" id="val-land-real-estate"
                                        style="font-family: monospace; font-weight: bold; text-align: right;">
                                        ₱<?= number_format($balanceSheet['assets']['property_equipment']['land_real_estate'], 2) ?>
                                    </td>
                                </tr>
                                <tr id="land-details-row" class="accordion-child-row"
                                    style="display: none; background-color: #111111;">
                                    <td colspan="2" style="padding: 10px 20px 10px 50px;">
                                        <table class="nested-child-table"
                                            style="width: 100%; border-collapse: collapse;">
                                            <thead>
                                                <tr style="border-bottom: 1px solid var(--border-color);">
                                                    <th
                                                        style="text-align: left; padding: 6px; font-size: 11px; color: var(--text-muted);">
                                                        Real Estate Asset</th>
                                                    <th
                                                        style="text-align: right; padding: 6px; font-size: 11px; color: var(--text-muted);">
                                                        Balance (₱)</th>
                                                    <th style="text-align: center; padding: 6px; width: 60px;"></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (empty($balanceSheet['assets']['property_equipment']['land_real_estate_details'])): ?>
                                                    <tr>
                                                        <td colspan="3"
                                                            style="padding: 8px 6px; font-size: 12px; color: var(--text-muted); text-align: center;">
                                                            No land or real estate records.</td>
                                                    </tr>
                                                <?php endif; ?>
                                                <?php foreach ($balanceSheet['assets']['property_equipment']['land_real_estate_details'] as $item): ?>
                                                    <tr data-item-id="<?= $item['id'] ?>" data-item-type="land"
                                                        style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                                        <td class="editable-name"
                                                            style="padding: 8px 6px; font-size: 12px;">
                                                            <?= htmlspecialchars($item['name']) ?></td>
                                                        <td class="editable-balance accounting-number"
                                                            style="padding: 8px 6px; font-size: 12px; text-align: right; font-family: monospace; font-weight: bold;"
                                                            data-raw-val="<?= (float) $item['balance'] ?>">
                                                            ₱<?= number_format($item['balance'], 2) ?>
                                                        </td>
                                                        <td style="text-align: center; padding: 6px;">
                                                            <?php if ($canAccessFinance): ?>
                                                                <button type="button" class="btn-inline-edit"
                                                                    onclick="startInlineEdit(this)"
                                                                    style="background: none; border: none; color: var(--text-muted); cursor: pointer; padding: 2px 5px;"
                                                                    title="Edit">✏️</button>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>

                                <!-- BUILDINGS AND IMPROVEMENTS Accordion -->
                                <tr class="accordion-parent-row"
                                    onclick="toggleAccordion('buildings-details-row', this)" style="cursor: pointer;">
                                    <td style="padding-left: 35px;">
                                        <span class="accordion-icon">▶</span> Buildings and Improvements
                                    </td>
                                    <td class="accounting-number" id="val-buildings-improvements"
                                        style="font-family: monospace; font-weight: bold; text-align: right;">
                                        ₱<?= number_format($balanceSheet['assets']['property_equipment']['buildings_improvements'], 2) ?>
                                    </td>
                                </tr>
                                <tr id="buildings-details-row" class="accordion-child-row"
                                    style="display: none; background-color: #111111;">
                                    <td colspan="2" style="padding: 10px 20px 10px 50px;">
                                        <table class="nested-child-table"
                                            style="width: 100%; border-collapse: collapse;">
                                            <thead>
                                                <tr style="border-bottom: 1px solid var(--border-color);">
                                                    <th
                                                        style="text-align: left; padding: 6px; font-size: 11px; color: var(--text-muted);">
                                                        Renovation / Improvement</th>
                                                    <th
                                                        style="text-align: right; padding: 6px; font-size: 11px; color: var(--text-muted);">
                                                        Balance (₱)</th>
                                                    <th style="text-align: center; padding: 6px; width: 60px;"></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (empty($balanceSheet['assets']['property_equipment']['buildings_improvements_details'])): ?>
                                                    <tr>
                                                        <td colspan="3"
                                                            style="padding: 8px 6px; font-size: 12px; color: var(--text-muted); text-align: center;">
                                                            No building/improvements records.</td>
                                                    </tr>
                                                <?php endif; ?>
                                                <?php foreach ($balanceSheet['assets']['property_equipment']['buildings_improvements_details'] as $item): ?>
                                                    <tr data-item-id="<?= $item['id'] ?>" data-item-type="buildings"
                                                        style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                                        <td class="editable-name"
                                                            style="padding: 8px 6px; font-size: 12px;">
                                                            <?= htmlspecialchars($item['name']) ?></td>
                                                        <td class="editable-balance accounting-number"
                                                            style="padding: 8px 6px; font-size: 12px; text-align: right; font-family: monospace; font-weight: bold;"
                                                            data-raw-val="<?= (float) $item['balance'] ?>">
                                                            ₱<?= number_format($item['balance'], 2) ?>
                                                        </td>
                                                        <td style="text-align: center; padding: 6px;">
                                                            <?php if ($canAccessFinance): ?>
                                                                <button type="button" class="btn-inline-edit"
                                                                    onclick="startInlineEdit(this)"
                                                                    style="background: none; border: none; color: var(--text-muted); cursor: pointer; padding: 2px 5px;"
                                                                    title="Edit">✏️</button>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>

                                <!-- EQUIPMENT Accordion -->
                                <tr class="accordion-parent-row"
                                    onclick="toggleAccordion('equipment-details-row', this)" style="cursor: pointer;">
                                    <td style="padding-left: 35px;">
                                        <span class="accordion-icon">▶</span> Equipment
                                    </td>
                                    <td class="accounting-number" id="val-equipment"
                                        style="font-family: monospace; font-weight: bold; text-align: right;">
                                        ₱<?= number_format($balanceSheet['assets']['property_equipment']['equipment'], 2) ?>
                                    </td>
                                </tr>
                                <tr id="equipment-details-row" class="accordion-child-row"
                                    style="display: none; background-color: #111111;">
                                    <td colspan="2" style="padding: 10px 20px 10px 50px;">
                                        <table class="nested-child-table"
                                            style="width: 100%; border-collapse: collapse;">
                                            <thead>
                                                <tr style="border-bottom: 1px solid var(--border-color);">
                                                    <th
                                                        style="text-align: left; padding: 6px; font-size: 11px; color: var(--text-muted);">
                                                        Equipment Item</th>
                                                    <th
                                                        style="text-align: right; padding: 6px; font-size: 11px; color: var(--text-muted);">
                                                        Balance (₱)</th>
                                                    <th style="text-align: center; padding: 6px; width: 60px;"></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (empty($balanceSheet['assets']['property_equipment']['equipment_capex_details']) && empty($balanceSheet['assets']['property_equipment']['equipment_inventory_details'])): ?>
                                                    <tr>
                                                        <td colspan="3"
                                                            style="padding: 8px 6px; font-size: 12px; color: var(--text-muted); text-align: center;">
                                                            No equipment records found.</td>
                                                    </tr>
                                                <?php endif; ?>
                                                <!-- Capex Equipment -->
                                                <?php foreach ($balanceSheet['assets']['property_equipment']['equipment_capex_details'] as $item): ?>
                                                    <tr data-item-id="<?= $item['id'] ?>" data-item-type="equipment_capex"
                                                        style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                                        <td class="editable-name"
                                                            style="padding: 8px 6px; font-size: 12px;">
                                                            <?= htmlspecialchars($item['name']) ?></td>
                                                        <td class="editable-balance accounting-number"
                                                            style="padding: 8px 6px; font-size: 12px; text-align: right; font-family: monospace; font-weight: bold;"
                                                            data-raw-val="<?= (float) $item['balance'] ?>">
                                                            ₱<?= number_format($item['balance'], 2) ?>
                                                        </td>
                                                        <td style="text-align: center; padding: 6px;">
                                                            <?php if ($canAccessFinance): ?>
                                                                <button type="button" class="btn-inline-edit"
                                                                    onclick="startInlineEdit(this)"
                                                                    style="background: none; border: none; color: var(--text-muted); cursor: pointer; padding: 2px 5px;"
                                                                    title="Edit">✏️</button>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                                <!-- Inventory Equipment -->
                                                <?php foreach ($balanceSheet['assets']['property_equipment']['equipment_inventory_details'] as $item): ?>
                                                    <tr data-item-id="<?= $item['id'] ?>" data-item-type="inventory"
                                                        style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                                        <td class="editable-name"
                                                            style="padding: 8px 6px; font-size: 12px;">
                                                            <?= htmlspecialchars($item['name']) ?> (Gear Registry)</td>
                                                        <td class="editable-balance accounting-number"
                                                            style="padding: 8px 6px; font-size: 12px; text-align: right; font-family: monospace; font-weight: bold;"
                                                            data-raw-val="<?= (float) $item['balance'] ?>">
                                                            ₱<?= number_format($item['balance'], 2) ?>
                                                        </td>
                                                        <td style="text-align: center; padding: 6px;">
                                                            <?php if ($canAccessFinance): ?>
                                                                <button type="button" class="btn-inline-edit"
                                                                    onclick="startInlineEdit(this)"
                                                                    style="background: none; border: none; color: var(--text-muted); cursor: pointer; padding: 2px 5px;"
                                                                    title="Edit">✏️</button>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                <tr class="accounting-subtotal-row">
                                    <td style="padding-left: 20px; font-weight: 600;">Total Property & Equipment (at
                                        Cost)</td>
                                    <td class="accounting-number" id="val-total-property-equipment-cost"
                                        style="font-weight: 600; text-align: right;">
                                        ₱<?= number_format($balanceSheet['assets']['property_equipment']['total_at_cost'], 2) ?>
                                    </td>
                                </tr>
                                <tr class="accounting-depreciation-row">
                                    <td style="padding-left: 20px; font-style: italic;">Less: Accumulated Depreciation
                                    </td>
                                    <td class="accounting-number" id="val-accumulated-depreciation"
                                        style="font-style: italic; text-align: right;">
                                        (₱<?= number_format($balanceSheet['assets']['property_equipment']['accumulated_depreciation'], 2) ?>)
                                    </td>
                                </tr>
                                <tr class="accounting-net-row">
                                    <td style="padding-left: 20px; font-weight: bold;">Net Property & Equipment</td>
                                    <td class="accounting-number" id="val-net-property-equipment"
                                        style="font-weight: bold; text-align: right;">
                                        ₱<?= number_format($balanceSheet['assets']['property_equipment']['net_property_equipment'], 2) ?>
                                    </td>
                                </tr>

                                <!-- C. Other Assets -->
                                <tr class="bs-subheader-row">
                                    <td colspan="2" class="accounting-section-header" style="font-size: 12px;">
                                        <div class="bs-subheader-layout">
                                            <span class="subheader-label">C. Other Assets</span>
                                            <?php if ($canAccessFinance): ?>
                                                <button type="button" class="btn-section-action"
                                                    onclick="openOtherAssetModal()">＋ Add Other Asset</button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <!-- INTANGIBLE ASSETS Accordion -->
                                <tr class="accordion-parent-row"
                                    onclick="toggleAccordion('intangible-details-row', this)" style="cursor: pointer;">
                                    <td style="padding-left: 35px;">
                                        <span class="accordion-icon">▶</span> Intangible Assets
                                    </td>
                                    <td class="accounting-number" id="val-intangible-assets"
                                        style="font-family: monospace; font-weight: bold; text-align: right;">
                                        ₱<?= number_format($balanceSheet['assets']['other_assets']['intangible_assets'], 2) ?>
                                    </td>
                                </tr>
                                <tr id="intangible-details-row" class="accordion-child-row"
                                    style="display: none; background-color: #111111;">
                                    <td colspan="2" style="padding: 10px 20px 10px 50px;">
                                        <table class="nested-child-table"
                                            style="width: 100%; border-collapse: collapse;">
                                            <thead>
                                                <tr style="border-bottom: 1px solid var(--border-color);">
                                                    <th
                                                        style="text-align: left; padding: 6px; font-size: 11px; color: var(--text-muted);">
                                                        Intangible Asset</th>
                                                    <th
                                                        style="text-align: right; padding: 6px; font-size: 11px; color: var(--text-muted);">
                                                        Balance (₱)</th>
                                                    <th style="text-align: center; padding: 6px; width: 60px;"></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (empty($balanceSheet['assets']['other_assets']['intangible_assets_details'])): ?>
                                                    <tr>
                                                        <td colspan="3"
                                                            style="padding: 8px 6px; font-size: 12px; color: var(--text-muted); text-align: center;">
                                                            No intangible asset records.</td>
                                                    </tr>
                                                <?php endif; ?>
                                                <?php foreach ($balanceSheet['assets']['other_assets']['intangible_assets_details'] as $item): ?>
                                                    <tr data-item-id="<?= $item['id'] ?>" data-item-type="intangible"
                                                        style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                                        <td class="editable-name"
                                                            style="padding: 8px 6px; font-size: 12px;">
                                                            <?= htmlspecialchars($item['name']) ?></td>
                                                        <td class="editable-balance accounting-number"
                                                            style="padding: 8px 6px; font-size: 12px; text-align: right; font-family: monospace; font-weight: bold;"
                                                            data-raw-val="<?= (float) $item['balance'] ?>">
                                                            ₱<?= number_format($item['balance'], 2) ?>
                                                        </td>
                                                        <td style="text-align: center; padding: 6px;">
                                                            <?php if ($canAccessFinance): ?>
                                                                <button type="button" class="btn-inline-edit"
                                                                    onclick="startInlineEdit(this)"
                                                                    style="background: none; border: none; color: var(--text-muted); cursor: pointer; padding: 2px 5px;"
                                                                    title="Edit">✏️</button>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                <tr class="accounting-subtotal-row">
                                    <td style="padding-left: 20px; font-weight: 600;">Total Other Assets</td>
                                    <td class="accounting-number" id="val-total-other-assets"
                                        style="font-weight: 600; text-align: right;">
                                        ₱<?= number_format($balanceSheet['assets']['other_assets']['total_other_assets'], 2) ?>
                                    </td>
                                </tr>

                                <!-- Total Assets -->
                                <tr class="accounting-net-row"
                                    style="background-color: rgba(16, 185, 129, 0.1); border-top: 3px solid var(--success);">
                                    <td style="padding-left: 16px; font-weight: bold; font-size: 16px;">TOTAL ASSETS
                                    </td>
                                    <td class="accounting-number" id="val-total-assets"
                                        style="font-weight: bold; font-size: 16px; color: var(--success); text-align: right;">
                                        ₱<?= number_format($balanceSheet['assets']['total_assets'], 2) ?></td>
                                </tr>

                                <!-- SECTION 2: LIABILITIES AND SHAREHOLDERS' EQUITY -->
                                <tr>
                                    <td colspan="2" class="accounting-section-header" style="margin-top: 20px;">
                                        LIABILITIES AND SHAREHOLDERS' EQUITY</td>
                                </tr>

                                <!-- A. Current Liabilities -->
                                <tr class="bs-subheader-row">
                                    <td colspan="2" class="accounting-section-header" style="font-size: 12px;">
                                        <div class="bs-subheader-layout">
                                            <span class="subheader-label">A. Current Liabilities</span>
                                            <?php if ($canAccessFinance): ?>
                                                <button type="button" class="btn-section-action danger"
                                                    onclick="openManageLiabilities('current')">＋ Manage Liabilities</button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <!-- ACCOUNTS PAYABLE Accordion -->
                                <tr class="accordion-parent-row" onclick="toggleAccordion('ap-details-row', this)"
                                    style="cursor: pointer;">
                                    <td style="padding-left: 35px;">
                                        <span class="accordion-icon">▶</span> Accounts Payable
                                    </td>
                                    <td class="accounting-number" id="val-accounts-payable"
                                        style="font-family: monospace; font-weight: bold; text-align: right;">
                                        ₱<?= number_format($balanceSheet['liabilities_equity']['current_liabilities']['accounts_payable'], 2) ?>
                                    </td>
                                </tr>
                                <tr id="ap-details-row" class="accordion-child-row"
                                    style="display: none; background-color: #111111;">
                                    <td colspan="2" style="padding: 10px 20px 10px 50px;">
                                        <table class="nested-child-table"
                                            style="width: 100%; border-collapse: collapse;">
                                            <thead>
                                                <tr style="border-bottom: 1px solid var(--border-color);">
                                                    <th
                                                        style="text-align: left; padding: 6px; font-size: 11px; color: var(--text-muted);">
                                                        Payable Account</th>
                                                    <th
                                                        style="text-align: right; padding: 6px; font-size: 11px; color: var(--text-muted);">
                                                        Balance (₱)</th>
                                                    <th style="text-align: center; padding: 6px; width: 60px;"></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (empty($balanceSheet['liabilities_equity']['current_liabilities']['accounts_payable_details'])): ?>
                                                    <tr>
                                                        <td colspan="3"
                                                            style="padding: 8px 6px; font-size: 12px; color: var(--text-muted); text-align: center;">
                                                            No accounts payable records.</td>
                                                    </tr>
                                                <?php endif; ?>
                                                <?php foreach ($balanceSheet['liabilities_equity']['current_liabilities']['accounts_payable_details'] as $item): ?>
                                                    <tr data-item-id="<?= $item['id'] ?>"
                                                        data-item-type="<?= htmlspecialchars($item['row_type']) ?>"
                                                        style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                                        <td class="editable-name"
                                                            style="padding: 8px 6px; font-size: 12px;">
                                                            <?= htmlspecialchars($item['name']) ?></td>
                                                        <td class="editable-balance accounting-number"
                                                            style="padding: 8px 6px; font-size: 12px; text-align: right; font-family: monospace; font-weight: bold;"
                                                            data-raw-val="<?= (float) $item['balance'] ?>">
                                                            ₱<?= number_format($item['balance'], 2) ?>
                                                        </td>
                                                        <td style="text-align: center; padding: 6px;">
                                                            <?php if ($canAccessFinance && htmlspecialchars($item['row_type']) !== 'batch_order'): ?>
                                                                <button type="button" class="btn-inline-edit"
                                                                    onclick="startInlineEdit(this)"
                                                                    style="background: none; border: none; color: var(--text-muted); cursor: pointer; padding: 2px 5px;"
                                                                    title="Edit">✏️</button>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>

                                <!-- ACCRUED EXPENSES Accordion -->
                                <tr class="accordion-parent-row" onclick="toggleAccordion('accrued-details-row', this)"
                                    style="cursor: pointer;">
                                    <td style="padding-left: 35px;">
                                        <span class="accordion-icon">▶</span> Accrued Expenses
                                    </td>
                                    <td class="accounting-number" id="val-accrued-expenses"
                                        style="font-family: monospace; font-weight: bold; text-align: right;">
                                        ₱<?= number_format($balanceSheet['liabilities_equity']['current_liabilities']['accrued_expenses'], 2) ?>
                                    </td>
                                </tr>
                                <tr id="accrued-details-row" class="accordion-child-row"
                                    style="display: none; background-color: #111111;">
                                    <td colspan="2" style="padding: 10px 20px 10px 50px;">
                                        <table class="nested-child-table"
                                            style="width: 100%; border-collapse: collapse;">
                                            <thead>
                                                <tr style="border-bottom: 1px solid var(--border-color);">
                                                    <th
                                                        style="text-align: left; padding: 6px; font-size: 11px; color: var(--text-muted);">
                                                        Accrued Account</th>
                                                    <th
                                                        style="text-align: right; padding: 6px; font-size: 11px; color: var(--text-muted);">
                                                        Balance (₱)</th>
                                                    <th style="text-align: center; padding: 6px; width: 60px;"></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (empty($balanceSheet['liabilities_equity']['current_liabilities']['accrued_expenses_details'])): ?>
                                                    <tr>
                                                        <td colspan="3"
                                                            style="padding: 8px 6px; font-size: 12px; color: var(--text-muted); text-align: center;">
                                                            No accrued expenses records.</td>
                                                    </tr>
                                                <?php endif; ?>
                                                <?php foreach ($balanceSheet['liabilities_equity']['current_liabilities']['accrued_expenses_details'] as $item): ?>
                                                    <tr data-item-id="<?= $item['id'] ?>"
                                                        data-item-type="<?= htmlspecialchars($item['row_type']) ?>"
                                                        style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                                        <td class="editable-name"
                                                            style="padding: 8px 6px; font-size: 12px;">
                                                            <?= htmlspecialchars($item['name']) ?></td>
                                                        <td class="editable-balance accounting-number"
                                                            style="padding: 8px 6px; font-size: 12px; text-align: right; font-family: monospace; font-weight: bold;"
                                                            data-raw-val="<?= (float) $item['balance'] ?>">
                                                            ₱<?= number_format($item['balance'], 2) ?>
                                                        </td>
                                                        <td style="text-align: center; padding: 6px;">
                                                            <?php if ($canAccessFinance && htmlspecialchars($item['row_type']) !== 'opex'): ?>
                                                                <button type="button" class="btn-inline-edit"
                                                                    onclick="startInlineEdit(this)"
                                                                    style="background: none; border: none; color: var(--text-muted); cursor: pointer; padding: 2px 5px;"
                                                                    title="Edit">✏️</button>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>

                                <!-- DEFERRED REVENUE Accordion -->
                                <tr class="accordion-parent-row" onclick="toggleAccordion('deferred-details-row', this)"
                                    style="cursor: pointer;">
                                    <td style="padding-left: 35px;">
                                        <span class="accordion-icon">▶</span> Deferred Revenue
                                    </td>
                                    <td class="accounting-number" id="val-deferred-revenue"
                                        style="font-family: monospace; font-weight: bold; text-align: right;">
                                        ₱<?= number_format($balanceSheet['liabilities_equity']['current_liabilities']['deferred_revenue'], 2) ?>
                                    </td>
                                </tr>
                                <tr id="deferred-details-row" class="accordion-child-row"
                                    style="display: none; background-color: #111111;">
                                    <td colspan="2" style="padding: 10px 20px 10px 50px;">
                                        <table class="nested-child-table"
                                            style="width: 100%; border-collapse: collapse;">
                                            <thead>
                                                <tr style="border-bottom: 1px solid var(--border-color);">
                                                    <th
                                                        style="text-align: left; padding: 6px; font-size: 11px; color: var(--text-muted);">
                                                        Deferred Booking</th>
                                                    <th
                                                        style="text-align: right; padding: 6px; font-size: 11px; color: var(--text-muted);">
                                                        Balance (₱)</th>
                                                    <th style="text-align: center; padding: 6px; width: 60px;"></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (empty($balanceSheet['liabilities_equity']['current_liabilities']['deferred_revenue_details'])): ?>
                                                    <tr>
                                                        <td colspan="3"
                                                            style="padding: 8px 6px; font-size: 12px; color: var(--text-muted); text-align: center;">
                                                            No deferred revenue.</td>
                                                    </tr>
                                                <?php endif; ?>
                                                <?php foreach ($balanceSheet['liabilities_equity']['current_liabilities']['deferred_revenue_details'] as $item): ?>
                                                    <tr data-item-id="<?= $item['id'] ?>" data-item-type="deferred_revenue"
                                                        style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                                        <td class="editable-name"
                                                            style="padding: 8px 6px; font-size: 12px;">
                                                            <?= htmlspecialchars($item['name']) ?></td>
                                                        <td class="editable-balance accounting-number"
                                                            style="padding: 8px 6px; font-size: 12px; text-align: right; font-family: monospace; font-weight: bold;"
                                                            data-raw-val="<?= (float) $item['balance'] ?>">
                                                            ₱<?= number_format($item['balance'], 2) ?>
                                                        </td>
                                                        <td style="text-align: center; padding: 6px;">
                                                            <?php if ($canAccessFinance): ?>
                                                                <button type="button" class="btn-inline-edit"
                                                                    onclick="startInlineEdit(this)"
                                                                    style="background: none; border: none; color: var(--text-muted); cursor: pointer; padding: 2px 5px;"
                                                                    title="Edit">✏️</button>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>

                                <!-- OUT-OF-POCKET OPERATIONAL DEBT Accordion -->
                                <tr class="accordion-parent-row" onclick="toggleAccordion('debt-details-row', this)"
                                    style="cursor: pointer;">
                                    <td style="padding-left: 35px;">
                                        <span class="accordion-icon">▶</span> Out-of-pocket Operational Debt
                                    </td>
                                    <td class="accounting-number" id="val-out-of-pocket-debt"
                                        style="font-family: monospace; font-weight: bold; text-align: right;">
                                        ₱<?= number_format($balanceSheet['liabilities_equity']['current_liabilities']['out_of_pocket_debt'] ?? 0, 2) ?>
                                    </td>
                                </tr>
                                <tr id="debt-details-row" class="accordion-child-row"
                                    style="display: none; background-color: #111111;">
                                    <td colspan="2" style="padding: 10px 20px 10px 50px;">
                                        <table class="nested-child-table"
                                            style="width: 100%; border-collapse: collapse;">
                                            <thead>
                                                <tr style="border-bottom: 1px solid var(--border-color);">
                                                    <th
                                                        style="text-align: left; padding: 6px; font-size: 11px; color: var(--text-muted);">
                                                        Debt Description</th>
                                                    <th
                                                        style="text-align: right; padding: 6px; font-size: 11px; color: var(--text-muted);">
                                                        Balance (₱)</th>
                                                    <th style="text-align: center; padding: 6px; width: 60px;"></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (empty($balanceSheet['liabilities_equity']['current_liabilities']['out_of_pocket_debt_details'])): ?>
                                                    <tr>
                                                        <td colspan="3"
                                                            style="padding: 8px 6px; font-size: 12px; color: var(--text-muted); text-align: center;">
                                                            No out-of-pocket operational debt.</td>
                                                    </tr>
                                                <?php endif; ?>
                                                <?php foreach ($balanceSheet['liabilities_equity']['current_liabilities']['out_of_pocket_debt_details'] as $item): ?>
                                                    <tr data-item-id="<?= $item['id'] ?>" data-item-type="liability"
                                                        style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                                        <td class="editable-name"
                                                            style="padding: 8px 6px; font-size: 12px;">
                                                            <?= htmlspecialchars($item['name']) ?></td>
                                                        <td class="editable-balance accounting-number"
                                                            style="padding: 8px 6px; font-size: 12px; text-align: right; font-family: monospace; font-weight: bold;"
                                                            data-raw-val="<?= (float) $item['balance'] ?>">
                                                            ₱<?= number_format($item['balance'], 2) ?>
                                                        </td>
                                                        <td style="text-align: center; padding: 6px;">
                                                            <?php if ($canAccessFinance): ?>
                                                                <button type="button" class="btn-inline-edit"
                                                                    onclick="startInlineEdit(this)"
                                                                    style="background: none; border: none; color: var(--text-muted); cursor: pointer; padding: 2px 5px;"
                                                                    title="Edit">✏️</button>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                <tr class="accounting-subtotal-row">
                                    <td style="padding-left: 20px; font-weight: 600;">Total Current Liabilities</td>
                                    <td class="accounting-number" id="val-total-current-liabilities"
                                        style="font-weight: 600; text-align: right;">
                                        ₱<?= number_format($balanceSheet['liabilities_equity']['current_liabilities']['total_current_liabilities'], 2) ?>
                                    </td>
                                </tr>

                                <!-- B. Long-Term Liabilities -->
                                <tr class="bs-subheader-row">
                                    <td colspan="2" class="accounting-section-header" style="font-size: 12px;">
                                        <div class="bs-subheader-layout">
                                            <span class="subheader-label">B. Long-Term Liabilities</span>
                                            <?php if ($canAccessFinance): ?>
                                                <button type="button" class="btn-section-action danger"
                                                    onclick="openManageLiabilities('long-term')">＋ Manage
                                                    Liabilities</button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <!-- STRUCTURAL LOANS Accordion -->
                                <tr class="accordion-parent-row" onclick="toggleAccordion('loans-details-row', this)"
                                    style="cursor: pointer;">
                                    <td style="padding-left: 35px;">
                                        <span class="accordion-icon">▶</span> Structural Loans
                                    </td>
                                    <td class="accounting-number" id="val-structural-loans"
                                        style="font-family: monospace; font-weight: bold; text-align: right;">
                                        ₱<?= number_format($balanceSheet['liabilities_equity']['long_term_liabilities']['structural_loans'] ?? 0, 2) ?>
                                    </td>
                                </tr>
                                <tr id="loans-details-row" class="accordion-child-row"
                                    style="display: none; background-color: #111111;">
                                    <td colspan="2" style="padding: 10px 20px 10px 50px;">
                                        <table class="nested-child-table"
                                            style="width: 100%; border-collapse: collapse;">
                                            <thead>
                                                <tr style="border-bottom: 1px solid var(--border-color);">
                                                    <th
                                                        style="text-align: left; padding: 6px; font-size: 11px; color: var(--text-muted);">
                                                        Loan Description</th>
                                                    <th
                                                        style="text-align: right; padding: 6px; font-size: 11px; color: var(--text-muted);">
                                                        Balance (₱)</th>
                                                    <th style="text-align: center; padding: 6px; width: 60px;"></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (empty($balanceSheet['liabilities_equity']['long_term_liabilities']['structural_loans_details'])): ?>
                                                    <tr>
                                                        <td colspan="3"
                                                            style="padding: 8px 6px; font-size: 12px; color: var(--text-muted); text-align: center;">
                                                            No structural loans.</td>
                                                    </tr>
                                                <?php endif; ?>
                                                <?php foreach ($balanceSheet['liabilities_equity']['long_term_liabilities']['structural_loans_details'] as $item): ?>
                                                    <tr data-item-id="<?= $item['id'] ?>" data-item-type="liability"
                                                        style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                                        <td class="editable-name"
                                                            style="padding: 8px 6px; font-size: 12px;">
                                                            <?= htmlspecialchars($item['name']) ?></td>
                                                        <td class="editable-balance accounting-number"
                                                            style="padding: 8px 6px; font-size: 12px; text-align: right; font-family: monospace; font-weight: bold;"
                                                            data-raw-val="<?= (float) $item['balance'] ?>">
                                                            ₱<?= number_format($item['balance'], 2) ?>
                                                        </td>
                                                        <td style="text-align: center; padding: 6px;">
                                                            <?php if ($canAccessFinance): ?>
                                                                <button type="button" class="btn-inline-edit"
                                                                    onclick="startInlineEdit(this)"
                                                                    style="background: none; border: none; color: var(--text-muted); cursor: pointer; padding: 2px 5px;"
                                                                    title="Edit">✏️</button>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>

                                <!-- NOTES PAYABLE Accordion -->
                                <tr class="accordion-parent-row" onclick="toggleAccordion('notes-details-row', this)"
                                    style="cursor: pointer;">
                                    <td style="padding-left: 35px;">
                                        <span class="accordion-icon">▶</span> Notes Payable
                                    </td>
                                    <td class="accounting-number" id="val-notes-payable"
                                        style="font-family: monospace; font-weight: bold; text-align: right;">
                                        ₱<?= number_format($balanceSheet['liabilities_equity']['long_term_liabilities']['notes_payable'] ?? 0, 2) ?>
                                    </td>
                                </tr>
                                <tr id="notes-details-row" class="accordion-child-row"
                                    style="display: none; background-color: #111111;">
                                    <td colspan="2" style="padding: 10px 20px 10px 50px;">
                                        <table class="nested-child-table"
                                            style="width: 100%; border-collapse: collapse;">
                                            <thead>
                                                <tr style="border-bottom: 1px solid var(--border-color);">
                                                    <th
                                                        style="text-align: left; padding: 6px; font-size: 11px; color: var(--text-muted);">
                                                        Note Description</th>
                                                    <th
                                                        style="text-align: right; padding: 6px; font-size: 11px; color: var(--text-muted);">
                                                        Balance (₱)</th>
                                                    <th style="text-align: center; padding: 6px; width: 60px;"></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (empty($balanceSheet['liabilities_equity']['long_term_liabilities']['notes_payable_details'])): ?>
                                                    <tr>
                                                        <td colspan="3"
                                                            style="padding: 8px 6px; font-size: 12px; color: var(--text-muted); text-align: center;">
                                                            No notes payable.</td>
                                                    </tr>
                                                <?php endif; ?>
                                                <?php foreach ($balanceSheet['liabilities_equity']['long_term_liabilities']['notes_payable_details'] as $item): ?>
                                                    <tr data-item-id="<?= $item['id'] ?>" data-item-type="liability"
                                                        style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                                        <td class="editable-name"
                                                            style="padding: 8px 6px; font-size: 12px;">
                                                            <?= htmlspecialchars($item['name']) ?></td>
                                                        <td class="editable-balance accounting-number"
                                                            style="padding: 8px 6px; font-size: 12px; text-align: right; font-family: monospace; font-weight: bold;"
                                                            data-raw-val="<?= (float) $item['balance'] ?>">
                                                            ₱<?= number_format($item['balance'], 2) ?>
                                                        </td>
                                                        <td style="text-align: center; padding: 6px;">
                                                            <?php if ($canAccessFinance): ?>
                                                                <button type="button" class="btn-inline-edit"
                                                                    onclick="startInlineEdit(this)"
                                                                    style="background: none; border: none; color: var(--text-muted); cursor: pointer; padding: 2px 5px;"
                                                                    title="Edit">✏️</button>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                <tr class="accounting-subtotal-row">
                                    <td style="padding-left: 20px; font-weight: 600;">Total Long-Term Liabilities</td>
                                    <td class="accounting-number" id="val-total-long-term-liabilities"
                                        style="font-weight: 600; text-align: right;">
                                        ₱<?= number_format($balanceSheet['liabilities_equity']['long_term_liabilities']['total_long_term_liabilities'] ?? 0, 2) ?>
                                    </td>
                                </tr>

                                <!-- C. Shareholders' Equity -->
                                <tr>
                                    <td colspan="2" class="accounting-section-header"
                                        style="padding-left: 20px; font-size: 12px;">C. Shareholders' Equity</td>
                                </tr>
                                <!-- PAID-IN CAPITAL Accordion -->
                                <tr class="accordion-parent-row" onclick="toggleAccordion('capital-details-row', this)"
                                    style="cursor: pointer;">
                                    <td style="padding-left: 35px;">
                                        <span class="accordion-icon">▶</span> Paid-in Capital (Initial Investment)
                                    </td>
                                    <td class="accounting-number" id="val-paid-in-capital"
                                        style="font-family: monospace; font-weight: bold; text-align: right;">
                                        ₱<?= number_format($balanceSheet['liabilities_equity']['shareholders_equity']['paid_in_capital'], 2) ?>
                                    </td>
                                </tr>
                                <tr id="capital-details-row" class="accordion-child-row"
                                    style="display: none; background-color: #111111;">
                                    <td colspan="2" style="padding: 10px 20px 10px 50px;">
                                        <table class="nested-child-table"
                                            style="width: 100%; border-collapse: collapse;">
                                            <thead>
                                                <tr style="border-bottom: 1px solid var(--border-color);">
                                                    <th
                                                        style="text-align: left; padding: 6px; font-size: 11px; color: var(--text-muted);">
                                                        Injected Capital Source</th>
                                                    <th
                                                        style="text-align: right; padding: 6px; font-size: 11px; color: var(--text-muted);">
                                                        Balance (₱)</th>
                                                    <th style="text-align: center; padding: 6px; width: 60px;"></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (empty($balanceSheet['liabilities_equity']['shareholders_equity']['paid_in_capital_details'])): ?>
                                                    <tr>
                                                        <td colspan="3"
                                                            style="padding: 8px 6px; font-size: 12px; color: var(--text-muted); text-align: center;">
                                                            No capital injections recorded.</td>
                                                    </tr>
                                                <?php endif; ?>
                                                <?php foreach ($balanceSheet['liabilities_equity']['shareholders_equity']['paid_in_capital_details'] as $item): ?>
                                                    <tr data-item-id="<?= $item['id'] ?>" data-item-type="investment"
                                                        style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                                        <td class="editable-name"
                                                            style="padding: 8px 6px; font-size: 12px;">
                                                            <?= htmlspecialchars($item['name']) ?></td>
                                                        <td class="editable-balance accounting-number"
                                                            style="padding: 8px 6px; font-size: 12px; text-align: right; font-family: monospace; font-weight: bold;"
                                                            data-raw-val="<?= (float) $item['balance'] ?>">
                                                            ₱<?= number_format($item['balance'], 2) ?>
                                                        </td>
                                                        <td style="text-align: center; padding: 6px;">
                                                            <?php if ($canAccessFinance): ?>
                                                                <button type="button" class="btn-inline-edit"
                                                                    onclick="startInlineEdit(this)"
                                                                    style="background: none; border: none; color: var(--text-muted); cursor: pointer; padding: 2px 5px;"
                                                                    title="Edit">✏️</button>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>

                                <!-- RETAINED EARNINGS Accordion -->
                                <tr class="accordion-parent-row" onclick="toggleAccordion('retained-details-row', this)"
                                    style="cursor: pointer;">
                                    <td style="padding-left: 35px;">
                                        <span class="accordion-icon">▶</span> Retained Earnings
                                    </td>
                                    <td class="accounting-number" id="val-retained-earnings"
                                        style="font-family: monospace; font-weight: bold; text-align: right;">
                                        ₱<?= number_format($balanceSheet['liabilities_equity']['shareholders_equity']['retained_earnings'], 2) ?>
                                    </td>
                                </tr>
                                <tr id="retained-details-row" class="accordion-child-row"
                                    style="display: none; background-color: #111111;">
                                    <td colspan="2" style="padding: 10px 20px 10px 50px;">
                                        <table class="nested-child-table"
                                            style="width: 100%; border-collapse: collapse;">
                                            <thead>
                                                <tr style="border-bottom: 1px solid var(--border-color);">
                                                    <th
                                                        style="text-align: left; padding: 6px; font-size: 11px; color: var(--text-muted);">
                                                        Earnings Component</th>
                                                    <th
                                                        style="text-align: right; padding: 6px; font-size: 11px; color: var(--text-muted);">
                                                        Balance (₱)</th>
                                                    <th style="text-align: center; padding: 6px; width: 60px;"></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($balanceSheet['liabilities_equity']['shareholders_equity']['retained_earnings_details'] as $item): ?>
                                                    <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                                        <td
                                                            style="padding: 8px 6px; font-size: 12px; color: var(--text-secondary);">
                                                            <?= htmlspecialchars($item['name']) ?></td>
                                                        <td class="accounting-number"
                                                            style="padding: 8px 6px; font-size: 12px; text-align: right; font-family: monospace; font-weight: bold; color: <?= $item['balance'] >= 0 ? 'var(--success)' : 'var(--error)' ?>;">
                                                            <?= $item['balance'] >= 0 ? '' : '-' ?>₱<?= number_format(abs($item['balance']), 2) ?>
                                                        </td>
                                                        <td style="text-align: center; padding: 6px;">
                                                            <!-- Read only summary metric, no edit button -->
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                <tr class="accounting-subtotal-row">
                                    <td style="padding-left: 20px; font-weight: 600;">Total Shareholders' Equity</td>
                                    <td class="accounting-number" id="val-total-shareholders-equity"
                                        style="font-weight: 600; text-align: right;">
                                        ₱<?= number_format($balanceSheet['liabilities_equity']['shareholders_equity']['total_shareholders_equity'], 2) ?>
                                    </td>
                                </tr>

                                <!-- Total Liabilities and Equity -->
                                <tr class="accounting-net-row"
                                    style="background-color: rgba(16, 185, 129, 0.1); border-top: 3px solid var(--success);">
                                    <td style="padding-left: 16px; font-weight: bold; font-size: 16px;">TOTAL
                                        LIABILITIES AND EQUITY</td>
                                    <td class="accounting-number" id="val-total-liabilities-equity"
                                        style="font-weight: bold; font-size: 16px; color: var(--success); text-align: right;">
                                        ₱<?= number_format($balanceSheet['liabilities_equity']['total_liabilities_equity'], 2) ?>
                                    </td>
                                </tr>

                                <!-- Accounting Equation Validation -->
                                <tr style="background-color: rgba(88, 166, 255, 0.05);">
                                    <td colspan="2" style="padding: 15px; text-align: center;">
                                        <div
                                            style="display: flex; justify-content: center; align-items: center; gap: 20px;">
                                            <div>
                                                <span
                                                    style="color: var(--text-muted); font-size: 12px; text-transform: uppercase;">Accounting
                                                    Equation Validation</span><br>
                                                <span id="val-equation-status"
                                                    style="font-size: 14px; font-weight: 600; color: <?= $balanceSheet['validation']['assets_equal_liabilities_equity'] ? 'var(--success)' : 'var(--error)' ?>;">
                                                    <?= $balanceSheet['validation']['assets_equal_liabilities_equity'] ? '✓ BALANCED' : '✗ UNBALANCED' ?>
                                                </span>
                                            </div>
                                            <div id="val-difference-container"
                                                style="border-left: 1px solid var(--border-color); padding-left: 20px; display: <?= $balanceSheet['validation']['assets_equal_liabilities_equity'] ? 'none' : '' ?>;">
                                                <span
                                                    style="color: var(--text-muted); font-size: 12px;">Difference</span><br>
                                                <span id="val-difference"
                                                    style="font-size: 14px; font-weight: 600; color: var(--error);">₱<?= number_format(abs($balanceSheet['validation']['difference']), 2) ?></span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Footer Controls inside standard glass panel -->
                    <div
                        style="background: rgba(255,255,255,0.02); border-top: 1px solid var(--border-color); margin-top: 15px; padding-top: 15px;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <div style="display: flex; align-items: center; gap: 15px;">
                                <div>
                                    <label for="global_recovery"
                                        style="font-size: 11px; color: var(--text-muted); display: block; margin-bottom: 4px;">Global
                                        Recovery Period</label>
                                    <input type="number" id="global_recovery" value="<?= $recoveryPeriodMonths ?>"
                                        style="width: 70px; padding: 6px; background: var(--bg-secondary); border: 1px solid var(--border-color); color: var(--text-primary); border-radius: 4px; text-align: center; font-family: 'Roboto Mono', monospace;">
                                    <span style="font-size: 12px; color: var(--text-muted);">months</span>
                                </div>
                                <button class="btn btn-outline"
                                    style="padding: 6px 12px; font-size: 12px; margin-top: 18px;"
                                    onclick="updateCapexRecovery()">Apply</button>
                            </div>
                            <div style="text-align: right;">
                                <span
                                    style="color: var(--text-muted); font-size: 12px; text-transform: uppercase;">Total
                                    Monthly ROI Target</span><br>
                                <span
                                    style="font-size: 20px; font-weight: 700; color: var(--success); font-family: 'Roboto Mono', monospace;">₱<?= number_format($monthlyRoiGoal, 2) ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- OPEX TAB PANEL -->
            <div class="tab-panel" id="opex">
                <?php if (!empty($lockedPeriods)): ?>
                    <div class="period-lock-banner">
                        <strong>Period Lock Active:</strong>
                        <?php foreach ($lockedPeriods as $lp): ?>
                            <?= htmlspecialchars($lp['reporting_period']) ?> is locked (approved
                            <?= date('M j, Y', strtotime($lp['processed_at'])) ?>).
                        <?php endforeach; ?>
                        Ledger edits for these periods are disabled.
                    </div>
                <?php endif; ?>

                <!-- B. OPEX LEDGER -->
                <div class="section-header <?= $canAccessFinance ? '' : 'locked' ?>">
                    <h2>OPEX (Operating Expenses)</h2>
                    <?php if ($canAccessFinance): ?>
                        <button id="addOpexBtn" class="btn" onclick="openModal('opexModal')"
                            style="background-color: var(--danger);">+ Add Expense</button>
                    <?php else: ?>
                        <span class="btn locked">
                            <svg class="lock-icon" viewBox="0 0 24 24">
                                <path
                                    d="M12 17a1 1 0 0 1-1-1v-4a1 1 0 1 1 2 0v4a1 1 0 0 1-1 1zm1-11a1 1 0 1 0-2 0v1h2V6zm0-2a3 3 0 0 1 3 3v1h1a1 1 0 1 1 0 2h-1v7a3 3 0 0 1-3 3H9a3 3 0 0 1-3-3V10H5a1 1 0 0 1 0-2h1V7a3 3 0 0 1 3-3h4z" />
                            </svg>
                            Access Restricted
                        </span>
                    <?php endif; ?>
                </div>

                <!-- OPEX sub-tab row -->
                <div class="opex-sub-tab-row"
                    style="margin-bottom: var(--spacing-md); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
                    <div class="sub-tab-bar">
                        <button class="sub-tab-item active" data-opex-sub-tab="recurring">Recurring Bills</button>
                        <button class="sub-tab-item" data-opex-sub-tab="incidentals">Incidentals & Daily Cash
                            Outlays</button>
                    </div>
                    <!-- View filter toggle -->
                    <div class="opex-view-filter-wrap" style="display: flex; align-items: center; gap: 10px;">
                        <span style="font-size: 12px; color: var(--text-muted);">View Mode:</span>
                        <div class="toggle-switch-container"
                            style="display: flex; background: var(--bg-secondary); border: 1px solid var(--border-color); border-radius: 20px; padding: 2px;">
                            <button type="button" id="btnOpexViewAll" class="toggle-btn active"
                                style="padding: 4px 12px; border-radius: 18px; border: none; font-size: 11px; font-weight: 600; cursor: pointer; background: var(--accent-primary); color: #fff;"
                                onclick="setOpexViewMode('all')">View All Items</button>
                            <button type="button" id="btnOpexViewMonth" class="toggle-btn"
                                style="padding: 4px 12px; border-radius: 18px; border: none; font-size: 11px; font-weight: 600; cursor: pointer; background: transparent; color: var(--text-muted);"
                                onclick="setOpexViewMode('month')">View Due This Month</button>
                        </div>
                    </div>
                </div>

                <!-- SUB-TAB 1: Recurring Bills -->
                <div class="opex-sub-tab-panel active" id="opex-sub-tab-recurring">
                    <div class="glass-panel <?= $canAccessFinance ? '' : 'locked' ?>"
                        style="border-left: 3px solid var(--danger); background-color: #0b0b0b;">
                        <div class="table-container">
                            <table class="responsive" id="opexRecurringTable">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Expense Type</th>
                                        <th>Desc</th>
                                        <th>Frequency</th>
                                        <th style="text-align: right;">Amount</th>
                                    </tr>
                                </thead>
                                <tbody id="opexRecurringTableBody">
                                    <?php
                                    $recurringRecords = array_filter($opexRecords, function ($op) {
                                        return ($op['frequency'] ?? 'Monthly') !== 'As Needed';
                                    });
                                    if (empty($recurringRecords)): ?>
                                        <tr>
                                            <td colspan="5">No recurring bills recorded.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($recurringRecords as $op): ?>
                                            <tr data-date="<?= htmlspecialchars($op['date']) ?>"
                                                data-frequency="<?= htmlspecialchars($op['frequency']) ?>"
                                                data-amount="<?= (float) $op['amount'] ?>">
                                                <td><?= htmlspecialchars($op['date']) ?></td>
                                                <td><?= htmlspecialchars($op['expense_category']) ?></td>
                                                <td style="font-size: 12px; color: #8b949e;">
                                                    <?= htmlspecialchars($op['description']) ?>
                                                </td>
                                                <td style="font-size: 12px; color: #58a6ff;">
                                                    <?= htmlspecialchars($op['frequency']) ?>
                                                </td>
                                                <td class="expense accounting-number"
                                                    style="text-align: right; font-family: monospace; font-weight: bold;">
                                                    <?= ($op['amount'] < 0 ? '-' : '') ?>₱<?= number_format(abs($op['amount']), 2) ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="4"
                                            style="text-align: right; font-weight: 600; color: #8b949e; text-transform: uppercase; font-size: 12px; padding: 15px;">
                                            Total Recurring</td>
                                        <td id="opexRecurringTotal"
                                            style="padding: 15px; font-weight: 700; color: #da3633; font-size: 16px; text-align: right; font-family: monospace; font-weight: bold;">
                                            ₱0.00</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- SUB-TAB 2: Incidentals & Daily Cash Outlays -->
                <div class="opex-sub-tab-panel" id="opex-sub-tab-incidentals" style="display: none;">
                    <div class="glass-panel <?= $canAccessFinance ? '' : 'locked' ?>"
                        style="border-left: 3px solid var(--danger); background-color: #111111;">
                        <div class="table-container">
                            <table class="responsive" id="opexIncidentalsTable">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Expense Type</th>
                                        <th>Desc</th>
                                        <th>Frequency</th>
                                        <th style="text-align: right;">Amount</th>
                                    </tr>
                                </thead>
                                <tbody id="opexIncidentalsTableBody">
                                    <?php
                                    $incidentalRecords = array_filter($opexRecords, function ($op) {
                                        return ($op['frequency'] ?? '') === 'As Needed';
                                    });
                                    if (empty($incidentalRecords)): ?>
                                        <tr>
                                            <td colspan="5">No incidental expenses recorded.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($incidentalRecords as $op): ?>
                                            <tr data-date="<?= htmlspecialchars($op['date']) ?>" data-frequency="As Needed"
                                                data-amount="<?= (float) $op['amount'] ?>">
                                                <td><?= htmlspecialchars($op['date']) ?></td>
                                                <td><?= htmlspecialchars($op['expense_category']) ?></td>
                                                <td style="font-size: 12px; color: #8b949e;">
                                                    <?= htmlspecialchars($op['description']) ?>
                                                </td>
                                                <td style="font-size: 12px; color: #58a6ff;">As Needed</td>
                                                <td class="expense accounting-number"
                                                    style="text-align: right; font-family: monospace; font-weight: bold;">
                                                    <?= ($op['amount'] < 0 ? '-' : '') ?>₱<?= number_format(abs($op['amount']), 2) ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="4"
                                            style="text-align: right; font-weight: 600; color: #8b949e; text-transform: uppercase; font-size: 12px; padding: 15px;">
                                            Total Incidentals</td>
                                        <td id="opexIncidentalsTotal"
                                            style="padding: 15px; font-weight: 700; color: #da3633; font-size: 16px; text-align: right; font-family: monospace; font-weight: bold;">
                                            ₱0.00</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- INCOME TAB PANEL -->
            <div class="tab-panel" id="income">
                <?php if (!empty($lockedPeriods)): ?>
                    <div class="period-lock-banner">
                        <strong>Period Lock Active:</strong> This business period has been locked and approved by the Studio
                        Owner for:
                        <?php foreach ($lockedPeriods as $lp): ?>
                            <?= htmlspecialchars($lp['reporting_period']) ?>;
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <div class="section-header <?= $canAccessFinance ? '' : 'locked' ?>"
                    style="margin-bottom: var(--spacing-sm);">
                    <h2>Sales</h2>
                    <?php if ($canAccessFinance): ?>
                        <button id="addIncomeBtn" class="btn" onclick="openModal('incomeModal')">+ Add Income</button>
                    <?php else: ?>
                        <span class="btn locked">
                            <svg class="lock-icon" viewBox="0 0 24 24">
                                <path
                                    d="M12 17a1 1 0 0 1-1-1v-4a1 1 0 1 1 2 0v4a1 1 0 0 1-1 1zm1-11a1 1 0 1 0-2 0v1h2V6zm0-2a3 3 0 0 1 3 3v1h1a1 1 0 1 1 0 2h-1v7a3 3 0 0 1-3 3H9a3 3 0 0 1-3-3V10H5a1 1 0 0 1 0-2h1V7a3 3 0 0 1 3-3h4z" />
                            </svg>
                            Access Restricted
                        </span>
                    <?php endif; ?>
                </div>

                <div class="income-sub-tab-row">
                    <div class="sub-tab-bar">
                        <button class="sub-tab-item active" data-sub-tab="ledger">Cash Transactions Ledger</button>
                        <button class="sub-tab-item" data-sub-tab="booking-payments">Booking Payment Status</button>
                    </div>
                    <div class="ledger-time-filter-wrap" id="ledgerTimeFilterWrap">
                        <span class="ledger-time-filter-label">Period</span>
                        <select id="ledgerTimeFilter" class="ledger-time-select"
                            onchange="filterCashLedger(this.value)">
                            <option value="today">Today</option>
                            <option value="month" selected>This Month</option>
                            <option value="year">This Year</option>
                            <option value="all">All Time</option>
                        </select>
                    </div>
                </div>

                <!-- SUB-TAB 1: Cash Transactions Ledger -->
                <div class="sub-tab-panel active" id="sub-tab-ledger">
                    <div class="table-container ledger-table-container">
                        <table class="responsive" id="cashLedgerTable">
                            <thead>
                                <tr>
                                    <th>Transaction ID / Receipt No</th>
                                    <th>Date & Time</th>
                                    <th>Client Name</th>
                                    <th>Service Classification</th>
                                    <th>Payment Channel</th>
                                    <th style="text-align: right;">Gross Amount (₱)</th>
                                </tr>
                            </thead>
                            <tbody id="ledgerTableBody">
                                <?php if (empty($incomeRecords)): ?>
                                    <tr class="ledger-empty-row">
                                        <td colspan="6" style="text-align: center;">No cash transactions recorded.</td>
                                    </tr>
                                <?php endif; ?>
                                <?php foreach ($incomeRecords as $inc):
                                    $txnId = !empty($inc['client_booking_id']) ?
                                        ((strlen($inc['client_booking_id']) > 8) ? substr($inc['client_booking_id'], 0, 12) . '...' : 'TXN-' . str_pad($inc['client_booking_id'], 6, '0', STR_PAD_LEFT)) :
                                        'MAN-' . str_pad($inc['id'], 6, '0', STR_PAD_LEFT);
                                    $clientName = !empty($inc['client_name']) ? $inc['client_name'] : (!empty($inc['client_booking_id']) ? 'Client #' . $inc['client_booking_id'] : 'N/A (Cash Adjustment)');
                                    $txnDate = date('Y-m-d', strtotime($inc['created_at']));
                                    ?>
                                    <tr data-txn-date="<?= htmlspecialchars($txnDate) ?>">
                                        <td>
                                            <?php if (!empty($inc['receipt_url'])): ?>
                                                <a href="<?= htmlspecialchars($inc['receipt_url']) ?>" target="_blank"
                                                    style="color: var(--accent-primary); text-decoration: none; font-weight: 500;"><?= htmlspecialchars($txnId) ?></a>
                                            <?php else: ?>
                                                <?= htmlspecialchars($txnId) ?>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= htmlspecialchars(date('Y-m-d H:i:s', strtotime($inc['created_at']))) ?></td>
                                        <td><?= htmlspecialchars($clientName) ?></td>
                                        <td><?= htmlspecialchars($inc['service_type']) ?></td>
                                        <td><?= htmlspecialchars($inc['payment_method']) ?></td>
                                        <td class="income accounting-number ledger-gross-amount" style="font-weight: 600;"
                                            data-amount="<?= (float) $inc['amount'] ?>">
                                            ₱<?= number_format($inc['amount'], 2) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr class="ledger-total-row">
                                    <td colspan="5" class="ledger-total-label">TOTAL SALES:</td>
                                    <td id="ledgerTotalAmount" class="ledger-total-amount accounting-number">₱0.00</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- SUB-TAB 2: Booking Payment Status -->
                <div class="sub-tab-panel max-height-scroller" id="sub-tab-booking-payments">
                    <!-- Filters -->
                    <div class="filter-pill-container">
                        <button class="filter-pill active" onclick="filterBookings('all')">All Bookings</button>
                        <button class="filter-pill" onclick="filterBookings('remaining')">With Remaining
                            Balance</button>
                        <button class="filter-pill" onclick="filterBookings('settled')">Fully Settled</button>
                    </div>

                    <div class="table-container">
                        <table class="responsive">
                            <thead>
                                <tr>
                                    <th>Client & Package Description</th>
                                    <th>Shoot Date</th>
                                    <th style="text-align: right;">Total Contract Value (₱)</th>
                                    <th style="text-align: right;">Amount Paid (₱)</th>
                                    <th style="text-align: right;">Remaining Balance (₱)</th>
                                    <th style="text-align: center;">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="bookingsTableBody">
                                <?php if (empty($clientBookings)): ?>
                                    <tr>
                                        <td colspan="6" style="text-align: center;">No client bookings tracked.</td>
                                    </tr>
                                <?php endif; ?>
                                <?php foreach ($clientBookings as $cb):
                                    $pkgPrice = (float) ($cb['package_price'] ?? 0);
                                    $amtPaid = (float) ($cb['reservation_fee'] ?? 0);
                                    $pStatus = $cb['payment_status'] ?? 'pending';

                                    // Remaining balance computed dynamically
                                    $remBalance = ($pStatus === 'Full Payment') ? 0.00 : max(0.00, $pkgPrice - $amtPaid);
                                    $rowStatus = ($remBalance > 0) ? 'remaining' : 'settled';
                                    ?>
                                    <tr data-balance-status="<?= $rowStatus ?>">
                                        <td>
                                            <div style="font-weight: 600;"><?= htmlspecialchars($cb['client_name']) ?></div>
                                            <div style="font-size: 11px; color: #8b949e;">
                                                <?= htmlspecialchars($cb['package_name'] ?: 'Custom Package') ?>
                                            </div>
                                        </td>
                                        <td><?= htmlspecialchars($cb['shoot_date']) ?></td>
                                        <td class="accounting-number">₱<?= number_format($pkgPrice, 2) ?></td>
                                        <td class="accounting-number" style="color: var(--success);">
                                            ₱<?= number_format($amtPaid, 2) ?></td>
                                        <td class="accounting-number"
                                            style="color: <?= ($remBalance > 0) ? 'var(--error)' : 'var(--success)' ?>; font-weight: 600;">
                                            ₱<?= number_format($remBalance, 2) ?>
                                        </td>
                                        <td style="text-align: center;">
                                            <div
                                                style="display: flex; gap: 8px; justify-content: center; align-items: center;">
                                                <?php if ($remBalance <= 0): ?>
                                                    <!-- Fully settled — show View Receipt -->
                                                    <a href="/current-system/receipt/view?booking_id=<?= $cb['id'] ?>"
                                                        target="_blank" class="btn btn-outline"
                                                        style="font-size: 11px; padding: 4px 10px; text-decoration: none; color: var(--success); border-color: var(--success);">
                                                        <svg width="12" height="12" fill="currentColor" viewBox="0 0 24 24"
                                                            style="display:inline-block; vertical-align:middle; margin-right:4px;">
                                                            <path
                                                                d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z" />
                                                        </svg>
                                                        View Receipt
                                                    </a>
                                                <?php else: ?>
                                                    <?php if (!empty($cb['receipt_url'])): ?>
                                                        <a href="/current-system/receipt/view?booking_id=<?= $cb['id'] ?>"
                                                            target="_blank" class="btn btn-outline"
                                                            style="font-size: 11px; padding: 4px 8px; text-decoration: none;">View
                                                            Receipt</a>
                                                    <?php endif; ?>
                                                    <?php if ($canAccessFinance): ?>
                                                        <button type="button" class="btn"
                                                            style="font-size: 11px; padding: 4px 8px; background-color: var(--success);"
                                                            onclick="collectBalance(<?= $cb['id'] ?>, <?= $remBalance ?>, '<?= htmlspecialchars($cb['client_name'], ENT_QUOTES) ?>', '<?= htmlspecialchars($cb['package_name'] ?: 'Custom Package', ENT_QUOTES) ?>')">Collect
                                                            Balance</button>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- STATEMENTS ARCHIVE TAB -->
            <div class="tab-panel" id="statements-archive">
                <div class="section-header">
                    <h2>Statements Archive</h2>
                </div>
                <div class="glass-panel">
                    <div class="archive-search-row">
                        <input type="search" id="archiveSearchInput"
                            placeholder="Search by period, status, or comments..."
                            onkeydown="if(event.key==='Enter')loadStatementsArchive(1)">
                        <button class="btn btn-outline" onclick="loadStatementsArchive(1)">Search</button>
                    </div>
                    <div class="table-container">
                        <table class="responsive" id="statementsArchiveTable">
                            <thead>
                                <tr>
                                    <th>Reporting Period</th>
                                    <th>Generated Date</th>
                                    <th>Calculated Net Profit</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="statementsArchiveBody">
                                <tr>
                                    <td colspan="5" style="text-align:center;color:var(--text-muted);">Loading
                                        archive...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="archive-pagination">
                        <span id="archivePageInfo">Page 1</span>
                        <div style="display:flex;gap:8px;">
                            <button class="btn btn-outline" id="archivePrevBtn" onclick="changeArchivePage(-1)"
                                disabled>&larr; Prev</button>
                            <button class="btn btn-outline" id="archiveNextBtn" onclick="changeArchivePage(1)"
                                disabled>Next &rarr;</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PAYMENT CREDENTIALS TAB PANEL -->
            <div class="tab-panel" id="credentials">
                <!-- E. PAYMENT CREDENTIALS -->
                <div class="section-header <?= $canAccessFinance ? '' : 'locked' ?>">
                    <h2>💳 Payment Credentials</h2>
                    <?php if ($isOwner): ?>
                        <button class="btn" onclick="openModal('paymentCredentialModal')"
                            style="background-color: var(--accent-purple);">+ Add Payment Credential</button>
                    <?php elseif ($canAccessFinance): ?>
                        <span class="btn locked" style="background-color: #6b7280;">
                            <svg class="lock-icon" viewBox="0 0 24 24">
                                <path
                                    d="M12 17a1 1 0 0 1-1-1v-4a1 1 0 1 1 2 0v4a1 1 0 0 1-1 1zm1-11a1 1 0 1 0-2 0v1h2V6zm0-2a3 3 0 0 1 3 3v1h1a1 1 0 1 1 0 2h-1v7a3 3 0 0 1-3 3H9a3 3 0 0 1-3-3V10H5a1 1 0 0 1 0-2h1V7a3 3 0 0 1 3-3h4z" />
                            </svg>
                            Owner Only
                        </span>
                    <?php else: ?>
                        <span class="btn locked">
                            <svg class="lock-icon" viewBox="0 0 24 24">
                                <path
                                    d="M12 17a1 1 0 0 1-1-1v-4a1 1 0 1 1 2 0v4a1 1 0 0 1-1 1zm1-11a1 1 0 1 0-2 0v1h2V6zm0-2a3 3 0 0 1 3 3v1h1a1 1 0 1 1 0 2h-1v7a3 3 0 0 1-3 3H9a3 3 0 0 1-3-3V10H5a1 1 0 0 1 0-2h1V7a3 3 0 0 1 3-3h4z" />
                            </svg>
                            Access Restricted
                        </span>
                    <?php endif; ?>
                </div>
                <div class="glass-panel <?= $canAccessFinance ? '' : 'locked' ?>"
                    style="border-left: 3px solid var(--accent-purple);">
                    <div id="credentialsContainer">
                        <?php if (empty($credentials)): ?>
                            <div style="text-align: center; padding: 40px; color: #8b949e;">
                                <div style="font-size: 48px; margin-bottom: 10px;">📋</div>
                                <p>No payment credentials saved yet</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($credentials as $cred): ?>
                                <div
                                    style="background: rgba(139, 92, 246, 0.1); border: 1px solid rgba(139, 92, 246, 0.3); border-radius: 8px; padding: 15px; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center;">
                                    <div>
                                        <h4 style="margin: 0 0 5px 0; color: #a78bfa; font-size: 16px;">
                                            <?= htmlspecialchars($cred['platform_name']) ?>
                                        </h4>
                                        <?php if ($cred['platform_name'] === 'PayMongo'): ?>
                                            <p style="margin: 0; font-size: 14px; color: #e5e7eb;"><strong>Public Key:</strong>
                                                <code
                                                    style="background: #374151; padding: 2px 4px; border-radius: 3px; font-size: 12px;"><?= htmlspecialchars(substr($cred['public_key'], 0, 20)) ?>...</code>
                                            </p>
                                            <p style="margin: 0; font-size: 14px; color: #e5e7eb;"><strong>Secret Key:</strong>
                                                <code
                                                    style="background: #374151; padding: 2px 4px; border-radius: 3px; font-size: 12px;">••••••••</code>
                                            </p>
                                        <?php else: ?>
                                            <p style="margin: 0; font-size: 14px; color: #e5e7eb;"><strong>Name:</strong>
                                                <?= htmlspecialchars($cred['account_name']) ?></p>
                                            <p style="margin: 0; font-size: 14px; color: #e5e7eb;"><strong>Number/Address:</strong>
                                                <?= htmlspecialchars($cred['account_number']) ?></p>
                                            <?php if ($cred['qr_code_path']): ?>
                                                <img src="<?= htmlspecialchars($cred['qr_code_path']) ?>" alt="QR Code"
                                                    style="max-width: 60px; max-height: 60px; border-radius: 4px; margin-top: 5px;">
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($isOwner): ?>
                                        <button class="btn" style="background-color: #ef4444; padding: 6px 12px; font-size: 12px;"
                                            onclick="deleteCredential(<?= $cred['id'] ?>)">Delete</button>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div> <!-- End tab-content-container -->

    </div>

    <!-- MODALS -->
    <!-- Income Modal -->
    <div id="incomeModal" class="modal-overlay">
        <div class="modal">
            <div class="modal-header">
                <h3 style="margin: 0;">Add Income</h3>
            </div>
            <div class="modal-body">
                <form id="formIncome">
                    <div class="form-group"><label for="inc_date">Date</label><input type="date" id="inc_date"
                            name="date" required value="<?= date('Y-m-d') ?>"></div>
                    <div class="form-group"><label for="inc_client">Client / Booking ID</label><input type="text"
                            id="inc_client" name="client_booking_id"></div>
                    <div class="form-group"><label for="inc_service">Service Type</label><input type="text"
                            id="inc_service" name="service_type" required></div>
                    <div class="form-group"><label for="inc_amount">Amount (₱)</label><input type="number"
                            id="inc_amount" step="0.01" name="amount" required></div>
                    <div class="form-group">
                        <label for="inc_payment">Payment Method</label>
                        <select id="inc_payment" name="payment_method" required>
                            <option>GCash</option>
                            <option>Bank Transfer</option>
                            <option>Cash</option>
                        </select>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('incomeModal')">Cancel</button>
                <button type="submit" class="btn">Save</button>
            </div>
            </form>
        </div>
    </div>

    <!-- OPEX Modal -->
    <div id="opexModal" class="modal-overlay">
        <div class="modal">
            <div class="modal-header">
                <h3 style="margin: 0;">Add OPEX</h3>
            </div>
            <form id="formOpex">
                <div class="modal-body">
                    <div class="form-group"><label for="op_date">Date</label><input type="date" id="op_date" name="date"
                            required value="<?= date('Y-m-d') ?>"></div>
                    <div class="form-group">
                        <label for="op_cat">Expense Type</label>
                        <select id="op_cat" name="expense_category" required>
                            <option>Fixed overhead</option>
                            <option>Software & Subscriptions</option>
                            <option>Admin & Compliances</option>
                            <option>Operational</option>
                        </select>
                    </div>
                    <div class="form-group"><label for="op_desc">Description</label><input type="text" id="op_desc"
                            name="description" required></div>
                    <div class="form-group">
                        <label for="op_frequency">Frequency</label>
                        <select id="op_frequency" name="frequency" required>
                            <option value="Monthly">Monthly</option>
                            <option value="Bimonthly">Bimonthly</option>
                            <option value="Quarterly">Quarterly</option>
                            <option value="Semiannual">Semiannual</option>
                            <option value="Annual">Annual</option>
                            <option value="Biennial">Biennial</option>
                        </select>
                    </div>
                    <div class="form-group"><label for="op_amount">Amount (₱)</label><input type="number" id="op_amount"
                            step="0.01" name="amount" required></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" onclick="closeModal('opexModal')">Cancel</button>
                    <button type="submit" class="btn" style="background-color:#da3633;">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- CAPEX Modal -->
    <div id="capexModal" class="modal-overlay">
        <div class="modal">
            <div class="modal-header">
                <h3 style="margin: 0;">Add CAPEX Asset</h3>
            </div>
            <form id="formCapex">
                <div class="modal-body">
                    <div class="form-group"><label for="cap_item">Item Name</label><input type="text" id="cap_item"
                            name="item_name" required></div>
                    <div class="form-group">
                        <label for="cap_category">Category</label>
                        <select id="cap_category" name="category" required>
                            <option value="Equipment">Equipment (Cameras, lenses, continuous lights, softboxes, tripods)
                            </option>
                            <option value="Buildings and Improvements">Buildings and Improvements (Renovations, studio
                                partitions, backgrounds)</option>
                            <option value="Land / Studio Real Estate">Land / Studio Real Estate</option>
                            <option value="Intangible Assets">Intangible Assets (Software licenses, domain names,
                                intellectual property)</option>
                        </select>
                    </div>
                    <div class="form-group"><label for="cap_cost">Cost (₱)</label><input type="number" id="cap_cost"
                            step="0.01" name="cost" required></div>
                    <div class="form-group"><label for="cap_date">Purchase Date</label><input type="date" id="cap_date"
                            name="purchase_date" required value="<?= date('Y-m-d') ?>"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" onclick="closeModal('capexModal')">Cancel</button>
                    <button type="submit" class="btn" style="background-color: var(--accent-blue);">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Invest Modal -->
    <div id="investModal" class="modal-overlay">
        <div class="modal">
            <h3>Inject Capital</h3>
            <form id="formInvest">
                <div class="form-group"><label for="inv_amount">Initial Capital (₱)</label><input type="number"
                        id="inv_amount" step="0.01" name="initial_capital" required></div>
                <div class="form-group"><label for="inv_source">Source</label><input type="text" id="inv_source"
                        name="source" required placeholder="e.g. Personal Savings, Bank Loan"></div>
                <div class="form-group"><label for="inv_date">Date Added</label><input type="date" id="inv_date"
                        name="date_added" required value="<?= date('Y-m-d') ?>"></div>
                <button type="button" class="btn btn-outline" onclick="closeModal('investModal')"
                    style="width: 48%;">Cancel</button>
                <button type="submit" class="btn"
                    style="background-color:#d4af37; color:#000; width: 48%; float: right;">Save</button>
            </form>
        </div>
    </div>

    <!-- Payment Integration Modal -->
    <div id="paymentCredentialModal" class="modal-overlay">
        <div class="modal">
            <h3>Add Payment Integration</h3>
            <p style="color: #8b949e; margin-bottom: 20px;">Connect your PayMongo account to automatically accept
                payments via E-wallets, Credit Cards, and more.</p>

            <form id="formPaymentCredential">
                <div class="form-group">
                    <label for="public_key">PayMongo Public Key</label>
                    <input type="text" id="public_key" name="public_key" placeholder="pk_test_... or pk_live_..."
                        required>
                    <small style="color: #666; font-size: 12px; margin-top: 5px;">Your public key for PayMongo API
                        authentication</small>
                </div>

                <div class="form-group">
                    <label for="secret_key">PayMongo Secret Key</label>
                    <input type="password" id="secret_key" name="secret_key" placeholder="sk_test_... or sk_live_..."
                        required>
                    <small style="color: #666; font-size: 12px; margin-top: 5px;">Your secret key for PayMongo API
                        authentication</small>
                </div>

                <div
                    style="background: rgba(139, 92, 246, 0.1); border: 1px solid rgba(139, 92, 246, 0.3); border-radius: 8px; padding: 15px; margin-top: 20px;">
                    <p style="margin: 0; color: #a78bfa; font-size: 14px; font-weight: 600;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"
                            style="display: inline-block; vertical-align: middle; margin-right: 8px;">
                            <path
                                d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10 10 4.48 10-10S17.52 2 12 2zm-2 15l-5 5-5 5v3l5-5 5-5v-3zm7.5-8c.83 0 1.5.67 1.5 1.5S19.67 9.5 18.75 9.5 17.58 8.42 16.5 7.33 16.5 6.5c0-1.83.67-3.33 1.5-4.5S18.67 2 17.5 2 15.75 2 15 3.25 15 5 15 7.5 15 8.58 16.08 9.5 17.17 9.5 18.33c0 1.83-.67 3.33-1.5 4.5-.83.67-1.5 1.5-1.5zm0-15l5-5 5-5v3l-5 5 5-5v-3z" />
                        </svg>
                        Where to find your keys
                    </p>
                    <p style="margin: 8px 0 0 0; color: #e5e7eb; font-size: 13px; line-height: 1.4;">
                        You can find these keys in your PayMongo Dashboard &gt; Settings &gt; API Keys.
                    </p>
                </div>

                <button type="button" class="btn btn-outline" onclick="closeModal('paymentCredentialModal')"
                    style="width: 48%;">Cancel</button>
                <button type="submit" class="btn" style="background-color:#8b5cf6; width: 48%; float: right;">Connect
                    PayMongo</button>
            </form>
        </div>
    </div>

    <!-- Buildings & Improvements Ledger Modal -->
    <div id="buildingsAuditModal" class="modal-overlay">
        <div class="modal modal-large">
            <div class="modal-header">
                <h3 style="margin: 0; color: var(--accent-blue);">Buildings & Improvements Ledger</h3>
                <button type="button" class="close-btn" onclick="closeModal('buildingsAuditModal')"
                    style="background: none; border: none; color: var(--text-muted); font-size: 24px; cursor: pointer;">&times;</button>
            </div>
            <div class="modal-body">
                <div class="table-container" style="max-height: 50vh; overflow-y: auto;">
                    <table class="responsive">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Description</th>
                                <th style="text-align: right;">Cost</th>
                            </tr>
                        </thead>
                        <tbody id="buildingsAuditBody">
                            <!-- Populated dynamically -->
                        </tbody>
                    </table>
                </div>
                <div
                    style="display: flex; justify-content: space-between; align-items: center; margin-top: 15px; padding-top: 15px; border-top: 1px solid var(--border-color);">
                    <span style="font-weight: 600; color: var(--text-muted);">Total Asset Value:</span>
                    <span id="buildingsAuditTotal"
                        style="font-size: 18px; font-weight: 700; color: var(--success); font-family: 'Roboto Mono', monospace;">₱0.00</span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('buildingsAuditModal')">Close</button>
            </div>
        </div>
    </div>

    <!-- Studio Equipment Manifest Modal -->
    <div id="equipmentAuditModal" class="modal-overlay">
        <div class="modal modal-large">
            <div class="modal-header">
                <h3 style="margin: 0; color: var(--accent-blue);">Studio Equipment Manifest</h3>
                <button type="button" class="close-btn" onclick="closeModal('equipmentAuditModal')"
                    style="background: none; border: none; color: var(--text-muted); font-size: 24px; cursor: pointer;">&times;</button>
            </div>
            <div class="modal-body">
                <div class="table-container" style="max-height: 50vh; overflow-y: auto;">
                    <table class="responsive">
                        <thead>
                            <tr>
                                <th>Serial/ID</th>
                                <th>Gear Name & Description</th>
                                <th style="text-align: right;">Purchase Cost</th>
                            </tr>
                        </thead>
                        <tbody id="equipmentAuditBody">
                            <!-- Populated dynamically -->
                        </tbody>
                    </table>
                </div>
                <div
                    style="display: flex; justify-content: space-between; align-items: center; margin-top: 15px; padding-top: 15px; border-top: 1px solid var(--border-color);">
                    <span style="font-weight: 600; color: var(--text-muted);">Total Hard Equipment Value:</span>
                    <span id="equipmentAuditTotal"
                        style="font-size: 18px; font-weight: 700; color: var(--success); font-family: 'Roboto Mono', monospace;">₱0.00</span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('equipmentAuditModal')">Close</button>
            </div>
        </div>
    </div>

    <!-- Outstanding Accounts Receivable Modal -->
    <div id="accountsReceivableAuditModal" class="modal-overlay">
        <div class="modal modal-large">
            <div class="modal-header">
                <h3 style="margin: 0; color: var(--accent-blue);">Outstanding Accounts Receivable Accounts</h3>
                <button type="button" class="close-btn" onclick="closeModal('accountsReceivableAuditModal')"
                    style="background: none; border: none; color: var(--text-muted); font-size: 24px; cursor: pointer;">&times;</button>
            </div>
            <div class="modal-body">
                <div class="table-container" style="max-height: 50vh; overflow-y: auto;">
                    <table class="responsive">
                        <thead>
                            <tr>
                                <th>Client Name</th>
                                <th>Booked Service</th>
                                <th style="text-align: right;">Pending Balance</th>
                            </tr>
                        </thead>
                        <tbody id="accountsReceivableAuditBody">
                            <!-- Populated dynamically -->
                        </tbody>
                    </table>
                </div>
                <div
                    style="display: flex; justify-content: space-between; align-items: center; margin-top: 15px; padding-top: 15px; border-top: 1px solid var(--border-color);">
                    <span style="font-weight: 600; color: var(--text-muted);">Total Accounts Receivable Open:</span>
                    <span id="accountsReceivableAuditTotal"
                        style="font-size: 18px; font-weight: 700; color: var(--success); font-family: 'Roboto Mono', monospace;">₱0.00</span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline"
                    onclick="closeModal('accountsReceivableAuditModal')">Close</button>
            </div>
        </div>
    </div>

    <!-- Add Liability Modal -->
    <div id="liabilityModal" class="modal-overlay">
        <div class="modal">
            <div class="modal-header">
                <h3 style="margin: 0; color: var(--accent-purple);">Register Liability</h3>
                <button type="button" class="close-btn" onclick="closeModal('liabilityModal')"
                    style="background: none; border: none; color: var(--text-muted); font-size: 24px; cursor: pointer;">&times;</button>
            </div>
            <form id="formLiability">
                <input type="hidden" id="liab_category" name="category">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="liab_type">Liability Type</label>
                        <select id="liab_type" name="type" required>
                            <option value="Structural Loan">Structural Loan</option>
                            <option value="Notes Payable">Notes Payable</option>
                            <option value="Out-of-pocket Operational Debt">Out-of-pocket Operational Debt</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="liab_description">Description</label>
                        <input type="text" id="liab_description" name="description" required
                            placeholder="e.g. Studio renovation loan, supplier note">
                    </div>
                    <div class="form-group">
                        <label for="liab_amount">Amount (₱)</label>
                        <input type="number" id="liab_amount" step="0.01" name="amount" required placeholder="0.00">
                    </div>
                    <div class="form-group">
                        <label for="liab_date">Date Incurred</label>
                        <input type="date" id="liab_date" name="date_incurred" required value="<?= date('Y-m-d') ?>">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" onclick="closeModal('liabilityModal')">Cancel</button>
                    <button type="submit" class="btn" style="background-color: var(--accent-purple);">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ============================================================ -->
    <!-- Asset Actions Modal (Section A – Current Assets)            -->
    <!-- ============================================================ -->
    <div id="assetActionsModal" class="modal-overlay">
        <div class="modal">
            <div class="modal-header">
                <div>
                    <h3 style="margin: 0; color: var(--accent-primary);">＋ Asset Actions</h3>
                    <p style="margin: 4px 0 0 0; font-size: 12px; color: var(--text-muted);">A. Current Assets — select
                        an adjustment type</p>
                </div>
                <button type="button" onclick="closeModal('assetActionsModal')"
                    style="background: none; border: none; color: var(--text-muted); font-size: 24px; cursor: pointer;">&times;</button>
            </div>
            <form id="formAssetAdjustment">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="adj_type">Select Adjustment Type</label>
                        <select id="adj_type" name="type" required onchange="toggleAdjFields()">
                            <option value="">— Choose an action —</option>
                            <option value="Cash Adjustment">Cash Adjustment</option>
                            <option value="Inventory Log">Inventory Log (Consumable Supplies)</option>
                            <option value="Accounts Receivable Manual Override">Accounts Receivable Manual Override
                            </option>
                        </select>
                    </div>
                    <div id="adj_fields" style="display:none;">
                        <div class="form-group">
                            <label for="adj_description" id="adj_desc_label">Description</label>
                            <input type="text" id="adj_description" name="description" required
                                placeholder="e.g. Cash receipt from shoot">
                        </div>
                        <div class="form-group">
                            <label for="adj_amount">Amount (₱)</label>
                            <input type="number" id="adj_amount" name="amount" step="0.01" required placeholder="0.00">
                        </div>
                        <div class="form-group">
                            <label for="adj_date">Date</label>
                            <input type="date" id="adj_date" name="date" required value="<?= date('Y-m-d') ?>">
                        </div>
                    </div>
                    <div id="adj_hint"
                        style="display:none; padding: 10px; background: rgba(99,102,241,0.08); border: 1px solid rgba(99,102,241,0.3); border-radius: 6px; font-size: 12px; color: var(--text-muted); margin-top: 10px;">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline"
                        onclick="closeModal('assetActionsModal')">Cancel</button>
                    <button type="submit" class="btn" id="adj_submit_btn" style="display:none;">Save Adjustment</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ============================================================ -->
    <!-- Fixed Asset Modal (Section B – Property & Equipment)        -->
    <!-- ============================================================ -->
    <div id="fixedAssetModal" class="modal-overlay">
        <div class="modal">
            <div class="modal-header">
                <div>
                    <h3 style="margin: 0; color: var(--accent-blue);">＋ Add Fixed Asset</h3>
                    <p style="margin: 4px 0 0 0; font-size: 12px; color: var(--text-muted);">B. Property & Equipment —
                        log a fixed asset</p>
                </div>
                <button type="button" onclick="closeModal('fixedAssetModal')"
                    style="background: none; border: none; color: var(--text-muted); font-size: 24px; cursor: pointer;">&times;</button>
            </div>
            <form id="formFixedAsset">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="fixed_category">Fixed Asset Classification</label>
                        <select id="fixed_category" name="category" required>
                            <option value="Land / Studio Real Estate">Land / Studio Real Estate</option>
                            <option value="Buildings and Improvements">Buildings and Improvements</option>
                            <option value="Equipment" disabled style="color: var(--text-muted);">Equipment (Blocked -
                                pulled automatically from inventory)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="fixed_item">Item Name / Description</label>
                        <input type="text" id="fixed_item" name="item_name" required
                            placeholder="e.g. Studio renovation Phase 1">
                    </div>
                    <div class="form-group">
                        <label for="fixed_cost">Cost (₱)</label>
                        <input type="number" id="fixed_cost" name="cost" step="0.01" required placeholder="0.00">
                    </div>
                    <div class="form-group">
                        <label for="fixed_date">Purchase / Completion Date</label>
                        <input type="date" id="fixed_date" name="purchase_date" required value="<?= date('Y-m-d') ?>">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline"
                        onclick="closeModal('fixedAssetModal')">Cancel</button>
                    <button type="submit" class="btn" style="background-color: var(--accent-blue);">Save Fixed
                        Asset</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ============================================================ -->
    <!-- Other Asset Modal (Section C – Intangibles)                 -->
    <!-- ============================================================ -->
    <div id="otherAssetModal" class="modal-overlay">
        <div class="modal">
            <div class="modal-header">
                <div>
                    <h3 style="margin: 0; color: #a78bfa;">＋ Add Other Asset</h3>
                    <p style="margin: 4px 0 0 0; font-size: 12px; color: var(--text-muted);">C. Other Assets — log an
                        intangible or license asset</p>
                </div>
                <button type="button" onclick="closeModal('otherAssetModal')"
                    style="background: none; border: none; color: var(--text-muted); font-size: 24px; cursor: pointer;">&times;</button>
            </div>
            <form id="formOtherAsset">
                <input type="hidden" name="category" value="Intangible Assets">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="other_item">Asset Name</label>
                        <input type="text" id="other_item" name="item_name" required
                            placeholder="e.g. Adobe Creative Cloud License, Domain: studio.ph">
                    </div>
                    <div class="form-group">
                        <label for="other_cost">Cost / Annual Value (₱)</label>
                        <input type="number" id="other_cost" name="cost" step="0.01" required placeholder="0.00">
                    </div>
                    <div class="form-group">
                        <label for="other_date">Acquisition Date</label>
                        <input type="date" id="other_date" name="purchase_date" required value="<?= date('Y-m-d') ?>">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline"
                        onclick="closeModal('otherAssetModal')">Cancel</button>
                    <button type="submit" class="btn" style="background-color: #8b5cf6;">Save Intangible Asset</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ============================================================ -->
    <!-- Manage Liabilities Modal (Unified for A & B)                -->
    <!-- ============================================================ -->
    <div id="manageLiabilitiesModal" class="modal-overlay">
        <div class="modal">
            <div class="modal-header">
                <div>
                    <h3 style="margin: 0; color: #f87171;">＋ Manage Liabilities</h3>
                    <p style="margin: 4px 0 0 0; font-size: 12px; color: var(--text-muted);" id="manageLiabSubtitle">
                        Select a liability type to register</p>
                </div>
                <button type="button" onclick="closeModal('manageLiabilitiesModal')"
                    style="background: none; border: none; color: var(--text-muted); font-size: 24px; cursor: pointer;">&times;</button>
            </div>
            <form id="formManageLiability">
                <input type="hidden" id="mgliab_category" name="category">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="mgliab_type">Liability Type</label>
                        <select id="mgliab_type" name="type" required>
                            <option value="">— Select Type —</option>
                            <optgroup label="Current Liabilities" id="mgliab_current_group">
                                <option value="Accounts Payable">Accounts Payable</option>
                                <option value="Accrued Expenses">Accrued Expenses</option>
                                <option value="Out-of-pocket Operational Debt">Out-of-pocket Operational Debt</option>
                            </optgroup>
                            <optgroup label="Long-Term Liabilities" id="mgliab_longterm_group">
                                <option value="Structural Loan">Structural Loan</option>
                                <option value="Notes Payable">Notes Payable</option>
                            </optgroup>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="mgliab_description">Description / Reference</label>
                        <input type="text" id="mgliab_description" name="description" required
                            placeholder="e.g. Rent advance, studio mortgage installment">
                    </div>
                    <div class="form-group">
                        <label for="mgliab_amount">Amount (₱)</label>
                        <input type="number" id="mgliab_amount" name="amount" step="0.01" required placeholder="0.00">
                    </div>
                    <div class="form-group">
                        <label for="mgliab_date">Date Incurred</label>
                        <input type="date" id="mgliab_date" name="date_incurred" required value="<?= date('Y-m-d') ?>">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline"
                        onclick="closeModal('manageLiabilitiesModal')">Cancel</button>
                    <button type="submit" class="btn" style="background-color: #ef4444;">Register Liability</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Income Statement Period Picker -->
    <div id="statementPeriodModal" class="modal-overlay">
        <div class="modal" style="max-width: 480px;">
            <div class="modal-header">
                <h3 style="margin:0;">Select Reporting Period</h3>
            </div>
            <div class="modal-body">
                <div class="period-picker-options">
                    <div class="period-picker-option selected" data-period="this_month"
                        onclick="selectStatementPeriod(this)">
                        <strong>This Month</strong>
                        <small><?= date('F Y') ?> — current calendar month</small>
                    </div>
                    <div class="period-picker-option" data-period="last_month" onclick="selectStatementPeriod(this)">
                        <strong>Last Month</strong>
                        <small><?= date('F Y', strtotime('first day of last month')) ?> — prior calendar month</small>
                    </div>
                    <div class="period-picker-option" data-period="custom" onclick="selectStatementPeriod(this)">
                        <strong>Custom Date Range</strong>
                        <small>Pick start and end dates manually</small>
                    </div>
                </div>
                <div class="custom-range-fields" id="customRangeFields">
                    <div class="form-group" style="flex:1;margin:0;">
                        <label for="stmt_start">Start</label>
                        <input type="date" id="stmt_start" value="<?= date('Y-m-01') ?>">
                    </div>
                    <div class="form-group" style="flex:1;margin:0;">
                        <label for="stmt_end">End</label>
                        <input type="date" id="stmt_end" value="<?= date('Y-m-t') ?>">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline"
                    onclick="closeModal('statementPeriodModal')">Cancel</button>
                <button type="button" class="btn btn-generate-statement" onclick="generateIncomeStatement()">Generate
                    Statement</button>
            </div>
        </div>
    </div>

    <!-- Income Statement Sheet Modal -->
    <div id="incomeStatementModal" class="modal-overlay">
        <div class="modal" style="max-width: 640px;">
            <div class="modal-header">
                <div>
                    <h3 style="margin:0;">Income Statement</h3>
                    <p id="statementPeriodLabel" style="margin:4px 0 0;font-size:12px;color:var(--text-muted);"></p>
                </div>
                <button type="button" onclick="closeModal('incomeStatementModal')"
                    style="background:none;border:none;color:var(--text-muted);font-size:24px;cursor:pointer;">&times;</button>
            </div>
            <div class="modal-body statement-sheet" id="statementSheetBody"></div>
            <div class="modal-footer audit-control-panel" id="statementAuditPanel"
                style="display:none; flex-direction: column; align-items: stretch;">
                <div id="auditReviewActions" style="width: 100%;">
                    <label for="managerComments"
                        style="display:block;font-size:12px;color:var(--text-muted);margin-bottom:6px;">Owner Feedback /
                        Audit Notes</label>
                    <textarea id="managerComments"
                        placeholder="Optional notes, discrepancy descriptions, or correction requests..."></textarea>
                    <div class="audit-actions">
                        <button type="button" class="btn-approve" onclick="submitStatementReview('Approved')">Approve
                            &amp;
                            Lock Statement</button>
                        <button type="button" class="btn-reject" onclick="submitStatementReview('Rejected')">Reject /
                            Request Correction</button>
                    </div>
                </div>
                <div id="auditResolveActions"
                    style="display:none; width: 100%; text-align: right; padding-top: 10px; margin-top: 10px; border-top: 1px solid var(--border-color);">
                    <button type="button" class="btn btn-success"
                        style="background-color: var(--success); color: #fff; border: none; padding: 10px 20px; border-radius: 6px; font-weight: 600; cursor: pointer;"
                        onclick="if(currentStatement) resolveStatement(currentStatement.statement_id)">✓ Mark
                        Resolved</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const entityId = <?= $entity['id'] ?>;
        const isStudioOwner = <?= json_encode(!empty($isOwner)) ?>;
        const lockedPeriods = <?= json_encode($lockedPeriods ?? []) ?>;
        let currentStatement = null;
        let selectedPeriodType = 'this_month';
        let archivePage = 1;
        let archiveTotalPages = 1;

        // Tab Switching Logic
        document.addEventListener('DOMContentLoaded', function () {
            const tabItems = document.querySelectorAll('.tab-item');
            const tabPanels = document.querySelectorAll('.tab-panel');

            tabItems.forEach(tab => {
                tab.addEventListener('click', function () {
                    const targetTab = this.getAttribute('data-tab');

                    // Remove active class from all tabs
                    tabItems.forEach(t => t.classList.remove('active'));

                    // Add active class to clicked tab
                    this.classList.add('active');

                    // Hide all tab panels
                    tabPanels.forEach(panel => panel.classList.remove('active'));

                    // Show target tab panel
                    document.getElementById(targetTab).classList.add('active');

                    if (targetTab === 'statements-archive') {
                        loadStatementsArchive(archivePage);
                    }
                });
            });

            applyPeriodLockUI();
        });

        function openModal(id) {
            const modal = document.getElementById(id);
            if (modal) {
                modal.style.display = 'flex';
                modal.classList.add('active');
            }
        }
        function closeModal(id) {
            const modal = document.getElementById(id);
            if (modal) {
                modal.style.display = 'none';
                modal.classList.remove('active');
            }
        }

        function openCapexModal() {
            openModal('capexModal');
        }

        document.addEventListener('DOMContentLoaded', function () {
            // #region agent log
            const capexBtn = document.querySelector('button[onclick="openModal(\'capexModal\')"]');
            const logCapexLayout = (trigger) => {
                const rect = capexBtn?.getBoundingClientRect();
                const panel = document.getElementById('capex');
                const elAtCenter = rect ? document.elementFromPoint(rect.left + rect.width / 2, rect.top + rect.height / 2) : null;
                fetch('http://127.0.0.1:7607/ingest/3bb4bff9-c8e4-4f3d-a531-3d01994255ac', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-Debug-Session-Id': '8a06ca' }, body: JSON.stringify({ sessionId: '8a06ca', location: 'finance.php:capexLayout', message: 'CAPEX button layout check', data: { trigger, btnRect: rect, panelScrollW: panel?.scrollWidth, panelClientW: panel?.clientWidth, windowW: window.innerWidth, elAtCenter: elAtCenter ? { tag: elAtCenter.tagName, class: elAtCenter.className } : null, btnOffScreen: rect ? rect.right > window.innerWidth : null }, timestamp: Date.now(), hypothesisId: 'A,B,C', runId: 'post-fix' }) }).catch(() => { });
            };
            if (capexBtn) {
                capexBtn.addEventListener('click', () => logCapexLayout('click'));
            }
            document.querySelector('[data-tab="capex"]')?.addEventListener('click', () => setTimeout(() => logCapexLayout('tab-switch'), 50));
            window.addEventListener('resize', () => logCapexLayout('resize'));
            // #endregion
        });

        function togglePlatformFields() {
            const platform = document.getElementById('platform_name').value;
            const bankFields = document.getElementById('bankFields');
            const ewalletFields = document.getElementById('ewalletFields');

            if (platform === 'E-Wallet') {
                bankFields.style.display = 'none';
                ewalletFields.style.display = 'block';
            } else {
                bankFields.style.display = 'block';
                ewalletFields.style.display = 'none';
            }
        }

        async function handleFormSubmit(formId, endpoint) {
            document.getElementById(formId).addEventListener('submit', async (e) => {
                e.preventDefault();
                const formData = new FormData(e.target);
                formData.append('entity_id', entityId);

                const txnDate = formData.get('date');
                if ((formId === 'formIncome' || formId === 'formOpex') && isDateLocked(txnDate)) {
                    alert('This business period has been locked and approved by the Studio Owner.');
                    return;
                }

                const res = await fetch(endpoint, {
                    method: 'POST',
                    body: new URLSearchParams(formData)
                });

                const result = await res.json();
                if (result.status === 'success') {
                    window.location.reload();
                } else {
                    alert(result.message || 'Error saving entry.');
                }
            });
        }

        handleFormSubmit('formIncome', '/current-system/api/studio/finance/income');
        handleFormSubmit('formOpex', '/current-system/api/studio/finance/opex');
        handleFormSubmit('formCapex', '/current-system/api/studio/finance/capex');
        handleFormSubmit('formInvest', '/current-system/api/studio/finance/investment');
        handleFormSubmit('formLiability', '/current-system/api/studio/finance/liability');

        // Legacy helpers (kept for backward compat with any other triggers)
        function openAdjustCash() { openAssetActionsModal('Cash Adjustment'); }
        function openLogConstruction() { openFixedAssetModal('Buildings and Improvements'); }
        function openLogIntangible() { openOtherAssetModal(); }
        function openAddLiability(type, category) {
            openModal('liabilityModal');
            document.getElementById('liab_type').value = type;
            document.getElementById('liab_category').value = category;
        }

        // ============================================================
        // Section A – Asset Actions Modal
        // ============================================================
        function openAssetActionsModal(preselect) {
            openModal('assetActionsModal');
            document.getElementById('formAssetAdjustment').reset();
            document.getElementById('adj_fields').style.display = 'none';
            document.getElementById('adj_hint').style.display = 'none';
            document.getElementById('adj_submit_btn').style.display = 'none';
            if (preselect) {
                document.getElementById('adj_type').value = preselect;
                toggleAdjFields();
            }
        }

        function toggleAdjFields() {
            const type = document.getElementById('adj_type').value;
            const fields = document.getElementById('adj_fields');
            const hint = document.getElementById('adj_hint');
            const submitBtn = document.getElementById('adj_submit_btn');
            const descLabel = document.getElementById('adj_desc_label');
            const descInput = document.getElementById('adj_description');

            if (!type) {
                fields.style.display = 'none';
                hint.style.display = 'none';
                submitBtn.style.display = 'none';
                return;
            }

            fields.style.display = 'block';
            hint.style.display = 'block';
            submitBtn.style.display = 'inline-block';

            if (type === 'Cash Adjustment') {
                descLabel.textContent = 'Description / Source';
                descInput.placeholder = 'e.g. Additional cash deposit from owner';
                hint.textContent = 'ℹ️ Records a positive cash entry in the Income ledger, increasing Cash and Cash Equivalents on the Balance Sheet.';
            } else if (type === 'Inventory Log') {
                descLabel.textContent = 'Item Name (consumable supply)';
                descInput.placeholder = 'e.g. Cleaning supplies, memory cards (bulk)';
                hint.textContent = 'ℹ️ Adds a consumable inventory entry to the Studio Inventory under Storage & Power. Increases the Inventory line on the Balance Sheet.';
            } else if (type === 'Accounts Receivable Manual Override') {
                descLabel.textContent = 'Client Name';
                descInput.placeholder = 'e.g. Juan dela Cruz (shoot TBD)';
                hint.textContent = 'ℹ️ Creates a pending booking record representing an outstanding amount owed by a client, increasing Accounts Receivable on the Balance Sheet.';
            }
        }

        handleFormSubmit('formAssetAdjustment', '/current-system/api/studio/finance/asset-adjustment');

        function openFixedAssetModal(preselect) {
            openModal('fixedAssetModal');
            document.getElementById('formFixedAsset').reset();
            if (preselect) {
                document.getElementById('fixed_category').value = preselect;
            }
        }

        handleFormSubmit('formFixedAsset', '/current-system/api/studio/finance/capex');

        // ============================================================
        // Section C – Other Asset Modal (Intangibles)
        // ============================================================
        function openOtherAssetModal() {
            openModal('otherAssetModal');
            document.getElementById('formOtherAsset').reset();
        }

        handleFormSubmit('formOtherAsset', '/current-system/api/studio/finance/capex');

        // ============================================================
        // Liabilities – Unified Manage Liabilities Modal
        // ============================================================
        function openManageLiabilities(section) {
            openModal('manageLiabilitiesModal');
            document.getElementById('formManageLiability').reset();
            const subtitle = document.getElementById('manageLiabSubtitle');
            const currentGroup = document.getElementById('mgliab_current_group');
            const longtermGroup = document.getElementById('mgliab_longterm_group');

            if (section === 'current') {
                subtitle.textContent = 'A. Current Liabilities — register an entry';
                document.getElementById('mgliab_category').value = 'Current Liabilities';
                currentGroup.style.display = '';
                longtermGroup.style.display = 'none';
                // Pre-select first current option
                document.getElementById('mgliab_type').value = 'Accounts Payable';
            } else {
                subtitle.textContent = 'B. Long-Term Liabilities — register an entry';
                document.getElementById('mgliab_category').value = 'Long-Term Liabilities';
                currentGroup.style.display = 'none';
                longtermGroup.style.display = '';
                document.getElementById('mgliab_type').value = 'Structural Loan';
            }
        }

        handleFormSubmit('formManageLiability', '/current-system/api/studio/finance/liability');

        async function openAuditModal(rowType) {
            let endpoint = '';
            let modalId = '';
            let bodyId = '';
            let totalId = '';

            if (rowType === 'buildings-improvements') {
                endpoint = '/current-system/api/studio/finance/audit/buildings-improvements';
                modalId = 'buildingsAuditModal';
                bodyId = 'buildingsAuditBody';
                totalId = 'buildingsAuditTotal';
            } else if (rowType === 'equipment') {
                endpoint = '/current-system/api/studio/finance/audit/equipment';
                modalId = 'equipmentAuditModal';
                bodyId = 'equipmentAuditBody';
                totalId = 'equipmentAuditTotal';
            } else if (rowType === 'accounts-receivable') {
                endpoint = '/current-system/api/studio/finance/audit/accounts-receivable';
                modalId = 'accountsReceivableAuditModal';
                bodyId = 'accountsReceivableAuditBody';
                totalId = 'accountsReceivableAuditTotal';
            }

            if (!endpoint) return;

            const tbody = document.getElementById(bodyId);
            tbody.innerHTML = '<tr><td colspan="3" style="text-align: center;">Loading breakdown...</td></tr>';
            openModal(modalId);

            try {
                const res = await fetch(`${endpoint}?entity_id=${entityId}`);
                const result = await res.json();

                if (result.status === 'success') {
                    tbody.innerHTML = '';
                    if (result.data.length === 0) {
                        tbody.innerHTML = `<tr><td colspan="3" style="text-align: center; color: var(--text-muted);">No entries recorded.</td></tr>`;
                    } else {
                        result.data.forEach(row => {
                            const tr = document.createElement('tr');
                            if (rowType === 'buildings-improvements') {
                                tr.innerHTML = `
                                    <td>${row.date}</td>
                                    <td>${row.description}</td>
                                    <td class="accounting-number" style="text-align: right;">₱${parseFloat(row.cost).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</td>
                                `;
                            } else if (rowType === 'equipment') {
                                tr.innerHTML = `
                                    <td>${row.serial || '-'}</td>
                                    <td>${row.name}</td>
                                    <td class="accounting-number" style="text-align: right;">₱${parseFloat(row.cost).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</td>
                                `;
                            } else if (rowType === 'accounts-receivable') {
                                tr.innerHTML = `
                                    <td>${row.client_name}</td>
                                    <td>${row.service}</td>
                                    <td class="accounting-number" style="text-align: right;">₱${parseFloat(row.balance).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</td>
                                `;
                            }
                            tbody.appendChild(tr);
                        });
                    }
                    const totalVal = parseFloat(result.total || 0);
                    document.getElementById(totalId).textContent = '₱' + totalVal.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                } else {
                    tbody.innerHTML = `<tr><td colspan="3" style="text-align: center; color: var(--error);">${result.message || 'Error loading data.'}</td></tr>`;
                }
            } catch (err) {
                tbody.innerHTML = `<tr><td colspan="3" style="text-align: center; color: var(--error);">Network error. Please try again.</td></tr>`;
            }
        }

        // Handle Payment Credential Form
        document.getElementById('formPaymentCredential').addEventListener('submit', async (e) => {
            e.preventDefault();

            const formData = new FormData(e.target);

            try {
                const response = await fetch('/current-system/api/studio/payment-credential/save', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.status === 'success') {
                    showToast('Payment credential saved successfully', 'success');
                    closeModal('paymentCredentialModal');
                    e.target.reset();
                    // Reload page to show new credential
                    setTimeout(() => window.location.reload(), 1500);
                } else {
                    showToast(result.message || 'Failed to save credential', 'error');
                }
            } catch (error) {
                showToast('Network error. Please try again.', 'error');
            }
        });

        async function deleteCredential(credentialId) {
            if (!confirm('Are you sure you want to delete this payment credential?')) {
                return;
            }

            const formData = new FormData();
            formData.append('credential_id', credentialId);

            try {
                const response = await fetch('/current-system/api/studio/payment-credential/delete', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.status === 'success') {
                    showToast('Payment credential deleted successfully', 'success');
                    setTimeout(() => window.location.reload(), 1500);
                } else {
                    showToast(result.message || 'Failed to delete credential', 'error');
                }
            } catch (error) {
                showToast('Network error. Please try again.', 'error');
            }
        }

        function showToast(message, type = 'success') {
            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            toast.textContent = message;
            toast.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 15px 25px;
                border-radius: 8px;
                color: #ffffff;
                font-weight: 500;
                z-index: 1000;
                animation: slideIn 0.3s ease-out;
                background: ${type === 'success' ? '#10b981' : '#ef4444'};
            `;
            document.body.appendChild(toast);

            setTimeout(() => {
                toast.remove();
            }, 3000);
        }

        // Strategy Tool Logic — synced to OPEX module + monthly depreciation estimate
        const monthlyOpex = <?= json_encode($currentMonthOpex) ?>;
        const monthlyDepreciationEstimate = <?= json_encode($monthlyDepreciationEstimate) ?>;

        function calculateBreakEven() {
            const price = parseFloat(document.getElementById('sim_price').value);
            const targetEl = document.getElementById('sim_result');

            if (!price || price <= 0) {
                targetEl.textContent = '0';
                return;
            }

            const totalMonthlyCost = monthlyOpex + monthlyDepreciationEstimate;
            const required = Math.ceil(totalMonthlyCost / price);
            targetEl.textContent = required;
        }

        async function updateCapexRecovery() {
            const recoveryInput = document.getElementById('global_recovery').value;
            const res = await fetch('/current-system/api/studio/finance/capex/recovery', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({
                    entity_id: entityId,
                    recovery_period: recoveryInput
                })
            });
            const result = await res.json();
            if (result.status === 'success') {
                window.location.reload();
            } else {
                alert(result.message);
            }
        }

        async function generateReceipt(bookingId) {
            if (!confirm('Generate receipt for this booking?')) return;

            try {
                const res = await fetch('/current-system/api/studio/finance/booking/receipt/generate', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({ booking_id: bookingId })
                });
                const result = await res.json();
                if (result.status === 'success') {
                    showToast('Receipt generated successfully!');
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    showToast(result.message || 'Error generating receipt.', 'error');
                }
            } catch (e) {
                showToast('Network error.', 'error');
            }
        }

        // Accordion Row Interactivity
        function toggleAccordion(rowId, headerEl) {
            const row = document.getElementById(rowId);
            const icon = headerEl.querySelector('.accordion-icon');
            if (row.style.display === 'none') {
                row.style.display = '';
                if (icon) icon.textContent = '▼';
            } else {
                row.style.display = 'none';
                if (icon) icon.textContent = '▶';
            }
        }

        let activeEditRow = null;

        function startInlineEdit(btn) {
            const tr = btn.closest('tr');
            if (activeEditRow && activeEditRow !== tr) {
                cancelInlineEdit(activeEditRow);
            }
            activeEditRow = tr;

            const nameTd = tr.querySelector('.editable-name');
            const balanceTd = tr.querySelector('.editable-balance');
            const actionTd = tr.querySelector('td:last-child');

            const currentName = nameTd.textContent.trim();
            const currentBalance = balanceTd.getAttribute('data-raw-val');

            nameTd.innerHTML = `<input type="text" class="edit-input-name" value="${escapeHtmlAttr(currentName)}" style="width: 100%; padding: 4px; background: var(--bg-secondary); border: 1px solid var(--border-color); color: var(--text-primary); border-radius: 4px;">`;
            balanceTd.innerHTML = `<input type="number" step="0.01" class="edit-input-balance" value="${currentBalance}" style="width: 100px; padding: 4px; background: var(--bg-secondary); border: 1px solid var(--border-color); color: var(--text-primary); border-radius: 4px; text-align: right;">`;

            actionTd.innerHTML = `
                <button type="button" class="btn-save" onclick="saveInlineEdit(this)" style="background:none; border:none; color:var(--success); cursor:pointer; padding:2px 5px;" title="Save">✔️</button>
                <button type="button" class="btn-cancel" onclick="cancelInlineEdit(this)" style="background:none; border:none; color:var(--error); cursor:pointer; padding:2px 5px;" title="Cancel">❌</button>
            `;
        }

        function cancelInlineEdit(btnOrTr) {
            const tr = btnOrTr instanceof HTMLElement && btnOrTr.tagName === 'TR' ? btnOrTr : btnOrTr.closest('tr');
            if (!tr) return;

            const nameTd = tr.querySelector('.editable-name');
            const balanceTd = tr.querySelector('.editable-balance');
            const actionTd = tr.querySelector('td:last-child');

            const nameInput = nameTd.querySelector('input');
            const balanceInput = balanceTd.querySelector('input');

            const originalName = nameInput ? nameInput.defaultValue : '';
            const originalBalance = balanceInput ? parseFloat(balanceInput.defaultValue) || 0 : 0;

            nameTd.textContent = originalName;
            balanceTd.textContent = '₱' + originalBalance.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            balanceTd.setAttribute('data-raw-val', originalBalance);

            actionTd.innerHTML = `
                <button type="button" class="btn-inline-edit" onclick="startInlineEdit(this)" style="background: none; border: none; color: var(--text-muted); cursor: pointer; padding: 2px 5px;" title="Edit">✏️</button>
            `;

            if (activeEditRow === tr) {
                activeEditRow = null;
            }
        }

        async function saveInlineEdit(btn) {
            const tr = btn.closest('tr');
            const id = tr.getAttribute('data-item-id');
            const type = tr.getAttribute('data-item-type');

            const nameInput = tr.querySelector('.edit-input-name');
            const balanceInput = tr.querySelector('.edit-input-balance');

            const newName = nameInput.value.trim();
            const newBalance = parseFloat(balanceInput.value) || 0;

            if (!newName) {
                alert('Name is required.');
                return;
            }

            try {
                const res = await fetch('/current-system/api/studio/finance/balance-sheet/update', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({
                        entity_id: entityId,
                        type: type,
                        id: id,
                        name: newName,
                        balance: newBalance
                    })
                });

                const result = await res.json();
                if (result.status === 'success') {
                    showToast('Balance sheet updated successfully!');
                    activeEditRow = null;
                    updateBalanceSheetDOM(result.balanceSheet);
                } else {
                    alert(result.message || 'Error updating item.');
                }
            } catch (err) {
                alert('Network error updating balance sheet item.');
            }
        }

        function escapeHtmlAttr(str) {
            return str.replace(/"/g, '&quot;').replace(/'/g, '&#39;');
        }

        function updateBalanceSheetDOM(bs) {
            const fmt = (val) => '₱' + parseFloat(val || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            const fmtNeg = (val) => '(₱' + parseFloat(val || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ')';

            // Assets
            document.getElementById('val-cash-and-equivalents').textContent = fmt(bs.assets.current_assets.cash_and_equivalents);
            document.getElementById('val-accounts-receivable').textContent = fmt(bs.assets.current_assets.accounts_receivable);
            document.getElementById('val-inventory').textContent = fmt(bs.assets.current_assets.inventory);
            document.getElementById('val-total-current-assets').textContent = fmt(bs.assets.current_assets.total_current_assets);

            document.getElementById('val-land-real-estate').textContent = fmt(bs.assets.property_equipment.land_real_estate);
            document.getElementById('val-buildings-improvements').textContent = fmt(bs.assets.property_equipment.buildings_improvements);
            document.getElementById('val-equipment').textContent = fmt(bs.assets.property_equipment.equipment);
            document.getElementById('val-total-property-equipment-cost').textContent = fmt(bs.assets.property_equipment.total_at_cost);
            document.getElementById('val-accumulated-depreciation').textContent = fmtNeg(bs.assets.property_equipment.accumulated_depreciation);
            document.getElementById('val-net-property-equipment').textContent = fmt(bs.assets.property_equipment.net_property_equipment);

            document.getElementById('val-intangible-assets').textContent = fmt(bs.assets.other_assets.intangible_assets);
            document.getElementById('val-total-other-assets').textContent = fmt(bs.assets.other_assets.total_other_assets);
            document.getElementById('val-total-assets').textContent = fmt(bs.assets.total_assets);

            // Liabilities & Equity
            document.getElementById('val-accounts-payable').textContent = fmt(bs.liabilities_equity.current_liabilities.accounts_payable);
            document.getElementById('val-accrued-expenses').textContent = fmt(bs.liabilities_equity.current_liabilities.accrued_expenses);
            document.getElementById('val-deferred-revenue').textContent = fmt(bs.liabilities_equity.current_liabilities.deferred_revenue);
            document.getElementById('val-out-of-pocket-debt').textContent = fmt(bs.liabilities_equity.current_liabilities.out_of_pocket_debt);
            document.getElementById('val-total-current-liabilities').textContent = fmt(bs.liabilities_equity.current_liabilities.total_current_liabilities);

            document.getElementById('val-structural-loans').textContent = fmt(bs.liabilities_equity.long_term_liabilities.structural_loans);
            document.getElementById('val-notes-payable').textContent = fmt(bs.liabilities_equity.long_term_liabilities.notes_payable);
            document.getElementById('val-total-long-term-liabilities').textContent = fmt(bs.liabilities_equity.long_term_liabilities.total_long_term_liabilities);

            document.getElementById('val-paid-in-capital').textContent = fmt(bs.liabilities_equity.shareholders_equity.paid_in_capital);
            document.getElementById('val-retained-earnings').textContent = fmt(bs.liabilities_equity.shareholders_equity.retained_earnings);
            document.getElementById('val-total-shareholders-equity').textContent = fmt(bs.liabilities_equity.shareholders_equity.total_shareholders_equity);
            document.getElementById('val-total-liabilities-equity').textContent = fmt(bs.liabilities_equity.total_liabilities_equity);

            // Validation status
            const valStatus = document.getElementById('val-equation-status');
            const isBalanced = bs.validation.assets_equal_liabilities_equity;
            valStatus.textContent = isBalanced ? '✓ BALANCED' : '✗ UNBALANCED';
            valStatus.style.color = isBalanced ? 'var(--success)' : 'var(--error)';

            const diffContainer = document.getElementById('val-difference-container');
            if (diffContainer) {
                if (isBalanced) {
                    diffContainer.style.display = 'none';
                } else {
                    diffContainer.style.display = '';
                    document.getElementById('val-difference').textContent = fmt(Math.abs(bs.validation.difference));
                }
            }

            updateNestedTableRows('cash', bs.assets.current_assets.cash_and_equivalents_details);
            updateNestedTableRows('ar', bs.assets.current_assets.accounts_receivable_details);
            updateNestedTableRows('inventory', bs.assets.current_assets.inventory_details);
            updateNestedTableRows('land', bs.assets.property_equipment.land_real_estate_details);
            updateNestedTableRows('buildings', bs.assets.property_equipment.buildings_improvements_details);
            updateNestedTableRows('equipment_capex', bs.assets.property_equipment.equipment_capex_details);
            updateNestedTableRows('inventory', bs.assets.property_equipment.equipment_inventory_details);
            updateNestedTableRows('intangible', bs.assets.other_assets.intangible_assets_details);

            updateNestedTableRows('batch_order', bs.liabilities_equity.current_liabilities.accounts_payable_details.filter(x => x.row_type === 'batch_order'));
            updateNestedTableRows('liability', bs.liabilities_equity.current_liabilities.accounts_payable_details.filter(x => x.row_type === 'liability'));
            updateNestedTableRows('opex', bs.liabilities_equity.current_liabilities.accrued_expenses_details.filter(x => x.row_type === 'opex'));
            updateNestedTableRows('liability', bs.liabilities_equity.current_liabilities.accrued_expenses_details.filter(x => x.row_type === 'liability'));
            updateNestedTableRows('deferred_revenue', bs.liabilities_equity.current_liabilities.deferred_revenue_details);
            updateNestedTableRows('liability', bs.liabilities_equity.current_liabilities.out_of_pocket_debt_details);
            updateNestedTableRows('liability', bs.liabilities_equity.long_term_liabilities.structural_loans_details);
            updateNestedTableRows('liability', bs.liabilities_equity.long_term_liabilities.notes_payable_details);

            updateNestedTableRows('investment', bs.liabilities_equity.shareholders_equity.paid_in_capital_details);
        }

        function updateNestedTableRows(type, items) {
            items.forEach(item => {
                const tr = document.querySelector(`tr[data-item-type="${type}"][data-item-id="${item.id}"]`);
                if (tr) {
                    const nameTd = tr.querySelector('.editable-name');
                    const balanceTd = tr.querySelector('.editable-balance');

                    if (!tr.querySelector('input')) {
                        if (type === 'ar') {
                            nameTd.textContent = `${item.client_name} (${item.service})`;
                        } else {
                            nameTd.textContent = item.name;
                        }
                        balanceTd.textContent = '₱' + parseFloat(item.balance || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                        balanceTd.setAttribute('data-raw-val', item.balance);
                    } else {
                        const nameInput = nameTd.querySelector('input');
                        const balanceInput = balanceTd.querySelector('input');
                        if (nameInput) {
                            if (type === 'ar') {
                                nameInput.defaultValue = `${item.client_name} (${item.service})`;
                            } else {
                                nameInput.defaultValue = item.name;
                            }
                        }
                        if (balanceInput) {
                            balanceInput.defaultValue = item.balance;
                        }
                    }
                }
            });
        }

        // OPEX View Mode switcher & totals calculation
        let opexViewMode = 'all';

        function setOpexViewMode(mode) {
            opexViewMode = mode;

            const btnAll = document.getElementById('btnOpexViewAll');
            const btnMonth = document.getElementById('btnOpexViewMonth');

            if (mode === 'all') {
                btnAll.style.background = 'var(--accent-primary)';
                btnAll.style.color = '#fff';
                btnMonth.style.background = 'transparent';
                btnMonth.style.color = 'var(--text-muted)';
            } else {
                btnMonth.style.background = 'var(--accent-primary)';
                btnMonth.style.color = '#fff';
                btnAll.style.background = 'transparent';
                btnAll.style.color = 'var(--text-muted)';
            }

            runOpexFilterAndTotals();
        }

        function runOpexFilterAndTotals() {
            const currentMonthNumber = <?= (int) date('m') ?>;
            const currentYearNumber = <?= (int) date('Y') ?>;

            // Filter Recurring table
            const recRows = document.querySelectorAll('#opexRecurringTableBody tr[data-frequency]');
            let recTotal = 0;

            recRows.forEach(row => {
                if (opexViewMode === 'all') {
                    row.style.display = '';
                    recTotal += parseFloat(row.getAttribute('data-amount')) || 0;
                } else {
                    const freq = row.getAttribute('data-frequency');
                    let active = false;
                    if (freq === 'Monthly') {
                        active = true;
                    } else if (freq === 'Bimonthly') {
                        active = (currentMonthNumber % 2 === 0);
                    } else if (freq === 'Quarterly') {
                        active = [3, 6, 9, 12].includes(currentMonthNumber);
                    } else if (freq === 'Semiannual') {
                        active = [6, 12].includes(currentMonthNumber);
                    } else if (freq === 'Annual') {
                        active = (currentMonthNumber === 12);
                    } else if (freq === 'Biennial') {
                        active = (currentMonthNumber === 12 && currentYearNumber % 2 === 0);
                    }

                    if (active) {
                        row.style.display = '';
                        recTotal += parseFloat(row.getAttribute('data-amount')) || 0;
                    } else {
                        row.style.display = 'none';
                    }
                }
            });

            const recTotalEl = document.getElementById('opexRecurringTotal');
            if (recTotalEl) {
                const formattedRecTotal = Math.abs(recTotal).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                recTotalEl.innerHTML = (recTotal < 0 ? '-' : '') + `₱` + formattedRecTotal;
            }

            // Filter Incidentals table
            const incRows = document.querySelectorAll('#opexIncidentalsTableBody tr[data-date]');
            let incTotal = 0;

            incRows.forEach(row => {
                if (opexViewMode === 'all') {
                    row.style.display = '';
                    incTotal += parseFloat(row.getAttribute('data-amount')) || 0;
                } else {
                    const rowDateStr = row.getAttribute('data-date');
                    const rowDate = new Date(rowDateStr);
                    const rowYear = rowDate.getFullYear();
                    const rowMonth = rowDate.getMonth() + 1;

                    if (rowYear === currentYearNumber && rowMonth === currentMonthNumber) {
                        row.style.display = '';
                        incTotal += parseFloat(row.getAttribute('data-amount')) || 0;
                    } else {
                        row.style.display = 'none';
                    }
                }
            });

            const incTotalEl = document.getElementById('opexIncidentalsTotal');
            if (incTotalEl) {
                const formattedIncTotal = Math.abs(incTotal).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                incTotalEl.innerHTML = (incTotal < 0 ? '-' : '') + `₱` + formattedIncTotal;
            }
        }

        function adaptOpexModalFields(activeSubTab) {
            const opCatSelect = document.getElementById('op_cat');
            const opFrequencySelect = document.getElementById('op_frequency');
            const opFreqFormGroup = opFrequencySelect.closest('.form-group');

            if (activeSubTab === 'recurring') {
                opCatSelect.innerHTML = `
                    <option>Fixed overhead</option>
                    <option>Software & Subscriptions</option>
                    <option>Admin & Compliances</option>
                    <option>Operational</option>
                `;
                opFreqFormGroup.style.display = 'block';
                opFrequencySelect.value = 'Monthly';
            } else {
                opCatSelect.innerHTML = `
                    <option>Incidental / Petty Cash</option>
                    <option>Maintenance & Contingency</option>
                `;
                opFreqFormGroup.style.display = 'none';
                if (![...opFrequencySelect.options].some(o => o.value === 'As Needed')) {
                    const opt = document.createElement('option');
                    opt.value = 'As Needed';
                    opt.textContent = 'As Needed';
                    opFrequencySelect.appendChild(opt);
                }
                opFrequencySelect.value = 'As Needed';
            }
        }

        // Nested sub-tab switching logic
        document.addEventListener('DOMContentLoaded', function () {
            // General sub-tabs
            document.querySelectorAll('.sub-tab-item[data-sub-tab]').forEach(btn => {
                btn.addEventListener('click', function () {
                    const targetSubTab = this.getAttribute('data-sub-tab');

                    document.querySelectorAll('.sub-tab-item[data-sub-tab]').forEach(b => b.classList.remove('active'));
                    this.classList.add('active');

                    document.querySelectorAll('.sub-tab-panel').forEach(p => p.classList.remove('active'));
                    const panel = document.getElementById('sub-tab-' + targetSubTab);
                    if (panel) {
                        panel.classList.add('active');
                    }

                    const addIncBtn = document.getElementById('addIncomeBtn');
                    if (addIncBtn) {
                        if (targetSubTab === 'ledger') {
                            addIncBtn.style.display = '';
                        } else {
                            addIncBtn.style.display = 'none';
                        }
                    }

                    const ledgerFilterWrap = document.getElementById('ledgerTimeFilterWrap');
                    if (ledgerFilterWrap) {
                        ledgerFilterWrap.style.display = (targetSubTab === 'ledger') ? '' : 'none';
                    }
                });
            });

            // OPEX specific sub-tabs
            document.querySelectorAll('[data-opex-sub-tab]').forEach(btn => {
                btn.addEventListener('click', function () {
                    const targetSubTab = this.getAttribute('data-opex-sub-tab');

                    document.querySelectorAll('[data-opex-sub-tab]').forEach(b => b.classList.remove('active'));
                    this.classList.add('active');

                    document.querySelectorAll('.opex-sub-tab-panel').forEach(p => {
                        p.classList.remove('active');
                        p.style.display = 'none';
                    });
                    const panel = document.getElementById('opex-sub-tab-' + targetSubTab);
                    if (panel) {
                        panel.classList.add('active');
                        panel.style.display = 'block';
                    }

                    adaptOpexModalFields(targetSubTab);
                });
            });

            const ledgerFilter = document.getElementById('ledgerTimeFilter');
            if (ledgerFilter) {
                filterCashLedger(ledgerFilter.value);
            }

            // Initialize OPEX totals on page load
            runOpexFilterAndTotals();
        });

        function getLocalDateStr(dateObj) {
            const y = dateObj.getFullYear();
            const m = String(dateObj.getMonth() + 1).padStart(2, '0');
            const d = String(dateObj.getDate()).padStart(2, '0');
            return `${y}-${m}-${d}`;
        }

        function parseLedgerAmount(raw) {
            return parseFloat(String(raw).replace(/[₱,\s]/g, '')) || 0;
        }

        function formatLedgerCurrency(amount) {
            return '₱' + amount.toLocaleString('en-PH', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        function filterCashLedger(period) {
            const today = new Date();
            const todayStr = getLocalDateStr(today);
            const year = String(today.getFullYear());
            const yearMonth = `${year}-${String(today.getMonth() + 1).padStart(2, '0')}`;

            const rows = document.querySelectorAll('#ledgerTableBody tr[data-txn-date]');
            rows.forEach(row => {
                const txnDate = row.getAttribute('data-txn-date') || '';
                let visible = true;

                if (period === 'today') {
                    visible = txnDate === todayStr;
                } else if (period === 'month') {
                    visible = txnDate.startsWith(yearMonth);
                } else if (period === 'year') {
                    visible = txnDate.startsWith(year);
                }

                row.style.display = visible ? '' : 'none';
            });

            recalculateLedgerTotal();
        }

        function recalculateLedgerTotal() {
            const rows = document.querySelectorAll('#ledgerTableBody tr[data-txn-date]');
            let total = 0;

            rows.forEach(row => {
                if (row.style.display === 'none') return;
                const amountCell = row.querySelector('.ledger-gross-amount');
                if (!amountCell) return;

                const dataAmount = amountCell.getAttribute('data-amount');
                total += dataAmount !== null
                    ? parseFloat(dataAmount) || 0
                    : parseLedgerAmount(amountCell.textContent);
            });

            const totalEl = document.getElementById('ledgerTotalAmount');
            if (totalEl) {
                totalEl.textContent = formatLedgerCurrency(total);
            }
        }

        // Filter bookings in Sub-Tab 2
        function filterBookings(filter) {
            const container = document.querySelector('.filter-pill-container');
            if (container) {
                container.querySelectorAll('.filter-pill').forEach(p => p.classList.remove('active'));
            }
            if (window.event && window.event.target) {
                window.event.target.classList.add('active');
            }

            const rows = document.querySelectorAll('#bookingsTableBody tr');
            rows.forEach(row => {
                const status = row.getAttribute('data-balance-status');
                if (filter === 'all') {
                    row.style.display = '';
                } else if (filter === 'remaining') {
                    row.style.display = (status === 'remaining') ? '' : 'none';
                } else if (filter === 'settled') {
                    row.style.display = (status === 'settled') ? '' : 'none';
                }
            });
        }

        // Collect balance AJAX request
        async function collectBalance(bookingId, amount, clientName, packageName) {
            if (!confirm(`Collect remaining balance of ₱${amount.toLocaleString(undefined, { minimumFractionDigits: 2 })} from ${clientName} for ${packageName}?`)) {
                return;
            }

            try {
                const res = await fetch('/current-system/api/studio/finance/booking/collect-balance', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({
                        entity_id: entityId,
                        booking_id: bookingId,
                        amount: amount,
                        client_name: clientName,
                        package_name: packageName
                    })
                });
                const result = await res.json();
                if (result.status === 'success') {
                    showToast('Balance collected successfully!', 'success');
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    showToast(result.message || 'Error collecting balance.', 'error');
                }
            } catch (e) {
                showToast('Network error while collecting balance.', 'error');
            }
        }

        function formatCurrency(amount) {
            return '₱' + parseFloat(amount || 0).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        function formatExpense(amount) {
            const val = parseFloat(amount || 0);
            const formatted = Math.abs(val).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            return (val < 0 ? '-' : '') + '₱' + formatted;
        }

        function isDateLocked(dateStr) {
            if (!dateStr || !lockedPeriods.length) return false;
            const d = new Date(dateStr + 'T00:00:00');
            return lockedPeriods.some(p => {
                const start = new Date(p.period_start + 'T00:00:00');
                const end = new Date(p.period_end + 'T23:59:59');
                return d >= start && d <= end;
            });
        }

        function applyPeriodLockUI() {
            // Period lock enforcement is handled per transaction date on form submit and via API guards.
        }

        function openStatementPeriodPicker() {
            selectedPeriodType = 'this_month';
            document.querySelectorAll('.period-picker-option').forEach(el => {
                el.classList.toggle('selected', el.dataset.period === 'this_month');
            });
            document.getElementById('customRangeFields').classList.remove('show');
            openModal('statementPeriodModal');
        }

        function selectStatementPeriod(el) {
            document.querySelectorAll('.period-picker-option').forEach(o => o.classList.remove('selected'));
            el.classList.add('selected');
            selectedPeriodType = el.dataset.period;
            document.getElementById('customRangeFields').classList.toggle('show', selectedPeriodType === 'custom');
        }

        async function generateIncomeStatement() {
            const params = new URLSearchParams({ entity_id: entityId, period_type: selectedPeriodType });
            if (selectedPeriodType === 'custom') {
                params.set('start_date', document.getElementById('stmt_start').value);
                params.set('end_date', document.getElementById('stmt_end').value);
            }

            try {
                const res = await fetch('/current-system/api/studio/finance/statements/generate', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: params
                });
                const result = await res.json();
                if (result.status !== 'success') {
                    showToast(result.message || 'Failed to generate statement.', 'error');
                    return;
                }
                currentStatement = result.data;
                closeModal('statementPeriodModal');
                renderStatementSheet(result.data, { readOnly: false, showAudit: isStudioOwner });
                openModal('incomeStatementModal');
            } catch (e) {
                showToast('Network error generating statement.', 'error');
            }
        }

        function renderStatementSheet(data, opts = {}) {
            const readOnly = opts.readOnly || false;
            const showAudit = opts.showAudit && !readOnly;

            document.getElementById('statementPeriodLabel').textContent = data.reporting_period || (data.period_start + ' to ' + data.period_end);

            const revenueRows = (data.revenue_rows || []).map(r => `
                <div class="statement-row revenue" style="padding-left: 20px;">
                    <span class="label">${escapeHtml(r.service_type || r.description || 'Uncategorized')}</span>
                    <span class="amount">${formatCurrency(r.total)}</span>
                </div>
            `).join('') || '<div class="statement-row" style="padding-left: 20px;"><span class="label">No Revenue Entries</span><span class="amount">₱0.00</span></div>';

            const fixedRows = (data.fixed_opex_rows || []).map(r => `
                <div class="statement-row expense" style="padding-left: 20px;">
                    <span class="label">${escapeHtml(r.description || r.expense_category || 'Uncategorized')} (${escapeHtml(r.frequency)})</span>
                    <span class="amount">${formatExpense(r.total)}</span>
                </div>
            `).join('') || '<div class="statement-row" style="padding-left: 20px;"><span class="label">No Recurring Bills</span><span class="amount">₱0.00</span></div>';

            const incidentalRows = (data.incidental_opex_rows || []).map(r => `
                <div class="statement-row expense" style="padding-left: 20px;">
                    <span class="label">${escapeHtml(r.description || r.expense_category || 'Uncategorized')}</span>
                    <span class="amount">${formatExpense(r.total)}</span>
                </div>
            `).join('') || '<div class="statement-row" style="padding-left: 20px;"><span class="label">No Incidental Expenses</span><span class="amount">₱0.00</span></div>';

            let html = `
                <div class="statement-section-title">Revenue Streams</div>
                ${revenueRows}
                <div class="statement-row revenue" style="font-weight:700;border-top:1px solid rgba(255,255,255,0.1);">
                    <span class="label">Total Gross Revenue</span>
                    <span class="amount">${formatCurrency(data.gross_revenue)}</span>
                </div>
                <div class="statement-section-title">Operating Expenses (OPEX)</div>
                <div class="statement-subheader" style="padding-left: 10px; font-weight: 600; color: var(--text-muted); font-size: 11px; margin-top: 5px; margin-bottom: 5px; text-transform: uppercase;">Fixed Recurring Bills</div>
                ${fixedRows}
                <div class="statement-subheader" style="padding-left: 10px; font-weight: 600; color: var(--text-muted); font-size: 11px; margin-top: 15px; margin-bottom: 5px; text-transform: uppercase;">Incidentals & Daily Cash Outlays</div>
                ${incidentalRows}
                <div class="statement-row expense" style="font-weight:700;border-top:1px solid rgba(255,255,255,0.1); margin-top: 10px;">
                    <span class="label">Total OPEX</span>
                    <span class="amount">${formatExpense(data.total_opex)}</span>
                </div>
                <div class="statement-net-line">
                    <span class="net-label">Net Income / Profit</span>
                    <span class="net-value">${formatCurrency(data.net_profit)}</span>
                </div>
            `;

            if (data.manager_comments) {
                html += `
                    <div class="statement-section-title">Owner Feedback / Audit Notes</div>
                    <div style="background:rgba(255,255,255,0.03);border:1px solid var(--border-color);border-radius:8px;padding:12px;font-size:13px;color:var(--text-secondary);margin-bottom: 15px;">
                        ${escapeHtml(data.manager_comments)}
                    </div>
                `;
            }

            document.getElementById('statementSheetBody').innerHTML = html;

            const auditPanel = document.getElementById('statementAuditPanel');
            const reviewActions = document.getElementById('auditReviewActions');
            const resolveActions = document.getElementById('auditResolveActions');

            if (showAudit) {
                auditPanel.style.display = 'flex';
                reviewActions.style.display = '';
                resolveActions.style.display = 'none';
                document.getElementById('managerComments').value = '';
                document.getElementById('managerComments').readOnly = false;
            } else if (readOnly && (data.status === 'Rejected' || data.status === 'Revised')) {
                auditPanel.style.display = 'flex';
                reviewActions.style.display = 'none';
                resolveActions.style.display = '';
            } else {
                auditPanel.style.display = 'none';
            }
        }

        function escapeHtml(str) {
            const div = document.createElement('div');
            div.textContent = str || '';
            return div.innerHTML;
        }

        async function submitStatementReview(action) {
            if (!currentStatement) return;
            const comments = document.getElementById('managerComments').value;

            try {
                const res = await fetch('/current-system/api/studio/finance/statements/submit', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({
                        entity_id: entityId,
                        action: action,
                        manager_comments: comments,
                        period_start: currentStatement.period_start,
                        period_end: currentStatement.period_end
                    })
                });
                const result = await res.json();
                if (result.status === 'success') {
                    showToast(result.message, 'success');
                    closeModal('incomeStatementModal');
                    setTimeout(() => window.location.reload(), 1200);
                } else {
                    showToast(result.message || 'Failed to submit review.', 'error');
                }
            } catch (e) {
                showToast('Network error submitting review.', 'error');
            }
        }

        async function loadStatementsArchive(page) {
            archivePage = page;
            const search = document.getElementById('archiveSearchInput')?.value || '';
            const tbody = document.getElementById('statementsArchiveBody');
            tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;color:var(--text-muted);">Loading...</td></tr>';

            try {
                const qs = new URLSearchParams({ entity_id: entityId, page: archivePage, search });
                const res = await fetch('/current-system/api/studio/finance/statements/archive?' + qs);
                const result = await res.json();

                if (result.status !== 'success') {
                    tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;color:var(--error);">Failed to load archive.</td></tr>';
                    return;
                }

                const data = result.data;
                archiveTotalPages = data.total_pages;
                document.getElementById('archivePageInfo').textContent =
                    `Page ${data.page} of ${data.total_pages} (${data.total} records)`;
                document.getElementById('archivePrevBtn').disabled = data.page <= 1;
                document.getElementById('archiveNextBtn').disabled = data.page >= data.total_pages;

                if (!data.rows.length) {
                    tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;color:var(--text-muted);">No statements archived yet.</td></tr>';
                    return;
                }

                tbody.innerHTML = data.rows.map(row => {
                    let badgeClass = 'generated';
                    let badgeLabel = 'Draft / Generated';
                    if (row.status === 'Approved') {
                        badgeClass = 'approved';
                        badgeLabel = 'Verified & Locked';
                    } else if (row.status === 'Rejected') {
                        badgeClass = 'rejected';
                        badgeLabel = 'Corrections Requested';
                    } else if (row.status === 'Revised') {
                        badgeClass = 'revised';
                        badgeLabel = 'Revised (Pending)';
                    } else if (row.status === 'Resolved') {
                        badgeClass = 'resolved';
                        badgeLabel = 'Resolved & Locked';
                    }

                    const genDate = row.processed_at ? new Date(row.processed_at).toLocaleDateString('en-PH', { year: 'numeric', month: 'short', day: 'numeric' }) : '—';

                    let resolveBtn = '';
                    if (row.status === 'Rejected' || row.status === 'Revised') {
                        resolveBtn = `<button class="btn btn-sm" style="margin-left: 8px; padding: 4px 8px; font-size: 11px; background-color: var(--success); color: #fff; border: none; border-radius: 4px; cursor: pointer; font-weight: 600;" onclick="resolveStatement(${row.statement_id}, event)" title="Resolve Statement">✓ Resolve</button>`;
                    }

                    return `<tr>
                        <td>${escapeHtml(row.reporting_period)}</td>
                        <td>${genDate}</td>
                        <td class="metric-currency" style="font-family:'Roboto Mono',monospace;color:#10b981;">${formatCurrency(row.net_profit)}</td>
                        <td>
                            <span class="status-badge ${badgeClass}">${badgeLabel}</span>
                            ${row.manager_comments ? `<div style="font-size: 11px; color: var(--text-muted); margin-top: 4px;">Note: ${escapeHtml(row.manager_comments)}</div>` : ''}
                        </td>
                        <td style="white-space: nowrap;">
                            <button class="btn-icon-view" onclick="viewArchivedStatement(${row.statement_id})" title="View Details">&#128065;</button>
                            ${resolveBtn}
                        </td>
                    </tr>`;
                }).join('');
            } catch (e) {
                tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;color:var(--error);">Network error.</td></tr>';
            }
        }

        function changeArchivePage(delta) {
            const next = archivePage + delta;
            if (next < 1 || next > archiveTotalPages) return;
            loadStatementsArchive(next);
        }

        async function viewArchivedStatement(statementId) {
            try {
                const res = await fetch(`/current-system/api/studio/finance/statements/detail?entity_id=${entityId}&statement_id=${statementId}`);
                const result = await res.json();
                if (result.status !== 'success') {
                    showToast(result.message || 'Statement not found.', 'error');
                    return;
                }
                currentStatement = result.data;
                renderStatementSheet(result.data, { readOnly: true, showAudit: false });
                openModal('incomeStatementModal');
            } catch (e) {
                showToast('Network error loading statement.', 'error');
            }
        }

        async function resolveStatement(statementId, event) {
            if (event) {
                event.stopPropagation();
            }
            if (!confirm('Are you sure you want to mark this statement as Resolved? This will also lock ledger edits for this period.')) {
                return;
            }
            try {
                const res = await fetch('/current-system/api/studio/finance/statements/resolve', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({
                        entity_id: entityId,
                        statement_id: statementId
                    })
                });
                const result = await res.json();
                if (result.status === 'success') {
                    showToast(result.message, 'success');
                    closeModal('incomeStatementModal');
                    loadStatementsArchive(archivePage);
                } else {
                    showToast(result.message || 'Failed to resolve statement.', 'error');
                }
            } catch (e) {
                showToast('Network error resolving statement.', 'error');
            }
        }

        // Init calc
        calculateBreakEven();
    </script>
</body>

</html>