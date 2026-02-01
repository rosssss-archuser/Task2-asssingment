<?php
/**
 * Advanced Search Page
 * Task 2: Search by price range and category
 */

require_once '../config/db.php';
require_once '../assets/includes/auth.php';
require_once '../assets/includes/functions.php';

$pageTitle = 'Search Products';

// Fetch categories for filter dropdown
$categories = $conn->query("SELECT * FROM categories ORDER BY category_name");

$searchResults = null;
$searchPerformed = false;
$searchCount = 0;

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['search'])) {
    $searchPerformed = true;
    
    $keyword = trim($_GET['keyword'] ?? '');
    $category_id = intval($_GET['category_id'] ?? 0);
    $min_price = $_GET['min_price'] ?? '';
    $max_price = $_GET['max_price'] ?? '';
    
    // Build query with prepared statements
    $sql = "SELECT p.*, c.category_name FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id WHERE 1=1";
    $params = [];
    $types = "";
    
    // Add keyword search
    if (!empty($keyword)) {
        $sql .= " AND p.name LIKE ?";
        $params[] = "%$keyword%";
        $types .= "s";
    }
    
    // Add category filter
    if ($category_id > 0) {
        $sql .= " AND p.category_id = ?";
        $params[] = $category_id;
        $types .= "i";
    }
    
    // Add price range filter - Min Price
    if ($min_price !== '' && is_numeric($min_price)) {
        $sql .= " AND p.price >= ?";
        $params[] = floatval($min_price);
        $types .= "d";
    }
    
    // Add price range filter - Max Price
    if ($max_price !== '' && is_numeric($max_price)) {
        $sql .= " AND p.price <= ?";
        $params[] = floatval($max_price);
        $types .= "d";
    }
    
    $sql .= " ORDER BY p.id DESC";
    
    // Execute query with prepared statement
    if (!empty($params)) {
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $searchResults = $stmt->get_result();
    } else {
        $searchResults = $conn->query($sql);
    }
    
    $searchCount = $searchResults->num_rows;
}

include '../assets/includes/header.php';
?>

<div class="page-header">
    <h1>🔍 Search Products</h1>
    <a href="index.php" class="btn btn-secondary">← Back to Products</a>
</div>

<div class="search-container">
    <div class="card">
        <h2>Search Filters</h2>
        <form method="GET" class="search-form">
            <input type="hidden" name="search" value="1">
            
            <div class="form-group">
                <label>Product Name</label>
                <input 
                    type="text" 
                    name="keyword" 
                    placeholder="Enter product name"
                    value="<?= escape($_GET['keyword'] ?? '') ?>"
                >
            </div>
            
            <div class="form-group">
                <label>Category</label>
                <select name="category_id">
                    <option value="">-- All Categories --</option>
                    <?php 
                    $categories->data_seek(0);
                    while ($cat = $categories->fetch_assoc()): 
                    ?>
                        <option value="<?= $cat['id'] ?>" 
                                <?= (isset($_GET['category_id']) && $_GET['category_id'] == $cat['id']) ? 'selected' : '' ?>>
                            <?= escape($cat['category_name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Min Price ($)</label>
                    <input 
                        type="number" 
                        name="min_price" 
                        step="0.01" 
                        min="0"
                        placeholder="0.00"
                        value="<?= escape($_GET['min_price'] ?? '') ?>"
                    >
                </div>
                
                <div class="form-group">
                    <label>Max Price ($)</label>
                    <input 
                        type="number" 
                        name="max_price" 
                        step="0.01" 
                        min="0"
                        placeholder="0.00"
                        value="<?= escape($_GET['max_price'] ?? '') ?>"
                    >
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    🔍 Search
                </button>
                <a href="search.php" class="btn btn-secondary">Clear</a>
            </div>
        </form>
    </div>
    
    <?php if ($searchPerformed): ?>
    <div class="card">
        <h2>Search Results</h2>
        
        <?php if ($searchResults && $searchCount > 0): ?>
            <p class="search-count">✅ Found <?= $searchCount ?> product(s)</p>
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
                        <?php while ($row = $searchResults->fetch_assoc()): ?>
                        <tr>
                            <td>#<?= $row['id'] ?></td>
                            <td><strong><?= escape($row['name']) ?></strong></td>
                            <td><span class="badge"><?= escape($row['category_name']) ?></span></td>
                            <td>$<?= number_format($row['price'], 2) ?></td>
                            <td>
                                <span class="stock-badge <?= $row['quantity'] < 10 ? 'low-stock' : '' ?>">
                                    <?= $row['quantity'] ?>
                                </span>
                            </td>
                            <td class="actions">
                                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-info">✏️ Edit</a>
                                <a href="delete.php?id=<?= $row['id'] ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Delete this product?')">🗑️ Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="no-results">
                <p style="font-size: 48px;">❌</p>
                <p>No products found matching your search criteria</p>
                <a href="search.php" class="btn btn-secondary">Try Again</a>
            </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>

<?php include '../assets/includes/footer.php'; ?>