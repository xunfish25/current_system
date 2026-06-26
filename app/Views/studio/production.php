<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Production Workspace | <?= htmlspecialchars($studioName) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/current-system/public/css/global.css">
    <style>
        :root {
            --font-family: 'Plus Jakarta Sans', var(--font-family);
            --font-title: 'Outfit', sans-serif;
            --accent: #10b981;
            --accent-glow: rgba(16, 185, 129, 0.12);
            --border-glow: rgba(16, 185, 129, 0.25);
            --bg-workspace: radial-gradient(circle at 100% 0%, #0d1e17 0%, #050608 100%);
            --warning: #f59e0b;
            --warning-glow: rgba(245, 158, 11, 0.12);
            --error: #ef4444;
            --error-glow: rgba(239, 68, 68, 0.12);
            --card-bg: rgba(13, 16, 23, 0.65);
            --border-color: rgba(255, 255, 255, 0.08);
            --text-secondary: #9ca3af;
        }

        body {
            background-color: #030303;
            font-family: var(--font-family);
            overflow: hidden;
            height: 100vh;
        }

        .prod-layout {
            display: grid;
            grid-template-columns: 320px 1fr;
            height: 100vh;
            overflow: hidden;
        }

        /* Sidebar Styling */
        .prod-sidebar {
            background: #08080a;
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .sidebar-brand {
            padding: 24px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand-title {
            font-family: var(--font-title);
            font-weight: 800;
            font-size: 20px;
            background: linear-gradient(135deg, #fff 30%, var(--accent) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .back-link {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 12px;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: color var(--transition-fast);
        }

        .back-link:hover {
            color: #fff;
        }

        .booking-list-title {
            padding: 16px 24px 8px 24px;
            font-size: 11px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .booking-feed {
            flex: 1;
            overflow-y: auto;
            padding: 12px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .booking-item {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.04);
            border-radius: var(--radius-md);
            padding: 14px 16px;
            cursor: pointer;
            transition: all var(--transition-base);
        }

        .booking-item:hover {
            border-color: rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.04);
        }

        .booking-item.active {
            background: var(--accent-glow);
            border-color: var(--accent);
            box-shadow: 0 4px 20px rgba(16, 185, 129, 0.1);
        }

        .booking-item-title {
            font-weight: 700;
            font-size: 14px;
            color: #fff;
        }

        .booking-item-meta {
            font-size: 11px;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 6px;
        }

        /* Workspace Core Layout */
        .prod-workspace {
            display: flex;
            flex-direction: column;
            height: 100vh;
            overflow: hidden;
            background: var(--bg-workspace);
        }

        /* Client Banner (Pinned Header) */
        .client-banner {
            flex-shrink: 0;
            background: rgba(10, 12, 17, 0.88);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border-color);
            padding: 20px 32px;
            display: flex;
            flex-direction: column;
            gap: 16px;
            z-index: 50;
        }

        .banner-top-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .workspace-main-title {
            margin: 0;
            font-family: var(--font-title);
            font-weight: 800;
            font-size: 24px;
            color: #fff;
        }

        .client-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .client-field {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .field-label {
            font-size: 10px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .field-val {
            font-size: 13px;
            font-weight: 600;
            color: #fff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .notes-field {
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            padding-top: 12px;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .field-val-notes {
            font-size: 13px;
            color: var(--text-secondary);
            margin: 0;
            line-height: 1.5;
            max-height: 48px;
            overflow-y: auto;
        }

        /* Tab Switcher Styles */
        .workspace-tabs {
            flex-shrink: 0;
            display: flex;
            gap: 12px;
            padding: 12px 32px;
            background: rgba(8, 9, 13, 0.45);
            border-bottom: 1px solid var(--border-color);
        }

        .tab-btn {
            background: none;
            border: none;
            color: var(--text-secondary);
            padding: 8px 16px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .tab-btn:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.03);
        }

        .tab-btn.active {
            color: var(--accent);
            background: var(--accent-glow);
            box-shadow: inset 0 0 0 1px var(--border-glow);
        }

        /* Viewport Lock Structure */
        .workspace-body {
            flex: 1;
            position: relative;
            overflow: hidden;
        }

        .tab-content {
            display: none;
            height: 100%;
            padding: 24px 32px;
            overflow: hidden;
        }

        .tab-content.active {
            display: block;
        }

        .workspace-grid {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 24px;
            height: 100%;
        }

        .panel-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            backdrop-filter: blur(16px);
            height: 100%;
            overflow: hidden;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            flex-shrink: 0;
        }

        .card-title {
            font-family: var(--font-title);
            font-size: 16px;
            font-weight: 700;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .card-body {
            flex: 1;
            overflow-y: auto;
            padding-right: 6px;
        }

        /* Checklist Styles */
        .checklist-cat {
            margin-bottom: 20px;
        }

        .checklist-cat-title {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
            padding-bottom: 4px;
        }

        .checklist-items {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .checklist-item {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.04);
            border-radius: 8px;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.15s ease;
        }

        .checklist-item:hover {
            background: rgba(255, 255, 255, 0.04);
            border-color: rgba(255, 255, 255, 0.08);
        }

        .checklist-checkbox {
            appearance: none;
            width: 18px;
            height: 18px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 4px;
            outline: none;
            cursor: pointer;
            display: grid;
            place-content: center;
            transition: all 0.15s ease;
        }

        .checklist-checkbox::before {
            content: "";
            width: 10px;
            height: 10px;
            transform: scale(0);
            background-color: #fff;
            clip-path: polygon(14% 44%, 0 65%, 50% 100%, 100% 16%, 80% 0%, 43% 62%);
            transition: transform 0.15s ease;
        }

        .checklist-checkbox:checked {
            background-color: var(--accent);
            border-color: var(--accent);
        }

        .checklist-checkbox:checked::before {
            transform: scale(1);
        }

        .checklist-item.completed {
            opacity: 0.55;
        }

        .checklist-item.completed .checklist-text {
            text-decoration: line-through;
        }

        .checklist-text {
            font-size: 13px;
            color: var(--text-primary);
            flex: 1;
        }

        /* Inline Checklist Action Form */
        .card-footer-action {
            border-top: 1px solid var(--border-color);
            padding-top: 14px;
            margin-top: 10px;
            flex-shrink: 0;
        }

        .inline-form {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .inline-select {
            width: 125px !important;
            padding: 8px 10px !important;
            font-size: 12px !important;
            background: rgba(0, 0, 0, 0.3) !important;
            border: 1px solid var(--border-color) !important;
            color: #fff !important;
            border-radius: 6px !important;
        }

        .inline-input {
            flex: 1;
            padding: 8px 12px !important;
            font-size: 12px !important;
            background: rgba(0, 0, 0, 0.3) !important;
            border: 1px solid var(--border-color) !important;
            color: #fff !important;
            border-radius: 6px !important;
        }

        .inline-btn {
            padding: 8px 14px !important;
            font-size: 12px !important;
            border-radius: 6px !important;
        }

        /* Gear Allocations */
        .allocation-grid {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .gear-card {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.04);
            border-radius: 12px;
            padding: 14px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: border-color 0.2s ease;
        }

        .gear-card:hover {
            border-color: rgba(255, 255, 255, 0.08);
        }

        .gear-info h4 {
            margin: 0 0 4px 0;
            font-size: 13px;
            color: #fff;
            font-weight: 600;
        }

        .gear-info span {
            font-size: 10px;
            color: var(--text-muted);
            background: rgba(255,255,255,0.04);
            padding: 2px 6px;
            border-radius: 6px;
        }

        .gear-status-badge {
            font-size: 10px;
            font-weight: 700;
            padding: 6px 12px;
            border-radius: 20px;
            cursor: pointer;
            text-transform: uppercase;
            transition: all 0.15s ease;
            user-select: none;
        }

        .status-allocated {
            background: rgba(88, 166, 255, 0.08);
            color: var(--accent-blue);
            border: 1px solid rgba(88, 166, 255, 0.25);
        }

        .status-allocated:hover {
            background: rgba(88, 166, 255, 0.15);
        }

        .status-checkout {
            background: var(--warning-glow);
            color: var(--warning);
            border: 1px solid var(--warning);
        }

        .status-checkout:hover {
            background: rgba(245, 158, 11, 0.2);
        }

        .status-returned {
            background: var(--accent-glow);
            color: var(--accent);
            border: 1px solid var(--accent);
        }

        .status-returned:hover {
            background: rgba(16, 185, 129, 0.2);
        }

        /* Link-based Media Form & Audit Styles */
        .input-with-action {
            display: flex;
            gap: 8px;
        }

        .help-text {
            display: block;
            margin-top: 4px;
            font-size: 11px;
            color: var(--text-muted);
        }

        .lock-notice {
            background: var(--error-glow);
            color: var(--error);
            border: 1px solid rgba(239, 68, 68, 0.25);
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 16px;
            font-weight: 600;
        }

        .lock-notice.hidden {
            display: none;
        }

        .audit-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .audit-badge.pending {
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-secondary);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .audit-badge.changes {
            background: var(--warning-glow);
            color: var(--warning);
            border: 1px solid var(--warning);
        }

        .audit-badge.approved {
            background: var(--accent-glow);
            color: var(--accent);
            border: 1px solid var(--accent);
        }

        /* Empty states */
        .empty-placeholder {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            color: var(--text-muted);
            text-align: center;
            height: 100%;
        }

        .empty-icon {
            font-size: 28px;
            margin-bottom: 8px;
            opacity: 0.5;
        }

        /* Legacy Media Upload List */
        .legacy-uploads-section {
            margin-top: 24px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            padding-top: 16px;
        }

        .legacy-title {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            margin-bottom: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .legacy-title:hover {
            color: #fff;
        }

        .media-file-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .media-file-item {
            background: rgba(255,255,255,0.01);
            border: 1px solid rgba(255,255,255,0.03);
            border-radius: 8px;
            padding: 10px 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .media-file-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .media-file-name {
            font-size: 12px;
            color: #fff;
            font-weight: 500;
            max-width: 180px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .media-file-size {
            font-size: 10px;
            color: var(--text-muted);
        }

        .lock-badge-legacy {
            background: rgba(239, 68, 68, 0.08);
            color: var(--error);
            border: 1px solid rgba(239, 68, 68, 0.2);
            font-size: 9px;
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: 700;
            text-transform: uppercase;
        }

        /* Delivery-only & Audit tab layouts */
        .workspace-grid.single-panel {
            grid-template-columns: 1fr;
            max-width: 760px;
        }

        .audit-panel {
            max-width: 860px;
            border-color: var(--border-glow);
        }

        .audit-workspace {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .audit-revision-form {
            display: none;
            flex-direction: column;
            gap: 14px;
            padding: 16px;
            border: 1px solid var(--border-glow);
            border-radius: 12px;
            background: rgba(16, 185, 129, 0.04);
        }

        .audit-revision-form.visible {
            display: flex;
        }

        .file-input-minimal {
            font-size: 12px;
            color: var(--text-secondary);
            padding: 10px 12px;
            border: 1px dashed rgba(16, 185, 129, 0.35);
            border-radius: 8px;
            background: rgba(0, 0, 0, 0.2);
            cursor: pointer;
        }

        .file-input-minimal::file-selector-button {
            background: var(--accent-glow);
            border: 1px solid var(--border-glow);
            color: var(--accent);
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            margin-right: 10px;
        }

        .audit-comments-section {
            border-top: 1px solid var(--border-color);
            padding-top: 16px;
        }

        .audit-comments-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: var(--text-secondary);
            margin: 0 0 12px 0;
        }

        .audit-comments-thread {
            max-height: 400px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 12px;
            padding-right: 4px;
        }

        .audit-comment-card {
            border: 1px solid var(--border-glow);
            border-radius: 12px;
            padding: 14px 16px;
            background: rgba(255, 255, 255, 0.02);
            transition: opacity 0.2s ease, background 0.2s ease;
        }

        .audit-comment-card.resolved {
            opacity: 0.55;
            background: rgba(255, 255, 255, 0.01);
            border-color: rgba(255, 255, 255, 0.06);
        }

        .comment-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
            flex-wrap: wrap;
        }

        .comment-header-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-left: auto;
        }

        .comment-author {
            font-size: 12px;
            font-weight: 700;
            color: #fff;
        }

        .comment-time {
            font-size: 11px;
            color: var(--text-muted);
        }

        .comment-status-badge {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 3px 8px;
            border-radius: 20px;
            margin-left: auto;
        }

        .comment-status-badge.pending {
            background: var(--warning-glow);
            color: var(--warning);
            border: 1px solid var(--warning);
        }

        .comment-status-badge.resolved {
            background: var(--accent-glow);
            color: var(--accent);
            border: 1px solid var(--accent);
        }

        .comment-menu-wrap {
            position: relative;
            margin-left: 4px;
        }

        .comment-menu-btn {
            background: none;
            border: none;
            color: var(--text-secondary);
            font-size: 18px;
            line-height: 1;
            cursor: pointer;
            padding: 2px 6px;
            border-radius: 4px;
        }

        .comment-menu-btn:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.06);
        }

        .comment-dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: 100%;
            min-width: 140px;
            background: #0f1117;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.45);
            z-index: 20;
            overflow: hidden;
        }

        .comment-dropdown.open {
            display: block;
        }

        .comment-dropdown button {
            display: block;
            width: 100%;
            text-align: left;
            background: none;
            border: none;
            color: var(--text-secondary);
            font-size: 12px;
            padding: 10px 14px;
            cursor: pointer;
        }

        .comment-dropdown button:hover {
            background: rgba(255, 255, 255, 0.04);
            color: #fff;
        }

        .comment-dropdown button.danger:hover {
            color: var(--error);
        }

        .comment-body-text {
            font-size: 13px;
            color: var(--text-secondary);
            line-height: 1.55;
            margin: 0 0 10px 0;
            white-space: pre-wrap;
        }

        .comment-thumb {
            width: 72px;
            height: 72px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid var(--border-glow);
            cursor: pointer;
            transition: transform 0.15s ease;
        }

        .comment-thumb:hover {
            transform: scale(1.04);
        }

        .comment-thumbs-row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 10px;
        }

        .btn-resolve-comment {
            background: transparent;
            border: 1px solid var(--border-glow);
            color: var(--accent);
            font-size: 10px;
            font-weight: 700;
            padding: 5px 10px;
            border-radius: 6px;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            white-space: nowrap;
        }

        .btn-resolve-comment.header-resolve {
            margin: 0;
        }

        .btn-resolve-comment:hover {
            background: var(--accent-glow);
        }

        .audit-comment-card.resolved .btn-resolve-comment {
            display: none;
        }

        .audit-comments-empty {
            font-size: 12px;
            color: var(--text-muted);
            text-align: center;
            padding: 24px 12px;
            border: 1px dashed rgba(255, 255, 255, 0.08);
            border-radius: 10px;
        }

        .comment-edit-input {
            width: 100%;
            min-height: 70px;
            background: rgba(0, 0, 0, 0.25);
            border: 1px solid var(--border-glow);
            border-radius: 8px;
            color: #fff;
            font-family: inherit;
            font-size: 13px;
            padding: 10px 12px;
            resize: vertical;
        }
    </style>
</head>
<body>

    <div class="prod-layout">
        <!-- Sidebar: Active Bookings Feed -->
        <div class="prod-sidebar">
            <div class="sidebar-brand">
                <span class="brand-title">Studio Production</span>
                <a href="/current-system/studio/dashboard" class="back-link">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Dashboard
                </a>
            </div>
            <div class="booking-list-title">Active Bookings</div>
            <div class="booking-feed" id="bookingFeed">
                <?php if (empty($bookings)): ?>
                    <div style="padding: 20px; text-align: center; color: var(--text-muted); font-size: 13px;">No active bookings.</div>
                <?php else: ?>
                    <?php foreach ($bookings as $idx => $b): ?>
                        <?php 
                            $dotColor = '#6b7280'; // Default gray
                            if (($b['audit_status'] ?? '') === 'Changes Required') {
                                $dotColor = 'var(--warning)';
                            } elseif (($b['audit_status'] ?? '') === 'Approved for Client Delivery') {
                                $dotColor = 'var(--accent)';
                            }
                        ?>
                        <div class="booking-item <?= $idx === 0 ? 'active' : '' ?>" 
                             onclick="selectBooking(<?= $b['id'] ?>, '<?= $b['booking_source'] ?>', this)">
                            <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px;">
                                <div class="booking-item-title"><?= htmlspecialchars($b['customer_name']) ?></div>
                                <span class="status-dot" style="width: 7px; height: 7px; border-radius: 50%; background-color: <?= $dotColor ?>; flex-shrink: 0;" title="<?= htmlspecialchars($b['audit_status'] ?? 'Pending Review') ?>"></span>
                            </div>
                            <div class="booking-item-meta">
                                <span>📸 <?= htmlspecialchars($b['service_type']) ?></span>
                                <span style="opacity:0.3">|</span>
                                <span>📅 <?= date('M d', strtotime($b['shoot_date'])) ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Main Workspace Area -->
        <div class="prod-workspace">
            <!-- Pinned Client Requirements Banner -->
            <div class="client-banner" id="clientBanner">
                <div class="banner-top-row">
                    <div class="header-title-container">
                        <h1 class="workspace-main-title">Production Workspace</h1>
                    </div>
                    <div id="bannerStatusContainer">
                        <span class="audit-badge pending" id="bannerAuditStatus">Pending Review</span>
                    </div>
                </div>

                <div class="client-grid">
                    <div class="client-field">
                        <span class="field-label">Client Name</span>
                        <span class="field-val" id="bannerClientName">—</span>
                    </div>
                    <div class="client-field">
                        <span class="field-label">Shoot Date & Time</span>
                        <span class="field-val" id="bannerShootDateTime">—</span>
                    </div>
                    <div class="client-field">
                        <span class="field-label">Package Name</span>
                        <span class="field-val" id="bannerPackageName">—</span>
                    </div>
                    <div class="client-field">
                        <span class="field-label">Venue</span>
                        <span class="field-val" id="bannerVenue">—</span>
                    </div>
                </div>

                <div class="notes-field">
                    <span class="field-label">Project Notes / Special Requests</span>
                    <p class="field-val-notes" id="bannerNotes">—</p>
                </div>
            </div>

            <!-- Tab Navigation Switcher -->
            <div class="workspace-tabs">
                <button class="tab-btn active" id="tab-btn-1" onclick="switchTab(1)">
                    <span>🛠️</span> Checklist & Gear
                </button>
                <button class="tab-btn" id="tab-btn-2" onclick="switchTab(2)">
                    <span>🔗</span> Delivery Links
                </button>
                <button class="tab-btn" id="tab-btn-3" onclick="switchTab(3)">
                    <span>🔍</span> Post-Production Audit
                </button>
            </div>

            <!-- Viewport-constrained Main Workspace Content Body -->
            <div class="workspace-body">
                <!-- TAB 1: WORKFLOW & INVENTORY -->
                <div id="tab-1-content" class="tab-content active">
                    <div class="workspace-grid">
                        <!-- Checklist Panel -->
                        <div class="panel-card">
                            <div class="card-header">
                                <h3 class="card-title">📋 Workflow Checklist</h3>
                            </div>
                            <div class="card-body" id="checklistBody">
                                <div id="checklistPre" class="checklist-cat">
                                    <div class="checklist-cat-title">🎬 Pre-Event Preparation</div>
                                    <div class="checklist-items"></div>
                                </div>
                                <div id="checklistGear" class="checklist-cat">
                                    <div class="checklist-cat-title">🔌 Equipment Check</div>
                                    <div class="checklist-items"></div>
                                </div>
                                <div id="checklistDay" class="checklist-cat">
                                    <div class="checklist-cat-title">☀️ Day of the Event</div>
                                    <div class="checklist-items"></div>
                                </div>
                                <div id="checklistEmptyState" class="empty-placeholder" style="display: none;">
                                    <span class="empty-icon">📝</span>
                                    <div>Checklist starts completely empty.<br>Add custom production tasks below.</div>
                                </div>
                            </div>
                            <div class="card-footer-action">
                                <form id="inlineTaskForm" onsubmit="submitInlineTask(event)" class="inline-form">
                                    <select class="form-select inline-select" id="inline_task_category" required>
                                        <option value="Pre-Event Preparation">Pre-Event</option>
                                        <option value="Equipment Check">Gear Check</option>
                                        <option value="Day of the Event">Day of Event</option>
                                    </select>
                                    <input type="text" class="form-input inline-input" id="inline_task_name" placeholder="Describe new custom task..." required>
                                    <button type="submit" class="btn btn-sm inline-btn">+ Add</button>
                                </form>
                            </div>
                        </div>

                        <!-- Gear Logistics Card -->
                        <div class="panel-card">
                            <div class="card-header">
                                <h3 class="card-title">⚙️ Inventory & Gear Checkout</h3>
                                <button class="btn btn-outline btn-sm" onclick="openAddGearModal()">Allocate Gear</button>
                            </div>
                            <div class="card-body">
                                <div class="allocation-grid" id="gearAllocations">
                                    <!-- Dynamic elements -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: DELIVERY LINKS -->
                <div id="tab-2-content" class="tab-content">
                    <div class="workspace-grid single-panel">
                        <div class="panel-card">
                            <div class="card-header">
                                <h3 class="card-title">🔗 Media Delivery Pipelines</h3>
                            </div>
                            <div class="card-body">
                                <div id="media-lock-notice" class="lock-notice hidden">
                                    <span class="lock-icon">🔒</span>
                                    <span>Fulfillment approved. Gallery and raw links are locked.</span>
                                </div>

                                <form id="mediaLinksForm" onsubmit="event.preventDefault(); saveMediaLinks();" style="display: flex; flex-direction: column; gap: 16px;">
                                    <div class="form-group">
                                        <label for="raw_photos_link">RAW Photos Storage Link</label>
                                        <div class="input-with-action">
                                            <input type="url" id="raw_photos_link" class="form-input" placeholder="Google Drive, Dropbox, or OneDrive storage link...">
                                            <button class="btn btn-secondary btn-sm" type="button" onclick="openMediaLink('raw_photos_link')">Open</button>
                                        </div>
                                        <span class="help-text">Contains raw footage/negatives for internal editing backup.</span>
                                    </div>

                                    <div class="form-group">
                                        <label for="edited_photos_link">Final / Edited Photos Link</label>
                                        <div class="input-with-action">
                                            <input type="url" id="edited_photos_link" class="form-input" placeholder="Pixieset, Lightroom Web, or client gallery link...">
                                            <button class="btn btn-secondary btn-sm" type="button" onclick="openMediaLink('edited_photos_link')">Open</button>
                                        </div>
                                        <span class="help-text">Direct deliverable links to be verified by managers and shared with client.</span>
                                    </div>

                                    <button type="submit" class="btn" id="save-media-links-btn" style="align-self: flex-start; margin-top: 8px;">Save Media Links</button>
                                </form>

                                <div class="legacy-uploads-section" id="legacyUploadsArea">
                                    <div class="legacy-title" onclick="toggleLegacyList()">
                                        <span>📁 Legacy Uploaded Packages</span>
                                        <span id="legacyToggleIcon">▼</span>
                                    </div>
                                    <div class="media-file-list" id="legacyMediaList"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 3: POST-PRODUCTION AUDIT -->
                <div id="tab-3-content" class="tab-content">
                    <div class="workspace-grid single-panel">
                        <div class="panel-card audit-panel">
                            <div class="card-header">
                                <h3 class="card-title">🔍 Post-Production Audit</h3>
                            </div>
                            <div class="card-body audit-workspace">
                                <form id="qualityAuditForm" onsubmit="saveQualityAudit(event)">
                                    <div class="form-group">
                                        <label for="audit_status_select">Manager Audit Status</label>
                                        <select class="form-select" id="audit_status_select" onchange="handleAuditStatusChange(this.value)">
                                            <option value="Pending Review">⏳ Pending Review</option>
                                            <option value="Changes Required">⚠️ Changes Required</option>
                                            <option value="Approved for Client Delivery">✅ Approved for Client Delivery</option>
                                        </select>
                                    </div>

                                    <div class="audit-revision-form" id="audit_revision_form">
                                        <div class="form-group" style="margin: 0;">
                                            <label for="audit_reference_photo">Reference Screenshots / Mockups</label>
                                            <input type="file" id="audit_reference_photo" class="file-input-minimal" accept="image/*" multiple>
                                            <span class="help-text">Select one or more reference images.</span>
                                        </div>
                                        <div class="form-group" style="margin: 0;">
                                            <label for="audit_comment_input">Revision Instructions</label>
                                            <textarea id="audit_comment_input" class="form-input" style="min-height: 90px;" placeholder="Describe the specific changes required..."></textarea>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn" id="save-audit-btn" style="align-self: flex-start; margin-top: 16px;">Save Audit Parameters</button>
                                </form>

                                <div class="audit-comments-section">
                                    <h4 class="audit-comments-title">Revision History</h4>
                                    <div id="auditCommentsThread" class="audit-comments-thread">
                                        <div class="audit-comments-empty" id="auditCommentsEmpty">No revision comments yet.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Allocate Gear Modal -->
    <div id="addGearModal" class="modal-overlay">
        <div class="modal">
            <div class="modal-header">
                <h3>Allocate Gear from Inventory</h3>
                <button onclick="closeModal('addGearModal')" style="background:none; border:none; color:#fff; font-size:20px; cursor:pointer;">&times;</button>
            </div>
            <div class="modal-body">
                <form id="gearForm" onsubmit="submitGearForm(event)">
                    <div class="form-group">
                        <label>Select Equipment</label>
                        <select class="form-select" id="alloc_gear_id" required>
                            <?php foreach ($gearItems as $g): ?>
                                <option value="<?= $g['id'] ?>"><?= htmlspecialchars($g['name']) ?> (<?= htmlspecialchars($g['category']) ?>) - Stock: <?= $g['stock_level'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Allocation Quantity</label>
                        <input type="number" class="form-input" id="alloc_qty" min="1" value="1" required>
                    </div>
                    <button type="submit" class="btn w-full">Allocate Gear</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        let activeBookingId = null;
        let activeSource = 'client';
        let currentBookingData = null;
        let showLegacyUploads = true;

        // Tab Navigation
        function switchTab(tabNum) {
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));

            document.getElementById(`tab-btn-${tabNum}`).classList.add('active');
            document.getElementById(`tab-${tabNum}-content`).classList.add('active');
        }

        function openModal(id) {
            document.getElementById(id).classList.add('active');
        }

        function closeModal(id) {
            document.getElementById(id).classList.remove('active');
        }

        function openAddGearModal() {
            if (!activeBookingId) return alert('Select a booking first.');
            openModal('addGearModal');
        }

        function openMediaLink(inputId) {
            const val = document.getElementById(inputId).value.trim();
            if (val) {
                window.open(val, '_blank');
            } else {
                alert('No link entered yet.');
            }
        }

        function toggleLegacyList() {
            const list = document.getElementById('legacyMediaList');
            const icon = document.getElementById('legacyToggleIcon');
            showLegacyUploads = !showLegacyUploads;
            if (showLegacyUploads) {
                list.style.display = 'flex';
                icon.textContent = '▼';
            } else {
                list.style.display = 'none';
                icon.textContent = '▶';
            }
        }

        function handleAuditStatusChange(status) {
            const revisionForm = document.getElementById('audit_revision_form');
            if (status === 'Changes Required') {
                revisionForm.classList.add('visible');
            } else {
                revisionForm.classList.remove('visible');
            }
        }

        function formatRelativeTime(dateStr) {
            const then = new Date(dateStr).getTime();
            const diff = Date.now() - then;
            if (diff < 60000) return 'Just now';
            if (diff < 3600000) return Math.floor(diff / 60000) + 'm ago';
            if (diff < 86400000) return Math.floor(diff / 3600000) + 'h ago';
            if (diff < 604800000) return Math.floor(diff / 86400000) + 'd ago';
            return new Date(dateStr).toLocaleDateString();
        }

        function updateBannerAuditStatus(auditStatus) {
            const bannerBadge = document.getElementById('bannerAuditStatus');
            bannerBadge.textContent = auditStatus;
            bannerBadge.className = 'audit-badge';
            if (auditStatus === 'Changes Required') {
                bannerBadge.classList.add('changes');
            } else if (auditStatus === 'Approved for Client Delivery') {
                bannerBadge.classList.add('approved');
            } else {
                bannerBadge.classList.add('pending');
            }

            const activeSidebarItem = document.querySelector('.booking-feed .booking-item.active');
            if (activeSidebarItem) {
                const dot = activeSidebarItem.querySelector('.status-dot');
                if (dot) {
                    let dotColor = '#6b7280';
                    if (auditStatus === 'Changes Required') dotColor = 'var(--warning)';
                    else if (auditStatus === 'Approved for Client Delivery') dotColor = 'var(--accent)';
                    dot.style.backgroundColor = dotColor;
                    dot.setAttribute('title', auditStatus);
                }
            }
        }

        function renderAuditComments(comments) {
            const thread = document.getElementById('auditCommentsThread');
            thread.innerHTML = '';

            if (!comments || comments.length === 0) {
                thread.innerHTML = '<div class="audit-comments-empty" id="auditCommentsEmpty">No revision comments yet.</div>';
                return;
            }

            comments.forEach(c => thread.appendChild(buildCommentCard(c)));
        }

        function getCommentImages(comment) {
            if (Array.isArray(comment.reference_images) && comment.reference_images.length) {
                return comment.reference_images;
            }
            if (comment.reference_image_path) {
                return [comment.reference_image_path];
            }
            return [];
        }

        function buildCommentThumbsHtml(images) {
            if (!images.length) return '';
            const thumbs = images.map(src =>
                `<img src="${src}" class="comment-thumb" alt="Reference" onclick="window.open('${src}', '_blank')">`
            ).join('');
            return `<div class="comment-thumbs-row">${thumbs}</div>`;
        }

        function buildCommentCard(comment) {
            const isResolved = comment.status === 'Resolved';
            const card = document.createElement('div');
            card.className = 'audit-comment-card' + (isResolved ? ' resolved' : '');
            card.dataset.commentId = comment.id;

            const images = getCommentImages(comment);
            const thumbsHtml = buildCommentThumbsHtml(images);
            const resolveBtn = isResolved ? '' :
                `<button type="button" class="btn-resolve-comment header-resolve" onclick="resolveComment(${comment.id})">Mark as Resolved</button>`;

            card.innerHTML = `
                <div class="comment-header">
                    <span class="comment-author">${escapeHtml(comment.author_role || 'Manager')}</span>
                    <span class="comment-time">${formatRelativeTime(comment.created_at)}</span>
                    <div class="comment-header-actions">
                        ${resolveBtn}
                        <span class="comment-status-badge ${isResolved ? 'resolved' : 'pending'}">${isResolved ? 'Resolved' : 'Pending Revision'}</span>
                        <div class="comment-menu-wrap">
                            <button type="button" class="comment-menu-btn" onclick="toggleCommentMenu(event, ${comment.id})">⋯</button>
                            <div class="comment-dropdown" id="comment-menu-${comment.id}">
                                <button type="button" onclick="editComment(${comment.id})">Edit Comment</button>
                                <button type="button" class="danger" onclick="deleteComment(${comment.id})">Delete Comment</button>
                            </div>
                        </div>
                    </div>
                </div>
                <p class="comment-body-text" id="comment-text-${comment.id}">${escapeHtml(comment.comment_text)}</p>
                ${thumbsHtml}
            `;
            return card;
        }

        function escapeHtml(str) {
            const div = document.createElement('div');
            div.textContent = str || '';
            return div.innerHTML;
        }

        function appendCommentCard(comment) {
            const thread = document.getElementById('auditCommentsThread');
            const empty = document.getElementById('auditCommentsEmpty');
            if (empty) empty.remove();
            thread.appendChild(buildCommentCard(comment));
            thread.scrollTop = thread.scrollHeight;
        }

        function toggleCommentMenu(e, commentId) {
            e.stopPropagation();
            document.querySelectorAll('.comment-dropdown.open').forEach(d => {
                if (d.id !== 'comment-menu-' + commentId) d.classList.remove('open');
            });
            const menu = document.getElementById('comment-menu-' + commentId);
            if (menu) menu.classList.toggle('open');
        }

        document.addEventListener('click', () => {
            document.querySelectorAll('.comment-dropdown.open').forEach(d => d.classList.remove('open'));
        });

        async function resolveComment(commentId) {
            try {
                const res = await fetch('/current-system/api/studio/production/audit/comment/resolve', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({ comment_id: commentId })
                });
                const data = await res.json();
                if (data.status !== 'success') return alert(data.message || 'Failed to resolve comment.');

                const card = document.querySelector(`.audit-comment-card[data-comment-id="${commentId}"]`);
                if (card) {
                    card.classList.add('resolved');
                    const badge = card.querySelector('.comment-status-badge');
                    badge.className = 'comment-status-badge resolved';
                    badge.textContent = 'Resolved';
                    const btn = card.querySelector('.btn-resolve-comment');
                    if (btn) btn.remove();
                }
            } catch (e) {
                console.error(e);
            }
        }

        async function deleteComment(commentId) {
            if (!confirm('Delete this revision comment?')) return;
            try {
                const res = await fetch('/current-system/api/studio/production/audit/comment/delete', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({ comment_id: commentId })
                });
                const data = await res.json();
                if (data.status !== 'success') return alert(data.message || 'Failed to delete comment.');

                const card = document.querySelector(`.audit-comment-card[data-comment-id="${commentId}"]`);
                if (card) card.remove();

                const thread = document.getElementById('auditCommentsThread');
                if (!thread.querySelector('.audit-comment-card')) {
                    thread.innerHTML = '<div class="audit-comments-empty" id="auditCommentsEmpty">No revision comments yet.</div>';
                }
            } catch (e) {
                console.error(e);
            }
        }

        function editComment(commentId) {
            document.querySelectorAll('.comment-dropdown.open').forEach(d => d.classList.remove('open'));
            const textEl = document.getElementById('comment-text-' + commentId);
            if (!textEl || textEl.dataset.editing === '1') return;

            const currentText = textEl.textContent;
            textEl.dataset.editing = '1';
            textEl.dataset.originalText = currentText;
            textEl.innerHTML = `
                <textarea class="comment-edit-input" id="comment-edit-${commentId}"></textarea>
                <div style="display:flex; gap:8px; margin-top:8px;">
                    <button type="button" class="btn btn-sm" onclick="saveCommentEdit(${commentId})">Save</button>
                    <button type="button" class="btn btn-outline btn-sm" onclick="cancelCommentEdit(${commentId})">Cancel</button>
                </div>
            `;
            document.getElementById('comment-edit-' + commentId).value = currentText;
        }

        async function saveCommentEdit(commentId) {
            const input = document.getElementById('comment-edit-' + commentId);
            const newText = input ? input.value.trim() : '';
            if (!newText) return alert('Comment cannot be empty.');

            try {
                const res = await fetch('/current-system/api/studio/production/audit/comment/update', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({ comment_id: commentId, comment_text: newText })
                });
                const data = await res.json();
                if (data.status !== 'success') return alert(data.message || 'Failed to update comment.');

                const textEl = document.getElementById('comment-text-' + commentId);
                textEl.dataset.editing = '0';
                textEl.textContent = newText;
            } catch (e) {
                console.error(e);
            }
        }

        function cancelCommentEdit(commentId) {
            const textEl = document.getElementById('comment-text-' + commentId);
            const originalText = textEl.dataset.originalText || '';
            textEl.dataset.editing = '0';
            delete textEl.dataset.originalText;
            textEl.textContent = originalText;
        }

        async function selectBooking(id, source, el) {
            activeBookingId = id;
            activeSource = source;

            document.querySelectorAll('.booking-item').forEach(item => item.classList.remove('active'));
            el.classList.add('active');

            await loadActiveBooking();
        }

        async function loadActiveBooking() {
            if (!activeBookingId) return;

            try {
                const res = await fetch(`/current-system/api/studio/production/details?booking_id=${activeBookingId}&source=${activeSource}`);
                const data = await res.json();

                if (data.status === 'success') {
                    currentBookingData = data;
                    renderWorkspace(data);
                } else {
                    alert('Failed to load booking details.');
                }
            } catch(e) {
                console.error(e);
            }
        }

        function renderWorkspace(data) {
            // Pinned Client Header Info
            document.getElementById('bannerClientName').textContent = data.booking.name || 'N/A';
            
            // Format shoot date and time
            let dateTimeStr = 'N/A';
            if (data.booking.shoot_date) {
                dateTimeStr = data.booking.shoot_date;
                if (data.booking.shoot_time && data.booking.shoot_time !== '00:00:00') {
                    dateTimeStr += ' @ ' + data.booking.shoot_time;
                }
            }
            document.getElementById('bannerShootDateTime').textContent = dateTimeStr;
            document.getElementById('bannerPackageName').textContent = data.booking.package_name || 'N/A';
            document.getElementById('bannerVenue').textContent = data.booking.venue || 'On Location / Studio';
            document.getElementById('bannerNotes').textContent = data.booking.notes || 'No specific notes provided.';

            const auditStatus = data.fulfillment.audit_status || 'Pending Review';

            // Tab 1: Checklist rendering
            document.querySelector('#checklistPre .checklist-items').innerHTML = '';
            document.querySelector('#checklistGear .checklist-items').innerHTML = '';
            document.querySelector('#checklistDay .checklist-items').innerHTML = '';

            const hasChecklist = data.checklist && data.checklist.length > 0;
            const preEl = document.getElementById('checklistPre');
            const gearEl = document.getElementById('checklistGear');
            const dayEl = document.getElementById('checklistDay');
            const emptyEl = document.getElementById('checklistEmptyState');

            if (!hasChecklist) {
                preEl.style.display = 'none';
                gearEl.style.display = 'none';
                dayEl.style.display = 'none';
                emptyEl.style.display = 'flex';
            } else {
                preEl.style.display = 'block';
                gearEl.style.display = 'block';
                dayEl.style.display = 'block';
                emptyEl.style.display = 'none';

                data.checklist.forEach(item => {
                    let parentId = '';
                    if (item.category === 'Pre-Event Preparation') parentId = 'checklistPre';
                    else if (item.category === 'Equipment Check') parentId = 'checklistGear';
                    else if (item.category === 'Day of the Event') parentId = 'checklistDay';

                    if (parentId) {
                        const div = document.createElement('div');
                        div.className = `checklist-item ${item.is_completed == 1 ? 'completed' : ''}`;
                        div.innerHTML = `
                            <input type="checkbox" class="checklist-checkbox" ${item.is_completed == 1 ? 'checked' : ''} 
                                   onchange="toggleTask(${item.id}, this.checked)">
                            <span class="checklist-text">${item.task_name}</span>
                        `;
                        document.querySelector(`#${parentId} .checklist-items`).appendChild(div);
                    }
                });

                // Hide category blocks that have 0 tasks to keep it tidy
                ['checklistPre', 'checklistGear', 'checklistDay'].forEach(id => {
                    const block = document.getElementById(id);
                    const list = block.querySelector('.checklist-items');
                    if (list.children.length === 0) {
                        block.style.display = 'none';
                    } else {
                        block.style.display = 'block';
                    }
                });
            }

            // Tab 1: Render Gear allocations
            const gearList = document.getElementById('gearAllocations');
            gearList.innerHTML = '';
            if (data.gear.length === 0) {
                gearList.innerHTML = '<div class="empty-placeholder"><span class="empty-icon">⚙️</span><div>No gear allocated for this session.</div></div>';
            } else {
                data.gear.forEach(alloc => {
                    const div = document.createElement('div');
                    div.className = 'gear-card';
                    
                    let badgeClass = 'status-allocated';
                    if (alloc.status === 'Checked Out') badgeClass = 'status-checkout';
                    else if (alloc.status === 'Returned') badgeClass = 'status-returned';

                    div.innerHTML = `
                        <div class="gear-info">
                            <h4>${alloc.gear_name} (Qty: ${alloc.quantity})</h4>
                            <span>${alloc.category}</span>
                        </div>
                        <div class="gear-actions">
                            <span class="gear-status-badge ${badgeClass}" onclick="cycleGearStatus(${alloc.id}, '${alloc.status}')">
                                ${alloc.status}
                            </span>
                        </div>
                    `;
                    gearList.appendChild(div);
                });
            }

            // Tab 2: Populating Media Links
            const rawInput = document.getElementById('raw_photos_link');
            const editedInput = document.getElementById('edited_photos_link');
            const saveLinksBtn = document.getElementById('save-media-links-btn');
            const lockNotice = document.getElementById('media-lock-notice');

            rawInput.value = data.fulfillment.raw_photos_link || '';
            editedInput.value = data.fulfillment.edited_photos_link || '';

            // Tab 3: Audit status & revision thread
            document.getElementById('audit_status_select').value = auditStatus;
            document.getElementById('audit_comment_input').value = '';
            document.getElementById('audit_reference_photo').value = '';
            handleAuditStatusChange(auditStatus);
            renderAuditComments(data.audit_comments || []);
            updateBannerAuditStatus(auditStatus);

            if (currentBookingData && currentBookingData.fulfillment) {
                currentBookingData.fulfillment.audit_status = auditStatus;
            }

            // Lock behavior if Approved
            if (auditStatus === 'Approved for Client Delivery') {
                rawInput.disabled = true;
                editedInput.disabled = true;
                saveLinksBtn.disabled = true;
                saveLinksBtn.textContent = 'Links Locked (Approved)';
                lockNotice.classList.remove('hidden');
            } else {
                rawInput.disabled = false;
                editedInput.disabled = false;
                saveLinksBtn.disabled = false;
                saveLinksBtn.textContent = 'Save Media Links';
                lockNotice.classList.add('hidden');
            }

            // Tab 2: Render legacy files
            const legacyList = document.getElementById('legacyMediaList');
            const legacySection = document.getElementById('legacyUploadsArea');
            legacyList.innerHTML = '';
            
            if (!data.media || data.media.length === 0) {
                legacySection.style.display = 'none';
            } else {
                legacySection.style.display = 'block';
                data.media.forEach(m => {
                    const div = document.createElement('div');
                    div.className = 'media-file-item';
                    
                    let sizeStr = 'N/A';
                    if (m.file_size) {
                        sizeStr = (m.file_size / (1024 * 1024)).toFixed(2) + ' MB';
                    }

                    div.innerHTML = `
                        <div class="media-file-info">
                            <span style="font-size: 16px;">📦</span>
                            <div>
                                <div class="media-file-name" title="${m.file_name || 'raw_package'}">${m.file_name || 'raw_package'}</div>
                                <div class="media-file-size">${sizeStr} | Stage: ${m.stage || 'Raw'}</div>
                            </div>
                        </div>
                        <div>
                            ${m.is_locked == 1 ? '<span class="lock-badge-legacy">Verified</span>' : ''}
                        </div>
                    `;
                    legacyList.appendChild(div);
                });
            }
        }

        async function toggleTask(id, checked) {
            try {
                await fetch('/current-system/api/studio/production/checklist/toggle', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({ task_id: id, is_completed: checked ? 1 : 0 })
                });
                loadActiveBooking();
            } catch(e) {
                console.error(e);
            }
        }

        async function submitInlineTask(e) {
            e.preventDefault();
            if (!activeBookingId) return alert('Select a booking first.');

            const category = document.getElementById('inline_task_category').value;
            const taskName = document.getElementById('inline_task_name').value.trim();

            if (!taskName) return;

            try {
                const res = await fetch('/current-system/api/studio/production/checklist/add', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({ 
                        booking_id: activeBookingId, 
                        source: activeSource, 
                        category, 
                        task_name: taskName 
                    })
                });
                document.getElementById('inline_task_name').value = '';
                loadActiveBooking();
            } catch(e) {
                console.error(e);
            }
        }

        async function cycleGearStatus(allocId, currentStatus) {
            let nextStatus = 'Allocated';
            if (currentStatus === 'Allocated') nextStatus = 'Checked Out';
            else if (currentStatus === 'Checked Out') nextStatus = 'Returned';
            else if (currentStatus === 'Returned') nextStatus = 'Allocated';

            try {
                await fetch('/current-system/api/studio/production/gear/status', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({ allocation_id: allocId, status: nextStatus })
                });
                loadActiveBooking();
            } catch(e) {
                console.error(e);
            }
        }

        async function submitGearForm(e) {
            e.preventDefault();
            const gearId = document.getElementById('alloc_gear_id').value;
            const quantity = document.getElementById('alloc_qty').value;

            try {
                await fetch('/current-system/api/studio/production/gear/allocate', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({ booking_id: activeBookingId, source: activeSource, gear_id: gearId, quantity })
                });
                closeModal('addGearModal');
                loadActiveBooking();
            } catch(e) {
                console.error(e);
            }
        }

        async function saveMediaLinks() {
            if (!activeBookingId) return;
            const rawLink = document.getElementById('raw_photos_link').value.trim();
            const editedLink = document.getElementById('edited_photos_link').value.trim();
            
            try {
                const res = await fetch('/current-system/api/studio/production/media/links', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({
                        booking_id: activeBookingId,
                        source: activeSource,
                        raw_photos_link: rawLink,
                        edited_photos_link: editedLink,
                        audit_status: currentBookingData.fulfillment.audit_status || 'Pending Review',
                        audit_notes: currentBookingData.fulfillment.audit_notes || ''
                    })
                });
                const data = await res.json();
                if (data.status === 'success') {
                    alert('Media storage links successfully updated.');
                    loadActiveBooking();
                } else {
                    alert('Error saving links: ' + data.message);
                }
            } catch(e) {
                console.error(e);
                alert('Connection error while saving links.');
            }
        }

        async function saveQualityAudit(e) {
            e.preventDefault();
            if (!activeBookingId) return;

            const auditStatus = document.getElementById('audit_status_select').value;
            const commentText = document.getElementById('audit_comment_input').value.trim();
            const photoInput = document.getElementById('audit_reference_photo');

            const formData = new FormData();
            formData.append('booking_id', activeBookingId);
            formData.append('source', activeSource);
            formData.append('audit_status', auditStatus);
            if (commentText) {
                formData.append('comment_text', commentText);
            }
            if (photoInput.files && photoInput.files.length) {
                for (let i = 0; i < photoInput.files.length; i++) {
                    formData.append('reference_images[]', photoInput.files[i]);
                }
            }

            const saveBtn = document.getElementById('save-audit-btn');
            saveBtn.disabled = true;
            saveBtn.textContent = 'Saving...';

            try {
                const res = await fetch('/current-system/api/studio/production/audit/save', {
                    method: 'POST',
                    body: formData
                });
                const data = await res.json();

                if (data.status !== 'success') {
                    alert(data.message || 'Error saving audit parameters.');
                    return;
                }

                updateBannerAuditStatus(data.audit_status);
                handleAuditStatusChange(data.audit_status);
                document.getElementById('audit_status_select').value = data.audit_status;

                if (currentBookingData && currentBookingData.fulfillment) {
                    currentBookingData.fulfillment.audit_status = data.audit_status;
                }

                if (data.comment) {
                    appendCommentCard(data.comment);
                    if (!currentBookingData.audit_comments) currentBookingData.audit_comments = [];
                    currentBookingData.audit_comments.push(data.comment);
                }

                document.getElementById('audit_comment_input').value = '';
                photoInput.value = '';

                if (data.audit_status === 'Approved for Client Delivery') {
                    const rawInput = document.getElementById('raw_photos_link');
                    const editedInput = document.getElementById('edited_photos_link');
                    const saveLinksBtn = document.getElementById('save-media-links-btn');
                    const lockNotice = document.getElementById('media-lock-notice');
                    rawInput.disabled = true;
                    editedInput.disabled = true;
                    saveLinksBtn.disabled = true;
                    saveLinksBtn.textContent = 'Links Locked (Approved)';
                    lockNotice.classList.remove('hidden');
                }
            } catch (err) {
                console.error(err);
                alert('Connection error while updating audit.');
            } finally {
                saveBtn.disabled = false;
                saveBtn.textContent = 'Save Audit Parameters';
            }
        }

        // Auto-select first booking on load
        window.onload = () => {
            const firstItem = document.querySelector('.booking-item');
            if (firstItem) {
                firstItem.click();
            }
        };
    </script>
</body>
</html>
