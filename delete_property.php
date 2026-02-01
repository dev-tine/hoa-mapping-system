<?php
// delete_property.php

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Invalid request method.";
    exit;
}

// Database connection parameters
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "aviihai_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    echo "Connection failed: " . $conn->connect_error;
    exit;
}

// Retrieve POST data
$house_serial = $_POST['house_serial'] ?? '';

// Validate required fields
if(empty($house_serial)) {
    echo "House Serial Number is required.";
    exit;
}

// Check if the property is connected to any resident
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM residents WHERE house_serial = ?");
$stmt->bind_param("s", $house_serial);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if($row['count'] > 0) {
    echo "Cannot delete property. It is connected to a resident.";
    $stmt->close();
    $conn->close();
    exit;
}
$stmt->close();

// Proceed to delete the property
$stmt = $conn->prepare("DELETE FROM properties WHERE house_serial = ?");
$stmt->bind_param("s", $house_serial);

if ($stmt->execute()) {
    if($stmt->affected_rows > 0){
        echo "Property deleted successfully!";
    } else {
        echo "Property not found.";
    }
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
