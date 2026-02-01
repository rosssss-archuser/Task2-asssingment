<?php
/**
 * Logout Handler
 * Task 2: Session Management
 */

session_start();
session_destroy();
header("Location: login.php");
exit;
?>