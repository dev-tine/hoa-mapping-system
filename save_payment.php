<?php
// save_payment.php
require 'db_connect.php'; // Adjust path if needed

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resident_id   = isset($_POST['resident_id']) ? (int)$_POST['resident_id'] : 0;
    $payment_type  = isset($_POST['payment_type']) ? $_POST['payment_type'] : '';
    $month_paid    = isset($_POST['month_paid']) ? (int)$_POST['month_paid'] : 0;
    $year_paid     = isset($_POST['year_paid']) ? (int)$_POST['year_paid'] : 0;
    $amount_to_pay = isset($_POST['amount_to_pay']) ? (float)$_POST['amount_to_pay'] : 0.0;
    $amount_paid   = isset($_POST['amount_paid']) ? (float)$_POST['amount_paid'] : 0.0;
    $remarks       = isset($_POST['remarks']) ? $conn->real_escape_string($_POST['remarks']) : '';
    $received_by   = isset($_POST['received_by']) ? $conn->real_escape_string($_POST['received_by']) : '';

    // Validate
    if ($resident_id <= 0) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid Resident ID.']);
        exit;
    }
    if (!$payment_type) {
        echo json_encode(['status' => 'error', 'message' => 'Payment Type is required.']);
        exit;
    }

    // Insert into payments table
    // Note: If the amount_paid < amount_to_pay, you might need additional logic for partial payments, etc.
    $sql = "INSERT INTO payments (
                resident_id,
                payment_type,
                month_paid,
                year_paid,
                amount,
                remarks,
                received_by,
                payment_date
            ) VALUES (
                $resident_id,
                '$payment_type',
                $month_paid,
                $year_paid,
                $amount_paid,
                '$remarks',
                '$received_by',
                NOW()
            )
           ";

    if ($conn->query($sql)) {
        $insertedId = $conn->insert_id;

        // Generate receipt number (e.g., RCPT0001)
        $receiptNum = 'RCPT' . str_pad($insertedId, 4, '0', STR_PAD_LEFT);

        // Update the record with receipt number
        $updateSql = "UPDATE payments SET receipt_number = '$receiptNum' WHERE id = $insertedId";
        $conn->query($updateSql);

        // Optionally, update the resident's dues_status to 'paid'
        // in real scenario, you'd carefully check if they've covered all overdue
        if ($payment_type === 'monthly_dues' || $payment_type === 'business_clearance') {
            // set dues_status to 'paid'
            $updResident = "UPDATE residents SET dues_status = 'paid' WHERE id = $resident_id";
            $conn->query($updResident);
        }

        echo json_encode([
            'status' => 'success',
            'message' => 'Payment saved successfully. Receipt: ' . $receiptNum
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Database error: ' . $conn->error
        ]);
    }
}
?>
