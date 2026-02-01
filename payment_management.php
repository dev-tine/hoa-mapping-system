<?php
include 'db_connect.php';

// Initialize variables for success and error messages
$successMessage = '';
$errorMessage = '';

// Handle Form Submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle Save Payment
    if (isset($_POST['savePayment'])) {
        // Retrieve and sanitize form data
        $residentName  = trim($_POST['residentName'] ?? '');
        $paymentType   = trim($_POST['paymentType'] ?? '');
        $houseSerial   = trim($_POST['houseSerialNumber'] ?? '');
        $amountToPay   = floatval($_POST['autoAmountToPay'] ?? 0);
        $amountPaid    = floatval($_POST['amountPaid'] ?? 0);
        $receivedBy    = trim($_POST['receivedBy'] ?? '');
        $remarks       = trim($_POST['remarks'] ?? '');

        // Validate required fields
        if (empty($residentName) || empty($paymentType) || empty($receivedBy) || $amountPaid <= 0) {
            $errorMessage = "Please fill in all required fields with valid data.";
        } else {
            // We need the resident's ID to insert into payments table
            $residentID = null;
            $sqlGetID = "SELECT id, housing_status, dues_status FROM residents 
                         WHERE CONCAT(first_name, ' ', COALESCE(middle_name, ''), ' ', last_name) = ?
                         LIMIT 1";
            $stmtGetID = $conn->prepare($sqlGetID);
            if ($stmtGetID) {
                $stmtGetID->bind_param("s", $residentName);
                $stmtGetID->execute();
                $resultGetID = $stmtGetID->get_result();
                if ($resultGetID && $rowID = $resultGetID->fetch_assoc()) {
                    $residentID = $rowID['id'];
                    $currentDuesStatus = $rowID['dues_status'];
                }
                $stmtGetID->close();
            }

            // If we found the resident
            if ($residentID) {
                // Generate a unique receipt number (e.g., 'REC' + timestamp + random number)
                $receiptNumber = 'REC-' . time() . '-' . rand(1000, 9999);

                // Fetch the resident's monthly dues
                $monthlyDues = 0;
                $sqlGetDues = "SELECT monthly_dues FROM residents WHERE id = ?";
                $stmtGetDues = $conn->prepare($sqlGetDues);
                if ($stmtGetDues) {
                    $stmtGetDues->bind_param("i", $residentID);
                    $stmtGetDues->execute();
                    $resultGetDues = $stmtGetDues->get_result();
                    if ($resultGetDues && $rowDues = $resultGetDues->fetch_assoc()) {
                        $monthlyDues = floatval($rowDues['monthly_dues']);
                    }
                    $stmtGetDues->close();
                }

                // Determine current month and year
                $currentMonth = date('n'); // Numeric representation of a month, without leading zeros (1-12)
                $currentYear  = date('Y'); // 4-digit year

                if ($paymentType === 'others') {
                    // For 'others', insert a single payment with the entered amount and NULL month/year
                    $sqlInsert = "INSERT INTO payments (
                            resident_id, 
                            payment_type, 
                            month_paid, 
                            year_paid, 
                            amount, 
                            remarks, 
                            received_by, 
                            receipt_number
                        ) VALUES (?, ?, NULL, NULL, ?, ?, ?, ?)";
                    $stmtInsert = $conn->prepare($sqlInsert);
                    if ($stmtInsert) {
                        $remarksSanitized = !empty($remarks) ? $remarks : null;

                        $stmtInsert->bind_param(
                            "isssss",
                            $residentID,
                            $paymentType,
                            $amountPaid,
                            $remarksSanitized,
                            $receivedBy,
                            $receiptNumber
                        );

                        if ($stmtInsert->execute()) {
                            // Generate Receipt
                            generateReceipt($receiptNumber, $residentName, $amountPaid, $receivedBy, date('Y-m-d H:i:s'));
                            $successMessage = "Payment added successfully.";
                        } else {
                            $errorMessage = "Failed to add payment. Please try again.";
                        }
                        $stmtInsert->close();
                    } else {
                        $errorMessage = "Failed to prepare the payment insertion statement.";
                    }
                } else {
                    // For 'monthly_dues' and 'business_clearance', handle sequential month/year tracking
                    if ($paymentType === 'monthly_dues') {
                        // Find the latest payment record to determine the next month/year
                        $sqlLastPayment = "SELECT month_paid, year_paid 
                                           FROM payments 
                                           WHERE resident_id = ? 
                                             AND payment_type = 'monthly_dues'
                                           ORDER BY year_paid DESC, month_paid DESC 
                                           LIMIT 1";
                        $stmtLastPayment = $conn->prepare($sqlLastPayment);
                        if ($stmtLastPayment) {
                            $stmtLastPayment->bind_param("i", $residentID);
                            $stmtLastPayment->execute();
                            $resultLastPayment = $stmtLastPayment->get_result();
                            if ($resultLastPayment && $rowLast = $resultLastPayment->fetch_assoc()) {
                                $lastMonth = intval($rowLast['month_paid']);
                                $lastYear  = intval($rowLast['year_paid']);
                            } else {
                                // No previous payments, start from January of the current year
                                $lastMonth = 0; // Indicates no payments yet
                                $lastYear  = $currentYear; // Fixed to current year
                            }
                            $stmtLastPayment->close();
                        }

                        // Calculate the next month and year
                        $startMonth = $lastMonth + 1;
                        $startYear  = $lastYear;
                        if ($startMonth > 12) {
                            $startMonth = 1;
                            $startYear += 1;
                        }

                        // Calculate the number of months covered by the amount paid
                        if ($monthlyDues > 0) {
                            $monthsCovered = floor($amountPaid / $monthlyDues);
                            if ($monthsCovered < 1) {
                                $monthsCovered = 1; // At least one month
                            }
                            $amountPerPayment = $monthlyDues;
                        } else {
                            // If monthly_dues is not set, treat the entire amount as one payment
                            $monthsCovered = 1;
                            $amountPerPayment = $amountPaid;
                        }

                        // Initialize total amount for receipt
                        $totalAmountPaid = 0;

                        // Insert payment records based on monthsCovered
                        $successfulInsertions = 0;
                        for ($i = 0; $i < $monthsCovered; $i++) {
                            $paymentMonth = $startMonth + $i;
                            $paymentYear  = $startYear;
                            if ($paymentMonth > 12) {
                                $paymentMonth -= 12;
                                $paymentYear += 1;
                            }

                            // Insert into payments table
                            $sqlInsert = "INSERT INTO payments (
                                    resident_id, 
                                    payment_type, 
                                    month_paid, 
                                    year_paid, 
                                    amount, 
                                    remarks, 
                                    received_by, 
                                    receipt_number
                                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                            $stmtInsert = $conn->prepare($sqlInsert);
                            if ($stmtInsert) {
                                $remarksSanitized = !empty($remarks) ? $remarks : null;

                                $stmtInsert->bind_param(
                                    "isiiisss",
                                    $residentID,
                                    $paymentType,
                                    $paymentMonth,
                                    $paymentYear,
                                    $amountPerPayment,
                                    $remarksSanitized,
                                    $receivedBy,
                                    $receiptNumber
                                );

                                if ($stmtInsert->execute()) {
                                    // Accumulate total amount
                                    $totalAmountPaid += $amountPerPayment;
                                    $successfulInsertions++;
                                }
                                $stmtInsert->close();
                            }
                        }

                        // Generate Receipt once after all insertions
                        if ($successfulInsertions > 0) {
                            // Generate Receipt with total amount
                            generateReceipt($receiptNumber, $residentName, $totalAmountPaid, $receivedBy, date('Y-m-d H:i:s'));
                            $successMessage = "Payment(s) added successfully.";
                        } else {
                            $errorMessage = "Failed to add payment(s). Please try again.";
                        }

                        // OPTIONAL: Update resident's dues_status if fully paid
                        if ($paymentType === 'monthly_dues' && $amountPaid >= $amountToPay) {
                            // Update dues_status
                            $sqlUpdateStatus = "UPDATE residents SET dues_status='paid' WHERE id=?";
                            $stmtUpdateStatus = $conn->prepare($sqlUpdateStatus);
                            if ($stmtUpdateStatus) {
                                $stmtUpdateStatus->bind_param("i", $residentID);
                                $stmtUpdateStatus->execute();
                                $stmtUpdateStatus->close();
                            }
                        }
                    } elseif ($paymentType === 'business_clearance') {
                        // For 'business_clearance', insert a single payment of 500 with current year
                        $fixedAmount = 500;

                        $sqlInsert = "INSERT INTO payments (
                                resident_id, 
                                payment_type, 
                                month_paid, 
                                year_paid, 
                                amount, 
                                remarks, 
                                received_by, 
                                receipt_number
                            ) VALUES (?, ?, NULL, ?, ?, ?, ?, ?)";
                        $stmtInsert = $conn->prepare($sqlInsert);
                        if ($stmtInsert) {
                            $remarksSanitized = !empty($remarks) ? $remarks : 'Business Clearance Payment';

                            $stmtInsert->bind_param(
                                "issssss",
                                $residentID,
                                $paymentType,
                                $currentYear, // Set year_paid to current year
                                $fixedAmount,
                                $remarksSanitized,
                                $receivedBy,
                                $receiptNumber
                            );

                            if ($stmtInsert->execute()) {
                                // Generate Receipt
                                generateReceipt($receiptNumber, $residentName, $fixedAmount, $receivedBy, date('Y-m-d H:i:s'));
                                $successMessage = "Business Clearance payment added successfully.";
                            } else {
                                $errorMessage = "Failed to add Business Clearance payment. Please try again.";
                            }
                            $stmtInsert->close();
                        } else {
                            $errorMessage = "Failed to prepare the Business Clearance payment insertion statement.";
                        }
                    } else {
                        // Fallback in case of unexpected payment_type
                        $monthsCovered = 1;
                        $amountPerPayment = $amountPaid;
                    }
                }

                // Redirect or display a success message
                // For this example, we'll display the message below the header
            } 
            else {
                // If no resident found, handle appropriately
                $errorMessage = "Resident not found. Please check the resident name.";
            }
        }
    }
}

// FETCH RESIDENTS FOR THE DROPDOWN (ELIGIBLE PAYEES)
$eligibleResidents = [];
$sqlResidents = "SELECT r.id, 
                        CONCAT(r.first_name, ' ', COALESCE(r.middle_name, ''), ' ', last_name) AS full_name,
                        r.housing_status,
                        COALESCE(r.monthly_dues, 0) AS monthly_dues,
                        p.husn
                 FROM residents r
                 INNER JOIN properties p ON r.id = p.resident_id
                 WHERE r.is_head_owner = 1
                 ORDER BY r.last_name ASC";
$resultResidents = $conn->query($sqlResidents);
if ($resultResidents && $resultResidents->num_rows > 0) {
    while ($row = $resultResidents->fetch_assoc()) {
        $eligibleResidents[] = $row;
    }
}
$resultResidents->free();

// -----------------------------
// FETCH PAYMENT RECORDS FOR RESIDENT DUES
// -----------------------------
$statusFilter = isset($_GET['statusFilter']) ? $_GET['statusFilter'] : '';
$typeFilter   = isset($_GET['typeFilter'])   ? $_GET['typeFilter']   : '';
$monthFilter  = isset($_GET['monthFilter'])  ? $_GET['monthFilter']  : '';
$yearFilter   = isset($_GET['yearFilter'])   ? $_GET['yearFilter']   : '';

$monthMap = [
    'jan' => 1, 'feb' => 2, 'mar' => 3, 'apr' => 4,
    'may' => 5, 'jun' => 6, 'jul' => 7, 'aug' => 8,
    'sep' => 9, 'oct' => 10,'nov' => 11,'dec' => 12
];
$numericMonth = isset($monthMap[$monthFilter]) ? $monthMap[$monthFilter] : '';

// **MODIFICATION START**
// Modify the query to group payments by receipt_number and payment_type, summing the amount
$sqlResidentDues = "
    SELECT 
        r.id AS resident_id,
        CONCAT(r.first_name, ' ', COALESCE(r.middle_name, ''), ' ', r.last_name) AS resident_name,
        r.dues_status,
        p.husn,
        pay.receipt_number,
        pay.payment_type,
        SUM(pay.amount) AS total_amount_paid,
        MAX(pay.payment_date) AS latest_payment_date,
        MAX(pay.remarks) AS combined_remarks
    FROM residents r
    INNER JOIN properties p ON r.id = p.resident_id
    LEFT JOIN payments pay ON r.id = pay.resident_id 
                           AND pay.payment_type IN ('monthly_dues', 'others')
    WHERE r.is_head_owner = 1
";

// Apply filters if set
$filterConditions = [];

if (!empty($statusFilter)) {
    if ($statusFilter == 'paid' || $statusFilter == 'overdue') {
        $filterConditions[] = "r.dues_status = '".$conn->real_escape_string($statusFilter)."'";
    }
}

if (!empty($typeFilter)) {
    if ($typeFilter == 'monthly_dues') {
        $filterConditions[] = "pay.payment_type = 'monthly_dues'";
    } elseif ($typeFilter == 'others') {
        $filterConditions[] = "pay.payment_type = 'others'";
    }
}

if (!empty($numericMonth)) {
    $filterConditions[] = "pay.month_paid = $numericMonth";
}

if (!empty($yearFilter)) {
    $filterConditions[] = "pay.year_paid = ".$conn->real_escape_string($yearFilter)." ";
}

// Append filter conditions to the query
if (!empty($filterConditions)) {
    $sqlResidentDues .= " AND (" . implode(" AND ", $filterConditions) . ") ";
}

// **Ensure that residents without payments are still included in the results**
// Since it's a LEFT JOIN, they are already included. The filters are applied to the payments, not the residents.

// Add GROUP BY clause
$sqlResidentDues .= " GROUP BY r.id, pay.receipt_number, pay.payment_type ";

// Order by latest payments first
$sqlResidentDues .= " ORDER BY latest_payment_date DESC ";

$resultResidentDues = $conn->query($sqlResidentDues);
$residentDuesRecords = [];
if ($resultResidentDues && $resultResidentDues->num_rows > 0) {
    while ($row = $resultResidentDues->fetch_assoc()) {
        $residentDuesRecords[] = $row;
    }
}
$resultResidentDues->free();
// **MODIFICATION END**

// -----------------------------
// FETCH PAYMENT RECORDS FOR BUSINESS CLEARANCE
// -----------------------------
$businessStatusFilter = isset($_GET['businessStatusFilter']) ? $_GET['businessStatusFilter'] : '';

$sqlBusinessClearance = "
    SELECT 
        r.id AS resident_id,
        CONCAT(r.first_name,' ',COALESCE(r.middle_name,''),' ',r.last_name) AS resident_name,
        p.husn,
        pay.receipt_number,
        pay.amount,
        pay.payment_type,
        pay.payment_date,
        pay.remarks,
        IF(pay.amount >= 500, 'Paid', 'Unpaid') AS clearance_status
    FROM residents r
    INNER JOIN properties p ON r.id = p.resident_id
    LEFT JOIN payments pay ON r.id = pay.resident_id AND pay.payment_type = 'business_clearance'
    WHERE r.is_head_owner = 1
      AND r.housing_status = 'business'
";

// Apply filter if set
if (!empty($businessStatusFilter)) {
    $sqlBusinessClearance .= " AND IF(pay.amount >= 500, 'Paid', 'Unpaid') = '".$conn->real_escape_string($businessStatusFilter)."' ";
}

$sqlBusinessClearance .= " ORDER BY resident_name ASC ";

$businessClearanceRecords = [];
$resultBusinessClearance = $conn->query($sqlBusinessClearance);
if ($resultBusinessClearance && $resultBusinessClearance->num_rows > 0) {
    while ($row = $resultBusinessClearance->fetch_assoc()) {
        $businessClearanceRecords[] = $row;
    }
}
$resultBusinessClearance->free();

// -----------------------------
// FETCH SUMMARY DATA
// -----------------------------

// 1. Total Payments Collected
$sqlTotalPayments = "SELECT SUM(amount) AS total_payments_collected FROM payments";
$resultTotalPayments = $conn->query($sqlTotalPayments);
$totalPaymentsCollected = 0;
if ($resultTotalPayments && $row = $resultTotalPayments->fetch_assoc()) {
    $totalPaymentsCollected = floatval($row['total_payments_collected']);
}
$resultTotalPayments->free();

// 2. Outstanding Dues

// a. Outstanding Monthly Dues for Current Month
$sqlTotalMonthlyDues = "SELECT SUM(monthly_dues) AS total_monthly_dues FROM residents WHERE is_head_owner = 1";
$resultTotalMonthlyDues = $conn->query($sqlTotalMonthlyDues);
$totalMonthlyDues = 0;
if ($resultTotalMonthlyDues && $row = $resultTotalMonthlyDues->fetch_assoc()) {
    $totalMonthlyDues = floatval($row['total_monthly_dues']);
}
$resultTotalMonthlyDues->free();

// Current Month and Year
$currentMonth = date('n'); // Numeric representation of a month, without leading zeros (1-12)
$currentYear  = date('Y'); // 4-digit year

// Sum of payments made for monthly_dues for current month and year
$sqlSumMonthlyPaid = "SELECT SUM(amount) AS total_paid_monthly_dues 
                      FROM payments 
                      WHERE payment_type = 'monthly_dues' 
                        AND month_paid = $currentMonth 
                        AND year_paid = $currentYear";
$resultSumMonthlyPaid = $conn->query($sqlSumMonthlyPaid);
$sumPaidMonthlyDues = 0;
if ($resultSumMonthlyPaid && $row = $resultSumMonthlyPaid->fetch_assoc()) {
    $sumPaidMonthlyDues = floatval($row['total_paid_monthly_dues']);
}
$resultSumMonthlyPaid->free();

// Outstanding Monthly Dues
$outstandingMonthlyDues = $totalMonthlyDues - $sumPaidMonthlyDues;
if ($outstandingMonthlyDues < 0) {
    $outstandingMonthlyDues = 0;
}

// b. Unpaid Business Clearance for Current Year
$sqlUnpaidBusinessClearance = "SELECT COUNT(*) AS unpaid_business_clearance
                                FROM residents r
                                LEFT JOIN payments p ON r.id = p.resident_id 
                                    AND p.payment_type = 'business_clearance' 
                                    AND p.year_paid = $currentYear
                                WHERE r.housing_status = 'business' 
                                  AND (p.amount < 500 OR p.amount IS NULL)";
$resultUnpaidBusinessClearance = $conn->query($sqlUnpaidBusinessClearance);
$unpaidBusinessClearance = 0;
if ($resultUnpaidBusinessClearance && $row = $resultUnpaidBusinessClearance->fetch_assoc()) {
    $unpaidBusinessClearance = intval($row['unpaid_business_clearance']);
}
$resultUnpaidBusinessClearance->free();

// Total Outstanding Dues
$totalOutstandingDues = $outstandingMonthlyDues + ($unpaidBusinessClearance * 500);

// 3. Payment Breakdown by Housing Status and 'Others'
$sqlPaymentBreakdown = "
    SELECT r.housing_status, SUM(p.amount) AS total_amount
    FROM payments p
    INNER JOIN residents r ON p.resident_id = r.id
    GROUP BY r.housing_status
";
$resultPaymentBreakdown = $conn->query($sqlPaymentBreakdown);
$paymentBreakdown = [
    'owned' => 0,
    'rented' => 0,
    'business' => 0,
    'others' => 0 // **ADDED**
];
if ($resultPaymentBreakdown && $resultPaymentBreakdown->num_rows > 0) {
    while ($row = $resultPaymentBreakdown->fetch_assoc()) {
        $status = strtolower($row['housing_status']);
        if (array_key_exists($status, $paymentBreakdown)) {
            $paymentBreakdown[$status] = floatval($row['total_amount']);
        }
    }
}
$resultPaymentBreakdown->free();

// **ADDITION START**
// Fetch total 'others' payments regardless of housing_status
$sqlOthers = "SELECT SUM(amount) AS total_others FROM payments WHERE payment_type = 'others'";
$resultOthers = $conn->query($sqlOthers);
if ($resultOthers && $row = $resultOthers->fetch_assoc()) {
    $paymentBreakdown['others'] = floatval($row['total_others']);
}
$resultOthers->free();
// **ADDITION END**


// -----------------------------
// FETCH SUMMARY DATA END
// -----------------------------

// FUNCTION TO GENERATE RECEIPT (unchanged)
function generateReceipt($receiptNumber, $residentName, $amountPaid, $receivedBy, $paymentDate) {
    // Paths
    $templatePath = 'img/receipt2.jpg';
    $fontPath = 'img/arial.ttf';
    $receiptsDir = 'img/receipts/';
    // Ensure receipts directory exists
    if (!file_exists($receiptsDir)) {
        mkdir($receiptsDir, 0755, true);
    }
    // Output path
    $outputPath = $receiptsDir . $receiptNumber . '.jpg';

    // Create image from template
    $image = imagecreatefromjpeg($templatePath);
    if (!$image) {
        return false;
    }

    // Adjust image size (e.g., reduce to 800x600)
    $newWidth = 500;
    $newHeight = 300;
    $resizedImage = imagescale($image, $newWidth, $newHeight);
    imagedestroy($image); // Free the original image

    // Allocate colors
    $black = imagecolorallocate($resizedImage, 0, 0, 0);

    // Define text positions and font sizes
    // Adjust these values based on your resized template layout
    $fontSize = 14;
    $yOffset = 50; // Starting Y position

    // Add Receipt Number
    imagettftext($resizedImage, $fontSize, 0, 50, $yOffset, $black, $fontPath, "Receipt Number: $receiptNumber");

    // Add Resident Name
    $yOffset += 30;
    imagettftext($resizedImage, $fontSize, 0, 50, $yOffset, $black, $fontPath, "Resident Name: $residentName");

    // Add Amount Paid (Both in text and numbers)
    $yOffset += 30;
    $amountText = convertNumberToWords($amountPaid);
    imagettftext($resizedImage, $fontSize, 0, 50, $yOffset, $black, $fontPath, "Amount Paid: ₱" . number_format($amountPaid, 2));
    $yOffset += 30;
    imagettftext($resizedImage, $fontSize, 0, 50, $yOffset, $black, $fontPath, "Amount in Words: $amountText");

    // Add Received By
    $yOffset += 30;
    imagettftext($resizedImage, $fontSize, 0, 50, $yOffset, $black, $fontPath, "Received By: $receivedBy");

    // Add Payment Date
    $yOffset += 30;
    imagettftext($resizedImage, $fontSize, 0, 50, $yOffset, $black, $fontPath, "Payment Date: $paymentDate");

    // Save the image
    imagejpeg($resizedImage, $outputPath, 100);
    imagedestroy($resizedImage); // Free memory

    return true;
}

// FUNCTION TO CONVERT NUMBER TO WORDS
function convertNumberToWords($number) {
    $hyphen      = '-';
    $conjunction = ' and ';
    $separator    = ', ';
    $negative     = 'negative ';
    $decimal      = ' point ';
    $dictionary = array(
        0                   => 'zero',
        1                   => 'one',
        2                   => 'two',
        3                   => 'three',
        4                   => 'four',
        5                   => 'five',
        6                   => 'six',
        7                   => 'seven',
        8                   => 'eight',
        9                   => 'nine',
        10                  => 'ten',
        11                  => 'eleven',
        12                  => 'twelve',
        13                  => 'thirteen',
        14                  => 'fourteen',
        15                  => 'fifteen',
        16                  => 'sixteen',
        17                  => 'seventeen',
        18                  => 'eighteen',
        19                  => 'nineteen',
        20                  => 'twenty',
        30                  => 'thirty',
        40                  => 'forty',
        50                  => 'fifty',
        60                  => 'sixty',
        70                  => 'seventy',
        80                  => 'eighty',
        90                  => 'ninety',
        100                 => 'hundred',
        1000                => 'thousand',
        1000000             => 'million'
    );

    if (!is_numeric($number)) {
        return false;
    }

    if (($number >= 0 && (int) $number < 0) || (int) $number < 0 - PHP_INT_MAX) {
        // overflow
        trigger_error(
            'convertNumberToWords only accepts numbers between -' . PHP_INT_MAX . ' and ' . PHP_INT_MAX,
            E_USER_WARNING
        );
        return false;
    }

    if ($number < 0) {
        return $negative . convertNumberToWords(abs($number));
    }

    $string = '';

    switch (true) {
        case $number < 21:
            $string = $dictionary[$number];
            break;
        case $number < 100:
            $tens   = ((int) ($number / 10)) * 10;
            $units  = $number % 10;
            $string = $dictionary[$tens];
            if ($units) {
                $string .= $hyphen . $dictionary[$units];
            }
            break;
        case $number < 1000:
            $hundreds  = (int) ($number / 100);
            $remainder = $number % 100;
            $string = $dictionary[$hundreds] . ' ' . $dictionary[100];
            if ($remainder) {
                $string .= $conjunction . convertNumberToWords($remainder);
            }
            break;
        default:
            $baseUnit = pow(1000, floor(log($number, 1000)));
            $numBaseUnits = (int) ($number / $baseUnit);
            $remainder = $number % $baseUnit;
            $string = convertNumberToWords($numBaseUnits) . ' ' . $dictionary[$baseUnit];
            if ($remainder) {
                $string .= $remainder < 100 ? $conjunction : $separator;
                $string .= convertNumberToWords($remainder);
            }
            break;
    }

    return ucfirst($string);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AVIIHAI - Payment Management</title>
    <link href="img/icon.png" rel="icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/payment.css">
</head>
<body>
<!-- Top Bar -->
<div class="top-bar text-light d-flex align-items-center px-3">
        <div class="search-bar flex-grow-1 d-flex align-items-center">
            <input type="text" class="form-control rounded-pill" placeholder="Search...">
            <button class="btn search-icon">
                <i class="fas fa-search"></i>
            </button>
        </div>
        <div>
            <button class="btn" id="notification-button">
                <svg fill="#001e52" width="36px" height="36px" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg" class="bell-svg">
                    <path d="M4 20q0 1.632 1.6 3.008t4.384 2.208 6.016 0.8 6.016-0.8 4.384-2.208 1.6-3.008q0-1.792-1.984-3.296v-2.688q0-3.04-1.696-5.536t-4.384-3.68q0.064-0.416 0.064-0.8 0-1.632-1.184-2.816t-2.816-1.184-2.816 1.184-1.184 2.816q0 0.384 0.064 0.8-2.688 1.184-4.384 3.68t-1.664 5.536v2.688q-2.016 1.504-2.016 3.296zM12 28q0 1.664 1.184 2.848t2.816 1.152 2.816-1.152 1.184-2.848q0-0.096-0.032-0.32-2.208 0.32-3.968 0.32t-3.968-0.32q0 0.064 0 0.16t-0.032 0.16z"></path>
                </svg>
            </button>
        </div>
        <div>
    <!-- Logout Button -->
<button class="btn logout-icon-btn">
    <!-- Closed Door SVG -->
    <svg class="logout-icon-svg closed-door" width="20px" height="20px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="stroke: pink">
        <path d="M3 21H21M18 21V6.2C18 5.0799 18 4.51984 17.782 4.09202C17.5903 3.71569 17.2843 3.40973 16.908 3.21799C16.4802 3 15.9201 3 14.8 3H9.2C8.0799 3 7.51984 3 7.09202 3.21799C6.71569 3.40973 6.40973 3.71569 6.21799 4.09202C6 4.51984 6 5.0799 6 6.2V21M15 12H15.01" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
    <!-- Open Door SVG -->
    <svg class="logout-icon-svg open-door" width="20px" height="20px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M3 21.0001L14 21V5.98924C14 4.6252 14 3.94318 13.7187 3.47045C13.472 3.05596 13.0838 2.74457 12.6257 2.59368C12.1032 2.42159 11.4374 2.56954 10.1058 2.86544L7.50582 3.44322C6.6117 3.64191 6.16464 3.74126 5.83093 3.98167C5.53658 4.19373 5.30545 4.48186 5.1623 4.8152C5 5.19312 5 5.65108 5 6.56702V21.0001M13.994 5.00007H15.8C16.9201 5.00007 17.4802 5.00007 17.908 5.21805C18.2843 5.4098 18.5903 5.71576 18.782 6.09209C19 6.51991 19 7.07996 19 8.20007V21.0001H21M11 12.0001H11.01" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
</button>

</div>
    </div>

    <!-- Topbar (Only visible when sidebar is hidden) -->
    <div class="topbar bg-primary text-light d-flex align-items-center justify-content-between px-3 d-md-none">
        <button class="btn btn-link text-light" id="menu-toggle">
            <i class="fas fa-bars"></i>
        </button>
    </div>  

    <div class="container-fluid">
        <div class="row flex-nowrap content">
            <!-- Sidebar -->
            <nav id="sidebar" class="col-md-2 d-md-block sidebar p-0">
                <div class="logo">
                    <img src="img/aviihai2.png" alt="Logo" style="width:50%; height: 80%; margin-bottom: 20px; margin-top: 10px">
                    <h6 style="font-weight: 600">ANDREA VILLAGE II HOMEOWNERS ASSOCIATION INC.</h6>
                </div>
                <ul class="nav flex-column p-3">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="resident_management.php">
                            <i class="fas fa-users"></i> Resident Management
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="house_management.php">
                            <i class="fas fa-house-user"></i> House Management
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="payment_management.php">
                            <i class="fas fa-coins"></i> Payment Management
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="reports.php">
                            <i class="fas fa-file-alt"></i> Reports
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="settings.php">
                            <i class="fas fa-cogs"></i> Settings
                        </a>
                    </li>
                </ul>
            </nav>

    <main class="col-md-10 ms-sm-auto px-md-4 main-content">
    <div class="header-section d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center">
                <h2 class="page-title">Payment Management</h2>
                <span class="month-text ms-2">Month of <?php echo date('F Y'); ?></span>
            </div>
            <button class="btn btn-add-payment" data-bs-toggle="modal" data-bs-target="#addPaymentModal">
                <i class="fas fa-plus"></i> Add Payment
            </button>
        </div>

        <!-- Success and Error Messages -->
        <?php if (!empty($successMessage)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($successMessage); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($errorMessage)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($errorMessage); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

                <!-- Add Payment Modal -->
                <div class="modal fade" id="addPaymentModal" tabindex="-1" aria-labelledby="addPaymentModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="addPaymentModalLabel">Add Payment</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form id="addPaymentForm" method="POST" action="payment_management.php">
                                    <!-- Resident Lookup (datalist) -->
                                    <div class="form-group mb-3">
                                        <label for="residentLookup">Resident Lookup</label>
                                        <!-- Hidden input to store the actual resident name -->
                                        <input type="hidden" name="residentName" id="residentNameInput">
                                        <input type="text" 
                                               id="residentLookup" 
                                               class="form-control" 
                                               placeholder="Search by Resident Name" 
                                               list="residentList" required>
                                        <datalist id="residentList">
                                            <?php foreach ($eligibleResidents as $res) { 
                                                echo '<option value="'.htmlspecialchars($res['full_name']).'">';
                                            } ?>
                                        </datalist>
                                    </div>

                                    <!-- Payment Type -->
                                    <div class="form-group mb-3">
                                        <label for="paymentType">Payment Type</label>
                                        <select id="paymentType" name="paymentType" class="form-control" required>
                                            <option value="">Select Payment Type</option>
                                            <option value="monthly_dues">Monthly Dues</option>
                                            <option value="business_clearance">Business Clearance</option>
                                            <option value="others">Other</option>
                                        </select>
                                    </div>

                                    <!-- Auto-filled Details -->
                                    <div class="form-group mb-3">
                                        <label>House Unit Serial Number:</label>
                                        <p id="houseSerialNumber" class="auto-fill-field">N/A</p>
                                        <!-- Hidden field to submit the actual HUSN -->
                                        <input type="hidden" name="houseSerialNumber" id="houseSerialNumberInput">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label>Amount to Pay:</label>
                                        <p id="amountToPay" class="auto-fill-field">&#8369;0.00</p>
                                        <!-- Hidden field to keep track in form submission -->
                                        <input type="hidden" name="autoAmountToPay" id="autoAmountToPay" value="0">
                                    </div>

                                    <!-- Amount Paid -->
                                    <div class="form-group mb-3">
                                        <label for="amountPaid">Amount Paid</label>
                                        <input type="number" step="0.01" id="amountPaid" name="amountPaid" class="form-control" placeholder="Enter amount paid" required>
                                    </div>

                                    <!-- Received By -->
                                    <div class="form-group mb-3">
                                        <label for="receivedBy">Received By:</label>
                                        <select id="receivedBy" name="receivedBy" class="form-control" required>
                                            <option value="">Select an Officer</option>
                                            <option value="officer1">Officer One</option>
                                            <option value="officer2">Officer Two</option>
                                            <option value="officer3">Officer Three</option>
                                        </select>
                                    </div>

                                    <!-- Remarks (Optional) -->
                                    <div class="form-group mb-3">
                                        <label for="remarks">Remarks (Optional)</label>
                                        <textarea id="remarks" name="remarks" class="form-control" placeholder="Enter any additional notes or remarks"></textarea>
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="form-group text-end">
                                        <button type="submit" class="btn btn-primary" name="savePayment">Save Payment</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Edit Payment Modal Removed -->
                <!-- Removed Edit Payment Modal and related code -->

                <!-- Payment History Modal -->
                <div class="modal fade" id="paymentHistoryModal" tabindex="-1" aria-labelledby="paymentHistoryModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="paymentHistoryModalLabel">Payment History</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <h5 id="historyResidentName"></h5>
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Receipt Number</th>
                                            <th>Payment Type</th>
                                            <th>Amount Paid</th>
                                            <th>Payment Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="paymentHistoryTableBody">
                                        <!-- Payment history records will be inserted here via JavaScript -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Summary and Overview Section -->
                <div class="summary-overview mb-4">
                    <h5 class="section-title">Summary and Overview</h5>
                    <div class="row align-items-stretch">
                        <!-- First Column -->
                        <div class="col-md-4 d-flex flex-column">
                            <div class="summary-card-2 mb-3 d-flex align-items-center">
                                <div class="icon-container">
                                    <i class="fas fa-wallet"></i> <!-- Icon for Total Payments -->
                                </div>
                                <div class="text-container">
                                    <h4>Total Payments Collected</h4>
                                    <p class="summary-value">&#8369;<?php echo number_format($totalPaymentsCollected, 2); ?></p>
                                </div>
                            </div>
                            <div class="summary-card-2 d-flex align-items-center">
                                <div class="icon-container">
                                    <i class="fas fa-exclamation-circle"></i> <!-- Icon for Outstanding Dues -->
                                </div>
                                <div class="text-container">
                                    <h4>Outstanding Dues</h4>
                                    <p class="summary-value">&#8369;<?php echo number_format($totalOutstandingDues, 2); ?></p>
                                </div>
                            </div>
                        </div>
                        <!-- Second Column -->
                        <div class="col-md-4">
                            <div class="summary-card h-100">
                                <h4>Payment Breakdown</h4>
                                <table class="table table-bordered payment-breakdown-table" style="box-shadow: none">
                                    <thead>
                                        <tr>
                                            <th>Category</th>
                                            <th>Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($paymentBreakdown as $category => $amount): ?>
                                            <tr>
                                                <td><?php echo ucfirst($category); ?></td>
                                                <td>&#8369;<?php echo number_format($amount, 2); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                        <!-- **ADDED 'Others' Row** -->
                                        <!-- This is already handled by the foreach loop above -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- Third Column -->
                        <div class="col-md-4">
                            <div class="summary-card h-100">
                                <h4>Payment Distribution</h4>
                                <div style="display: flex; align-items: center; justify-content: center; height: 200px;">
                                    <canvas id="paymentPieChart" style="max-width: 500px;"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> 

                <!-- Payment Table Section with Tabs -->
                <div class="payment-table-section mb-4">
                    <h5 class="section-title">Payment Records</h5>

                    <!-- Tabs Navigation -->
                    <ul class="nav nav-tabs" id="paymentTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="resident-dues-tab" data-bs-toggle="tab" data-bs-target="#resident-dues" type="button" role="tab" aria-controls="resident-dues" aria-selected="true">Resident Dues</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="business-clearance-tab" data-bs-toggle="tab" data-bs-target="#business-clearance" type="button" role="tab" aria-controls="business-clearance" aria-selected="false">Business Clearance</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="paymentTabsContent">
                        <!-- Resident Dues Tab -->
                        <div class="tab-pane fade show active" id="resident-dues" role="tabpanel" aria-labelledby="resident-dues-tab">
                            <!-- Filters -->
                            <div class="filter-dropdowns d-flex gap-2 mb-3 mt-3 ">
                                <form id="filterFormResidentDues" method="GET" action="payment_management.php?tab=resident_dues" class="d-flex gap-2" style="width:100%">
                                    <input type="hidden" name="tab" value="resident_dues">
                                    <select class="form-control filter-select" id="statusFilter" name="statusFilter" >
                                        <option value="">Payment Status</option>
                                        <option value="paid"    <?php if($statusFilter=='paid') echo 'selected';?>>Paid</option>
                                        <option value="overdue" <?php if($statusFilter=='overdue') echo 'selected';?>>Overdue</option>
                                    </select>
                                    <select class="form-control filter-select" id="typeFilter" name="typeFilter">
                                        <option value="">Payment Type</option>
                                        <option value="monthly_dues"  <?php if($typeFilter=='monthly_dues') echo 'selected';?>>Monthly Dues</option>
                                        <option value="others" <?php if($typeFilter=='others') echo 'selected';?>>Other</option>
                                    </select>
                                    <select class="form-control filter-select" id="monthFilter" name="monthFilter">
                                        <option value="">Month</option>
                                        <option value="jan" <?php if($monthFilter=='jan') echo 'selected';?>>January</option>
                                        <option value="feb" <?php if($monthFilter=='feb') echo 'selected';?>>February</option>
                                        <option value="mar" <?php if($monthFilter=='mar') echo 'selected';?>>March</option>
                                        <option value="apr" <?php if($monthFilter=='apr') echo 'selected';?>>April</option>
                                        <option value="may" <?php if($monthFilter=='may') echo 'selected';?>>May</option>
                                        <option value="jun" <?php if($monthFilter=='jun') echo 'selected';?>>June</option>
                                        <option value="jul" <?php if($monthFilter=='jul') echo 'selected';?>>July</option>
                                        <option value="aug" <?php if($monthFilter=='aug') echo 'selected';?>>August</option>
                                        <option value="sep" <?php if($monthFilter=='sep') echo 'selected';?>>September</option>
                                        <option value="oct" <?php if($monthFilter=='oct') echo 'selected';?>>October</option>
                                        <option value="nov" <?php if($monthFilter=='nov') echo 'selected';?>>November</option>
                                        <option value="dec" <?php if($monthFilter=='dec') echo 'selected';?>>December</option>
                                    </select>
                                    <select class="form-control filter-select" id="yearFilter" name="yearFilter">
                                        <option value="">Year</option>
                                        <option value="2023" <?php if($yearFilter=='2023') echo 'selected';?>>2023</option>
                                        <option value="2024" <?php if($yearFilter=='2024') echo 'selected';?>>2024</option>
                                        <option value="2025" <?php if($yearFilter=='2025') echo 'selected';?>>2025</option>
                                        <option value="2026" <?php if($yearFilter=='2026') echo 'selected';?>>2026</option>
                                    </select>
                                    <button type="submit" class="btn btn-secondary">Filter</button>
                                </form>
                            </div>

                            <!-- Payment Record Table for Resident Dues -->
                            <div class="payment-record-table">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Resident Name</th>
                                            <th>House Unit Serial Number</th>
                                            <th>Receipt #</th>
                                            <th>Amount Paid</th>
                                            <th>Payment Type</th>
                                            <th>Payment Date</th>
                                            <th>Status</th>
                                            <th>Remarks</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    if (!empty($residentDuesRecords)) {
                                        foreach ($residentDuesRecords as $record) {
                                            $residentName      = $record['resident_name'];
                                            $husn              = $record['husn'];
                                            $paymentType       = $record['payment_type'];
                                            $totalAmountPaid   = $record['total_amount_paid'] > 0 ? '₱' . number_format($record['total_amount_paid'], 2) : '-';
                                            $paymentTypeDisplay = $paymentType ? ucfirst(str_replace('_', ' ', $paymentType)) : '-';
                                            $paymentDate       = $record['latest_payment_date'] ? date('Y-m-d h:i A', strtotime($record['latest_payment_date'])) : '-';
                                            $remarks           = $record['combined_remarks'] ? htmlspecialchars($record['combined_remarks']) : '-';
                                            $duesStatus        = htmlspecialchars($record['dues_status']);

                                            // Determine badge class based on payment type
                                            if (strtolower($paymentType) === 'others') {
                                                $badgeClass = 'bg-secondary';
                                                $statusDisplay = 'N/A';
                                            } else {
                                                $badgeClass = ($duesStatus == 'paid') ? 'bg-success' : 
                                                              (($duesStatus == 'overdue') ? 'bg-danger' : 'bg-secondary');
                                                $statusDisplay = ucfirst($duesStatus);
                                            }

                                            // Tooltip Content
                                            $tooltipContent = "Payment Type: " . htmlspecialchars($paymentTypeDisplay) . 
                                                              "<br>Payment Date: " . htmlspecialchars($paymentDate) . 
                                                              "<br>Remarks: " . htmlspecialchars($remarks);

                                            echo "<tr>";
                                            echo "<td><a href='#' class='resident-name-link' data-resident-id='{$record['resident_id']}'>{$residentName}</a></td>";
                                            echo "<td>".htmlspecialchars($husn)."</td>";
                                            echo "<td>".(!empty($record['receipt_number']) ? htmlspecialchars($record['receipt_number']) : '-')."</td>";
                                            echo "<td>";
                                            if ($record['total_amount_paid'] > 0) {
                                                echo "<span data-bs-toggle='tooltip' 
                                                      data-bs-placement='top' 
                                                      title='{$tooltipContent}'>
                                                    {$totalAmountPaid}
                                                </span>";
                                            } else {
                                                echo "-";
                                            }
                                            echo "</td>";
                                            echo "<td>{$paymentTypeDisplay}</td>";
                                            echo "<td>".($paymentDate !== '-' ? $paymentDate : '-')."</td>";
                                            echo "<td><span class='badge {$badgeClass}'>".htmlspecialchars($statusDisplay)."</span></td>";
                                            echo "<td>{$remarks}</td>";
                                            echo "<td>";
                                            if ($record['total_amount_paid'] > 0 && !empty($record['receipt_number'])) {
                                                // Show Receipt button
                                                echo "<button class='btn1 btn-receipt' data-receipt-number='".htmlspecialchars($record['receipt_number'], ENT_QUOTES)."'><i class='fas fa-receipt'></i></button>";
                                            } else {
                                                echo "-";
                                            }
                                            echo "</td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo '<tr><td colspan="9" class="text-center">No records found.</td></tr>';
                                    }
                                    ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Business Clearance Tab -->
                        <div class="tab-pane fade" id="business-clearance" role="tabpanel" aria-labelledby="business-clearance-tab">

                            <!-- Payment Record Table for Business Clearance -->
                            <div class="payment-record-table">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Resident Name</th>
                                            <th>House Unit Serial Number</th>
                                            <th>Receipt #</th>
                                            <th>Amount Paid</th>
                                            <th>Payment Type</th>
                                            <th>Payment Date</th>
                                            <th>Status</th>
                                            <th>Remarks</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    if (!empty($businessClearanceRecords)) {
                                        foreach ($businessClearanceRecords as $record) {
                                            $residentName      = $record['resident_name'];
                                            $husn              = $record['husn'];
                                            $clearanceStatus   = $record['clearance_status'];
                                            $receiptNumber     = !empty($record['receipt_number']) ? htmlspecialchars($record['receipt_number']) : '-';
                                            $paymentDate       = $record['payment_date'] ? date('Y-m-d h:i A', strtotime($record['payment_date'])) : '-';
                                            $remarks           = $record['remarks'] ? htmlspecialchars($record['remarks']) : '-';

                                            // Determine badge class based on status
                                            if ($clearanceStatus === 'Paid') {
                                                $badgeClass = 'bg-success';
                                                $statusDisplay = 'Paid';
                                                // Amount and Payment Type
                                                $amountPaidDisplay = '₱500.00';
                                                $paymentTypeDisplay = 'Business Clearance';
                                            } else {
                                                $badgeClass = 'bg-danger';
                                                $statusDisplay = 'Unpaid';
                                                // Amount and Payment Type
                                                $amountPaidDisplay = '-';
                                                $paymentTypeDisplay = '-';
                                            }

                                            // Tooltip Content
                                            if ($clearanceStatus === 'Paid') {
                                                $tooltipContent = "Payment Type: Business Clearance" . 
                                                                  "<br>Payment Date: " . htmlspecialchars($paymentDate) . 
                                                                  "<br>Remarks: " . htmlspecialchars($remarks);
                                            } else {
                                                $tooltipContent = "";
                                            }

                                            echo "<tr>";
                                            echo "<td><a href='#' class='resident-name-link' data-resident-id='{$record['resident_id']}'>{$residentName}</a></td>";
                                            echo "<td>".htmlspecialchars($husn)."</td>";
                                            echo "<td>".($clearanceStatus === 'Paid' ? $receiptNumber : '-')."</td>";
                                            echo "<td>";
                                            if ($clearanceStatus === 'Paid') {
                                                echo "<span data-bs-toggle='tooltip' 
                                                      data-bs-placement='top' 
                                                      title='{$tooltipContent}'>
                                                    {$amountPaidDisplay}
                                                </span>";
                                            } else {
                                                echo "-";
                                            }
                                            echo "</td>";
                                            echo "<td>".($paymentTypeDisplay !== '-' ? $paymentTypeDisplay : '-')."</td>";
                                            echo "<td>".($clearanceStatus === 'Paid' ? $paymentDate : '-')."</td>";
                                            echo "<td><span class='badge {$badgeClass}'>".htmlspecialchars($statusDisplay)."</span></td>";
                                            echo "<td>".($clearanceStatus === 'Paid' ? $remarks : '-')."</td>";
                                            echo "<td>";
                                            if ($clearanceStatus === 'Paid' && $receiptNumber !== '-') {
                                                echo "<button class='btn1 btn-receipt' data-receipt-number='".htmlspecialchars($receiptNumber, ENT_QUOTES)."'><i class='fas fa-receipt'></i></button>";
                                            } else {
                                                echo "-";
                                            }
                                            echo "</td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo '<tr><td colspan="9" class="text-center">No records found.</td></tr>';
                                    }
                                    ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>
<!-- Sticky Bottom Bar -->
<div class="bottom-bar bg-dark text-light text-center p-2">
        <p class="m-0">
            Powered by AVIIHAI | 
            <span id="date-time"></span>
        </p>
    </div>

    <!-- Receipt Modal -->
    <div class="modal fade" id="receiptModal" tabindex="-1" aria-labelledby="receiptModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" style="width: 800px">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Receipt</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="" alt="Receipt Image" id="receiptImage" class="img-fluid">
                </div>
            </div>
        </div>
    </div>

    <!-- Removed Edit Payment Form Submission via AJAX -->

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize all Bootstrap tooltips with HTML enabled
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
          return new bootstrap.Tooltip(tooltipTriggerEl, {
            html: true // Enable HTML content in tooltips
          })
        })

        // Payment Pie Chart
        const ctx = document.getElementById('paymentPieChart').getContext('2d');
        const paymentPieChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['Owned', 'Rented', 'Business', 'Others'], // **ADDED 'Others'**
                datasets: [{
                    data: [
                        <?php echo $paymentBreakdown['owned']; ?>,
                        <?php echo $paymentBreakdown['rented']; ?>,
                        <?php echo $paymentBreakdown['business']; ?>,
                        <?php echo $paymentBreakdown['others']; ?> // **ADDED 'Others'**
                    ],
                    backgroundColor: ['#007bff', '#28a745', '#ffc107', '#6c757d'], // **ADDED color for 'Others'**
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        align: 'center',
                        labels: {
                            boxWidth: 20,
                            padding: 15,
                            font: {
                                size: 14,
                                family: "'Arial', sans-serif"
                            }
                        }
                    }
                }
            }
        });

        // Display current time
        function updateTime() {
            const now = new Date();
            const options = {
                timeZone: "Asia/Manila",
                year: "numeric",
                month: "long",
                day: "numeric",
                hour: "2-digit",
                minute: "2-digit",
                second: "2-digit"
            };
            document.getElementById("date-time").textContent = now.toLocaleString("en-US", options);
        }
        setInterval(updateTime, 1000);

        // Sidebar toggle
        const toggleButton = document.getElementById('menu-toggle');
        const sidebar = document.getElementById('sidebar');
        if(toggleButton) {
          toggleButton.addEventListener('click', () => {
              sidebar.classList.toggle('d-none');
              sidebar.classList.toggle('d-block');
          });
        }

        // FRONTEND LOGIC FOR ADD PAYMENT MODAL

        // We'll store the resident data from PHP in a JS variable
        const eligibleResidents = <?php echo json_encode($eligibleResidents); ?>;

        // Helper to find resident by full_name
        function getResidentByName(name) {
            return eligibleResidents.find(r => r.full_name.trim().toLowerCase() === name.trim().toLowerCase());
        }

        const residentLookup  = document.getElementById('residentLookup');
        const paymentType     = document.getElementById('paymentType');
        const amountToPayEl   = document.getElementById('amountToPay');
        const autoAmountToPay = document.getElementById('autoAmountToPay');
        const houseSerialEl   = document.getElementById('houseSerialNumber');
        const houseSerialIn   = document.getElementById('houseSerialNumberInput');
        const residentNameIn  = document.getElementById('residentNameInput');

        function populatePaymentType(options) {
            // Clear existing options except the first one
            paymentType.innerHTML = '<option value="">Select Payment Type</option>';
            options.forEach(option => {
                const opt = document.createElement('option');
                opt.value = option.value;
                opt.text = option.text;
                paymentType.appendChild(opt);
            });
        }

        function updateFields() {
            const typedName = residentLookup.value;
            const resData = getResidentByName(typedName);

            // If resident found
            if (resData) {
                // Set hidden input for form submission
                residentNameIn.value = resData.full_name;

                // House Serial
                houseSerialEl.textContent = resData.husn;
                houseSerialIn.value       = resData.husn;

                // Determine payment types based on housing_status
                if (resData.housing_status === 'business') {
                    populatePaymentType([
                        { value: 'monthly_dues', text: 'Monthly Dues' },
                        { value: 'business_clearance', text: 'Business Clearance' },
                        { value: 'others', text: 'Other' }
                    ]);
                } else if (resData.housing_status === 'owned' || resData.housing_status === 'rented') {
                    populatePaymentType([
                        { value: 'monthly_dues', text: 'Monthly Dues' },
                        { value: 'others', text: 'Other' }
                    ]);
                } else {
                    // Default fallback
                    populatePaymentType([]);
                }

                // Decide the amount to pay based on paymentType + housing_status
                let finalAmount = 0.00;
                const hs = resData.housing_status;

                if (paymentType.value === 'monthly_dues') {
                    // Owned/Rented => use the resident's monthly_dues
                    // Business => pay 100 for monthly_dues
                    if (hs === 'business') {
                        finalAmount = 100;
                    } else {
                        finalAmount = parseFloat(resData.monthly_dues) || 0;
                    }
                } else if (paymentType.value === 'business_clearance') {
                    // Business Clearance => 500
                    finalAmount = 500;
                } else if (paymentType.value === 'others') {
                    // Others => 0
                    finalAmount = 0;
                }

                // Display in the "Amount to Pay" field
                amountToPayEl.textContent = '₱' + parseFloat(finalAmount).toFixed(2);
                autoAmountToPay.value     = parseFloat(finalAmount).toFixed(2);

            } else {
                // If not found or blank
                residentNameIn.value      = '';
                houseSerialEl.textContent = 'N/A';
                houseSerialIn.value       = '';
                amountToPayEl.textContent = '₱0.00';
                autoAmountToPay.value     = '0';

                // Reset payment type dropdown
                paymentType.innerHTML = '<option value="">Select Payment Type</option>';
            }
        }

        // When user picks a name from the datalist
        residentLookup.addEventListener('change', updateFields);
        // When user changes the payment type
        paymentType.addEventListener('change', function() {
            const chosenType = this.value;
            const typedName = residentLookup.value;
            const resData = getResidentByName(typedName);

            if (resData) {
                let finalAmount = 0.00;
                const hs = resData.housing_status;

                if (chosenType === 'monthly_dues') {
                    if (hs === 'business') {
                        finalAmount = 100;
                    } else {
                        finalAmount = parseFloat(resData.monthly_dues) || 0;
                    }
                } else if (chosenType === 'business_clearance') {
                    finalAmount = 500;
                } else if (chosenType === 'others') {
                    finalAmount = 0;
                }

                // Display in the "Amount to Pay" field
                amountToPayEl.textContent = '₱' + parseFloat(finalAmount).toFixed(2);
                autoAmountToPay.value     = parseFloat(finalAmount).toFixed(2);
            } else {
                amountToPayEl.textContent = '₱0.00';
                autoAmountToPay.value     = '0';
            }
        });

        // FRONTEND LOGIC FOR PAYMENT HISTORY MODAL

        // Payment History Modal elements
        const paymentHistoryModal = new bootstrap.Modal(document.getElementById('paymentHistoryModal'));
        const paymentHistoryTableBody = document.getElementById('paymentHistoryTableBody');
        const historyResidentName = document.getElementById('historyResidentName');

        // Handle Resident name link click
        document.querySelectorAll('.resident-name-link').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const residentID = link.getAttribute('data-resident-id');
                const residentName = link.textContent;

                // Set the modal title
                historyResidentName.textContent = residentName + "'s Payment History";

                // Fetch payment history via AJAX
                const xhr = new XMLHttpRequest();
                xhr.open('GET', 'fetch_payment_history.php?residentID=' + encodeURIComponent(residentID), true);
                xhr.onload = function() {
                    if (this.status === 200) {
                        paymentHistoryTableBody.innerHTML = this.responseText;

                        // Initialize tooltips for newly added elements
                        var tooltipTriggerList = [].slice.call(paymentHistoryTableBody.querySelectorAll('[data-bs-toggle="tooltip"]'));
                        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                          return new bootstrap.Tooltip(tooltipTriggerEl, {
                            html: true // Enable HTML content in tooltips
                          })
                        });

                        // Re-attach receipt button event listeners
                        document.querySelectorAll('#paymentHistoryModal .btn-receipt').forEach(button => {
                            button.addEventListener('click', () => {
                                const receiptNumber = button.getAttribute('data-receipt-number');
                                if(receiptNumber) {
                                    // Set the image source
                                    document.getElementById('receiptImage').src = 'img/receipts/' + encodeURIComponent(receiptNumber) + '.jpg';
                                    // Show the modal
                                    receiptModal.show();
                                }
                            });
                        });
                    } else {
                        paymentHistoryTableBody.innerHTML = '<tr><td colspan="5" class="text-center">Failed to load payment history.</td></tr>';
                    }
                };
                xhr.send();

                // Show the modal
                paymentHistoryModal.show();
            });
        });

        // FRONTEND LOGIC FOR RECEIPT MODAL

        // Receipt Modal elements
        const receiptModal = new bootstrap.Modal(document.getElementById('receiptModal'));
        const receiptImage = document.getElementById('receiptImage');

        // Handle Receipt button click
        document.querySelectorAll('.btn-receipt').forEach(button => {
            button.addEventListener('click', () => {
                const receiptNumber = button.getAttribute('data-receipt-number');
                if(receiptNumber) {
                    // Set the image source
                    receiptImage.src = 'img/receipts/' + encodeURIComponent(receiptNumber) + '.jpg';
                    // Show the modal
                    receiptModal.show();
                }
            });
        });
    });
    </script>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>
</html>
<?php
// Close the database connection
mysqli_close($conn);
?>
