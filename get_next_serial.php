<?php
// get_next_serial.php

header('Content-Type: application/json');

// Database connection parameters
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "aviihai_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    echo json_encode(['error' => 'Database connection failed.']);
    exit;
}

// Fetch the last house_serial
$sql = "SELECT house_serial FROM properties ORDER BY id DESC LIMIT 1";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $last_serial = $row['house_serial'];
    // Extract the numeric part assuming format 'HSN-XXX'
    $prefix = 'HSN-';
    if (substr($last_serial, 0, strlen($prefix)) === $prefix) {
        $num = (int)substr($last_serial, strlen($prefix));
        $next_num = $num + 1;
        $next_serial = $prefix . str_pad($next_num, 3, '0', STR_PAD_LEFT);
    } else {
        // If format is unexpected, start with HSN-001
        $next_serial = 'HSN-001';
    }
} else {
    // If no entries, start with HSN-001
    $next_serial = 'HSN-001';
}

echo json_encode(['next_serial' => $next_serial]);

$conn->close();
?>
