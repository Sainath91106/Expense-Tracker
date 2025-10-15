<?php
// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'root');      // Default XAMPP username
define('DB_PASSWORD', '');          // Default XAMPP password is empty
define('DB_NAME', 'expense_tracker');

// Application configuration
define('SITE_NAME', 'Expense Tracker');
define('BASE_URL', 'http://' . $_SERVER['HTTP_HOST'] . '/extrac');

// Default timezone
date_default_timezone_set('Asia/Kolkata');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include database connection
require_once __DIR__ . '/database.php';

// Include helper functions
require_once __DIR__ . '/../includes/functions.php';
?>
