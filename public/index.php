<?php

/**
 * Product List Page (index.php)
 * Task 2: READ - Display all products
 * Features: Live AJAX search
 */

require_once '../config/db.php';
require_once '../assets/includes/auth.php';
require_once '../assets/includes/functions.php';

$pageTitle = 'All Products';

// Fetch all products with category names using JOIN
$sql = "
    SELECT p.*, c.category_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    ORDER BY p.id DESC
";
$result = $conn->query($sql);

include '../assets/includes/header.php';
?>

<div class="page-header">
    <h1>📦 All Products</h1>
    <a href="add.php" class="btn btn-primary">➕ Add New Product</a>
</div>

<div class="card">
    <!-- Live Search Box -->
    <div class="search-box">
        <input 
            type="text" 
            id="liveSearch" 
            placeholder="🔍 Live search by product name or category..." 
            class="search-input"
        >
    </div>
    
    <!-- AJAX Search Results will appear here -->
    <div id="searchResults"></div>
    
    <!-- Main Product Table -->
    <div id="productsTable">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td>#<?= $row['id'] ?></td>
                            <td><strong><?= escape($row['name']) ?></strong></td>
                            <td>
                                <span class="badge"><?= escape($row['category_name']) ?></span>
                            </td>
                            <td>$<?= number_format($row['price'], 2) ?></td>
                            <td>
                                <span class="stock-badge <?= $row['quantity'] < 10 ? 'low-stock' : '' ?>">
                                    <?= $row['quantity'] ?>
                                </span>
                            </td>
                            <td class="actions">
                                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-info">
                                    ✏️ Edit
                                </a>
                                <a href="delete.php?id=<?= $row['id'] ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Are you sure you want to delete this product?')">
                                    🗑️ Delete
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 40px;">
                                <p>No products found. <a href="add.php">Add your first product</a></p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- AJAX Search Script -->
<script src="../assets/js/search.js"></script>

<?php include '../assets/includes/footer.php'; ?>