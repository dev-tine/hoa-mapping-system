<?php
// fetch_properties.php
header('Content-Type: application/json');

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "aviihai";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    echo json_encode(['status'=>'error','message'=>'DB connection failed']);
    exit;
}

// occupant data: properties + residents
$sql = "
  SELECT p.hsn,
         p.husn,
         r.id AS resident_id,
         CONCAT(r.first_name, ' ', r.last_name) AS full_name,
         r.street,
         r.address,
         r.housing_status,
         r.dues_status
    FROM properties p
    JOIN residents r ON p.resident_id = r.id
  ORDER BY p.hsn, p.husn
";
$result = $conn->query($sql);

if (!$result) {
    echo json_encode(['status'=>'error','message'=>$conn->error]);
    exit;
}

$occupants = [];
while($row = $result->fetch_assoc()) {
    $occupants[] = $row;
}

echo json_encode(['status'=>'success','occupants'=>$occupants]);
$conn->close();
