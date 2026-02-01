<?php
session_start();

require_once '../config/db.php';
require_once '../assets/includes/functions.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    redirect('dashboard.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (empty($username) || empty($password) || empty($confirm_password)) {
        $error = "All fields are required";
    } elseif (strlen($username) < 3) {
        $error = "Username must be at least 3 characters long";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match";
    } else {
        // Check if username already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = "Username already exists. Please choose another one.";
        } else {
            // Hash password using SHA256
            $hashed_password = hash('sha256', $password);
            
            // Insert new user
            $insert_stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $insert_stmt->bind_param("ss", $username, $hashed_password);
            
            if ($insert_stmt->execute()) {
                $success = "Account created successfully! You can now login.";
                // Clear form
                $_POST = array();
            } else {
                $error = "Error creating account. Please try again.";
            }
            $insert_stmt->close();
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Product Inventory System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h1>📦 Create Account</h1>
                <p>Join Product Inventory System</p>
            </div>
            
            <?php if ($error): ?>
            <div class="alert alert-danger">
                <?= escape($error) ?>
            </div>
            <?php endif; ?>

            <?php if ($success): ?>
            <div class="alert alert-success">
                <?= escape($success) ?>
                <p style="margin-top: 10px; font-size: 13px;">
                    <a href="login.php" style="color: #065F46; font-weight: 600; text-decoration: none;">Click here to login</a>
                </p>
            </div>
            <?php endif; ?>
            
            <form method="POST" class="login-form">
                <div class="form-group">
                    <label>Username</label>
                    <input 
                        type="text" 
                        name="username" 
                        required 
                        autofocus
                        placeholder="Choose a username"
                        value="<?= escape($_POST['username'] ?? '') ?>"
                        minlength="3"
                    >
                    <small style="color: var(--gray); margin-top: 4px; display: block;">
                        At least 3 characters
                    </small>
                </div>
                
                <div class="form-group">
                    <label>Password</label>
                    <input 
                        type="password" 
                        name="password" 
                        required
                        placeholder="Create a strong password"
                        minlength="6"
                    >
                    <small style="color: var(--gray); margin-top: 4px; display: block;">
                        At least 6 characters
                    </small>
                </div>

                <div class="form-group">
                    <label>Confirm Password</label>
                    <input 
                        type="password" 
                        name="confirm_password" 
                        required
                        placeholder="Confirm your password"
                    >
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">
                    Create Account
                </button>
            </form>
            
            <div class="login-footer">
                <p style="margin: 0; font-size: 14px; color: var(--gray);">
                    Already have an account? 
                    <a href="login.php" style="color: var(--primary); font-weight: 600; text-decoration: none;">
                        Login here
                    </a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
