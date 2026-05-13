<?php
require_once '../config/db.php';
require_once '../includes/auth_guard.php';
require_once '../includes/csrf.php';
require_login();

$role = $_SESSION['role'];

// 1. Determine View (Active vs Archived)
$view_archived = (isset($_GET['view']) && $_GET['view'] === 'archived') ? 1 : 0;

// 2. Build the Base Query
$sql = "SELECT i.*, c.cat_name 
        FROM inventory i 
        LEFT JOIN categories c ON i.category_id = c.id 
        WHERE i.is_archived = :is_archived";

// 3. Apply Role-Based Visibility
// Staff see approved items plus their own pending submissions. Admins and super admins see everything.
if ($role === 'staff') {
    $sql .= " AND (i.is_approved = 1 OR (i.is_approved = 0 AND i.added_by = :current_user))";
}

// 4. Apply Search Logic
$search = $_GET['search'] ?? '';
if (!empty($search)) {
    $sql .= " AND (i.item_name LIKE :search_name OR i.sku LIKE :search_sku)";
}

$sql .= " ORDER BY i.created_at DESC";

// 5. Execute
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':is_archived', $view_archived, PDO::PARAM_INT);
if ($role === 'staff') {
    $stmt->bindValue(':current_user', $_SESSION['user_id'], PDO::PARAM_INT);
}
if (!empty($search)) {
    $stmt->bindValue(':search_name', "%$search%", PDO::PARAM_STR);
    $stmt->bindValue(':search_sku', "%$search%", PDO::PARAM_STR);
}
$stmt->execute();
$items = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory | TechGrab</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* Fix for awful descriptions in table */
        .desc-cell {
            max-width: 250px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            color: #6b7280;
            font-size: 0.9rem;
        }
        .badge { padding: 0.25rem 0.6rem; border-radius: 1rem; font-size: 0.75rem; font-weight: 600; }
        .badge.success { background: #dcfce7; color: #166534; }
        .badge.warning { background: #fef9c3; color: #854d0e; }
    </style>
</head>
<body class="dashboard-body">
    <div class="main-container">
        <?php include '../includes/sidebar.php'; ?>
        
        <div class="content">
            <div class="page-header">
                <div>
                    <h1><?= $view_archived ? 'Archived Inventory' : 'Inventory Management' ?></h1>
                    <p>Displaying <?= count($items) ?> item(s)</p>
                </div>
                <div class="button-group">
                    <?php if ($role !== 'staff'): ?>
                        <a href="inventory_list.php?view=<?= $view_archived ? 'active' : 'archived' ?>" class="button secondary">
                            <?= $view_archived ? 'View Active' : 'View Archive' ?>
                        </a>
                    <?php endif; ?>
                    <a href="add_item.php" class="button">Add New Item</a>
                </div>
            </div>
            <?php if (isset($_GET['msg'])): ?>
                <div style="background: #10b981; color: white; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
                    <?php if ($_GET['msg'] === 'item_deleted'): ?>
                        Item deleted successfully.
                    <?php else: ?>
                        Action completed successfully.
                    <?php endif; ?>
                </div>
            <?php elseif (isset($_GET['error'])): ?>
                <div style="background: #ef4444; color: white; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">Error: <?= htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <div class="search-container">
                <form action="inventory_list.php" method="GET" class="search-form">
                    <input type="hidden" name="view" value="<?= $view_archived ? 'archived' : 'active' ?>">
                    <input id="inventory-search" type="text" name="search" placeholder="Search inventory by SKU or item name" value="<?= htmlspecialchars($search) ?>">
                    <button type="submit" class="button">Search</button>
                    <?php if(!empty($search)): ?>
                        <a href="inventory_list.php?view=<?= $view_archived ? 'archived' : 'active' ?>" class="button secondary">Clear</a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="table-container">
                <table id="inventory-table" class="data-table">
                    <thead>
                        <tr>
                            <th>SKU</th>
                            <th>Item Name</th>
                            <th>Description</th>
                            <th>Category</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($item['sku']) ?></strong></td>
                                <td><?= htmlspecialchars($item['item_name']) ?></td>
                                <td class="desc-cell" title="<?= htmlspecialchars($item['description']) ?>">
                                    <?= htmlspecialchars($item['description']) ?>
                                </td>
                                <td><?= htmlspecialchars($item['cat_name'] ?? 'General') ?></td>
                                <td><?= htmlspecialchars($item['quantity']) ?></td>
                                <td>
                                    <span class="badge <?= $item['is_approved'] ? 'success' : 'warning' ?>">
                                        <?= $item['is_approved'] ? 'Approved' : 'Pending' ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-links">
                                        <a href="view_item.php?item=<?= urlencode($item['i_hash']) ?>" class="button small">View</a>
                                        <?php if ($role !== 'staff' && !$view_archived): ?>
                                            <a href="edit_item.php?item=<?= urlencode($item['i_hash']) ?>" class="button small secondary">Edit</a>
                                            <form action="../modules/archive_process.php" method="POST" class="inline-form">
                                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                                                <input type="hidden" name="hash" value="<?= htmlspecialchars($item['i_hash'], ENT_QUOTES, 'UTF-8') ?>">
                                                <button type="submit" class="button small secondary">Archive</button>
                                            </form>
                                            <form action="../modules/item_process.php" method="POST" class="inline-form" style="margin-left:0.4rem;" onsubmit="return confirm('Permanently delete this item?');">
                                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                                                <input type="hidden" name="action" value="delete_item">
                                                <input type="hidden" name="hash" value="<?= htmlspecialchars($item['i_hash'], ENT_QUOTES, 'UTF-8') ?>">
                                                <button type="submit" class="button small secondary">Delete</button>
                                            </form>
                                        <?php elseif ($role !== 'staff' && $view_archived): ?>
                                            <form action="../modules/item_process.php" method="POST" class="inline-form">
                                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                                                <input type="hidden" name="action" value="restore_item">
                                                <input type="hidden" name="hash" value="<?= htmlspecialchars($item['i_hash'], ENT_QUOTES, 'UTF-8') ?>">
                                                <button type="submit" class="button small">Restore</button>
                                            </form>
                                            <form action="../modules/item_process.php" method="POST" class="inline-form" style="margin-left:0.4rem;" onsubmit="return confirm('Permanently delete this archived item?');">
                                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                                                <input type="hidden" name="action" value="delete_item">
                                                <input type="hidden" name="hash" value="<?= htmlspecialchars($item['i_hash'], ENT_QUOTES, 'UTF-8') ?>">
                                                <button type="submit" class="button small secondary">Delete</button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($items)): ?>
                            <tr><td colspan="7" style="text-align:center; padding:3rem; color:#9ca3af;">No items found matching your criteria.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="../assets/js/app.js"></script>
</body>
</html>