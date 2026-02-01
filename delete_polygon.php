<?php
header('Content-Type: application/json');

// Database config
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "aviihai";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    echo json_encode(['status'=>'error','message'=>'DB connection failed']);
    exit;
}

$hsn = $_POST['hsn'] ?? '';
if (!$hsn) {
    echo json_encode(['status'=>'error','message'=>'No HSN provided']);
    exit;
}

// Optionally, ensure the polygon is actually vacant if you want strict checks
// Query the DB to see if it's vacant
$checkStmt = $conn->prepare("SELECT status FROM polygons WHERE hsn=?");
$checkStmt->bind_param("s", $hsn);
$checkStmt->execute();
$checkRes = $checkStmt->get_result();
if ($checkRes->num_rows > 0) {
    $row = $checkRes->fetch_assoc();
    if ($row['status'] !== 'vacant') {
        echo json_encode(['status'=>'error','message'=>'Polygon is not vacant, cannot delete.']);
        exit;
    }
} else {
    echo json_encode(['status'=>'error','message'=>'HSN not found in DB']);
    exit;
}
$checkStmt->close();

// Proceed to delete
$stmt = $conn->prepare("DELETE FROM polygons WHERE hsn=? AND status='vacant'");
$stmt->bind_param("s", $hsn);
if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(['status'=>'success','message'=>'Polygon deleted']);
    } else {
        echo json_encode(['status'=>'error','message'=>'No polygon deleted, maybe already removed?']);
    }
} else {
    echo json_encode(['status'=>'error','message'=>'DB Error on delete']);
}
$stmt->close();
$conn->close();
