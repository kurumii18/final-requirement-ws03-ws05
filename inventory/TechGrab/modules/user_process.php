<?php
// TechGrab/modules/user_process.php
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

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit();
}

function getUserByHash(PDO $pdo, string $hash, bool $includeArchived = false)
{
    $sql = 'SELECT * FROM users WHERE u_hash = ?';
    if (!$includeArchived) {
        $sql .= ' AND is_archived = 0';
    }
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$hash]);
    return $stmt->fetch();
}

function authorizeUserManagement(array $user): void
{
    if ($_SESSION['role'] === 'super_admin' && $user['role'] !== 'admin') {
        redirect('../public/dashboard.php?error=unauthorized');
    }
    if ($_SESSION['role'] === 'admin' && $user['role'] !== 'staff') {
        redirect('../public/dashboard.php?error=unauthorized');
    }
    if ($user['id'] === $_SESSION['user_id']) {
        redirect('../public/dashboard.php?error=cannot_modify_self');
    }
}

switch ($action) {
    case 'add_user':
        require_any_role(['admin', 'super_admin']);
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $targetRole = $_POST['target_role'] ?? '';

        $allowedRoles = ($_SESSION['role'] === 'super_admin') ? ['admin'] : ['staff'];
        if (!in_array($targetRole, $allowedRoles, true)) {
            redirect('../public/dashboard.php?error=invalid_role');
        }
        if ($username === '' || $password === '') {
            redirect($_SESSION['role'] === 'super_admin' ? '../public/super/manage_admins.php?error=missing_fields' : '../public/manage_users.php?error=missing_fields');
        }

        // Check if username already exists
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            redirect($_SESSION['role'] === 'super_admin' ? '../public/super/manage_admins.php?error=username_exists' : '../public/manage_users.php?error=username_exists');
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $u_hash = bin2hex(random_bytes(16));

        try {
            $stmt = $pdo->prepare('INSERT INTO users (u_hash, username, password, role, status, is_archived, created_at) VALUES (?, ?, ?, ?, ?, 0, NOW())');
            $stmt->execute([$u_hash, $username, $hashedPassword, $targetRole, 'active']);

            // Log activity
            $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, event_type, action_details, ip_address, user_agent) VALUES (?, 'user_added', ?, ?, ?)");
            $stmt->execute([$_SESSION['user_id'], "Added new $targetRole: $username", $_SERVER['REMOTE_ADDR'] ?? '', $_SERVER['HTTP_USER_AGENT'] ?? '']);

            redirect($_SESSION['role'] === 'super_admin' ? '../public/super/manage_admins.php?success=user_added' : '../public/manage_users.php?success=user_added');
        } catch (PDOException $e) {
            $errorCode = 'db_error';
            redirect($_SESSION['role'] === 'super_admin' ? "../public/super/manage_admins.php?error=$errorCode" : "../public/manage_users.php?error=$errorCode");
        }
        break;

    case 'archive_user':
        require_any_role(['admin', 'super_admin']);
        $hash = $_POST['user_hash'] ?? '';
        if ($hash === '') {
            redirect('../public/dashboard.php?error=missing_hash');
        }
        $user = getUserByHash($pdo, $hash);
        if (!$user) {
            redirect('../public/dashboard.php?error=user_not_found');
        }
        authorizeUserManagement($user);
        $stmt = $pdo->prepare('UPDATE users SET is_archived = 1, status = ? WHERE u_hash = ?');
        $stmt->execute(['inactive', $hash]);

        // Log activity
        $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, event_type, action_details, ip_address, user_agent) VALUES (?, 'user_archived', ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], "Archived user: {$user['username']}", $_SERVER['REMOTE_ADDR'] ?? '', $_SERVER['HTTP_USER_AGENT'] ?? '']);

        redirect($_SESSION['role'] === 'super_admin' ? '../public/super/manage_admins.php?success=archived' : '../public/manage_users.php?success=archived');
        break;

    case 'restore_user':
        require_any_role(['admin', 'super_admin']);
        $hash = $_POST['user_hash'] ?? '';
        if ($hash === '') {
            redirect('../public/dashboard.php?error=missing_hash');
        }
        $user = getUserByHash($pdo, $hash, true);
        if (!$user) {
            redirect('../public/dashboard.php?error=user_not_found');
        }
        authorizeUserManagement($user);
        $stmt = $pdo->prepare('UPDATE users SET is_archived = 0, status = ? WHERE u_hash = ?');
        $stmt->execute(['active', $hash]);

        // Log activity
        $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, event_type, action_details, ip_address, user_agent) VALUES (?, 'user_restored', ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], "Restored user: {$user['username']}", $_SERVER['REMOTE_ADDR'] ?? '', $_SERVER['HTTP_USER_AGENT'] ?? '']);

        redirect($_SESSION['role'] === 'super_admin' ? '../public/super/manage_admins.php?success=restored' : '../public/manage_users.php?success=restored');
        break;

    case 'delete_user':
        require_any_role(['admin', 'super_admin']);
        $hash = $_POST['user_hash'] ?? '';
        if ($hash === '') {
            redirect('../public/dashboard.php?error=missing_hash');
        }
        $user = getUserByHash($pdo, $hash, true);
        if (!$user) {
            redirect('../public/dashboard.php?error=user_not_found');
        }
        authorizeUserManagement($user);

        // Remove inventory rows the user created before deleting the user.
        $stmt = $pdo->prepare('DELETE FROM inventory WHERE added_by = ?');
        $stmt->execute([$user['id']]);

        // Remove any linked activity logs first to avoid foreign key violations.
        $stmt = $pdo->prepare('DELETE FROM activity_logs WHERE user_id = ?');
        $stmt->execute([$user['id']]);

        $stmt = $pdo->prepare('DELETE FROM users WHERE u_hash = ?');
        $stmt->execute([$hash]);
        if ($stmt->rowCount() === 0) {
            redirect($_SESSION['role'] === 'super_admin' ? '../public/super/manage_admins.php?error=delete_failed' : '../public/manage_users.php?error=delete_failed');
        }

        // Log activity for the deletion event after the user is removed.
        $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, event_type, action_details, ip_address, user_agent) VALUES (?, 'user_deleted', ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], "Deleted user: {$user['username']}", $_SERVER['REMOTE_ADDR'] ?? '', $_SERVER['HTTP_USER_AGENT'] ?? '']);

        redirect($_SESSION['role'] === 'super_admin' ? '../public/super/manage_admins.php?success=user_deleted' : '../public/manage_users.php?success=user_deleted');
        break;

    case 'reset_password':
        require_any_role(['admin', 'super_admin']);
        $hash = $_POST['user_hash'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        if ($hash === '' || $newPassword === '') {
            redirect('../public/dashboard.php?error=invalid_input');
        }
        $user = getUserByHash($pdo, $hash, true);
        if (!$user) {
            redirect('../public/dashboard.php?error=user_not_found');
        }
        authorizeUserManagement($user);
        $stmt = $pdo->prepare('UPDATE users SET password = ? WHERE u_hash = ?');
        $stmt->execute([password_hash($newPassword, PASSWORD_DEFAULT), $hash]);

        // Log activity
        $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, event_type, action_details, ip_address, user_agent) VALUES (?, 'password_reset', ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], "Reset password for user: {$user['username']}", $_SERVER['REMOTE_ADDR'] ?? '', $_SERVER['HTTP_USER_AGENT'] ?? '']);

        redirect($_SESSION['role'] === 'super_admin' ? '../public/super/manage_admins.php?success=password_reset' : '../public/manage_users.php?success=password_reset');
        break;

    case 'update_user':
        require_any_role(['admin', 'super_admin']);
        $hash = $_POST['user_hash'] ?? '';
        $newUsername = trim($_POST['new_username'] ?? '');
        $newPassword = $_POST['new_password'] ?? '';
        if ($hash === '' || $newUsername === '' || $newPassword === '') {
            redirect('../public/dashboard.php?error=invalid_input');
        }
        $user = getUserByHash($pdo, $hash, true);
        if (!$user) {
            redirect('../public/dashboard.php?error=user_not_found');
        }
        authorizeUserManagement($user);

        // Check if new username already exists (excluding current user)
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? AND u_hash != ?');
        $stmt->execute([$newUsername, $hash]);
        if ($stmt->fetch()) {
            redirect($_SESSION['role'] === 'super_admin' ? '../public/super/manage_admins.php?error=username_exists' : '../public/manage_users.php?error=username_exists');
        }

        $stmt = $pdo->prepare('UPDATE users SET username = ?, password = ? WHERE u_hash = ?');
        $stmt->execute([$newUsername, password_hash($newPassword, PASSWORD_DEFAULT), $hash]);

        // Log activity
        $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, event_type, action_details, ip_address, user_agent) VALUES (?, 'user_updated', ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], "Updated user: {$user['username']} to {$newUsername}", $_SERVER['REMOTE_ADDR'] ?? '', $_SERVER['HTTP_USER_AGENT'] ?? '']);

        redirect($_SESSION['role'] === 'super_admin' ? '../public/super/manage_admins.php?success=user_updated' : '../public/manage_users.php?success=user_updated');
        break;

    default:
        redirect('../public/dashboard.php?error=invalid_action');
}
