<?php
// edit_resident.php
require 'db_connect.php';

// Check if POST request
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve and sanitize form data
    $id = intval($_POST['id']);
    $first_name = $conn->real_escape_string($_POST['first_name']);
    $middle_name = $conn->real_escape_string($_POST['middle_name']);
    $last_name = $conn->real_escape_string($_POST['last_name']);
    $gender = $conn->real_escape_string($_POST['gender']);
    $housing_status = $conn->real_escape_string($_POST['housing_status']);
    $street = $conn->real_escape_string($_POST['street']);
    $address = $conn->real_escape_string($_POST['address']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $emergency_contact = $conn->real_escape_string($_POST['emergency_contact']);
    $is_head_owner = isset($_POST['is_head_owner']) ? 1 : 0;
    $birthdate = isset($_POST['birthdate']) ? $conn->real_escape_string($_POST['birthdate']) : NULL;
    $is_pwd = isset($_POST['is_pwd']) ? 1 : 0;
    $monthly_dues = isset($_POST['monthly_dues']) ? $conn->real_escape_string($_POST['monthly_dues']) : 0;


    // Calculate age
    $age = NULL;
    if ($birthdate) {
        $today = new DateTime();
        $birthDate = new DateTime($birthdate);
        $age = $today->diff($birthDate)->y;
    }

    // Determine pwd_status
    if ($age !== NULL && $age >= 60) {
        $pwd_status = 'senior';
    } else {
        if ($is_pwd) {
            $pwd_status = 'pwd';
        } else {
            $pwd_status = 'na';
        }
    }

    // If housing_status is business => you can force $monthly_dues = 100 here if needed
    if ($housing_status === 'business') {
        $monthly_dues = 100;
    }

    // Update the database
    $sql = "
        UPDATE residents SET 
            first_name = '$first_name',
            middle_name = '$middle_name',
            last_name = '$last_name',
            gender = '$gender',
            housing_status = '$housing_status',
            pwd_status = '$pwd_status',
            street = '$street',
            address = '$address',
            email = '$email',
            phone = '$phone',
            emergency_contact = '$emergency_contact',
            is_head_owner = '$is_head_owner',
            birthdate = " . ($birthdate ? "'$birthdate'" : "NULL") . ",
            monthly_dues = '$monthly_dues'
        WHERE id = $id
    ";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(["status" => "success", "message" => "Resident updated successfully."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error: " . $conn->error]);
    }

    $conn->close();
}
?>
