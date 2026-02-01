<?php
/**
 * Edit Product Page
 * Task 2: UPDATE - Edit existing product
 * Security: Prepared statements, input validation
 */

require_once '../config/db.php';
require_once '../assets/includes/auth.php';
require_once '../assets/includes/functions.php';

$pageTitle = 'Edit Product';

// Validate and get product ID
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    setFlashMessage("Invalid product ID", "danger");
    redirect('index.php');
}

// Fetch product details using prepared statement
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    setFlashMessage("Product not found", "danger");
    redirect('index.php');
}

$product = $result->fetch_assoc();
$stmt->close();

// Fetch categories for dropdown
$categories = $conn->query("SELECT * FROM categories ORDER BY category_name");

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get and sanitize input
    $name = trim($_POST['name'] ?? '');
    $category_id = intval($_POST['category_id'] ?? 0);
    $price = floatval($_POST['price'] ?? 0);
    $quantity = intval($_POST['quantity'] ?? 0);
    
    // Server-side validation
    if (empty($name)) {
        $errors[] = "Product name is required";
    }
    if ($category_id <= 0) {
        $errors[] = "Please select a category";
    }
    if ($price <= 0) {
        $errors[] = "Price must be greater than 0";
    }
    if ($quantity < 0) {
        $errors[] = "Quantity cannot be negative";
    }
    
    // If no errors, update database
    if (empty($errors)) {
        // Prepared statement to prevent SQL injection
        $stmt = $conn->prepare("UPDATE products SET name = ?, category_id = ?, price = ?, quantity = ? WHERE id = ?");
        $stmt->bind_param("sidii", $name, $category_id, $price, $quantity, $id);
        
        if ($stmt->execute()) {
            setFlashMessage("Product updated successfully!");
            redirect('index.php');
        } else {
            $errors[] = "Error updating product: " . $conn->error;
        }
        $stmt->close();
    }
}

include '../assets/includes/header.php';
?>

<div class="page-header">
    <h1>✏️ Edit Product</h1>
    <a href="index.php" class="btn btn-secondary">← Back to Products</a>
</div>

<div class="form-container">
    <div class="card">
        <h2>Update Product Information</h2>
        
        <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul style="margin: 0; padding-left: 20px;">
                <?php foreach ($errors as $error): ?>
                    <li><?= escape($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>
        
        <form method="POST" class="product-form">
            <div class="form-group">
                <label>Product Name *</label>
                <input 
                    type="text" 
                    name="name" 
                    required 
                    placeholder="Enter product name"
                    value="<?= escape($_POST['name'] ?? $product['name']) ?>"
                >
            </div>
            
            <div class="form-group">
                <label>Category *</label>
                <select name="category_id" required>
                    <option value="">-- Select Category --</option>
                    <?php while ($cat = $categories->fetch_assoc()): ?>
                        <option value="<?= $cat['id'] ?>" 
                                <?php 
                                $selected = isset($_POST['category_id']) 
                                    ? ($_POST['category_id'] == $cat['id']) 
                                    : ($cat['id'] == $product['category_id']);
                                echo $selected ? 'selected' : '';
                                ?>>
                            <?= escape($cat['category_name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Price ($) *</label>
                    <input 
                        type="number" 
                        name="price" 
                        step="0.01" 
                        min="0.01" 
                        required 
                        placeholder="0.00"
                        value="<?= escape($_POST['price'] ?? $product['price']) ?>"
                    >
                </div>
                
                <div class="form-group">
                    <label>Quantity *</label>
                    <input 
                        type="number" 
                        name="quantity" 
                        min="0" 
                        required 
                        placeholder="0"
                        value="<?= escape($_POST['quantity'] ?? $product['quantity']) ?>"
                    >
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    ✓ Update Product
                </button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include '../assets/includes/footer.php'; ?>