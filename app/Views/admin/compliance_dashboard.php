<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
    header("Location: /current-system/");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Compliance Dashboard | Heartifact</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #0d1117;
            color: #c9d1d9;
            font-family: 'Inter', sans-serif;
            padding: 40px;
            margin: 0;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        h1 {
            color: #ffffff;
            margin: 0;
        }

        .container {
            display: flex;
            gap: 20px;
        }

        .queue-panel {
            flex: 1;
            background-color: #161b22;
            border: 1px solid #30363d;
            border-radius: 8px;
            padding: 20px;
        }

        .review-panel {
            flex: 1;
            background-color: #161b22;
            border: 1px solid #30363d;
            border-radius: 8px;
            padding: 20px;
            display: none;
            /* hidden until an app is clicked */
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #30363d;
        }

        th {
            color: #8b949e;
            font-size: 12px;
            text-transform: uppercase;
        }

        tr {
            cursor: pointer;
            transition: background-color 0.2s;
        }

        tr:hover {
            background-color: #1c2128;
        }

        .badge {
            font-size: 12px;
            padding: 4px 8px;
            border-radius: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .badge-pending {
            background-color: #d29922;
            color: #ffffff;
        }

        .badge-revision {
            background-color: #da3633;
            color: #ffffff;
        }

        .doc-link {
            display: inline-block;
            margin-right: 15px;
            color: #58a6ff;
            text-decoration: none;
            padding: 10px;
            border: 1px solid #30363d;
            border-radius: 6px;
            margin-bottom: 10px;
        }

        .doc-link:hover {
            background-color: rgba(88, 166, 255, 0.1);
        }

        .history-box {
            background-color: #0d1117;
            border: 1px solid #30363d;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 13px;
            max-height: 150px;
            overflow-y: auto;
            color: #8b949e;
        }

        label,
        .section-label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 500;
            color: #ffffff;
        }

        textarea {
            width: 100%;
            padding: 12px;
            background-color: #0d1117;
            border: 1px solid #30363d;
            color: #c9d1d9;
            border-radius: 6px;
            font-family: 'Inter', sans-serif;
            box-sizing: border-box;
            resize: vertical;
            min-height: 100px;
            margin-bottom: 20px;
        }

        textarea:focus {
            outline: none;
            border-color: #58a6ff;
        }

        .btn-group {
            display: flex;
            gap: 10px;
        }

        button {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.2s;
            flex: 1;
        }

        button:hover {
            opacity: 0.9;
        }

        .btn-approve {
            background-color: #238636;
            color: white;
        }

        .btn-revise {
            background-color: #da3633;
            color: white;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>Admin Compliance Queue</h1>
        <a href="/current-system/admin" style="color:#58a6ff; text-decoration:none;">← Back to Admin Home</a>
    </div>

    <div class="container">
        <!-- Queue Panel -->
        <div class="queue-panel">
            <table>
                <thead>
                    <tr>
                        <th>Applicant</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody id="queueBody">
                    <tr>
                        <td colspan="4">Loading queue...</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Review Panel -->
        <div class="review-panel" id="reviewPanel">
            <h2 id="rName" style="margin-top:0;">Applicant Name</h2>
            <p style="color:#8b949e; margin-top:-10px; margin-bottom:20px;" id="rRole">Role</p>

            <div id="historyContainer" style="display:none;">
                <span class="section-label">Previous Admin Notes</span>
                <div class="history-box" id="rHistory"></div>
            </div>

            <span class="section-label">General Profile & Business Info</span>
            <div id="rProfile"
                style="margin-bottom: 20px; font-size: 14px; background-color: #0d1117; padding: 15px; border-radius: 6px; border: 1px solid #30363d; line-height: 1.6;">
            </div>

            <span class="section-label">Submitted Documents</span>
            <div id="rDocs" style="margin-bottom: 20px;"></div>

            <label for="adminNotes">Decision / Admin Notes</label>
            <textarea id="adminNotes" placeholder="Enter reason for revision... (Leave blank if approving)"></textarea>

            <div class="btn-group">
                <button class="btn-approve" onclick="submitDecision('approve')">Approve Application</button>
                <button class="btn-revise" onclick="submitDecision('revision')">Request Revision</button>
            </div>
        </div>
    </div>

    <script>
        let currentAppId = null;
        let applicationsData = [];

        document.addEventListener('DOMContentLoaded', fetchQueue);

        async function fetchQueue() {
            try {
                const res = await fetch('/current-system/api/admin/compliance/list');
                const data = await res.json();
                applicationsData = data;

                const tbody = document.getElementById('queueBody');
                tbody.innerHTML = '';

                if (data.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="4">No pending applications.</td></tr>';
                    return;
                }

                data.forEach(app => {
                    const badgeClass = app.status === 'revision' ? 'badge-revision' : 'badge-pending';
                    const date = new Date(app.last_updated).toLocaleDateString();

                    const tr = document.createElement('tr');
                    tr.onclick = () => loadReview(app);
                    tr.innerHTML = `
                        <td><strong>${app.name}</strong><br><span style="font-size:12px; color:#8b949e;">${app.email}</span></td>
                        <td>${app.role_requested}</td>
                        <td><span class="badge ${badgeClass}">${app.status}</span></td>
                        <td>${date}</td>
                    `;
                    tbody.appendChild(tr);
                });
            } catch (err) {
                console.error('Error fetching queue', err);
            }
        }

        function loadReview(app) {
            currentAppId = app.id;
            document.getElementById('reviewPanel').style.display = 'block';
            document.getElementById('rName').textContent = app.name;
            document.getElementById('rRole').textContent = `Applying for: ${app.role_requested.replace('_', ' ')}`;

            // History
            if (app.admin_notes) {
                document.getElementById('historyContainer').style.display = 'block';
                document.getElementById('rHistory').innerHTML = app.admin_notes.replace(/\n/g, '<br>');
            } else {
                document.getElementById('historyContainer').style.display = 'none';
            }

            // Profile
            const profileDiv = document.getElementById('rProfile');
            const profile = app.profile_json ? JSON.parse(app.profile_json) : {};
            profileDiv.innerHTML = `
                <strong>Business Name:</strong> ${profile.business_name || 'N/A'}<br>
                <strong>Contact Details:</strong> ${profile.contact_details || 'N/A'}<br>
                <strong>Region:</strong> ${profile.region || 'N/A'}<br>
                <strong>Province:</strong> ${profile.province || 'N/A'}<br>
                <strong>City:</strong> ${profile.city || 'N/A'}<br>
                <strong>Barangay:</strong> ${profile.barangay || 'N/A'}<br>
                <strong>Postal Code:</strong> ${profile.postal_code || 'N/A'}<br>
                <strong>Street Address:</strong> ${profile.street_address || 'N/A'}
            `;
            profileDiv.style.display = 'block';

            // Docs
            const docs = JSON.parse(app.documents_json);
            const docsDiv = document.getElementById('rDocs');
            docsDiv.innerHTML = '';
            for (const [key, path] of Object.entries(docs)) {
                // Determine web path by stripping absolute directory path.
                // Assuming XAMPP structure: htdocs/current-system/storage/compliance/...
                const webPath = path.substring(path.indexOf('/storage/compliance/'));
                const a = document.createElement('a');
                a.href = `/current-system${webPath}`;
                a.target = '_blank';
                a.className = 'doc-link';
                a.textContent = `View ${key.toUpperCase()}`;
                docsDiv.appendChild(a);
            }

            document.getElementById('adminNotes').value = '';
        }

        async function submitDecision(action) {
            if (!currentAppId) return;

            const notes = document.getElementById('adminNotes').value;
            if (action === 'revision' && !notes.trim()) {
                alert('Admin notes are required when requesting a revision.');
                return;
            }

            if (!confirm(`Are you sure you want to ${action} this application?`)) return;

            try {
                const res = await fetch('/current-system/api/admin/compliance/review', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        application_id: currentAppId,
                        action: action,
                        admin_notes: notes
                    })
                });
                const result = await res.json();

                if (result.status === 'success') {
                    alert(result.message);
                    document.getElementById('reviewPanel').style.display = 'none';
                    currentAppId = null;
                    fetchQueue(); // Refresh queue
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (err) {
                console.error(err);
                alert('An error occurred.');
            }
        }
    </script>
</body>

</html>