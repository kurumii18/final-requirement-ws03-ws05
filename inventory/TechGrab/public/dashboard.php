<?php
// TechGrab/public/dashboard.php
require_once '../config/db.php';
require_once '../includes/auth_guard.php';

require_login();
$role = $_SESSION['role'];

// 2. Fetch Stats based on Role requirements
// Total Approved Items (Visible to everyone)
$total_items = $pdo->query("SELECT COUNT(*) FROM inventory WHERE is_approved = 1 AND is_archived = 0")->fetchColumn();

// Low Stock (Based on the threshold we set in the 'add item' form)
$low_stock = $pdo->query("SELECT COUNT(*) FROM inventory WHERE quantity <= min_stock AND is_approved = 1 AND is_archived = 0")->fetchColumn();

// Admin Only Stats: Number of items waiting for approval
$pending_approval = $pdo->query("SELECT COUNT(*) FROM inventory WHERE is_approved = 0 AND is_archived = 0")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | TechGrab</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { display: block; height: auto; background: #0f172a; margin: 0; padding: 0; }
        .main-container { display: flex; min-height: 100vh; }
        
        /* The sidebar style is kept here to ensure layout stays consistent */
        .sidebar { width: 260px; background: #1e293b; padding: 2rem; border-right: 1px solid #334155; }
        .content { flex: 1; padding: 3rem; }
        
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-top: 2rem; }
        .stat-card { background: #1e293b; padding: 1.5rem; border-radius: 1rem; border: 1px solid #334155; }
        .stat-card h3 { color: #94a3b8; font-size: 0.875rem; margin: 0; text-transform: uppercase; letter-spacing: 0.05em; }
        .stat-card p { font-size: 2rem; font-weight: 800; margin: 0.5rem 0 0; color: #3b82f6; }

        .nav-link { display: block; color: #94a3b8; text-decoration: none; padding: 0.75rem 0; font-weight: 600; }
        .nav-link:hover { color: #3b82f6; }
        .logout-btn { color: #ef4444; margin-top: 2rem; display: block; text-decoration: none; font-weight: 700; }
        
        .welcome-box { background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); padding: 2rem; border-radius: 1rem; border: 1px solid #334155; margin-bottom: 2rem; }
    </style>
</head>
<body>

<div class="main-container">
    
    <!-- This is the "Magic" line that pulls in your sidebar.php -->
    <?php include '../includes/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="content">
        <div class="welcome-box">
            <h1 style="margin: 0; color: #fff;">Welcome back, <?php echo htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?>!</h1>
            <p style="color: #94a3b8;">You are logged in as: <span style="color: #3b82f6; font-weight: bold;"><?php echo htmlspecialchars(strtoupper($role), ENT_QUOTES, 'UTF-8'); ?></span></p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Live Inventory</h3>
                <p><?php echo $total_items; ?></p>
            </div>
            
            <div class="stat-card">
                <h3>Low Stock Alerts</h3>
                <p style="color: #f59e0b;"><?php echo $low_stock; ?></p>
            </div>

            <!-- Role-Specific Card: Only Admins see Pending Approvals -->
            <?php if ($role === 'admin'): ?>
                <div class="stat-card" style="border-color: #3b82f6;">
                    <h3>Pending Approvals</h3>
                    <p style="color: #10b981;"><?php echo $pending_approval; ?></p>
                </div>
            <?php else: ?>
                <div class="stat-card">
                    <h3>System Status</h3>
                    <p style="color: #10b981; font-size: 1.2rem; margin-top: 1.2rem;">SECURE & ONLINE</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Quick Actions based on Role -->
        <div style="margin-top: 3rem; background: #1e293b; padding: 2rem; border-radius: 1rem; border: 1px solid #334155;">
            <h2 style="margin-top: 0; font-size: 1.25rem;">Quick Actions</h2>
            <div style="display: flex; flex-wrap: wrap; gap: 1rem;">
                <button onclick="location.href='add_item.php'" style="width: auto; padding: 0.75rem 1.5rem;">+ Add Item</button>
                <button onclick="location.href='inventory_list.php'" style="width: auto; padding: 0.75rem 1.5rem; background: #334155;">Inventory List</button>
                <?php if ($role === 'admin'): ?>
                    <button onclick="location.href='approve_items.php'" style="width: auto; padding: 0.75rem 1.5rem; background: #334155;">Review Pending</button>
                    <button onclick="location.href='manage_users.php'" style="width: auto; padding: 0.75rem 1.5rem; background: #334155;">Manage Users</button>
                    <button onclick="location.href='archived_items.php'" style="width: auto; padding: 0.75rem 1.5rem; background: #334155;">Archived Items</button>
                <?php elseif ($role === 'super_admin'): ?>
                    <button onclick="location.href='super/manage_admins.php'" style="width: auto; padding: 0.75rem 1.5rem; background: #334155;">Manage Admins</button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>