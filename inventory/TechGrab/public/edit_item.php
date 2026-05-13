<?php
require_once '../config/db.php';
require_once '../includes/auth_guard.php';
require_once '../includes/csrf.php';
require_any_role(['admin', 'super_admin']); // Restrict access to Admins and Super Admins only

$role = $_SESSION['role'];

$itemHash = $_GET['item'] ?? '';
if ($itemHash === '') {
    header('Location: inventory_list.php');
    exit();
}

$stmt = $pdo->prepare('SELECT * FROM inventory WHERE i_hash = ? AND is_archived = 0');
$stmt->execute([$itemHash]);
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
    <title>Edit Item | TechGrab</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="dashboard-body">
    <div class="main-container">
        <?php include '../includes/sidebar.php'; ?>
        <div class="content">
            <?php if (isset($_GET['error']) && $_GET['error'] === 'invalid_input'): ?>
                <div style="background: #ef4444; color: white; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">Please fill in all fields correctly.</div>
            <?php endif; ?>
            <?php if (isset($_GET['error']) && $_GET['error'] === 'sku_exists'): ?>
                <div style="background: #ef4444; color: white; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">SKU already exists. Please use a unique SKU.</div>
            <?php endif; ?>
            <div class="page-header">
                <div>
                    <h1>Edit Item</h1>
                    <p>Update the item details and inventory thresholds.</p>
                </div>
                <div class="button-group">
                    <a class="button secondary" href="view_item.php?item=<?= urlencode($item['i_hash']) ?>">Back to Item</a>
                </div>
            </div>
            <div class="form-panel">
                <form action="../modules/item_process.php" method="POST">
                    <input type="hidden" name="action" value="update_item">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="hash" value="<?= htmlspecialchars($item['i_hash'], ENT_QUOTES, 'UTF-8') ?>">

                    <div style="display: grid; grid-template-columns: 1.6fr 1fr; gap: 3.5rem;">
                        <div>
                            <label>Item Name</label>
                            <input type="text" name="item_name" value="<?= htmlspecialchars($item['item_name'], ENT_QUOTES, 'UTF-8') ?>" required>

                            <label>SKU (Stock Keeping Unit)</label>
                            <input type="text" name="sku" value="<?= htmlspecialchars($item['sku'], ENT_QUOTES, 'UTF-8') ?>" required>

                            <label>Technical Description</label>
                            <textarea name="description" rows="12" required><?= htmlspecialchars($item['description'], ENT_QUOTES, 'UTF-8') ?></textarea>
                        </div>

                        <div style="border-left: 1px solid rgba(255,255,255,0.1); padding-left: 3.5rem;">
                            <label>Category</label>
                            <select name="category_id" required>
                                <option value="">Select Category</option>
                                <?php
                                $stmt = $pdo->query('SELECT id, cat_name FROM categories ORDER BY cat_name');
                                while ($category = $stmt->fetch()) {
                                    $selected = ($category['id'] == $item['category_id']) ? ' selected' : '';
                                    echo '<option value="' . htmlspecialchars($category['id'], ENT_QUOTES, 'UTF-8') . '"' . $selected . '>' . htmlspecialchars($category['cat_name'], ENT_QUOTES, 'UTF-8') . '</option>';
                                }
                                ?>
                            </select>

                            <label>Current Stock</label>
                            <input type="number" name="quantity" min="1" value="<?= (int)$item['quantity'] ?>" required>

                            <label>Minimum Stock Level</label>
                            <input type="number" name="min_stock" min="0" value="<?= (int)$item['min_stock'] ?>" required>

                            <div class="info-card">
                                <?php if ($role === 'admin'): ?>
                                    <strong>Admin:</strong> This entry will be automatically <b>Approved</b>.
                                <?php else: ?>
                                    <strong>Staff:</strong> This entry requires manual verification.
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div style="margin-top: 3.5rem; display: flex; justify-content: flex-end; align-items: center; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 2rem;">
                        <a href="view_item.php?item=<?= urlencode($item['i_hash']) ?>" class="btn-cancel">Discard Changes</a>
                        <button type="submit" class="btn-save-item">Save Item to Inventory</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="../assets/js/app.js"></script>
</body>
</html>
