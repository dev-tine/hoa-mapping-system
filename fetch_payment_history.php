<?php
// --------------------------------------------------
// FETCH PAYMENT HISTORY SCRIPT
// --------------------------------------------------

// Include DB connection
include 'db_connect.php';

// Check if residentID is provided
if (isset($_GET['residentID'])) {
    $residentID = intval($_GET['residentID']);

    // Modified SQL History Query to group 'monthly_dues' by receipt_number
    $sqlHistory = "
        -- Aggregated Monthly Dues grouped by receipt_number
        SELECT 
            receipt_number, 
            'monthly_dues' AS payment_type,
            SUM(amount) AS amount,
            MAX(payment_date) AS payment_date,
            MAX(month_paid) AS month_paid,
            MAX(year_paid) AS year_paid 
        FROM payments 
        WHERE resident_id = ? AND payment_type = 'monthly_dues'
        GROUP BY receipt_number
        
        UNION ALL
        
        -- Individual Business Clearance and Others
        SELECT 
            receipt_number, 
            payment_type,
            amount,
            payment_date,
            month_paid,
            year_paid 
        FROM payments 
        WHERE resident_id = ? AND payment_type IN ('business_clearance', 'others')
        ORDER BY payment_date DESC
    ";

    $stmtHistory = $conn->prepare($sqlHistory);
    if ($stmtHistory) {
        // Bind residentID twice
        $stmtHistory->bind_param("ii", $residentID, $residentID);
        $stmtHistory->execute();
        $resultHistory = $stmtHistory->get_result();

        if ($resultHistory && $resultHistory->num_rows > 0) {
            while ($row = $resultHistory->fetch_assoc()) {
                // Map payment_type to label
                $typeLabel = '-';
                if ($row['payment_type'] == 'monthly_dues') {
                    $typeLabel = 'Monthly Dues';
                } elseif ($row['payment_type'] == 'business_clearance') {
                    $typeLabel = 'Business Clearance';
                } elseif ($row['payment_type'] == 'others') {
                    $typeLabel = 'Other';
                }

                // Format amount
                $amountDisplay = '₱'.number_format($row['amount'], 2);

                // Determine tooltip content
                if ($row['payment_type'] === 'monthly_dues') {
                    $monthName = $row['month_paid'] ? date("F", mktime(0, 0, 0, $row['month_paid'], 10)) : '-';
                    $yearDisplay = $row['year_paid'] ? $row['year_paid'] : '-';
                    $tooltipContent = "Last Month Paid: " . htmlspecialchars($monthName) . " " . htmlspecialchars($yearDisplay) .
                                      "<br>Date of Payment: " . htmlspecialchars($row['payment_date'] ? date('Y-m-d h:i A', strtotime($row['payment_date'])) : '-');
                } else {
                    $tooltipContent = "Date of Payment: " . htmlspecialchars($row['payment_date'] ? date('Y-m-d h:i A', strtotime($row['payment_date'])) : '-');
                }

                // Format payment date
                $paymentDateDisplay = (!empty($row['payment_date'])) 
                    ? date("Y-m-d h:i A", strtotime($row['payment_date'])) 
                    : '-';

                echo "<tr>";
                echo "<td>".htmlspecialchars($row['receipt_number'])."</td>";
                echo "<td>".htmlspecialchars($typeLabel)."</td>";
                echo "<td>
                        <span data-bs-toggle='tooltip' 
                              data-bs-placement='top' 
                              title='{$tooltipContent}'>
                            {$amountDisplay}
                        </span>
                      </td>";
                echo "<td>{$paymentDateDisplay}</td>";
                echo "<td>
                        <button class='btn1 btn-receipt' data-receipt-number='".htmlspecialchars($row['receipt_number'], ENT_QUOTES)."'><i class='fas fa-receipt'></i></button>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo '<tr><td colspan="5" class="text-center">No payment records found.</td></tr>';
        }

        $stmtHistory->close();
    } else {
        echo '<tr><td colspan="5" class="text-center">Failed to prepare the statement.</td></tr>';
    }
}

// Close the database connection
$conn->close();
?>
