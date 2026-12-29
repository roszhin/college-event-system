<?php
session_start();

// Error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'exam_db');

// Create connection
try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Redirect if not logged in
function check_auth($required_role = null) {
    if(!isset($_SESSION['user_id'])) {
        header("Location: college-event-system/auth/login.php");
        exit();
    }
    
    if($required_role && $_SESSION['role'] !== $required_role) {
        header("Location: /");
        exit();
    }
}
?>