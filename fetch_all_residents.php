<?php
// fetch_all_residents.php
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

// Only fetch head owners who are NOT yet assigned (properties.resident_id IS NULL)
$sql = "
  SELECT r.id, 
         CONCAT(r.first_name, ' ', r.last_name) AS full_name
    FROM residents AS r
    LEFT JOIN properties AS p ON p.resident_id = r.id
   WHERE r.is_head_owner = 1
     AND p.resident_id IS NULL
   ORDER BY r.last_name, r.first_name
";

$result = $conn->query($sql);
if (!$result) {
    echo json_encode(['status'=>'error','message'=>$conn->error]);
    exit;
}

$residents = [];
while($row = $result->fetch_assoc()) {
    $residents[] = $row;
}

echo json_encode(['status'=>'success','residents'=>$residents]);
$conn->close();
