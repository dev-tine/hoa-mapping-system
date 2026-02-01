<?php
// fetch_single_polygon.php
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

$hsn = $_GET['hsn'] ?? '';
if (!$hsn) {
    echo json_encode(['status'=>'error','message'=>'No HSN provided']);
    exit;
}

// Query single polygon by HSN
$stmt = $conn->prepare("SELECT hsn, ST_AsGeoJSON(geometry) as geojson, status FROM polygons WHERE hsn=?");
$stmt->bind_param("s", $hsn);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo json_encode(['status'=>'success','polygon'=>$row]);
} else {
    echo json_encode(['status'=>'error','message'=>'Polygon not found for that HSN']);
}

$stmt->close();
$conn->close();
