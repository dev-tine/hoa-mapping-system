<?php
// get_residents.php
require 'db_connect.php';

// Check if 'id' is set for single resident
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "SELECT *, 
            TIMESTAMPDIFF(YEAR, birthdate, CURDATE()) AS age 
            FROM residents 
            WHERE id = $id";
    $result = $conn->query($sql);

    $resident = [];
    if ($result->num_rows > 0) {
        $resident = $result->fetch_assoc();
    }

    echo json_encode([$resident]);
} else {
    // Initialize query
    $sql = "SELECT *, 
            TIMESTAMPDIFF(YEAR, birthdate, CURDATE()) AS age 
            FROM residents 
            WHERE 1=1";

    // Apply filters if any
    if (isset($_GET['housing_status']) && $_GET['housing_status'] != '') {
        $housing_status = $conn->real_escape_string($_GET['housing_status']);
        $sql .= " AND housing_status = '$housing_status'";
    }

    if (isset($_GET['pwd_status']) && $_GET['pwd_status'] != '') {
        $pwd_status = $conn->real_escape_string($_GET['pwd_status']);
        $sql .= " AND pwd_status = '$pwd_status'";
    }

    if (isset($_GET['street']) && $_GET['street'] != '') {
        $street = $conn->real_escape_string($_GET['street']);
        $sql .= " AND street = '$street'";
    }

    if (isset($_GET['dues_status']) && $_GET['dues_status'] != '') {
        $dues_status = $conn->real_escape_string($_GET['dues_status']);
        $sql .= " AND dues_status = '$dues_status'";
    }

    $result = $conn->query($sql);

    $residents = [];

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            // Optionally, calculate age here if not using SQL's TIMESTAMPDIFF
            $residents[] = $row;
        }
    }

    echo json_encode($residents);
}

$conn->close();
?>
