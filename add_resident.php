<?php
// add_resident.php
require 'db_connect.php'; // or wherever your DB connection is

// Check if POST request
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve and sanitize form data
    $first_name       = $conn->real_escape_string($_POST['first_name']);
    $middle_name      = $conn->real_escape_string($_POST['middle_name']);
    $last_name        = $conn->real_escape_string($_POST['last_name']);
    $gender           = $conn->real_escape_string($_POST['gender']);
    $housing_status   = $conn->real_escape_string($_POST['housing_status']);
    $street           = $conn->real_escape_string($_POST['street']);
    $address          = $conn->real_escape_string($_POST['address']);
    $email            = $conn->real_escape_string($_POST['email']);
    $phone            = $conn->real_escape_string($_POST['phone']);
    $emergency_contact = $conn->real_escape_string($_POST['emergency_contact']);
    $is_head_owner    = isset($_POST['is_head_owner']) ? 1 : 0;
    $birthdate        = isset($_POST['birthdate']) ? $conn->real_escape_string($_POST['birthdate']) : NULL;
    $is_pwd           = isset($_POST['is_pwd']) ? 1 : 0;

    // monthly_dues if present
    $monthly_dues = isset($_POST['monthly_dues']) ? $conn->real_escape_string($_POST['monthly_dues']) : NULL;

    // Determine dues_status based on head_owner
    $dues_status = $is_head_owner ? "'overdue'" : "'N/A'";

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
        $pwd_status = $is_pwd ? 'pwd' : 'na';
    }

    // If housing_status is business => automatically set monthly_dues to 100
    if ($housing_status === 'business') {
        $monthly_dues = 100;
    }

    // Insert into DB (assuming your `residents` table has a `monthly_dues` column)
    $sql = "
        INSERT INTO residents (
            first_name, middle_name, last_name, gender, 
            housing_status, pwd_status, street, address, 
            email, phone, emergency_contact, is_head_owner, 
            dues_status, birthdate, monthly_dues
        ) VALUES (
            '$first_name', '$middle_name', '$last_name', '$gender',
            '$housing_status', '$pwd_status', '$street', '$address',
            '$email', '$phone', '$emergency_contact', '$is_head_owner',
            $dues_status, " . ($birthdate ? "'$birthdate'" : "NULL") . ",
            " . ($monthly_dues !== NULL ? "'$monthly_dues'" : "NULL") . "
        )
    ";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(["status" => "success", "message" => "Resident added successfully."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error: " . $conn->error]);
    }

    $conn->close();
}
?>
