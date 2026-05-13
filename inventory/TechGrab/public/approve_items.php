<?php
require_once '../config/db.php';
require_once '../includes/auth_guard.php';
require_once '../includes/csrf.php';
require_any_role(['admin', 'super_admin']); // Restrict access to Admins and Super Admins only
$stmt = $pdo->prepare("SELECT i.*, u.username FROM inventory i LEFT JOIN users u ON i.added_by = u.id WHERE i.is_approved = 0 AND i.is_archived = 0 ORDER BY i.created_at DESC");
$stmt->execute();
$items = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approve Items | TechGrab</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="dashboard-body">
    <div class="main-container">
        <?php include '../includes/sidebar.php'; ?>
        <div class="content">
            <div class="page-header">
                <div>
                    <h1>Pending Item Approvals</h1>
                    <p>Review items awaiting admin approval.</p>
                </div>
                <div class="button-group">
                    <a class="button secondary" href="inventory_list.php">Inventory</a>
                    <a class="button secondary" href="archived_items.php">Archived Items</a>
                </div>
            </div>
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>SKU</th>
                            <th>Item</th>
                            <th>Quantity</th>
                            <th>Submitted By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><code><?= htmlspecialchars($item['sku'], ENT_QUOTES, 'UTF-8') ?></code></td>
                            <td><?= htmlspecialchars($item['item_name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= (int)$item['quantity'] ?></td>
                            <td><?= htmlspecialchars($item['username'] ?? 'Unknown', ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <form action="../modules/approve_process.php" method="POST" style="display:inline-block;">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="hash" value="<?= htmlspecialchars($item['i_hash'], ENT_QUOTES, 'UTF-8') ?>">
                                    <button type="submit" class="button small">Approve</button>
                                </form>
                                <a class="button small" href="view_item.php?item=<?= urlencode($item['i_hash']) ?>">View</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="../assets/js/app.js"></script>
</body>
</html>
