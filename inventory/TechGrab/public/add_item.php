<?php
require_once '../config/db.php';
require_once '../includes/auth_guard.php';
require_once '../includes/csrf.php';
require_login();
$role = $_SESSION['role']; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Item | TechGrab</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* TECHGRAB NAVY PALETTE */
        :root {
            --tg-midnight: #0f172a;  /* Main deep background */
            --tg-slate: #1e293b;     /* Sidebar & Panel color */
            --tg-accent: #3b82f6;    /* Vibrant blue for buttons */
            --tg-text: #f8fafc;
            --tg-muted: #94a3b8;
        }

        body.dashboard-body { 
            background-color: var(--tg-midnight); 
            color: var(--tg-text);
            margin: 0;
            font-family: 'Inter', sans-serif;
        }

        .form-panel { 
            background: var(--tg-slate); 
            border: 1px solid rgba(255, 255, 255, 0.05);
            padding: 2.5rem;
            border-radius: 0.75rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);
        }

        .page-header h1 { 
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .page-header p { color: var(--tg-muted); }

        label { 
            display: block; 
            margin-bottom: 0.6rem; 
            font-weight: 600; 
            color: var(--tg-text);
            font-size: 0.9rem;
        }

        /* INPUTS: Pure White for data entry visibility */
        input[type="text"], 
        input[type="number"], 
        select, 
        textarea {
            width: 100%;
            padding: 0.85rem;
            border: 2px solid transparent;
            border-radius: 0.5rem;
            background-color: #ffffff !important;
            color: #0f172a !important; /* Dark text for white background */
            font-size: 1rem;
            margin-bottom: 1.5rem;
            box-sizing: border-box;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: var(--tg-accent);
        }

        textarea { resize: none; }

        /* Role-based feedback */
        .info-card {
            background: rgba(59, 130, 246, 0.15);
            color: #60a5fa;
            padding: 1rem;
            border-radius: 0.5rem;
            margin-top: 1rem;
            border: 1px solid rgba(59, 130, 246, 0.3);
            font-size: 0.85rem;
        }

        /* The Search/Save button style from your screenshot */
        .btn-save-item {
            background: var(--tg-accent);
            color: white;
            padding: 1rem 3.5rem;
            border: none;
            border-radius: 0.5rem;
            font-weight: 700;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.2s;
            text-transform: capitalize;
        }

        .btn-save-item:hover {
            background: #2563eb;
            filter: brightness(1.1);
        }

        .btn-cancel {
            color: var(--tg-muted);
            text-decoration: none;
            font-weight: 600;
            margin-right: 2rem;
        }

        .btn-cancel:hover { color: #f87171; }
    </style>
</head>
<body class="dashboard-body">
    <div class="main-container">
        <?php include '../includes/sidebar.php'; ?>
        
        <div class="content">
            <!-- Error messages -->
            <?php if (isset($_GET['error'])): ?>
                <div style="background: #ef4444; color: white; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem;">
                    <?= $_GET['error'] === 'sku_exists' ? 'SKU already exists in the system.' : 'Please fill in all fields correctly.' ?>
                </div>
            <?php endif; ?>

            <div class="page-header">
                <div>
                    <h1>Add Inventory Item</h1>
                    <p>Registering a new technical asset into the database.</p>
                </div>
                <div class="button-group">
                    <a class="button secondary" style="color:var(--tg-accent);" href="inventory_list.php">Back to Inventory</a>
                </div>
            </div>

            <div class="form-panel">
                <form action="../modules/item_process.php" method="POST">
                    <input type="hidden" name="action" value="add_item">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">

                    <div style="display: grid; grid-template-columns: 1.6fr 1fr; gap: 3.5rem;">
                        
                        <!-- Left Column: Primary Data -->
                        <div>
                            <label>Item Name</label>
                            <input type="text" name="item_name" placeholder="e.g. RTX 5070" required>

                            <label>SKU (Stock Keeping Unit)</label>
                            <input type="text" name="sku" placeholder="SKU-1234" required>

                            <label>Technical Description</label>
                            <!-- FIXED PLACEMENT: Using the wide column for description -->
                            <textarea name="description" rows="12" placeholder="Describe the asset specs here..." required></textarea>
                        </div>

                        <!-- Right Column: Settings -->
                        <div style="border-left: 1px solid rgba(255,255,255,0.1); padding-left: 3.5rem;">
                            <label>Category</label>
                            <select name="category_id" required>
                                <option value="">Select Category</option>
                                <?php
                                $stmt = $pdo->query('SELECT id, cat_name FROM categories ORDER BY cat_name');
                                while ($category = $stmt->fetch()) {
                                    echo '<option value="' . htmlspecialchars($category['id'], ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($category['cat_name'], ENT_QUOTES, 'UTF-8') . '</option>';
                                }
                                ?>
                            </select>

                            <label>Current Stock</label>
                            <input type="number" name="quantity" min="1" required>

                            <label>Minimum Stock Level</label>
                            <input type="number" name="min_stock" min="0" required>

                            <div class="info-card">
                                <?php if ($role === 'admin'): ?>
                                    <strong>Admin:</strong> This entry will be automatically <b>Approved</b>.
                                <?php else: ?>
                                    <strong>Staff:</strong> This entry requires manual verification.
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Action Bar -->
                    <div style="margin-top: 3.5rem; display: flex; justify-content: flex-end; align-items: center; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 2rem;">
                        <a href="inventory_list.php" class="btn-cancel">Discard Changes</a>
                        <button type="submit" class="btn-save-item">Save Item to Inventory</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="../assets/js/app.js"></script>
</body>
</html>