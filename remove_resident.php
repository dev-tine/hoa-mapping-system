<?php
// remove_resident.php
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
    echo json_encode(['status'=>'error','message'=>'Invalid request method']);
    exit;
}

$husn = $_POST['husn'] ?? '';
if (!$husn) {
    echo json_encode(['status'=>'error','message'=>'Missing husn']);
    exit;
}

// 1) Find the hsn from this husn
$stmt = $conn->prepare("SELECT hsn FROM properties WHERE husn=?");
$stmt->bind_param("s", $husn);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) {
    echo json_encode(['status'=>'error','message'=>'No occupant found for that HUSN']);
    $stmt->close();
    $conn->close();
    exit;
}
$row = $res->fetch_assoc();
$hsn = $row['hsn'];
$stmt->close();

// 2) Delete occupant
$del = $conn->prepare("DELETE FROM properties WHERE husn=?");
$del->bind_param("s", $husn);
if (!$del->execute()) {
    echo json_encode(['status'=>'error','message'=>$del->error]);
    $del->close();
    $conn->close();
    exit;
}
$del->close();

// 3) Check occupant count -> if 0 => set polygon vacant
$stmt2 = $conn->prepare("SELECT COUNT(*) AS cnt FROM properties WHERE hsn=?");
$stmt2->bind_param("s", $hsn);
$stmt2->execute();
$res2 = $stmt2->get_result();
$r2   = $res2->fetch_assoc();
$count = $r2['cnt'];
$stmt2->close();

if ($count == 0) {
    $upd = $conn->prepare("UPDATE polygons SET status='vacant' WHERE hsn=?");
    $upd->bind_param("s", $hsn);
    $upd->execute();
    $upd->close();
}

$conn->close();

echo json_encode(['status'=>'success','message'=>'Resident removed from property.']);
