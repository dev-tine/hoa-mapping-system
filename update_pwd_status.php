<?php
// update_pwd_status.php
require 'db_connect.php';

// Fetch all residents
$sql = "SELECT id, birthdate, pwd_status FROM residents";
$result = $conn->query($sql);

$today = new DateTime();

while ($row = $result->fetch_assoc()) {
    $id = $row['id'];
    $birthdate = $row['birthdate'];
    $current_pwd_status = $row['pwd_status'];

    if (!$birthdate) {
        continue; // Skip if no birthdate
    }

    $birthDate = new DateTime($birthdate);
    $age = $today->diff($birthDate)->y;

    // Determine new pwd_status
    if ($age >= 60 && $current_pwd_status !== 'senior') {
        $new_pwd_status = 'senior';
        $update_sql = "UPDATE residents SET pwd_status = '$new_pwd_status' WHERE id = $id";
        $conn->query($update_sql);
    }
    // Optionally, handle cases where age < 60 and status was previously 'senior'
    // Uncomment below if you want to revert 'senior' status if resident is now < 60 (unlikely)
    /*
    if ($age < 60 && $current_pwd_status === 'senior') {
        // Assuming you want to set it to 'na' if not PWD
        // This requires knowing if the resident is PWD
        // If such data is stored, retrieve and set accordingly
        $is_pwd = /* Fetch is_pwd status from the database if stored separately * /;
        if ($is_pwd) {
            $new_pwd_status = 'pwd';
        } else {
            $new_pwd_status = 'na';
        }
        $update_sql = "UPDATE residents SET pwd_status = '$new_pwd_status' WHERE id = $id";
        $conn->query($update_sql);
    }
    */
}

$conn->close();
?>
