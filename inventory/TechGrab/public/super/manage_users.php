<?php
require_once '../../config/db.php';
require_once '../../includes/auth_guard.php';
require_once '../../includes/csrf.php';
require_role('super_admin'); // Essential IA Protection

// Fetch only Admins
$activeAdmins = $pdo->prepare("SELECT * FROM users WHERE role = 'admin' AND is_archived = 0 ORDER BY username ASC");
$activeAdmins->execute();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Super Control | TechGrab</title>
    <!-- Note the double dots for subfolder pathing -->
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body class="dashboard-body">
    <div class="main-container">
        <?php include '../../includes/sidebar.php'; ?>
        <div class="content">
            <div class="page-header">
                <div>
                    <h1>System Administrator Management</h1>
                    <p>Super Admin: Manage Administrative accounts and system access.</p>
                </div>
            </div>

            <div class="tab-strip">
                <button type="button" class="tab-button active" data-tab-button="add-admin">Add Admin</button>
                <button type="button" class="tab-button" data-tab-button="list-admins">Active Admins</button>
            </div>

            <section data-tab-panel="add-admin">
                <div class="form-panel">
                    <form action="../../modules/user_process.php" method="POST">
                        <input type="hidden" name="action" value="add_user">
                        <input type="hidden" name="target_role" value="admin"> <!-- Targets Admin Level -->
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
                        
                        <label>Admin Username</label>
                        <input type="text" name="username" required>
                        
                        <label>Temporary Admin Password</label>
                        <input type="password" name="password" required>
                        
                        <button type="submit" class="button">Create Admin Account</button>
                    </form>
                </div>
            </section>

            <section data-tab-panel="list-admins" hidden>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Admin Username</th>
                                <th>Created Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($activeAdmins as $admin): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($admin['username'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                    <td><?= htmlspecialchars($admin['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td>
                                        <form action="../../modules/user_process.php" method="POST" style="display:inline;">
                                            <input type="hidden" name="action" value="archive_user">
                                            <input type="hidden" name="user_hash" value="<?= htmlspecialchars($admin['u_hash'], ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                                            <button type="submit" class="button small">Revoke Access</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
    <script src="../../assets/js/app.js"></script>
</body>
</html>