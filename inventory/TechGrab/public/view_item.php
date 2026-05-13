<?php
require_once '../config/db.php';
require_once '../includes/auth_guard.php';
require_once '../includes/csrf.php';
require_login();

$itemHash = $_GET['item'] ?? '';
if ($itemHash === '') {
    header('Location: inventory_list.php');
    exit();
}

$role = $_SESSION['role'];
if ($role === 'staff') {
    $sql = 'SELECT * FROM inventory WHERE i_hash = ? AND is_archived = 0 AND (is_approved = 1 OR added_by = ?)';
    $params = [$itemHash, $_SESSION['user_id']];
} else {
    $sql = 'SELECT * FROM inventory WHERE i_hash = ?';
    $params = [$itemHash];
}
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$item = $stmt->fetch();
if (!$item) {
    header('Location: inventory_list.php?error=not_found');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Item | TechGrab</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="dashboard-body">
    <div class="main-container">
        <?php include '../includes/sidebar.php'; ?>
        <div class="content">
            <?php if (isset($_GET['msg']) && $_GET['msg'] === 'updated'): ?>
                <div style="background: #10b981; color: white; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">Item updated successfully!</div>
            <?php elseif (isset($_GET['error'])): ?>
                <div style="background: #ef4444; color: white; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">Error: <?= htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
            <div class="page-header">
                <div>
                    <h1><?= htmlspecialchars($item['item_name'], ENT_QUOTES, 'UTF-8') ?></h1>
                    <p>Item detail view with secure item hash.</p>
                </div>
                <div class="button-group">
                    <a class="button secondary" href="inventory_list.php">Back to Inventory</a>
                    <?php if ($role !== 'staff' && !$item['is_archived']): ?>
                        <a class="button secondary" href="edit_item.php?item=<?= urlencode($item['i_hash']) ?>">Edit Item</a>
                    <?php endif; ?>
                    <?php if ($role !== 'staff'): ?>
                        <form action="../modules/item_process.php" method="POST" style="display:inline-flex; margin-left: 0.75rem;" onsubmit="return confirm('Permanently delete this item?');">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                            <input type="hidden" name="action" value="delete_item">
                            <input type="hidden" name="hash" value="<?= htmlspecialchars($item['i_hash'], ENT_QUOTES, 'UTF-8') ?>">
                            <button type="submit" class="button secondary">Delete Item</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
            <div class="detail-panel">
                <dl>
                    <dt>SKU</dt>
                    <dd><code><?= htmlspecialchars($item['sku'], ENT_QUOTES, 'UTF-8') ?></code></dd>
                    <dt>Description</dt>
                    <dd><?= nl2br(htmlspecialchars($item['description'], ENT_QUOTES, 'UTF-8')) ?></dd>
                    <dt>Quantity</dt>
                    <dd><?= (int)$item['quantity'] ?></dd>
                    <dt>Minimum Stock</dt>
                    <dd><?= (int)$item['min_stock'] ?></dd>
                    <dt>Approval Status</dt>
                    <dd><?= $item['is_approved'] ? 'Approved' : 'Pending Approval' ?></dd>
                    <dt>Archived</dt>
                    <dd><?= $item['is_archived'] ? 'Yes' : 'No' ?></dd>
                    <dt>Item Hash</dt>
                    <dd><code><?= htmlspecialchars($item['i_hash'], ENT_QUOTES, 'UTF-8') ?></code></dd>
                </dl>
                <?php if (in_array($role, ['admin', 'super_admin'], true) && !$item['is_archived']): ?>
                    <form action="../modules/archive_process.php" method="POST" style="margin-top: 1.5rem;">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="hash" value="<?= htmlspecialchars($item['i_hash'], ENT_QUOTES, 'UTF-8') ?>">
                        <button type="submit" class="button">Archive Item</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="../assets/js/app.js"></script>
</body>
</html>
