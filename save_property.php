<?php
// save_property.php
header('Content-Type: application/json');

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "aviihai";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Database connection failed."]);
    exit;
}

// Retrieve and sanitize input data
$house_serial = isset($_POST['house_serial']) ? $conn->real_escape_string($_POST['house_serial']) : null;
$geometry = isset($_POST['geometry']) ? $conn->real_escape_string($_POST['geometry']) : null;

if (!$house_serial || !$geometry) {
    echo json_encode(["success" => false, "message" => "Invalid input data."]);
    exit;
}

// Insert property into the database
$query = "INSERT INTO properties (house_serial, geometry, created_at, updated_at) VALUES (?, ST_GeomFromGeoJSON(?), NOW(), NOW())";
$stmt = $conn->prepare($query);
if ($stmt) {
    $stmt->bind_param("ss", $house_serial, $geometry);
    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Property saved successfully."]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to save property."]);
    }
    $stmt->close();
} else {
    echo json_encode(["success" => false, "message" => "Database query preparation failed."]);
}

$conn->close();
?>
