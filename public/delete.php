<?php
/**
 * Delete Product Handler
 * Task 2: DELETE - Remove product from database
 * Security: Prepared statements
 */

require_once '../config/db.php';
require_once '../assets/includes/auth.php';
require_once '../assets/includes/functions.php';

// Validate and get product ID
$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    setFlashMessage("Invalid product ID", "danger");
    redirect('index.php');
}

// Delete product using prepared statement (prevent SQL injection)
$stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        setFlashMessage("Product deleted successfully!");
    } else {
        setFlashMessage("Product not found", "danger");
    }
} else {
    setFlashMessage("Error deleting product", "danger");
}

$stmt->close();
redirect('index.php');
?>