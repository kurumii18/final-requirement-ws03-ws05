<?php
require_once '../../config/db.php';
require_once '../../includes/auth_guard.php';
require_once '../../includes/csrf.php';
require_role('super_admin');

$stmt = $pdo->prepare("SELECT al.*, u.username FROM activity_logs al LEFT JOIN users u ON al.user_id = u.id ORDER BY al.created_at DESC LIMIT 200");
$stmt->execute();
$logs = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Logs | TechGrab</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="dashboard-body">
    <div class="main-container">
        <?php include '../../includes/sidebar.php'; ?>
        <div class="content">
            <div class="page-header">
                <div>
                    <h1>Activity Logs</h1>
                    <p>Only super admins can view system activity logs.</p>
                </div>
            </div>

            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Event Type</th>
                            <th>Action Details</th>
                            <th>Timestamp</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($logs as $log): ?>
                        <tr>
                            <td><?= htmlspecialchars($log['username'] ?? 'Unknown', ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($log['event_type'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($log['action_details'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($log['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="../../assets/js/app.js"></script>
</body>
</html>