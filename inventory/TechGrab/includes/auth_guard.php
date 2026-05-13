<?php
// TechGrab/includes/auth_guard.php
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Strict');
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        ini_set('session.cookie_secure', '1');
    }
    session_start();
}

function require_login(): void
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../public/login.php');
        exit();
    }
}

function require_role(string $requiredRole): void
{
    require_login();
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== $requiredRole) {
        header('Location: ../public/dashboard.php?error=unauthorized');
        exit();
    }
}

function require_any_role(array $allowedRoles): void
{
    require_login();
    if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $allowedRoles, true)) {
        header('Location: ../public/dashboard.php?error=unauthorized');
        exit();
    }
}

function safe_redirect(string $location): void
{
    header('Location: ' . $location);
    exit();
}
