<?php
require_once '../config/db.php';
require_once '../includes/auth_guard.php';
require_once '../includes/csrf.php';
require_any_role(['admin', 'super_admin']); // Restrict access to Admins and Super Admins only
$stmt = $pdo->prepare("SELECT * FROM inventory WHERE is_archived = 1 ORDER BY created_at DESC");
$stmt->execute();
$items = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Archived Items | TechGrab</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="dashboard-body">
    <div class="main-container">
        <?php include '../includes/sidebar.php'; ?>
        <div class="content">
            <?php if (isset($_GET['msg']) && $_GET['msg'] === 'restored'): ?>
                <div style="background: #10b981; color: white; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">Item restored successfully!</div>
            <?php elseif (isset($_GET['error'])): ?>
                <?php if ($_GET['error'] === 'update_failed'): ?>
                    <div style="background: #ef4444; color: white; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">Failed to restore item. Please try again.</div>
                <?php else: ?>
                    <div style="background: #ef4444; color: white; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">Error: <?= htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
            <?php endif; ?>
            <div class="page-header">
                <div>
                    <h1>Archived Inventory</h1>
                    <p>Restore archived inventory back into the active catalog.</p>
                </div>
                <div class="button-group">
                    <a class="button secondary" href="inventory_list.php">Inventory</a>
                    <a class="button secondary" href="approve_items.php">Pending Approval</a>
                </div>
            </div>
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>SKU</th>
                            <th>Item</th>
                            <th>Quantity</th>
                            <th>Archived At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><code><?= htmlspecialchars($item['sku'], ENT_QUOTES, 'UTF-8') ?></code></td>
                            <td><?= htmlspecialchars($item['item_name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= (int)$item['quantity'] ?></td>
                            <td><?= htmlspecialchars($item['updated_at'] ?? 'N/A', ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <form action="../modules/item_process.php" method="POST" style="display:inline-block;">
                                    <input type="hidden" name="action" value="restore_item">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="hash" value="<?= htmlspecialchars($item['i_hash'], ENT_QUOTES, 'UTF-8') ?>">
                                    <button type="submit" class="button small">Restore</button>
                                </form>
                                <form action="../modules/item_process.php" method="POST" style="display:inline-block; margin-left: 0.4rem;" onsubmit="return confirm('Permanently delete this archived item?');">
                                    <input type="hidden" name="action" value="delete_item">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="hash" value="<?= htmlspecialchars($item['i_hash'], ENT_QUOTES, 'UTF-8') ?>">
                                    <button type="submit" class="button small secondary">Delete</button>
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
