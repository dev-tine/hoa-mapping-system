<?php
// generate_hsn.php
header('Content-Type: text/plain');

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "aviihai";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT hsn FROM polygons ORDER BY hsn DESC LIMIT 1";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    // e.g. 'HSN010'
    $lastHSN = $row['hsn'];
    // parse numeric part
    $numPart = preg_replace('/\D/', '', $lastHSN);
    $nextNum = intval($numPart) + 1;
} else {
    $nextNum = 1;
}

$nextHSN = 'HSN' . str_pad($nextNum, 3, '0', STR_PAD_LEFT);
echo $nextHSN;

$conn->close();
