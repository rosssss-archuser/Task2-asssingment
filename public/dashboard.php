<?php
require_once '../config/db.php';
require_once '../assets/includes/auth.php';
require_once '../assets/includes/functions.php';

$pageTitle = 'Dashboard';

// Get statistics
$totalProducts = $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];
$totalCategories = $conn->query("SELECT COUNT(*) as count FROM categories")->fetch_assoc()['count'];
$lowStockProducts = $conn->query("SELECT COUNT(*) as count FROM products WHERE quantity < 10")->fetch_assoc()['count'];
$totalValue = $conn->query("SELECT SUM(price * quantity) as total FROM products")->fetch_assoc()['total'] ?? 0;

// Get recent products
$recentProducts = $conn->query("
    SELECT p.*, c.category_name 
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    ORDER BY p.id DESC
    LIMIT 5
");

// Get low stock alerts
$lowStockItems = $conn->query("
    SELECT p.*, c.category_name 
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.quantity < 10
    ORDER BY p.quantity ASC
    LIMIT 5
");

include '../assets/includes/header.php';
?>

<div class="dashboard">
    <div class="dashboard-header">
        <h1>Dashboard</h1>
        <p>Welcome back, <?= escape($_SESSION['username']) ?>!</p>
    </div>
    
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon stat-blue">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 7h-9"/>
                    <path d="M14 17H5"/>
                    <circle cx="17" cy="17" r="3"/>
                    <circle cx="7" cy="7" r="3"/>
                </svg>
            </div>
            <div class="stat-content">
                <h3><?= number_format($totalProducts) ?></h3>
                <p>Total Products</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon stat-green">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="18" height="18" rx="2"/>
                    <path d="M3 9h18"/>
                    <path d="M9 21V9"/>
                </svg>
            </div>
            <div class="stat-content">
                <h3><?= number_format($totalCategories) ?></h3>
                <p>Categories</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon stat-orange">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                    <line x1="12" y1="9" x2="12" y2="13"/>
                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
            </div>
            <div class="stat-content">
                <h3><?= number_format($lowStockProducts) ?></h3>
                <p>Low Stock Items</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon stat-purple">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="12" y1="1" x2="12" y2="23"/>
                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                </svg>
            </div>
            <div class="stat-content">
                <h3>$<?= number_format($totalValue, 2) ?></h3>
                <p>Total Inventory Value</p>
            </div>
        </div>
    </div>
    
    <div class="dashboard-grid">
        <div class="card">
            <div class="card-header">
                <h2>Recent Products</h2>
                <a href="index.php" class="btn btn-sm">View All</a>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($product = $recentProducts->fetch_assoc()): ?>
                        <tr>
                            <td><strong><?= escape($product['name']) ?></strong></td>
                            <td><span class="badge"><?= escape($product['category_name']) ?></span></td>
                            <td>$<?= number_format($product['price'], 2) ?></td>
                            <td><?= number_format($product['quantity']) ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2>Low Stock Alerts</h2>
            </div>
            <div class="alert-list">
                <?php if ($lowStockItems->num_rows > 0): ?>
                    <?php while ($item = $lowStockItems->fetch_assoc()): ?>
                    <div class="alert-item">
                        <div class="alert-icon">⚠️</div>
                        <div class="alert-content">
                            <strong><?= escape($item['name']) ?></strong>
                            <span>Only <?= $item['quantity'] ?> left in stock</span>
                        </div>
                        <a href="edit.php?id=<?= $item['id'] ?>" class="btn btn-sm">Restock</a>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="text-muted">All products are well stocked! 🎉</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="quick-actions">
        <h2>Quick Actions</h2>
        <div class="action-grid">
            <a href="add.php" class="action-card">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="12" y1="5" x2="12" y2="19"/>
                    <line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                <span>Add New Product</span>
            </a>
            <a href="index.php" class="action-card">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 7h-9"/>
                    <path d="M14 17H5"/>
                    <circle cx="17" cy="17" r="3"/>
                    <circle cx="7" cy="7" r="3"/>
                </svg>
                <span>View All Products</span>
            </a>
            <a href="search.php" class="action-card">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="m21 21-4.35-4.35"/>
                </svg>
                <span>Search Products</span>
            </a>
        </div>
    </div>
</div>

<?php include '../assets/includes/footer.php'; ?>