<?php
// fetch_resident.php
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

$id = $_GET['id'] ?? '';
if (!$id) {
    echo json_encode(['status'=>'error','message'=>'No resident id']);
    exit;
}

$stmt = $conn->prepare("SELECT * FROM residents WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows > 0) {
    $resident = $res->fetch_assoc();
    echo json_encode(['status'=>'success','resident'=>$resident]);
} else {
    echo json_encode(['status'=>'error','message'=>'Resident not found']);
}

$stmt->close();
$conn->close();
