<?php
// fetch_all_husns.php
header('Content-Type: application/json');

// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "aviihai";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Connection failed: " . $conn->connect_error]);
    exit();
}

// Retrieve house_serial from GET parameters
$house_serial = isset($_GET['house_serial']) ? $conn->real_escape_string($_GET['house_serial']) : null;

if (!$house_serial) {
    echo json_encode(["status" => "error", "message" => "House Serial Number (HSN) is required."]);
    exit();
}

// Fetch available HUSNs (not occupied)
$stmt = $conn->prepare("SELECT house_unit_serial_number FROM properties WHERE house_serial = ? AND head_owner_id IS NULL");
$stmt->bind_param("s", $house_serial);
$stmt->execute();
$result = $stmt->get_result();

$husns = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $husns[] = [
            'house_unit_serial_number' => $row['house_unit_serial_number']
        ];
    }
}

$stmt->close();
$conn->close();

echo json_encode(["status" => "success", "husns" => $husns]);
?>
