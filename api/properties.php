<?php
// API for property data
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Include database connection
require_once '../includes/config.php';

// Get all properties
$sql = "SELECT * FROM properties ORDER BY created_at DESC";
$result = $conn->query($sql);

$properties = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $properties[] = $row;
    }
}

echo json_encode([
    'success' => true,
    'data' => $properties
]);

$conn->close();
?>