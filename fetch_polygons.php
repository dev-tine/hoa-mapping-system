<?php
// fetch_polygons.php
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

// Now including 'status'
$sql = "SELECT hsn, ST_AsGeoJSON(geometry) AS geojson, status
          FROM polygons";
$result = $conn->query($sql);
if (!$result) {
    echo json_encode(['status'=>'error','message'=>$conn->error]);
    exit;
}

$polygons = [];
while ($row = $result->fetch_assoc()) {
    $polygons[] = $row;
}

echo json_encode(['status'=>'success','polygons'=>$polygons]);
$conn->close();
