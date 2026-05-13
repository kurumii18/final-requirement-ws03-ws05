<?php
// TechGrab/public/login.php
require_once '../includes/csrf.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | TechGrab</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <!-- Using Google Fonts for that premium look -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
</head>
<body>

    <div class="login-card">
        <div class="login-header">
            <h1>TechGrab</h1>
            <p style="color: #94a3b8; font-size: 0.875rem;">Inventory Management System</p>
        </div>

        <?php if (isset($_GET['error'])): ?>
            <div style="background: #f87171; color: white; padding: 1rem; border-radius: 1rem; margin-bottom: 1rem; text-align: center;">
                <?php
                    switch ($_GET['error']) {
                        case 'invalid_credentials':
                            echo 'Incorrect username or password. Please try again.';
                            break;
                        case 'invalid_request':
                            echo 'Invalid login request. Please refresh and try again.';
                            break;
                        default:
                            echo htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8');
                    }
                ?>
            </div>
        <?php endif; ?>

        <form action="../modules/auth_process.php" method="POST" style="margin-top: 1.5rem;">
            <label style="font-size: 0.75rem; font-weight: 700; color: #64748b; text-transform: uppercase;">Username</label>
            <input type="text" name="username" placeholder="Enter your username" required autofocus>
            
            <label style="font-size: 0.75rem; font-weight: 700; color: #64748b; text-transform: uppercase;">Password</label>
            <input type="password" name="password" placeholder="••••••••" required>
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
            <button type="submit" name="login_btn" style="margin-top: 1rem;">Sign In</button>
        </form>
        
        <p style="text-align: center; margin-top: 1.5rem; font-size: 0.75rem; color: #475569;">
            &copy; 2026 TechGrab Security Inc.
        </p>
    </div>

</body>
</html>
