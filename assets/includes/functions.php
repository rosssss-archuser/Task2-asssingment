<?php
/**
 * Helper Functions
 * Task 2: Security - XSS Prevention
 */

// Escape output to prevent XSS attacks
function escape($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

// Redirect helper
function redirect($location) {
    header("Location: $location");
    exit;
}

// Flash message - get and clear
function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $message;
    }
    return null;
}

// Flash message - set
function setFlashMessage($message, $type = 'success') {
    $_SESSION['flash_message'] = [
        'text' => $message,
        'type' => $type
    ];
}
?>