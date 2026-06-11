<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'real_estate');

// Try to create connection but handle failure gracefully for testing
$conn = null;
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        // Don't die, just set conn to null for graceful handling
        $conn = null;
    } else {
        // Set charset
        $conn->set_charset("utf8");
    }
} catch (Exception $e) {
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
?>