<?php
// TechGrab/modules/auth_process.php
require_once '../config/db.php';
require_once '../includes/csrf.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['login_btn'])) {
    header('Location: ../public/login.php');
    exit();
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    header('Location: ../public/login.php?error=invalid_request');
    exit();
}

$user = trim($_POST['username'] ?? '');
$pass = $_POST['password'] ?? '';

if ($user === '' || $pass === '') {
    header('Location: ../public/login.php?error=invalid_credentials');
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND status = 'active'");
$stmt->execute([$user]);
$user_data = $stmt->fetch();

if ($user_data && password_verify($pass, $user_data['password'])) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    session_regenerate_id(true);

    $_SESSION['user_id']   = $user_data['id'];
    $_SESSION['u_hash']    = $user_data['u_hash'];
    $_SESSION['username']  = $user_data['username'];
    $_SESSION['role']      = $user_data['role'];

    $update = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
    $update->execute([$user_data['id']]);

    header('Location: ../public/dashboard.php');
    exit();
}

header('Location: ../public/login.php?error=invalid_credentials');
exit();