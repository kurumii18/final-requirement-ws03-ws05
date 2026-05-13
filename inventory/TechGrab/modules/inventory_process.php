<?php
// TechGrab/modules/inventory_process.php
require_once '../config/db.php';
require_once '../includes/auth_guard.php';
require_once '../includes/csrf.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../public/dashboard.php?error=invalid_request');
    exit();
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    header('Location: ../public/dashboard.php?error=invalid_request');
    exit();
}

require_any_role(['admin', 'super_admin']);

$action = $_POST['action'] ?? '';
$hash = $_POST['hash'] ?? '';

if ($action === 'approve') {
    $stmt = $pdo->prepare("UPDATE inventory SET is_approved = 1 WHERE i_hash = ?");
    if ($stmt->execute([$hash])) {
        // Log the approval for IA Audit
        $log = $pdo->prepare("INSERT INTO activity_logs (user_id, event_type, action_details) VALUES (?, 'item_approved', ?)");
        $log->execute([$_SESSION['user_id'], "Approved hash: $hash"]);
        
        header('Location: ../public/inventory_list.php?msg=approved');
        exit();
    }
}

if ($action === 'restore') {
    $stmt = $pdo->prepare("UPDATE inventory SET is_archived = 0 WHERE i_hash = ?");
    if ($stmt->execute([$hash])) {
        header('Location: ../public/inventory_list.php?msg=restored');
        exit();
    }
}

header('Location: ../public/dashboard.php?error=invalid_action');
exit();