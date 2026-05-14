<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    header('Location: /current-system/');
    exit;
}

$db = new PDO('mysql:host=localhost;dbname=current-system;charset=utf8', 'root', '');

// Fetch all users
$stmtUsers = $db->query("SELECT id, first_name, last_name, email, is_verified, is_studio_owner, is_supplier, is_admin, created_at FROM users ORDER BY created_at DESC");
$users = $stmtUsers->fetchAll(PDO::FETCH_ASSOC);

// Fetch all legal documents (applications)
$stmtDocs = $db->query("
    SELECT ca.*, u.first_name, u.last_name, u.email 
    FROM compliance_applications ca 
    JOIN users u ON ca.user_id = u.id 
    ORDER BY ca.created_at DESC
");
$documents = $stmtDocs->fetchAll(PDO::FETCH_ASSOC);

$studioAppsPending = array_filter($documents, fn($d) => $d['role_requested'] === 'Studio_Owner' && $d['status'] !== 'approved');
$studioAppsApproved = array_filter($documents, fn($d) => $d['role_requested'] === 'Studio_Owner' && $d['status'] === 'approved');

$supplierAppsPending = array_filter($documents, fn($d) => $d['role_requested'] === 'Supplier' && $d['status'] !== 'approved');
$supplierAppsApproved = array_filter($documents, fn($d) => $d['role_requested'] === 'Supplier' && $d['status'] === 'approved');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Heartifact</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #0d1117;
            color: #c9d1d9;
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
        }

        .navbar {
            background: #161b22;
            border-bottom: 1px solid #30363d;
            padding: 16px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h2 {
            margin: 0;
            color: #58a6ff;
            font-size: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .panel {
            background-color: #161b22;
            border: 1px solid #30363d;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 30px;
        }

        h3 {
            color: #ffffff;
            margin-top: 0;
            margin-bottom: 20px;
            border-bottom: 1px solid #30363d;
            padding-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th, td {
            text-align: left;
            padding: 12px;
            border-bottom: 1px solid #30363d;
        }

        th {
            color: #8b949e;
            font-weight: 500;
        }

        .badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-success { background: rgba(35, 134, 54, 0.1); color: #3fb950; }
        .badge-warning { background: rgba(210, 153, 34, 0.1); color: #d29922; }
        .badge-error { background: rgba(248, 81, 73, 0.1); color: #f85149; }
        
        .btn-view {
            background: #21262d;
            border: 1px solid #30363d;
            color: #c9d1d9;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
        }

        .btn-view:hover {
            background: #30363d;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <h2>Heartifact Admin Control</h2>
        <a href="/current-system/" style="color: #f85149; text-decoration: none;">Sign Out</a>
    </div>

    <div class="container">
        
        <div class="panel">
            <h3>Pending Studio Owner Applications</h3>
            <table>
                <tr>
                    <th>Applicant Name</th>
                    <th>Email</th>
                    <th>Date Applied</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($studioAppsPending as $app): ?>
                <tr>
                    <td><?= htmlspecialchars($app['first_name'] . ' ' . $app['last_name']) ?></td>
                    <td><?= htmlspecialchars($app['email']) ?></td>
                    <td><?= date('M d, Y', strtotime($app['created_at'])) ?></td>
                    <td><span class="badge badge-warning"><?= htmlspecialchars($app['status']) ?></span></td>
                    <td><button class="btn-view" onclick="window.location.href='/current-system/admin/compliance'">Review Documents</button></td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($studioAppsPending)): ?>
                <tr><td colspan="5" style="text-align:center; color:#8b949e;">No pending applications</td></tr>
                <?php endif; ?>
            </table>
        </div>

        <div class="panel">
            <h3>Pending Supplier Applications</h3>
            <table>
                <tr>
                    <th>Applicant Name</th>
                    <th>Email</th>
                    <th>Date Applied</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($supplierAppsPending as $app): ?>
                <tr>
                    <td><?= htmlspecialchars($app['first_name'] . ' ' . $app['last_name']) ?></td>
                    <td><?= htmlspecialchars($app['email']) ?></td>
                    <td><?= date('M d, Y', strtotime($app['created_at'])) ?></td>
                    <td><span class="badge badge-warning"><?= htmlspecialchars($app['status']) ?></span></td>
                    <td><button class="btn-view" onclick="window.location.href='/current-system/admin/compliance'">Review Documents</button></td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($supplierAppsPending)): ?>
                <tr><td colspan="5" style="text-align:center; color:#8b949e;">No pending applications</td></tr>
                <?php endif; ?>
            </table>
        </div>

        <div class="panel">
            <h3>Approved Studio Owners</h3>
            <table>
                <tr>
                    <th>Owner Name</th>
                    <th>Email</th>
                    <th>Date Approved</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($studioAppsApproved as $app): ?>
                <tr>
                    <td><?= htmlspecialchars($app['first_name'] . ' ' . $app['last_name']) ?></td>
                    <td><?= htmlspecialchars($app['email']) ?></td>
                    <td><?= date('M d, Y', strtotime($app['created_at'])) ?></td>
                    <td><span class="badge badge-success"><?= htmlspecialchars($app['status']) ?></span></td>
                    <td><button class="btn-view" onclick="window.location.href='/current-system/admin/compliance'">View Application</button></td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($studioAppsApproved)): ?>
                <tr><td colspan="5" style="text-align:center; color:#8b949e;">No approved applications</td></tr>
                <?php endif; ?>
            </table>
        </div>

        <div class="panel">
            <h3>Approved Suppliers</h3>
            <table>
                <tr>
                    <th>Supplier Name</th>
                    <th>Email</th>
                    <th>Date Approved</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($supplierAppsApproved as $app): ?>
                <tr>
                    <td><?= htmlspecialchars($app['first_name'] . ' ' . $app['last_name']) ?></td>
                    <td><?= htmlspecialchars($app['email']) ?></td>
                    <td><?= date('M d, Y', strtotime($app['created_at'])) ?></td>
                    <td><span class="badge badge-success"><?= htmlspecialchars($app['status']) ?></span></td>
                    <td><button class="btn-view" onclick="window.location.href='/current-system/admin/compliance'">View Application</button></td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($supplierAppsApproved)): ?>
                <tr><td colspan="5" style="text-align:center; color:#8b949e;">No approved applications</td></tr>
                <?php endif; ?>
            </table>
        </div>

        <div class="panel">
            <h3>Registered Users Registry</h3>
            <table>
                <tr>
                    <th>User ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role(s)</th>
                    <th>Verification</th>
                    <th>Date Joined</th>
                </tr>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td>#<?= $u['id'] ?></td>
                    <td><?= htmlspecialchars($u['first_name'] . ' ' . $u['last_name']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td>
                        <?php if($u['is_admin']) echo '<span class="badge badge-error" style="margin-right:4px;">Admin</span>'; ?>
                        <?php if($u['is_studio_owner']) echo '<span class="badge badge-success" style="margin-right:4px;">Studio Owner</span>'; ?>
                        <?php if($u['is_supplier']) echo '<span class="badge badge-success" style="margin-right:4px;">Supplier</span>'; ?>
                        <?php if(!$u['is_admin'] && !$u['is_studio_owner'] && !$u['is_supplier']) echo '<span class="badge" style="background: rgba(88,166,255,0.1); color: #58a6ff;">Customer</span>'; ?>
                    </td>
                    <td>
                        <?php if($u['is_verified']): ?>
                            <span class="badge badge-success">Verified</span>
                        <?php else: ?>
                            <span class="badge badge-error">Unverified</span>
                        <?php endif; ?>
                    </td>
                    <td><?= date('M d, Y', strtotime($u['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>

    </div>

</body>
</html>
