<?php
// assign_resident.php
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

$hsn        = $_POST['hsn']        ?? '';
$residentId = $_POST['resident_id'] ?? '';

if (!$hsn || !$residentId) {
    echo json_encode(['status'=>'error','message'=>'Missing hsn or resident_id']);
    exit;
}

// STEP 1: CHECK IF THIS RESIDENT ALREADY HAS A PROPERTY ASSIGNED
$checkStmt = $conn->prepare("SELECT 1 FROM properties WHERE resident_id = ? LIMIT 1");
$checkStmt->bind_param("i", $residentId);
$checkStmt->execute();
$checkStmt->store_result();

if ($checkStmt->num_rows > 0) {
    // If there's at least one row, that means the resident is already assigned
    echo json_encode(['status'=>'error','message'=>'Resident is already assigned to a property.']);
    $checkStmt->close();
    $conn->close();
    exit;
}

$checkStmt->close();

// STEP 2: GENERATE NEXT HUSN
function generateHUSN($conn, $hsn) {
    $stmt = $conn->prepare("SELECT COUNT(*) AS cnt FROM properties WHERE hsn=?");
    $stmt->bind_param("s", $hsn);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();
    $count = $row['cnt'];
    $stmt->close();
    $next = $count + 1;
    return $hsn . "-" . str_pad($next, 3, '0', STR_PAD_LEFT);
}

$husn = generateHUSN($conn, $hsn);

// STEP 3: INSERT OCCUPANT
$stmt = $conn->prepare("
    INSERT INTO properties (husn, hsn, resident_id, created_at, updated_at)
    VALUES (?, ?, ?, NOW(), NOW())
");
$stmt->bind_param("ssi", $husn, $hsn, $residentId);

if (!$stmt->execute()) {
    echo json_encode(['status'=>'error','message'=>$stmt->error]);
    $stmt->close();
    $conn->close();
    exit;
}
$stmt->close();

// STEP 4: UPDATE POLYGON STATUS TO 'occupied'
$upd = $conn->prepare("UPDATE polygons SET status='occupied' WHERE hsn=?");
$upd->bind_param("s", $hsn);
$upd->execute();
$upd->close();

$conn->close();

echo json_encode(['status'=>'success','message'=>'Resident assigned successfully.']);
