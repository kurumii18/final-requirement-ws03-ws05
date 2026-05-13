<?php
require_once '../../config/db.php';
require_once '../../includes/auth_guard.php';
require_once '../../includes/csrf.php';
require_role('super_admin'); // Restrict access to Super Admins only

// Fetch Admins
$activeAdmins = $pdo->prepare("SELECT * FROM users WHERE role = 'admin' AND is_archived = 0 ORDER BY username ASC");
$activeAdmins->execute();
$archivedAdmins = $pdo->prepare("SELECT * FROM users WHERE role = 'admin' AND is_archived = 1 ORDER BY username ASC");
$archivedAdmins->execute();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Admins | TechGrab</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="dashboard-body">
    <div class="main-container">
        <?php include '../../includes/sidebar.php'; ?>
        <div class="content">
            <!-- Alert Messages -->
            <?php if (isset($_GET['success'])): ?>
                <div style="background: #10b981; color: white; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
                    <?php
                    switch ($_GET['success']) {
                        case 'user_added': echo 'Admin added successfully!'; break;
                        case 'archived': echo 'Admin archived successfully!'; break;
                        case 'restored': echo 'Admin restored successfully!'; break;
                        case 'password_reset': echo 'Password reset successfully!'; break;
                        case 'user_updated': echo 'Admin updated successfully!'; break;
                        case 'user_deleted': echo 'Admin deleted successfully!'; break;
                        default: echo 'Action completed successfully!';
                    }
                    ?>
                </div>
            <?php elseif (isset($_GET['error'])): ?>
                <div style="background: #ef4444; color: white; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
                    <?php
                    switch ($_GET['error']) {
                        case 'missing_fields': echo 'Please fill in all required fields.'; break;
                        case 'username_exists': echo 'Username already exists.'; break;
                        case 'db_error': echo 'Database error occurred.'; break;
                        case 'invalid_role': echo 'Invalid role specified.'; break;
                        default: echo htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8');
                    }
                    ?>
                </div>
            <?php endif; ?>

            <div class="page-header">
                <div>
                    <h1>Manage Admins</h1>
                    <p>Add, archive, restore, and manage admin accounts.</p>
                </div>
            </div>

            <div class="tab-strip">
                <button type="button" class="tab-button active" data-tab-button="add-admin">Add Admin</button>
                <button type="button" class="tab-button" data-tab-button="active-admins">Active Admins</button>
                <button type="button" class="tab-button" data-tab-button="archived-admins">Archived Admins</button>
            </div>

            <!-- Tab: Add Admin -->
            <section data-tab-panel="add-admin">
                <div class="form-panel">
                    <form action="../../modules/user_process.php" method="POST">
                        <input type="hidden" name="action" value="add_user">
                        <input type="hidden" name="target_role" value="admin">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                        <label>Username</label>
                        <input type="text" name="username" required>
                        <label>Temporary Password</label>
                        <input type="password" name="password" required>
                        <button type="submit">Add Admin</button>
                    </form>
                </div>
            </section>

            <!-- Tab: Active Admins -->
            <section data-tab-panel="active-admins" hidden>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($activeAdmins as $admin): ?>
                            <tr>
                                <td><?= htmlspecialchars($admin['username'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><span class="badge success">Active</span></td>
                                <td>
                                    <form action="../../modules/user_process.php" method="POST" style="display:inline-block;">
                                        <input type="hidden" name="action" value="archive_user">
                                        <input type="hidden" name="user_hash" value="<?= htmlspecialchars($admin['u_hash'], ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                                        <button type="submit" class="button small">Archive</button>
                                    </form>
                                    <form action="../../modules/user_process.php" method="POST" style="display:inline-block; margin-left: 0.4rem;" onsubmit="return confirm('Delete this admin permanently?');">
                                        <input type="hidden" name="action" value="delete_user">
                                        <input type="hidden" name="user_hash" value="<?= htmlspecialchars($admin['u_hash'], ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                                        <button type="submit" class="button small secondary">Delete</button>
                                    </form>
                                    <button type="button" class="button small secondary edit-user-button" data-user-hash="<?= htmlspecialchars($admin['u_hash'], ENT_QUOTES, 'UTF-8') ?>" data-username="<?= htmlspecialchars($admin['username'], ENT_QUOTES, 'UTF-8') ?>">Edit</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Tab: Archived Admins -->
            <section data-tab-panel="archived-admins" hidden>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($archivedAdmins as $admin): ?>
                            <tr>
                                <td><?= htmlspecialchars($admin['username'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <form action="../../modules/user_process.php" method="POST" style="display:inline-block;">
                                        <input type="hidden" name="action" value="restore_user">
                                        <input type="hidden" name="user_hash" value="<?= htmlspecialchars($admin['u_hash'], ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                                        <button type="submit" class="button small">Restore</button>
                                    </form>
                                    <form action="../../modules/user_process.php" method="POST" style="display:inline-block; margin-left: 0.4rem;" onsubmit="return confirm('Delete this archived admin permanently?');">
                                        <input type="hidden" name="action" value="delete_user">
                                        <input type="hidden" name="user_hash" value="<?= htmlspecialchars($admin['u_hash'], ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                                        <button type="submit" class="button small secondary">Delete</button>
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

    <!-- Edit User Modal -->
    <div id="edit-user-modal" class="modal" style="display: none;">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Edit Admin</h2>
            <form action="../../modules/user_process.php" method="POST">
                <input type="hidden" name="action" value="update_user">
                <input type="hidden" name="user_hash" id="edit-user-hash">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                <label>Username</label>
                <input type="text" name="new_username" id="edit-username" required>
                <label>New Password</label>
                <input type="password" name="new_password" required>
                <button type="submit">Update Admin</button>
            </form>
        </div>
    </div>

    <script src="../../assets/js/app.js"></script>
    <script>
        // Tab switching
        document.querySelectorAll('.tab-button').forEach(button => {
            button.addEventListener('click', () => {
                document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));
                document.querySelectorAll('[data-tab-panel]').forEach(panel => panel.hidden = true);
                button.classList.add('active');
                document.querySelector(`[data-tab-panel="${button.dataset.tabButton}"]`).hidden = false;
            });
        });

        // Edit user modal
        document.querySelectorAll('.edit-user-button').forEach(button => {
            button.addEventListener('click', () => {
                document.getElementById('edit-user-hash').value = button.dataset.userHash;
                document.getElementById('edit-username').value = button.dataset.username;
                document.getElementById('edit-user-modal').style.display = 'block';
            });
        });

        document.querySelector('.close').addEventListener('click', () => {
            document.getElementById('edit-user-modal').style.display = 'none';
        });
    </script>
</body>
</html>