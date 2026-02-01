<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? escape($pageTitle) : 'Product Inventory System' ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php if (isset($_SESSION['user_id'])): ?>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <span>📦 Product Inventory System</span>
            </div>
            <ul class="nav-links">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="index.php">All Products</a></li>
                <li><a href="add.php">Add Product</a></li>
                <li><a href="search.php">Search</a></li>
                <li>
                    <span>👤 <?= escape($_SESSION['username']) ?></span>
                    <a href="logout.php" class="logout-btn">Logout</a>
                </li>
            </ul>
        </div>
    </nav>
    <?php endif; ?>
    
    <div class="main-container">
        <?php 
        $flash = getFlashMessage();
        if ($flash): 
        ?>
        <div class="alert alert-<?= escape($flash['type']) ?>">
            <?= escape($flash['text']) ?>
        </div>
        <?php endif; ?>
    