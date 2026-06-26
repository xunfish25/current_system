<?php
/**
 * Notification bell dropdown — studio admin or customer.
 * Set $notifRole = 'studio_admin' | 'customer' before include.
 */
$notifRole = $notifRole ?? 'studio_admin';
$notifTitle = $notifTitle ?? ($notifRole === 'customer' ? 'Your Notifications' : 'Automated Alerts');
$enableToasts = $enableToasts ?? ($notifRole === 'studio_admin');
$suffix = str_replace('_', '-', $notifRole);
$uid = 'notif-' . $suffix;
?>
<div class="notif-bell-wrap" id="<?= $uid ?>-wrap" data-notif-role="<?= htmlspecialchars($notifRole) ?>">
    <button type="button" class="notif-bell-btn" id="<?= $uid ?>-btn" aria-label="Notifications" aria-expanded="false">
        <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.89 2 2 2zm6-6v-5c0-3.07-1.64-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v.68C7.63 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2z"/></svg>
        <span class="notif-badge" id="<?= $uid ?>-badge" style="display:none;">0</span>
    </button>
</div>
<?php if ($enableToasts): ?>
<div class="studio-toast-stack" id="<?= $uid ?>-toast-stack"></div>
<?php endif; ?>

<style>
.notif-bell-wrap {
    position: relative;
    display: inline-flex;
    align-items: center;
    margin-right: var(--spacing-md, 12px);
    z-index: 210;
}
.notif-bell-btn {
    position: relative;
    background: rgba(16,185,129,0.08);
    border: 1px solid rgba(16,185,129,0.25);
    color: var(--accent-primary, #10b981);
    border-radius: 10px;
    width: 40px;
    height: 40px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
}
.notif-bell-btn:hover,
.notif-bell-btn.open {
    background: rgba(16,185,129,0.15);
    border-color: var(--accent-primary, #10b981);
}
.notif-badge {
    position: absolute;
    top: -4px;
    right: -4px;
    background: #ef4444;
    color: #fff;
    font-size: 10px;
    font-weight: 700;
    min-width: 18px;
    height: 18px;
    border-radius: 999px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 4px;
    pointer-events: none;
}
/* Fixed portal dropdown — escapes viewport overflow clipping */
.notif-dropdown-portal {
    position: fixed;
    width: 360px;
    max-width: calc(100vw - 24px);
    background: #111;
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 14px;
    box-shadow: 0 24px 60px rgba(0,0,0,0.65);
    z-index: 10050;
    overflow: hidden;
    display: none;
    animation: notifDropIn 0.2s cubic-bezier(0.16,1,0.3,1);
}
.notif-dropdown-portal.open { display: block; }
.notif-dropdown-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 16px;
    border-bottom: 1px solid rgba(255,255,255,0.08);
    font-size: 13px;
    font-weight: 700;
    color: var(--accent-primary, #10b981);
    background: rgba(16,185,129,0.05);
}
.notif-mark-all {
    background: none;
    border: none;
    color: #8b949e;
    font-size: 11px;
    cursor: pointer;
    font-weight: 600;
}
.notif-mark-all:hover { color: #fff; }
.notif-dropdown-body {
    max-height: 350px;
    overflow-y: auto;
    padding: 8px;
}
.notif-item {
    padding: 12px;
    border-radius: 10px;
    margin-bottom: 6px;
    cursor: pointer;
    border: 1px solid rgba(255,255,255,0.05);
    background: rgba(255,255,255,0.02);
    transition: background 0.15s;
}
.notif-item:hover { background: rgba(16,185,129,0.06); border-color: rgba(16,185,129,0.2); }
.notif-item.unread { border-left: 3px solid var(--accent-primary, #10b981); }
.notif-item .notif-title { font-size: 13px; font-weight: 700; color: #f0f0f0; margin-bottom: 4px; }
.notif-item .notif-msg { font-size: 12px; color: #9ca3af; line-height: 1.45; }
.notif-item .notif-msg a { color: #10b981; font-weight: 700; text-decoration: none; }
.notif-item .notif-msg a:hover { text-decoration: underline; }
.notif-item .notif-meta { font-size: 10px; color: #6b7280; margin-top: 6px; text-transform: uppercase; letter-spacing: 0.4px; }
.notif-item .notif-tier-high { color: #f59e0b; font-weight: 700; }
.notif-item .notif-type-payment { color: #10b981; font-weight: 700; }
.notif-item .notif-type-booking { color: #58a6ff; font-weight: 700; }
.notif-empty { text-align: center; padding: 24px; color: #6b7280; font-size: 13px; }
.studio-toast-stack {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 10060;
    display: flex;
    flex-direction: column;
    gap: 10px;
    pointer-events: none;
}
.studio-toast {
    pointer-events: auto;
    min-width: 320px;
    max-width: 420px;
    background: #111;
    border: 1px solid rgba(16,185,129,0.35);
    border-left: 4px solid #10b981;
    border-radius: 12px;
    padding: 16px 18px;
    box-shadow: 0 12px 40px rgba(0,0,0,0.45);
    animation: toastSlideIn 0.35s cubic-bezier(0.16,1,0.3,1);
}
.studio-toast.high { border-left-color: #f59e0b; border-color: rgba(245,158,11,0.35); }
.studio-toast h4 { margin: 0 0 6px; font-size: 14px; color: #10b981; }
.studio-toast.high h4 { color: #f59e0b; }
.studio-toast p { margin: 0; font-size: 13px; color: #d1d5db; line-height: 1.45; }
.studio-toast button {
    margin-top: 10px;
    background: rgba(16,185,129,0.12);
    border: 1px solid rgba(16,185,129,0.3);
    color: #10b981;
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
}
@keyframes notifDropIn {
    from { opacity: 0; transform: translateY(-6px); }
    to { opacity: 1; transform: translateY(0); }
}
@keyframes toastSlideIn {
    from { opacity: 0; transform: translateX(24px); }
    to { opacity: 1; transform: translateX(0); }
}
</style>

<script>
(function initNotificationBell() {
    const wrap = document.getElementById('<?= $uid ?>-wrap');
    if (!wrap) return;

    const role = wrap.dataset.notifRole || 'studio_admin';
    const bellBtn = document.getElementById('<?= $uid ?>-btn');
    const badge = document.getElementById('<?= $uid ?>-badge');
    const toastStack = document.getElementById('<?= $uid ?>-toast-stack');

    let dropdown = document.getElementById('<?= $uid ?>-portal');
    if (!dropdown) {
        dropdown = document.createElement('div');
        dropdown.id = '<?= $uid ?>-portal';
        dropdown.className = 'notif-dropdown-portal';
        dropdown.innerHTML = `
            <div class="notif-dropdown-head">
                <span><?= htmlspecialchars($notifTitle) ?></span>
                <button type="button" class="notif-mark-all" id="<?= $uid ?>-mark-all">Mark all read</button>
            </div>
            <div class="notif-dropdown-body" id="<?= $uid ?>-list">
                <div class="notif-empty">No notifications yet.</div>
            </div>
        `;
        document.body.appendChild(dropdown);
    }
    const listEl = document.getElementById('<?= $uid ?>-list');
    const markAll = document.getElementById('<?= $uid ?>-mark-all');

    function positionDropdown() {
        const rect = bellBtn.getBoundingClientRect();
        dropdown.style.top = Math.round(rect.bottom + 8) + 'px';
        dropdown.style.right = Math.round(window.innerWidth - rect.right) + 'px';
        dropdown.style.left = 'auto';
    }

    function closeDropdown() {
        dropdown.classList.remove('open');
        bellBtn.classList.remove('open');
        bellBtn.setAttribute('aria-expanded', 'false');
    }

    bellBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        const isOpen = dropdown.classList.contains('open');
        if (isOpen) {
            closeDropdown();
        } else {
            positionDropdown();
            dropdown.classList.add('open');
            bellBtn.classList.add('open');
            bellBtn.setAttribute('aria-expanded', 'true');
            loadNotifications();
        }
    });

    dropdown.addEventListener('click', (e) => e.stopPropagation());
    document.addEventListener('click', (e) => {
        if (!wrap.contains(e.target) && !dropdown.contains(e.target)) closeDropdown();
    });
    window.addEventListener('resize', () => { if (dropdown.classList.contains('open')) positionDropdown(); });
    window.addEventListener('scroll', () => { if (dropdown.classList.contains('open')) positionDropdown(); }, true);

    markAll?.addEventListener('click', async (e) => {
        e.stopPropagation();
        await fetch('/current-system/api/notifications/mark-all-read', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({ role })
        });
        loadNotifications();
        updateBadge();
    });

    function typeLabel(n) {
        const t = n.notification_type || 'session_reminder';
        if (t === 'payment_success') return '<span class="notif-type-payment">Payment</span>';
        if (t === 'payment_balance') return '<span class="notif-type-payment">Balance Paid</span>';
        if (t === 'booking_confirmed') return '<span class="notif-type-booking">Booking</span>';
        if (n.priority === 'high' || n.tier === '2h') return '<span class="notif-tier-high">HIGH · 2H</span>';
        if (n.tier === '48h') return '48h Reminder';
        if (n.tier === '24h') return '24h Reminder';
        return 'Update';
    }

    async function loadNotifications() {
        try {
            const res = await fetch('/current-system/api/notifications/list?role=' + encodeURIComponent(role));
            const data = await res.json();
            if (data.status !== 'success' || !data.notifications?.length) {
                listEl.innerHTML = '<div class="notif-empty">No notifications yet.</div>';
                return;
            }
            listEl.innerHTML = data.notifications.map(n => {
                const body = n.message_html
                    ? n.message_html
                    : escapeHtml(n.message);
                return `
                <div class="notif-item ${n.is_read == 0 ? 'unread' : ''}" data-id="${n.id}">
                    <div class="notif-title">${escapeHtml(n.title)}</div>
                    <div class="notif-msg">${body}</div>
                    <div class="notif-meta">${typeLabel(n)} · ${formatDate(n.created_at)}</div>
                </div>`;
            }).join('');
            listEl.querySelectorAll('.notif-item').forEach(el => {
                el.addEventListener('click', async () => {
                    const id = el.dataset.id;
                    await fetch('/current-system/api/notifications/mark-read', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: new URLSearchParams({ notification_id: id })
                    });
                    el.classList.remove('unread');
                    updateBadge();
                    if (role === 'customer' && el.querySelector('a[href*="bookings"]')) {
                        closeDropdown();
                    }
                });
            });
        } catch (e) {}
    }

    async function updateBadge() {
        try {
            const res = await fetch('/current-system/api/notifications/unread-count?role=' + encodeURIComponent(role));
            const data = await res.json();
            const count = data.count || 0;
            if (count > 0) {
                badge.textContent = count > 99 ? '99+' : count;
                badge.style.display = 'flex';
            } else {
                badge.style.display = 'none';
            }
        } catch (e) {}
    }

    const shownToasts = new Set();
    async function pollToasts() {
        if (!toastStack || role !== 'studio_admin') return;
        try {
            const res = await fetch('/current-system/api/notifications/pending-toasts');
            const data = await res.json();
            (data.toasts || []).forEach(t => {
                if (shownToasts.has(t.id)) return;
                shownToasts.add(t.id);
                const el = document.createElement('div');
                el.className = 'studio-toast high';
                el.innerHTML = `
                    <h4>🔔 ${escapeHtml(t.title)}</h4>
                    <p>${escapeHtml(t.message)}</p>
                    <button type="button">Dismiss</button>
                `;
                el.querySelector('button').onclick = async () => {
                    await fetch('/current-system/api/notifications/dismiss-toast', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: new URLSearchParams({ notification_id: t.id })
                    });
                    el.remove();
                    updateBadge();
                };
                toastStack.appendChild(el);
            });
        } catch (e) {}
    }

    function escapeHtml(s) {
        const d = document.createElement('div');
        d.textContent = s || '';
        return d.innerHTML;
    }
    function formatDate(s) {
        try { return new Date(s).toLocaleString(undefined, { month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' }); }
        catch (e) { return s; }
    }

    updateBadge();
    loadNotifications();
    pollToasts();
    setInterval(updateBadge, 30000);
    setInterval(pollToasts, 15000);
    setInterval(loadNotifications, 60000);
})();
</script>
