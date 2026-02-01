<?php
// Set the content type to output the image
header("Content-Type: image/jpeg");

// Load your Photoshop template
$templatePath = "img/receipt2.jpg"; // Path to your template
$image = imagecreatefromjpeg($templatePath);

// Define text color
$black = imagecolorallocate($image, 0, 0, 0);

// Dynamic data
$receiptNumber = "12345";
$receivedFrom = "John Doe";
$amount = "1500";
$amountInWords = "One Thousand Five Hundred Pesos";
$receivedBy = "Officer Name";
$date = "2025-01-15";

// Overlay dynamic data using default font
imagestring($image, 5, 550, 120, $receiptNumber, $black); // Receipt No.
imagestring($image, 5, 150, 200, $receivedFrom, $black); // Received From
imagestring($image, 5, 150, 250, $amount, $black); // Amount Received
imagestring($image, 5, 350, 250, "($amountInWords)", $black); // Amount in Words
imagestring($image, 5, 150, 450, $receivedBy, $black); // Received By
imagestring($image, 5, 550, 450, $date, $black); // Date

// Output the final image
imagejpeg($image);
imagedestroy($image); // Free memory
?>
