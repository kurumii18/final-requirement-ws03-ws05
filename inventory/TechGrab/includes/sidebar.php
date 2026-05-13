<?php
// TechGrab/includes/sidebar.php
// Path Helper: Ensures links work from public/ OR public/super/
$path = (strpos($_SERVER['SCRIPT_NAME'], '/super/') !== false) ? '../' : '';
?>
<div class="sidebar">
    <h2 style="color: #3b82f6; margin-bottom: 2rem;">TechGrab</h2>
    <nav>
        <a href="<?= $path ?>dashboard.php" class="nav-link">Dashboard</a>
        <a href="<?= $path ?>inventory_list.php" class="nav-link">Inventory List</a>
        <a href="<?= $path ?>add_item.php" class="nav-link">Add Item</a>

        <?php if($_SESSION['role'] === 'admin'): ?>
            <hr style="border: 0; border-top: 1px solid #334155; margin: 1rem 0;">
            <p style="font-size: 0.7rem; color: #64748b; text-transform: uppercase;">Admin Controls</p>
            <a href="<?= $path ?>approve_items.php" class="nav-link">Approve Items</a>
            <a href="<?= $path ?>manage_users.php" class="nav-link">Manage Regular Users</a>
            <a href="<?= $path ?>archived_items.php" class="nav-link">Archived Items</a>
        <?php endif; ?>

        <?php if($_SESSION['role'] === 'super_admin'): ?>
            <hr style="border: 0; border-top: 1px solid #334155; margin: 1rem 0;">
            <p style="font-size: 0.7rem; color: #64748b; text-transform: uppercase;">Super Admin Tools</p>
            <a href="<?= $path ?>approve_items.php" class="nav-link">Approve Items</a>
            <a href="<?= $path ?>super/manage_admins.php" class="nav-link">Manage Admins</a>
            <a href="<?= $path ?>super/activity_logs.php" class="nav-link">Activity Logs</a>
            <a href="<?= $path ?>archived_items.php" class="nav-link">Archived Items</a>
        <?php endif; ?>

        <a href="<?= $path ?>logout.php" class="logout-btn" style="margin-top: 2rem; display: block;">Sign Out</a>
    </nav>
</div>