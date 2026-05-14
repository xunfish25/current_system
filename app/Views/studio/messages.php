<?php
// We need to fetch the studio name for the header
$businessName = $entity['name'] ?? 'Studio';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inquiries | <?= htmlspecialchars($businessName) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #050505;
            --surface: rgba(22, 22, 26, 0.85);
            --border: rgba(255, 255, 255, 0.1);
            --text: #f0f0f0;
            --muted: #9ca3af;
            --accent: #10b981;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { background-color: var(--bg); color: var(--text); font-family: 'Inter', sans-serif; height: 100vh; display: flex; flex-direction: column; }

        .header { background: var(--surface); backdrop-filter: blur(12px); border-bottom: 1px solid var(--border); padding: 18px 40px; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { font-size: 20px; font-weight: 600; }
        .back-link { color: var(--accent); text-decoration: none; font-size: 14px; font-weight: 600; }

        .inbox-container { flex: 1; display: grid; grid-template-columns: 380px 1fr; overflow: hidden; }
        
        .sidebar { border-right: 1px solid var(--border); background: rgba(10,10,10,0.4); display: flex; flex-direction: column; }
        .sidebar-search { padding: 20px; border-bottom: 1px solid var(--border); }
        .sidebar-search input { width: 100%; background: #111; border: 1px solid var(--border); border-radius: 10px; padding: 10px 15px; color: #fff; outline: none; }
        
        .conv-list { flex: 1; overflow-y: auto; }
        .conv-item { padding: 20px; border-bottom: 1px solid rgba(255,255,255,0.03); cursor: pointer; transition: background 0.2s; display: flex; gap: 15px; }
        .conv-item:hover { background: rgba(16, 185, 129, 0.05); }
        .conv-item.active { background: rgba(16, 185, 129, 0.1); border-right: 4px solid var(--accent); }
        .avatar { width: 50px; height: 50px; border-radius: 14px; background: #222; display: flex; align-items: center; justify-content: center; font-size: 22px; flex-shrink: 0; }
        .conv-body { flex: 1; min-width: 0; }
        .conv-header { display: flex; justify-content: space-between; margin-bottom: 5px; }
        .conv-name { font-weight: 700; font-size: 14px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .conv-time { font-size: 11px; color: var(--muted); }
        .conv-last { font-size: 13px; color: var(--muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .unread-dot { width: 10px; height: 10px; background: var(--accent); border-radius: 50%; margin-top: 5px; }

        .chat-area { display: flex; flex-direction: column; background: #050505; }
        .chat-header { padding: 20px 30px; border-bottom: 1px solid var(--border); background: #080808; display: flex; align-items: center; gap: 15px; }
        .messages-pane { flex: 1; padding: 30px; overflow-y: auto; display: flex; flex-direction: column; gap: 12px; }
        
        .msg { max-width: 75%; padding: 12px 18px; border-radius: 18px; font-size: 14px; line-height: 1.5; }
        .msg.me { align-self: flex-end; background: #222; color: #fff; border-bottom-right-radius: 4px; }
        .msg.them { align-self: flex-start; background: #064e3b; color: #fff; border-bottom-left-radius: 4px; }
        .msg-time { display: block; font-size: 10px; margin-top: 5px; opacity: 0.6; }

        .input-row { padding: 20px 30px; border-top: 1px solid var(--border); display: flex; gap: 15px; background: #080808; }
        .text-input { flex: 1; background: #111; border: 1px solid var(--border); border-radius: 12px; padding: 12px 20px; color: #fff; outline: none; }
        .send-btn { background: var(--accent); color: #fff; border: none; padding: 0 25px; border-radius: 12px; font-weight: 700; cursor: pointer; }

        .empty-state { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; color: var(--muted); }
        .empty-state svg { width: 80px; height: 80px; fill: #111; margin-bottom: 20px; }
    </style>
</head>
<body>

<div class="header">
    <h1>Inbox · <?= htmlspecialchars($businessName) ?></h1>
    <a href="/current-system/studio/dashboard" class="back-link">← Back to Dashboard</a>
</div>

<div class="inbox-container">
    <div class="sidebar">
        <div class="sidebar-search">
            <input type="text" placeholder="Search inquiries...">
        </div>
        <div id="convList" class="conv-list">
            <!-- Loading... -->
        </div>
    </div>

    <div id="chatArea" class="chat-area">
        <div class="empty-state">
            <svg viewBox="0 0 24 24"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/></svg>
            <p>Select an inquiry to start messaging</p>
        </div>
    </div>
</div>

<script>
    let activePeerId = null;
    let pollInterval = null;
    const MY_ID = <?= $_SESSION['user_id'] ?>;

    async function loadConvs() {
        try {
            const res = await fetch('/current-system/api/messaging/conversations');
            const r = await res.json();
            if (r.status === 'success') {
                renderConvs(r.data);
            }
        } catch(e) {}
    }

    function renderConvs(convs) {
        window.allConversations = convs;
        const list = document.getElementById('convList');
        list.innerHTML = convs.map(c => `
            <div class="conv-item ${c.peer_id == activePeerId ? 'active' : ''}" onclick="selectConv(${c.peer_id})">
                <div class="avatar">👤</div>
                <div class="conv-body">
                    <div class="conv-header">
                        <span class="conv-name">${c.first_name} ${c.last_name}</span>
                        <span class="conv-time">${formatTime(c.timestamp)}</span>
                    </div>
                    <div class="conv-last">${c.last_message}</div>
                </div>
                ${(c.sender_id != MY_ID && c.is_read == 0) ? '<div class="unread-dot"></div>' : ''}
            </div>
        `).join('');
    }

    function formatTime(ts) {
        const d = new Date(ts);
        const now = new Date();
        return d.toDateString() === now.toDateString() ? d.toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'}) : d.toLocaleDateString([], {month:'short', day:'numeric'});
    }

    function selectConv(id) {
        activePeerId = id;
        const conv = window.allConversations.find(c => c.peer_id == id);
        const name = conv ? (conv.first_name + ' ' + conv.last_name) : 'Unknown';

        loadConvs();
        const area = document.getElementById('chatArea');
        area.innerHTML = `
            <div class="chat-header">
                <div class="avatar" style="width:36px; height:36px; font-size:16px">👤</div>
                <div class="chat-name"><b>${name}</b></div>
            </div>
            <div id="msgPane" class="messages-pane"></div>
            <div class="input-row">
                <input type="text" id="msgInp" class="text-input" placeholder="Type a reply..." onkeypress="if(event.key==='Enter') sendReply()">
                <button class="send-btn" onclick="sendReply()">Send Reply</button>
            </div>
        `;
        loadHistory();
        startPoll();
        markRead(id);
    }

    async function loadHistory() {
        if (!activePeerId) return;
        try {
            const res = await fetch(`/current-system/api/messaging/history?other_user_id=${activePeerId}`);
            const r = await res.json();
            if (r.status === 'success') {
                const pane = document.getElementById('msgPane');
                const wasAtBottom = pane.scrollHeight - pane.scrollTop <= pane.clientHeight + 100;
                pane.innerHTML = r.data.map(m => `
                    <div class="msg ${m.sender_id == MY_ID ? 'me' : 'them'}">
                        ${m.message_text}
                        <span class="msg-time">${new Date(m.timestamp).toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'})}</span>
                    </div>
                `).join('');
                if (wasAtBottom) pane.scrollTop = pane.scrollHeight;
            }
        } catch(e) {}
    }

    async function sendReply() {
        const inp = document.getElementById('msgInp');
        const txt = inp.value.trim();
        if (!txt || !activePeerId) return;
        inp.value = '';
        const fd = new FormData();
        fd.append('receiver_id', activePeerId);
        fd.append('message_text', txt);
        await fetch('/current-system/api/messaging/send', { method: 'POST', body: fd });
        loadHistory();
        loadConvs();
    }

    function markRead(id) {
        const fd = new FormData();
        fd.append('other_user_id', id);
        fetch('/current-system/api/messaging/mark-read', { method: 'POST', body: fd });
    }

    function startPoll() {
        if (pollInterval) clearInterval(pollInterval);
        pollInterval = setInterval(loadHistory, 3000);
    }

    window.onload = loadConvs;
</script>

</body>
</html>
