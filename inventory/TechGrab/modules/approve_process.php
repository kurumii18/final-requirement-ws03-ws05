
<?php
// TechGrab/modules/approve_process.php
require_once '../config/db.php';
require_once '../includes/auth_guard.php';
require_once '../includes/csrf.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../public/dashboard.php?error=invalid_request');
    exit();
}

require_any_role(['admin', 'super_admin']);

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    header('Location: ../public/dashboard.php?error=invalid_request');
    exit();
}

$i_hash = $_POST['hash'] ?? '';
if ($i_hash === '') {
    header('Location: ../public/inventory_list.php?error=missing_hash');
    exit();
}

$stmt = $pdo->prepare("UPDATE inventory SET is_approved = 1 WHERE i_hash = ?");
$result = $stmt->execute([$i_hash]);
if ($result && $stmt->rowCount() > 0) {
    // Log activity
    $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, event_type, action_details, ip_address, user_agent) VALUES (?, 'item_approved', ?, NULL, ?)");
    $stmt->execute([$_SESSION['user_id'], "Approved item with hash: $i_hash", $_SERVER['HTTP_USER_AGENT'] ?? '']);
    header('Location: ../public/inventory_list.php?msg=approved');
} else {
    header('Location: ../public/inventory_list.php?error=update_failed');
}
exit();