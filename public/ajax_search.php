<?php
/**
 * AJAX Live Search API
 * Task 2: AJAX - Autocomplete search feature
 */

require_once '../config/db.php';

header('Content-Type: text/html; charset=utf-8');

$query = trim($_GET['q'] ?? '');

if (empty($query)) {
    exit;
}

// Search using prepared statement (SQL injection prevention)
$searchTerm = "%$query%";
$stmt = $conn->prepare("
    SELECT p.*, c.category_name 
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.name LIKE ? OR c.category_name LIKE ?
    ORDER BY p.name ASC
    LIMIT 10
");

$stmt->bind_param("ss", $searchTerm, $searchTerm);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo '<div class="search-results-dropdown">';
    while ($row = $result->fetch_assoc()) {
        // XSS prevention with htmlspecialchars
        $productName = htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8');
        $categoryName = htmlspecialchars($row['category_name'], ENT_QUOTES, 'UTF-8');
        $price = number_format($row['price'], 2);
        $quantity = $row['quantity'];
        
        echo '<div class="search-result-item">';
        echo '<div class="result-info">';
        echo '<strong>' . $productName . '</strong>';
        echo '<span class="result-category">' . $categoryName . '</span>';
        echo '</div>';
        echo '<div class="result-details">';
        echo '<span class="result-price">$' . $price . '</span>';
        echo '<span class="result-stock">Stock: ' . $quantity . '</span>';
        echo '</div>';
        echo '</div>';
    }
    echo '</div>';
} else {
    echo '<div class="search-results-dropdown">';
    echo '<div class="no-results-found">❌ No products found</div>';
    echo '</div>';
}

$stmt->close();
?>