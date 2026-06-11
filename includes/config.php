<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'real_estate');

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't display errors in production
ini_set('log_errors', 1);

// Define error log path
$log_file = __DIR__ . '/../error.log';
ini_set('error_log', $log_file);

// Try to create connection but handle failure gracefully for testing
$conn = null;
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        error_log("Database connection failed: " . $conn->connect_error);
        $conn = null;
    } else {
        // Set charset
        $conn->set_charset("utf8mb4");
        $conn->options(MYSQLI_OPT_CONNECT_TIMEOUT, 10);
    }
} catch (Exception $e) {
    error_log("Database connection exception: " . $e->getMessage());
    // If connection fails, set conn to null
    $conn = null;
}

// Function to check if database is available
function isDatabaseAvailable() {
    global $conn;
    return $conn !== null;
}

// Function to get database connection
function getDbConnection() {
    global $conn;
    return $conn;
}

// Function to validate and sanitize input
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Function to validate email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Function to validate numeric input
function validateNumeric($value) {
    return is_numeric($value) && $value > 0;
}

// Function to log errors with timestamp
function logError($message, $context = []) {
    $log_message = date('[Y-m-d H:i:s] ') . $message;
    
    if (!empty($context)) {
        $log_message .= " Context: " . json_encode($context);
    }
    
    error_log($log_message);
}

// Function to escape HTML output
function safeOutput($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

// Function to check if user is logged in (for admin pages)
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Function to redirect if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

// Function to sanitize and validate property type
function validatePropertyType($type) {
    $valid_types = ['house', 'apartment', 'condo', 'villa', 'commercial', 'land'];
    return in_array(strtolower($type), $valid_types) ? strtolower($type) : 'house';
}

// Function to sanitize and validate property status
function validatePropertyStatus($status) {
    $valid_statuses = ['for_sale', 'for_rent'];
    return in_array(strtolower($status), $valid_statuses) ? strtolower($status) : 'for_sale';
}
?>