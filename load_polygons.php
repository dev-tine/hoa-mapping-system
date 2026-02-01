<?php
// load_polygons.php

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
    echo json_encode(['error' => 'Connection failed: ' . $conn->connect_error]);
    exit;
}

// Fetch all properties with their geometries
$sql = "SELECT 
            p.house_serial, 
            p.house_number, 
            p.street, 
            p.status, 
            p.payment_status, 
            ST_AsGeoJSON(p.geometry) AS geometry,
            r.name AS head_owner,
            r.id AS head_owner_id
        FROM 
            properties p
        LEFT JOIN 
            residents r ON p.house_serial = r.house_serial AND r.is_head_owner = 1";
$result = $conn->query($sql);

$properties = [];

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        // If details are missing, set them to "-"
        $row['house_number'] = !empty($row['house_number']) ? $row['house_number'] : '-';
        $row['street'] = !empty($row['street']) ? $row['street'] : '-';
        $row['head_owner'] = !empty($row['head_owner']) ? $row['head_owner'] : '-';
        $row['head_owner_id'] = !empty($row['head_owner_id']) ? $row['head_owner_id'] : '-';
        $row['status'] = !empty($row['status']) ? $row['status'] : '-';
        $row['payment_status'] = !empty($row['payment_status']) ? $row['payment_status'] : '-';

        $properties[] = [
            'house_serial' => $row['house_serial'],
            'house_number' => $row['house_number'],
            'street' => $row['street'],
            'status' => $row['status'],
            'payment_status' => $row['payment_status'],
            'geometry' => $row['geometry'],
            'head_owner' => $row['head_owner'],
            'head_owner_id' => $row['head_owner_id']
        ];
    }
}

echo json_encode($properties);

$conn->close();
?>
