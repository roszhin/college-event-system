<?php
require_once 'includes/config.php';

// Simple router
$request = $_GET['url'] ?? '';
$request = trim($request, '/');
$parts = explode('/', $request);

// Default routes
if(empty($request)) {
    header("Location: /auth/login.php");
    exit();
}

// Handle other routes if needed
// This is a basic example - you might want a more robust router
switch($parts[0]) {
    case 'admin':
        require_once 'admin/dashboard.php';
        break;
    case 'student':
        require_once 'student/dashboard.php';
        break;
    default:
        if(file_exists($request.'.php')) {
            require_once $request.'.php';
        } else {
            http_response_code(404);
            require_once 'includes/404.php';
        }
}
?>