<?php
session_start();

// If logged in, show dashboard, otherwise show login
if (isset($_SESSION['user_id'])) {
    header("Location: public/dashboard.php");
} else {
    header("Location: public/login.php");
}
exit();
