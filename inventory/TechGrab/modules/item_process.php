<?php
// TechGrab/modules/item_process.php
require_once '../config/db.php';
require_once '../includes/auth_guard.php';
require_once '../includes/csrf.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../public/dashboard.php');
    exit();
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    header('Location: ../public/dashboard.php?error=invalid_request');
    exit();
}

$action = $_POST['action'] ?? '';

if ($action === 'add_item') {
    require_login();
    $sku = trim($_POST['sku'] ?? '');
    $itemName = trim($_POST['item_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $categoryId = filter_var($_POST['category_id'] ?? '', FILTER_VALIDATE_INT);
    $quantity = filter_var($_POST['quantity'] ?? '', FILTER_VALIDATE_INT);
    $minStock = filter_var($_POST['min_stock'] ?? '', FILTER_VALIDATE_INT);

    if ($sku === '' || $itemName === '' || $description === '' || $quantity === false || $minStock === false) {
        header('Location: ../public/add_item.php?error=invalid_input');
        exit();
    }

    // Check if SKU already exists
    $stmt = $pdo->prepare('SELECT id FROM inventory WHERE sku = ?');
    $stmt->execute([$sku]);
    if ($stmt->fetch()) {
        header('Location: ../public/add_item.php?error=sku_exists');
        exit();
    }

    $isApproved = ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'super_admin') ? 1 : 0;
    $i_hash = bin2hex(random_bytes(16));

    $stmt = $pdo->prepare("INSERT INTO inventory (i_hash, sku, item_name, description, category_id, quantity, min_stock, is_approved, is_archived, added_by, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0, ?, NOW(), NOW())");
    $stmt->execute([$i_hash, $sku, $itemName, $description, $categoryId, $quantity, $minStock, $isApproved, $_SESSION['user_id']]);

    // Log activity
    $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, event_type, action_details, ip_address, user_agent) VALUES (?, 'item_added', ?, NULL, ?)");
    $stmt->execute([$_SESSION['user_id'], "Added item: $itemName (SKU: $sku)", $_SERVER['HTTP_USER_AGENT'] ?? '']);

    $redirect = ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'super_admin') ? '../public/inventory_list.php?msg=item_added' : '../public/inventory_list.php?msg=pending';
    header('Location: ' . $redirect);
    exit();
}

if ($action === 'update_item') {
    require_any_role(['admin', 'super_admin']);
    $hash = $_POST['hash'] ?? '';
    $sku = trim($_POST['sku'] ?? '');
    $itemName = trim($_POST['item_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $categoryId = filter_var($_POST['category_id'] ?? '', FILTER_VALIDATE_INT);
    $quantity = filter_var($_POST['quantity'] ?? '', FILTER_VALIDATE_INT);
    $minStock = filter_var($_POST['min_stock'] ?? '', FILTER_VALIDATE_INT);

    if ($hash === '' || $sku === '' || $itemName === '' || $description === '' || $quantity === false || $minStock === false) {
        header('Location: ../public/edit_item.php?item=' . urlencode($hash) . '&error=invalid_input');
        exit();
    }

    // Check if SKU already exists (excluding current item)
    $stmt = $pdo->prepare('SELECT id FROM inventory WHERE sku = ? AND i_hash != ?');
    $stmt->execute([$sku, $hash]);
    if ($stmt->fetch()) {
        header('Location: ../public/edit_item.php?item=' . urlencode($hash) . '&error=sku_exists');
        exit();
    }

    $stmt = $pdo->prepare('UPDATE inventory SET sku = ?, item_name = ?, description = ?, category_id = ?, quantity = ?, min_stock = ?, updated_at = NOW() WHERE i_hash = ? AND is_archived = 0');
    $stmt->execute([$sku, $itemName, $description, $categoryId, $quantity, $minStock, $hash]);

    // Log activity
    $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, event_type, action_details, ip_address, user_agent) VALUES (?, 'item_updated', ?, NULL, ?)");
    $stmt->execute([$_SESSION['user_id'], "Updated item: $itemName (SKU: $sku)", $_SERVER['HTTP_USER_AGENT'] ?? '']);

    header('Location: ../public/view_item.php?item=' . urlencode($hash) . '&msg=updated');
    exit();
}

if ($action === 'restore_item') {
    require_any_role(['admin', 'super_admin']);
    $hash = $_POST['hash'] ?? '';
    if ($hash === '') {
        header('Location: ../public/archived_items.php?error=missing_hash');
        exit();
    }
    $stmt = $pdo->prepare('UPDATE inventory SET is_archived = 0, updated_at = NOW() WHERE i_hash = ?');
    $result = $stmt->execute([$hash]);
    if ($result && $stmt->rowCount() > 0) {
        // Log activity
        $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, event_type, action_details, ip_address, user_agent) VALUES (?, 'item_restored', ?, NULL, ?)");
        $stmt->execute([$_SESSION['user_id'], "Restored item with hash: $hash", $_SERVER['HTTP_USER_AGENT'] ?? '']);
        header('Location: ../public/archived_items.php?msg=restored');
    } else {
        header('Location: ../public/archived_items.php?error=update_failed');
    }
    exit();
}

if ($action === 'delete_item') {
    require_any_role(['admin', 'super_admin']);
    $hash = $_POST['hash'] ?? '';
    if ($hash === '') {
        header('Location: ../public/inventory_list.php?error=missing_hash');
        exit();
    }

    $stmt = $pdo->prepare('SELECT item_name, sku FROM inventory WHERE i_hash = ?');
    $stmt->execute([$hash]);
    $item = $stmt->fetch();
    if (!$item) {
        header('Location: ../public/inventory_list.php?error=item_not_found');
        exit();
    }

    $stmt = $pdo->prepare('DELETE FROM inventory WHERE i_hash = ?');
    $stmt->execute([$hash]);
    if ($stmt->rowCount() === 0) {
        header('Location: ../public/inventory_list.php?error=delete_failed');
        exit();
    }

    $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, event_type, action_details, ip_address, user_agent) VALUES (?, 'item_deleted', ?, NULL, ?)");
    $stmt->execute([$_SESSION['user_id'], "Deleted item: {$item['item_name']} (SKU: {$item['sku']})", $_SERVER['HTTP_USER_AGENT'] ?? '']);

    header('Location: ../public/inventory_list.php?msg=item_deleted');
    exit();
}

header('Location: ../public/dashboard.php?error=invalid_action');
exit();
