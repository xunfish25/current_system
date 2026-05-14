<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Chats | Heartifact</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #050505;
            --surface: #0d1117;
            --border: rgba(255, 255, 255, 0.1);
            --text: #f0f0f0;
            --muted: #8b949e;
            --accent: #10b981;
            --accent-muted: rgba(16, 185, 129, 0.15);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { background: var(--bg); color: var(--text); font-family: 'Inter', sans-serif; height: 100vh; display: flex; flex-direction: column; }

        /* ── Nav ── */
        nav { background: #0a0a0a; border-bottom: 1px solid var(--border); padding: 16px 40px; display: flex; align-items: center; justify-content: space-between; }
        .brand { font-size: 22px; font-weight: 700; background: linear-gradient(to right, var(--accent), #059669); -webkit-background-clip: text; -webkit-text-fill-color: transparent; text-decoration: none; }
        .nav-links { display: flex; gap: 24px; }
        .nav-link { color: var(--muted); text-decoration: none; font-size: 14px; transition: color .2s; }
        .nav-link:hover, .nav-link.active { color: #fff; }

        /* ── Layout ── */
        .chat-container { flex: 1; display: grid; grid-template-columns: 350px 1fr; overflow: hidden; }
        
        /* ── Sidebar ── */
        .sidebar { border-right: 1px solid var(--border); background: #080808; display: flex; flex-direction: column; }
        .sidebar-header { padding: 24px; border-bottom: 1px solid var(--border); }
        .sidebar-header h2 { font-size: 18px; font-weight: 700; }
        .conversation-list { flex: 1; overflow-y: auto; }
        .conv-item { padding: 16px 20px; display: flex; gap: 12px; cursor: pointer; transition: background .2s; border-bottom: 1px solid rgba(255,255,255,0.02); }
        .conv-item:hover { background: rgba(255,255,255,0.03); }
        .conv-item.active { background: var(--accent-muted); border-right: 3px solid var(--accent); }
        .conv-avatar { width: 48px; height: 48px; border-radius: 12px; background: #222; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
        .conv-info { flex: 1; overflow: hidden; }
        .conv-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px; }
        .conv-name { font-size: 14px; font-weight: 700; color: #fff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .conv-time { font-size: 11px; color: var(--muted); }
        .conv-msg { font-size: 13px; color: var(--muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: flex; align-items: center; gap: 6px; }
        .unread-dot { width: 8px; height: 8px; background: var(--accent); border-radius: 50%; flex-shrink: 0; }
        .waiting-badge { font-size: 10px; color: var(--accent); font-weight: 700; text-transform: uppercase; letter-spacing: .5px; }

        /* ── Main Chat ── */
        .chat-view { display: flex; flex-direction: column; background: #050505; }
        .chat-view-header { padding: 18px 30px; border-bottom: 1px solid var(--border); display: flex; align-items: center; gap: 15px; background: #0a0a0a; }
        .chat-view-name { font-size: 16px; font-weight: 700; }
        
        .messages-area { flex: 1; padding: 30px; overflow-y: auto; display: flex; flex-direction: column; gap: 12px; background: radial-gradient(circle at top right, #0a0a0a, #050505); }
        .msg { max-width: 70%; padding: 12px 18px; border-radius: 18px; font-size: 14px; line-height: 1.5; position: relative; }
        .msg.me { align-self: flex-end; background: var(--accent); color: #fff; border-bottom-right-radius: 4px; }
        .msg.them { align-self: flex-start; background: #222; color: #f0f0f0; border-bottom-left-radius: 4px; }
        .msg-time { display: block; font-size: 10px; margin-top: 6px; opacity: 0.6; }

        .chat-input-row { padding: 20px 30px; border-top: 1px solid var(--border); display: flex; gap: 12px; background: #080808; }
        .input-box { flex: 1; background: #111; border: 1px solid #333; border-radius: 12px; padding: 12px 16px; color: #fff; font-size: 14px; outline: none; }
        .send-btn { background: var(--accent); color: #fff; border: none; padding: 0 20px; border-radius: 12px; font-weight: 700; cursor: pointer; transition: opacity .2s; }
        .send-btn:hover { opacity: .9; }

        .empty-chat { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; color: var(--muted); gap: 15px; }
        .empty-chat svg { width: 64px; height: 64px; fill: #222; }
    </style>
</head>
<body>

<nav>
    <a href="/current-system/homepage" class="brand">Heartifact</a>
    <div class="nav-links">
        <a href="/current-system/homepage" class="nav-link">Studios</a>
        <a href="/current-system/bookings" class="nav-link">My Bookings</a>
        <a href="/current-system/chats" class="nav-link active">Chats</a>
    </div>
</nav>

<div class="chat-container">
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>Inquiries</h2>
        </div>
        <div id="convList" class="conversation-list">
            <!-- Conversations will load here -->
        </div>
    </div>

    <!-- Main Chat Area -->
    <div id="chatView" class="chat-view">
        <div class="empty-chat">
            <svg viewBox="0 0 24 24"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/></svg>
            <p>Select a studio to view conversation</p>
        </div>
    </div>
</div>

<script>
    let activePeerId = null;
    let pollInterval = null;
    const MY_ID = <?= $_SESSION['user_id'] ?>;

    async function loadConversations() {
        try {
            const res = await fetch('/current-system/api/messaging/conversations');
            const r = await res.json();
            if (r.status === 'success') {
                renderConversations(r.data);
            }
        } catch (e) { console.error(e); }
    }

    function renderConversations(convs) {
        window.allConversations = convs;
        const list = document.getElementById('convList');
        list.innerHTML = convs.map(c => {
            const isWaiting = c.sender_id == MY_ID;
            const hasUnread = !isWaiting && c.is_read == 0;
            const name = c.studio_name || (c.first_name + ' ' + c.last_name);
            
            return `
                <div class="conv-item ${c.peer_id == activePeerId ? 'active' : ''}" onclick="selectConversation(${c.peer_id})">
                    <div class="conv-avatar">📸</div>
                    <div class="conv-info">
                        <div class="conv-top">
                            <span class="conv-name">${name}</span>
                            <span class="conv-time">${formatTime(c.timestamp)}</span>
                        </div>
                        <div class="conv-msg">
                            ${hasUnread ? '<div class="unread-dot"></div>' : ''}
                            <span style="flex:1; overflow:hidden; text-overflow:ellipsis;">${c.last_message}</span>
                            ${isWaiting ? '<span class="waiting-badge">Waiting</span>' : ''}
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }

    function formatTime(ts) {
        const d = new Date(ts);
        const now = new Date();
        if (d.toDateString() === now.toDateString()) {
            return d.toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'});
        }
        return d.toLocaleDateString([], {month:'short', day:'numeric'});
    }

    function selectConversation(id) {
        activePeerId = id;
        const conv = window.allConversations.find(c => c.peer_id == id);
        const name = conv ? (conv.studio_name || (conv.first_name + ' ' + conv.last_name)) : 'Unknown';
        
        loadConversations(); // refresh unread state
        
        const view = document.getElementById('chatView');
        view.innerHTML = `
            <div class="chat-view-header">
                <div class="conv-avatar" style="width:36px; height:36px; font-size:16px">📸</div>
                <div class="chat-view-name">${name}</div>
            </div>
            <div id="msgArea" class="messages-area"></div>
            <div class="chat-input-row">
                <input type="text" id="msgInput" class="input-box" placeholder="Type a message..." onkeypress="if(event.key==='Enter') sendMsg()">
                <button class="send-btn" onclick="sendMsg()">Send</button>
            </div>
        `;
        
        loadHistory();
        startPolling();
        markRead(id);
    }

    async function loadHistory() {
        if (!activePeerId) return;
        try {
            const res = await fetch(`/current-system/api/messaging/history?other_user_id=${activePeerId}`);
            const r = await res.json();
            if (r.status === 'success') {
                renderMessages(r.data);
            }
        } catch (e) { console.error(e); }
    }

    function renderMessages(msgs) {
        const area = document.getElementById('msgArea');
        if (!area) return;
        
        const wasBottom = area.scrollHeight - area.scrollTop <= area.clientHeight + 100;
        area.innerHTML = msgs.map(m => `
            <div class="msg ${m.sender_id == MY_ID ? 'me' : 'them'}">
                ${m.message_text}
                <span class="msg-time">${new Date(m.timestamp).toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'})}</span>
            </div>
        `).join('');
        
        if (wasBottom) area.scrollTop = area.scrollHeight;
    }

    async function sendMsg() {
        const inp = document.getElementById('msgInput');
        const text = inp.value.trim();
        if (!text || !activePeerId) return;
        
        inp.value = '';
        const fd = new FormData();
        fd.append('receiver_id', activePeerId);
        fd.append('message_text', text);
        
        try {
            const res = await fetch('/current-system/api/messaging/send', { method: 'POST', body: fd });
            const r = await res.json();
            if (r.status === 'success') {
                loadHistory();
                loadConversations();
            }
        } catch (e) { console.error(e); }
    }

    async function markRead(id) {
        const fd = new FormData();
        fd.append('other_user_id', id);
        fetch('/current-system/api/messaging/mark-read', { method: 'POST', body: fd });
    }

    function startPolling() {
        if (pollInterval) clearInterval(pollInterval);
        pollInterval = setInterval(loadHistory, 3000);
    }

    window.onload = loadConversations;
</script>

</body>
</html>
