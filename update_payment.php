<?php
// --------------------------------------------------
// UPDATE PAYMENT SCRIPT
// --------------------------------------------------

// Include DB connection
include 'db_connect.php';

// Initialize response
$response = 'error';

// Handle AJAX POST request to update payment
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve and sanitize POST data
    $paymentID      = intval($_POST['paymentID'] ?? 0);
    $newAmountPaid  = floatval($_POST['editAmountPaid'] ?? 0);

    // Validate required fields
    if ($paymentID > 0 && $newAmountPaid > 0) {
        // Update the payment record (only amount can be edited)
        $sqlUpdate = "UPDATE payments SET amount = ? WHERE id = ?";
        $stmtUpdate = $conn->prepare($sqlUpdate);
        if ($stmtUpdate) {
            $stmtUpdate->bind_param("di", $newAmountPaid, $paymentID);
            if ($stmtUpdate->execute()) {
                // Fetch payment details to regenerate receipt
                $sqlFetch = "SELECT receipt_number, CONCAT(r.first_name, ' ', COALESCE(r.middle_name, ''), ' ', r.last_name) AS resident_name, amount, received_by, payment_date
                             FROM payments p
                             INNER JOIN residents r ON p.resident_id = r.id
                             WHERE p.id = ?
                             LIMIT 1";
                $stmtFetch = $conn->prepare($sqlFetch);
                if ($stmtFetch) {
                    $stmtFetch->bind_param("i", $paymentID);
                    $stmtFetch->execute();
                    $resultFetch = $stmtFetch->get_result();
                    if ($resultFetch && $row = $resultFetch->fetch_assoc()) {
                        // Regenerate Receipt
                        generateReceipt($row['receipt_number'], $row['resident_name'], $row['amount'], $row['received_by'], $row['payment_date']);
                        $response = 'success';
                    }
                    $stmtFetch->close();
                }
            }
            $stmtUpdate->close();
        }
    }
}

// Function to generate receipt (same as in main script)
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
    $newWidth = 800;
    $newHeight = 600;
    $resizedImage = imagescale($image, $newWidth, $newHeight);
    imagedestroy($image); // Free the original image

    // Allocate colors
    $black = imagecolorallocate($resizedImage, 0, 0, 0);

    // Define text positions and font sizes
    // Adjust these values based on your resized template layout
    $fontSize = 14;
    $yOffset = 150; // Starting Y position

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

// --------------------------------------------------
// FUNCTION TO CONVERT NUMBER TO WORDS
// --------------------------------------------------
function convertNumberToWords($number) {
    // (Same as your existing function)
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

// --------------------------------------------------
// Close the database connection
// --------------------------------------------------
mysqli_close($conn);
?>
