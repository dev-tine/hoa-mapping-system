<?php
// update_resident.php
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

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status'=>'error','message'=>'Invalid request']);
    exit;
}

$residentId = $_POST['resident_id'] ?? '';
$firstName  = $_POST['first_name']  ?? '';
$lastName   = $_POST['last_name']   ?? '';
// ... etc. for other fields

if (!$residentId || !$firstName || !$lastName) {
    echo json_encode(['status'=>'error','message'=>'Missing fields']);
    exit;
}

$stmt = $conn->prepare("
    UPDATE residents
       SET first_name=?,
           last_name=?,
           ...
     WHERE id=?
");
$stmt->bind_param("ssi", $firstName, $lastName, $residentId);

if ($stmt->execute()) {
    echo json_encode(['status'=>'success','message'=>'Resident updated successfully.']);
} else {
    echo json_encode(['status'=>'error','message'=>$stmt->error]);
}

$stmt->close();
$conn->close();
