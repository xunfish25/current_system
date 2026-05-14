<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recruitment Management | Heartifact</title>
    <!-- Use Google Fonts (Inter) for refined typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-base: #0d1117;
            --bg-surface: #161b22;
            --bg-surface-hover: #21262d;
            --border-muted: #30363d;
            --text-primary: #c9d1d9;
            --text-secondary: #8b949e;
            --accent: #58a6ff;
            --accent-hover: #3182ce;
            --success: #2ea043;
            --success-hover: #238636;
            --danger: #da3633;
            --danger-hover: #b3261e;
        }

        body {
            background-color: var(--bg-base);
            color: var(--text-primary);
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 40px;
            display: flex;
            justify-content: center;
        }

        .dashboard {
            width: 100%;
            max-width: 1000px;
        }

        .header {
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 28px;
            font-weight: 600;
            color: #ffffff;
            margin: 0 0 8px 0;
        }

        .header p {
            color: var(--text-secondary);
            margin: 0;
            font-size: 15px;
        }

        .card {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-muted);
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
            transition: transform 0.2s, box-shadow 0.2s;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.4);
            border-color: #484f58;
        }

        .applicant-info h3 {
            margin: 0 0 8px 0;
            font-size: 18px;
            color: #ffffff;
        }

        .applicant-info p {
            margin: 0;
            font-size: 14px;
            color: var(--text-secondary);
        }

        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
            background-color: rgba(88, 166, 255, 0.15);
            color: var(--accent);
            margin-top: 10px;
        }

        .actions {
            display: flex;
            gap: 12px;
        }

        button {
            font-family: 'Inter', sans-serif;
            font-weight: 500;
            font-size: 14px;
            padding: 8px 16px;
            border-radius: 6px;
            border: 1px solid transparent;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-primary {
            background-color: var(--accent);
            color: #ffffff;
        }

        .btn-primary:hover {
            background-color: var(--accent-hover);
        }

        .btn-success {
            background-color: var(--success);
            color: #ffffff;
        }

        .btn-success:hover {
            background-color: var(--success-hover);
        }

        .btn-danger {
            background-color: transparent;
            border-color: var(--border-muted);
            color: var(--danger);
        }

        .btn-danger:hover {
            border-color: var(--danger);
            background-color: rgba(218, 54, 51, 0.1);
        }

        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(4px);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 100;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .modal-overlay.active {
            display: flex;
            opacity: 1;
        }

        .modal {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-muted);
            border-radius: 12px;
            width: 450px;
            max-width: 90%;
            padding: 30px;
            transform: scale(0.95);
            transition: transform 0.3s ease;
            box-shadow: 0 16px 32px rgba(0,0,0,0.6);
        }

        .modal-overlay.active .modal {
            transform: scale(1);
        }

        .modal h2 {
            margin: 0 0 20px 0;
            font-size: 20px;
            color: #ffffff;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: 500;
            color: var(--text-secondary);
        }

        .form-group input, .form-group select {
            width: 100%;
            box-sizing: border-box;
            background-color: var(--bg-base);
            border: 1px solid var(--border-muted);
            color: var(--text-primary);
            padding: 10px;
            border-radius: 6px;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            transition: border-color 0.2s;
        }

        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: var(--accent);
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
        }

        .checkbox-group input {
            width: auto;
            accent-color: var(--accent);
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 24px;
        }

        .btn-cancel {
            background: transparent;
            color: var(--text-primary);
            border: 1px solid var(--border-muted);
        }

        .btn-cancel:hover {
            background-color: var(--bg-surface-hover);
        }
    </style>
</head>
<body>

<div class="dashboard">
    <div class="header">
        <h1>Applicant Management</h1>
        <p>Review applications, schedule interviews, and assign roles.</p>
    </div>

    <!-- Example Applicant Card -->
    <div class="card">
        <div class="applicant-info">
            <h3>Jane Doe</h3>
            <p>Applied for: Senior Photographer</p>
            <div class="badge">Pending Review</div>
        </div>
        <div class="actions">
            <button class="btn-primary" onclick="openModal('interviewModal', 1)">Invite to Interview</button>
            <button class="btn-success" onclick="openModal('hireModal', 1)">Hire & Assign</button>
            <button class="btn-danger" onclick="rejectApplicant(1)">Reject</button>
        </div>
    </div>
</div>

<!-- Interview Modal -->
<div class="modal-overlay" id="interviewModal">
    <div class="modal">
        <h2>Schedule Interview</h2>
        <form id="interviewForm">
            <input type="hidden" id="int_app_id">
            <div class="form-group">
                <label>Date</label>
                <input type="date" id="int_date" required>
            </div>
            <div class="form-group">
                <label>Time</label>
                <input type="time" id="int_time" required>
            </div>
            <div class="form-group">
                <label>Platform</label>
                <select id="int_platform" required>
                    <option value="Zoom">Zoom</option>
                    <option value="Google Meet">Google Meet</option>
                    <option value="Microsoft Teams">Microsoft Teams</option>
                </select>
            </div>
            <div class="form-group">
                <label>Meeting Link</label>
                <input type="url" id="int_link" placeholder="https://" required>
            </div>
            <div class="form-group">
                <label>Passcode (Optional)</label>
                <input type="text" id="int_passcode">
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModal('interviewModal')">Cancel</button>
                <button type="button" class="btn-primary" onclick="sendInvite()">Dispatch Email</button>
            </div>
        </form>
    </div>
</div>

<!-- Hire & Assign Modal -->
<div class="modal-overlay" id="hireModal">
    <div class="modal">
        <h2>Hire Applicant & Set RBAC</h2>
        <form id="hireForm">
            <input type="hidden" id="hire_app_id">
            <p style="font-size: 14px; color: var(--text-secondary); margin-bottom: 16px;">
                Assign granular permissions for the new hire.
            </p>
            
            <div class="checkbox-group">
                <input type="checkbox" id="perm_bookings" value="access_bookings">
                <label for="perm_bookings">Access to Bookings</label>
            </div>
            <div class="checkbox-group">
                <input type="checkbox" id="perm_finance" value="access_finance">
                <label for="perm_finance">Access to Finance (OPEX/CAPEX)</label>
            </div>
            <div class="checkbox-group">
                <input type="checkbox" id="perm_inventory" value="access_inventory">
                <label for="perm_inventory">Access to Inventory</label>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModal('hireModal')">Cancel</button>
                <button type="button" class="btn-success" onclick="processHire()">Confirm Hire</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(modalId, appId) {
        document.getElementById(modalId).classList.add('active');
        if (modalId === 'interviewModal') document.getElementById('int_app_id').value = appId;
        if (modalId === 'hireModal') document.getElementById('hire_app_id').value = appId;
    }

    function closeModal(modalId) {
        document.getElementById(modalId).classList.remove('active');
    }

    async function sendInvite() {
        const payload = new URLSearchParams({
            application_id: document.getElementById('int_app_id').value,
            date: document.getElementById('int_date').value,
            time: document.getElementById('int_time').value,
            platform: document.getElementById('int_platform').value,
            link: document.getElementById('int_link').value,
            passcode: document.getElementById('int_passcode').value
        });

        // Simulating fetch call to the RecruitmentController
        console.log("Sending Invite:", payload.toString());
        /*
        const response = await fetch('/recruitment/inviteToInterview', {
            method: 'POST',
            body: payload
        });
        const result = await response.json();
        */
        alert("Interview invite dispatched elegantly.");
        closeModal('interviewModal');
    }

    async function processHire() {
        const appId = document.getElementById('hire_app_id').value;
        const permissions = [];
        if (document.getElementById('perm_bookings').checked) permissions.push('access_bookings');
        if (document.getElementById('perm_finance').checked) permissions.push('access_finance');
        if (document.getElementById('perm_inventory').checked) permissions.push('access_inventory');

        const payload = new URLSearchParams({
            application_id: appId,
            permissions: JSON.stringify(permissions)
        });

        // Simulating fetch call
        console.log("Hiring with permissions:", permissions);
        /*
        const response = await fetch('/recruitment/hireApplicant', {
            method: 'POST',
            body: payload
        });
        const result = await response.json();
        */
        alert("Applicant Hired & Permissions Assigned.");
        closeModal('hireModal');
    }

    async function rejectApplicant(appId) {
        if (!confirm("Are you sure you want to reject this applicant?")) return;
        
        // Simulating fetch call
        console.log("Rejecting applicant:", appId);
        alert("Applicant rejected.");
    }
</script>

</body>
</html>
